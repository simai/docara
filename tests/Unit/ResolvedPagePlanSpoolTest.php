<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\PortableSite\ResolvedPagePlanSpool;

final class ResolvedPagePlanSpoolTest extends TestCase
{
    public function test_the_receipt_written_from_the_spool_is_the_one_written_from_memory(): void
    {
        $records = [
            '/a/' => $this->record('/a/', 'a', ['docara.alert']),
            '/b/' => $this->record('/b/', 'b', []),
            '/c/' => $this->record('/c/', 'c', ['docara.tabs', 'docara.alert']),
        ];
        $spool = new ResolvedPagePlanSpool;
        foreach ($records as $url => $record) {
            $spool->put($url, $record);
        }
        // A record kept again keeps its place; the relinked page gets its new hash.
        $records['/a/']['title'] = 'A again';
        $spool->put('/a/', $records['/a/']);
        $spool->replaceHtmlHash('/c/', $records['/c/']['publisher']['html_sha256'], str_repeat('f', 64));
        $records['/c/']['publisher']['html_sha256'] = str_repeat('f', 64);
        $order = ['/c/', '/a/', '/b/'];

        $stream = fopen('php://temp', 'w+b');
        self::assertIsResource($stream);
        CanonicalJson::writePretty($stream, ['build' => ['x' => 1], 'pages' => $spool->fragments($order)]);
        rewind($stream);

        self::assertSame(
            CanonicalJson::encodePretty(['build' => ['x' => 1], 'pages' => array_map(
                static fn (string $url): array => $records[$url],
                $order,
            )]),
            stream_get_contents($stream),
        );
        self::assertSame(['docara.alert', 'docara.tabs', 'docara.alert'], $spool->pipelineAssets());
        self::assertSame(
            [['output' => 'c/index.html', 'url' => '/c/'], ['output' => 'b/index.html', 'url' => '/b/']],
            $spool->outputs(['/c/', '/b/']),
        );
        self::assertTrue($spool->has('/b/'));
        self::assertFalse($spool->has('/d/'));
        $spool->close();
    }

    public function test_a_page_without_a_record_is_refused(): void
    {
        $spool = new ResolvedPagePlanSpool;
        $spool->put('/a/', $this->record('/a/', 'a', []));

        $this->expectException(PortableConfigurationException::class);
        $this->expectExceptionMessage('/missing/');

        $spool->fragments(['/a/', '/missing/']);
    }

    /**
     * @param  list<string>  $assets
     * @return array<string, mixed>
     */
    private function record(string $url, string $name, array $assets): array
    {
        return [
            'url' => $url,
            'output' => $name . '/index.html',
            'title' => strtoupper($name),
            'publisher' => ['id' => 'test', 'html_sha256' => hash('sha256', $name)],
            'declarative_pipeline' => ['assets' => $assets],
            'resolved_page_plan' => ['configuration' => ['locale' => 'en', 'empty' => (object) []]],
            'component_runtime' => ['normalized_calls' => [['html_sha256' => hash('sha256', $name . '-call')]]],
        ];
    }
}
