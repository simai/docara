<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Simai\Docara\PortableSite\DeclarativePortablePagePublisher;
use Simai\Docara\PortableSite\PortableRedirectPublisher;

/**
 * Every built page names the Docara that built it in
 * `<meta name="generator" content="Docara X.Y.Z">`, right after the charset
 * and viewport tags: the page template (documentation pages, landings, the
 * 404 page) and the redirect stubs.
 */
final class GeneratorMetaTest extends TestCase
{
    #[Test]
    public function the_generator_is_docara_and_the_version_file(): void
    {
        $version = trim((string) file_get_contents(dirname(__DIR__, 2) . '/VERSION'));
        self::assertMatchesRegularExpression('/\A[0-9]+\.[0-9]+\.[0-9]+\z/', $version);
        self::assertSame('Docara ' . $version, DeclarativePortablePagePublisher::generator());
    }

    #[Test]
    public function the_page_template_prints_it_after_the_viewport(): void
    {
        $template = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/publisher/templates/page.php');

        self::assertStringContainsString(
            '    <meta charset="utf-8">' . "\n"
            . '    <meta name="viewport" content="width=device-width, initial-scale=1">' . "\n"
            . '    <meta name="generator" content="<?= $view->generator ?>">' . "\n",
            $template,
        );
    }

    #[Test]
    public function a_redirect_stub_carries_it_after_the_viewport(): void
    {
        $html = PortableRedirectPublisher::renderPage(
            ['from' => 'old', 'to' => 'new', 'url' => '/old/', 'target_url' => '/new/', 'output' => 'old/index.html'],
            'en',
            'current',
            ['redirect.title' => 'Page moved', 'redirect.message' => 'The page moved.', 'redirect.link' => 'Open the page'],
            'ltr',
        );

        self::assertStringContainsString(
            '<meta charset="utf-8">' . "\n"
            . '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n"
            . '<meta name="generator" content="' . DeclarativePortablePagePublisher::generator() . '">' . "\n",
            $html,
        );
        self::assertSame(1, substr_count($html, 'name="generator"'));
    }
}
