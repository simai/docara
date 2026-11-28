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
}
