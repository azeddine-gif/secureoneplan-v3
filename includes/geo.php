<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Detect country from URL path or Cloudflare header.
 * URL path takes priority (explicit user choice).
 */
function detectGeoFromPath(string $uri): ?string {
    $dirMap = [];
    foreach (GEO_CONFIG as $code => $cfg) {
        $dir = trim($cfg['dir'], '/');
        $dirMap[$dir] = $code;
    }

    $segments = explode('/', trim($uri, '/'));
    $first = $segments[0] ?? '';

    return $dirMap[$first] ?? null;
}

function resolveGeo(string $uri): array {
    // 1. Check URL path first
    $pathCountry = detectGeoFromPath($uri);
    if ($pathCountry) {
        return GEO_CONFIG[$pathCountry];
    }

    // 2. Fall back to Cloudflare geo header
    return getGeoConfig();
}

function getLanguageFromGeo(array $geo): string {
    return $geo['lang'];
}

function getCurrencyFromGeo(array $geo): array {
    $cat = $geo['cat'];
    return [
        'cat' => $cat,
        'currency' => $geo['currency'],
        'symbol' => $geo['symbol'],
        'prices' => PRICING[$cat],
    ];
}
