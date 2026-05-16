<?php
declare(strict_types=1);

/**
 * SELF-HEALING ROUTER ENGINE
 *
 * Intercepts all requests not matched to physical files.
 * Instead of serving a 404, it:
 *  1. Logs the discovered slug to healed_links.json
 *  2. Serves a dynamic bridge page (HTTP 200)
 *  3. Appends the URL to legacy-sitemap.xml
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/geo.php';

// Get the requested URI
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestUri = parse_url($requestUri, PHP_URL_PATH) ?? '/';
$requestUri = '/' . trim($requestUri, '/');

// ─── Known Route Mapping ───
$knownRoutes = [];
$directories = ['fr', 'es', 'se', 'us', 'nl', 'de'];
$pages = ['', 'offers', 'iptv-for-resellers', 'blog'];

foreach ($directories as $dir) {
    foreach ($pages as $page) {
        $route = "/{$dir}" . ($page ? "/{$page}" : '');
        $file = __DIR__ . "/{$dir}/" . ($page ?: 'index') . '.php';
        $knownRoutes[$route] = $file;
        // Also map with trailing slash for country home pages
        if (!$page) {
            $knownRoutes["/{$dir}/"] = $file;
        }
    }
}

// Blog posts - scan blog directories for .php files
foreach ($directories as $dir) {
    $blogDir = __DIR__ . "/{$dir}/blog";
    if (is_dir($blogDir)) {
        $blogFiles = glob("{$blogDir}/*.php");
        if ($blogFiles) {
            foreach ($blogFiles as $blogFile) {
                $slug = basename($blogFile, '.php');
                $knownRoutes["/{$dir}/blog/{$slug}"] = $blogFile;
            }
        }
    }
}

// Legal pages
$legalPages = ['dmca', 'refund-policy', 'terms-of-service', 'privacy-policy', 'installation-guide', 'faqs'];
foreach ($legalPages as $lp) {
    $knownRoutes["/legal/{$lp}"] = __DIR__ . "/legal/{$lp}.php";
}

// Root redirects to geo-detected directory
if ($requestUri === '/' || $requestUri === '') {
    $geo = getGeoConfig();
    header('X-Robots-Tag: noindex, nofollow', true);
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Location: ' . $geo['dir'], true, 302);
    exit;
}

// ─── Serve Known Routes ───
if (isset($knownRoutes[$requestUri]) && file_exists($knownRoutes[$requestUri])) {
    http_response_code(200);
    require $knownRoutes[$requestUri];
    exit;
}

// ─── Keyword Landing Pages (/xx/s/keyword-slug) ───
if (preg_match('#^/(fr|es|se|us|nl|de)/s/([a-z0-9-]+)$#', $requestUri, $matches)) {
    require_once __DIR__ . '/includes/keywords.php';
    $dir = $matches[1];
    $slug = $matches[2];
    $pages = KEYWORD_PAGES[$dir] ?? [];
    if (isset($pages[$slug])) {
        http_response_code(200);
        require_once __DIR__ . '/includes/keyword-page.php';
        renderKeywordPage($dir, $slug);
        exit;
    }
}

// ─── Blog Engine Articles (/xx/blog/slug) ───
if (preg_match('#^/(fr|es|se|us|nl|de)/blog/([a-z0-9-]+)$#', $requestUri, $matches)) {
    require_once __DIR__ . '/includes/blog-articles.php';
    $dir = $matches[1];
    $slug = $matches[2];
    $geoKey = strtoupper($dir);
    $geo = GEO_CONFIG[$geoKey] ?? null;
    if ($geo) {
        $lang = $geo['lang'];
        $article = findArticleBySlug($slug, $lang);
        if ($article) {
            $content = loadArticleContent($article['id'], $lang);
            if ($content) {
                http_response_code(200);
                require_once __DIR__ . '/includes/head.php';
                require_once __DIR__ . '/includes/header.php';
                require_once __DIR__ . '/includes/footer.php';
                require_once __DIR__ . '/includes/whatsapp.php';
                require_once __DIR__ . '/includes/blog-template.php';

                echo renderHead([
                    'title' => $content['title'],
                    'description' => $content['description'],
                    'canonical' => SITE_URL . "/{$dir}/blog/{$slug}",
                    'lang' => $lang,
                    'keywords' => $content['keywords'],
                    'geo' => $geo,
                    'page_type' => 'blog',
                    'article_title' => $content['title'],
                    'date_published' => $article['date'],
                ]);
                echo renderHeader($geo, 'blog');
                echo renderBlogArticle($article, $content, $geo);
                echo renderFooter($geo);
                exit;
            }
        }
    }
}

// ─── Self-Healing: Unknown Route ───
// Step 1: Log the slug (non-blocking - errors won't crash the page)
try {
    logHealedLink($requestUri);
} catch (\Throwable $e) {
    // Silently continue - logging failure shouldn't break the page
}

// Step 2: Inject into legacy sitemap (non-blocking)
try {
    injectIntoSitemap($requestUri);
} catch (\Throwable $e) {
    // Silently continue
}

// Step 3: Serve bridge template (HTTP 200 - critical for SEO)
http_response_code(200);
require __DIR__ . '/bridge-template.php';
exit;

// ─── Helper: Log Healed Link ───
function logHealedLink(string $uri): void {
    $dataDir = ROOT_DIR . '/data';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0755, true);
    }

    $logFile = HEALED_LOG;
    $links = [];

    if (file_exists($logFile)) {
        $content = file_get_contents($logFile);
        if ($content !== false) {
            $links = json_decode($content, true) ?? [];
        }
    }

    // Avoid duplicate entries
    $exists = false;
    foreach ($links as &$link) {
        if ($link['uri'] === $uri) {
            $link['hits'] = ($link['hits'] ?? 1) + 1;
            $link['last_seen'] = date('c');
            $exists = true;
            break;
        }
    }
    unset($link);

    if (!$exists) {
        $links[] = [
            'uri' => $uri,
            'discovered' => date('c'),
            'last_seen' => date('c'),
            'hits' => 1,
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 200),
            'referer' => substr($_SERVER['HTTP_REFERER'] ?? 'direct', 0, 500),
        ];
    }

    file_put_contents($logFile, json_encode($links, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
}

// ─── Helper: Inject into Legacy Sitemap ───
function injectIntoSitemap(string $uri): void {
    $sitemapFile = LEGACY_SITEMAP;
    $fullUrl = SITE_URL . $uri;

    // Create sitemap if it doesn't exist
    if (!file_exists($sitemapFile)) {
        $xmlHeader = '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' . "\n";
        $xml = $xmlHeader . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n" . '</urlset>';
        file_put_contents($sitemapFile, $xml, LOCK_EX);
    }

    $content = file_get_contents($sitemapFile);
    if ($content === false) {
        return;
    }

    // Check if URL already exists
    if (strpos($content, "<loc>{$fullUrl}</loc>") !== false) {
        return;
    }

    $today = date('Y-m-d');
    $entry = "  <url>\n    <loc>{$fullUrl}</loc>\n    <lastmod>{$today}</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.6</priority>\n  </url>\n";

    // Insert before closing </urlset>
    $content = str_replace('</urlset>', $entry . '</urlset>', $content);
    file_put_contents($sitemapFile, $content, LOCK_EX);
}
