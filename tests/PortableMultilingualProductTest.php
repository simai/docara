<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\Test;
use Simai\Docara\File\Filesystem;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\PortableSite\BuildPurpose;
use Simai\Docara\PortableSite\PortableMarkdownRenderer;
use Simai\Docara\PortableSite\PortableSiteBuilder;
use Symfony\Component\Process\Process;

final class PortableMultilingualProductTest extends TestCase
{
    #[Test]
    public function physical_english_ltr_and_arabic_rtl_routes_use_the_same_full_and_single_pipeline(): void
    {
        $this->filesystem->copyDirectory(dirname(__DIR__) . '/stubs/portable', $this->tmp);
        $fixture = __DIR__ . '/fixtures/multilingual-site/content';
        foreach (['en', 'ar'] as $locale) {
            $this->filesystem->copyDirectory($fixture . '/' . $locale, $this->tmpPath('content/' . $locale));
        }
        $site = $this->json($this->tmpPath('docara.json'));
        $site['locales']['en'] = $this->locale('English', 'ltr', 'content/en', 'en');
        $site['locales']['ar'] = $this->locale('العربية', 'rtl', 'content/ar', 'ar');
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));

        $events = [];
        $builder = new PortableSiteBuilder(
            new Filesystem,
            new PortableMarkdownRenderer,
            observer: static function (string $event, string $subject) use (&$events): void {
                $events[] = [$event, $subject];
            },
        );
        $destination = $this->tmpPath('build_product');
        $first = $builder->build($this->tmp, $destination);
        // The root 404.html page adds one file; the banner page folded into the alert page: 41.
        self::assertCount(41, $first);
        self::assertFileExists($destination . '/404.html');
        $firstTree = $this->tree($destination);
        $builder->build($this->tmp, $destination);
        self::assertSame($firstTree, $this->tree($destination));

        foreach ([
            '/en/' => ['content/en/index.md', 'ltr', 'English fixture', 'Open documentation search'],
            '/ar/' => ['content/ar/index.md', 'rtl', 'نموذج عربي', 'فتح البحث في التوثيق'],
        ] as $route => [$owner, $direction, $heading, $searchLabel]) {
            $fullHash = hash_file('sha256', $destination . $route . 'index.html');
            $events = [];
            $result = $builder->build($this->tmp, $destination, $route);
            self::assertSame([['page.build', $owner]], $events);
            self::assertCount(1, $result);
            self::assertSame($fullHash, hash_file('sha256', $destination . $route . 'index.html'));
            $html = (string) file_get_contents($destination . $route . 'index.html');
            self::assertStringContainsString('dir="' . $direction . '"', $html);
            self::assertStringContainsString($heading, $html);
            self::assertStringContainsString($searchLabel, $html);
        }

        $receipt = $this->json($destination . '.docara/resolved-page-plans.json');
        self::assertSame('content/en/lang.json', $receipt['build']['locale_sources']['en']['path']);
        self::assertSame('content/ar/lang.json', $receipt['build']['locale_sources']['ar']['path']);
        self::assertSame('content/en/index.md', collect($receipt['pages'])->firstWhere('url', '/en/')['page_path']);
        self::assertSame('content/ar/index.md', collect($receipt['pages'])->firstWhere('url', '/ar/')['page_path']);

        $verify = new Process([PHP_BINARY, 'scripts/verify-static-build.php', $destination], dirname(__DIR__));
        $verify->run();
        self::assertSame(0, $verify->getExitCode(), $verify->getErrorOutput() . $verify->getOutput());
        self::assertStringContainsString('"broken": []', $verify->getOutput());
    }

    #[Test]
    public function a_page_showing_the_source_text_marks_that_text_with_the_source_language_and_direction(): void
    {
        $this->filesystem->copyDirectory(dirname(__DIR__) . '/stubs/portable', $this->tmp);
        $this->filesystem->deleteDirectory($this->tmpPath('content/ru'));
        $fixture = __DIR__ . '/fixtures/multilingual-site/content';
        $this->filesystem->copyDirectory($fixture . '/en', $this->tmpPath('content/en'));
        // A third-level heading also shows the outline in the mobile contents sheet.
        file_put_contents($this->tmpPath('content/en/index.md'), "\n### Shortcuts\n\nTab moves between controls.\n", FILE_APPEND);
        $this->filesystem->copyDirectory($fixture . '/en', $this->tmpPath('content/ar'));
        copy($fixture . '/ar/lang.json', $this->tmpPath('content/ar/lang.json'));
        file_put_contents($this->tmpPath('content/en/section.json'), "{\"schema\": \"docara.section.v1\", \"title\": \"Docs\"}\n");
        // Every Arabic page shows the English source, so Arabic has nothing to search.
        file_put_contents($this->tmpPath('content/ar/section.json'), "{\"schema\": \"docara.section.v1\", \"title\": \"التوثيق\", \"search\": {\"enabled\": false}}\n");
        $site = $this->json($this->tmpPath('docara.json'));
        $site['content_root'] = 'content/en';
        $site['default_locale'] = 'en';
        $site['locales'] = [
            'missing_page_policy' => 'skip',
            'en' => $this->locale('English', 'ltr', 'content/en', 'en'),
            'ar' => [...$this->locale('العربية', 'rtl', 'content/ar', 'ar'), 'fallbacks' => ['en']],
        ];
        $site['translation_tracking'] = [
            'enabled' => true,
            'source_locale' => 'en',
            'mode' => 'publish-current',
            'lock_file' => 'translations.lock.json',
        ];
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));

        $destination = $this->tmpPath('build_product');
        (new PortableSiteBuilder(new Filesystem, new PortableMarkdownRenderer))->build($this->tmp, $destination);

        $held = (string) file_get_contents($destination . '/ar/index.html');
        // The interface stays in the page locale ...
        self::assertStringContainsString('<html lang="ar" dir="rtl"', $held);
        self::assertMatchesRegularExpression('#<aside data-docara-translation-fallback="[a-z_]+" role="note" lang="ar" dir="rtl"#', $held);
        // ... and the source text, its headings and the outline entries read as English.
        self::assertSame(1, preg_match_all('#<article class="docara-prose[^"]*" lang="en" dir="ltr">#', $held));
        self::assertStringContainsString('English fixture', $held);
        self::assertSame(2, preg_match_all('#<ol (?:id="[^"]+" )?class="sf-contents-list" lang="en" dir="ltr"#', $held));
        self::assertStringContainsString('>Keyboard check</span></a>', $held);
        self::assertStringContainsString('>Shortcuts</span></a>', $held);

        $source = (string) file_get_contents($destination . '/en/index.html');
        self::assertStringNotContainsString('data-docara-translation-fallback', $source);
        self::assertMatchesRegularExpression('#<article class="docara-prose[^"]*">#', $source);
        self::assertDoesNotMatchRegularExpression('#<(article|ol) class="(docara-prose|sf-contents-list)[^"]*" lang=#', $source);
    }

    #[Test]
    public function a_missing_translation_redirects_along_the_fallback_chain_and_an_unpublished_locale_stays_out(): void
    {
        $this->filesystem->copyDirectory(dirname(__DIR__) . '/stubs/portable', $this->tmp);
        // English has every page; Italian only the home page; German is in progress.
        $this->filesystem->copyDirectory($this->tmpPath('content/ru'), $this->tmpPath('content/en'));
        $this->filesystem->ensureDirectoryExists($this->tmpPath('content/it'));
        copy($this->tmpPath('content/ru/index.md'), $this->tmpPath('content/it/index.md'));
        copy($this->tmpPath('content/ru/section.json'), $this->tmpPath('content/it/section.json'));
        copy($this->tmpPath('content/ru/lang.json'), $this->tmpPath('content/it/lang.json'));
        $this->filesystem->copyDirectory($this->tmpPath('content/ru'), $this->tmpPath('content/de'));
        $site = $this->json($this->tmpPath('docara.json'));
        $site['authoring_locale'] = 'ru';
        $site['locales'] = [
            'missing_page_policy' => 'redirect',
            'ru' => $this->standardLocale('Русский', 'content/ru', 'ru'),
            'en' => $this->standardLocale('English', 'content/en', 'en'),
            'it' => $this->standardLocale('Italiano', 'content/it', 'it'),
            'de' => [...$this->standardLocale('Deutsch', 'content/de', 'de'), 'state' => 'in_progress'],
        ];
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));

        $destination = $this->tmpPath('build_product');
        (new PortableSiteBuilder(new Filesystem, new PortableMarkdownRenderer))->build($this->tmp, $destination);

        // Italian has its own home page ...
        self::assertStringContainsString('<html lang="it"', (string) file_get_contents($destination . '/it/index.html'));
        // ... and a page it lacks sends readers to English, the first fallback, in Italian words.
        $missing = (string) file_get_contents($destination . '/it/components/index.html');
        self::assertStringContainsString('<meta http-equiv="refresh" content="0; url=/en/components/">', $missing);
        self::assertStringContainsString('<meta name="robots" content="noindex,follow">', $missing);
        self::assertStringContainsString('<html lang="it"', $missing);
        // German is in progress: no German page; its addresses go to the default locale.
        $german = (string) file_get_contents($destination . '/de/components/index.html');
        self::assertStringContainsString('url=/ru/components/', $german);
        self::assertStringNotContainsString('hreflang="de"', (string) file_get_contents($destination . '/ru/index.html'));
        // Redirects are not pages: never in the sitemap.
        $sitemap = (string) @file_get_contents($destination . '/sitemap.xml');
        self::assertStringNotContainsString('/it/components/', $sitemap);
        self::assertStringNotContainsString('/de/', $sitemap);

        $receipt = $this->json($destination . '.docara/locale-routes.json');
        $kinds = array_count_values(array_column($receipt['redirects'], 'kind'));
        self::assertGreaterThan(0, $kinds['missing_translation'] ?? 0);
        self::assertGreaterThan(0, $kinds['unpublished_locale'] ?? 0);

        $verify = new Process([PHP_BINARY, 'scripts/verify-static-build.php', $destination], dirname(__DIR__));
        $verify->run();
        self::assertSame(0, $verify->getExitCode(), $verify->getErrorOutput() . $verify->getOutput());

        // A preview build shows the German pages.
        $preview = $this->tmpPath('build_preview');
        (new PortableSiteBuilder(new Filesystem, new PortableMarkdownRenderer))->build($this->tmp, $preview, purpose: BuildPurpose::Preview);
        self::assertStringContainsString('<html lang="de"', (string) file_get_contents($preview . '/de/components/index.html'));
    }

    #[Test]
    public function a_missing_translation_shows_the_fallback_page_in_place_under_policy_source(): void
    {
        $this->filesystem->copyDirectory(dirname(__DIR__) . '/stubs/portable', $this->tmp);
        // English has every page; Italian only the home page; German is in progress.
        $this->filesystem->copyDirectory($this->tmpPath('content/ru'), $this->tmpPath('content/en'));
        $this->filesystem->ensureDirectoryExists($this->tmpPath('content/it'));
        copy($this->tmpPath('content/ru/index.md'), $this->tmpPath('content/it/index.md'));
        copy($this->tmpPath('content/ru/section.json'), $this->tmpPath('content/it/section.json'));
        file_put_contents($this->tmpPath('content/it/lang.json'), CanonicalJson::encodePretty([
            'schema' => 'docara.lang.v1',
            'version' => 1,
            'language' => ['fallback_notice' => 'Pagina non ancora tradotta: ecco l’originale ({source}).'],
        ]));
        $this->filesystem->copyDirectory($this->tmpPath('content/ru'), $this->tmpPath('content/de'));
        $site = $this->json($this->tmpPath('docara.json'));
        $site['authoring_locale'] = 'ru';
        $site['site_url'] = 'https://docs.example.test/';
        $site['locales'] = [
            'missing_page_policy' => 'source',
            'ru' => $this->standardLocale('Русский', 'content/ru', 'ru'),
            'en' => $this->standardLocale('English', 'content/en', 'en'),
            'it' => $this->standardLocale('Italiano', 'content/it', 'it'),
            'de' => [...$this->standardLocale('Deutsch', 'content/de', 'de'), 'state' => 'in_progress'],
        ];
        file_put_contents($this->tmpPath('docara.json'), CanonicalJson::encodePretty($site));

        $destination = $this->tmpPath('build_product');
        (new PortableSiteBuilder(new Filesystem, new PortableMarkdownRenderer))->build($this->tmp, $destination);

        $english = (string) file_get_contents($destination . '/en/components/index.html');
        $missing = (string) file_get_contents($destination . '/it/components/index.html');
        // A page, not a redirect: the Italian shell around the English text.
        self::assertStringNotContainsString('http-equiv="refresh"', $missing);
        self::assertStringContainsString('<html lang="it" dir="ltr"', $missing);
        self::assertMatchesRegularExpression('#<article class="docara-prose[^"]*" lang="en">#', $missing);
        self::assertStringContainsString('<meta name="robots" content="noindex">', $missing);
        self::assertStringContainsString('<link rel="canonical" href="https://docs.example.test/en/components/">', $missing);
        self::assertStringNotContainsString('hreflang="it"', $missing);
        // The notice speaks Italian and links the original.
        self::assertStringContainsString('<aside data-docara-translation-fallback="missing" role="note" lang="it" dir="ltr"', $missing);
        self::assertStringContainsString('Pagina non ancora tradotta: ecco l’originale (<a href="/en/components/" hreflang="en" lang="en">English</a>).', $missing);
        preg_match('#<h1[^>]*>(.*?)</h1>#s', $english, $heading);
        self::assertNotEmpty($heading[1] ?? '');
        self::assertStringContainsString($heading[1], $missing);
        // The original neither announces the stand-in nor loses its own canonical.
        self::assertStringNotContainsString('hreflang="it" href="https://docs.example.test/it/components/"', $english);
        self::assertStringContainsString('<link rel="canonical" href="https://docs.example.test/en/components/">', $english);
        // Italian has its own home page, announced as usual.
        self::assertStringNotContainsString('data-docara-translation-fallback', (string) file_get_contents($destination . '/it/index.html'));
        // German is in progress: its addresses still go to the default locale.
        self::assertStringContainsString('url=/ru/components/', (string) file_get_contents($destination . '/de/components/index.html'));

        $sitemap = (string) file_get_contents($destination . '/sitemap.xml');
        self::assertStringContainsString('/en/components/', $sitemap);
        self::assertStringContainsString('/it/', $sitemap);
        self::assertStringNotContainsString('/it/components/', $sitemap);
        $search = (string) json_encode($this->json($destination . '/_docara/search-index.json'), JSON_UNESCAPED_SLASHES);
        self::assertStringContainsString('/en/components/', $search);
        self::assertStringNotContainsString('/it/components/', $search);

        // No redirect for the stand-in; the build receipt names its source.
        $routes = $this->json($destination . '.docara/locale-routes.json');
        self::assertNotContains('missing_translation', array_column($routes['redirects'], 'kind'));
        $receipt = $this->json($destination . '.docara/resolved-page-plans.json');
        $record = collect($receipt['pages'])->firstWhere('url', '/it/components/');
        self::assertSame('content/it/components.md', $record['page_path']);
        self::assertSame('noindex', $record['robots']);
        self::assertSame('missing', $record['translation_fallback']['status']);
        self::assertSame('en', $record['translation_fallback']['source_locale']);
        self::assertSame('content/en/components.md', $record['translation_fallback']['source_path']);

        $verify = new Process([PHP_BINARY, 'scripts/verify-static-build.php', $destination], dirname(__DIR__));
        $verify->run();
        self::assertSame(0, $verify->getExitCode(), $verify->getErrorOutput() . $verify->getOutput());
    }

    /** @return array<string, mixed> */
    private function standardLocale(string $label, string $contentRoot, string $prefix): array
    {
        return [
            'label' => $label,
            'direction' => 'ltr',
            'content_root' => $contentRoot,
            'public_prefix' => $prefix,
        ];
    }

    /** @return array<string, mixed> */
    private function locale(string $label, string $direction, string $contentRoot, string $prefix): array
    {
        return [
            'label' => $label,
            'direction' => $direction,
            'content_root' => $contentRoot,
            'public_prefix' => $prefix,
            'fallbacks' => [],
        ];
    }

    /** @return array<string, mixed> */
    private function json(string $path): array
    {
        return json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
    }

    /** @return array<string, string> */
    private function tree(string $root): array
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
