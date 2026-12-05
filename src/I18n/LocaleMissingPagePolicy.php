<?php

declare(strict_types=1);

namespace Simai\Docara\I18n;

use Simai\Docara\Portable\PortableConfigurationException;

final readonly class LocaleMissingPagePolicy
{
    public const SKIP = 'skip';

    public const ERROR = 'error';

    /** A missing page sends readers to the same page in the fallback chain. */
    public const REDIRECT = 'redirect';

    /**
     * A missing page shows the same page of the fallback chain at its own
     * address, with a notice in its language, noindex and a canonical link to
     * the original; it stays out of sitemap.xml, hreflang and search.
     */
    public const SOURCE = 'source';

    /** The translation status of a page that stands in under `source`. */
    public const MISSING_STATUS = 'missing';

    public function __construct(public string $value)
    {
        if (! in_array($value, [self::SKIP, self::ERROR, self::REDIRECT, self::SOURCE], true)) {
            throw new PortableConfigurationException(
                'LOCALE_MISSING_PAGE_POLICY_INVALID',
                "locales.missing_page_policy must be skip, error, redirect or source; [$value] given.",
            );
        }
    }

    /** @param array<string, mixed> $site */
    public static function fromSite(array $site): self
    {
        $locales = $site['locales'] ?? [];
        $value = is_array($locales) ? ($locales['missing_page_policy'] ?? self::SKIP) : self::SKIP;

        return new self(is_string($value) ? $value : '');
    }
}
