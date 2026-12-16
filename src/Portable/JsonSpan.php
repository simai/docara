<?php

namespace Simai\Docara\Portable;

/** Where a checked JSON value lies in its file; see JsonFileStream::span(). */
final readonly class JsonSpan
{
    public function __construct(
        public int $offset,
        public int $length,
        /** Containers around the value, for json_decode()'s depth limit. */
        public int $nesting,
    ) {}
}
