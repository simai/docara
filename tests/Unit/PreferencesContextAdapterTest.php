<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Simai\Docara\Smart\Runtime\Context\PreferencesContextAdapter;
use Simai\Docara\Smart\Runtime\SmartInvocation;

final class PreferencesContextAdapterTest extends TestCase
{
    #[Test]
    public function theme_options_carry_their_glyphs_and_other_options_none(): void
    {
        $option = static fn (string $value): array => ['value' => $value, 'title' => $value, 'description' => ''];
        $field = static fn (string $id, array $values): array => [
            'id' => $id, 'title' => $id, 'description' => '', 'control' => 'radio',
            'configured' => $values[0], 'options' => array_map($option, $values),
        ];
        $invocation = new SmartInvocation('p', 'docara.preferences', 'side-panel', null, [
            'groups' => [['id' => 'appearance', 'title' => 'Appearance', 'description' => '', 'fields' => [
                $field('appearance.theme', ['system', 'light', 'dark']),
                $field('appearance.font_size', ['m', 'l']),
            ]]],
        ], '', '', '', '', []);

        $items = json_decode((new PreferencesContextAdapter)->prepare($invocation)->settingsJson, true)['items'];

        self::assertSame(['computer', 'light_mode', 'dark_mode'], array_column($items[0]['options'], 'icon'));
        self::assertSame([], array_column($items[1]['options'], 'icon'));
    }

    #[Test]
    public function colour_options_carry_their_swatches_for_both_themes(): void
    {
        // The colour field lists `site` and each theme choice; an option the
        // build computed a colour for passes it to sf-settings 1.13.1 as
        // swatch {light, dark}, and one without it gets no swatch.
        $invocation = new SmartInvocation('p', 'docara.preferences', 'side-panel', null, [
            'groups' => [['id' => 'appearance', 'title' => 'Appearance', 'description' => '', 'fields' => [[
                'id' => 'appearance.color', 'title' => 'Colour', 'description' => '', 'control' => 'choice',
                'configured' => 'site', 'options' => [
                    ['value' => 'site', 'title' => 'Site', 'description' => '', 'swatch' => ['light' => '#005bbe', 'dark' => '#acc7ff']],
                    ['value' => 'forest', 'title' => 'Forest', 'description' => '', 'swatch' => ['light' => '#1e6c25', 'dark' => '#8bd987']],
                    ['value' => 'plain', 'title' => 'Plain', 'description' => ''],
                ],
            ]]]],
        ], '', '', '', '', []);

        $items = json_decode((new PreferencesContextAdapter)->prepare($invocation)->settingsJson, true)['items'];

        self::assertSame('palette', $items[0]['icon']);
        self::assertSame([
            ['id' => 'site', 'text' => 'Site', 'swatch' => ['light' => '#005bbe', 'dark' => '#acc7ff']],
            ['id' => 'forest', 'text' => 'Forest', 'swatch' => ['light' => '#1e6c25', 'dark' => '#8bd987']],
            ['id' => 'plain', 'text' => 'Plain'],
        ], $items[0]['options']);
    }
}
