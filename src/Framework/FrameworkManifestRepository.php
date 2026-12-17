<?php

declare(strict_types=1);

namespace Simai\Docara\Framework;

use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\FilesystemPath;
use Simai\Docara\Smart\SmartManifestValidationException;
use Simai\Docara\Smart\SmartManifestValidator;

final readonly class FrameworkManifestRepository
{
    public const PROVIDER_REVISION = '4b055d09926fec4c32f2ae43b2e7e0a6f64d7663';

    /** @var array<string, mixed>|null */
    private ?array $validatedRuntimeManifest;

    /** @var array<string, mixed> */
    private array $effectiveRuntime;

    public function __construct(
        private FrameworkLock $lock,
        private string $resourceRoot,
        private SmartManifestValidator $commonValidator = new SmartManifestValidator,
    ) {
        $this->validatedRuntimeManifest = $this->lock->runtimeProjection() === null
            ? null
            : $this->loadRuntimeManifest();
        $this->assertBundledRuntime();
    }

    public static function bundled(FrameworkLock $lock): self
    {
        $packageRoot = dirname(__DIR__, 2);
        $packageLock = FrameworkLock::fromJsonFile(
            $packageRoot . '/stubs/portable/simai-framework.lock.json',
        );
        $effectiveLock = self::effectiveBundledLock(
            $lock,
            $packageLock,
            $packageRoot . '/resources/framework/runtime-lock.json',
        );

        return new self($effectiveLock, $packageRoot . '/resources/framework');
    }

    private static function effectiveBundledLock(
        FrameworkLock $projectLock,
        FrameworkLock $packageLock,
        string $runtimeLockPath,
    ): FrameworkLock {
        $packageProjection = $packageLock->runtimeProjection();
        $projectProjection = $projectLock->runtimeProjection();
        if (! is_array($packageProjection)
            || ! self::sameRuntimeProjectionSource($packageProjection, $packageLock->runtime())
            || (is_array($projectProjection)
                && ! self::sameRuntimeProjectionSource($projectProjection, $projectLock->runtime()))
        ) {
            return $projectLock;
        }
        $bytes = @file_get_contents($runtimeLockPath);
        try {
            $runtimeLock = is_string($bytes)
                ? json_decode($bytes, true, 512, JSON_THROW_ON_ERROR)
                : null;
        } catch (\JsonException) {
            $runtimeLock = null;
        }
        if ($projectLock->pairId() !== $packageLock->pairId()) {
            if (! self::isSupersededFrameworkLock($projectLock, $runtimeLock)) {
                return $projectLock;
            }
            $data = $packageLock->toArray();
            $documentationSource = $projectLock->runtime()['framework_registry']['documentation_source'] ?? null;
            if (is_array($documentationSource)) {
                $data['runtime']['framework_registry']['documentation_source'] = $documentationSource;
            }

            return FrameworkLock::fromArray($data);
        }
        $admitted = $projectProjection === null
            || CanonicalJson::encode($projectProjection) === CanonicalJson::encode($packageProjection);
        if (! $admitted && is_array($projectProjection)) {
            $compatibility = is_array($runtimeLock)
                ? ($runtimeLock['asset_planner'] ?? null)
                : null;
            $superseded = is_array($compatibility)
                && ($compatibility['schema'] ?? null) === 'simai.framework.asset_planner_compatibility.v1'
                && is_array($compatibility['superseded_runtime_projections'] ?? null)
                && array_is_list($compatibility['superseded_runtime_projections'])
                    ? $compatibility['superseded_runtime_projections']
                    : [];
            foreach ($superseded as $record) {
                if (is_array($record)
                    && array_keys($record) === ['packet_sha256', 'files', 'manifest_sha256']
                    && ($record['packet_sha256'] ?? null) === ($projectProjection['packet_sha256'] ?? null)
                    && ($record['files'] ?? null) === ($projectProjection['files'] ?? null)
                    && ($record['manifest_sha256'] ?? null) === ($projectProjection['manifest']['sha256'] ?? null)
                ) {
                    $admitted = true;
                    break;
                }
            }
        }
        if (! $admitted) {
            return $projectLock;
        }
        $data = $projectLock->toArray();
        $data['runtime_projection'] = $packageProjection;

        $projectTypography = $projectLock->typographyProjection();
        $packageTypography = $packageLock->typographyProjection();
        // The package no longer ships a typography packet: the runtime
        // projection's core.css carries the foundation and its own font faces.
        // A lock that still names a retired edition recorded in
        // superseded_typography_projections takes that foundation instead. Any
        // other pinned packet stays as it is and fails closed, because its
        // bytes are no longer bundled.
        if (is_array($projectTypography)
            && $packageTypography === null
            && self::isSupersededTypography($projectTypography, $runtimeLock)
        ) {
            unset($data['typography_projection']);
        }
        if (is_array($projectTypography)
            && is_array($packageTypography)
            && CanonicalJson::encode($projectTypography) !== CanonicalJson::encode($packageTypography)
        ) {
            $compatibleTypography = false;
            $compatibility = is_array($runtimeLock)
                ? ($runtimeLock['asset_planner'] ?? null)
                : null;
            $superseded = is_array($compatibility)
                && is_array($compatibility['superseded_typography_projections'] ?? null)
                && array_is_list($compatibility['superseded_typography_projections'])
                    ? $compatibility['superseded_typography_projections']
                    : [];
            foreach ($superseded as $record) {
                if (! is_array($record)
                    || array_keys($record) !== ['packet_sha256', 'core_sha256']
                    || ($record['packet_sha256'] ?? null) !== ($projectTypography['packet_sha256'] ?? null)
                    || ($record['core_sha256'] ?? null) !== ($projectTypography['files']['core']['sha256'] ?? null)
                ) {
                    continue;
                }
                $candidate = $projectTypography;
                $candidate['packet_sha256'] = $packageTypography['packet_sha256'];
                $candidate['files']['core']['sha256'] = $packageTypography['files']['core']['sha256'];
                if (CanonicalJson::encode($candidate) === CanonicalJson::encode($packageTypography)) {
                    $compatibleTypography = true;
                    break;
                }
            }
            if ($compatibleTypography) {
                $data['typography_projection'] = $packageTypography;
            }
        }

        return FrameworkLock::fromArray($data);
    }

    /**
     * @param  array<string, mixed>  $typography
     * @param  array<string, mixed>|null  $runtimeLock
     */
    private static function isSupersededTypography(array $typography, ?array $runtimeLock): bool
    {
        $records = $runtimeLock['asset_planner']['superseded_typography_projections'] ?? null;
        if (! is_array($records) || ! array_is_list($records)) {
            return false;
        }
        foreach ($records as $record) {
            if (is_array($record)
                && array_keys($record) === ['packet_sha256', 'core_sha256']
                && ($record['packet_sha256'] ?? null) === ($typography['packet_sha256'] ?? null)
                && ($record['core_sha256'] ?? null) === ($typography['files']['core']['sha256'] ?? null)
            ) {
                return true;
            }
        }

        return false;
    }

    /** @param array<string,mixed>|null $runtimeLock */
    private static function isSupersededFrameworkLock(FrameworkLock $projectLock, ?array $runtimeLock): bool
    {
        $projection = $projectLock->runtimeProjection();
        $records = $runtimeLock['asset_planner']['superseded_framework_locks'] ?? null;
        if (! is_array($projection) || ! is_array($records) || ! array_is_list($records)) {
            return false;
        }
        $runtimeSha256 = hash('sha256', CanonicalJson::encode($projectLock->runtime()));
        foreach ($records as $record) {
            if (is_array($record)
                && array_keys($record) === [
                    'runtime_sha256',
                    'runtime_projection_packet_sha256',
                    'runtime_projection_files',
                    'runtime_projection_manifest_sha256',
                ]
                && ($record['runtime_sha256'] ?? null) === $runtimeSha256
                && ($record['runtime_projection_packet_sha256'] ?? null) === ($projection['packet_sha256'] ?? null)
                && ($record['runtime_projection_files'] ?? null) === ($projection['files'] ?? null)
                && ($record['runtime_projection_manifest_sha256'] ?? null) === ($projection['manifest']['sha256'] ?? null)
            ) {
                return true;
            }
        }

        return false;
    }

    /** @param array<string, mixed> $projection @param array<string, mixed> $runtime */
    private static function sameRuntimeProjectionSource(array $projection, array $runtime): bool
    {
        return ($projection['source']['provider'] ?? null) === 'simai/ui'
            && ($projection['source']['revision'] ?? null) === ($runtime['ui']['commit'] ?? null)
            && ($projection['source']['tree_sha256'] ?? null) === ($runtime['ui']['sha256'] ?? null);
    }

    /** @return array<string, mixed> */
    public function get(string $key): array
    {
        if (! in_array($key, $this->keys(), true)) {
            throw new FrameworkComponentException('FRAMEWORK_COMPONENT_UNSUPPORTED', $key);
        }

        $record = $this->lock->manifest($key);
        if (($record['provider'] ?? null) !== 'larena/ui'
            || ($record['provider_revision'] ?? null) !== self::PROVIDER_REVISION
        ) {
            throw new FrameworkComponentException('FRAMEWORK_MANIFEST_PROVIDER_MISMATCH', $key);
        }

        $relativePath = $this->manifestRelativePath($key);
        $path = $this->resourceRoot . '/' . $relativePath;
        $this->assertTrustedRegularFile(
            $path,
            'FRAMEWORK_MANIFEST_SOURCE_UNSAFE',
            'FRAMEWORK_MANIFEST_MISSING',
            $key,
        );
        $json = @file_get_contents($path);
        if (! is_string($json)) {
            throw new FrameworkComponentException('FRAMEWORK_MANIFEST_MISSING', $key);
        }
        $actualSha = hash('sha256', $json);
        if (! hash_equals((string) $record['sha256'], $actualSha)) {
            throw new FrameworkComponentException('FRAMEWORK_MANIFEST_HASH_MISMATCH', $key);
        }

        try {
            $manifest = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new FrameworkComponentException('FRAMEWORK_MANIFEST_JSON_INVALID', $key);
        }
        if (! is_array($manifest)
            || ($manifest['schema'] ?? null) !== 'larena.ui.smart_manifest.v1'
            || ($manifest['key'] ?? null) !== $key
            || ! is_string($manifest['version'] ?? null)
            || preg_match('/^v?\\d+\\.\\d+\\.\\d+$/D', $manifest['version']) !== 1
            || ($manifest['owner_package'] ?? null) !== 'larena/ui'
            || ($manifest['kind'] ?? null) !== 'smart'
            || ($manifest['props']['type'] ?? null) !== 'object'
            || ($manifest['render']['strategy'] ?? null) !== 'host'
            || ($manifest['render']['renderer'] ?? null) !== 'ui.sf.element'
            || ($manifest['frontend']['runtime'] ?? null) !== 'simai-framework'
            || ! is_string($manifest['frontend']['tag'] ?? null)
            || preg_match('/^sf-[a-z][a-z0-9-]*$/D', $manifest['frontend']['tag']) !== 1
            || ! is_array($manifest['props']['properties'] ?? null)
            || ! is_array($manifest['props']['required'] ?? null)
            || ($manifest['props']['additionalProperties'] ?? null) !== false
            || ! is_array($manifest['presets'] ?? null)
            || ! is_array($manifest['constraints'] ?? null)
            || ! is_array($manifest['assets'] ?? null)
            || ! array_is_list($manifest['assets'])
            || $manifest['assets'] === []
            || ! is_array($manifest['atlas']['example_props'] ?? null)
            || array_is_list($manifest['atlas']['example_props'])
            || ! is_array($manifest['atlas']['controls'] ?? null)
            || ! is_array($manifest['atlas']['readiness'] ?? null)
            || ($manifest['provenance']['reference_status'] ?? null) !== 'source_backed'
        ) {
            throw new FrameworkComponentException('FRAMEWORK_MANIFEST_INVALID', $key);
        }
        try {
            $this->commonValidator->assertValid($key, $manifest);
        } catch (SmartManifestValidationException $exception) {
            throw new FrameworkComponentException('FRAMEWORK_MANIFEST_INVALID', $exception->getMessage());
        }
        if (($manifest['provenance']['upstream_revision'] ?? null)
            !== ($this->lock->runtime()['ui_smart']['commit'] ?? null)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_MANIFEST_UPSTREAM_REVISION_MISMATCH', $key);
        }
        (new FrameworkManifestContract)->assertValid($key, $manifest);
        $componentAsset = 'simai.framework.'
            . str_replace('-', '_', $manifest['frontend']['tag'])
            . '.js';
        $assetKeys = [];
        foreach ($manifest['assets'] as $asset) {
            if (! is_array($asset)
                || ! is_string($asset['key'] ?? null)
                || ! is_string($asset['kind'] ?? null)
                || ! is_bool($asset['critical'] ?? null)
            ) {
                throw new FrameworkComponentException('FRAMEWORK_MANIFEST_INVALID', $key);
            }
            $assetKeys[] = $asset['key'];
        }
        if (! in_array($componentAsset, $assetKeys, true)) {
            throw new FrameworkComponentException('FRAMEWORK_MANIFEST_COMPONENT_ASSET_MISSING', $key);
        }

        return $manifest;
    }

    /** @return list<string> */
    public function keys(): array
    {
        return $this->lock->manifestKeys();
    }

    public function providerRevision(string $key): string
    {
        return (string) $this->lock->manifest($key)['provider_revision'];
    }

    public function manifestReference(string $key): string
    {
        if (! in_array($key, $this->keys(), true)) {
            throw new FrameworkComponentException('FRAMEWORK_COMPONENT_UNSUPPORTED', $key);
        }

        return 'resources/framework/' . $this->manifestRelativePath($key);
    }

    /** @return array<string, mixed> */
    public function runtime(): array
    {
        return $this->effectiveRuntime;
    }

    /**
     * The lock this repository serves: the project lock, or the bundled
     * release's lock when the project lock names a superseded release.
     */
    public function effectiveLock(): FrameworkLock
    {
        return $this->lock;
    }

    public function pairId(): string
    {
        return $this->lock->pairId();
    }

    /** @return array<string, mixed> */
    public function assetProjection(): array
    {
        return $this->lock->assetProjection();
    }

    /** @return array<string, mixed>|null */
    public function dynamicAssetProjection(): ?array
    {
        return $this->lock->dynamicAssetProjection();
    }

    /** @return array<string, mixed>|null */
    public function typographyProjection(): ?array
    {
        return $this->lock->typographyProjection();
    }

    /** @return array<string, array<string, mixed>> */
    public function packageProjections(): array
    {
        return $this->lock->packageProjections();
    }

    /** @return array<string, mixed>|null */
    public function runtimeProjection(): ?array
    {
        return $this->lock->runtimeProjection();
    }

    /** @return array<string, mixed>|null */
    public function iconProjection(): ?array
    {
        return $this->lock->iconProjection();
    }

    /** @return array<string, mixed> */
    public function runtimeManifest(): array
    {
        if ($this->validatedRuntimeManifest === null) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_MANIFEST_NOT_PROJECTED');
        }

        return $this->validatedRuntimeManifest;
    }

    /** @return array<string, mixed> */
    private function loadRuntimeManifest(): array
    {
        $projection = $this->lock->runtimeProjection();
        $record = $projection['manifest'] ?? null;
        if (! is_array($projection)
            || ! is_array($record)
            || ! is_string($record['path'] ?? null)
            || ! is_string($record['sha256'] ?? null)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_MANIFEST_NOT_PROJECTED');
        }
        $resources = dirname($this->resourceRoot);
        $path = $resources . '/' . $record['path'];
        $this->assertTrustedResourceFile(
            $resources,
            $path,
            'FRAMEWORK_RUNTIME_MANIFEST_UNSAFE',
            'FRAMEWORK_RUNTIME_MANIFEST_MISSING',
        );
        $bytes = @file_get_contents($path);
        if (! is_string($bytes) || $bytes === '') {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_MANIFEST_MISSING');
        }
        if (! hash_equals($record['sha256'], hash('sha256', $bytes))) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_MANIFEST_HASH_MISMATCH');
        }
        try {
            $manifest = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_MANIFEST_INVALID');
        }
        if (! is_array($manifest)
            || ($manifest['schema'] ?? null) !== 'docara.framework_runtime_assets.v1'
            || ($manifest['root'] ?? null) !== 'distr'
            || ($manifest['source'] ?? null) !== $projection['source']
            || ($manifest['packet_sha256'] ?? null) !== $projection['packet_sha256']
            || ! is_array($manifest['files'] ?? null)
            || array_is_list($manifest['files'])
            || count($manifest['files']) !== $projection['files']
        ) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_MANIFEST_INVALID');
        }
        foreach ($manifest['files'] as $relativePath => $file) {
            if (! is_string($relativePath)
                || ! $this->isSafeRelativePath($relativePath)
                || ! is_array($file)
                || array_keys($file) !== ['sha256']
                || ! is_string($file['sha256'])
                || preg_match('/^[a-f0-9]{64}$/', $file['sha256']) !== 1
            ) {
                throw new FrameworkComponentException(
                    'FRAMEWORK_RUNTIME_MANIFEST_FILE_INVALID',
                    is_string($relativePath) ? $relativePath : '',
                );
            }
        }

        return $manifest;
    }

    /**
     * The minified twin of a projected runtime stylesheet or script, or the
     * path itself when the release ships none (utility.full.css, a utility
     * script) or the projection predates the twins.
     */
    /** Whether the runtime projection carries this file. */
    public function hasRuntimeAsset(string $relativePath): bool
    {
        $this->assertSafeRelativePath($relativePath);

        return $this->lock->runtimeProjection() !== null
            && is_array($this->runtimeManifest()['files'][$relativePath] ?? null);
    }

    public function runtimeTwin(string $relativePath): string
    {
        $twin = self::minifiedTwinPath($relativePath);

        return $twin !== null && is_array($this->runtimeManifest()['files'][$twin] ?? null)
            ? $twin
            : $relativePath;
    }

    /** The minified twin of a projected Smart entrypoint, or the path itself. */
    public function smartTwin(string $relativePath): string
    {
        $twin = self::minifiedTwinPath($relativePath);
        if ($twin === null) {
            return $relativePath;
        }
        $dynamicProjection = $this->lock->dynamicAssetProjection();

        return is_array($this->lock->assetProjection()['files'][$twin] ?? null)
            || (is_array($dynamicProjection) && is_array($dynamicProjection['files'][$twin] ?? null))
            ? $twin
            : $relativePath;
    }

    /**
     * The release ships a 0-byte minified twin for a component whose script
     * has no code of its own (tags, avatars, kbd). The twin is projected as
     * shipped, because the Loader asks for it; it is the one runtime file that
     * may be empty, and only when the manifest records it empty.
     */
    public static function isEmptyMinifiedTwin(string $relativePath, string $sha256): bool
    {
        return preg_match('/\.min\.(css|js)$/D', $relativePath) === 1
            && hash_equals(hash('sha256', ''), $sha256);
    }

    private static function minifiedTwinPath(string $relativePath): ?string
    {
        if (str_contains($relativePath, '.min.') || preg_match('/\.(css|js)$/D', $relativePath) !== 1) {
            return null;
        }

        return (string) preg_replace('/\.(css|js)$/D', '.min.$1', $relativePath);
    }

    /** @return array{sha256: string} */
    public function runtimeAssetRecord(string $relativePath): array
    {
        $this->assertSafeRelativePath($relativePath);
        $record = $this->runtimeManifest()['files'][$relativePath] ?? null;
        if (! is_array($record) || ! is_string($record['sha256'] ?? null)) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_ASSET_NOT_PROJECTED', $relativePath);
        }

        return $record;
    }

    public function bundledRuntimeAsset(string $relativePath): string
    {
        $this->assertSafeRelativePath($relativePath);
        $projection = $this->lock->runtimeProjection();
        if (! is_array($projection)) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_ASSET_NOT_PROJECTED', $relativePath);
        }
        $record = $this->runtimeAssetRecord($relativePath);
        $revision = $projection['source']['revision'] ?? null;
        if (! is_array($record)
            || ! is_string($record['sha256'] ?? null)
            || ! is_string($revision)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_ASSET_NOT_PROJECTED', $relativePath);
        }

        $resources = dirname($this->resourceRoot);
        $path = $resources . '/portable/vendor/simai-framework/runtime/'
            . $revision . '/distr/' . $relativePath;
        $this->assertTrustedResourceFile(
            $resources,
            $path,
            'FRAMEWORK_RUNTIME_ASSET_UNSAFE',
            'FRAMEWORK_RUNTIME_ASSET_MISSING',
            $relativePath,
        );
        $expected = $record['sha256'];

        return BundledResourceMemo::read($resources, $path, 'sha256:' . $expected, static function () use ($path, $relativePath, $expected): string {
            $bytes = @file_get_contents($path);
            if (! is_string($bytes) || ($bytes === '' && ! self::isEmptyMinifiedTwin($relativePath, $expected))) {
                throw new FrameworkComponentException('FRAMEWORK_RUNTIME_ASSET_MISSING', $relativePath);
            }
            if (! hash_equals($expected, hash('sha256', $bytes))) {
                throw new FrameworkComponentException('FRAMEWORK_RUNTIME_ASSET_HASH_MISMATCH', $relativePath);
            }

            return $bytes;
        });
    }

    public function bundledPortableAsset(string $relativePath): string
    {
        $this->assertSafeRelativePath($relativePath);
        $resources = dirname($this->resourceRoot);
        $path = $resources . '/portable/' . $relativePath;
        $this->assertTrustedResourceFile(
            $resources,
            $path,
            'FRAMEWORK_PORTABLE_ASSET_UNSAFE',
            'FRAMEWORK_PORTABLE_ASSET_MISSING',
            $relativePath,
        );

        return BundledResourceMemo::read($resources, $path, 'utf-8', static function () use ($path, $relativePath): string {
            $bytes = @file_get_contents($path);
            if (! is_string($bytes) || $bytes === '') {
                throw new FrameworkComponentException('FRAMEWORK_PORTABLE_ASSET_MISSING', $relativePath);
            }
            if (preg_match('//u', $bytes) !== 1) {
                throw new FrameworkComponentException('FRAMEWORK_PORTABLE_ASSET_ENCODING_INVALID', $relativePath);
            }

            return $bytes;
        });
    }

    public function bundledPortableBinaryAsset(string $relativePath, string $sha256): string
    {
        $this->assertSafeRelativePath($relativePath);
        if (preg_match('/^[a-f0-9]{64}$/D', $sha256) !== 1) {
            throw new FrameworkComponentException('FRAMEWORK_PORTABLE_ASSET_HASH_INVALID', $relativePath);
        }
        $resources = dirname($this->resourceRoot);
        $path = $resources . '/portable/' . $relativePath;
        $this->assertTrustedResourceFile(
            $resources,
            $path,
            'FRAMEWORK_PORTABLE_ASSET_UNSAFE',
            'FRAMEWORK_PORTABLE_ASSET_MISSING',
            $relativePath,
        );

        return BundledResourceMemo::read($resources, $path, 'sha256:' . $sha256, static function () use ($path, $relativePath, $sha256): string {
            $bytes = @file_get_contents($path);
            if (! is_string($bytes) || $bytes === '') {
                throw new FrameworkComponentException('FRAMEWORK_PORTABLE_ASSET_MISSING', $relativePath);
            }
            if (! hash_equals($sha256, hash('sha256', $bytes))) {
                throw new FrameworkComponentException('FRAMEWORK_PORTABLE_ASSET_HASH_MISMATCH', $relativePath);
            }

            return $bytes;
        });
    }

    public function bundledTypographyAsset(string $key): string
    {
        $projection = $this->lock->typographyProjection();
        $record = $projection['files'][$key] ?? null;
        if (! is_array($record)
            || ! is_string($record['path'] ?? null)
            || ! is_string($record['sha256'] ?? null)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_TYPOGRAPHY_ASSET_NOT_PROJECTED', $key);
        }

        $resources = dirname($this->resourceRoot);
        $path = $resources . '/' . $record['path'];
        if (! file_exists($path) && ! is_link($path)) {
            throw new FrameworkComponentException('FRAMEWORK_TYPOGRAPHY_ASSET_MISSING', $key);
        }
        $stat = @lstat($path);
        $root = realpath($resources);
        $real = realpath($path);
        if (! is_array($stat)
            || is_link($path)
            || (($stat['mode'] ?? 0) & 0170000) !== 0100000
            || ($stat['nlink'] ?? 1) !== 1
            || $root === false
            || $real === false
            || ! FilesystemPath::isWithin($real, $root)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_TYPOGRAPHY_ASSET_UNSAFE', $key);
        }
        $bytes = @file_get_contents($path);
        if (! is_string($bytes) || $bytes === '') {
            throw new FrameworkComponentException('FRAMEWORK_TYPOGRAPHY_ASSET_MISSING', $key);
        }
        if (! hash_equals($record['sha256'], hash('sha256', $bytes))) {
            throw new FrameworkComponentException('FRAMEWORK_TYPOGRAPHY_ASSET_HASH_MISMATCH', $key);
        }

        return $bytes;
    }

    public function bundledIconAsset(string $key): string
    {
        $projection = $this->lock->iconProjection();
        $record = $projection['files'][$key] ?? null;
        if (! is_array($record)
            || ! is_string($record['path'] ?? null)
            || ! is_string($record['sha256'] ?? null)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_ASSET_NOT_PROJECTED', $key);
        }

        $resources = dirname($this->resourceRoot);
        $path = $resources . '/' . $record['path'];
        $this->assertTrustedResourceFile(
            $resources,
            $path,
            'FRAMEWORK_ICON_ASSET_UNSAFE',
            'FRAMEWORK_ICON_ASSET_MISSING',
            $key,
        );
        $bytes = @file_get_contents($path);
        if (! is_string($bytes) || $bytes === '') {
            throw new FrameworkComponentException('FRAMEWORK_ICON_ASSET_MISSING', $key);
        }
        if (! hash_equals($record['sha256'], hash('sha256', $bytes))) {
            throw new FrameworkComponentException('FRAMEWORK_ICON_ASSET_HASH_MISMATCH', $key);
        }

        return $bytes;
    }

    public function bundledAsset(string $relativePath): string
    {
        $this->assertSafeRelativePath($relativePath);
        $projection = $this->lock->assetProjection();
        $record = $projection['files'][$relativePath] ?? null;
        if (! is_array($record)) {
            $dynamicProjection = $this->lock->dynamicAssetProjection();
            $record = is_array($dynamicProjection)
                ? ($dynamicProjection['files'][$relativePath] ?? null)
                : null;
        }
        if (! is_array($record) || ! is_string($record['sha256'] ?? null)) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_NOT_PROJECTED', $relativePath);
        }

        $path = $this->projectedSmartAssetPath($relativePath);
        $this->assertTrustedRegularFile(
            $path,
            'FRAMEWORK_BUNDLED_ASSET_UNSAFE',
            'FRAMEWORK_BUNDLED_ASSET_MISSING',
            $relativePath,
        );
        $expected = $record['sha256'];

        return BundledResourceMemo::read(dirname($this->resourceRoot), $path, 'sha256:' . $expected, static function () use ($path, $relativePath, $expected): string {
            $bytes = @file_get_contents($path);
            if (! is_string($bytes)) {
                throw new FrameworkComponentException('FRAMEWORK_BUNDLED_ASSET_MISSING', $relativePath);
            }
            if (! hash_equals($expected, hash('sha256', $bytes))) {
                throw new FrameworkComponentException('FRAMEWORK_BUNDLED_ASSET_HASH_MISMATCH', $relativePath);
            }

            return $bytes;
        });
    }

    public function bundledDynamicAsset(string $relativePath): string
    {
        $this->assertSafeRelativePath($relativePath);
        $projection = $this->lock->dynamicAssetProjection();
        $record = is_array($projection) ? ($projection['files'][$relativePath] ?? null) : null;
        if (! is_array($record) || ! is_string($record['sha256'] ?? null)) {
            throw new FrameworkComponentException('FRAMEWORK_DYNAMIC_ASSET_NOT_PROJECTED', $relativePath);
        }

        $path = $this->projectedSmartAssetPath($relativePath);
        $this->assertTrustedRegularFile(
            $path,
            'FRAMEWORK_BUNDLED_DYNAMIC_ASSET_UNSAFE',
            'FRAMEWORK_BUNDLED_DYNAMIC_ASSET_MISSING',
            $relativePath,
        );
        $bytes = @file_get_contents($path);
        if (! is_string($bytes)) {
            throw new FrameworkComponentException('FRAMEWORK_BUNDLED_DYNAMIC_ASSET_MISSING', $relativePath);
        }
        if (! hash_equals($record['sha256'], hash('sha256', $bytes))) {
            throw new FrameworkComponentException('FRAMEWORK_BUNDLED_DYNAMIC_ASSET_HASH_MISMATCH', $relativePath);
        }

        return $bytes;
    }

    /**
     * One file of a product component package, read from
     * `runtime-packages/<package>/<revision>/` beside the Smart projection and
     * checked against the lock. A package's bytes are laid there by the site's
     * own materialization; Docara does not ship them.
     */
    public function bundledPackageAsset(string $package, string $relativePath): string
    {
        $this->assertSafeRelativePath($relativePath);
        $projection = $this->lock->packageProjections()[$package] ?? null;
        $record = is_array($projection) ? ($projection['files'][$relativePath] ?? null) : null;
        if (! is_array($record) || ! is_string($record['sha256'] ?? null)) {
            throw new FrameworkComponentException('FRAMEWORK_PACKAGE_ASSET_NOT_PROJECTED', $package . ':' . $relativePath);
        }

        $path = $this->resourceRoot . '/runtime-packages/' . $package . '/'
            . (string) $projection['receipt']['package_source']['revision'] . '/' . $relativePath;
        $this->assertTrustedRegularFile(
            $path,
            'FRAMEWORK_PACKAGE_ASSET_UNSAFE',
            'FRAMEWORK_PACKAGE_ASSET_MISSING',
            $package . ':' . $relativePath,
        );
        $bytes = @file_get_contents($path);
        if (! is_string($bytes)) {
            throw new FrameworkComponentException('FRAMEWORK_PACKAGE_ASSET_MISSING', $package . ':' . $relativePath);
        }
        if (! hash_equals($record['sha256'], hash('sha256', $bytes))) {
            throw new FrameworkComponentException('FRAMEWORK_PACKAGE_ASSET_HASH_MISMATCH', $package . ':' . $relativePath);
        }

        return $bytes;
    }

    private function projectedSmartAssetPath(string $relativePath): string
    {
        $revision = (string) ($this->lock->assetProjection()['source']['revision'] ?? '');
        $versioned = $this->resourceRoot . '/runtime-smart/' . $revision . '/' . $relativePath;

        return is_file($versioned) ? $versioned : $this->resourceRoot . '/assets/' . $relativePath;
    }

    /** @return list<string> */
    public function nonclaims(): array
    {
        return $this->lock->nonclaims();
    }

    private function assertBundledRuntime(): void
    {
        $path = $this->resourceRoot . '/runtime-lock.json';
        $this->assertTrustedRegularFile(
            $path,
            'FRAMEWORK_BUNDLED_RUNTIME_UNSAFE',
            'FRAMEWORK_BUNDLED_RUNTIME_MISSING',
        );
        $json = @file_get_contents($path);
        if (! is_string($json)) {
            throw new FrameworkComponentException('FRAMEWORK_BUNDLED_RUNTIME_MISSING');
        }
        try {
            $runtime = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new FrameworkComponentException('FRAMEWORK_BUNDLED_RUNTIME_INVALID');
        }
        $lockedRuntime = $this->lock->runtime();
        if (! is_array($runtime)
            || CanonicalJson::encode($this->runtimeCompatibilityView($runtime, $lockedRuntime))
                !== CanonicalJson::encode($lockedRuntime)
        ) {
            throw new FrameworkComponentException('FRAMEWORK_RUNTIME_PROJECTION_MISMATCH');
        }
        // The shell loader contract is package-owned metadata. Older project
        // locks may omit it, but after the compatibility view proves that the
        // pinned runtime identity and every supplied field match exactly, the
        // bundled contract is the authoritative effective runtime.
        $this->effectiveRuntime = $runtime;

        // Package resources are immutable for the lifetime of one Docara
        // process. Validate their complete ledgers once, while arbitrary
        // project/fixture roots continue to be checked on every construction.
        // A new build or verify-static invocation starts a new process and
        // therefore revalidates every byte again.
        $packageRoot = realpath(dirname(__DIR__, 2) . '/resources/framework');
        $resourceRoot = realpath($this->resourceRoot);
        $packageVerificationKey = $packageRoot !== false && $resourceRoot === $packageRoot
            ? hash('sha256', CanonicalJson::encode([
                'runtime_lock' => hash('sha256', $json),
                'runtime_projection' => $this->lock->runtimeProjection(),
                'typography_projection' => $this->lock->typographyProjection(),
                'icon_projection' => $this->lock->iconProjection(),
            ]))
            : null;
        static $verifiedPackageResources = [];
        if ($packageVerificationKey !== null && isset($verifiedPackageResources[$packageVerificationKey])) {
            return;
        }

        if ($this->lock->typographyProjection() !== null) {
            foreach (array_keys($this->lock->typographyProjection()['files']) as $key) {
                $this->bundledTypographyAsset($key);
            }
        }
        if ($this->lock->runtimeProjection() !== null) {
            $projection = $this->lock->runtimeProjection();
            $manifest = $this->runtimeManifest();
            $paths = array_keys($manifest['files']);
            sort($paths, SORT_STRING);
            $ledger = '';
            foreach ($paths as $relativePath) {
                $bytes = $this->bundledRuntimeAsset($relativePath);
                $ledger .= hash('sha256', $bytes) . '  ' . $relativePath . "\n";
            }
            if (! hash_equals((string) $projection['packet_sha256'], hash('sha256', $ledger))) {
                throw new FrameworkComponentException('FRAMEWORK_RUNTIME_PACKET_HASH_MISMATCH');
            }
        }
        if ($this->lock->iconProjection() !== null) {
            $projection = $this->lock->iconProjection();
            $ledger = '';
            foreach (['license', 'outlined', 'rounded', 'sharp'] as $key) {
                $record = $projection['files'][$key];
                $bytes = $this->bundledIconAsset($key);
                $ledger .= hash('sha256', $bytes) . '  ' . basename((string) $record['path']) . "\n";
            }
            if (! hash_equals((string) $projection['packet_sha256'], hash('sha256', $ledger))) {
                throw new FrameworkComponentException('FRAMEWORK_ICON_PACKET_HASH_MISMATCH');
            }
        }
        if ($packageVerificationKey !== null) {
            $verifiedPackageResources[$packageVerificationKey] = true;
        }
    }

    /**
     * Older project locks predate the optional package-owned loader metadata.
     * Admit only that exact omission; supplied metadata must still match the
     * bundled contract byte-for-byte.
     *
     * @param  array<string, mixed>  $bundled
     * @param  array<string, mixed>  $locked
     * @return array<string, mixed>
     */
    private function runtimeCompatibilityView(array $bundled, array $locked): array
    {
        unset($bundled['asset_planner']);
        $documentationSource = $locked['framework_registry']['documentation_source'] ?? null;
        if (is_array($documentationSource) && is_array($bundled['framework_registry'] ?? null)) {
            $bundled['framework_registry']['documentation_source'] = $documentationSource;
        }
        if (! array_key_exists('shell', $locked)) {
            unset($bundled['shell']);
        }
        $lockedComponents = $locked['components'] ?? null;
        if (! is_array($lockedComponents) || ! is_array($bundled['components'] ?? null)) {
            return $bundled;
        }
        foreach ($lockedComponents as $tag => $component) {
            if (! is_string($tag)
                || ! is_array($component)
                || array_key_exists('loader', $component)
                || ! is_array($bundled['components'][$tag] ?? null)
            ) {
                continue;
            }
            unset($bundled['components'][$tag]['loader']);
        }

        return $bundled;
    }

    private function assertSafeRelativePath(string $relativePath): void
    {
        if ($relativePath === ''
            || str_starts_with($relativePath, '/')
            || str_contains($relativePath, '\\')
            || str_contains($relativePath, "\0")
        ) {
            throw new FrameworkComponentException('FRAMEWORK_ASSET_PATH_INVALID', $relativePath);
        }
        foreach (explode('/', $relativePath) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                throw new FrameworkComponentException('FRAMEWORK_ASSET_PATH_INVALID', $relativePath);
            }
        }
    }

    private function isSafeRelativePath(string $relativePath): bool
    {
        if ($relativePath === ''
            || str_starts_with($relativePath, '/')
            || str_contains($relativePath, '\\')
            || str_contains($relativePath, "\0")
        ) {
            return false;
        }
        foreach (explode('/', $relativePath) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return false;
            }
        }

        return true;
    }

    private function assertTrustedRegularFile(
        string $path,
        string $unsafeCode,
        string $missingCode,
        string $detail = '',
    ): void {
        $stat = @lstat($path);
        if (! is_array($stat)) {
            throw new FrameworkComponentException($missingCode, $detail);
        }
        $root = realpath($this->resourceRoot);
        $real = realpath($path);
        if (is_link($path)
            || (($stat['mode'] ?? 0) & 0170000) !== 0100000
            || ($stat['nlink'] ?? 1) !== 1
            || $root === false
            || $real === false
            || ! FilesystemPath::isWithin($real, $root)
        ) {
            throw new FrameworkComponentException($unsafeCode, $detail);
        }
    }

    private function assertTrustedResourceFile(
        string $rootPath,
        string $path,
        string $unsafeCode,
        string $missingCode,
        string $detail = '',
    ): void {
        $stat = @lstat($path);
        if (! is_array($stat)) {
            throw new FrameworkComponentException($missingCode, $detail);
        }
        $root = realpath($rootPath);
        $real = realpath($path);
        if (is_link($path)
            || (($stat['mode'] ?? 0) & 0170000) !== 0100000
            || ($stat['nlink'] ?? 1) !== 1
            || $root === false
            || $real === false
            || ! FilesystemPath::isWithin($real, $root)
        ) {
            throw new FrameworkComponentException($unsafeCode, $detail);
        }
    }

    public static function manifestRelativePath(string $key): string
    {
        if (! FrameworkComponentName::isFramework($key)) {
            throw new FrameworkComponentException('FRAMEWORK_COMPONENT_UNSUPPORTED', $key);
        }

        return 'manifests/' . str_replace(['.', '_'], '-', $key) . '.json';
    }
}
