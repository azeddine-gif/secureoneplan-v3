<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/schema.php';

function renderHead(array $meta = []): string {
    $title = htmlspecialchars($meta['title'] ?? SITE_NAME . ' - Premium IPTV Streaming 2026', ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($meta['description'] ?? 'Premium IPTV subscription with 40,000+ channels in 4K. Anti-freeze technology, VOD library, multi-device support. Best IPTV service ' . SITE_YEAR . '.', ENT_QUOTES, 'UTF-8');
    $canonical = htmlspecialchars($meta['canonical'] ?? SITE_URL, ENT_QUOTES, 'UTF-8');
    $lang = $meta['lang'] ?? 'en';
    $ogImage = htmlspecialchars($meta['og_image'] ?? SITE_URL . '/assets/img/og-default.webp', ENT_QUOTES, 'UTF-8');

    // Hreflang matrix
    $hreflang = '';
    foreach (GEO_CONFIG as $code => $cfg) {
        $hrefUrl = SITE_URL . $cfg['dir'];
        $hreflang .= "    <link rel=\"alternate\" hreflang=\"{$cfg['lang']}\" href=\"{$hrefUrl}\" />\n";
    }
    $hreflang .= '    <link rel="alternate" hreflang="x-default" href="' . SITE_URL . '/" />';

    // Dynamic Schema generation
    $pageType = $meta['page_type'] ?? 'home';
    $geo = $meta['geo'] ?? null;
    $schemaOutput = '';
    if ($geo) {
        if ($pageType === 'home') {
            $schemaOutput = renderHomePageSchema($meta, $geo);
        } elseif ($pageType === 'reseller') {
            $schemaOutput = renderResellerPageSchema($meta, $geo);
        } elseif ($pageType === 'blog') {
            $schemaOutput = renderBlogPageSchema($meta, $geo, $meta['article_title'] ?? '', $meta['date_published'] ?? '');
        }
    }
    if (!$schemaOutput) {
        // Fallback basic Organization schema
        $schemaOutput = '<script type="application/ld+json">' . renderSchemaOrganization() . '</script>';
    }

    $keywords = htmlspecialchars($meta['keywords'] ?? 'IPTV, Premium IPTV, IPTV Subscription, Best IPTV ' . SITE_YEAR . ', 4K Streaming, SecureOnePlan, IPTV Reseller', ENT_QUOTES, 'UTF-8');

    return <<<HTML
<!DOCTYPE html>
<html lang="{$lang}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <meta name="description" content="{$description}">
    <meta name="keywords" content="{$keywords}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-image-preview:large, max-snippet:-1">
    <meta name="bingbot" content="index, follow">
    <link rel="canonical" href="{$canonical}">

    <!-- Hreflang Matrix -->
{$hreflang}

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{$title}">
    <meta property="og:description" content="{$description}">
    <meta property="og:image" content="{$ogImage}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{$canonical}">
    <meta property="og:site_name" content="SecureOnePlan">
    <meta property="og:locale" content="{$lang}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{$title}">
    <meta name="twitter:description" content="{$description}">
    <meta name="twitter:image" content="{$ogImage}">

    <!-- Performance: Resource Hints (replaces AMP — better for Core Web Vitals) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="dns-prefetch" href="https://wa.me">
    <link rel="dns-prefetch" href="https://images.unsplash.com">
    <meta http-equiv="x-dns-prefetch-control" content="on">

    <!-- Styles (Inline Critical CSS for Lighthouse 100) -->
    <style>
        :root {
            --bg: #0a0a0a;
            --accent: #007AFF;
            --accent-glow: rgba(0, 122, 255, 0.3);
            --text: #f5f5f7;
            --text-muted: #86868b;
            --card-bg: rgba(255, 255, 255, 0.05);
            --card-border: rgba(255, 255, 255, 0.1);
            --glass-bg: rgba(255, 255, 255, 0.08);
            --radius: 16px;
            --radius-sm: 8px;
            --font: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', system-ui, sans-serif;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; width: 100%; }

        /* ─── Navigation ─── */
        .nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--card-border);
        }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .nav-logo { font-size: 1.25rem; font-weight: 700; color: var(--text); text-decoration: none; letter-spacing: -0.02em; }
        .nav-logo span { color: var(--accent); }
        .nav-links { display: flex; gap: 32px; list-style: none; }
        .nav-links a { color: var(--text-muted); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover { color: var(--text); }
        .nav-cta {
            background: var(--accent); color: #fff; padding: 8px 20px;
            border-radius: 20px; text-decoration: none; font-size: 0.875rem; font-weight: 600;
            transition: opacity 0.2s;
        }
        .nav-cta:hover { opacity: 0.85; }

        /* Mobile Nav */
        .nav-toggle { display: none; background: none; border: none; color: var(--text); cursor: pointer; padding: 8px; }
        @media (max-width: 768px) {
            .nav-links, .nav-cta { display: none; }
            .nav-toggle { display: block; }
            .nav-links.active {
                display: flex; flex-direction: column; position: absolute; top: 64px; left: 0; right: 0;
                background: rgba(10,10,10,0.98); padding: 20px 24px; gap: 12px;
                backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
                border-bottom: 1px solid var(--card-border);
            }
            .nav-links.active a { font-size: 1rem; padding: 8px 0; }
        }

        /* ─── Hero ─── */
        .hero {
            padding: 140px 0 80px;
            text-align: center;
            background: radial-gradient(ellipse at 50% 0%, rgba(0,122,255,0.08) 0%, transparent 70%);
        }
        .hero h1 { font-size: clamp(1.75rem, 6vw, 4.5rem); font-weight: 800; letter-spacing: -0.03em; line-height: 1.1; margin-bottom: 20px; word-break: break-word; }
        .hero h1 span { background: linear-gradient(135deg, var(--accent), #5ac8fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero p { font-size: clamp(1rem, 3vw, 1.25rem); color: var(--text-muted); max-width: 600px; margin: 0 auto 40px; }
        .hero-cta {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--accent); color: #fff; padding: 16px 32px;
            border-radius: 30px; text-decoration: none; font-size: 1.1rem; font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 0 30px var(--accent-glow);
        }
        .hero-cta:hover { transform: translateY(-2px); box-shadow: 0 0 50px var(--accent-glow); }

        /* ─── Section Titles ─── */
        .section-title { font-size: clamp(1.75rem, 4vw, 2.5rem); font-weight: 700; text-align: center; margin-bottom: 48px; letter-spacing: -0.02em; }

        /* ─── Pricing Cards (Glassmorphism) ─── */
        .pricing-section { padding: 80px 0; }
        .pricing-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
        .pricing-card {
            position: relative;
            background: var(--glass-bg);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            padding: 32px 24px;
            text-align: center;
            transition: transform 0.3s, border-color 0.3s;
        }
        .pricing-card:hover { transform: translateY(-4px); border-color: var(--accent); }
        .pricing-card--popular { border-color: var(--accent); box-shadow: 0 0 40px var(--accent-glow); }
        .popular-badge {
            position: absolute; top: -12px; left: 50%; transform: translateX(-50%);
            background: var(--accent); color: #fff; padding: 4px 16px;
            border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;
        }
        .pricing-period { font-size: 1.1rem; font-weight: 600; margin-bottom: 16px; color: var(--text-muted); }
        .pricing-price { font-size: 3rem; font-weight: 800; margin-bottom: 24px; letter-spacing: -0.03em; }
        .pricing-features { list-style: none; margin-bottom: 32px; text-align: left; }
        .pricing-features li { display: flex; align-items: center; gap: 10px; padding: 8px 0; font-size: 0.9rem; color: var(--text-muted); border-bottom: 1px solid rgba(255,255,255,0.05); }

        /* ─── WhatsApp Button ─── */
        .whatsapp-btn {
            display: inline-flex; align-items: center; gap: 8px;
            background: #25D366; color: #fff; padding: 14px 28px;
            border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 0.95rem;
            transition: transform 0.2s, box-shadow 0.2s; width: 100%; justify-content: center;
        }
        .whatsapp-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 20px rgba(37, 211, 102, 0.3); }

        /* ─── Bridge Banner (Legacy Content) ─── */
        .bridge-banner {
            background: linear-gradient(135deg, rgba(0,122,255,0.1), rgba(0,122,255,0.05));
            border: 1px solid rgba(0,122,255,0.2);
            border-radius: var(--radius);
            padding: 20px 28px;
            margin: 24px 0;
            font-size: 0.95rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* ─── Features Grid ─── */
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; padding: 60px 0; }
        .feature-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            padding: 24px;
            transition: border-color 0.2s;
        }
        .feature-card:hover { border-color: var(--accent); }
        .feature-card h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 8px; }
        .feature-card p { font-size: 0.9rem; color: var(--text-muted); }

        /* ─── Footer ─── */
        .footer {
            border-top: 1px solid var(--card-border);
            padding: 48px 0;
            margin-top: 80px;
        }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 32px; }
        .footer-col h4 { font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 16px; color: var(--text); }
        .footer-col a { display: block; color: var(--text-muted); text-decoration: none; font-size: 0.875rem; padding: 4px 0; transition: color 0.2s; }
        .footer-col a:hover { color: var(--accent); }
        .footer-payments {
            display: flex; justify-content: center; gap: 12px; padding-top: 28px; margin-top: 28px;
            border-top: 1px solid var(--card-border); opacity: 0.6; flex-wrap: wrap;
        }
        .footer-payments svg { transition: opacity 0.2s; }
        .footer-payments svg:hover { opacity: 1; }
        .footer-bottom { text-align: center; padding-top: 16px; margin-top: 0; color: var(--text-muted); font-size: 0.8rem; }

        /* ─── Blog Cards (home page) ─── */
        .blog-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; padding: 40px 0; }
        .blog-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: var(--radius); overflow: hidden; transition: transform 0.2s, border-color 0.2s;
        }
        .blog-card:hover { transform: translateY(-2px); border-color: var(--accent); }
        .blog-card-body { padding: 24px; }
        .blog-card h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 8px; }
        .blog-card p { font-size: 0.875rem; color: var(--text-muted); }

        /* ─── Blog Listing Page ─── */
        .blog-listing-hero {
            padding: 140px 0 80px; text-align: center;
            background: radial-gradient(ellipse at 50% 0%, rgba(0,122,255,0.12) 0%, transparent 70%);
        }
        .blog-listing-hero h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 16px; }
        .blog-listing-hero p { font-size: 1.1rem; color: var(--text-muted); max-width: 600px; margin: 0 auto; }
        .blog-featured {
            display: grid; grid-template-columns: 1fr 1fr; background: var(--card-bg);
            border: 1px solid var(--card-border); border-radius: var(--radius); overflow: hidden;
            text-decoration: none; color: var(--text); transition: transform 0.3s, border-color 0.3s;
        }
        .blog-featured:hover { transform: translateY(-4px); border-color: var(--accent); }
        .blog-featured-gradient { min-height: 280px; display: flex; align-items: flex-start; padding: 24px; }
        .blog-featured-body { padding: 32px; display: flex; flex-direction: column; justify-content: center; }
        .blog-featured-body h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 12px; line-height: 1.3; }
        .blog-featured-body p { color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 16px; }
        .blog-pills { display: flex; gap: 8px; flex-wrap: wrap; }
        .blog-pill {
            background: var(--card-bg); border: 1px solid var(--card-border); color: var(--text-muted);
            padding: 8px 20px; border-radius: 30px; font-size: 0.85rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s; font-family: var(--font);
        }
        .blog-pill:hover { border-color: var(--accent); color: var(--text); }
        .blog-pill--active { background: var(--accent); border-color: var(--accent); color: #fff; }
        .blog-list-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; }
        .blog-list-card {
            background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius);
            overflow: hidden; text-decoration: none; color: var(--text);
            transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s; display: flex; flex-direction: column;
        }
        .blog-list-card:hover { transform: translateY(-4px); border-color: var(--accent); box-shadow: 0 12px 40px rgba(0,0,0,0.2); }
        .blog-list-gradient { height: 160px; display: flex; align-items: flex-start; padding: 16px; position: relative; }
        .blog-list-cat {
            background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); color: #fff;
            padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        .blog-list-body { padding: 24px; flex: 1; display: flex; flex-direction: column; }
        .blog-list-body h3 { font-size: 1.05rem; font-weight: 600; line-height: 1.4; margin-bottom: 8px; }
        .blog-list-body p { font-size: 0.85rem; color: var(--text-muted); line-height: 1.5; flex: 1; }
        .blog-list-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; }
        .blog-meta { font-size: 0.75rem; color: var(--text-muted); }
        .blog-read-link { font-size: 0.85rem; color: var(--accent); font-weight: 600; }

        /* ─── Blog Article Page ─── */
        .blog-progress {
            position: fixed; top: 0; left: 0; height: 3px; width: 0;
            background: var(--accent); z-index: 200; transition: width 0.1s;
        }
        .blog-breadcrumbs {
            padding: 90px 0 0; font-size: 0.8rem;
        }
        .blog-breadcrumbs .container { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .blog-breadcrumbs a { color: var(--text-muted); text-decoration: none; }
        .blog-breadcrumbs a:hover { color: var(--accent); }
        .blog-breadcrumbs span { color: var(--text); }
        .blog-breadcrumbs svg { color: var(--text-muted); flex-shrink: 0; }
        .blog-hero { padding: 40px 0 48px; text-align: center; }
        .blog-hero-badges { display: flex; gap: 8px; justify-content: center; margin-bottom: 20px; flex-wrap: wrap; }
        .blog-badge { padding: 5px 14px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        .blog-badge--primary { background: var(--accent); color: #fff; }
        .blog-badge--outline { background: var(--card-bg); color: var(--text-muted); border: 1px solid var(--card-border); }
        .blog-hero h1 { font-size: clamp(1.75rem, 4.5vw, 2.75rem); font-weight: 800; letter-spacing: -0.03em; line-height: 1.15; max-width: 800px; margin: 0 auto; }
        .blog-hero-meta { color: var(--text-muted); font-size: 0.85rem; margin-top: 16px; }
        .blog-layout { display: grid; grid-template-columns: 240px 1fr; gap: 48px; max-width: 1100px; padding-bottom: 60px; }
        .blog-sidebar { position: sticky; top: 80px; align-self: start; }
        .blog-toc {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: var(--radius); padding: 20px;
        }
        .blog-toc h4 { font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; color: var(--text-muted); }
        .blog-toc ol { list-style: none; padding: 0; counter-reset: toc; }
        .blog-toc li { counter-increment: toc; }
        .blog-toc li a {
            display: flex; align-items: flex-start; gap: 8px; padding: 6px 0; font-size: 0.82rem;
            color: var(--text-muted); text-decoration: none; transition: color 0.2s; line-height: 1.4;
        }
        .blog-toc li a::before { content: counter(toc) "."; color: var(--accent); font-weight: 600; flex-shrink: 0; }
        .blog-toc li a:hover { color: var(--accent); }
        .blog-sidebar-cta {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            background: #25D366; color: #fff; padding: 12px 16px;
            border-radius: var(--radius-sm); text-decoration: none; font-weight: 600; font-size: 0.85rem;
            margin-top: 16px; transition: transform 0.2s; text-align: center;
        }
        .blog-sidebar-cta:hover { transform: translateY(-2px); }
        .blog-article { max-width: 720px; }
        .blog-section { margin-bottom: 40px; }
        .blog-section h2 { font-size: 1.4rem; font-weight: 700; margin-bottom: 16px; letter-spacing: -0.01em; }
        .blog-section h3 { font-size: 1.1rem; font-weight: 600; margin: 24px 0 8px; }
        .blog-section p { color: var(--text-muted); line-height: 1.85; margin-bottom: 14px; font-size: 0.95rem; }
        .blog-section ul, .blog-section ol { color: var(--text-muted); padding-left: 20px; margin-bottom: 16px; line-height: 1.8; }
        .blog-section li { margin-bottom: 6px; font-size: 0.95rem; }
        .blog-section strong { color: var(--text); }
        .blog-section .blog-step {
            display: flex; gap: 16px; margin-bottom: 20px; align-items: flex-start;
        }
        .blog-step-num {
            min-width: 36px; height: 36px; background: var(--accent); border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.95rem; flex-shrink: 0;
        }
        .blog-step-body h3 { margin-top: 0; }
        .blog-info-box {
            background: rgba(0,122,255,0.08); border: 1px solid rgba(0,122,255,0.2);
            border-radius: var(--radius-sm); padding: 16px 20px; margin: 16px 0; font-size: 0.9rem; color: var(--text-muted);
        }
        .blog-warn-box {
            background: rgba(255,165,0,0.08); border: 1px solid rgba(255,165,0,0.2);
            border-radius: var(--radius-sm); padding: 16px 20px; margin: 16px 0; font-size: 0.9rem; color: var(--text-muted);
        }
        .blog-app-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: var(--radius-sm); padding: 20px; margin-bottom: 12px;
        }
        .blog-app-card h4 { font-size: 1rem; font-weight: 600; margin-bottom: 6px; color: var(--text); }
        .blog-app-card p { margin-bottom: 6px; }
        .blog-app-card .blog-meta { color: var(--accent); }
        .blog-cta-banner {
            background: linear-gradient(135deg, rgba(0,122,255,0.1), rgba(0,122,255,0.05));
            border: 1px solid rgba(0,122,255,0.2); border-radius: var(--radius);
            padding: 40px; text-align: center; margin-top: 32px;
        }
        .blog-cta-banner h3 { font-size: 1.3rem; font-weight: 700; margin-bottom: 8px; }
        .blog-related-section { padding: 48px 0 80px; }
        .blog-related-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .blog-related-card {
            background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--radius);
            overflow: hidden; text-decoration: none; color: var(--text); transition: transform 0.2s, border-color 0.2s;
        }
        .blog-related-card:hover { transform: translateY(-3px); border-color: var(--accent); }
        .blog-related-gradient { height: 120px; display: flex; align-items: center; justify-content: center; }
        .blog-related-gradient span { color: #fff; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .blog-related-body { padding: 16px; }
        .blog-related-body h3 { font-size: 0.95rem; font-weight: 600; margin-bottom: 8px; line-height: 1.4; }

        @media (max-width: 900px) {
            .blog-layout { grid-template-columns: 1fr; gap: 0; }
            .blog-sidebar { position: static; margin-bottom: 32px; }
            .blog-featured { grid-template-columns: 1fr; }
            .blog-featured-gradient { min-height: 180px; }
            .blog-featured-body { padding: 24px; }
        }
        @media (max-width: 768px) {
            .blog-listing-hero { padding: 110px 0 60px; }
            .blog-listing-hero h1 { font-size: 1.75rem; }
            .blog-list-grid { grid-template-columns: 1fr; gap: 16px; }
            .blog-list-gradient { height: 130px; }
            .blog-list-body { padding: 16px; }
            .blog-pills { overflow-x: auto; flex-wrap: nowrap; -webkit-overflow-scrolling: touch; padding-bottom: 4px; }
            .blog-pill { flex-shrink: 0; }
            .blog-hero h1 { font-size: 1.5rem; }
            .blog-section h2 { font-size: 1.2rem; }
            .blog-related-grid { grid-template-columns: 1fr; }
        }

        /* ─── TV Showcase ─── */
        .tv-showcase { padding: 80px 0; text-align: center; overflow: hidden; }
        .tv-frame {
            position: relative; max-width: 900px; margin: 0 auto;
            background: #111; border-radius: 16px;
            border: 4px solid #222; padding: 6px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.05);
        }
        .tv-screen {
            position: relative; width: 100%;
            border-radius: 10px; overflow: hidden;
            background: #000;
        }
        .tv-screen img {
            width: 100%; height: auto; display: block;
            object-fit: contain;
        }
        .tv-stand {
            width: 200px; height: 6px; margin: 0 auto;
            background: linear-gradient(to bottom, #333, #1a1a1a);
            border-radius: 0 0 4px 4px;
        }
        .tv-base {
            width: 300px; height: 4px; margin: 0 auto;
            background: linear-gradient(to bottom, #2a2a2a, #111);
            border-radius: 0 0 8px 8px;
        }
        .tv-reflection {
            position: absolute; top: 0; left: 0; right: 0; height: 40%;
            background: linear-gradient(180deg, rgba(255,255,255,0.03) 0%, transparent 100%);
            pointer-events: none; border-radius: 10px 10px 0 0; z-index: 3;
        }
        .tv-devices {
            display: flex; justify-content: center; gap: 32px; margin-top: 40px; flex-wrap: wrap;
        }
        .tv-device-tag {
            display: flex; align-items: center; gap: 8px;
            color: var(--text-muted); font-size: 0.9rem; font-weight: 500;
        }
        .tv-device-tag svg { color: var(--accent); }
        @media (max-width: 768px) {
            .tv-showcase { padding: 48px 0; }
            .tv-frame { border-radius: 10px; border-width: 3px; padding: 4px; }
            .tv-screen { border-radius: 7px; }
            .tv-stand { width: 120px; }
            .tv-base { width: 180px; }
            .tv-devices { gap: 16px; margin-top: 24px; }
            .tv-device-tag { font-size: 0.8rem; }
        }

        /* ─── User Tabs ─── */
        .user-tabs { display: flex; justify-content: center; gap: 8px; margin-bottom: 40px; }
        .user-tab {
            background: var(--card-bg); border: 1px solid var(--card-border); color: var(--text-muted);
            padding: 10px 24px; border-radius: 30px; font-size: 0.9rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
        }
        .user-tab:hover { border-color: var(--accent); color: var(--text); }
        .user-tab.active { background: var(--accent); border-color: var(--accent); color: #fff; }

        /* ─── Stats Bar ─── */
        .stats-bar {
            background: var(--glass-bg);
            border-top: 1px solid var(--card-border); border-bottom: 1px solid var(--card-border);
            padding: 48px 0; margin: 0;
        }
        .stats-grid {
            display: flex; justify-content: space-around; align-items: center; flex-wrap: wrap; gap: 32px;
        }
        .stat-item { text-align: center; display: flex; align-items: center; gap: 14px; }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 50%;
            background: rgba(0,122,255,0.1); border: 1px solid rgba(0,122,255,0.2);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .stat-icon svg { width: 24px; height: 24px; fill: var(--accent); }
        .stat-number { font-size: 2rem; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-label { font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }

        /* ─── Testimonials ─── */
        .testimonials-section { padding: 80px 0; }
        .testimonials-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
        .testimonial-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: var(--radius); overflow: hidden; transition: transform 0.2s;
        }
        .testimonial-card:hover { transform: translateY(-2px); }
        .testimonial-img { width: 100%; height: auto; object-fit: contain; display: block; background: #111; }
        .testimonial-body { padding: 20px; }
        .testimonial-stars { color: #f5a623; font-size: 1rem; margin-bottom: 8px; letter-spacing: 2px; }
        .testimonial-text { font-size: 0.9rem; color: var(--text-muted); line-height: 1.6; font-style: italic; }
        .testimonial-author { margin-top: 12px; font-size: 0.8rem; font-weight: 600; color: var(--text); }

        /* ─── Sports RSS Section ─── */
        .sports-section { padding: 80px 0; }
        .sports-header {
            display: flex; justify-content: space-between; align-items: flex-start;
            margin-bottom: 32px; flex-wrap: wrap; gap: 16px;
        }
        .sports-live-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(230, 57, 70, 0.15); color: #e63946;
            padding: 8px 16px; border-radius: 30px; font-size: 0.75rem;
            font-weight: 700; letter-spacing: 0.05em; white-space: nowrap;
        }
        .live-dot {
            width: 8px; height: 8px; background: #e63946; border-radius: 50%;
            display: inline-block; animation: livePulse 1.5s infinite;
        }
        @keyframes livePulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        .sports-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;
        }
        .sports-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: var(--radius); overflow: hidden; text-decoration: none;
            color: var(--text); transition: transform 0.2s, border-color 0.2s;
            display: block;
        }
        .sports-card:hover { transform: translateY(-3px); border-color: var(--accent); }
        .sports-card--static { cursor: default; }
        .sports-card-img {
            width: 100%; height: 160px; object-fit: cover; display: block;
            background: linear-gradient(135deg, #1a1a2e, #16213e);
        }
        .sports-card-placeholder {
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; font-weight: 700; color: var(--accent);
        }
        .sports-card-body { padding: 16px; }
        .sports-card-meta { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }
        .sports-badge {
            background: rgba(0,122,255,0.15); color: var(--accent);
            padding: 2px 10px; border-radius: 20px; font-size: 0.7rem;
            font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em;
        }
        .sports-source { font-size: 0.7rem; color: var(--text-muted); }
        .sports-card-title {
            font-size: 0.95rem; font-weight: 600; line-height: 1.3;
            margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
        }
        .sports-card-desc {
            font-size: 0.8rem; color: var(--text-muted); line-height: 1.5;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
        }

        /* ─── Sticky WhatsApp Floating Button ─── */
        .wa-sticky {
            position: fixed; bottom: 24px; right: 24px; z-index: 99;
            background: #25D366; color: #fff; width: 60px; height: 60px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            text-decoration: none; transition: transform 0.2s, box-shadow 0.2s;
            animation: waPulse 2s infinite;
        }
        .wa-sticky:hover { transform: scale(1.1); box-shadow: 0 6px 30px rgba(37, 211, 102, 0.5); }
        .wa-sticky svg { width: 32px; height: 32px; }
        @keyframes waPulse {
            0%, 100% { box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4); }
            50% { box-shadow: 0 4px 30px rgba(37, 211, 102, 0.6); }
        }

        /* ─── Logo Marquee ─── */
        .marquee-section { padding: 32px 0; overflow: hidden; }
        .marquee-label {
            text-align: center; font-size: 0.75rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.1em; color: var(--text-muted); margin-bottom: 20px;
        }
        .marquee-track {
            display: flex; width: max-content;
            animation: marqueeScroll 35s linear infinite;
        }
        .marquee-track:hover { animation-play-state: paused; }
        .marquee-set {
            display: flex; align-items: center; gap: 48px; padding: 0 24px;
        }
        .marquee-logo {
            font-family: var(--font); font-weight: 800; font-size: 1.1rem;
            color: rgba(255,255,255,0.35); white-space: nowrap; letter-spacing: -0.02em;
            transition: color 0.3s; user-select: none; flex-shrink: 0;
        }
        .marquee-logo:hover { color: rgba(255,255,255,0.7); }
        .marquee-logo svg { height: 22px; width: auto; display: block; }
        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-devices .marquee-track { animation-duration: 30s; }
        .marquee-device {
            display: flex; align-items: center; gap: 10px; flex-shrink: 0;
            color: rgba(255,255,255,0.35); font-size: 0.9rem; font-weight: 600;
            white-space: nowrap; transition: color 0.3s;
        }
        .marquee-device:hover { color: rgba(255,255,255,0.7); }
        .marquee-device svg { width: 28px; height: 28px; flex-shrink: 0; opacity: 0.5; }
        .marquee-divider {
            width: 1px; height: 32px; background: rgba(255,255,255,0.08); flex-shrink: 0;
        }
        @media (max-width: 768px) {
            .marquee-section { padding: 20px 0; }
            .marquee-set { gap: 32px; }
            .marquee-logo { font-size: 0.95rem; }
            .marquee-device { font-size: 0.8rem; gap: 6px; }
            .marquee-device svg { width: 22px; height: 22px; }
            .marquee-divider { height: 24px; }
        }

        /* ─── Utility ─── */
        .text-accent { color: var(--accent); }
        .text-muted { color: var(--text-muted); }
        .mt-4 { margin-top: 1rem; }
        .mt-8 { margin-top: 2rem; }
        .mb-4 { margin-bottom: 1rem; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); border: 0; }

        /* ─── Mobile Responsive ─── */
        @media (max-width: 768px) {
            .container { padding: 0 16px; }
            .hero { padding: 100px 0 48px; }
            .hero h1 { margin-bottom: 16px; }
            .hero p { margin-bottom: 28px; }
            .hero-cta { padding: 14px 28px; font-size: 1rem; width: 100%; justify-content: center; max-width: 320px; }
            .section-title { font-size: 1.5rem; margin-bottom: 32px; }
            .pricing-section { padding: 48px 0; }
            .pricing-grid { grid-template-columns: 1fr; gap: 16px; }
            .pricing-card { padding: 28px 20px; }
            .pricing-price { font-size: 2.25rem; }
            .features-grid { grid-template-columns: 1fr; gap: 12px; padding: 40px 0; }
            .feature-card { padding: 20px; }
            .feature-card h3 { font-size: 1rem; }
            .blog-grid { grid-template-columns: 1fr; gap: 16px; }
            .blog-card-body { padding: 16px; }
            .bridge-banner { padding: 16px; font-size: 0.875rem; flex-direction: column; text-align: center; }
            .footer { padding: 32px 0; margin-top: 48px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 24px; }
            .footer-bottom { font-size: 0.75rem; padding-top: 24px; margin-top: 24px; }
            .whatsapp-btn { padding: 12px 20px; font-size: 0.9rem; }
            .user-tabs { gap: 6px; margin-bottom: 24px; }
            .user-tab { padding: 8px 16px; font-size: 0.8rem; }
            .stats-bar { padding: 32px 0; }
            .stats-grid { gap: 20px; }
            .stat-icon { width: 44px; height: 44px; }
            .stat-icon svg { width: 20px; height: 20px; }
            .stat-number { font-size: 1.4rem; }
            .stat-label { font-size: 0.75rem; }
            .testimonials-section { padding: 48px 0; }
            .testimonials-grid { grid-template-columns: 1fr; gap: 16px; }
            .wa-sticky { width: 52px; height: 52px; bottom: 16px; right: 16px; }
            .wa-sticky svg { width: 28px; height: 28px; }
            .sports-section { padding: 48px 0; }
            .sports-grid { grid-template-columns: 1fr; gap: 16px; }
            .sports-card-img { height: 140px; }
            .sports-header { flex-direction: column; }
        }

        @media (max-width: 480px) {
            .container { padding: 0 12px; }
            .hero { padding: 88px 0 40px; }
            .hero-cta { max-width: 100%; }
            .nav-inner { height: 56px; }
            .nav-logo { font-size: 1.1rem; }
            .pricing-card { padding: 24px 16px; }
            .pricing-price { font-size: 2rem; margin-bottom: 16px; }
            .pricing-features li { font-size: 0.825rem; padding: 6px 0; }
            .footer-grid { grid-template-columns: 1fr; gap: 20px; }
            .stats-grid { justify-content: center; }
            .stat-item { flex: 0 0 45%; justify-content: center; }
        }
    </style>

    <!-- JSON-LD Schema -->
    {$schemaOutput}
</head>
HTML;
}
