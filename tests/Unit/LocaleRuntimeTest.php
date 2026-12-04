<?php

declare(strict_types=1);

namespace Tests\Unit;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Simai\Docara\I18n\ContentLanguageRepository;
use Simai\Docara\I18n\LocaleInternalLinkProjector;
use Simai\Docara\I18n\LocaleRegistry;
use Simai\Docara\I18n\LocaleRoutingPolicy;
use Simai\Docara\I18n\LocaleTag;
use Simai\Docara\I18n\LocaleUrlProjector;
use Simai\Docara\I18n\Translator;
use Simai\Docara\I18n\UiCopy;
use Simai\Docara\Portable\PortableConfigurationException;
use Simai\Docara\Portable\SchemaRepository;

final class LocaleRuntimeTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir() . '/docara-i18n-' . bin2hex(random_bytes(8));
        mkdir($this->root, 0777, true);
    }

    protected function tearDown(): void
    {
        if (! is_dir($this->root)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->root, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($iterator as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
        rmdir($this->root);
    }

    public function test_it_canonicalizes_well_formed_bcp_47_tags_without_a_language_allowlist(): void
    {
        self::assertSame('ru', LocaleTag::from('RU')->value());
        self::assertSame('en', LocaleTag::from('en')->value());
        self::assertSame('ar', LocaleTag::from('ar')->value());
        self::assertSame('zh-Hans', LocaleTag::from('zh-hans')->value());
        self::assertSame('fr-CA', LocaleTag::from('fr-ca')->value());
        self::assertSame('sr-Latn-RS', LocaleTag::from('sr-latn-rs')->value());
        self::assertSame('de-CH-1901', LocaleTag::from('de-ch-1901')->value());
        self::assertSame('sl-rozaj-biske-1994', LocaleTag::from('SL-ROZAJ-BISKE-1994')->value());
        self::assertSame('en-u-ca-gregory', LocaleTag::from('EN-u-CA-GREGORY')->value());
        self::assertSame(
            'zh-CN-a-myext-x-private',
            LocaleTag::from('ZH-cn-A-MYEXT-X-PRIVATE')->value(),
        );

        self::assertFalse(LocaleTag::isWellFormed('pt_BR'));
        self::assertFalse(LocaleTag::isWellFormed('../ru'));
        self::assertFalse(LocaleTag::isWellFormed('en--US'));
    }

    public function test_site_schema_accepts_a_dynamic_five_locale_registry_and_rejects_invalid_keys(): void
    {
        $site = $this->site();
        (new SchemaRepository)->assertValid($site, 'site.schema.json');

        $site['locales']['zh_Hans'] = $site['locales']['zh-Hans'];
        unset($site['locales']['zh-Hans']);

        $this->expectException(PortableConfigurationException::class);
        $this->expectExceptionMessage('SCHEMA_VALIDATION_FAILED');
        (new SchemaRepository)->assertValid($site, 'site.schema.json');
    }

    public function test_registry_preserves_arbitrary_locales_directions_roots_prefixes_and_fallback_order(): void
    {
        $registry = LocaleRegistry::fromSite($this->site());

        self::assertSame('ru', $registry->default()->tag->value());
        self::assertSame('rtl', $registry->get('ar')->direction);
        self::assertSame('content/zh-Hans', $registry->get('zh-hans')->contentRoot);
        self::assertSame('fr-ca', $registry->get('fr-CA')->publicPrefix);
        self::assertSame(
            ['fr-CA', 'fr', 'en'],
            array_map(static fn ($locale): string => $locale->tag->value(), $registry->fallbackChain('fr-ca')),
        );
        self::assertCount(6, $registry->all());
    }

    public function test_authoring_locale_gives_the_standard_fallback_chain_and_state_hides_unpublished_locales(): void
    {
        $site = $this->site();
        foreach (array_keys($site['locales']) as $tag) {
            if (is_array($site['locales'][$tag])) {
                unset($site['locales'][$tag]['fallbacks']);
            }
        }
        $site['authoring_locale'] = 'ru';
        $site['locales']['ar']['state'] = 'in_progress';
        $site['locales']['fr']['state'] = 'planned';
        $registry = LocaleRegistry::fromSite($site);
        $chain = static fn (string $tag): array => array_map(static fn ($locale): string => $locale->tag->value(), $registry->fallbackChain($tag));

        // Requested, then English, then the authoring language.
        self::assertSame(['zh-Hans', 'en', 'ru'], $chain('zh-hans'));
        self::assertSame(['en', 'ru'], $chain('en'));
        self::assertSame(['ru'], $chain('ru'));
        self::assertSame('ru', $registry->authoring()?->tag->value());
        self::assertSame(['ar', 'fr'], array_map(static fn ($locale): string => $locale->tag->value(), $registry->withheld(false)));
        self::assertSame(['fr'], array_map(static fn ($locale): string => $locale->tag->value(), $registry->withheld(true)));

        $visible = LocaleRegistry::fromSite(LocaleRegistry::visibleSite($site, false));
        self::assertArrayNotHasKey('ar', $visible->all());
        self::assertArrayNotHasKey('fr', $visible->all());
        self::assertArrayHasKey('ar', LocaleRegistry::fromSite(LocaleRegistry::visibleSite($site, true))->all());

        $site['locales']['ru']['state'] = 'planned';
        $this->assertConfigurationError('DEFAULT_LOCALE_NOT_PUBLISHED', fn () => LocaleRegistry::fromSite($site));
        $site['locales']['ru']['state'] = 'hidden';
        $this->assertConfigurationError('LOCALE_STATE_INVALID', fn () => LocaleRegistry::fromSite($site));
    }

    public function test_registry_fails_closed_for_missing_fallbacks_cycles_and_duplicate_prefixes(): void
    {
        $site = $this->site();
        $site['locales']['fr']['fallbacks'] = ['fr-CA'];
        $this->assertConfigurationError('LOCALE_FALLBACK_CYCLE', fn () => LocaleRegistry::fromSite($site));

        $site = $this->site();
        $site['locales']['ar']['fallbacks'] = ['fa'];
        $this->assertConfigurationError('LOCALE_FALLBACK_NOT_CONFIGURED', fn () => LocaleRegistry::fromSite($site));

        $site = $this->site();
        $site['locales']['ar']['public_prefix'] = 'en';
        $this->assertConfigurationError('LOCALE_PUBLIC_PREFIX_DUPLICATE', fn () => LocaleRegistry::fromSite($site));
    }

    public function test_symmetric_routing_requires_explicit_prefixes_and_projects_one_canonical_route_shape(): void
    {
        $site = $this->site();
        $site['locales']['ru']['public_prefix'] = 'ru';
        $site['locale_routing'] = [
            'strategy' => 'prefixed',
            'root' => 'redirect',
            'detect_browser_language' => false,
            'legacy_unprefixed_redirects' => true,
        ];
        $registry = LocaleRegistry::fromSite($site);
        $policy = LocaleRoutingPolicy::fromSite($site, $registry);
        $projector = new LocaleUrlProjector('/docs/', $registry, $policy);

        self::assertTrue($policy->isSymmetric());
        self::assertSame('/docs/', $projector->rootUrl());
        self::assertSame('/docs/ru/', $projector->defaultLocaleUrl());
        self::assertSame(
            ['url' => '/docs/ru/guide/install/', 'output' => 'ru/guide/install/index.html'],
            $projector->page('ru', 'guide/install'),
        );
        self::assertSame('/docs/guide/install/', $projector->unprefixed('ru', '/docs/ru/guide/install/'));
        self::assertSame('ar/components/index.html', $projector->output('ar', 'components/index.html'));
    }

    public function test_internal_link_projector_localizes_only_known_document_links(): void
    {
        $projector = new LocaleInternalLinkProjector([
            '/' => '/ru/',
            '/guide/' => '/ru/guide/',
            '/guide' => '/ru/guide',
        ]);
        $html = <<<'HTML'
<a href="/">Home</a>
<a class="current" href="/guide/">Guide</a>
<a href="/guide#install">Install</a>
<a href="https://example.com/guide/">External</a>
<a href="#local">Local anchor</a>
<link rel="canonical" href="/guide/">
HTML;

        $localized = $projector->project($html);

        self::assertStringContainsString('<a href="/ru/">Home</a>', $localized);
        self::assertStringContainsString('<a class="current" href="/ru/guide/">Guide</a>', $localized);
        self::assertStringContainsString('<a href="/ru/guide#install">Install</a>', $localized);
        self::assertStringContainsString('<a href="https://example.com/guide/">External</a>', $localized);
        self::assertStringContainsString('<a href="#local">Local anchor</a>', $localized);
        self::assertStringContainsString('<link rel="canonical" href="/guide/">', $localized);
    }

    public function test_locale_routing_fails_closed_for_incoherent_root_and_prefix_policies(): void
    {
        $site = $this->site();
        $site['locale_routing'] = [
            'strategy' => 'prefixed',
            'root' => 'redirect',
            'detect_browser_language' => false,
        ];
        $registry = LocaleRegistry::fromSite($site);
        $this->assertConfigurationError('LOCALE_PREFIX_REQUIRED', fn () => LocaleRoutingPolicy::fromSite($site, $registry));

        $site = $this->site();
        $site['locales']['ru']['public_prefix'] = 'ru';
        $site['locale_routing'] = [
            'strategy' => 'default_unprefixed',
            'root' => 'default_locale',
            'detect_browser_language' => false,
        ];
        $registry = LocaleRegistry::fromSite($site);
        $this->assertConfigurationError('DEFAULT_LOCALE_MUST_BE_UNPREFIXED', fn () => LocaleRoutingPolicy::fromSite($site, $registry));
    }

    public function test_content_lang_and_translator_resolve_exact_and_configured_fallback_copy(): void
    {
        $this->writeLang('en', [
            'common.greeting' => 'Hello, {name}!',
            'common.only_en' => 'English fallback',
        ]);
        $this->writeLang('fr', [
            'common.greeting' => 'Bonjour, {name}!',
        ]);
        $this->writeLang('fr-CA', [
            'common.continue' => 'Continuer',
        ]);

        $site = $this->site();
        $translator = new Translator(
            LocaleRegistry::fromSite($site),
            new ContentLanguageRepository($this->root),
        );

        self::assertSame('Continuer', $translator->message('fr-ca', 'common.continue'));
        self::assertSame('Bonjour, Ada!', $translator->message('fr-CA', 'common.greeting', ['name' => 'Ada']));
        self::assertSame('English fallback', $translator->message('fr-CA', 'common.only_en'));
        self::assertSame('Default {missing}', $translator->messageOr('fr-CA', 'code.copy', 'Default {missing}'));
        self::assertSame('Default Ada', $translator->messageOr('fr-CA', 'code.copy', 'Default {name}', ['name' => 'Ada']));
    }

    public function test_a_site_can_write_the_build_time_block_and_atlas_labels_itself(): void
    {
        $this->writeLang('ru', ['blocks.diagram' => 'Диаграмма', 'atlas.owner' => 'Кто ведёт']);
        $this->writeLang('fr', ['blocks.math' => 'Formule']);
        $uiCopy = new UiCopy(new Translator(
            LocaleRegistry::fromSite($this->site()),
            new ContentLanguageRepository($this->root),
        ));

        $russian = $uiCopy->buildCopy('ru');
        self::assertSame('Диаграмма', $russian['blocks.diagram']);
        self::assertSame('Кто ведёт', $russian['atlas.owner']);
        // A string the site leaves out keeps the built-in text of its language.
        self::assertSame('Математическая формула', $russian['blocks.math']);
        self::assertSame('Схема', UiCopy::buildText('ru', 'blocks.diagram'));

        $french = $uiCopy->buildCopy('fr');
        self::assertSame('Formule', $french['blocks.math']);
        self::assertSame('Diagram', $french['blocks.diagram']);
        // Strings outside the overridable list stay as Docara writes them.
        self::assertSame('Champ', $french['schema.field']);
        self::assertSame('Créé avec {docara}', $french['branding.credit']);
    }

    public function test_content_language_is_the_public_ui_overlay_without_owning_component_prose(): void
    {
        mkdir($this->root . '/content/ru', 0777, true);
        file_put_contents($this->root . '/content/ru/lang.json', json_encode([
            'schema' => 'docara.lang.v1',
            'version' => 1,
            'common' => ['greeting' => 'Content owner: {name}'],
            'navigation' => [
                'backlinks_heading' => 'Ссылаются на эту страницу',
                'backlinks_empty' => 'Обратных ссылок пока нет.',
            ],
        ], JSON_THROW_ON_ERROR));
        $registry = LocaleRegistry::fromSite($this->site());
        $translator = new Translator(
            $registry,
            new ContentLanguageRepository($this->root),
        );

        self::assertSame('Content owner: Ada', $translator->message('ru', 'common.greeting', ['name' => 'Ada']));
        self::assertSame(
            'Ссылаются на эту страницу',
            $translator->message('ru', 'navigation.backlinks_heading'),
        );
        self::assertSame('Copy', $translator->messageOr('ru', 'code.copy', 'Copy'));
    }

    public function test_site_schema_rejects_the_retired_public_language_pack_field(): void
    {
        $site = $this->site();
        $site['locales']['ru']['language_pack'] = '../outside.json';
        $this->assertConfigurationError(
            'SCHEMA_VALIDATION_FAILED',
            fn () => (new SchemaRepository)->assertValid($site, 'site.schema.json'),
        );
    }

    /** @return array<string, mixed> */
    private function site(): array
    {
        return [
            'schema' => 'docara.site.v1',
            'preset' => 'docs',
            'title' => 'Language-independent site',
            'content_root' => 'content/ru',
            'framework_lock' => 'framework.lock.json',
            'default_locale' => 'ru',
            'locales' => [
                'ru' => $this->locale('Русский', 'ltr', 'content/ru', '', []),
                'en' => $this->locale('English', 'ltr', 'content/en', 'en', []),
                'ar' => $this->locale('العربية', 'rtl', 'content/ar', 'ar', ['en']),
                'zh-Hans' => $this->locale('简体中文', 'ltr', 'content/zh-Hans', 'zh-hans', ['en']),
                'fr' => $this->locale('Français', 'ltr', 'content/fr', 'fr', ['en']),
                'fr-CA' => $this->locale('Français (Canada)', 'ltr', 'content/fr-CA', 'fr-ca', ['fr']),
            ],
        ];
    }

    /** @return array<string, mixed> */
    private function locale(
        string $label,
        string $direction,
        string $root,
        string $prefix,
        array $fallbacks,
    ): array {
        return [
            'label' => $label,
            'direction' => $direction,
            'content_root' => $root,
            'public_prefix' => $prefix,
            'fallbacks' => $fallbacks,
        ];
    }

    /** @param array<string, string> $messages */
    private function writeLang(string $locale, array $messages): void
    {
        $root = $this->root . "/content/$locale";
        mkdir($root, 0777, true);
        $document = ['schema' => 'docara.lang.v1', 'version' => 1];
        foreach ($messages as $id => $message) {
            [$namespace, $key] = explode('.', $id, 2);
            $document[$namespace][$key] = $message;
        }
        file_put_contents(
            "$root/lang.json",
            json_encode($document, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        );
    }

    private function assertConfigurationError(string $code, callable $callback): void
    {
        try {
            $callback();
            self::fail("Expected configuration error [$code].");
        } catch (PortableConfigurationException $exception) {
            self::assertSame($code, $exception->errorCode);
        }
    }
}
