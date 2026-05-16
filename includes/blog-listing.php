<?php
declare(strict_types=1);

/**
 * Blog Listing Page — Magazine-style layout
 */

function renderBlogListing(array $geo): string {
    $lang = $geo['lang'];
    $dir = trim($geo['dir'], '/');

    $articles = getAllArticles($lang);
    if (empty($articles)) return '<p>No articles found.</p>';

    $ui = [
        'en' => ['hero_title' => 'IPTV Guides &amp; Tutorials', 'hero_sub' => 'Expert installation guides, app tutorials, and tips to get the most from your IPTV service', 'all' => 'All', 'read' => 'Read Article', 'min' => 'min'],
        'fr' => ['hero_title' => 'Guides &amp; Tutoriels IPTV', 'hero_sub' => 'Guides d\'installation, tutoriels apps et conseils pour votre service IPTV', 'all' => 'Tous', 'read' => 'Lire l\'Article', 'min' => 'min'],
        'es' => ['hero_title' => 'Gu&iacute;as y Tutoriales IPTV', 'hero_sub' => 'Gu&iacute;as de instalaci&oacute;n, tutoriales de apps y consejos para tu servicio IPTV', 'all' => 'Todos', 'read' => 'Leer Art&iacute;culo', 'min' => 'min'],
        'de' => ['hero_title' => 'IPTV Anleitungen &amp; Tutorials', 'hero_sub' => 'Installationsanleitungen, App-Tutorials und Tipps f&uuml;r Ihren IPTV-Dienst', 'all' => 'Alle', 'read' => 'Artikel Lesen', 'min' => 'Min'],
        'sv' => ['hero_title' => 'IPTV Guider &amp; Tutorials', 'hero_sub' => 'Installationsguider, app-tutorials och tips f&ouml;r din IPTV-tj&auml;nst', 'all' => 'Alla', 'read' => 'L&auml;s Artikel', 'min' => 'min'],
        'nl' => ['hero_title' => 'IPTV Handleidingen &amp; Tutorials', 'hero_sub' => 'Installatiehandleidingen, app-tutorials en tips voor je IPTV-dienst', 'all' => 'Alle', 'read' => 'Lees Artikel', 'min' => 'min'],
    ];
    $t = $ui[$lang] ?? $ui['en'];

    // Featured article (first/newest)
    $featured = $articles[0];
    $featSlug = $featured['slugs'][$lang];
    $featCat = BLOG_CATEGORIES[$featured['category']][$lang] ?? $featured['category'];
    $featTitle = htmlspecialchars($featured['title'], ENT_QUOTES, 'UTF-8');
    $featDesc = htmlspecialchars($featured['description'], ENT_QUOTES, 'UTF-8');

    // Category pills
    $categories = [];
    foreach ($articles as $a) {
        $categories[$a['category']] = true;
    }
    $pills = '<button class="blog-pill blog-pill--active" data-cat="all">' . $t['all'] . '</button>';
    foreach (array_keys($categories) as $catKey) {
        $catLabel = BLOG_CATEGORIES[$catKey][$lang] ?? $catKey;
        $pills .= '<button class="blog-pill" data-cat="' . $catKey . '">' . $catLabel . '</button>';
    }

    // Grid cards (skip first = featured)
    $gridCards = '';
    foreach (array_slice($articles, 1) as $a) {
        $aSlug = $a['slugs'][$lang];
        $aCat = BLOG_CATEGORIES[$a['category']][$lang] ?? $a['category'];
        $aTitle = htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8');
        $aDesc = isset($a['description']) ? htmlspecialchars(mb_substr(strip_tags($a['description']), 0, 120) . '...', ENT_QUOTES, 'UTF-8') : '';
        $gridCards .= <<<HTML
        <a href="/{$dir}/blog/{$aSlug}" class="blog-list-card" data-category="{$a['category']}">
            <div class="blog-list-gradient" style="background:{$a['gradient']};">
                <span class="blog-list-cat">{$aCat}</span>
            </div>
            <div class="blog-list-body">
                <h3>{$aTitle}</h3>
                <p>{$aDesc}</p>
                <div class="blog-list-footer">
                    <span class="blog-meta">{$a['reading_time']} {$t['min']}</span>
                    <span class="blog-read-link">{$t['read']} &rarr;</span>
                </div>
            </div>
        </a>
HTML;
    }

    return <<<HTML
    <main>
        <!-- Blog Hero -->
        <section class="blog-listing-hero">
            <div class="container">
                <h1>{$t['hero_title']}</h1>
                <p>{$t['hero_sub']}</p>
            </div>
        </section>

        <!-- Featured Article -->
        <section class="container" style="margin-top:-40px; position:relative; z-index:2;">
            <a href="/{$dir}/blog/{$featSlug}" class="blog-featured">
                <div class="blog-featured-gradient" style="background:{$featured['gradient']};">
                    <span class="blog-badge blog-badge--primary">{$featCat}</span>
                </div>
                <div class="blog-featured-body">
                    <h2>{$featTitle}</h2>
                    <p>{$featDesc}</p>
                    <div class="blog-list-footer">
                        <span class="blog-meta">{$featured['date']} &bull; {$featured['reading_time']} {$t['min']}</span>
                        <span class="blog-read-link">{$t['read']} &rarr;</span>
                    </div>
                </div>
            </a>
        </section>

        <!-- Category Filter -->
        <section class="container" style="padding:40px 0 0;">
            <div class="blog-pills">{$pills}</div>
        </section>

        <!-- Articles Grid -->
        <section class="container" style="padding:24px 0 80px;">
            <div class="blog-list-grid" id="blogGrid">{$gridCards}</div>
        </section>

        <!-- Filter Script -->
        <script>
        document.querySelectorAll('.blog-pill').forEach(function(btn){
            btn.addEventListener('click',function(){
                document.querySelectorAll('.blog-pill').forEach(function(b){b.classList.remove('blog-pill--active')});
                this.classList.add('blog-pill--active');
                var cat=this.dataset.cat;
                document.querySelectorAll('.blog-list-card').forEach(function(card){
                    card.style.display=(cat==='all'||card.dataset.category===cat)?'':'none';
                });
            });
        });
        </script>
    </main>
HTML;
}
