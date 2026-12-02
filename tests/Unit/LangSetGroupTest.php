<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Simai\Docara\Content\SourceBoundaryValidator;
use Simai\Docara\I18n\UiCopy;

final class LangSetGroupTest extends TestCase
{
    public function test_a_lang_json_may_override_every_overridable_build_text(): void
    {
        $language = ['schema' => 'docara.lang.v1', 'version' => 1];
        foreach (UiCopy::OVERRIDABLE_BUILD_IDS as $id) {
            [$group, $key] = explode('.', $id, 2);
            $language[$group][$key] = 'Translated ' . $id;
        }

        (new SourceBoundaryValidator)->assertLanguage($language);

        self::assertSame('Translated set.version', $language['set']['version']);
    }
}
