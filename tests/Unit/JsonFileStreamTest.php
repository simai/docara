<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Simai\Docara\Portable\JsonFileStream;
use Simai\Docara\Portable\JsonFileStreamException;
use Tests\TestCase;

final class JsonFileStreamTest extends TestCase
{
    /** @return iterable<string, array{string}> */
    public static function documents(): iterable
    {
        $valid = [
            'pretty object' => json_encode(['b' => [1, 2.5, ['x' => null]], 'a' => 'é"\\/', 'c' => true], JSON_PRETTY_PRINT),
            'compact object' => '{"a":{"b":[[],{}],"c":"é\n"},"d":-1.5e3}',
            'empty containers' => " { \"a\" : [ ] , \"b\" : { } }\r\n",
            'scalar root' => ' "text" ',
            'number root' => '42',
            'list root' => '[1,"2",[3],{"4":5}]',
            'numeric keys' => '{"0":"a","1":"b","01":"c"}',
            'nesting at the limit' => str_repeat('[', 511) . str_repeat(']', 511),
        ];
        foreach ($valid as $name => $json) {
            yield 'valid: ' . $name => [$json];
        }
        $invalid = [
            'empty file' => '',
            'whitespace only' => "  \n",
            'truncated object' => '{"a":[1,2',
            'truncated string' => '{"a":"abc',
            'truncated escape' => '{"a":"abc\\',
            'trailing comma in object' => '{"a":1,}',
            'trailing comma in array' => '{"a":[1,]}',
            'missing colon' => '{"a" 1}',
            'missing comma' => '{"a":1 "b":2}',
            'unquoted key' => '{a:1}',
            'single quotes' => "{'a':1}",
            'mismatched brackets' => '{"a":[1}]',
            'extra closing bracket' => '{"a":1}}',
            'trailing data' => '{"a":1} x',
            'two documents' => '{}{}',
            'bad literal' => '{"a":tru}',
            'leading zero' => '{"a":01}',
            'invalid escape' => '{"a":"\\x"}',
            'raw newline in string' => "{\"a\":\"line\nbreak\"}",
            'invalid utf-8' => "{\"a\":\"\xff\"}",
            'byte order mark' => "\xEF\xBB\xBF{}",
            'nesting over the limit' => str_repeat('[', 512) . str_repeat(']', 512),
        ];
        foreach ($invalid as $name => $json) {
            yield 'invalid: ' . $name => [$json];
        }
    }

    #[Test]
    #[DataProvider('documents')]
    public function it_accepts_exactly_what_json_decode_accepts(string $json): void
    {
        $expected = json_decode($json, true);
        $expectedValid = json_last_error() === JSON_ERROR_NONE;
        $path = $this->tmpPath('document.json');
        file_put_contents($path, $json);

        foreach ([1, 2, 3, 7, 1024] as $chunkSize) {
            foreach ([0, 1, 2, 3] as $levels) {
                $stream = JsonFileStream::open($path, $chunkSize);
                try {
                    $actual = $this->walk($stream, $levels);
                    $stream->finish();
                    $valid = true;
                } catch (JsonFileStreamException $exception) {
                    $valid = false;
                    self::assertMatchesRegularExpression('/byte \d+/', $exception->getMessage());
                } finally {
                    $stream->close();
                }
                self::assertSame($expectedValid, $valid, "chunk $chunkSize, levels $levels");
                if ($valid) {
                    self::assertSame($expected, $actual, "chunk $chunkSize, levels $levels");
                }
            }
        }
    }

    #[Test]
    public function duplicate_keys_are_rejected(): void
    {
        $path = $this->tmpPath('duplicate.json');
        file_put_contents($path, '{"a":1,"b":2,"a":3}');
        $stream = JsonFileStream::open($path);

        $this->expectException(JsonFileStreamException::class);
        $this->expectExceptionMessage('duplicate object key "a"');
        foreach ($stream->members() as $_) {
            $stream->decode();
        }
    }

    #[Test]
    public function held_values_are_checked_and_read_back_later(): void
    {
        $document = [
            'build' => ['framework' => ['shell' => ['plans' => ['a.html' => ['x' => 1], 'b.html' => [2, 3]]]], 'purpose' => 'production'],
            'pages' => [['url' => '/']],
        ];
        $path = $this->tmpPath('held.json');
        file_put_contents($path, json_encode($document, JSON_PRETTY_PRINT));
        $stream = JsonFileStream::open($path, 5);
        $value = [];
        foreach ($stream->members() as $key => $_) {
            $value[$key] = $key === 'build'
                ? $stream->decodeHolding([['framework', 'shell', 'plans']])
                : $stream->decode();
        }
        $stream->finish();

        $plans = $value['build']['framework']['shell']['plans'];
        self::assertSame(['a.html', 'b.html'], array_keys($plans));
        self::assertSame(['x' => 1], $stream->decodeSpan($plans['a.html']));
        self::assertSame([2, 3], $stream->decodeSpan($plans['b.html']));
        self::assertSame('production', $value['build']['purpose']);
        self::assertSame([['url' => '/']], $value['pages']);

        file_put_contents($path, '{"build":{"framework":{"shell":{"plans":{"a.html":[1,]}}}}}');
        $broken = JsonFileStream::open($path);
        $this->expectException(JsonFileStreamException::class);
        foreach ($broken->members() as $_) {
            $broken->decodeHolding([['framework', 'shell', 'plans']]);
        }
    }

    #[Test]
    public function a_value_left_partly_read_is_refused(): void
    {
        $path = $this->tmpPath('partial.json');
        file_put_contents($path, '{"a":[1,2,3],"b":4}');
        $stream = JsonFileStream::open($path);

        $this->expectException(\LogicException::class);
        foreach ($stream->members() as $_) {
            foreach ($stream->items() as $_) {
                $stream->decode();

                break;
            }
        }
    }

    private function walk(JsonFileStream $stream, int $levels): mixed
    {
        $kind = $stream->kind();
        if ($levels === 0 || ($kind !== 'object' && $kind !== 'array')) {
            return $stream->decode();
        }
        $value = [];
        if ($kind === 'object') {
            foreach ($stream->members() as $key => $_) {
                $value[$key] = $this->walk($stream, $levels - 1);
            }
        } else {
            foreach ($stream->items() as $_) {
                $value[] = $this->walk($stream, $levels - 1);
            }
        }

        return $value;
    }
}
