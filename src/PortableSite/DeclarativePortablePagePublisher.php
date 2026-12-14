<?php

declare(strict_types=1);

namespace Simai\Docara\PortableSite;

use Simai\Docara\Declarative\DeclarativePageResult;
use Simai\Docara\Declarative\Rendering\PublisherChromeRenderer;
use Simai\Docara\Declarative\Rendering\RenderArtifact;
use Simai\Docara\Declarative\Rendering\SmartRenderer;
use Simai\Docara\Declarative\Rendering\TrustedTemplateRegistry;
use Simai\Docara\Declarative\Rendering\View\PortablePageViewModel;
use Simai\Docara\Declarative\Rendering\View\PublisherChromeViewModel;
use Simai\Docara\Declarative\Smart\CompositeSmartPlanResolver;
use Simai\Docara\Framework\FrameworkAssetPlan;
use Simai\Docara\I18n\UiCopy;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Preferences\ReaderPreferenceCompiler;
use Simai\Docara\Smart\SmartRegistry;

final readonly class DeclarativePortablePagePublisher implements PortablePagePublisher
{
    private SmartRegistry $smarts;

    private CompositeSmartPlanResolver $composites;

    private SmartRenderer $smartRenderer;

    private ReaderPreferenceCompiler $preferenceCompiler;

    public function __construct(
        private TrustedTemplateRegistry $templates = new TrustedTemplateRegistry,
        ?SmartRegistry $smarts = null,
        private PublisherChromeRenderer $chrome = new PublisherChromeRenderer,
        ?CompositeSmartPlanResolver $composites = null,
        ?SmartRenderer $smartRenderer = null,
        ?ReaderPreferenceCompiler $preferenceCompiler = null,
    ) {
        $this->smarts = $smarts ?? SmartRegistry::bundled();
        $this->composites = $composites ?? new CompositeSmartPlanResolver(smarts: $this->smarts);
        $this->smartRenderer = $smartRenderer ?? new SmartRenderer;
        $this->preferenceCompiler = $preferenceCompiler ?? new ReaderPreferenceCompiler;
    }

    public function id(): string
    {
        return 'docara.declarative_page_publisher.v1';
    }

    public function render(
        array $page,
        array $navigation,
        string $siteTitle,
        FrameworkAssetPlan $assets,
        ?DeclarativePageResult $declarative,
    ): string {
        if (! $declarative instanceof DeclarativePageResult) {
            throw new PortableConfigurationException(
                'DECLARATIVE_PRIMARY_INPUT_REQUIRED',
                "Page [{$page['url']}] has no declarative publication input.",
            );
        }
        $regions = $declarative->artifact->hydration['regions'] ?? null;
        if (! is_array($regions)
            || array_keys($regions) !== ['header', 'sidebar', 'main', 'outline', 'footer']
        ) {
            throw new PortableConfigurationException(
                'DECLARATIVE_PRIMARY_REGIONS_REQUIRED',
                "Page [{$page['url']}] has no complete declarative region projection.",
            );
        }
        // Contents need two headings: sf-contents draws nothing below two
        // entries, so a one-heading page gets no rail, column or toggle.
        if (count(is_array($page['outline'] ?? null) ? $page['outline'] : []) < 2) {
            $regions['outline'] = '';
        }
        $contentLanguage = $this->contentLanguageAttributes($page);
        if ($contentLanguage !== '') {
            // The outline entries are the source page's headings.
            $regions['outline'] = preg_replace(
                '/(<ol\\b[^>]*\\bclass="sf-contents-list\\b[^"]*")/',
                '$1' . $contentLanguage,
                $regions['outline'],
            ) ?? $regions['outline'];
        }
        $regions['outline_mobile'] = $this->mobileOutlineClone($regions['outline']);
        $copy = is_array($page['ui_copy'] ?? null) ? $page['ui_copy'] : [];
        if ($copy === []) {
            throw new PortableConfigurationException(
                'DECLARATIVE_PRIMARY_COPY_REQUIRED',
                "Page [{$page['url']}] has no resolved locale UI copy from content/<locale>/lang.json.",
            );
        }
        $headerNavigation = is_array($page['header_navigation'] ?? null)
            && array_is_list($page['header_navigation'])
            ? $page['header_navigation']
            : [];
        $mobileHeaderNavigation = $this->mobileHeaderNavigation($headerNavigation, $copy, (string) $page['url']);
        $regions['header_navigation_mobile'] = $mobileHeaderNavigation?->html ?? '';
        $branding = is_array($page['branding'] ?? null) ? $page['branding'] : [];
        $brandTitle = (string) ($branding['title'] ?? $siteTitle);
        $configuredTheme = in_array($page['theme'] ?? null, ['system', 'light', 'dark'], true)
            ? (string) $page['theme']
            : 'system';
        $configuredModalBlur = in_array($page['modal_blur'] ?? null, ['none', 'small', 'medium', 'large'], true)
            ? (string) $page['modal_blur']
            : 'none';
        $configuredUiRadius = in_array($page['ui_radius'] ?? null, ['default', 'medium', 'large'], true)
            ? (string) $page['ui_radius']
            : 'default';
        $configuredDensity = in_array($page['density'] ?? null, ['normal', 'compact'], true)
            ? (string) $page['density']
            : 'normal';
        $searchEnabled = ($page['search_enabled'] ?? false) === true
            && is_string($page['search_runtime_url'] ?? null)
            && is_string($page['search_index_url'] ?? null);
        $assetBase = is_string($page['asset_base'] ?? null)
            ? (string) $page['asset_base']
            : rtrim((string) $page['home_url'], '/') . '/_docara';
        if (! str_starts_with($assetBase, '/')) {
            throw new PortableConfigurationException(
                'DECLARATIVE_PRIMARY_ASSET_BASE_INVALID',
                "Page [{$page['url']}] has an unsafe publisher asset base.",
            );
        }
        $escapedCopy = [];
        foreach ($copy as $id => $message) {
            if (is_string($id) && is_string($message)) {
                $escapedCopy[$id] = $this->escape($message);
            }
        }
        // A site with theme.choices brings the colour field; its option titles
        // are the choices' own titles in the page's language. Each option
        // carries the colour it stands for as its swatch, when the build
        // computed one.
        $themeChoices = [];
        $siteSwatch = self::swatch($page['theme_site_swatch'] ?? null);
        $colorSwatches = $siteSwatch === null ? [] : ['site' => $siteSwatch];
        foreach (is_array($page['theme_choices'] ?? null) ? $page['theme_choices'] : [] as $choice) {
            if (is_array($choice) && is_string($choice['id'] ?? null) && is_string($choice['title'] ?? null)) {
                $themeChoices[$choice['id']] = $choice['title'];
                $copy['reader.color_choice.' . $choice['id']] = $choice['title'];
                $swatch = self::swatch($choice['swatch'] ?? null);
                if ($swatch !== null) {
                    $colorSwatches[$choice['id']] = $swatch;
                }
            }
        }
        $readerPreferences = $this->preferenceCompiler->withColorChoices(array_keys($themeChoices))->compile(
            is_array($page['reader_preferences'] ?? null) ? $page['reader_preferences'] : [],
            [
                'appearance.theme' => $configuredTheme,
                'appearance.font_size' => 'normal',
                'appearance.content_width' => 'normal',
                'appearance.density' => $configuredDensity,
                ...($themeChoices === [] ? [] : ['appearance.color' => 'site']),
            ],
            $copy,
            is_string($page['reader_preferences_storage_key'] ?? null)
                ? $page['reader_preferences_storage_key']
                : ReaderPreferenceCompiler::storageKey(['base_url' => '/']),
        );
        $readerPreferencesArtifact = null;
        if ($readerPreferences['enabled']) {
            $readerPreferencesArtifact = $this->smartRenderer->render(
                $this->composites->resolve(
                    'docara.preferences',
                    'reader-preferences-' . substr(hash('sha256', (string) $page['url']), 0, 20),
                    [
                        'position' => ($page['direction'] ?? 'ltr') === 'rtl' ? 'left' : 'right',
                        'title' => (string) $copy['reader.panel_title'],
                        'close_label' => (string) $copy['reader.close'],
                        'reset_label' => (string) $copy['reader.reset_all'],
                        'groups' => self::withSwatches($readerPreferences['groups'], $colorSwatches),
                        'manifest' => $readerPreferences,
                    ],
                    $readerPreferences['view'] === 'side-panel' ? 'side-panel' : 'menu',
                ),
            );
        }
        $breadcrumbs = $this->breadcrumbs(is_array($page['breadcrumbs'] ?? null) ? $page['breadcrumbs'] : []);
        $previous = $this->readingLink(is_array($page['previous'] ?? null) ? $page['previous'] : null);
        $next = $this->readingLink(is_array($page['next'] ?? null) ? $page['next'] : null);
        $languageOptions = $this->languageOptions(is_array($page['language_options'] ?? null) ? $page['language_options'] : []);
        $preset = (string) $page['preset'] === 'landing' ? 'landing' : 'docs';
        $containerMax = $page['container_max'] ?? null;
        if (! is_int($containerMax) || $containerMax < 1 || $containerMax > 8) {
            throw new PortableConfigurationException(
                'DECLARATIVE_CONTAINER_MAX_INVALID',
                "Page [{$page['url']}] must resolve layout.container.max to an integer from 1 through 8.",
            );
        }
        $scrollbarPreset = in_array(
            $page['scrollbar_preset'] ?? null,
            ['overlay', 'persistent', 'standard', 'hidden'],
            true,
        ) ? (string) $page['scrollbar_preset'] : 'overlay';
        $contentGap = $page['content_gap'] ?? null;
        if (! is_int($contentGap) || $contentGap < 0 || $contentGap > 8) {
            throw new PortableConfigurationException(
                'DECLARATIVE_CONTENT_GAP_INVALID',
                "Page [{$page['url']}] must resolve layout.content.gap to an integer from 0 through 8.",
            );
        }
        $mobileTocState = $regions['outline'] === '' ? 'unavailable' : $this->mobileTocState($page);
        $primaryNavigationEnabled = $regions['header_navigation_mobile'] !== '';
        // The documentation sheet is filled from the sidebar in the browser
        // (declarative-shell.js), so the page carries the navigation tree once.
        $documentationNavigationEnabled = $preset === 'docs' && $regions['sidebar'] !== '';
        $mobileNavigationEnabled = $primaryNavigationEnabled || $documentationNavigationEnabled;
        $chrome = $this->chrome->render(new PublisherChromeViewModel(
            $preset,
            $searchEnabled,
            $searchEnabled ? $this->escape((string) $page['search_runtime_url']) : null,
            $searchEnabled ? $this->escape((string) $page['search_index_url']) : null,
            $regions,
            $mobileTocState === 'shown',
            $breadcrumbs,
            $previous,
            $next,
            $escapedCopy,
            $languageOptions,
            $mobileNavigationEnabled,
            $primaryNavigationEnabled,
            $documentationNavigationEnabled,
            $readerPreferences['enabled'],
            $readerPreferencesArtifact?->html ?? '',
            ($page['not_found'] ?? false) !== true,
            is_string($page['header_repository'] ?? null)
                ? [
                    'url' => $this->escape((string) $page['header_repository']),
                    'github' => strtolower((string) parse_url((string) $page['header_repository'], PHP_URL_HOST)) === 'github.com',
                ]
                : null,
            in_array($page['header_language_trigger'] ?? null, ['icon', 'name'], true)
                ? (string) $page['header_language_trigger']
                : 'code',
        ));
        $portalHome = $this->portalHome($page);
        // The bar collapses where Docara's narrow layout begins: below lg
        // (60rem), where the sidebar moves into the sheet, and never when the
        // sheet is empty. Above it the bar fits its row (sf-header-site fit):
        // the search and the language picker shrink first, then the header
        // navigation, a Framework sf-menu with overflow more, moves the
        // sections that still do not fit under its More item instead of
        // running under the brand or the tools.
        $chrome['site_header'] = (new PortableSiteHeader)->render(
            $regions['header'],
            $portalHome,
            $chrome['header_actions'],
            $mobileNavigationEnabled ? $chrome['mobile_navigation'] : '',
            $escapedCopy,
            $primaryNavigationEnabled || $mobileNavigationEnabled ? 'lg' : 'none',
            $portalHome === null ? '' : ' data-portal-shell="header"',
        );

        $view = new PortablePageViewModel(
            $this->escape((string) $page['locale']),
            in_array($page['direction'] ?? null, ['ltr', 'rtl'], true) ? (string) $page['direction'] : 'ltr',
            $this->escape((string) ($page['documentation_version'] ?? 'current')),
            $this->escape($this->documentTitle((string) $page['title'], $brandTitle)),
            trim((string) ($page['description'] ?? '')) === ''
                ? null
                : $this->escape((string) $page['description']),
            is_string($branding['favicon'] ?? null)
                ? $this->escape($branding['favicon'])
                : null,
            is_string($branding['favicon_type'] ?? null)
                ? $this->escape($branding['favicon_type'])
                : null,
            $assets->headHtml() . $this->smartAssetHead(
                array_values(array_unique([
                    ...$declarative->artifact->assets,
                    ...($mobileHeaderNavigation?->assets ?? []),
                    ...($readerPreferencesArtifact?->assets ?? []),
                ])),
                $assetBase,
                $assets->shellSmartAssetKeys(),
            ) . $this->contentRuntimeHead($regions['main'], $assetBase),
            $this->preferencesBootstrap($readerPreferences, [
                'modal_blur' => $configuredModalBlur,
                'ui_radius' => $configuredUiRadius,
            ]) . $this->effectsBootstrap($page),
            $preset,
            'max-container-' . $containerMax,
            $this->escape($scrollbarPreset),
            $contentGap,
            $mobileTocState,
            $searchEnabled,
            $searchEnabled ? $this->escape((string) $page['search_runtime_url']) : null,
            $searchEnabled ? $this->escape((string) $page['search_index_url']) : null,
            $this->shellStylesheetLinks($assets),
            $this->publisherAssetUrl($assetBase, 'declarative-shell.js'),
            $regions,
            $breadcrumbs,
            $previous,
            $next,
            $escapedCopy,
            $this->escape((string) ($page['canonical_url'] ?? $page['url'])),
            $this->alternates(is_array($page['alternates'] ?? null) ? $page['alternates'] : []),
            $languageOptions,
            json_encode($copy, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP),
            $chrome,
            $this->themeCssUrl($page),
            in_array($page['robots'] ?? null, ['noindex', 'noindex,follow'], true)
                ? (string) $page['robots']
                : null,
            $this->socialMeta($page, $brandTitle, $branding),
            $portalHome,
            $documentationNavigationEnabled && ($page['sidebar_credit'] ?? true) === true
                ? $this->sidebarCredit((string) $page['locale'])
                : null,
            $contentLanguage,
            $regions['sidebar'] === '' ? '' : self::SIDEBAR_SCROLL_RESTORE,
            $configuredDensity,
            $this->escape(self::generator()),
        );

        return $this->templates->render('publisher.docara.page', ['view' => $view]);
    }

    /**
     * The `<meta name="generator">` value of every built page: `Docara X.Y.Z`
     * from the VERSION file of the Docara that builds the site, or `Docara`
     * alone when that file is missing or malformed.
     */
    public static function generator(): string
    {
        static $generator = null;
        if ($generator === null) {
            $version = trim((string) @file_get_contents(dirname(__DIR__, 2) . '/VERSION'));
            $generator = preg_match('/\A[0-9]+\.[0-9]+\.[0-9]+(?:-[0-9A-Za-z.-]+)?\z/D', $version) === 1
                ? 'Docara ' . $version
                : 'Docara';
        }

        return $generator;
    }

    /**
     * ` lang` (and ` dir` when it differs from the page) of a page that shows
     * the source text while its translation is held back, or ''. The page
     * keeps its locale on `<html>`, so the interface reads in the page
     * language; the article and the outline entries, which come from the
     * source page, read in the source language.
     *
     * @param  array<string, mixed>  $page
     */
    private function contentLanguageAttributes(array $page): string
    {
        $fallback = $page['translation_fallback'] ?? null;
        if (! is_array($fallback) || ! is_string($fallback['source_locale'] ?? null) || $fallback['source_locale'] === '') {
            return '';
        }
        $attributes = ' lang="' . $this->escape($fallback['source_locale']) . '"';
        $pageDirection = ($page['direction'] ?? 'ltr') === 'rtl' ? 'rtl' : 'ltr';
        $sourceDirection = ($fallback['source_direction'] ?? 'ltr') === 'rtl' ? 'rtl' : 'ltr';

        return $sourceDirection === $pageDirection ? $attributes : $attributes . ' dir="' . $sourceDirection . '"';
    }

    /**
     * Runs right after the sidebar, before the first paint: a page reached
     * from this site keeps the sidebar where the reader left it
     * (declarative-shell.js saves it in sessionStorage on pagehide and on a
     * link click); then, or on a page opened directly, a current item out of
     * view is centred. Only the sidebar's viewport scrolls, at once even
     * under the Framework's smooth scroll-behavior, so the page does not move.
     */
    private const SIDEBAR_SCROLL_RESTORE = '<script data-docara-sidebar-scroll>(function(){'
        . "var v=document.querySelector('aside[data-docara-region=\"sidebar\"]>.docara-sidebar-panel>.docara-sidebar-scroll>.sf-scrollbar__viewport');if(!v)return;"
        . "function to(top){var b=v.style.scrollBehavior;v.style.scrollBehavior='auto';v.scrollTop=top;v.style.scrollBehavior=b}"
        . "try{if(document.referrer&&new URL(document.referrer).origin===location.origin){var s=JSON.parse(sessionStorage.getItem('docara.navigation.scroll')||'null');if(s&&typeof s.sidebar==='number'&&s.sidebar>0)to(s.sidebar)}}catch(e){}"
        . "var a=v.querySelector('[aria-current=\"page\"]');if(!a)return;"
        . 'var r=v.getBoundingClientRect(),c=a.getBoundingClientRect();'
        . 'if(r.height>0&&c.height>0&&(c.top<r.top||c.bottom>r.bottom))to(v.scrollTop+c.top-r.top-(r.height-c.height)/2)'
        . '})();</script>';

    /**
     * SF_BOOT_CONFIG.effects of a site with an effects catalogue (docara.json
     * `effects`), built by EffectsCatalogue, or ''.
     *
     * @param  array<string, mixed>  $page
     */
    private function effectsBootstrap(array $page): string
    {
        $script = $page['effects_boot'] ?? null;
        if ($script === null) {
            return '';
        }
        if (! is_string($script) || preg_match('#\A<script data-docara-effects>window\.SF_BOOT_CONFIG=window\.SF_BOOT_CONFIG\|\|\{\};window\.SF_BOOT_CONFIG\.effects=\{[^<]*\};</script>\z#D', $script) !== 1) {
            throw new PortableConfigurationException('EFFECTS_BOOT_INVALID', 'The effects boot script is not one Docara wrote.');
        }

        return $script;
    }

    /**
     * The link back to the portal home of a portal build (docara.json
     * `portal`), escaped, or null.
     *
     * @param  array<string, mixed>  $page
     * @return array{url:string,label:string}|null
     */
    private function portalHome(array $page): ?array
    {
        $home = $page['portal_home'] ?? null;
        if ($home === null) {
            return null;
        }
        if (! is_array($home)
            || ! is_string($home['url'] ?? null)
            || ! str_starts_with($home['url'], 'https://')
            || ! is_string($home['label'] ?? null)
            || trim($home['label']) === ''
        ) {
            throw new PortableConfigurationException(
                'PORTAL_HOME_INVALID',
                'The portal home link needs an https address and a label.',
            );
        }

        return ['url' => $this->escape($home['url']), 'label' => $this->escape($home['label'])];
    }

    /**
     * The "Made with Docara" credit under the sidebar navigation (docara.json
     * branding.credit). It is the sidebar's footer: pinned under the menu,
     * which scrolls above it. The shell copies it to the foot of the mobile
     * navigation sheet.
     *
     * The words around {docara} stay visible text and the Docara logo is an
     * inline SVG in the place of {docara}, drawn with currentColor so one
     * logo follows the light and dark theme. The whole line is one link whose
     * accessible name and tooltip are the full sentence ("Made with Docara").
     */
    private function sidebarCredit(string $locale): string
    {
        $sentence = UiCopy::buildText($locale, 'branding.credit');
        $name = $this->escape(trim(str_replace('{docara}', 'Docara', $sentence)));
        [$before, $after] = array_pad(explode('{docara}', $sentence, 2), 2, '');
        $words = static fn (string $text, string $side): string => trim($text) === ''
            ? ''
            : '<span class="docara-sidebar-credit-text docara-sidebar-credit-text--' . $side . '">'
                . htmlspecialchars(trim($text), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>';

        return '<p class="docara-sidebar-credit text-1/2 color-on-surface-variant" data-docara-sidebar-credit>'
            . '<a class="docara-sidebar-credit-link decoration-none" href="https://docara.io/" rel="noopener"'
            . ' aria-label="' . $name . '" title="' . $name . '">'
            . $words($before, 'before') . $this->creditLogo() . $words($after, 'after')
            . '</a></p>';
    }

    private function creditLogo(): string
    {
        static $logo = null;
        if ($logo === null) {
            $path = dirname(__DIR__, 2) . '/resources/publisher/credit-logo.svg';
            $svg = is_file($path) && ! is_link($path) ? file_get_contents($path) : false;
            if (! is_string($svg) || ! str_starts_with($svg, '<svg ')) {
                throw new PortableConfigurationException(
                    'DECLARATIVE_PUBLISHER_ASSET_INVALID',
                    'Declarative publisher asset [credit-logo.svg] cannot be read.',
                );
            }
            $logo = trim($svg);
        }

        return $logo;
    }

    /**
     * The links of the page's generated stylesheets: those its first screen
     * needs, and the ones it links after its first paint where they stand.
     */
    private function shellStylesheetLinks(FrameworkAssetPlan $assets): string
    {
        $links = $assets->shellCssLinks();
        if ($links === [] || $links[0]['after_paint']) {
            throw new PortableConfigurationException(
                'DECLARATIVE_SHELL_ASSET_MISSING',
                'The Framework asset plan has no safe generated Docara shell stylesheet.',
            );
        }
        foreach ($links as $link) {
            if (preg_match(
                '#^/(?:[A-Za-z0-9._~-]+/)*_docara/docara-shell\.[a-f0-9]{64}\.css$#D',
                $link['url'],
            ) !== 1) {
                throw new PortableConfigurationException(
                    'DECLARATIVE_SHELL_ASSET_MISSING',
                    'The Framework asset plan has no safe generated Docara shell stylesheet.',
                );
            }
        }

        return PortableShellStylesheets::linkMarkup($links);
    }

    /**
     * The site theme stylesheet the page links after its first-frame
     * stylesheets, so its :root primitives follow the Framework's own.
     *
     * @param  array<string, mixed>  $page
     */
    private function themeCssUrl(array $page): ?string
    {
        $url = $page['theme_stylesheet_url'] ?? null;
        if ($url === null) {
            return null;
        }
        if (! is_string($url)
            || preg_match('#^/(?:[A-Za-z0-9._~-]+/)*_docara/docara-theme\.[a-f0-9]{64}\.css$#D', $url) !== 1
        ) {
            throw new PortableConfigurationException(
                'DECLARATIVE_THEME_ASSET_INVALID',
                'The site theme stylesheet URL is not a generated Docara theme stylesheet.',
            );
        }

        return $this->escape($url);
    }

    private function publisherAssetUrl(string $assetBase, string $name): string
    {
        $path = dirname(__DIR__, 2) . '/resources/portable/' . $name;
        $hash = is_file($path) && ! is_link($path) ? hash_file('sha256', $path) : false;
        if (! is_string($hash) || preg_match('/^[a-f0-9]{64}$/', $hash) !== 1) {
            throw new PortableConfigurationException(
                'DECLARATIVE_PUBLISHER_ASSET_INVALID',
                "Declarative publisher asset [$name] cannot be versioned.",
            );
        }

        return $this->escape($assetBase . '/' . $name . '?docara_v=' . $hash);
    }

    private function contentRuntimeHead(string $mainHtml, string $assetBase): string
    {
        $head = '';
        // Mermaid weighs about a megabyte: the page names it and the shell
        // loads it when a diagram comes near the screen, so it never holds
        // up the first paint.
        if (str_contains($mainHtml, 'data-docara-block="diagram"')) {
            $head .= '<meta name="docara-diagram-runtime" content="'
                . $this->publisherAssetUrl($assetBase, 'vendor/mermaid/mermaid.min.js')
                . '">';
        }
        if (str_contains($mainHtml, 'data-docara-block="math"')) {
            $head .= '<link rel="stylesheet" href="'
                . $this->publisherAssetUrl($assetBase, 'vendor/katex/katex.min.css')
                . '"><script src="'
                . $this->publisherAssetUrl($assetBase, 'vendor/katex/katex.min.js')
                . '"></script>';
        }

        return $head;
    }

    /** @param array<string, mixed> $page */
    private function mobileTocState(array $page): string
    {
        $outline = is_array($page['outline'] ?? null) ? $page['outline'] : [];
        if (count($outline) < 2) {
            return 'unavailable';
        }
        $mode = in_array($page['reading_mobile_toc'] ?? null, ['auto', 'always', 'never'], true)
            ? (string) $page['reading_mobile_toc']
            : 'auto';
        if ($mode !== 'auto') {
            return $mode === 'always' ? 'shown' : 'disabled';
        }
        if (count($outline) >= 4) {
            return 'shown';
        }
        foreach ($outline as $item) {
            if (is_array($item) && (int) ($item['level'] ?? 0) >= 3) {
                return 'shown';
            }
        }

        return 'auto-hidden';
    }

    /** @param list<array<string, mixed>> $items
     * @return list<array{title:string,url:?string,current:bool}>
     */
    private function breadcrumbs(array $items): array
    {
        $result = [];
        $last = count($items) - 1;
        foreach ($items as $index => $item) {
            $result[] = [
                'title' => $this->escape((string) ($item['title'] ?? '')),
                'url' => is_string($item['url'] ?? null) ? $this->escape($item['url']) : null,
                'current' => $index === $last,
            ];
        }

        return $result;
    }

    /** @param array<string, mixed>|null $link
     * @return array{title:string,url:string}|null
     */
    private function readingLink(?array $link): ?array
    {
        if (! is_string($link['url'] ?? null)) {
            return null;
        }

        return [
            'title' => $this->escape((string) ($link['title'] ?? '')),
            'url' => $this->escape($link['url']),
        ];
    }

    /** @param list<array<string, mixed>> $alternates @return list<array{locale:string,url:string}> */
    private function alternates(array $alternates): array
    {
        $resolved = [];
        foreach ($alternates as $alternate) {
            if (is_string($alternate['locale'] ?? null) && is_string($alternate['url'] ?? null)) {
                $resolved[] = [
                    'locale' => $this->escape($alternate['locale']),
                    'url' => $this->escape($alternate['url']),
                ];
            }
        }

        return $resolved;
    }

    /** @param list<array<string, mixed>> $options @return list<array{locale:string,label:string,url:string,current:bool}> */
    private function languageOptions(array $options): array
    {
        $resolved = [];
        foreach ($options as $option) {
            if (is_string($option['locale'] ?? null)
                && is_string($option['label'] ?? null)
                && is_string($option['url'] ?? null)
            ) {
                $resolved[] = [
                    'locale' => $this->escape($option['locale']),
                    'label' => $this->escape($option['label']),
                    'url' => $this->escape($option['url']),
                    'current' => ($option['current'] ?? false) === true,
                ];
            }
        }

        return $resolved;
    }

    /**
     * @param  array<string, mixed>  $manifest
     * @param  array{modal_blur:string,ui_radius:string}  $siteAppearance
     */
    private function preferencesBootstrap(array $manifest, array $siteAppearance): string
    {
        $flags = JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
        $json = json_encode($manifest, $flags);
        $site = json_encode($siteAppearance, $flags);

        return '<script data-docara-preferences-bootstrap>(function(){var manifest=' . $json
            . ',site=' . $site
            . ',key=manifest.storage_key,fields={},defaults=manifest.values||{},volatile={};'
            . 'manifest.groups.forEach(function(group){group.fields.forEach(function(field){fields[field.id]=field})});'
            . "function frameworkMemory(){return document.documentElement.dataset.docaraFrameworkStorage==='memory'}"
            . "function clean(values){var result={};if(!values||typeof values!=='object'||Array.isArray(values))return result;Object.keys(values).forEach(function(id){var field=fields[id],value=values[id];if(field&&field.values.indexOf(value)!==-1&&value!==defaults[id])result[id]=value});return result}"
            . 'function stored(){if(!manifest.enabled||frameworkMemory())return{};try{var raw=window.localStorage.getItem(key);if(!raw)return{};var value=JSON.parse(raw);return value&&value.schema===manifest.schema?clean(value.values):{}}catch(error){return{}}}'
            . 'function overrides(){return Object.assign({},stored(),volatile)}'
            . "function current(id){var value=overrides()[id];return typeof value==='string'?value:defaults[id]}"
            . "function applyTheme(mode,source){if(['system','light','dark'].indexOf(mode)===-1)mode='system';var dark=mode==='dark'||(mode==='system'&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches);var root=document.documentElement;root.classList.remove('theme-light','theme-dark');root.classList.add(dark?'theme-dark':'theme-light');root.dataset.docaraThemePreference=mode;root.dataset.docaraThemeSource=source}"
            . "function applyModalBlur(mode,source){if(['none','small','medium','large'].indexOf(mode)===-1)mode='none';var value='backdrop-blur-'+mode;document.documentElement.dataset.docaraModalBlurPreference=mode;document.documentElement.dataset.docaraModalBlurSource=source;document.querySelectorAll('sf-modal[data-docara-transient-dialog]').forEach(function(modal){modal.setAttribute('overlay-class',value)})}"
            . "function applyUiRadius(mode,source){if(['default','medium','large'].indexOf(mode)===-1)mode='default';var root=document.documentElement,values={medium:'var(--sf-radius-1\\\\/2)',large:'var(--sf-radius-1)'};if(mode==='default')root.style.removeProperty('--sf-radius--ui');else root.style.setProperty('--sf-radius--ui',values[mode]);root.dataset.docaraUiRadiusPreference=mode;root.dataset.docaraUiRadiusSource=source}"
            // Content size is a root attribute so the shell stylesheet scales the reading column before first paint.
            . "function applyFontSize(mode,source){if(['small','normal','large'].indexOf(mode)===-1)mode='normal';var root=document.documentElement;if(mode==='normal')root.removeAttribute('data-docara-font-size');else root.setAttribute('data-docara-font-size',mode);root.dataset.docaraFontSizeSource=source}"
            . "function applyContentWidth(mode,source){if(['normal','wide'].indexOf(mode)===-1)mode='normal';var root=document.documentElement;if(mode==='normal')root.removeAttribute('data-docara-content-width');else root.setAttribute('data-docara-content-width',mode);root.dataset.docaraContentWidthSource=source}"
            // Density is the SIMAI Framework's own switch: data-sf-density="compact" on the root moves every component one size step down.
            . "function applyDensity(mode,source){if(['normal','compact'].indexOf(mode)===-1)mode='normal';var root=document.documentElement;if(mode==='normal')root.removeAttribute('data-sf-density');else root.setAttribute('data-sf-density',mode);root.dataset.docaraDensitySource=source}"
            // A colour choice marks the root; the site's theme stylesheet holds a palette under each mark.
            . "function applyColor(mode,source){var field=fields['appearance.color'];if(!field||field.values.indexOf(mode)===-1)mode='site';var root=document.documentElement;if(mode==='site')root.removeAttribute('data-docara-color');else root.setAttribute('data-docara-color',mode);root.dataset.docaraColorSource=source}"
            . "var effects={'docara.theme':applyTheme,'docara.color':applyColor,'docara.font_size':applyFontSize,'docara.content_width':applyContentWidth,'docara.density':applyDensity};"
            // Modal blur and control radius are author settings only; readers no longer override them.
            . "function applySite(){applyModalBlur(site.modal_blur,'site');applyUiRadius(site.ui_radius,'site')}"
            // Drop values of fields this site no longer offers (for example retired preferences) from storage.
            . "function prune(){if(!manifest.enabled||frameworkMemory())return;try{var raw=window.localStorage.getItem(key);if(!raw)return;var value=JSON.parse(raw),values=value&&typeof value.values==='object'&&!Array.isArray(value.values)?value.values:null;if(!value||value.schema!==manifest.schema||!values)return;var kept={};Object.keys(values).forEach(function(id){if(fields[id]&&fields[id].values.indexOf(values[id])!==-1)kept[id]=values[id]});if(Object.keys(kept).length===Object.keys(values).length)return;if(Object.keys(kept).length)window.localStorage.setItem(key,JSON.stringify({schema:manifest.schema,values:kept}));else window.localStorage.removeItem(key)}catch(error){}}"
            . 'function applyField(id,source){var field=fields[id],effect=field&&effects[field.effect];if(effect)effect(current(id),source)}'
            . 'function applyAll(source){Object.keys(fields).forEach(function(id){applyField(id,source)})}'
            . 'function write(values){if(frameworkMemory())return false;try{var ids=Object.keys(values);if(ids.length){window.localStorage.setItem(key,JSON.stringify({schema:manifest.schema,values:values}))}else{window.localStorage.removeItem(key)}var verify=stored();return JSON.stringify(verify)===JSON.stringify(clean(values))}catch(error){return false}}'
            . "function set(id,value){var field=fields[id];if(!manifest.enabled||!field||field.values.indexOf(value)===-1)return{applied:false,persisted:false};var values=overrides();if(value===defaults[id])delete values[id];else values[id]=value;var persisted=write(values);volatile=persisted?{}:clean(values);applyField(id,'reader');return{applied:true,persisted:persisted}}"
            . "function reset(){volatile={};if(!frameworkMemory()){try{window.localStorage.removeItem(key)}catch(error){}}applyAll('site')}"
            . "function syncExternal(){volatile={};applyAll(Object.keys(stored()).length?'reader':'site')}"
            . 'function hasOverride(){return Object.keys(overrides()).length>0}'
            // Reading layout (outline hidden, reading mode) is restored here, before first paint, as root attributes.
            . "var layoutKey=key.replace(/^docara\\.preferences\\./,'docara.reading.'),layoutMemory={};"
            . "function readLayout(){if(frameworkMemory())return Object.assign({},layoutMemory);try{var value=JSON.parse(window.localStorage.getItem(layoutKey)||'{}');return value&&typeof value==='object'&&!Array.isArray(value)?{outline:value.outline==='hidden'?'hidden':'shown',focus:value.focus===true}:{}}catch(error){return Object.assign({},layoutMemory)}}"
            . "function applyLayout(state){var root=document.documentElement;root.toggleAttribute('data-docara-outline-hidden',state.outline==='hidden');root.toggleAttribute('data-docara-focus-mode',state.focus===true)}"
            . "function writeLayout(state){var value={};if(state.outline==='hidden')value.outline='hidden';if(state.focus===true)value.focus=true;layoutMemory=value;applyLayout(value);if(frameworkMemory())return false;try{if(Object.keys(value).length)window.localStorage.setItem(layoutKey,JSON.stringify(value));else window.localStorage.removeItem(layoutKey);return true}catch(error){return false}}"
            . 'applyLayout(readLayout());window.DocaraReadingLayout={key:layoutKey,read:readLayout,write:writeLayout,apply:applyLayout};'
            . "prune();var initialSource=Object.keys(stored()).length?'reader':'site';applySite();applyAll(initialSource);"
            . 'window.DocaraReaderPreferences={manifest:manifest,key:key,current:current,set:set,reset:reset,syncExternal:syncExternal,hasOverride:hasOverride};'
            . "document.dispatchEvent(new CustomEvent('docara:preferences-ready'));"
            . "if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',function(){applySite();applyAll(initialSource)},{once:true})}else{applySite();applyAll(initialSource)}"
            . "var media=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)');if(media&&media.addEventListener){media.addEventListener('change',function(){if(current('appearance.theme')==='system')applyField('appearance.theme',document.documentElement.dataset.docaraThemeSource||'site')})}"
            . 'window.SF_BOOT_CONFIG=window.SF_BOOT_CONFIG||{};window.SF_BOOT_CONFIG.preloader={enabled:false};})();</script>';
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @param  array<string, mixed>  $copy
     */
    private function mobileHeaderNavigation(array $items, array $copy, string $pageUrl): ?RenderArtifact
    {
        if ($items === []) {
            return null;
        }
        $plan = $this->composites->resolve(
            'docara.navigation',
            'header-navigation-mobile-' . substr(hash('sha256', $pageUrl), 0, 20),
            [
                'items' => $items,
                'maximum_depth' => 4,
                'label' => (string) ($copy['navigation.primary'] ?? 'Primary navigation'),
                'expand_label' => (string) ($copy['navigation.expand'] ?? 'Expand: '),
                'collapse_label' => (string) ($copy['navigation.collapse'] ?? 'Collapse: '),
                'contains_current_label' => (string) ($copy['navigation.contains_current'] ?? ', contains the current page'),
            ],
            'compact',
        );

        return $this->smartRenderer->render($plan);
    }

    /**
     * The narrow-screen contents: the same Framework sf-contents in its
     * compact layout (a button that opens the list), with its own list id.
     */
    private function mobileOutlineClone(string $html): string
    {
        if ($html === '') {
            return '';
        }
        $count = 0;
        $clone = preg_replace(
            ['/\\blayout="column" sticky="false"/', '/\\bsf-contents--layout-column sf-contents--size-half"/', '/\\bdata-docara-view="default"/'],
            ['layout="sheet" data-compact="true"', 'sf-contents--layout-sheet sf-contents--size-half sf-contents--sticky"', 'data-docara-view="compact"'],
            $html,
            1,
            $count,
        ) ?? $html;
        if ($count !== 3) {
            throw new PortableConfigurationException(
                'DECLARATIVE_MOBILE_TOC_HEADING_CONTRACT_INVALID',
                'The mobile contents must be made from exactly one column contents.',
            );
        }

        // The copy must not repeat the column's ids; its own list keeps one
        // for the toggle's aria-controls.
        $clone = preg_replace('/\\s+id="[^"]+"/', '', $clone) ?? $clone;

        return str_replace(
            '<ol class="sf-contents-list"',
            '<ol id="docara-contents-compact-list" class="sf-contents-list"',
            str_replace('aria-controls="docara-contents-list"', 'aria-controls="docara-contents-compact-list"', $clone),
        );
    }

    /**
     * @param  list<string>  $assetKeys
     * @param  list<string>  $shellAssetKeys  stylesheets the first-frame stylesheets already carry
     */
    private function smartAssetHead(array $assetKeys, string $assetBase, array $shellAssetKeys = []): string
    {
        $tags = [];
        $scripts = [];
        foreach (array_values(array_unique($assetKeys)) as $key) {
            if (in_array($key, $shellAssetKeys, true)) {
                continue;
            }
            try {
                $asset = $this->smarts->asset($key);
            } catch (\InvalidArgumentException) {
                // Package/runtime dependencies are published by their owning
                // asset planner. File-backed Smart assets are registry-owned.
                continue;
            }
            if (($asset['head'] ?? true) !== true) {
                continue;
            }
            $url = $this->escape(
                $assetBase . '/' . $asset['public'] . '?docara_v=' . $asset['version'],
            );
            if ($asset['kind'] === 'css') {
                $tags[] = '<link rel="stylesheet" href="' . $url . '" data-docara-smart-asset="' . $this->escape($key) . '">';
            } else {
                $scripts[] = '<script src="' . $url . '" data-docara-smart-asset="' . $this->escape($key) . '"></script>';
            }
        }
        // The scripts run after the first paint, after the Framework's, as
        // the deferred scripts they were.
        if ($scripts !== []) {
            $tags[] = FrameworkAssetPlan::afterPaintScripts($scripts);
        }

        return $tags === [] ? '' : "\n" . implode("\n", $tags);
    }

    /** A page titled like the site is not named twice: "Docara", not "Docara — Docara". */
    private function documentTitle(string $title, string $brandTitle): string
    {
        return trim($title) === trim($brandTitle) || trim($title) === ''
            ? $brandTitle
            : $title . ' — ' . $brandTitle;
    }

    /**
     * Open Graph and Twitter card tags for a site with site_url: the builder
     * then gives every page an absolute canonical address and the site origin.
     *
     * @param  array<string, mixed>  $page
     * @param  array<string, mixed>  $branding
     */
    private function socialMeta(array $page, string $brandTitle, array $branding): ?string
    {
        $origin = $page['site_origin'] ?? null;
        $url = $page['canonical_url'] ?? null;
        if (! is_string($origin) || ! is_string($url) || ! str_starts_with($url, $origin . '/')) {
            return null;
        }
        $locale = static fn (string $tag): string => str_replace('-', '_', $tag);
        $title = trim((string) $page['title']) === '' ? $brandTitle : (string) $page['title'];
        $description = trim((string) ($page['description'] ?? ''));
        $isHome = (string) $page['url'] === (string) ($page['home_url'] ?? '');
        $tags = [
            ['property', 'og:type', $isHome ? 'website' : 'article'],
            ['property', 'og:site_name', $brandTitle],
            ['property', 'og:title', $title],
        ];
        if ($description !== '') {
            $tags[] = ['property', 'og:description', $description];
        }
        $tags[] = ['property', 'og:url', $url];
        $tags[] = ['property', 'og:locale', $locale((string) $page['locale'])];
        foreach (is_array($page['alternates'] ?? null) ? $page['alternates'] : [] as $alternate) {
            $alternateLocale = (string) ($alternate['locale'] ?? '');
            if ($alternateLocale !== 'x-default' && $alternateLocale !== (string) $page['locale']) {
                $tags[] = ['property', 'og:locale:alternate', $locale($alternateLocale)];
            }
        }
        $image = is_string($branding['share_image'] ?? null) && str_starts_with($branding['share_image'], '/')
            ? $origin . $branding['share_image']
            : null;
        if ($image !== null) {
            $tags[] = ['property', 'og:image', $image];
            foreach (['type', 'width', 'height'] as $key) {
                if (is_string($branding['share_image_' . $key] ?? null)) {
                    $tags[] = ['property', 'og:image:' . $key, $branding['share_image_' . $key]];
                }
            }
            $tags[] = ['property', 'og:image:alt', $title];
        }
        $tags[] = ['name', 'twitter:card', $image === null ? 'summary' : 'summary_large_image'];
        $tags[] = ['name', 'twitter:title', $title];
        if ($description !== '') {
            $tags[] = ['name', 'twitter:description', $description];
        }
        if ($image !== null) {
            $tags[] = ['name', 'twitter:image', $image];
        }
        $html = '';
        foreach ($tags as [$attribute, $name, $content]) {
            $html .= '    <meta ' . $attribute . '="' . $this->escape($name) . '" content="' . $this->escape($content) . '">' . "\n";
        }
        if (is_string($page['markdown_copy_url'] ?? null)) {
            $html .= '    <link rel="alternate" type="text/markdown" href="' . $this->escape($page['markdown_copy_url']) . '">' . "\n";
        }

        return $html . $this->structuredData($page, $title, $description, $brandTitle, $image, $isHome);
    }

    /**
     * schema.org structured data (JSON-LD) for a site with site_url: the
     * website, the page (a TechArticle, or a WebPage for a locale home) with
     * its language, last Git change and share image, and the breadcrumb
     * trail when the page shows one.
     *
     * @param  array<string, mixed>  $page
     */
    private function structuredData(array $page, string $title, string $description, string $brandTitle, ?string $image, bool $isHome): string
    {
        $origin = (string) $page['site_origin'];
        $url = (string) $page['canonical_url'];
        $siteUrl = is_string($page['site_url'] ?? null) ? $page['site_url'] : $origin . '/';
        $absolute = static fn (string $path): string => str_starts_with($path, '/') ? $origin . $path : $path;
        $website = [
            '@type' => 'WebSite',
            '@id' => $siteUrl . '#website',
            'name' => $brandTitle,
            'url' => $siteUrl,
        ];
        $article = [
            '@type' => $isHome ? 'WebPage' : 'TechArticle',
            '@id' => $url . '#page',
            'url' => $url,
            ($isHome ? 'name' : 'headline') => $title,
            'inLanguage' => (string) $page['locale'],
            'isPartOf' => ['@id' => $siteUrl . '#website'],
        ];
        if ($description !== '') {
            $article['description'] = $description;
        }
        if (is_string($page['updated_at'] ?? null) && $page['updated_at'] !== '') {
            $article['dateModified'] = $page['updated_at'];
        }
        if ($image !== null) {
            $article['image'] = $image;
        }
        $graph = [$website, $article];
        $trail = [];
        foreach (is_array($page['breadcrumbs'] ?? null) ? $page['breadcrumbs'] : [] as $crumb) {
            if (is_array($crumb) && is_string($crumb['url'] ?? null) && trim((string) ($crumb['title'] ?? '')) !== '') {
                $trail[] = ['title' => trim((string) $crumb['title']), 'url' => $absolute($crumb['url'])];
            }
        }
        if ($trail !== [] && ! $isHome) {
            if (end($trail)['url'] !== $url) {
                $trail[] = ['title' => $title, 'url' => $url];
            }
            $items = [];
            foreach ($trail as $position => $crumb) {
                $items[] = ['@type' => 'ListItem', 'position' => $position + 1, 'name' => $crumb['title'], 'item' => $crumb['url']];
            }
            $article['breadcrumb'] = ['@id' => $url . '#breadcrumb'];
            $graph[1] = $article;
            $graph[] = ['@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $items];
        }
        $json = json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP,
        );

        return '    <script type="application/ld+json">' . $json . '</script>' . "\n";
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * A swatch the build computed: a light and a dark #rrggbb colour.
     *
     * @return array{light: string, dark: string}|null
     */
    private static function swatch(mixed $swatch): ?array
    {
        if (! is_array($swatch)) {
            return null;
        }
        foreach (['light', 'dark'] as $scheme) {
            if (! is_string($swatch[$scheme] ?? null) || preg_match('/\A#[0-9a-f]{6}\z/D', $swatch[$scheme]) !== 1) {
                return null;
            }
        }

        return ['light' => $swatch['light'], 'dark' => $swatch['dark']];
    }

    /**
     * The compiled groups with each colour option's swatch.
     *
     * @param  list<array<string, mixed>>  $groups
     * @param  array<string, array{light: string, dark: string}>  $swatches
     * @return list<array<string, mixed>>
     */
    private static function withSwatches(array $groups, array $swatches): array
    {
        if ($swatches === []) {
            return $groups;
        }
        foreach ($groups as &$group) {
            foreach ($group['fields'] as &$field) {
                if ($field['id'] !== ReaderPreferenceCompiler::COLOR_FIELD) {
                    continue;
                }
                foreach ($field['options'] as &$option) {
                    if (isset($swatches[(string) $option['value']])) {
                        $option['swatch'] = $swatches[(string) $option['value']];
                    }
                }
                unset($option);
            }
            unset($field);
        }
        unset($group);

        return $groups;
    }
}
