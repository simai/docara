<?php

declare(strict_types=1);

namespace Simai\Docara\PortableSite;

use Simai\Docara\Framework\FrameworkAssetPlan;
use Simai\Docara\Framework\FrameworkAssetPlanner;
use Simai\Docara\Framework\FrameworkComponentException;
use Simai\Docara\Framework\FrameworkComponentRuntime;
use Simai\Docara\Framework\ShellStylesheetBundler;
use Simai\Docara\Framework\ShellStylesheetCascade;
use Simai\Docara\Portable\PortableConfigurationException;

/**
 * Turns the first-frame stylesheet segments of every page into the few
 * shared stylesheets the pages link (see {@see ShellStylesheetBundler}).
 *
 * Pages are rendered linking one URL per segment; once every page's closure
 * is known, this plans the bundles for the whole site, and the builder
 * publishes them and replaces each page's segment links with its bundle
 * links.
 *
 * The segments a page's first screen needs and the ones it links after its
 * first paint are bundled apart, run by run, so that no stylesheet the first
 * paint waits for carries rules the first screen does not use.
 */
final class PortableShellStylesheets
{
    public const SCHEMA = 'docara.shell_stylesheets.v2';

    /** Separates a page from the number of one of its runs of segments. */
    private const RUN = "\0";

    /** @var array<string, array{universal: bool, global: array<string, true>, layers: array<string, array{self: array<string, true>, anc: array<string, true>}>}> */
    private array $signatures = [];

    private ShellStylesheetCascade $cascade;

    public function __construct(private readonly FrameworkComponentRuntime $runtime)
    {
        $this->cascade = new ShellStylesheetCascade($runtime->shellCascadeLayers());
    }

    /**
     * @param  array<string, list<string>>  $closures  page output => segment sha256s in link order, for the pages rendered now
     * @param  array<string, array<string, mixed>>  $segments  segment sha256 => generated shell asset with content
     * @param  array<string, mixed>|null  $existing  the stylesheet receipt of the complete build a single page is rebuilt into
     * @param  array<string, mixed>  $existingPlans  that build's page asset-plan receipts
     * @param  array<string, list<bool>>  $afterPaint  page output => for each segment, whether the page links it after its first paint
     * @return array{receipt: array<string, mixed>, publish: list<array<string, mixed>>, remove: list<string>, links: array<string, list<array{url: string, after_paint: bool}>>}
     */
    public function plan(array $closures, array $segments, ?array $existing = null, array $existingPlans = [], array $afterPaint = []): array
    {
        $bytes = [];
        foreach ($segments as $sha256 => $segment) {
            $bytes[$sha256] = strlen((string) $segment['content']);
        }
        // Each run of segments loaded at the same time is bundled on its
        // own: a page links its stylesheets where its segments stand.
        $runs = [];
        foreach ($closures as $output => $closure) {
            $flags = $afterPaint[$output] ?? array_fill(0, count($closure), false);
            if (count($flags) !== count($closure) || $flags[0] !== false) {
                throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_INVALID', (string) $output);
            }
            foreach ($closure as $position => $sha256) {
                if ($position === 0 || $flags[$position] !== $flags[$position - 1]) {
                    $runs[$output][] = ['after_paint' => $flags[$position], 'segments' => []];
                }
                $runs[$output][array_key_last($runs[$output])]['segments'][] = $sha256;
            }
        }
        $bundler = new ShellStylesheetBundler($this->conflicts($segments));
        if ($existing === null) {
            $parts = [];
            foreach ($runs as $output => $pageRuns) {
                foreach ($pageRuns as $run => $part) {
                    $parts[$output . self::RUN . $run] = $part['segments'];
                }
            }
            $result = $bundler->bundle($parts, $bytes);
            $assets = [];
            $pages = [];
            $afterPaintLinks = [];
            foreach ($runs as $output => $pageRuns) {
                $afterPaintLinks[$output] = [];
                foreach ($pageRuns as $run => $part) {
                    foreach ($result['pages'][$output . self::RUN . $run] as $bundleKey) {
                        $assets[$bundleKey] ??= $this->runtime->shellStylesheet(array_map(
                            static fn (string $sha256): array => $segments[$sha256],
                            $result['bundles'][$bundleKey],
                        ));
                        if ($part['after_paint']) {
                            $afterPaintLinks[$output][] = count($pages[$output] ?? []);
                        }
                        $pages[$output][] = $assets[$bundleKey]['filename'];
                    }
                }
            }
            $bundles = [];
            foreach ($assets as $asset) {
                $bundles[$asset['filename']] = $this->bundleReceipt($asset);
            }

            return $this->result($bundles, $pages, $afterPaintLinks, $result['request_weight'], array_values($assets), [], $closures);
        }

        $bundles = is_array($existing['bundles'] ?? null) ? $existing['bundles'] : [];
        $pages = is_array($existing['pages'] ?? null) ? $existing['pages'] : [];
        $afterPaintLinks = is_array($existing['after_paint'] ?? null) ? $existing['after_paint'] : [];
        $byInputs = [];
        foreach ($bundles as $filename => $bundle) {
            $byInputs[$this->inputsKey($bundle['inputs'])] = (string) $filename;
        }
        $publish = [];
        foreach ($closures as $output => $closure) {
            $previous = is_array($existingPlans[$output]['generated_assets'] ?? null) ? $existingPlans[$output]['generated_assets'] : [];
            if (array_map(static fn (array $asset): string => (string) ($asset['sha256'] ?? ''), $previous) === $closure
                && array_map(
                    static fn (array $asset): bool => ($asset['key'] ?? null) === FrameworkAssetPlanner::AFTER_PAINT_SHELL_CSS_KEY,
                    $previous,
                ) === ($afterPaint[$output] ?? array_fill(0, count($closure), false))
                && is_array($pages[$output] ?? null)
                && is_array($afterPaintLinks[$output] ?? null)
            ) {
                continue;
            }
            $links = [];
            $afterPaintLinks[$output] = [];
            foreach ($runs[$output] as $part) {
                $existingBundles = array_map(
                    static fn (array $bundle): array => array_column($bundle['inputs'], 'sha256'),
                    array_values($bundles),
                );
                foreach ($bundler->cover($part['segments'], $existingBundles, $bytes) as $token) {
                    $asset = $this->runtime->shellStylesheet(array_map(
                        static fn (string $sha256): array => $segments[$sha256],
                        $token,
                    ));
                    $key = $this->inputsKey($asset['inputs']);
                    if (! isset($byInputs[$key])) {
                        $byInputs[$key] = $asset['filename'];
                        $bundles[$asset['filename']] = $this->bundleReceipt($asset);
                        $publish[] = $asset;
                    }
                    if ($part['after_paint']) {
                        $afterPaintLinks[$output][] = count($links);
                    }
                    $links[] = $byInputs[$key];
                }
            }
            $pages[$output] = $links;
        }
        $referenced = [];
        foreach ($pages as $links) {
            foreach ($links as $filename) {
                $referenced[$filename] = true;
            }
        }
        $remove = [];
        foreach (array_keys($bundles) as $filename) {
            if (! isset($referenced[$filename])) {
                $remove[] = (string) $filename;
                unset($bundles[$filename]);
            }
        }

        return $this->result(
            $bundles,
            $pages,
            array_intersect_key($afterPaintLinks, $pages),
            is_int($existing['request_weight'] ?? null) ? $existing['request_weight'] : 0,
            $publish,
            $remove,
            $closures,
        );
    }

    /**
     * The markup of a page's generated stylesheet links, as the page
     * template prints it: a link for each stylesheet, in order, and the runs
     * of those linked after the first paint each in a noscript, which the
     * page's after-paint loader replaces with its links where it stands
     * ({@see FrameworkAssetPlan::AFTER_PAINT_LOADER}).
     *
     * @param  list<array{url: string, after_paint: bool}>  $links
     */
    public static function linkMarkup(array $links): string
    {
        $markup = '';
        $open = false;
        foreach ($links as $link) {
            if ($link['after_paint'] !== $open) {
                $markup .= $open ? "    </noscript>\n" : '    <noscript ' . FrameworkAssetPlan::AFTER_PAINT_ATTRIBUTE . ">\n";
                $open = $link['after_paint'];
            }
            $markup .= '    <link rel="stylesheet" href="'
                . htmlspecialchars($link['url'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . '" data-docara-declarative-shell-style>' . "\n";
        }

        return $markup . ($open ? "    </noscript>\n" : '');
    }

    /**
     * Replace a rendered page's segment links with its stylesheet links.
     *
     * @param  list<array{url: string, after_paint: bool}>  $from  the segment links the page was rendered with
     * @param  list<array{url: string, after_paint: bool}>  $to  the stylesheet links it has instead
     */
    public static function relink(string $html, array $from, array $to): string
    {
        $search = self::linkMarkup($from);
        if ($from === [] || $to === [] || substr_count($html, $search) !== 1) {
            throw new PortableConfigurationException(
                'DECLARATIVE_SHELL_STYLESHEET_LINKS_INVALID',
                'A page does not hold exactly one block of its generated shell stylesheet links.',
            );
        }

        return str_replace($search, self::linkMarkup($to), $html);
    }

    /**
     * @param  array<string, array<string, mixed>>  $segments
     * @return \Closure(string, string): bool
     */
    private function conflicts(array $segments): \Closure
    {
        return function (string $a, string $b) use ($segments): bool {
            foreach ([$a, $b] as $sha256) {
                if (! isset($this->signatures[$sha256])) {
                    if (! isset($segments[$sha256])) {
                        throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_INVALID', $sha256);
                    }
                    $this->signatures[$sha256] = $this->cascade->signature((string) $segments[$sha256]['content']);
                }
            }

            return ShellStylesheetCascade::conflicts($this->signatures[$a], $this->signatures[$b]);
        };
    }

    /**
     * @param  array<string, array<string, mixed>>  $bundles
     * @param  array<string, list<string>>  $pages
     * @param  array<string, list<int>>  $afterPaint  page output => positions of its links loaded after the first paint
     * @param  list<array<string, mixed>>  $publish
     * @param  list<string>  $remove
     * @param  array<string, list<string>>  $closures
     * @return array{receipt: array<string, mixed>, publish: list<array<string, mixed>>, remove: list<string>, links: array<string, list<array{url: string, after_paint: bool}>>}
     */
    private function result(array $bundles, array $pages, array $afterPaint, int $requestWeight, array $publish, array $remove, array $closures): array
    {
        ksort($bundles, SORT_STRING);
        ksort($pages, SORT_STRING);
        ksort($afterPaint, SORT_STRING);
        $links = [];
        foreach (array_keys($closures) as $output) {
            $late = array_flip($afterPaint[$output]);
            foreach ($pages[$output] as $position => $filename) {
                if (! isset($bundles[$filename]['url'])) {
                    throw new FrameworkComponentException('FRAMEWORK_SHELL_CSS_INVALID', $filename);
                }
                $links[$output][] = [
                    'url' => (string) $bundles[$filename]['url'],
                    'after_paint' => isset($late[$position]),
                ];
            }
        }

        return [
            'receipt' => [
                'schema' => self::SCHEMA,
                'target_requests' => ShellStylesheetBundler::TARGET_REQUESTS,
                'byte_budget_factor' => ShellStylesheetBundler::BYTE_BUDGET_FACTOR,
                'request_weight' => $requestWeight,
                'bundles' => $bundles,
                'pages' => $pages,
                'after_paint' => $afterPaint,
            ],
            'publish' => $publish,
            'remove' => $remove,
            'links' => $links,
        ];
    }

    /** @param array<string, mixed> $asset @return array<string, mixed> */
    private function bundleReceipt(array $asset): array
    {
        return [
            'url' => $asset['url'],
            'sha256' => $asset['sha256'],
            'inputs' => $asset['inputs'],
        ];
    }

    /** @param list<array<string, mixed>> $inputs */
    private function inputsKey(array $inputs): string
    {
        return implode(',', array_map(static fn (array $input): string => (string) $input['sha256'], $inputs));
    }
}
