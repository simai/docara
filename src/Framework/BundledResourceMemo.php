<?php

declare(strict_types=1);

namespace Simai\Docara\Framework;

/**
 * Keeps the verified bytes of Docara's own bundled resources that a build
 * asks for again and again (core.css, the icon catalogue, manifests), so a
 * page does not re-read and re-hash them.
 *
 * Package resources are immutable for the lifetime of one Docara process
 * (see FrameworkManifestRepository::assertBundledRuntime). A file is kept
 * only after it was read and verified twice with the same file identity
 * (device, inode, size and times), so a resource read once — the full
 * runtime ledger checked at start-up — is never held. A file outside the
 * package's resources (a fixture or project root) is always read afresh.
 */
final class BundledResourceMemo
{
    private const BYTE_BUDGET = 64 * 1024 * 1024;

    private const FILE_LIMIT = 8 * 1024 * 1024;

    /** @var array<string, bool> */
    private static array $packageRoots = [];

    /** @var array<string, array{signature: string, bytes: string|null}> */
    private static array $entries = [];

    private static int $heldBytes = 0;

    /**
     * The verified bytes of $path. $load reads and verifies the file the way
     * the caller always does; it runs unless the same verified file is held.
     *
     * @param  callable(): string  $load
     */
    public static function read(string $resourcesRoot, string $path, string $expectation, callable $load): string
    {
        if (! self::isPackageResources($resourcesRoot)) {
            return $load();
        }
        $signature = self::signature($path);
        $key = $path . "\0" . $expectation;
        $entry = self::$entries[$key] ?? null;
        if ($signature !== null && $entry !== null && $entry['signature'] === $signature && $entry['bytes'] !== null) {
            return $entry['bytes'];
        }
        $bytes = $load();
        if ($signature === null || $signature !== self::signature($path)) {
            return $bytes;
        }
        if ($entry !== null && $entry['signature'] === $signature) {
            if (strlen($bytes) <= self::FILE_LIMIT && self::$heldBytes + strlen($bytes) <= self::BYTE_BUDGET) {
                self::$entries[$key] = ['signature' => $signature, 'bytes' => $bytes];
                self::$heldBytes += strlen($bytes);
            }

            return $bytes;
        }
        if (($entry['bytes'] ?? null) !== null) {
            self::$heldBytes -= strlen($entry['bytes']);
        }
        self::$entries[$key] = ['signature' => $signature, 'bytes' => null];

        return $bytes;
    }

    /** Forget everything held; for tests. */
    public static function reset(): void
    {
        self::$packageRoots = [];
        self::$entries = [];
        self::$heldBytes = 0;
    }

    private static function isPackageResources(string $resourcesRoot): bool
    {
        if (isset(self::$packageRoots[$resourcesRoot])) {
            return self::$packageRoots[$resourcesRoot];
        }
        $package = realpath(dirname(__DIR__, 2) . '/resources');
        $root = realpath($resourcesRoot);

        return self::$packageRoots[$resourcesRoot] = $package !== false && $root === $package;
    }

    private static function signature(string $path): ?string
    {
        clearstatcache(true, $path);
        $stat = @stat($path);
        if (! is_array($stat)) {
            return null;
        }

        return implode(':', [$stat['dev'], $stat['ino'], $stat['size'], $stat['mtime'], $stat['ctime']]);
    }
}
