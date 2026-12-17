<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Simai\Docara\Framework\BundledResourceMemo;

final class BundledResourceMemoTest extends TestCase
{
    private string $resources;

    private string $package;

    protected function setUp(): void
    {
        BundledResourceMemo::reset();
        $this->package = dirname(__DIR__, 2) . '/resources';
        $this->resources = sys_get_temp_dir() . '/docara-memo-' . bin2hex(random_bytes(4));
        mkdir($this->resources);
    }

    protected function tearDown(): void
    {
        BundledResourceMemo::reset();
        foreach (glob($this->resources . '/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($this->resources);
    }

    public function test_a_package_resource_is_held_after_it_was_verified_twice(): void
    {
        $path = $this->package . '/portable/search.js';
        $loads = 0;
        $load = static function () use ($path, &$loads): string {
            $loads++;

            return (string) file_get_contents($path);
        };

        $first = BundledResourceMemo::read($this->package, $path, 'utf-8', $load);
        $second = BundledResourceMemo::read($this->package, $path, 'utf-8', $load);
        $third = BundledResourceMemo::read($this->package, $path, 'utf-8', $load);

        self::assertSame(2, $loads);
        self::assertSame($first, $second);
        self::assertSame($first, $third);
    }

    public function test_another_expectation_is_verified_on_its_own(): void
    {
        $path = $this->package . '/portable/search.js';
        $loads = 0;
        $load = static function () use ($path, &$loads): string {
            $loads++;

            return (string) file_get_contents($path);
        };
        BundledResourceMemo::read($this->package, $path, 'utf-8', $load);
        BundledResourceMemo::read($this->package, $path, 'utf-8', $load);
        BundledResourceMemo::read($this->package, $path, 'sha256:' . hash_file('sha256', $path), $load);

        self::assertSame(3, $loads);
    }

    public function test_a_resource_outside_the_package_is_always_read_again(): void
    {
        $path = $this->resources . '/asset.css';
        file_put_contents($path, 'a{}');
        $loads = 0;
        $load = static function () use ($path, &$loads): string {
            $loads++;

            return (string) file_get_contents($path);
        };
        for ($read = 0; $read < 3; $read++) {
            BundledResourceMemo::read($this->resources, $path, 'utf-8', $load);
        }

        self::assertSame(3, $loads);
    }

    public function test_a_failed_verification_is_never_held(): void
    {
        $path = $this->package . '/portable/search.js';
        $load = static function (): string {
            throw new \RuntimeException('HASH_MISMATCH');
        };
        for ($read = 0; $read < 3; $read++) {
            try {
                BundledResourceMemo::read($this->package, $path, 'sha256:' . str_repeat('0', 64), $load);
                self::fail('The failed read was taken from the memo.');
            } catch (\RuntimeException $exception) {
                self::assertSame('HASH_MISMATCH', $exception->getMessage());
            }
        }
    }
}
