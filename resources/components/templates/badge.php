<?php

use Simai\Docara\Framework\FrameworkLanguageWords;

// The value starts with the Framework's hidden word for it (sf-badge
// value-label, «значение» / "value" in the page language), so a screen
// reader says "Docara, value 3.23" rather than running name and value together.
$valueLabel = $props['value'] === '' ? '' : FrameworkLanguageWords::word($locale, 'badge', 'sf-badge', 'value-label', 'value');
$escape = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
?>
<span class="sf-badge sf-badge--<?= $props['variant'] ?> sf-badge--<?= $props['scheme'] ?> sf-badge--size-<?= $props['size'] ?> inline-flex flex-row flex-nowrap justify-center items-center"><span class="sf-badge-text-container flex items-center justify-center"><span class="sf-badge-text"><?= $label ?></span></span><?= $props['value'] === '' ? '' : '<span class="sf-badge-divider" aria-hidden="true"></span><span class="sf-badge-value"><span class="sf-badge-value-label">, ' . $escape($valueLabel) . ' </span>' . $escape($props['value']) . '</span>' ?></span>
