<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\Test;
use Simai\Docara\Declarative\DeclarativePageResult;
use Simai\Docara\Document\MarkdownCompiler;
use Simai\Docara\Document\SmartComponentNode;
use Simai\Docara\File\Filesystem;
use Simai\Docara\Framework\FrameworkAssetPlan;
use Simai\Docara\Framework\FrameworkComponentException;
use Simai\Docara\Framework\ShellStylesheetBundler;
use Simai\Docara\Framework\ShellStylesheetCascade;
use Simai\Docara\I18n\UiCopy;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\PortableSite\DeclarativePortablePagePublisher;
use Simai\Docara\PortableSite\PortableMarkdownRenderer;
use Simai\Docara\PortableSite\PortablePagePublisher;
use Simai\Docara\PortableSite\PortableRedirectPublisher;
use Simai\Docara\PortableSite\PortableShellStylesheets;
use Simai\Docara\PortableSite\PortableSiteBuilder;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final class PortableSiteBuilderTest extends TestCase
{
    #[Test]
    public function project_examples_publish_assets_and_force_a_full_build_when_shared_input_changes(): void
    {
        $this->copyPortableFixture($this->tmp, false);
        file_put_contents(
            $this->tmpPath('content/ru/index.md'),
            "# Общий пример\n\n:::example {id=utilities/card label=Результат}\n:::\n",
        );
        $this->createSource([
            'examples/utilities/card/index.html' => '<article><img src="assets/icon.svg" alt=""></article>',
            'examples/utilities/card/index.css' => 'article { padding: 1rem; }',
            'examples/utilities/card/assets/icon.svg' => '<svg xmlns="http://www.w3.org/2000/svg"></svg>',
        ]);
        $destination = $this->tmpPath('build_local');
        $this->builder()->build($this->tmp, $destination);

        $receipt = $this->jsonFile($destination . '.docara/examples.json');
        self::assertSame('utilities/card', $receipt['examples'][0]['id']);
        self::assertSame(['content/ru/index.md'], $receipt['examples'][0]['consumers']);
        $preview = array_values(array_filter(
            $receipt['previews'],
            static fn (array $record): bool => $record['consumer'] === 'content/ru/index.md',
        ))[0];
        self::assertSame('auto', $preview['requested_preview']);
        self::assertSame('sandbox', $preview['resolved_preview']);
        self::assertSame('custom_css', $preview['reason']);
        self::assertFileExists($destination . '/_docara/examples/utilities/card/assets/icon.svg');
        self::assertStringContainsString('data-docara-example-tab="html"', (string) file_get_contents($destination . '/ru/index.html'));

        file_put_contents($this->tmpPath('examples/utilities/card/index.css'), 'article { padding: 2rem; }');
        try {
            $this->builder()->build($this->tmp, $destination, '/ru/');
            self::fail('A single-page build accepted changed shared example input.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('PORTABLE_INCREMENTAL_EXAMPLE_CHANGED', $exception->errorCode);
        }
    }

    #[Test]
    public function a_component_reference_is_built_from_the_project_manifests_in_the_page_language(): void
    {
        $this->copyPortableFixture($this->tmp, false);
        $docs = dirname(__DIR__) . '/docs/site';
        $this->filesystem->copyDirectory($docs . '/components/demo-counter', $this->tmpPath('components/demo-counter'));
        copy($docs . '/content/ru/component-reference.json', $this->tmpPath('content/ru/component-reference.json'));
        file_put_contents(
            $this->tmpPath('content/ru/index.md'),
            "# Счётчик\n\n## Справочник\n\n:::component_reference {component=demo-counter}\n:::\n",
        );
        $destination = $this->tmpPath('build_local');
        $this->builder()->build($this->tmp, $destination);

        $html = (string) file_get_contents($destination . '/ru/index.html');
        self::assertStringContainsString('<code>&lt;demo-counter&gt;</code>', $html);
        self::assertStringContainsString('Текущее значение.', $html);
        self::assertStringContainsString('<table class="table table-stripe">', $html);
        self::assertMatchesRegularExpression('#<h3 id="[^"]+"[^>]*>(?:<[^>]+>)*События#u', $html);
        self::assertStringNotContainsString('data-docara-component-reference', $html);
        // The dictionary is build input, not a published file.
        self::assertFileDoesNotExist($destination . '/ru/component-reference.json');

        // A one-page rebuild does not judge strings other pages may show ...
        $dictionary = $this->jsonFile($this->tmpPath('content/ru/component-reference.json'));
        $dictionary['strings']['A sentence no manifest has.'] = 'Строка, которой нет.';
        file_put_contents($this->tmpPath('content/ru/component-reference.json'), json_encode($dictionary, JSON_UNESCAPED_UNICODE));
        $this->builder()->build($this->tmp, $destination, '/ru/');

        // ... a full build does.
        try {
            $this->builder()->build($this->tmp, $destination);
            self::fail('A full build accepted a dictionary string no block shows.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('COMPONENT_REFERENCE_TRANSLATION_STALE', $exception->errorCode);
            self::assertStringContainsString('content/ru/component-reference.json', $exception->getMessage());
        }

        $this->filesystem->deleteDirectory($this->tmpPath('components/demo-counter'));
        try {
            $this->builder()->build($this->tmp, $destination);
            self::fail('A build accepted a reference without its manifest.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('COMPONENT_REFERENCE_MANIFEST_MISSING', $exception->errorCode);
        }
    }

    #[Test]
    public function page_transforms_rewrite_the_written_pages_before_docara_measures_them(): void
    {
        $this->copyPortableFixture($this->tmp, false);
        $this->createSource([
            'tools/mark.php' => '<?php foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($argv[1], FilesystemIterator::SKIP_DOTS)) as $file) {'
                . ' if (str_ends_with((string) $file, ".html")) { file_put_contents((string) $file, str_replace("</body>", "<p class=\\"docara-transformed\\">moved</p><!-- transformed --></body>", (string) file_get_contents((string) $file))); } }',
        ]);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['page_transforms'] = [['command' => [PHP_BINARY, 'tools/mark.php']]];
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));
        $destination = $this->tmpPath('build_local');
        $this->builder()->build($this->tmp, $destination);

        $page = (string) file_get_contents($destination . '/ru/index.html');
        self::assertStringContainsString('<!-- transformed --></body>', $page);
        $performance = $this->jsonFile($destination . '.docara/performance.json');
        $record = array_values(array_filter($performance['pages'], static fn (array $item): bool => $item['output'] === 'ru/index.html'))[0];
        self::assertSame(strlen($page), $record['html_bytes']);
        // The transform edited the markup: each page's Framework asset plan is
        // made again from the final HTML, so verify-static accepts the build.
        self::assertStringContainsString('<p class="docara-transformed">moved</p>', $page);
        $verification = new Process([PHP_BINARY, 'scripts/verify-static-build.php', $destination], dirname(__DIR__));
        $verification->run();
        self::assertSame(0, $verification->getExitCode(), $verification->getErrorOutput() . $verification->getOutput());

        $site['page_transforms'] = [['command' => [PHP_BINARY, '-r', 'fwrite(STDERR, "no grammar"); exit(3);']]];
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));
        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_failed'));
            self::fail('A failed page transform did not fail the build.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('PORTABLE_PAGE_TRANSFORM_FAILED', $exception->errorCode);
            self::assertStringContainsString('no grammar', $exception->getMessage());
        }
    }

    #[Test]
    public function html_only_project_examples_render_inline_and_their_ids_must_be_unique_on_the_page(): void
    {
        $this->copyPortableFixture($this->tmp, false);
        file_put_contents(
            $this->tmpPath('content/ru/index.md'),
            "# Подсказка\n\n:::example {id=components/tooltip label=Результат}\n:::\n",
        );
        $this->createSource([
            'examples/components/tooltip/index.html' => '<span class="sf-tooltip-anchor"><button type="button" class="sf-button" data-tooltip="save-tooltip">Save</button>'
                . '<span id="save-tooltip" class="sf-tooltip" hidden>Save changes</span></span>',
        ]);
        $destination = $this->tmpPath('build_local');
        $this->builder()->build($this->tmp, $destination);

        $receipt = $this->jsonFile($destination . '.docara/examples.json');
        $preview = array_values(array_filter(
            $receipt['previews'],
            static fn (array $record): bool => $record['consumer'] === 'content/ru/index.md',
        ))[0];
        self::assertSame('inline', $preview['resolved_preview']);
        self::assertSame('admitted_html', $preview['reason']);
        $page = (string) file_get_contents($destination . '/ru/index.html');
        self::assertStringContainsString('data-docara-example-source="components/tooltip" class="docara-example-inline"><span class="sf-tooltip-anchor">', $page);
        self::assertSame(1, substr_count($page, '<span id="save-tooltip"'));

        file_put_contents(
            $this->tmpPath('content/ru/index.md'),
            "# Подсказка\n\n:::example {id=components/tooltip label=Первый}\n:::\n\n:::example {id=components/tooltip label=Второй}\n:::\n",
        );
        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_duplicate'));
            self::fail('A page with a duplicated inline example id was built.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE', $exception->errorCode);
            self::assertStringContainsString('[save-tooltip]', $exception->getMessage());
            self::assertStringContainsString('[components/tooltip]', $exception->getMessage());
        }
    }

    #[Test]
    public function front_matter_controls_public_metadata_without_entering_rendered_markdown(): void
    {
        $this->copyPortableFixture($this->tmp, false);
        $path = $this->tmpPath('content/ru/index.md');
        file_put_contents($path, <<<'MD'
---
title: Заголовок из front matter
description: Описание из front matter.
tags: [start, docs]
draft: false
translation_key: home
---
# Видимый заголовок

Видимый текст.
MD);

        $result = $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $page = $result->get('/ru/');
        self::assertIsArray($page);
        self::assertSame('Заголовок из front matter', $page['title']);
        self::assertSame('Описание из front matter.', $page['description']);
        self::assertSame('home', $page['translation_key']);
        self::assertSame(['start', 'docs'], $page['tags']);
        $html = (string) file_get_contents($this->tmpPath('build_local/ru/index.html'));
        self::assertStringContainsString('Видимый заголовок', $html);
        self::assertStringNotContainsString('title: Заголовок из front matter', $html);
    }

    #[Test]
    public function missing_page_policy_error_rejects_an_incomplete_locale_tree_and_skip_allows_it(): void
    {
        $this->copyPortableFixture($this->tmp, false);
        $this->filesystem->copyDirectory($this->tmpPath('content/ru'), $this->tmpPath('content/en'));
        unlink($this->tmpPath('content/en/components/alert.md'));
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['locales']['missing_page_policy'] = 'error';
        $site['locales']['en'] = $this->localeDefinition('English', 'ltr', 'content/en', 'en', []);
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_error'));
            self::fail('An incomplete locale tree unexpectedly passed missing_page_policy=error.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('LOCALE_PAGE_MISSING', $exception->errorCode);
            self::assertStringContainsString('Locale [en]', $exception->getMessage());
            self::assertStringContainsString('route [components/alert]', $exception->getMessage());
            self::assertStringContainsString('content/en/components/alert.md', $exception->getMessage());
        }

        $site['locales']['missing_page_policy'] = 'skip';
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));
        $result = $this->builder()->build($this->tmp, $this->tmpPath('build_skip'));
        self::assertFalse($result->has('/en/components/alert/'));
        self::assertTrue($result->has('/ru/components/alert/'));
    }

    #[Test]
    public function drafts_are_omitted_from_full_builds(): void
    {
        $this->copyPortableFixture($this->tmp, false);
        $path = $this->tmpPath('content/ru/components/alert.md');
        file_put_contents($path, "---\ndraft: true\n---\n" . file_get_contents($path));

        $result = $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        self::assertFalse($result->has('/ru/components/alert/'));
        self::assertFileDoesNotExist($this->tmpPath('build_local/ru/components/alert/index.html'));
    }

    #[Test]
    public function it_selects_a_physical_route_before_other_pages_and_global_projections(): void
    {
        $this->copyPortableFixture($this->tmp);
        $events = [];
        $builder = new PortableSiteBuilder(
            new Filesystem,
            new PortableMarkdownRenderer,
            observer: static function (string $event, string $subject) use (&$events): void {
                $events[] = [$event, $subject];
            },
        );
        $destination = $this->tmpPath('build_local');
        $builder->build($this->tmp, $destination);
        $events = [];

        $builder->build($this->tmp, $destination, '/guides/getting-started/');

        self::assertSame([
            ['page.build', 'content/guides/getting-started.md'],
        ], $events);
    }

    #[Test]
    public function it_atomically_rebuilds_one_existing_page_without_rerendering_neighbors(): void
    {
        $this->copyPortableFixture($this->tmp);
        $destination = $this->tmpPath('build_local');
        $builder = $this->builder();
        $builder->build($this->tmp, $destination);

        $target = $this->tmpPath('build_local/guides/getting-started/index.html');
        $neighbor = $this->tmpPath('build_local/index.html');
        $neighborHash = hash_file('sha256', $neighbor);
        $searchIndexPath = $this->tmpPath('build_local/_docara/search-index.json');
        $searchIndexHash = hash_file('sha256', $searchIndexPath);
        $searchIndex = $this->jsonFile($searchIndexPath);
        $diagnosticCount = count($this->jsonFile(
            $this->tmpPath('build_local.docara/resolved-page-plans.json'),
        )['pages']);
        file_put_contents(
            $this->tmpPath('content/guides/getting-started.md'),
            file_get_contents($this->tmpPath('content/guides/getting-started.md'))
            . "\n\n## Точечное обновление\n\nМаркер single-page-build.\n",
        );

        $result = $builder->build($this->tmp, $destination, '/guides/getting-started/');

        self::assertCount(1, $result);
        self::assertTrue($result->has('/guides/getting-started/'));
        self::assertStringContainsString('Маркер single-page-build.', (string) file_get_contents($target));
        self::assertSame($neighborHash, hash_file('sha256', $neighbor));
        self::assertCount(
            $diagnosticCount,
            $this->jsonFile($this->tmpPath('build_local.docara/resolved-page-plans.json'))['pages'],
        );
        self::assertSame($searchIndexHash, hash_file('sha256', $searchIndexPath));
        self::assertStringContainsString(
            'docara_v=' . $searchIndex['content_sha256'],
            (string) file_get_contents($target),
        );
    }

    #[Test]
    public function it_records_exact_safe_build_and_page_input_provenance(): void
    {
        $this->copyPortableFixture($this->tmp);
        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $receipt = $this->jsonFile($this->tmpPath('build_local.docara/resolved-page-plans.json'));
        self::assertSame('docara.package_revision.v1', $receipt['build']['engine']['schema']);
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $receipt['build']['engine']['tree_sha256']);
        self::assertSame('docara.dependency_lock.v1', $receipt['build']['dependencies']['schema']);
        self::assertFalse($receipt['build']['dependencies']['moving_references_allowed']);
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $receipt['build']['framework']['lock_sha256']);
        self::assertArrayHasKey('publisher_templates', $receipt['build']['production_inputs']);
        self::assertArrayHasKey('publisher_runtime_assets', $receipt['build']['production_inputs']);
        self::assertArrayHasKey('framework_manifests_assets', $receipt['build']['production_inputs']);
        self::assertSame('content/lang.json', $receipt['build']['locale_sources']['ru']['path']);
        self::assertStringNotContainsString($this->tmp, json_encode($receipt, JSON_THROW_ON_ERROR));

        $page = collect($receipt['pages'])->firstWhere('url', '/guides/getting-started/');
        self::assertIsArray($page);
        self::assertSame($page['canonical_hash'], $page['input_chain']['resolved_plan_sha256']);
        self::assertSame('content/guides/getting-started.md', $page['input_chain']['trace'][count($page['input_chain']['trace']) - 1]['source']);
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $page['input_chain']['document_ir_sha256']);
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $page['input_chain']['component_runtime_sha256']);
    }

    #[Test]
    public function a_failed_single_page_compile_preserves_the_entire_accepted_output(): void
    {
        $this->copyPortableFixture($this->tmp);
        $destination = $this->tmpPath('build_local');
        $builder = $this->builder();
        $builder->build($this->tmp, $destination);
        $accepted = $this->treeHashes($destination);
        $source = $this->tmpPath('content/guides/getting-started.md');
        file_put_contents($source, (string) file_get_contents($source) . "\n:::unknown\nBroken\n:::\n");

        try {
            $builder->build($this->tmp, $destination, '/guides/getting-started/');
            self::fail('An invalid selected page unexpectedly replaced the accepted output.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('PAGE_BUILDER_FAILED', $exception->errorCode);
            self::assertStringContainsString('locale [ru]', $exception->getMessage());
            self::assertStringContainsString('route [/guides/getting-started/]', $exception->getMessage());
            self::assertStringContainsString('content/guides/getting-started.md:', $exception->getMessage());
        }

        self::assertSame($accepted, $this->treeHashes($destination));
        self::assertDirectoryDoesNotExist($destination . '.docara-candidate');
    }

    #[Test]
    public function a_second_build_into_the_same_folder_stops_while_the_first_is_running(): void
    {
        $this->copyPortableFixture($this->tmp);
        $destination = $this->tmpPath('build_local');
        $builder = $this->builder();
        $builder->build($this->tmp, $destination);
        $accepted = $this->treeHashes($destination);

        // The running build holds the lock beside the folder.
        $running = fopen($destination . PortableSiteBuilder::BUILD_LOCK_SUFFIX, 'c');
        self::assertIsResource($running);
        self::assertTrue(flock($running, LOCK_EX | LOCK_NB));

        try {
            $builder->build($this->tmp, $destination);
            self::fail('A second build ran while another build held the folder.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('PORTABLE_BUILD_IN_PROGRESS', $exception->errorCode);
        } finally {
            fclose($running);
        }

        self::assertSame($accepted, $this->treeHashes($destination));
        self::assertDirectoryDoesNotExist($destination . '.docara-candidate');

        // Once the first build is done the folder builds again.
        $builder->build($this->tmp, $destination);
        self::assertSame($accepted, $this->treeHashes($destination));
    }

    #[Test]
    public function single_page_build_fails_closed_when_the_complete_build_engine_provenance_differs(): void
    {
        $this->copyPortableFixture($this->tmp);
        $destination = $this->tmpPath('build_local');
        $builder = $this->builder();
        $builder->build($this->tmp, $destination);
        $receiptPath = $destination . '.docara/resolved-page-plans.json';
        $receipt = $this->jsonFile($receiptPath);
        $receipt['build']['engine']['tree_sha256'] = str_repeat('0', 64);
        file_put_contents($receiptPath, CanonicalJson::encodePretty($receipt));
        $accepted = $this->treeHashes($destination);

        try {
            $builder->build($this->tmp, $destination, '/guides/getting-started/');
            self::fail('A stale complete-build engine unexpectedly allowed a partial build.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('PORTABLE_INCREMENTAL_ENGINE_CHANGED', $exception->errorCode);
        }

        self::assertSame($accepted, $this->treeHashes($destination));
        self::assertDirectoryDoesNotExist($destination . '.docara-candidate');
    }

    #[Test]
    public function it_requires_a_complete_base_build_for_single_page_rebuilds(): void
    {
        $this->copyPortableFixture($this->tmp);

        $this->expectException(PortableConfigurationException::class);
        $this->expectExceptionMessage('requires an existing complete build');

        $this->builder()->build(
            $this->tmp,
            $this->tmpPath('build_local'),
            '/guides/getting-started/',
        );
    }

    #[Test]
    public function it_builds_arbitrary_bcp47_locale_trees_with_rtl_switching_and_alternate_links(): void
    {
        $this->copyPortableFixture($this->tmp);
        rename($this->tmpPath('content'), $this->tmpPath('content-source'));
        foreach (['ru', 'en', 'ar', 'zh-Hans', 'fr-CA'] as $locale) {
            $this->filesystem->copyDirectory(
                $this->tmpPath('content-source'),
                $this->tmpPath('content/' . $locale),
            );
            $codePage = $this->tmpPath("content/$locale/components/code-from-file.md");
            file_put_contents(
                $codePage,
                str_replace(
                    '../../snippets/install.php',
                    '../../../snippets/install.php',
                    (string) file_get_contents($codePage),
                ),
            );
            if ($locale !== 'ru') {
                $this->installTestContentLanguage($locale, $this->tmpPath("content/$locale/lang.json"));
            }
        }
        $this->filesystem->deleteDirectory($this->tmpPath('content-source'));

        $headings = [
            'ru' => '# Документация',
            'en' => '# Documentation',
            'ar' => '# التوثيق',
            'zh-Hans' => '# 文档',
            'fr-CA' => '# Documentation',
        ];
        foreach ($headings as $locale => $heading) {
            file_put_contents($this->tmpPath("content/$locale/index.md"), $heading . "\n\nLocale: $locale\n");
        }

        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['content_root'] = 'content/ru';
        $site['locales'] = [
            'ru' => $this->localeDefinition('Русский', 'ltr', 'content/ru', '', []),
            'en' => $this->localeDefinition('English', 'ltr', 'content/en', 'en', []),
            'ar' => $this->localeDefinition('العربية', 'rtl', 'content/ar', 'ar', ['en']),
            'zh-Hans' => $this->localeDefinition('简体中文', 'ltr', 'content/zh-Hans', 'zh-hans', ['en']),
            'fr-CA' => $this->localeDefinition('Français (Canada)', 'ltr', 'content/fr-CA', 'fr-ca', ['en']),
        ];
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $result = $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        self::assertGreaterThan(40, $result->count());
        foreach (['index.html', 'en/index.html', 'ar/index.html', 'zh-hans/index.html', 'fr-ca/index.html'] as $output) {
            self::assertFileExists($this->tmpPath('build_local/' . $output));
        }
        $russian = (string) file_get_contents($this->tmpPath('build_local/index.html'));
        $arabic = (string) file_get_contents($this->tmpPath('build_local/ar/index.html'));
        $arabicGuide = (string) file_get_contents($this->tmpPath('build_local/ar/guides/getting-started/index.html'));
        $chinese = (string) file_get_contents($this->tmpPath('build_local/zh-hans/index.html'));
        $chineseGuide = (string) file_get_contents($this->tmpPath('build_local/zh-hans/guides/getting-started/index.html'));
        self::assertStringContainsString('<html lang="ru" dir="ltr"', $russian);
        self::assertStringContainsString('position="right"', $russian);
        self::assertStringContainsString('<html lang="ar" dir="rtl"', $arabic);
        self::assertStringContainsString('position="left"', $arabic);
        // The language picker is a tools element of its own in the header (PortableSiteHeader::splitTools).
        self::assertStringContainsString('<sf-language slot="tools" data-sf-held data-docara-language mode="menu" size="1" shrink="code" value="ar" label="اللغة"', $arabic);
        // The side panel's name is the sf-settings label (its panel look draws the title).
        self::assertStringContainsString('look="panel" size="1" label="إعدادات القراءة"', $arabic);
        self::assertStringContainsString('data-docara-smart="docara.navigation"', $arabic);
        self::assertStringContainsString('aria-label="الأقسام"', $arabic);
        self::assertStringContainsString('data-docara-smart="docara.toc"', $arabicGuide);
        self::assertStringContainsString('aria-label="المحتويات"', $arabicGuide);
        self::assertStringContainsString('<html lang="zh-Hans" dir="ltr"', $chinese);
        self::assertStringContainsString('look="panel" size="1" label="阅读设置"', $chinese);
        self::assertStringContainsString('aria-label="章节"', $chinese);
        self::assertStringContainsString('aria-label="目录"', $chineseGuide);
        foreach ([
            'hreflang="ru" href="/"',
            'hreflang="en" href="/en/"',
            'hreflang="ar" href="/ar/"',
            'hreflang="zh-Hans" href="/zh-hans/"',
            'hreflang="fr-CA" href="/fr-ca/"',
        ] as $alternate) {
            self::assertStringContainsString($alternate, $arabic);
        }
        self::assertStringContainsString('<sf-language slot="tools" data-sf-held data-docara-language mode="menu" size="1" shrink="code" value="ar"', $arabic);
        self::assertStringContainsString('{"code":"ar","label":"العربية","href":"/ar/"}', $arabic);

        $search = $this->jsonFile($this->tmpPath('build_local/_docara/search-index.json'));
        self::assertSame(
            ['ar', 'en', 'fr-CA', 'ru', 'zh-Hans'],
            array_values(array_unique(array_column($search['documents'], 'locale'))),
        );

        $firstBuildHashes = $this->treeHashes($this->tmpPath('build_local'));
        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        self::assertSame(
            $firstBuildHashes,
            $this->treeHashes($this->tmpPath('build_local')),
            'A repeated five-locale build must be byte-for-byte deterministic.',
        );

        $verification = new Process([
            PHP_BINARY,
            'scripts/verify-static-build.php',
            $this->tmpPath('build_local'),
        ], dirname(__DIR__));
        $verification->run();
        self::assertSame(
            0,
            $verification->getExitCode(),
            $verification->getErrorOutput() . $verification->getOutput(),
        );
    }

    #[Test]
    public function public_build_reads_ui_copy_only_from_locale_content_and_never_from_package_language_packs(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $this->filesystem->ensureDirectoryExists($this->tmpPath('resources/language-packs'));
        file_put_contents($this->tmpPath('resources/language-packs/ru.json'), '{not-json');

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $receipt = $this->jsonFile($this->tmpPath('build_local.docara/resolved-page-plans.json'));
        self::assertSame('content/ru/lang.json', $receipt['build']['locale_sources']['ru']['path']);
        self::assertStringContainsString(
            'Открыть поиск по документации',
            (string) file_get_contents($this->tmpPath('build_local/ru/index.html')),
        );
    }

    #[Test]
    public function a_russian_site_gets_built_in_russian_interface_strings_and_its_own_lang_json_wins(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $langPath = $this->tmpPath('content/ru/lang.json');
        $lang = $this->jsonFile($langPath);
        foreach (array_keys(UiCopy::optionalDefaults('ru')) as $id) {
            [$group, $key] = explode('.', $id, 2);
            unset($lang[$group][$key]);
            if (($lang[$group] ?? null) === []) {
                unset($lang[$group]);
            }
        }
        $lang['reader']['focus_mode'] = 'Только текст';
        file_put_contents($langPath, CanonicalJson::encodePretty($lang));

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/ru/index.html'));
        self::assertStringContainsString('"reader.font_size_title":"Размер шрифта"', $html);
        self::assertStringContainsString('"reader.content_width_wide":"Широкая"', $html);
        self::assertStringContainsString('"reader.outline_hide":"Скрыть содержание страницы"', $html);
        self::assertStringContainsString('"code.copy":"Скопировать"', $html);
        // The site's own string wins over the built-in default.
        self::assertStringContainsString('"reader.focus_mode":"Только текст"', $html);
        self::assertStringNotContainsString('"reader.font_size_title":"Font size"', $html);
    }

    #[Test]
    public function built_in_interface_strings_follow_the_language_and_fall_back_to_english(): void
    {
        self::assertSame('Режим чтения', UiCopy::optionalDefaults('ru')['reader.focus_mode']);
        self::assertSame('Режим чтения', UiCopy::optionalDefaults('ru-RU')['reader.focus_mode']);
        self::assertSame('Reading mode', UiCopy::optionalDefaults('en')['reader.focus_mode']);
        self::assertSame('Reading mode', UiCopy::optionalDefaults('ar')['reader.focus_mode']);
        self::assertSame(
            array_keys(UiCopy::optionalDefaults('en')),
            array_keys(UiCopy::optionalDefaults('ru')),
            'Every built-in interface string has a Russian default.',
        );
        self::assertSame(
            array_keys(UiCopy::buildDefaults('en')),
            array_keys(UiCopy::buildDefaults('ru')),
            'Every string written at build time has a Russian default.',
        );
        self::assertSame('Example result', UiCopy::buildText('de', 'examples.preview_title'));
        self::assertSame('Результат примера', UiCopy::buildText('ru-RU', 'examples.preview_title'));
    }

    #[Test]
    public function hero_side_image_from_project_assets_is_published_with_the_page(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $this->filesystem->ensureDirectoryExists($this->tmpPath('assets'));
        copy(dirname(__DIR__) . '/docs/site/assets/hero-side.webp', $this->tmpPath('assets/hero-side.webp'));
        file_put_contents($this->tmpPath('content/ru/side.md'), ":::hero {layout=split media=side}\n# Первый экран\n\nОписание рядом с картинкой.\n\n[Начать](/ru/)\n\n![Интерфейс сервиса](/assets/hero-side.webp)\n:::\n");

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/ru/side/index.html'));
        // A page-relative address, right under the /ru/ prefix and any base_url.
        self::assertStringContainsString('src="../assets/hero-side.webp" alt="Интерфейс сервиса"', $html);
        self::assertStringNotContainsString('data-docara-publish-local-asset', $html);
        self::assertFileEquals(dirname(__DIR__) . '/docs/site/assets/hero-side.webp', $this->tmpPath('build_local/ru/assets/hero-side.webp'));
    }

    #[Test]
    public function untitled_diagram_math_and_html_blocks_get_default_labels_in_the_page_language(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        file_put_contents($this->tmpPath('content/ru/labels.md'), "# Подписи\n\n:::diagram\nflowchart LR\n  A --> B\n:::\n\n:::math\nE = mc^2\n:::\n\n:::html\n```html\n<p>Привет</p>\n```\n:::\n\n:::diagram {title=\"Своя схема\"}\nflowchart LR\n  C --> D\n:::\n");

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/ru/labels/index.html'));
        self::assertStringContainsString('>Схема</figcaption>', $html);
        self::assertStringContainsString('aria-label="Математическая формула"', $html);
        self::assertMatchesRegularExpression('/data-docara-block="html" data-docara-default-label="html" title="Пример HTML"/', $html);
        // An author's own title stays as written.
        self::assertStringContainsString('>Своя схема</figcaption>', $html);
        self::assertStringNotContainsString('>Diagram</figcaption>', $html);
        self::assertStringNotContainsString('aria-label="Mathematical formula"', $html);
    }

    #[Test]
    public function an_example_without_a_label_is_named_in_the_page_language_at_build_time(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        file_put_contents($this->tmpPath('content/ru/unlabelled.md'), "# Без подписи\n\n:::example\n```html\n<p>Привет</p>\n```\n:::\n");

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/ru/unlabelled/index.html'));
        self::assertMatchesRegularExpression('/<iframe[^>]* title="Пример" data-docara-example-default-label/', $html);
        self::assertStringContainsString('<span class="sf-button-text-container">Пример</span>', $html);
        self::assertStringContainsString('<nav role="tablist" aria-label="Пример"', $html);
        self::assertStringNotContainsString(' title="Example" data-docara-example-default-label', $html);
    }

    #[Test]
    public function an_html_block_inside_an_example_document_gets_its_label_in_the_page_language(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        file_put_contents($this->tmpPath('content/ru/nested.md'), "# Вложенный\n\n:::example {label=\"Изолированный HTML\"}\n````markdown\n:::html\n```html\n<p>Привет</p>\n```\n:::\n````\n:::\n");

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/ru/nested/index.html'));
        // The html frame sits escaped in the example document's srcdoc.
        self::assertStringContainsString('data-docara-default-label=&quot;html&quot; title=&quot;Пример HTML&quot;', $html);
        self::assertStringNotContainsString('title=&quot;HTML example&quot;', $html);
    }

    #[Test]
    public function code_and_example_wrap_controls_use_the_site_copy_before_javascript_runs(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $path = $this->tmpPath('content/ru/lang.json');
        $lang = $this->jsonFile($path);
        $lang['code']['wrap'] = 'Перенос «строк» & текста';
        file_put_contents($path, CanonicalJson::encodePretty($lang));
        file_put_contents($this->tmpPath('content/ru/wrap.md'), <<<'MD'
# Перенос

```text
Wrap source lines
```

:::example
```html
<p>Пример</p>
```
:::
MD);

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/ru/wrap/index.html'));
        foreach (['code-wrap-toggle', 'example-wrap'] as $control) {
            self::assertMatchesRegularExpression('/<button[^>]+data-docara-' . $control
                . ' hidden[^>]+aria-label="Перенос «строк» &amp; текста"/', $html);
        }
        self::assertStringNotContainsString('aria-label="Wrap source lines"', $html);
        self::assertMatchesRegularExpression('/<code\b[^>]*>Wrap source lines\s*<\/code>/', $html);
    }

    #[Test]
    public function example_controls_and_log_use_page_messages_in_static_html(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $path = $this->tmpPath('content/ru/lang.json');
        $lang = $this->jsonFile($path);
        $lang['examples']['log_clear'] = 'Очистить "журнал" & консоль';
        $lang['examples']['viewport_mobile'] = 'Телефон & планшет';
        file_put_contents($path, CanonicalJson::encodePretty($lang));
        file_put_contents($this->tmpPath('content/ru/example-controls.md'), <<<'MD'
# Примеры

:::example {log=click log_console=true log_open=false}
```html
<button>Preview width</button>
```
:::

:::example {log=click log_open=true viewport=desktop}
```html
<button>Clear the log</button>
```
:::
MD);
        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/ru/example-controls/index.html'));
        $doc = new \DOMDocument;
        $doc->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($doc);
        $text = static fn (string $path): string => $xpath->evaluate('string(' . $path . ')');

        self::assertSame('Ширина примера', $text('//*[@data-docara-example-viewports]/@aria-label'));
        $items = json_decode($text('//*[@data-docara-example-viewports]/@items'), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame(['Десктоп', 'Планшет', 'Телефон & планшет'], array_column($items, 'label'));
        self::assertSame(array_column($items, 'label'), array_column($items, 'aria-label'));
        self::assertSame('Проверить адаптивность', $text('//*[@data-docara-example-viewer]/@aria-label'));
        self::assertSame('1280 · 100 % · прокрутка', $text('//*[@data-docara-example-desktop-chip]'));
        self::assertSame('Журнал примера', $text('//*[@data-docara-example-log]/@aria-label'));
        self::assertSame('Журнал примера', $text('//*[@data-docara-example-log]//nav/@aria-label'));
        self::assertSame('События', $text('//*[@data-docara-example-log-tab="events"]//*[@data-docara-example-log-label]'));
        self::assertSame('Консоль', $text('//*[@data-docara-example-log-tab="console"]//*[@data-docara-example-log-label]'));
        self::assertSame('Здесь появятся события примера', $text('//*[@data-docara-example-log-panel="events"]//*[@data-docara-example-log-empty]'));
        self::assertSame('Консоль пуста', $text('//*[@data-docara-example-log-panel="console"]//*[@data-docara-example-log-empty]'));
        foreach (['aria-label', 'title'] as $attribute) {
            self::assertSame('Очистить "журнал" & консоль', $text('//*[@data-docara-example-log-clear]/@' . $attribute));
            self::assertSame('Развернуть журнал', $text('//*[@data-docara-example-log-toggle and @aria-expanded="false"]/@' . $attribute));
            self::assertSame('Свернуть журнал', $text('//*[@data-docara-example-log-toggle and @aria-expanded="true"]/@' . $attribute));
        }
        self::assertStringContainsString('Preview width', $text('//pre/code'));
    }

    #[Test]
    public function source_copy_buttons_use_the_same_page_messages_before_and_after_hydration(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $labels = [
            'ru' => ['Скопировать', 'Скопировано'],
            'en' => ['Copy', 'Copied'],
            'zh-Hans' => ['复制', '已复制'],
        ];
        foreach ($labels as $locale => [$copy, $copied]) {
            $dir = 'content/' . $locale;
            $this->filesystem->ensureDirectoryExists($this->tmpPath($dir));
            $site['locales'][$locale] = $this->localeDefinition($locale, 'ltr', $dir, strtolower($locale), []);
            $path = $this->tmpPath($dir . '/lang.json');
            $this->installTestContentLanguage($locale, $path);
            $lang = $this->jsonFile($path);
            unset($lang['code']);
            if ($locale === 'zh-Hans') {
                $lang['code']['copy'] = $copy;
                $lang['code']['copied'] = $copied;
            }
            file_put_contents($path, CanonicalJson::encodePretty($lang));
            file_put_contents($this->tmpPath($dir . '/index.md'), <<<'MD'
# Copy controls

```text
Copy code
```

:::example
```html
<button>Copy code</button>
```
:::

::::example {src="/ru/copy-preview/"}
### HTML

```html
<p>Copy code</p>
```
::::
MD);
        }
        file_put_contents($this->tmpPath('content/ru/copy-preview.md'), "# Preview\n");
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));
        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        foreach ($labels as $locale => [$copy, $copied]) {
            $html = (string) file_get_contents($this->tmpPath('build_local/' . strtolower($locale) . '/index.html'));
            $doc = new \DOMDocument;
            $doc->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new \DOMXPath($doc);
            $buttons = $xpath->query('//button[@data-docara-example-copy]');
            self::assertCount(2, $buttons);
            foreach ($buttons as $button) {
                self::assertSame($copy, $button->getAttribute('aria-label'));
                self::assertSame($copy, $button->getAttribute('data-copy-label'));
                self::assertSame($copied, $button->getAttribute('data-copied-label'));
            }
            $standalone = $xpath->query('//button[@data-docara-code-copy]');
            self::assertGreaterThan(0, $standalone->length);
            foreach ($standalone as $button) {
                self::assertSame($copy, $button->getAttribute('aria-label'));
            }
            $messages = json_decode($xpath->evaluate('string(//script[@id="docara-runtime-copy"])'), true, flags: JSON_THROW_ON_ERROR);
            self::assertSame($copy, $messages['code.copy']);
            self::assertSame($copied, $messages['code.copied']);
            self::assertStringContainsString('Copy code', $xpath->evaluate('string(//pre/code)'));
        }
    }

    #[Test]
    public function plain_code_labels_and_example_controls_carry_the_page_language_before_the_script_runs(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $labels = [
            'ru' => ['Код', 'Ширина примера', 'Проверить адаптивность', 'Журнал примера', 'События', 'Консоль', 'Консоль пуста', 'Очистить журнал'],
            'en' => ['Code', 'Preview width', 'Check responsive preview', 'Example log', 'Events', 'Console', 'The console is empty', 'Clear the log'],
        ];
        foreach (array_keys($labels) as $locale) {
            $dir = 'content/' . $locale;
            $this->filesystem->ensureDirectoryExists($this->tmpPath($dir));
            $site['locales'][$locale] = $this->localeDefinition($locale, 'ltr', $dir, $locale, []);
            $path = $this->tmpPath($dir . '/lang.json');
            $this->installTestContentLanguage($locale, $path);
            $lang = $this->jsonFile($path);
            unset($lang['code'], $lang['examples']);
            file_put_contents($path, CanonicalJson::encodePretty($lang));
            file_put_contents($this->tmpPath($dir . '/index.md'), <<<'MD'
# Labels

```text
plain words
```

:::example {log="click" log_console=true}
```html
<button type="button">Go</button>
```
:::
MD);
        }
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));
        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        foreach ($labels as $locale => [$plain, $width, $viewer, $logTitle, $events, $console, $consoleEmpty, $clear]) {
            $html = (string) file_get_contents($this->tmpPath('build_local/' . $locale . '/index.html'));
            $doc = new \DOMDocument;
            $doc->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new \DOMXPath($doc);
            self::assertSame($plain, trim($xpath->evaluate('string(//*[@data-docara-code-block]/*[contains(@class,"sf-highlight__head")]/*[contains(@class,"sf-highlight__language")])')), $locale);
            self::assertSame($width, $xpath->evaluate('string(//sf-segmented[@data-docara-example-viewports]/@aria-label)'), $locale);
            self::assertSame($viewer, $xpath->evaluate('string(//button[@data-docara-example-viewer]/@aria-label)'), $locale);
            self::assertSame($logTitle, $xpath->evaluate('string(//section[@data-docara-example-log]/@aria-label)'), $locale);
            self::assertSame($events, $xpath->evaluate('string(//button[@data-docara-example-log-tab="events"]/span[@data-docara-example-log-label])'), $locale);
            self::assertSame($console, $xpath->evaluate('string(//button[@data-docara-example-log-tab="console"]/span[@data-docara-example-log-label])'), $locale);
            self::assertSame($consoleEmpty, $xpath->evaluate('string(//*[@data-docara-example-log-panel="console"]/p[@data-docara-example-log-empty])'), $locale);
            self::assertSame($clear, $xpath->evaluate('string(//button[@data-docara-example-log-clear]/@aria-label)'), $locale);
            $messages = json_decode($xpath->evaluate('string(//script[@id="docara-runtime-copy"])'), true, flags: JSON_THROW_ON_ERROR);
            self::assertSame($plain, $messages['code.plain'], $locale);
        }
    }

    #[Test]
    public function incomplete_locale_ui_copy_borrows_missing_strings_from_its_declared_fallback(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $this->filesystem->ensureDirectoryExists($this->tmpPath('content/en'));
        file_put_contents($this->tmpPath('content/en/index.md'), "# English fixture\n\nOwn file, partial strings.\n");
        file_put_contents($this->tmpPath('content/en/lang.json'), "{\"schema\": \"docara.lang.v1\", \"version\": 1, \"search\": {\"placeholder\": \"Find\"}}\n");
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['locales']['en'] = $this->localeDefinition('English', 'ltr', 'content/en', 'en', ['ru']);
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/en/index.html'));
        self::assertStringContainsString('<html lang="en"', $html);
        // The own file wins where it has the string; the fallback fills the rest.
        self::assertStringContainsString('placeholder="Find"', $html);
        self::assertStringContainsString('href="#docara-main">К содержанию', $html);
    }

    #[Test]
    public function declared_locale_without_its_own_ui_copy_fails_without_silent_fallback_and_preserves_output(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $this->filesystem->ensureDirectoryExists($this->tmpPath('content/en'));
        file_put_contents($this->tmpPath('content/en/index.md'), "# English fixture\n\nExact locale owner.\n");
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['locales']['en'] = $this->localeDefinition('English', 'ltr', 'content/en', 'en', ['ru']);
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));
        $this->filesystem->ensureDirectoryExists($this->tmpPath('build_local'));
        file_put_contents($this->tmpPath('build_local/sentinel.txt'), 'accepted');

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A declared locale without content/<locale>/lang.json unexpectedly used a fallback.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('MESSAGE_NOT_FOUND', $exception->errorCode);
            self::assertStringContainsString('locale [en]', $exception->getMessage());
            self::assertStringNotContainsString('fallbacks', $exception->getMessage());
        }

        self::assertSame('accepted', file_get_contents($this->tmpPath('build_local/sentinel.txt')));
    }

    #[Test]
    public function explicit_content_gap_keeps_the_opt_in_vertical_stack(): void
    {
        $this->copyPortableFixture($this->tmp);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['layout']['content']['gap'] = 2;
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $guide = (string) file_get_contents($this->tmpPath('build_local/guides/getting-started/index.html'));
        $landing = (string) file_get_contents($this->tmpPath('build_local/landing/index.html'));
        self::assertStringContainsString(
            'class="docara-prose min-w-0 flex flex-col gap-2"',
            $guide,
        );
        self::assertStringContainsString(
            'class="docara-content docara-prose container w-full m-inline-auto min-w-0 flex flex-col gap-2"',
            $landing,
        );
    }

    #[Test]
    public function it_builds_docs_landing_inheritance_components_and_explainable_plans(): void
    {
        $this->copyPortableFixture($this->tmp);
        $section = $this->jsonFile($this->tmpPath('content/guides/section.json'));
        $section['navigation'] = ['$reset' => true];
        file_put_contents(
            $this->tmpPath('content/guides/section.json'),
            json_encode($section, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        $guidePage = $this->jsonFile($this->tmpPath('content/guides/getting-started.page.json'));
        $guidePage['navigation'] = ['order' => 10];
        file_put_contents(
            $this->tmpPath('content/guides/getting-started.page.json'),
            json_encode($guidePage, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        file_put_contents(
            $this->tmpPath('content/guides/getting-started.md'),
            file_get_contents($this->tmpPath('content/guides/getting-started.md'))
            . "\n## Параметры\n\nОписание параметров.\n\n### Наследование\n\nОписание наследования.\n",
        );

        $result = $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        // 38 authored pages and 404.html.
        self::assertCount(39, $result);
        self::assertTrue($result->get('/404.html')['not_found'] ?? false);
        self::assertStringContainsString(
            '<meta name="generator" content="' . DeclarativePortablePagePublisher::generator() . '">',
            (string) file_get_contents($this->tmpPath('build_local/404.html')),
        );
        self::assertFileExists($this->tmpPath('build_local/index.html'));
        self::assertFileExists($this->tmpPath('build_local/guides/getting-started/index.html'));
        self::assertFileExists($this->tmpPath('build_local/guides/platform/configuration/layout/index.html'));
        self::assertFileExists($this->tmpPath('build_local/landing/index.html'));
        self::assertFileExists($this->tmpPath('build_local/_docara/component-catalog.json'));
        self::assertFileDoesNotExist($this->tmpPath('build_local.docara/component-catalog-pages.json'));
        self::assertFileExists($this->tmpPath('build_local/components/index.html'));
        self::assertFileExists($this->tmpPath('build_local/components/card/index.html'));
        self::assertFileExists($this->tmpPath('build_local/_docara/search-index.json'));
        self::assertFileExists($this->tmpPath('build_local/_docara/search.js'));

        $index = (string) file_get_contents($this->tmpPath('build_local/index.html'));
        $guide = (string) file_get_contents($this->tmpPath('build_local/guides/getting-started/index.html'));
        $fourthLevel = (string) file_get_contents($this->tmpPath('build_local/guides/platform/configuration/layout/index.html'));
        $landing = (string) file_get_contents($this->tmpPath('build_local/landing/index.html'));
        $shellCss = (string) file_get_contents(
            $this->tmpPath('build_local/_docara/declarative-shell.css'),
        );
        $shellRuntime = (string) file_get_contents(
            $this->tmpPath('build_local/_docara/declarative-shell.js'),
        );
        self::assertStringContainsString('template[data-docara-embed-template]', $shellRuntime);
        self::assertStringContainsString('iframe.src=iframe.dataset.src', $shellRuntime);
        // The Framework tree script folds :::tree branches; the shell keeps no copy.
        self::assertStringNotContainsString('data-docara-tree', $shellRuntime);
        self::assertStringNotContainsString('data-docara-tree', $shellCss);
        $smartSurface = implode('', array_map(
            static fn (string $path): string => (string) file_get_contents($path),
            [
                $this->tmpPath('build_local/_docara/smart/brand.css'),
                $this->tmpPath('build_local/_docara/smart/navigation.css'),
                $this->tmpPath('build_local/_docara/smart/navigation.js'),
                $this->tmpPath('build_local/_docara/smart/preferences.css'),
                $this->tmpPath('build_local/_docara/smart/preferences.js'),
            ],
        ));
        // A logo-mode brand keeps a wide logo's proportions: the box takes
        // the logo's width and the image is as high as the brand size.
        self::assertStringContainsString('.docara-brand--logo .docara-brand-mark{inline-size:auto}', $smartSurface);
        self::assertStringContainsString('.docara-brand--logo .docara-brand-logo{block-size:var(--docara-brand-mark-size);inline-size:auto;max-inline-size:none}', $smartSurface);
        self::assertStringContainsString("document.addEventListener('docara:preferences-ready',boot)", $smartSurface);
        self::assertStringContainsString("settings.dataset.docaraPreferencesRuntime='ready'", $smartSurface);
        // Both views are the Framework sf-settings: the page only keeps the
        // values and applies its changes; it draws and binds no controls.
        self::assertStringContainsString("settings.addEventListener('sf-settings-changed'", $smartSurface);
        self::assertStringContainsString("settings.addEventListener('sf-settings-reset'", $smartSurface);
        self::assertStringNotContainsString('selectOption', $smartSurface);
        self::assertStringNotContainsString('sf-segmented', $smartSurface);
        self::assertStringContainsString(
            '--sf-modal-surface-shadow:',
            $smartSurface,
        );
        self::assertStringContainsString(
            'var(--sf-0) var(--sf-a8) var(--sf-b4) var(--sf-a4) var(--sf-black--alfa-8)',
            $smartSurface,
        );
        self::assertStringContainsString(
            'var(--sf-0) var(--sf-a8) var(--sf-a8) calc(-1 * var(--sf-a4)) var(--sf-black--alfa-24)',
            $smartSurface,
        );
        self::assertStringContainsString(
            "document.dispatchEvent(new CustomEvent('docara:preferences-ready'))",
            $index,
        );

        self::assertStringContainsString(
            '<div class="sf-site-header-row container w-full m-inline-auto">',
            $index,
        );
        self::assertStringContainsString('docara-docs-layout container w-full m-inline-auto gap-0', $index);
        self::assertStringContainsString(
            '.docara-docs-layout{display:grid;grid-template-columns:minmax(var(--sf-f4),var(--sf-f8)) minmax(0,1fr)}',
            $shellCss,
        );
        self::assertStringContainsString(
            '.docara-docs-layout[data-outline="true"]{grid-template-columns:minmax(var(--sf-f4),var(--sf-f8)) minmax(0,1fr) var(--sf-f2)}',
            $shellCss,
        );
        self::assertStringContainsString(
            '.docara-docs-layout[data-sidebar="false"][data-outline="true"]{grid-template-columns:minmax(0,1fr) var(--sf-f2)}',
            $shellCss,
        );
        self::assertStringNotContainsString('minmax(12rem,15rem)', $shellCss);
        self::assertStringNotContainsString('docara-sidebar bg-surface-page border radius-surface', $index);
        self::assertStringNotContainsString('docara-content bg-surface-page border radius-surface', $index);
        self::assertStringNotContainsString('docara-outline-rail bg-surface-page border radius-surface', $guide);
        self::assertStringContainsString(
            '<div class="docara-sidebar-scroll sf-scrollbar" data-mode="thin flush square">',
            $guide,
            'The default overlay preset draws the thin square bar on the column line (sf-scrollbar data-mode, C210).',
        );
        self::assertStringContainsString(
            '<div class="docara-outline-scroll sf-scrollbar" data-mode="thin flush square">',
            $guide,
            'The outline must use the same Framework scrollbar preset as the navigation.',
        );
        if (str_contains($guide, '<sf-settings id="docara-reader-settings-dialog"')) {
            self::assertMatchesRegularExpression(
                '/<sf-settings id="docara-reader-settings-dialog"[^>]* size="1"[ >]/',
                $guide,
                'The reading settings menu is the ordinary size 1 on a site (C22); compactness is region density only.',
            );
        }
        self::assertStringContainsString('class="sf-scrollbar__viewport"', $guide);
        self::assertStringNotContainsString(
            'data-sf-scrollbar=',
            $guide,
        );
        self::assertStringContainsString('class="docara-landing"', $landing);
        self::assertStringContainsString(
            'class="docara-content docara-prose container w-full m-inline-auto min-w-0"',
            $landing,
        );
        self::assertStringContainsString('class="docara-prose min-w-0"', $guide);
        self::assertStringNotContainsString('docara-prose flex', $guide);
        self::assertStringNotContainsString('docara-prose container w-full m-inline-auto flex', $landing);
        self::assertStringNotContainsString(
            'docara-content docara-prose bg-surface-page border radius-3',
            $landing,
        );
        self::assertStringContainsString(
            '<a data-docara-block="cta" class="docara-cta-link sf-button',
            $landing,
        );
        self::assertStringContainsString('href="/guides/getting-started/"', $landing);
        self::assertStringContainsString(
            'data-docara-block="features" class="grid grid-col-1 lg:grid-col-3',
            $landing,
        );
        self::assertStringContainsString(
            '[data-docara-media="feature-icon"]{inline-size:var(--sf-e0);block-size:var(--sf-e0);object-fit:contain}',
            $shellCss,
        );
        self::assertStringNotContainsString(
            'bg-primary color-on-primary p-1/2 line-none',
            $landing,
        );
        self::assertStringContainsString(
            '<li class="bg-surface-page border border-outline-variant radius-surface p-3 flex min-w-0 max-w-none flex-col gap-1">',
            $landing,
        );
        self::assertStringNotContainsString('docara-feature-grid', $landing);
        self::assertStringContainsString(
            '.docara-landing .docara-content>[data-docara-section][data-docara-region-owner="main"]{box-sizing:border-box;width:100%;max-width:none;margin:0;padding:0}',
            $shellCss,
            'The declarative main-region wrapper must not inset full-width landing blocks.',
        );
        self::assertStringContainsString(
            '.docara-landing .docara-content>[data-docara-width="full"],.docara-landing .docara-content>[data-docara-section][data-docara-region-owner="main"]>[data-docara-width="full"]{box-sizing:border-box;width:calc(100vw - var(--docara-scrollbar-inline-size,0px));margin-inline:calc(50% - 50vw + var(--docara-scrollbar-inline-size,0px)/2)}',
            $shellCss,
            'Direct and Section-wrapped full-width landing surfaces must reach the window edges.',
        );
        self::assertStringContainsString(
            '.docara-docs-layout [data-docara-region="main"]>.docara-prose>[data-docara-width="full"],.docara-docs-layout [data-docara-region="main"]>.docara-prose>[data-docara-section][data-docara-region-owner="main"]>[data-docara-width="full"]{box-sizing:border-box;width:100%;margin-inline:0}',
            $shellCss,
            'Direct and Section-wrapped full-width surfaces in the documentation layout must keep the main column.',
        );
        // The main region is no size container: it would capture the
        // position:fixed popups of inline examples.
        self::assertStringNotContainsString('container-type', $shellCss);
        self::assertStringContainsString('.docara-surface>[data-docara-container]{box-sizing:border-box}', $shellCss);
        self::assertStringContainsString('.docara-surface>[data-docara-container]:not(.docara-landing *){max-inline-size:100%}', $shellCss);
        self::assertStringContainsString('.docara-prose img{max-inline-size:100%}', $shellCss);
        self::assertStringContainsString('.aspect-21x9{aspect-ratio:21/9}', $shellCss);
        self::assertStringContainsString(
            '.docara-prose>p>img:only-child,.docara-prose>p>a:only-child>img:only-child{display:block;block-size:auto}',
            $shellCss,
        );
        self::assertStringContainsString('.docara-prose figure>img,.docara-prose picture>img{display:block}', $shellCss);
        self::assertStringNotContainsString('.docara-prose img{max-inline-size:100%;block-size:auto}', $shellCss);
        self::assertStringContainsString('.docara-prose figure,.docara-prose picture{max-inline-size:100%}', $shellCss);
        self::assertStringNotContainsString('.docara-prose img{inline-size:100%', $shellCss);
        // The code scroll is the Framework's (sf-code-surface__scroll); the
        // shell sets only the block fill through the highlighter's variable.
        self::assertStringContainsString('.docara-code-block{--sf-highlight-background-color:var(--sf-surface-0)}', $shellCss);
        self::assertStringNotContainsString('.docara-code-header', $shellCss);
        self::assertStringNotContainsString('[data-docara-table-scroll]', $shellCss);
        self::assertStringContainsString(
            '.docara-sidebar-scroll>.sf-scrollbar__viewport>[data-docara-section]{padding-block:var(--sf-space-1);padding-inline-end:var(--sf-space-1);padding-inline-start:0}',
            $shellCss,
        );
        self::assertStringContainsString('.docara-example-preview__panel{display:none;min-inline-size:0;padding:var(--sf-space-2)}', $shellCss);
        self::assertStringContainsString('.docara-example-preview__panel>:last-child{margin-block-end:0}', $shellCss);
        self::assertStringContainsString('.docara-example-preview__panel--source{padding:0}', $shellCss);
        self::assertStringContainsString('.docara-example-preview__panel.is-active{display:block}', $shellCss);
        self::assertStringContainsString('.docara-example-preview iframe{display:block;inline-size:100%;border:0;overflow:hidden;background:var(--sf-surface-0)}', $shellCss);
        self::assertStringContainsString('.docara-example-preview iframe[data-docara-example-frame]{block-size:var(--sf-f2)}', $shellCss);
        self::assertStringNotContainsString('iframe[data-docara-example-frame]{block-size:12rem;transition:', $shellCss);
        self::assertStringContainsString('.docara-example-preview iframe:not([data-docara-example-frame]){block-size:var(--sf-g6)}', $shellCss);
        self::assertStringContainsString('[data-docara-example-panel] .docara-code-scroll{box-sizing:border-box;block-size:auto;margin:0', $shellCss);
        self::assertStringContainsString('[data-docara-example-panel] .docara-code-scroll code{background:transparent}', $shellCss);
        self::assertStringContainsString('[data-docara-example-panel]:not([data-docara-example-panel="example"]) [data-docara-code-block]{block-size:auto;margin:0;', $shellCss);
        self::assertStringContainsString('.docara-example-preview__action,.docara-example-preview__copy{margin:0;color:var(--sf-on-surface-variant)}', $shellCss);
        // The pinned Framework colours the success alert icon itself.
        self::assertStringNotContainsString('.sf-alert.sf-alert--success>sf-icon>.sf-icon', $shellCss);
        self::assertStringContainsString('.docara-example-preview__action .sf-icon,.docara-example-preview__copy .sf-icon{--sf-icon--color:var(--sf-on-surface-variant)}', $shellCss);
        self::assertStringContainsString('.docara-example-preview__action:hover,.docara-example-preview__action:focus-visible,.docara-example-preview__copy:hover,.docara-example-preview__copy:focus-visible{color:var(--sf-on-surface)}', $shellCss);
        self::assertStringContainsString('.docara-example-preview__action:hover .sf-icon,.docara-example-preview__action:focus-visible .sf-icon,.docara-example-preview__copy:hover .sf-icon,.docara-example-preview__copy:focus-visible .sf-icon{--sf-icon--color:var(--sf-on-surface)}', $shellCss);
        self::assertStringContainsString('.docara-example-preview .docara-example-preview__action:focus:not(:focus-visible),.docara-example-preview .docara-example-preview__copy:focus:not(:focus-visible){--sf-icon-button--box-shadow:none;outline:0;box-shadow:none}', $shellCss);
        self::assertStringContainsString('[data-docara-example-panel] .docara-code-scroll .hljs-ln-numbers{display:none}', $shellCss);
        self::assertStringContainsString(
            '.docara-outline-rail{position:relative;align-self:stretch;box-shadow:inset var(--sf-px) var(--sf-0) var(--sf-0) var(--sf-outline-variant)}',
            $shellCss,
        );
        self::assertStringContainsString(
            '.docara-outline-scroll{position:sticky;inset-block-start:var(--docara-header-block-size);block-size:calc(100vh - var(--docara-header-block-size));direction:ltr}',
            $shellCss,
        );
        self::assertStringContainsString(
            '.docara-sidebar{align-self:stretch;border-inline-end:',
            $shellCss,
        );
        self::assertStringContainsString(
            '.docara-sidebar-panel{position:sticky;inset-block-start:var(--docara-header-block-size);block-size:calc(100vh - var(--docara-header-block-size));display:flex;flex-direction:column}',
            $shellCss,
        );
        self::assertStringContainsString(
            '.docara-sidebar-scroll{flex:1 1 auto;min-block-size:0}',
            $shellCss,
        );
        self::assertStringNotContainsString('html[dir="ltr"] .docara-outline-rail>[data-docara-section]{direction:rtl}', $shellCss);
        self::assertMatchesRegularExpression(
            '#href="/_docara/docara-shell\.[a-f0-9]{64}\.css" data-docara-declarative-shell-style#',
            $landing,
        );
        self::assertMatchesRegularExpression(
            '#src="/_docara/declarative-shell\.js\?docara_v=[a-f0-9]{64}" data-docara-shell-controller#',
            $landing,
        );
        self::assertStringContainsString(
            '<code class="language-shell">php vendor/bin/docara init' . "\n"
                . 'php vendor/bin/docara build local',
            $landing,
        );
        self::assertStringNotContainsString('composer require simai/docara', $landing);
        self::assertStringNotContainsString(
            "\n            php vendor/bin/docara",
            $landing,
        );
        self::assertStringContainsString('aria-current="page"', $index);
        self::assertStringContainsString('aria-current="page"', $guide);
        self::assertStringContainsString('data-docara-breadcrumbs', $guide);
        self::assertStringContainsString('data-docara-breadcrumbs data-max-items="3"', $guide);
        self::assertStringContainsString('data-docara-breadcrumbs-ellipsis-label="Показать скрытые уровни навигационной цепочки"', $guide);
        self::assertStringContainsString('class="sf-breadcrumbs flex flex-nowrap items-cross-center min-w-0 overflow-x-auto overflow-y-hidden"', $guide);
        self::assertStringContainsString('sf-breadcrumbs-item--link', $guide);
        self::assertStringContainsString('sf-breadcrumbs-item--default', $guide);
        self::assertStringContainsString('aria-current="page"', $guide);
        self::assertStringContainsString('data-docara-outline', $guide);
        self::assertStringContainsString('data-docara-outline-mobile', $guide);
        self::assertStringContainsString('aria-label="Содержание"', $guide);
        self::assertStringNotContainsString('На этой странице', $guide);
        // The contents is the Framework sf-contents, printed in its static form.
        self::assertStringContainsString('<sf-contents data-docara-smart="docara.toc"', $guide);
        self::assertStringContainsString('<ol class="sf-contents-list" role="list" id="docara-contents-list">', $guide);
        self::assertStringContainsString('<a class="sf-contents-link" href="#параметры"', $guide);
        self::assertStringContainsString('href="#параметры"', $guide);
        self::assertStringContainsString('<h2 id="параметры">Параметры</h2>', $guide);
        self::assertStringContainsString('<h3 id="наследование">Наследование</h3>', $guide);
        // Previous and next are the Framework sf-pager cards.
        self::assertStringContainsString('data-docara-previous-next', $guide);
        self::assertStringContainsString('<sf-pager data-docara-previous-next appearance="cards"', $guide);
        self::assertStringContainsString('<a class="sf-pager-side sf-pager-side--prev" href="/guides/" rel="prev">', $guide);
        self::assertStringContainsString('<a class="sf-pager-side sf-pager-side--next" href="/guides/platform/" rel="next">', $guide);
        self::assertStringNotContainsString('docara-document-link', $guide);
        self::assertStringNotContainsString('.docara-document-link', $shellCss);
        self::assertStringContainsString('[data-docara-previous-next]>.sf-pager{margin-block-start:var(--sf-space-4)}', $shellCss);
        self::assertStringNotContainsString('data-docara-breadcrumbs', $landing);
        self::assertStringNotContainsString('data-docara-smart="docara.toc"', $landing);
        self::assertStringNotContainsString('data-docara-outline-mobile', $landing);
        self::assertStringNotContainsString('data-docara-previous-next', $landing);
        self::assertStringContainsString('<sf-alert', $index);
        self::assertStringContainsString('<sf-alert', $guide);
        // sf-button itself, not sf-button-icon in the header.
        self::assertMatchesRegularExpression('~<sf-button[\s>]~', $guide);
        self::assertDoesNotMatchRegularExpression('~<sf-button[\s>]~', $landing);
        self::assertStringNotContainsString('<script id="unsafe">', $index);
        self::assertStringNotContainsString('alert(1)', $index);
        foreach (['docara.smart.navigation.js', 'docara.smart.preferences.js'] as $asset) {
            self::assertStringContainsString('data-docara-smart-asset="' . $asset . '"', $guide);
        }
        // The Smart stylesheets ride in the page's shared first-frame
        // stylesheets instead of a link each.
        preg_match_all('#<link rel="stylesheet" href="(/_docara/docara-shell\.[a-f0-9]{64}\.css)" data-docara-declarative-shell-style>#', $guide, $guideShellLinks);
        $guideShellCss = implode('', array_map(
            fn (string $url): string => (string) file_get_contents($this->tmpPath('build_local' . $url)),
            $guideShellLinks[1],
        ));
        foreach (['brand', 'navigation', 'preferences'] as $smartStylesheet) {
            self::assertStringNotContainsString('data-docara-smart-asset="docara.smart.' . $smartStylesheet . '.css"', $guide);
            self::assertStringContainsString(
                '/* docara-shell-source: docara-smart/docara.smart.' . $smartStylesheet . '.css */' . "\n"
                . (string) file_get_contents(dirname(__DIR__) . '/resources/smart/assets/' . $smartStylesheet . '.css'),
                $guideShellCss,
            );
        }
        self::assertMatchesRegularExpression(
            '#src="/_docara/smart/navigation\.js\?docara_v=[a-f0-9]{64}"#',
            $guide,
        );
        self::assertStringContainsString("new CustomEvent('docara-navigation-toggle'", $smartSurface);
        // The contents marks the current section itself (sf-contents); Docara
        // ships no outline script or marker styles of its own.
        self::assertStringNotContainsString('.docara-outline-rail .docara-outline-item[data-docara-active]::before', $smartSurface);
        self::assertStringNotContainsString("window.addEventListener('scroll',schedule,{passive:true})", $smartSurface);

        foreach ([$index, $guide, $fourthLevel, $landing] as $html) {
            $surface = $html . $shellCss . $shellRuntime . $smartSurface;
            self::assertStringContainsString('theme-light', $html);
            self::assertStringContainsString('theme-dark', $html);
            self::assertStringContainsString('data-docara-documentation-version="current"', $html);
            self::assertStringContainsString('<meta name="docara:documentation-version" content="current">', $html);
            self::assertSame(1, substr_count($html, '<meta name="generator" content="' . DeclarativePortablePagePublisher::generator() . '">'));
            self::assertStringContainsString('href="#docara-main">К содержанию</a>', $html);
            self::assertStringContainsString('id="docara-main" tabindex="-1"', $html);
            self::assertStringContainsString('data-docara-reader-settings-trigger', $html);
            self::assertMatchesRegularExpression(
                '~class="[^"]*sf-icon-button--size-1[^"]*" data-docara-reader-settings-trigger~',
                $html,
            );
            self::assertDoesNotMatchRegularExpression(
                '~class="[^"]*sf-icon-button--size-2[^"]*" data-docara-reader-settings-trigger~',
                $html,
            );
            self::assertStringContainsString('aria-haspopup="dialog"', $html);
            // The gear opens the Framework window itself (no Docara script).
            self::assertStringContainsString('data-sf-modal-open="docara-reader-settings-dialog"', $html);
            self::assertStringContainsString('data-docara-reader-settings-dialog', $html);
            // The side panel is the Framework sf-settings panel look in the window.
            self::assertMatchesRegularExpression('~<sf-settings data-docara-smart="docara\.preferences" data-docara-view="side-panel" data-docara-reader-settings-panel look="panel" size="1" label="[^"]+" close-label="[^"]+" reset-label="[^"]+">~', $html);
            self::assertStringNotContainsString('sf-segmented class="docara-preferences-options"', $html);
            self::assertStringNotContainsString('data-docara-reader-settings-reset', $html);
            self::assertStringContainsString('position="right"', $html);
            self::assertStringContainsString('width="min(100vw, var(--sf-g6))"', $html);
            // The choices are the sf-settings items, each holding the author's value.
            self::assertStringContainsString('"id":"appearance.theme","type":"choice"', $html);
            self::assertStringContainsString('"value":"system","options":[{"id":"system"', $html);
            self::assertStringContainsString('{"id":"dark","text":', $html);
            self::assertStringNotContainsString('class="sf-theme-button ', $html);
            self::assertStringContainsString('"theme":false', $html);
            self::assertStringContainsString('docara.framework.storage.compatibility', $html);
            self::assertStringContainsString('docaraFrameworkStorage', $html);
            self::assertStringContainsString('data-docara-shell', $html);
            self::assertStringNotContainsString('revealFrameworkBody', $html);
            self::assertTrue(
                strpos($html, 'docara.framework.storage.compatibility') < strpos($html, 'data-docara-preferences-bootstrap'),
                'The volatile Framework storage guard must run before Docara reads the reader preference.',
            );
            self::assertStringContainsString('<sf-icon icon="settings" aria-hidden="true"></sf-icon>', $html);
            self::assertStringContainsString('data-docara-shell-controller', $html);
            self::assertStringContainsString('railRect.width<=0||railRect.height<=0', $surface);
            self::assertStringContainsString("addEventListener('resize',reveal", $surface);
            self::assertStringContainsString("customElements.whenDefined('sf-icon')", $surface);
            self::assertStringNotContainsString('navigator.clipboard.writeText(text)', $surface);
            self::assertStringContainsString("document.execCommand('copy')", $surface);
            self::assertStringContainsString('.docara-code-block{--sf-highlight-background-color:var(--sf-surface-0)}', $surface);
            self::assertStringNotContainsString('.docara-code-block>.sf--highlight-head button{min-inline-size:', $surface);
            self::assertStringNotContainsString('.docara-mobile-navigation-trigger{min-inline-size:', $surface);
            self::assertStringNotContainsString('.docara-outline-trigger{min-block-size:', $surface);
            self::assertStringNotContainsString('.sf-breadcrumbs-item--link{min-inline-size:', $surface);
            self::assertStringNotContainsString('.docara-prose{line-height:', $surface);
            self::assertStringNotContainsString('.docara-prose h1{font-size:', $surface);
            self::assertStringNotContainsString('.docara-prose h2{font-size:', $surface);
            self::assertStringNotContainsString('.docara-prose h3{font-size:', $surface);
            self::assertStringNotContainsString(
                'min-block-size:calc(var(--sf-text-height-1) + 2 * var(--sf-ui-1--space-y-tightness-default))',
                $surface,
            );
            // The Framework sf-header-site opens and closes the navigation panel.
            self::assertStringNotContainsString('function bindSheet(dialog)', $surface);
            self::assertStringNotContainsString('function trapDialogTab(dialog,event)', $surface);
            self::assertStringContainsString("customElements.whenDefined('sf-settings')", $surface);
            self::assertStringNotContainsString('[data-docara-reader-settings-trigger]:focus-visible', $surface);
            // The panel's own close (sf-settings in a window that draws none) closes it; Docara draws no second one.
            self::assertStringNotContainsString('data-docara-reader-settings-close', $html);
            self::assertStringNotContainsString('[data-docara-reader-settings-close]:focus-visible', $surface);
            self::assertStringContainsString('[data-docara-component-details-summary]:focus-visible', $surface);
            self::assertStringNotContainsString('sf-button>button:focus-visible', $surface);
            self::assertStringContainsString(
                '/_docara/vendor/simai-framework/runtime/87018fb0417e44798c45131c1a679827e6b441eb/distr/',
                $html,
            );
            self::assertStringNotContainsString('cdn.jsdelivr.net', $html);
            self::assertStringNotContainsString('simai/ui-smart@', $html);
            self::assertStringContainsString('window.sfSmartPath="/_docara/framework-runtime"', $html);
            self::assertStringContainsString(
                '/_docara/vendor/google/material-symbols/50f0603134ce7b70b2d71b686cc13e8b57ccb74c/MaterialSymbolsOutlined.woff2',
                $html,
            );
            self::assertStringContainsString(
                '/_docara/vendor/docara/icon-subset/50f0603134ce7b70b2d71b686cc13e8b57ccb74c/material-symbols-outlined.28f99b0d15466078103a.woff2',
                $html,
            );
            self::assertStringNotContainsString(
                'rel="preload" as="font" type="font/woff2" crossorigin href="/_docara/vendor/google/material-symbols',
                $html,
            );
            self::assertDoesNotMatchRegularExpression('~@(?:main|master|latest)(?:/|$)~i', $html);
            self::assertStringContainsString('class="docara-brand-logo"', $html);
            self::assertStringContainsString('data-docara-view="compact"', $html);
            self::assertStringContainsString('docara-brand--size-large', $html);
            self::assertStringContainsString('" alt="">', $html);
            self::assertStringNotContainsString('alt="Docara"', $html);
            self::assertStringContainsString('<link rel="icon" href="/_docara/brand/', $html);
        }
        self::assertStringContainsString('data-docara-code-copy', $landing);
        foreach ([$index, $guide, $fourthLevel] as $html) {
            // Search is the Framework sf-search window, opened by the
            // Framework sf-button in the header (printed for first paint).
            self::assertStringContainsString('<sf-button id="docara-search-trigger" data-docara-search-trigger', $html);
            self::assertMatchesRegularExpression(
                '~<button type="button" class="sf-button sf-button--size-1 sf-button--outline sf-button--on-surface[^"]*"[^>]*aria-haspopup="dialog"~',
                $html,
            );
            self::assertStringContainsString('<sf-search data-docara-search-dialog', $html);
            self::assertStringContainsString('for="docara-search-trigger"', $html);
            self::assertStringNotContainsString('data-docara-search-input', $html);
            self::assertStringNotContainsString('docara-search-help', $html);
            self::assertStringNotContainsString('data-docara-framework-smart-loader', $html);
            self::assertStringContainsString('data-docara-search-runtime', $html);
            self::assertStringContainsString('/_docara/search-index.json?docara_v=', $html);
            self::assertStringContainsString('/_docara/search.js?docara_v=', $html);
            self::assertStringNotContainsString('algolia', strtolower($html));
            self::assertStringNotContainsString('typesense', strtolower($html));
        }
        self::assertStringNotContainsString('data-docara-search-trigger', $landing);
        self::assertStringNotContainsString('data-docara-search-dialog', $landing);
        self::assertStringNotContainsString('data-docara-search-runtime', $landing);
        // The header is the Framework sf-header-site: its printed first paint,
        // then the slotted originals it holds until it draws.
        // Without header links the bar collapses where the sidebar hides (lg).
        self::assertStringContainsString('<sf-header-site class="docara-header" collapse="lg" fit sticky label="', $guide);
        self::assertStringContainsString('<header class="sf-site-header sf-site-header--collapse-lg sf-site-header--size-1 sf-site-header--sticky" data-sf-static>', $guide);
        self::assertStringContainsString('<div slot="sheet" data-sf-held class="docara-site-header-sheet flex flex-col gap-3" data-docara-sheet-content>', $guide);
        self::assertStringContainsString('<div slot="tools" data-sf-held class="docara-header-tools flex items-cross-center gap-1/3">', $guide);
        // The picture's copies name nothing: one search trigger, one settings hook.
        self::assertSame(1, substr_count($guide, 'id="docara-search-trigger"'));
        self::assertSame(1, substr_count($guide, 'data-docara-reader-settings-trigger'));
        self::assertStringContainsString('class="docara-sidebar" data-docara-region="sidebar" data-sf-observer="ignore"', $guide);
        self::assertStringContainsString('data-docara-sheet-lazy-content', $guide);
        self::assertStringContainsString('template data-docara-sheet-template', $guide);
        self::assertStringContainsString("header.addEventListener('sf-header-site-open',function(){", $shellRuntime);
        // The sticky sidebar and outline are sized from the measured header bar.
        self::assertStringContainsString("document.documentElement.style.setProperty('--docara-header-block-size',size+'px')", $shellRuntime);
        self::assertStringContainsString("var bar=host.querySelector(':scope>.sf-site-header');", $shellRuntime);
        // The sheet gets a copy of the sidebar's credit footer after its scrolling content.
        self::assertStringContainsString("document.querySelector('aside[data-docara-region=\"sidebar\"]>.docara-sidebar-panel>[data-docara-sidebar-credit]')", $shellRuntime);
        self::assertStringContainsString('sheet.appendChild(credit.cloneNode(true))', $shellRuntime);
        // The narrow-screen contents is the compact sf-contents, not a sheet.
        self::assertStringNotContainsString('id="docara-outline-dialog"', $guide);
        self::assertStringContainsString('<sf-button-icon class="sf-site-header-menu-button" icon="menu" appearance="ghost" scheme="on-surface" size="1"', $guide);
        self::assertStringContainsString('data-docara-transient-dialog', $guide);
        self::assertStringContainsString("document.addEventListener('docara:open-transient'", $shellRuntime);
        self::assertStringNotContainsString('id="docara-mobile-navigation"', $guide);
        self::assertStringContainsString('data-docara-navigation-depth="4"', $fourthLevel);
        self::assertStringContainsString('<sf-icon icon="keyboard_arrow_down" aria-hidden="true"></sf-icon>', $fourthLevel);
        self::assertStringContainsString('trailing-icon="keyboard_arrow_down"', $fourthLevel);
        self::assertStringContainsString("event.key==='Enter'||event.key===' '", $smartSurface);
        // Row height, level steps, borders and the current page fill come from
        // Framework's sf-menu--documentation-tree preset, not from Docara.
        self::assertStringContainsString('<ul class="sf-menu sf-menu--documentation-tree flex flex-col"', $guide);
        // Only the header's section links take another inline padding (the
        // menu panel rows' space-1/2, C30); the tree keeps the preset's.
        self::assertSame(1, substr_count($smartSurface, '--sf-menu-element--padding-inline-start'));
        self::assertStringContainsString('.docara-header .sf-site-header-nav .sf-menu--horizontal>.sf-menu-item>.sf-menu-element{--sf-menu-element--padding-inline-start:var(--sf-space-1\/2);', $smartSurface);
        self::assertStringNotContainsString('--sf-menu-element--border-top-width', $smartSurface);
        self::assertStringNotContainsString('--sf-menu-element--background-color', $smartSurface);
        // The header row is the Framework sf-menu (overflow more): its
        // items, decoration, focus ring and current mark are the Framework's.
        self::assertStringContainsString('.docara-header-navigation{min-inline-size:0}', $smartSurface);
        self::assertStringNotContainsString('.docara-header-navigation-link', $smartSurface);
        self::assertStringContainsString(
            '[data-docara-disclosure]:focus-visible'
            . '{outline:var(--sf-focus--width) var(--sf-focus--style) var(--sf-focus--color,Highlight)'
            . ';outline-offset:var(--sf-focus--offset)',
            $smartSurface,
        );
        self::assertStringContainsString('[data-docara-disclosure]{flex:0 0 auto;}', $smartSurface);
        self::assertStringNotContainsString('[data-docara-disclosure]{order:-1;', $smartSurface);
        self::assertStringNotContainsString('min-inline-size:var(--sf-d1)', $smartSurface);
        self::assertStringNotContainsString('margin-inline:calc(var(--sf-b0) * -1)', $smartSurface);
        self::assertStringNotContainsString('min-inline-size:44px', $smartSurface);
        self::assertStringNotContainsString('min-block-size:44px', $smartSurface);
        self::assertStringNotContainsString('margin-inline:-10px', $smartSurface);
        self::assertStringNotContainsString('--sf-menu-element--background-color:var(--sf-primary-container)', $smartSurface);
        self::assertStringContainsString('href="/guides/platform/configuration/layout/" aria-current="page"', $fourthLevel);
        self::assertGreaterThanOrEqual(3, substr_count($fourthLevel, ' expanded aria-expanded="true"'));
        self::assertStringContainsString('data-docara-breadcrumbs data-max-items="3"', $fourthLevel);
        self::assertStringNotContainsString('data-sf-breadcrumbs-generated="ellipsis"', $fourthLevel);
        self::assertSame(4, substr_count($fourthLevel, 'data-sf-breadcrumb-separator="true"'));
        self::assertStringContainsString('new MutationObserver(localizeBreadcrumbEllipsis)', $shellRuntime);
        self::assertStringContainsString('[data-sf-breadcrumbs-generated="ellipsis"][aria-label]', $shellRuntime);
        self::assertStringNotContainsString('docara-header-actions', $fourthLevel);
        self::assertStringNotContainsString('docara-mobile-navigation bg-surface-page', $fourthLevel);
        self::assertStringNotContainsString('class="docara-search-input ', $fourthLevel);
        self::assertStringNotContainsString('.docara-header-actions{', $shellCss);
        self::assertStringNotContainsString('.docara-reading-column,.docara-content{min-width:0}', $shellCss);
        self::assertStringNotContainsString('.sf-breadcrumbs{min-width:0;', $shellCss);
        // The pinned Framework hides collapsed breadcrumb items itself.
        self::assertStringNotContainsString('.sf-breadcrumbs-item[hidden]{display:none}', $shellCss);
        self::assertStringNotContainsString('.sf-breadcrumbs{overscroll-behavior-inline:contain}', $shellCss);

        // Theme, font size, page width and density, each a choice of the Framework sf-settings; blur and radius are no longer reader options.
        self::assertSame(4, substr_count($index, '"type":"choice"'));
        self::assertStringNotContainsString('data-docara-preference-option', $index);
        self::assertMatchesRegularExpression('/docara\\.preferences\\.[a-f0-9]{16}\\.v1/', $index);
        self::assertStringContainsString("matchMedia('(prefers-color-scheme: dark)')", $index);
        self::assertStringContainsString('localStorage.getItem', $index);
        self::assertStringContainsString('localStorage.setItem', $index);
        self::assertStringContainsString('localStorage.removeItem', $index);
        self::assertStringContainsString("frameworkMemory(){return document.documentElement.dataset.docaraFrameworkStorage==='memory'}", $index);
        self::assertStringContainsString('window.localStorage.setItem(key,JSON.stringify({schema:manifest.schema,values:values}))', $index);
        self::assertStringContainsString('volatile={}', $index);
        self::assertStringContainsString('persisted:persisted', $index);
        self::assertStringContainsString('syncExternal', $index);
        self::assertStringContainsString("message('reader.applied_not_saved')", $smartSurface);
        self::assertStringNotContainsString('Браузер не разрешил сохранить выбор', $shellRuntime);
        self::assertStringNotContainsString('sf-theme=', $index);
        // Only the side-panel settings are a modal; search is sf-search.
        self::assertSame(1, substr_count($index, '<sf-modal'));
        self::assertStringNotContainsString('<sf-dropdown', $index);

        $guideDocument = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $guideDocument->loadHTML($guide, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $guideXpath = new \DOMXPath($guideDocument);
        self::assertSame(
            1,
            $guideXpath->query('//nav[@data-docara-breadcrumbs]//*[@aria-current="page"]')?->length,
        );
        $desktopOutline = [];
        foreach ($guideXpath->query('//aside[contains(@class, "docara-outline-rail")]//a[contains(@class, "sf-contents-link")]') ?: [] as $link) {
            $desktopOutline[] = $link->attributes?->getNamedItem('href')?->nodeValue;
        }
        $mobileOutline = [];
        foreach ($guideXpath->query('//div[@data-docara-outline-mobile]//a[contains(@class, "sf-contents-link")]') ?: [] as $link) {
            $mobileOutline[] = $link->attributes?->getNamedItem('href')?->nodeValue;
        }
        self::assertNotSame([], $desktopOutline);
        self::assertSame($desktopOutline, $mobileOutline);
        self::assertSame(
            0,
            $guideXpath->query(
                '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-outline-rail ")]'
                . '/*[contains(concat(" ", normalize-space(@class), " "), " sf-scrollbar ")'
                . ' and contains(concat(" ", normalize-space(@class), " "), " p-2 ")]',
            )?->length,
            'Rail padding must not move the outline scrollbar away from its divider.',
        );
        self::assertSame(
            1,
            $guideXpath->query(
                '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-outline-rail ")]'
                . '/*[contains(concat(" ", normalize-space(@class), " "), " sf-scrollbar ")]'
                . '/*[contains(concat(" ", normalize-space(@class), " "), " sf-scrollbar__viewport ")]',
            )?->length,
            'Desktop outline must use the pinned Framework scrollbar component.',
        );

        $navigationDocument = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $navigationDocument->loadHTML($fourthLevel, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $navigationXpath = new \DOMXPath($navigationDocument);
        foreach (range(1, 4) as $depth) {
            self::assertGreaterThanOrEqual(
                1,
                $navigationXpath->query(
                    '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]'
                    . '//li[@data-docara-navigation-depth="' . $depth . '"]'
                    . '/div[contains(concat(" ", normalize-space(@class), " "), " sf-menu-element--level-'
                    . $depth . ' ")]',
                )?->length ?? 0,
                "Desktop navigation depth [$depth] must use the pinned Framework menu level class.",
            );
        }
        self::assertSame(
            1,
            $navigationXpath->query(
                '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]'
                . '//li[@data-docara-active-role="page"]//a[@aria-current="page"]',
            )?->length,
        );
        self::assertSame(
            1,
            $navigationXpath->query(
                '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]'
                . '//li[@data-docara-active-role="section"]',
            )?->length,
        );
        self::assertSame(
            2,
            $navigationXpath->query(
                '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]'
                . '//li[@data-docara-active-role="ancestor"]',
            )?->length,
        );
        self::assertSame(
            3,
            $navigationXpath->query(
                '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]'
                . '//*[@data-docara-disclosure][@data-docara-contains-current="true"]',
            )?->length,
        );
        self::assertGreaterThanOrEqual(
            1,
            $navigationXpath->query(
                '//nav[@data-docara-smart="docara.navigation"]'
                . '//div[contains(concat(" ", normalize-space(@class), " "), " sf-menu-element ")]'
                . '/*[self::a or self::span][following-sibling::*[1][self::button[@data-docara-disclosure]]]',
            )?->length ?? 0,
            'Framework disclosure must follow the menu text as its trailing control.',
        );
        self::assertSame(
            0,
            $navigationXpath->query(
                '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]'
                . '/*[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar-panel ")]'
                . '/*[contains(concat(" ", normalize-space(@class), " "), " sf-scrollbar ")'
                . ' and contains(concat(" ", normalize-space(@class), " "), " p-1 ")]',
            )?->length,
            'Rail padding must not move the navigation scrollbar away from its divider.',
        );
        self::assertSame(
            1,
            $navigationXpath->query(
                '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]'
                . '/*[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar-panel ")]'
                . '/*[contains(concat(" ", normalize-space(@class), " "), " sf-scrollbar ")]'
                . '/*[contains(concat(" ", normalize-space(@class), " "), " sf-scrollbar__viewport ")]',
            )?->length,
            'Desktop navigation must use the pinned Framework scrollbar component.',
        );

        $brandAssets = glob($this->tmpPath('build_local/_docara/brand/*')) ?: [];
        self::assertCount(2, $brandAssets, 'The shared logo and separate favicon must each be published once.');
        $publishedBrandHashes = array_map(
            static fn (string $path): string => (string) hash_file('sha256', $path),
            $brandAssets,
        );
        self::assertContains(hash_file('sha256', $this->tmpPath('assets/docara-mark.svg')), $publishedBrandHashes);
        self::assertContains(hash_file('sha256', $this->tmpPath('assets/favicon.ico')), $publishedBrandHashes);

        foreach ([
            'smart/alert/js/alert.js' => 'a2177dd9ba1559150b0085c5bf2cd9b1bc272703690b7ffaa92639d180aff07e',
            'smart/button/js/button.js' => '68d5759d3d191701cb955785d1e5ed95e3ff1dec95157a08537689403c8042ae',
            'smart/icon/js/icon.js' => '3a21cbb64334889f30ff529eb1596330ca09a7859ec3078bc98d3c0b8f755c6a',
        ] as $relativePath => $sha256) {
            $published = $this->tmpPath('build_local/_docara/framework-runtime/' . $relativePath);
            self::assertFileExists($published);
            self::assertSame($sha256, hash_file('sha256', $published));
        }

        $diagnosticPath = $this->tmpPath('build_local.docara/resolved-page-plans.json');
        $diagnosticJson = (string) file_get_contents($diagnosticPath);
        self::assertMatchesRegularExpression('/"navigation":\s*\{\}/', $diagnosticJson);
        self::assertDoesNotMatchRegularExpression('/"navigation":\s*\[\]/', $diagnosticJson);
        $diagnostics = $this->jsonFile($diagnosticPath);
        self::assertSame('docara.resolved_page_plans.v1', $diagnostics['schema']);
        $shellReceipt = $diagnostics['build']['framework']['shell'];
        self::assertSame('docara.framework_asset_plans.v2', $shellReceipt['schema']);
        self::assertSame('production_exact', $shellReceipt['mode']);
        self::assertCount(39, $shellReceipt['plans']);
        $performance = $this->jsonFile($this->tmpPath('build_local.docara/performance.json'));
        self::assertSame('docara.performance_receipt.v1', $performance['schema']);
        self::assertSame(39, $performance['site']['page_count']);
        self::assertSame(
            $performance['content_sha256'],
            $diagnostics['build']['public_projections']['performance_sha256'],
        );
        self::assertSame(
            hash('sha256', CanonicalJson::encode(array_diff_key($performance, ['content_sha256' => true]))),
            $performance['content_sha256'],
        );
        self::assertNotEmpty($performance['site']['largest_initial_local_resources']);
        $indexShellReceipt = $shellReceipt['plans']['index.html'];
        self::assertSame('production_exact', $indexShellReceipt['preload']['mode']);
        self::assertGreaterThan(1, count($indexShellReceipt['generated_assets']));
        $indexSegments = [];
        foreach ($indexShellReceipt['generated_assets'] as $generatedShell) {
            self::assertSame('/_docara/' . $generatedShell['filename'], $generatedShell['url']);
            self::assertCount(1, $generatedShell['inputs']);
            $indexSegments[] = $generatedShell['sha256'];
        }
        // The segments are published inside the page's shared stylesheets.
        $indexLinked = [];
        foreach ($shellReceipt['stylesheets']['pages']['index.html'] as $filename) {
            $stylesheet = $shellReceipt['stylesheets']['bundles'][$filename];
            self::assertSame('/_docara/' . $filename, $stylesheet['url']);
            self::assertSame(
                $stylesheet['sha256'],
                hash_file('sha256', $this->tmpPath('build_local/_docara/' . $filename)),
            );
            array_push($indexLinked, ...array_column($stylesheet['inputs'], 'sha256'));
        }
        self::assertEqualsCanonicalizing($indexSegments, $indexLinked);
        self::assertLessThan(count($indexSegments), count($shellReceipt['stylesheets']['pages']['index.html']));
        self::assertStringNotContainsString(
            'utility.full.css',
            (string) file_get_contents($this->tmpPath('build_local/index.html')),
        );
        self::assertCount(39, $diagnostics['pages']);
        $indexPlan = collect($diagnostics['pages'])->firstWhere('output', 'index.html');
        self::assertIsArray($indexPlan);
        self::assertSame('published', $indexPlan['declarative_pipeline']['status']);
        self::assertMatchesRegularExpression('/\A[a-f0-9]{64}\z/', $indexPlan['declarative_pipeline']['plan_hash']);
        $guidePlan = collect($diagnostics['pages'])->firstWhere('output', 'guides/getting-started/index.html');
        self::assertIsArray($guidePlan);
        self::assertSame(1, $guidePlan['resolved_page_plan']['contract_version']);
        self::assertSame('docs', $guidePlan['resolved_page_plan']['configuration']['preset']);
        self::assertSame(7, $guidePlan['resolved_page_plan']['configuration']['layout']['container']['max']);
        self::assertSame(
            ['ui.alert', 'ui.button'],
            array_column($guidePlan['component_runtime']['normalized_calls'], 'id'),
        );
        self::assertSame(
            ['docara.component_call.v1', 'docara.component_call.v1'],
            array_column($guidePlan['component_runtime']['normalized_calls'], 'schema'),
        );
        self::assertSame('published', $guidePlan['declarative_pipeline']['status']);
        self::assertTrue($guidePlan['resolved_page_plan']['configuration']['search']['enabled']);
        self::assertTrue($guidePlan['resolved_page_plan']['configuration']['search']['indexed']);
        self::assertSame(
            ['docara.json', 'simai-framework.lock.json', 'content/section.json', 'content/guides/section.json', 'content/guides/getting-started.page.json', 'content/guides/getting-started.md'],
            array_column($guidePlan['resolved_page_plan']['trace'], 'source'),
        );

        $searchIndex = $this->jsonFile($this->tmpPath('build_local/_docara/search-index.json'));
        self::assertSame('docara.search_index.v1', $searchIndex['schema']);
        self::assertSame('docara-prefix-v1', $searchIndex['algorithm']);
        self::assertCount(37, $searchIndex['documents']);
        self::assertNotContains('/landing/', array_column($searchIndex['documents'], 'url'));
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $searchIndex['content_sha256']);
        $searchText = implode(' ', array_column($searchIndex['documents'], 'text'));
        self::assertStringContainsString('Наследование работает', $searchText);
        self::assertStringContainsString('Параметры страницы дополняют настройки родительских разделов.', $searchText);
        self::assertStringNotContainsString('alert(1)', $searchText);
        self::assertSame(
            hash_file('sha256', dirname(__DIR__) . '/resources/portable/search.js'),
            hash_file('sha256', $this->tmpPath('build_local/_docara/search.js')),
        );
        $componentCatalog = $this->jsonFile($this->tmpPath('build_local/_docara/component-catalog.json'));
        self::assertSame('docara.effective_component_catalog.v1', $componentCatalog['schema']);
        self::assertSame('ui-87018fb0417e', $componentCatalog['framework_pair']);
        self::assertCount(48, $componentCatalog['entries']);
        self::assertEquals(
            [
                'catalog_is_canonical_framework_registry' => false,
                'all_framework_components_supported' => false,
                'production_ready' => false,
                'public_release_ready' => false,
            ],
            $componentCatalog['nonclaims'],
        );
        $searchRuntime = (string) file_get_contents($this->tmpPath('build_local/_docara/search.js'));
        // search.js is a host of the Framework sf-search port: Docara's own
        // ranking and snippets, the window and its keys are the Framework's.
        self::assertStringContainsString("port: 'simai.search-port'", $searchRuntime);
        self::assertStringContainsString("capabilities: ['recent', 'preview']", $searchRuntime);
        self::assertStringContainsString('element.connectPort(host)', $searchRuntime);
        self::assertStringContainsString("document.addEventListener('sf-host-port-request'", $searchRuntime);
        self::assertStringContainsString('function contextualSnippet(record, terms)', $searchRuntime);
        self::assertStringNotContainsString("document.createElement('mark')", $searchRuntime);
        self::assertStringNotContainsString("customElements.whenDefined('sf-modal')", $searchRuntime);
        self::assertStringNotContainsString('.docara-search-mark', $shellCss);
        self::assertStringNotContainsString("var searchTrigger=document.querySelector('[data-docara-search-trigger]');", $index);
        self::assertStringNotContainsString(
            "searchTrigger.addEventListener('click',function(){if(settingsDialog.open){settingsDialog.close()}})",
            $index,
            'Search/settings mutual exclusion must have one shared owner in openSearch().',
        );
    }

    #[Test]
    public function two_builds_are_byte_for_byte_deterministic(): void
    {
        $this->copyPortableFixture($this->tmp);
        $builder = $this->builder();

        $builder->build($this->tmp, $this->tmpPath('build_local'));
        $first = $this->treeHashes($this->tmpPath('build_local'));
        $builder->build($this->tmp, $this->tmpPath('build_local'));

        self::assertSame($first, $this->treeHashes($this->tmpPath('build_local')));
    }

    #[Test]
    public function legacy_section_descriptor_name_fails_before_existing_output_is_cleaned(): void
    {
        $this->copyPortableFixture($this->tmp);
        rename(
            $this->tmpPath('content/guides/section.json'),
            $this->tmpPath('content/guides/_section.json'),
        );
        mkdir($this->tmpPath('build_local'), 0777, true);
        file_put_contents($this->tmpPath('build_local/keep.txt'), 'previous build');

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('Legacy section descriptor name unexpectedly passed.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('SECTION_DESCRIPTOR_LEGACY_NAME', $exception->errorCode);
            self::assertStringContainsString(
                'Rename portable section descriptor [content/guides/_section.json] to [content/guides/section.json].',
                $exception->getMessage(),
            );
        }

        self::assertSame('previous build', file_get_contents($this->tmpPath('build_local/keep.txt')));
    }

    #[Test]
    public function reader_settings_keep_inherited_appearance_values_as_the_reset_target(): void
    {
        $this->copyPortableFixture($this->tmp);
        $sectionPath = $this->tmpPath('content/guides/section.json');
        $section = $this->jsonFile($sectionPath);
        $section['settings'] = ['theme' => 'dark', 'modal_blur' => 'small', 'ui_radius' => 'large', 'density' => 'compact'];
        file_put_contents(
            $sectionPath,
            json_encode($section, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/guides/getting-started/index.html'));
        self::assertStringContainsString('"values":{"appearance.theme":"dark","appearance.font_size":"normal","appearance.content_width":"normal","appearance.density":"compact"}', $html);
        // The author's compact density is printed on the root, so it holds before and without the preferences script.
        self::assertMatchesRegularExpression('~<html [^>]*class="theme-light" data-sf-density="compact"~', $html);
        self::assertStringContainsString("root.setAttribute('data-sf-density',mode)", $html);
        self::assertStringContainsString(',site={"modal_blur":"small","ui_radius":"large"}', $html);
        // The inherited theme is the side panel's declared value: its reset goes back to it.
        self::assertStringContainsString('"id":"appearance.theme","type":"choice","text":', $html);
        self::assertMatchesRegularExpression('~"id":"appearance\\.theme","type":"choice","text":"[^"]+","icon":"contrast","value":"dark"~', $html);
        // Modal blur and control radius remain author settings; readers no longer get controls for them.
        self::assertStringNotContainsString('docara-preference-appearance.modal_blur', $html);
        self::assertStringNotContainsString('docara-preference-appearance.ui_radius', $html);
        self::assertStringContainsString('function prune(){', $html);
        // Font size and wide format are restored before paint from the same document.
        self::assertStringContainsString("'docara.font_size':applyFontSize,'docara.content_width':applyContentWidth,'docara.density':applyDensity", $html);
        // The reading toolbar sits next to the breadcrumbs and its state is restored before paint.
        self::assertMatchesRegularExpression('~<button type="button" data-docara-outline-toggle data-docara-label-hide="[^"]+" data-docara-label-show="[^"]+" aria-controls="docara-outline"~', $html);
        self::assertMatchesRegularExpression('~<button type="button" data-docara-focus-toggle aria-pressed="false"~', $html);
        // Reading mode exits through a Framework icon button with the
        // Framework's own radius, no shell radius utility.
        self::assertMatchesRegularExpression('~<button type="button" data-docara-focus-exit [^>]*class="docara-focus-exit sf-icon-button [^"]*"~', $html);
        self::assertDoesNotMatchRegularExpression('~<button type="button" data-docara-focus-exit [^>]*class="[^"]*\\bradius-rounded\\b~', $html);
        self::assertStringContainsString('<aside id="docara-outline" class="docara-outline-rail"', $html);
        self::assertStringContainsString("var layoutKey=key.replace(/^docara\\.preferences\\./,'docara.reading.')", $html);
        self::assertStringContainsString('window.DocaraReadingLayout={key:layoutKey', $html);
        self::assertStringContainsString("root.style.setProperty('--sf-radius--ui',values[mode])", $html);
        self::assertStringContainsString("root.style.removeProperty('--sf-radius--ui')", $html);
        self::assertStringContainsString("medium:'var(--sf-radius-1\\\\/2)'", $html);
        self::assertStringContainsString("'sf-modal[data-docara-transient-dialog]'", $html);
        self::assertStringContainsString("modal.setAttribute('overlay-class',value)", $html);
        self::assertStringContainsString("document.addEventListener('DOMContentLoaded',function(){applySite();applyAll(initialSource)},{once:true})", $html);
        self::assertStringNotContainsString('revealFrameworkBody', $html);
    }

    #[Test]
    public function canonical_starter_build_with_default_locale_passes_static_verification(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        file_put_contents(
            $this->tmpPath('content/ru/index.md'),
            file_get_contents($this->tmpPath('content/ru/index.md')) . "\n## Docara main\n",
        );
        $this->builder()->build($this->tmp, $this->tmpPath('build_production'));

        self::assertFileExists($this->tmpPath('build_production/index.html'));
        self::assertStringContainsString(
            '<link rel="canonical" href="/ru/">',
            (string) file_get_contents($this->tmpPath('build_production/index.html')),
        );
        self::assertStringContainsString(
            'id="docara-main-1"',
            (string) file_get_contents($this->tmpPath('build_production/ru/index.html')),
        );
        self::assertStringContainsString(
            '<link rel="alternate" hreflang="x-default" href="/">',
            (string) file_get_contents($this->tmpPath('build_production/ru/index.html')),
        );

        $process = new Process([
            PHP_BINARY,
            'scripts/verify-static-build.php',
            $this->tmpPath('build_production'),
        ], dirname(__DIR__));
        $process->run();

        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput() . $process->getOutput());
        self::assertStringContainsString('"broken": []', $process->getOutput());
    }

    #[Test]
    public function page_can_hide_all_reading_surfaces_without_losing_stable_heading_anchors(): void
    {
        $this->copyPortableFixture($this->tmp);
        $page = $this->jsonFile($this->tmpPath('content/guides/getting-started.page.json'));
        $page['reading'] = [
            'breadcrumbs' => false,
            'toc' => false,
            'previous_next' => false,
        ];
        file_put_contents(
            $this->tmpPath('content/guides/getting-started.page.json'),
            json_encode($page, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        file_put_contents(
            $this->tmpPath('content/guides/getting-started.md'),
            "# Быстрый старт\n\n## Параметры\n\nТекст.\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/guides/getting-started/index.html'));

        self::assertStringNotContainsString('<nav data-docara-breadcrumbs', $html);
        self::assertStringNotContainsString('<nav data-docara-outline', $html);
        self::assertStringNotContainsString('data-docara-outline-mobile', $html);
        self::assertStringNotContainsString('<nav data-docara-previous-next', $html);
        self::assertStringContainsString('<h1 id="быстрый-старт">Быстрый старт</h1>', $html);
        self::assertStringContainsString('<h2 id="параметры">Параметры</h2>', $html);
    }

    #[Test]
    public function mobile_outline_is_adaptive_and_can_be_forced_or_disabled(): void
    {
        $this->copyPortableFixture($this->tmp);
        $pagePath = $this->tmpPath('content/guides/getting-started.page.json');
        $markdownPath = $this->tmpPath('content/guides/getting-started.md');
        file_put_contents(
            $markdownPath,
            "# Быстрый старт\n\n## Первый\n\nТекст.\n\n## Второй\n\nТекст.\n\n## Третий\n\nТекст.\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_auto'));
        $auto = (string) file_get_contents($this->tmpPath('build_auto/guides/getting-started/index.html'));
        self::assertStringContainsString('data-docara-region="outline"', $auto);
        self::assertStringNotContainsString('data-docara-outline-mobile', $auto);

        $page = $this->jsonFile($pagePath);
        $page['reading'] = ['mobile_toc' => 'always'];
        file_put_contents(
            $pagePath,
            json_encode($page, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        $this->builder()->build($this->tmp, $this->tmpPath('build_always'));
        $always = (string) file_get_contents($this->tmpPath('build_always/guides/getting-started/index.html'));
        self::assertStringContainsString('data-docara-outline-mobile', $always);
        // On a phone the contents button stands under the page title.
        self::assertMatchesRegularExpression('~<article[^>]*>\s*<h1[^>]*>.*?</h1>\s*<div data-docara-outline-mobile~s', $always);
        // The Framework sf-contents twice: the column, and its compact copy
        // (a button that opens the list) for the narrow screen.
        self::assertStringContainsString('layout="column" sticky="false"', $always);
        self::assertStringContainsString('layout="sheet" data-compact="true"', $always);
        self::assertStringContainsString('<span class="sf-contents-label" aria-hidden="true">Содержание</span>', $always);
        self::assertSame(1, substr_count($always, 'id="docara-contents-compact-list"'));

        $page['reading'] = ['mobile_toc' => 'never'];
        file_put_contents(
            $pagePath,
            json_encode($page, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        file_put_contents(
            $markdownPath,
            "# Быстрый старт\n\n## Первый\n\n### Вложенный\n\n## Второй\n\n## Третий\n\n## Четвёртый\n",
        );
        $this->builder()->build($this->tmp, $this->tmpPath('build_never'));
        $never = (string) file_get_contents($this->tmpPath('build_never/guides/getting-started/index.html'));
        self::assertStringContainsString('data-docara-region="outline"', $never);
        self::assertStringNotContainsString('data-docara-outline-mobile', $never);
    }

    #[Test]
    public function the_sidebar_ends_with_a_made_with_docara_line_in_the_page_language_unless_the_site_turns_it_off(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $this->filesystem->copyDirectory($this->tmpPath('content/ru'), $this->tmpPath('content/en'));
        $this->installTestContentLanguage('en', $this->tmpPath('content/en/lang.json'));
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['locales']['en'] = $this->localeDefinition('English', 'ltr', 'content/en', 'en', []);
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $logo = trim((string) file_get_contents(dirname(__DIR__) . '/resources/publisher/credit-logo.svg'));
        // The words stay text; the Docara logo is an inline SVG in their
        // place, and the link names the whole sentence for assistive tech.
        $credit = static fn (string $words, string $name): string => '<p class="docara-sidebar-credit text-1/2 color-on-surface-variant" data-docara-sidebar-credit>'
            . '<a class="docara-sidebar-credit-link decoration-none" href="https://docara.io/" rel="noopener" aria-label="' . $name . '" title="' . $name . '">'
            . '<span class="docara-sidebar-credit-text docara-sidebar-credit-text--before">' . $words . '</span>' . $logo . '</a></p>';
        // The square mark with its ring comes first, then the letters.
        self::assertStringStartsWith('<svg class="docara-sidebar-credit-logo" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2303 600" width="54" height="14" fill="currentColor" aria-hidden="true" focusable="false"><rect class="docara-sidebar-credit-mark" width="600" height="600" rx="60"/><path class="docara-sidebar-credit-ring" fill-rule="evenodd" d="', $logo);
        self::assertSame(1, substr_count($logo, 'docara-sidebar-credit-mark'));
        self::assertSame(1, substr_count($logo, 'docara-sidebar-credit-ring'));
        self::assertStringEndsWith('Z"/></svg>', $logo);
        self::assertStringNotContainsString('#', $logo);
        foreach ([
            'ru/guides/getting-started/index.html' => ['Сделано на', 'Сделано на Docara'],
            'en/guides/getting-started/index.html' => ['Made with', 'Made with Docara'],
        ] as $output => [$words, $name]) {
            $html = (string) file_get_contents($this->tmpPath('build_local/' . $output));
            // The line is the sidebar panel's footer: a sibling after the
            // scrolling navigation, outside it, so the menu scrolls above it.
            // The shell copies it to the foot of the mobile navigation sheet.
            self::assertSame(1, substr_count($html, 'data-docara-sidebar-credit'), $output);
            self::assertStringContainsString($credit($words, $name), $html, $output);
            self::assertMatchesRegularExpression(
                '~<div class="docara-sidebar-panel">\s*<div class="docara-sidebar-scroll sf-scrollbar"[^>]*>\s*<div class="sf-scrollbar__viewport" tabindex="0"[^>]*>.*data-docara-smart="docara.navigation".*</div>\s*</div>\s*<p class="docara-sidebar-credit[^>]*>.*</p>\s*</div>\s*</aside>~s',
                $html,
                $output,
            );
            self::assertStringNotContainsString('target="_blank"', substr($html, (int) strpos($html, 'data-docara-sidebar-credit'), 400));
            self::assertSame(1, substr_count($html, 'docara-sidebar-credit-logo'), $output);
        }
        // One logo for both themes, as in the owner's gray logo file: a gray
        // square with a light ring, and letters in the colour of the line's
        // text, so they read on a light and a dark sidebar.
        $shellCss = (string) file_get_contents(dirname(__DIR__) . '/resources/portable/declarative-shell.css');
        self::assertStringContainsString('.docara-sidebar-credit-link{--docara-credit-logo-size:var(--sf-text-height-1\/2);--docara-credit-wordmark:var(--sf-on-surface-variant);--docara-credit-mark:var(--sf-on-surface-variant);--docara-credit-ring:var(--sf-surface-0);color:var(--sf-on-surface-variant);text-decoration:none}', $shellCss);
        self::assertStringContainsString('.docara-sidebar-credit-mark{fill:var(--docara-credit-mark)}.docara-sidebar-credit-ring{fill:var(--docara-credit-ring)}', $shellCss);
        // Hover and keyboard focus show the logo in colour: theme text and the Docara red.
        self::assertStringContainsString('.docara-sidebar-credit-link:hover,.docara-sidebar-credit-link:focus-visible{color:var(--sf-on-surface);--docara-credit-wordmark:var(--sf-on-surface);--docara-credit-mark:var(--sf-red-50)}', $shellCss);
        self::assertStringContainsString('.docara-sidebar-credit-link:focus-visible{outline:', $shellCss);
        // A language without its own credit line falls back to English.
        self::assertSame('Made with {docara}', UiCopy::buildText('tr', 'branding.credit'));
        // A landing page has no sidebar and so no credit line.
        $landing = (string) file_get_contents($this->tmpPath('build_local/ru/landing/index.html'));
        self::assertStringNotContainsString('data-docara-region="sidebar"', $landing);
        self::assertStringNotContainsString('data-docara-sidebar-credit', $landing);

        $site['branding']['credit'] = false;
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        foreach (['ru/guides/getting-started/index.html', 'en/guides/getting-started/index.html'] as $output) {
            $html = (string) file_get_contents($this->tmpPath('build_local/' . $output));
            self::assertStringContainsString('data-docara-region="sidebar"', $html, $output);
            self::assertStringNotContainsString('data-docara-sidebar-credit', $html, $output);
            self::assertStringNotContainsString('docara.io', $html, $output);
            // No empty footer is left behind: the panel ends with the menu.
            self::assertStringNotContainsString('docara-sidebar-credit', $html, $output);
            self::assertMatchesRegularExpression('~<div class="docara-sidebar-panel">\s*<div class="docara-sidebar-scroll sf-scrollbar"[^>]*>\s*<div class="sf-scrollbar__viewport" tabindex="0"[^>]*>.*?</div>\s*</div>\s*</div>\s*</aside>~s', $html, $output);
        }
    }

    #[Test]
    public function a_section_or_page_cannot_set_the_site_wide_credit_switch(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $sectionPath = $this->tmpPath('content/ru/section.json');
        $section = $this->jsonFile($sectionPath);
        $section['branding'] = ['credit' => false];
        file_put_contents($sectionPath, json_encode($section, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT) . "\n");

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A section-level branding.credit must be rejected.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('BRANDING_CREDIT_SITE_ONLY', $exception->errorCode);
            self::assertSame('content/ru/section.json', $exception->sourcePath());
            self::assertSame('/branding/credit', $exception->sourcePointer());
        }
    }

    #[Test]
    public function disabled_optional_regions_emit_no_empty_shell_or_mobile_navigation(): void
    {
        $this->copyPortableFixture($this->tmp);
        $pagePath = $this->tmpPath('content/guides/getting-started.page.json');
        $page = $this->jsonFile($pagePath);
        $page['layout'] = [
            'regions' => [
                'sidebar' => ['enabled' => false],
                'outline' => ['enabled' => false],
            ],
        ];
        file_put_contents(
            $pagePath,
            json_encode($page, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/guides/getting-started/index.html'));

        self::assertStringContainsString(
            '<div class="docara-docs-layout container w-full m-inline-auto gap-0" data-sidebar="false" data-outline="false" data-mobile-toc="unavailable">',
            $html,
        );
        self::assertStringNotContainsString('data-docara-region="sidebar"', $html);
        self::assertStringNotContainsString('data-docara-sheet-content', $html);
        self::assertStringContainsString('<sf-header-site class="docara-header" collapse="none" sticky', $html);
        self::assertStringNotContainsString('data-docara-outline-mobile', $html);
        self::assertStringContainsString('data-docara-region="main"', $html);
    }

    #[Test]
    public function a_page_with_one_heading_gets_no_contents_column(): void
    {
        $this->copyPortableFixture($this->tmp);
        file_put_contents(
            $this->tmpPath('content/guides/getting-started.md'),
            "---\ntitle: Getting started\n---\n\n# Getting started\n\nIntro.\n\n## Only section\n\nBody.\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/guides/getting-started/index.html'));

        // sf-contents draws nothing below two entries, so the page has no
        // contents column, no mobile contents and no outline toggle.
        self::assertStringContainsString('data-outline="false" data-mobile-toc="unavailable"', $html);
        self::assertStringNotContainsString('data-docara-outline-mobile', $html);
        self::assertStringNotContainsString('data-docara-outline-toggle', $html);
    }

    #[Test]
    public function legacy_example_descriptors_do_not_publish_public_pages_or_receipts(): void
    {
        $this->copyPortableFixture($this->tmp);
        $this->installDeclarativeExampleFixture($this->tmp);

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        self::assertFileDoesNotExist($this->tmpPath('build_local/examples/index.html'));
        self::assertFileDoesNotExist($this->tmpPath('build_local/examples/smart-button/index.html'));
        self::assertFileExists($this->tmpPath('build_local/example-results/button/index.html'));
        self::assertFileDoesNotExist($this->tmpPath('build_local/_docara/declarative-examples.json'));
        self::assertFileDoesNotExist($this->tmpPath('build_local.docara/declarative-example-pages.json'));

        $result = (string) file_get_contents($this->tmpPath('build_local/example-results/button/index.html'));
        self::assertStringContainsString('<sf-button', $result);
    }

    #[Test]
    public function navigation_order_is_inherited_from_sections_overridden_by_pages_and_tied_by_url(): void
    {
        $this->copyPortableFixture($this->tmp);
        file_put_contents($this->tmpPath('content/guides/advanced.md'), "# Advanced\n");
        file_put_contents($this->tmpPath('content/guides/basics.md'), "# Basics\n");
        file_put_contents($this->tmpPath('content/reference.md'), "# Reference\n");
        file_put_contents(
            $this->tmpPath('content/reference.page.json'),
            json_encode([
                'schema' => 'docara.page.v1',
                'navigation' => ['order' => 15],
            ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $guidePage = $this->jsonFile($this->tmpPath('content/guides/getting-started.page.json'));
        $guidePage['navigation'] = ['order' => 5];
        file_put_contents(
            $this->tmpPath('content/guides/getting-started.page.json'),
            json_encode($guidePage, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));
        $expected = [
            '/',
            '/reference/',
            '/guides/',
            '/guides/getting-started/',
            '/guides/advanced/',
            '/guides/basics/',
            '/guides/platform/',
            '/guides/platform/configuration/',
            '/guides/platform/configuration/layout/',
            '/components/',
        ];
        $componentRoutes = [
            '/components/alert/',
            '/components/backlinks/',
            '/components/badge/',
            '/components/button/',
            '/components/card/',
            '/components/code/',
            '/components/code-from-file/',
            '/components/details/',
            '/components/diagram/',
            '/components/download/',
            '/components/embed/',
            '/components/example/',
            '/components/figure/',
            '/components/footnotes-and-sources/',
            '/components/headings-and-text/',
            '/components/grid/',
            '/components/hero/',
            '/components/html/',
            '/components/icon/',
            '/components/kbd/',
            '/components/links-and-images/',
            '/components/lists-and-quotes/',
            '/components/logos/',
            '/components/math/',
            '/components/media/',
            '/components/steps/',
            '/components/table/',
            '/components/tabs/',
            '/components/tree/',
        ];
        sort($componentRoutes, SORT_STRING);
        $expected = [...$expected, ...$componentRoutes, '/project-demos/'];

        self::assertSame($expected, $this->desktopNavigationLinks($html));

        $diagnostics = $this->jsonFile($this->tmpPath('build_local.docara/resolved-page-plans.json'));
        $orders = [];
        foreach ($diagnostics['pages'] as $record) {
            $orders[$record['url']] = $record['resolved_page_plan']['configuration']['navigation']['order'] ?? null;
        }
        self::assertSame(5, $orders['/guides/getting-started/']);
        self::assertSame(20, $orders['/guides/advanced/']);
        self::assertSame(20, $orders['/guides/basics/']);
    }

    #[Test]
    public function pages_without_navigation_order_follow_every_explicit_order(): void
    {
        $this->copyPortableFixture($this->tmp);
        foreach ([
            'first' => 0,
            'middle' => 1000,
            'later' => 1500,
            'z-explicit-max' => 2147483647,
            'a-unspecified' => null,
        ] as $slug => $order) {
            file_put_contents($this->tmpPath("content/{$slug}.md"), "# {$slug}\n");
            if ($order !== null) {
                file_put_contents(
                    $this->tmpPath("content/{$slug}.page.json"),
                    json_encode([
                        'schema' => 'docara.page.v1',
                        'navigation' => ['order' => $order],
                    ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
                );
            }
        }

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));
        self::assertSame([
            '/first/',
            '/',
            '/guides/',
            '/components/',
            '/middle/',
            '/later/',
            '/z-explicit-max/',
            '/a-unspecified/',
            '/project-demos/',
        ], $this->desktopNavigationLinks($html, topLevelOnly: true));

        $first = (string) file_get_contents($this->tmpPath('build_local/first/index.html'));
        self::assertStringContainsString('data-docara-breadcrumbs', $first);
        self::assertStringContainsString('href="/"><span class="sf-breadcrumbs-item-container', $first);
    }

    #[Test]
    public function clean_cli_install_and_build_work_without_legacy_scaffold(): void
    {
        $site = $this->tmpPath('empty-site');
        $this->filesystem->ensureDirectoryExists($site);
        $binary = dirname(__DIR__) . '/docara';
        $environment = ['TZ' => 'UTC', 'PATH' => dirname(PHP_BINARY) . ':/usr/bin:/bin:/usr/sbin:/sbin'];
        $node = getenv('DOCARA_NODE_BINARY') ?: (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The clean installation scenario requires the supported Node.js build dependency.');
        $environment['DOCARA_NODE_BINARY'] = $node;

        $init = new Process([PHP_BINARY, $binary, 'init', '--template=showcase', '--lang=ru', '--no-interaction'], $site, $environment);
        $init->run();
        self::assertSame(0, $init->getExitCode(), $init->getErrorOutput() . $init->getOutput());
        self::assertFileExists($site . '/docara.json');
        self::assertFileDoesNotExist($site . '/config.php');
        self::assertDirectoryDoesNotExist($site . '/source');

        $build = new Process([PHP_BINARY, $binary, 'build', 'local', '--no-interaction'], $site, $environment);
        $build->run();
        self::assertSame(0, $build->getExitCode(), $build->getErrorOutput() . $build->getOutput());
        self::assertFileExists($site . '/build_local/index.html');
        self::assertFileExists($site . '/build_local/guides/getting-started/index.html');
        self::assertFileExists($site . '/build_local/guides/platform/configuration/layout/index.html');
        self::assertFileExists($site . '/build_local/landing/index.html');
        self::assertFileExists($site . '/build_local/_docara/component-catalog.json');
        self::assertFileExists($site . '/build_local.docara/resolved-page-plans.json');
        self::assertFileExists($site . '/build_local/_docara/framework-runtime/smart/alert/js/alert.js');
        self::assertCount(2, glob($site . '/build_local/_docara/brand/*') ?: []);
    }

    #[Test]
    public function russian_json_component_payload_is_not_split_as_a_unicode_newline(): void
    {
        $markdown = <<<'MD'
# Проверка

Русский текст содержит байты, которые не являются переводом строки.

:::ui.alert
{"type":"info","title":"Наследование работает","supporting-text":"Параметры страницы сохраняются целиком."}
:::
MD;

        $document = (new MarkdownCompiler)->compile($markdown, 'content/unicode.md');
        $nodes = array_values(array_filter(
            $document->allNodes(),
            static fn ($node): bool => $node instanceof SmartComponentNode,
        ));

        self::assertCount(1, $nodes);
        self::assertSame('Наследование работает', $nodes[0]->props['title']);
        self::assertSame('Параметры страницы сохраняются целиком.', $nodes[0]->props['supporting-text']);
    }

    #[Test]
    public function base_url_scopes_routes_and_revisioned_local_framework_assets(): void
    {
        $this->copyPortableFixture($this->tmp);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['base_url'] = '/project~/docs/';
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $result = $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        self::assertTrue($result->has('/project~/docs/'));
        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));
        self::assertStringContainsString('href="/project~/docs/"', $html);
        self::assertStringContainsString(
            'window.sfSmartPath="/project~/docs/_docara/framework-runtime"',
            $html,
        );
        self::assertStringContainsString('href="/project~/docs/_docara/brand/', $html);
        self::assertMatchesRegularExpression(
            '#data-docara-search-index="/project~/docs/_docara/search-index\.json\?docara_v=[a-f0-9]{64}"#',
            $html,
        );
        self::assertMatchesRegularExpression(
            '#src="/project~/docs/_docara/search\.js\?docara_v=[a-f0-9]{64}"#',
            $html,
        );
        $searchIndex = $this->jsonFile($this->tmpPath('build_local/_docara/search-index.json'));
        foreach ($searchIndex['documents'] as $document) {
            self::assertStringStartsWith('/project~/docs/', $document['url']);
        }
        $diagnostics = (string) file_get_contents(
            $this->tmpPath('build_local.docara/resolved-page-plans.json'),
        );
        self::assertMatchesRegularExpression(
            '#/project~/docs/_docara/framework-runtime/smart/alert/js/alert\.min\.js\?sf_v=ui-87018fb0417e-[a-f0-9]{16}#',
            $diagnostics,
        );
        self::assertFileExists($this->tmpPath('build_local/_docara/framework-runtime/smart/alert/js/alert.js'));
    }

    #[Test]
    public function a_redirect_stub_speaks_the_language_of_the_page_it_leads_to(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $redirects = $this->jsonFile($this->tmpPath('redirects.json'));
        $redirects['redirects'][] = ['from' => 'old-start', 'to' => 'ru'];
        foreach (['en' => 'ltr', 'ar' => 'rtl'] as $locale => $direction) {
            $dir = 'content/' . $locale;
            $this->filesystem->ensureDirectoryExists($this->tmpPath($dir));
            $site['locales'][$locale] = $this->localeDefinition($locale, $direction, $dir, $locale, []);
            $this->installTestContentLanguage($locale, $this->tmpPath("$dir/lang.json"));
            if ($locale === 'ar') {
                $lang = $this->jsonFile($this->tmpPath("$dir/lang.json"));
                $lang['redirect'] = ['title' => 'انتقلت الصفحة', 'message' => 'تغير عنوان الصفحة.', 'link' => 'افتح الصفحة'];
                file_put_contents($this->tmpPath("$dir/lang.json"), CanonicalJson::encodePretty($lang));
            }
            file_put_contents($this->tmpPath("$dir/index.md"), "# Home\n");
            file_put_contents($this->tmpPath("$dir/guide.md"), "# Guide\n");
            $redirects['redirects'][] = ['from' => "$locale/guide-old", 'to' => "$locale/guide"];
        }
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));
        file_put_contents($this->tmpPath('redirects.json'), CanonicalJson::encodePretty($redirects));
        $build = $this->tmpPath('build_local');
        $this->builder()->build($this->tmp, $build);

        $receipt = $this->jsonFile($build . '.docara/redirects.json');
        foreach ($receipt['redirects'] as $record) {
            $locale = explode('/', $record['to'])[0];
            self::assertSame($locale, $record['locale']);
            self::assertSame($locale === 'ar' ? 'rtl' : 'ltr', $record['direction']);
            $lang = $this->jsonFile($this->tmpPath("content/$locale/lang.json"));
            foreach ($lang['redirect'] as $key => $text) {
                self::assertSame($text, $record['copy']['redirect.' . $key]);
            }
        }
        $verify = new Process([PHP_BINARY, 'scripts/verify-static-build.php', $build], dirname(__DIR__));
        $verify->run();
        self::assertSame(0, $verify->getExitCode(), $verify->getOutput() . $verify->getErrorOutput());

        $stub = $build . '/ar/guide-old/index.html';
        $original = (string) file_get_contents($stub);
        self::assertStringContainsString('<meta name="generator" content="' . DeclarativePortablePagePublisher::generator() . '">', $original);
        foreach (['انتقلت الصفحة' => 'Page moved', 'dir="rtl"' => 'dir="ltr"', 'lang="ar"' => 'lang="en"'] as $before => $after) {
            self::assertStringContainsString($before, $original);
            file_put_contents($stub, str_replace($before, $after, $original));
            $verify->run();
            self::assertSame(1, $verify->getExitCode(), $verify->getOutput());
            self::assertStringContainsString('@redirect-contract', $verify->getOutput());
        }

        // Older releases rendered even foreign-language targets in the build locale.
        $lang = $this->jsonFile($this->tmpPath('content/ru/lang.json'));
        $receipt['schema'] = 'docara.redirect_receipt.v1';
        $receipt['version'] = 1;
        $receipt['direction'] = 'ltr';
        $receipt['copy'] = [
            'redirect.title' => $lang['redirect']['title'],
            'redirect.message' => $lang['redirect']['message'],
            'redirect.link' => $lang['redirect']['link'],
        ];
        foreach ($receipt['redirects'] as &$record) {
            unset($record['locale'], $record['direction'], $record['copy']);
            file_put_contents($build . '/' . $record['output'], PortableRedirectPublisher::renderPage(
                $record, 'ru', $receipt['documentation_version'], $receipt['copy'], 'ltr',
            ));
        }
        unset($record);
        $receipt['content_sha256'] = hash('sha256', CanonicalJson::encode($receipt['redirects']));
        file_put_contents($build . '.docara/redirects.json', CanonicalJson::encodePretty($receipt));
        $verify->run();
        self::assertSame(0, $verify->getExitCode(), $verify->getOutput());
        file_put_contents($stub, $original);
        $verify->run();
        self::assertSame(1, $verify->getExitCode());
        self::assertStringContainsString('@redirect-contract', $verify->getOutput());
    }

    #[Test]
    public function redirects_are_deterministic_scoped_to_the_build_and_bound_to_exact_generated_pages(): void
    {
        $this->copyPortableFixture($this->tmp);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['base_url'] = '/project~/docs/';
        $site['documentation_version'] = '2.4.0';
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        file_put_contents(
            $this->tmpPath('content/landing.md'),
            str_replace(
                '/guides/getting-started/',
                '/project~/docs/guides/getting-started/',
                (string) file_get_contents($this->tmpPath('content/landing.md')),
            ),
        );
        $redirectSource = $this->jsonFile($this->tmpPath('redirects.json'));
        $redirectSource['redirects'][] = [
            'from' => 'components/button-old',
            'to' => 'components/button',
        ];
        $redirectSource['redirects'][] = ['from' => 'home-old', 'to' => ''];
        // A merged page's old address lands on its section (ui-doc C127).
        file_put_contents(
            $this->tmpPath('content/components/button.md'),
            (string) file_get_contents($this->tmpPath('content/components/button.md')) . "\n## Узел дерева\n\nText.\n",
        );
        $redirectSource['redirects'][] = ['from' => 'components/tree-item', 'to' => 'components/button#узел-дерева'];
        file_put_contents(
            $this->tmpPath('redirects.json'),
            json_encode(
                $redirectSource,
                JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES,
            ) . "\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $receiptPath = $this->tmpPath('build_local.docara/redirects.json');
        self::assertFileExists($receiptPath);
        $receipt = $this->jsonFile($receiptPath);
        self::assertSame('docara.redirect_receipt.v2', $receipt['schema']);
        self::assertSame('/project~/docs/', $receipt['base_url']);
        self::assertSame('ru', $receipt['locale']);
        self::assertSame('2.4.0', $receipt['documentation_version']);
        $sourceDocument = $this->jsonFile($this->tmpPath('redirects.json'));
        usort(
            $sourceDocument['redirects'],
            static fn (array $left, array $right): int => [
                $left['from'],
                $left['to'],
            ] <=> [
                $right['from'],
                $right['to'],
            ],
        );
        self::assertSame(
            hash('sha256', CanonicalJson::encode($sourceDocument)),
            $receipt['source_sha256'],
        );
        self::assertSame(
            hash('sha256', CanonicalJson::encode($receipt['redirects'])),
            $receipt['content_sha256'],
        );
        self::assertSame(
            array_values(array_unique(array_column($receipt['redirects'], 'from'))),
            array_column($receipt['redirects'], 'from'),
        );
        $sortedSources = array_column($receipt['redirects'], 'from');
        sort($sortedSources, SORT_STRING);
        self::assertSame($sortedSources, array_column($receipt['redirects'], 'from'));

        $button = collect($receipt['redirects'])->firstWhere('from', 'components/button-old');
        self::assertIsArray($button);
        self::assertSame('components/button-old/index.html', $button['output']);
        self::assertSame('/project~/docs/components/button-old/', $button['url']);
        self::assertSame('/project~/docs/components/button/', $button['target_url']);
        $html = (string) file_get_contents(
            $this->tmpPath('build_local/components/button-old/index.html'),
        );
        self::assertStringContainsString('<meta name="robots" content="noindex,follow">', $html);
        self::assertStringContainsString(
            '<link rel="canonical" href="/project~/docs/components/button/">',
            $html,
        );
        self::assertStringContainsString(
            '<meta http-equiv="refresh" content="0; url=/project~/docs/components/button/">',
            $html,
        );
        self::assertStringContainsString(
            'window.location.replace("/project~/docs/components/button/")',
            $html,
        );
        self::assertStringContainsString(
            'html[data-docara-redirect-fallback] body{visibility:visible}',
            $html,
        );
        self::assertStringContainsString(
            '<noscript><style>body{visibility:visible}</style></noscript>',
            $html,
        );
        self::assertStringContainsString(
            '<a href="/project~/docs/components/button/">',
            $html,
        );
        self::assertStringContainsString(
            'data-docara-documentation-version="2.4.0"',
            $html,
        );
        $section = collect($receipt['redirects'])->firstWhere('from', 'components/tree-item');
        self::assertIsArray($section);
        self::assertSame('components/button#узел-дерева', $section['to']);
        $encoded = '/project~/docs/components/button/#' . rawurlencode('узел-дерева');
        self::assertSame($encoded, $section['target_url']);
        $sectionHtml = (string) file_get_contents($this->tmpPath('build_local/components/tree-item/index.html'));
        self::assertStringContainsString('<meta http-equiv="refresh" content="0; url=' . $encoded . '">', $sectionHtml);
        self::assertStringContainsString('window.location.replace("' . $encoded . '")', $sectionHtml);
        self::assertStringContainsString('<a href="' . $encoded . '">', $sectionHtml);
        // The canonical address is the page, not its section.
        self::assertStringContainsString('<link rel="canonical" href="/project~/docs/components/button/">', $sectionHtml);
        self::assertStringContainsString(' id="узел-дерева"', (string) file_get_contents($this->tmpPath('build_local/components/button/index.html')));
        $home = collect($receipt['redirects'])->firstWhere('from', 'home-old');
        self::assertIsArray($home);
        self::assertSame('', $home['to']);
        self::assertSame('/project~/docs/', $home['target_url']);

        $manifest = $this->jsonFile(
            $this->tmpPath('build_local.docara/resolved-page-plans.json'),
        );
        self::assertSame('ru', $manifest['build']['locale']);
        self::assertSame('2.4.0', $manifest['build']['documentation_version']);

        $firstTree = $this->treeHashes($this->tmpPath('build_local'));
        $sourceDocument['redirects'] = array_reverse($sourceDocument['redirects']);
        file_put_contents(
            $this->tmpPath('redirects.json'),
            json_encode($sourceDocument, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
        );
        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        self::assertSame(
            $firstTree,
            $this->treeHashes($this->tmpPath('build_local')),
            'Redirect source formatting and record order must not change generated bytes.',
        );

        $process = new Process([
            PHP_BINARY,
            'scripts/verify-static-build.php',
            $this->tmpPath('build_local'),
        ], dirname(__DIR__));
        $process->run();
        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput() . $process->getOutput());

        // A section the page does not have fails the static verification.
        foreach ($sourceDocument['redirects'] as &$record) {
            if ($record['from'] === 'components/tree-item') {
                $record['to'] = 'components/button#нет-такого';
            }
        }
        unset($record);
        file_put_contents($this->tmpPath('redirects.json'), json_encode($sourceDocument, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $missing = new Process([PHP_BINARY, 'scripts/verify-static-build.php', $this->tmpPath('build_local')], dirname(__DIR__));
        $missing->run();
        self::assertSame(1, $missing->getExitCode(), $missing->getOutput());
        self::assertStringContainsString('targets section [нет-такого]', json_encode(json_decode($missing->getOutput(), true), JSON_UNESCAPED_UNICODE) ?: '');
    }

    #[Test]
    public function redirect_and_locale_preflight_failures_preserve_existing_output(): void
    {
        $cases = [
            'locale' => 'PORTABLE_BUILD_LOCALE_MISMATCH',
            'missing-target' => 'PORTABLE_REDIRECT_TARGET_NOT_FOUND',
            'chain' => 'PORTABLE_REDIRECT_CHAIN_FORBIDDEN',
            'page-collision' => 'PORTABLE_REDIRECT_PAGE_COLLISION',
        ];
        foreach ($cases as $case => $expectedCode) {
            $siteRoot = $this->tmpPath('redirect-preflight-' . $case);
            $this->copyPortableFixture($siteRoot);
            $this->filesystem->ensureDirectoryExists($siteRoot . '/build_local');
            file_put_contents($siteRoot . '/build_local/sentinel.txt', 'keep-output');

            if ($case === 'locale') {
                $pagePath = $siteRoot . '/content/guides/getting-started.page.json';
                $page = $this->jsonFile($pagePath);
                $page['locale'] = 'en';
                file_put_contents(
                    $pagePath,
                    json_encode($page, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
                );
            } else {
                $redirects = $this->jsonFile($siteRoot . '/redirects.json');
                if ($case === 'missing-target') {
                    $redirects['redirects'] = [['from' => 'old', 'to' => 'missing']];
                } elseif ($case === 'chain') {
                    $redirects['redirects'] = [
                        ['from' => 'old', 'to' => 'older'],
                        ['from' => 'older', 'to' => 'guides'],
                    ];
                } else {
                    $redirects['redirects'] = [['from' => 'guides', 'to' => 'components']];
                }
                file_put_contents(
                    $siteRoot . '/redirects.json',
                    json_encode($redirects, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
                );
            }

            try {
                $this->builder()->build($siteRoot, $siteRoot . '/build_local');
                self::fail("Unsafe redirect preflight case [$case] unexpectedly passed.");
            } catch (PortableConfigurationException $exception) {
                self::assertSame($expectedCode, $exception->errorCode);
            }
            self::assertSame(
                'keep-output',
                file_get_contents($siteRoot . '/build_local/sentinel.txt'),
            );
        }
    }

    #[Test]
    public function symlinked_and_hardlinked_redirect_sources_are_rejected_before_cleaning(): void
    {
        foreach (['symlink', 'hardlink'] as $kind) {
            $siteRoot = $this->tmpPath('redirect-source-' . $kind);
            $outside = $this->tmpPath('redirect-source-' . $kind . '-outside.json');
            $this->copyPortableFixture($siteRoot);
            file_put_contents($outside, (string) file_get_contents($siteRoot . '/redirects.json'));
            unlink($siteRoot . '/redirects.json');
            self::assertTrue(
                $kind === 'symlink'
                    ? symlink($outside, $siteRoot . '/redirects.json')
                    : link($outside, $siteRoot . '/redirects.json'),
            );
            $this->filesystem->ensureDirectoryExists($siteRoot . '/build_local');
            file_put_contents($siteRoot . '/build_local/sentinel.txt', 'keep-output');

            try {
                $this->builder()->build($siteRoot, $siteRoot . '/build_local');
                self::fail("Unsafe redirect source case [$kind] unexpectedly passed.");
            } catch (PortableConfigurationException $exception) {
                self::assertSame(
                    $kind === 'symlink'
                        ? 'PORTABLE_REDIRECT_SOURCE_SYMLINK_FORBIDDEN'
                        : 'PORTABLE_REDIRECT_SOURCE_UNSAFE',
                    $exception->errorCode,
                );
            }
            self::assertSame(
                'keep-output',
                file_get_contents($siteRoot . '/build_local/sentinel.txt'),
            );
            self::assertStringStartsWith('{', (string) file_get_contents($outside));
        }
    }

    #[Test]
    public function search_preflight_failures_do_not_clean_existing_output(): void
    {
        $this->copyPortableFixture($this->tmp);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['search'] = ['enabled' => true, 'indexed' => false];
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        $this->filesystem->ensureDirectoryExists($this->tmpPath('build_local'));
        file_put_contents($this->tmpPath('build_local/sentinel.txt'), 'keep-output');

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('An enabled locale without indexed pages unexpectedly passed.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('SEARCH_INDEX_LOCALE_EMPTY', $exception->errorCode);
        }
        self::assertSame('keep-output', file_get_contents($this->tmpPath('build_local/sentinel.txt')));
    }

    #[Test]
    public function a_fully_disabled_search_emits_no_ui_index_or_runtime(): void
    {
        $this->copyPortableFixture($this->tmp);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['search'] = ['enabled' => false, 'indexed' => true];
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        self::assertFileDoesNotExist($this->tmpPath('build_local/_docara/search-index.json'));
        self::assertFileDoesNotExist($this->tmpPath('build_local/_docara/search.js'));
        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));
        self::assertStringNotContainsString('data-docara-search-trigger', $html);
        self::assertStringNotContainsString('data-docara-search-dialog', $html);
        self::assertStringNotContainsString('data-docara-search-runtime', $html);
    }

    #[Test]
    public function disabled_reader_preferences_emit_no_trigger_smart_surface_or_assets(): void
    {
        $this->copyPortableFixture($this->tmp);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['reader_preferences'] = [
            'enabled' => false,
            'view' => 'side-panel',
            'groups' => [
                ['id' => 'appearance', 'fields' => ['appearance.theme']],
            ],
        ];
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));

        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));
        self::assertStringNotContainsString('data-docara-reader-settings-trigger', $html);
        self::assertStringNotContainsString('data-docara-smart="docara.preferences"', $html);
        self::assertStringNotContainsString('data-docara-reader-settings-dialog', $html);
        self::assertStringNotContainsString('docara.smart.preferences.css', $html);
        self::assertStringNotContainsString('docara.smart.preferences.js', $html);
        self::assertStringContainsString('"enabled":false', $html);
    }

    #[Test]
    public function page_and_directory_nodes_merge_and_repeated_segments_keep_their_links(): void
    {
        $this->copyPortableFixture($this->tmp);
        $this->filesystem->ensureDirectoryExists($this->tmpPath('content/foo/foo'));
        file_put_contents($this->tmpPath('content/foo.md'), "# Первый Foo\n");
        file_put_contents($this->tmpPath('content/foo/foo/index.md'), "# Второй Foo\n");
        file_put_contents($this->tmpPath('content/foo/foo/deep.md'), "# Глубокая страница\n");

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/foo/foo/deep/index.html'));

        $links = $this->desktopNavigationLinks($html);
        self::assertSame(1, count(array_keys($links, '/foo/', true)));
        self::assertSame(1, count(array_keys($links, '/foo/foo/', true)));
        self::assertContains('/foo/foo/deep/', $links);
        self::assertStringContainsString('data-docara-navigation-depth="3"', $html);
        self::assertStringContainsString('href="/foo/foo/deep/" aria-current="page"', $html);
    }

    #[Test]
    public function equivalent_overview_forms_prefer_matching_section_order_over_inherited_order(): void
    {
        $this->copyPortableFixture($this->tmp);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['navigation'] = ['order' => 100];
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        foreach (['sibling' => false, 'indexed' => true] as $slug => $usesIndex) {
            $this->filesystem->ensureDirectoryExists($this->tmpPath("content/$slug"));
            $overview = $usesIndex ? "content/$slug/index.md" : "content/$slug.md";
            $sidecar = $usesIndex ? "content/$slug/index.page.json" : "content/$slug.page.json";
            file_put_contents($this->tmpPath($overview), "# Markdown $slug\n");
            file_put_contents($this->tmpPath("content/$slug/child.md"), "# Child $slug\n");
            file_put_contents(
                $this->tmpPath("content/$slug/section.json"),
                json_encode([
                    'schema' => 'docara.section.v1',
                    'title' => "Section $slug",
                    'navigation' => ['order' => $usesIndex ? 1 : 2],
                ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
            );
            file_put_contents(
                $this->tmpPath($sidecar),
                json_encode([
                    'schema' => 'docara.page.v1',
                    'title' => "Page $slug",
                    // A child override is not a reset of the navigation branch.
                    'navigation' => ['hidden' => false],
                ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
            );
        }

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));

        self::assertStringContainsString('<span class="sf-menu-element-text">Page indexed</span>', $html);
        self::assertStringContainsString('<span class="sf-menu-element-text">Page sibling</span>', $html);
        self::assertStringNotContainsString('Section indexed', $html);
        self::assertStringNotContainsString('Section sibling', $html);

        $links = $this->desktopNavigationLinks($html, topLevelOnly: true);
        self::assertLessThan(array_search('/sibling/', $links, true), array_search('/indexed/', $links, true));
        self::assertLessThan(array_search('/', $links, true), array_search('/sibling/', $links, true));
    }

    #[Test]
    public function equivalent_overview_forms_prefer_explicit_page_order_over_matching_section_order(): void
    {
        $this->copyPortableFixture($this->tmp);

        foreach (['sibling' => false, 'indexed' => true] as $slug => $usesIndex) {
            $this->filesystem->ensureDirectoryExists($this->tmpPath("content/$slug"));
            $overview = $usesIndex ? "content/$slug/index.md" : "content/$slug.md";
            $sidecar = $usesIndex ? "content/$slug/index.page.json" : "content/$slug.page.json";
            file_put_contents($this->tmpPath($overview), "# Markdown $slug\n");
            file_put_contents($this->tmpPath("content/$slug/child.md"), "# Child $slug\n");
            file_put_contents(
                $this->tmpPath("content/$slug/section.json"),
                json_encode([
                    'schema' => 'docara.section.v1',
                    'title' => "Section $slug",
                    'navigation' => ['order' => $usesIndex ? 1 : 2],
                ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
            );
            file_put_contents(
                $this->tmpPath($sidecar),
                json_encode([
                    'schema' => 'docara.page.v1',
                    'title' => "Page $slug",
                    // Reverse the metadata order and place both before home.
                    'navigation' => ['order' => $usesIndex ? 6 : 5],
                ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
            );
        }

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));

        $links = $this->desktopNavigationLinks($html, topLevelOnly: true);
        self::assertLessThan(array_search('/indexed/', $links, true), array_search('/sibling/', $links, true));
        self::assertLessThan(array_search('/', $links, true), array_search('/indexed/', $links, true));
    }

    #[Test]
    public function equivalent_overview_forms_honor_page_navigation_reset_with_sibling_values(): void
    {
        $this->copyPortableFixture($this->tmp);

        foreach (['sibling' => false, 'indexed' => true] as $slug => $usesIndex) {
            $this->filesystem->ensureDirectoryExists($this->tmpPath("content/$slug"));
            $overview = $usesIndex ? "content/$slug/index.md" : "content/$slug.md";
            $sidecar = $usesIndex ? "content/$slug/index.page.json" : "content/$slug.page.json";
            file_put_contents($this->tmpPath($overview), "# Markdown $slug\n");
            file_put_contents($this->tmpPath("content/$slug/child.md"), "# Child $slug\n");
            file_put_contents(
                $this->tmpPath("content/$slug/section.json"),
                json_encode([
                    'schema' => 'docara.section.v1',
                    'title' => "Section $slug",
                    'navigation' => ['order' => $usesIndex ? 1 : 2],
                ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
            );
            file_put_contents(
                $this->tmpPath($sidecar),
                json_encode([
                    'schema' => 'docara.page.v1',
                    'title' => "Page $slug",
                    'navigation' => ['$reset' => true, 'hidden' => false],
                ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
            );
        }

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));

        $links = $this->desktopNavigationLinks($html, topLevelOnly: true);
        self::assertLessThan(array_search('/indexed/', $links, true), array_search('/guides/', $links, true));
        self::assertLessThan(array_search('/sibling/', $links, true), array_search('/guides/', $links, true));
    }

    #[Test]
    public function equivalent_overview_forms_honor_matching_section_navigation_reset(): void
    {
        $this->copyPortableFixture($this->tmp);
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        // A low inherited order makes this test fail if the sibling overview
        // accidentally keeps it instead of honoring the matching reset.
        $site['navigation'] = ['order' => 10];
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        foreach (['sibling' => false, 'indexed' => true] as $slug => $usesIndex) {
            $this->filesystem->ensureDirectoryExists($this->tmpPath("content/$slug"));
            $overview = $usesIndex ? "content/$slug/index.md" : "content/$slug.md";
            file_put_contents($this->tmpPath($overview), "# Markdown $slug\n");
            file_put_contents($this->tmpPath("content/$slug/child.md"), "# Child $slug\n");
            file_put_contents(
                $this->tmpPath("content/$slug/section.json"),
                json_encode([
                    'schema' => 'docara.section.v1',
                    'title' => "Section $slug",
                    'navigation' => ['$reset' => true, 'hidden' => false],
                ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
            );
        }

        $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
        $html = (string) file_get_contents($this->tmpPath('build_local/index.html'));

        $links = $this->desktopNavigationLinks($html, topLevelOnly: true);
        self::assertLessThan(array_search('/indexed/', $links, true), array_search('/guides/', $links, true));
        self::assertLessThan(array_search('/sibling/', $links, true), array_search('/guides/', $links, true));
    }

    #[Test]
    public function brand_asset_failures_are_controlled_and_do_not_clean_existing_output(): void
    {
        foreach (['missing', 'unsupported', 'oversized', 'build-source', 'dark-without-default'] as $case) {
            $siteRoot = $this->tmpPath('brand-' . $case);
            $this->copyPortableFixture($siteRoot);
            $this->filesystem->ensureDirectoryExists($siteRoot . '/build_local');
            file_put_contents($siteRoot . '/build_local/sentinel.txt', 'keep-output');
            $site = $this->jsonFile($siteRoot . '/docara.json');

            if ($case === 'missing') {
                $site['branding']['logo'] = 'assets/missing.svg';
                $expected = 'BRAND_ASSET_NOT_FOUND';
            } elseif ($case === 'unsupported') {
                file_put_contents($siteRoot . '/assets/logo.txt', 'not-an-image');
                $site['branding']['logo'] = 'assets/logo.txt';
                $expected = 'BRAND_ASSET_TYPE_FORBIDDEN';
            } elseif ($case === 'oversized') {
                file_put_contents($siteRoot . '/assets/large.svg', str_repeat('x', 2097153));
                $site['branding']['logo'] = 'assets/large.svg';
                $expected = 'BRAND_ASSET_TOO_LARGE';
            } elseif ($case === 'build-source') {
                file_put_contents($siteRoot . '/build_local/logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');
                $site['branding']['logo'] = 'build_local/logo.svg';
                $expected = 'BRAND_ASSET_PATH_INVALID';
            } else {
                $site['branding']['logo_dark'] = 'assets/docara-mark.svg';
                unset($site['branding']['logo']);
                $expected = 'BRAND_DARK_LOGO_REQUIRES_LOGO';
            }
            file_put_contents(
                $siteRoot . '/docara.json',
                json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
            );

            try {
                $this->builder()->build($siteRoot, $siteRoot . '/build_local');
                self::fail("Unsafe brand asset case [$case] unexpectedly passed.");
            } catch (PortableConfigurationException $exception) {
                self::assertSame($expected, $exception->errorCode);
            }
            self::assertSame('keep-output', file_get_contents($siteRoot . '/build_local/sentinel.txt'));
        }
    }

    #[Test]
    public function a_logo_brand_with_an_icon_mark_prints_the_icon_a_narrow_header_shows(): void
    {
        // C142: below the width where the logo and the header tools fit, the
        // header shows branding.logo_icon in place of the logo.
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        file_put_contents(
            $this->tmpPath('assets/docara-icon.svg'),
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="4" fill="#e81123"/></svg>',
        );
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['branding']['mode'] = 'logo';
        $site['branding']['logo_icon'] = 'assets/docara-icon.svg';
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );

        $output = $this->tmpPath('build_local');
        $this->builder()->build($this->tmp, $output);

        $iconUrl = '/_docara/brand/' . hash_file('sha256', $this->tmpPath('assets/docara-icon.svg')) . '.svg';
        self::assertFileExists($output . $iconUrl);
        $html = (string) file_get_contents($output . '/ru/index.html');
        self::assertStringContainsString('docara-brand docara-brand--logo docara-brand--with-icon', $html);
        // The header holds the brand in its first-paint markup and in the
        // slot it draws from: each copy carries the icon.
        $brands = substr_count($html, 'docara-brand--with-icon');
        self::assertGreaterThanOrEqual(1, $brands);
        self::assertSame($brands, substr_count($html, '<img src="' . $iconUrl . '" class="docara-brand-icon" alt="">'));

        unset($site['branding']['logo_icon']);
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        $this->builder()->build($this->tmp, $output);
        $html = (string) file_get_contents($output . '/ru/index.html');
        self::assertStringContainsString('docara-brand docara-brand--logo', $html);
        self::assertStringNotContainsString('docara-brand--with-icon', $html);
        self::assertStringNotContainsString('docara-brand-icon', $html);
    }

    #[Test]
    public function symbolic_link_brand_assets_fail_before_existing_output_is_cleaned(): void
    {
        $this->copyPortableFixture($this->tmp);
        $outside = $this->tmpPath('outside-logo.svg');
        file_put_contents($outside, '<svg xmlns="http://www.w3.org/2000/svg"/>');
        if (! @symlink($outside, $this->tmpPath('assets/link.svg'))) {
            self::markTestSkipped('Symbolic links are not supported by this test environment.');
        }
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['branding']['logo'] = 'assets/link.svg';
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        $this->filesystem->ensureDirectoryExists($this->tmpPath('build_local'));
        file_put_contents($this->tmpPath('build_local/sentinel.txt'), 'keep-output');

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A symbolic-link brand asset unexpectedly passed.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('BRAND_ASSET_SYMLINK_FORBIDDEN', $exception->errorCode);
        }
        self::assertSame('keep-output', file_get_contents($this->tmpPath('build_local/sentinel.txt')));
    }

    #[Test]
    public function incomplete_or_extra_framework_projection_fails_before_existing_output_is_cleaned(): void
    {
        $this->copyPortableFixture($this->tmp);
        $lockPath = $this->tmpPath('simai-framework.lock.json');
        $lock = $this->jsonFile($lockPath);
        $lock['asset_projection']['files']['smart/unused/js/unused.js'] = [
            'sha256' => str_repeat('a', 64),
        ];
        file_put_contents(
            $lockPath,
            json_encode($lock, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        $this->filesystem->ensureDirectoryExists($this->tmpPath('build_local'));
        file_put_contents($this->tmpPath('build_local/sentinel.txt'), 'keep-output');

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('An incomplete extra Framework projection unexpectedly passed.');
        } catch (FrameworkComponentException $exception) {
            self::assertSame('FRAMEWORK_BUNDLED_ASSET_MISSING', $exception->errorCode);
        }
        self::assertSame('keep-output', file_get_contents($this->tmpPath('build_local/sentinel.txt')));
    }

    #[Test]
    public function reserved_and_nonportable_derived_slugs_fail_before_existing_output_is_cleaned(): void
    {
        $this->copyPortableFixture($this->tmp);
        $this->filesystem->ensureDirectoryExists($this->tmpPath('build_local'));
        file_put_contents($this->tmpPath('build_local/sentinel.txt'), 'keep-output');
        file_put_contents($this->tmpPath('content/_docara.md'), "# Reserved\n");

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A reserved derived slug unexpectedly passed.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('PAGE_SLUG_RESERVED', $exception->errorCode);
        }
        unlink($this->tmpPath('content/_docara.md'));
        file_put_contents($this->tmpPath('content/Bad Name.md'), "# Unsafe\n");

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A nonportable derived slug unexpectedly passed.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('PAGE_SLUG_INVALID', $exception->errorCode);
        }
        self::assertSame('keep-output', file_get_contents($this->tmpPath('build_local/sentinel.txt')));
    }

    #[Test]
    public function destination_symlinks_and_input_overlap_fail_before_any_source_is_cleaned(): void
    {
        $this->copyPortableFixture($this->tmp);
        $outside = $this->tmpPath('outside');
        $this->filesystem->ensureDirectoryExists($outside);
        file_put_contents($outside . '/sentinel.txt', 'keep');
        if (! @symlink($outside, $this->tmpPath('build_local'))) {
            self::markTestSkipped('Symbolic links are not supported by this test environment.');
        }

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A symbolic-link destination unexpectedly passed.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('DESTINATION_SYMLINK_FORBIDDEN', $exception->errorCode);
        }
        self::assertSame('keep', file_get_contents($outside . '/sentinel.txt'));
        unlink($this->tmpPath('build_local'));

        rename($this->tmpPath('content'), $this->tmpPath('build_local'));
        $site = $this->jsonFile($this->tmpPath('docara.json'));
        $site['content_root'] = 'build_local';
        file_put_contents(
            $this->tmpPath('docara.json'),
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        file_put_contents($this->tmpPath('build_local/source-sentinel.txt'), 'keep-source');

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A destination overlapping portable input unexpectedly passed.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('DESTINATION_INPUT_OVERLAP_FORBIDDEN', $exception->errorCode);
        }
        self::assertSame('keep-source', file_get_contents($this->tmpPath('build_local/source-sentinel.txt')));
    }

    #[Test]
    public function symbolic_link_site_roots_are_rejected_before_the_resolved_destination_is_touched(): void
    {
        $site = $this->tmpPath('portable-site');
        $link = $this->tmpPath('portable-site-link');
        $this->copyPortableFixture($site);
        $this->filesystem->ensureDirectoryExists($site . '/build_local');
        file_put_contents($site . '/build_local/sentinel.txt', 'keep');
        if (! @symlink($site, $link)) {
            self::markTestSkipped('Symbolic links are not supported by this test environment.');
        }

        try {
            foreach ([$link, $link . '/', $link . '/.'] as $root) {
                try {
                    $this->builder()->build($root, $site . '/build_local');
                    self::fail("A symbolic-link site root [$root] unexpectedly passed.");
                } catch (PortableConfigurationException $exception) {
                    self::assertSame('ROOT_SYMLINK_FORBIDDEN', $exception->errorCode);
                }

                self::assertSame('keep', file_get_contents($site . '/build_local/sentinel.txt'));
            }
        } finally {
            @unlink($link);
        }
    }

    #[Test]
    public function generated_and_reserved_asset_collisions_fail_before_existing_output_is_cleaned(): void
    {
        $this->copyPortableFixture($this->tmp);
        $this->filesystem->ensureDirectoryExists($this->tmpPath('content/_docara/framework'));
        file_put_contents($this->tmpPath('content/_docara/framework/tamper.js'), 'tamper');
        $this->filesystem->ensureDirectoryExists($this->tmpPath('build_local'));
        file_put_contents($this->tmpPath('build_local/sentinel.txt'), 'keep-output');

        try {
            $this->builder()->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A reserved output collision unexpectedly passed.');
        } catch (PortableConfigurationException $exception) {
            self::assertSame('PORTABLE_ASSET_OUTPUT_COLLISION', $exception->errorCode);
        }
        self::assertSame('keep-output', file_get_contents($this->tmpPath('build_local/sentinel.txt')));
    }

    #[Test]
    public function declarative_publication_is_transactional_and_keeps_the_previous_build_on_late_failure(): void
    {
        $this->copyPortableFixture($this->tmp);
        $this->filesystem->ensureDirectoryExists($this->tmpPath('build_local'));
        file_put_contents($this->tmpPath('build_local/sentinel.txt'), 'accepted-build');
        $publisher = new class implements PortablePagePublisher
        {
            public function id(): string
            {
                return 'test.failing_publisher';
            }

            public function render(
                array $page,
                array $navigation,
                string $siteTitle,
                FrameworkAssetPlan $assets,
                ?DeclarativePageResult $declarative,
            ): string {
                throw new \RuntimeException('simulated late publisher failure');
            }
        };
        $builder = new PortableSiteBuilder(
            new Filesystem,
            new PortableMarkdownRenderer,
            $publisher,
        );

        try {
            $builder->build($this->tmp, $this->tmpPath('build_local'));
            self::fail('A failing publisher unexpectedly replaced the accepted build.');
        } catch (\RuntimeException $exception) {
            self::assertSame('simulated late publisher failure', $exception->getMessage());
        }

        self::assertSame('accepted-build', file_get_contents($this->tmpPath('build_local/sentinel.txt')));
        self::assertDirectoryDoesNotExist($this->tmpPath('build_local.docara-candidate'));
    }

    #[Test]
    public function published_output_groups_shell_stylesheets_carries_navigation_once_and_keeps_receipts_outside(): void
    {
        $this->copyPortableFixture($this->tmp, legacyCompatibility: false);
        $output = $this->tmpPath('build_local');
        $this->builder()->build($this->tmp, $output);

        // Build receipts are never published: they live next to the output.
        self::assertDirectoryDoesNotExist($output . '/.docara');
        foreach (['resolved-page-plans.json', 'performance.json', 'examples.json'] as $receipt) {
            self::assertFileExists($output . '.docara/' . $receipt);
        }

        // Each page's first-frame segments are published in a few shared,
        // content-addressed stylesheets; a page links no segment it does not
        // need, and its segments keep the cascade of their own order.
        $shell = $this->jsonFile($output . '.docara/resolved-page-plans.json')['build']['framework']['shell'];
        self::assertSame('docara.framework_asset_plans.v2', $shell['schema']);
        $plans = $shell['plans'];
        $stylesheets = $shell['stylesheets'];
        self::assertSame('docara.shell_stylesheets.v2', $stylesheets['schema']);
        self::assertGreaterThan(1, count($plans));
        self::assertSame(array_keys($plans), array_keys($stylesheets['pages']));
        $segments = [];
        foreach ($plans as $plan) {
            foreach ($plan['generated_assets'] as $asset) {
                self::assertCount(1, $asset['inputs']);
                $segments[$asset['sha256']] = $asset['inputs'][0]['source'];
            }
        }
        $cascade = new ShellStylesheetCascade(
            ShellStylesheetCascade::declaredLayers((string) file_get_contents(
                (string) (glob($output . '/_docara/vendor/simai-framework/runtime/*/distr/core/css/core.css') ?: [''])[0],
            )),
        );
        self::assertContains('sf.utilities', ShellStylesheetCascade::declaredLayers((string) file_get_contents(
            (string) (glob($output . '/_docara/vendor/simai-framework/runtime/*/distr/core/css/core.css') ?: [''])[0],
        )));
        $segmentBytes = [];
        $published = glob($output . '/_docara/docara-shell.*.css') ?: [];
        self::assertSame(
            array_keys($stylesheets['bundles']),
            array_map('basename', $published),
            'exactly the planned stylesheets are published',
        );
        foreach ($stylesheets['bundles'] as $filename => $bundle) {
            $content = (string) file_get_contents($output . '/_docara/' . $filename);
            self::assertSame($bundle['sha256'], hash('sha256', $content));
            // A stylesheet is its segments' bytes, one after the other.
            $offset = 0;
            foreach ($bundle['inputs'] as $index => $input) {
                self::assertSame($segments[$input['sha256']], $input['source']);
                $header = '/* docara-shell-source: ' . $input['source'] . ' */';
                self::assertSame($offset, strpos($content, $header, $offset));
                $next = $bundle['inputs'][$index + 1] ?? null;
                $end = $next === null ? strlen($content) : strpos($content, '/* docara-shell-source: ' . $next['source'] . ' */', $offset + 1);
                self::assertIsInt($end);
                $segment = substr($content, $offset, $end - $offset);
                self::assertSame($input['sha256'], hash('sha256', $segment));
                $segmentBytes[$input['sha256']] = $segment;
                $offset = $end;
            }
        }
        $signatures = array_map(
            static fn (string $segment): array => $cascade->signature($segment),
            $segmentBytes,
        );
        $pageFiles = [];
        foreach ($plans as $page => $plan) {
            $closure = array_column($plan['generated_assets'], 'sha256');
            $links = $stylesheets['pages'][$page];
            // The stub site's closures hold 44-56 segments; its pages link
            // 4-13 stylesheets (the Framework contents, pager, search and
            // settings components add their own since 3.10.0; the shell's
            // example caption, desktop scroll and static tree rules in 3.14.3
            // tip the getting-started page's bundling to 13, the
            // ui-7fb26d395af2 sheets to 14). ui-dc9fc39aeb26 orders the
            // closures differently (sf-button requires its split menu, and
            // tooltip, list and header-site sheets join the order), so the
            // shared bundles split finer: 56 bundles instead of 46, the
            // project demo page links 20 of its 69 segments, getting-started
            // 15. The side panel drawn by sf-settings (its panel look and
            // the menu sheets it composes) brings the project demo page to 21.
            // Splitting each closure into first-screen and after-paint runs,
            // bundled separately, brings the project demo page to 27.
            self::assertLessThanOrEqual(27, count($links), $page);
            self::assertLessThan(count($closure), count($links), $page);
            $linked = array_merge(...array_map(
                static fn (string $filename): array => array_column($stylesheets['bundles'][$filename]['inputs'], 'sha256'),
                $links,
            ));
            self::assertEqualsCanonicalizing($closure, $linked, $page);
            $position = array_flip($linked);
            foreach ($closure as $i => $a) {
                foreach (array_slice($closure, $i + 1) as $b) {
                    if (ShellStylesheetCascade::conflicts($signatures[$a], $signatures[$b])) {
                        self::assertLessThan($position[$b], $position[$a], "$page reorders {$segments[$a]} and {$segments[$b]}");
                    }
                }
            }
            preg_match_all(
                '/<link\b[^>]*\bhref="([^"]*)"[^>]*\bdata-docara-declarative-shell-style\b[^>]*>/',
                (string) file_get_contents($output . '/' . $page),
                $pageLinks,
            );
            self::assertSame(
                array_map(static fn (string $filename): string => $stylesheets['bundles'][$filename]['url'], $links),
                $pageLinks[1],
                $page,
            );
            $pageFiles[$page] = $links;
        }
        // The target is a weight in the merge, not a ceiling: since 3.10.0 the
        // Framework contents, pager, search and settings components bring
        // segments the cascade keeps apart, and the stub site's pages link 7.6
        // stylesheets on average (the documentation site 6.6). The 3.14.3
        // shell (example caption, desktop scroll, static tree) regroups the
        // stub site's bundles to 8.25 (the documentation site's pages then
        // linked about 10.5 shell stylesheets; an older count of 7.66 stood
        // here). With ui-dc9fc39aeb26 the sr-only
        // utility comes before the layout utilities on some pages and after
        // them on others (the components that need it differ), and the menu
        // and scrollbar sheets likewise, so fewer runs are shared: 10.375
        // (56 bundles instead of 46). The documentation site's pages link
        // within four sheets of the published 3.14.3 site, some fewer: 12.3
        // shell stylesheets on average, at most 22. In 3.15.0 the shell
        // stylesheets take two and a half times their distinct bytes and
        // carry the brand, navigation and preferences styles: 8 on the stub
        // site (53 bundles); the documentation site's pages link 10.9 shell
        // stylesheets (at most 23) and 12.0 stylesheets in all instead of
        // 18.4 (at most 25 instead of 29).
        // The side panel drawn by sf-settings adds its sheets: 8.26.
        // Each closure is now split into first-screen runs, which block the
        // first paint, and after-paint runs, which a page links after it; the
        // runs are bundled separately. The stub site's pages link 10.33
        // first-screen stylesheets on average and 15.44 in all.
        $afterPaintLinks = array_sum(array_map(
            static fn (string $page): int => count($stylesheets['after_paint'][$page] ?? []),
            array_keys($pageFiles),
        ));
        self::assertLessThanOrEqual(
            ShellStylesheetBundler::TARGET_REQUESTS + 4.4,
            (array_sum(array_map('count', $pageFiles)) - $afterPaintLinks) / count($pageFiles),
        );
        self::assertLessThanOrEqual(
            ShellStylesheetBundler::TARGET_REQUESTS + 9.5,
            array_sum(array_map('count', $pageFiles)) / count($pageFiles),
        );
        self::assertLessThanOrEqual(
            ShellStylesheetBundler::BYTE_BUDGET_FACTOR * array_sum(array_map('strlen', $segmentBytes)),
            array_sum(array_map('filesize', $published)),
        );
        $distinctClosures = array_unique(array_map(
            static fn (array $plan): string => implode(',', array_column($plan['generated_assets'], 'sha256')),
            $plans,
        ));
        self::assertGreaterThan(1, count($distinctClosures), 'the fixture must hold pages with different closures');
        self::assertGreaterThan(
            1,
            max(array_count_values(array_merge(...array_values($pageFiles)))),
            'pages with different closures still share stylesheets',
        );

        // The mobile documentation sheet takes the sidebar tree in the
        // browser; the page does not carry a second copy of it.
        $records = $this->jsonFile($output . '.docara/resolved-page-plans.json')['pages'];
        $guideRecord = collect($records)->first(
            static fn (array $record): bool => ($record['not_found'] ?? false) !== true && str_contains(
                (string) file_get_contents($output . '/' . $record['output']),
                'data-docara-sheet-template',
            ),
        );
        self::assertIsArray($guideRecord);
        $guide = (string) file_get_contents($output . '/' . $guideRecord['output']);
        self::assertStringContainsString('data-docara-sheet-source="sidebar"', $guide);
        self::assertSame(1, preg_match('~<template data-docara-sheet-template[^>]*>(.*?)</template>~s', $guide, $template));
        self::assertStringNotContainsString('<nav', $template[1]);
        self::assertStringNotContainsString('data-docara-navigation-key', $template[1]);
        self::assertStringContainsString(
            'template[data-docara-sheet-template][data-docara-sheet-source="sidebar"]',
            (string) file_get_contents(dirname(__DIR__) . '/resources/portable/declarative-shell.js'),
        );

        $verify = function (string ...$arguments) use ($output): Process {
            $process = new Process([
                PHP_BINARY,
                'scripts/verify-static-build.php',
                $output,
                ...$arguments,
            ], dirname(__DIR__));
            $process->run();

            return $process;
        };
        $accepted = $verify();
        self::assertSame(0, $accepted->getExitCode(), $accepted->getErrorOutput() . $accepted->getOutput());

        // A published folder that carries its receipts again is rejected.
        $this->filesystem->copyDirectory($output . '.docara', $output . '/.docara');
        $leaked = $verify();
        self::assertSame(1, $leaked->getExitCode(), $leaked->getOutput());
        self::assertStringContainsString('@build-receipts-in-output', $leaked->getOutput());
        $this->filesystem->deleteDirectory($output . '/.docara');

        // A deployed copy is verified against receipts kept elsewhere.
        rename($output . '.docara', $this->tmpPath('receipts-elsewhere'));
        $elsewhere = $verify('--receipts=' . $this->tmpPath('receipts-elsewhere'));
        self::assertSame(0, $elsewhere->getExitCode(), $elsewhere->getErrorOutput() . $elsewhere->getOutput());
        rename($this->tmpPath('receipts-elsewhere'), $output . '.docara');

        // A stylesheet that does not hold exactly its segments is rejected,
        // and so is a page that links its stylesheets in another order.
        $firstStylesheet = $output . '/_docara/' . array_key_first($stylesheets['bundles']);
        $original = (string) file_get_contents($firstStylesheet);
        file_put_contents($firstStylesheet, $original . "\n");
        $tampered = $verify();
        self::assertSame(1, $tampered->getExitCode(), $tampered->getOutput());
        self::assertStringContainsString('@framework-shell-asset', $tampered->getOutput());
        file_put_contents($firstStylesheet, $original);
        $reordered = null;
        foreach ($pageFiles as $page => $links) {
            if (count($links) > 1) {
                $reordered = $page;
                break;
            }
        }
        self::assertIsString($reordered);
        $pageHtml = (string) file_get_contents($output . '/' . $reordered);
        $urls = array_map(static fn (string $filename): string => $stylesheets['bundles'][$filename]['url'], $pageFiles[$reordered]);
        $late = array_flip($stylesheets['after_paint'][$reordered] ?? []);
        $linksOf = static fn (array $urls): array => array_map(
            static fn (int $i, string $url): array => ['url' => $url, 'after_paint' => isset($late[$i])],
            array_keys($urls),
            $urls,
        );
        file_put_contents($output . '/' . $reordered, PortableShellStylesheets::relink($pageHtml, $linksOf($urls), $linksOf(array_reverse($urls))));
        $relinked = $verify();
        self::assertSame(1, $relinked->getExitCode(), $relinked->getOutput());
        self::assertStringContainsString('@framework-shell-stylesheet', $relinked->getOutput());
        file_put_contents($output . '/' . $reordered, $pageHtml);

        // A single-page rebuild reads and replaces the sibling receipts.
        $this->builder()->build($this->tmp, $output, (string) $guideRecord['url']);
        self::assertDirectoryDoesNotExist($output . '/.docara');
        self::assertFileExists($output . '.docara/resolved-page-plans.json');
        self::assertDirectoryDoesNotExist($output . '.docara.rollback');
        $rebuilt = $verify();
        self::assertSame(0, $rebuilt->getExitCode(), $rebuilt->getErrorOutput() . $rebuilt->getOutput());
        // An unchanged page keeps its stylesheets, and nothing else moves.
        $rebuiltShell = $this->jsonFile($output . '.docara/resolved-page-plans.json')['build']['framework']['shell'];
        self::assertSame($stylesheets, $rebuiltShell['stylesheets']);
        self::assertSame(array_keys($stylesheets['bundles']), array_map('basename', glob($output . '/_docara/docara-shell.*.css') ?: []));
    }

    private function builder(): PortableSiteBuilder
    {
        return new PortableSiteBuilder(
            new Filesystem,
            new PortableMarkdownRenderer,
        );
    }

    /** @return array<string, mixed> */
    private function localeDefinition(
        string $label,
        string $direction,
        string $contentRoot,
        string $publicPrefix,
        array $fallbacks,
    ): array {
        return [
            'label' => $label,
            'direction' => $direction,
            'content_root' => $contentRoot,
            'public_prefix' => $publicPrefix,
            'fallbacks' => $fallbacks,
        ];
    }

    private function copyPortableFixture(string $target, bool $legacyCompatibility = true): void
    {
        $this->filesystem->copyDirectory(dirname(__DIR__) . '/stubs/portable', $target);
        if (! $legacyCompatibility) {
            return;
        }

        rename($target . '/content/ru', $target . '/content-legacy');
        rmdir($target . '/content');
        rename($target . '/content-legacy', $target . '/content');
        $codePage = $target . '/content/components/code-from-file.md';
        file_put_contents(
            $codePage,
            str_replace(
                '../../../snippets/install.php',
                '../../snippets/install.php',
                (string) file_get_contents($codePage),
            ),
        );
        $site = $this->jsonFile($target . '/docara.json');
        $site['content_root'] = 'content';
        unset($site['locales']);
        $site['locale_routing'] = [
            'strategy' => 'default_unprefixed',
            'root' => 'default_locale',
            'detect_browser_language' => false,
            'legacy_unprefixed_redirects' => false,
        ];
        file_put_contents(
            $target . '/docara.json',
            json_encode($site, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
        );
        $redirects = $this->jsonFile($target . '/redirects.json');
        $redirects['redirects'] = array_values(array_map(
            static fn (array $redirect): array => [
                'from' => $redirect['from'],
                'to' => preg_replace('#^ru/#', '', (string) $redirect['to']),
            ],
            array_filter(
                $redirects['redirects'],
                static fn (array $redirect): bool => ! str_starts_with((string) $redirect['from'], 'ru/'),
            ),
        ));
        file_put_contents(
            $target . '/redirects.json',
            json_encode($redirects, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
        );
    }

    private function installDeclarativeExampleFixture(string $target): void
    {
        $this->filesystem->ensureDirectoryExists($target . '/examples');
        $this->filesystem->ensureDirectoryExists($target . '/content/example-results');
        file_put_contents(
            $target . '/content/example-results/section.json',
            json_encode([
                'schema' => 'docara.section.v1',
                'navigation' => ['hidden' => true],
                'search' => ['indexed' => false],
            ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        file_put_contents(
            $target . '/content/example-results/button.md',
            "# Кнопка\n\n:::ui.button\n{\"text\":\"Продолжить\",\"preset\":\"primary\"}\n:::\n",
        );
        file_put_contents(
            $target . '/content/example-results/button.page.json',
            json_encode([
                'schema' => 'docara.page.v1',
                'title' => 'Кнопка',
            ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
        file_put_contents(
            $target . '/examples/smart-button.json',
            json_encode([
                'schema' => 'docara.declarative_example.v1',
                'id' => 'smart-button',
                'title' => 'Smart Button',
                'description' => 'A real Smart component example.',
                'category' => 'smart',
                'order' => 10,
                'result_page' => 'content/example-results/button.md',
                'preview' => 'compact',
                'sources' => [[
                    'label' => 'Markdown',
                    'path' => 'content/example-results/button.md',
                    'language' => 'markdown',
                ], [
                    'label' => 'Page settings',
                    'path' => 'content/example-results/button.page.json',
                    'language' => 'json',
                ]],
            ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
    }

    private function installTestContentLanguage(string $locale, string $target): void
    {
        $fixture = dirname(__DIR__) . "/tests/fixtures/multilingual-site/content/$locale/lang.json";
        if (is_file($fixture)) {
            copy($fixture, $target);

            return;
        }

        $language = $this->jsonFile(dirname(__DIR__) . '/stubs/portable/content/ru/lang.json');
        if ($locale === 'zh-Hans') {
            $language['language']['label'] = '语言';
            $language['reader']['panel_title'] = '阅读设置';
            $language['navigation']['sections'] = '章节';
            $language['navigation']['outline'] = '目录';
        }
        file_put_contents(
            $target,
            json_encode($language, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n",
        );
    }

    /** @return array<string, mixed> */
    private function jsonFile(string $path): array
    {
        return json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
    }

    /** @return list<string> */
    private function desktopNavigationLinks(string $html, bool $topLevelOnly = false): array
    {
        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $xpath = new \DOMXPath($document);
        $query = $topLevelOnly
            ? '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]'
                . '//nav[contains(concat(" ", normalize-space(@class), " "), " docara-navigation ")]'
                . '/ul/li/div/*[@data-docara-menu-link]'
            : '//aside[contains(concat(" ", normalize-space(@class), " "), " docara-sidebar ")]//*[@data-docara-menu-link]';
        $links = [];
        foreach ($xpath->query($query) ?: [] as $node) {
            if ($node instanceof \DOMElement) {
                $links[] = $node->getAttribute('href');
            }
        }

        return $links;
    }

    /** @return array<string, string> */
    private function treeHashes(string $root): array
    {
        $hashes = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
        );
        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            $hashes[$relative] = hash_file('sha256', $file->getPathname());
        }
        ksort($hashes, SORT_STRING);

        return $hashes;
    }
}
