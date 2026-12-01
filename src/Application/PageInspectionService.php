<?php

declare(strict_types=1);

namespace Simai\Docara\Application;

use Simai\Docara\Authoring\AuthoringContract;
use Simai\Docara\Authoring\AuthoringProfileRegistry;
use Simai\Docara\Authoring\PageTemplateCheck;
use Simai\Docara\ComponentCatalog\ParameterDeprecation;
use Simai\Docara\Content\FrontMatterDocument;
use Simai\Docara\Content\FrontMatterParser;
use Simai\Docara\Content\PageSource;
use Simai\Docara\Content\PageSourceLocator;
use Simai\Docara\Declarative\Smart\SmartComponentGateway;
use Simai\Docara\Document\MarkdownCompiler;
use Simai\Docara\Documentation\DocumentationStatusService;
use Simai\Docara\Framework\FrameworkLock;
use Simai\Docara\I18n\LocaleRegistry;
use Simai\Docara\I18n\LocaleRoutingPolicy;
use Simai\Docara\I18n\LocaleUrlProjector;
use Simai\Docara\Markdown\ParameterDeprecationScanner;
use Simai\Docara\Markdown\PreservedBlocks;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Portable\PortableConfigurationLoader;
use Simai\Docara\PortableSite\ExamplePreviewPolicy;
use Simai\Docara\PortableSite\PageBuilder;
use Simai\Docara\PortableSite\PortableMarkdownRenderer;
use Simai\Docara\PortableSite\ProjectExampleRepository;
use Simai\Docara\Smart\Runtime\ProjectSmartRuntime;

final readonly class PageInspectionService
{
    /** @return list<array<string, mixed>> */
    public function list(string $root): array
    {
        $runtime = ProjectRuntime::load($root);
        $contract = AuthoringContract::load($runtime->root);
        $items = [];
        foreach ($this->sources($runtime) as $source) {
            $raw = (string) file_get_contents($runtime->root . '/' . $source->path);
            $document = (new FrontMatterParser)->parse($raw, $source->path);
            $contentRoot = LocaleRegistry::fromSite($runtime->site)->get($source->locale)->contentRoot;
            $relative = substr($source->path, strlen($contentRoot) + 1);
            ['resolution' => $resolution, 'template' => $template, 'diagnostics' => $diagnostics] = $this->structure($contract, $relative, $document, $source);
            $route = $this->publicRoute($runtime, $source);
            $items[] = [
                'id' => $route,
                'kind' => 'page',
                'source' => $source->path,
                'locale' => $source->locale,
                'route' => $route,
                'profile' => $resolution['profile'],
                'profile_source' => $resolution['source'],
                'status' => $diagnostics === [] ? 'current' : 'needs_attention',
            ];
        }

        return $items;
    }

    /**
     * Every page source with its public route, front matter, Markdown body
     * and the structural profile checks, without compiling the Markdown.
     * The quality report and the review packet read pages through this.
     *
     * @return list<array{route:string,source:string,relative:string,locale:string,front_matter:array<string,mixed>,markdown:string,profile:?string,profile_source:string,profile_reason:?string,profile_missing:list<string>,template:?string,template_findings:list<array<string,mixed>>,draft:bool}>
     */
    public function profileReport(string $root): array
    {
        $runtime = ProjectRuntime::load($root);
        $contract = AuthoringContract::load($runtime->root);
        $locales = LocaleRegistry::fromSite($runtime->site);
        $pages = [];
        foreach ($this->sources($runtime) as $source) {
            $document = (new FrontMatterParser)->parse((string) file_get_contents($runtime->root . '/' . $source->path), $source->path);
            $relative = substr($source->path, strlen($locales->get($source->locale)->contentRoot) + 1);
            ['resolution' => $resolution, 'template' => $template, 'diagnostics' => $diagnostics] = $this->structure($contract, $relative, $document, $source);
            $missing = [];
            $templateFindings = [];
            foreach ($diagnostics as $diagnostic) {
                if (preg_match('/^PAGE_PROFILE_(.+)_MISSING$/', (string) $diagnostic['code'], $match) === 1) {
                    $missing[] = strtolower($match[1]);
                } elseif (str_starts_with((string) $diagnostic['code'], 'PAGE_TEMPLATE_') && ($diagnostic['severity'] ?? null) === 'warning') {
                    $templateFindings[] = $diagnostic;
                }
            }
            $pages[] = [
                'route' => $this->publicRoute($runtime, $source),
                'source' => $source->path,
                'relative' => $relative,
                'locale' => $source->locale,
                'front_matter' => $document->metadata,
                'markdown' => $document->markdown,
                'profile' => $resolution['profile'],
                'profile_source' => $resolution['source'],
                'profile_reason' => $resolution['reason'] ?? null,
                'profile_missing' => $missing,
                'template' => $template['template'],
                'template_findings' => $templateFindings,
                'draft' => ($document->metadata['draft'] ?? false) === true,
            ];
        }

        return $pages;
    }

    /** @return array<string, mixed> */
    public function inspect(string $root, string $route): array
    {
        $runtime = ProjectRuntime::load($root);
        $contract = AuthoringContract::load($runtime->root);
        foreach ($this->sources($runtime) as $source) {
            $public = $this->publicRoute($runtime, $source);
            if ($route === $public || trim($route, '/') === trim($public, '/')) {
                return $this->inspectSource($runtime, $contract, $source, true);
            }
        }
        throw new PortableConfigurationException('PAGE_ROUTE_UNKNOWN', "No Markdown page owns route [$route].");
    }

    /**
     * Pages that still use former component parameter names or values, for
     * the build's one-line summary.
     *
     * @return array{uses:int, pages:list<string>}
     */
    public function parameterDeprecations(string $root): array
    {
        $runtime = ProjectRuntime::load($root);
        $uses = 0;
        $pages = [];
        foreach ($this->sources($runtime) as $source) {
            $found = count((new ParameterDeprecationScanner)->scan((string) file_get_contents($runtime->root . '/' . $source->path)));
            if ($found > 0) {
                $uses += $found;
                $pages[] = $this->publicRoute($runtime, $source);
            }
        }

        return ['uses' => $uses, 'pages' => $pages];
    }

    /**
     * Pages that keep :::preserved blocks, for the build's one-line summary.
     *
     * @return array{blocks:int, pages:list<string>}
     */
    public function preservedBlocks(string $root): array
    {
        $runtime = ProjectRuntime::load($root);
        $blocks = 0;
        $pages = [];
        foreach ($this->sources($runtime) as $source) {
            $found = count(PreservedBlocks::scan((string) file_get_contents($runtime->root . '/' . $source->path)));
            if ($found > 0) {
                $blocks += $found;
                $pages[] = $this->publicRoute($runtime, $source);
            }
        }

        return ['blocks' => $blocks, 'pages' => $pages];
    }

    /** @return list<array<string, mixed>> */
    public function validateAll(string $root): array
    {
        $runtime = ProjectRuntime::load($root);
        $contract = AuthoringContract::load($runtime->root);
        $checks = [];
        $sources = $this->sources($runtime);
        $routeSet = [];
        foreach ($sources as $candidate) {
            $routeSet[$this->publicRoute($runtime, $candidate)] = true;
        }
        $frameworkPath = (string) ($runtime->site['framework_lock'] ?? '');
        if ($frameworkPath === '') {
            throw new PortableConfigurationException('FRAMEWORK_LOCK_PATH_INVALID', 'Page validation requires the configured Framework lock.');
        }
        $framework = FrameworkLock::fromJsonFile($runtime->root . '/' . ltrim($frameworkPath, '/'))->toArray();
        $project = ProjectSmartRuntime::fromSite($runtime->root, $runtime->site, $framework);
        $compiler = new MarkdownCompiler(smarts: $project?->gateway ?? SmartComponentGateway::bundled($framework));
        $exampleRepository = new ProjectExampleRepository($runtime->root, (string) ($runtime->site['base_url'] ?? '/'), LocaleRegistry::fromSite($runtime->site));
        foreach ($sources as $source) {
            $raw = (string) file_get_contents($runtime->root . '/' . $source->path);
            $document = (new FrontMatterParser)->parse($raw, $source->path);
            $contentRoot = LocaleRegistry::fromSite($runtime->site)->get($source->locale)->contentRoot;
            $relative = substr($source->path, strlen($contentRoot) + 1);
            ['resolution' => $resolution, 'template' => $template, 'diagnostics' => $diagnostics] = $this->structure($contract, $relative, $document, $source);
            $compiler->compile($this->compiledMarkdown($document), $source->path);
            foreach ($this->examples($runtime, $source, $document->markdown) as $example) {
                if ($example['mode'] === 'reusable') {
                    $exampleRepository->load($example['id'], $source->path);
                }
            }
            array_push($diagnostics, ...$this->technicalDiagnostics(
                $runtime,
                $source,
                $document->markdown,
                $this->links($document->markdown),
                $routeSet,
            ));
            array_push($diagnostics, ...$this->deprecationDiagnostics($raw));
            array_push($diagnostics, ...$this->preservedDiagnostics($raw));
            $route = $this->publicRoute($runtime, $source);
            foreach ($diagnostics as $diagnostic) {
                $checks[] = $diagnostic + ['subject' => $route];
            }
            $checks[] = ['code' => 'PAGE_MARKDOWN_VALID', 'status' => 'pass', 'subject' => $route];
        }

        return $checks;
    }

    /** @return list<PageSource> */
    private function sources(ProjectRuntime $runtime): array
    {
        $locales = LocaleRegistry::fromSite($runtime->site);
        $locator = new PageSourceLocator($runtime->root, $locales);
        $sources = [];
        foreach ($locales->all() as $locale => $_definition) {
            array_push($sources, ...$locator->forLocale($locale));
        }
        usort($sources, fn (PageSource $a, PageSource $b): int => strcmp($this->publicRoute($runtime, $a), $this->publicRoute($runtime, $b)));

        return $sources;
    }

    /** @return array<string, mixed> */
    /** @param array<string, true>|null $routeSet */
    private function inspectSource(
        ProjectRuntime $runtime,
        AuthoringContract $contract,
        PageSource $source,
        bool $full,
        ?array $routeSet = null,
        bool $resolveSettings = true,
        bool $includeRelations = true,
    ): array {
        $absolute = $runtime->root . '/' . $source->path;
        $raw = (string) file_get_contents($absolute);
        $document = (new FrontMatterParser)->parse($raw, $source->path);
        $relative = substr($source->path, strlen(LocaleRegistry::fromSite($runtime->site)->get($source->locale)->contentRoot) + 1);
        ['resolution' => $resolution, 'template' => $template, 'diagnostics' => $diagnostics] = $this->structure($contract, $relative, $document, $source);
        $route = $this->publicRoute($runtime, $source);
        $components = $this->components($document->markdown);
        $examples = $this->examples($runtime, $source, $document->markdown);
        $links = $this->links($document->markdown);
        if ($full) {
            $this->compileMarkdown($runtime, $source, $this->compiledMarkdown($document));
            foreach ($examples as $example) {
                if ($example['mode'] === 'reusable') {
                    (new ProjectExampleRepository($runtime->root, (string) ($runtime->site['base_url'] ?? '/'), LocaleRegistry::fromSite($runtime->site)))->load($example['id'], $source->path);
                }
            }
            array_push($diagnostics, ...$this->technicalDiagnostics($runtime, $source, $document->markdown, $links, $routeSet));
            array_push($diagnostics, ...$this->deprecationDiagnostics($raw));
            array_push($diagnostics, ...$this->preservedDiagnostics($raw));
        }
        $profile = $resolution['profile'] === null ? null : (new AuthoringProfileRegistry)->all()[$resolution['profile']];
        $resolved = $resolveSettings ? (new PortableConfigurationLoader($runtime->root))->resolve($source->path) : null;
        $translation = $full && $includeRelations
            ? $this->translationRelation($runtime, $source, $document->metadata['translation_key'] ?? null)
            : ['key' => $document->metadata['translation_key'] ?? null, 'source_locale' => $this->translationSourceLocale($runtime, $source), 'peers' => []];
        $data = [
            'schema' => 'docara.page_inspection.v1',
            'source' => ['path' => $source->path, 'sha256' => hash('sha256', str_replace(["\r\n", "\r"], "\n", $raw))],
            'locale' => $source->locale,
            'route' => $route,
            'front_matter' => $document->metadata,
            'effective_settings' => ['configuration' => $resolved?->configuration, 'page_sidecar' => $this->sidecar($runtime->root, $source->path)],
            'profile' => ['id' => $resolution['profile'], 'source' => $resolution['source'], 'definition' => $profile, 'review_status' => $profile === null ? 'not_configured' : 'review_required']
                + (isset($resolution['reason']) ? ['inferred_from' => $resolution['reason']] : []),
            'template' => ['id' => $template['template'], 'source' => $template['source'], 'definition' => $template['template'] === null ? null : $contract->templates[$template['template']]],
            'components' => $components,
            'examples' => $examples,
            'links' => $links,
            'translation' => $translation,
            'locks' => $this->locks($runtime),
            'revisions' => ['repository_head' => $this->gitHead($runtime->root), 'engine' => $runtime->provenance()['engine_revision']],
            'hashes' => ['markdown' => hash('sha256', $document->markdown), 'authoring_contract' => $contract->sha256],
            'provenance' => ['profile_rule_matches' => $resolution['matches'], 'content_root_relative_path' => $relative, 'effective_settings' => $resolved?->provenance ?? []],
            'diagnostics' => $diagnostics,
        ];
        $data['documentation'] = $this->documentationRelation($runtime, $route, $full && $includeRelations);
        if (! $full) {
            unset($data['effective_settings']['configuration']);
        }

        return $data;
    }

    private function publicRoute(ProjectRuntime $runtime, PageSource $source): string
    {
        $locales = LocaleRegistry::fromSite($runtime->site);
        $policy = LocaleRoutingPolicy::fromSite($runtime->site, $locales);

        return (new LocaleUrlProjector((string) ($runtime->site['base_url'] ?? '/'), $locales, $policy))->page($source->locale, $source->route)['url'];
    }

    /** @return array<string, int|bool> */
    private function facts(string $markdown): array
    {
        $structural = preg_replace('/^```[^\n]*\n.*?^```\s*$/ms', '', $markdown) ?? $markdown;
        preg_match_all('/^#\s+\S.*$/m', $structural, $h1);
        preg_match_all('/^##\s+\S.*$/m', $structural, $h2);
        preg_match_all('/^\s*\d+[.)]\s+\S/m', $structural, $ordered);
        preg_match_all('/^\s*[-*+]\s+\S/m', $structural, $unordered);
        preg_match_all('/^\|.*\|\s*$/m', $structural, $tables);
        preg_match_all('/^```/m', $markdown, $fences);
        preg_match_all('/^:::[a-z_][a-z0-9_]*/mi', $structural, $directives);
        preg_match_all('/\[[^]]+](?:\([^)]*\)|\[[^]]*])/', $structural, $links);
        $body = preg_replace('/^#.*$/m', '', $structural) ?? $structural;

        return [
            'h1' => count($h1[0]), 'h2' => count($h2[0]), 'ordered_steps' => count($ordered[0]),
            'lists' => count($ordered[0]) + count($unordered[0]), 'tables' => count($tables[0]),
            'code_blocks' => intdiv(count($fences[0]), 2), 'directives' => count($directives[0]),
            'links' => count($links[0]), 'has_introduction' => trim($body) !== '',
        ];
    }

    /**
     * The page's profile and template with their structural checks.
     *
     * @return array{resolution:array{profile:?string,source:string,matches:list<array<string,string>>,reason?:string},template:array{template:?string,source:string},diagnostics:list<array<string,mixed>>}
     */
    private function structure(AuthoringContract $contract, string $relative, FrontMatterDocument $document, PageSource $source): array
    {
        $metadata = $document->metadata;
        $template = $contract->resolveTemplate($relative, is_string($metadata['template'] ?? null) ? $metadata['template'] : null);
        $resolution = $contract->resolve(
            $relative,
            is_string($metadata['profile'] ?? null) ? $metadata['profile'] : null,
            $document->markdown,
            $template['template'],
        );
        $diagnostics = $this->profileDiagnostics(
            $resolution,
            $this->facts($document->markdown),
            $contract->present || isset($metadata['profile']),
        );
        if ($template['template'] !== null) {
            $omit = $metadata['template_omit'] ?? [];
            $sections = array_column($contract->templates[$template['template']]['sections'], 'id');
            if (! is_array($omit) || ! array_is_list($omit) || array_diff($omit, $sections) !== [] || count(array_filter($omit, 'is_string')) !== count($omit)) {
                throw new PortableConfigurationException('AUTHORING_TEMPLATE_OMIT_INVALID', "template_omit in [{$source->path}] must list section ids of template [{$template['template']}].");
            }
            array_push($diagnostics, ...(new PageTemplateCheck)->check(
                $template['template'],
                $contract->templates[$template['template']],
                $document->markdown,
                $source->locale,
                $omit,
                $source->path,
            ));
        }

        return ['resolution' => $resolution, 'template' => $template, 'diagnostics' => $diagnostics];
    }

    /**
     * Structural checks of the resolved profile. For an inferred profile the
     * checks are advice: they carry severity "advisory" so the build summary
     * does not count them, and a PAGE_PROFILE_INFERRED item names the guess.
     *
     * @param  array{profile:?string,source:string,reason?:string}  $resolution
     * @param  array<string, int|bool>  $facts
     * @return list<array<string, mixed>>
     */
    private function profileDiagnostics(array $resolution, array $facts, bool $enabled): array
    {
        $profile = $resolution['profile'];
        if (! $enabled || $profile === null) {
            return [];
        }
        $inferred = $resolution['source'] === 'inferred';
        $requirements = [
            'one_h1' => $facts['h1'] === 1,
            'introduction' => $facts['has_introduction'] === true,
            'multiple_sections' => $facts['h2'] >= 2,
            'main_material' => $facts['h2'] >= 1,
            'ordered_steps' => $facts['ordered_steps'] >= 2,
            'structured_reference' => $facts['tables'] + $facts['lists'] + $facts['code_blocks'] + $facts['directives'] >= 1,
            'action' => $facts['links'] + $facts['directives'] >= 1,
        ];
        $diagnostics = [];
        if ($inferred) {
            $diagnostics[] = ['code' => 'PAGE_PROFILE_INFERRED', 'status' => 'review_required', 'severity' => 'advisory', 'profile' => $profile, 'reason' => $resolution['reason'] ?? 'fallback'];
        }
        foreach ((new AuthoringProfileRegistry)->all()[$profile]['structural_signals'] as $signal) {
            if (($requirements[$signal] ?? true) !== true) {
                $diagnostics[] = ['code' => 'PAGE_PROFILE_' . strtoupper($signal) . '_MISSING', 'status' => 'not_declared', 'severity' => $inferred ? 'advisory' : 'warning']
                    + ($inferred ? ['profile_source' => 'inferred'] : []);
            }
        }
        $diagnostics[] = ['code' => 'PAGE_EDITORIAL_REVIEW_REQUIRED', 'status' => 'review_required', 'severity' => 'advisory'];

        return $diagnostics;
    }

    /** @return list<array{id:string,docs_ref:?string}> */
    private function components(string $markdown): array
    {
        $markdown = $this->withoutFencedCode($markdown);
        preg_match_all('/^:::([a-z_][a-z0-9_]*)/mi', $markdown, $matches);
        $ids = array_values(array_unique(array_map(static fn (string $name): string => 'docara.' . $name, $matches[1] ?? [])));
        sort($ids, SORT_STRING);

        return array_map(fn (string $id): array => ['id' => $id, 'docs_ref' => $this->docsRef($id)], $ids);
    }

    private function docsRef(string $id): ?string
    {
        foreach (glob(dirname(__DIR__, 2) . '/resources/component-catalog/*/*.json') ?: [] as $path) {
            $record = json_decode((string) file_get_contents($path), true);
            if (($record['id'] ?? null) === $id) {
                return is_string($record['docs_ref'] ?? null) ? $record['docs_ref'] : null;
            }
        }

        return null;
    }

    /** @return list<array{id:string,mode:string,requested_preview:string,resolved_preview:string,reason:string}> */
    private function examples(ProjectRuntime $runtime, PageSource $source, string $markdown): array
    {
        return (new PortableMarkdownRenderer(
            projectExamples: new ProjectExampleRepository(
                $runtime->root,
                (string) ($runtime->site['base_url'] ?? '/'),
                LocaleRegistry::fromSite($runtime->site),
            ),
            examplePreviewPolicy: $this->examplePreviewPolicy($runtime),
        ))->examplePreviews(
            $markdown,
            $runtime->root,
            $runtime->root . '/' . $source->path,
        );
    }

    /**
     * Inspection resolves example previews with the same Framework lock the
     * build uses, so `inspect` reports the preview mode the build will emit.
     */
    private function examplePreviewPolicy(ProjectRuntime $runtime): ExamplePreviewPolicy
    {
        $frameworkPath = (string) ($runtime->site['framework_lock'] ?? '');
        $lockPath = $runtime->root . '/' . ltrim($frameworkPath, '/');
        if ($frameworkPath === '' || ! is_file($lockPath)) {
            return new ExamplePreviewPolicy;
        }

        return ExamplePreviewPolicy::fromFrameworkLock(FrameworkLock::fromJsonFile($lockPath)->toArray());
    }

    /** @return list<array{url:string}> */
    private function links(string $markdown): array
    {
        $markdown = $this->withoutCode($markdown);
        preg_match_all('/\[[^]]+]\(([^)]+)\)/', $markdown, $matches);

        return array_map(static fn (string $url): array => ['url' => $url], array_values(array_unique($matches[1] ?? [])));
    }

    private function withoutFencedCode(string $markdown): string
    {
        return preg_replace('/^(?:`{3,}|~{3,}).*?^(?:`{3,}|~{3,})\h*$/ms', '', $markdown) ?? $markdown;
    }

    /**
     * Markdown without fenced code and code spans: a link written as code,
     * such as `![Scheme](/ru/guide/scheme.png)` in prose, is an example and
     * not a link of the page.
     */
    private function withoutCode(string $markdown): string
    {
        $markdown = $this->withoutFencedCode($markdown);

        return preg_replace('/(?<!`)(`+)(?!`).+?(?<!`)\1(?!`)/s', '', $markdown) ?? $markdown;
    }

    /** @param list<array{url:string}> $links @return list<array<string, mixed>> */
    private function technicalDiagnostics(ProjectRuntime $runtime, PageSource $source, string $markdown, array $links, ?array $routeSet = null): array
    {
        $diagnostics = [];
        if ($routeSet === null) {
            $routeSet = [];
            foreach ($this->sources($runtime) as $candidate) {
                $routeSet[$this->publicRoute($runtime, $candidate)] = true;
            }
        }
        $locale = LocaleRegistry::fromSite($runtime->site)->get($source->locale);
        foreach ($links as $link) {
            $url = $link['url'];
            if (! str_starts_with($url, '/') || str_starts_with($url, '//')) {
                continue;
            }
            $path = preg_replace('/[?#].*$/', '', $url) ?: '/';
            $localized = '/' . implode('/', array_filter([$locale->publicPrefix, trim($path, '/')])) . '/';
            $localized = preg_replace('#/+#', '/', $localized) ?: '/';
            $publicPrefix = trim($locale->publicPrefix, '/');
            $pathRelative = ltrim($path, '/');
            $localeRelative = $publicPrefix !== '' && str_starts_with($pathRelative, $publicPrefix . '/')
                ? substr($pathRelative, strlen($publicPrefix) + 1)
                : null;
            $localeAsset = is_string($localeRelative)
                ? $runtime->root . '/' . trim($locale->contentRoot, '/') . '/' . $localeRelative
                : null;
            if (! isset($routeSet[$path])
                && ! isset($routeSet[$localized])
                && ! is_file($runtime->root . '/' . $pathRelative)
                && (! is_string($localeAsset) || ! is_file($localeAsset))
            ) {
                $diagnostics[] = ['code' => 'PAGE_LINK_TARGET_MISSING', 'status' => 'error', 'severity' => 'error', 'url' => $url];
            }
        }
        preg_match_all('/!\[[^]]*]\(([^)]+)\)/', $this->withoutCode($markdown), $images);
        foreach ($images[1] ?? [] as $asset) {
            if (str_contains($asset, '://') || str_starts_with($asset, 'data:') || str_starts_with($asset, '/')) {
                continue;
            }
            $asset = preg_replace('/[?#].*$/', '', $asset) ?: '';
            $path = dirname($runtime->root . '/' . $source->path) . '/' . $asset;
            $publicAsset = $runtime->root . '/' . (preg_replace('#^(?:\.\./)+#', '', $asset) ?: $asset);
            if ($asset !== '' && ! is_file($path) && ! is_file($publicAsset)) {
                $diagnostics[] = ['code' => 'PAGE_ASSET_MISSING', 'status' => 'error', 'severity' => 'error', 'path' => $asset];
            }
        }

        return $diagnostics;
    }

    /**
     * Former component parameter names and values the page still uses. The
     * page renders the same, so these are warnings for the author, never
     * errors; each one names the line and the replacement.
     *
     * @return list<array<string, mixed>>
     */
    private function deprecationDiagnostics(string $raw): array
    {
        $diagnostics = [];
        foreach ((new ParameterDeprecationScanner)->scan($raw) as $found) {
            $deprecation = $found['deprecation'];
            $diagnostics[] = [
                'code' => ParameterDeprecation::CODE,
                'status' => 'review_required',
                'severity' => 'warning',
                'line' => $found['line'],
                'message' => $deprecation->message(),
            ] + $deprecation->toArray();
        }

        return $diagnostics;
    }

    /**
     * Each :::preserved block on the page. The build drops the block, so its
     * text is not on the site; the warning makes sure that is intended.
     *
     * @return list<array<string, mixed>>
     */
    private function preservedDiagnostics(string $raw): array
    {
        return array_map(
            static fn (int $line): array => [
                'code' => PreservedBlocks::CODE,
                'status' => 'review_required',
                'severity' => 'warning',
                'line' => $line,
                'message' => "Block [preserved] at line [$line] is kept in the source and not shown on the built page. Remove the block or move its text out of it to publish the text.",
            ],
            PreservedBlocks::scan($raw),
        );
    }

    /**
     * The Markdown the build compiles for a page. A Composition Recipe page
     * keeps its body empty (the build refuses one with content) and compiles
     * the same placeholder the build does; checking its empty body against
     * the Document IR compiler failed every validation from that page on.
     */
    private function compiledMarkdown(FrontMatterDocument $document): string
    {
        return is_string($document->metadata['composition_recipe'] ?? null) && trim($document->markdown) === ''
            ? PageBuilder::RECIPE_PAGE_MARKDOWN
            : $document->markdown;
    }

    private function compileMarkdown(ProjectRuntime $runtime, PageSource $source, string $markdown): void
    {
        $frameworkPath = (string) ($runtime->site['framework_lock'] ?? '');
        if ($frameworkPath === '') {
            throw new PortableConfigurationException('FRAMEWORK_LOCK_PATH_INVALID', 'Page validation requires the configured Framework lock.');
        }
        $framework = FrameworkLock::fromJsonFile($runtime->root . '/' . ltrim($frameworkPath, '/'))->toArray();
        $project = ProjectSmartRuntime::fromSite($runtime->root, $runtime->site, $framework);
        $gateway = $project?->gateway ?? SmartComponentGateway::bundled($framework);
        (new MarkdownCompiler(smarts: $gateway))->compile($markdown, $source->path);
    }

    /** @return array{path:string,sha256:string}|null */
    private function sidecar(string $root, string $source): ?array
    {
        $path = preg_replace('/(?:\/index)?\.md$/', '.page.json', $source) ?: '';
        if ($path === '' || ! is_file($root . '/' . $path)) {
            return null;
        }

        return ['path' => $path, 'sha256' => hash_file('sha256', $root . '/' . $path) ?: 'unavailable'];
    }

    /** @return array{key:mixed,source_locale:string,peers:list<array{locale:string,path:string,route:string}>} */
    private function translationRelation(ProjectRuntime $runtime, PageSource $source, mixed $key): array
    {
        $sourceLocale = $this->translationSourceLocale($runtime, $source);
        $currentRelative = $this->contentRelativePath($runtime, $source);
        $peers = [];
        foreach ($this->sources($runtime) as $candidate) {
            if ($candidate->path === $source->path) {
                continue;
            }
            $candidateRaw = (string) file_get_contents($runtime->root . '/' . $candidate->path);
            $candidateDocument = (new FrontMatterParser)->parse($candidateRaw, $candidate->path);
            $candidateKey = $candidateDocument->metadata['translation_key'] ?? null;
            $sameKey = is_string($key) && $key !== '' && $candidateKey === $key;
            if (! $sameKey && $this->contentRelativePath($runtime, $candidate) !== $currentRelative) {
                continue;
            }
            $peers[] = ['locale' => $candidate->locale, 'path' => $candidate->path, 'route' => $this->publicRoute($runtime, $candidate)];
        }
        usort($peers, static fn (array $a, array $b): int => strcmp($a['locale'] . $a['path'], $b['locale'] . $b['path']));

        return ['key' => $key, 'source_locale' => $sourceLocale, 'peers' => $peers];
    }

    private function translationSourceLocale(ProjectRuntime $runtime, PageSource $source): string
    {
        $tracking = is_array($runtime->site['translation_tracking'] ?? null) ? $runtime->site['translation_tracking'] : [];

        return (string) ($tracking['source_locale'] ?? $runtime->site['default_locale'] ?? $source->locale);
    }

    private function contentRelativePath(ProjectRuntime $runtime, PageSource $source): string
    {
        $contentRoot = LocaleRegistry::fromSite($runtime->site)->get($source->locale)->contentRoot;

        return substr($source->path, strlen($contentRoot) + 1);
    }

    /** @return array<string, array{path:string,sha256:string}|null> */
    private function locks(ProjectRuntime $runtime): array
    {
        $translationTracking = is_array($runtime->site['translation_tracking'] ?? null) ? $runtime->site['translation_tracking'] : [];
        $documentationTracking = is_array($runtime->site['documentation_tracking'] ?? null) ? $runtime->site['documentation_tracking'] : [];

        return [
            'framework' => $this->lockDescriptor($runtime->root, (string) ($runtime->site['framework_lock'] ?? '')),
            'translations' => $this->lockDescriptor($runtime->root, (string) ($translationTracking['lock_file'] ?? '')),
            'documentation' => $this->lockDescriptor($runtime->root, (string) ($documentationTracking['lock_file'] ?? '')),
            'composer' => $this->lockDescriptor($runtime->root, 'composer.lock'),
        ];
    }

    /** @return array{enabled:bool,source_locale:?string,relations:list<array<string,mixed>>} */
    private function documentationRelation(ProjectRuntime $runtime, string $route, bool $full): array
    {
        $tracking = is_array($runtime->site['documentation_tracking'] ?? null) ? $runtime->site['documentation_tracking'] : [];
        if (($tracking['enabled'] ?? false) !== true || ! $full) {
            return ['enabled' => ($tracking['enabled'] ?? false) === true, 'source_locale' => $tracking['source_locale'] ?? null, 'relations' => []];
        }
        $relations = array_values(array_filter(
            (new DocumentationStatusService)->report($runtime->root)['items'],
            static fn (array $item): bool => isset($item['route']) && trim((string) $item['route'], '/') === trim($route, '/'),
        ));

        return ['enabled' => true, 'source_locale' => $tracking['source_locale'], 'relations' => $relations];
    }

    /** @return array{path:string,sha256:string}|null */
    private function lockDescriptor(string $root, string $relative): ?array
    {
        if ($relative === '' || str_starts_with($relative, '/') || str_contains($relative, '..')) {
            return null;
        }
        $absolute = $root . '/' . $relative;
        if (! is_file($absolute) || is_link($absolute)) {
            return null;
        }

        return ['path' => $relative, 'sha256' => hash_file('sha256', $absolute) ?: 'unavailable'];
    }

    private function gitHead(string $root): ?string
    {
        $directory = realpath($root);
        while (is_string($directory)) {
            $git = $directory . '/.git';
            if (is_dir($git)) {
                return $this->gitHeadFromDirectory($git);
            }
            if (is_file($git) && ! is_link($git)) {
                $pointer = trim((string) @file_get_contents($git));
                if (str_starts_with($pointer, 'gitdir: ')) {
                    $target = trim(substr($pointer, 8));
                    $gitDirectory = realpath(str_starts_with($target, '/') ? $target : $directory . '/' . $target);
                    if (is_string($gitDirectory) && is_dir($gitDirectory)) {
                        return $this->gitHeadFromDirectory($gitDirectory);
                    }
                }
            }
            $parent = dirname($directory);
            if ($parent === $directory) {
                break;
            }
            $directory = $parent;
        }

        return null;
    }

    private function gitHeadFromDirectory(string $git): ?string
    {
        $head = @file_get_contents($git . '/HEAD');
        if (! is_string($head)) {
            return null;
        }
        $head = trim($head);
        if (str_starts_with($head, 'ref: ')) {
            $ref = trim(substr($head, 5));
            $gitDirectories = [$git];
            $commonDirectory = @file_get_contents($git . '/commondir');
            if (is_string($commonDirectory)) {
                $common = realpath($git . '/' . trim($commonDirectory));
                if (is_string($common) && is_dir($common)) {
                    $gitDirectories[] = $common;
                }
            }
            foreach ($gitDirectories as $directory) {
                $value = @file_get_contents($directory . '/' . $ref);
                if (is_string($value) && preg_match('/^[a-f0-9]{40}$/D', trim($value)) === 1) {
                    return trim($value);
                }
                $packed = @file_get_contents($directory . '/packed-refs');
                if (is_string($packed) && preg_match('/^([a-f0-9]{40})\s+' . preg_quote($ref, '/') . '$/m', $packed, $match) === 1) {
                    return $match[1];
                }
            }

            return null;
        }

        return preg_match('/^[a-f0-9]{40}$/D', $head) === 1 ? $head : null;
    }
}
