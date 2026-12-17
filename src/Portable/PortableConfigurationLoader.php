<?php

namespace Simai\Docara\Portable;

use JsonException;
use Simai\Docara\Content\FrontMatterParser;
use Simai\Docara\Declarative\Composition\RegionCompositionResolver;
use Simai\Docara\Declarative\Definition\DefinitionRepository;
use Simai\Docara\Design\Registry\DesignRegistry;
use Simai\Docara\Framework\FrameworkComponentException;
use Simai\Docara\Framework\FrameworkLock;
use Simai\Docara\I18n\LocaleRegistry;
use Simai\Docara\I18n\LocaleTag;
use Simai\Docara\Markdown\PreservedBlocks;
use Simai\Docara\PortableSite\SiteTheme;
use Simai\Docara\Smart\Runtime\ProjectSmartRuntime;
use Simai\Docara\Smart\SmartRegistry;

final class PortableConfigurationLoader
{
    private readonly string $root;

    /**
     * The decoded, validated site, lock and section files by their bytes:
     * every page of a build reads the same ones, and its plan then shares one
     * copy of each (the Framework lock alone is hundreds of kilobytes).
     *
     * @var array<string, array{contents: string, decoded: array<string, mixed>, trace: array<string, mixed>}>
     */
    private array $sharedJson = [];

    public function __construct(
        string $root,
        private readonly SchemaRepository $schemas = new SchemaRepository,
        private readonly ConfigurationMerger $merger = new ConfigurationMerger,
    ) {
        $segments = preg_split('~[\\\\/]~', $root) ?: [];
        if ($root === '' || str_contains($root, "\0") || in_array('..', $segments, true)) {
            throw new PortableConfigurationException(
                'ROOT_PATH_INVALID',
                'The portable site root must not be empty or contain parent traversal.',
            );
        }
        if ($this->pathTraversesSymlink($root)) {
            throw new PortableConfigurationException('ROOT_SYMLINK_FORBIDDEN', 'The portable site root cannot be a symlink.');
        }

        $resolved = realpath($root);

        if ($resolved === false || ! is_dir($resolved)) {
            throw new PortableConfigurationException('ROOT_NOT_FOUND', "Portable site root [$root] does not exist.");
        }

        $this->root = FilesystemPath::normalize($resolved);
    }

    private function pathTraversesSymlink(string $path): bool
    {
        $absolute = FilesystemPath::isAbsolute($path)
            ? $path
            : (string) getcwd() . DIRECTORY_SEPARATOR . $path;
        $segments = array_values(array_filter(
            explode(DIRECTORY_SEPARATOR, trim($absolute, DIRECTORY_SEPARATOR)),
            static fn (string $segment): bool => $segment !== '' && $segment !== '.',
        ));
        $lexicalRoot = DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $segments);

        return is_link($lexicalRoot);
    }

    public function resolve(string $page): ResolvedPagePlan
    {
        $page = $this->normalizePage($page);
        $pagePath = $this->confinedFile($page, true);
        [$configuration, $frameworkLock, $trace, $provenance] =
            $this->resolveInheritedConfiguration($page);

        $markdown = @file_get_contents($pagePath);
        if (! is_string($markdown)) {
            throw new PortableConfigurationException(
                'PORTABLE_FILE_READ_FAILED',
                "Portable page [$page] could not be read.",
            );
        }
        $trace[] = $this->trace('content', $page, $markdown, null);
        $frontMatter = (new FrontMatterParser)->parse($markdown, $page);
        foreach (array_keys($frontMatter->metadata) as $field) {
            $provenance['/front_matter/' . $field] = $page . ':' . $field;
        }

        return new ResolvedPagePlan(
            $page,
            // A :::preserved block never reaches the page, its title or its
            // description (PRESERVED_NOT_SHOWN).
            PreservedBlocks::strip($frontMatter->markdown, $page),
            $configuration,
            $frameworkLock,
            $trace,
            $provenance,
            $frontMatter->metadata,
        );
    }

    /**
     * The plan of a page Docara writes itself, such as the not-found page:
     * the configuration a Markdown file at $page would inherit, with
     * Markdown and front matter that come from Docara instead of a file.
     *
     * A page that stands in for another one takes that page's own settings
     * file (`$sidecarOf`, its `.page.json`) instead of the absent one at $page.
     *
     * @param  array<string, mixed>  $frontMatter
     */
    public function resolveGenerated(string $page, string $source, string $markdown, array $frontMatter, ?string $sidecarOf = null): ResolvedPagePlan
    {
        $page = $this->normalizePage($page);
        [$configuration, $frameworkLock, $trace, $provenance] =
            $this->resolveInheritedConfiguration($page, $sidecarOf === null ? null : $this->normalizePage($sidecarOf));
        $trace[] = $this->trace('content', $source, $markdown, null);
        foreach (array_keys($frontMatter) as $field) {
            $provenance['/front_matter/' . $field] = $source;
        }
        ksort($provenance, SORT_STRING);

        return new ResolvedPagePlan(
            $page,
            $markdown,
            $configuration,
            $frameworkLock,
            $trace,
            $provenance,
            $frontMatter,
        );
    }

    private function normalizePage(string $page): string
    {
        $page = $this->normalizeRelativePath($page);
        if (! in_array(strtolower((string) pathinfo($page, PATHINFO_EXTENSION)), ['md', 'markdown'], true)) {
            throw new PortableConfigurationException('PAGE_EXTENSION_INVALID', 'Portable pages must use .md or .markdown.');
        }

        return $page;
    }

    /**
     * @return array{
     *     0: array<string, mixed>,
     *     1: array<string, mixed>,
     *     2: list<array<string, mixed>>,
     *     3: array<string, string>
     * }
     */
    private function resolveInheritedConfiguration(string $page, ?string $sidecarOf = null): array
    {
        $trace = [];

        [$site, $siteTrace] = $this->loadJson('docara.json', 'site.schema.json', 'site', true);
        $trace[] = $siteTrace;
        $projectNamespace = is_string($site['smart']['namespace'] ?? null)
            ? $site['smart']['namespace']
            : null;
        $explicitLocaleRegistry = is_array($site['locales'] ?? null) && $site['locales'] !== [];
        $localeRegistry = LocaleRegistry::fromSite($site);
        SiteTheme::fromSite($site);
        if (! $explicitLocaleRegistry) {
            $legacyContentRoot = (string) ($site['content_root'] ?? 'content');
            if (! str_starts_with($page, $legacyContentRoot . '/')) {
                throw new PortableConfigurationException(
                    'PAGE_OUTSIDE_CONTENT_ROOT',
                    "Portable page [$page] is outside configured content root [$legacyContentRoot].",
                );
            }
        }
        $locale = $localeRegistry->forPage($page);
        $contentRoot = $locale->contentRoot;

        $frameworkLockPath = (string) ($site['framework_lock'] ?? '');
        [$frameworkLock, $frameworkTrace] = $this->loadJson(
            $frameworkLockPath,
            'framework-lock.schema.json',
            'framework-lock',
            true,
        );
        $trace[] = $frameworkTrace;
        $this->assertFrameworkLockSemantics($frameworkLock);
        $projectSmart = ProjectSmartRuntime::fromSite($this->root, $site, $frameworkLock);
        $definitions = new DefinitionRepository(
            smarts: $projectSmart?->registry ?? SmartRegistry::bundled(),
            designs: DesignRegistry::bundled($this->root, $projectNamespace),
        );

        // Key order as before the defaults moved to ConfigurationDefaults.
        $result = $this->merger->merge([], [
            'content_root' => ConfigurationDefaults::INHERITED['content_root'],
            'layout' => RegionCompositionResolver::defaults($definitions),
            ...ConfigurationDefaults::INHERITED,
        ], '@defaults');
        $configuration = $result->configuration;
        $provenance = $result->provenance;

        $result = $this->merger->merge(
            $configuration,
            $this->configurationPayload($site),
            'docara.json',
            $provenance,
        );
        $configuration = $result->configuration;
        $provenance = $result->provenance;

        foreach ($this->sectionFilesFor($page) as $sectionFile) {
            [$section, $sectionTrace] = $this->loadJson($sectionFile, 'section.schema.json', 'section', false);
            if ($section === null) {
                continue;
            }

            $trace[] = $sectionTrace;
            $this->assertSiteOnlyBranding($section, $sectionFile);
            $result = $this->merger->merge(
                $configuration,
                $this->configurationPayload($section),
                $sectionFile,
                $provenance,
            );
            $configuration = $result->configuration;
            $provenance = $result->provenance;
        }

        $sidecar = $this->pageSidecar($sidecarOf ?? $page);
        [$pageConfiguration, $pageTrace] = $this->loadJson($sidecar, 'page.schema.json', 'page', false);
        if ($pageConfiguration !== null) {
            $trace[] = $pageTrace;
            $this->assertSiteOnlyBranding($pageConfiguration, $sidecar);
            $result = $this->merger->merge(
                $configuration,
                $this->configurationPayload($pageConfiguration),
                $sidecar,
                $provenance,
            );
            $configuration = $result->configuration;
            $provenance = $result->provenance;
        }

        [$configuration, $provenance] = $this->normalizeStructuralLayout(
            $configuration,
            $provenance,
            $definitions,
        );

        if ($explicitLocaleRegistry) {
            $declaredLocale = $configuration['locale'] ?? null;
            if (is_string($declaredLocale)
                && LocaleTag::from($declaredLocale)->value() !== $locale->tag->value()
            ) {
                throw new PortableConfigurationException(
                    'PAGE_LOCALE_CONTENT_ROOT_MISMATCH',
                    "Portable page [$page] declares locale [$declaredLocale] inside [{$locale->tag->value()}] content.",
                );
            }
            $configuration['locale'] = $locale->tag->value();
            $configuration['direction'] = $locale->direction;
            $configuration['content_root'] = $locale->contentRoot;
            $configuration['public_prefix'] = $locale->publicPrefix;
            foreach (['locale', 'direction', 'content_root', 'public_prefix'] as $field) {
                $provenance['/' . $field] = '@locale-registry/' . $locale->tag->value();
            }
        }
        ksort($provenance, SORT_STRING);

        return [$configuration, $frameworkLock, $trace, $provenance];
    }

    /**
     * Structural layout defaults are invariants, not optional presentation
     * decoration. A branch reset removes inherited author values and then
     * restores these registered defaults so the resolved plan stays complete.
     *
     * @param  array<string, mixed>  $configuration
     * @param  array<string, string>  $provenance
     * @return array{0:array<string,mixed>,1:array<string,string>}
     */
    private function normalizeStructuralLayout(
        array $configuration,
        array $provenance,
        DefinitionRepository $definitions,
    ): array {
        $layout = is_array($configuration['layout'] ?? null)
            ? $configuration['layout']
            : [];
        $resolver = new RegionCompositionResolver($definitions);
        $selectedLayout = is_string($layout['key'] ?? null)
            ? $layout['key']
            : (string) RegionCompositionResolver::defaults($definitions)['key'];
        $defaults = RegionCompositionResolver::defaultsFor($selectedLayout, $definitions);
        $resolved = $resolver->resolve($layout, $provenance);
        $layout['key'] = $resolved['key'];
        $layout['container'] ??= $defaults['container'];
        $layout['scrollbar'] ??= $defaults['scrollbar'];
        $layout['content'] ??= $defaults['content'];
        $layout['regions'] = $resolved['regions'];
        $configuration['layout'] = $layout;

        $provenance['/layout/key'] ??= '@defaults';
        $provenance['/layout/container/max'] ??= '@defaults';
        $provenance['/layout/scrollbar/preset'] ??= '@defaults';
        $provenance['/layout/content/gap'] ??= '@defaults';
        foreach ($resolved['regions'] as $region => $regionConfiguration) {
            $pointer = '/layout/regions/' . $region;
            $provenance[$pointer . '/enabled'] ??= '@defaults';
            $provenance[$pointer . '/sections'] ??= '@defaults';
        }
        ksort($provenance, SORT_STRING);

        return [$configuration, $provenance];
    }

    /**
     * branding.credit is one switch for the whole site: the shared branding
     * shape accepts it, but only docara.json may set it.
     *
     * @param  array<string, mixed>  $configuration
     */
    private function assertSiteOnlyBranding(array $configuration, string $source): void
    {
        if (is_array($configuration['branding'] ?? null)
            && array_key_exists('credit', $configuration['branding'])
        ) {
            throw new PortableConfigurationException(
                'BRANDING_CREDIT_SITE_ONLY',
                "branding.credit in [$source] is a site-wide setting; set it in docara.json.",
                null,
                $source,
                '/branding/credit',
            );
        }
    }

    /**
     * @return array{0: array<string, mixed>|null, 1: array<string, mixed>|null}
     */
    private function loadJson(string $relative, string $schema, string $role, bool $required): array
    {
        $relative = $this->normalizeRelativePath($relative);
        $path = $this->confinedFile($relative, $required);

        if ($path === null) {
            return [null, null];
        }

        $contents = @file_get_contents($path);
        if (! is_string($contents)) {
            throw new PortableConfigurationException(
                'PORTABLE_FILE_READ_FAILED',
                "Portable input [$relative] could not be read.",
            );
        }
        // A page's own settings file is read once; the shared ones are
        // decoded and validated again only when their bytes change.
        $sharedKey = $role === 'page' ? null : $relative . "\0" . $schema . "\0" . $role;
        if ($sharedKey !== null && ($this->sharedJson[$sharedKey]['contents'] ?? null) === $contents) {
            return [$this->sharedJson[$sharedKey]['decoded'], $this->sharedJson[$sharedKey]['trace']];
        }

        try {
            $decoded = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            $location = JsonDiagnosticLocator::locate($contents);
            throw new PortableConfigurationException(
                'JSON_INVALID',
                "File [$relative] is not valid JSON: {$exception->getMessage()}",
                $exception,
                $relative,
                $location['pointer'],
                $location['line'],
                $location['column'],
            );
        }

        $this->schemas->assertValid($decoded, $schema);

        if (! is_array($decoded)) {
            throw new PortableConfigurationException('JSON_OBJECT_REQUIRED', "File [$relative] must contain a JSON object.");
        }

        $trace = $this->trace($role, $relative, $contents, (string) $decoded['schema']);
        if ($sharedKey !== null) {
            $this->sharedJson[$sharedKey] = ['contents' => $contents, 'decoded' => $decoded, 'trace' => $trace];
        }

        return [$decoded, $trace];
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return array<string, mixed>
     */
    private function configurationPayload(array $configuration): array
    {
        unset($configuration['schema'], $configuration['version']);

        return $configuration;
    }

    /**
     * @return list<string>
     */
    private function sectionFilesFor(string $page): array
    {
        $directories = [''];
        $directory = (string) pathinfo($page, PATHINFO_DIRNAME);

        if ($directory !== '.' && $directory !== '') {
            $current = '';

            foreach (explode('/', $directory) as $segment) {
                $current = $current === '' ? $segment : "$current/$segment";
                $directories[] = $current;
            }
        }

        $files = [];
        foreach ($directories as $sectionDirectory) {
            $canonical = $sectionDirectory === '' ? 'section.json' : "$sectionDirectory/section.json";
            $legacy = $sectionDirectory === '' ? '_section.json' : "$sectionDirectory/_section.json";
            if ($this->confinedFile($legacy, false) !== null) {
                throw new PortableConfigurationException(
                    'SECTION_DESCRIPTOR_LEGACY_NAME',
                    "Rename portable section descriptor [$legacy] to [$canonical].",
                );
            }
            $files[] = $canonical;
        }

        return $files;
    }

    private function pageSidecar(string $page): string
    {
        $directory = (string) pathinfo($page, PATHINFO_DIRNAME);
        $filename = (string) pathinfo($page, PATHINFO_FILENAME) . '.page.json';

        return $directory === '.' || $directory === '' ? $filename : "$directory/$filename";
    }

    private function confinedFile(string $relative, bool $required): ?string
    {
        $candidate = $this->root;

        foreach (explode('/', $relative) as $segment) {
            $candidate .= DIRECTORY_SEPARATOR . $segment;

            if (is_link($candidate)) {
                throw new PortableConfigurationException(
                    'SYMLINK_FORBIDDEN',
                    "Portable input [$relative] traverses a symbolic link.",
                );
            }
        }

        if (! file_exists($candidate)) {
            if ($required) {
                throw new PortableConfigurationException('FILE_NOT_FOUND', "Required portable input [$relative] was not found.");
            }

            return null;
        }

        $resolved = realpath($candidate);

        if ($resolved === false || ! is_file($resolved)) {
            throw new PortableConfigurationException('FILE_INVALID', "Portable input [$relative] is not a regular file.");
        }

        if (! FilesystemPath::isWithin($resolved, $this->root, false)) {
            throw new PortableConfigurationException('PATH_ESCAPE_FORBIDDEN', "Portable input [$relative] escapes the site root.");
        }

        return $resolved;
    }

    private function normalizeRelativePath(string $path): string
    {
        if ($path === '' || str_contains($path, "\0") || str_contains($path, '\\')) {
            throw new PortableConfigurationException('RELATIVE_PATH_INVALID', "Portable path [$path] is invalid.");
        }

        if (FilesystemPath::isAbsolute($path)) {
            throw new PortableConfigurationException('ABSOLUTE_PATH_FORBIDDEN', "Portable path [$path] must be relative.");
        }

        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                throw new PortableConfigurationException('PATH_ESCAPE_FORBIDDEN', "Portable path [$path] contains a forbidden segment.");
            }
        }

        return $path;
    }

    /**
     * @param  array<string, mixed>  $lock
     */
    private function assertFrameworkLockSemantics(array $lock): void
    {
        try {
            FrameworkLock::fromArray($lock);
        } catch (FrameworkComponentException $exception) {
            throw new PortableConfigurationException(
                $exception->errorCode,
                'The Framework lock failed its centralized semantic contract.',
                $exception,
            );
        }

        $runtime = $lock['runtime'];
        $ui = $runtime['ui'];
        $smart = $runtime['ui_smart'];
        $registry = $runtime['framework_registry'];
        $legacyPair = is_string($runtime['tag'])
            ? sprintf('sf-%s-%s-%s', $runtime['tag'], substr($ui['commit'], 0, 8), substr($smart['commit'], 0, 8))
            : null;
        // Release lock v1 names the pair of two repositories; v2 is one `ui`
        // commit carrying Smart in `distr/smart`, named by that commit alone.
        $exactPair = FrameworkLock::smartSourceOf($runtime)['release_lock_version'] === 2
            ? sprintf('ui-%s', substr($ui['commit'], 0, 12))
            : sprintf(
                'ui-%s-smart-%s',
                substr($ui['commit'], 0, 12),
                substr($smart['commit'], 0, 12),
            );
        $allowedPairs = $runtime['publication_profile'] === 'verified-commit-candidate-v1'
            ? [$legacyPair, $exactPair]
            : [$legacyPair];
        $pair = $runtime['pair_id'];
        $bundle = $pair
            . '-registry-' . substr($registry['file_sha256'], 0, 8)
            . '-' . $runtime['publication_profile'];

        if (! in_array($pair, $allowedPairs, true)
            || $runtime['bundle_id'] !== $bundle
            || $runtime['ui']['tag'] !== $runtime['tag']
            || $registry['compatibility_id'] !== $pair
        ) {
            throw new PortableConfigurationException(
                'FRAMEWORK_LOCK_IDENTITY_INVALID',
                'The embedded Larena runtime lock has inconsistent pair, bundle, tag, or registry identity.',
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function trace(string $role, string $source, string $contents, ?string $schema): array
    {
        return array_filter([
            'role' => $role,
            'source' => $source,
            'schema' => $schema,
            'sha256' => hash('sha256', $contents),
        ], static fn (mixed $value): bool => $value !== null);
    }
}
