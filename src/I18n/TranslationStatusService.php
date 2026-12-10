<?php

declare(strict_types=1);

namespace Simai\Docara\I18n;

use JsonException;
use Simai\Docara\Content\FrontMatterParser;
use Simai\Docara\Content\PageSourceLocator;
use Simai\Docara\Markdown\GeneratedRegions;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\FilesystemPath;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Portable\SchemaRepository;

final class TranslationStatusService
{
    /** @return array<string,mixed> */
    public function report(string $root, ?string $locale = null, ?string $status = null, ?string $kind = null): array
    {
        if ($kind !== null && ! in_array($kind, ['page', 'lang'], true)) {
            throw new PortableConfigurationException('TRANSLATION_KIND_INVALID', 'Translation kind must be page or lang.');
        }
        [$root, $site, $tracking] = $this->configuration($root);
        if (($tracking['enabled'] ?? false) !== true) {
            return $this->finalize([
                'schema' => 'docara.translation_status.v1',
                'enabled' => false,
                'source_locale' => null,
                'mode' => 'report',
                'items' => [],
                'locales' => [],
            ]);
        }
        $sourceLocale = (string) $tracking['source_locale'];
        $registry = LocaleRegistry::fromSite($this->withoutEmptyPlannedLocales($root, $site));
        $registry->get($sourceLocale);
        if ($locale !== null) {
            $registry->get($locale);
            if ($locale === $sourceLocale) {
                throw new PortableConfigurationException('TRANSLATION_TARGET_LOCALE_INVALID', 'Target locale must differ from source_locale.');
            }
        }
        $lock = $this->lock($root, (string) $tracking['lock_file'], $sourceLocale);
        $accepted = [];
        foreach ($lock['entries'] as $entry) {
            $accepted[$entry['kind'] . "\0" . $entry['key'] . "\0" . $entry['locale']] = $entry;
        }
        $excluded = [];
        foreach ($lock['exclusions'] as $entry) {
            $excluded[$entry['kind'] . "\0" . $entry['key'] . "\0" . $entry['locale']] = $entry;
        }

        $prefixes = [];
        $tags = [];
        foreach ($registry->all() as $definition) {
            $tags[] = preg_quote($definition->tag->value(), '#');
            if ($definition->publicPrefix !== '') {
                $prefixes[] = preg_quote(trim($definition->publicPrefix, '/'), '#');
            }
        }
        // Only a registered language suffix is case-insensitive. File names,
        // extensions and configured route prefixes retain their exact spelling.
        $localeSuffixPattern = '#\.(?i:' . implode('|', $tags) . ')(?=\.[A-Za-z0-9]+$)#';
        $pages = [];
        $parser = new FrontMatterParser;
        $locator = new PageSourceLocator($root, $registry);
        foreach ($registry->all() as $localeCode => $definition) {
            foreach ($locator->forLocale($localeCode) as $source) {
                $contents = $this->regularUtf8File($root, $source->path, 'TRANSLATION_PAGE_SOURCE_INVALID');
                $document = $parser->parse($contents, $source->path);
                if (($document->metadata['draft'] ?? false) === true) {
                    continue;
                }
                $relative = substr($source->path, strlen(rtrim($definition->contentRoot, '/') . '/'));
                $key = (string) ($document->metadata['translation_key'] ?? $relative);
                $pages[$localeCode][$key][] = $this->sourceRecord($source->path, $contents, $prefixes, $localeSuffixPattern);
            }
        }

        $items = [];
        foreach ($registry->all() as $targetLocale => $definition) {
            if ($targetLocale === $sourceLocale || ($locale !== null && $targetLocale !== $locale)) {
                continue;
            }
            $keys = array_values(array_unique([
                ...array_keys($pages[$sourceLocale] ?? []),
                ...array_keys($pages[$targetLocale] ?? []),
            ]));
            sort($keys, SORT_STRING);
            foreach ($keys as $key) {
                $sourceRecords = $pages[$sourceLocale][$key] ?? [];
                $targetRecords = $pages[$targetLocale][$key] ?? [];
                if (count($sourceRecords) > 1 || count($targetRecords) > 1) {
                    $items[] = $this->item('page', $key, $targetLocale, 'duplicate_key', $sourceRecords[0] ?? null, $targetRecords[0] ?? null);

                    continue;
                }
                if ($sourceRecords === []) {
                    $items[] = $this->item('page', $key, $targetLocale, 'orphan', null, $targetRecords[0] ?? null);

                    continue;
                }
                $identity = 'page' . "\0" . $key . "\0" . $targetLocale;
                if (isset($excluded[$identity])) {
                    $items[] = $this->item('page', $key, $targetLocale, 'excluded', $sourceRecords[0], $targetRecords[0] ?? null, null, $excluded[$identity]['reason']);

                    continue;
                }
                if ($targetRecords === []) {
                    $items[] = $this->item(
                        'page',
                        $key,
                        $targetLocale,
                        'missing',
                        $sourceRecords[0],
                        null,
                        fallbackLocale: $this->pageFallbackLocale($definition->fallbacks, $pages, $key),
                    );

                    continue;
                }
                $items[] = $this->acceptedItem('page', $key, $targetLocale, $sourceRecords[0], $targetRecords[0], $accepted[$identity] ?? null);
            }
        }
        array_push($items, ...$this->languageItems($root, $registry, $sourceLocale, $locale, $accepted, $excluded));
        if ($status !== null) {
            $allowed = ['current', 'stale', 'missing', 'unverified', 'orphan', 'duplicate_key', 'structure_mismatch', 'excluded'];
            if (! in_array($status, $allowed, true)) {
                throw new PortableConfigurationException('TRANSLATION_STATUS_FILTER_INVALID', "Unknown translation status [$status].");
            }
            $items = array_values(array_filter($items, static fn (array $item): bool => $item['status'] === $status));
        }
        if ($kind !== null) {
            $items = array_values(array_filter($items, static fn (array $item): bool => $item['kind'] === $kind));
        }
        usort($items, static fn (array $left, array $right): int => [$left['locale'], $left['kind'], $left['key']] <=> [$right['locale'], $right['kind'], $right['key']]);

        return $this->finalize([
            'schema' => 'docara.translation_status.v1',
            'enabled' => true,
            'source_locale' => $sourceLocale,
            'mode' => (string) $tracking['mode'],
            'items' => $items,
            'locales' => $this->localeSummary($registry, $sourceLocale, $items),
        ]);
    }

    /**
     * A planned locale may have no content folder yet; it simply is not
     * reported until it has one.
     *
     * @param  array<string, mixed>  $site
     * @return array<string, mixed>
     */
    private function withoutEmptyPlannedLocales(string $root, array $site): array
    {
        if (! is_array($site['locales'] ?? null)) {
            return $site;
        }
        foreach ($site['locales'] as $tag => $record) {
            if (is_array($record)
                && ($record['state'] ?? null) === LocaleDefinition::PLANNED
                && ! is_dir($root . '/' . trim((string) ($record['content_root'] ?? ''), '/'))
            ) {
                unset($site['locales'][$tag]);
            }
        }

        return $site;
    }

    /**
     * One line per locale, as the SIMAI localization standard reports it:
     * share translated, outdated, missing and extra entries, and the checks
     * that stop a release (duplicate keys, a page without its source, an
     * interface string missing in English).
     *
     * @param  list<array<string, mixed>>  $items
     * @return array<string, array<string, mixed>>
     */
    private function localeSummary(LocaleRegistry $registry, string $sourceLocale, array $items): array
    {
        $summary = [];
        foreach ($registry->all() as $tag => $definition) {
            $summary[$tag] = [
                'state' => $definition->state,
                'role' => $tag === $sourceLocale ? 'source' : 'translation',
                'total' => 0,
                'translated' => 0,
                'percent' => 100,
                'outdated' => 0,
                'missing' => 0,
                'extra' => 0,
                'blocking' => 0,
            ];
        }
        foreach ($items as $item) {
            $tag = (string) $item['locale'];
            if (! isset($summary[$tag])) {
                continue;
            }
            $status = (string) $item['status'];
            if ($status !== 'orphan' && $status !== 'excluded') {
                $summary[$tag]['total']++;
            }
            if (in_array($status, ['current', 'stale', 'unverified', 'structure_mismatch'], true)) {
                $summary[$tag]['translated']++;
            }
            if (in_array($status, ['stale', 'structure_mismatch'], true)) {
                $summary[$tag]['outdated']++;
            }
            if ($status === 'missing') {
                $summary[$tag]['missing']++;
            }
            if ($status === 'orphan') {
                $summary[$tag]['extra']++;
            }
            if ($status === 'duplicate_key'
                || ($status === 'orphan' && $item['kind'] === 'page')
                || ($status === 'missing' && $item['kind'] === 'lang' && $tag === 'en')
            ) {
                $summary[$tag]['blocking']++;
            }
        }
        foreach ($summary as $tag => $line) {
            if ($line['total'] > 0) {
                $summary[$tag]['percent'] = intdiv($line['translated'] * 100, $line['total']);
            }
        }

        return $summary;
    }

    /** @return array<string,mixed> */
    public function planAccept(
        string $root,
        string $locale,
        string $key,
        string $review,
        ?string $excludeReason = null,
        string $kind = 'page',
    ): array {
        [$root, $site, $tracking] = $this->configuration($root);
        if (($tracking['enabled'] ?? false) !== true) {
            throw new PortableConfigurationException('TRANSLATION_TRACKING_DISABLED', 'Enable translation_tracking before accepting translation state.');
        }
        if (! in_array($review, ['ai_verified', 'human_reviewed'], true)) {
            throw new PortableConfigurationException('TRANSLATION_REVIEW_INVALID', 'Review must be ai_verified or human_reviewed.');
        }
        if (! in_array($kind, ['page', 'lang'], true)) {
            throw new PortableConfigurationException('TRANSLATION_KIND_INVALID', 'Translation kind must be page or lang.');
        }
        $sourceLocale = (string) $tracking['source_locale'];
        if ($locale === $sourceLocale) {
            throw new PortableConfigurationException('TRANSLATION_TARGET_LOCALE_INVALID', 'Target locale must differ from source_locale.');
        }
        $report = $this->report($root, $locale);
        $matches = array_values(array_filter(
            $report['items'],
            static fn (array $item): bool => $item['kind'] === $kind && $item['key'] === $key && $item['locale'] === $locale,
        ));
        if (count($matches) !== 1) {
            throw new PortableConfigurationException('TRANSLATION_ACCEPT_TARGET_INVALID', "Translation [$kind:$key:$locale] is missing or ambiguous.");
        }
        $item = $matches[0];
        if (in_array($item['status'], ['orphan', 'duplicate_key'], true)
            || ($excludeReason === null && $item['status'] === 'structure_mismatch')
        ) {
            throw new PortableConfigurationException('TRANSLATION_ACCEPT_TARGET_INVALID', "Translation [$kind:$key:$locale] cannot be accepted while status is [{$item['status']}].");
        }
        if ($excludeReason !== null && trim($excludeReason) === '') {
            throw new PortableConfigurationException('TRANSLATION_EXCLUSION_REASON_REQUIRED', 'An exclusion requires a visible reason.');
        }
        if ($excludeReason === null && ($item['source_path'] === null || $item['target_path'] === null)) {
            throw new PortableConfigurationException('TRANSLATION_ACCEPT_TARGET_INVALID', 'A normal acceptance requires both source and target content.');
        }
        $lockPath = (string) $tracking['lock_file'];
        $lock = $this->lock($root, $lockPath, $sourceLocale);
        $identity = static fn (array $entry): string => $entry['kind'] . "\0" . $entry['key'] . "\0" . $entry['locale'];
        $wanted = $kind . "\0" . $key . "\0" . $locale;
        $lock['entries'] = array_values(array_filter($lock['entries'], static fn (array $entry): bool => $identity($entry) !== $wanted));
        $lock['exclusions'] = array_values(array_filter($lock['exclusions'], static fn (array $entry): bool => $identity($entry) !== $wanted));
        if ($excludeReason !== null) {
            $lock['exclusions'][] = ['kind' => $kind, 'key' => $key, 'locale' => $locale, 'reason' => trim($excludeReason)];
        } else {
            $lock['entries'][] = [
                'kind' => $kind,
                'key' => $key,
                'locale' => $locale,
                'source_path' => $item['source_path'],
                'target_path' => $item['target_path'],
                'source_sha256' => $item['source_sha256'],
                'target_sha256' => $item['target_sha256'],
                'source_structure_sha256' => $item['source_structure_sha256'],
                'target_structure_sha256' => $item['target_structure_sha256'],
                'review' => $review,
                'translated_at' => $this->translatedAt($item),
            ];
        }
        usort($lock['entries'], static fn (array $left, array $right): int => [$left['locale'], $left['kind'], $left['key']] <=> [$right['locale'], $right['kind'], $right['key']]);
        usort($lock['exclusions'], static fn (array $left, array $right): int => [$left['locale'], $left['kind'], $left['key']] <=> [$right['locale'], $right['kind'], $right['key']]);
        (new SchemaRepository)->assertValid($lock, 'translation-lock.schema.json');
        $inputHashes = $this->inputHashes($root, $lockPath, $item);

        return $this->writePlan($root, [
            'schema' => 'docara.translation_accept_plan.v1',
            'lock_file' => $lockPath,
            'input_hashes' => $inputHashes,
            'lock' => $lock,
        ]);
    }

    /**
     * One hash-bound plan that accepts a reviewed set of translations: every
     * `unverified` or `stale` item of one target locale and kind that matches
     * the given keys, key prefix (a section such as `guide/`) and status
     * filter. Items in other statuses are listed under `skipped` and keep
     * their state. Apply the plan with apply(), exactly like a single-key plan.
     *
     * @param  list<string>  $keys
     * @return array<string,mixed>
     */
    public function planAcceptSet(
        string $root,
        string $locale,
        string $review,
        array $keys = [],
        ?string $prefix = null,
        ?string $status = null,
        string $kind = 'page',
    ): array {
        [$root, , $tracking] = $this->configuration($root);
        if (($tracking['enabled'] ?? false) !== true) {
            throw new PortableConfigurationException('TRANSLATION_TRACKING_DISABLED', 'Enable translation_tracking before accepting translation state.');
        }
        if (! in_array($review, ['ai_verified', 'human_reviewed'], true)) {
            throw new PortableConfigurationException('TRANSLATION_REVIEW_INVALID', 'Review must be ai_verified or human_reviewed.');
        }
        if (! in_array($kind, ['page', 'lang'], true)) {
            throw new PortableConfigurationException('TRANSLATION_KIND_INVALID', 'Translation kind must be page or lang.');
        }
        if ($keys === [] && ($prefix === null || $prefix === '') && $status === null) {
            throw new PortableConfigurationException(
                'TRANSLATION_ACCEPT_SELECTION_REQUIRED',
                'Name the reviewed set: one or more keys, a key prefix or a status filter.',
            );
        }
        $sourceLocale = (string) $tracking['source_locale'];
        if ($locale === $sourceLocale) {
            throw new PortableConfigurationException('TRANSLATION_TARGET_LOCALE_INVALID', 'Target locale must differ from source_locale.');
        }
        $keys = array_values(array_unique($keys));
        sort($keys, SORT_STRING);
        $report = $this->report($root, $locale, $status);
        $selected = array_values(array_filter(
            $report['items'],
            static fn (array $item): bool => $item['kind'] === $kind
                && ($keys === [] || in_array($item['key'], $keys, true))
                && ($prefix === null || $prefix === '' || str_starts_with($item['key'], $prefix)),
        ));
        $unknown = array_values(array_diff($keys, array_column($selected, 'key')));
        if ($unknown !== [] && $status === null) {
            throw new PortableConfigurationException('TRANSLATION_ACCEPT_TARGET_INVALID', 'Unknown translation key(s): ' . implode(', ', $unknown) . '.');
        }
        $accepted = [];
        $skipped = [];
        foreach ($selected as $item) {
            if (in_array($item['status'], ['unverified', 'stale'], true)
                && $item['source_path'] !== null
                && $item['target_path'] !== null
            ) {
                $accepted[] = $item;
            } else {
                $skipped[] = ['key' => $item['key'], 'status' => $item['status']];
            }
        }
        if ($accepted === []) {
            throw new PortableConfigurationException(
                'TRANSLATION_ACCEPT_SELECTION_EMPTY',
                'The selection holds no unverified or stale translation to accept.',
            );
        }
        $lockPath = (string) $tracking['lock_file'];
        $lock = $this->lock($root, $lockPath, $sourceLocale);
        $identity = static fn (array $entry): string => $entry['kind'] . "\0" . $entry['key'] . "\0" . $entry['locale'];
        $replaced = [];
        foreach ($accepted as $item) {
            $replaced[$identity($item)] = true;
        }
        $lock['entries'] = array_values(array_filter($lock['entries'], static fn (array $entry): bool => ! isset($replaced[$identity($entry)])));
        foreach ($accepted as $item) {
            $lock['entries'][] = [
                'kind' => $kind,
                'key' => $item['key'],
                'locale' => $locale,
                'source_path' => $item['source_path'],
                'target_path' => $item['target_path'],
                'source_sha256' => $item['source_sha256'],
                'target_sha256' => $item['target_sha256'],
                'source_structure_sha256' => $item['source_structure_sha256'],
                'target_structure_sha256' => $item['target_structure_sha256'],
                'review' => $review,
                'translated_at' => $this->translatedAt($item),
            ];
        }
        usort($lock['entries'], static fn (array $left, array $right): int => [$left['locale'], $left['kind'], $left['key']] <=> [$right['locale'], $right['kind'], $right['key']]);
        (new SchemaRepository)->assertValid($lock, 'translation-lock.schema.json');
        $inputHashes = [];
        foreach ($accepted as $item) {
            $inputHashes += $this->inputHashes($root, $lockPath, $item);
        }
        ksort($inputHashes, SORT_STRING);

        return $this->writePlan($root, [
            'schema' => 'docara.translation_accept_plan.v1',
            'lock_file' => $lockPath,
            'input_hashes' => $inputHashes,
            'lock' => $lock,
            'selection' => [
                'locale' => $locale,
                'kind' => $kind,
                'keys' => $keys,
                'prefix' => $prefix === '' ? null : $prefix,
                'status' => $status,
                'review' => $review,
            ],
            'accepted' => array_map(static fn (array $item): array => [
                'key' => $item['key'],
                'status' => $item['status'],
                'target_sha256' => $item['target_sha256'],
            ], $accepted),
            'skipped' => $skipped,
        ]);
    }

    /** @param array<string,mixed> $core @return array<string,mixed> */
    private function writePlan(string $root, array $core): array
    {
        $planId = hash('sha256', CanonicalJson::encode($core));
        $plan = ['plan_id' => $planId] + $core;
        $planDirectory = $root . '/.docara/translation-plans';
        if (is_link($root . '/.docara') || is_link($planDirectory)) {
            throw new PortableConfigurationException('TRANSLATION_PLAN_PATH_UNSAFE', 'Translation plan directory cannot be a symlink.');
        }
        if (! is_dir($planDirectory) && ! mkdir($planDirectory, 0755, true) && ! is_dir($planDirectory)) {
            throw new PortableConfigurationException('TRANSLATION_PLAN_WRITE_FAILED', 'Translation plan directory could not be created.');
        }
        $this->writeAtomic($planDirectory . '/' . $planId . '.json', CanonicalJson::encodePretty($plan), false);

        return $plan;
    }

    /** @return array<string,mixed> */
    public function apply(string $root, string $planId): array
    {
        [$root] = $this->configuration($root);
        if (preg_match('/\A[a-f0-9]{64}\z/D', $planId) !== 1) {
            throw new PortableConfigurationException('TRANSLATION_PLAN_ID_INVALID', 'Apply requires the exact SHA-256 plan id returned by dry-run.');
        }
        $planPath = $root . '/.docara/translation-plans/' . $planId . '.json';
        $plan = json_decode($this->regularUtf8File($root, substr($planPath, strlen($root) + 1), 'TRANSLATION_PLAN_INVALID'), true, 512, JSON_THROW_ON_ERROR);
        if (! is_array($plan) || ($plan['plan_id'] ?? null) !== $planId) {
            throw new PortableConfigurationException('TRANSLATION_PLAN_INVALID', 'Translation plan is invalid.');
        }
        $core = $plan;
        unset($core['plan_id']);
        if (! hash_equals($planId, hash('sha256', CanonicalJson::encode($core)))) {
            throw new PortableConfigurationException('TRANSLATION_PLAN_HASH_MISMATCH', 'Translation plan contents do not match its plan id.');
        }
        foreach ($plan['input_hashes'] as $path => $expected) {
            $actualPath = $root . '/' . $path;
            $actual = is_file($actualPath) && ! is_link($actualPath) ? (hash_file('sha256', $actualPath) ?: 'absent') : 'absent';
            if (! hash_equals((string) $expected, $actual)) {
                throw new PortableConfigurationException('TRANSLATION_PLAN_STALE', "Input [$path] changed after dry-run.");
            }
        }
        (new SchemaRepository)->assertValid($plan['lock'], 'translation-lock.schema.json');
        $lockPath = $this->safeLockPath($root, (string) $plan['lock_file']);
        $this->writeAtomic($lockPath, CanonicalJson::encodePretty($plan['lock']), true);

        return ['schema' => 'docara.translation_accept_result.v1', 'status' => 'applied', 'plan_id' => $planId, 'lock_file' => $plan['lock_file']];
    }

    /** @return array{0:string,1:array<string,mixed>,2:array<string,mixed>} */
    private function configuration(string $root): array
    {
        $real = realpath($root);
        if ($real === false || ! is_dir($real) || is_link($root)) {
            throw new PortableConfigurationException('TRANSLATION_PROJECT_ROOT_INVALID', 'Project root must be a real directory and not a symlink.');
        }
        $root = FilesystemPath::normalize($real);
        try {
            $site = json_decode($this->regularUtf8File($root, 'docara.json', 'TRANSLATION_CONFIG_INVALID'), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new PortableConfigurationException('TRANSLATION_CONFIG_INVALID', 'docara.json is not valid JSON.', $exception);
        }
        (new SchemaRepository)->assertValid($site, 'site.schema.json');
        $tracking = is_array($site['translation_tracking'] ?? null)
            ? $site['translation_tracking']
            : ['enabled' => false, 'source_locale' => (string) ($site['authoring_locale'] ?? $site['default_locale'] ?? ''), 'mode' => 'report', 'lock_file' => 'translations.lock.json'];
        // Translations are made from the authoring language: both settings
        // name the same locale when both are written.
        if (is_string($site['authoring_locale'] ?? null)
            && ($tracking['enabled'] ?? false) === true
            && LocaleTag::from($site['authoring_locale'])->value() !== LocaleTag::from((string) $tracking['source_locale'])->value()
        ) {
            throw new PortableConfigurationException(
                'TRANSLATION_SOURCE_LOCALE_CONFLICT',
                "translation_tracking.source_locale [{$tracking['source_locale']}] differs from authoring_locale [{$site['authoring_locale']}].",
            );
        }

        return [$root, $site, $tracking];
    }

    /** @return array<string,mixed> */
    private function lock(string $root, string $relative, string $sourceLocale): array
    {
        $path = $this->safeLockPath($root, $relative);
        if (! file_exists($path) && ! is_link($path)) {
            return ['schema' => 'docara.translation_lock.v1', 'source_locale' => $sourceLocale, 'entries' => [], 'exclusions' => []];
        }
        try {
            $lock = json_decode($this->regularUtf8File($root, $relative, 'TRANSLATION_LOCK_INVALID'), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new PortableConfigurationException('TRANSLATION_LOCK_INVALID', 'Translation lock is not valid JSON.', $exception);
        }
        (new SchemaRepository)->assertValid($lock, 'translation-lock.schema.json');
        if (($lock['source_locale'] ?? null) !== $sourceLocale) {
            throw new PortableConfigurationException('TRANSLATION_LOCK_SOURCE_LOCALE_MISMATCH', 'Translation lock source locale differs from docara.json.');
        }

        return $lock;
    }

    /** @return array<string,mixed> */
    /** @param list<string> $prefixes */
    private function sourceRecord(string $path, string $contents, array $prefixes, string $localeSuffixPattern): array
    {
        $normalized = $this->withoutGeneratedRegions($this->normalizeForHash($contents), $path);

        return [
            'path' => $path,
            'sha256' => hash('sha256', $normalized),
            'structure_sha256' => hash('sha256', CanonicalJson::encode($this->structure($normalized, $prefixes, $localeSuffixPattern))),
        ];
    }

    /**
     * A generated region is rebuilt per locale by the project's own tooling,
     * so it counts neither for freshness nor for structure.
     */
    private function withoutGeneratedRegions(string $markdown, string $path): string
    {
        return (new GeneratedRegions)->strip($markdown, $path, 'TRANSLATION_GENERATED_REGION_INVALID');
    }

    /** @param array<string,mixed>|null $accepted */
    private function acceptedItem(string $kind, string $key, string $locale, array $source, array $target, ?array $accepted): array
    {
        if (! hash_equals($source['structure_sha256'], $target['structure_sha256'])) {
            return $this->item($kind, $key, $locale, 'structure_mismatch', $source, $target, $accepted['review'] ?? null, translatedAt: $accepted['translated_at'] ?? null);
        }
        if ($accepted === null || ! hash_equals((string) $accepted['target_sha256'], $target['sha256'])) {
            return $this->item($kind, $key, $locale, 'unverified', $source, $target, $accepted['review'] ?? null, translatedAt: $accepted['translated_at'] ?? null);
        }
        if (! hash_equals((string) $accepted['source_sha256'], $source['sha256'])) {
            return $this->item($kind, $key, $locale, 'stale', $source, $target, $accepted['review'], translatedAt: $accepted['translated_at'] ?? null);
        }

        return $this->item($kind, $key, $locale, 'current', $source, $target, $accepted['review'], translatedAt: $accepted['translated_at'] ?? null);
    }

    /**
     * The day the translated text took its current form: kept while the
     * accepted text is unchanged, today (UTC) for new text.
     *
     * @param  array<string, mixed>  $item
     */
    private function translatedAt(array $item): string
    {
        if (is_string($item['translated_at'] ?? null)
            && in_array($item['status'] ?? null, ['current', 'stale'], true)
        ) {
            return $item['translated_at'];
        }

        return gmdate('Y-m-d');
    }

    private function item(
        string $kind,
        string $key,
        string $locale,
        string $status,
        ?array $source,
        ?array $target,
        ?string $review = null,
        ?string $reason = null,
        ?string $fallbackLocale = null,
        ?string $translatedAt = null,
    ): array {
        return [
            'kind' => $kind,
            'key' => $key,
            'locale' => $locale,
            'status' => $status,
            'source_path' => $source['path'] ?? null,
            'target_path' => $target['path'] ?? null,
            'source_sha256' => $source['sha256'] ?? null,
            'target_sha256' => $target['sha256'] ?? null,
            'source_structure_sha256' => $source['structure_sha256'] ?? null,
            'target_structure_sha256' => $target['structure_sha256'] ?? null,
            'review' => $review,
            'reason' => $reason,
            'fallback_locale' => $fallbackLocale,
            // SIMAI localization standard: machine (made or accepted without
            // a human reading), reviewed (a person read it), outdated (the
            // source changed after acceptance). Null without a translation.
            'translation_status' => match ($status) {
                'stale', 'structure_mismatch' => $target === null ? null : 'outdated',
                'current' => $review === 'human_reviewed' ? 'reviewed' : 'machine',
                'unverified' => 'machine',
                default => null,
            },
            'translated_at' => $translatedAt,
        ];
    }

    /** @param array<string,array<string,mixed>> $accepted @param array<string,array<string,mixed>> $excluded @return list<array<string,mixed>> */
    private function languageItems(string $root, LocaleRegistry $registry, string $sourceLocale, ?string $locale, array $accepted, array $excluded): array
    {
        $packs = [];
        foreach ($registry->all() as $localeCode => $definition) {
            $path = rtrim($definition->contentRoot, '/') . '/lang.json';
            $decoded = json_decode($this->regularUtf8File($root, $path, 'TRANSLATION_LANG_INVALID'), true, 512, JSON_THROW_ON_ERROR);
            $packs[$localeCode] = $this->flatten($decoded, $path);
        }
        $items = [];
        foreach ($registry->all() as $targetLocale => $definition) {
            if ($targetLocale === $sourceLocale || ($locale !== null && $targetLocale !== $locale)) {
                continue;
            }
            $keys = array_values(array_unique([...array_keys($packs[$sourceLocale]), ...array_keys($packs[$targetLocale])]));
            sort($keys, SORT_STRING);
            foreach ($keys as $key) {
                $source = $packs[$sourceLocale][$key] ?? null;
                $target = $packs[$targetLocale][$key] ?? null;
                $identity = 'lang' . "\0" . $key . "\0" . $targetLocale;
                if ($source === null) {
                    $items[] = $this->item('lang', $key, $targetLocale, 'orphan', null, $target);
                } elseif (isset($excluded[$identity])) {
                    $items[] = $this->item('lang', $key, $targetLocale, 'excluded', $source, $target, null, $excluded[$identity]['reason']);
                } elseif ($target === null || $target['value'] === '') {
                    $items[] = $this->item(
                        'lang',
                        $key,
                        $targetLocale,
                        'missing',
                        $source,
                        null,
                        fallbackLocale: $this->languageFallbackLocale($definition->fallbacks, $packs, $key),
                    );
                } else {
                    $items[] = $this->acceptedItem('lang', $key, $targetLocale, $source, $target, $accepted[$identity] ?? null);
                }
            }
        }

        return $items;
    }

    /** @return array<string,array<string,mixed>> */
    private function flatten(mixed $value, string $path, string $prefix = ''): array
    {
        if (! is_array($value)) {
            throw new PortableConfigurationException('TRANSLATION_LANG_INVALID', "Language pack [$path] must be an object.");
        }
        $result = [];
        foreach ($value as $key => $item) {
            if ($prefix === '' && in_array($key, ['schema', 'version'], true)) {
                continue;
            }
            $full = $prefix === '' ? (string) $key : $prefix . '.' . $key;
            if (is_array($item)) {
                $result += $this->flatten($item, $path, $full);

                continue;
            }
            if (! is_string($item)) {
                throw new PortableConfigurationException('TRANSLATION_LANG_INVALID', "Language key [$full] must be a string.");
            }
            $normalized = $this->normalize($item);
            $result[$full] = [
                'path' => $path . '#/' . str_replace('.', '/', $full),
                'value' => $item,
                'sha256' => hash('sha256', $normalized),
                'structure_sha256' => hash('sha256', 'lang-string'),
            ];
        }

        return $result;
    }

    /** @return array<string,mixed> */
    private function finalize(array $report): array
    {
        $summary = array_fill_keys(['current', 'stale', 'missing', 'unverified', 'orphan', 'duplicate_key', 'structure_mismatch', 'excluded'], 0);
        foreach ($report['items'] as $item) {
            $summary[$item['status']]++;
        }
        $report['summary'] = $summary + ['total' => count($report['items'])];
        $report['content_sha256'] = hash('sha256', CanonicalJson::encode($report));
        (new SchemaRepository)->assertValid($report, 'translation-status.schema.json');

        return $report;
    }

    /**
     * Shape of a page that a translation must keep. Code blocks count by
     * language only, so translated comments and sample text are allowed, and
     * internal links drop the locale prefix and the fragment, which follow
     * the translated page.
     *
     * @param  list<string>  $prefixes
     * @return array<string,mixed>
     */
    private function structure(string $markdown, array $prefixes, string $localeSuffixPattern): array
    {
        preg_match_all('/^(#{1,6})\h+/m', $markdown, $headings);
        preg_match_all('/^:{3,}(?<name>[a-z][a-z0-9_.-]*)(?:\h+\{(?<attrs>[^}]*)})?/m', $markdown, $directives, PREG_SET_ORDER);
        preg_match_all('/(?<fence>`{3,}|~{3,})(?<lang>[A-Za-z0-9_-]*)\h*\n(?<code>.*?)\n\k<fence>/s', $markdown, $code, PREG_SET_ORDER);
        preg_match_all('/!?\[[^]]*]\((?<url>[^)\h]+)(?:\h+"[^"]*")?\)/u', $markdown, $links);
        $directiveRecords = [];
        foreach ($directives as $directive) {
            // Reader-facing text may be translated; a file size is written the
            // way the language writes numbers and units, and a default tab is
            // named by its translated label.
            $attrs = preg_replace('/\b(?:label|title|alt|caption|text|file_size|default)=(?:"[^"]*"|[^\s}]+)/u', '', (string) ($directive['attrs'] ?? ''));
            // An address may carry the language: a frame under /en/ instead of
            // /ru/, or a localized sibling file such as inputs.en.json.
            $attrs = preg_replace_callback(
                '/\b(src|href)=(?:"(?<quoted>[^"]*)"|(?<bare>[^\s}]+))/u',
                static fn (array $match): string => $match[1] . '=' . self::comparableAddress($match['quoted'] !== '' ? $match['quoted'] : ($match['bare'] ?? ''), $prefixes, $localeSuffixPattern),
                (string) $attrs,
            );
            $directiveRecords[] = [$directive['name'], trim((string) $attrs)];
        }

        return [
            'headings' => array_map('strlen', $headings[1] ?? []),
            'directives' => $directiveRecords,
            'code' => array_map(static fn (array $match): string => strtolower($match['lang']), $code),
            'links' => array_map(static fn (string $url): string => self::comparableLink($url, $prefixes), $links['url'] ?? []),
            'tables' => preg_match_all('/^\|.*\|\h*$/m', $markdown),
            'unordered_lists' => preg_match_all('/^\h*[-+*]\h+/m', $markdown),
            'ordered_lists' => preg_match_all('/^\h*\d+[.)]\h+/m', $markdown),
        ];
    }

    /** @param list<string> $prefixes */
    private static function comparableAddress(string $url, array $prefixes, string $localeSuffixPattern): string
    {
        $url = self::comparableLink($url, $prefixes);
        if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $url) === 1) {
            return $url;
        }

        return preg_replace($localeSuffixPattern, '', $url) ?? $url;
    }

    /** @param list<string> $prefixes */
    private static function comparableLink(string $url, array $prefixes): string
    {
        if (str_starts_with($url, '#')) {
            return '#';
        }
        // An external page may have its own version in the reader's language,
        // so an outside link keeps only its site.
        if (preg_match('#^(?<origin>https?://[^/?\#]+)#i', $url, $external) === 1) {
            return strtolower($external['origin']);
        }
        if (! str_starts_with($url, '/') || str_starts_with($url, '//')) {
            return $url;
        }
        $url = explode('#', $url, 2)[0];
        if ($prefixes !== []) {
            $url = preg_replace('#^/(?:' . implode('|', $prefixes) . ')(?=/|$)#', '', $url) ?? $url;
        }

        return $url === '' ? '/' : $url;
    }

    private function normalize(string $contents): string
    {
        if (str_starts_with($contents, "\xEF\xBB\xBF")) {
            $contents = substr($contents, 3);
        }

        return str_replace(["\r\n", "\r"], "\n", $contents);
    }

    private function normalizeForHash(string $contents): string
    {
        $contents = $this->normalize($contents);
        if (! str_starts_with($contents, "---\n")) {
            return $contents;
        }
        $closing = strpos($contents, "\n---\n", 4);
        if ($closing === false) {
            return $contents;
        }
        $frontMatter = substr($contents, 4, $closing - 4);
        $frontMatter = preg_replace('/^translation_[A-Za-z0-9_-]+\h*:.*(?:\n|$)/m', '', $frontMatter) ?? $frontMatter;

        return "---\n" . $frontMatter . "---\n" . substr($contents, $closing + 5);
    }

    /** @param list<string> $fallbacks @param array<string,array<string,list<array<string,mixed>>>> $pages */
    private function pageFallbackLocale(array $fallbacks, array $pages, string $key): ?string
    {
        foreach ($fallbacks as $fallback) {
            if (count($pages[$fallback][$key] ?? []) === 1) {
                return $fallback;
            }
        }

        return null;
    }

    /** @param list<string> $fallbacks @param array<string,array<string,array<string,mixed>>> $packs */
    private function languageFallbackLocale(array $fallbacks, array $packs, string $key): ?string
    {
        foreach ($fallbacks as $fallback) {
            if (($packs[$fallback][$key]['value'] ?? '') !== '') {
                return $fallback;
            }
        }

        return null;
    }

    private function regularUtf8File(string $root, string $relative, string $code): string
    {
        if ($relative === '' || str_starts_with($relative, '/') || str_contains('/' . str_replace('\\', '/', $relative) . '/', '/../')) {
            throw new PortableConfigurationException($code, "Path [$relative] is unsafe.");
        }
        $path = $root . '/' . $relative;
        $stat = @lstat($path);
        $real = realpath($path);
        if (! is_array($stat) || $real === false || is_link($path) || ! is_file($real)
            || (($stat['mode'] ?? 0) & 0170000) !== 0100000 || ($stat['nlink'] ?? 1) !== 1
            || ! FilesystemPath::isWithin(FilesystemPath::normalize($real), $root)
        ) {
            throw new PortableConfigurationException($code, "File [$relative] is missing or unsafe.");
        }
        $contents = file_get_contents($real);
        if (! is_string($contents) || preg_match('//u', $contents) !== 1) {
            throw new PortableConfigurationException($code, "File [$relative] must be valid UTF-8.");
        }

        return $contents;
    }

    private function safeLockPath(string $root, string $relative): string
    {
        if (preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]*\.json\z/D', $relative) !== 1 || $relative === 'docara.json') {
            throw new PortableConfigurationException('TRANSLATION_LOCK_PATH_INVALID', 'translation_tracking.lock_file must be a root JSON filename.');
        }

        return $root . '/' . $relative;
    }

    /** @param array<string,mixed> $item @return array<string,string> */
    private function inputHashes(string $root, string $lockPath, array $item): array
    {
        $paths = ['docara.json', $lockPath];
        foreach (['source_path', 'target_path'] as $field) {
            if (is_string($item[$field] ?? null)) {
                $paths[] = explode('#', $item[$field], 2)[0];
            }
        }
        $paths = array_values(array_unique($paths));
        sort($paths, SORT_STRING);
        $hashes = [];
        foreach ($paths as $path) {
            $absolute = $root . '/' . $path;
            $hashes[$path] = is_file($absolute) && ! is_link($absolute) ? (hash_file('sha256', $absolute) ?: 'absent') : 'absent';
        }

        return $hashes;
    }

    private function writeAtomic(string $path, string $contents, bool $replace): void
    {
        if (file_exists($path) || is_link($path)) {
            $stat = @lstat($path);
            if (! $replace && is_file($path) && ! is_link($path)
                && is_array($stat) && ($stat['nlink'] ?? 1) === 1
                && hash_equals(hash('sha256', (string) file_get_contents($path)), hash('sha256', $contents))
            ) {
                return;
            }
            if (! $replace || ! is_array($stat) || is_link($path) || ! is_file($path) || ($stat['nlink'] ?? 1) !== 1) {
                throw new PortableConfigurationException('TRANSLATION_WRITE_COLLISION', "Target [$path] exists or is unsafe.");
            }
        }
        $temporary = dirname($path) . '/.docara-translation-' . bin2hex(random_bytes(12));
        if (file_put_contents($temporary, $contents, LOCK_EX) !== strlen($contents)) {
            @unlink($temporary);
            throw new PortableConfigurationException('TRANSLATION_WRITE_FAILED', "Target [$path] could not be written.");
        }
        if (! @rename($temporary, $path)) {
            @unlink($temporary);
            throw new PortableConfigurationException('TRANSLATION_WRITE_FAILED', "Target [$path] could not be published atomically.");
        }
    }
}
