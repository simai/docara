<?php

declare(strict_types=1);

/*
 * Writes the simai-app/1 manifest (.simai/app.json) for a built Docara site.
 *
 * Files whose URL changes when their bytes change are cached for a year:
 * - a content hash or a commit in the path (docara-shell.<sha256>.css,
 *   brand/<sha256>.svg, vendor/docara/icon-subset/<commit>/, the Framework
 *   runtime under vendor/simai-framework/runtime/<commit>/);
 * - a ?docara_v= or ?sf_v= query the build wrote, matched against the exact
 *   values found in this build.
 * Everything else, and every page, keeps the server default.
 *
 * Usage: php scripts/deploy-app-manifest.php <build-dir> [health-path]
 */

$root = rtrim($argv[1] ?? '', '/');
$health = $argv[2] ?? '/ru/';
if ($root === '' || ! is_dir($root)) {
    fwrite(STDERR, "usage: php scripts/deploy-app-manifest.php <build-dir> [health-path]\n");
    exit(2);
}

$year = 'public, max-age=31536000, immutable';
$fallback = 'public, max-age=600';

$docaraValues = [];
$frameworkValues = [];
$docaraPaths = [];
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    if (! preg_match('/\.(?:html|css|js|json)$/', $file->getFilename())) {
        continue;
    }
    $text = (string) file_get_contents($file->getPathname());
    preg_match_all('#(/_docara/[^"\'()\s?]+)\?docara_v=([0-9a-f]{16,})#', $text, $docara, PREG_SET_ORDER);
    foreach ($docara as [, $path, $value]) {
        $docaraValues[$value] = true;
        $docaraPaths[$path] = true;
    }
    preg_match_all('#[?&]sf_v=([A-Za-z0-9._-]+)#', $text, $framework);
    foreach ($framework[1] as $value) {
        $frameworkValues[$value] = true;
    }
}

// One cache rule per location: each versioned area gets its own prefix, and
// a versioned file directly in /_docara/ gets an exact location.
$locations = [];
foreach (array_keys($docaraPaths) as $path) {
    $parts = explode('/', trim($path, '/'));
    if (count($parts) === 2) {
        $locations[$path] = ['path' => $path, 'exact' => true, 'cache' => 'docara-version'];
    } elseif ($parts[1] === 'vendor') {
        $prefix = '/_docara/vendor/' . $parts[2] . '/';
        $locations[$prefix] = ['path' => $prefix, 'cache' => 'docara-version'];
    } else {
        $prefix = '/_docara/' . $parts[1] . '/';
        $locations[$prefix] = ['path' => $prefix, 'cache' => 'docara-version'];
    }
}
if ($frameworkValues !== []) {
    $locations['/_docara/framework-runtime/'] = ['path' => '/_docara/framework-runtime/', 'cache' => 'framework-version'];
}
foreach (['/_docara/vendor/docara/', '/_docara/vendor/simai-framework/'] as $prefix) {
    unset($locations[$prefix]);
}
ksort($locations);
$locations['/_docara/'] = ['path' => '/_docara/', 'cache' => 'content-hash'];

$cache = [
    'content-hash' => [
        'uri' => '^/_docara/(?:.*[./][0-9a-f]{40,64}\.[a-z0-9]+$|vendor/(?:docara/[^/]+|simai-framework/runtime)/[0-9a-f]{40}/)',
        'value' => $year,
        'default' => $fallback,
    ],
];
if ($docaraValues !== []) {
    $values = array_keys($docaraValues);
    sort($values);
    $cache['docara-version'] = ['arg' => 'docara_v', 'values' => $values, 'value' => $year, 'default' => $fallback];
}
if ($frameworkValues !== []) {
    $values = array_keys($frameworkValues);
    sort($values);
    $cache['framework-version'] = ['arg' => 'sf_v', 'values' => $values, 'value' => $year, 'default' => $fallback];
}

$manifest = [
    'schema' => 'simai-app/1',
    'profile' => 'static',
    'health' => ['path' => $health],
    'locations' => array_values($locations),
    'cache' => $cache,
];

@mkdir($root . '/.simai', 0755, true);
file_put_contents(
    $root . '/.simai/app.json',
    json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
);
fwrite(STDOUT, sprintf(
    "app.json: %d locations, %d docara_v and %d sf_v values\n",
    count($locations),
    count($docaraValues),
    count($frameworkValues),
));
