<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Simai\Docara\Declarative\Rendering\TrustedTemplateRegistry;
use Simai\Docara\Declarative\Rendering\View\PublisherChromeViewModel;
use Simai\Docara\Portable\ConfigurationDefaults;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Portable\SchemaRepository;
use Tests\TestCase;

/** docara.json header.language.trigger: the language picker's button (sf-language trigger). */
final class HeaderLanguageTriggerTest extends TestCase
{
    private const SETTINGS = '<script type="application/json" data-sf-settings>{"items":[{"code":"ru","label":"Русский","href":"/ru/"},{"code":"en","label":"English","href":"/en/"}]}</script></sf-language>';

    #[Test]
    public function the_code_trigger_is_the_picker_as_it_was(): void
    {
        self::assertSame('code', ConfigurationDefaults::value('header.language.trigger'));
        // Byte for byte the element written before the option existed: no
        // trigger attribute, and the code trigger gives way to its code in a
        // short header row.
        self::assertStringContainsString(
            '<sf-language data-docara-language mode="menu" size="1" shrink="code" value="ru" label="Язык">' . self::SETTINGS,
            $this->headerActions('code'),
        );
        self::assertStringContainsString(
            '<sf-language data-docara-language mode="menu" size="1" shrink="code" value="ru" label="Язык">' . self::SETTINGS,
            $this->headerActions(null),
        );
    }

    #[Test]
    public function the_icon_and_name_triggers_name_the_framework_trigger_and_do_not_shrink(): void
    {
        foreach (['icon', 'name'] as $trigger) {
            $html = $this->headerActions($trigger);

            self::assertStringContainsString(
                '<sf-language data-docara-language mode="menu" size="1" trigger="' . $trigger . '" value="ru" label="Язык">' . self::SETTINGS,
                $html,
            );
            // sf-header-site's fit reads only a picker with shrink="code".
            self::assertStringNotContainsString('shrink="code"', $html);
        }
    }

    #[Test]
    public function the_icon_trigger_reserves_a_square_header_control(): void
    {
        $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css');

        self::assertStringContainsString(
            '.sf-site-header-tools>sf-language[data-docara-language][trigger="icon"]:not([data-look]){inline-size:var(--docara-header-control-size);block-size:var(--docara-header-control-size)}',
            $css,
        );
    }

    #[Test]
    public function the_site_schema_accepts_only_the_three_triggers(): void
    {
        $site = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/stubs/portable/docara.json'), true, 512, JSON_THROW_ON_ERROR);
        (new SchemaRepository)->assertValid($site, 'site.schema.json');
        foreach (['code', 'icon', 'name'] as $trigger) {
            (new SchemaRepository)->assertValid([...$site, 'header' => ['language' => ['trigger' => $trigger]]], 'site.schema.json');
        }

        foreach ([
            ['language' => ['trigger' => 'flag']],
            ['language' => ['trigger' => 'Icon']],
            ['language' => ['trigger' => true]],
            ['language' => ['shrink' => 'code']],
            ['search' => true],
        ] as $header) {
            try {
                (new SchemaRepository)->assertValid([...$site, 'header' => $header], 'site.schema.json');
                self::fail('An invalid header setting unexpectedly passed schema validation.');
            } catch (PortableConfigurationException $exception) {
                self::assertSame('SCHEMA_VALIDATION_FAILED', $exception->errorCode);
            }
        }
    }

    private function headerActions(?string $trigger): string
    {
        $arguments = [
            'docs',
            false,
            null,
            null,
            [],
            false,
            [],
            null,
            null,
            ['search.label' => 'Поиск', 'search.open' => 'Открыть поиск', 'language.label' => 'Язык', 'reader.open' => 'Настройки', 'navigation.repository' => 'Репозиторий'],
            [
                ['locale' => 'ru', 'label' => 'Русский', 'url' => '/ru/', 'current' => true],
                ['locale' => 'en', 'label' => 'English', 'url' => '/en/', 'current' => false],
            ],
            false,
            false,
            false,
            false,
            '',
        ];
        $view = $trigger === null
            ? new PublisherChromeViewModel(...$arguments)
            : new PublisherChromeViewModel(...$arguments, languageTrigger: $trigger);

        return (new TrustedTemplateRegistry)->render('publisher.docara.header-actions', ['view' => $view]);
    }
}
