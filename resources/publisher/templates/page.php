<!doctype html>
<html lang="<?= $view->locale ?>" dir="<?= $view->direction ?>" class="theme-light"<?= $view->density === 'compact' ? ' data-sf-density="compact"' : '' ?> data-docara-documentation-version="<?= $view->documentationVersion ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="generator" content="<?= $view->generator ?>">
    <meta name="docara:documentation-version" content="<?= $view->documentationVersion ?>">
<?php if ($view->description !== null) { ?>
    <meta name="description" content="<?= $view->description ?>">
<?php } ?>
<?php if ($view->robots !== null) { ?>
    <meta name="robots" content="<?= $view->robots ?>">
<?php } ?>
<?php if ($view->favicon !== null) { ?>
    <link rel="icon" href="<?= $view->favicon ?>"<?php if ($view->faviconType !== null) { ?> type="<?= $view->faviconType ?>"<?php } ?>>
<?php } ?>
    <link rel="canonical" href="<?= $view->canonicalUrl ?>">
<?php foreach ($view->alternates as $alternate) { ?>
    <link rel="alternate" hreflang="<?= $alternate['locale'] ?>" href="<?= $alternate['url'] ?>">
<?php } ?>
<?php if ($view->socialMeta !== null) { ?>
<?= $view->socialMeta ?>
<?php } ?>
    <title><?= $view->documentTitle ?></title>
<?= $view->headHtml ?>
<?php foreach ($view->shellCssUrls as $shellCssUrl) { ?>
    <link rel="stylesheet" href="<?= $shellCssUrl ?>" data-docara-declarative-shell-style>
<?php } ?>
<?php if ($view->themeCssUrl !== null) { ?>
    <link rel="stylesheet" href="<?= $view->themeCssUrl ?>" data-docara-site-theme>
<?php } ?>
<?php if ($view->portalHome !== null) { ?>
    <style data-docara-portal>.docara-portal-home{display:inline-flex;align-items:center;flex:0 0 auto;padding-inline-end:var(--sf-space-1);border-inline-end:1px solid var(--sf-outline-variant);color:var(--sf-on-surface-variant);font-size:var(--sf-text-small--size);text-decoration:none;white-space:nowrap}.docara-portal-home:hover{color:var(--sf-on-surface)}.docara-portal-home:focus-visible{outline:var(--sf-focus--width) var(--sf-focus--style) var(--sf-focus--color,Highlight);outline-offset:var(--sf-focus--offset)}</style>
<?php } ?>
<?= $view->themeBootstrap ?>
<?= $view->chrome['head'] ?>
</head>
<body class="bg-surface-area <?= $view->containerClass ?>" data-docara-shell>
    <a class="docara-skip-link bg-surface-page border radius-1 p-1" href="#docara-main"><?= $view->copy['shell.skip_to_content'] ?></a>
    <?= $view->chrome['site_header'] ?>
<?php if ($view->preset === 'landing') { ?>
    <main id="docara-main" tabindex="-1" class="docara-landing" data-docara-region="main">
        <article class="docara-content docara-prose container w-full m-inline-auto min-w-0<?= $view->contentGap === 0 ? '' : ' flex flex-col gap-' . $view->contentGap ?>"<?= $view->contentLanguage ?>><?= $view->regions['main'] ?></article>
    </main>
<?php } else { ?>
    <div class="docara-docs-layout container w-full m-inline-auto gap-0" data-sidebar="<?= $view->regions['sidebar'] === '' ? 'false' : 'true' ?>" data-outline="<?= $view->regions['outline'] === '' ? 'false' : 'true' ?>" data-mobile-toc="<?= $view->mobileTocState ?>">
<?php if ($view->regions['sidebar'] !== '') { ?>
        <aside class="docara-sidebar" data-docara-region="sidebar" data-sf-observer="ignore">
            <div class="docara-sidebar-panel">
                <div class="docara-sidebar-scroll sf-scrollbar"<?= ' data-mode="' . $view->scrollbarMode() . '"' ?>>
                    <div class="sf-scrollbar__viewport" tabindex="0" aria-label="<?= $view->copy['navigation.sections'] ?>"><?= $view->regions['sidebar'] ?></div>
                </div>
<?php if ($view->sidebarCredit !== null) { ?>
                <?= $view->sidebarCredit ?>

<?php } ?>
            </div>
        </aside>
        <?= $view->sidebarScrollRestore ?>
<?php } ?>
        <div class="docara-reading-column flex min-w-0 flex-col gap-2 p-3">
            <div class="docara-reading-toolbar flex items-cross-center gap-1 min-w-0"><div class="docara-reading-toolbar__location flex-1 min-w-0"><?= $view->chrome['breadcrumbs'] ?></div><?= $view->chrome['reading_actions'] ?></div>
<?php
// On a phone the contents button stands under the page title, so the title
// stays the first thing a reader sees; a page without a leading title keeps
// it above the article.
$docaraMain = $view->regions['main'];
    $docaraMobileToc = $view->chrome['mobile_toc'];
    $docaraTitleEnd = str_starts_with(ltrim($docaraMain), '<h1') ? strpos($docaraMain, '</h1>') : false;
    if ($docaraMobileToc !== '' && $docaraTitleEnd !== false) {
        $docaraMain = substr($docaraMain, 0, $docaraTitleEnd + 5) . $docaraMobileToc . substr($docaraMain, $docaraTitleEnd + 5);
        $docaraMobileToc = '';
    }
    ?>
            <?= $docaraMobileToc ?>
            <main id="docara-main" tabindex="-1" class="docara-content min-w-0" data-docara-region="main">
                <article class="docara-prose min-w-0<?= $view->contentGap === 0 ? '' : ' flex flex-col gap-' . $view->contentGap ?>"<?= $view->contentLanguage ?>><?= $docaraMain ?></article>
                <?= $view->chrome['pager'] ?>
            </main>
        </div>
<?php if ($view->regions['outline'] !== '') { ?>
        <aside id="docara-outline" class="docara-outline-rail" data-docara-region="outline">
            <div class="docara-outline-scroll sf-scrollbar"<?= ' data-mode="' . $view->scrollbarMode() . '"' ?>>
                <div class="sf-scrollbar__viewport" tabindex="0" aria-label="<?= $view->copy['navigation.outline'] ?>"><?= $view->regions['outline'] ?></div>
            </div>
        </aside>
<?php } ?>
    </div>
<?php } ?>
<?php if ($view->regions['footer'] !== '') { ?>
    <footer class="container w-full m-inline-auto" data-docara-region="footer"<?php if ($view->portalHome !== null) { ?> data-portal-shell="footer"<?php } ?>><?= $view->regions['footer'] ?></footer>
<?php } ?>
    <?= $view->chrome['search_dialog'] ?>
    <?= $view->chrome['reader_settings'] ?>
    <script type="application/json" id="docara-runtime-copy"><?= $view->runtimeCopyJson ?></script>
    <script src="<?= $view->shellRuntimeUrl ?>" data-docara-shell-controller></script>
</body>
</html>
