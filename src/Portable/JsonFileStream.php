<?php

namespace Simai\Docara\Portable;

/**
 * Reads one JSON document from a file front to back in bounded memory.
 *
 * The caller walks the outer structure with members() and items() and takes
 * each value it reaches with decode(), span() or skip(). Only the value being
 * taken is held in memory. Every value is checked by json_decode() itself, and
 * the punctuation between them is checked here, so a document is accepted
 * only when json_decode() would accept it whole (duplicate object keys, which
 * json_decode() silently collapses, are rejected).
 *
 * A file of any size can be read: PHP's file_get_contents() asks macOS for the
 * whole file in one read, which macOS refuses above 2 GiB.
 */
final class JsonFileStream
{
    /** json_decode()'s default nesting limit, which this reader keeps. */
    public const MAX_DEPTH = 512;

    private const CHUNK = 8 * 1024 * 1024;

    private const WHITESPACE = " \t\n\r";

    /** @var resource */
    private $handle;

    private string $buffer = '';

    /** Absolute file offset of $buffer[0]. */
    private int $bufferStart = 0;

    /** Absolute offset of the next byte to parse. */
    private int $position = 0;

    /** Absolute offset the next fread() starts at. */
    private int $readOffset = 0;

    private bool $eof = false;

    /** Bytes from this absolute offset on stay buffered. */
    private int $keepFrom = 0;

    /** Containers the cursor is inside of. */
    private int $nesting = 0;

    /** @param resource $handle */
    private function __construct(
        $handle,
        private readonly string $path,
        private readonly int $chunkSize,
    ) {
        $this->handle = $handle;
    }

    /** @param  int  $chunkSize  bytes read at a time; small values are for tests */
    public static function open(string $path, int $chunkSize = self::CHUNK): self
    {
        if ($chunkSize < 1) {
            throw new \InvalidArgumentException('The chunk size must be positive.');
        }
        $handle = @fopen($path, 'rb');
        if (! is_resource($handle)) {
            throw new \RuntimeException("JSON file [$path] could not be opened.");
        }

        return new self($handle, $path, $chunkSize);
    }

    public function __destruct()
    {
        $this->close();
    }

    public function close(): void
    {
        if (is_resource($this->handle)) {
            fclose($this->handle);
        }
    }

    public function path(): string
    {
        return $this->path;
    }

    /** Absolute offset of the next byte the cursor reads. */
    public function position(): int
    {
        return $this->position;
    }

    public function nesting(): int
    {
        return $this->nesting;
    }

    /**
     * The kind of the value at the cursor: object, array, string, number or
     * literal (true, false, null). An unexpected byte or the end of the file
     * is a syntax error.
     */
    public function kind(): string
    {
        $byte = $this->peek();

        return match (true) {
            $byte === '{' => 'object',
            $byte === '[' => 'array',
            $byte === '"' => 'string',
            $byte === '-' || ($byte >= '0' && $byte <= '9') => 'number',
            $byte === 't' || $byte === 'f' || $byte === 'n' => 'literal',
            default => throw $this->syntaxError($byte === null ? 'unexpected end of the document' : 'expected a value'),
        };
    }

    /**
     * Walks the object at the cursor. Each key is yielded with the cursor at
     * its value; a value the caller leaves untaken is checked and skipped.
     *
     * @return \Generator<string, null>
     */
    public function members(): \Generator
    {
        $this->enter('{');
        $seen = [];
        if ($this->peek() === '}') {
            $this->position++;
            $this->nesting--;

            return;
        }
        while (true) {
            if ($this->peek() !== '"') {
                throw $this->syntaxError('expected an object key');
            }
            $keyStart = $this->position;
            $end = $this->scanEnd($keyStart);
            $key = json_decode($this->slice($keyStart, $end), true, 1);
            if (! is_string($key)) {
                throw $this->syntaxError('invalid object key', $keyStart);
            }
            $this->position = $end;
            if ($this->peek() !== ':') {
                throw $this->syntaxError("expected ':' after the key");
            }
            $this->position++;
            if (isset($seen[$key])) {
                throw $this->syntaxError("duplicate object key \"$key\"", $keyStart);
            }
            $seen[$key] = true;
            $valueStart = $this->valueStart();
            $nesting = $this->nesting;
            yield $key => null;
            $this->afterValue($valueStart, $nesting);
            if ($this->peek() === ',') {
                $this->position++;
                $this->peek();

                continue;
            }
            if ($this->peek() === '}') {
                $this->position++;
                $this->nesting--;

                return;
            }
            throw $this->syntaxError("expected ',' or '}'");
        }
    }

    /**
     * Walks the array at the cursor; see members().
     *
     * @return \Generator<int, null>
     */
    public function items(): \Generator
    {
        $this->enter('[');
        if ($this->peek() === ']') {
            $this->position++;
            $this->nesting--;

            return;
        }
        $index = 0;
        while (true) {
            $valueStart = $this->valueStart();
            $nesting = $this->nesting;
            yield $index++ => null;
            $this->afterValue($valueStart, $nesting);
            if ($this->peek() === ',') {
                $this->position++;

                continue;
            }
            if ($this->peek() === ']') {
                $this->position++;
                $this->nesting--;

                return;
            }
            throw $this->syntaxError("expected ',' or ']'");
        }
    }

    /** Takes the value at the cursor as json_decode($value, true) would. */
    public function decode(): mixed
    {
        $start = $this->valueStart();
        $end = $this->scanEnd($start);
        $value = $this->decodeBytes($this->slice($start, $end), $start, $this->nesting);
        $this->position = $end;
        $this->keepFrom = $end;

        return $value;
    }

    /**
     * Takes the value at the cursor like decode(), but replaces the members
     * of each object at one of $paths (keys below this value) with the
     * JsonSpan of their value. Each such member is still checked now; read it
     * later with decodeSpan().
     *
     * @param  list<list<string>>  $paths
     */
    public function decodeHolding(array $paths): mixed
    {
        if ($paths === [] || $this->kind() !== 'object') {
            return $this->decode();
        }
        if (in_array([], $paths, true)) {
            $held = [];
            foreach ($this->members() as $key => $_) {
                $held[$key] = $this->span();
            }

            return $held;
        }
        $value = [];
        foreach ($this->members() as $key => $_) {
            $below = [];
            foreach ($paths as $path) {
                if (($path[0] ?? null) === $key) {
                    $below[] = array_slice($path, 1);
                }
            }
            $value[$key] = $this->decodeHolding($below);
        }

        return $value;
    }

    /** Checks the value at the cursor and returns where it lies. */
    public function span(): JsonSpan
    {
        $start = $this->valueStart();
        $end = $this->scanEnd($start);
        $this->decodeBytes($this->slice($start, $end), $start, $this->nesting);
        $this->position = $end;
        $this->keepFrom = $end;

        return new JsonSpan($start, $end - $start, $this->nesting);
    }

    /** Checks the value at the cursor and moves past it. */
    public function skip(): void
    {
        $this->span();
    }

    /** Reads a value span() returned earlier; the cursor does not move. */
    public function decodeSpan(JsonSpan $span): mixed
    {
        if (fseek($this->handle, $span->offset) !== 0) {
            throw new \RuntimeException("JSON file [{$this->path}] could not be read again.");
        }
        $bytes = '';
        while (strlen($bytes) < $span->length) {
            $chunk = fread($this->handle, min(self::CHUNK, $span->length - strlen($bytes)));
            if (! is_string($chunk) || $chunk === '') {
                break;
            }
            $bytes .= $chunk;
        }
        if (fseek($this->handle, $this->readOffset) !== 0 || strlen($bytes) !== $span->length) {
            throw new \RuntimeException("JSON file [{$this->path}] changed while it was read.");
        }

        return $this->decodeBytes($bytes, $span->offset, $span->nesting);
    }

    /**
     * Moves the cursor back to a value start it passed (as position() and
     * nesting() reported them), for example after a caller gave up halfway.
     */
    public function rewind(int $position, int $nesting): void
    {
        if ($position >= $this->bufferStart && $position <= $this->bufferStart + strlen($this->buffer)) {
            $this->position = $position;
        } else {
            if (fseek($this->handle, $position) !== 0) {
                throw new \RuntimeException("JSON file [{$this->path}] could not be read again.");
            }
            $this->buffer = '';
            $this->bufferStart = $position;
            $this->readOffset = $position;
            $this->position = $position;
            $this->eof = false;
        }
        $this->keepFrom = $position;
        $this->nesting = $nesting;
    }

    /** Checks that nothing but whitespace follows the document. */
    public function finish(): void
    {
        if ($this->nesting !== 0) {
            throw new \LogicException('The JSON document was not read to its end.');
        }
        if ($this->peek() !== null) {
            throw $this->syntaxError('unexpected data after the document');
        }
    }

    /** Moves to the value at the cursor and returns where it starts. */
    private function valueStart(): int
    {
        if ($this->peek() === null) {
            throw $this->syntaxError('unexpected end of the document');
        }

        return $this->position;
    }

    /** Skips a value the caller left untaken; refuses one left half read. */
    private function afterValue(int $valueStart, int $nesting): void
    {
        if ($this->nesting !== $nesting) {
            throw new \LogicException('A JSON value was left partly read.');
        }
        if ($this->position === $valueStart) {
            $this->skip();
        }
    }

    private function enter(string $bracket): void
    {
        if ($this->peek() !== $bracket) {
            throw $this->syntaxError($bracket === '{' ? 'expected an object' : 'expected an array');
        }
        if ($this->nesting + 2 > self::MAX_DEPTH) {
            throw new JsonFileStreamException('Maximum stack depth exceeded at byte ' . $this->position, JSON_ERROR_DEPTH);
        }
        $this->position++;
        $this->keepFrom = $this->position;
        $this->nesting++;
    }

    /** Skips whitespace and returns the next byte, or null at the end. */
    private function peek(): ?string
    {
        while (true) {
            $index = $this->position - $this->bufferStart;
            $length = strlen($this->buffer);
            if ($index < $length) {
                $index += strspn($this->buffer, self::WHITESPACE, $index);
                $this->position = $this->bufferStart + $index;
                if ($index < $length) {
                    $this->keepFrom = $this->position;

                    return $this->buffer[$index];
                }
            }
            $this->keepFrom = $this->position;
            if (! $this->fill()) {
                return null;
            }
        }
    }

    /**
     * Finds where the value starting at $start ends. Brackets and string
     * quotes are matched here; whether the bytes between are valid JSON is
     * left to json_decode().
     */
    private function scanEnd(int $start): int
    {
        $this->keepFrom = $start;
        $index = $start - $this->bufferStart;
        $first = $this->buffer[$index];
        if ($first !== '{' && $first !== '[' && $first !== '"') {
            // A number or literal: it ends at the first byte that cannot be
            // part of one.
            while (true) {
                $index += strspn($this->buffer, '0123456789+-.eEtrufalsn', $index);
                if ($index < strlen($this->buffer)) {
                    return $this->bufferStart + $index;
                }
                $absolute = $this->bufferStart + $index;
                if (! $this->fill()) {
                    return $absolute;
                }
                $index = $absolute - $this->bufferStart;
            }
        }
        $depth = 0;
        $inString = false;
        while (true) {
            $length = strlen($this->buffer);
            if ($inString) {
                $index += strcspn($this->buffer, '"\\', $index);
                if ($index < $length) {
                    if ($this->buffer[$index] === '\\') {
                        $index += 2;
                        if ($index <= $length) {
                            continue;
                        }
                    } else {
                        $index++;
                        $inString = false;
                        if ($depth === 0) {
                            return $this->bufferStart + $index;
                        }

                        continue;
                    }
                }
            } else {
                $index += strcspn($this->buffer, '"{}[]', $index);
                if ($index < $length) {
                    $byte = $this->buffer[$index++];
                    if ($byte === '"') {
                        $inString = true;
                    } elseif ($byte === '{' || $byte === '[') {
                        $depth++;
                    } elseif (--$depth === 0) {
                        return $this->bufferStart + $index;
                    } elseif ($depth < 0) {
                        throw $this->syntaxError('unbalanced brackets', $start);
                    }

                    continue;
                }
            }
            $absolute = $this->bufferStart + $index;
            if (! $this->fill()) {
                throw $this->syntaxError('unexpected end of the document', $start);
            }
            $index = $absolute - $this->bufferStart;
        }
    }

    private function slice(int $start, int $end): string
    {
        return substr($this->buffer, $start - $this->bufferStart, $end - $start);
    }

    private function decodeBytes(string $bytes, int $offset, int $nesting): mixed
    {
        try {
            return json_decode($bytes, true, self::MAX_DEPTH - $nesting, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new JsonFileStreamException(
                $exception->getMessage() . ' in the value at byte ' . $offset,
                $exception->getCode(),
                $exception,
            );
        }
    }

    /** Appends the next chunk, dropping bytes before $keepFrom. */
    private function fill(): bool
    {
        if ($this->eof) {
            return false;
        }
        $chunk = fread($this->handle, $this->chunkSize);
        if (! is_string($chunk)) {
            throw new \RuntimeException("JSON file [{$this->path}] could not be read.");
        }
        if ($chunk === '') {
            $this->eof = true;

            return false;
        }
        $this->readOffset += strlen($chunk);
        $drop = min($this->keepFrom, $this->position) - $this->bufferStart;
        if ($drop > 0 && $drop >= strlen($this->buffer) / 2) {
            $this->buffer = substr($this->buffer, $drop) . $chunk;
            $this->bufferStart += $drop;
        } else {
            $this->buffer .= $chunk;
        }

        return true;
    }

    private function syntaxError(string $reason, ?int $at = null): JsonFileStreamException
    {
        return new JsonFileStreamException(
            'Syntax error at byte ' . ($at ?? $this->position) . ': ' . $reason,
            JSON_ERROR_SYNTAX,
        );
    }
}
