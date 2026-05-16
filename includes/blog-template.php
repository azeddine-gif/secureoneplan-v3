<?php
declare(strict_types=1);

/**
 * Blog Article Template — Premium article renderer
 * Features: breadcrumbs, TOC, progress bar, related articles, schema
 */

function renderBlogArticle(array $article, array $content, array $geo): string {
    $lang = $geo['lang'];
    $dir = trim($geo['dir'], '/');
    $slug = $article['slugs'][$lang];
    $cat = BLOG_CATEGORIES[$article['category']][$lang] ?? $article['category'];
    $date = $article['date'];
    $readTime = $article['reading_time'];
    $canonical = SITE_URL . "/{$dir}/blog/{$slug}";

    $title = htmlspecialchars($content['title'], ENT_QUOTES, 'UTF-8');
    $h1 = $content['h1'];
    $desc = htmlspecialchars($content['description'], ENT_QUOTES, 'UTF-8');

    // Breadcrumb labels
    $homeLabel = ['en'=>'Home','fr'=>'Accueil','es'=>'Inicio','de'=>'Startseite','sv'=>'Hem','nl'=>'Home'][$lang] ?? 'Home';
    $blogLabel = 'Blog';
    $minLabel = ['en'=>'min read','fr'=>'min de lecture','es'=>'min de lectura','de'=>'Min. Lesezeit','sv'=>'min l&auml;sning','nl'=>'min leestijd'][$lang] ?? 'min read';
    $tocLabel = ['en'=>'Table of Contents','fr'=>'Table des Mati&egrave;res','es'=>'&Iacute;ndice','de'=>'Inhaltsverzeichnis','sv'=>'Inneh&aring;ll','nl'=>'Inhoudsopgave'][$lang] ?? 'Table of Contents';
    $relatedLabel = ['en'=>'Related Articles','fr'=>'Articles Associ&eacute;s','es'=>'Art&iacute;culos Relacionados','de'=>'Verwandte Artikel','sv'=>'Relaterade Artiklar','nl'=>'Gerelateerde Artikelen'][$lang] ?? 'Related Articles';
    $ctaText = ['en'=>'Get Free 24h Trial','fr'=>'Essai Gratuit 24h','es'=>'Prueba Gratis 24h','de'=>'24h Gratis-Test','sv'=>'Gratis 24h Test','nl'=>'Gratis 24u Proefperiode'][$lang] ?? 'Get Free Trial';
    $updatedLabel = ['en'=>'Updated','fr'=>'Mis &agrave; jour le','es'=>'Actualizado','de'=>'Aktualisiert','sv'=>'Uppdaterad','nl'=>'Bijgewerkt'][$lang] ?? 'Updated';

    $ctaLink = htmlspecialchars(buildWhatsAppLink('Blog', $content['title'], $geo['name'] ?? ''), ENT_QUOTES, 'UTF-8');

    // Table of Contents HTML
    $tocHtml = '';
    if (!empty($content['toc'])) {
        foreach ($content['toc'] as $item) {
            $tocHtml .= '<li><a href="#' . $item[0] . '">' . $item[1] . '</a></li>';
        }
    }

    // Content sections HTML
    $sectionsHtml = '';
    if (!empty($content['sections'])) {
        foreach ($content['sections'] as $section) {
            $sectionsHtml .= '<section id="' . $section['id'] . '" class="blog-section">';
            $sectionsHtml .= '<h2>' . $section['heading'] . '</h2>';
            $sectionsHtml .= $section['body'];
            $sectionsHtml .= '</section>';
        }
    }

    // Related articles
    $relatedHtml = '';
    if (!empty($article['related'])) {
        $relatedCards = '';
        foreach ($article['related'] as $relId) {
            if (!isset(BLOG_ARTICLES[$relId])) continue;
            $rel = BLOG_ARTICLES[$relId];
            $relContent = loadArticleContent($relId, $lang);
            if (!$relContent) continue;
            $relSlug = $rel['slugs'][$lang];
            $relCat = BLOG_CATEGORIES[$rel['category']][$lang] ?? $rel['category'];
            $relTitle = htmlspecialchars($relContent['title'], ENT_QUOTES, 'UTF-8');
            $relCards .= <<<HTML
            <a href="/{$dir}/blog/{$relSlug}" class="blog-related-card">
                <div class="blog-related-gradient" style="background:{$rel['gradient']};"><span>{$relCat}</span></div>
                <div class="blog-related-body">
                    <h3>{$relTitle}</h3>
                    <span class="blog-meta">{$rel['reading_time']} {$minLabel}</span>
                </div>
            </a>
HTML;
        }
        if ($relatedCards) {
            $relatedHtml = <<<HTML
            <section class="blog-related-section">
                <h2 class="section-title" style="font-size:1.5rem;">{$relatedLabel}</h2>
                <div class="blog-related-grid">{$relatedCards}</div>
            </section>
HTML;
        }
    }

    // Article Schema JSON-LD
    $schemaTitle = str_replace('"', '\"', $content['title']);
    $schemaDesc = str_replace('"', '\"', strip_tags($content['description']));

    return <<<HTML
    <main>
        <!-- Reading Progress Bar -->
        <div class="blog-progress" id="blogProgress"></div>

        <!-- Breadcrumbs -->
        <nav class="blog-breadcrumbs" aria-label="Breadcrumb">
            <div class="container">
                <a href="/{$dir}/">{$homeLabel}</a>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                <a href="/{$dir}/blog">{$blogLabel}</a>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                <span>{$title}</span>
            </div>
        </nav>

        <!-- Article Hero -->
        <header class="blog-hero">
            <div class="container" style="max-width:800px;">
                <div class="blog-hero-badges">
                    <span class="blog-badge blog-badge--primary">{$cat}</span>
                    <span class="blog-badge blog-badge--outline">{$readTime} {$minLabel}</span>
                </div>
                <h1>{$h1}</h1>
                <p class="blog-hero-meta">{$updatedLabel} {$date}</p>
            </div>
        </header>

        <!-- Article Layout -->
        <div class="blog-layout container">
            <!-- Sidebar TOC (desktop) -->
            <aside class="blog-sidebar">
                <div class="blog-toc">
                    <h4>{$tocLabel}</h4>
                    <ol>{$tocHtml}</ol>
                </div>
                <a href="{$ctaLink}" class="blog-sidebar-cta" target="_blank" rel="noopener noreferrer">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                    {$ctaText}
                </a>
            </aside>

            <!-- Article Body -->
            <article class="blog-article">
                {$sectionsHtml}

                <!-- CTA Banner -->
                <div class="blog-cta-banner">
                    <h3>{$ctaText}</h3>
                    <p class="text-muted">{$desc}</p>
                    <a href="{$ctaLink}" class="hero-cta" target="_blank" rel="noopener noreferrer" style="display:inline-flex; margin-top:16px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        WhatsApp
                    </a>
                </div>
            </article>
        </div>

        {$relatedHtml}

        <!-- Article Schema -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Article",
            "headline": "{$schemaTitle}",
            "description": "{$schemaDesc}",
            "author": {"@type": "Organization", "name": "SecureOnePlan", "url": "https://secureoneplan.com"},
            "publisher": {"@type": "Organization", "name": "SecureOnePlan", "url": "https://secureoneplan.com"},
            "datePublished": "{$date}",
            "dateModified": "<?= date('Y-m-d') ?>",
            "mainEntityOfPage": "{$canonical}",
            "inLanguage": "{$lang}"
        }
        </script>

        <!-- Progress Bar Script -->
        <script>
        window.addEventListener('scroll',function(){var e=document.querySelector('.blog-article'),t=document.getElementById('blogProgress');if(e&&t){var r=e.getBoundingClientRect(),o=Math.min(100,Math.max(0,(-r.top/(r.height-window.innerHeight))*100));t.style.width=o+'%'}});
        </script>
    </main>
HTML;
}
