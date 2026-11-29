<?php

declare(strict_types=1);

namespace Simai\Docara\Documentation;

use Simai\Docara\Application\ProjectRuntime;
use Simai\Docara\Content\FrontMatterParser;
use Simai\Docara\Content\PageSource;
use Simai\Docara\Content\PageSourceLocator;
use Simai\Docara\I18n\LocaleRegistry;
use Simai\Docara\I18n\LocaleRoutingPolicy;
use Simai\Docara\I18n\LocaleUrlProjector;
use Simai\Docara\Portable\FilesystemPath;
use Simai\Docara\Portable\PortableConfigurationException;

/**
 * Documentation provider `page_sources` (docs freshness Level 1): a
 * source-locale page lists the source files it documents in its front matter
 * key `sources`, and the status compares the sha256 of their raw bytes with
 * the digests accepted in the documentation lock.
 *
 * One entity per source-locale page in scope; its key is the page's public
 * route. The provider only reads and hashes files: no network, no AI, no
 * writes. A declared path may not leave its root, through `..` (refused by
 * the front matter parser) or through a symbolic link.
 */
final class PageSourcesProvider
{
    public const PROVIDER = 'page_sources';

    /**
     * @param  array<string,mixed>  $configuration
     * @return array<string,mixed> a documentation source before finalisation
     */
    public function source(ProjectRuntime $runtime, array $configuration): array
    {
        $id = (string) $configuration['id'];
        $sourceLocale = (string) ($runtime->site['documentation_tracking']['source_locale'] ?? '');
        $diagnostics = [];
        $roots = $this->roots($runtime->root, is_array($configuration['roots'] ?? null) ? $configuration['roots'] : [], $id, $diagnostics);
        $scope = array_values(array_map('strval', is_array($configuration['routes'] ?? null) ? $configuration['routes'] : []));
        $locales = LocaleRegistry::fromSite($runtime->site);
        $locator = new PageSourceLocator($runtime->root, $locales);
        $projector = new LocaleUrlProjector((string) ($runtime->site['base_url'] ?? '/'), $locales, LocaleRoutingPolicy::fromSite($runtime->site, $locales));
        $parser = new FrontMatterParser;
        $entities = [];
        foreach ($locales->all() as $locale => $_definition) {
            foreach ($locator->forLocale($locale) as $page) {
                $metadata = $parser->parse((string) file_get_contents($runtime->root . '/' . $page->path), $page->path)->metadata;
                $declared = $metadata['sources'] ?? null;
                if ($page->locale !== $sourceLocale) {
                    if ($declared !== null) {
                        $diagnostics[] = [
                            'code' => 'DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED',
                            'severity' => 'warning',
                            'source' => $id,
                            'message' => "Page [{$page->path}] is not in source_locale [$sourceLocale]; its sources are ignored. Declare sources on the source-locale page only.",
                        ];
                    }

                    continue;
                }
                if (! self::inSections('/' . ($page->route === '' ? '' : $page->route . '/'), $scope)) {
                    continue;
                }
                $entities[] = $this->entity($page, $projector->page($page->locale, $page->route)['url'], is_array($declared) ? $declared : null, $metadata, $roots);
            }
        }

        return [
            'schema' => 'docara.documentation_source.v1',
            'id' => $id,
            'provider' => self::PROVIDER,
            'revision' => 'working-tree',
            'entities' => $entities,
            'diagnostics' => $diagnostics,
        ];
    }

    /**
     * Whether a locale-free route path such as `/guide/install/` falls under
     * one of the prefixes; an empty list matches everything.
     *
     * @param  list<string>  $prefixes
     */
    public static function inSections(string $path, array $prefixes): bool
    {
        if ($prefixes === []) {
            return true;
        }
        foreach ($prefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>|null  $declared
     * @param  array<string,mixed>  $metadata
     * @param  array<string,?string>  $roots
     * @return array<string,mixed>
     */
    private function entity(PageSource $page, string $route, ?array $declared, array $metadata, array $roots): array
    {
        $files = [];
        $missing = [];
        foreach ($declared ?? [] as $item) {
            $matched = $this->resolve($item, $roots, $page->path);
            if ($matched === []) {
                $missing[] = $item;
            }
            foreach ($matched as $display => $absolute) {
                $files[$display] = hash_file('sha256', $absolute) ?: '';
            }
        }
        ksort($files, SORT_STRING);
        sort($missing, SORT_STRING);

        return [
            'key' => $route,
            'kind' => 'page',
            'title' => is_string($metadata['title'] ?? null) ? $metadata['title'] : $route,
            'public_contract' => ['files' => $files, 'missing' => $missing],
            'example_cases' => [],
            'provenance' => [$page->path],
            'route' => $route,
            'page_path' => $page->path,
            'declared' => $declared !== null && $declared !== [],
            'source_files' => $files,
            'missing_sources' => $missing,
        ];
    }

    /**
     * The files one declared item names, display path => absolute path,
     * sorted; empty when nothing matches.
     *
     * @param  array<string,?string>  $roots
     * @return array<string,string>
     */
    private function resolve(string $item, array $roots, string $pagePath): array
    {
        if (! FrontMatterParser::validSourcePath($item)) {
            throw new PortableConfigurationException('FRONT_MATTER_SOURCE_PATH_INVALID', "Source path [$item] of page [$pagePath] is not a safe relative path.");
        }
        $name = '';
        $relative = $item;
        if (str_contains($item, ':')) {
            [$name, $relative] = explode(':', $item, 2);
            if (! array_key_exists($name, $roots)) {
                throw new PortableConfigurationException(
                    'DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN',
                    "Page [$pagePath] names root [$name] in [$item], which documentation_tracking.sources[].roots does not define.",
                );
            }
        }
        $root = $roots[$name] ?? null;
        if ($root === null) {
            return [];
        }
        $prefix = $name === '' ? '' : $name . ':';
        $segments = explode('/', $relative);
        $last = (string) array_pop($segments);
        $directory = $segments === [] ? '' : implode('/', $segments);
        if (! str_contains($last, '*') && ! str_contains($last, '?')) {
            $absolute = $this->safeFile($root, $relative, $item, $pagePath);

            return $absolute === null ? [] : [$prefix . $relative => $absolute];
        }
        $base = $root . ($directory === '' ? '' : '/' . $directory);
        if (! is_dir($base)) {
            return [];
        }
        $this->assertInside($root, $base, $item, $pagePath);
        $matches = [];
        foreach (scandir($base) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..' || ! fnmatch($last, $entry, FNM_PERIOD)) {
                continue;
            }
            $candidate = ($directory === '' ? '' : $directory . '/') . $entry;
            if (is_dir($root . '/' . $candidate)) {
                continue;
            }
            $absolute = $this->safeFile($root, $candidate, $item, $pagePath);
            if ($absolute !== null) {
                $matches[$prefix . $candidate] = $absolute;
            }
        }
        ksort($matches, SORT_STRING);

        return $matches;
    }

    private function safeFile(string $root, string $relative, string $item, string $pagePath): ?string
    {
        $path = $root . '/' . $relative;
        if (! file_exists($path)) {
            if (is_link($path)) {
                throw new PortableConfigurationException('DOCUMENTATION_PAGE_SOURCE_UNSAFE', "Source [$item] of page [$pagePath] is a broken symbolic link.");
            }

            return null;
        }
        $real = $this->assertInside($root, $path, $item, $pagePath);
        if (! is_file($real)) {
            throw new PortableConfigurationException('DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE', "Source [$item] of page [$pagePath] must name a file, not a directory.");
        }

        return $real;
    }

    private function assertInside(string $root, string $path, string $item, string $pagePath): string
    {
        $real = realpath($path);
        if ($real === false || ! FilesystemPath::isWithin(FilesystemPath::normalize($real), $root)) {
            throw new PortableConfigurationException('DOCUMENTATION_PAGE_SOURCE_UNSAFE', "Source [$item] of page [$pagePath] resolves outside its root.");
        }

        return FilesystemPath::normalize($real);
    }

    /**
     * Root name => real directory, or null when the directory does not exist
     * (its files are reported missing). The unnamed root '' is the site.
     *
     * @param  array<mixed>  $configured
     * @param  list<array<string,string>>  $diagnostics
     * @return array<string,?string>
     */
    private function roots(string $siteRoot, array $configured, string $id, array &$diagnostics): array
    {
        $roots = ['' => FilesystemPath::normalize((string) realpath($siteRoot))];
        ksort($configured, SORT_STRING);
        foreach ($configured as $name => $path) {
            $name = (string) $name;
            $path = (string) $path;
            $absolute = FilesystemPath::isAbsolute($path) ? $path : $siteRoot . '/' . $path;
            $real = realpath($absolute);
            if ($real === false || ! is_dir($real)) {
                $roots[$name] = null;
                $diagnostics[] = [
                    'code' => 'DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING',
                    'severity' => 'warning',
                    'source' => $id,
                    'message' => "Root [$name] directory [$path] does not exist; files declared under it are reported missing.",
                ];

                continue;
            }
            $roots[$name] = FilesystemPath::normalize($real);
        }

        return $roots;
    }
}
