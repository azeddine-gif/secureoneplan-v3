<?php
declare(strict_types=1);

/**
 * SITEMAP GENERATOR
 *
 * Generates:
 *  - sitemap-index.xml (Master Index)
 *  - sitemap-{country}.xml (6 Regional Sitemaps)
 *  - legacy-sitemap.xml (Auto-healed links - managed by router.php)
 *
 * Run via CLI: php sitemap-generator.php
 * Run via browser: https://secureoneplan.com/sitemap-generator.php?key=secureoneplan2026
 * Cron: 0 0,6,12,18 * * * php /path/to/sitemap-generator.php
 */

// ─── Security: require key when accessed via browser ───
$isCli = (php_sapi_name() === 'cli');
if (!$isCli) {
    $key = $_GET['key'] ?? '';
    if ($key !== 'secureoneplan2026') {
        http_response_code(403);
        echo 'Access denied. Use ?key=secureoneplan2026 or run via CLI.';
        exit;
    }
    header('Content-Type: text/plain; charset=utf-8');
}

// ─── Error handling ───
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/keywords.php';
require_once __DIR__ . '/includes/blog-articles.php';

$baseUrl = SITE_URL;
$keywordPages = KEYWORD_PAGES;
$today = date('Y-m-d');
$output = [];

function out(string $msg): void {
    global $output;
    $output[] = $msg;
    echo $msg . "\n";
}

// ─── Check write permissions ───
if (!is_writable(__DIR__)) {
    out("ERROR: Directory " . __DIR__ . " is not writable.");
    out("Fix: chmod 755 " . __DIR__ . " or chown to web server user.");
    exit(1);
}

// ─── Regional Sitemaps ───
$directories = ['fr', 'es', 'se', 'us', 'nl', 'de'];
$pages = [
    '' => ['changefreq' => 'weekly', 'priority' => '1.0'],
    'offers' => ['changefreq' => 'weekly', 'priority' => '0.9'],
    'iptv-for-resellers' => ['changefreq' => 'monthly', 'priority' => '0.8'],
    'blog' => ['changefreq' => 'daily', 'priority' => '0.8'],
];

$legalPages = [
    'dmca' => '0.3',
    'refund-policy' => '0.4',
    'terms-of-service' => '0.4',
    'privacy-policy' => '0.4',
    'installation-guide' => '0.7',
    'faqs' => '0.7',
];

$sitemapFiles = [];
$totalUrls = 0;

// Generate regional sitemaps
foreach ($directories as $dir) {
    $filename = "sitemap-{$dir}.xml";
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

    $urlCount = 0;

    foreach ($pages as $page => $meta) {
        $url = $baseUrl . "/{$dir}" . ($page ? "/{$page}" : '/');
        $xml .= "  <url>\n";
        $xml .= "    <loc>{$url}</loc>\n";
        $xml .= "    <lastmod>{$today}</lastmod>\n";
        $xml .= "    <changefreq>{$meta['changefreq']}</changefreq>\n";
        $xml .= "    <priority>{$meta['priority']}</priority>\n";

        // Add hreflang alternates
        foreach ($directories as $altDir) {
            $altLang = GEO_CONFIG[strtoupper($altDir)]['lang'] ?? 'en';
            $altUrl = $baseUrl . "/{$altDir}" . ($page ? "/{$page}" : '/');
            $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"{$altLang}\" href=\"{$altUrl}\" />\n";
        }
        $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$baseUrl}/\" />\n";

        $xml .= "  </url>\n";
        $urlCount++;
    }

    // Add blog posts (physical files)
    $blogDir = __DIR__ . "/{$dir}/blog";
    $indexedBlogSlugs = [];
    if (is_dir($blogDir)) {
        $blogFiles = glob("{$blogDir}/*.php");
        if ($blogFiles) {
            foreach ($blogFiles as $blogFile) {
                $slug = basename($blogFile, '.php');
                $indexedBlogSlugs[$slug] = true;
                $blogUrl = $baseUrl . "/{$dir}/blog/{$slug}";
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$blogUrl}</loc>\n";
                $xml .= "    <lastmod>{$today}</lastmod>\n";
                $xml .= "    <changefreq>monthly</changefreq>\n";
                $xml .= "    <priority>0.7</priority>\n";
                $xml .= "  </url>\n";
                $urlCount++;
            }
        }
    }

    // Add blog engine articles (from BLOG_ARTICLES)
    $geoKey = strtoupper($dir);
    $blogLang = GEO_CONFIG[$geoKey]['lang'] ?? 'en';
    foreach (BLOG_ARTICLES as $artId => $artMeta) {
        $artSlug = $artMeta['slugs'][$blogLang] ?? null;
        if ($artSlug && !isset($indexedBlogSlugs[$artSlug])) {
            $blogUrl = $baseUrl . "/{$dir}/blog/{$artSlug}";
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$blogUrl}</loc>\n";
            $xml .= "    <lastmod>{$artMeta['date']}</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
            $urlCount++;
        }
    }

    // Add keyword landing pages
    if (isset($keywordPages[$dir])) {
        foreach ($keywordPages[$dir] as $kwSlug => $kwPage) {
            $kwUrl = $baseUrl . "/{$dir}/s/{$kwSlug}";
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$kwUrl}</loc>\n";
            $xml .= "    <lastmod>{$today}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
            $urlCount++;
        }
    }

    $xml .= "</urlset>\n";

    $result = file_put_contents(__DIR__ . "/{$filename}", $xml);
    if ($result === false) {
        out("ERROR: Failed to write {$filename}");
    } else {
        $sitemapFiles[] = $filename;
        $totalUrls += $urlCount;
        out("OK: {$filename} ({$urlCount} URLs)");
    }
}

// ─── Legal Sitemap ───
$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
$legalCount = 0;
foreach ($legalPages as $page => $priority) {
    $xml .= "  <url>\n";
    $xml .= "    <loc>{$baseUrl}/legal/{$page}</loc>\n";
    $xml .= "    <lastmod>{$today}</lastmod>\n";
    $xml .= "    <changefreq>monthly</changefreq>\n";
    $xml .= "    <priority>{$priority}</priority>\n";
    $xml .= "  </url>\n";
    $legalCount++;
}
$xml .= "</urlset>\n";

$result = file_put_contents(__DIR__ . '/sitemap-legal.xml', $xml);
if ($result === false) {
    out("ERROR: Failed to write sitemap-legal.xml");
} else {
    $sitemapFiles[] = 'sitemap-legal.xml';
    $totalUrls += $legalCount;
    out("OK: sitemap-legal.xml ({$legalCount} URLs)");
}

// ─── Master Sitemap Index ───
$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($sitemapFiles as $file) {
    $xml .= "  <sitemap>\n";
    $xml .= "    <loc>{$baseUrl}/{$file}</loc>\n";
    $xml .= "    <lastmod>{$today}</lastmod>\n";
    $xml .= "  </sitemap>\n";
}

// Include legacy sitemap if it exists
if (file_exists(__DIR__ . '/legacy-sitemap.xml')) {
    $xml .= "  <sitemap>\n";
    $xml .= "    <loc>{$baseUrl}/legacy-sitemap.xml</loc>\n";
    $xml .= "    <lastmod>{$today}</lastmod>\n";
    $xml .= "  </sitemap>\n";
}

$xml .= "</sitemapindex>\n";

$result = file_put_contents(__DIR__ . '/sitemap-index.xml', $xml);
if ($result === false) {
    out("ERROR: Failed to write sitemap-index.xml");
} else {
    out("OK: sitemap-index.xml (" . count($sitemapFiles) . " sitemaps)");
}

out("");
out("Done! {$totalUrls} total URLs across " . count($sitemapFiles) . " sitemaps.");
out("Submit to Google: {$baseUrl}/sitemap-index.xml");
