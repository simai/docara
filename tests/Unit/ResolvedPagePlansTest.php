<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\JsonFileStreamException;
use Simai\Docara\Portable\JsonSpan;
use Simai\Docara\PortableSite\ResolvedPagePlans;
use Tests\TestCase;

final class ResolvedPagePlansTest extends TestCase
{
    #[Test]
    public function pages_are_read_one_by_one_and_the_build_is_kept(): void
    {
        $path = $this->write($this->document(3));
        $plans = ResolvedPagePlans::open($path, [['framework', 'shell', 'plans']]);

        $urls = [];
        foreach ($plans->pages() as $index => $record) {
            $urls[$index] = $record['url'];
        }
        $plans->finish();

        self::assertSame(['/page-0/', '/page-1/', '/page-2/'], $urls);
        self::assertSame('list', $plans->pagesKind());
        self::assertSame(3, $plans->pageCount());
        $build = $plans->build();
        self::assertSame('production', $build['purpose']);
        $held = $build['framework']['shell']['plans'];
        self::assertContainsOnlyInstancesOf(JsonSpan::class, $held);
        self::assertSame(['diagnostics' => []], $plans->decode($held['page-1/index.html']));
    }

    #[Test]
    public function the_build_is_decoded_whole_without_held_paths(): void
    {
        $document = $this->document(2);
        $plans = ResolvedPagePlans::open($this->write($document));
        $plans->finish();

        self::assertSame($document['build'], $plans->build());
        self::assertSame(2, $plans->pageCount());
    }

    #[Test]
    public function a_truncated_file_is_refused(): void
    {
        $bytes = CanonicalJson::encodePretty($this->document(3));
        $path = $this->tmpPath('truncated.json');
        file_put_contents($path, substr($bytes, 0, (int) (strlen($bytes) * 0.7)));
        $plans = ResolvedPagePlans::open($path);

        $this->expectException(JsonFileStreamException::class);
        $this->expectExceptionMessageMatches('/Syntax error.*byte \d+/');
        foreach ($plans->pages() as $_) {
            // Pages before the cut are handed over first.
        }
    }

    #[Test]
    public function a_malformed_page_record_is_refused(): void
    {
        $bytes = CanonicalJson::encodePretty($this->document(3));
        $broken = preg_replace('/"url": "\/page-1\/"/', '"url": "/page-1/",', $bytes, 1);
        self::assertNotSame($bytes, $broken);
        self::assertNull(json_decode((string) $broken, true));
        $path = $this->tmpPath('malformed.json');
        file_put_contents($path, $broken);
        $plans = ResolvedPagePlans::open($path);

        try {
            foreach ($plans->pages() as $_) {
            }
            self::fail('A malformed page record was accepted.');
        } catch (JsonFileStreamException $exception) {
            self::assertStringContainsString('Syntax error', $exception->getMessage());
        }
        // finish() reports the same fault again.
        $this->expectException(JsonFileStreamException::class);
        $plans->finish();
    }

    #[Test]
    public function a_wrong_or_missing_schema_is_refused(): void
    {
        foreach ([['schema' => 'docara.resolved_page_plans.v2'], [], ['schema' => null]] as $replacement) {
            $document = $this->document(1);
            unset($document['schema']);
            $plans = ResolvedPagePlans::open($this->write([...$document, ...$replacement]));
            foreach ($plans->pages() as $_) {
            }
            try {
                $plans->finish();
                self::fail('A wrong schema was accepted.');
            } catch (\UnexpectedValueException $exception) {
                self::assertSame(ResolvedPagePlans::UNSUPPORTED_SCHEMA, $exception->getMessage());
            }
        }

        $plans = ResolvedPagePlans::open($this->write([['schema' => ResolvedPagePlans::SCHEMA]]));
        $this->expectExceptionMessage(ResolvedPagePlans::UNSUPPORTED_SCHEMA);
        $plans->finish();
    }

    #[Test]
    public function file_faults_are_reported_before_a_callers_page_fault(): void
    {
        // The schema comes last in the file; a caller that stops at the
        // first page still learns that the file is not a page-plan file.
        $document = $this->document(3);
        $document['schema'] = 'something.else';
        $plans = ResolvedPagePlans::open($this->write($document));
        try {
            foreach ($plans->pages() as $_) {
                throw new \RuntimeException('page fault');
            }
        } catch (\RuntimeException $exception) {
            self::assertSame('page fault', $exception->getMessage());
            try {
                $plans->finish();
                self::fail('The wrong schema was not reported.');
            } catch (\UnexpectedValueException $schemaFault) {
                self::assertSame(ResolvedPagePlans::UNSUPPORTED_SCHEMA, $schemaFault->getMessage());
            }
        }

        $bytes = CanonicalJson::encodePretty($this->document(3));
        $path = $this->tmpPath('late-fault.json');
        file_put_contents($path, preg_replace('/"url": "\/page-2\/"/', '"url": /page-2/', $bytes, 1));
        $plans = ResolvedPagePlans::open($path);
        try {
            foreach ($plans->pages() as $_) {
                throw new \RuntimeException('page fault');
            }
        } catch (\RuntimeException) {
            $this->expectException(JsonFileStreamException::class);
            $plans->finish();
        }
    }

    #[Test]
    public function other_page_shapes_are_reported_not_read(): void
    {
        foreach ([[[], 'list', 0], [['/' => []], 'object', 0], ['pages', 'value', 0]] as [$pages, $kind, $count]) {
            $plans = ResolvedPagePlans::open($this->write([...$this->document(0), 'pages' => $pages]));
            foreach ($plans->pages() as $_) {
                self::fail('A page was handed over.');
            }
            $plans->finish();
            self::assertSame($kind, $plans->pagesKind());
            self::assertSame($count, $plans->pageCount());
        }
        $document = $this->document(0);
        unset($document['pages']);
        $plans = ResolvedPagePlans::open($this->write($document));
        $plans->finish();
        self::assertSame('missing', $plans->pagesKind());
    }

    #[Test]
    public function a_file_larger_than_memory_allows_is_read_in_bounded_memory(): void
    {
        // About 260 MB: 650 pages of 400 KB each, written in the canonical
        // layout without holding the document in memory.
        $path = $this->tmpPath('large.json');
        $handle = fopen($path, 'wb');
        self::assertIsResource($handle);
        $page = static fn (int $index): string => CanonicalJson::encodePretty([
            'component_runtime' => ['asset_plan' => ['head_html' => str_repeat('<script>x()</script>', 20_000)]],
            'output' => "page-$index/index.html",
            'url' => "/page-$index/",
        ]);
        fwrite($handle, "{\n    \"build\": " . rtrim(str_replace("\n", "\n    ", CanonicalJson::encodePretty($this->document(0)['build']))) . ",\n    \"pages\": [\n");
        for ($index = 0; $index < 650; $index++) {
            fwrite($handle, '        ' . rtrim(str_replace("\n", "\n        ", $page($index))) . ($index === 649 ? "\n" : ",\n"));
        }
        fwrite($handle, "    ],\n    \"schema\": \"docara.resolved_page_plans.v1\"\n}\n");
        fclose($handle);
        self::assertGreaterThan(250_000_000, filesize($path));

        memory_reset_peak_usage();
        $before = memory_get_usage();
        $plans = ResolvedPagePlans::open($path);
        $urls = [];
        foreach ($plans->pages() as $record) {
            $urls[] = $record['url'];
        }
        $plans->finish();
        $plans->close();
        $peak = memory_get_peak_usage() - $before;
        unlink($path);

        self::assertCount(650, $urls);
        self::assertSame('/page-649/', $urls[649]);
        self::assertLessThan(64 * 1024 * 1024, $peak, 'Reading used ' . round($peak / 1048576) . ' MB.');
    }

    /** @return array<string, mixed> */
    private function document(int $pages): array
    {
        $records = [];
        $plans = [];
        for ($index = 0; $index < $pages; $index++) {
            $records[] = [
                'output' => "page-$index/index.html",
                'resolved_page_plan' => ['configuration' => ['base_url' => '/', 'locale' => 'en']],
                'title' => "Page $index",
                'url' => "/page-$index/",
            ];
            $plans["page-$index/index.html"] = ['diagnostics' => []];
        }

        return [
            'build' => [
                'framework' => ['lock_sha256' => str_repeat('a', 64), 'shell' => ['mode' => 'production_exact', 'plans' => $plans]],
                'purpose' => 'production',
            ],
            'pages' => $records,
            'schema' => ResolvedPagePlans::SCHEMA,
        ];
    }

    /** @param  array<mixed>  $document */
    private function write(array $document): string
    {
        $path = $this->tmpPath(bin2hex(random_bytes(4)) . '.json');
        $handle = fopen($path, 'wb');
        CanonicalJson::writePretty($handle, $document);
        fclose($handle);

        return $path;
    }
}
