<?php

declare(strict_types=1);

namespace Simai\Docara\PortableSite;

use Simai\Docara\I18n\UiCopy;

final class PortableAtlasIndexHydrator
{
    public function __construct(private readonly ?UiCopy $uiCopy = null) {}

    /**
     * @param  list<array<string, mixed>>  $pages
     * @param  array<string, mixed>  $atlas
     * @return list<array<string, mixed>>
     */
    public function hydrate(array $pages, array $atlas): array
    {
        $entries = is_array($atlas['entries'] ?? null) ? $atlas['entries'] : [];
        $fingerprint = (string) ($atlas['fingerprint'] ?? '');
        foreach ($pages as &$page) {
            $locale = (string) ($page['locale'] ?? 'en');
            $copy = $this->uiCopy?->buildCopy($locale) ?? UiCopy::buildDefaults($locale);
            $page['content_html'] = preg_replace_callback(
                '/<nav\b(?<attributes>[^>]*)\bdata-docara-atlas-index\b(?<tail>[^>]*)><\/nav>/iu',
                function (array $match) use ($entries, $fingerprint, $copy): string {
                    $attributes = (string) ($match['attributes'] ?? '') . (string) ($match['tail'] ?? '');
                    $filters = [];
                    foreach (['kind', 'authoring', 'support', 'status', 'namespace', 'owner', 'origin', 'provider', 'ids'] as $name) {
                        if (preg_match('/\bdata-atlas-' . $name . '="(?<value>[^"]*)"/u', $attributes, $value) === 1) {
                            $filters[$name] = explode(',', html_entity_decode($value['value'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                        }
                    }

                    return $this->render($this->filter($entries, $filters), $fingerprint, $copy);
                },
                (string) ($page['content_html'] ?? ''),
            ) ?? (string) ($page['content_html'] ?? '');
        }
        unset($page);

        return $pages;
    }

    /**
     * @param  list<array<string, mixed>>  $entries
     * @param  array<string, list<string>>  $filters
     * @return list<array<string, mixed>>
     */
    private function filter(array $entries, array $filters): array
    {
        $map = ['kind' => 'kind', 'authoring' => 'authoring_kind', 'support' => 'support', 'status' => 'status', 'namespace' => 'namespace', 'owner' => 'owner_package', 'origin' => 'origin', 'provider' => 'provider', 'ids' => 'id'];
        $filtered = array_values(array_filter($entries, static function (mixed $entry) use ($filters, $map): bool {
            if (! is_array($entry)) {
                return false;
            }
            foreach ($filters as $filter => $values) {
                if (! in_array((string) ($entry[$map[$filter]] ?? ''), $values, true)) {
                    return false;
                }
            }

            return true;
        }));
        usort($filtered, static fn (array $left, array $right): int => [$left['kind'], $left['id']] <=> [$right['kind'], $right['id']]);

        return $filtered;
    }

    /**
     * @param  list<array<string, mixed>>  $entries
     * @param  array<string, string>  $copy
     */
    private function render(array $entries, string $fingerprint, array $copy): string
    {
        if ($entries === []) {
            return '<section data-docara-atlas-index-view data-atlas-fingerprint="' . $this->escape($fingerprint)
                . '"><p>' . $this->escape($copy['atlas.empty']) . '</p></section>';
        }
        $items = '';
        // The kind and the support level are registry IDs, the same words a
        // reader types in `docara list binding`, so they show as code.
        foreach ($entries as $entry) {
            $capabilities = array_values(array_filter($entry['capabilities'] ?? [], 'is_string'));
            $container = is_array($entry['container_contract'] ?? null)
                ? $this->containerContract($entry['container_contract'], $copy)
                : '';
            $items .= '<li class="p-y-2 border-bottom-1 border-bottom-solid border-outline-variant">'
                . '<div class="flex flex-wrap gap-1 items-cross-center">' . $this->code((string) $entry['id'])
                . $this->code((string) $entry['kind'])
                . $this->code((string) $entry['support']) . '</div>'
                . '<p class="m-top-1 m-bottom-0 color-on-surface-variant">' . $this->escape($copy['atlas.owner']) . ': '
                . $this->code((string) $entry['owner_package']) . '; ' . $this->escape($copy['atlas.namespace']) . ': '
                . $this->code((string) $entry['namespace']) . '; ' . $this->escape($copy['atlas.origin']) . ': '
                . $this->code((string) $entry['origin']) . '; ' . $this->escape($copy['atlas.provider']) . ': '
                . $this->code((string) $entry['provider']) . '; ' . $this->escape($copy['atlas.authoring']) . ': '
                . $this->code((string) $entry['authoring_kind']) . '.</p>'
                . ($capabilities === [] ? '' : '<p class="m-top-1 m-bottom-0">' . $this->escape($copy['atlas.capabilities']) . ': '
                    . implode(', ', array_map($this->code(...), $capabilities)) . '.</p>')
                . $container
                . '</li>';
        }

        return '<section data-docara-atlas-index-view data-atlas-fingerprint="' . $this->escape($fingerprint)
            . '"><ul class="list-none p-0 m-0 border-top-1 border-top-solid border-outline-variant">' . $items . '</ul></section>';
    }

    /** An identifier from the registry, shown as code. */
    private function code(string $value): string
    {
        return PortableInlineCodeRenderer::openingTag($value) . $this->escape($value) . '</code>';
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    /**
     * @param  array<string,mixed>  $contract
     * @param  array<string, string>  $copy
     */
    private function containerContract(array $contract, array $copy): string
    {
        $children = array_values(array_filter($contract['allowed_children'] ?? [], 'is_string'));
        $slots = array_values(array_filter($contract['slots'] ?? [], 'is_string'));

        return '<p class="m-top-1 m-bottom-0" data-docara-container-contract>'
            . $this->escape($copy['atlas.container']) . ': '
            . $this->code('allowed_children=[' . implode(', ', $children) . ']; '
                . 'slots=[' . implode(', ', $slots) . ']; '
                . 'min_children=' . (string) ($contract['min_children'] ?? '') . '; '
                . 'max_children=' . (string) ($contract['max_children'] ?? '') . '; '
                . 'order=' . (string) ($contract['order'] ?? '') . '; '
                . 'max_depth=' . (string) ($contract['max_depth'] ?? '') . ', '
                . 'depth_semantics=' . (string) ($contract['depth_semantics'] ?? ''))
            . '.</p>';
    }
}
