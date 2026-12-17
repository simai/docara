<?php

declare(strict_types=1);

namespace Simai\Docara\Portable;

/**
 * A list for CanonicalJson::writePretty() whose items were encoded
 * beforehand with CanonicalJson::encodePrettyFragment() at $depth, the
 * nesting level of an item of the list. The items are read when the list is
 * written, so a long list need not be held in memory.
 */
final readonly class PrettyJsonFragments
{
    /** @param \Closure(): iterable<string> $fragments */
    public function __construct(
        public int $depth,
        private \Closure $fragments,
    ) {}

    /** @return iterable<string> */
    public function fragments(): iterable
    {
        return ($this->fragments)();
    }
}
