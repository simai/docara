<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\PrettyJsonFragments;

final class CanonicalJsonTest extends TestCase
{
    public function test_streamed_pretty_output_is_byte_identical_to_the_canonical_encoder(): void
    {
        $value = [
            'zeta' => [3, ['beta' => true, 'alpha' => null], 1.0],
            'alpha' => (object) ['delta' => 'Пример', 'beta' => 'a/b'],
            'empty_list' => [],
        ];
        $stream = fopen('php://temp', 'w+b');
        self::assertIsResource($stream);

        CanonicalJson::writePretty($stream, $value);
        rewind($stream);
        $actual = stream_get_contents($stream);
        fclose($stream);

        self::assertSame(CanonicalJson::encodePretty($value), $actual);
    }

    public function test_deep_and_wide_values_are_written_as_the_canonical_encoder_writes_them(): void
    {
        $page = static fn (int $index): array => [
            'url' => "/page-$index/",
            'plan' => ['z' => [1.5, ['b' => (object) [], 'a' => [[['deep' => ['x' => null, 'w' => 'Ünïcode/']]]]]], 'a' => true],
        ];
        $value = [
            'build' => ['framework' => ['shell' => ['plans' => array_map($page, range(0, 99))]]],
            'pages' => array_map($page, range(0, 150)),
            'schema' => 'test',
        ];

        self::assertSame(CanonicalJson::encodePretty($value), $this->written($value));
    }

    public function test_a_map_whose_sorted_keys_read_as_a_list_stays_an_object(): void
    {
        $value = ['level' => ['one' => ['two' => ['three' => ['four' => [1 => 'b', 0 => 'a']]]]]];

        self::assertStringContainsString(
            '"four": {' . "\n" . str_repeat(' ', 24) . '"0": "a",',
            $this->written($value),
        );
    }

    public function test_an_object_other_than_stdclass_is_written_member_by_member_as_before(): void
    {
        $serializable = new class implements \JsonSerializable
        {
            public function jsonSerialize(): array
            {
                return ['b' => 1, 'a' => 2];
            }
        };
        $value = ['a' => ['b' => ['c' => ['d' => ['e' => $serializable]]]]];

        self::assertStringContainsString('"e": {"b":1,"a":2}', $this->written($value));
    }

    public function test_fragments_stand_for_a_list_encoded_beforehand(): void
    {
        $records = [['url' => '/a/', 'x' => [1, 2]], ['url' => '/b/', 'x' => []]];
        $fragments = array_map(
            static fn (array $record): string => CanonicalJson::encodePrettyFragment($record, 2),
            $records,
        );
        $streamed = ['build' => ['n' => 1], 'pages' => new PrettyJsonFragments(2, static fn (): array => $fragments)];
        $empty = ['pages' => new PrettyJsonFragments(2, static fn (): array => [])];

        self::assertSame(
            CanonicalJson::encodePretty(['build' => ['n' => 1], 'pages' => $records]),
            $this->written($streamed),
        );
        self::assertSame(CanonicalJson::encodePretty(['pages' => []]), $this->written($empty));
    }

    public function test_fragments_of_another_depth_are_refused(): void
    {
        $this->expectException(\LogicException::class);

        $this->written(['pages' => new PrettyJsonFragments(3, static fn (): array => ['{}'])]);
    }

    private function written(mixed $value): string
    {
        $stream = fopen('php://temp', 'w+b');
        self::assertIsResource($stream);
        CanonicalJson::writePretty($stream, $value);
        rewind($stream);
        $written = (string) stream_get_contents($stream);
        fclose($stream);

        return $written;
    }
}
