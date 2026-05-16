<?php
declare(strict_types=1);

/**
 * Blog Links Section — Internal linking for SEO authority
 * Renders blog article cards on home pages
 */

function renderBlogLinks(string $lang, string $dir): string {
    // Try blog engine first
    if (defined('BLOG_ARTICLES')) {
        return renderBlogLinksFromEngine($lang, $dir);
    }

    $blogDir = ROOT_DIR . '/' . $dir . '/blog';
    if (!is_dir($blogDir)) return '';

    $files = glob($blogDir . '/*.php');
    if (!$files) return '';

    // Translations
    $titles = [
        'en' => 'Latest Guides & News',
        'fr' => 'Derniers Guides & Actualités',
        'es' => 'Últimas Guías y Noticias',
        'sv' => 'Senaste Guider & Nyheter',
        'nl' => 'Laatste Gidsen & Nieuws',
        'de' => 'Neueste Anleitungen & Nachrichten',
    ];

    $readMore = [
        'en' => 'Read More',
        'fr' => 'Lire la Suite',
        'es' => 'Leer Más',
        'sv' => 'Läs Mer',
        'nl' => 'Lees Meer',
        'de' => 'Mehr Lesen',
    ];

    $sectionTitle = $titles[$lang] ?? $titles['en'];
    $readMoreText = $readMore[$lang] ?? $readMore['en'];

    // Extract blog post info from filenames
    $articles = [];
    foreach ($files as $file) {
        $slug = basename($file, '.php');
        $url = '/' . $dir . '/blog/' . $slug;
        // Convert slug to readable title
        $title = str_replace(['-', '_'], ' ', $slug);
        $title = ucwords($title);
        // Clean up common patterns
        $title = str_replace(['2026', 'Iptv', 'Usa', 'Lg'], ['2026', 'IPTV', 'USA', 'LG'], $title);
        $articles[] = ['url' => $url, 'title' => $title, 'slug' => $slug];
    }

    if (empty($articles)) return '';

    $html = '<section class="container" style="padding: 60px 0;">' . "\n";
    $html .= '    <h2 class="section-title">' . htmlspecialchars($sectionTitle, ENT_QUOTES, 'UTF-8') . '</h2>' . "\n";
    $html .= '    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px;">' . "\n";

    foreach ($articles as $article) {
        $safeTitle = htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8');
        $safeUrl = htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8');
        $html .= '        <a href="' . $safeUrl . '" style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius-sm); padding: 28px 24px; text-decoration: none; color: var(--text); transition: border-color 0.3s, transform 0.3s; display: block;" onmouseover="this.style.borderColor=\'var(--accent)\';this.style.transform=\'translateY(-4px)\'" onmouseout="this.style.borderColor=\'var(--card-border)\';this.style.transform=\'translateY(0)\'">' . "\n";
        $html .= '            <div style="font-size: 0.75rem; color: var(--accent); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px;">Guide</div>' . "\n";
        $html .= '            <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; line-height: 1.4;">' . $safeTitle . '</h3>' . "\n";
        $html .= '            <span style="color: var(--accent); font-size: 0.9rem; font-weight: 500;">' . htmlspecialchars($readMoreText, ENT_QUOTES, 'UTF-8') . ' &rarr;</span>' . "\n";
        $html .= '        </a>' . "\n";
    }

    $html .= '    </div>' . "\n";
    $html .= '</section>' . "\n";

    return $html;
}

/**
 * Render blog links from the blog engine (BLOG_ARTICLES)
 */
function renderBlogLinksFromEngine(string $lang, string $dir): string {
    $titles = [
        'en' => 'Latest Guides & News',
        'fr' => 'Derniers Guides & Actualit&eacute;s',
        'es' => '&Uacute;ltimas Gu&iacute;as y Noticias',
        'sv' => 'Senaste Guider & Nyheter',
        'nl' => 'Laatste Gidsen & Nieuws',
        'de' => 'Neueste Anleitungen & Nachrichten',
    ];
    $readMore = [
        'en' => 'Read More', 'fr' => 'Lire la Suite', 'es' => 'Leer M&aacute;s',
        'sv' => 'L&auml;s Mer', 'nl' => 'Lees Meer', 'de' => 'Mehr Lesen',
    ];

    $sectionTitle = $titles[$lang] ?? $titles['en'];
    $readMoreText = $readMore[$lang] ?? $readMore['en'];

    // Get latest 6 articles
    $articles = [];
    foreach (BLOG_ARTICLES as $id => $meta) {
        $content = loadArticleContent($id, $lang);
        if ($content) {
            $articles[] = array_merge($meta, ['id' => $id], $content);
        }
        if (count($articles) >= 6) break;
    }
    if (empty($articles)) return '';

    // Sort by date desc
    usort($articles, fn($a, $b) => strcmp($b['date'], $a['date']));
    $articles = array_slice($articles, 0, 6);

    $html = '<section class="container" style="padding: 60px 0;">' . "\n";
    $html .= '    <h2 class="section-title">' . $sectionTitle . '</h2>' . "\n";
    $html .= '    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px;">' . "\n";

    foreach ($articles as $a) {
        $slug = $a['slugs'][$lang] ?? '';
        $url = '/' . $dir . '/blog/' . $slug;
        $title = htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8');
        $cat = BLOG_CATEGORIES[$a['category']][$lang] ?? $a['category'];
        $html .= '        <a href="' . $url . '" style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius-sm); padding: 28px 24px; text-decoration: none; color: var(--text); transition: border-color 0.3s, transform 0.3s; display: block;" onmouseover="this.style.borderColor=\'var(--accent)\';this.style.transform=\'translateY(-4px)\'" onmouseout="this.style.borderColor=\'var(--card-border)\';this.style.transform=\'translateY(0)\'">' . "\n";
        $html .= '            <div style="font-size: 0.75rem; color: var(--accent); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px;">' . $cat . '</div>' . "\n";
        $html .= '            <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; line-height: 1.4;">' . $title . '</h3>' . "\n";
        $html .= '            <span style="color: var(--accent); font-size: 0.9rem; font-weight: 500;">' . $readMoreText . ' &rarr;</span>' . "\n";
        $html .= '        </a>' . "\n";
    }

    $html .= '    </div>' . "\n";
    $html .= '</section>' . "\n";

    return $html;
}
