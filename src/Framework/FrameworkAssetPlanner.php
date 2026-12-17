<?php

declare(strict_types=1);

namespace Simai\Docara\Framework;

use Simai\Docara\Document\IconNameCatalog;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Smart\SmartRegistry;

final readonly class FrameworkAssetPlanner
{
    public const DOCARA_SHELL_RUNTIME_TAGS = ['sf-button', 'sf-icon', 'sf-modal'];

    private const INTEGRATION_REVISION = 'simai-framework-asset-plan-v1';

    private const SHELL_CSS_SOURCE = 'declarative-shell.css';

    /** Source prefix of a Docara Smart stylesheet carried in the shell. */
    public const DOCARA_SMART_CSS_SOURCE = 'docara-smart/';

    /** Key of a shell segment the page links after its first paint. */
    public const AFTER_PAINT_SHELL_CSS_KEY = 'docara.framework.shell.after_paint.css';

    /** Loader rules that match code markup (`<pre><code>`, `language-*`). */
    private const CODE_MARKUP_RULES = ['highlight'];

    private const ICON_SUBSET_MANIFEST = 'vendor/docara/icon-subset/50f0603134ce7b70b2d71b686cc13e8b57ccb74c/material-symbols-outlined.28f99b0d15466078103a.manifest.json';

    private const ICON_SUBSET_MANIFEST_SHA256 = '29602a46a49fa5da143134eaab056f754f1d0f2f1ace046582e57cb77b0c51d0';

    private const ICON_SUBSET_PACKET_SHA256 = 'fbc9ba4a00c0f3868234b65d3b36dce3ceb1c70b5de0ea48d2de1a03413a0a3b';

    /*
     * Static instances of every icon name, one per family, weight and fill
     * an author can ask for, made by scripts/build-icon-catalog.cjs. They
     * replace the variable full fonts for every icon those axes describe.
     */
    private const ICON_CATALOG_INDEX = IconNameCatalog::INDEX;

    private const ICON_CATALOG_INDEX_SHA256 = '100f5dc55cde6f90b3b5ba2116d6540593a6e6aa788c5c7c6c3c0070c068f944';

    private const ICON_CATALOG_FAMILIES = ['outlined', 'rounded', 'sharp'];

    private const ICON_CATALOG_WEIGHTS = [300, 400, 500];

    private const ICON_FILLED_SELECTOR = ':is(.sf-icon-filled,.sf-icon--filled,.sf-icon-solid)';

    private FrameworkAssetPlannerMemo $memo;

    public function __construct(
        private FrameworkManifestRepository $repository,
        private string $assetBase,
    ) {
        $this->memo = new FrameworkAssetPlannerMemo;
        $segments = explode('/', ltrim($assetBase, '/'));
        if (preg_match('#^/(?:[A-Za-z0-9._~-]+/)*[A-Za-z0-9._~-]+$#', $assetBase) !== 1
            || in_array('.', $segments, true)
            || in_array('..', $segments, true)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_BASE_INVALID', $assetBase);
        }
    }

    /**
     * @param  list<string>  $componentKeys
     * @param  list<string>  $additionalRuntimeTags
     */
    public function plan(
        array $componentKeys,
        array $additionalRuntimeTags = [],
    ): FrameworkAssetPlan {
        // Without HTML the plan depends on the component keys and tags only.
        return $this->memo->remember(
            'plan:' . json_encode([$componentKeys, $additionalRuntimeTags], JSON_THROW_ON_ERROR),
            fn (): FrameworkAssetPlan => $this->buildPlan($componentKeys, $additionalRuntimeTags, null),
        );
    }

    /**
     * Build the production plan from final HTML. This is the shared Framework
     * planner path; the legacy plan() method remains the no-build fallback.
     *
     * @param  list<string>  $componentKeys
     * @param  list<string>  $additionalRuntimeTags
     */
    public function planForHtml(
        string $html,
        array $componentKeys,
        array $additionalRuntimeTags = [],
    ): FrameworkAssetPlan {
        if (preg_match('//u', $html) !== 1) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_PLAN_HTML_ENCODING_INVALID');
        }

        return $this->buildPlan($componentKeys, $additionalRuntimeTags, $html);
    }

    /**
     * @param  list<string>  $componentKeys
     * @param  list<string>  $additionalRuntimeTags
     */
    private function buildPlan(
        array $componentKeys,
        array $additionalRuntimeTags,
        ?string $html,
    ): FrameworkAssetPlan {
        $runtime = $this->repository->runtime();
        $uiCommit = (string) $runtime['ui']['commit'];
        $smartCommit = (string) $runtime['ui_smart']['commit'];
        $runtimeProjection = $this->repository->runtimeProjection();
        $iconProjection = $this->repository->iconProjection();
        $iconSubset = $this->memo->remember('icon_subset', $this->iconShellSubset(...));
        $iconCatalog = $this->memo->remember('icon_catalog', fn (): array => $this->iconCatalog($iconSubset));
        $iconFont = $runtimeProjection === null
            ? 'component/icons/fonts/MaterialSymbols-Outlined.woff2'
            : (string) $runtimeProjection['icon_font'];
        $uiBase = $runtimeProjection === null
            ? 'https://cdn.jsdelivr.net/gh/simai/ui@' . $uiCommit . '/distr'
            : $this->projectedRuntimeBase((string) $runtimeProjection['mount']);
        $typography = $this->repository->typographyProjection();
        $boot = $runtime['boot'];
        $pairId = $this->repository->pairId();
        $packageProjections = $this->repository->packageProjections();
        $projectionFingerprint = substr(
            hash('sha256', CanonicalJson::encode([
                'integration' => self::INTEGRATION_REVISION,
                'smart' => $this->repository->assetProjection(),
                'runtime' => $runtimeProjection,
                'typography' => $typography,
                'icons' => $iconProjection,
                ...($packageProjections === [] ? [] : ['packages' => $packageProjections]),
            ])),
            0,
            16,
        );
        $cacheVersion = $pairId . '-' . $projectionFingerprint;
        $bootConfiguration = [
            'cacheVersion' => $cacheVersion,
            'pluginListVersion' => $pairId,
            // Docara resolves the author default and the reader's tri-state
            // preference before Core loads. Disable Core's binary OS/cookie
            // bootstrap so it cannot overwrite that resolved theme.
            'theme' => false,
            'icons' => [
                'enabled' => false,
                'accumulate' => false,
            ],
            'smart' => [
                'base' => true,
            ],
            // Docara projects every runtime file with its .min twin, so the
            // Loader keeps its default and fetches the twins, unless a product
            // package laid before the twins has only the readable files.
            'minified' => self::packagesCarryTwins($packageProjections),
        ];
        // A product component package is declared before Core starts; the
        // Loader fetches `<base>/rule.js` itself and loads the package's
        // components from that base. Each package build is served under its
        // own mount, named by its source revision, so its files never share a
        // URL with another build's under Core's cache version.
        // A component set (its passport projected beside smart/) is declared
        // by its base alone, the Loader's set form, so the Loader reads the
        // passport; a plain package keeps {base}.
        foreach ($packageProjections as $name => $package) {
            $base = $this->projectedRuntimeBase((string) $package['mount']) . '/smart';
            $bootConfiguration['packages'][$name] = isset($package['files'][FrameworkPackageReceipt::SET_PASSPORT])
                ? $base
                : ['base' => $base];
        }

        $shell = $html === null
            ? $this->shellPlan($runtime, $cacheVersion)
            : $this->productionHtmlPlan($html, $runtime, $cacheVersion);
        $shell['preload']['icons'] = [...$iconSubset['receipt'], 'catalog' => $iconCatalog['receipt']];
        $assets = [[
            'key' => 'docara.framework.storage.compatibility',
            'kind' => 'boot',
            'content' => $this->memo->remember('storage_fallback_runtime', $this->storageFallbackRuntime(...)),
        ], [
            'key' => 'simai.framework.boot',
            'kind' => 'boot',
            // Core webpack chunks are concatenated onto sfPath, so the
            // immutable distribution base must keep its trailing slash.
            'content' => 'window.SF_BOOT_CONFIG=Object.assign({},window.SF_BOOT_CONFIG||{},'
                . json_encode($bootConfiguration, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)
                . ');window.sfPath=' . json_encode($uiBase . '/', JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)
                . ';window.sfSmartPath=' . json_encode($this->assetBase, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . ';',
        ], ...($shell['preload_boot'] === null ? [] : [[
            'key' => 'simai.framework.preloaded',
            'kind' => 'boot',
            'content' => $shell['preload_boot'],
        ]]), ...($typography === null
            ? $this->runtimeFontPreloads($runtimeProjection, $uiBase, $uiCommit, $html)
            : $this->typographyFontPreloads($typography)),
            $this->iconSubsetFontPreload($iconSubset),
            $this->foundationStylesheet(
                'simai.framework.core.css',
                $typography,
                'core',
                $runtimeProjection === null ? null : 'core/css/core.css',
                fn (): string => $this->uiUrl($uiCommit, (string) $boot['css']),
                $uiCommit,
                $cacheVersion,
            ), ...($html === null ? [$this->foundationStylesheet(
                'simai.framework.utility.full.css',
                $typography,
                'utility',
                $runtimeProjection === null ? null : 'core/css/utility.full.css',
                static fn (): string => $uiBase . '/core/css/utility.full.css',
                $uiCommit,
                $cacheVersion,
            )] : []), [
                'key' => 'simai.framework.icon_font.css',
                'kind' => 'inline_css',
                'content' => $this->memo->remember('icon_subset_css', fn (): string => $this->iconSubsetCss($iconSubset)),
                'source_revision' => $iconSubset['manifest']['source']['revision'],
                'sha256' => $iconSubset['manifest']['files']['font']['sha256'],
            ], [
                'key' => 'simai.framework.icon_catalog.css',
                'kind' => 'inline_css',
                'content' => $this->memo->remember('icon_catalog_css', fn (): string => $this->iconCatalogCss($iconSubset, $iconCatalog)),
                'source_revision' => $iconCatalog['revision'],
                'sha256' => $iconCatalog['index_sha256'],
            ], [
                'key' => 'simai.framework.icon_fallback_font.css',
                'kind' => 'inline_css',
                'content' => $this->iconFallbackCss(
                    $iconProjection === null
                        ? $uiBase . '/' . $iconFont
                        : $this->projectedPublicUrl((string) $iconProjection['files']['outlined']['public']),
                ),
                'source_revision' => $iconProjection === null
                    ? $uiCommit
                    : (string) $iconProjection['source']['revision'],
                'sha256' => $iconProjection === null
                    ? null
                    : (string) $iconProjection['files']['outlined']['sha256'],
            ], ...($iconProjection === null ? [] : [[
                'key' => 'simai.framework.icon_variant_fonts.css',
                'kind' => 'inline_css',
                'content' => $this->iconVariantCss(
                    $this->projectedPublicUrl((string) $iconProjection['files']['rounded']['public']),
                    $this->projectedPublicUrl((string) $iconProjection['files']['sharp']['public']),
                ),
                'source_revision' => $iconProjection['source']['revision'],
                'sha256' => $iconProjection['packet_sha256'],
            ]]), [
                'key' => 'simai.framework.icon_font.ready',
                'kind' => 'boot',
                'content' => $this->memo->remember(
                    'icon_fallback_ready_runtime',
                    fn (): string => $this->iconFallbackReadyRuntime(
                        $iconProjection !== null,
                        $iconSubset,
                        $iconCatalog,
                        $iconProjection === null
                            ? $uiBase . '/' . $iconFont
                            : $this->projectedPublicUrl((string) $iconProjection['files']['outlined']['public']),
                    ),
                ),
            ], [
                'key' => 'simai.framework.smart_base.js',
                'kind' => 'javascript',
                ...$this->runtimeBootAsset($uiCommit, (string) $boot['smart_base'], $cacheVersion),
            ], ...$shell['dependency_assets'], ...$shell['smart_assets']];

        $tags = [...($shell['runtime_tags'] ?? self::DOCARA_SHELL_RUNTIME_TAGS), ...$additionalRuntimeTags];
        foreach (array_values(array_unique($componentKeys)) as $key) {
            $manifest = $this->repository->get($key);
            $tag = $manifest['frontend']['tag'];
            if (! is_string($tag)) {
                throw new FrameworkComponentException('FRAMEWORK_COMPONENT_TAG_INVALID', $key);
            }
            $tags[] = $tag;
        }
        sort($tags, SORT_STRING);

        foreach ($this->orderedRuntimeTags($tags, $runtime) as $tag) {
            if (in_array($tag, $shell['preloaded_tags'] ?? self::DOCARA_SHELL_RUNTIME_TAGS, true)
                && $shell['preload_boot'] !== null
            ) {
                continue;
            }
            $component = $runtime['components'][$tag] ?? null;
            if (! is_array($component) || ! is_string($component['javascript'] ?? null)) {
                throw new FrameworkComponentException('FRAMEWORK_RUNTIME_COMPONENT_MISSING', $tag);
            }
            if (is_string($component['css'] ?? null) && $component['css'] !== '') {
                $projectedAsset = $this->smartAsset($component['css'], $cacheVersion);
                $assets[] = [
                    'key' => 'simai.framework.' . str_replace('-', '_', $tag) . '.css',
                    'kind' => 'css',
                    'url' => $projectedAsset['url'],
                    'source_revision' => $smartCommit,
                    'sha256' => $projectedAsset['sha256'],
                ];
            }
            $projectedAsset = $this->smartAsset($component['javascript'], $cacheVersion);
            $assets[] = [
                'key' => 'simai.framework.' . str_replace('-', '_', $tag) . '.js',
                'kind' => 'smart_javascript',
                'tag' => $tag,
                'url' => $projectedAsset['url'],
                'source_revision' => $smartCommit,
                'sha256' => $projectedAsset['sha256'],
            ];
        }

        // The page language's Framework language file (owner decision C282):
        // the Framework's bundles say English only, and a page in another
        // language loads core/lang/<code>.js before core and every Smart
        // script, so the components draw their own words from the first paint
        // without fetching the parts one by one.
        $languageFile = $html === null ? null : $this->pageLanguageFile($html);
        if ($languageFile !== null) {
            $firstScript = count($assets);
            foreach ($assets as $index => $asset) {
                if (in_array($asset['kind'] ?? null, ['javascript', 'preloaded_smart_javascript'], true)) {
                    $firstScript = $index;

                    break;
                }
            }
            array_splice($assets, $firstScript, 0, [[
                'key' => 'simai.framework.language.js',
                'kind' => 'javascript',
                ...$this->runtimeBootAsset($uiCommit, 'ui/distr/' . $languageFile, $cacheVersion),
            ]]);
        }

        $assets[] = [
            'key' => 'simai.framework.core.js',
            'kind' => 'javascript',
            // Core's own preload of its chunks (core-rules, core-system,
            // core-loader) repeats core.js's query, while the chunk imports
            // carry none: a query here made the browser fetch each chunk twice.
            // The commit-addressed runtime path already names the release.
            ...$this->runtimeBootAsset($uiCommit, (string) $boot['javascript'], $cacheVersion, false),
        ];

        $this->assertImmutable($assets);

        return new FrameworkAssetPlan(
            $this->repository->pairId(),
            $assets,
            $shell['generated_assets'],
            $shell['preload'],
            $shell['diagnostics'],
        );
    }

    /**
     * The projected language file for the page's language (`<html lang>`,
     * its primary subtag), or null: English and a language the Framework has
     * no file for need none.
     */
    private function pageLanguageFile(string $html): ?string
    {
        if ($this->repository->runtimeProjection() === null
            || preg_match('/<html\b[^>]*\slang\s*=\s*["\']?([A-Za-z]{2,3})(?:[-_][^"\'\s>]*)?["\']?/i', $html, $match) !== 1
        ) {
            return null;
        }
        $path = 'core/lang/' . strtolower($match[1]) . '.js';

        return $this->repository->hasRuntimeAsset($path) ? $path : null;
    }

    /**
     * Whether every product package has the minified twin of each component
     * script and stylesheet it carries: the Loader names files of the free
     * release and of every package the same way.
     *
     * @param  array<string, array<string, mixed>>  $packageProjections
     */
    private static function packagesCarryTwins(array $packageProjections): bool
    {
        foreach ($packageProjections as $package) {
            $files = is_array($package['files'] ?? null) ? $package['files'] : [];
            foreach (array_keys($files) as $relativePath) {
                if (preg_match('#^smart/([a-z][a-z0-9-]*)/(css|js)/\1\.(css|js)$#D', (string) $relativePath) === 1
                    && ! isset($files[(string) preg_replace('/\.(css|js)$/D', '.min.$1', (string) $relativePath)])
                ) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $typography
     * @return list<array<string, mixed>>
     */
    private function typographyFontPreloads(array $typography): array
    {
        $assets = [];
        foreach (['font_49594fb515ba00213fc3', 'font_4f2981d82860061bca3e'] as $key) {
            $record = $typography['files'][$key] ?? null;
            if (! is_array($record)
                || ! is_string($record['public'] ?? null)
                || ! is_string($record['sha256'] ?? null)
            ) {
                throw new FrameworkComponentException('FRAMEWORK_TYPOGRAPHY_PRELOAD_MISSING', $key);
            }
            $assets[] = [
                'key' => 'simai.framework.typography.preload.' . substr($key, 5),
                'kind' => 'font_preload',
                'url' => $this->typographyUrl($record['public']),
                'source_revision' => (string) $typography['distribution']['revision'],
                'sha256' => $record['sha256'],
            ];
        }

        return $assets;
    }

    /**
     * Preloads for the text faces the runtime foundation declares.
     *
     * The faces are read from the pinned core.css, never from a list: the
     * family is the first one in --sf-text--family, the Latin face is the one
     * whose unicode-range covers A-Z and a-z, and the Cyrillic face, preloaded
     * only on a page whose language is written in Cyrillic, is the one that
     * covers А-я. Each href is the URL the stylesheet's url() resolves to, so
     * the browser reuses the preload instead of fetching the face again. A
     * pair whose core.css declares no such faces gets no preload.
     *
     * @param  array<string, mixed>|null  $runtimeProjection
     * @return list<array<string, mixed>>
     */
    private function runtimeFontPreloads(
        ?array $runtimeProjection,
        string $uiBase,
        string $uiCommit,
        ?string $html,
    ): array {
        $stylesheet = 'core/css/core.css';
        if ($runtimeProjection === null
            || ! isset($this->repository->runtimeManifest()['files'][$stylesheet])
        ) {
            return [];
        }
        $paths = self::foundationFontPreloadPaths(
            $this->repository->bundledRuntimeAsset($stylesheet),
            $stylesheet,
            $html !== null && self::pageUsesCyrillic($html),
        );
        $assets = [];
        foreach ($paths as $script => $relativePath) {
            $assets[] = [
                'key' => 'simai.framework.foundation.preload.' . $script,
                'kind' => 'font_preload',
                'url' => $uiBase . '/' . $relativePath,
                'source_revision' => $uiCommit,
                'sha256' => $this->repository->runtimeAssetRecord($relativePath)['sha256'],
            ];
        }

        return $assets;
    }

    /**
     * The distribution paths of the text faces worth preloading, read from a
     * foundation stylesheet: the family is the first one in --sf-text--family,
     * the Latin face covers A-Z and a-z, and the Cyrillic face, asked for only
     * when the page needs it, covers А-я. A stylesheet without such faces
     * yields nothing.
     *
     * @return array<string, string> script => path relative to distr/
     */
    public static function foundationFontPreloadPaths(string $css, string $stylesheet, bool $cyrillic): array
    {
        if (preg_match('/--sf-text--family\s*:\s*([^;{}]+)/', $css, $familyMatch) !== 1) {
            return [];
        }
        $family = trim(explode(',', $familyMatch[1])[0], " \t\n\r\"'");
        if ($family === '') {
            return [];
        }

        $scripts = ['latin' => [[0x41, 0x5A], [0x61, 0x7A]]];
        if ($cyrillic) {
            $scripts['cyrillic'] = [[0x410, 0x44F]];
        }

        preg_match_all('/@font-face\s*\{([^}]*)\}/i', $css, $faces);
        $paths = [];
        foreach ($scripts as $script => $required) {
            foreach ($faces[1] as $face) {
                if (preg_match('/font-family\s*:\s*([^;]+)/i', $face, $faceFamily) !== 1
                    || trim($faceFamily[1], " \t\n\r\"'") !== $family
                    || preg_match('/unicode-range\s*:\s*([^;]+)/i', $face, $range) !== 1
                    || preg_match('/url\(\s*(["\']?)([^"\')]+)\1\s*\)\s*format\(\s*["\']woff2["\']\s*\)/i', $face, $source) !== 1
                    || ! self::unicodeRangeCovers($range[1], $required)
                ) {
                    continue;
                }
                $relativePath = self::resolveRuntimeReference(dirname($stylesheet), $source[2]);
                if ($relativePath === null || ! str_starts_with($relativePath, 'core/')) {
                    throw new FrameworkComponentException('FRAMEWORK_RUNTIME_FONT_PRELOAD_INVALID', $source[2]);
                }
                $paths[$script] = $relativePath;
                break;
            }
        }

        return $paths;
    }

    public static function pageUsesCyrillic(string $html): bool
    {
        if (preg_match('~<html\b[^>]*\blang\s*=\s*(["\']?)([A-Za-z]{2,3})(?:[-_][A-Za-z0-9-]*)?\1~i', $html, $match) !== 1) {
            return false;
        }

        return in_array(strtolower($match[2]), [
            'ab', 'av', 'ba', 'be', 'bg', 'ce', 'cv', 'kk', 'kv', 'ky', 'mk', 'mn',
            'os', 'ru', 'sah', 'sr', 'tg', 'tt', 'udm', 'uk',
        ], true);
    }

    /** @param list<array{int, int}> $required */
    private static function unicodeRangeCovers(string $range, array $required): bool
    {
        $spans = [];
        foreach (explode(',', $range) as $part) {
            if (preg_match('/^\s*U\+([0-9a-f?]{1,6})(?:-([0-9a-f]{1,6}))?\s*$/i', $part, $bounds) !== 1) {
                continue;
            }
            $spans[] = [
                (int) hexdec(str_replace('?', '0', $bounds[1])),
                (int) hexdec(str_replace('?', 'f', $bounds[2] ?? '' ?: $bounds[1])),
            ];
        }
        foreach ($required as [$low, $high]) {
            for ($codepoint = $low; $codepoint <= $high; $codepoint++) {
                $covered = false;
                foreach ($spans as [$from, $to]) {
                    if ($codepoint >= $from && $codepoint <= $to) {
                        $covered = true;
                        break;
                    }
                }
                if (! $covered) {
                    return false;
                }
            }
        }

        return true;
    }

    private static function resolveRuntimeReference(string $directory, string $reference): ?string
    {
        $reference = preg_split('/[?#]/', trim($reference), 2)[0] ?? '';
        if ($reference === '' || str_starts_with($reference, '/') || preg_match('#^[a-z][a-z0-9+.-]*:#i', $reference) === 1) {
            return null;
        }
        $segments = [];
        foreach (explode('/', $directory . '/' . $reference) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                if ($segments === []) {
                    return null;
                }
                array_pop($segments);

                continue;
            }
            $segments[] = $segment;
        }

        return $segments === [] ? null : implode('/', $segments);
    }

    /**
     * @return array{
     *   manifest:array<string,mixed>,
     *   font_url:string,
     *   receipt:array<string,mixed>
     * }
     */
    private function iconShellSubset(): array
    {
        $manifestBytes = $this->repository->bundledPortableAsset(self::ICON_SUBSET_MANIFEST);
        if (! hash_equals(self::ICON_SUBSET_MANIFEST_SHA256, hash('sha256', $manifestBytes))) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_SUBSET_MANIFEST_HASH_MISMATCH');
        }
        try {
            $manifest = json_decode($manifestBytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_SUBSET_MANIFEST_INVALID');
        }
        if (! is_array($manifest)
            || ($manifest['schema'] ?? null) !== 'sf.icon_subset.v1'
            || ($manifest['family'] ?? null) !== 'outlined'
            || ! is_array($manifest['icons'] ?? null)
            || ! array_is_list($manifest['icons'])
            || $manifest['icons'] === []
            || ! is_string($manifest['font_family'] ?? null)
            || ! is_array($manifest['files']['font'] ?? null)
            || ! is_array($manifest['files']['css'] ?? null)
            || ! is_string($manifest['files']['css']['path'] ?? null)
            || ! is_string($manifest['files']['css']['sha256'] ?? null)
            || ! is_string($manifest['files']['font']['path'] ?? null)
            || ! is_string($manifest['files']['font']['sha256'] ?? null)
            || ! is_int($manifest['files']['font']['size'] ?? null)
            || ! is_string($manifest['source']['sha256'] ?? null)
            || ! is_string($manifest['packet_sha256'] ?? null)
            || ! hash_equals(self::ICON_SUBSET_PACKET_SHA256, $manifest['packet_sha256'])
        ) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_SUBSET_MANIFEST_INVALID');
        }
        $icons = $manifest['icons'];
        $sortedIcons = $icons;
        sort($sortedIcons, SORT_STRING);
        if ($icons !== $sortedIcons || count($icons) !== count(array_unique($icons))) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_SUBSET_MANIFEST_INVALID');
        }

        $directory = dirname(self::ICON_SUBSET_MANIFEST);
        $cssRelative = $directory . '/' . $manifest['files']['css']['path'];
        $cssBytes = $this->repository->bundledPortableAsset($cssRelative);
        if (! hash_equals($manifest['files']['css']['sha256'], hash('sha256', $cssBytes))) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_SUBSET_CSS_HASH_MISMATCH');
        }
        $fontRelative = $directory . '/' . $manifest['files']['font']['path'];
        $fontBytes = $this->repository->bundledPortableBinaryAsset(
            $fontRelative,
            $manifest['files']['font']['sha256'],
        );
        if (strlen($fontBytes) !== $manifest['files']['font']['size']) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_SUBSET_FONT_SIZE_MISMATCH');
        }
        $public = '_docara/' . $fontRelative;

        return [
            'manifest' => $manifest,
            'font_url' => $this->projectedPublicUrl($public),
            'receipt' => [
                'schema' => 'sf.icon_subset.v1',
                'family' => 'outlined',
                'icons' => $icons,
                'source_sha256' => $manifest['source']['sha256'],
                'font_sha256' => $manifest['files']['font']['sha256'],
                'font_size' => $manifest['files']['font']['size'],
                'font_url' => $this->projectedPublicUrl($public),
                'css_sha256' => $manifest['files']['css']['sha256'],
                'manifest_sha256' => hash('sha256', $manifestBytes),
                'packet_sha256' => $manifest['packet_sha256'],
                'fallback' => 'icon_catalog_then_local_full_font',
            ],
        ];
    }

    /**
     * The icon catalogue index and the URL of each instance, checked against
     * the pinned index hash, each instance manifest and each font file.
     *
     * The index also names the characters the shell subset maps: the
     * subset draws exactly the icon names written with them, as the script
     * that made the index proved against these subset bytes.
     *
     * @param  array<string,mixed>  $subset
     * @return array{
     *   revision:string,
     *   index_sha256:string,
     *   tag:string,
     *   subset_icons:list<string>,
     *   subset_weights:list<int>,
     *   urls:array<string,array<int,array<int,string>>>,
     *   receipt:array<string,mixed>
     * }
     */
    private function iconCatalog(array $subset): array
    {
        $indexBytes = $this->repository->bundledPortableAsset(self::ICON_CATALOG_INDEX);
        $indexSha256 = hash('sha256', $indexBytes);
        if (! hash_equals(self::ICON_CATALOG_INDEX_SHA256, $indexSha256)) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_CATALOG_INDEX_HASH_MISMATCH');
        }
        try {
            $index = json_decode($indexBytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_CATALOG_INDEX_INVALID');
        }
        $directory = dirname(self::ICON_CATALOG_INDEX);
        $revision = basename($directory);
        if (! is_array($index)
            || ($index['schema'] ?? null) !== 'docara.icon_catalog.v1'
            || ($index['source']['revision'] ?? null) !== $revision
            || ($index['axes'] ?? null) !== ['GRAD' => 0, 'opsz' => 24]
            || ! is_int($index['icons']['count'] ?? null)
            || ! is_array($index['instances'] ?? null)
            || ! array_is_list($index['instances'])
            || count($index['instances']) !== count(self::ICON_CATALOG_FAMILIES) * count(self::ICON_CATALOG_WEIGHTS) * 2
            || ($index['shell_subset']['font_sha256'] ?? null) !== $subset['manifest']['files']['font']['sha256']
            || ! is_string($index['shell_subset']['characters'] ?? null)
            || preg_match('/^[a-z0-9_]+$/D', $index['shell_subset']['characters']) !== 1
        ) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_CATALOG_INDEX_INVALID');
        }
        $characters = $index['shell_subset']['characters'];
        $named = count_chars(implode('', $subset['manifest']['icons']), 3);
        if ($characters !== $named) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_CATALOG_INDEX_INVALID');
        }
        $urls = [];
        foreach ($index['instances'] as $instance) {
            $family = $instance['family'] ?? null;
            $weight = $instance['weight'] ?? null;
            $fill = $instance['fill'] ?? null;
            $font = $instance['font'] ?? null;
            $manifestRecord = $instance['manifest'] ?? null;
            if (! in_array($family, self::ICON_CATALOG_FAMILIES, true)
                || ! in_array($weight, self::ICON_CATALOG_WEIGHTS, true)
                || ! in_array($fill, [0, 1], true)
                || isset($urls[$family][$fill][$weight])
                || ! is_array($font)
                || ! is_string($font['path'] ?? null)
                || preg_match('/^material-symbols-' . $family . '\.[a-f0-9]{20}\.woff2$/D', $font['path']) !== 1
                || ! is_string($font['sha256'] ?? null)
                || ! is_int($font['size'] ?? null)
                || ! is_array($manifestRecord)
                || ! is_string($manifestRecord['path'] ?? null)
                || ! is_string($manifestRecord['sha256'] ?? null)
            ) {
                throw new FrameworkComponentException('FRAMEWORK_ICON_CATALOG_INDEX_INVALID');
            }
            $manifestBytes = $this->repository->bundledPortableAsset($directory . '/' . $manifestRecord['path']);
            if (! hash_equals($manifestRecord['sha256'], hash('sha256', $manifestBytes))) {
                throw new FrameworkComponentException('FRAMEWORK_ICON_CATALOG_MANIFEST_HASH_MISMATCH', $manifestRecord['path']);
            }
            $manifest = json_decode($manifestBytes, true, 512, JSON_THROW_ON_ERROR);
            if (! is_array($manifest)
                || ($manifest['schema'] ?? null) !== 'sf.icon_subset.v1'
                || ($manifest['family'] ?? null) !== $family
                || ($manifest['axes'] ?? null) !== ['FILL' => [$fill], 'GRAD' => [0], 'opsz' => [24], 'wght' => [$weight]]
                || ($manifest['source']['revision'] ?? null) !== $revision
                || ($manifest['files']['font'] ?? null) !== $font
                || ! is_array($manifest['icons'] ?? null)
                || count($manifest['icons']) !== $index['icons']['count']
            ) {
                throw new FrameworkComponentException('FRAMEWORK_ICON_CATALOG_MANIFEST_INVALID', $manifestRecord['path']);
            }
            $fontRelative = $directory . '/' . $font['path'];
            if (strlen($this->repository->bundledPortableBinaryAsset($fontRelative, $font['sha256'])) !== $font['size']) {
                throw new FrameworkComponentException('FRAMEWORK_ICON_CATALOG_FONT_SIZE_MISMATCH', $font['path']);
            }
            $urls[$family][$fill][$weight] = $this->projectedPublicUrl('_docara/' . $fontRelative);
        }

        return [
            'revision' => $revision,
            'index_sha256' => $indexSha256,
            'tag' => substr($indexSha256, 0, 12),
            'subset_icons' => $subset['manifest']['icons'],
            'subset_weights' => $subset['manifest']['axes']['wght'] ?? [400],
            'urls' => $urls,
            'receipt' => [
                'schema' => 'docara.icon_catalog.v1',
                'index_sha256' => $indexSha256,
                'source_revision' => $revision,
                'icons' => $index['icons']['count'],
                'families' => self::ICON_CATALOG_FAMILIES,
                'weights' => self::ICON_CATALOG_WEIGHTS,
                'fills' => [0, 1],
            ],
        ];
    }

    /** @param array<string,mixed> $subset @return array<string,mixed> */
    private function iconSubsetFontPreload(array $subset): array
    {
        return [
            'key' => 'simai.framework.icons.preload.outlined_subset',
            'kind' => 'font_preload',
            'url' => $subset['font_url'],
            'source_revision' => $subset['manifest']['source']['revision'],
            'sha256' => $subset['manifest']['files']['font']['sha256'],
        ];
    }

    /**
     * @param  array<string, mixed>  $icons
     * @return list<array<string, mixed>>
     */
    private function iconFontPreloads(array $icons): array
    {
        $record = $icons['files']['outlined'] ?? null;
        if (! is_array($record)
            || ! is_string($record['public'] ?? null)
            || ! is_string($record['sha256'] ?? null)
            || ! is_string($icons['source']['revision'] ?? null)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_PRELOAD_MISSING', 'outlined');
        }

        return [[
            'key' => 'simai.framework.icons.preload.outlined',
            'kind' => 'font_preload',
            'url' => $this->projectedPublicUrl($record['public']),
            'source_revision' => $icons['source']['revision'],
            'sha256' => $record['sha256'],
        ]];
    }

    /**
     * @param  list<string>  $componentKeys
     * @param  list<string>  $additionalRuntimeTags
     */
    public function assertExactProjection(
        array $componentKeys,
        array $additionalRuntimeTags = [],
    ): FrameworkAssetPlan {
        $plan = $this->plan($componentKeys, $additionalRuntimeTags);
        $expected = array_keys($this->repository->assetProjection()['files']);
        sort($expected, SORT_STRING);

        // Validate every locked file before an output directory can be
        // cleaned, including a file that is not reachable from any admitted
        // component. The exact closure check below then rejects such extras.
        foreach ($expected as $relativePath) {
            $this->repository->bundledAsset($relativePath);
        }

        $actual = [];
        $prefix = rtrim($this->assetBase, '/') . '/';
        foreach ($plan->assets as $asset) {
            $url = $asset['url'] ?? null;
            if (! is_string($url)) {
                continue;
            }
            $path = parse_url($url, PHP_URL_PATH);
            if (! is_string($path) || ! str_starts_with($path, $prefix)) {
                continue;
            }
            $relativePath = rawurldecode(substr($path, strlen($prefix)));
            if ($relativePath === '' || str_contains($relativePath, "\0")) {
                throw new FrameworkComponentException(
                    'FRAMEWORK_ASSET_PROJECTION_CLOSURE_MISMATCH',
                    $relativePath,
                );
            }
            $actual[] = $relativePath;
        }
        $actual = array_values(array_unique($actual));
        sort($actual, SORT_STRING);
        // A page links a twin in place of its readable entrypoint, and the
        // twin's licence file is not linked at all.
        $linked = array_fill_keys($expected, true);
        foreach ($expected as $relativePath) {
            $readable = (string) preg_replace('/\.min\.(css|js)(?:\.LICENSE\.txt)?$/D', '.$1', $relativePath);
            if (! isset($linked[$readable])) {
                throw new FrameworkComponentException('FRAMEWORK_ASSET_NOT_PROJECTED', $readable);
            }
        }
        $expected = array_values(array_filter(
            $expected,
            static fn (string $relativePath): bool => match (true) {
                str_ends_with($relativePath, '.LICENSE.txt') => false,
                str_contains($relativePath, '.min.') => true,
                default => ! isset($linked[(string) preg_replace('/\.(css|js)$/D', '.min.$1', $relativePath)]),
            },
        ));
        if ($actual !== $expected) {
            throw new FrameworkComponentException(
                'FRAMEWORK_ASSET_PROJECTION_CLOSURE_MISMATCH',
                implode(',', array_values(array_diff($expected, $actual))),
            );
        }

        return $plan;
    }

    /**
     * @param  list<string>  $tags
     * @param  array<string, mixed>  $runtime
     * @return list<string>
     */
    private function orderedRuntimeTags(array $tags, array $runtime): array
    {
        // Shared with the Smart sync script, which derives the eager asset
        // projection from the same closure this planner checks; both skip the
        // dependencies the Loader's rule registry reaches only lazily.
        try {
            $rules = json_decode($this->repository->bundledRuntimeAsset('rule/rule.json'), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_INVALID');
        }
        if (! is_array($rules) || ! array_is_list($rules)) {
            throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_INVALID');
        }

        return FrameworkRuntimeClosure::orderedTags($runtime, $tags, FrameworkRuntimeClosure::lazyTags($rules));
    }

    private const BREAKPOINT_RANK = ['default' => 0, 'sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4, 'xxl' => 5];

    /**
     * The registry lists a utility's breakpoint variants by name (lg before
     * md), but a wider breakpoint must come later in the cascade: with lg
     * first, md:grid-col-2 beat lg:grid-col-4 at every width from md up.
     * Variants of one utility keep their slots and are put in breakpoint
     * order; every other module stays where it was.
     *
     * @param  list<string>  $ordered
     * @return list<string>
     */
    public static function breakpointOrdered(array $ordered): array
    {
        $slots = [];
        foreach ($ordered as $index => $name) {
            $separator = strrpos($name, '/');
            if ($separator === false) {
                continue;
            }
            $variant = substr($name, $separator + 1);
            if (isset(self::BREAKPOINT_RANK[$variant])) {
                $slots[substr($name, 0, $separator)][] = $index;
            }
        }
        foreach ($slots as $indexes) {
            $names = array_map(static fn (int $index): string => $ordered[$index], $indexes);
            usort($names, static fn (string $left, string $right): int => self::BREAKPOINT_RANK[substr($left, strrpos($left, '/') + 1)]
                <=> self::BREAKPOINT_RANK[substr($right, strrpos($right, '/') + 1)]);
            foreach ($indexes as $position => $index) {
                $ordered[$index] = $names[$position];
            }
        }

        return $ordered;
    }

    /**
     * @param  array<string, mixed>  $runtime
     * @return array{
     *   generated_assets:list<array<string,mixed>>,
     *   dependency_assets:list<array<string,mixed>>,
     *   smart_assets:list<array<string,mixed>>,
     *   preload_boot:?string,
     *   preload:array<string,mixed>,
     *   diagnostics:list<array<string,string>>,
     *   runtime_tags:list<string>,
     *   preloaded_tags:list<string>
     * }
     */
    private function shellPlan(array $runtime, string $cacheVersion): array
    {
        $cssInputs = [];
        $dependencyAssets = [];
        $smartAssets = [];
        $modules = [];
        $loadedPlugins = [];
        $diagnostics = [];
        $metadataAvailable = $this->repository->runtimeProjection() !== null;

        $utilityModules = [];
        if ($metadataAvailable) {
            foreach (array_keys($this->repository->runtimeManifest()['files']) as $relativePath) {
                if (! is_string($relativePath)
                    || preg_match('#^utility/(.+)/css/[^/]+\.css$#D', $relativePath, $matches) !== 1
                ) {
                    continue;
                }
                $utilityModules[] = $matches[1];
            }
            $utilityModules = array_values(array_unique($utilityModules));
            sort($utilityModules, SORT_STRING);
            foreach ($utilityModules as $module) {
                $modules[] = $module;
                $loadedPlugins[$module] = ['css' => true, 'js' => false, 'ready' => true];
            }
        }

        $seenDependencies = [];
        $seenSmart = [];
        $addRelation = function (mixed $relation, string $owner) use (
            &$cssInputs,
            &$dependencyAssets,
            &$modules,
            &$loadedPlugins,
            &$seenDependencies,
            $runtime,
            $cacheVersion,
        ): void {
            if (! is_array($relation)
                || ! $this->hasExactKeys($relation, ['plugin', 'type', 'css', 'javascript'])
                || ! is_string($relation['plugin'] ?? null)
                || preg_match('/^[a-z][a-z0-9-]*$/D', $relation['plugin']) !== 1
                || ($relation['type'] ?? null) !== 'component'
                || ! is_string($relation['css'] ?? null)
                || ! is_string($relation['javascript'] ?? null)
            ) {
                throw new FrameworkComponentException('FRAMEWORK_SHELL_PRELOAD_METADATA_INVALID', $owner);
            }
            $relationPlugin = $relation['plugin'];
            if (isset($seenDependencies[$relationPlugin])) {
                return;
            }
            $cssPath = $relation['css'];
            $javascriptPath = $relation['javascript'];
            $cssBytes = $this->repository->bundledRuntimeAsset($cssPath);
            $javascript = $this->runtimeAsset($javascriptPath);
            $cssInputs[] = $this->cssInput('runtime/' . $cssPath, $cssPath, $cssBytes, 'runtime');
            $dependencyAssets[] = [
                'key' => 'simai.framework.preloaded.component.' . str_replace('-', '_', $relationPlugin) . '.js',
                'kind' => 'javascript',
                'url' => $javascript['url'] . '?sf_v=' . rawurlencode($cacheVersion),
                'source_revision' => (string) $runtime['ui']['commit'],
                'sha256' => $javascript['sha256'],
            ];
            $modules[] = $relationPlugin;
            $loadedPlugins[$relationPlugin] = ['css' => true, 'js' => true, 'ready' => true];
            $seenDependencies[$relationPlugin] = true;
        };

        $shellMetadata = $runtime['shell'] ?? null;
        if (! $metadataAvailable
            || ! is_array($shellMetadata)
            || ! $this->hasExactKeys($shellMetadata, ['relations'])
            || ! is_array($shellMetadata['relations'])
            || ! array_is_list($shellMetadata['relations'])
            || $shellMetadata['relations'] === []
        ) {
            $metadataAvailable = false;
        } else {
            foreach ($shellMetadata['relations'] as $relation) {
                $addRelation($relation, 'docara-shell');
            }
        }
        foreach ($this->orderedRuntimeTags(self::DOCARA_SHELL_RUNTIME_TAGS, $runtime) as $tag) {
            $component = $runtime['components'][$tag] ?? null;
            $loader = is_array($component) ? ($component['loader'] ?? null) : null;
            if (! $metadataAvailable
                || ! is_array($loader)
                || ! is_string($loader['plugin'] ?? null)
                || preg_match('/^cl-[a-z][a-z0-9-]*$/D', $loader['plugin']) !== 1
                || ! is_array($loader['relations'] ?? null)
                || ! array_is_list($loader['relations'])
            ) {
                $metadataAvailable = false;
                break;
            }
            $plugin = $loader['plugin'];
            foreach ($loader['relations'] as $relation) {
                $addRelation($relation, $tag);
            }

            if (! isset($seenSmart[$plugin])) {
                if (is_string($component['css'] ?? null) && $component['css'] !== '') {
                    $smartCssPath = (string) $component['css'];
                    if (! str_starts_with($smartCssPath, 'smart/')) {
                        throw new FrameworkComponentException('FRAMEWORK_SMART_ASSET_PATH_INVALID', $smartCssPath);
                    }
                    $smartCssRelative = substr($smartCssPath, strlen('smart/'));
                    $cssInputs[] = $this->cssInput(
                        'smart/' . $smartCssRelative,
                        $smartCssRelative,
                        $this->repository->bundledAsset($smartCssRelative),
                        'smart',
                    );
                }
                $smartJavascript = $this->smartAsset((string) $component['javascript'], $cacheVersion);
                $smartAssets[] = [
                    'key' => 'simai.framework.preloaded.' . str_replace('-', '_', $tag) . '.js',
                    'kind' => 'preloaded_smart_javascript',
                    'tag' => $tag,
                    'url' => $smartJavascript['url'],
                    'source_revision' => (string) $runtime['ui_smart']['commit'],
                    'sha256' => $smartJavascript['sha256'],
                ];
                $modules[] = $plugin;
                $loadedPlugins[$plugin] = ['css' => true, 'js' => true, 'ready' => true];
                $seenSmart[$plugin] = true;
            }
        }

        if (! $metadataAvailable) {
            $cssInputs = [];
            $dependencyAssets = [];
            $smartAssets = [];
            $modules = [];
            $loadedPlugins = [];
            $diagnostics[] = [
                'code' => 'FRAMEWORK_SHELL_PRELOAD_METADATA_MISSING',
                'severity' => 'warning',
                'message' => 'The pinned Framework lock has no exact shell preload metadata; dynamic loading remains active.',
            ];
        }

        $shellBytes = $this->repository->bundledPortableAsset(self::SHELL_CSS_SOURCE);
        $cssInputs[] = $this->cssInput(
            'portable/' . self::SHELL_CSS_SOURCE,
            self::SHELL_CSS_SOURCE,
            $shellBytes,
            'portable',
        );
        $generatedAssets = $this->generatedShellCss($cssInputs);

        if (! $metadataAvailable) {
            return [
                'generated_assets' => $generatedAssets,
                'dependency_assets' => [],
                'smart_assets' => [],
                'preload_boot' => null,
                'preload' => [
                    'schema' => 'docara.framework_preload.v1',
                    'mode' => 'dynamic_fallback',
                    'modules' => [],
                    'loaded_plugins' => [],
                    'asset_order' => [],
                ],
                'diagnostics' => $diagnostics,
                'runtime_tags' => self::DOCARA_SHELL_RUNTIME_TAGS,
                'preloaded_tags' => [],
            ];
        }

        $modules = array_values(array_unique($modules));
        ksort($loadedPlugins, SORT_STRING);
        $preload = [
            'schema' => 'docara.framework_preload.v1',
            'mode' => 'static_shell',
            'modules' => $modules,
            'loaded_plugins' => $loadedPlugins,
            'asset_order' => [
                'simai.framework.smart_base.js',
                ...array_column($dependencyAssets, 'key'),
                ...array_column($smartAssets, 'key'),
                'simai.framework.core.js',
            ],
        ];
        $preloadBoot = 'window.SF_PRELOADED='
            . json_encode(
                ['modules' => $modules, 'loadedPlugins' => $loadedPlugins],
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES,
            )
            . ';';

        return [
            'generated_assets' => $generatedAssets,
            'dependency_assets' => $dependencyAssets,
            'smart_assets' => $smartAssets,
            'preload_boot' => $preloadBoot,
            'preload' => $preload,
            'diagnostics' => [],
            'runtime_tags' => self::DOCARA_SHELL_RUNTIME_TAGS,
            'preloaded_tags' => self::DOCARA_SHELL_RUNTIME_TAGS,
        ];
    }

    /**
     * Resolve the exact first-frame resource closure from the same Loader rule
     * registry used by SIMAI Framework in dynamic mode.
     *
     * @param  array<string, mixed>  $runtime
     * @return array{
     *   generated_assets:list<array<string,mixed>>,
     *   dependency_assets:list<array<string,mixed>>,
     *   smart_assets:list<array<string,mixed>>,
     *   preload_boot:string,
     *   preload:array<string,mixed>,
     *   diagnostics:list<array<string,string>>,
     *   runtime_tags:list<string>,
     *   preloaded_tags:list<string>
     * }
     */
    private function productionHtmlPlan(string $html, array $runtime, string $cacheVersion): array
    {
        $page = $this->scanMarkup($html);
        $firstScreen = $this->scanMarkup(self::firstScreenHtml($html));
        $docaraSmartCss = $page['docara_smart_css'];
        $scanHtml = $page['scan'];
        $ruleBytes = $this->repository->bundledRuntimeAsset('rule/rule.json');
        try {
            $rules = json_decode($ruleBytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_INVALID');
        }
        if (! is_array($rules) || ! array_is_list($rules) || $rules === []) {
            throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_INVALID');
        }

        $byName = [];
        $selected = [];
        $firstScreenSelected = [];
        $tagToRule = [];
        // Whether a scan of the markup selects a rule by its tag or its
        // Loader regex.
        $selects = function (array $scan, string $name, array $rule): bool {
            foreach ($rule['tags'] ?? [] as $tag) {
                if (preg_match('/<\s*' . preg_quote($tag, '/') . '\b/i', $scan['scan']) === 1) {
                    return true;
                }
            }
            $loaderRegex = $rule['regex'] ?? null;

            return $loaderRegex !== null && $this->loaderRegexMatches(
                $loaderRegex,
                $name,
                in_array($name, self::CODE_MARKUP_RULES, true) ? $scan['code'] : $scan['scan'],
                ($rule['type'] ?? 'utility') === 'utility' ? $scan['class_tokens'] : [],
            );
        };
        foreach ($rules as $order => $rule) {
            $name = is_array($rule) ? ($rule['name'] ?? null) : null;
            if (! is_string($name)
                || preg_match('/^[A-Za-z][A-Za-z0-9-]*(?:\/[A-Za-z0-9-]+)?$/D', $name) !== 1
                || isset($byName[$name])
            ) {
                throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_ENTRY_INVALID', (string) $order);
            }
            $rule['_order'] = $order;
            $byName[$name] = $rule;

            $tags = $rule['tags'] ?? [];
            if (! is_array($tags) || ! array_is_list($tags)) {
                throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_TAGS_INVALID', $name);
            }
            foreach ($tags as $tag) {
                if (! is_string($tag) || preg_match('/^sf-[a-z][a-z0-9-]*$/D', $tag) !== 1) {
                    throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_TAG_INVALID', $name);
                }
                if (isset($tagToRule[$tag]) && $tagToRule[$tag] !== $name) {
                    throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_TAG_CONFLICT', $tag);
                }
                $tagToRule[$tag] = $name;
            }
            if ($selects($page, $name, $rule)) {
                $selected[$name] = true;
                if ($selects($firstScreen, $name, $rule)) {
                    $firstScreenSelected[$name] = true;
                }
            }
        }
        foreach (array_values($byName) as $ownerRule) {
            foreach (($ownerRule['relation'] ?? []) as $relation) {
                $dependency = is_array($relation) ? ($relation['name'] ?? null) : null;
                if (! is_string($dependency) || isset($byName[$dependency])) {
                    continue;
                }
                $mode = $relation['mode'] ?? null;
                $css = $relation['css'] ?? false;
                $javascript = $relation['js'] ?? false;
                if (! in_array($mode, ['utility', 'component'], true)
                    || ! is_bool($css)
                    || ! is_bool($javascript)
                    || (! $css && ! $javascript)
                ) {
                    throw new FrameworkComponentException('FRAMEWORK_RUNTIME_DEPENDENCY_MISSING', $dependency);
                }
                $byName[$dependency] = [
                    'name' => $dependency,
                    'type' => $mode,
                    'css' => $css,
                    'js' => $javascript,
                    'relation' => [],
                    '_synthetic_relation' => true,
                    '_order' => PHP_INT_MAX,
                ];
            }
        }

        // The rules a markup asks for by name (data-sf-require).
        $requiredRules = static function (string $markup) use ($byName): array {
            $required = [];
            if (preg_match_all(
                '/\bdata-sf-require\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i',
                $markup,
                $requirements,
                PREG_SET_ORDER,
            ) === false) {
                throw new FrameworkComponentException('FRAMEWORK_EXPLICIT_REQUIREMENT_INVALID');
            }
            foreach ($requirements as $match) {
                $raw = ($match[1] ?? '') !== '' ? (string) $match[1] : (string) ($match[2] ?? '');
                foreach (preg_split('/[\s,]+/', trim($raw)) ?: [] as $token) {
                    if ($token === '') {
                        continue;
                    }
                    if (preg_match('/^[a-z][a-z0-9-]*(?:\.[a-z][a-z0-9-]*)?$/D', $token) !== 1) {
                        throw new FrameworkComponentException('FRAMEWORK_EXPLICIT_REQUIREMENT_INVALID', $token);
                    }
                    if (str_starts_with($token, 'utility.')) {
                        $family = substr($token, strlen('utility.'));
                        $matched = false;
                        foreach (array_keys($byName) as $candidate) {
                            if (str_starts_with($candidate, $family . '/')) {
                                $required[$candidate] = true;
                                $matched = true;
                            }
                        }
                        if (! $matched) {
                            throw new FrameworkComponentException('FRAMEWORK_EXPLICIT_REQUIREMENT_UNKNOWN', $token);
                        }

                        continue;
                    }
                    $candidate = str_starts_with($token, 'smart.')
                        ? 'cl-' . substr($token, strlen('smart.'))
                        : (str_starts_with($token, 'component.')
                            ? substr($token, strlen('component.'))
                            : $token);
                    if (! isset($byName[$candidate])) {
                        throw new FrameworkComponentException('FRAMEWORK_EXPLICIT_REQUIREMENT_UNKNOWN', $token);
                    }
                    $required[$candidate] = true;
                }
            }

            return $required;
        };
        $selected += $requiredRules($scanHtml);
        $firstScreenSelected += array_intersect_key($requiredRules($firstScreen['scan']), $selected);

        // The ordered closure of the rules a markup selects: their eager
        // relations first, each rule once.
        $closureOf = function (array $selected) use ($rules, $byName): array {
            $ordered = [];
            $visiting = [];
            $visited = [];
            $visit = function (string $name) use (&$visit, &$ordered, &$visiting, &$visited, $byName): void {
                if (isset($visited[$name])) {
                    return;
                }
                if (isset($visiting[$name])) {
                    // The Framework loader registry contains intentional mutual
                    // relations (for example clipboard <-> highlight). They mean
                    // "load together", not an invalid executable dependency
                    // cycle. The first traversal still emits every member once.
                    return;
                }
                $rule = $byName[$name] ?? null;
                if (! is_array($rule)) {
                    throw new FrameworkComponentException('FRAMEWORK_RUNTIME_DEPENDENCY_MISSING', $name);
                }
                $visiting[$name] = true;
                $relations = $rule['relation'] ?? [];
                if (! is_array($relations) || ! array_is_list($relations)) {
                    throw new FrameworkComponentException('FRAMEWORK_RUNTIME_DEPENDENCY_INVALID', $name);
                }
                foreach ($relations as $relation) {
                    $dependency = is_array($relation) ? ($relation['name'] ?? null) : null;
                    if (! is_string($dependency)) {
                        throw new FrameworkComponentException('FRAMEWORK_RUNTIME_DEPENDENCY_INVALID', $name);
                    }
                    if (self::isLazyRelation($relation)) {
                        continue;
                    }
                    $visit($dependency);
                }
                unset($visiting[$name]);
                $visited[$name] = true;
                $ordered[] = $name;
            };
            foreach ($rules as $rule) {
                $name = (string) $rule['name'];
                if (isset($selected[$name])) {
                    $visit($name);
                }
            }
            // A Smart element on the page reaches another one lazily (sf-language
            // opens sf-menu-context), and the Loader links that one's stylesheets
            // when it loads it. A stylesheet-only component of such an element
            // (context-menu, kbd) is preloaded, so it sits in the shell and in
            // SF_PRELOADED and the Loader links nothing more. The lazily reached
            // element itself, with its script, stays with the Loader.
            foreach ($ordered as $name) {
                if (($byName[$name]['type'] ?? null) !== 'smart') {
                    continue;
                }
                foreach (($byName[$name]['relation'] ?? []) as $relation) {
                    $lazyName = is_array($relation) ? ($relation['name'] ?? null) : null;
                    if (! self::isLazyRelation($relation)
                        || ! is_string($lazyName)
                        || ($byName[$lazyName]['type'] ?? null) !== 'smart'
                    ) {
                        continue;
                    }
                    foreach (($byName[$lazyName]['relation'] ?? []) as $lazyRelation) {
                        $dependency = is_array($lazyRelation) ? ($lazyRelation['name'] ?? null) : null;
                        $dependencyRule = is_string($dependency) ? ($byName[$dependency] ?? null) : null;
                        if (! self::isLazyRelation($lazyRelation)
                            && is_array($dependencyRule)
                            && ($dependencyRule['type'] ?? null) === 'component'
                            && ($dependencyRule['css'] ?? false) === true
                            && ($dependencyRule['js'] ?? false) !== true
                            && ($dependencyRule['relation'] ?? []) === []
                        ) {
                            $visit((string) $dependency);
                        }
                    }
                }
            }

            return self::breakpointOrdered($ordered);
        };
        $ordered = $closureOf($selected);
        // What the first screen of the page draws (see firstScreenHtml()).
        $firstScreenRules = array_flip($closureOf($firstScreenSelected));

        $cssInputs = [];
        $afterPaintSources = [];
        $dependencyAssets = [];
        $smartAssets = [];
        $modules = [];
        $loadedPlugins = [];
        $runtimeTags = [];
        $preloadedTags = [];
        $diagnostics = [];
        $seenCss = [];
        $seenJavascript = [];
        $runtimeFiles = $this->repository->runtimeManifest()['files'];
        $smartByPlugin = [];
        foreach (($runtime['components'] ?? []) as $tag => $component) {
            $plugin = is_array($component) ? ($component['loader']['plugin'] ?? null) : null;
            if (is_string($tag) && is_string($plugin)) {
                $smartByPlugin[$plugin] ??= ['tag' => $tag, 'component' => $component];
            }
        }
        foreach ($byName as $name => $rule) {
            if (($rule['type'] ?? null) !== 'smart' || isset($smartByPlugin[$name])) {
                continue;
            }
            foreach (($rule['tags'] ?? []) as $tag) {
                $component = is_string($tag) ? ($runtime['components'][$tag] ?? null) : null;
                if (is_array($component)) {
                    $smartByPlugin[$name] = ['tag' => $tag, 'component' => $component];
                    break;
                }
            }
        }

        foreach ($ordered as $name) {
            $rule = $byName[$name];
            $type = $rule['type'] ?? 'utility';
            $modulePreloaded = true;
            $css = [];
            $javascript = [];
            if ($type === 'utility') {
                $leaf = str_contains($name, '/') ? substr($name, strrpos($name, '/') + 1) : $name;
                $css[] = 'utility/' . $name . '/css/' . $leaf . '.css';
            } elseif ($type === 'component' || $type === 'attribute') {
                if (($rule['css'] ?? false) === true) {
                    $css[] = 'component/' . $name . '/css/' . $name . '.css';
                }
                if (($rule['js'] ?? false) === true) {
                    $javascript[] = 'component/' . $name . '/js/' . $name . '.js';
                }
                $missingEntrypoints = array_values(array_filter(
                    [...$css, ...$javascript],
                    static fn (string $path): bool => ! isset($runtimeFiles[$path]),
                ));
                if ($missingEntrypoints !== []) {
                    $modulePreloaded = false;
                    $css = array_values(array_filter(
                        $css,
                        static fn (string $path): bool => isset($runtimeFiles[$path]),
                    ));
                    $javascript = [];
                    $diagnostics[] = [
                        'code' => 'FRAMEWORK_COMPONENT_DYNAMIC_FALLBACK',
                        'severity' => 'warning',
                        'message' => 'Component [' . $name . '] keeps dynamic behavior because an entrypoint is intentionally outside the bounded runtime projection.',
                    ];
                }
            } elseif ($type === 'smart') {
                $record = $smartByPlugin[$name] ?? null;
                if (! is_array($record) || ! is_array($record['component'] ?? null)) {
                    $diagnostics[] = [
                        'code' => 'FRAMEWORK_SMART_DYNAMIC_FALLBACK',
                        'severity' => 'warning',
                        'message' => 'Smart module [' . $name . '] remains assigned to the dynamic Loader because it is outside the bounded project component catalog.',
                    ];

                    continue;
                }
                $component = $record['component'];
                $tag = (string) $record['tag'];
                $projectedSmartFiles = $this->repository->assetProjection()['files'] ?? [];
                $dynamicProjection = $this->repository->dynamicAssetProjection();
                if (is_array($dynamicProjection)) {
                    $projectedSmartFiles = [
                        ...$projectedSmartFiles,
                        ...($dynamicProjection['files'] ?? []),
                    ];
                }
                $requiredSmartPaths = [];
                foreach ([$component['css'] ?? null, $component['javascript'] ?? null] as $lockedPath) {
                    if (! is_string($lockedPath) || $lockedPath === '') {
                        continue;
                    }
                    if (! str_starts_with($lockedPath, 'smart/')) {
                        throw new FrameworkComponentException('FRAMEWORK_SMART_ASSET_PATH_INVALID', $lockedPath);
                    }
                    $requiredSmartPaths[] = substr($lockedPath, strlen('smart/'));
                }
                if (array_filter(
                    $requiredSmartPaths,
                    static fn (string $path): bool => ! isset($projectedSmartFiles[$path]),
                ) !== []) {
                    $diagnostics[] = [
                        'code' => 'FRAMEWORK_SMART_DYNAMIC_FALLBACK',
                        'severity' => 'warning',
                        'message' => 'Smart module [' . $name . '] remains assigned to the dynamic Loader; its base component resources are planned statically.',
                    ];

                    continue;
                }
                $runtimeTags[] = $tag;
                $preloadedTags[] = $tag;
                // The rule's other tags name the same element (sf-close for
                // sf-button-close, sf-icon-button for sf-button-icon): the
                // Loader loads the rule once, and the shell already holds its
                // stylesheet. Linking that stylesheet again under the alias
                // made every page fetch the same bytes twice.
                foreach (($rule['tags'] ?? []) as $aliasTag) {
                    $alias = is_string($aliasTag) ? ($runtime['components'][$aliasTag] ?? null) : null;
                    if (is_array($alias)
                        && ($alias['css'] ?? null) === ($component['css'] ?? null)
                        && ($alias['javascript'] ?? null) === ($component['javascript'] ?? null)
                    ) {
                        $preloadedTags[] = $aliasTag;
                    }
                }
                if (is_string($component['css'] ?? null) && $component['css'] !== '') {
                    $smartPath = (string) $component['css'];
                    if (! str_starts_with($smartPath, 'smart/')) {
                        throw new FrameworkComponentException('FRAMEWORK_SMART_ASSET_PATH_INVALID', $smartPath);
                    }
                    $relative = substr($smartPath, strlen('smart/'));
                    if (! isset($seenCss['smart/' . $relative])) {
                        $cssInputs[] = $this->cssInput(
                            'smart/' . $relative,
                            $relative,
                            $this->repository->bundledAsset($relative),
                            'smart',
                        );
                        if (! isset($firstScreenRules[$name])) {
                            $afterPaintSources[$cssInputs[array_key_last($cssInputs)]['source']] = true;
                        }
                        $seenCss['smart/' . $relative] = true;
                    }
                }
                $smartJavascript = $this->smartAsset((string) $component['javascript'], $cacheVersion);
                if (! isset($seenJavascript['smart:' . $name])) {
                    $smartAssets[] = [
                        'key' => 'simai.framework.preloaded.' . str_replace('-', '_', $tag) . '.js',
                        'kind' => 'preloaded_smart_javascript',
                        'tag' => $tag,
                        'url' => $smartJavascript['url'],
                        'source_revision' => (string) $runtime['ui_smart']['commit'],
                        'sha256' => $smartJavascript['sha256'],
                    ];
                    $seenJavascript['smart:' . $name] = true;
                }
            } else {
                throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_TYPE_INVALID', $name);
            }
            if (($rule['_synthetic_relation'] ?? false) === true) {
                $missingEntrypoints = array_values(array_filter(
                    [...$css, ...$javascript],
                    static fn (string $path): bool => ! isset($runtimeFiles[$path]),
                ));
                if ($missingEntrypoints !== []) {
                    $modulePreloaded = false;
                    $css = [];
                    $javascript = [];
                    $diagnostics[] = [
                        'code' => 'FRAMEWORK_RELATION_DYNAMIC_FALLBACK',
                        'severity' => 'warning',
                        'message' => 'Loader relation [' . $name . '] has no projected entrypoint and remains dynamic.',
                    ];
                }
            }
            foreach (($rule['relation'] ?? []) as $relation) {
                $dependency = is_array($relation) ? ($relation['name'] ?? null) : null;
                if (is_string($dependency)
                    && ! self::isLazyRelation($relation)
                    && (($loadedPlugins[$dependency]['ready'] ?? false) !== true)
                ) {
                    $modulePreloaded = false;
                    $diagnostics[] = [
                        'code' => 'FRAMEWORK_RELATION_DYNAMIC_FALLBACK',
                        'severity' => 'warning',
                        'message' => 'Module [' . $name . '] remains dynamic because relation [' . $dependency . '] is not fully preloaded.',
                    ];
                }
            }

            foreach ($css as $path) {
                if (! isset($runtimeFiles[$path])) {
                    throw new FrameworkComponentException('FRAMEWORK_RUNTIME_ASSET_NOT_PROJECTED', $path);
                }
                if (! isset($seenCss['runtime/' . $path])) {
                    $cssInputs[] = $this->cssInput(
                        'runtime/' . $path,
                        $path,
                        $this->repository->bundledRuntimeAsset($path),
                        'runtime',
                    );
                    // Utilities style the shell and every block, so they
                    // never wait for the first paint.
                    if ($type !== 'utility' && ! isset($firstScreenRules[$name])) {
                        $afterPaintSources[$cssInputs[array_key_last($cssInputs)]['source']] = true;
                    }
                    $seenCss['runtime/' . $path] = true;
                }
            }
            foreach ($javascript as $path) {
                if (! isset($runtimeFiles[$path])) {
                    throw new FrameworkComponentException('FRAMEWORK_RUNTIME_ASSET_NOT_PROJECTED', $path);
                }
                if (! isset($seenJavascript['runtime/' . $path])) {
                    $asset = $this->runtimeAsset($path);
                    $dependencyAssets[] = [
                        'key' => 'simai.framework.preloaded.component.' . str_replace(['/', '-'], '_', $name) . '.js',
                        'kind' => 'javascript',
                        'url' => $asset['url'] . '?sf_v=' . rawurlencode($cacheVersion),
                        'source_revision' => (string) $runtime['ui']['commit'],
                        'sha256' => $asset['sha256'],
                    ];
                    $seenJavascript['runtime/' . $path] = true;
                }
            }
            if ($modulePreloaded) {
                $modules[] = $name;
                $loadedPlugins[$name] = [
                    'css' => $css !== [] || ($type === 'smart' && is_string(($smartByPlugin[$name]['component']['css'] ?? null))),
                    'js' => $javascript !== [] || $type === 'smart',
                    'ready' => true,
                ];
            }
        }

        $shellBytes = $this->repository->bundledPortableAsset(self::SHELL_CSS_SOURCE);
        $cssInputs[] = $this->cssInput(
            'portable/' . self::SHELL_CSS_SOURCE,
            self::SHELL_CSS_SOURCE,
            $shellBytes,
            'portable',
        );
        // Docara's own stylesheets of those elements come first, where the
        // page linked them before, and are bundled with the rest.
        $generatedAssets = $this->afterFirstPaint(
            $this->generatedShellCss([...$docaraSmartCss, ...$cssInputs]),
            $afterPaintSources,
        );
        $modules = array_values(array_unique($modules));
        $runtimeTags = array_values(array_unique($runtimeTags));
        sort($runtimeTags, SORT_STRING);
        $preloadedTags = array_values(array_unique($preloadedTags));
        sort($preloadedTags, SORT_STRING);
        ksort($loadedPlugins, SORT_STRING);
        $preload = [
            'schema' => 'simai.framework.asset_plan.v1',
            'mode' => 'production_exact',
            'rule_registry_sha256' => hash('sha256', $ruleBytes),
            'html_sha256' => hash('sha256', $scanHtml),
            'modules' => $modules,
            'loaded_plugins' => $loadedPlugins,
            'asset_order' => [
                'simai.framework.smart_base.js',
                ...array_column($dependencyAssets, 'key'),
                ...array_column($smartAssets, 'key'),
                'simai.framework.core.js',
            ],
        ];
        $preloadBoot = 'window.SF_PRELOADED=' . json_encode(
            ['modules' => $modules, 'loadedPlugins' => $loadedPlugins],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES,
        ) . ';';

        return [
            'generated_assets' => $generatedAssets,
            'dependency_assets' => $dependencyAssets,
            'smart_assets' => $smartAssets,
            'preload_boot' => $preloadBoot,
            'preload' => $preload,
            'diagnostics' => $diagnostics,
            'runtime_tags' => $runtimeTags,
            'preloaded_tags' => $preloadedTags,
        ];
    }

    /**
     * What the Loader rules are matched against in a page's markup: its body
     * with the documents of its examples, without code blocks (and with them,
     * for the rules of code markup), its class tokens and the stylesheets of
     * the Docara Smart elements it draws.
     *
     * @return array{scan:string, code:string, class_tokens:list<string>, docara_smart_css:list<array{source:string,path:string,sha256:string,content:string,root:string}>}
     */
    private function scanMarkup(string $html): array
    {
        $scanHtml = preg_match('~<body\b[^>]*>.*</body\s*>~is', $html, $bodyMatch) === 1
            ? (string) $bodyMatch[0]
            : $html;
        $exampleHtml = '';
        if (preg_match_all(
            '~<iframe\b(?=[^>]*\bdata-docara-example-frame\b)[^>]*\b(?:data-docara-)?srcdoc\s*=\s*(["\'])(.*?)\1[^>]*>~is',
            $scanHtml,
            $exampleMatches,
            PREG_SET_ORDER,
        ) === false) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_PLAN_HTML_INVALID');
        }
        foreach ($exampleMatches as $exampleMatch) {
            $exampleHtml .= "\n" . html_entity_decode(
                (string) ($exampleMatch[2] ?? ''),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8',
            );
        }
        $scanHtml = preg_replace(
            '/\b(?:data-docara-)?srcdoc\s*=\s*(?:"[^"]*"|\'[^\']*\')/is',
            '',
            $scanHtml,
        );
        if (! is_string($scanHtml)) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_PLAN_HTML_INVALID');
        }
        // The Docara Smart elements the page itself draws (not its examples).
        $docaraSmartCss = $this->docaraSmartCssInputs($scanHtml);
        $scanHtml .= $exampleHtml;
        // Code blocks are left out of the scan below, so that the text of a
        // code sample never selects a component. The Loader's own rules for
        // code markup (`<pre><code>`, `language-*`) still match the page in
        // the browser, so those rules alone are matched against the markup
        // with its code blocks kept.
        $codeScanHtml = preg_replace('~<(script|style)\b[^>]*>.*?</\1\s*>~is', '', $scanHtml);
        if (! is_string($codeScanHtml)) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_PLAN_HTML_INVALID');
        }
        $scanHtml = preg_replace(
            '~<(pre|code|script|style)\b[^>]*>.*?</\1\s*>~is',
            '',
            $scanHtml,
        );
        if (! is_string($scanHtml)) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_PLAN_HTML_INVALID');
        }
        $classTokens = $this->htmlClassTokens($scanHtml);

        return [
            'scan' => $scanHtml,
            'code' => $codeScanHtml,
            'class_tokens' => $classTokens,
            'docara_smart_css' => $docaraSmartCss,
        ];
    }

    /**
     * The markup of a page's first screen: the page up to its main region's
     * first second-level heading, and its footer.
     *
     * The header, the navigation and the sidebar come before the main
     * region and are all kept, and so is the start of the main region: the
     * title, the lead and the first block (a hero, and the blocks after it
     * up to the first section heading). A main region without a
     * second-level heading is kept whole. After the main region only the
     * footer is kept: the dialogs the page places there (search, reader
     * settings) are closed until the reader opens them.
     *
     * The rule is deliberately generous: a stylesheet it keeps for the
     * first screen only costs a little time before the first paint, while
     * one it leaves out would restyle what the reader already sees. Markup
     * without a main region is all first screen.
     */
    public static function firstScreenHtml(string $html): string
    {
        $main = strpos($html, 'data-docara-region="main"');
        $end = strrpos($html, '</main>');
        if ($main === false || $end === false || $end < $main) {
            return $html;
        }
        $cut = preg_match('/<h2\b/i', $html, $heading, PREG_OFFSET_CAPTURE, $main) === 1 && $heading[0][1] < $end
            ? $heading[0][1]
            : $end;
        $footer = preg_match('~<footer\b.*?</footer\s*>~is', $html, $match, 0, $end) === 1 ? $match[0] : '';

        return substr($html, 0, $cut) . '</main>' . $footer . '</body></html>';
    }

    /**
     * Order a page's shell segments for loading and mark those the page
     * links after its first paint: the ones its first screen does not need.
     *
     * The page links them where they stand among the others, so the cascade
     * stays the page's own. To keep those places few, the segments are
     * reordered as far as the cascade allows ({@see ShellStylesheetCascade}):
     * a segment the first screen needs comes as early as it may, so the
     * others gather in a few runs, the largest at the end.
     *
     * @param  list<array<string, mixed>>  $segments  generated shell assets in page order
     * @param  array<string, true>  $afterPaintSources  sources the first screen does not need
     * @return list<array<string, mixed>>
     */
    private function afterFirstPaint(array $segments, array $afterPaintSources): array
    {
        $late = [];
        foreach ($segments as $index => $segment) {
            if (isset($afterPaintSources[$segment['inputs'][0]['source']])) {
                $late[$index] = true;
            }
        }
        if ($late === []) {
            return $segments;
        }
        $layers = $this->shellCascadeLayers();
        $signatures = [];
        foreach ($segments as $index => $segment) {
            $signatures[$index] = self::shellSignature($layers, (string) $segment['sha256'], (string) $segment['content']);
        }
        $count = count($segments);
        $waiting = array_fill(0, $count, 0);
        $successors = array_fill(0, $count, []);
        for ($later = 1; $later < $count; $later++) {
            for ($earlier = 0; $earlier < $later; $earlier++) {
                if (ShellStylesheetCascade::conflicts($signatures[$earlier], $signatures[$later])) {
                    $successors[$earlier][] = $later;
                    $waiting[$later]++;
                }
            }
        }
        $ordered = [];
        $available = array_keys(array_filter($waiting, static fn (int $count): bool => $count === 0));
        while ($available !== []) {
            $next = null;
            foreach ($available as $position => $index) {
                if (! isset($late[$index])) {
                    $next = $position;

                    break;
                }
            }
            $next ??= 0;
            $index = $available[$next];
            array_splice($available, $next, 1);
            $segment = $segments[$index];
            if (isset($late[$index])) {
                $segment['key'] = self::AFTER_PAINT_SHELL_CSS_KEY;
            }
            $ordered[] = $segment;
            foreach ($successors[$index] as $successor) {
                if (--$waiting[$successor] === 0) {
                    $available[] = $successor;
                }
            }
            sort($available);
        }
        if (count($ordered) !== $count) {
            throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_ORDER_INVALID', 'first-screen');
        }

        return $ordered;
    }

    /**
     * The cascade signature of a shell segment, kept for the process: the
     * same segments recur on every page of a site.
     *
     * @param  list<string>  $layers
     * @return array{universal: bool, global: array<string, true>, layers: array<string, array{self: array<string, true>, anc: array<string, true>}>}
     */
    private static function shellSignature(array $layers, string $sha256, string $content): array
    {
        static $cascades = [];
        static $signatures = [];
        $key = implode(',', $layers);
        $cascades[$key] ??= new ShellStylesheetCascade($layers);

        return $signatures[$key][$sha256] ??= $cascades[$key]->signature($content);
    }

    /** @param list<string> $classTokens */
    private function loaderRegexMatches(
        mixed $value,
        string $name,
        string $html,
        array $classTokens = [],
    ): bool {
        if (! is_string($value) || ! str_starts_with($value, '/')) {
            throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_REGEX_INVALID', $name);
        }
        $end = strrpos($value, '/');
        if ($end === false || $end === 0) {
            throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_REGEX_INVALID', $name);
        }
        $expression = substr($value, 1, $end - 1);
        $flags = substr($value, $end + 1);
        if ($flags !== '' && $flags !== 'i') {
            throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_REGEX_INVALID', $name);
        }
        $pattern = '~' . str_replace('~', '\\~', $expression) . '~' . $flags;
        foreach ($classTokens as $classToken) {
            $tokenResult = @preg_match($pattern, $classToken);
            if ($tokenResult === false) {
                throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_REGEX_INVALID', $name);
            }
            if ($tokenResult === 1) {
                return true;
            }
        }

        // Older component rules were matched against the full HTML fragment.
        // Current utility rules follow the browser Loader's class-token semantics.
        $result = @preg_match($pattern, $html);
        if ($result === false) {
            throw new FrameworkComponentException('FRAMEWORK_RULE_REGISTRY_REGEX_INVALID', $name);
        }

        return $result === 1;
    }

    /** @return list<string> */
    private function htmlClassTokens(string $html): array
    {
        $matched = preg_match_all(
            '/\\bclass\\s*=\\s*(?:"([^"]*)"|\'([^\']*)\'|([^\\s"\'=<>`]+))/i',
            $html,
            $matches,
            PREG_SET_ORDER,
        );
        if ($matched === false) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_PLAN_HTML_INVALID');
        }

        $tokens = [];
        foreach ($matches as $match) {
            $value = (string) (($match[1] ?? '') !== ''
                ? $match[1]
                : (($match[2] ?? '') !== '' ? $match[2] : ($match[3] ?? '')));
            foreach (preg_split('/\\s+/', trim($value)) ?: [] as $token) {
                if ($token !== '') {
                    $tokens[$token] = true;
                }
            }
        }

        return array_keys($tokens);
    }

    /** @param array<string, mixed> $value @param list<string> $expected */
    private function hasExactKeys(array $value, array $expected): bool
    {
        $actual = array_keys($value);
        sort($actual, SORT_STRING);
        sort($expected, SORT_STRING);

        return $actual === $expected;
    }

    /**
     * A lazy relation (`"lazy": true`, in the releases Docara bundles) is
     * something a component may render later. The Loader does not hold the
     * page for it: it fetches it once the page is ready, or when it is asked
     * for. It is therefore no part of the first-frame closure, and a module
     * whose lazy relations are not preloaded is still fully preloaded.
     */
    private static function isLazyRelation(mixed $relation): bool
    {
        return is_array($relation) && ($relation['lazy'] ?? false) === true;
    }

    /**
     * The first-frame stylesheets of the Docara Smart elements the page
     * draws (brand, navigation, reader preferences), as shell inputs. They
     * were linked one file each; carried in the shell they are bundled with
     * the Framework segments, and the page links them no more
     * ({@see FrameworkAssetPlan::shellSmartAssetKeys()}).
     *
     * @return list<array{source:string,path:string,sha256:string,content:string,root:string}>
     */
    private function docaraSmartCssInputs(string $html): array
    {
        $markup = preg_replace('~<(pre|code|script|style)\b[^>]*>.*?</\1\s*>~is', '', $html);
        if (! is_string($markup)) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_PLAN_HTML_INVALID');
        }
        $inputs = [];
        foreach (self::docaraSmartStylesheets() as $smartKey => $stylesheets) {
            if (! str_contains($markup, 'data-docara-smart="' . $smartKey . '"')) {
                continue;
            }
            foreach ($stylesheets as $assetKey => $content) {
                $inputs[$assetKey] ??= $this->cssInput(
                    self::DOCARA_SMART_CSS_SOURCE . $assetKey,
                    $assetKey,
                    $content,
                    'docara-smart',
                );
            }
        }

        return array_values($inputs);
    }

    /**
     * Docara's bundled Smart stylesheets that a page links in its head, by
     * Smart key and asset key. A stylesheet that names other files, by
     * url() or an import rule, keeps its own link: those resolve from its
     * directory.
     *
     * @return array<string, array<string, string>>
     */
    private static function docaraSmartStylesheets(): array
    {
        static $stylesheets = null;
        if (is_array($stylesheets)) {
            return $stylesheets;
        }
        $registry = SmartRegistry::bundled();
        $resources = dirname(__DIR__, 2) . '/resources';
        $found = [];
        foreach ($registry->keys() as $smartKey) {
            if (! str_starts_with($smartKey, 'docara.')) {
                continue;
            }
            foreach ($registry->definition($smartKey)->assets as $assetKey => $asset) {
                if (($asset['kind'] ?? null) !== 'css'
                    || isset($asset['root'])
                    || ($asset['head'] ?? true) !== true
                ) {
                    continue;
                }
                $content = @file_get_contents($resources . '/' . $asset['path']);
                if (! is_string($content) || ! hash_equals((string) $asset['version'], hash('sha256', $content))) {
                    throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_INVALID', (string) $assetKey);
                }
                if (preg_match('/url\s*\(|@import/i', $content) === 1) {
                    continue;
                }
                $found[$smartKey][(string) $assetKey] = $content;
            }
        }

        return $stylesheets = $found;
    }

    /** @return array{source:string,path:string,sha256:string,content:string,root:string} */
    private function cssInput(string $source, string $path, string $content, string $root): array
    {
        // The same file recurs on every page: its input is worked out once
        // for the same bytes.
        $key = 'css_input:' . $root . "\0" . $source . "\0" . $path;
        $remembered = $this->memo->get($key);
        if (is_array($remembered) && $remembered['given'] === $content) {
            return $remembered['input'];
        }
        $input = $this->freshCssInput($source, $path, $content, $root);
        $this->memo->set($key, ['given' => $content, 'input' => $input]);

        return $input;
    }

    /** @return array{source:string,path:string,sha256:string,content:string,root:string} */
    private function freshCssInput(string $source, string $path, string $content, string $root): array
    {
        // A stylesheet the release also ships minified contributes its twin's
        // bytes: the same rules, and url() references resolve from the same
        // directory.
        $twin = match ($root) {
            'runtime' => $this->repository->runtimeTwin($path),
            'smart' => $this->repository->smartTwin($path),
            default => $path,
        };
        if ($twin !== $path) {
            $content = $root === 'runtime'
                ? $this->repository->bundledRuntimeAsset($twin)
                : $this->repository->bundledAsset($twin);
            $source = $root . '/' . $twin;
            $path = $twin;
        }
        if (preg_match('//u', $content) !== 1) {
            throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_ENCODING_INVALID', $source);
        }

        return [
            'source' => $source,
            'path' => $path,
            'sha256' => hash('sha256', $content),
            'content' => $content,
            'root' => $root,
        ];
    }

    /**
     * Publish the first-frame stylesheet closure as one content-addressed
     * file per source, linked in closure order.
     *
     * Each file holds exactly the bytes the source contributed to the former
     * single concatenated sheet, so the cascade is unchanged, but a module
     * shared by many pages is one cached file instead of a copy inside every
     * distinct per-page closure.
     *
     * @param  list<array{source:string,path:string,sha256:string,content:string,root:string}>  $inputs
     * @return list<array<string, mixed>>
     */
    private function generatedShellCss(array $inputs): array
    {
        $assets = [];
        foreach ($inputs as $input) {
            // One segment per input bytes: every page that uses the input
            // shares the same segment and its CSS text.
            $assets[] = $this->memo->remember(
                'shell_segment:' . $input['root'] . "\0" . $input['source'] . "\0" . $input['path'] . "\0" . $input['sha256'],
                function () use ($input): array {
                    $content = '/* docara-shell-source: ' . $input['source'] . ' */' . "\n"
                        . $this->rewriteCssUrls($input['content'], $input['path'], $input['root']) . "\n";
                    $sha256 = hash('sha256', $content);
                    $filename = 'docara-shell.' . $sha256 . '.css';

                    return [
                        'key' => 'docara.framework.shell.css',
                        'kind' => 'shell_css',
                        'filename' => $filename,
                        'url' => $this->publisherBase() . '/' . $filename,
                        'sha256' => $sha256,
                        'inputs' => [[
                            'source' => $input['source'],
                            'sha256' => $input['sha256'],
                        ]],
                        'content' => $content,
                    ];
                },
            );
        }
        if ($assets === []) {
            throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_INVALID', 'empty');
        }

        return $assets;
    }

    /**
     * The cascade layers the page's foundation stylesheet establishes before
     * any shell stylesheet. Empty when the foundation is not the bundled
     * runtime's core stylesheet, which makes every layered segment keep its
     * order relative to the others.
     *
     * @return list<string>
     */
    public function shellCascadeLayers(): array
    {
        if ($this->repository->typographyProjection() !== null
            || $this->repository->runtimeProjection() === null
        ) {
            return [];
        }

        return $this->memo->remember('shell_cascade_layers', fn (): array => ShellStylesheetCascade::declaredLayers(
            $this->repository->bundledRuntimeAsset('core/css/core.css'),
        ));
    }

    /**
     * One published shell stylesheet made of first-frame segments: their
     * exact bytes, concatenated in the given order.
     *
     * @param  list<array<string, mixed>>  $segments  generated shell assets with content
     * @return array<string, mixed>
     */
    public function shellStylesheet(array $segments): array
    {
        if ($segments === []) {
            throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_INVALID', 'empty');
        }
        $content = '';
        $inputs = [];
        foreach ($segments as $segment) {
            $source = $segment['inputs'][0]['source'] ?? null;
            if (($segment['kind'] ?? null) !== 'shell_css'
                || ! is_string($segment['content'] ?? null)
                || ! is_string($segment['sha256'] ?? null)
                || ! hash_equals($segment['sha256'], hash('sha256', $segment['content']))
                || ! is_string($source)
                || count($segment['inputs']) !== 1
            ) {
                throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_INVALID', 'segment');
            }
            $content .= $segment['content'];
            $inputs[] = ['source' => $source, 'sha256' => $segment['sha256']];
        }
        $sha256 = hash('sha256', $content);
        $filename = 'docara-shell.' . $sha256 . '.css';

        return [
            'key' => 'docara.framework.shell.css',
            'kind' => 'shell_css',
            'filename' => $filename,
            'url' => $this->publisherBase() . '/' . $filename,
            'sha256' => $sha256,
            'inputs' => $inputs,
            'content' => $content,
        ];
    }

    private function rewriteCssUrls(string $css, string $sourcePath, string $root): string
    {
        $rewritten = preg_replace_callback(
            '#url\(\s*(?:"([^"]*)"|\'([^\']*)\'|([^)]*))\s*\)#i',
            function (array $matches) use ($sourcePath, $root): string {
                $doubleQuoted = (string) ($matches[1] ?? '');
                $singleQuoted = (string) ($matches[2] ?? '');
                $unquoted = (string) ($matches[3] ?? '');
                $value = trim($doubleQuoted !== '' ? $doubleQuoted : ($singleQuoted !== '' ? $singleQuoted : $unquoted));
                if ($value === '' || str_contains($value, "\0")) {
                    throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_URL_INVALID', $sourcePath);
                }
                if (str_starts_with($value, 'data:') || str_starts_with($value, '#')) {
                    return 'url("' . str_replace('"', '\\"', $value) . '")';
                }
                if (str_starts_with($value, '/')
                    || str_starts_with($value, '//')
                    || preg_match('/^[a-z][a-z0-9+.-]*:/i', $value) === 1
                ) {
                    throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_URL_EXTERNAL', $value);
                }
                $parts = preg_split('/([?#])/', $value, 2, PREG_SPLIT_DELIM_CAPTURE);
                $relative = (string) ($parts[0] ?? '');
                $suffix = count($parts) >= 3 ? (string) $parts[1] . (string) $parts[2] : '';
                $resolved = $this->normalizeRelativePath(dirname($sourcePath) . '/' . $relative);
                if ($root === 'runtime') {
                    $this->repository->bundledRuntimeAsset($resolved);
                    $url = $this->runtimeAsset($resolved)['url'];
                } elseif ($root === 'smart') {
                    $this->repository->bundledAsset($resolved);
                    $url = $this->assetBase . '/' . $resolved;
                } else {
                    throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_URL_UNSUPPORTED', $sourcePath);
                }

                return 'url("' . str_replace('"', '\\"', $url . $suffix) . '")';
            },
            $css,
        );
        if (! is_string($rewritten)) {
            throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_INVALID', $sourcePath);
        }

        return $rewritten;
    }

    private function normalizeRelativePath(string $path): string
    {
        $segments = [];
        foreach (explode('/', str_replace('\\', '/', $path)) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                if ($segments === []) {
                    throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_URL_TRAVERSAL', $path);
                }
                array_pop($segments);

                continue;
            }
            $segments[] = $segment;
        }
        if ($segments === []) {
            throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_URL_INVALID', $path);
        }

        return implode('/', $segments);
    }

    private function publisherBase(): string
    {
        $suffix = '/' . basename((string) $this->repository->assetProjection()['mount']);
        if (! str_ends_with($this->assetBase, $suffix)) {
            throw new FrameworkComponentException('FRAMEWORK_SHELL_PUBLIC_PATH_INVALID', $this->assetBase);
        }

        return substr($this->assetBase, 0, -strlen($suffix));
    }

    /**
     * Describe one of the two foundation stylesheets.
     *
     * A site that projects the Framework runtime locally must take its
     * foundation from that projection, like every other runtime file: the
     * typography packet is a separate delivery that a site may pin instead, and
     * when it did, the foundation quietly stayed at whatever pair that packet
     * was built from while the rest of the page moved with the locked pair. The
     * remote distribution stays the fallback for a site that projects nothing.
     *
     * @param  array<string, mixed>|null  $typography
     * @param  callable(): string  $remoteUrl
     * @return array<string, mixed>
     */
    private function foundationStylesheet(
        string $key,
        ?array $typography,
        string $typographyFile,
        ?string $runtimeRelativePath,
        callable $remoteUrl,
        string $uiCommit,
        string $cacheVersion,
    ): array {
        if ($typography !== null) {
            return [
                'key' => $key,
                'kind' => 'css',
                'url' => $this->typographyUrl((string) $typography['files'][$typographyFile]['public'])
                    . '?sf_v=' . rawurlencode($cacheVersion),
                'source_revision' => (string) $typography['distribution']['revision'],
                'sha256' => (string) $typography['files'][$typographyFile]['sha256'],
            ];
        }
        if ($runtimeRelativePath !== null) {
            $projected = $this->runtimeAsset($runtimeRelativePath);

            return [
                'key' => $key,
                'kind' => 'css',
                'url' => $projected['url'] . '?sf_v=' . rawurlencode($cacheVersion),
                'source_revision' => $uiCommit,
                'sha256' => $projected['sha256'],
            ];
        }

        return [
            'key' => $key,
            'kind' => 'css',
            'url' => $remoteUrl(),
            'source_revision' => $uiCommit,
            'sha256' => null,
        ];
    }

    private function uiUrl(string $commit, string $lockedPath): string
    {
        $prefix = 'ui/distr/';
        if (! str_starts_with($lockedPath, $prefix)) {
            throw new FrameworkComponentException('FRAMEWORK_UI_ASSET_PATH_INVALID', $lockedPath);
        }

        return 'https://cdn.jsdelivr.net/gh/simai/ui@' . $commit . '/distr/' . substr($lockedPath, strlen($prefix));
    }

    private function typographyUrl(string $publicPath): string
    {
        return $this->projectedPublicUrl($publicPath);
    }

    private function projectedPublicUrl(string $publicPath): string
    {
        $prefix = '_docara/';
        $frameworkSuffix = '/' . basename((string) $this->repository->assetProjection()['mount']);
        if (! str_starts_with($publicPath, $prefix)
            || ! str_ends_with($this->assetBase, $frameworkSuffix)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_TYPOGRAPHY_PUBLIC_PATH_INVALID', $publicPath);
        }

        $publisherBase = substr($this->assetBase, 0, -strlen($frameworkSuffix));

        return $publisherBase . '/' . substr($publicPath, strlen($prefix));
    }

    private function projectedRuntimeBase(string $mount): string
    {
        $prefix = '_docara/';
        $frameworkSuffix = '/' . basename((string) $this->repository->assetProjection()['mount']);
        if (! str_starts_with($mount, $prefix)
            || ! str_ends_with($this->assetBase, $frameworkSuffix)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_PUBLIC_PATH_INVALID', $mount);
        }
        $publisherBase = substr($this->assetBase, 0, -strlen($frameworkSuffix));

        return $publisherBase . '/' . substr($mount, strlen($prefix));
    }

    /** @return array{url: string, source_revision?: string, sha256?: string} */
    private function runtimeBootAsset(string $commit, string $lockedPath, string $cacheVersion, bool $cacheQuery = true): array
    {
        if ($this->repository->runtimeProjection() === null) {
            return ['url' => $this->uiUrl($commit, $lockedPath)];
        }
        $prefix = 'ui/distr/';
        if (! str_starts_with($lockedPath, $prefix)) {
            throw new FrameworkComponentException('FRAMEWORK_UI_ASSET_PATH_INVALID', $lockedPath);
        }
        $projected = $this->runtimeAsset(substr($lockedPath, strlen($prefix)));
        $commitAddressed = str_contains($projected['url'], '/runtime/' . $commit . '/');

        return [
            'url' => $projected['url'] . ($cacheQuery || ! $commitAddressed ? '?sf_v=' . rawurlencode($cacheVersion) : ''),
            'source_revision' => $commit,
            'sha256' => $projected['sha256'],
        ];
    }

    /** @return array{url: string, sha256: string} */
    private function runtimeAsset(string $relativePath): array
    {
        $projection = $this->repository->runtimeProjection();
        if (! is_array($projection)) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_ASSET_NOT_PROJECTED', $relativePath);
        }
        // A page links the minified twin wherever the release ships one.
        $relativePath = $this->repository->runtimeTwin($relativePath);
        $record = $this->repository->runtimeAssetRecord($relativePath);
        $this->repository->bundledRuntimeAsset($relativePath);

        return [
            'url' => $this->projectedRuntimeBase((string) $projection['mount']) . '/' . $relativePath,
            'sha256' => $record['sha256'],
        ];
    }

    /** @return array{url: string, sha256: string} */
    private function smartAsset(string $lockedPath, string $cacheVersion): array
    {
        $prefix = 'smart/';
        if (! str_starts_with($lockedPath, $prefix)) {
            throw new FrameworkComponentException('FRAMEWORK_SMART_ASSET_PATH_INVALID', $lockedPath);
        }

        $relativePath = $this->repository->smartTwin(substr($lockedPath, strlen($prefix)));
        $sha256 = hash('sha256', $this->repository->bundledAsset($relativePath));

        return [
            'url' => $this->assetBase . '/' . $relativePath . '?sf_v=' . rawurlencode($cacheVersion),
            'sha256' => $sha256,
        ];
    }

    private function iconFallbackCss(string $fontUrl): string
    {
        return '@font-face{font-family:"Material Symbols Outlined Full";src:url("' . $fontUrl
            . '") format("woff2");font-style:normal;font-weight:100 700;font-display:block}'
            . 'html body .sf-icon.sf-icon-full-font:not(.sf-icon-rounded):not(.sf-icon-shape){'
            . '--sf-icon--font-family:"Material Symbols Outlined Full";font-family:"Material Symbols Outlined Full"!important;'
            . 'font-feature-settings:"liga"!important;font-variation-settings:"FILL" var(--sf-icon--fill,0),'
            . '"wght" var(--sf-icon--weight,400),"GRAD" var(--sf-icon--grade,0),'
            . '"opsz" var(--sf-icon--optical-size,24)}';
    }

    /** @param array<string,mixed> $subset */
    private function iconSubsetCss(array $subset): string
    {
        $family = (string) $subset['manifest']['font_family'];
        // The weights the subset draws: one value, or a range of the variable font.
        $weights = array_values(array_filter((array) ($subset['manifest']['axes']['wght'] ?? [400]), 'is_int')) ?: [400];
        $weight = min($weights) === max($weights) ? (string) min($weights) : min($weights) . ' ' . max($weights);

        return '@font-face{font-family:"' . $family . '";src:url("' . $subset['font_url']
            . '") format("woff2");font-style:normal;font-weight:' . $weight . ';font-display:block}'
            . 'html body .sf-icon:not(.sf-icon-rounded):not(.sf-icon-shape):not(.sf-icon-full-font){'
            . '--sf-icon--font-family:"' . $family . '";font-family:"' . $family . '"!important;'
            . 'font-feature-settings:"liga"!important;font-variation-settings:"FILL" var(--sf-icon--fill,0),'
            . '"wght" var(--sf-icon--weight,400),"GRAD" var(--sf-icon--grade,0),'
            . '"opsz" var(--sf-icon--optical-size,24)}';
    }

    /**
     * The variable Rounded and Sharp fonts, for a variant icon whose axes no
     * catalogue instance draws: the icon runtime marks it sf-icon-full-font.
     */
    private function iconVariantCss(string $roundedUrl, string $sharpUrl): string
    {
        $settings = 'font-feature-settings:"liga"!important;font-variation-settings:"FILL" var(--sf-icon--fill,0),'
            . '"wght" var(--sf-icon--weight,400),"GRAD" var(--sf-icon--grade,0),'
            . '"opsz" var(--sf-icon--optical-size,24)}';

        return '@font-face{font-family:"Material Symbols Rounded";src:url("' . $roundedUrl
            . '") format("woff2");font-style:normal;font-weight:100 700;font-display:block}'
            . '@font-face{font-family:"Material Symbols Sharp";src:url("' . $sharpUrl
            . '") format("woff2");font-style:normal;font-weight:100 700;font-display:block}'
            . 'html body .sf-icon.sf-icon-rounded.sf-icon-full-font{--sf-icon--font-family:"Material Symbols Rounded";'
            . 'font-family:"Material Symbols Rounded"!important;' . $settings
            . 'html body .sf-icon.sf-icon-shape.sf-icon-full-font{--sf-icon--font-family:"Material Symbols Sharp";'
            . 'font-family:"Material Symbols Sharp"!important;' . $settings;
    }

    /** @param array<string,mixed> $catalog */
    private function iconCatalogFamily(array $catalog, string $family, int $fill): string
    {
        return 'Docara Symbols ' . ucfirst($family) . ($fill === 1 ? ' Filled ' : ' ') . $catalog['tag'];
    }

    /**
     * Every catalogue face, named by family and fill and told apart by
     * weight, so the browser fetches only the instance an icon's computed
     * font-weight matches. The shell subset's family gains the catalogue
     * face of each weight the subset does not draw itself (light; medium too
     * for a subset of one weight), so an outlined icon the subset names stays
     * in one family at every weight. Each face is tagged with its instance for the example
     * frame bridge, which sends a frame only the faces it asks for.
     *
     * @param  array<string,mixed>  $subset
     * @param  array<string,mixed>  $catalog
     */
    private function iconCatalogCss(array $subset, array $catalog): string
    {
        $face = static fn (string $id, string $family, string $url, int $weight): string => '/*docara-icon-face:' . $id . '*/'
            . '@font-face{font-family:"' . $family . '";src:url("' . $url . '") format("woff2");'
            . 'font-style:normal;font-weight:' . $weight . ';font-display:block}';
        $css = '';
        // A weight the subset font draws itself needs no catalogue face in its family.
        $own = (array) ($subset['manifest']['axes']['wght'] ?? [400]);
        foreach ([300, 500] as $weight) {
            if ($weight >= min($own) && $weight <= max($own)) {
                continue;
            }
            $css .= $face(
                'outlined-' . $weight . '-0',
                (string) $subset['manifest']['font_family'],
                $catalog['urls']['outlined'][0][$weight],
                $weight,
            );
        }
        foreach (self::ICON_CATALOG_FAMILIES as $family) {
            foreach ([0, 1] as $fill) {
                foreach (self::ICON_CATALOG_WEIGHTS as $weight) {
                    $css .= $face(
                        $family . '-' . $weight . '-' . $fill,
                        $this->iconCatalogFamily($catalog, $family, $fill),
                        $catalog['urls'][$family][$fill][$weight],
                        $weight,
                    );
                }
            }
        }
        $rule = fn (string $selector, string $family, int $fill): string => 'html body ' . $selector . '{'
            . '--sf-icon--font-family:"' . $this->iconCatalogFamily($catalog, $family, $fill) . '";'
            . 'font-family:"' . $this->iconCatalogFamily($catalog, $family, $fill) . '"!important;'
            . 'font-feature-settings:"liga"!important}';
        $outlined = ':not(.sf-icon-rounded):not(.sf-icon-shape):not(.sf-icon-full-font)';

        return $css
            // A name the shell subset lacks, marked by the icon runtime.
            . $rule('.sf-icon.sf-icon-complete' . $outlined, 'outlined', 0)
            . $rule('.sf-icon' . self::ICON_FILLED_SELECTOR . $outlined, 'outlined', 1)
            . $rule('.sf-icon.sf-icon-rounded:not(.sf-icon-full-font)', 'rounded', 0)
            . $rule('.sf-icon.sf-icon-rounded' . self::ICON_FILLED_SELECTOR . ':not(.sf-icon-full-font)', 'rounded', 1)
            . $rule('.sf-icon.sf-icon-shape:not(.sf-icon-full-font)', 'sharp', 0)
            . $rule('.sf-icon.sf-icon-shape' . self::ICON_FILLED_SELECTOR . ':not(.sf-icon-full-font)', 'sharp', 1);
    }

    /**
     * @param  array<string,mixed>  $subset
     * @param  array<string,mixed>  $catalog
     */
    private function iconFallbackReadyRuntime(bool $hasVariants, array $subset, array $catalog, string $fullFontUrl): string
    {
        $variants = $hasVariants
            ? '{rounded:"Material Symbols Rounded",shape:"Material Symbols Sharp"}'
            : '{}';
        $subsetFamily = json_encode(
            $subset['manifest']['font_family'],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES,
        );
        $catalogFamilies = [];
        foreach (['outlined' => 'outlined', 'rounded' => 'rounded', 'shape' => 'sharp'] as $variant => $family) {
            $catalogFamilies[$variant] = [
                $this->iconCatalogFamily($catalog, $family, 0),
                $this->iconCatalogFamily($catalog, $family, 1),
            ];
        }
        $catalogJson = json_encode($catalogFamilies, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        $weights = json_encode(self::ICON_CATALOG_WEIGHTS, JSON_THROW_ON_ERROR);
        $fallbackCss = json_encode(
            $this->iconFallbackCss($fullFontUrl),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES,
        );

        return '(function(){var variants=' . $variants . ',loaded={},subsetFamily=' . $subsetFamily
            . ',subsetIcons=' . json_encode(array_fill_keys($catalog['subset_icons'], 1), JSON_THROW_ON_ERROR)
            . ',subsetWeights=' . json_encode($catalog['subset_weights'], JSON_THROW_ON_ERROR) . ',catalog=' . $catalogJson . ',catalogWeights=' . $weights
            . ',fallbackCss=' . $fallbackCss . ',fallbackPending=null,framed=document.documentElement.hasAttribute("data-docara-example-frame"),framePending={};'
            . 'function iconName(icon){return String(icon.getAttribute("icon")||icon.textContent||"").trim()}'
            // A sandboxed example frame cannot fetch fonts from the site, so
            // it asks the shell for each face it needs, once, and waits for
            // the style that carries it.
            . 'function frameStyle(key){return document.querySelector(\'style[data-docara-example-framework-inline-style="\'+key+\'"]\')}'
            . 'function requestFrameStyle(key,token){if(framePending[key])return framePending[key];framePending[key]=new Promise(function(resolve){if(frameStyle(key)){resolve();return}var observer=new MutationObserver(function(){if(frameStyle(key)){observer.disconnect();resolve()}});observer.observe(document.head,{childList:true});parent.postMessage({type:"docara:example-icons",icons:[token]},"*")});return framePending[key]}'
            . 'function fallbackStyle(){return document.querySelector(\'style[data-docara-framework-asset="simai.framework.icon_fallback_font.css"]\')||frameStyle("simai.framework.icon_fallback_font.css")}'
            . 'function ensureFullFont(){if(fallbackPending)return fallbackPending;var style=fallbackStyle();if(!style&&framed){fallbackPending=requestFrameStyle("simai.framework.icon_fallback_font.css","full");return fallbackPending}if(!style){style=document.createElement("style");style.dataset.docaraIconFallback="outlined";style.textContent=fallbackCss;document.head.appendChild(style)}fallbackPending=Promise.resolve();return fallbackPending}'
            . 'function ensureFace(face){if(face.full==="full")return ensureFullFont();if(!framed)return Promise.resolve();if(face.full)return requestFrameStyle("simai.framework.icon_variant_fonts.css",face.full);return face.id?requestFrameStyle("simai.framework.icon_catalog.css#"+face.id,"face:"+face.id):Promise.resolve()}'
            // A class is written only when it changes: DOMTokenList writes the
            // attribute even for a token already in place, and the observer
            // below would answer its own write forever.
            . 'function classSet(icon,name,on){if(icon.classList.contains(name)!==on)icon.classList.toggle(name,on)}'
            . 'function axis(style,name,fallback){var value=parseFloat(style.getPropertyValue(name));return isNaN(value)?fallback:value}'
            // The face follows the icon's own computed axes. A catalogue
            // instance draws weights 300, 400 and 500, fill 0 and 1 with
            // grade 0 and optical size 24; anything else takes the variable
            // full font of its family. The subset draws every name written
            // with its own characters, so only another outlined regular name
            // takes the catalogue.
            // An icon without a name yet (a Framework checkbox mark before
            // it is checked) has no glyph to fetch; the subset face covers it.
            // Only fill and weight decide the face. Grade (the dark theme sets
            // -25) and optical size are fine-tuning the static faces do not
            // carry; drawing them at grade 0 and size 24 costs a hair of stroke,
            // while honouring them fetches the 3.9 MB variable font on every page.
            // measure() only reads and family() only writes, so a batch of
            // icons reads every computed style first and then writes every
            // class: one style recalculation per batch, not one per icon.
            . 'function measure(icon){var variant=icon.classList.contains("sf-icon-rounded")?"rounded":icon.classList.contains("sf-icon-shape")?"shape":"outlined",name=iconName(icon),filled=icon.matches(".sf-icon-filled,.sf-icon--filled,.sf-icon-solid")?1:0,style=getComputedStyle(icon),weight=parseFloat(style.fontWeight)||400;'
            . 'return{variant:variant,name:name,filled:filled,weight:weight,drawn:axis(style,"--sf-icon--fill",0)===filled&&catalogWeights.indexOf(weight)!==-1}}'
            . 'function family(icon,measured){var variant=measured.variant,name=measured.name,filled=measured.filled,weight=measured.weight,drawn=measured.drawn;'
            . 'if(!drawn&&(variant==="outlined"||variants[variant])){classSet(icon,"sf-icon-complete",false);classSet(icon,"sf-icon-full-font",true);return variant==="outlined"?{family:"Material Symbols Outlined Full",weight:weight,full:"full"}:{family:variants[variant],weight:weight,full:variant+"-full"}}'
            . 'classSet(icon,"sf-icon-full-font",false);var complete=variant==="outlined"&&!filled&&name!==""&&subsetIcons[name]!==1;classSet(icon,"sf-icon-complete",complete);'
            . 'if(variant==="outlined"&&!filled&&!complete&&subsetWeights.indexOf(weight)!==-1)return{family:subsetFamily,weight:weight};'
            // Without the variable variant fonts, the face CSS matches.
            . 'if(catalogWeights.indexOf(weight)===-1)weight=weight<400?300:500;'
            . 'return{family:catalog[variant][filled],weight:weight,id:(variant==="shape"?"sharp":variant)+"-"+weight+"-"+filled}}'
            // A Framework component may name an icon after it was first seen:
            // a checkbox mark is empty until the box is checked, then reads
            // `check`. The face was chosen for the empty name, so a changed
            // name is resolved again.
            // A component that re-renders its icon (the Framework sf-icon writes the
            // whole class list) drops the face class chosen here; the recorded
            // face puts it back without loading the font again.
            . 'function faceClass(icon){return icon.classList.contains("sf-icon-full-font")?"full":icon.classList.contains("sf-icon-complete")?"complete":""}'
            // The Framework owns sf-icon-loaded, on the page and in example
            // frames: it watches document.fonts. This script only chooses the
            // face and loads it, so the Framework sees the face arrive.
            . 'function load(face,current){ensureFace(face).then(function(){var key=face.weight+\' 24px "\'+face.family+\'"\';return loaded[key]||(loaded[key]=document.fonts&&document.fonts.load?document.fonts.load(key,current||undefined):Promise.resolve([]))}).catch(function(){})}'
            . 'function ready(icons){var work=[],queued=new Set();icons.forEach(function(icon){if(queued.has(icon))return;queued.add(icon);var current=iconName(icon),seen=icon.getAttribute("data-docara-icon-name")===current;if(seen&&icon.getAttribute("data-docara-icon-face")===faceClass(icon))return;work.push({icon:icon,name:current,seen:seen})});'
            . 'work.forEach(function(item){item.measured=measure(item.icon)});'
            . 'work.forEach(function(item){var icon=item.icon,face=family(icon,item.measured);if(!item.seen)icon.setAttribute("data-docara-icon-name",item.name);icon.setAttribute("data-docara-icon-face",faceClass(icon));if(!item.seen)load(face,item.name)})}'
            . 'function collect(root,icons){if(root.nodeType===1&&root.matches(".sf-icon"))icons.push(root);if(root.querySelectorAll){root.querySelectorAll(".sf-icon").forEach(function(icon){icons.push(icon)})}return icons}'
            . 'function owner(node){var element=node&&node.nodeType===1?node:node&&node.parentElement;return element&&element.closest?element.closest(".sf-icon"):null}'
            . 'function watch(){ready(collect(document,[]));if(!document.body)return;new MutationObserver(function(records){var icons=[];records.forEach(function(record){record.addedNodes.forEach(function(node){collect(node,icons)});var icon=owner(record.target);if(icon)icons.push(icon)});if(icons.length)ready(icons)}).observe(document.body,{childList:true,subtree:true,characterData:true,attributes:true,attributeFilter:["icon","class"]})}'
            . 'function start(){document.documentElement.dataset.docaraIconSubsetReady="true";watch()}'
            . 'if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",start,{once:true})}else{start()}})();';
    }

    private function storageFallbackRuntime(): string
    {
        return "(function(){function nativeStorage(){var storage,probe='__docara_sf_probe_'+Math.random().toString(36).slice(2);try{storage=window.localStorage;if(!storage)return null;storage.setItem(probe,'1');return storage.getItem(probe)==='1'?storage:null}catch(error){return null}finally{if(storage){try{storage.removeItem(probe)}catch(error){}}}}"
            . "if(nativeStorage())return;var values=Object.create(null),keys=[];var storage={key:function(index){index=Number(index);return Number.isInteger(index)&&index>=0&&index<keys.length?keys[index]:null},getItem:function(key){key=String(key);return Object.prototype.hasOwnProperty.call(values,key)?values[key]:null},setItem:function(key,value){key=String(key);if(!Object.prototype.hasOwnProperty.call(values,key)){keys.push(key)}values[key]=String(value)},removeItem:function(key){key=String(key);if(!Object.prototype.hasOwnProperty.call(values,key))return;delete values[key];keys.splice(keys.indexOf(key),1)},clear:function(){values=Object.create(null);keys=[]}};Object.defineProperty(storage,'length',{enumerable:true,get:function(){return keys.length}});"
            . "try{Object.defineProperty(window,'localStorage',{configurable:true,enumerable:true,value:storage})}catch(error){try{window.localStorage=storage}catch(ignored){}}try{if(window.localStorage===storage){document.documentElement.dataset.docaraFrameworkStorage='memory'}}catch(error){}})();";
    }

    /**
     * A preloaded font lives under a commit- or digest-named directory. A
     * Framework core face is either a hashed file (distr/core/<20 hex>.woff2)
     * or a named Inter file (distr/core/fonts/inter/<name>.woff2); a name is
     * one path segment that does not start with a dot, so it cannot climb out.
     */
    private static function immutableFontUrl(string $url): bool
    {
        return preg_match(
            '#^/(?:[A-Za-z0-9._~-]+/)*_docara/vendor/(?:simai-framework/typography/[a-f0-9]{20}|simai-framework/runtime/[a-f0-9]{40}/distr/core/(?:[a-f0-9]{20}|fonts/inter/[A-Za-z0-9_-][A-Za-z0-9._-]*)|google/material-symbols/[a-f0-9]{40}/MaterialSymbolsOutlined|docara/icon-subset/[a-f0-9]{40}/material-symbols-outlined\.[a-f0-9]{20})\.woff2$#D',
            $url,
        ) === 1;
    }

    /** @param list<array<string, mixed>> $assets */
    private function assertImmutable(array $assets): void
    {
        foreach ($assets as $asset) {
            $haystack = strtolower((string) ($asset['url'] ?? '') . ' ' . (string) ($asset['content'] ?? ''));
            if (preg_match('~@(?:main|master|latest)(?:/|$)|/(?:main|master|latest)(?:/|$)~', $haystack) === 1) {
                throw new FrameworkComponentException('FRAMEWORK_ASSET_MOVING_REFERENCE_FORBIDDEN', (string) $asset['key']);
            }
            if (! isset($asset['url'])) {
                if (($asset['kind'] ?? null) === 'inline_css') {
                    $revision = $asset['source_revision'] ?? null;
                    if (! is_string($revision)
                        || preg_match('/^[a-f0-9]{40}$/', $revision) !== 1
                        || (! str_contains((string) ($asset['content'] ?? ''), '@' . $revision . '/')
                            && ! str_contains((string) ($asset['content'] ?? ''), '/' . $revision . '/'))
                    ) {
                        throw new FrameworkComponentException(
                            'FRAMEWORK_ASSET_SOURCE_REVISION_REQUIRED',
                            (string) $asset['key'],
                        );
                    }
                }

                continue;
            }

            $url = (string) $asset['url'];
            if (str_starts_with($url, '/')) {
                if (($asset['kind'] ?? null) === 'font_preload'
                    && is_string($asset['source_revision'] ?? null)
                    && preg_match('/^[a-f0-9]{40}$/', $asset['source_revision']) === 1
                    && is_string($asset['sha256'] ?? null)
                    && preg_match('/^[a-f0-9]{64}$/', $asset['sha256']) === 1
                    && self::immutableFontUrl($url)
                ) {
                    continue;
                }
                if (($asset['key'] ?? null) === 'simai.framework.core.js'
                    && is_string($asset['source_revision'] ?? null)
                    && preg_match('/^[a-f0-9]{40}$/', $asset['source_revision']) === 1
                    && is_string($asset['sha256'] ?? null)
                    && preg_match('/^[a-f0-9]{64}$/', $asset['sha256']) === 1
                    && preg_match(
                        '#^/(?:[A-Za-z0-9._~-]+/)*_docara/vendor/simai-framework/runtime/' . $asset['source_revision'] . '/distr/core/js/core(?:\.min)?\.js$#D',
                        $url,
                    ) === 1
                ) {
                    continue;
                }
                if (! is_string($asset['source_revision'] ?? null)
                    || preg_match('/^[a-f0-9]{40}$/', $asset['source_revision']) !== 1
                    || ! is_string($asset['sha256'] ?? null)
                    || preg_match('/^[a-f0-9]{64}$/', $asset['sha256']) !== 1
                    || preg_match(
                        '/\?sf_v=(?:sf-v[0-9.]+-[a-f0-9]{8}-[a-f0-9]{8}|ui-[a-f0-9]{12}(?:-smart-[a-f0-9]{12})?)-[a-f0-9]{16}$/',
                        $url,
                    ) !== 1
                ) {
                    throw new FrameworkComponentException('FRAMEWORK_ASSET_SOURCE_REVISION_REQUIRED', (string) $asset['key']);
                }

                continue;
            }
            if (preg_match('/@[a-f0-9]{40}(?:\/|$)/', $url) !== 1) {
                throw new FrameworkComponentException('FRAMEWORK_ASSET_COMMIT_REQUIRED', (string) $asset['key']);
            }
        }
    }
}
