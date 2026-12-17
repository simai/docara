<?php

declare(strict_types=1);

namespace Simai\Docara\Framework;

final readonly class FrameworkAssetPlan
{
    /**
     * @param  list<array<string, mixed>>  $assets
     * @param  list<array<string, mixed>>  $generatedAssets
     * @param  array<string, mixed>  $preload
     * @param  list<array<string, string>>  $diagnostics
     */
    public function __construct(
        public string $runtimePair,
        public array $assets,
        public array $generatedAssets = [],
        public array $preload = [],
        public array $diagnostics = [],
    ) {}

    /**
     * Marks the markup that waits for the page's first paint: a template of
     * scripts, or a noscript of stylesheets that a page without scripts
     * links where it stands.
     */
    public const AFTER_PAINT_ATTRIBUTE = 'data-docara-after-paint';

    /**
     * Loads what waits for the first paint, once the document is parsed and
     * a frame is painted: the stylesheets of each noscript are linked where
     * it stands, then the scripts of each template are run, all in document
     * order, as the deferred scripts they were. The page then has the
     * attribute and gets the event `docara:after-paint`.
     */
    public const AFTER_PAINT_LOADER = '(function(){var d=document,done=false;'
        . 'function copy(from,to){for(var i=0;i<from.attributes.length;i++){to.setAttribute(from.attributes[i].name,from.attributes[i].value)}return to}'
        . 'function run(){if(done)return;done=true;'
        . 'd.querySelectorAll("noscript[data-docara-after-paint]").forEach(function(n){var t=d.createElement("template");t.innerHTML=n.textContent;t.content.querySelectorAll("link").forEach(function(l){n.parentNode.insertBefore(copy(l,d.createElement("link")),n)})});'
        . 'd.querySelectorAll("template[data-docara-after-paint]").forEach(function(t){t.content.querySelectorAll("script").forEach(function(s){var c=copy(s,d.createElement("script"));c.async=false;d.head.appendChild(c)})});'
        . 'd.documentElement.setAttribute("data-docara-after-paint","");d.dispatchEvent(new Event("docara:after-paint"))}'
        . 'function paint(){if(d.visibilityState==="hidden"){setTimeout(run,0);return}requestAnimationFrame(function(){setTimeout(run,0)});d.addEventListener("visibilitychange",run,{once:true})}'
        . 'if(d.readyState==="loading"){d.addEventListener("DOMContentLoaded",paint,{once:true})}else{paint()}})();';

    /**
     * The page's Framework head. Its scripts wait for the first paint: they
     * stand, in order, in a template that {@see self::AFTER_PAINT_LOADER}
     * runs once the page is painted, so that no script request competes
     * with what the first screen needs.
     */
    public function headHtml(): string
    {
        $html = [];
        $scripts = [];
        $scriptsAt = null;
        foreach ($this->assets as $asset) {
            $kind = $asset['kind'] ?? null;
            if ($kind === 'boot') {
                $html[] = '<script data-docara-framework-boot="' . $this->escape($this->runtimePair)
                    . '" data-docara-framework-asset="' . $this->escape((string) $asset['key']) . '">'
                    . (string) $asset['content'] . '</script>';

                continue;
            }
            if ($kind === 'css') {
                $html[] = '<link rel="stylesheet" href="' . $this->escape((string) $asset['url'])
                    . '" data-docara-framework-asset="' . $this->escape((string) $asset['key']) . '">';

                continue;
            }
            if ($kind === 'font_preload') {
                $html[] = '<link rel="preload" as="font" type="font/woff2" crossorigin href="'
                    . $this->escape((string) $asset['url'])
                    . '" data-docara-framework-asset="' . $this->escape((string) $asset['key']) . '">';

                continue;
            }
            if ($kind === 'inline_css') {
                $html[] = '<style data-docara-framework-asset="' . $this->escape((string) $asset['key']) . '">'
                    . (string) $asset['content'] . '</style>';

                continue;
            }
            if ($kind === 'javascript') {
                $scriptsAt ??= count($html);
                $scripts[] = '<script src="' . $this->escape((string) $asset['url'])
                    . '" data-docara-framework-asset="' . $this->escape((string) $asset['key']) . '"></script>';

                continue;
            }
            if ($kind === 'preloaded_smart_javascript') {
                $scriptsAt ??= count($html);
                $scripts[] = '<script src="' . $this->escape((string) $asset['url'])
                    . '" data-docara-framework-preloaded-smart="' . $this->escape((string) $asset['tag'])
                    . '" data-docara-framework-asset="' . $this->escape((string) $asset['key']) . '"></script>';

                continue;
            }
            if ($kind === 'smart_javascript') {
                // The canonical Framework loader discovers sf-* elements and
                // resolves their pinned local assets through sfSmartPath.
                // Emitting these scripts here as well races that loader and
                // attempts to define the same custom element twice.
                continue;
            }
        }
        $html[] = '<script data-docara-after-paint-loader>' . self::AFTER_PAINT_LOADER . '</script>';
        if ($scripts !== []) {
            array_splice($html, $scriptsAt, 0, [self::afterPaintScripts($scripts)]);
        }

        return implode("\n", $html);
    }

    /**
     * Scripts that run after the first paint, in the given order.
     *
     * @param  list<string>  $scripts  script elements
     */
    public static function afterPaintScripts(array $scripts): string
    {
        return '<template ' . self::AFTER_PAINT_ATTRIBUTE . '>' . implode('', $scripts) . '</template>';
    }

    /**
     * The generated first-frame stylesheets in link order: one
     * content-addressed file per source of the page's closure.
     *
     * @return list<string>
     */
    public function shellCssUrls(): array
    {
        return array_column($this->shellCssLinks(), 'url');
    }

    /**
     * The generated first-frame stylesheets in link order, each with
     * whether the page links it only after its first paint: its first
     * screen does not need it.
     *
     * @return list<array{url: string, after_paint: bool}>
     */
    public function shellCssLinks(): array
    {
        $links = [];
        foreach ($this->generatedAssets as $asset) {
            if (($asset['kind'] ?? null) === 'shell_css' && is_string($asset['url'] ?? null)) {
                $links[] = [
                    'url' => $asset['url'],
                    'after_paint' => ($asset['key'] ?? null) === FrameworkAssetPlanner::AFTER_PAINT_SHELL_CSS_KEY,
                ];
            }
        }

        return $links;
    }

    /**
     * The Docara Smart stylesheets the first-frame stylesheets carry, by
     * asset key: the page does not link them on their own.
     *
     * @return list<string>
     */
    public function shellSmartAssetKeys(): array
    {
        $keys = [];
        foreach ($this->generatedAssets as $asset) {
            if (($asset['kind'] ?? null) !== 'shell_css') {
                continue;
            }
            foreach (($asset['inputs'] ?? []) as $input) {
                $source = is_array($input) ? ($input['source'] ?? null) : null;
                if (is_string($source) && str_starts_with($source, FrameworkAssetPlanner::DOCARA_SMART_CSS_SOURCE)) {
                    $keys[] = substr($source, strlen(FrameworkAssetPlanner::DOCARA_SMART_CSS_SOURCE));
                }
            }
        }

        return $keys;
    }

    public function withoutGeneratedAssetContent(): self
    {
        return new self(
            $this->runtimePair,
            $this->assets,
            array_map($this->generatedAssetMetadata(...), $this->generatedAssets),
            $this->preload,
            $this->diagnostics,
        );
    }

    /** @return array<string, mixed> */
    public function receipt(): array
    {
        return [
            'schema' => 'docara.framework_shell_assets.v1',
            'runtime_pair' => $this->runtimePair,
            'generated_assets' => array_map($this->generatedAssetMetadata(...), $this->generatedAssets),
            'preload' => $this->preload,
            'diagnostics' => $this->diagnostics,
        ];
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'runtime_pair' => $this->runtimePair,
            'assets' => $this->assets,
            'generated_assets' => array_map($this->generatedAssetMetadata(...), $this->generatedAssets),
            'preload' => $this->preload,
            'diagnostics' => $this->diagnostics,
            'head_html' => $this->headHtml(),
        ];
    }

    /** @param array<string, mixed> $asset @return array<string, mixed> */
    private function generatedAssetMetadata(array $asset): array
    {
        unset($asset['content']);
        // The same segment recurs in the plans of many pages, which a build
        // keeps until it writes its receipt: equal records share one copy.
        static $shared = [];
        $sha256 = $asset['sha256'] ?? null;
        if (! is_string($sha256)) {
            return $asset;
        }
        $key = $sha256 . "\0" . (is_string($asset['key'] ?? null) ? $asset['key'] : '');
        if (isset($shared[$key]) && $shared[$key] === $asset) {
            return $shared[$key];
        }
        if (! isset($shared[$key]) && count($shared) < 20_000) {
            $shared[$key] = $asset;
        }

        return $asset;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
