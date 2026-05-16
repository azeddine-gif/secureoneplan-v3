<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Sports RSS Feed Integration
 * Fetches and caches sports news from free RSS feeds.
 * Cache refreshes every 30 minutes to avoid rate limits.
 */

function fetchSportsRSS(): array {
    $cacheFile = ROOT_DIR . '/data/sports_cache.json';
    $cacheTTL = 1800; // 30 minutes

    // Return cached data if fresh
    if (file_exists($cacheFile)) {
        $cache = json_decode(file_get_contents($cacheFile), true);
        if ($cache && ($cache['expires'] ?? 0) > time()) {
            return $cache['items'] ?? [];
        }
    }

    $feeds = [
        ['url' => 'https://www.espn.com/espn/rss/soccer/news', 'source' => 'ESPN', 'category' => 'Football'],
        ['url' => 'https://feeds.bbci.co.uk/sport/football/rss.xml', 'source' => 'BBC Sport', 'category' => 'Football'],
        ['url' => 'https://www.espn.com/espn/rss/nba/news', 'source' => 'ESPN', 'category' => 'NBA'],
        ['url' => 'https://www.espn.com/espn/rss/nfl/news', 'source' => 'ESPN', 'category' => 'NFL'],
        ['url' => 'https://feeds.bbci.co.uk/sport/tennis/rss.xml', 'source' => 'BBC Sport', 'category' => 'Tennis'],
        ['url' => 'https://feeds.bbci.co.uk/sport/formula1/rss.xml', 'source' => 'BBC Sport', 'category' => 'F1'],
    ];

    $items = [];
    $ctx = stream_context_create([
        'http' => [
            'timeout' => 5,
            'user_agent' => 'SecureOnePlan/1.0 RSS Reader',
        ],
    ]);

    foreach ($feeds as $feed) {
        $xml = @file_get_contents($feed['url'], false, $ctx);
        if ($xml === false) continue;

        // Suppress XML parsing warnings
        libxml_use_internal_errors(true);
        $rss = @simplexml_load_string($xml);
        libxml_clear_errors();
        if (!$rss) continue;

        $count = 0;
        foreach ($rss->channel->item as $item) {
            if ($count >= 3) break; // Max 3 per feed

            $title = (string)($item->title ?? '');
            $link = (string)($item->link ?? '');
            $pubDate = (string)($item->pubDate ?? '');
            $description = (string)($item->description ?? '');

            // Extract image from media:content or enclosure
            $image = '';
            $namespaces = $item->getNameSpaces(true);
            if (isset($namespaces['media'])) {
                $media = $item->children($namespaces['media']);
                if (isset($media->thumbnail)) {
                    $image = (string)$media->thumbnail->attributes()->url;
                } elseif (isset($media->content)) {
                    $image = (string)$media->content->attributes()->url;
                }
            }
            if (!$image && isset($item->enclosure)) {
                $type = (string)$item->enclosure->attributes()->type;
                if (str_starts_with($type, 'image/')) {
                    $image = (string)$item->enclosure->attributes()->url;
                }
            }

            // Clean description
            $description = strip_tags($description);
            if (strlen($description) > 120) {
                $description = substr($description, 0, 117) . '...';
            }

            $items[] = [
                'title' => $title,
                'link' => $link,
                'image' => $image,
                'description' => $description,
                'date' => $pubDate ? date('M j', strtotime($pubDate)) : '',
                'source' => $feed['source'],
                'category' => $feed['category'],
            ];
            $count++;
        }
    }

    // Shuffle and limit to 6 items for display
    shuffle($items);
    $items = array_slice($items, 0, 6);

    // Cache results
    $dataDir = ROOT_DIR . '/data';
    if (!is_dir($dataDir)) {
        @mkdir($dataDir, 0755, true);
    }
    @file_put_contents($cacheFile, json_encode([
        'expires' => time() + $cacheTTL,
        'fetched' => date('c'),
        'items' => $items,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);

    return $items;
}

function renderSportsSection(string $lang): string {
    $titles = [
        'en' => 'Live Sports & News',
        'fr' => 'Sports & Actualit&eacute;s en Direct',
        'es' => 'Deportes y Noticias en Vivo',
        'sv' => 'Live Sport &amp; Nyheter',
        'nl' => 'Live Sport &amp; Nieuws',
        'de' => 'Live Sport &amp; Nachrichten',
    ];

    $subtitles = [
        'en' => 'Watch all major leagues and tournaments live in 4K with SecureOnePlan',
        'fr' => 'Regardez toutes les ligues et tournois majeurs en direct en 4K',
        'es' => 'Mira todas las ligas y torneos importantes en vivo en 4K',
        'sv' => 'Se alla stora ligor och turneringar live i 4K',
        'nl' => 'Bekijk alle grote competities en toernooien live in 4K',
        'de' => 'Sehen Sie alle gro&szlig;en Ligen und Turniere live in 4K',
    ];

    $liveLabel = [
        'en' => 'AVAILABLE LIVE',
        'fr' => 'DISPONIBLE EN DIRECT',
        'es' => 'DISPONIBLE EN VIVO',
        'sv' => 'TILLG&Auml;NGLIGT LIVE',
        'nl' => 'LIVE BESCHIKBAAR',
        'de' => 'LIVE VERF&Uuml;GBAR',
    ];

    $title = $titles[$lang] ?? $titles['en'];
    $subtitle = $subtitles[$lang] ?? $subtitles['en'];
    $live = $liveLabel[$lang] ?? $liveLabel['en'];

    try {
        $items = fetchSportsRSS();
    } catch (\Throwable $e) {
        $items = [];
    }

    if (empty($items)) {
        // Fallback: show static sports categories if RSS fails
        return renderStaticSportsSection($title, $subtitle, $live, $lang);
    }

    $cardsHtml = '';
    foreach ($items as $item) {
        $safeTitle = htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8');
        $safeDesc = htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8');
        $safeLink = htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8');
        $safeSource = htmlspecialchars($item['source'], ENT_QUOTES, 'UTF-8');
        $safeCat = htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8');
        $safeDate = htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8');

        $imgHtml = '';
        if (!empty($item['image'])) {
            $safeImg = htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8');
            $imgHtml = "<img src=\"{$safeImg}\" alt=\"{$safeTitle}\" class=\"sports-card-img\" loading=\"lazy\">";
        } else {
            // Gradient placeholder with category icon
            $imgHtml = "<div class=\"sports-card-img sports-card-placeholder\"><span>{$safeCat}</span></div>";
        }

        $cardsHtml .= <<<HTML
            <a href="{$safeLink}" target="_blank" rel="noopener noreferrer" class="sports-card">
                {$imgHtml}
                <div class="sports-card-body">
                    <div class="sports-card-meta">
                        <span class="sports-badge">{$safeCat}</span>
                        <span class="sports-source">{$safeSource} &bull; {$safeDate}</span>
                    </div>
                    <h3 class="sports-card-title">{$safeTitle}</h3>
                    <p class="sports-card-desc">{$safeDesc}</p>
                </div>
            </a>
        HTML;
    }

    return <<<HTML
    <section class="sports-section">
        <div class="container">
            <div class="sports-header">
                <div>
                    <h2 class="section-title" style="text-align:left;margin-bottom:8px;">{$title}</h2>
                    <p class="text-muted">{$subtitle}</p>
                </div>
                <span class="sports-live-badge">
                    <span class="live-dot"></span>
                    {$live}
                </span>
            </div>
            <div class="sports-grid">{$cardsHtml}</div>
        </div>
    </section>
    HTML;
}

function renderStaticSportsSection(string $title, string $subtitle, string $live, string $lang): string {
    $sports = [
        ['name' => 'Premier League', 'icon' => '&#9917;', 'desc' => 'England'],
        ['name' => 'La Liga', 'icon' => '&#9917;', 'desc' => 'Spain'],
        ['name' => 'Champions League', 'icon' => '&#127942;', 'desc' => 'UEFA'],
        ['name' => 'NBA', 'icon' => '&#127936;', 'desc' => 'Basketball'],
        ['name' => 'NFL', 'icon' => '&#127944;', 'desc' => 'American Football'],
        ['name' => 'Formula 1', 'icon' => '&#127946;', 'desc' => 'Motorsport'],
    ];

    $cardsHtml = '';
    foreach ($sports as $sport) {
        $cardsHtml .= <<<HTML
            <div class="sports-card sports-card--static">
                <div class="sports-card-img sports-card-placeholder">
                    <span style="font-size:2rem;">{$sport['icon']}</span>
                </div>
                <div class="sports-card-body">
                    <div class="sports-card-meta">
                        <span class="sports-badge">{$sport['desc']}</span>
                    </div>
                    <h3 class="sports-card-title">{$sport['name']}</h3>
                    <p class="sports-card-desc">Live in 4K &bull; Anti-freeze &bull; HD</p>
                </div>
            </div>
        HTML;
    }

    return <<<HTML
    <section class="sports-section">
        <div class="container">
            <div class="sports-header">
                <div>
                    <h2 class="section-title" style="text-align:left;margin-bottom:8px;">{$title}</h2>
                    <p class="text-muted">{$subtitle}</p>
                </div>
                <span class="sports-live-badge">
                    <span class="live-dot"></span>
                    {$live}
                </span>
            </div>
            <div class="sports-grid">{$cardsHtml}</div>
        </div>
    </section>
    HTML;
}
