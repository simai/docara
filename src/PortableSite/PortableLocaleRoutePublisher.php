<?php

declare(strict_types=1);

namespace Simai\Docara\PortableSite;

use Simai\Docara\File\Filesystem;
use Simai\Docara\I18n\LocaleDefinition;
use Simai\Docara\I18n\LocaleMissingPagePolicy;
use Simai\Docara\I18n\LocaleRegistry;
use Simai\Docara\I18n\LocaleRoutingPolicy;
use Simai\Docara\I18n\LocaleUrlProjector;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Portable\SchemaRepository;

final readonly class PortableLocaleRoutePublisher
{
    public function __construct(private Filesystem $files) {}

    /**
     * @param  list<array<string, mixed>>  $pages
     * @param  array<string, string>  $copy
     * @param  list<LocaleDefinition>  $withheld  locales left out of this build
     * @param  list<string>  $reservedOutputs  outputs other publishers write
     * @param  (callable(string): array{0: array<string, string>, 1: string})|null  $copyFor
     * @return array{receipt:array<string,mixed>,pages:list<array{output:string,bytes:string}>}
     */
    public function plan(
        array $pages,
        LocaleRegistry $locales,
        LocaleUrlProjector $urls,
        string $documentationVersion,
        array $copy,
        ?string $origin = null,
        ?LocaleMissingPagePolicy $missingPagePolicy = null,
        array $withheld = [],
        array $reservedOutputs = [],
        ?callable $copyFor = null,
    ): array {
        $policy = $urls->policy;
        $default = $locales->default();
        $pageOutputs = [];
        foreach ($pages as $page) {
            if (is_string($page['output'] ?? null)) {
                $pageOutputs[(string) $page['output']] = true;
            }
        }

        $records = [];
        if ($policy->root === LocaleRoutingPolicy::ROOT_REDIRECT) {
            $records[] = [
                'kind' => 'root',
                'from' => '',
                'to' => $default->publicPrefix,
                'url' => $urls->rootUrl(),
                'target_url' => $urls->defaultLocaleUrl(),
                'output' => 'index.html',
            ];
        }

        if ($policy->legacyUnprefixedRedirects) {
            $prefix = trim($default->publicPrefix, '/') . '/';
            foreach ($pages as $page) {
                if (($page['locale'] ?? null) !== $default->tag->value()) {
                    continue;
                }
                $output = (string) ($page['output'] ?? '');
                if (! str_starts_with($output, $prefix) || ! str_ends_with($output, '/index.html')) {
                    continue;
                }
                $legacyOutput = substr($output, strlen($prefix));
                if ($legacyOutput === 'index.html') {
                    continue;
                }
                if (isset($pageOutputs[$legacyOutput])) {
                    throw new PortableConfigurationException(
                        'LEGACY_LOCALE_REDIRECT_COLLISION',
                        "Legacy locale redirect output [$legacyOutput] collides with a generated page.",
                    );
                }
                $from = substr($legacyOutput, 0, -strlen('/index.html'));
                $to = substr($output, 0, -strlen('/index.html'));
                $records[] = [
                    'kind' => 'legacy_unprefixed',
                    'from' => $from,
                    'to' => $to,
                    'url' => $urls->deploymentBase() . $from . '/',
                    'target_url' => (string) $page['url'],
                    'output' => $legacyOutput,
                ];
            }
        }

        $recordLocales = [];
        foreach ([
            ...$this->missingTranslationRecords($pages, $locales, $urls, $missingPagePolicy, $pageOutputs, $reservedOutputs),
            ...$this->withheldLocaleRecords($pages, $locales, $urls, $withheld, $pageOutputs, $reservedOutputs),
        ] as [$record, $recordLocale]) {
            $records[] = $record;
            $recordLocales[$record['output']] = $recordLocale;
        }

        usort($records, static fn (array $left, array $right): int => [$left['output'], $left['to']] <=> [$right['output'], $right['to']]);
        $seen = [];
        foreach ($records as $record) {
            if (isset($seen[$record['output']])) {
                throw new PortableConfigurationException(
                    'LOCALE_REDIRECT_OUTPUT_DUPLICATE',
                    "Locale redirect output [{$record['output']}] is duplicated.",
                );
            }
            $seen[$record['output']] = true;
        }

        $receipt = [
            'schema' => 'docara.locale_route_receipt.v1',
            'version' => 1,
            'routing' => $policy->toArray(),
            'content_sha256' => hash('sha256', CanonicalJson::encode($records)),
            'redirects' => $records,
        ];
        (new SchemaRepository)->assertValid($receipt, 'locale-route-receipt.schema.json');

        return [
            'receipt' => $receipt,
            'pages' => array_map(
                static function (array $record) use ($recordLocales, $copyFor, $default, $documentationVersion, $copy, $origin): array {
                    // A redirect out of a locale speaks that locale's language.
                    $locale = $recordLocales[$record['output']] ?? null;
                    [$pageCopy, $direction] = $locale !== null && $copyFor !== null
                        ? $copyFor($locale)
                        : [$copy, $default->direction];

                    return [
                        'output' => $record['output'],
                        'bytes' => PortableRedirectPublisher::renderPage(
                            $record,
                            $locale ?? $default->tag->value(),
                            $documentationVersion,
                            $pageCopy,
                            $direction,
                            $origin,
                        ),
                    ];
                },
                $records,
            ),
        ];
    }

    /**
     * locales.missing_page_policy redirect: a published locale without a page
     * sends readers to the same page in its fallback chain, so no locale
     * shows another language's text under its own address. Not a page, so
     * never in the sitemap or hreflang.
     *
     * @param  list<array<string, mixed>>  $pages
     * @param  array<string, true>  $pageOutputs
     * @param  list<string>  $reservedOutputs
     * @return list<array{0: array<string, string>, 1: string}>
     */
    private function missingTranslationRecords(
        array $pages,
        LocaleRegistry $locales,
        LocaleUrlProjector $urls,
        ?LocaleMissingPagePolicy $policy,
        array $pageOutputs,
        array $reservedOutputs,
    ): array {
        if ($policy?->value !== LocaleMissingPagePolicy::REDIRECT) {
            return [];
        }
        $records = [];
        foreach ($this->missingTranslations($pages, $locales, $urls, [...array_keys($pageOutputs), ...$reservedOutputs]) as $missing) {
            $target = $missing['source'];
            $records[] = [[
                'kind' => 'missing_translation',
                'from' => substr($missing['output'], 0, -strlen('/index.html')),
                'to' => (string) $target['locale'],
                'url' => $missing['url'],
                'target_url' => (string) $target['url'],
                'output' => $missing['output'],
            ], $missing['locale']];
        }

        return $records;
    }

    /**
     * A locale not published yet: each address of the default locale's pages
     * under its prefix sends readers to the default locale.
     *
     * @param  list<array<string, mixed>>  $pages
     * @param  list<LocaleDefinition>  $withheld
     * @param  array<string, true>  $pageOutputs
     * @param  list<string>  $reservedOutputs
     * @return list<array{0: array<string, string>, 1: string}>
     */
    private function withheldLocaleRecords(
        array $pages,
        LocaleRegistry $locales,
        LocaleUrlProjector $urls,
        array $withheld,
        array $pageOutputs,
        array $reservedOutputs,
    ): array {
        $default = $locales->default();
        $reserved = array_fill_keys($reservedOutputs, true);
        $records = [];
        foreach ($withheld as $locale) {
            $prefix = trim($locale->publicPrefix, '/');
            if ($prefix === '') {
                continue;
            }
            foreach ($this->translatablePages($pages) as $page) {
                if ($page['locale'] !== $default->tag->value()) {
                    continue;
                }
                $output = $prefix . '/' . $this->relativeOutput($locales, $default->tag->value(), (string) $page['output']);
                if (isset($pageOutputs[$output]) || isset($reserved[$output])) {
                    continue;
                }
                $records[] = [[
                    'kind' => 'unpublished_locale',
                    'from' => substr($output, 0, -strlen('/index.html')),
                    'to' => $default->tag->value(),
                    'url' => $urls->deploymentBase() . substr($output, 0, -strlen('index.html')),
                    'target_url' => (string) $page['url'],
                    'output' => $output,
                ], $default->tag->value()];
            }
        }

        return $records;
    }

    /**
     * @param  list<array<string, mixed>>  $pages
     * @return list<array<string, mixed>>
     */
    /**
     * Every address a published locale lacks: for each page of the build,
     * each locale without it and the first page of its fallback chain that
     * has it. Used by locales.missing_page_policy redirect and source.
     *
     * @param  list<array<string, mixed>>  $pages
     * @param  list<string>  $takenOutputs  outputs already written by a page or another publisher
     * @param  bool  $authoredOnly  only pages written in their own language may stand in
     * @return list<array{locale:string,source:array<string,mixed>,output:string,relative_output:string,url:string}>
     */
    public function missingTranslations(
        array $pages,
        LocaleRegistry $locales,
        LocaleUrlProjector $urls,
        array $takenOutputs = [],
        bool $authoredOnly = false,
    ): array {
        $byKey = [];
        foreach ($this->translatablePages($pages) as $page) {
            if ($authoredOnly && ($page['translation_fallback'] ?? null) !== null) {
                continue;
            }
            $byKey[(string) $page['translation_key']][(string) $page['locale']] = $page;
        }
        ksort($byKey, SORT_STRING);
        $taken = array_fill_keys($takenOutputs, true);
        $missing = [];
        foreach ($byKey as $owners) {
            foreach ($locales->all() as $tag => $locale) {
                if (isset($owners[$tag])) {
                    continue;
                }
                $target = null;
                foreach ($locales->fallbackChain($tag) as $fallback) {
                    if (isset($owners[$fallback->tag->value()])) {
                        $target = $owners[$fallback->tag->value()];
                        break;
                    }
                }
                if ($target === null) {
                    continue;
                }
                $relative = $this->relativeOutput($locales, (string) $target['locale'], (string) $target['output']);
                $output = $urls->output($tag, $relative);
                if (isset($taken[$output])) {
                    continue;
                }
                $missing[] = [
                    'locale' => $tag,
                    'source' => $target,
                    'output' => $output,
                    'relative_output' => $relative,
                    'url' => $urls->deploymentBase() . substr($output, 0, -strlen('index.html')),
                ];
            }
        }

        return $missing;
    }

    private function translatablePages(array $pages): array
    {
        return array_values(array_filter(
            $pages,
            static fn (array $page): bool => ($page['not_found'] ?? false) !== true
                && is_string($page['translation_key'] ?? null)
                && is_string($page['locale'] ?? null)
                && is_string($page['output'] ?? null)
                && str_ends_with((string) $page['output'], 'index.html'),
        ));
    }

    private function relativeOutput(LocaleRegistry $locales, string $locale, string $output): string
    {
        $prefix = trim($locales->get($locale)->publicPrefix, '/');

        return $prefix === '' ? $output : (string) substr($output, strlen($prefix) + 1);
    }

    /** @param array{receipt:array<string,mixed>,pages:list<array{output:string,bytes:string}>} $plan */
    public function publish(array $plan, string $destination): void
    {
        foreach ($plan['pages'] as $page) {
            $target = rtrim($destination, '/\\') . '/' . $page['output'];
            $this->files->ensureDirectoryExists(dirname($target));
            if ($this->files->put($target, $page['bytes']) === false) {
                throw new PortableConfigurationException(
                    'LOCALE_REDIRECT_PUBLICATION_FAILED',
                    "Locale redirect output [{$page['output']}] could not be published.",
                );
            }
        }
        $receiptPath = rtrim($destination, '/\\') . '/.docara/locale-routes.json';
        $this->files->ensureDirectoryExists(dirname($receiptPath));
        $bytes = CanonicalJson::encodePretty($plan['receipt']);
        if ($this->files->put($receiptPath, $bytes) === false) {
            throw new PortableConfigurationException(
                'LOCALE_REDIRECT_RECEIPT_PUBLICATION_FAILED',
                'The locale route receipt could not be published.',
            );
        }
    }
}
