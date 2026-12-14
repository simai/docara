<?php

declare(strict_types=1);

namespace Simai\Docara\Declarative\Rendering\View;

final readonly class PortablePageViewModel
{
    /**
     * @param  array<string, string>  $regions
     * @param  list<array{title:string,url:?string,current:bool}>  $breadcrumbs
     * @param  array{title:string,url:string}|null  $previous
     * @param  array{title:string,url:string}|null  $next
     * @param  array<string, string>  $copy
     * @param  list<array{locale:string,url:string}>  $alternates
     * @param  list<array{locale:string,label:string,url:string,current:bool}>  $languageOptions
     * @param  array<string, string>  $chrome
     * @param  string  $shellStylesheetLinks  the link markup of the generated shell stylesheets, already escaped HTML
     * @param  string|null  $themeCssUrl  the site theme stylesheet (docara.json `theme`), escaped
     * @param  string|null  $socialMeta  Open Graph and Twitter card tags (site_url set), already escaped HTML
     * @param  string|null  $robots  the robots meta value (noindex pages and held-back translations), escaped
     * @param  array{url:string,label:string}|null  $portalHome  the link back to the portal home of a portal build, escaped
     * @param  string|null  $sidebarCredit  the "Made with Docara" line under the sidebar navigation, already escaped HTML
     * @param  string  $contentLanguage  ` lang`/` dir` attributes of the article on a page showing the source text, escaped, or ''
     * @param  string  $sidebarScrollRestore  the inline script that restores the sidebar's scroll before the first paint, or ''
     * @param  string  $density  the author's SIMAI Framework density, `normal` or `compact`, printed on the root so it holds without the preferences script
     * @param  string  $generator  the `<meta name="generator">` value, `Docara X.Y.Z`, escaped
     */
    public function __construct(
        public string $locale,
        public string $direction,
        public string $documentationVersion,
        public string $documentTitle,
        public ?string $description,
        public ?string $favicon,
        public ?string $faviconType,
        public string $headHtml,
        public string $themeBootstrap,
        public string $preset,
        public string $containerClass,
        public string $scrollbarPreset,
        public int $contentGap,
        public string $mobileTocState,
        public bool $searchEnabled,
        public ?string $searchRuntimeUrl,
        public ?string $searchIndexUrl,
        public string $shellStylesheetLinks,
        public string $shellRuntimeUrl,
        public array $regions,
        public array $breadcrumbs,
        public ?array $previous,
        public ?array $next,
        public array $copy,
        public string $canonicalUrl,
        public array $alternates,
        public array $languageOptions,
        public string $runtimeCopyJson,
        public array $chrome,
        public ?string $themeCssUrl = null,
        public ?string $robots = null,
        public ?string $socialMeta = null,
        public ?array $portalHome = null,
        public ?string $sidebarCredit = null,
        public string $contentLanguage = '',
        public string $sidebarScrollRestore = '',
        public string $density = 'normal',
        public string $generator = 'Docara',
    ) {}

    /**
     * The words of the Framework scrollbar (sf-scrollbar data-mode, C210) for
     * the menu and contents columns. The layout presets keep their names:
     * overlay is the thin square bar laid on the column's line, as Docara
     * drew it before C210; persistent keeps it always shown.
     */
    public function scrollbarMode(): string
    {
        return match ($this->scrollbarPreset) {
            'persistent' => 'always thin flush square',
            'standard' => '',
            'hidden' => 'hidden',
            default => 'thin flush square',
        };
    }
}
