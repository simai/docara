<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase as PHPUnit;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Simai\Docara\ComponentCatalog\PublicComponentPage;
use Simai\Docara\Declarative\Composition\Recipe\FileRecipeCompiler;
use Simai\Docara\File\Filesystem;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\PortableSite\PortableMarkdownRenderer;
use Simai\Docara\PortableSite\PortableSiteBuilder;
use SplFileInfo;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final class PortableDocumentationSiteTest extends PHPUnit
{
    private string $temporary;

    protected function setUp(): void
    {
        parent::setUp();

        $this->temporary = sys_get_temp_dir() . '/docara-documentation-' . bin2hex(random_bytes(8));
        self::assertTrue(mkdir($this->temporary, 0700));
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->temporary);

        parent::tearDown();
    }

    #[Test]
    public function real_documentation_build_matches_the_exact_product_matrix_and_static_verifier(): void
    {
        $source = dirname(__DIR__) . '/docs/site';
        $site = $this->temporary . '/documentation-site';
        $filesystem = new Filesystem;
        $this->copyDocumentationSite($filesystem, $source, $site);
        $site = realpath($site);
        self::assertIsString($site);
        $build = $site . '/build_test';

        self::assertNotEmpty($this->filesWithExtension($source . '/content', 'md'));

        $pages = $this->documentationBuilder($filesystem)->build($site, $build);

        $htmlPages = $this->filesWithExtension($build, 'html');
        $catalog = $this->json($build . '/_docara/component-catalog.json');
        $redirectReceipt = $this->json($build . '.docara/redirects.json');
        $localeRouteReceipt = $this->json($build . '.docara/locale-routes.json');
        $search = $this->json($build . '/_docara/search-index.json');
        $resolvedPlans = $this->json($build . '.docara/resolved-page-plans.json');
        $atlasProjection = $this->json($build . '.docara/design-atlas.json');
        $schemaProjection = $this->json($build . '.docara/schema-reference.json');
        $exampleProjection = $this->json($build . '.docara/examples.json');
        $supported = array_values(array_filter(
            $catalog['entries'],
            static fn (array $entry): bool => $entry['lifecycle'] === 'supported'
                && $entry['family'] !== 'framework_smart',
        ));
        $unavailable = array_values(array_filter(
            $catalog['entries'],
            static fn (array $entry): bool => $entry['lifecycle'] !== 'supported',
        ));
        $authoredComponentAliases = array_map(
            static fn (string $path): string => pathinfo($path, PATHINFO_FILENAME),
            $this->filesWithExtension($source . '/content/ru/components', 'md'),
        );
        // Every supported entry has an authored page: its own component page
        // or, for the native Markdown constructions, the Markdown guide that
        // its catalogue entry cites.
        $projectedSupported = array_values(array_filter(
            $supported,
            static fn (array $entry): bool => ! in_array(
                PublicComponentPage::slug($entry),
                $authoredComponentAliases,
                true,
            ) && ! ($entry['family'] === 'native_markdown'
                && ($entry['docs_ref'] ?? null) === 'docs/site/content/ru/authoring/markdown.md')
                // The deprecated banner is documented on the alert page.
                && ! ($entry['id'] === 'docara.banner'
                && ($entry['docs_ref'] ?? null) === 'docs/site/content/ru/components/blocks/alert.md')
                // The width container is documented on the columns page.
                && ! ($entry['id'] === 'docara.container'
                && ($entry['docs_ref'] ?? null) === 'docs/site/content/ru/components/layout/columns.md'),
        ));

        self::assertCount(275, $pages);
        $performanceProjection = json_decode(
            (string) file_get_contents($build . '.docara/performance.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
        self::assertSame([
            'design_atlas_sha256' => $atlasProjection['content_sha256'],
            'examples_sha256' => $exampleProjection['content_sha256'],
            'performance_sha256' => $performanceProjection['content_sha256'],
            'schema_reference_sha256' => $schemaProjection['content_sha256'],
        ], $resolvedPlans['build']['public_projections']);
        foreach ($pages as $page) {
            self::assertSame('pagebuilder_document_ir', $page['declarative_pipeline']['main_source']);
            self::assertSame('docara.document_ir.v1', $page['declarative_pipeline']['document_ir']['schema']);
            self::assertGreaterThan(0, $page['declarative_pipeline']['document_ir']['nodes']);
        }
        self::assertCount(604, $htmlPages);
        $nonIndexedOutput = $build . '/ru/demonstrator-results/composition-inheritance/page/index.html';
        $nonIndexedHash = hash_file('sha256', $nonIndexedOutput);
        $singleNonIndexed = $this->documentationBuilder($filesystem)
            ->build($site, $build, '/ru/demonstrator-results/composition-inheritance/page/');
        self::assertCount(1, $singleNonIndexed);
        self::assertSame($nonIndexedHash, hash_file('sha256', $nonIndexedOutput));
        self::assertFileDoesNotExist($build . '/ru/lang.json');
        self::assertCount(214, $search['documents']);
        self::assertCount(48, $catalog['entries']);
        self::assertCount(36, $supported);
        self::assertCount(3, $unavailable);
        self::assertFileDoesNotExist($build . '.docara/component-catalog-pages.json');
        self::assertFileDoesNotExist($build . '.docara/declarative-example-pages.json');
        self::assertFileDoesNotExist($build . '/_docara/declarative-examples.json');
        // The example stands; their overview moved to /ru/development/examples/.
        self::assertSame(
            14,
            $pages->filter(
                static fn (array $page): bool => str_starts_with((string) ($page['url'] ?? ''), '/ru/examples/')
                    && ($page['page_source_kind'] ?? null) === 'authored_markdown',
            )->count(),
        );
        self::assertCount(192, $redirectReceipt['redirects']);
        self::assertCount(137, $localeRouteReceipt['redirects']);
        $rootLocaleRoutes = array_values(array_filter(
            $localeRouteReceipt['redirects'],
            static fn (array $redirect): bool => $redirect['kind'] === 'root',
        ));
        self::assertCount(1, $rootLocaleRoutes);
        // English opens the site; Russian is the source language.
        self::assertSame('/en/', $rootLocaleRoutes[0]['target_url']);
        $extensionsSearchDocument = array_values(array_filter(
            $search['documents'],
            // The extension levels are a part of the development overview.
            static fn (array $document): bool => $document['url'] === '/ru/development/',
        ));
        self::assertCount(1, $extensionsSearchDocument);
        self::assertStringContainsString(
            'расширение',
            mb_strtolower(implode(' ', [
                $extensionsSearchDocument[0]['title'],
                $extensionsSearchDocument[0]['description'],
                ...array_column($extensionsSearchDocument[0]['headings'], 'text'),
                $extensionsSearchDocument[0]['text'],
            ])),
            'The development page must be discoverable by the exact reader query [расширение].',
        );
        self::assertSame([], $projectedSupported);
        self::assertFileExists($build . '/ru/components/index.html');

        $retiredComponentOverviews = [
            'block-docara',
            'containers',
            'framework',
            'inline-docara',
            'native-markdown',
            'project',
            'syntax',
        ];
        foreach ($retiredComponentOverviews as $route) {
            $redirect = collect($redirectReceipt['redirects'])->firstWhere('from', 'ru/components/' . $route);
            self::assertIsArray($redirect, $route);
            self::assertSame('ru/start/component-model', $redirect['to'], $route);
            $redirectHtml = (string) file_get_contents($build . '/ru/components/' . $route . '/index.html');
            self::assertStringContainsString('/ru/start/component-model/', $redirectHtml, $route);
            self::assertStringContainsString('content="noindex,follow"', $redirectHtml, $route);
        }
        $componentModel = (string) file_get_contents($build . '/ru/start/component-model/index.html');
        self::assertStringContainsString('Контейнеры и композиция', $componentModel);
        self::assertStringContainsString('SIMAI Framework', $componentModel);
        self::assertStringContainsString('Компоненты проекта', $componentModel);
        self::assertStringContainsString('MARKDOWN_RAW_HTML_FORBIDDEN', $componentModel);
        // The shared presentation table lives in the section.json and
        // page.json reference.
        $settingsReference = (string) file_get_contents($build . '/ru/reference/section-and-page/index.html');
        self::assertStringContainsString('/layout/regions/', $settingsReference);
        self::assertStringContainsString('uniqueItems=true', $settingsReference);
        self::assertStringContainsString('minimum=0', $settingsReference);
        self::assertDoesNotMatchRegularExpression('~resources/schemas/[a-z0-9.-]+\\.schema\\.json#</code>~', $settingsReference);

        $catalogIndex = (string) file_get_contents($build . '/ru/components/index.html');
        $alertPage = (string) file_get_contents($build . '/ru/components/blocks/alert/index.html');
        $examplePage = (string) file_get_contents($build . '/ru/components/blocks/example/index.html');
        self::assertSame(7, substr_count($catalogIndex, 'data-docara-table-scroll'));
        preg_match_all('~href="(/ru/components/[a-z0-9-]+/[a-z0-9-]+/)"~', $catalogIndex, $componentLinks);
        self::assertSame(31, count(array_unique($componentLinks[1] ?? [])));
        preg_match_all('~href="(/ru/components/[a-z0-9-]+/)"~', $catalogIndex, $sectionLinks);
        self::assertSame(6, count(array_unique($sectionLinks[1] ?? [])));
        self::assertStringContainsString('Текст и Markdown', $catalogIndex);
        self::assertStringContainsString('Содержательные блоки', $catalogIndex);
        self::assertStringContainsString('Код и данные', $catalogIndex);
        self::assertStringContainsString('Макет', $catalogIndex);
        self::assertStringContainsString('Медиа', $catalogIndex);
        self::assertStringContainsString('Inline и действия', $catalogIndex);
        self::assertStringContainsString('SIMAI Framework', $catalogIndex);
        self::assertStringNotContainsString('data-docara-component-index-view', $catalogIndex);
        self::assertStringNotContainsString('data-docara-component-catalog-index', $catalogIndex);
        self::assertStringContainsString('"code.copy":"Скопировать"', $alertPage);
        self::assertStringContainsString('"code.copied":"Скопировано"', $alertPage);
        self::assertStringContainsString('"code.wrap":"Переносить длинные строки"', $alertPage);
        self::assertStringContainsString('"examples.viewer":"Проверить адаптивность"', $alertPage);
        self::assertStringContainsString('"examples.viewport_mobile":"Телефон"', $alertPage);
        self::assertStringContainsString('data-docara-example-fullscreen="true"', $examplePage);
        self::assertStringContainsString('data-docara-example-viewer', $examplePage);
        self::assertStringContainsString('data-docara-example-wrap="true"', $examplePage);
        $shellCss = (string) file_get_contents($build . '/_docara/declarative-shell.css');
        $shellJs = (string) file_get_contents($build . '/_docara/declarative-shell.js');
        self::assertStringContainsString('localizeCodeCopy', $shellJs);
        self::assertStringContainsString('showCopyState(false);', $shellJs);
        self::assertStringContainsString("event.data.type!=='docara:example-height'", $shellJs);
        self::assertStringContainsString("frame.style.blockSize=size+'px'", $shellJs);
        self::assertStringContainsString("frame.style.clipPath=\"path('\"+path+\"')\"", $shellJs);
        self::assertStringContainsString('link[data-docara-framework-asset][rel="stylesheet"]', $shellJs);
        self::assertStringContainsString('return exampleEnvironment(frame).then(function(environment)', $shellJs);
        self::assertStringContainsString('script[data-docara-framework-asset="simai.framework.boot"]:not([src])', $shellJs);
        self::assertStringContainsString('script[data-docara-framework-asset="docara.framework.storage.compatibility"]:not([src])', $shellJs);
        self::assertStringContainsString('script[data-docara-framework-asset="simai.framework.preloaded"]:not([src])', $shellJs);
        self::assertStringNotContainsString("!=='simai.framework.core.js'", $shellJs);
        self::assertStringContainsString('function exampleDesignTokens()', $shellJs);
        self::assertStringContainsString('function collectExampleTokenNames(rules,names,declared,widthScoped,inWidth)', $shellJs);
        self::assertStringContainsString('collectExampleTokenNames(sheet.cssRules,names,declared,widthScoped,', $shellJs);
        self::assertStringContainsString('designTokens:exampleDesignTokens()', $shellJs);
        self::assertStringContainsString('rootFontSize:getComputedStyle(document.documentElement).fontSize', $shellJs);
        self::assertStringContainsString("addEventListener('resize',function()", $shellJs);
        self::assertStringContainsString("Object.assign({type:'docara:example-measure',pageHeight:window.innerHeight},environment)", $shellJs);
        self::assertStringContainsString('link[data-docara-declarative-shell-style][rel="stylesheet"]', $shellJs);
        // The header menu is printed twice: in the sf-header-site first-paint
        // picture and as the slotted original the element places.
        self::assertSame(2, substr_count($catalogIndex, 'class="docara-navigation docara-header-navigation"'));
        self::assertSame(1, substr_count($catalogIndex, 'data-docara-smart="docara.navigation" data-docara-view="header"'));
        self::assertStringContainsString('class="sf-menu-element docara-header-navigation-link"', $catalogIndex);
        self::assertStringContainsString('sf-menu sf-menu--horizontal sf-menu--navigation docara-header-navigation-list', $catalogIndex);
        self::assertSame(1, substr_count($catalogIndex, 'data-docara-primary-navigation'));
        // header_navigation.repository puts the GitHub mark beside search; the
        // header menu itself lists the guide and the components.
        self::assertSame(1, substr_count($catalogIndex, 'data-docara-repository-link'));
        self::assertMatchesRegularExpression('~<a href="https://github.com/simai/docara" rel="noopener" data-docara-repository-link [^>]*aria-label="Репозиторий"[^>]*><svg class="docara-repository-mark" viewBox="0 0 16 16"~', $catalogIndex);
        self::assertStringNotContainsString('>GitHub</', $catalogIndex);
        self::assertSame(1, substr_count($catalogIndex, '<sf-header-site class="docara-header" collapse="lg" fit sticky'));
        self::assertSame(1, substr_count($catalogIndex, 'data-docara-sheet-content'));
        self::assertStringContainsString(
            ':root{--docara-header-block-size:calc(var(--sf-d0) + var(--sf-space-1) * 2 + var(--sf-a1));'
            . '--docara-anchor-offset:calc(var(--docara-header-block-size) + var(--sf-space-2))}',
            $shellCss,
            'The anchor offset must follow the tokens the sticky header is built from, plus one spacing step.',
        );
        self::assertStringContainsString(
            '{scroll-margin-block-start:var(--docara-anchor-offset)}',
            $shellCss,
            'Heading anchors must stop below the sticky documentation header at every breakpoint.',
        );
        self::assertStringNotContainsString('scroll-margin-block-start:var(--sf-d', $shellCss);
        self::assertStringContainsString(
            '.docara-outline-rail{position:relative;align-self:stretch;box-shadow:inset var(--sf-px) var(--sf-0) var(--sf-0) var(--sf-outline-variant)}',
            $shellCss,
            'The desktop outline divider must span the row without clipping its active marker.',
        );
        self::assertStringContainsString(
            '.docara-outline-scroll{position:sticky;inset-block-start:var(--docara-header-block-size);block-size:calc(100vh - var(--docara-header-block-size));direction:ltr}',
            $shellCss,
            'The Framework scrollbar root must remain aligned below the header.',
        );
        self::assertStringContainsString(
            '.docara-sidebar{align-self:stretch;border-inline-end:',
            $shellCss,
            'The desktop navigation divider must span the full layout row.',
        );
        self::assertStringContainsString(
            '.docara-sidebar-panel{position:sticky;inset-block-start:var(--docara-header-block-size);block-size:calc(100vh - var(--docara-header-block-size));display:flex;flex-direction:column}',
            $shellCss,
            'The navigation panel must be bounded to the window under the header.',
        );
        foreach ($unavailable as $entry) {
            self::assertStringNotContainsString(
                'data-docara-component-item="' . $entry['id'] . '"',
                $catalogIndex,
                (string) $entry['id'],
            );
            self::assertFileDoesNotExist($build . '/ru/components/' . $entry['id'] . '/index.html');
        }

        $verification = new Process([
            PHP_BINARY,
            dirname(__DIR__) . '/scripts/verify-static-build.php',
            $build,
        ]);
        $verification->setTimeout(60);
        $verification->run();

        self::assertTrue(
            $verification->isSuccessful(),
            $verification->getErrorOutput() . "\n" . $verification->getOutput(),
        );
        $report = json_decode(
            $verification->getOutput(),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );
        self::assertSame('docara.static_build_verification.v1', $report['schema'] ?? null);
        self::assertSame(604, $report['html_pages'] ?? null);
        self::assertSame([], $report['broken'] ?? null);
        self::assertGreaterThan(0, $report['local_references_checked'] ?? 0);

        $resolvedPlans['build']['public_projections']['design_atlas_sha256'] = str_repeat('0', 64);
        file_put_contents(
            $build . '.docara/resolved-page-plans.json',
            json_encode($resolvedPlans, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        $verification->run();
        self::assertFalse($verification->isSuccessful());
        self::assertStringContainsString(
            'Public projections do not match the accepted build receipt.',
            $verification->getOutput(),
        );
    }

    #[Test]
    public function real_russian_site_uses_content_lang_and_rejects_the_retired_pack_field(): void
    {
        $root = dirname(__DIR__);
        $site = $this->temporary . '/badge-source-boundary';
        $filesystem = new Filesystem;
        $this->copyDocumentationSite($filesystem, $root . '/docs/site', $site);
        $site = realpath($site);
        self::assertIsString($site);
        $builder = $this->documentationBuilder($filesystem);
        $builder->build($site, $site . '/build_baseline');
        $baseline = (string) file_get_contents($site . '/build_baseline/ru/index.html');
        self::assertStringContainsString('Поиск', $baseline);

        $langPath = $site . '/content/ru/lang.json';
        $lang = $this->json($langPath);
        $lang['search']['label'] = 'Поиск из content lang';
        file_put_contents(
            $langPath,
            json_encode($lang, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $pages = $builder->build($site, $site . '/build_test');
        self::assertCount(275, $pages);
        self::assertStringContainsString(
            'Поиск из content lang',
            (string) file_get_contents($site . '/build_test/ru/index.html'),
        );

        $configuration = $this->json($site . '/docara.json');
        $configuration['locales']['ru']['language_pack'] = '@docara/ru';
        file_put_contents(
            $site . '/docara.json',
            json_encode($configuration, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        try {
            $builder->build($site, $site . '/build_rejected');
            self::fail('The retired public language_pack field unexpectedly passed site validation.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('SCHEMA_VALIDATION_FAILED', $exception->errorCode);
        }
    }

    #[Test]
    public function independent_dist_sources_with_different_mtimes_produce_identical_complete_trees(): void
    {
        $filesystem = new Filesystem;
        $source = dirname(__DIR__) . '/docs/site';
        $firstSite = $this->temporary . '/dist-consumer-one/site';
        $secondSite = $this->temporary . '/dist-consumer-two/site';
        $this->copyDocumentationSite($filesystem, $source, $firstSite);
        $this->copyDocumentationSite($filesystem, $source, $secondSite);
        $firstSite = realpath($firstSite);
        $secondSite = realpath($secondSite);
        self::assertIsString($firstSite);
        self::assertIsString($secondSite);

        $firstTimestamp = 946684800;
        $secondTimestamp = 1893456000;
        foreach ($this->filesWithExtension($firstSite . '/content', 'md') as $path) {
            self::assertTrue(touch($path, $firstTimestamp));
        }
        foreach ($this->filesWithExtension($secondSite . '/content', 'md') as $path) {
            self::assertTrue(touch($path, $secondTimestamp));
        }

        $builder = $this->documentationBuilder($filesystem);
        $firstBuild = $firstSite . '/build_dist';
        $secondBuild = $secondSite . '/build_dist';
        $builder->build($firstSite, $firstBuild);
        $builder->build($secondSite, $secondBuild);

        $firstFiles = $this->treeHashes($firstBuild);
        $secondFiles = $this->treeHashes($secondBuild);
        // The guarantee is that two independent builds of the same source agree
        // whatever the file dates are, so that is asserted first: a stale count
        // must not hide a tree that drifted.
        self::assertSame($firstFiles, $secondFiles);
        // Complete tree for the bundled release. It was 3372 files on the pair
        // ui-4f5e5067afeb-smart-7d932ed51408, when every shared asset under
        // _docara/ was published a second time under the ru/ prefix. Shared
        // assets are now published once, under the deployment base, and the
        // bundled release is ui-82fc0ba882ba (a 1385-file runtime packet and
        // 63 Smart files). The tree has 1835 files: two pages and their two
        // locale redirects were added for 3.0 (hosting and the 2.x upgrade).
        // 3.0.1 took the 9 build receipts out of the published tree (they are
        // in build_dist.docara/) and replaced the 36 per-page shell
        // stylesheets with 79 shared ones, one per source: 1869 files.
        // 3.0.2 groups those sources into 43 shared stylesheets: 1833 files.
        // The release ui-25beeb814ae8 ships 75 Smart files, 12 more: 1845.
        // Optional vendor groups now follow the pages: this site has a
        // diagram, a formula and both icon families, so it keeps mermaid,
        // KaTeX and the Rounded and Sharp faces, and loses only the Framework's
        // utility.full.css, which no production page links: 1844.
        // The portal build page adds its page and its legacy redirect: 1846.
        // The icon catalogue adds 18 instances (font, CSS and manifest each)
        // and its index; this site uses both icon families: 1901.
        // The home page redesign replaces two PNG renders with three WebP
        // screenshots: 1902.
        // Details in the lines view use the Framework's border-width,
        // border-style and padding utilities, which regroups the shared shell
        // stylesheets into 44: 1903.
        // The home page "Made with Docara" block adds two WebP screenshots:
        // 1905.
        // :::tabs no longer borrows the Framework class sf-tab, so no page
        // pulls in the Framework tab component; without its stylesheet the
        // shared shell stylesheets regroup into 42: 1903.
        // The 404 page adds 404.html and the one shared shell stylesheet only
        // it links: 1905.
        // The error code reference (an overview and four pages) and the page
        // profiles page add six pages, each with its page and its legacy
        // redirect: 1917.
        // The new logo replaces the home page screenshots and feature images
        // (five WebP and three PNG files) with icons and a text-only layout.
        // The brand has a light and a dark logo and an SVG favicon instead of
        // the mark and favicon.ico, and the content assets gain the new mark
        // for the image example: 1911.
        // The background effects, landing blocks and Smart ui.* pages add
        // three pages and three legacy redirects, and the shared shell
        // stylesheets regroup from 43 into 49 (nine new, three gone): 1923.
        // The documentation restructure removes 27 pages with their legacy
        // redirects (54 files) and adds 82 redirects for their old addresses;
        // the shared shell stylesheets regroup from 49 into 47: 1949.
        // The documentation quality page and the quality error codes page
        // add two pages and their two legacy redirects: 1953.
        // The diagram gallery adds a page and its legacy redirect: 1955.
        // Generated WebP illustrations replace the three example PNGs: the
        // pages publish 15 of them: 1967.
        // The live hero examples on the effects page change the components
        // that page uses, and the shared shell stylesheets regroup from 47
        // into 48: 1968.
        // Details and tabs render as the Framework accordion and tabs, so the
        // pages that use them pull in those components, and the shared shell
        // stylesheets regroup from 48 into 50: 1970.
        // The file tree renders as the Framework tree, and its page's shared
        // shell stylesheet splits off: 51, 1971.
        // The header gains the repository link and the reader settings become
        // the Framework context menu, which changes the components every page
        // uses; the shared shell stylesheets regroup from 51 into 60: 2010.
        // The English Get started, Writing pages and Site settings sections,
        // their two images and the translation lock: 2031.
        // The English Building and publishing section: 2084.
        // The contents, pager, search and settings become the Framework
        // sf-contents, sf-pager, sf-search and sf-menu-context: Docara's
        // toc.css and toc.js go and the shared shell stylesheets regroup: 2080.
        // The Page templates page in both languages: 2083.
        // The header becomes the Framework sf-header-site: its stylesheet
        // joins the first frame and the shared shell stylesheets regroup: 2088.
        // The developer examples move to the page-example pattern and one
        // example merges into another behind redirects: 2095.
        // The recipe examples move to their own demo section behind
        // redirects: 2099.
        // SIMAI Framework ui-c3015f76bcc2, whose renamed components are served
        // from their new folders beside the old ones: 2107. The English
        // translation of the whole documentation: 2207. The Framework's
        // minified twins published beside the readable files: 3203.
        // SIMAI Framework ui-2a671352d67b, whose new Smart components
        // (sf-alert-bar, sf-list, sf-language, sf-wizard and the rest) are
        // published for the Loader (22 files), and four more shell
        // stylesheet groups: 3229. The example log, the prose separator and
        // the sf-language picker's reserved place add four more shell
        // stylesheet groups (66 in all): 3233. The component reference page
        // (ru, en and its unprefixed redirect) and two more shell stylesheet
        // groups: 3238. The Framework's 0-byte .min.js twins published (18
        // files), SIMAI Framework ui-b4a77681f0a7 with its new Smart files (28)
        // and the shell files that follow it and the preloaded sheets: 3288.
        // The desktop example scroll and static tree rules regroup the shell
        // stylesheets into one more group: 3289. SIMAI Framework
        // ui-7fb26d395af2 (four more runtime files, five more Smart files)
        // and the shell groups that follow it: 3301. The Framework's shared
        // scrim for search and the example viewer, and the reading settings
        // as sf-settings, change the components the pages use and the shell
        // files that follow them: 3299. SIMAI Framework ui-dc9fc39aeb26 (its
        // Smart and runtime files) and the shell groups that follow it: 3309.
        // Docara 3.15.0 over that pair (shell stylesheets of two and a half
        // times their distinct bytes that carry the brand, navigation and
        // preferences styles, the quiet steps and the Start links) regroups
        // the shell stylesheets: 3310. The SEO and GEO page in two languages,
        // with the files it adds, and the left menu on Framework's
        // documentation-tree preset (fewer shell stylesheet groups): 3309.
        // Docara's own parts on Framework parts (sf-tabs, sf-procedure,
        // sf-featured-icon, the static highlight head) change the
        // components the pages use and the shell groups: 3313. The Framework
        // pair ui-dc9fc39aeb26 (more runtime files and language files), the
        // shell preloaded again and the page-language script: 3400. The component pages in six menu
        // sections (twelve section pages and redirects from the old addresses): 3516.
        // The columns page in two languages and the reader density row, as counted on CI
        // for 9678ad0e: 3519. Seven admitted ui.* Smart components with their
        // runtime files, counted on the merged main: 3528. The Framework pair
        // ui-73df5d1b4d4c (595 more runtime files) and the shell groups that
        // follow it: 4125. The stage hero example and the example height
        // row, counted on the merged main: 4127. :::tabs as the Smart sf-tabs
        // with page panels (its script and the shell groups that follow): 4128.
        // The RTL inline code isolation and the header language trigger
        // regroup the shell stylesheets into one more group: 4129. The
        // Framework pair ui-87018fb0417e (core-data and core-shortcuts-help
        // with their minified twins, two script licence notices) and the shell
        // groups that follow it: 4136. Shell stylesheets split into
        // first-screen and after-paint runs, bundled separately: 4174.
        self::assertCount(4174, $firstFiles);
        self::assertSame([], array_values(array_filter(
            array_keys($firstFiles),
            static fn (string $path): bool => str_ends_with($path, '/core/css/utility.full.css'),
        )), 'the full utility sheet is published only for a page that links it');
        self::assertSame([], array_values(array_filter(
            array_keys($firstFiles),
            static fn (string $path): bool => str_contains($path, 'vendor/simai-framework/typography/'),
        )), 'no typography packet is published into a site that does not name one');
        self::assertArrayHasKey('_docara/page-metadata.json', $firstFiles);
        self::assertSame([], array_values(array_filter(
            array_keys($firstFiles),
            static fn (string $path): bool => str_starts_with($path, '.docara/'),
        )), 'build receipts are never part of the published tree');
        self::assertSame(
            $this->treeHashes($firstBuild . '.docara'),
            $this->treeHashes($secondBuild . '.docara'),
        );
        self::assertArrayHasKey('examples.json', $this->treeHashes($firstBuild . '.docara'));
        self::assertArrayHasKey('performance.json', $this->treeHashes($firstBuild . '.docara'));

        $metadata = $this->json($firstBuild . '/_docara/page-metadata.json');
        self::assertCount(274, $metadata['pages']);
        foreach ($metadata['pages'] as $page) {
            self::assertNull($page['updated_at']);
            self::assertNull($page['revision']);
            self::assertNull($page['author']);
        }
    }

    /** @return list<string> */
    /**
     * Copies the documentation site with its Russian source and English
     * edition only. The product matrix these tests pin is the ru+en one;
     * the other editions are built and verified by the site workflows,
     * and building all eleven here would take hours per run.
     */
    private function copyDocumentationSite(Filesystem $filesystem, string $source, string $target): void
    {
        $filesystem->copyDirectory($source, $target);
        $configPath = $target . '/docara.json';
        $config = json_decode((string) file_get_contents($configPath), true, flags: JSON_THROW_ON_ERROR);
        foreach ($config['locales'] as $tag => $locale) {
            if (! is_array($locale) || in_array($tag, ['ru', 'en'], true)) {
                continue;
            }
            unset($config['locales'][$tag]);
            $filesystem->deleteDirectory($target . '/content/' . $tag);
        }
        file_put_contents(
            $configPath,
            json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n",
        );
    }

    private function filesWithExtension(string $root, string $extension): array
    {
        $paths = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
        );
        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if ($file->isFile() && strtolower($file->getExtension()) === strtolower($extension)) {
                $paths[] = $file->getPathname();
            }
        }
        sort($paths, SORT_STRING);

        return $paths;
    }

    private function documentationBuilder(Filesystem $filesystem): PortableSiteBuilder
    {
        $frameworkRoot = getenv('SIMAI_UI_ROOT') ?: FileRecipeCompiler::bundledFrameworkRoot();
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($frameworkRoot);
        self::assertNotSame('', $frameworkRoot);
        self::assertIsString($node);

        return new PortableSiteBuilder(
            $filesystem,
            new PortableMarkdownRenderer,
            recipeCompiler: FileRecipeCompiler::fromFrameworkDistribution($node, $frameworkRoot),
        );
    }

    /** @return array<string, string> */
    private function treeHashes(string $root): array
    {
        $hashes = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
        );
        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            $hash = hash_file('sha256', $file->getPathname());
            self::assertIsString($hash);
            $hashes[$relative] = $hash;
        }
        ksort($hashes, SORT_STRING);

        return $hashes;
    }

    /** @return array<string, mixed> */
    private function json(string $path): array
    {
        $decoded = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);

        return $decoded;
    }
}
