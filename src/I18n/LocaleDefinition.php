<?php

declare(strict_types=1);

namespace Simai\Docara\I18n;

final readonly class LocaleDefinition
{
    /** @param list<string> $fallbacks */
    public function __construct(
        public LocaleTag $tag,
        public string $label,
        public string $direction,
        public string $contentRoot,
        public string $publicPrefix,
        public array $fallbacks,
        public string $state = self::PUBLISHED,
    ) {}

    /** Readers see the locale: pages, language picker, sitemap. */
    public const PUBLISHED = 'published';

    /** Built for preview only; readers do not see it yet. */
    public const IN_PROGRESS = 'in_progress';

    /** Not built at all. */
    public const PLANNED = 'planned';

    public const STATES = [self::PLANNED, self::IN_PROGRESS, self::PUBLISHED];

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'tag' => $this->tag->value(),
            'label' => $this->label,
            'direction' => $this->direction,
            'content_root' => $this->contentRoot,
            'public_prefix' => $this->publicPrefix,
            'fallbacks' => $this->fallbacks,
        ];
    }
}
