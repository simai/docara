<?php

declare(strict_types=1);

namespace Simai\Docara\Smart\Runtime\Context;

use Simai\Docara\Declarative\Rendering\View\PreferencesViewModel;
use Simai\Docara\Smart\Runtime\SmartInvocation;

final class PreferencesContextAdapter implements SmartContextAdapter
{
    private const ICONS = [
        'appearance.theme' => 'contrast',
        'appearance.font_size' => 'format_size',
        'appearance.content_width' => 'width_normal',
        'appearance.density' => 'density_small',
        'appearance.color' => 'palette',
    ];

    /** Glyphs of the theme options, the ones the sf-settings documentation shows for a theme choice. */
    private const OPTION_ICONS = [
        'appearance.theme' => ['system' => 'computer', 'light' => 'light_mode', 'dark' => 'dark_mode'],
    ];

    public function id(): string
    {
        return 'docara.preferences';
    }

    public function prepare(SmartInvocation $invocation): object
    {
        $groups = [];
        $items = [];
        foreach ($invocation->props['groups'] ?? [] as $group) {
            $fields = [];
            foreach ($group['fields'] as $field) {
                $options = [];
                foreach ($field['options'] as $option) {
                    $options[] = [
                        'value' => $this->escape((string) $option['value']),
                        'title' => $this->escape((string) $option['title']),
                        'description' => $this->escape((string) $option['description']),
                        'selected' => (string) $option['value'] === (string) $field['configured'],
                    ];
                }
                // One setting of the Framework sf-settings element, for both
                // views: a choice whose value is the chosen option's id. The
                // menu opens its options a level down; the side panel's panel
                // look lists them under its name. A colour option carries the
                // colour it stands for as its swatch (sf-settings 1.13.1), one
                // per theme.
                $items[] = [
                    'id' => (string) $field['id'],
                    'type' => 'choice',
                    'text' => (string) $field['title'],
                    'icon' => self::ICONS[(string) $field['id']] ?? 'tune',
                    'value' => (string) $field['configured'],
                    'options' => array_map(static fn (array $option): array => [
                        'id' => (string) $option['value'],
                        'text' => (string) $option['title'],
                    ] + (isset(self::OPTION_ICONS[(string) $field['id']][(string) $option['value']])
                        ? ['icon' => self::OPTION_ICONS[(string) $field['id']][(string) $option['value']]]
                        : []) + (is_array($option['swatch'] ?? null)
                        ? ['swatch' => [
                            'light' => (string) $option['swatch']['light'],
                            'dark' => (string) $option['swatch']['dark'],
                        ]]
                        : []), $field['options']),
                ];
                $fields[] = [
                    'id' => $this->escape((string) $field['id']),
                    'title' => $this->escape((string) $field['title']),
                    'description' => $this->escape((string) $field['description']),
                    'control' => $this->escape((string) $field['control']),
                    'configured' => $this->escape((string) $field['configured']),
                    'options' => $options,
                ];
            }
            $groups[] = [
                'id' => $this->escape((string) $group['id']),
                'title' => $this->escape((string) $group['title']),
                'description' => $this->escape((string) $group['description']),
                'fields' => $fields,
            ];
        }

        return new PreferencesViewModel(
            $this->escape((string) ($invocation->props['position'] ?? '')),
            $groups,
            $this->escape((string) ($invocation->props['title'] ?? '')),
            $this->escape((string) ($invocation->props['close_label'] ?? '')),
            $this->escape((string) ($invocation->props['reset_label'] ?? '')),
            json_encode(['items' => $items], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        );
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
