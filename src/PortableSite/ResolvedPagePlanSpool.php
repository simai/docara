<?php

declare(strict_types=1);

namespace Simai\Docara\PortableSite;

use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Portable\PrettyJsonFragments;

/**
 * The page records of resolved-page-plans.json, kept on disk while a build
 * runs: each record is encoded once, when its page is final, into a
 * temporary file, and the receipt is assembled from that file at the end.
 * A large site therefore no longer holds every page's resolved plan, asset
 * plan and component runtime in memory until the last page is written.
 *
 * Only small facts stay in memory, in flat maps of scalars (cheap for the
 * cycle collector to walk): where each record lies, its output path and URL,
 * and the Smart assets its declarative pipeline asked for.
 */
final class ResolvedPagePlanSpool
{
    /** The nesting level of a page record in resolved-page-plans.json. */
    public const RECORD_DEPTH = 2;

    /** @var resource */
    private $handle;

    private int $length = 0;

    /** @var array<string, int> */
    private array $offsets = [];

    /** @var array<string, int> */
    private array $lengths = [];

    /** @var array<string, mixed> the record's own output, as written */
    private array $outputs = [];

    /** @var array<string, mixed> the record's own URL, as written */
    private array $urls = [];

    /** @var array<string, string> the string asset keys, joined by NUL */
    private array $pipelineAssets = [];

    /** @var array<string, string> */
    private array $htmlHashesFrom = [];

    /** @var array<string, string> */
    private array $htmlHashesTo = [];

    public function __construct()
    {
        $handle = tmpfile();
        if (! is_resource($handle)) {
            throw new PortableConfigurationException(
                'PORTABLE_DIAGNOSTIC_WRITE_FAILED',
                'The resolved page plans could not be spooled to a temporary file.',
            );
        }
        $this->handle = $handle;
    }

    public function __destruct()
    {
        $this->close();
    }

    /**
     * Keep the record of $url, replacing an earlier one. The record keeps
     * its place among the others, as an array assignment would.
     *
     * @param  array<string, mixed>  $record
     */
    public function put(string $url, array $record): void
    {
        $fragment = CanonicalJson::encodePrettyFragment($record, self::RECORD_DEPTH);
        if (fseek($this->handle, $this->length) !== 0
            || fwrite($this->handle, $fragment) !== strlen($fragment)
        ) {
            throw new PortableConfigurationException(
                'PORTABLE_DIAGNOSTIC_WRITE_FAILED',
                'The resolved page plans could not be spooled to a temporary file.',
            );
        }
        $this->offsets[$url] = $this->length;
        $this->lengths[$url] = strlen($fragment);
        $this->outputs[$url] = is_scalar($record['output'] ?? null) ? $record['output'] : null;
        $this->urls[$url] = is_scalar($record['url'] ?? null) ? $record['url'] : null;
        $this->length += strlen($fragment);
        $assets = $record['declarative_pipeline']['assets'] ?? [];
        $this->pipelineAssets[$url] = is_array($assets)
            ? implode("\0", array_filter($assets, static fn (mixed $asset): bool => is_string($asset) && ! str_contains($asset, "\0")))
            : '';
        unset($this->htmlHashesFrom[$url], $this->htmlHashesTo[$url]);
    }

    public function has(string $url): bool
    {
        return isset($this->offsets[$url]);
    }

    /**
     * The page HTML of $url changed after its record was kept (the shell
     * stylesheets were relinked): its publisher.html_sha256 becomes $to.
     */
    public function replaceHtmlHash(string $url, string $from, string $to): void
    {
        if (! isset($this->offsets[$url])) {
            throw new \LogicException("No spooled page record for [$url].");
        }
        $this->htmlHashesFrom[$url] ??= $from;
        $this->htmlHashesTo[$url] = $to;
    }

    /**
     * The Smart asset keys (strings) of every record's declarative pipeline,
     * record by record in their order.
     *
     * @return list<string>
     */
    public function pipelineAssets(): array
    {
        $assets = [];
        foreach ($this->pipelineAssets as $recordAssets) {
            if ($recordAssets !== '') {
                array_push($assets, ...explode("\0", $recordAssets));
            }
        }

        return $assets;
    }

    /**
     * The output and URL of each record, in the order of $urls, for the
     * performance receipt.
     *
     * @param  list<string>  $urls
     * @return list<array{output:mixed, url:mixed}>
     */
    public function outputs(array $urls): array
    {
        $outputs = [];
        foreach ($urls as $url) {
            $this->assertRecord($url);
            $outputs[] = ['output' => $this->outputs[$url], 'url' => $this->urls[$url]];
        }

        return $outputs;
    }

    /**
     * The records of $urls, in that order, for CanonicalJson::writePretty().
     *
     * @param  list<string>  $urls
     */
    public function fragments(array $urls): PrettyJsonFragments
    {
        foreach ($urls as $url) {
            $this->assertRecord($url);
        }

        return new PrettyJsonFragments(self::RECORD_DEPTH, function () use ($urls): \Generator {
            foreach ($urls as $url) {
                yield $this->fragment($url);
            }
        });
    }

    public function close(): void
    {
        if (is_resource($this->handle)) {
            fclose($this->handle);
        }
    }

    private function fragment(string $url): string
    {
        $this->assertRecord($url);
        $length = $this->lengths[$url];
        if (fseek($this->handle, $this->offsets[$url]) !== 0) {
            throw new PortableConfigurationException(
                'PORTABLE_DIAGNOSTIC_WRITE_FAILED',
                'The spooled resolved page plans could not be read back.',
            );
        }
        $fragment = $length === 0 ? '' : fread($this->handle, $length);
        if (! is_string($fragment) || strlen($fragment) !== $length) {
            throw new PortableConfigurationException(
                'PORTABLE_DIAGNOSTIC_WRITE_FAILED',
                'The spooled resolved page plans could not be read back.',
            );
        }
        if (isset($this->htmlHashesTo[$url])) {
            $fragment = str_replace(
                '"html_sha256": "' . $this->htmlHashesFrom[$url] . '"',
                '"html_sha256": "' . $this->htmlHashesTo[$url] . '"',
                $fragment,
                $count,
            );
            if ($count !== 1) {
                throw new \LogicException("The page record of [$url] does not name its HTML hash once.");
            }
        }

        return $fragment;
    }

    private function assertRecord(string $url): void
    {
        if (! isset($this->offsets[$url])) {
            throw new PortableConfigurationException(
                'PORTABLE_INCREMENTAL_DIAGNOSTICS_INCOMPLETE',
                "The existing build has no diagnostic record for [$url]. Run a full build first.",
            );
        }
    }
}
