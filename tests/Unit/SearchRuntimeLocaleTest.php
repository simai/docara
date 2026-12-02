<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final class SearchRuntimeLocaleTest extends TestCase
{
    #[Test]
    public function a_mixed_index_with_a_script_subtag_answers_every_page_language(): void
    {
        $index = [
            'schema' => 'docara.search_index.v1',
            'version' => 1,
            'algorithm' => 'docara-prefix-v1',
            'content_sha256' => str_repeat('a', 64),
            'documents' => [
                $this->document('1', 'ru', '/components/button/', 'Кнопка', 'Кнопка запускает действие.'),
                $this->document('2', 'en', '/en/components/button/', 'Button', 'A button starts an action.'),
                $this->document('3', 'zh-Hans', '/zh-Hans/components/button/', '按钮', '按钮组件用于启动操作。'),
                $this->document('4', 'pt-BR', '/pt-BR/components/button/', 'Botão', 'O botão inicia uma ação.'),
            ],
        ];
        $file = tempnam(sys_get_temp_dir(), 'docara-search-');
        file_put_contents($file, json_encode($index, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));

        try {
            self::assertSame(['/zh-Hans/components/button/'], $this->urls($file, 'zh-Hans', '按钮'));
            self::assertSame(['/components/button/'], $this->urls($file, 'ru', 'кнопка'));
            self::assertSame(['/en/components/button/'], $this->urls($file, 'en', 'button'));
            self::assertSame(['/pt-BR/components/button/'], $this->urls($file, 'pt-BR', 'botao'));
        } finally {
            unlink($file);
        }
    }

    /** @return array<string, mixed> */
    private function document(string $id, string $locale, string $url, string $title, string $text): array
    {
        return [
            'id' => str_repeat($id, 64),
            'url' => $url,
            'locale' => $locale,
            'title' => $title,
            'description' => '',
            'trail' => [$title],
            'headings' => [['level' => 1, 'text' => $title]],
            'text' => $text,
        ];
    }

    /** @return list<string> */
    private function urls(string $indexFile, string $lang, string $query): array
    {
        $node = getenv('DOCARA_NODE_BINARY') ?: (new ExecutableFinder)->find('node');
        if (! is_string($node)) {
            self::markTestSkipped('Node.js is not available.');
        }
        $process = new Process([
            $node,
            __DIR__ . '/search-runtime-harness.mjs',
            dirname(__DIR__, 2) . '/resources/portable/search.js',
            $lang,
            $indexFile,
            $query,
        ]);
        $process->mustRun();
        $answer = json_decode($process->getOutput(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('applied', $answer['answer'] ?? null, $process->getOutput());

        return array_column($answer['data']['results'], 'url');
    }
}
