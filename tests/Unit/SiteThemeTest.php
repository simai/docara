<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Simai\Docara\Framework\FrameworkLock;
use Simai\Docara\Framework\FrameworkManifestRepository;
use Simai\Docara\Framework\FrameworkThemePalette;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Portable\SchemaRepository;
use Simai\Docara\PortableSite\SiteTheme;
use Symfony\Component\Process\ExecutableFinder;

final class SiteThemeTest extends TestCase
{
    #[Test]
    public function a_site_without_the_setting_has_no_theme(): void
    {
        self::assertNull(SiteTheme::fromSite(['schema' => 'docara.site.v1']));
    }

    #[Test]
    public function the_colour_is_kept_as_lower_case_rrggbb_with_optional_hue_and_chroma(): void
    {
        self::assertSame(
            ['color' => '#0a7d4f', 'hue' => null, 'chroma' => null],
            SiteTheme::fromSite(['theme' => ['color' => '#0A7D4F']])?->input(),
        );
        self::assertSame(
            ['color' => '#aabbcc', 'hue' => 200, 'chroma' => 40],
            SiteTheme::fromSite(['theme' => ['color' => '#abc', 'hue' => 200, 'chroma' => 40]])?->input(),
        );
    }

    /** @return array<string, array{mixed, string}> */
    public static function invalidThemes(): array
    {
        return [
            'a colour name' => [['color' => 'green'], 'THEME_COLOR_INVALID'],
            'no hash' => [['color' => '0a7d4f'], 'THEME_COLOR_INVALID'],
            'five digits' => [['color' => '#0a7d4'], 'THEME_COLOR_INVALID'],
            'not hex' => [['color' => '#0g7d4f'], 'THEME_COLOR_INVALID'],
            'with alpha' => [['color' => '#0a7d4fff'], 'THEME_COLOR_INVALID'],
            'no colour' => [['hue' => 120], 'THEME_COLOR_INVALID'],
            'a string' => ['#0a7d4f', 'THEME_INVALID'],
            'an unknown key' => [['color' => '#0a7d4f', 'tone' => 40], 'THEME_INVALID'],
            'hue out of range' => [['color' => '#0a7d4f', 'hue' => 361], 'THEME_HUE_INVALID'],
            'hue not whole' => [['color' => '#0a7d4f', 'hue' => 12.5], 'THEME_HUE_INVALID'],
            'chroma out of range' => [['color' => '#0a7d4f', 'chroma' => 151], 'THEME_CHROMA_INVALID'],
            'empty choices' => [['color' => '#0a7d4f', 'choices' => []], 'THEME_CHOICES_INVALID'],
            'nine choices' => [['choices' => array_map(static fn (int $i): array => ['id' => 'c' . $i, 'color' => '#0a7d4f', 'title' => 'C'], range(1, 9))], 'THEME_CHOICES_INVALID'],
            'a choice named site' => [['choices' => [['id' => 'site', 'color' => '#0a7d4f', 'title' => 'Site']]], 'THEME_CHOICES_INVALID'],
            'a choice id with capitals' => [['choices' => [['id' => 'Forest', 'color' => '#0a7d4f', 'title' => 'Forest']]], 'THEME_CHOICES_INVALID'],
            'a repeated choice id' => [['choices' => [['id' => 'a', 'color' => '#0a7d4f', 'title' => 'A'], ['id' => 'a', 'color' => '#c62828', 'title' => 'B']]], 'THEME_CHOICES_INVALID'],
            'a choice without a title' => [['choices' => [['id' => 'a', 'color' => '#0a7d4f']]], 'THEME_CHOICES_INVALID'],
            'a choice with a bad colour' => [['choices' => [['id' => 'a', 'color' => 'green', 'title' => 'A']]], 'THEME_COLOR_INVALID'],
            'tuning without a colour' => [['hue' => 120, 'choices' => [['id' => 'a', 'color' => '#0a7d4f', 'title' => 'A']]], 'THEME_COLOR_INVALID'],
        ];
    }

    #[Test]
    #[DataProvider('invalidThemes')]
    public function an_invalid_theme_is_rejected_with_its_code(mixed $theme, string $code): void
    {
        try {
            SiteTheme::fromSite(['theme' => $theme]);
            self::fail('The theme was accepted.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame($code, $exception->errorCode);
            self::assertStringContainsString('theme', $exception->getMessage());
        }
    }

    #[Test]
    public function the_site_schema_accepts_the_setting_and_bounds_hue_and_chroma(): void
    {
        $site = ['schema' => 'docara.site.v1', 'preset' => 'docs', 'framework_lock' => 'simai-framework.lock.json'];
        (new SchemaRepository)->assertValid([...$site, 'theme' => ['color' => '#0a7d4f', 'hue' => 161, 'chroma' => 85]], 'site.schema.json');
        (new SchemaRepository)->assertValid([...$site, 'theme' => ['choices' => [
            ['id' => 'forest', 'color' => '#2e7d32', 'title' => ['ru' => 'Лес', 'en' => 'Forest']],
            ['id' => 'brick', 'color' => '#c62828', 'hue' => 20, 'title' => 'Brick'],
        ]]], 'site.schema.json');

        foreach ([
            ['color' => '#0a7d4f', 'hue' => 400],
            ['color' => '#0a7d4f', 'chroma' => -1],
            ['color' => '#0a7d4f', 'extra' => true],
            ['hue' => 120],
            ['color' => 5],
            ['choices' => []],
            ['choices' => [['id' => 'site', 'color' => '#2e7d32', 'title' => 'Site']]],
            ['choices' => [['id' => 'forest', 'color' => '#2e7d32']]],
        ] as $theme) {
            try {
                (new SchemaRepository)->assertValid([...$site, 'theme' => $theme], 'site.schema.json');
                self::fail('The schema accepted ' . json_encode($theme));
            } catch (PortableConfigurationException $exception) {
                self::assertSame('SCHEMA_VALIDATION_FAILED', $exception->errorCode);
            }
        }
    }

    #[Test]
    public function the_framework_palette_gives_the_frameworks_own_css_for_a_colour(): void
    {
        $result = $this->palette()->stylesheet($this->lock(), $this->theme(['color' => '#0a7d4f']));
        [$comment, $css] = explode("\n", $result['content'], 2);

        // SF.ThemePalette.themeToCss(themeFromColor('#0a7d4f')): the tones and
        // their translucent steps. It was 2b532b92... (ui-source 481b50fe9, run
        // outside Docara) up to ui-2a671352d67b; ui-b4a77681f0a7 changed the
        // palette (C17 static palette and hues), 3cb8a206... up to
        // ui-7fb26d395af2 with 128 tones and 160 steps; from ui-994f9db407fa
        // the theme writes the four dynamic palettes only (TG-01: the statuses
        // are core's static hues), 64 tones and 80 steps. This digest is the
        // bundled release's own output through Docara's runner; ui-73df5d1b4d4c
        // writes two more variables (146).
        self::assertSame('1b1e8248b22d16e9acc62a164c63312746db9b49673599a6fc0856d3793b9b4a', hash('sha256', $css));
        self::assertStringContainsString('  --sf-primary-50--alfa-12: #0088561f;', $css);
        self::assertStringContainsString('  --sf-neutral-90--alfa-8: #e0e3de14;', $css);
        self::assertStringContainsString('  --sf-primary-40: #006d44;', $css);
        self::assertStringContainsString('  --sf-primary-80: #00e292;', $css);
        self::assertStringContainsString('  --sf-tertiary-40: #00677d;', $css);
        self::assertStringContainsString('  --sf-neutral-98: #f7faf5;', $css);
        self::assertStringNotContainsString('--sf-error-', $css, 'No theme moves the status hues.');
        self::assertSame('/* docara-theme: #0a7d4f (hue 161, chroma 85), SIMAI Framework ui-23a7f858ed53 SF.ThemePalette.themeToCss */', $comment);

        $receipt = $result['receipt'];
        self::assertSame('docara.site_theme.v1', $receipt['schema']);
        self::assertSame(['hue' => 161, 'chroma' => 85], $receipt['palette']);
        self::assertSame('ui-23a7f858ed53', $receipt['framework']['pair_id']);
        self::assertSame(146, $receipt['stylesheet']['variables']);
        self::assertSame('docara-theme.' . hash('sha256', $result['content']) . '.css', $receipt['stylesheet']['filename']);

        self::assertSame($result, $this->palette()->stylesheet($this->lock(), $this->theme(['color' => '#0A7D4F'])), 'The same colour gives the same bytes.');
    }

    #[Test]
    public function choices_add_a_palette_under_each_marked_root_and_leave_the_site_rule_as_it_was(): void
    {
        $alone = $this->palette()->stylesheet($this->lock(), $this->theme(['color' => '#0a7d4f']));
        $theme = $this->theme(['color' => '#0a7d4f', 'choices' => [
            ['id' => 'brick', 'color' => '#C62828', 'title' => ['ru' => 'Кирпич', 'en' => 'Brick']],
            ['id' => 'tuned', 'color' => '#0a7d4f', 'hue' => 200, 'chroma' => 40, 'title' => 'Tuned'],
        ]]);
        $result = $this->palette()->stylesheet($this->lock(), $theme);

        self::assertStringStartsWith($alone['content'] . '/* docara-theme choice brick: #c62828 (hue ', $result['content']);
        self::assertStringContainsString(":root[data-docara-color=\"brick\"] {\n  --sf-primary-5: ", $result['content']);
        self::assertStringContainsString("/* docara-theme choice tuned: #0a7d4f (hue 200, chroma 40) */\n:root[data-docara-color=\"tuned\"] {", $result['content']);
        self::assertStringContainsString('  --sf-primary-40: #00696c;', $result['content']);
        self::assertSame(['hue' => 161, 'chroma' => 85], $result['receipt']['palette']);
        self::assertSame(['tuned', 200, 40], [$result['receipt']['choices'][1]['id'], $result['receipt']['choices'][1]['hue'], $result['receipt']['choices'][1]['chroma']]);
        self::assertSame('brick', $result['receipt']['input']['choices'][0]['id']);
        self::assertSame('#c62828', $result['receipt']['input']['choices'][0]['color']);
        self::assertSame('Кирпич', SiteTheme::choiceTitle($theme->choices[0], 'ru'));
        self::assertSame('Кирпич', SiteTheme::choiceTitle($theme->choices[0], 'de'), 'A missing language takes the first title.');
        self::assertSame('Tuned', SiteTheme::choiceTitle($theme->choices[1], 'en'));
        self::assertArrayNotHasKey('choices', $alone['receipt'], 'A theme without choices keeps its receipt.');
        self::assertArrayNotHasKey('choices', $alone['receipt']['input']);
        // The colour each option of the reader's colour field stands for:
        // tones 40 and 80, the ones --sf-primary reads in each theme.
        self::assertSame(['site', 'brick', 'tuned'], array_keys($result['swatches']));
        self::assertSame('#00696c', $result['swatches']['tuned']['light']);
        foreach (['site' => ':root {', 'brick' => ':root[data-docara-color="brick"] {'] as $id => $selector) {
            $rule = substr($result['content'], (int) strpos($result['content'], $selector));
            self::assertStringContainsString('  --sf-primary-40: ' . $result['swatches'][$id]['light'] . ';', $rule);
            self::assertStringContainsString('  --sf-primary-80: ' . $result['swatches'][$id]['dark'] . ';', $rule);
        }
    }

    #[Test]
    public function choices_alone_keep_the_frameworks_own_colours_for_the_site(): void
    {
        $result = $this->palette()->stylesheet($this->lock(), $this->theme(['choices' => [
            ['id' => 'forest', 'color' => '#2e7d32', 'title' => 'Forest'],
        ]]));

        self::assertStringStartsWith('/* docara-theme choice forest: #2e7d32 (hue ', $result['content']);
        self::assertStringNotContainsString("\n:root {", $result['content']);
        self::assertNull($result['receipt']['palette']);
        self::assertSame(146, $result['receipt']['stylesheet']['variables']);
        // The site's own colour is the Framework's default primary.
        self::assertSame(['light' => '#005bbe', 'dark' => '#acc7ff'], $result['swatches']['site']);
        self::assertSame(['site', 'forest'], array_keys($result['swatches']));
    }

    #[Test]
    public function hue_and_chroma_override_how_the_colour_is_read(): void
    {
        $result = $this->palette()->stylesheet($this->lock(), $this->theme(['color' => '#0a7d4f', 'hue' => 200, 'chroma' => 40]));

        // themeFromHct({hue: 200, chroma: 40}) of ui-source 481b50fe9.
        self::assertStringContainsString('  --sf-primary-40: #00696c;', $result['content']);
        self::assertStringContainsString('  --sf-tertiary-40: #365f97;', $result['content']);
        self::assertSame(['hue' => 200, 'chroma' => 40], $result['receipt']['palette']);
    }

    #[Test]
    public function the_frameworks_own_colour_gives_back_the_shipped_primitives(): void
    {
        $result = $this->palette()->stylesheet($this->lock(), $this->theme(['color' => '#005bbe']));
        $core = FrameworkManifestRepository::bundled(FrameworkLock::fromArray($this->lock()))->bundledRuntimeAsset('core/css/core.css');

        preg_match_all('/^  (--sf-[a-z]+-[0-9]+): (#[0-9a-f]{6});$/m', $result['content'], $theme, PREG_SET_ORDER);
        self::assertCount(64, $theme, 'The 64 tones; translucent steps are checked by the palette.');
        foreach ($theme as [, $name, $value]) {
            // From ui-b4a77681f0a7 (C17) the status palettes (error, warning,
            // success, info) are aliases of the static hues: --sf-error-5 is
            // var(--sf-red-5), and the hue carries the shipped value.
            if (preg_match('/' . preg_quote($name, '/') . ':\s*var\((--sf-[a-z]+-[0-9]+)\);/', $core, $alias) === 1) {
                $name = $alias[1];
            }
            self::assertMatchesRegularExpression(
                '/' . preg_quote($name, '/') . ':\s*' . preg_quote($value, '/') . ';/i',
                $core,
                "$name of #005bbe is not the shipped primitive.",
            );
        }
    }

    #[Test]
    public function translucent_steps_are_accepted_only_as_their_tone_at_their_opacity(): void
    {
        // Releases from ui-1cb0739a8423 also write --sf-<palette>-<tone>--alfa-<n>
        // after the tones.
        $variables = [];
        foreach (FrameworkThemePalette::PALETTES as $palette) {
            foreach (FrameworkThemePalette::TONES as $tone) {
                $variables["--sf-$palette-$tone"] = '#006d44';
            }
        }
        self::assertSame($variables, FrameworkThemePalette::checkedVariables($variables));
        $variables['--sf-primary-50--alfa-12'] = '#006d441f';
        $variables['--sf-neutral-90--alfa-4'] = '#006d440a';
        self::assertCount(66, FrameworkThemePalette::checkedVariables($variables));

        foreach ([
            ['--sf-primary-50--alfa-12', '#006d4420'],
            ['--sf-primary-50--alfa-12', '#ffffff1f'],
            ['--sf-primary-50--alfa-12', 'red;}body{x:y'],
            ['--sf-brand-50--alfa-12', '#006d441f'],
            ['--sf-primary-40', '#006d44ff'],
        ] as [$name, $value]) {
            $tampered = $variables;
            $tampered[$name] = $value;
            try {
                FrameworkThemePalette::checkedVariables($tampered);
                self::fail("Accepted $name: $value");
            } catch (PortableConfigurationException $exception) {
                self::assertSame('THEME_PALETTE_RESULT_INVALID', $exception->errorCode);
            }
        }
    }

    /** @param array<string, mixed> $theme */
    private function theme(array $theme): SiteTheme
    {
        $siteTheme = SiteTheme::fromSite(['theme' => $theme]);
        self::assertInstanceOf(SiteTheme::class, $siteTheme);

        return $siteTheme;
    }

    private function palette(): FrameworkThemePalette
    {
        $node = getenv('DOCARA_NODE_BINARY') ?: (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The theme palette runs on Node.js.');

        return new FrameworkThemePalette($node);
    }

    /** @return array<string, mixed> */
    private function lock(): array
    {
        return FrameworkLock::fromJsonFile(dirname(__DIR__, 2) . '/stubs/portable/simai-framework.lock.json')->toArray();
    }
}
