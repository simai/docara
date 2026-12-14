<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Simai\Docara\Framework\FrameworkAssetPlan;
use Simai\Docara\Framework\FrameworkAssetPlanner;
use Simai\Docara\Framework\FrameworkLock;
use Simai\Docara\Framework\FrameworkManifestRepository;
use Simai\Docara\Framework\ShellStylesheetCascade;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\PortableSite\PortableShellStylesheets;

final class FirstScreenAssetsTest extends TestCase
{
    private const HEADER = '<header><sf-button>Menu</sf-button></header>';

    private const LATER = '<div class="sf-card">Card</div><sf-tabs></sf-tabs><span class="sf-badge">New</span><sf-accordion></sf-accordion>';

    #[Test]
    public function the_first_screen_ends_at_the_first_second_level_heading_of_the_main_region_and_keeps_the_footer(): void
    {
        $page = '<body><header>H</header><main id="docara-main" data-docara-region="main"><article>'
            . '<h1>Title</h1><p>Lead</p><div class="card"><h2 id="a">Rule</h2><p>Card</p></div><h2>Later</h2><p>More</p>'
            . '</article><nav>Pager</nav></main><footer>F</footer><sf-search for="search"></sf-search><sf-settings for="settings"></sf-settings></body></html>';

        self::assertSame(
            '<body><header>H</header><main id="docara-main" data-docara-region="main"><article>'
            . '<h1>Title</h1><p>Lead</p><div class="card"></main><footer>F</footer></body></html>',
            FrameworkAssetPlanner::firstScreenHtml($page),
        );
        // A main region without a second-level heading is kept whole; the
        // dialogs after it are still left out.
        self::assertSame(
            '<body><aside><h2>Menu</h2></aside><main data-docara-region="main"><h1>Title</h1><h3>Small</h3></main><footer><h2>Footer</h2></footer></body></html>',
            FrameworkAssetPlanner::firstScreenHtml(
                '<body><aside><h2>Menu</h2></aside><main data-docara-region="main"><h1>Title</h1><h3>Small</h3></main><footer><h2>Footer</h2></footer><sf-search></sf-search></body></html>',
            ),
        );
        // Markup without a main region is all first screen.
        $plain = '<body><h1>Title</h1><h2>Section</h2><sf-search></sf-search></body>';
        self::assertSame($plain, FrameworkAssetPlanner::firstScreenHtml($plain));
    }

    #[Test]
    public function stylesheets_of_components_below_the_first_screen_load_after_the_first_paint(): void
    {
        $planner = $this->planner();
        $later = $planner->planForHtml($this->page('<h1>Title</h1><p class="flex">Lead</p><h2>Later</h2>' . self::LATER), []);
        $sources = static fn (FrameworkAssetPlan $plan, bool $afterPaint): array => array_values(array_map(
            static fn (array $asset): string => $asset['inputs'][0]['source'],
            array_filter(
                $plan->generatedAssets,
                static fn (array $asset): bool => ($asset['key'] === FrameworkAssetPlanner::AFTER_PAINT_SHELL_CSS_KEY) === $afterPaint,
            ),
        ));

        $afterPaint = $sources($later, true);
        $firstScreen = $sources($later, false);
        foreach (['card', 'tabs', 'badges', 'accordion'] as $component) {
            self::assertContains('runtime/component/' . $component . '/css/' . $component . '.min.css', $afterPaint);
        }
        // The reader settings dialog after the footer is closed at first.
        self::assertContains('smart/smart/settings/css/settings.min.css', $afterPaint);
        // The header's button, every utility and Docara's own shell
        // stylesheet hold up the first paint.
        self::assertContains('runtime/component/buttons/css/buttons.min.css', $firstScreen);
        self::assertContains('portable/declarative-shell.css', $firstScreen);
        foreach ($sources($later, true) as $source) {
            self::assertStringStartsNotWith('runtime/utility/', $source);
        }
        self::assertSame('docara.framework.shell.css', $later->generatedAssets[0]['key']);
        self::assertFalse($later->shellCssLinks()[0]['after_paint']);

        // The same components on the first screen hold it up as well, and
        // the page then links only the dialog after its first paint.
        $first = $planner->planForHtml($this->page('<h1>Title</h1><p class="flex">Lead</p>' . self::LATER . '<h2>Later</h2>'), []);
        self::assertSame(['smart/smart/settings/css/settings.min.css'], $sources($first, true));
        self::assertSame(
            array_column($first->shellCssLinks(), 'url'),
            $first->shellCssUrls(),
        );

        // Both pages load the same segments, and every pair whose order the
        // split changed may change places without changing the cascade.
        $position = array_flip(array_column($later->generatedAssets, 'sha256'));
        $original = $planner->planForHtml('<!doctype html><html lang="en"><head></head><body>' . self::HEADER
            . '<h1>Title</h1><p class="flex">Lead</p>' . self::LATER . '<sf-settings for="settings"></sf-settings></body></html>', [])->generatedAssets;
        self::assertSame([], array_filter(
            $original,
            static fn (array $asset): bool => $asset['key'] === FrameworkAssetPlanner::AFTER_PAINT_SHELL_CSS_KEY,
        ));
        self::assertEqualsCanonicalizing(array_keys($position), array_column($original, 'sha256'));
        $cascade = new ShellStylesheetCascade($planner->shellCascadeLayers());
        $count = count($original);
        for ($j = 0; $j < $count; $j++) {
            for ($i = 0; $i < $j; $i++) {
                if ($position[$original[$i]['sha256']] > $position[$original[$j]['sha256']]) {
                    self::assertFalse(ShellStylesheetCascade::conflicts(
                        $cascade->signature($original[$i]['content']),
                        $cascade->signature($original[$j]['content']),
                    ), $original[$i]['inputs'][0]['source'] . ' / ' . $original[$j]['inputs'][0]['source']);
                }
            }
        }
    }

    #[Test]
    public function the_framework_scripts_run_after_the_first_paint_in_their_order(): void
    {
        $plan = $this->planner()->planForHtml($this->page('<h1>Title</h1>'), []);
        $head = $plan->headHtml();

        self::assertStringNotContainsString('<script defer', $head);
        self::assertSame(1, substr_count($head, '<template data-docara-after-paint>'));
        self::assertSame(1, substr_count($head, '<script data-docara-after-paint-loader>' . FrameworkAssetPlan::AFTER_PAINT_LOADER . '</script>'));
        preg_match('~<template data-docara-after-paint>(.*?)</template>~s', $head, $template);
        preg_match_all('~<script src="[^"]+"[^>]*data-docara-framework-asset="([^"]+)"></script>~', $template[1], $scripts);
        $expected = array_values(array_column(array_filter(
            $plan->assets,
            static fn (array $asset): bool => in_array($asset['kind'], ['javascript', 'preloaded_smart_javascript'], true),
        ), 'key'));
        self::assertSame($expected, $scripts[1]);
        self::assertSame('simai.framework.core.js', end($expected));
        // The boot scripts stay inline, before the scripts they configure.
        self::assertLessThan(strpos($head, '<template'), strpos($head, 'data-docara-framework-asset="simai.framework.preloaded"'));
        self::assertStringNotContainsString('<script', str_replace(
            ['<script data-docara-framework-boot', '<script src=', '<script data-docara-after-paint-loader'],
            '',
            $head,
        ));
    }

    #[Test]
    public function stylesheets_linked_after_the_first_paint_stand_in_noscripts_where_the_cascade_puts_them(): void
    {
        $links = [
            ['url' => '/_docara/a.css', 'after_paint' => false],
            ['url' => '/_docara/b.css', 'after_paint' => true],
            ['url' => '/_docara/c.css', 'after_paint' => false],
            ['url' => '/_docara/d.css', 'after_paint' => true],
            ['url' => '/_docara/e.css', 'after_paint' => true],
        ];
        $link = static fn (string $name): string => '    <link rel="stylesheet" href="/_docara/' . $name . '.css" data-docara-declarative-shell-style>' . "\n";
        $markup = PortableShellStylesheets::linkMarkup($links);
        self::assertSame(
            $link('a')
            . '    <noscript data-docara-after-paint>' . "\n" . $link('b') . '    </noscript>' . "\n"
            . $link('c')
            . '    <noscript data-docara-after-paint>' . "\n" . $link('d') . $link('e') . '    </noscript>' . "\n",
            $markup,
        );

        $bundled = [
            ['url' => '/_docara/ac.css', 'after_paint' => false],
            ['url' => '/_docara/bde.css', 'after_paint' => true],
        ];
        $html = "<head>\n" . $markup . '</head>';
        self::assertSame(
            "<head>\n" . PortableShellStylesheets::linkMarkup($bundled) . '</head>',
            PortableShellStylesheets::relink($html, $links, $bundled),
        );

        $this->expectException(PortableConfigurationException::class);
        PortableShellStylesheets::relink($html, $bundled, $links);
    }

    private function planner(): FrameworkAssetPlanner
    {
        $lock = json_decode(
            (string) file_get_contents(dirname(__DIR__, 2) . '/docs/site/simai-framework.lock.json'),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        return new FrameworkAssetPlanner(
            FrameworkManifestRepository::bundled(FrameworkLock::fromArray($lock)),
            '/_docara/framework-runtime',
        );
    }

    private function page(string $main): string
    {
        return '<!doctype html><html lang="en"><head></head><body>' . self::HEADER
            . '<main id="docara-main" data-docara-region="main"><article>' . $main . '</article></main>'
            . '<footer>Footer</footer><sf-settings for="settings"></sf-settings></body></html>';
    }
}
