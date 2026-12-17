<?php

declare(strict_types=1);

namespace Simai\Docara\PortableSite;

use Illuminate\Support\Collection;
use JsonException;
use Simai\Docara\Application\DesignAtlasService;
use Simai\Docara\ComponentCatalog\EffectiveComponentCatalogBuilder;
use Simai\Docara\Content\PageSource;
use Simai\Docara\Content\PageSourceLocator;
use Simai\Docara\Declarative\Binding\BindingRegistry;
use Simai\Docara\Declarative\Composition\PageCompositionContext;
use Simai\Docara\Declarative\Composition\Recipe\FileRecipeCompiler;
use Simai\Docara\Declarative\Composition\Recipe\ResolvedPlanRecipeBridge;
use Simai\Docara\Declarative\DeclarativePipeline;
use Simai\Docara\Declarative\Definition\DefinitionRepository;
use Simai\Docara\Declarative\Rendering\RenderArtifact;
use Simai\Docara\Declarative\Rendering\SmartRenderer;
use Simai\Docara\Declarative\Rendering\TrustedTemplateRegistry;
use Simai\Docara\Declarative\Smart\CompositeSmartPlanResolver;
use Simai\Docara\Declarative\Smart\SmartComponentGateway;
use Simai\Docara\Design\Registry\DesignRegistry;
use Simai\Docara\Document\DocumentIr;
use Simai\Docara\Documentation\DocumentationStatusService;
use Simai\Docara\Documentation\FrameworkLinkageService;
use Simai\Docara\File\Filesystem;
use Simai\Docara\Framework\FrameworkAssetPlan;
use Simai\Docara\Framework\FrameworkComponentRuntime;
use Simai\Docara\Framework\FrameworkLock;
use Simai\Docara\Framework\FrameworkManifestRepository;
use Simai\Docara\Framework\FrameworkPortableAssetProjection;
use Simai\Docara\Framework\FrameworkThemePalette;
use Simai\Docara\I18n\ContentLanguageRepository;
use Simai\Docara\I18n\LocaleInternalLinkProjector;
use Simai\Docara\I18n\LocaleMissingPagePolicy;
use Simai\Docara\I18n\LocaleRegistry;
use Simai\Docara\I18n\LocaleRoutingPolicy;
use Simai\Docara\I18n\LocaleUrlProjector;
use Simai\Docara\I18n\TranslationPublicationGate;
use Simai\Docara\I18n\TranslationStatusService;
use Simai\Docara\I18n\Translator;
use Simai\Docara\I18n\UiCopy;
use Simai\Docara\Markdown\PreservedBlocks;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\ConfigurationDefaults;
use Simai\Docara\Portable\FilesystemPath;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Portable\PortableConfigurationLoader;
use Simai\Docara\Portable\ResolvedPagePlan;
use Simai\Docara\Portable\SchemaRepository;
use Simai\Docara\Preferences\ReaderPreferenceCompiler;
use Simai\Docara\Smart\Runtime\ProjectSmartRuntime;
use Simai\Docara\Smart\SmartRegistry;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final readonly class PortableSiteBuilder
{
    /** The file beside a build folder that one build at a time holds. */
    public const BUILD_LOCK_SUFFIX = '.docara-lock';

    private PortablePagePublisher $publisher;

    private PageBuilder $pageBuilder;

    private ?\Closure $observer;

    private bool $publisherInjected;

    private bool $pageBuilderInjected;

    private ?FileRecipeCompiler $recipeCompiler;

    public function __construct(
        private Filesystem $files,
        private PortableMarkdownRenderer $markdown,
        ?PortablePagePublisher $publisher = null,
        ?PageBuilder $pageBuilder = null,
        ?\Closure $observer = null,
        ?FileRecipeCompiler $recipeCompiler = null,
    ) {
        $this->publisherInjected = $publisher !== null;
        $this->pageBuilderInjected = $pageBuilder !== null;
        $this->publisher = $publisher ?? new DeclarativePortablePagePublisher;
        $this->pageBuilder = $pageBuilder ?? new PageBuilder($markdown);
        $this->observer = $observer;
        // Resolved when a build starts, so commands that never build do not
        // need Node.js.
        $this->recipeCompiler = $recipeCompiler;
    }

    /**
     * The rendered pages by URL, each with its record from
     * resolved-page-plans.json minus resolved_page_plan and
     * component_runtime, which only the receipt carries.
     *
     * @return Collection<string, array<string, mixed>>
     */
    public function build(
        string $root,
        string $destination,
        ?string $onlyPage = null,
        BuildPurpose $purpose = BuildPurpose::Production,
    ): Collection {
        $buildLock = null;
        try {
            return $this->buildUnderLock($root, $destination, $onlyPage, $purpose, $buildLock);
        } finally {
            // Released explicitly: a caught exception's trace may still hold
            // the handle, so scope alone does not free the lock.
            $this->releaseBuildLock($buildLock);
        }
    }

    /** @return Collection<string, array<string, mixed>> */
    private function buildUnderLock(
        string $root,
        string $destination,
        ?string $onlyPage,
        BuildPurpose $purpose,
        mixed &$buildLock,
    ): Collection {
        // Validate the caller's lexical root before realpath normalization so
        // link, link/ and link/. cannot hide the same symbolic-link root.
        $loader = new PortableConfigurationLoader($root);
        $root = $this->realDirectory($root, 'PORTABLE_ROOT_INVALID');
        $recipeCompiler = $this->recipeCompiler ?? $this->recipeCompilerFromEnvironment();
        if (! $recipeCompiler instanceof FileRecipeCompiler) {
            throw new PortableConfigurationException(
                'COMPOSITION_RECIPE_RUNTIME_REQUIRED',
                'Docara build requires the exact SIMAI Framework Composition Recipe runtime.',
            );
        }
        $site = $this->siteConfiguration($root);
        // Locale state: a planned locale is not built, one in progress only
        // for a preview. Addresses of left-out locales redirect (see below).
        $withheldLocales = LocaleRegistry::fromSite($site)->withheld($purpose === BuildPurpose::Preview);
        $site = LocaleRegistry::visibleSite($site, $purpose === BuildPurpose::Preview);
        $frameworkLock = FrameworkLock::fromJsonFile(
            $root . '/' . ltrim((string) $site['framework_lock'], '/'),
        )->toArray();
        // docara.json `theme`: the pinned Framework's palette makes the site's
        // colours from one colour. Without the setting nothing changes.
        $siteTheme = SiteTheme::fromSite($site);
        $themeStylesheet = $siteTheme === null
            ? null
            : (new FrameworkThemePalette($recipeCompiler->nodeBinary()))->stylesheet($frameworkLock, $siteTheme);
        $projectSmart = ProjectSmartRuntime::fromSite($root, $site, $frameworkLock);
        $smartRegistry = $projectSmart?->registry ?? SmartRegistry::bundled();
        $gateway = $projectSmart?->gateway ?? SmartComponentGateway::bundled($frameworkLock);
        $templates = $projectSmart?->templates ?? new TrustedTemplateRegistry(smarts: $smartRegistry);
        $smartRenderer = $projectSmart?->renderer ?? new SmartRenderer($templates);
        $projectNamespace = is_string($site['smart']['namespace'] ?? null)
            ? $site['smart']['namespace']
            : null;
        $designRegistry = DesignRegistry::bundled($root, $projectNamespace);
        $definitions = new DefinitionRepository(
            smarts: $smartRegistry,
            designs: $designRegistry,
            bindings: BindingRegistry::bundled(),
        );
        $projectExamples = new ProjectExampleRepository($root, (string) ($site['base_url'] ?? '/'), LocaleRegistry::fromSite($site));
        $markdown = new PortableMarkdownRenderer(
            components: $gateway,
            smartRenderer: $smartRenderer,
            projectExamples: $projectExamples,
            examplePreviewPolicy: ExamplePreviewPolicy::fromFrameworkLock($frameworkLock),
        );
        $pageBuilder = $this->pageBuilderInjected
            ? $this->pageBuilder
            : new PageBuilder($markdown, smartRenderer: $smartRenderer);
        $publisher = ! $this->publisherInjected
            ? new DeclarativePortablePagePublisher(
                $templates,
                $smartRegistry,
                composites: new CompositeSmartPlanResolver(smarts: $smartRegistry),
                smartRenderer: $smartRenderer,
            )
            : $this->publisher;
        $explicitLocaleRegistry = is_array($site['locales'] ?? null) && $site['locales'] !== [];
        $localeRegistry = LocaleRegistry::fromSite($site);
        $missingPagePolicy = LocaleMissingPagePolicy::fromSite($site);
        $localeRouting = LocaleRoutingPolicy::fromSite($site, $localeRegistry);
        $localeUrls = new LocaleUrlProjector(
            (string) ($site['base_url'] ?? '/'),
            $localeRegistry,
            $localeRouting,
        );
        $contentLanguages = new ContentLanguageRepository($root);
        // translation_tracking mode publish-current: held-back translations
        // show the source text. Other modes build exactly as before.
        $translationGate = TranslationPublicationGate::fromSite($root, $site);
        // documentation_tracking.strict_sections: a changed or missing page
        // under a strict section stops the build before anything is written.
        $documentationStatus = null;
        if (($site['documentation_tracking']['enabled'] ?? false) === true && ($site['documentation_tracking']['strict_sections'] ?? []) !== []) {
            $documentationStatus = (new DocumentationStatusService)->report($root);
            DocumentationStatusService::assertStrictSections($documentationStatus);
        }
        if ($translationGate !== null) {
            $contentLanguages->withSourceStrings(
                $localeRegistry->get($translationGate->sourceLocale),
                $translationGate->languageKeys(),
            );
        }
        $siteDiscovery = SiteDiscovery::fromSite($site);
        $pageRevisions = new PageRevisions($root);
        $portal = PortalProfile::fromSite($site, $localeRegistry, $localeRouting, $siteDiscovery);
        $effectsCatalogue = EffectsCatalogue::fromSite($site);
        $translator = new Translator(
            $localeRegistry,
            $contentLanguages,
            fallbacksNeedOwnLanguage: true,
        );
        $uiCopy = new UiCopy($translator);
        $runtimeMetadata = new PortableRuntimeMetadata(dirname(__DIR__, 2));
        $engineRevision = $runtimeMetadata->package();
        $dependencyLock = $runtimeMetadata->dependencies();
        $buildLocale = $localeRegistry->default()->tag->value();
        $documentationVersion = (string) ($site['documentation_version'] ?? ConfigurationDefaults::value('documentation_version'));
        $defaultLocale = $localeRegistry->default();
        $contentRoot = $defaultLocale->contentRoot;
        $contentPath = $this->confinedDirectory($root, $contentRoot);
        $contentContexts = [];
        $pagePaths = [];
        $pageSources = [];
        $pageSourceLocator = new PageSourceLocator($root, $localeRegistry);
        foreach ($localeRegistry->all() as $locale => $definition) {
            $localeContentPath = $this->confinedDirectory($root, $definition->contentRoot);
            $localePageSources = $pageSourceLocator->forLocale($locale);
            if ($localePageSources === []) {
                throw new PortableConfigurationException(
                    'PORTABLE_LOCALE_CONTENT_EMPTY',
                    "Portable content for locale [$locale] does not contain Markdown pages.",
                );
            }
            $contentContexts[$locale] = [
                'root' => $definition->contentRoot,
                'path' => $localeContentPath,
                'prefix' => $definition->publicPrefix,
            ];
            array_push($pageSources, ...$localePageSources);
            array_push(
                $pagePaths,
                ...array_map(static fn (PageSource $source): string => $source->path, $localePageSources),
            );
        }
        // docara.json `not_found`: 404.html at the deployment base, from the
        // default locale's 404.md or from Docara's own text.
        $notFoundPage = NotFoundPage::fromSite($site, $portal, $defaultLocale, $localeUrls);
        $this->assertMissingPagePolicy(
            $notFoundPage === null ? $pageSources : array_values(array_filter(
                $pageSources,
                static fn (PageSource $source): bool => $source->path !== $notFoundPage->sourcePath,
            )),
            $localeRegistry,
            $missingPagePolicy,
        );
        sort($pagePaths, SORT_STRING);
        $this->assertDestinationInputBoundary(
            $root,
            $destination,
            array_values(array_column($contentContexts, 'path')),
            $site,
        );
        $finalDestination = $destination;
        $destination = $this->candidateDestination($root, $finalDestination);
        // Held until build() returns or throws; build() releases it.
        $buildLock = $this->acquireBuildLock($finalDestination);
        $selectedPageUrl = $onlyPage === null ? null : $this->normalizePageSelector($onlyPage);
        $existingDiagnostics = [];
        $earlyPhysicalSelection = false;
        $existingExampleReceipt = null;
        $existingFrameworkAssetPlanReceipts = [];
        $existingShellStylesheets = null;
        if ($selectedPageUrl !== null) {
            if (is_link($finalDestination) || ! $this->files->isDirectory($finalDestination)) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_BASE_MISSING',
                    'A single-page build requires an existing complete build. Run a full build first.',
                );
            }
            [$existingDiagnostics, $existingBuild] = $this->existingDiagnostics($finalDestination);
            $existingFrameworkShell = $existingBuild['framework']['shell'] ?? null;
            if (! is_array($existingFrameworkShell)
                || ($existingFrameworkShell['schema'] ?? null) !== 'docara.framework_asset_plans.v2'
                || ($existingFrameworkShell['mode'] ?? null) !== 'production_exact'
                || ! is_array($existingFrameworkShell['plans'] ?? null)
                || array_is_list($existingFrameworkShell['plans'])
                || ! is_array($existingFrameworkShell['stylesheets'] ?? null)
                || ($existingFrameworkShell['stylesheets']['schema'] ?? null) !== PortableShellStylesheets::SCHEMA
            ) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_FRAMEWORK_ASSET_BASE_INVALID',
                    'The complete build has no valid Framework asset-plan receipts for an isolated page rebuild.',
                );
            }
            $existingFrameworkAssetPlanReceipts = $existingFrameworkShell['plans'];
            $existingShellStylesheets = $existingFrameworkShell['stylesheets'];
            $existingExampleReceipt = $this->existingExampleReceipt($finalDestination);
            $projectExamples->assertIncrementalCompatible($existingExampleReceipt);
            // Receipts are written as canonical JSON (sorted keys).
            if (CanonicalJson::encode($existingBuild['theme'] ?? null)
                !== CanonicalJson::encode($themeStylesheet['receipt'] ?? null)
            ) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_THEME_CHANGED',
                    'The site theme changed after the complete build. Run a full build before rebuilding one page.',
                );
            }
            if (($existingBuild['purpose'] ?? null) !== $purpose->value) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_BUILD_PURPOSE_CHANGED',
                    "The existing build purpose does not match [{$purpose->value}]. Run a complete build for that purpose first.",
                );
            }
            if (! hash_equals(
                (string) ($existingBuild['engine']['tree_sha256'] ?? ''),
                (string) $engineRevision['tree_sha256'],
            ) || ! hash_equals(
                (string) ($existingBuild['dependencies']['runtime_tuple_sha256'] ?? ''),
                (string) $dependencyLock['runtime_tuple_sha256'],
            )) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_ENGINE_CHANGED',
                    'The engine or dependency tuple changed after the complete build. Run a full build before rebuilding one page.',
                );
            }
            if (! isset($existingDiagnostics[$selectedPageUrl])) {
                throw new PortableConfigurationException(
                    'PORTABLE_PAGE_NOT_FOUND',
                    "No existing Docara page resolves to [$selectedPageUrl]. Run a full build after structural changes.",
                );
            }
            foreach ($pageSources as $source) {
                $sourceUrl = $localeUrls->page($source->locale, $source->route)['url'];
                if ($sourceUrl !== $selectedPageUrl) {
                    continue;
                }
                $pagePaths = [$source->path];
                $earlyPhysicalSelection = true;

                break;
            }
        }
        $notFoundGenerated = false;
        if ($notFoundPage !== null && $selectedPageUrl === null && ! in_array($notFoundPage->sourcePath, $pagePaths, true)) {
            $pagePaths[] = $notFoundPage->sourcePath;
            sort($pagePaths, SORT_STRING);
            $notFoundGenerated = true;
        }
        $notFoundCopy = $notFoundPage?->copy($translator);
        $pages = [];
        $outputs = [];
        $frameworkLockCanonical = null;
        $frameworkLockArray = null;
        $runtime = null;
        $declarativePipeline = null;
        // locales.missing_page_policy source: once every written page is
        // built, each address a locale lacks gets the page of its fallback
        // chain, built in that locale like a held-back translation.
        $buildQueue = $pagePaths;
        $missingSources = [];
        $missingSourcesPlanned = $missingPagePolicy->value !== LocaleMissingPagePolicy::SOURCE || $selectedPageUrl !== null;
        for ($queueIndex = 0; ; $queueIndex++) {
            if (! isset($buildQueue[$queueIndex])) {
                if ($missingSourcesPlanned) {
                    break;
                }
                $missingSourcesPlanned = true;
                $missingSources = $this->missingSourcePublications($pages, $localeRegistry, $localeUrls, array_keys($outputs));
                array_push($buildQueue, ...array_keys($missingSources));
                if (! isset($buildQueue[$queueIndex])) {
                    break;
                }
            }
            $pagePath = $buildQueue[$queueIndex];
            $this->observe('page.build', $pagePath);
            $missingSource = $missingSources[$pagePath] ?? null;
            $isNotFound = $missingSource === null && $notFoundPage !== null && $pagePath === $notFoundPage->sourcePath;
            $publication = $missingSource
                ?? ($isNotFound && $notFoundGenerated ? null : $translationGate?->decision($pagePath));
            if (($publication['action'] ?? null) === TranslationPublicationGate::WITHHELD) {
                continue;
            }
            $plan = $isNotFound && $notFoundGenerated && is_array($notFoundCopy)
                ? $loader->resolveGenerated(
                    $pagePath,
                    NotFoundPage::GENERATED_SOURCE,
                    $notFoundPage->markdown($notFoundCopy),
                    $notFoundPage->frontMatter($notFoundCopy),
                )
                : ($missingSource !== null
                    // The settings of the locale's section with the source page's own settings file.
                    ? $loader->resolveGenerated(
                        $pagePath,
                        (string) $missingSource['source_path'],
                        '',
                        [],
                        sidecarOf: (string) $missingSource['source_path'],
                    )
                    : $loader->resolve($pagePath));
            if ($isNotFound) {
                $plan = $notFoundPage->plan($plan);
            }
            $pageLocale = (string) ($plan->configuration['locale'] ?? $buildLocale);
            if (! $explicitLocaleRegistry && $pageLocale !== $buildLocale) {
                throw new PortableConfigurationException(
                    'PORTABLE_BUILD_LOCALE_MISMATCH',
                    "Page [$pagePath] locale [$pageLocale] does not match build locale [$buildLocale].",
                );
            }
            $localeDefinition = $localeRegistry->get($pageLocale);
            $route = match (true) {
                $isNotFound => $notFoundPage->route(),
                $missingSource !== null => ['url' => (string) $missingSource['url'], 'output' => (string) $missingSource['output']],
                default => $this->route($plan, $localeDefinition->contentRoot, $localeUrls, $pageLocale),
            };
            if (($plan->frontMatter['draft'] ?? false) === true) {
                if ($selectedPageUrl !== null) {
                    throw new PortableConfigurationException(
                        'PAGE_DRAFT_NOT_PUBLISHED',
                        "Draft page for locale [$pageLocale], route [{$route['url']}], source [$pagePath] cannot be rebuilt as a public page.",
                    );
                }

                continue;
            }
            $translationKey = $isNotFound
                ? NotFoundPage::TRANSLATION_KEY
                : $this->translationKey($plan, $localeDefinition->contentRoot);
            $translationFallback = null;
            if (($publication['action'] ?? null) === TranslationPublicationGate::SOURCE_FALLBACK) {
                [$plan, $translationFallback] = $this->sourceFallbackPlan(
                    $loader,
                    $plan,
                    $publication,
                    $localeRegistry,
                    $localeUrls,
                );
                $translationKey = (string) $publication['key'];
            }
            // The loader hands every page the same lock array while the file
            // is unchanged; only a different one is compared in full.
            if ($frameworkLockArray === null || $plan->frameworkLock !== $frameworkLockArray) {
                $currentFrameworkLock = CanonicalJson::encode($plan->frameworkLock);
                if ($frameworkLockCanonical !== null && $frameworkLockCanonical !== $currentFrameworkLock) {
                    throw new PortableConfigurationException(
                        'FRAMEWORK_LOCK_CHANGED_DURING_BUILD',
                        'The Framework lock changed while the portable build was resolving pages.',
                    );
                }
                $frameworkLockCanonical ??= $currentFrameworkLock;
                $frameworkLockArray ??= $plan->frameworkLock;
            }
            $runtime ??= FrameworkComponentRuntime::fromLock(
                $plan->frameworkLock,
                $this->frameworkAssetBase($plan->frameworkLock, (string) ($site['base_url'] ?? '/')),
            );
            $pageCopy = $uiCopy->forLocale($pageLocale);
            try {
                $compositionRecipe = $this->compositionRecipe($recipeCompiler, $root, $plan);
                $pageResult = $pageBuilder->build(
                    $plan,
                    $root,
                    $runtime,
                    (int) data_get($plan->configuration, 'reading.toc_depth', 3),
                    $compositionRecipe,
                    $pageCopy,
                    $pageLocale,
                );
            } catch (\Throwable $exception) {
                throw new PortableConfigurationException(
                    'PAGE_BUILDER_FAILED',
                    "PageBuilder failed for locale [$pageLocale], route [{$route['url']}], source [$pagePath]: {$exception->getMessage()}",
                    previous: $exception,
                );
            }
            $components = $pageResult->frameworkComponents;
            $outline = $pageResult->outline;
            $contentHtml = SearchOpenLink::apply(
                $pageResult->contentHtml,
                $localeUrls->home($pageLocale),
                (bool) data_get($plan->configuration, 'search.enabled', false),
            );
            if ($isNotFound) {
                $contentHtml = $notFoundPage->absolutize($contentHtml);
                if ($notFoundGenerated && is_array($notFoundCopy)) {
                    $contentHtml .= $notFoundPage->linksHtml(
                        $notFoundCopy,
                        (bool) data_get($plan->configuration, 'search.enabled', false),
                    );
                }
            }
            if ($translationFallback !== null) {
                $contentHtml = (new TranslationFallbackNotice)->render(
                    $translator,
                    $pageLocale,
                    $translationFallback,
                    $localeDefinition->direction,
                ) . $contentHtml;
            }
            if (isset($outputs[$route['output']])) {
                throw new PortableConfigurationException(
                    'PORTABLE_OUTPUT_COLLISION',
                    "Pages [{$outputs[$route['output']]}] and [$pagePath] resolve to [{$route['output']}].",
                );
            }
            $outputs[$route['output']] = $pagePath;
            EffectsCatalogue::assertPage($effectsCatalogue, $contentHtml, "Page [$pagePath]");
            $title = $this->pageTitle($plan);
            $pages[] = [
                'plan' => $plan,
                'page_path' => $pagePath,
                'page_source_kind' => $isNotFound && $notFoundGenerated
                    ? NotFoundPage::GENERATED_KIND
                    : ($compositionRecipe === null ? 'authored_markdown' : 'composition_recipe'),
                ...($isNotFound ? ['not_found' => true] : []),
                'title' => $title,
                'description' => $this->pageDescription($plan),
                'locale' => $pageLocale,
                'direction' => $localeDefinition->direction,
                'ui_copy' => $pageCopy,
                'translation_key' => $translationKey,
                ...($translationFallback === null ? [] : ['translation_fallback' => $translationFallback]),
                ...(($plan->frontMatter['noindex'] ?? false) === true || $translationFallback !== null
                    ? ['robots' => 'noindex'] : []),
                'tags' => $plan->frontMatter['tags'] ?? [],
                'documentation_version' => $documentationVersion,
                'preset' => (string) ($plan->configuration['preset'] ?? 'docs'),
                'theme' => (string) data_get($plan->configuration, 'settings.theme', ConfigurationDefaults::value('settings.theme')),
                'modal_blur' => (string) data_get($plan->configuration, 'settings.modal_blur', ConfigurationDefaults::value('settings.modal_blur')),
                'ui_radius' => (string) data_get($plan->configuration, 'settings.ui_radius', ConfigurationDefaults::value('settings.ui_radius')),
                'density' => (string) data_get($plan->configuration, 'settings.density', ConfigurationDefaults::value('settings.density')),
                'reader_preferences' => is_array($plan->configuration['reader_preferences'] ?? null)
                    ? $plan->configuration['reader_preferences']
                    : ReaderPreferenceCompiler::defaultConfiguration(),
                'reader_preferences_storage_key' => ReaderPreferenceCompiler::storageKey($plan->configuration),
                'container_max' => (int) data_get($plan->configuration, 'layout.container.max', 7),
                'scrollbar_preset' => (string) data_get($plan->configuration, 'layout.scrollbar.preset', 'overlay'),
                'content_gap' => (int) data_get($plan->configuration, 'layout.content.gap', 0),
                'navigation_hidden' => (bool) data_get($plan->configuration, 'navigation.hidden', false),
                'navigation_order' => data_get($plan->configuration, 'navigation.order'),
                'search_enabled' => (bool) data_get($plan->configuration, 'search.enabled', false),
                'search_indexed' => (bool) data_get($plan->configuration, 'search.indexed', true),
                'reading_breadcrumbs' => (bool) data_get($plan->configuration, 'reading.breadcrumbs', true),
                'reading_toc' => (bool) data_get($plan->configuration, 'reading.toc', true),
                'reading_mobile_toc' => (string) data_get($plan->configuration, 'reading.mobile_toc', 'auto'),
                'reading_previous_next' => (bool) data_get($plan->configuration, 'reading.previous_next', true),
                'outline' => $outline['items'],
                'url' => $route['url'],
                'output' => $route['output'],
                'home_url' => $localeUrls->home($pageLocale),
                ...($portal === null ? [] : ['portal_home' => $portal->home()]),
                ...($effectsCatalogue === null ? [] : ['effects_boot' => $effectsCatalogue->bootScript()]),
                // Every locale shares one _docara directory at the deployment
                // base; a locale prefix is a route, not a copy of the assets.
                'asset_base' => rtrim($localeUrls->deploymentBase(), '/') . '/_docara',
                ...($themeStylesheet === null ? [] : [
                    'theme_stylesheet_url' => rtrim($localeUrls->deploymentBase(), '/') . '/_docara/'
                        . $themeStylesheet['receipt']['stylesheet']['filename'],
                ]),
                // The reader's colour choices, titled in the page's language,
                // with the colour each stands for (and the site's own).
                'theme_choices' => array_map(static fn (array $choice): array => [
                    'id' => $choice['id'],
                    'title' => SiteTheme::choiceTitle($choice, $pageLocale),
                    ...(isset($themeStylesheet['swatches'][$choice['id']])
                        ? ['swatch' => $themeStylesheet['swatches'][$choice['id']]]
                        : []),
                ], $siteTheme?->choices ?? []),
                ...(isset($themeStylesheet['swatches']['site'])
                    ? ['theme_site_swatch' => $themeStylesheet['swatches']['site']]
                    : []),
                'content_html' => $contentHtml,
                'document_artifact' => $pageResult->documentArtifact,
                'document_ir' => $pageResult->document,
                'components' => $components,
                'component_calls' => $components->normalizedCalls,
                'composition_recipe' => $compositionRecipe === null ? null : [
                    'descriptor' => $plan->frontMatter['composition_recipe'],
                    'document_digest' => $compositionRecipe['dependencyReceipt']['documentDigest'],
                    'dependency_receipt' => $compositionRecipe['dependencyReceipt'],
                ],
            ];
        }

        $buildBasePlan = $pages[0]['plan'] ?? null;
        if (! $buildBasePlan instanceof ResolvedPagePlan || ! $runtime instanceof FrameworkComponentRuntime) {
            throw new PortableConfigurationException(
                'FRAMEWORK_RUNTIME_MISSING',
                'The build requires at least one authored page and an initialized component runtime.',
            );
        }
        $frameworkAssetPlanReceipts = $existingFrameworkAssetPlanReceipts;
        $effectiveComponentCatalog = EffectiveComponentCatalogBuilder::bundled(
            FrameworkLock::fromArray($buildBasePlan->frameworkLock),
        )->build();

        if (! $explicitLocaleRegistry) {
            foreach ($pages as $page) {
                if (($page['locale'] ?? null) !== $buildLocale) {
                    throw new PortableConfigurationException(
                        'PORTABLE_BUILD_LOCALE_MISMATCH',
                        "Page [{$page['page_path']}] locale [{$page['locale']}] does not match build locale [$buildLocale].",
                    );
                }
            }
        }
        $contextPages = $earlyPhysicalSelection
            ? $this->contextPagesFromDiagnostics($existingDiagnostics, $pages)
            : $pages;
        if ($earlyPhysicalSelection) {
            foreach ($contextPages as $contextPage) {
                $outputs[(string) $contextPage['output']] = (string) $contextPage['page_path'];
            }
        }
        $translations = [];
        foreach ($contextPages as $page) {
            $translations[(string) ($page['translation_key'] ?? $page['page_path'])][(string) $page['locale']] = [
                'url' => (string) $page['url'],
                'label' => $localeRegistry->get((string) $page['locale'])->label,
                'fallback' => ($page['translation_fallback'] ?? null) !== null,
            ];
        }
        foreach ($pages as &$page) {
            $pageLocale = (string) $page['locale'];
            $page['direction'] = $localeRegistry->get($pageLocale)->direction;
            $buildCopy = $uiCopy->buildCopy($pageLocale);
            $page['content_html'] = str_replace(
                ' title="' . PortableMarkdownRenderer::INTERNAL_PREVIEW_DEFAULT_TITLE . '" ' . PortableMarkdownRenderer::INTERNAL_PREVIEW_DEFAULT_TITLE_MARKER,
                ' title="' . htmlspecialchars($buildCopy['examples.preview_title'], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8') . '"',
                (string) ($page['content_html'] ?? ''),
            );
            // A diagram, math block or html frame without its own title gets
            // its default label in the page's language.
            $page['content_html'] = (string) preg_replace_callback(
                '/<(figure|div|span|iframe)( data-docara-block="(?:diagram|math|html)") ' . PortableMarkdownRenderer::DEFAULT_LABEL_MARKER . '="(diagram|math|html)"([^>]*)>(.*?)(?=<\\/figure>|<\\/div>|<\\/span>|<\\/iframe>)/s',
                static function (array $match) use ($buildCopy): string {
                    $english = htmlspecialchars(PortableMarkdownRenderer::DEFAULT_LABELS[$match[3]], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
                    $local = htmlspecialchars($buildCopy['blocks.' . $match[3]], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');

                    return str_replace(
                        ['aria-label="' . $english . '"', 'title="' . $english . '"', '>' . $english . '</figcaption>'],
                        ['aria-label="' . $local . '"', 'title="' . $local . '"', '>' . $local . '</figcaption>'],
                        $match[0],
                    );
                },
                (string) $page['content_html'],
            );
            // An html frame inside an example document sits escaped in that
            // document's srcdoc (once per level of nesting), out of reach of
            // the pattern above; its title gets the same word there.
            $nestedFrom = PortableMarkdownRenderer::DEFAULT_LABEL_MARKER . '="html" title="'
                . htmlspecialchars(PortableMarkdownRenderer::DEFAULT_LABELS['html'], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8') . '"';
            $nestedTo = PortableMarkdownRenderer::DEFAULT_LABEL_MARKER . '="html" title="'
                . htmlspecialchars($buildCopy['blocks.html'], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8') . '"';
            for ($level = 0; $level < 3 && $nestedFrom !== $nestedTo; $level++) {
                $nestedFrom = htmlspecialchars($nestedFrom, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
                $nestedTo = htmlspecialchars($nestedTo, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
                $page['content_html'] = str_replace($nestedFrom, $nestedTo, (string) $page['content_html']);
            }
            // An example without its own label is named "Example" in the
            // page language at build time, not only once the shell script
            // runs: the frame's title, its first tab and its tab list.
            $exampleWord = htmlspecialchars((string) ($page['ui_copy']['examples.example'] ?? 'Example'), ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
            if ($exampleWord !== 'Example') {
                $exampleWord = str_replace(['\\', '$'], ['\\\\', '\\$'], $exampleWord);
                $page['content_html'] = (string) preg_replace(
                    [
                        '/(<iframe(?: [a-z-]+(?:="[^"]*")?)*?) title="Example"( data-docara-example-default-label)/',
                        '/( data-docara-example-default-label[^>]*><span class="sf-button-text-container">)Example(<\\/span>)/',
                        '/(<nav role="tablist" )aria-label="Example"( class="sf-tabs-top docara-example-preview__tabs)/',
                    ],
                    [
                        '$1 title="' . $exampleWord . '"$2',
                        '$1' . $exampleWord . '$2',
                        '$1aria-label="' . $exampleWord . '"$2',
                    ],
                    (string) $page['content_html'],
                );
            }
            // Both standalone code blocks and example source tabs expose their
            // wrap control before the client-side toolbar is initialized.
            $page['content_html'] = (string) preg_replace_callback(
                '/(<button type="button" data-docara-(?:code-wrap-toggle|example-wrap) hidden\b[^>]*? aria-label=")Wrap source lines(")/',
                static fn (array $match): string => $match[1]
                    . htmlspecialchars($page['ui_copy']['code.wrap'], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8') . $match[2],
                (string) $page['content_html'],
            );
            // A diff line's screen-reader word (CodeLinePresenter) in the
            // page's language; lang.json may override code.added/removed.
            $page['content_html'] = (string) preg_replace_callback(
                '/(' . CodeLinePresenter::DIFF_LABEL_ATTRIBUTE . '="(added|removed)">)[^<]*</',
                static fn (array $match): string => $match[1]
                    . htmlspecialchars((string) $page['ui_copy']['code.' . $match[2]], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8') . ': <',
                (string) $page['content_html'],
            );
            $contentMessages = $contentLanguages->messages($localeRegistry->get($pageLocale));
            foreach (['navigation.backlinks_heading', 'navigation.backlinks_empty'] as $messageId) {
                if (isset($contentMessages[$messageId])) {
                    $page['ui_copy'][$messageId] = $contentMessages[$messageId];
                }
            }
            $page['canonical_url'] = (string) $page['url'];
            $available = $translations[(string) ($page['translation_key'] ?? $page['page_path'])] ?? [];
            $pageFallback = $page['translation_fallback'] ?? null;
            if (is_array($pageFallback) && isset($available[(string) $pageFallback['source_locale']])) {
                // The source text is the original; the held-back URL points to it.
                $page['canonical_url'] = $available[(string) $pageFallback['source_locale']]['url'];
            }
            $page['alternates'] = [];
            $page['language_options'] = [];
            foreach ($localeRegistry->all() as $candidateLocale => $definition) {
                if (! isset($available[$candidateLocale])) {
                    continue;
                }
                // hreflang names translations only: a page showing the source
                // text is neither announced nor announces others.
                if ($pageFallback === null && ! $available[$candidateLocale]['fallback']) {
                    $page['alternates'][] = [
                        'locale' => $candidateLocale,
                        'url' => $available[$candidateLocale]['url'],
                    ];
                }
                $page['language_options'][] = [
                    'locale' => $candidateLocale,
                    'label' => $definition->label,
                    'url' => $available[$candidateLocale]['url'],
                    'current' => $candidateLocale === $pageLocale,
                ];
            }
            $page['alternates'][] = [
                'locale' => 'x-default',
                'url' => $localeUrls->rootUrl(),
            ];
            if (($page['not_found'] ?? false) === true) {
                // The page answers any missing address; it has no translations.
                $page['alternates'] = [];
            }
            if ($siteDiscovery !== null) {
                // With site_url, canonical and hreflang name absolute
                // addresses, and the page gets Open Graph tags, structured
                // data and its last Git change for sitemap.xml lastmod.
                $page['site_origin'] = $siteDiscovery->origin;
                $page['site_url'] = $siteDiscovery->siteUrl;
                $page['updated_at'] = $pageRevisions->of((string) ($page['page_path'] ?? ''))['updated_at'] ?? null;
                // An indexable written page gets a Markdown copy next to it
                // for language models (index.md beside index.html).
                if (($page['page_source_kind'] ?? null) === 'authored_markdown'
                    && ($page['not_found'] ?? false) !== true
                    && ! isset($page['robots'])
                    && ($page['translation_fallback'] ?? null) === null
                    && preg_match('/\.html\z/', (string) $page['output']) === 1
                ) {
                    $page['markdown_copy_output'] = (string) preg_replace('/\.html\z/', '.md', (string) $page['output']);
                    $page['markdown_copy_url'] = str_ends_with((string) $page['url'], '/')
                        ? (string) $page['url'] . basename($page['markdown_copy_output'])
                        : (string) preg_replace('/\.html\z/', '.md', (string) $page['url']);
                }
                $page['canonical_url'] = $siteDiscovery->absolute((string) $page['canonical_url']);
                foreach ($page['alternates'] as &$alternate) {
                    $alternate['url'] = $siteDiscovery->absolute((string) $alternate['url']);
                }
                unset($alternate);
            }
        }
        unset($page);
        $backlinkHydrator = new PortableBacklinkHydrator;
        $backlinkReceipt = null;
        if ($earlyPhysicalSelection) {
            $backlinkReceiptPath = BuildReceipts::existing($finalDestination) . '/backlinks.json';
            try {
                $backlinkReceipt = json_decode(
                    (string) $this->files->get($backlinkReceiptPath),
                    true,
                    512,
                    JSON_THROW_ON_ERROR,
                );
            } catch (JsonException $exception) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID',
                    'The complete build has no valid backlink projection for an isolated page rebuild.',
                    $exception,
                );
            }
            if (! is_array($backlinkReceipt)
                || ($backlinkReceipt['schema'] ?? null) !== 'docara.backlinks.v1'
                || ! is_array($backlinkReceipt['targets'] ?? null)
                || ! is_string($backlinkReceipt['content_sha256'] ?? null)
                || ! hash_equals(
                    $backlinkReceipt['content_sha256'],
                    hash('sha256', CanonicalJson::encode($backlinkReceipt['targets'])),
                )
            ) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_BACKLINK_BASE_INVALID',
                    'The complete build has no valid backlink projection for an isolated page rebuild.',
                );
            }
            $pages = $backlinkHydrator->hydrate($pages, $backlinkReceipt['targets']);
        } else {
            $backlinkTargets = $backlinkHydrator->index(self::withoutNotFound($pages));
            $backlinkReceipt = [
                'schema' => 'docara.backlinks.v1',
                'content_sha256' => hash('sha256', CanonicalJson::encode($backlinkTargets)),
                'targets' => $backlinkTargets,
            ];
            $pages = $backlinkHydrator->hydrate($pages, $backlinkTargets);
            $contextPages = $pages;
        }
        $componentIndexHydrator = new PortableComponentIndexHydrator;
        $componentIndexReceipt = null;
        if ($earlyPhysicalSelection) {
            $componentIndexReceiptPath = BuildReceipts::existing($finalDestination) . '/component-index.json';
            try {
                $componentIndexReceipt = json_decode(
                    (string) $this->files->get($componentIndexReceiptPath),
                    true,
                    512,
                    JSON_THROW_ON_ERROR,
                );
            } catch (JsonException $exception) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID',
                    'The complete build has no valid component-index projection for an isolated page rebuild.',
                    $exception,
                );
            }
            if (! is_array($componentIndexReceipt)
                || ($componentIndexReceipt['schema'] ?? null) !== 'docara.component_index.v1'
                || ! is_array($componentIndexReceipt['indexes'] ?? null)
                || ! is_string($componentIndexReceipt['content_sha256'] ?? null)
                || ! hash_equals(
                    $componentIndexReceipt['content_sha256'],
                    hash('sha256', CanonicalJson::encode($componentIndexReceipt['indexes'])),
                )
            ) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_COMPONENT_INDEX_BASE_INVALID',
                    'The complete build has no valid component-index projection for an isolated page rebuild.',
                );
            }
            $pages = $componentIndexHydrator->hydrate($pages, $componentIndexReceipt['indexes']);
        } else {
            $componentIndexes = [];
            foreach ($pages as $page) {
                if (($page['page_source_kind'] ?? null) !== 'authored_markdown'
                    || ! str_contains((string) ($page['content_html'] ?? ''), 'data-docara-component-index')
                ) {
                    continue;
                }
                $catalogRoute = '/' . trim((string) $page['url'], '/') . '/';
                $componentIndexes[$catalogRoute] = $componentIndexHydrator->index($contextPages, $catalogRoute);
            }
            ksort($componentIndexes, SORT_STRING);
            $componentIndexReceipt = [
                'schema' => 'docara.component_index.v1',
                'content_sha256' => hash('sha256', CanonicalJson::encode($componentIndexes)),
                'indexes' => $componentIndexes,
            ];
            $pages = $componentIndexHydrator->hydrate($pages, $componentIndexes);
            $contextPages = $pages;
        }
        $atlasHydrator = new PortableAtlasIndexHydrator($uiCopy);
        $currentAtlas = (new DesignAtlasService)->atlas($root)->data;
        $atlasReceipt = [
            'schema' => 'docara.public_atlas_projection.v1',
            'content_sha256' => hash('sha256', CanonicalJson::encode($currentAtlas)),
            'atlas' => $currentAtlas,
        ];
        if ($earlyPhysicalSelection) {
            $atlasReceiptPath = BuildReceipts::existing($finalDestination) . '/design-atlas.json';
            try {
                $acceptedAtlasReceipt = json_decode(
                    (string) $this->files->get($atlasReceiptPath),
                    true,
                    512,
                    JSON_THROW_ON_ERROR,
                );
            } catch (JsonException $exception) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID',
                    'The complete build has no valid Atlas projection for an isolated page rebuild.',
                    $exception,
                );
            }
            if (! is_array($acceptedAtlasReceipt)
                || ($acceptedAtlasReceipt['schema'] ?? null) !== 'docara.public_atlas_projection.v1'
                || ! is_array($acceptedAtlasReceipt['atlas'] ?? null)
                || ! is_string($acceptedAtlasReceipt['content_sha256'] ?? null)
                || ! hash_equals(
                    $acceptedAtlasReceipt['content_sha256'],
                    hash('sha256', CanonicalJson::encode($acceptedAtlasReceipt['atlas'])),
                )
                || ! hash_equals($atlasReceipt['content_sha256'], $acceptedAtlasReceipt['content_sha256'])
            ) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_ATLAS_BASE_INVALID',
                    'The accepted full build Atlas differs from the current admitted registries; run a full build.',
                );
            }
            $atlasReceipt = $acceptedAtlasReceipt;
        }
        $pages = $atlasHydrator->hydrate($pages, $atlasReceipt['atlas']);
        if (! $earlyPhysicalSelection) {
            $contextPages = $pages;
        }
        $schemaReferenceProjector = new PortableSchemaReferenceProjector;
        $schemaReferenceReceipt = $schemaReferenceProjector->receipt();
        if ($earlyPhysicalSelection) {
            $schemaReferenceReceiptPath = BuildReceipts::existing($finalDestination) . '/schema-reference.json';
            try {
                $acceptedSchemaReferenceReceipt = json_decode(
                    (string) $this->files->get($schemaReferenceReceiptPath),
                    true,
                    512,
                    JSON_THROW_ON_ERROR,
                );
            } catch (JsonException $exception) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID',
                    'The complete build has no valid schema-reference projection for an isolated page rebuild.',
                    $exception,
                );
            }
            if (! is_array($acceptedSchemaReferenceReceipt)
                || ($acceptedSchemaReferenceReceipt['schema'] ?? null) !== 'docara.public_schema_reference.v1'
                || ! is_array($acceptedSchemaReferenceReceipt['sources'] ?? null)
                || ! is_string($acceptedSchemaReferenceReceipt['content_sha256'] ?? null)
                || ! hash_equals(
                    $acceptedSchemaReferenceReceipt['content_sha256'],
                    hash('sha256', CanonicalJson::encode($acceptedSchemaReferenceReceipt['sources'])),
                )
                || ! hash_equals($schemaReferenceReceipt['content_sha256'], $acceptedSchemaReferenceReceipt['content_sha256'])
            ) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_SCHEMA_REFERENCE_BASE_INVALID',
                    'The accepted full build schemas differ from current package schemas; run a full build.',
                );
            }
        }
        $pages = (new PortableSchemaReferenceHydrator($schemaReferenceProjector))->hydrate($pages);
        // :::component_reference: a component's reference from components/<folder>/,
        // in each page's language. A one-page rebuild sees one page, so only
        // a full build reports dictionary strings no page shows.
        $pages = (new PortableComponentReferenceHydrator(
            new ComponentReferenceRepository($root, array_map(
                static fn (array $context): string => (string) $context['root'],
                $contentContexts,
            )),
            $markdown,
            $uiCopy,
        ))->hydrate($pages, ! $earlyPhysicalSelection);
        if (! $earlyPhysicalSelection) {
            $contextPages = $pages;
        }
        $outlineBuilder = new PortableDocumentOutlineBuilder;
        $inlineExampleIds = new InlineExampleIdGuard;
        foreach ($pages as &$hydratedPage) {
            $hydratedPlan = $hydratedPage['plan'] ?? null;
            if (! $hydratedPlan instanceof ResolvedPagePlan) {
                continue;
            }
            $hydratedOutline = $outlineBuilder->build(
                (string) $hydratedPage['content_html'],
                (int) data_get($hydratedPlan->configuration, 'reading.toc_depth', 3),
                PortableDocumentIds::reserved(),
            );
            $hydratedPage['content_html'] = $hydratedOutline['html'];
            $hydratedPage['outline'] = $hydratedOutline['items'];
        }
        unset($hydratedPage);
        $localeLinkRoutes = [];
        foreach (self::withoutNotFound($contextPages) as $page) {
            $pageLocale = (string) $page['locale'];
            $canonicalUrl = (string) $page['url'];
            $legacyUrl = $localeUrls->unprefixed($pageLocale, $canonicalUrl);
            if ($legacyUrl === $canonicalUrl) {
                continue;
            }
            $localeLinkRoutes[$pageLocale][$legacyUrl] = $canonicalUrl;
            if ($legacyUrl !== '/') {
                $localeLinkRoutes[$pageLocale][rtrim($legacyUrl, '/')] = rtrim($canonicalUrl, '/');
            }
        }
        if ($portal !== null) {
            // Content written for a prefixed site addresses its pages as
            // /<locale>/...; in a portal build the portal path carries the
            // locale, so such a link names the page without the prefix.
            $portalBase = rtrim($localeUrls->deploymentBase(), '/');
            $builtUrls = [];
            foreach ($contextPages as $page) {
                $builtUrls[(string) $page['url']] = true;
            }
            foreach ($contextPages as $page) {
                $url = (string) $page['url'];
                if (! str_starts_with($url, $portalBase . '/')) {
                    continue;
                }
                $alias = $portalBase . '/' . $portal->locale . substr($url, strlen($portalBase));
                if (isset($builtUrls[$alias]) || isset($localeLinkRoutes[$portal->locale][$alias])) {
                    continue;
                }
                $localeLinkRoutes[$portal->locale][$alias] = $url;
                $localeLinkRoutes[$portal->locale][rtrim($alias, '/')] = rtrim($url, '/') === '' ? '/' : rtrim($url, '/');
            }
        }
        $localeLinkProjectors = [];
        foreach ($localeRegistry->all() as $locale => $_definition) {
            $localeLinkProjectors[$locale] = new LocaleInternalLinkProjector(
                $localeLinkRoutes[$locale] ?? [],
                $localeUrls->deploymentBase(),
            );
        }
        $navigationBuilder = new PortableNavigationBuilder;
        $topologies = [];
        $navigations = [];
        $topology = [];
        $contentAssets = [];
        foreach ($contentContexts as $locale => $context) {
            $localePages = array_values(array_filter(
                self::withoutNotFound($contextPages),
                static fn (array $page): bool => ($page['locale'] ?? null) === $locale,
            ));
            $topologies[$locale] = $navigationBuilder->build($localePages, $context['root'], $context['path']);
            $navigations[$locale] = $navigationBuilder->visible($topologies[$locale]);
            array_push($topology, ...$topologies[$locale]);
            array_push(
                $contentAssets,
                ...$this->contentAssets($context['path'], array_keys($outputs), $context['prefix']),
            );
        }
        $contentAssets = $this->withStandInAssets($contentAssets, $contextPages, $contentContexts, array_keys($outputs));
        $contentAssets = $this->withDocumentLocalAssets(
            $contentAssets,
            $contextPages,
            $contentContexts,
            $root,
        );
        $redirectPublisher = new PortableRedirectPublisher($this->files);
        $redirectPlan = $redirectPublisher->plan(
            $root,
            $site,
            $contextPages,
            $contentAssets,
            $buildLocale,
            $documentationVersion,
            $uiCopy->forLocale($buildLocale),
            $localeRegistry->default()->direction,
            static fn (string $locale): array => [$uiCopy->forLocale($locale), $localeRegistry->get($locale)->direction],
        );
        $localeRoutePublisher = new PortableLocaleRoutePublisher($this->files);
        $localeRoutePlan = $localeRoutePublisher->plan(
            $contextPages,
            $localeRegistry,
            $localeUrls,
            $documentationVersion,
            $uiCopy->forLocale($buildLocale),
            $siteDiscovery?->origin,
            $missingPagePolicy,
            $withheldLocales,
            array_map(static fn (array $page): string => $page['output'], $redirectPlan['pages']),
            static fn (string $locale): array => [$uiCopy->forLocale($locale), $localeRegistry->get($locale)->direction],
        );
        $siteTitle = (string) ($site['title'] ?? ConfigurationDefaults::value('title'));
        // docara.json branding.credit: the "Made with Docara" line under the
        // sidebar navigation, on unless the site turns it off.
        $sidebarCredit = ($site['branding']['credit'] ?? ConfigurationDefaults::value('branding.credit')) !== false;
        // docara.json header.language.trigger: what the header's language
        // picker shows on its button (sf-language trigger).
        $languageTrigger = (string) ($site['header']['language']['trigger'] ?? ConfigurationDefaults::value('header.language.trigger'));
        // A generated share picture shows the description of its language's
        // home page; the default language prefers discovery.description.
        $shareDescriptions = [];
        foreach ($pages as $page) {
            if (($page['url'] ?? null) === ($page['home_url'] ?? false) && trim((string) $page['description']) !== '') {
                $shareDescriptions[(string) $page['locale']] ??= trim((string) $page['description']);
            }
        }
        if ($siteDiscovery?->description !== null) {
            $shareDescriptions[$buildLocale] = $siteDiscovery->description;
        }
        $brandPublisher = new PortableBrandAssetPlanner($this->files);
        $brandPlan = $brandPublisher->plan(
            $root,
            $pages,
            (string) ($site['base_url'] ?? '/'),
            $siteTitle,
            $siteDiscovery !== null,
            $shareDescriptions,
            $siteDiscovery === null ? null : rtrim((string) preg_replace('#^https?://#', '', $siteDiscovery->siteUrl), '/'),
        );
        $initialFrameworkPlans = [];
        foreach ($pages as &$page) {
            $componentKeys = array_values(array_unique(array_map(
                static fn (array $call): string => (string) ($call['id'] ?? ''),
                $page['components']->normalizedCalls,
            )));
            $shellRuntimeTags = ['sf-icon'];
            if ($page['search_enabled'] === true) {
                array_push($shellRuntimeTags, 'sf-button', 'sf-modal');
            }
            $initialPlanKey = hash('sha256', CanonicalJson::encode([
                'components' => $componentKeys,
                'shell_runtime_tags' => $shellRuntimeTags,
            ]));
            $initialFrameworkPlans[$initialPlanKey] ??= $runtime
                ->planAssets($componentKeys, $shellRuntimeTags)
                ->withoutGeneratedAssetContent();
            $page['components'] = $page['components']->withAssetPlan(
                $initialFrameworkPlans[$initialPlanKey],
            );
        }
        unset($page);
        $searchEnabled = false;
        foreach ($pages as $page) {
            if ($page['search_enabled'] === true) {
                $searchEnabled = true;
                break;
            }
        }
        $searchPlan = null;
        if ($searchEnabled) {
            $searchPlan = $earlyPhysicalSelection
                ? $this->existingSearchPlan($finalDestination, $localeUrls->rootUrl())
                : (new PortableSearchIndexBuilder)->plan(
                    $pages,
                    $topology,
                    $localeUrls->rootUrl(),
                );
            foreach ($pages as &$page) {
                if ($page['search_enabled'] === true) {
                    $page['search_index_url'] = $searchPlan->indexUrl;
                    $page['search_runtime_url'] = $searchPlan->runtimeUrl;
                }
            }
            unset($page);
        }
        $componentCatalogJson = CanonicalJson::encodePretty($effectiveComponentCatalog);

        $pagesToRender = $pages;
        if ($selectedPageUrl !== null) {
            $pagesToRender = array_filter(
                $pages,
                static fn (array $page): bool => (string) $page['url'] === $selectedPageUrl,
            );
            if (count($pagesToRender) !== 1) {
                throw new PortableConfigurationException(
                    'PORTABLE_PAGE_NOT_FOUND',
                    "No existing Docara page resolves to [$selectedPageUrl]. Run a full build after structural changes.",
                );
            }
            if ($searchPlan instanceof PortableSearchPlan) {
                $existingSearchIndexPath = rtrim($finalDestination, '/\\')
                    . '/_docara/search-index.json';
                $existingSearchIndex = json_decode(
                    (string) $this->files->get($existingSearchIndexPath),
                    true,
                    512,
                    JSON_THROW_ON_ERROR,
                );
                $existingSearchHash = is_array($existingSearchIndex)
                    ? ($existingSearchIndex['content_sha256'] ?? null)
                    : null;
                if (! is_string($existingSearchHash)
                    || preg_match('/\A[a-f0-9]{64}\z/D', $existingSearchHash) !== 1
                ) {
                    throw new PortableConfigurationException(
                        'PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID',
                        'The complete build has no valid search revision for an isolated page rebuild.',
                    );
                }
                $existingSearchUrl = preg_replace(
                    '/docara_v=[a-f0-9]{64}\z/D',
                    'docara_v=' . $existingSearchHash,
                    $searchPlan->indexUrl,
                );
                foreach ($pagesToRender as &$pageToRender) {
                    if (($pageToRender['search_enabled'] ?? false) === true) {
                        $pageToRender['search_index_url'] = $existingSearchUrl;
                    }
                }
                unset($pageToRender);
            }
        }

        $this->prepareDestination($root, $destination);
        try {
            if ($selectedPageUrl !== null && ! $this->files->copyDirectory($finalDestination, $destination)) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_BASE_COPY_FAILED',
                    'The existing complete build could not be copied into the atomic candidate.',
                );
            }
            $existingReceipts = BuildReceipts::directoryFor($finalDestination);
            if ($selectedPageUrl !== null
                && $this->files->isDirectory($existingReceipts)
                && ! is_link($existingReceipts)
                && ! $this->files->copyDirectory($existingReceipts, BuildReceipts::stagingFor($destination))
            ) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_BASE_COPY_FAILED',
                    'The existing build receipts could not be copied into the atomic candidate.',
                );
            }
            $selectedSource = $selectedPageUrl === null
                ? null
                : (string) ($existingDiagnostics[$selectedPageUrl]['page_path'] ?? '');
            $exampleReceipt = $projectExamples->receipt($existingExampleReceipt, $selectedSource);
            $this->files->ensureDirectoryExists(rtrim($destination, '/\\') . '/.docara');
            $this->files->put(
                rtrim($destination, '/\\') . '/.docara/examples.json',
                $this->prettyCanonicalJson($exampleReceipt),
            );
            $this->copyProjectExampleAssets($projectExamples->publishedAssets(), $destination);
            if (($site['translation_tracking']['enabled'] ?? false) === true) {
                $this->files->put(
                    rtrim($destination, '/\\') . '/.docara/translation-status.json',
                    $this->prettyCanonicalJson((new TranslationStatusService)->report($root)),
                );
            }
            if ($translationGate !== null) {
                $this->files->put(
                    rtrim($destination, '/\\') . '/.docara/translation-publication.json',
                    $this->prettyCanonicalJson($translationGate->receipt()),
                );
            }
            if (($site['documentation_tracking']['enabled'] ?? false) === true) {
                $this->files->put(
                    rtrim($destination, '/\\') . '/.docara/documentation-status.json',
                    $this->prettyCanonicalJson($documentationStatus ?? (new DocumentationStatusService)->report($root)),
                );
            }
            // Framework linkage (standard simai.linkage): which pages describe
            // units that changed since they were brought up. Read only; the
            // build command prints the summary and never fails on it.
            if (FrameworkLinkageService::configured($site)) {
                $this->files->put(
                    rtrim($destination, '/\\') . '/.docara/framework-linkage.json',
                    $this->prettyCanonicalJson((new FrameworkLinkageService)->report($root)),
                );
            }
            $result = collect();
            // Each page record goes to disk as soon as it is final; an
            // isolated page rebuild starts from the complete build's records.
            $diagnostics = new ResolvedPagePlanSpool;
            if ($selectedPageUrl !== null) {
                $this->existingDiagnostics(
                    $destination,
                    static function (string $url, array $record) use ($diagnostics): void {
                        $diagnostics->put($url, $record);
                    },
                );
            }
            $renderedHtmlHashes = [];
            $frameworkLockHash = null;
            $docaraOutputDirectory = rtrim($destination, '/\\') . '/_docara';
            $this->files->ensureDirectoryExists($docaraOutputDirectory);
            if ($selectedPageUrl === null) {
                $backlinkReceiptPath = rtrim($destination, '/\\') . '/.docara/backlinks.json';
                $this->files->ensureDirectoryExists(dirname($backlinkReceiptPath));
                $this->files->put($backlinkReceiptPath, $this->prettyCanonicalJson($backlinkReceipt));
                $this->files->put(
                    rtrim($destination, '/\\') . '/.docara/component-index.json',
                    $this->prettyCanonicalJson($componentIndexReceipt),
                );
                $this->files->put(
                    rtrim($destination, '/\\') . '/.docara/design-atlas.json',
                    $this->prettyCanonicalJson($atlasReceipt),
                );
                $this->files->put(
                    rtrim($destination, '/\\') . '/.docara/schema-reference.json',
                    $this->prettyCanonicalJson($schemaReferenceReceipt),
                );
                $this->files->put($docaraOutputDirectory . '/component-catalog.json', $componentCatalogJson);
                $this->files->put(
                    $docaraOutputDirectory . '/page-metadata.json',
                    $this->prettyCanonicalJson($this->pageMetadata(self::withoutNotFound($pages), $pageRevisions, $documentationVersion)),
                );
            }
            // Shared assets are published once, under the deployment base.
            $localeDestinations = [$destination];
            if ($searchPlan instanceof PortableSearchPlan && $selectedPageUrl === null) {
                foreach ($localeDestinations as $localeDestination) {
                    $localizedDocaraDirectory = rtrim($localeDestination, '/\\') . '/_docara';
                    $this->files->ensureDirectoryExists($localizedDocaraDirectory);
                    $this->files->put($localizedDocaraDirectory . '/search-index.json', $searchPlan->indexJson);
                    $this->files->put($localizedDocaraDirectory . '/search.js', $searchPlan->runtime);
                }
            }

            $requiredSmartAssets = [];
            $shellSegments = [];
            $shellClosures = [];
            $shellSegmentLinks = [];
            $shellAfterPaint = [];
            $shellPageUrls = [];
            $shellRuntimePair = '';
            // A page's document, HTML and components are needed only while
            // it renders: the pages after the loop keep their other fields.
            $contextPages = self::withoutRenderInputs($contextPages);
            unset($pages);
            foreach (array_keys($pagesToRender) as $pageIndex) {
                $page = $pagesToRender[$pageIndex];
                unset($pagesToRender[$pageIndex]);
                $declarative = null;
                $pageLocale = (string) $page['locale'];
                $page['branding'] = $brandPlan['pages'][$pageIndex];
                $page['sidebar_credit'] = $sidebarCredit;
                $page['header_language_trigger'] = $languageTrigger;
                $pageTopology = $topologies[(string) $page['locale']] ?? [];
                $pageNavigation = $navigations[(string) $page['locale']] ?? [];
                $readingContext = $navigationBuilder->readingContextForUrl($pageTopology, (string) $page['url']);
                $page['breadcrumbs'] = $page['reading_breadcrumbs'] === true
                    ? $readingContext['breadcrumbs']
                    : [];
                $page['previous'] = $page['reading_previous_next'] === true
                    ? $readingContext['previous']
                    : null;
                $page['next'] = $page['reading_previous_next'] === true
                    ? $readingContext['next']
                    : null;
                if (isset($page['component_catalog_kind'])) {
                    $page['breadcrumbs'] = $page['reading_breadcrumbs'] === true
                        ? $page['component_catalog_breadcrumbs']
                        : [];
                    $page['previous'] = $page['reading_previous_next'] === true
                        ? $page['component_catalog_previous']
                        : null;
                    $page['next'] = $page['reading_previous_next'] === true
                        ? $page['component_catalog_next']
                        : null;
                }
                if (isset($page['declarative_example_kind'])) {
                    $page['breadcrumbs'] = $page['reading_breadcrumbs'] === true
                        ? $page['declarative_example_breadcrumbs']
                        : [];
                    $page['previous'] = $page['reading_previous_next'] === true
                        ? $page['declarative_example_previous']
                        : null;
                    $page['next'] = $page['reading_previous_next'] === true
                        ? $page['declarative_example_next']
                        : null;
                }
                if ($page['reading_toc'] !== true) {
                    $page['outline'] = [];
                }
                $navigationActiveUrl = ($page['component_catalog_kind'] ?? null) === 'detail'
                        && ($page['navigation_hidden'] ?? false) === true
                        ? (string) $page['component_catalog_index_url']
                        : (($page['declarative_example_kind'] ?? null) === 'detail'
                            ? (string) $page['declarative_example_index_url']
                            : (string) $page['url']);
                /** @var ResolvedPagePlan $declarativePlan */
                $declarativePlan = $page['plan'];
                // With a header menu the header chooses the section, so the
                // rail shows only that section unless the site sets a scope.
                $navigationScope = data_get($declarativePlan->configuration, 'navigation.scope');
                if (! is_string($navigationScope)) {
                    $navigationScope = data_get($declarativePlan->configuration, 'header_navigation.enabled') === true
                        ? 'section'
                        : (string) ConfigurationDefaults::value('navigation.scope');
                }
                $headerGroups = [];
                foreach ((array) data_get($declarativePlan->configuration, 'header_navigation.items', []) as $headerItem) {
                    if (is_array($headerItem) && is_array($headerItem['sections'] ?? null)) {
                        $headerGroups[] = array_values(array_filter(array_map(
                            static fn ($section): ?string => is_string($section)
                                ? PortableNavigationBuilder::routePath(LocaleInternalLinkProjector::rebase($section, $localeUrls->deploymentBase()))
                                : null,
                            $headerItem['sections'],
                        ), 'is_string'));
                    }
                }
                // A section kept out of the site's menu lists its own pages
                // only when it asks for its own rail in so many words.
                $hiddenSection = data_get($declarativePlan->configuration, 'navigation.scope') === 'section'
                    ? $navigationBuilder->hiddenSection($pageTopology, $navigationActiveUrl)
                    : null;
                $pageNavigation = $hiddenSection
                    ?? $navigationBuilder->scoped($pageNavigation, $navigationActiveUrl, $navigationScope, $headerGroups);
                $activeNavigation = $navigationBuilder->activate($pageNavigation, $navigationActiveUrl);
                // A component set's footer line reads the set's passport
                // only when a page's layout asks for one.
                $setPassports = [];
                if ($this->usesSetPassport($declarativePlan->configuration['layout'] ?? null)) {
                    $setPassportCatalogue ??= SetPassportCatalogue::fromLock($declarativePlan->frameworkLock);
                    $setPassports = $setPassportCatalogue->localized($uiCopy->buildCopy($pageLocale));
                }
                $composition = PageCompositionContext::fromBuilder(
                    $page['branding'],
                    (string) $page['home_url'],
                    $activeNavigation,
                    $page['outline'],
                    is_array($page['ui_copy'] ?? null) ? $page['ui_copy'] : [],
                    is_array($declarativePlan->configuration['header_navigation'] ?? null)
                        ? $this->rebasedHeaderNavigation(
                            $declarativePlan->configuration['header_navigation'],
                            $localeUrls->deploymentBase(),
                        )
                        : [],
                    (string) $page['url'],
                    $setPassports,
                );
                $page['header_navigation'] = $composition->headerNavigation;
                $headerRepository = data_get($declarativePlan->configuration, 'header_navigation.repository');
                $page['header_repository'] = is_string($headerRepository) && str_starts_with($headerRepository, 'https://')
                    ? $headerRepository
                    : null;
                $declarativePipeline ??= DeclarativePipeline::bundled(
                    new ResolvedPlanRecipeBridge($recipeCompiler, $root, 'sha256:' . $engineRevision['tree_sha256']),
                    $declarativePlan->frameworkLock,
                    $markdown,
                    PortableDocumentIds::reserved(),
                    $smartRegistry,
                    $projectSmart?->gateway,
                    $projectSmart?->renderer,
                    $definitions,
                );
                $outlineDepth = (int) data_get($declarativePlan->configuration, 'reading.toc_depth', 3);
                $layoutConfiguration = is_array($declarativePlan->configuration['layout'] ?? null)
                    ? $declarativePlan->configuration['layout']
                    : [];
                $document = $page['document_artifact'];
                if (! $document instanceof RenderArtifact
                    || ! $page['plan'] instanceof ResolvedPagePlan
                ) {
                    throw new PortableConfigurationException(
                        'PAGE_BUILDER_DOCUMENT_ARTIFACT_REQUIRED',
                        "Page [{$page['url']}] has no typed PageBuilder document artifact.",
                    );
                }
                $document = new RenderArtifact(
                    (string) $page['content_html'],
                    $document->assets,
                    $document->hydration + ['derived_views_applied' => true],
                    $document->provenance + ['derived_views' => 'pagebuilder_route_metadata'],
                );
                $documentIr = $page['document_ir'];
                if (! $documentIr instanceof DocumentIr) {
                    throw new PortableConfigurationException(
                        'PAGE_BUILDER_DOCUMENT_IR_REQUIRED',
                        "Page [{$page['url']}] has no typed Document IR.",
                    );
                }
                $declarative = $declarativePipeline->compose(
                    $documentIr,
                    (string) $page['output'],
                    (string) $page['title'],
                    $outlineDepth,
                    $document,
                    $composition,
                    $layoutConfiguration,
                    $declarativePlan->provenance,
                );
                $renderedMainHash = hash('sha256', $document->html);
                $composedMainHash = hash('sha256', (string) ($declarative->artifact->hydration['regions']['main'] ?? ''));
                if (! hash_equals($renderedMainHash, $composedMainHash)) {
                    throw new PortableConfigurationException(
                        'DECLARATIVE_RENDERED_CONTENT_PARITY_FAILED',
                        "Rendered page [{$page['url']}] changed during declarative composition.",
                    );
                }
                $page['declarative_pipeline'] = [
                    'status' => 'published',
                    'plan_hash' => $declarative->plan->canonicalHash(),
                    'assets' => $declarative->artifact->assets,
                    'main_source' => $declarative->artifact->hydration['main_source'] ?? null,
                    'document_ir' => [
                        'schema' => 'docara.document_ir.v1',
                        'source' => $documentIr->source,
                        'nodes' => count($documentIr->allNodes()),
                        'sha256' => $documentIr->canonicalHash(),
                    ],
                    'composition_recipe_primary' => $declarative->plan->provenance['composition_recipe_primary'] ?? null,
                ];
                array_push($requiredSmartAssets, ...$declarative->artifact->assets);
                $outputPath = rtrim($destination, '/\\') . '/' . $page['output'];
                $this->files->ensureDirectoryExists(dirname($outputPath));
                $draft = $publisher->render(
                    $page,
                    $activeNavigation,
                    $siteTitle,
                    $page['components']->assetPlan,
                    $declarative,
                );
                $draft = $localeLinkProjectors[$pageLocale]->project($draft);
                $componentKeys = [];
                foreach ($page['components']->normalizedCalls as $call) {
                    if (is_array($call) && is_string($call['id'] ?? null)) {
                        $componentKeys[] = $call['id'];
                    }
                }
                $exactFrameworkPlan = $runtime->planAssetsForHtml($draft, $componentKeys);
                $page['components'] = $page['components']->withAssetPlan($exactFrameworkPlan);
                $rendered = $publisher->render(
                    $page,
                    $activeNavigation,
                    $siteTitle,
                    $exactFrameworkPlan,
                    $declarative,
                );
                $rendered = $localeLinkProjectors[$pageLocale]->project($rendered);
                $finalFrameworkPlan = $runtime->planAssetsForHtml($rendered, $componentKeys);
                if ($finalFrameworkPlan->headHtml() !== $exactFrameworkPlan->headHtml()
                    || $finalFrameworkPlan->shellCssLinks() !== $exactFrameworkPlan->shellCssLinks()
                ) {
                    $page['components'] = $page['components']->withAssetPlan($finalFrameworkPlan);
                    $rendered = $publisher->render(
                        $page,
                        $activeNavigation,
                        $siteTitle,
                        $finalFrameworkPlan,
                        $declarative,
                    );
                    $rendered = $localeLinkProjectors[$pageLocale]->project($rendered);
                    $verifiedFrameworkPlan = $runtime->planAssetsForHtml($rendered, $componentKeys);
                    if ($verifiedFrameworkPlan->headHtml() !== $finalFrameworkPlan->headHtml()
                        || $verifiedFrameworkPlan->shellCssLinks() !== $finalFrameworkPlan->shellCssLinks()
                    ) {
                        throw new PortableConfigurationException(
                            'FRAMEWORK_ASSET_PLAN_NOT_STABLE',
                            "Framework assets for [{$page['output']}] do not converge after rendering.",
                        );
                    }
                    $finalFrameworkPlan = $verifiedFrameworkPlan;
                }
                // The page links one URL per first-frame segment for now;
                // once every closure is known the segments are grouped into
                // shared stylesheets and the links replaced (see below).
                $pageShellSegments = [];
                foreach ($finalFrameworkPlan->generatedAssets as $generatedAsset) {
                    $generatedAssetSha256 = is_array($generatedAsset) ? ($generatedAsset['sha256'] ?? null) : null;
                    if (! is_string($generatedAssetSha256)
                        || preg_match('/^[a-f0-9]{64}$/D', $generatedAssetSha256) !== 1
                        || ! is_string($generatedAsset['content'] ?? null)
                    ) {
                        throw new PortableConfigurationException(
                            'DECLARATIVE_GENERATED_ASSET_INVALID',
                            "Framework assets for [{$page['output']}] have no immutable generated asset identity.",
                        );
                    }
                    $shellSegments[$generatedAssetSha256] ??= $generatedAsset;
                    $pageShellSegments[] = $generatedAssetSha256;
                }
                if ($pageShellSegments === []) {
                    throw new PortableConfigurationException(
                        'DECLARATIVE_GENERATED_ASSET_INVALID',
                        "Framework assets for [{$page['output']}] have no immutable generated asset identity.",
                    );
                }
                $shellClosures[(string) $page['output']] = $pageShellSegments;
                $shellSegmentLinks[(string) $page['output']] = $finalFrameworkPlan->shellCssLinks();
                $shellAfterPaint[(string) $page['output']] = array_column($shellSegmentLinks[(string) $page['output']], 'after_paint');
                $shellPageUrls[(string) $page['output']] = (string) $page['url'];
                $shellRuntimePair = $finalFrameworkPlan->runtimePair;
                $frameworkAssetPlanReceipts[(string) $page['output']] = $finalFrameworkPlan->receipt();
                $inlineExampleIds->assertUnique($rendered, (string) $page['page_path']);
                $this->files->put($outputPath, $rendered);

                /** @var ResolvedPagePlan $plan */
                $plan = $page['plan'];
                $record = [
                    'canonical_hash' => $plan->canonicalHash(),
                    'page_path' => $page['page_path'],
                    'page_source_kind' => $page['page_source_kind'] ?? 'generated_projection',
                    'title' => $page['title'],
                    'description' => $page['description'],
                    'locale' => $page['locale'],
                    'translation_key' => $page['translation_key'],
                    ...(isset($page['translation_fallback']) ? ['translation_fallback' => $page['translation_fallback']] : []),
                    ...(isset($page['robots']) ? ['robots' => $page['robots']] : []),
                    ...(($page['not_found'] ?? false) === true ? ['not_found' => true] : []),
                    'tags' => $page['tags'] ?? [],
                    'output' => $page['output'],
                    'url' => $page['url'],
                    'resolved_page_plan' => $plan->toArray(),
                    'component_runtime' => $page['components']->toArray(),
                    'publisher' => [
                        'id' => $publisher->id(),
                        'html_sha256' => hash('sha256', $rendered),
                    ],
                    'declarative_pipeline' => $page['declarative_pipeline'],
                    'composition_recipe' => $page['composition_recipe'] ?? null,
                    'input_chain' => [
                        'resolved_plan_sha256' => $plan->canonicalHash(),
                        'trace' => $plan->trace,
                        'document_ir_sha256' => $documentIr->canonicalHash(),
                        'framework_lock_sha256' => self::frameworkLockHash($plan->frameworkLock, $frameworkLockHash),
                        'component_runtime_sha256' => hash('sha256', CanonicalJson::encode($page['components']->toArray())),
                    ],
                ];
                $diagnostics->put((string) $page['url'], $record);
                $renderedHtmlHashes[(string) $page['url']] = $record['publisher']['html_sha256'];
                $result->put((string) $page['url'], self::buildResultRecord($record));
                unset($record, $page, $plan, $document, $documentIr, $declarative, $draft, $rendered);
            }
            $shellStylesheets = (new PortableShellStylesheets($runtime))->plan(
                $shellClosures,
                $shellSegments,
                $selectedPageUrl === null ? null : $existingShellStylesheets,
                $existingFrameworkAssetPlanReceipts,
                $shellAfterPaint,
            );
            unset($shellSegments);
            foreach ($localeDestinations as $localeDestination) {
                if ($shellStylesheets['publish'] !== []) {
                    (new PortablePublisherAssetPublisher($this->files, $smartRegistry))
                        ->publishFrameworkAssetPlans($localeDestination, [new FrameworkAssetPlan(
                            $shellRuntimePair,
                            [],
                            $shellStylesheets['publish'],
                        )]);
                }
                foreach ($shellStylesheets['remove'] as $filename) {
                    $stale = rtrim($localeDestination, '/\\') . '/_docara/' . $filename;
                    if (preg_match('/^docara-shell\.[a-f0-9]{64}\.css$/D', $filename) !== 1
                        || ($this->files->exists($stale) && ! $this->files->delete($stale))
                    ) {
                        throw new PortableConfigurationException(
                            'DECLARATIVE_GENERATED_ASSET_PUBLICATION_FAILED',
                            $filename,
                        );
                    }
                }
            }
            foreach ($shellStylesheets['links'] as $output => $stylesheetLinks) {
                $outputPath = rtrim($destination, '/\\') . '/' . $output;
                $relinked = PortableShellStylesheets::relink(
                    (string) $this->files->get($outputPath),
                    $shellSegmentLinks[$output],
                    $stylesheetLinks,
                );
                $this->files->put($outputPath, $relinked);
                $pageUrl = $shellPageUrls[$output];
                $relinkedHash = hash('sha256', $relinked);
                $diagnostics->replaceHtmlHash($pageUrl, $renderedHtmlHashes[$pageUrl], $relinkedHash);
                $resultRecord = $result->get($pageUrl);
                $resultRecord['publisher']['html_sha256'] = $relinkedHash;
                $result->put($pageUrl, $resultRecord);
            }
            unset($shellClosures, $shellSegmentLinks, $shellAfterPaint, $shellPageUrls);
            $orderedDiagnosticUrls = $this->orderedDiagnosticUrls($contextPages, $diagnostics);
            $discoveryFiles = $siteDiscovery === null ? [] : $this->discoveryFiles(
                $siteDiscovery,
                $contextPages,
                $navigations[$defaultLocale->tag->value()] ?? [],
                $siteTitle,
                $localeRegistry,
                $localeUrls,
            );
            unset($pagesToRender, $contextPages, $initialFrameworkPlans, $renderedHtmlHashes);
            gc_collect_cycles();
            foreach ($diagnostics->pipelineAssets() as $assetKey) {
                if (is_string($assetKey)) {
                    $requiredSmartAssets[] = $assetKey;
                }
            }
            $requiredSmartAssets = array_values(array_unique($requiredSmartAssets));
            $redirectPublisher->publish($redirectPlan, $destination);
            $localeRoutePublisher->publish($localeRoutePlan, $destination);
            $this->copyContentAssets($contentAssets, $destination);
            $brandPublisher->publish($brandPlan['assets'], $destination);
            $portal?->assertNoPortalFiles($destination);
            foreach ($discoveryFiles as $discoveryFile => $discoveryContents) {
                $discoveryPath = rtrim($destination, '/\\') . '/' . $discoveryFile;
                if ($selectedPageUrl === null && (file_exists($discoveryPath) || is_link($discoveryPath))) {
                    throw new PortableConfigurationException(
                        'DISCOVERY_FILE_COLLISION',
                        "The site already publishes [$discoveryFile]; remove it from the content or remove site_url.",
                    );
                }
                $this->files->put($discoveryPath, $discoveryContents);
            }
            if ($themeStylesheet !== null) {
                $this->files->ensureDirectoryExists(rtrim($destination, '/\\') . '/_docara');
                $this->files->put(
                    rtrim($destination, '/\\') . '/_docara/' . $themeStylesheet['receipt']['stylesheet']['filename'],
                    $themeStylesheet['content'],
                );
            }
            ksort($frameworkAssetPlanReceipts, SORT_STRING);
            // The packets to publish follow the effective lock, which is the
            // bundled release's when the project lock names a superseded one.
            $effectiveFrameworkLock = FrameworkManifestRepository::bundled(
                FrameworkLock::fromArray($buildBasePlan->frameworkLock),
            )->effectiveLock()->toArray();
            foreach ($localeDestinations as $localeDestination) {
                $this->publishFrameworkAssets($buildBasePlan->frameworkLock, $localeDestination);
                $assetPublisher = new PortablePublisherAssetPublisher(
                    $this->files,
                    $smartRegistry,
                    $effectiveFrameworkLock,
                );
                // Pages are final here, so they decide which optional vendor
                // groups (diagrams, math, icon families) the site carries.
                $assetPublisher->publish(
                    $localeDestination,
                    $requiredSmartAssets,
                    null,
                    PortableVendorAssetSelection::fromBuild($localeDestination),
                );
            }
            $pagesBeforeTransforms = ($site['page_transforms'] ?? []) !== [] && $runtime !== null
                ? $this->pageHashes($destination, array_keys($frameworkAssetPlanReceipts))
                : [];
            $this->runPageTransforms($root, $destination, $site['page_transforms'] ?? []);
            // A transform that edits a page's markup changes what its
            // Framework asset plan was made from, so the plan of each page it
            // changed is made again from the final HTML, the way verify-static
            // checks it.
            foreach ($pagesBeforeTransforms as $output => $before) {
                $html = $this->files->get(rtrim($destination, '/\\') . '/' . $output);
                if (hash('sha256', $html) !== $before) {
                    $frameworkAssetPlanReceipts[$output] = $runtime->planAssetsForHtml($html)->receipt();
                }
            }
            if (($site['page_transforms'] ?? []) !== []) {
                // A transform may change what the pages use.
                foreach ($localeDestinations as $localeDestination) {
                    (new PortablePublisherAssetPublisher($this->files, $smartRegistry, $effectiveFrameworkLock))->publish(
                        $localeDestination,
                        $requiredSmartAssets,
                        null,
                        PortableVendorAssetSelection::fromBuild($localeDestination),
                    );
                }
            }
            $performanceReceipt = (new PortablePerformanceReceipt($this->files))->publish(
                $destination,
                (string) ($site['base_url'] ?? '/'),
                $diagnostics->outputs($orderedDiagnosticUrls),
            );
            $diagnosticPath = rtrim($destination, '/\\') . '/.docara/resolved-page-plans.json';
            $this->files->ensureDirectoryExists(dirname($diagnosticPath));
            $diagnosticStream = @fopen($diagnosticPath, 'wb');
            if (! is_resource($diagnosticStream)) {
                throw new PortableConfigurationException(
                    'PORTABLE_DIAGNOSTIC_WRITE_FAILED',
                    'The resolved page plans could not be opened for writing.',
                );
            }
            try {
                CanonicalJson::writePretty($diagnosticStream, [
                    'schema' => 'docara.resolved_page_plans.v1',
                    'build' => [
                        'purpose' => $purpose->value,
                        'locale' => $buildLocale,
                        'documentation_version' => $documentationVersion,
                        'engine' => $engineRevision,
                        'dependencies' => $dependencyLock,
                        'framework' => [
                            'lock_sha256' => hash('sha256', CanonicalJson::encode($buildBasePlan->frameworkLock)),
                            'runtime' => $buildBasePlan->frameworkLock['runtime'],
                            'manifests' => $buildBasePlan->frameworkLock['manifests'],
                            'asset_projection' => $buildBasePlan->frameworkLock['asset_projection'],
                            'dynamic_asset_projection' => $buildBasePlan->frameworkLock['dynamic_asset_projection'] ?? null,
                            'shell' => [
                                'schema' => 'docara.framework_asset_plans.v2',
                                'mode' => 'production_exact',
                                'plans' => $frameworkAssetPlanReceipts,
                                'stylesheets' => $shellStylesheets['receipt'],
                            ],
                            'portable_smart_asset_projection' => (new FrameworkPortableAssetProjection($smartRegistry))
                                ->forKeys($requiredSmartAssets),
                        ],
                        'production_inputs' => $runtimeMetadata->productionInputGroups(),
                        'public_projections' => [
                            'design_atlas_sha256' => $atlasReceipt['content_sha256'],
                            'schema_reference_sha256' => $schemaReferenceReceipt['content_sha256'],
                            'examples_sha256' => $exampleReceipt['content_sha256'],
                            'performance_sha256' => $performanceReceipt['content_sha256'],
                        ],
                        'component_catalog_sha256' => hash('sha256', CanonicalJson::encode($effectiveComponentCatalog)),
                        'publisher' => $publisher->id(),
                        'locale_sources' => $this->localeSourceHashes($root, $contentContexts),
                        ...($themeStylesheet === null ? [] : ['theme' => $themeStylesheet['receipt']]),
                    ],
                    'pages' => $diagnostics->fragments($orderedDiagnosticUrls),
                ]);
            } finally {
                fclose($diagnosticStream);
                $diagnostics->close();
            }
            $this->promoteCandidate($root, $destination, $finalDestination);
        } catch (\Throwable $exception) {
            if ($this->files->isDirectory($destination) && ! is_link($destination)) {
                $this->files->deleteDirectory($destination);
            }
            throw $exception;
        }

        return $result;
    }

    /** @return array<string, mixed>|null */
    private function compositionRecipe(FileRecipeCompiler $recipeCompiler, string $root, ResolvedPagePlan $plan): ?array
    {
        $descriptor = $plan->frontMatter['composition_recipe'] ?? null;
        if (! is_string($descriptor)) {
            return null;
        }
        if (trim($plan->markdown) !== '') {
            throw new PortableConfigurationException(
                'COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT',
                "Recipe page [{$plan->page}] must keep its visible content in the Recipe sources.",
            );
        }

        return $recipeCompiler->compile($root, $descriptor);
    }

    /**
     * The Recipe runtime of the Framework distribution named by
     * DOCARA_SIMAI_UI_ROOT (or SIMAI_UI_ROOT), else the one Docara bundles.
     */
    private function recipeCompilerFromEnvironment(): ?FileRecipeCompiler
    {
        $frameworkRoot = getenv('DOCARA_SIMAI_UI_ROOT');
        if (! is_string($frameworkRoot) || $frameworkRoot === '') {
            $frameworkRoot = getenv('SIMAI_UI_ROOT');
        }
        if (! is_string($frameworkRoot) || $frameworkRoot === '') {
            $frameworkRoot = FileRecipeCompiler::bundledFrameworkRoot();
        }
        if (! is_string($frameworkRoot) || $frameworkRoot === '') {
            return null;
        }
        $node = getenv('DOCARA_NODE_BINARY');
        if (! is_string($node) || $node === '') {
            $node = (new ExecutableFinder)->find('node');
        }
        if (! is_string($node) || $node === '') {
            throw new PortableConfigurationException(
                'COMPOSITION_RECIPE_RUNTIME_REQUIRED',
                'Docara build needs Node.js 20 or newer to run the SIMAI Framework page composition code, and no node was found on PATH. Install Node.js, or set DOCARA_NODE_BINARY to the path of the node binary.',
            );
        }

        return FileRecipeCompiler::fromFrameworkDistribution($node, $frameworkRoot);
    }

    /** @return array<string, mixed> */
    private function siteConfiguration(string $root): array
    {
        $path = $root . '/docara.json';
        try {
            $site = json_decode((string) @file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new PortableConfigurationException('JSON_INVALID', 'docara.json is not valid JSON.', $exception);
        }
        (new SchemaRepository)->assertValid($site, 'site.schema.json');
        if (! is_array($site)) {
            throw new PortableConfigurationException('JSON_OBJECT_REQUIRED', 'docara.json must contain an object.');
        }

        return $site;
    }

    private function realDirectory(string $path, string $code): string
    {
        if (is_link($path) || ($real = realpath($path)) === false || ! is_dir($real)) {
            throw new PortableConfigurationException($code, "Directory [$path] is missing or unsafe.");
        }

        return FilesystemPath::normalize($real);
    }

    private function confinedDirectory(string $root, string $relative): string
    {
        if ($relative === '' || str_starts_with($relative, '/') || str_contains($relative, '\\')) {
            throw new PortableConfigurationException('CONTENT_ROOT_INVALID', 'content_root must be a safe relative directory.');
        }
        $candidate = $root;
        foreach (explode('/', $relative) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                throw new PortableConfigurationException('CONTENT_ROOT_INVALID', 'content_root contains a forbidden segment.');
            }
            $candidate .= DIRECTORY_SEPARATOR . $segment;
            if (is_link($candidate)) {
                throw new PortableConfigurationException('SYMLINK_FORBIDDEN', 'content_root traverses a symbolic link.');
            }
        }
        $real = $this->realDirectory($candidate, 'CONTENT_ROOT_NOT_FOUND');
        if (! FilesystemPath::isWithin($real, $root)) {
            throw new PortableConfigurationException('PATH_ESCAPE_FORBIDDEN', 'content_root escapes the portable site root.');
        }

        return $real;
    }

    /**
     * @param  list<array<string, mixed>>  $pages
     * @return array<string, mixed>
     */
    private function pageMetadata(array $pages, PageRevisions $revisions, string $documentationVersion): array
    {
        $records = [];
        foreach ($pages as $page) {
            $source = (string) ($page['page_path'] ?? '');
            $revision = $revisions->of($source);
            $records[] = [
                'url' => (string) ($page['url'] ?? '/'),
                'title' => (string) ($page['title'] ?? ''),
                'locale' => (string) ($page['locale'] ?? ''),
                'source' => $source,
                'documentation_version' => $documentationVersion,
                'updated_at' => $revision['updated_at'] ?? null,
                'revision' => $revision['revision'] ?? null,
                'author' => $revision['author'] ?? null,
            ];
        }
        usort($records, static fn (array $left, array $right): int => strcmp($left['url'], $right['url']));

        return [
            'schema' => 'docara.page_metadata.v1',
            'documentation_version' => $documentationVersion,
            'pages' => $records,
        ];
    }

    /** @return array{url:string,output:string} */
    private function route(
        ResolvedPagePlan $plan,
        string $contentRoot,
        LocaleUrlProjector $urls,
        string $locale,
    ): array {
        $slug = $plan->configuration['slug'] ?? null;
        if (! is_string($slug) || $slug === '') {
            $slug = substr($plan->page, strlen(rtrim($contentRoot, '/') . '/'));
            $slug = preg_replace('/\.(?:md|markdown)$/i', '', $slug) ?? $slug;
            if ($slug === 'index') {
                $slug = '';
            } elseif (str_ends_with($slug, '/index')) {
                $slug = substr($slug, 0, -strlen('/index'));
            }
        }
        $slug = trim(str_replace('\\', '/', $slug), '/');
        $segments = $slug === '' ? [] : explode('/', $slug);
        $firstSegment = strtolower($segments[0] ?? '');
        if (in_array($firstSegment, ['_docara', '.docara'], true)) {
            throw new PortableConfigurationException(
                'PAGE_SLUG_RESERVED',
                "Page [{$plan->page}] targets a reserved Docara namespace.",
            );
        }
        if ($slug !== ''
            && preg_match(
                '/^[a-z0-9](?:[a-z0-9._-]*[a-z0-9_-])?(?:\/[a-z0-9](?:[a-z0-9._-]*[a-z0-9_-])?)*$/D',
                $slug,
            ) !== 1
        ) {
            throw new PortableConfigurationException('PAGE_SLUG_INVALID', "Page [{$plan->page}] has an unsafe slug.");
        }
        $encoded = implode('/', array_map('rawurlencode', $slug === '' ? [] : explode('/', $slug)));

        return $urls->page($locale, $encoded);
    }

    /**
     * sitemap.xml, robots.txt and llms.txt for a site with site_url.
     *
     * @param  list<array<string, mixed>>  $pages
     * @param  list<array<string, mixed>>  $navigation  the default locale's visible navigation
     * @return array<string, string>
     */
    private function discoveryFiles(
        SiteDiscovery $discovery,
        array $pages,
        array $navigation,
        string $siteTitle,
        LocaleRegistry $locales,
        LocaleUrlProjector $urls,
    ): array {
        $records = [];
        $published = [];
        foreach ($pages as $page) {
            $record = [
                'url' => (string) $page['url'],
                'locale' => (string) $page['locale'],
                'title' => (string) ($page['title'] ?? ''),
                'description' => (string) ($page['description'] ?? ''),
                'translation_key' => (string) ($page['translation_key'] ?? $page['url']),
                'noindex' => ($page['robots'] ?? null) === 'noindex' && ($page['translation_fallback'] ?? null) === null,
                'translation_fallback' => $page['translation_fallback'] ?? null,
                'updated_at' => $page['updated_at'] ?? null,
            ];
            $records[] = $record;
            if (SiteDiscovery::indexable($record)) {
                $published[$record['url']] = $record;
            }
        }
        $sections = [];
        foreach ($navigation as $node) {
            if (($node['key'] ?? null) === '@home') {
                continue;
            }
            $url = $this->firstNavigationUrl($node);
            if ($url !== null && isset($published[$url])) {
                $sections[] = ['title' => (string) ($node['title'] ?? $published[$url]['title']), 'url' => $url];
            }
        }
        $defaultTag = $locales->default()->tag->value();
        $languages = [];
        foreach ([$defaultTag, ...array_keys($locales->all())] as $locale) {
            $home = $urls->home((string) $locale);
            if (isset($languages[$locale]) || ! isset($published[$home])) {
                continue;
            }
            $languages[$locale] = ['label' => $locales->get((string) $locale)->label, 'url' => $home, 'locale' => (string) $locale];
        }
        $homeDescription = $published[$urls->home($defaultTag)]['description'] ?? null;
        $copies = [];
        $fullText = [];
        $fullTextComplete = true;
        foreach ($pages as $page) {
            if (! is_string($page['markdown_copy_output'] ?? null)) {
                continue;
            }
            $plan = $page['plan'] ?? null;
            if (! $plan instanceof ResolvedPagePlan) {
                // An incremental build knows only the pages it renders; the
                // other copies and llms-full.txt stay from the full build.
                $fullTextComplete = $fullTextComplete && (string) $page['locale'] !== $defaultTag;

                continue;
            }
            $copy = SiteDiscovery::markdownCopy(
                (string) ($page['title'] ?? ''),
                (string) ($page['description'] ?? ''),
                $discovery->absolute((string) $page['url']),
                PreservedBlocks::strip($plan->markdown),
                $discovery->origin,
            );
            $copies[$page['markdown_copy_output']] = $copy;
            if ((string) $page['locale'] === $defaultTag) {
                $fullText[(string) $page['url']] = $copy;
            }
        }
        ksort($fullText, SORT_STRING);

        return [
            ...$discovery->files(
                $records,
                $sections,
                $siteTitle,
                is_string($homeDescription) && trim($homeDescription) !== '' ? $homeDescription : null,
                array_values($languages),
                $fullTextComplete ? array_values($fullText) : null,
            ),
            ...$copies,
        ];
    }

    /** @param array<string, mixed> $node */
    private function firstNavigationUrl(array $node): ?string
    {
        if (is_string($node['url'] ?? null)) {
            return $node['url'];
        }
        foreach (is_array($node['children'] ?? null) ? $node['children'] : [] as $child) {
            $url = is_array($child) ? $this->firstNavigationUrl($child) : null;
            if ($url !== null) {
                return $url;
            }
        }

        return null;
    }

    /**
     * locales.missing_page_policy source: each address a published locale
     * lacks, keyed by the Markdown path the page would have in that locale,
     * with the page of the fallback chain that stands in for it (the same
     * page `redirect` sends readers to). Only pages written in their own
     * language stand in.
     *
     * @param  list<array<string, mixed>>  $pages
     * @param  list<string>  $takenOutputs
     * @return array<string, array{action:string,status:string,key:string,locale:string,source_path:string,target_path:string,url:string,output:string}>
     */
    private function missingSourcePublications(
        array $pages,
        LocaleRegistry $locales,
        LocaleUrlProjector $urls,
        array $takenOutputs,
    ): array {
        $builtPaths = array_fill_keys(array_map(static fn (array $page): string => (string) $page['page_path'], $pages), true);
        $publications = [];
        $missing = (new PortableLocaleRoutePublisher($this->files))
            ->missingTranslations($pages, $locales, $urls, $takenOutputs, authoredOnly: true);
        foreach ($missing as $record) {
            $source = $record['source'];
            $sourcePath = (string) $source['page_path'];
            $sourceRoot = rtrim($locales->get((string) $source['locale'])->contentRoot, '/') . '/';
            $relativePath = str_starts_with($sourcePath, $sourceRoot) ? substr($sourcePath, strlen($sourceRoot)) : basename($sourcePath);
            $targetPath = rtrim($locales->get($record['locale'])->contentRoot, '/') . '/' . $relativePath;
            if (isset($builtPaths[$targetPath]) || isset($publications[$targetPath])) {
                // The locale has a file there under another translation key.
                continue;
            }
            $slug = (string) preg_replace('#(?:^|/)index\.html\z#', '', $record['relative_output']);
            $publications[$targetPath] = [
                'action' => TranslationPublicationGate::SOURCE_FALLBACK,
                'status' => LocaleMissingPagePolicy::MISSING_STATUS,
                'key' => (string) $source['translation_key'],
                'locale' => $record['locale'],
                'source_path' => $sourcePath,
                'target_path' => $targetPath,
                ...$urls->page($record['locale'], $slug),
            ];
        }

        return $publications;
    }

    /**
     * The plan of a target page whose translation is held back: the target's
     * route and settings with the source page's text. The page is kept out of
     * the search index, hreflang and the discovery files.
     *
     * @param  array{action:string,status:string,key:string,locale:string,source_path:?string,target_path:string}  $publication
     * @return array{0:ResolvedPagePlan,1:array{status:string,source_locale:string,source_direction:string,source_path:string,source_url:string,source_label:string}}
     */
    private function sourceFallbackPlan(
        PortableConfigurationLoader $loader,
        ResolvedPagePlan $target,
        array $publication,
        LocaleRegistry $locales,
        LocaleUrlProjector $urls,
    ): array {
        $sourcePath = (string) $publication['source_path'];
        $source = $loader->resolve($sourcePath);
        $sourceLocale = $locales->forPage($sourcePath);
        $sourceUrl = $this->route($source, $sourceLocale->contentRoot, $urls, $sourceLocale->tag->value())['url'];
        $configuration = $target->configuration;
        $configuration['search'] = [
            ...(is_array($configuration['search'] ?? null) ? $configuration['search'] : []),
            'indexed' => false,
        ];
        // An absent page has no text of its own: only the source's counts.
        $trace = ($publication['status'] ?? null) === LocaleMissingPagePolicy::MISSING_STATUS
            ? array_values(array_filter($target->trace, static fn (array $record): bool => ($record['role'] ?? null) !== 'content'))
            : $target->trace;
        foreach ($source->trace as $record) {
            if (($record['role'] ?? null) === 'content') {
                $trace[] = $record;
            }
        }

        return [
            new ResolvedPagePlan(
                $source->page,
                $source->markdown,
                $configuration,
                $target->frameworkLock,
                $trace,
                $target->provenance,
                $source->frontMatter,
            ),
            [
                'status' => (string) $publication['status'],
                'source_locale' => $sourceLocale->tag->value(),
                'source_direction' => $sourceLocale->direction,
                'source_path' => $sourcePath,
                'source_url' => $sourceUrl,
                'source_label' => $sourceLocale->label,
            ],
        ];
    }

    private function translationKey(ResolvedPagePlan $plan, string $contentRoot): string
    {
        return (string) ($plan->frontMatter['translation_key']
            ?? substr($plan->page, strlen(rtrim($contentRoot, '/') . '/')));
    }

    private function pageTitle(ResolvedPagePlan $plan): string
    {
        if (is_string($plan->frontMatter['title'] ?? null)) {
            return $plan->frontMatter['title'];
        }
        $titleSource = $plan->provenance['/title'] ?? '';
        if (str_ends_with($titleSource, '.page.json') && is_string($plan->configuration['title'] ?? null)) {
            return $plan->configuration['title'];
        }
        if (preg_match('/^#\s+(.+)$/mu', $plan->markdown, $match) === 1) {
            return trim(preg_replace('/[*_`]+/', '', $match[1]) ?? $match[1]);
        }

        return (string) ($plan->configuration['title'] ?? pathinfo($plan->page, PATHINFO_FILENAME));
    }

    private function pageDescription(ResolvedPagePlan $plan): string
    {
        if (is_string($plan->frontMatter['description'] ?? null)) {
            return $plan->frontMatter['description'];
        }
        $configured = trim((string) ($plan->configuration['description'] ?? ''));
        if ($configured !== '') {
            return $configured;
        }

        // The first plain paragraph describes the page, unless it is a lead-in
        // that ends with a colon and introduces a list or table. Then the
        // sentences before the lead-in sentence describe the page; a one-sentence
        // lead-in gives way to the next paragraph of the introduction, and is
        // used as written only when the introduction has nothing else.
        $leadIn = null;
        $paragraph = [];
        $insideFence = false;
        foreach ([...(preg_split('/\R/u', $plan->markdown) ?: []), ''] as $line) {
            $trimmed = trim($line);
            if (str_starts_with($trimmed, '```') || str_starts_with($trimmed, '~~~')) {
                $insideFence = ! $insideFence;

                continue;
            }
            if ($insideFence) {
                continue;
            }
            if ($trimmed === '') {
                if ($paragraph === []) {
                    continue;
                }
                $description = $this->plainDescription(implode(' ', $paragraph));
                $paragraph = [];
                if (! str_ends_with($description, ':')) {
                    return $description;
                }
                $sentences = preg_split('/(?<=[.!?…])\s+/u', $description) ?: [$description];
                array_pop($sentences);
                if ($sentences !== []) {
                    return trim(implode(' ', $sentences));
                }
                $leadIn ??= $description;

                continue;
            }
            if ($paragraph === [] && $leadIn !== null && str_starts_with($trimmed, '#')) {
                break;
            }
            if ($paragraph === [] && (
                str_starts_with($trimmed, '#')
                || str_starts_with($trimmed, ':::')
                || str_starts_with($trimmed, '<!--')
                || str_starts_with($trimmed, '|')
                || preg_match('/^(?:[-*+]\s|\d+[.)]\s|>\s)/u', $trimmed) === 1
            )) {
                continue;
            }
            $paragraph[] = $trimmed;
        }

        return $leadIn ?? '';
    }

    private function plainDescription(string $paragraph): string
    {
        $description = trim($paragraph);
        $description = preg_replace('/!\[([^]]*)]\([^)]*\)/u', '$1', $description) ?? $description;
        $description = preg_replace('/\[([^]]+)]\([^)]*\)/u', '$1', $description) ?? $description;
        $description = preg_replace('/[*_`~]+/u', '', $description) ?? $description;

        return trim($description);
    }

    /**
     * Header items name site routes from the site root, like Markdown links.
     *
     * @param  array<string, mixed>  $navigation
     * @return array<string, mixed>
     */
    private function rebasedHeaderNavigation(array $navigation, string $deploymentBase): array
    {
        if (! is_array($navigation['items'] ?? null)) {
            return $navigation;
        }
        foreach ($navigation['items'] as $index => $item) {
            if (is_array($item) && is_string($item['href'] ?? null)) {
                $navigation['items'][$index]['href'] = LocaleInternalLinkProjector::rebase($item['href'], $deploymentBase);
            }
            if (is_array($item) && is_array($item['sections'] ?? null)) {
                $navigation['items'][$index]['sections'] = array_map(
                    static fn ($section) => is_string($section) ? LocaleInternalLinkProjector::rebase($section, $deploymentBase) : $section,
                    $item['sections'],
                );
            }
        }

        return $navigation;
    }

    private function homeUrl(string $baseUrl): string
    {
        $base = trim($baseUrl, '/');

        return $base === '' ? '/' : '/' . $base . '/';
    }

    private function localeHomeUrl(string $baseUrl, string $publicPrefix): string
    {
        $path = implode('/', array_filter([
            trim($baseUrl, '/'),
            trim($publicPrefix, '/'),
        ], static fn (string $part): bool => $part !== ''));

        return $path === '' ? '/' : '/' . $path . '/';
    }

    /** @param PageSource[] $sources */
    private function assertMissingPagePolicy(
        array $sources,
        LocaleRegistry $locales,
        LocaleMissingPagePolicy $policy,
    ): void {
        if ($policy->value !== LocaleMissingPagePolicy::ERROR) {
            return;
        }

        $routes = [];
        foreach ($sources as $source) {
            $routes[$source->route][$source->locale] = $source->path;
        }
        ksort($routes, SORT_STRING);
        foreach ($routes as $route => $owners) {
            foreach ($locales->all() as $locale => $definition) {
                if (isset($owners[$locale])) {
                    continue;
                }
                $expected = rtrim($definition->contentRoot, '/') . '/'
                    . ($route === '' ? 'index' : $route) . '.md';
                throw new PortableConfigurationException(
                    'LOCALE_PAGE_MISSING',
                    "Locale [$locale] has no Markdown owner for route [$route]. Expected source [$expected] because locales.missing_page_policy is error.",
                );
            }
        }
    }

    private function normalizePageSelector(string $selector): string
    {
        $selector = trim($selector);
        $path = parse_url($selector, PHP_URL_PATH);
        if (! is_string($path) || $path === '' || str_contains($path, '\\')) {
            throw new PortableConfigurationException(
                'PORTABLE_PAGE_SELECTOR_INVALID',
                'The page selector must be a public URL such as [/ru/components/inline/badge/].',
            );
        }

        $segments = array_values(array_filter(
            explode('/', trim($path, '/')),
            static fn (string $segment): bool => $segment !== '',
        ));
        foreach ($segments as $segment) {
            if ($segment === '.' || $segment === '..') {
                throw new PortableConfigurationException(
                    'PORTABLE_PAGE_SELECTOR_INVALID',
                    'The page selector contains a forbidden path segment.',
                );
            }
        }

        return $segments === [] ? '/' : '/' . implode('/', $segments) . '/';
    }

    /**
     * The pages without the not-found page, which has no place in the
     * navigation, backlinks, locale link routes or page metadata.
     *
     * @param  list<array<string, mixed>>  $pages
     * @return list<array<string, mixed>>
     */
    private static function withoutNotFound(array $pages): array
    {
        return array_values(array_filter(
            $pages,
            static fn (array $page): bool => ($page['not_found'] ?? false) !== true,
        ));
    }

    private function observe(string $event, string $subject): void
    {
        if ($this->observer instanceof \Closure) {
            ($this->observer)($event, $subject);
        }
    }

    /**
     * Rebuild only the selected physical source while retaining the complete
     * route/navigation identity from the existing full-build diagnostics.
     * Diagnostic records are metadata input here; they are never rendered as
     * page content and never replace the selected Markdown owner.
     *
     * @param  array<string, array<string, mixed>>  $diagnosticsByUrl
     * @param  list<array<string, mixed>>  $selectedPages
     * @return list<array<string, mixed>>
     */
    private function contextPagesFromDiagnostics(array $diagnosticsByUrl, array $selectedPages): array
    {
        $selectedByUrl = [];
        foreach ($selectedPages as $page) {
            $selectedByUrl[(string) $page['url']] = $page;
        }

        $pages = [];
        foreach ($diagnosticsByUrl as $url => $record) {
            if (isset($selectedByUrl[$url])) {
                $pages[] = $selectedByUrl[$url];

                continue;
            }
            $resolved = is_array($record['resolved_page_plan'] ?? null)
                ? $record['resolved_page_plan']
                : [];
            $configuration = is_array($resolved['configuration'] ?? null)
                ? $resolved['configuration']
                : [];
            $pagePath = (string) ($record['page_path'] ?? $resolved['page'] ?? '');
            $pages[] = [
                'page_path' => $pagePath,
                'page_source_kind' => (string) ($record['page_source_kind'] ?? 'generated_projection'),
                'title' => (string) ($record['title'] ?? ''),
                'description' => (string) ($record['description'] ?? ''),
                'locale' => (string) ($record['locale'] ?? $configuration['locale'] ?? ''),
                'translation_key' => (string) ($record['translation_key'] ?? $pagePath),
                ...(is_array($record['translation_fallback'] ?? null) ? ['translation_fallback' => $record['translation_fallback']] : []),
                ...(is_string($record['robots'] ?? null) ? ['robots' => $record['robots']] : []),
                ...(($record['not_found'] ?? false) === true ? ['not_found' => true] : []),
                'preset' => (string) ($configuration['preset'] ?? 'docs'),
                'navigation_hidden' => (bool) data_get($configuration, 'navigation.hidden', false),
                'navigation_order' => data_get($configuration, 'navigation.order'),
                'search_enabled' => (bool) data_get($configuration, 'search.enabled', false),
                'search_indexed' => (bool) data_get($configuration, 'search.indexed', true),
                'content_html' => '',
                'component_calls' => [],
                'url' => (string) $url,
                'output' => (string) ($record['output'] ?? ''),
            ];
        }

        if (count($selectedByUrl) !== 1 || count($pages) !== count($diagnosticsByUrl)) {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE',
                'The selected physical route does not match the complete build diagnostics. Run a full build first.',
            );
        }

        return $pages;
    }

    /**
     * The page records and build provenance of the complete build, read one
     * record at a time: a large site's file runs to gigabytes. With $each,
     * each valid record is handed over (URL, record) instead of being kept.
     *
     * @param  (callable(string, array<string, mixed>): void)|null  $each
     * @return array{array<string, array<string, mixed>>, array<string, mixed>}
     */
    private function existingDiagnostics(string $destination, ?callable $each = null): array
    {
        $path = BuildReceipts::existing($destination) . '/resolved-page-plans.json';
        $indexed = [];
        $invalidRecord = false;
        try {
            $plans = ResolvedPagePlans::open($path);
            try {
                foreach ($plans->pages() as $record) {
                    if (! is_array($record) || ! is_string($record['url'] ?? null)) {
                        $invalidRecord = true;

                        break;
                    }
                    if ($each !== null) {
                        $each($record['url'], $record);

                        continue;
                    }
                    $indexed[$record['url']] = $record;
                }
                $plans->finish();
            } finally {
                $plans->close();
            }
        } catch (\Throwable $exception) {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID',
                'The existing build does not contain valid complete diagnostics. Run a full build first.',
                $exception,
            );
        }
        if ($plans->pagesKind() !== 'list' || ! is_array($plans->build())) {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID',
                'The existing build diagnostics are incomplete. Run a full build first.',
            );
        }
        if ($invalidRecord) {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_DIAGNOSTICS_INVALID',
                'The existing build diagnostics contain an invalid page record. Run a full build first.',
            );
        }

        return [$indexed, $plans->build()];
    }

    /** @return array<string,mixed> */
    private function existingExampleReceipt(string $destination): array
    {
        $path = BuildReceipts::existing($destination) . '/examples.json';
        try {
            $document = json_decode((string) $this->files->get($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $exception) {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID',
                'The complete build has no valid project example receipt. Run a full build.',
                $exception,
            );
        }
        if (! is_array($document) || ($document['schema'] ?? null) !== 'docara.example_receipt.v1') {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_EXAMPLE_BASE_INVALID',
                'The complete build project example receipt is invalid. Run a full build.',
            );
        }

        return $document;
    }

    /** @param list<array{source:string,relative:string}> $assets */
    private function copyProjectExampleAssets(array $assets, string $destination): void
    {
        foreach ($assets as $asset) {
            $target = rtrim($destination, '/\\') . '/' . $asset['relative'];
            $this->files->ensureDirectoryExists(dirname($target));
            $this->files->copy($asset['source'], $target);
        }
    }

    /**
     * @param  array<string, array{root:string,path:string,prefix:string}>  $contentContexts
     * @return array<string, array{path:string,sha256:string}>
     */
    private function localeSourceHashes(string $root, array $contentContexts): array
    {
        $sources = [];
        foreach ($contentContexts as $locale => $context) {
            $relative = rtrim($context['root'], '/\\') . '/lang.json';
            $path = $root . '/' . $relative;
            if (! is_file($path) || is_link($path)) {
                continue;
            }
            $sources[$locale] = [
                'path' => $relative,
                'sha256' => hash_file('sha256', $path),
            ];
        }
        ksort($sources, SORT_STRING);

        return $sources;
    }

    /**
     * @param  array<int, array<string, mixed>>  $pages
     * @return list<string>
     */
    private function orderedDiagnosticUrls(array $pages, ResolvedPagePlanSpool $diagnostics): array
    {
        $ordered = [];
        foreach ($pages as $page) {
            $url = (string) $page['url'];
            if (! $diagnostics->has($url)) {
                throw new PortableConfigurationException(
                    'PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE',
                    "The existing build has no diagnostic record for [$url]. Run a full build first.",
                );
            }
            $ordered[] = $url;
        }

        return $ordered;
    }

    /**
     * What build() returns for a page: its record in resolved-page-plans.json
     * without the resolved plan and component runtime, which stay in the
     * receipt instead of being held for every page of the build.
     *
     * @param  array<string, mixed>  $record
     * @return array<string, mixed>
     */
    private static function buildResultRecord(array $record): array
    {
        unset($record['resolved_page_plan'], $record['component_runtime']);

        return $record;
    }

    /**
     * The pages without what only their rendering reads: the Document IR,
     * the rendered document and content, and the component runtime.
     *
     * @param  array<int, array<string, mixed>>  $pages
     * @return array<int, array<string, mixed>>
     */
    private static function withoutRenderInputs(array $pages): array
    {
        foreach ($pages as $index => $page) {
            unset(
                $page['document_artifact'],
                $page['document_ir'],
                $page['content_html'],
                $page['components'],
                $page['component_calls'],
            );
            $pages[$index] = $page;
        }

        return $pages;
    }

    /**
     * The hash of a Framework lock array, worked out once for the array that
     * every page of the build shares.
     *
     * @param  array<string, mixed>  $lock
     * @param  array{lock: array<string, mixed>, sha256: string}|null  $last
     */
    private static function frameworkLockHash(array $lock, ?array &$last): string
    {
        if ($last === null || $last['lock'] !== $lock) {
            $last = ['lock' => $lock, 'sha256' => hash('sha256', CanonicalJson::encode($lock))];
        }

        return $last['sha256'];
    }

    private function prepareDestination(string $root, string $destination): void
    {
        $this->assertDestinationShape($root, $destination);
        if ($this->files->isDirectory($destination)) {
            $this->files->cleanDirectory($destination);
        } else {
            $this->files->makeDirectory($destination, 0755, true);
        }
    }

    private function candidateDestination(string $root, string $destination): string
    {
        $this->assertDestinationShape($root, $destination);
        $candidate = rtrim($destination, '/\\') . '.docara-candidate';
        $this->assertDestinationShape($root, $candidate);

        return $candidate;
    }

    /**
     * Two builds into one folder share its candidate and rollback siblings,
     * so the second one stops at once instead of overwriting the first.
     * The lock file stays beside the build folder: removing it would let a
     * third build lock a new file while the second still holds the old one.
     *
     * @return resource
     */
    private function acquireBuildLock(string $destination)
    {
        $path = rtrim($destination, '/\\') . self::BUILD_LOCK_SUFFIX;
        if (is_link($path)) {
            throw new PortableConfigurationException(
                'DESTINATION_SYMLINK_FORBIDDEN',
                'Portable builds refuse a symbolic-link build lock file.',
            );
        }
        $handle = @fopen($path, 'c');
        if ($handle === false) {
            throw new PortableConfigurationException(
                'PORTABLE_BUILD_LOCK_FAILED',
                'The build lock file beside the build folder could not be opened.',
            );
        }
        if (! flock($handle, LOCK_EX | LOCK_NB)) {
            fclose($handle);

            throw new PortableConfigurationException(
                'PORTABLE_BUILD_IN_PROGRESS',
                'Another build into this folder is still running. Wait for it to finish, then build again.',
            );
        }

        return $handle;
    }

    private function releaseBuildLock(mixed $buildLock): void
    {
        if (is_resource($buildLock)) {
            flock($buildLock, LOCK_UN);
            fclose($buildLock);
        }
    }

    /** Whether a layout's regions call a component set's footer line. */
    private function usesSetPassport(mixed $layout): bool
    {
        foreach ((is_array($layout) && is_array($layout['regions'] ?? null) ? $layout['regions'] : []) as $region) {
            foreach ((is_array($region) && is_array($region['sections'] ?? null) ? $region['sections'] : []) as $section) {
                foreach ((is_array($section) && is_array($section['blocks'] ?? null) ? $section['blocks'] : []) as $block) {
                    if (is_array($block) && ($block['block'] ?? null) === 'shell.set-passport') {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private function promoteCandidate(string $root, string $candidate, string $destination): void
    {
        $this->assertDestinationShape($root, $candidate);
        $this->assertDestinationShape($root, $destination);
        if (is_link($candidate) || ! $this->files->isDirectory($candidate)) {
            throw new PortableConfigurationException(
                'DESTINATION_CANDIDATE_INVALID',
                'The completed portable build candidate is missing or unsafe.',
            );
        }

        $rollback = rtrim($destination, '/\\') . '.docara-rollback';
        $this->assertDestinationShape($root, $rollback);
        if (is_link($rollback)) {
            throw new PortableConfigurationException(
                'DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN',
                'Portable builds refuse to replace a symbolic-link rollback directory.',
            );
        }
        if ($this->files->isDirectory($rollback) && ! $this->files->deleteDirectory($rollback)) {
            throw new PortableConfigurationException(
                'DESTINATION_ROLLBACK_CLEANUP_FAILED',
                'A stale portable build rollback directory could not be removed.',
            );
        }

        // Receipts leave the published folder: they move from the candidate
        // to the sibling receipt directory together with the promotion.
        $stagedReceipts = BuildReceipts::stagingFor($candidate);
        $receipts = BuildReceipts::directoryFor($destination);
        $receiptsRollback = $receipts . '.rollback';
        $this->assertDestinationShape($root, $receipts);
        $this->assertDestinationShape($root, $receiptsRollback);
        if (is_link($stagedReceipts) || ! $this->files->isDirectory($stagedReceipts)) {
            throw new PortableConfigurationException(
                'DESTINATION_CANDIDATE_INVALID',
                'The completed portable build candidate has no build receipts.',
            );
        }
        if (is_link($receipts) || is_link($receiptsRollback)) {
            throw new PortableConfigurationException(
                'DESTINATION_ROLLBACK_SYMLINK_FORBIDDEN',
                'Portable builds refuse to replace a symbolic-link receipt directory.',
            );
        }
        if ($this->files->isDirectory($receiptsRollback) && ! $this->files->deleteDirectory($receiptsRollback)) {
            throw new PortableConfigurationException(
                'DESTINATION_ROLLBACK_CLEANUP_FAILED',
                'A stale portable build receipt rollback directory could not be removed.',
            );
        }
        $hasCurrentReceipts = $this->files->isDirectory($receipts);
        if ($hasCurrentReceipts && ! @rename($receipts, $receiptsRollback)) {
            throw new PortableConfigurationException(
                'DESTINATION_ROLLBACK_PREPARE_FAILED',
                'The current build receipts could not be moved to the rollback directory.',
            );
        }
        $restoreReceipts = function () use ($hasCurrentReceipts, $receipts, $receiptsRollback): bool {
            return ! $hasCurrentReceipts || @rename($receiptsRollback, $receipts);
        };
        if (! @rename($stagedReceipts, $receipts)) {
            $restored = $restoreReceipts();
            throw new PortableConfigurationException(
                $restored ? 'DESTINATION_PROMOTION_FAILED' : 'DESTINATION_PROMOTION_AND_RESTORE_FAILED',
                'The build receipts could not be moved out of the portable candidate.',
            );
        }

        $hasCurrent = $this->files->isDirectory($destination);
        if ($hasCurrent && ! @rename($destination, $rollback)) {
            $restored = @rename($receipts, $stagedReceipts) && $restoreReceipts();
            throw new PortableConfigurationException(
                $restored ? 'DESTINATION_ROLLBACK_PREPARE_FAILED' : 'DESTINATION_PROMOTION_AND_RESTORE_FAILED',
                'The current portable build could not be moved to the rollback directory.',
            );
        }
        if (@rename($candidate, $destination)) {
            if (($hasCurrent && ! $this->files->deleteDirectory($rollback))
                || ($hasCurrentReceipts && ! $this->files->deleteDirectory($receiptsRollback))
            ) {
                throw new PortableConfigurationException(
                    'DESTINATION_ROLLBACK_CLEANUP_FAILED',
                    'The accepted portable build was published, but its rollback directory could not be removed.',
                );
            }

            return;
        }

        if (($hasCurrent && ! @rename($rollback, $destination))
            || ! @rename($receipts, $stagedReceipts)
            || ! $restoreReceipts()
        ) {
            throw new PortableConfigurationException(
                'DESTINATION_PROMOTION_AND_RESTORE_FAILED',
                'The portable candidate could not be published and the previous build could not be restored.',
            );
        }
        throw new PortableConfigurationException(
            'DESTINATION_PROMOTION_FAILED',
            'The portable candidate could not be published; the previous build was restored.',
        );
    }

    private function assertDestinationShape(string $root, string $destination): void
    {
        $normalizedRoot = FilesystemPath::normalize($root);
        $normalizedDestination = FilesystemPath::normalize($destination);
        $isDirectBuildDirectory = dirname($normalizedDestination) === $normalizedRoot
            && preg_match('/^build(?:_[A-Za-z0-9._-]+)?$/', basename($normalizedDestination)) === 1;
        if ($normalizedDestination === '' || ! $isDirectBuildDirectory) {
            throw new PortableConfigurationException(
                'DESTINATION_OUTSIDE_SITE_FORBIDDEN',
                'Portable builds may only clean a direct build or build_* directory inside the site root.',
            );
        }
        if (is_link($destination)) {
            throw new PortableConfigurationException(
                'DESTINATION_SYMLINK_FORBIDDEN',
                'Portable builds refuse to clean a symbolic-link destination.',
            );
        }
    }

    /** @param array<string, mixed> $site */
    private function assertDestinationInputBoundary(
        string $root,
        string $destination,
        array $contentPaths,
        array $site,
    ): void {
        $this->assertDestinationShape($root, $destination);
        $normalizedDestination = FilesystemPath::normalize($destination);
        $frameworkLock = (string) ($site['framework_lock'] ?? '');
        $inputs = [
            ...$contentPaths,
            $root . '/' . $frameworkLock,
            $root . '/docara.json',
        ];
        if (is_string($site['redirects_file'] ?? null)) {
            $inputs[] = $root . '/' . $site['redirects_file'];
        }

        foreach ($inputs as $input) {
            $normalizedInput = FilesystemPath::normalize($input);
            if ($normalizedDestination === $normalizedInput
                || str_starts_with($normalizedInput, $normalizedDestination . DIRECTORY_SEPARATOR)
                || str_starts_with($normalizedDestination, $normalizedInput . DIRECTORY_SEPARATOR)
            ) {
                throw new PortableConfigurationException(
                    'DESTINATION_INPUT_OVERLAP_FORBIDDEN',
                    "Build destination [$destination] overlaps portable input [$input].",
                );
            }
        }
    }

    /**
     * @param  list<string>  $generatedOutputs
     * @return list<array{source: string, relative: string}>
     */
    private function contentAssets(
        string $contentPath,
        array $generatedOutputs,
        string $publicPrefix = '',
    ): array {
        $reservedOutputs = array_map('strtolower', $generatedOutputs);
        $assets = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($contentPath, \FilesystemIterator::SKIP_DOTS),
        );
        foreach ($iterator as $file) {
            if ($file->isLink()) {
                throw new PortableConfigurationException('SYMLINK_FORBIDDEN', 'Portable content cannot contain symbolic links.');
            }
            if (! $file->isFile()) {
                continue;
            }
            $name = $file->getFilename();
            $extension = strtolower($file->getExtension());
            if ($name === '_section.json') {
                $relative = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($contentPath))), '/');
                $canonical = ($file->getPath() === $contentPath ? '' : dirname($relative) . '/') . 'section.json';
                throw new PortableConfigurationException(
                    'SECTION_DESCRIPTOR_LEGACY_NAME',
                    "Rename portable section descriptor [$relative] to [$canonical].",
                );
            }
            if (in_array($extension, ['md', 'markdown'], true)
                || $name === 'section.json'
                || $name === 'lang.json'
                // The locale's dictionary for :::component_reference (ComponentReferenceRepository).
                || ($name === ComponentReferenceRepository::DICTIONARY && $file->getPath() === rtrim($contentPath, '/\\'))
                || str_ends_with($name, '.page.json')
            ) {
                continue;
            }
            $relative = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($contentPath))), '/');
            $publishedRelative = implode('/', array_filter([
                trim($publicPrefix, '/'),
                $relative,
            ], static fn (string $part): bool => $part !== ''));
            $normalizedRelative = strtolower($publishedRelative);
            $topLevel = explode('/', $normalizedRelative, 2)[0];
            $collidesWithGeneratedOutput = false;
            foreach ($reservedOutputs as $output) {
                if ($normalizedRelative === $output
                    || str_starts_with($normalizedRelative, $output . '/')
                    || str_starts_with($output, $normalizedRelative . '/')
                ) {
                    $collidesWithGeneratedOutput = true;

                    break;
                }
            }
            if ($collidesWithGeneratedOutput || in_array($topLevel, ['_docara', '.docara'], true)) {
                throw new PortableConfigurationException(
                    'PORTABLE_ASSET_OUTPUT_COLLISION',
                    "Content asset [$relative] collides with a generated or reserved output path.",
                );
            }
            $assets[] = [
                'source' => $file->getPathname(),
                'relative' => $publishedRelative,
            ];
        }

        return $assets;
    }

    /** @param list<array{source: string, relative: string}> $assets */
    private function copyContentAssets(array $assets, string $destination): void
    {
        foreach ($assets as $asset) {
            $target = rtrim($destination, '/\\') . '/' . $asset['relative'];
            $this->files->ensureDirectoryExists(dirname($target));
            $this->files->copy($asset['source'], $target);
        }
    }

    /**
     * locales.missing_page_policy source: a page standing in for a missing
     * translation links its images and files relative to its own address, so
     * the source locale's content files are published under the locale's
     * prefix too. The locale's own file of the same name wins.
     *
     * @param  list<array{source: string, relative: string}>  $assets
     * @param  list<array<string, mixed>>  $pages
     * @param  array<string, array<string, mixed>>  $contexts
     * @param  list<string>  $outputs
     * @return list<array{source: string, relative: string}>
     */
    private function withStandInAssets(array $assets, array $pages, array $contexts, array $outputs): array
    {
        $pairs = [];
        foreach ($pages as $page) {
            $fallback = $page['translation_fallback'] ?? null;
            if (is_array($fallback) && ($fallback['status'] ?? null) === LocaleMissingPagePolicy::MISSING_STATUS) {
                $pairs[(string) $page['locale']][(string) $fallback['source_locale']] = true;
            }
        }
        if ($pairs === []) {
            return $assets;
        }
        $indexed = [];
        foreach ($assets as $asset) {
            $indexed[$asset['relative']] = $asset;
        }
        foreach ($pairs as $locale => $sources) {
            foreach (array_keys($sources) as $source) {
                if (! isset($contexts[$locale], $contexts[$source])) {
                    continue;
                }
                foreach ($this->contentAssets((string) $contexts[$source]['path'], $outputs, (string) $contexts[$locale]['prefix']) as $asset) {
                    $indexed[$asset['relative']] ??= $asset;
                }
            }
        }
        ksort($indexed, SORT_STRING);

        return array_values($indexed);
    }

    /**
     * @param  list<array{source: string, relative: string}>  $assets
     * @param  list<array<string, mixed>>  $pages
     * @param  array<string, array<string, mixed>>  $contexts
     * @return list<array{source: string, relative: string}>
     */
    private function withDocumentLocalAssets(
        array $assets,
        array $pages,
        array $contexts,
        string $root,
    ): array {
        $indexed = [];
        foreach ($assets as $asset) {
            $indexed[$asset['relative']] = $asset;
        }
        foreach ($pages as $page) {
            $artifact = $page['document_artifact'] ?? null;
            $locale = (string) ($page['locale'] ?? '');
            $context = $contexts[$locale] ?? null;
            if (! $artifact instanceof RenderArtifact || ! is_array($context)) {
                continue;
            }
            $prefix = trim((string) ($context['prefix'] ?? ''), '/');
            foreach ($artifact->hydration['local_public_assets'] ?? [] as $assetUrl) {
                if (! is_string($assetUrl) || ! str_starts_with($assetUrl, '/assets/')) {
                    throw new PortableConfigurationException(
                        'PORTABLE_LOCAL_ASSET_RECEIPT_INVALID',
                        'A document local-asset receipt must contain an admitted /assets/ path.',
                    );
                }
                $source = $root . '/' . ltrim($assetUrl, '/');
                $relative = implode('/', array_filter(
                    [$prefix, ltrim($assetUrl, '/')],
                    static fn (string $part): bool => $part !== '',
                ));
                if (is_link($source) || ! is_file($source) || ((int) (lstat($source)['nlink'] ?? 0)) !== 1) {
                    throw new PortableConfigurationException(
                        'PORTABLE_LOCAL_ASSET_RECEIPT_UNSAFE',
                        "Document local asset [$assetUrl] is missing or unsafe.",
                    );
                }
                if (isset($indexed[$relative])) {
                    if (! hash_equals(
                        hash_file('sha256', $indexed[$relative]['source']),
                        hash_file('sha256', $source),
                    )) {
                        throw new PortableConfigurationException(
                            'PORTABLE_ASSET_SOURCE_COLLISION',
                            "Document local asset [$assetUrl] collides with a locale-owned asset.",
                        );
                    }

                    continue;
                }
                $indexed[$relative] = ['source' => $source, 'relative' => $relative];
            }
        }
        ksort($indexed, SORT_STRING);

        return array_values($indexed);
    }

    /** @param array<string, mixed> $lock */
    private function frameworkAssetBase(array $lock, string $baseUrl): string
    {
        $projection = FrameworkLock::fromArray($lock)->assetProjection();
        $base = trim($baseUrl, '/');

        return '/' . ($base === '' ? '' : $base . '/') . (string) $projection['mount'];
    }

    /** @param array<string, mixed> $lock */
    private function publishFrameworkAssets(array $lock, string $destination): void
    {
        $frameworkLock = FrameworkLock::fromArray($lock);
        $repository = FrameworkManifestRepository::bundled($frameworkLock);
        // The repository's projections are those of the effective lock: a
        // superseded project lock publishes the bundled release's files.
        $projection = $repository->assetProjection();
        $mount = (string) $projection['mount'];

        $relativePaths = array_keys($projection['files']);
        sort($relativePaths, SORT_STRING);
        foreach ($relativePaths as $relativePath) {
            $record = $projection['files'][$relativePath];
            if (! is_string($relativePath) || ! is_array($record) || ! is_string($record['sha256'] ?? null)) {
                throw new PortableConfigurationException(
                    'FRAMEWORK_ASSET_PROJECTION_INVALID',
                    'The Framework asset projection contains an invalid record.',
                );
            }
            $bytes = $repository->bundledAsset($relativePath);
            $target = rtrim($destination, '/\\') . '/' . $mount . '/' . $relativePath;
            $this->files->ensureDirectoryExists(dirname($target));
            if ($this->files->put($target, $bytes) === false
                || ! hash_equals($record['sha256'], hash('sha256', (string) $this->files->get($target)))
            ) {
                throw new PortableConfigurationException(
                    'FRAMEWORK_ASSET_PUBLICATION_FAILED',
                    "Framework asset [$relativePath] could not be published deterministically.",
                );
            }
        }

        // Product component packages are published under their own mount,
        // each file checked against the lock.
        foreach ($repository->packageProjections() as $package => $packageProjection) {
            $packagePaths = array_keys($packageProjection['files']);
            sort($packagePaths, SORT_STRING);
            foreach ($packagePaths as $relativePath) {
                $record = $packageProjection['files'][$relativePath];
                $bytes = $repository->bundledPackageAsset((string) $package, (string) $relativePath);
                $target = rtrim($destination, '/\\') . '/' . $packageProjection['mount'] . '/' . $relativePath;
                $this->files->ensureDirectoryExists(dirname($target));
                if ($this->files->put($target, $bytes) === false
                    || ! hash_equals($record['sha256'], hash('sha256', (string) $this->files->get($target)))
                ) {
                    throw new PortableConfigurationException(
                        'FRAMEWORK_PACKAGE_ASSET_PUBLICATION_FAILED',
                        "Framework package asset [$package:$relativePath] could not be published deterministically.",
                    );
                }
            }
        }

        $dynamicProjection = $repository->dynamicAssetProjection();
        if (! is_array($dynamicProjection)) {
            return;
        }
        $dynamicRelativePaths = array_keys($dynamicProjection['files']);
        sort($dynamicRelativePaths, SORT_STRING);
        foreach ($dynamicRelativePaths as $relativePath) {
            $record = $dynamicProjection['files'][$relativePath];
            if (! is_string($relativePath) || ! is_array($record) || ! is_string($record['sha256'] ?? null)) {
                throw new PortableConfigurationException(
                    'FRAMEWORK_DYNAMIC_ASSET_PROJECTION_INVALID',
                    'The Framework dynamic asset projection contains an invalid record.',
                );
            }
            $bytes = $repository->bundledDynamicAsset($relativePath);
            $target = rtrim($destination, '/\\') . '/' . $mount . '/' . $relativePath;
            $this->files->ensureDirectoryExists(dirname($target));
            if ($this->files->put($target, $bytes) === false
                || ! hash_equals($record['sha256'], hash('sha256', (string) $this->files->get($target)))
            ) {
                throw new PortableConfigurationException(
                    'FRAMEWORK_DYNAMIC_ASSET_PUBLICATION_FAILED',
                    "Framework dynamic asset [$relativePath] could not be published deterministically.",
                );
            }
        }
    }

    private function prettyCanonicalJson(mixed $value): string
    {
        return CanonicalJson::encodePretty($value);
    }

    private function existingSearchPlan(string $destination, string $baseUrl): PortableSearchPlan
    {
        $indexPath = rtrim($destination, '/\\') . '/_docara/search-index.json';
        $runtimePath = rtrim($destination, '/\\') . '/_docara/search.js';
        try {
            $indexJson = (string) $this->files->get($indexPath);
            $index = json_decode($indexJson, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID',
                'The complete build has no valid search index for an isolated page rebuild.',
                $exception,
            );
        }
        $runtime = (string) $this->files->get($runtimePath);
        $documents = is_array($index) ? ($index['documents'] ?? null) : null;
        $contentHash = is_array($index) ? ($index['content_sha256'] ?? null) : null;
        if (! is_array($index)
            || ($index['schema'] ?? null) !== 'docara.search_index.v1'
            || ! is_array($documents)
            || ! is_string($contentHash)
            || ! hash_equals($contentHash, hash('sha256', CanonicalJson::encode($documents)))
            || $runtime === ''
            || preg_match('//u', $runtime) !== 1
        ) {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_SEARCH_BASE_INVALID',
                'The complete build has no valid search projection for an isolated page rebuild.',
            );
        }
        (new SchemaRepository)->assertValid($index, 'search-index.schema.json');
        $runtimeHash = hash('sha256', $runtime);
        $deploymentBase = $baseUrl === '/' ? '' : '/' . trim($baseUrl, '/');

        return new PortableSearchPlan(
            $index,
            $indexJson,
            $runtime,
            $contentHash,
            $runtimeHash,
            $deploymentBase . '/_docara/search-index.json?docara_v=' . $contentHash,
            $deploymentBase . '/_docara/search.js?docara_v=' . $runtimeHash,
        );
    }

    /**
     * A project's page transforms rewrite the written pages (code coloured at
     * build time, for one) before Docara measures them, so the performance
     * receipt and the build receipt describe the pages as published.
     *
     * @param  list<array{command: list<string>}>  $transforms
     */
    /**
     * @param  list<string>  $outputs
     * @return array<string, string>
     */
    private function pageHashes(string $destination, array $outputs): array
    {
        $hashes = [];
        foreach ($outputs as $output) {
            $path = rtrim($destination, '/\\') . '/' . $output;
            if (is_file($path)) {
                $hashes[$output] = hash_file('sha256', $path);
            }
        }

        return $hashes;
    }

    private function runPageTransforms(string $root, string $destination, array $transforms): void
    {
        foreach ($transforms as $transform) {
            $command = [...$transform['command'], FilesystemPath::normalize($destination)];
            $process = new Process($command, $root);
            $process->setTimeout(1800);
            $process->run();
            if (! $process->isSuccessful()) {
                throw new PortableConfigurationException(
                    'PORTABLE_PAGE_TRANSFORM_FAILED',
                    sprintf(
                        'The page transform `%s` failed (exit %s): %s',
                        implode(' ', $transform['command']),
                        (string) $process->getExitCode(),
                        trim(substr($process->getErrorOutput() ?: $process->getOutput(), -800)),
                    ),
                );
            }
        }
    }
}
