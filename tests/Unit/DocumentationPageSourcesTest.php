<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Simai\Docara\Console\DocumentationCommand;
use Simai\Docara\Documentation\DocumentationStatusService;
use Simai\Docara\File\Filesystem;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\PortableSite\PortableMarkdownRenderer;
use Simai\Docara\PortableSite\PortableSiteBuilder;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;
use Tests\TestCase;

/** documentation_tracking provider page_sources (docs freshness Level 1). */
final class DocumentationPageSourcesTest extends TestCase
{
    #[Test]
    public function declared_files_move_a_page_through_new_current_changed_and_unverified(): void
    {
        $this->project();
        $service = new DocumentationStatusService;
        $report = $service->report($this->site());
        self::assertSame('new', $this->item($report, '/ru/guide/settings/')['status']);
        self::assertSame('unbound', $this->item($report, '/ru/guide/plain/')['status']);
        self::assertSame('/ru/guide/plain/', $this->item($report, '/ru/guide/plain/')['route']);
        self::assertSame(1, $report['summary']['unbound']);

        $this->accept('/ru/guide/settings/');
        $report = $service->report($this->site());
        $item = $this->item($report, '/ru/guide/settings/');
        self::assertSame('current', $item['status']);
        self::assertSame([], $item['changed_sources']);
        $lock = json_decode((string) file_get_contents($this->site('documentation.lock.json')), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame(
            ['settings.json', 'ui-source:src/smart/settings/index.js', 'ui-source:src/smart/settings/settings.scss', 'ui-source:src/smart/settings/theme.scss'],
            array_keys($lock['entries'][0]['source_files']),
        );
        self::assertSame(hash('sha256', "export const settings = 1;\n"), $lock['entries'][0]['source_files']['ui-source:src/smart/settings/index.js']);

        file_put_contents($this->tmpPath('ui-source/src/smart/settings/index.js'), "export const settings = 2;\n");
        $item = $this->item($service->report($this->site()), '/ru/guide/settings/');
        self::assertSame('changed', $item['status']);
        self::assertSame(['ui-source:src/smart/settings/index.js'], $item['changed_sources']);

        // A file added to a glob is a change too.
        file_put_contents($this->tmpPath('ui-source/src/smart/settings/extra.scss'), "a{}\n");
        $item = $this->item($service->report($this->site()), '/ru/guide/settings/');
        self::assertSame(['ui-source:src/smart/settings/extra.scss', 'ui-source:src/smart/settings/index.js'], $item['changed_sources']);

        $this->accept('/ru/guide/settings/');
        self::assertSame('current', $this->item($service->report($this->site()), '/ru/guide/settings/')['status']);
        file_put_contents($this->site('content/ru/guide/settings.md'), (string) file_get_contents($this->site('content/ru/guide/settings.md')) . "\nEdited.\n");
        self::assertSame('unverified', $this->item($service->report($this->site()), '/ru/guide/settings/')['status']);
    }

    #[Test]
    public function a_declared_file_that_matches_nothing_is_missing_and_cannot_be_accepted(): void
    {
        $this->project();
        $service = new DocumentationStatusService;
        $this->accept('/ru/guide/settings/');
        unlink($this->tmpPath('ui-source/src/smart/settings/index.js'));
        $item = $this->item($service->report($this->site()), '/ru/guide/settings/');
        self::assertSame('missing', $item['status']);
        self::assertSame(['ui-source:src/smart/settings/index.js'], $item['missing_sources']);
        $this->assertCode('DOCUMENTATION_PAGE_SOURCES_MISSING', fn () => $service->planAccept($this->site(), 'pages', '/ru/guide/settings/', '', 'ai_verified'));

        // A missing root directory reports its files missing with a warning.
        $this->filesystem->deleteDirectory($this->tmpPath('ui-source'));
        $report = $service->report($this->site());
        self::assertSame('missing', $this->item($report, '/ru/guide/settings/')['status']);
        self::assertContains('DOCUMENTATION_PAGE_SOURCES_ROOT_MISSING', array_column($report['diagnostics'], 'code'));
    }

    #[Test]
    public function unbound_pages_are_excluded_with_a_reason_and_plans_go_stale_when_a_source_changes(): void
    {
        $this->project();
        $service = new DocumentationStatusService;
        $this->assertCode('DOCUMENTATION_PAGE_SOURCES_UNBOUND', fn () => $service->planAccept($this->site(), 'pages', '/ru/guide/plain/', '', 'ai_verified'));
        $excluded = $service->planAccept($this->site(), 'pages', '/ru/guide/plain/', '', 'ai_verified', [], 'An overview without code.');
        $service->apply($this->site(), $excluded['plan_id']);
        self::assertSame('excluded', $this->item($service->report($this->site()), '/ru/guide/plain/')['status']);

        $plan = $service->planAccept($this->site(), 'pages', '/ru/guide/settings/', '', 'human_reviewed');
        file_put_contents($this->tmpPath('ui-source/src/smart/settings/index.js'), "changed\n");
        $this->assertCode('DOCUMENTATION_PLAN_STALE', fn () => $service->apply($this->site(), $plan['plan_id']));
        $this->assertCode('DOCUMENTATION_ROUTE_INVALID', fn () => $service->planAccept($this->site(), 'pages', '/ru/guide/settings/', '/ru/guide/plain/', 'ai_verified'));

        // Pages outside the provider's routes are not reported; a deleted
        // accepted page becomes orphan.
        $this->accept('/ru/guide/settings/');
        self::assertSame([], array_values(array_filter($service->report($this->site())['items'], static fn (array $item): bool => $item['key'] === '/ru/about/')));
        unlink($this->site('content/ru/guide/settings.md'));
        self::assertSame('orphan', $this->item($service->report($this->site()), '/ru/guide/settings/')['status']);
    }

    #[Test]
    public function translations_follow_the_source_page_and_a_target_declaration_is_only_a_warning(): void
    {
        $this->project();
        file_put_contents($this->site('content/en/guide/settings.md'), "---\nsources: [ui-source:src/smart/settings/index.js]\n---\n# Settings\n");
        $report = (new DocumentationStatusService)->report($this->site());
        self::assertSame(['/ru/guide/plain/', '/ru/guide/settings/'], array_column($report['items'], 'key'));
        self::assertContains('DOCUMENTATION_PAGE_SOURCES_TRANSLATION_IGNORED', array_column($report['diagnostics'], 'code'));
    }

    #[Test]
    public function strict_sections_fail_status_and_build_only_for_changed_or_missing_pages_under_them(): void
    {
        $this->project(['/guide/']);
        $service = new DocumentationStatusService;
        $report = $service->report($this->site());
        self::assertSame([], $report['strict_sections']['blocking'], 'new and unbound pages only report');
        self::assertSame(0, $this->statusExit());

        $this->accept('/ru/guide/settings/');
        file_put_contents($this->tmpPath('ui-source/src/smart/settings/index.js'), "changed\n");
        $report = $service->report($this->site());
        self::assertSame([['source' => 'pages', 'key' => '/ru/guide/settings/', 'route' => '/ru/guide/settings/', 'status' => 'changed']], $report['strict_sections']['blocking']);
        $this->assertCode('DOCUMENTATION_STRICT_SECTION_BLOCKED', fn () => DocumentationStatusService::assertStrictSections($report));
        self::assertSame(1, $this->statusExit());

        $builder = new PortableSiteBuilder(new Filesystem, new PortableMarkdownRenderer);
        $this->assertCode('DOCUMENTATION_STRICT_SECTION_BLOCKED', fn () => $builder->build($this->site(), $this->tmpPath('build')));

        $this->writeConfig(['/reference/']);
        self::assertSame([], $service->report($this->site())['strict_sections']['blocking']);
        self::assertArrayNotHasKey('strict_sections', $this->projectReportWithout());
    }

    #[Test]
    public function unsafe_declarations_fail_closed(): void
    {
        $this->project();
        $page = $this->site('content/ru/guide/settings.md');
        foreach (['/etc/passwd', 'ui-source:/etc/passwd', 'ui-source:../outside.js', 'ui-source:src/./a.js', 'C:\\x.js', 'ui-source:src/*/a.js'] as $path) {
            file_put_contents($page, "---\nsources: [$path]\n---\n# Settings\n");
            $this->assertCode('FRONT_MATTER_SOURCE_PATH_INVALID', fn () => (new DocumentationStatusService)->report($this->site()));
        }
        file_put_contents($page, "---\nsources: ui-source:src/a.js\n---\n# Settings\n");
        $this->assertCode('FRONT_MATTER_SOURCES_INVALID', fn () => (new DocumentationStatusService)->report($this->site()));

        file_put_contents($page, "---\nsources: [nowhere:src/a.js]\n---\n# Settings\n");
        $this->assertCode('DOCUMENTATION_PAGE_SOURCE_ROOT_UNKNOWN', fn () => (new DocumentationStatusService)->report($this->site()));

        file_put_contents($this->tmpPath('outside.js'), "secret\n");
        symlink($this->tmpPath('outside.js'), $this->tmpPath('ui-source/src/escape.js'));
        file_put_contents($page, "---\nsources: [ui-source:src/escape.js]\n---\n# Settings\n");
        $this->assertCode('DOCUMENTATION_PAGE_SOURCE_UNSAFE', fn () => (new DocumentationStatusService)->report($this->site()));

        symlink($this->tmpPath('ui-source/src/smart/settings/index.js'), $this->tmpPath('ui-source/src/inside.js'));
        file_put_contents($page, "---\nsources: [ui-source:src/inside.js]\n---\n# Settings\n");
        self::assertSame('new', $this->item((new DocumentationStatusService)->report($this->site()), '/ru/guide/settings/')['status']);

        file_put_contents($page, "---\nsources: [ui-source:src/smart]\n---\n# Settings\n");
        $this->assertCode('DOCUMENTATION_PAGE_SOURCE_NOT_A_FILE', fn () => (new DocumentationStatusService)->report($this->site()));
    }

    /** @param list<string> $strict */
    private function project(array $strict = []): void
    {
        $this->createSource([
            'ui-source/src/smart/settings/index.js' => "export const settings = 1;\n",
            'ui-source/src/smart/settings/settings.scss' => ".a{}\n",
            'ui-source/src/smart/settings/theme.scss' => ".b{}\n",
            'site/settings.json' => "{}\n",
            'site/simai-framework.lock.json' => (string) file_get_contents(dirname(__DIR__, 2) . '/stubs/portable/simai-framework.lock.json'),
            'site/content/ru/lang.json' => '{}',
            'site/content/en/lang.json' => '{}',
            'site/content/ru/guide/settings.md' => "---\ntitle: Настройки\nsources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, settings.json]\n---\n# Настройки\n",
            'site/content/en/guide/settings.md' => "# Settings\n",
            'site/content/ru/guide/plain.md' => "# Обзор\n",
            'site/content/ru/about.md' => "# О проекте\n",
        ]);
        $this->writeConfig($strict);
    }

    /** @param list<string> $strict */
    private function writeConfig(array $strict): void
    {
        $tracking = [
            'enabled' => true, 'source_locale' => 'ru', 'mode' => 'report', 'lock_file' => 'documentation.lock.json',
            'sources' => [['id' => 'pages', 'provider' => 'page_sources', 'roots' => ['ui-source' => '../ui-source'], 'routes' => ['/guide/']]],
        ];
        if ($strict !== []) {
            $tracking['strict_sections'] = $strict;
        }
        file_put_contents($this->site('docara.json'), json_encode([
            'schema' => 'docara.site.v1', 'preset' => 'docs', 'framework_lock' => 'simai-framework.lock.json',
            'default_locale' => 'ru', 'locales' => [
                'missing_page_policy' => 'skip',
                'ru' => ['label' => 'Русский', 'direction' => 'ltr', 'content_root' => 'content/ru', 'public_prefix' => 'ru'],
                'en' => ['label' => 'English', 'direction' => 'ltr', 'content_root' => 'content/en', 'public_prefix' => 'en'],
            ],
            'locale_routing' => ['strategy' => 'prefixed', 'root' => 'redirect', 'detect_browser_language' => false],
            'documentation_tracking' => $tracking,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
    }

    /** @return array<string,mixed> */
    private function projectReportWithout(): array
    {
        $this->writeConfig([]);

        return (new DocumentationStatusService)->report($this->site());
    }

    private function site(string $path = ''): string
    {
        return $this->tmpPath('site' . ($path === '' ? '' : '/' . $path));
    }

    private function accept(string $route): void
    {
        $service = new DocumentationStatusService;
        $plan = $service->planAccept($this->site(), 'pages', $route, '', 'ai_verified');
        $service->apply($this->site(), $plan['plan_id']);
    }

    private function statusExit(): int
    {
        $application = new Application;
        $application->addCommand((new DocumentationCommand(new DocumentationStatusService))->setBase($this->site()));
        $tester = new CommandTester($application->find('documentation'));

        return $tester->execute(['action' => 'status', '--json' => true]);
    }

    /** @return array<string,mixed> */
    private function item(array $report, string $key): array
    {
        $items = array_values(array_filter($report['items'], static fn (array $item): bool => $item['key'] === $key));
        self::assertCount(1, $items, $key);

        return $items[0];
    }

    private function assertCode(string $code, callable $callback): void
    {
        try {
            $callback();
            self::fail("Expected [$code].");
        } catch (PortableConfigurationException $exception) {
            self::assertSame($code, $exception->errorCode, $exception->getMessage());
        }
    }
}
