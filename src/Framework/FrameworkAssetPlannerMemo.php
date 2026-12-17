<?php

declare(strict_types=1);

namespace Simai\Docara\Framework;

/**
 * What one asset planner works out the same way for every page of a build:
 * the icon catalogue, the cascade layers of core.css, each first-frame
 * stylesheet input and segment, and the plan of a set of components. Kept
 * on the planner, so it lives as long as the build's runtime does, and the
 * pages share one copy of each value (and of its CSS text) instead of making
 * their own.
 *
 * @internal
 */
final class FrameworkAssetPlannerMemo
{
    /** @var array<string, mixed> */
    private array $values = [];

    /**
     * @template T
     *
     * @param  callable(): T  $make
     * @return T
     */
    public function remember(string $key, callable $make): mixed
    {
        if (array_key_exists($key, $this->values)) {
            return $this->values[$key];
        }

        return $this->values[$key] = $make();
    }

    public function get(string $key): mixed
    {
        return $this->values[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->values[$key] = $value;
    }
}
