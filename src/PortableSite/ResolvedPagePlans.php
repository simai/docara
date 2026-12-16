<?php

namespace Simai\Docara\PortableSite;

use Simai\Docara\Portable\JsonFileStream;
use Simai\Docara\Portable\JsonFileStreamException;
use Simai\Docara\Portable\JsonSpan;

/**
 * Reads .docara/resolved-page-plans.json one page record at a time.
 *
 * A large site's file runs to gigabytes, more than file_get_contents() reads
 * on macOS and more than fits in memory decoded. The file is read once, front
 * to back: the build record is kept (with the parts named in $holding left in
 * the file, see JsonFileStream::decodeHolding()), and pages() hands over each
 * page record in turn. Whatever the caller does not keep is freed.
 *
 *     $plans = ResolvedPagePlans::open($path);
 *     try {
 *         foreach ($plans->pages() as $index => $record) { ... }
 *     } catch (\Throwable $exception) {
 *         $plans->finish(); // a syntax or schema fault is reported first
 *         throw $exception;
 *     }
 *     $plans->finish();
 *     $build = $plans->build();
 *
 * finish() reads the rest of the file and throws when it is not exactly the
 * JSON json_decode() accepts, or when its schema is not
 * docara.resolved_page_plans.v1. The format is unchanged; see the schemas
 * reference.
 */
final class ResolvedPagePlans
{
    public const SCHEMA = 'docara.resolved_page_plans.v1';

    public const UNSUPPORTED_SCHEMA = 'Resolved page-plan manifest has an unsupported schema.';

    private ?\Generator $reader = null;

    private ?\Throwable $failure = null;

    private bool $finished = false;

    private mixed $schema = null;

    private mixed $build = null;

    private bool $hasBuild = false;

    /** One of missing, list, object or value (a string, number or literal). */
    private string $pagesKind = 'missing';

    private int $pageCount = 0;

    /** @param  list<list<string>>  $holding  build paths to leave in the file */
    private function __construct(
        private readonly JsonFileStream $stream,
        private readonly array $holding,
    ) {}

    /** @param  list<list<string>>  $holding  build paths whose members to leave in the file */
    public static function open(string $path, array $holding = []): self
    {
        return new self(JsonFileStream::open($path), $holding);
    }

    /**
     * Each page record, decoded, in file order. Iterate it once.
     *
     * @return \Generator<int, mixed>
     */
    public function pages(): \Generator
    {
        if ($this->reader !== null) {
            throw new \LogicException('Resolved page plans are read only once.');
        }
        $this->reader = $this->read();

        return $this->reader;
    }

    /**
     * Reads what pages() has not read yet, then throws if the file is not
     * valid JSON or has another schema.
     */
    public function finish(): void
    {
        if (! $this->finished) {
            $this->finished = true;
            $reader = $this->reader ?? $this->pages();
            try {
                // A caller that stopped at a page leaves the reader there.
                if ($reader->valid()) {
                    $reader->next();
                }
                while ($reader->valid()) {
                    $reader->next();
                }
            } catch (\Throwable $exception) {
                $this->failure ??= $exception;
            }
        }
        if ($this->failure !== null) {
            throw $this->failure;
        }
        if ($this->schema !== self::SCHEMA) {
            throw new \UnexpectedValueException(self::UNSUPPORTED_SCHEMA);
        }
    }

    /** The build record; read it after finish(). */
    public function build(): mixed
    {
        return $this->build;
    }

    public function hasBuild(): bool
    {
        return $this->hasBuild;
    }

    /** What "pages" holds: missing, list, object or value. */
    public function pagesKind(): string
    {
        return $this->pagesKind;
    }

    public function pageCount(): int
    {
        return $this->pageCount;
    }

    /** Reads a part of the build record left in the file. */
    public function decode(JsonSpan $span): mixed
    {
        return $this->stream->decodeSpan($span);
    }

    public function close(): void
    {
        $this->stream->close();
    }

    /** @return \Generator<int, mixed> */
    private function read(): \Generator
    {
        try {
            if ($this->stream->kind() !== 'object') {
                $this->stream->skip();
                $this->stream->finish();

                return;
            }
            foreach ($this->stream->members() as $key => $_) {
                if ($key === 'schema') {
                    $this->schema = $this->stream->decode();
                } elseif ($key === 'build') {
                    $this->hasBuild = true;
                    $this->build = $this->stream->decodeHolding($this->holding);
                } elseif ($key === 'pages') {
                    $kind = $this->stream->kind();
                    if ($kind !== 'array') {
                        $this->pagesKind = $kind === 'object' ? 'object' : 'value';

                        continue;
                    }
                    $this->pagesKind = 'list';
                    foreach ($this->stream->items() as $index => $_) {
                        $record = $this->stream->decode();
                        $this->pageCount++;
                        if (! $this->finished) {
                            yield $index => $record;
                        }
                    }
                }
            }
            $this->stream->finish();
        } catch (JsonFileStreamException $exception) {
            $this->failure = $exception;
            throw $exception;
        }
    }
}
