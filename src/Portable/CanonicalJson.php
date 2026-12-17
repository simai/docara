<?php

namespace Simai\Docara\Portable;

final class CanonicalJson
{
    private const FLAGS = JSON_THROW_ON_ERROR
        | JSON_UNESCAPED_SLASHES
        | JSON_UNESCAPED_UNICODE
        | JSON_PRESERVE_ZERO_FRACTION;

    public static function encode(mixed $value): string
    {
        return json_encode(
            self::normalize($value),
            self::FLAGS,
        );
    }

    public static function encodePretty(mixed $value): string
    {
        return json_encode(
            self::normalize($value),
            JSON_THROW_ON_ERROR
                | JSON_PRETTY_PRINT
                | JSON_UNESCAPED_SLASHES
                | JSON_UNESCAPED_UNICODE
                | JSON_PRESERVE_ZERO_FRACTION,
        ) . "\n";
    }

    /**
     * Write the canonical pretty form of $value to $stream: the bytes of
     * encodePretty(), without building the whole document in memory, in
     * large writes. A PrettyJsonFragments value stands for a list whose
     * items were encoded beforehand (encodePrettyFragment()).
     *
     * @param  resource  $stream
     */
    public static function writePretty($stream, mixed $value): void
    {
        if (! is_resource($stream)) {
            throw new \InvalidArgumentException('Canonical JSON output requires a writable stream.');
        }

        $buffer = '';
        self::appendPretty($buffer, $value, 0, $stream, self::MEMBERWISE_DEPTH);
        $buffer .= "\n";
        self::flush($stream, $buffer);
    }

    /**
     * The canonical pretty form of $value as it appears nested $depth levels
     * deep in a pretty document: every line after the first indented by
     * $depth levels, and no trailing newline.
     */
    public static function encodePrettyFragment(mixed $value, int $depth): string
    {
        if ($depth < 0) {
            throw new \InvalidArgumentException('A fragment depth cannot be negative.');
        }
        $buffer = '';
        self::appendPretty($buffer, $value, $depth, null, $depth);

        return $buffer;
    }

    /**
     * In writePretty(), containers shallower than this, or with this many
     * members, are written member by member; anything smaller is encoded by
     * json_encode() in one call, which writes the same bytes. A fragment is
     * encoded whole unless it is that large.
     */
    private const MEMBERWISE_DEPTH = 4;

    private const MEMBERWISE_COUNT = 64;

    private const WRITE_BUFFER_BYTES = 8 * 1024 * 1024;

    /** @param resource|null $stream */
    private static function appendPretty(string &$buffer, mixed $value, int $depth, $stream, int $wholeFrom): void
    {
        if ($depth > 512) {
            throw new \JsonException('Maximum stack depth exceeded');
        }
        if ($value instanceof PrettyJsonFragments) {
            self::appendFragments($buffer, $value, $depth, $stream);

            return;
        }
        if ($value instanceof \stdClass) {
            $value = get_object_vars($value);
            self::appendPrettyObject($buffer, $value, $depth, $stream, $wholeFrom);

            return;
        }
        if (! is_array($value)) {
            $buffer .= json_encode($value, self::FLAGS);

            return;
        }
        if ($depth >= $wholeFrom && count($value) < self::MEMBERWISE_COUNT) {
            $plain = true;
            $normalized = self::normalizePlain($value, $plain);
            if ($plain) {
                $encoded = json_encode($normalized, self::FLAGS | JSON_PRETTY_PRINT, max(1, 512 - $depth));
                $buffer .= $depth === 0 ? $encoded : str_replace("\n", "\n" . str_repeat(' ', $depth * 4), $encoded);
                self::flushWhenFull($stream, $buffer);

                return;
            }
        }
        if (! array_is_list($value)) {
            self::appendPrettyObject($buffer, $value, $depth, $stream, $wholeFrom);

            return;
        }
        if ($value === []) {
            $buffer .= '[]';

            return;
        }

        $buffer .= "[\n";
        $last = count($value) - 1;
        foreach ($value as $index => $item) {
            $buffer .= str_repeat(' ', ($depth + 1) * 4);
            self::appendPretty($buffer, $item, $depth + 1, $stream, $wholeFrom);
            $buffer .= $index === $last ? "\n" : ",\n";
            self::flushWhenFull($stream, $buffer);
        }
        $buffer .= str_repeat(' ', $depth * 4) . ']';
    }

    /**
     * @param  array<string, mixed>  $value
     * @param  resource|null  $stream
     */
    private static function appendPrettyObject(string &$buffer, array $value, int $depth, $stream, int $wholeFrom): void
    {
        if ($value === []) {
            $buffer .= '{}';

            return;
        }
        $keys = array_keys($value);
        sort($keys, SORT_STRING);
        $buffer .= "{\n";
        $last = count($keys) - 1;
        foreach ($keys as $index => $key) {
            $buffer .= str_repeat(' ', ($depth + 1) * 4) . json_encode((string) $key, self::FLAGS) . ': ';
            self::appendPretty($buffer, $value[$key], $depth + 1, $stream, $wholeFrom);
            $buffer .= $index === $last ? "\n" : ",\n";
            self::flushWhenFull($stream, $buffer);
        }
        $buffer .= str_repeat(' ', $depth * 4) . '}';
    }

    /** @param resource|null $stream */
    private static function appendFragments(string &$buffer, PrettyJsonFragments $fragments, int $depth, $stream): void
    {
        if ($fragments->depth !== $depth + 1) {
            throw new \LogicException('Pretty JSON fragments were encoded for another depth.');
        }
        $indent = str_repeat(' ', ($depth + 1) * 4);
        $first = true;
        foreach ($fragments->fragments() as $fragment) {
            $buffer .= ($first ? "[\n" : ",\n") . $indent . $fragment;
            $first = false;
            self::flushWhenFull($stream, $buffer);
        }
        $buffer .= $first ? '[]' : "\n" . str_repeat(' ', $depth * 4) . ']';
    }

    /**
     * The canonical form of a value made of arrays, scalars and stdClass
     * only, for json_encode() to write the bytes writePretty() writes.
     * $plain turns false when the value holds another object, or an array
     * whose sorted keys would read as a list, which are written member by
     * member as before.
     */
    private static function normalizePlain(mixed $value, bool &$plain): mixed
    {
        if ($value instanceof \stdClass) {
            $properties = get_object_vars($value);
            ksort($properties, SORT_STRING);
            $normalized = new \stdClass;
            foreach ($properties as $key => $item) {
                $normalized->{$key} = is_array($item) || is_object($item)
                    ? self::normalizePlain($item, $plain)
                    : $item;
                if (! $plain) {
                    return null;
                }
            }

            return $normalized;
        }
        if (is_object($value)) {
            $plain = false;

            return null;
        }
        if (! is_array($value)) {
            return $value;
        }
        if (! array_is_list($value)) {
            ksort($value, SORT_STRING);
            if (array_is_list($value)) {
                $plain = false;

                return null;
            }
        }
        foreach ($value as $key => $item) {
            if (is_array($item) || is_object($item)) {
                $value[$key] = self::normalizePlain($item, $plain);
                if (! $plain) {
                    return null;
                }
            }
        }

        return $value;
    }

    /** @param resource|null $stream */
    private static function flushWhenFull($stream, string &$buffer): void
    {
        if ($stream !== null && strlen($buffer) >= self::WRITE_BUFFER_BYTES) {
            self::flush($stream, $buffer);
        }
    }

    /** @param resource $stream */
    private static function flush($stream, string &$buffer): void
    {
        if ($buffer === '') {
            return;
        }
        if (fwrite($stream, $buffer) !== strlen($buffer)) {
            throw new \RuntimeException('Canonical JSON output could not be written completely.');
        }
        $buffer = '';
    }

    private static function normalize(mixed $value): mixed
    {
        if ($value instanceof \stdClass) {
            $properties = get_object_vars($value);
            ksort($properties, SORT_STRING);
            $normalized = new \stdClass;

            foreach ($properties as $key => $item) {
                $normalized->{$key} = self::normalize($item);
            }

            return $normalized;
        }

        if (! is_array($value)) {
            return $value;
        }

        if (array_is_list($value)) {
            return array_map(self::normalize(...), $value);
        }

        ksort($value, SORT_STRING);

        foreach ($value as $key => $item) {
            $value[$key] = self::normalize($item);
        }

        return $value;
    }
}
