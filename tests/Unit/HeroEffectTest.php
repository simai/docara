<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Simai\Docara\File\Filesystem;
use Simai\Docara\I18n\UiCopy;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\PortableSite\EffectsCatalogue;
use Simai\Docara\PortableSite\PortableMarkdownRenderer;
use Simai\Docara\PortableSite\PortableSiteBuilder;

/**
 * The hero's background effect: the SIMAI Framework declarative mount
 * (data-sf-effect, -theme, -settings) and the site's effects catalogue.
 */
final class HeroEffectTest extends TestCase
{
    private const CATALOGUE = 'https://cdn.jsdelivr.net/gh/simai/ui-effects@0123456789abcdef0123456789abcdef01234567/';

    #[Test]
    public function a_hero_without_an_effect_is_unchanged(): void
    {
        $html = $this->render(":::hero {media=none}\n# Hero\n\nDescription.\n:::");
        self::assertStringNotContainsString('data-sf-effect', $html);
        self::assertStringStartsWith('<section data-docara-block="hero" data-variant="split" data-docara-width="full"', $html);
    }

    #[Test]
    public function the_effect_attributes_land_on_the_hero_section_escaped(): void
    {
        $html = $this->render(":::hero {media=none effect=\"aurora-curtain\" effect_theme=\"dark\" effect_settings='{\"speed\": 80, \"label\": \"<b>&\"}'}\n# Hero\n\nDescription.\n:::");
        self::assertStringStartsWith(
            '<section data-docara-block="hero" data-sf-effect="aurora-curtain" data-sf-effect-theme="dark"'
            . ' data-sf-effect-settings="{&quot;speed&quot;:80,&quot;label&quot;:&quot;&lt;b&gt;&amp;&quot;}" data-variant="split"',
            $html,
        );
        self::assertSame(1, substr_count($html, 'data-sf-effect='));

        $address = self::CATALOGUE . 'effects/aurora-curtain/effect.json';
        $byAddress = $this->render(":::hero {effect=\"$address\"}\n# Hero\n\nDescription.\n:::");
        self::assertStringStartsWith('<section data-docara-block="hero" data-sf-effect="' . $address . '" data-variant', $byAddress);
        self::assertStringNotContainsString('data-sf-effect-theme', $byAddress);
        self::assertStringNotContainsString('data-sf-effect-settings', $byAddress);
        self::assertStringContainsString(
            'data-sf-effect-settings="{}"',
            $this->render(":::hero {effect=aurora-curtain effect_settings='{}'}\n# Hero\n\nDescription.\n:::"),
        );
    }

    #[Test]
    public function a_stage_hero_is_a_live_scene_with_the_text_over_it(): void
    {
        $html = $this->render(":::hero {layout=stage effect=constellation-net effect_theme=dark}\n# Hero\n\nDescription.\n\n[Start](/start/)\n:::");
        self::assertMatchesRegularExpression('~^<section data-docara-block="hero" data-sf-effect="constellation-net" data-sf-effect-theme="dark" data-variant="stage"~', $html);
        self::assertStringNotContainsString('data-docara-hero-scene', $html);

        foreach ([
            [":::hero {layout=stage}\n# Hero\n\nDescription.\n:::", 'MARKDOWN_HERO_EFFECT_REQUIRED'],
            [":::hero {layout=stage effect=assembly media=side}\n# Hero\n\nDescription.\n\n![Alt](/assets/a.png)\n:::", 'MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE'],
            [":::hero {layout=stage effect=assembly}\n# Hero\n\nDescription.\n\n![](/assets/a.png)\n:::", 'MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN'],
        ] as [$source, $code]) {
            try {
                $this->render($source);
                self::fail("$code expected.");
            } catch (PortableConfigurationException $exception) {
                self::assertSame($code, $exception->errorCode);
            }
        }

        // The scene takes the pointer through the text column, a scrim keeps
        // the text readable, the scene draws on a phone and can be skipped.
        $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css');
        foreach ([
            '[data-docara-block="hero"][data-variant="stage"]{display:grid;align-content:center;min-block-size:clamp(36rem,82svh,52rem)}',
            '@media (min-width:64rem){.docara-landing [data-docara-block="hero"][data-variant="stage"]>[data-docara-container]>div>:is(h1,h2,h3,h4):first-child{font-size:var(--sf-text--size-11)}}',
            '[data-docara-block="hero"][data-variant="stage"]>[data-docara-container]{position:relative;z-index:1;pointer-events:none}',
            '[data-docara-block="hero"][data-variant="stage"]>[data-docara-container] :is(a,button,input,select,textarea,summary,[tabindex]){pointer-events:auto}',
        ] as $needle) {
            self::assertStringContainsString($needle, $css);
        }
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        self::assertStringContainsString("skip.textContent=message('effects.skip');", $shell);
    }

    #[Test]
    public function a_hero_effect_is_not_shown_under_the_text_on_a_narrow_screen(): void
    {
        // There is no setting for it: the markup carries no narrow-screen mark.
        self::assertStringNotContainsString('data-docara-effect-narrow', $this->render(":::hero {media=none effect=assembly}\n# Hero\n\nDescription.\n:::"));

        // Below md (44rem) the layer and its pause button are not shown and
        // the hero keeps its surface from before the effect runs; the shell
        // pauses the effect there and takes it up again from md.
        $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css');
        self::assertStringContainsString(
            '@media not all and (min-width:44rem){[data-docara-block="hero"][data-sf-effect]:not([data-variant="stage"])>[data-sf-effect-layer],'
            . '[data-docara-block="hero"][data-sf-effect]:not([data-variant="stage"])>.docara-effect-toggle{display:none}'
            . '[data-docara-block="hero"][data-sf-effect]:not([data-variant="stage"]){background-color:var(--sf-surface-1)}}',
            $css,
        );
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        foreach ([
            // A split hero's scene stands under the text on a phone, so only an
            // effect behind the whole hero is held on a narrow screen.
            "var wide=window.matchMedia&&target===hero&&!stage?window.matchMedia('(min-width: 44rem)'):null;",
            'if(paused||narrow){entry.handle.pause()}else{entry.handle.resume()}',
            'entry.button.hidden=!running||reduced||narrow||',
        ] as $needle) {
            self::assertStringContainsString($needle, $shell);
        }
    }

    #[Test]
    public function a_running_hero_effect_can_be_paused_with_a_localized_control(): void
    {
        self::assertSame('Pause background animation', UiCopy::optionalDefaults('en')['effects.pause']);
        self::assertSame('Play background animation', UiCopy::optionalDefaults('en')['effects.play']);
        self::assertSame('Остановить фоновую анимацию', UiCopy::optionalDefaults('ru')['effects.pause']);
        self::assertSame('Запустить фоновую анимацию', UiCopy::optionalDefaults('ru')['effects.play']);

        // The shell places the hero's effect through the Framework to hold its
        // handle, drives pause() and resume(), keeps the choice and hides the
        // control with reduced motion. The behaviour is checked in a browser.
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        foreach ([
            "'[data-docara-block=\"hero\"][data-sf-effect],[data-docara-block=\"hero\"]>[data-docara-container]>[data-docara-hero-scene][data-sf-effect]'",
            'api.placeEffect(entry.target,options(entry.target))',
            'entry.handle.pause()',
            'entry.handle.resume()',
            "'docara.effects.paused'",
            "'(prefers-reduced-motion: reduce)'",
            "message(paused?'effects.play':'effects.pause')",
        ] as $needle) {
            self::assertStringContainsString($needle, $shell);
        }
        $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css');
        // The hero has the effect's plain surface before the scene loads, in the
        // effect's own theme, so the background does not jump when it appears.
        foreach ([
            '[data-docara-block="hero"][data-sf-effect]{position:relative;background:var(--sf-surface-0);color:var(--sf-on-surface)}',
            '[data-docara-block="hero"][data-sf-effect-theme="dark"]{color-scheme:dark}',
            '[data-docara-block="hero"][data-sf-effect-theme="light"]{color-scheme:light}',
            // The landing's decorative gradient is for heroes without an effect.
            '.docara-landing [data-docara-block="hero"]:not([data-docara-surface]):not([data-sf-effect]){background:radial-gradient(',
        ] as $rule) {
            self::assertStringContainsString($rule, $css);
        }
    }

    #[Test]
    public function reduced_motion_starts_no_transitions_that_would_hide_an_effects_theme_colours(): void
    {
        // An effect reads its theme colours from a probe element's computed
        // colour. A nonzero transition-duration on every element starts a
        // transition there, and the probe reports the inherited text colour:
        // in Chrome the still frame was painted in the text colour and hid
        // the hero's text.
        $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css');
        self::assertStringContainsString(
            '@media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition-duration:0s!important;',
            $css,
        );
        self::assertStringNotContainsString('transition-duration:.01ms', $css);
    }

    #[Test]
    public function invalid_effect_inputs_are_refused(): void
    {
        foreach ([
            'effect="Aurora"' => 'MARKDOWN_HERO_EFFECT_INVALID',
            'effect="a"' => 'MARKDOWN_HERO_EFFECT_INVALID',
            'effect="http://cdn.example/effects/a/effect.json"' => 'MARKDOWN_HERO_EFFECT_INVALID',
            'effect="https://cdn.example/effects/a/manifest.json"' => 'MARKDOWN_HERO_EFFECT_INVALID',
            'effect="https://cdn.example/effect.json?x=1"' => 'MARKDOWN_HERO_EFFECT_INVALID',
            'effect="javascript:alert(1)"' => 'MARKDOWN_HERO_EFFECT_INVALID',
            'effect=aurora-curtain effect_theme=dim' => 'MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID',
            "effect=aurora-curtain effect_settings='[1,2]'" => 'MARKDOWN_HERO_EFFECT_SETTINGS_INVALID',
            "effect=aurora-curtain effect_settings='{speed: 80}'" => 'MARKDOWN_HERO_EFFECT_SETTINGS_INVALID',
            "effect=aurora-curtain effect_settings='\"text\"'" => 'MARKDOWN_HERO_EFFECT_SETTINGS_INVALID',
            'effect_theme=dark' => 'MARKDOWN_HERO_EFFECT_REQUIRED',
            'effect=aurora-curtain media=background' => 'MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT',
        ] as $attributes => $code) {
            try {
                $this->render(":::hero {{$attributes}}\n# Hero\n\nDescription.\n\n![](/assets/hero-backdrop.webp)\n:::");
                self::fail("[$attributes] was accepted.");
            } catch (PortableConfigurationException $exception) {
                self::assertStringContainsString($code, $exception->getMessage() . ' ' . $exception->errorCode, $attributes);
            }
        }
    }

    #[Test]
    public function effect_data_embeds_a_site_json_file_after_the_actions(): void
    {
        $site = $this->dataSite(['data/graph.json' => '{"nodes": [{"n": "</script><!-- & \u2028 \u00e9", "w": 1.0}], "links": []}']);
        try {
            $html = $this->renderIn($site, ":::hero {layout=stage effect=registry-graph effect_theme=dark effect_data=\"data/graph.json\"}\n# Hero\n\nDescription.\n\n[Start](/start/)\n:::");
            $script = '<script type="application/json" id="registry-graph">'
                . '{"nodes":[{"n":"\u003C/script\u003E\u003C!-- \u0026 \u2028 ' . "\u{e9}" . '","w":1.0}],"links":[]}</script>';
            self::assertSame(1, substr_count($html, $script));
            self::assertStringNotContainsString('</script><!--', $html);
            // After the hero's actions, in the text column: outside any
            // aria-hidden element and before the section ends.
            self::assertGreaterThan((int) strrpos($html, 'data-docara-hero-actions'), (int) strpos($html, $script));
            self::assertMatchesRegularExpression('~</a></div>' . preg_quote($script, '~') . '</div>~', $html);
            self::assertStringStartsWith('<section data-docara-block="hero" data-sf-effect="registry-graph"', $html);

            // An effect.json address gives the script the effect's folder name;
            // a split scene keeps the script out of its aria-hidden layer.
            $address = self::CATALOGUE . 'effects/registry-graph/effect.json';
            $split = $this->renderIn($site, ":::hero {layout=split effect=\"$address\" effect_data=data/graph.json}\n# Hero\n\nDescription.\n:::");
            self::assertStringContainsString('<script type="application/json" id="registry-graph">', $split);
            self::assertDoesNotMatchRegularExpression('~aria-hidden="true"[^>]*>[^<]*<script~', $split);
        } finally {
            (new Filesystem)->deleteDirectory($site);
        }
    }

    #[Test]
    public function invalid_effect_data_is_refused(): void
    {
        $outside = sys_get_temp_dir() . '/docara-effect-data-outside-' . bin2hex(random_bytes(6)) . '.json';
        file_put_contents($outside, '{}');
        $site = $this->dataSite([
            'data/broken.json' => '{"nodes": [',
            'data/graph.txt' => '{}',
            'data/large.json' => '"' . str_repeat('a', 1048576) . '"',
        ]);
        symlink($outside, $site . '/data/link.json');
        try {
            foreach ([
                'effect_data=data/graph.json' => 'MARKDOWN_HERO_EFFECT_REQUIRED',
                'effect=registry-graph effect_data=data/missing.json' => 'MARKDOWN_HERO_EFFECT_DATA_MISSING',
                'effect=registry-graph effect_data=data/broken.json' => 'MARKDOWN_HERO_EFFECT_DATA_INVALID',
                'effect=registry-graph effect_data=data/large.json' => 'MARKDOWN_HERO_EFFECT_DATA_INVALID',
                'effect=registry-graph effect_data=../outside.json' => 'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
                'effect=registry-graph effect_data=data/../../outside.json' => 'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
                'effect=registry-graph effect_data="' . $outside . '"' => 'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
                'effect=registry-graph effect_data=data/link.json' => 'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
                'effect=registry-graph effect_data=data/graph.txt' => 'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
                'effect="https://cdn.example/effect.json" effect_data=data/graph.json' => 'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
            ] as $attributes => $code) {
                try {
                    $this->renderIn($site, ":::hero {media=none $attributes}\n# Hero\n\nDescription.\n:::");
                    self::fail("[$attributes] was accepted.");
                } catch (PortableConfigurationException $exception) {
                    self::assertSame($code, $exception->errorCode, $attributes);
                }
            }
        } finally {
            (new Filesystem)->deleteDirectory($site);
            @unlink($outside);
        }
    }

    #[Test]
    public function the_site_catalogue_is_validated_and_written_to_the_boot_config(): void
    {
        self::assertNull(EffectsCatalogue::fromSite([]));
        $catalogue = EffectsCatalogue::fromSite(['effects' => [
            'catalogue' => self::CATALOGUE,
            'index' => 'catalogue/index.json',
            'index_sha256' => str_repeat('ab', 32),
        ]]);
        self::assertInstanceOf(EffectsCatalogue::class, $catalogue);
        self::assertSame(
            '<script data-docara-effects>window.SF_BOOT_CONFIG=window.SF_BOOT_CONFIG||{};window.SF_BOOT_CONFIG.effects='
            . '{"catalogue":"' . self::CATALOGUE . '","index":"catalogue/index.json","indexSha256":"' . str_repeat('ab', 32) . '"};</script>',
            $catalogue->bootScript(),
        );
        foreach ([
            [['catalogue' => 'http://cdn.example/'], 'EFFECTS_CATALOGUE_INVALID'],
            [['catalogue' => 'https://cdn.example/effects'], 'EFFECTS_CATALOGUE_INVALID'],
            [['catalogue' => self::CATALOGUE, 'index' => '../index.json'], 'EFFECTS_INDEX_INVALID'],
            [['catalogue' => self::CATALOGUE, 'index_sha256' => 'abc'], 'EFFECTS_INDEX_SHA256_INVALID'],
        ] as [$effects, $code]) {
            try {
                EffectsCatalogue::fromSite(['effects' => $effects]);
                self::fail("[$code] was accepted.");
            } catch (PortableConfigurationException $exception) {
                self::assertSame($code, $exception->errorCode);
            }
        }

        $hero = '<section data-docara-block="hero" data-sf-effect="aurora-curtain">';
        EffectsCatalogue::assertPage(null, '<section data-docara-block="hero">', 'Page');
        EffectsCatalogue::assertPage($catalogue, $hero, 'Page');
        foreach ([
            [null, $hero, 'EFFECTS_CATALOGUE_REQUIRED'],
            [$catalogue, '<section data-docara-block="hero" data-sf-effect="https://elsewhere.example/a/effect.json">', 'EFFECTS_OUTSIDE_CATALOGUE'],
        ] as [$site, $html, $code]) {
            try {
                EffectsCatalogue::assertPage($site, $html, 'Page');
                self::fail("[$code] was accepted.");
            } catch (PortableConfigurationException $exception) {
                self::assertSame($code, $exception->errorCode);
            }
        }
    }

    #[Test]
    public function a_site_build_mounts_the_effect_and_configures_the_catalogue(): void
    {
        $files = new Filesystem;
        $root = sys_get_temp_dir() . '/docara-hero-effect-' . bin2hex(random_bytes(8));
        self::assertTrue($files->copyDirectory(dirname(__DIR__, 2) . '/stubs/portable', $root));
        $root = (string) realpath($root);
        file_put_contents(
            $root . '/content/ru/components/hero.md',
            "# Hero contract\n\n:::hero {effect=aurora-curtain effect_theme=auto effect_settings='{\"speed\":80}' effect_data=data/graph.json}\n# Effect\n\nDescription.\n:::\n",
        );
        mkdir($root . '/data');
        file_put_contents($root . '/data/graph.json', '{"nodes": ["</script>"]}');

        try {
            try {
                (new PortableSiteBuilder($files, new PortableMarkdownRenderer))->build($root, $root . '/build_test');
                self::fail('A hero effect without a catalogue was built.');
            } catch (PortableConfigurationException $exception) {
                self::assertSame('EFFECTS_CATALOGUE_REQUIRED', $exception->errorCode);
            }

            $site = json_decode((string) file_get_contents($root . '/docara.json'), true, 512, JSON_THROW_ON_ERROR);
            $site['effects'] = ['catalogue' => self::CATALOGUE];
            file_put_contents($root . '/docara.json', json_encode($site, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            (new PortableSiteBuilder($files, new PortableMarkdownRenderer))->build($root, $root . '/build_test');

            $html = (string) file_get_contents($root . '/build_test/ru/components/hero/index.html');
            self::assertStringContainsString(
                // Attribute values are double-quoted on every libxml version.
                '<section data-docara-block="hero" data-sf-effect="aurora-curtain" data-sf-effect-theme="auto" data-sf-effect-settings="{&quot;speed&quot;:80}"',
                $html,
            );
            // The page pipeline keeps the data script as written.
            self::assertStringContainsString('</p><script type="application/json" id="aurora-curtain">{"nodes":["\\u003C/script\\u003E"]}</script></div>', $html);
            $boot = strpos($html, '<script data-docara-effects>window.SF_BOOT_CONFIG=window.SF_BOOT_CONFIG||{};window.SF_BOOT_CONFIG.effects={"catalogue":"' . self::CATALOGUE . '"};</script>');
            self::assertIsInt($boot);
            // After the Framework boot configuration, which assigns over it.
            self::assertGreaterThan((int) strpos($html, 'data-docara-framework-asset="simai.framework.boot"'), $boot);
            self::assertStringContainsString(
                '<script data-docara-effects>',
                (string) file_get_contents($root . '/build_test/ru/index.html'),
            );
        } finally {
            $files->deleteDirectory($root);
        }
    }

    /** @param array<string,string> $files */
    private function dataSite(array $files): string
    {
        $root = sys_get_temp_dir() . '/docara-effect-data-' . bin2hex(random_bytes(8));
        mkdir($root . '/content/ru', 0777, true);
        mkdir($root . '/data', 0777, true);
        file_put_contents($root . '/data/graph.json', '{"nodes":[]}');
        foreach ($files as $path => $text) {
            file_put_contents($root . '/' . $path, $text);
        }

        return (string) realpath($root);
    }

    private function renderIn(string $site, string $source): string
    {
        return (new PortableMarkdownRenderer)->render($source, $site, $site . '/content/ru/index.md');
    }

    private function render(string $source): string
    {
        $site = dirname(__DIR__, 2) . '/docs/site';

        return (new PortableMarkdownRenderer)->render($source, $site, $site . '/content/ru/components/hero.md');
    }
}
