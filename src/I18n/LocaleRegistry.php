<?php

declare(strict_types=1);

namespace Simai\Docara\I18n;

use Simai\Docara\Portable\PortableConfigurationException;

final readonly class LocaleRegistry
{
    /** @param array<string, LocaleDefinition> $locales */
    private function __construct(
        private array $locales,
        private string $defaultLocale,
        private ?string $authoringLocale = null,
    ) {}

    /** @param array<string, mixed> $site */
    public static function fromSite(array $site): self
    {
        $configured = $site['locales'] ?? null;
        if (! is_array($configured) || $configured === []) {
            $legacyTag = LocaleTag::from((string) ($site['default_locale'] ?? $site['locale'] ?? 'und'));
            $tag = $legacyTag->value();
            $configured = [
                $tag => [
                    'label' => $tag,
                    'direction' => 'ltr',
                    'content_root' => (string) ($site['content_root'] ?? 'content'),
                    'public_prefix' => '',
                    'fallbacks' => [],
                ],
            ];
        }
        unset($configured['missing_page_policy']);
        if ($configured === []) {
            throw new PortableConfigurationException(
                'LOCALE_REGISTRY_EMPTY',
                'The locale registry must contain at least one BCP 47 locale definition.',
            );
        }

        // docara.json authoring_locale: the language pages are written in.
        // Set, it gives every locale without its own `fallbacks` the
        // standard chain: English first, then the authoring language.
        $authoring = isset($site['authoring_locale'])
            ? LocaleTag::from((string) $site['authoring_locale'])->value()
            : null;
        $configuredTags = [];
        foreach (array_keys($configured) as $rawTag) {
            if (is_string($rawTag)) {
                $configuredTags[] = LocaleTag::from($rawTag)->value();
            }
        }

        $locales = [];
        $prefixes = [];
        $contentRoots = [];
        foreach ($configured as $rawTag => $record) {
            if (! is_string($rawTag) || ! is_array($record)) {
                throw new PortableConfigurationException(
                    'LOCALE_DEFINITION_INVALID',
                    'Every locale definition must be an object keyed by a BCP 47 tag.',
                );
            }
            $tag = LocaleTag::from($rawTag)->value();
            if (isset($locales[$tag])) {
                throw new PortableConfigurationException(
                    'LOCALE_DUPLICATE',
                    "Locale [$rawTag] duplicates canonical locale [$tag].",
                );
            }
            $direction = (string) ($record['direction'] ?? '');
            if (! in_array($direction, ['ltr', 'rtl'], true)) {
                throw new PortableConfigurationException(
                    'LOCALE_DIRECTION_INVALID',
                    "Locale [$tag] must declare direction ltr or rtl.",
                );
            }
            $prefix = trim((string) ($record['public_prefix'] ?? $tag), '/');
            if ($prefix !== '' && preg_match('/^[A-Za-z0-9](?:[A-Za-z0-9._~-]*[A-Za-z0-9])?$/D', $prefix) !== 1) {
                throw new PortableConfigurationException(
                    'LOCALE_PUBLIC_PREFIX_INVALID',
                    "Locale [$tag] has an invalid public prefix [$prefix].",
                );
            }
            if (isset($prefixes[$prefix])) {
                throw new PortableConfigurationException(
                    'LOCALE_PUBLIC_PREFIX_DUPLICATE',
                    "Locales [$tag] and [{$prefixes[$prefix]}] use the same public prefix [$prefix].",
                );
            }
            $prefixes[$prefix] = $tag;

            $contentRoot = trim((string) ($record['content_root'] ?? ''), '/');
            if ($contentRoot === '') {
                throw new PortableConfigurationException(
                    'LOCALE_CONTENT_ROOT_INVALID',
                    "Locale [$tag] must declare a non-empty content root.",
                );
            }
            foreach ($contentRoots as $otherRoot => $otherTag) {
                if ($contentRoot === $otherRoot
                    || str_starts_with($contentRoot . '/', $otherRoot . '/')
                    || str_starts_with($otherRoot . '/', $contentRoot . '/')
                ) {
                    throw new PortableConfigurationException(
                        'LOCALE_CONTENT_ROOT_OVERLAP',
                        "Locale content roots [$contentRoot] and [$otherRoot] overlap for [$tag] and [$otherTag].",
                    );
                }
            }
            $contentRoots[$contentRoot] = $tag;

            $state = (string) ($record['state'] ?? LocaleDefinition::PUBLISHED);
            if (! in_array($state, LocaleDefinition::STATES, true)) {
                throw new PortableConfigurationException(
                    'LOCALE_STATE_INVALID',
                    "Locale [$tag] state must be planned, in_progress or published; [$state] given.",
                );
            }

            $configuredFallbacks = $record['fallbacks'] ?? null;
            if ($configuredFallbacks === null && $authoring !== null) {
                $configuredFallbacks = $tag === $authoring ? [] : array_values(array_filter(
                    array_unique(['en', $authoring]),
                    static fn (string $candidate): bool => $candidate !== $tag && in_array($candidate, $configuredTags, true),
                ));
            }
            $fallbacks = [];
            foreach (($configuredFallbacks ?? []) as $fallback) {
                if (! is_string($fallback)) {
                    throw new PortableConfigurationException(
                        'LOCALE_FALLBACK_INVALID',
                        "Locale [$tag] has a non-string fallback.",
                    );
                }
                $fallbacks[] = LocaleTag::from($fallback)->value();
            }
            if (count($fallbacks) !== count(array_unique($fallbacks))) {
                throw new PortableConfigurationException(
                    'LOCALE_FALLBACK_DUPLICATE',
                    "Locale [$tag] contains duplicate fallbacks.",
                );
            }

            $locales[$tag] = new LocaleDefinition(
                LocaleTag::from($tag),
                (string) ($record['label'] ?? $tag),
                $direction,
                $contentRoot,
                $prefix,
                $fallbacks,
                $state,
            );
        }

        $default = LocaleTag::from((string) ($site['default_locale'] ?? array_key_first($locales)))->value();
        if (! isset($locales[$default])) {
            throw new PortableConfigurationException(
                'DEFAULT_LOCALE_NOT_CONFIGURED',
                "Default locale [$default] is not present in the locale registry.",
            );
        }

        if ($locales[$default]->state !== LocaleDefinition::PUBLISHED) {
            throw new PortableConfigurationException(
                'DEFAULT_LOCALE_NOT_PUBLISHED',
                "Default locale [$default] must be published; its state is [{$locales[$default]->state}].",
            );
        }
        if ($authoring !== null && ! isset($locales[$authoring])) {
            throw new PortableConfigurationException(
                'AUTHORING_LOCALE_NOT_CONFIGURED',
                "Authoring locale [$authoring] is not present in the locale registry.",
            );
        }

        $registry = new self($locales, $default, $authoring);
        $registry->assertFallbackGraph();

        return $registry;
    }

    /**
     * docara.json as a build sees it: locales readers may not see yet
     * (planned; in_progress outside a preview) are left out, together with
     * explicit fallbacks to them. Every other setting stays as written.
     *
     * @param  array<string, mixed>  $site
     * @return array<string, mixed>
     */
    public static function visibleSite(array $site, bool $preview): array
    {
        $configured = $site['locales'] ?? null;
        if (! is_array($configured)) {
            return $site;
        }
        $hidden = [];
        foreach ($configured as $tag => $record) {
            if ($tag === 'missing_page_policy' || ! is_array($record)) {
                continue;
            }
            $state = $record['state'] ?? LocaleDefinition::PUBLISHED;
            if ($state === LocaleDefinition::PLANNED || (! $preview && $state === LocaleDefinition::IN_PROGRESS)) {
                $hidden[LocaleTag::from((string) $tag)->value()] = true;
                unset($configured[$tag]);
            }
        }
        if ($hidden === []) {
            return $site;
        }
        foreach ($configured as $tag => $record) {
            if ($tag === 'missing_page_policy' || ! is_array($record) || ! is_array($record['fallbacks'] ?? null)) {
                continue;
            }
            $configured[$tag]['fallbacks'] = array_values(array_filter(
                $record['fallbacks'],
                static fn (mixed $fallback): bool => ! is_string($fallback) || ! isset($hidden[LocaleTag::from($fallback)->value()]),
            ));
        }
        $site['locales'] = $configured;
        if (is_string($site['authoring_locale'] ?? null) && isset($hidden[LocaleTag::from($site['authoring_locale'])->value()])) {
            unset($site['authoring_locale']);
        }

        return $site;
    }

    /** The language pages are written in, when docara.json names one. */
    public function authoring(): ?LocaleDefinition
    {
        return $this->authoringLocale === null ? null : $this->locales[$this->authoringLocale];
    }

    /**
     * Locales left out of this build (see visibleSite), so the addresses of
     * their pages can send readers to the default locale.
     *
     * @return list<LocaleDefinition>
     */
    public function withheld(bool $preview): array
    {
        return array_values(array_filter(
            $this->locales,
            static fn (LocaleDefinition $locale): bool => $locale->state === LocaleDefinition::PLANNED
                || (! $preview && $locale->state === LocaleDefinition::IN_PROGRESS),
        ));
    }

    public function default(): LocaleDefinition
    {
        return $this->locales[$this->defaultLocale];
    }

    public function get(string $locale): LocaleDefinition
    {
        $canonical = LocaleTag::from($locale)->value();
        if (! isset($this->locales[$canonical])) {
            throw new PortableConfigurationException(
                'LOCALE_NOT_CONFIGURED',
                "Locale [$canonical] is not configured for this site.",
            );
        }

        return $this->locales[$canonical];
    }

    /** @return array<string, LocaleDefinition> */
    public function all(): array
    {
        return $this->locales;
    }

    public function forPage(string $page): LocaleDefinition
    {
        $page = trim(str_replace('\\', '/', $page), '/');
        foreach ($this->locales as $definition) {
            if (str_starts_with($page . '/', rtrim($definition->contentRoot, '/') . '/')) {
                return $definition;
            }
        }

        throw new PortableConfigurationException(
            'PAGE_OUTSIDE_LOCALE_CONTENT_ROOTS',
            "Portable page [$page] is outside every configured locale content root.",
        );
    }

    /** @return list<LocaleDefinition> */
    public function fallbackChain(string $locale): array
    {
        $chain = [];
        $seen = [];
        $visit = function (string $tag) use (&$visit, &$chain, &$seen): void {
            if (isset($seen[$tag])) {
                return;
            }
            $seen[$tag] = true;
            $definition = $this->get($tag);
            $chain[] = $definition;
            foreach ($definition->fallbacks as $fallback) {
                $visit($fallback);
            }
        };
        $visit(LocaleTag::from($locale)->value());

        return $chain;
    }

    private function assertFallbackGraph(): void
    {
        foreach ($this->locales as $tag => $definition) {
            foreach ($definition->fallbacks as $fallback) {
                if (! isset($this->locales[$fallback])) {
                    throw new PortableConfigurationException(
                        'LOCALE_FALLBACK_NOT_CONFIGURED',
                        "Locale [$tag] references unconfigured fallback [$fallback].",
                    );
                }
            }
        }

        $state = [];
        $visit = function (string $tag) use (&$visit, &$state): void {
            if (($state[$tag] ?? null) === 'visiting') {
                throw new PortableConfigurationException(
                    'LOCALE_FALLBACK_CYCLE',
                    "Locale fallback graph contains a cycle at [$tag].",
                );
            }
            if (($state[$tag] ?? null) === 'done') {
                return;
            }
            $state[$tag] = 'visiting';
            foreach ($this->locales[$tag]->fallbacks as $fallback) {
                $visit($fallback);
            }
            $state[$tag] = 'done';
        };

        foreach (array_keys($this->locales) as $tag) {
            $visit($tag);
        }
    }
}
