<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
header('Content-Type: text/plain; charset=utf-8');

echo "=== SITEMAP GENERATOR ===\n\n";

require_once __DIR__ . '/includes/config.php';

$baseUrl = SITE_URL;
$today = date('Y-m-d');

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

foreach ($directories as $dir) {
    $filename = "sitemap-{$dir}.xml";
    $xml = '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    $urlCount = 0;

    foreach ($pages as $page => $meta) {
        $url = $baseUrl . "/{$dir}" . ($page ? "/{$page}" : '');
        $xml .= "  <url>\n";
        $xml .= "    <loc>{$url}</loc>\n";
        $xml .= "    <lastmod>{$today}</lastmod>\n";
        $xml .= "    <changefreq>{$meta['changefreq']}</changefreq>\n";
        $xml .= "    <priority>{$meta['priority']}</priority>\n";
        foreach ($directories as $altDir) {
            $altLang = GEO_CONFIG[strtoupper($altDir)]['lang'] ?? 'en';
            $altUrl = $baseUrl . "/{$altDir}" . ($page ? "/{$page}" : '');
            $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"{$altLang}\" href=\"{$altUrl}\" />\n";
        }
        $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$baseUrl}/us" . ($page ? "/{$page}" : '') . "\" />\n";
        $xml .= "  </url>\n";
        $urlCount++;
    }

    $blogDir = __DIR__ . "/{$dir}/blog";
    if (is_dir($blogDir)) {
        $blogFiles = glob("{$blogDir}/*.php");
        if ($blogFiles) {
            foreach ($blogFiles as $blogFile) {
                $slug = basename($blogFile, '.php');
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

    $xml .= "</urlset>\n";
    $result = file_put_contents(__DIR__ . "/{$filename}", $xml);
    if ($result === false) {
        echo "FAILED: {$filename}\n";
    } else {
        $sitemapFiles[] = $filename;
        $totalUrls += $urlCount;
        echo "OK: {$filename} ({$urlCount} URLs)\n";
    }
}

$xml = '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' . "\n";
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
    echo "FAILED: sitemap-legal.xml\n";
} else {
    $sitemapFiles[] = 'sitemap-legal.xml';
    $totalUrls += $legalCount;
    echo "OK: sitemap-legal.xml ({$legalCount} URLs)\n";
}

$xml = '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' . "\n";
$xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($sitemapFiles as $file) {
    $xml .= "  <sitemap>\n";
    $xml .= "    <loc>{$baseUrl}/{$file}</loc>\n";
    $xml .= "    <lastmod>{$today}</lastmod>\n";
    $xml .= "  </sitemap>\n";
}
if (file_exists(__DIR__ . '/legacy-sitemap.xml')) {
    $xml .= "  <sitemap>\n";
    $xml .= "    <loc>{$baseUrl}/legacy-sitemap.xml</loc>\n";
    $xml .= "    <lastmod>{$today}</lastmod>\n";
    $xml .= "  </sitemap>\n";
}
$xml .= "</sitemapindex>\n";
$result = file_put_contents(__DIR__ . '/sitemap-index.xml', $xml);
if ($result === false) {
    echo "FAILED: sitemap-index.xml\n";
} else {
    echo "OK: sitemap-index.xml (" . count($sitemapFiles) . " sitemaps)\n";
}

echo "\nDone! {$totalUrls} total URLs across " . count($sitemapFiles) . " sitemaps.\n";
echo "Submit to Google: {$baseUrl}/sitemap-index.xml\n";
