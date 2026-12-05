<?php

declare(strict_types=1);

namespace Simai\Docara\Framework;

/**
 * Words of the bundled SIMAI Framework release in a page's language, read
 * from its language files (distr/core/lang/<language>/<family>.json). English
 * is built into the Framework's components and has no file, so a language
 * without a file, or a file without the word, gets the English text the
 * caller passes.
 */
final class FrameworkLanguageWords
{
    /** @var array<string, array<string, mixed>|null> */
    private static array $files = [];

    private static ?FrameworkManifestRepository $repository = null;

    public static function word(string $locale, string $family, string $group, string $key, string $english): string
    {
        foreach (self::candidates($locale) as $language) {
            $word = self::file($language, $family)['words'][$group][$key] ?? null;
            if (is_string($word) && $word !== '') {
                return $word;
            }
        }

        return $english;
    }

    /** @return list<string> the Framework's language codes to try, most specific first */
    private static function candidates(string $locale): array
    {
        $code = strtolower(str_replace('_', '-', trim($locale)));
        if (preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/D', $code) !== 1) {
            return [];
        }
        $language = explode('-', $code, 2)[0];

        return array_values(array_unique([$code, $language]));
    }

    /** @return array<string, mixed>|null */
    private static function file(string $language, string $family): ?array
    {
        $path = 'core/lang/' . $language . '/' . $family . '.json';
        if (array_key_exists($path, self::$files)) {
            return self::$files[$path];
        }
        self::$repository ??= FrameworkManifestRepository::bundled(
            FrameworkLock::fromJsonFile(dirname(__DIR__, 2) . '/stubs/portable/simai-framework.lock.json'),
        );
        $decoded = self::$repository->hasRuntimeAsset($path)
            ? json_decode(self::$repository->bundledRuntimeAsset($path), true, 512, JSON_THROW_ON_ERROR)
            : null;

        return self::$files[$path] = is_array($decoded) ? $decoded : null;
    }
}
