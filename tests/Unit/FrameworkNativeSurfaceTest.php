<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class FrameworkNativeSurfaceTest extends TestCase
{
    #[Test]
    public function locale_navigation_uses_an_icon_disclosure_instead_of_a_form_select(): void
    {
        $root = dirname(__DIR__, 2);
        $template = file_get_contents($root . '/resources/publisher/components/header-actions.php');
        $runtime = file_get_contents($root . '/resources/portable/declarative-shell.js');
        $css = file_get_contents($root . '/resources/portable/declarative-shell.css');

        self::assertIsString($template);
        self::assertIsString($runtime);
        self::assertIsString($css);
        // The Framework's language picker replaces Docara's own globe menu.
        self::assertStringContainsString('<sf-language data-docara-language mode="menu" size="1"', $template);
        // In a short header row the picker gives way to its code (sf-language
        // 1.8 shrink code) before a section leaves the row; the icon and name
        // triggers (header.language.trigger) keep their form.
        self::assertStringContainsString('<sf-language data-docara-language mode="menu" size="1"<?php if ($view->languageTrigger === \'code\') { ?> shrink="code"<?php } else { ?> trigger="<?= $view->languageTrigger ?>"<?php } ?>', $template);
        self::assertStringContainsString('<script type="application/json" data-sf-settings>', $template);
        self::assertStringNotContainsString('data-docara-language-menu', $template);
        self::assertStringNotContainsString('<sf-icon icon="language"', $template);
        self::assertStringNotContainsString('data-docara-language-menu', $runtime);
        self::assertStringNotContainsString('.docara-language-menu', $css);
        // The reserve holds the sf-language 1.4 trigger's measured width (C142):
        // 120 px from 60rem, 100 px below it, not a 40 px icon.
        self::assertStringContainsString('.sf-site-header-tools>sf-language[data-docara-language]:not([data-look]){display:inline-block;inline-size:7.5rem;block-size:2.5rem}', $css);
        self::assertStringContainsString('@media(max-width:59.99rem){.sf-site-header-tools>sf-language[data-docara-language]:not([data-look]){inline-size:6.25rem}}', $css);
        self::assertStringContainsString('[data-docara-block="features"]>li>.docara-icon,[data-docara-block="features"]>li>.sf-featured-icon{align-self:flex-start}', $css);
        // A code block is the Framework highlight in its static chrome: the
        // renderer writes the head, the script only localises its label.
        self::assertStringContainsString("block.querySelector(':scope > .sf-highlight__head')", $runtime);
        self::assertStringContainsString("language||'code'", $runtime);
        self::assertStringNotContainsString('docara-code-header', $runtime);
        self::assertStringNotContainsString('.docara-code-header', $css);
        self::assertStringNotContainsString('sf--highlight-head', $css);
        self::assertStringContainsString('.docara-code-block{--sf-highlight-background-color:var(--sf-surface-0)}', $css);
        self::assertStringContainsString('.docara-code-block>.sf-highlight__head>*{margin-block:0}', $css);
        self::assertStringNotContainsString('.docara-step', $css);
    }

    #[Test]
    public function declarative_shell_does_not_override_framework_component_geometry_or_prose_typography(): void
    {
        $root = dirname(__DIR__, 2);
        $css = file_get_contents($root . '/resources/portable/declarative-shell.css');

        self::assertIsString($css);
        foreach ([
            'min-block-size:44px',
            'min-inline-size:44px',
            'block-size:44px',
            'inline-size:44px',
            'min-block-size:36px',
            '.docara-prose{line-height:',
            '.docara-prose h1{font-size:',
            '.docara-prose h2{font-size:',
            '.docara-prose h3{font-size:',
        ] as $forbidden) {
            self::assertStringNotContainsString($forbidden, $css);
        }

        self::assertDoesNotMatchRegularExpression(
            // Declarations only: a custom property that names a Framework
            // variable in its value (var(--sf-button--padding-bottom)) sets no
            // geometry of the component.
            '~\.(?:sf-button|sf-icon-button|sf-input|sf-radio-button|sf-breadcrumbs)(?=[\s.#:{>,\[])[^{}]*\{(?:[^}]*;)?\s*(?:min-(?:inline|block)-size|(?:inline|block)-size|font-size|line-height|font-weight|padding(?:-[a-z-]+)?)\s*:~',
            $css,
        );
    }

    #[Test]
    public function canonical_component_markup_does_not_duplicate_framework_button_presentation(): void
    {
        $root = dirname(__DIR__, 2);
        $sources = [
            $root . '/src/PortableSite/PortableMarkdownRenderer.php',
            $root . '/resources/previews/templates/index.php',
            $root . '/resources/previews/templates/page.php',
        ];

        foreach ($sources as $source) {
            $markup = file_get_contents($source);
            self::assertIsString($markup);
            self::assertStringNotContainsString(
                'bg-primary color-on-primary p-1/2 line-none',
                $markup,
                $source,
            );
        }
    }

    #[Test]
    public function search_trigger_is_the_framework_button_printed_for_first_paint(): void
    {
        $root = dirname(__DIR__, 2);
        $template = file_get_contents(
            $root . '/resources/publisher/components/header-actions.php',
        );

        self::assertIsString($template);
        // The Framework sf-button, with its static form so the header is
        // right before the script; the sf-search window opens from it by id.
        self::assertStringContainsString('<sf-button id="docara-search-trigger" data-docara-search-trigger', $template);
        self::assertStringContainsString('shortcut="mod+k"', $template);
        // In a short header row the search gives way to its glyph first,
        // keeping its name, keys and tooltip (sf-button shrink icon).
        self::assertStringContainsString('icon-start="search" shortcut="mod+k" shrink="icon"', $template);
        self::assertStringContainsString(
            '<button type="button" class="sf-button sf-button--size-1 sf-button--outline sf-button--on-surface flex items-cross-center"',
            $template,
        );
        self::assertStringContainsString(
            '<span class="sf-button-text-container text-center pointer-events-none"><?= $view->copy[\'search.label\'] ?></span>',
            $template,
        );
        self::assertStringContainsString('<kbd class="sf-kbd--group sf-button-shortcut pointer-events-none" aria-hidden="true">', $template);
        self::assertStringNotContainsString('docara-search-shortcut', $template);
        self::assertStringContainsString(
            'for="docara-search-trigger"',
            (string) file_get_contents($root . '/resources/smart/docara.search/templates/default.php'),
        );
    }

    #[Test]
    public function modal_hosts_delegate_the_document_id_to_the_framework_generated_dialog(): void
    {
        $root = dirname(__DIR__, 2);
        foreach ([
            $root . '/resources/smart/docara.preferences/templates/side-panel.php' => 'docara-reader-settings-dialog',
        ] as $path => $id) {
            $template = file_get_contents($path);
            self::assertIsString($template);
            self::assertStringContainsString('modal-id="' . $id . '"', $template);
            self::assertDoesNotMatchRegularExpression('/(?:^|\\s)id="' . preg_quote($id, '/') . '"/', $template);
        }
    }

    #[Test]
    public function framework_outline_buttons_draw_their_own_logical_side_borders(): void
    {
        $root = dirname(__DIR__, 2);
        $css = file_get_contents($root . '/resources/portable/declarative-shell.css');

        self::assertIsString($css);
        // The pinned Framework sets the outline side borders through
        // --sf-button--border-inline-*-width; a shell override would also
        // reach outline buttons inside examples.
        self::assertStringNotContainsString('.sf-button.sf-button--outline{', $css);
        self::assertStringNotContainsString('.docara-cta-link{border-', $css);
        self::assertStringNotContainsString('.docara-search-trigger{border-', $css);
        self::assertStringContainsString(
            '.docara-search-trigger{--sf-button--border-color:var(--sf-outline-variant)}',
            $css,
        );
    }

    #[Test]
    public function shell_rules_for_framework_components_cannot_reach_example_content(): void
    {
        $css = file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css');
        self::assertIsString($css);
        $css = (string) preg_replace('~/\*.*?\*/~s', '', $css);
        // These Docara elements wrap page content, inline examples included,
        // and the frame document has none of them. A rule anchored only on
        // them must stop at the inline example root.
        $contentWrappers = ['.docara-prose', '.docara-content', '.docara-landing', '[data-docara-shell', '[data-docara-region', '[data-docara-section'];
        preg_match_all('/([^{}@;]+)\{/', $css, $blocks);
        $checked = 0;
        foreach ($blocks[1] as $selectorList) {
            foreach (explode(',', $selectorList) as $selector) {
                $selector = trim($selector);
                if (preg_match('/(?:^|[\s>+~(])(?:\.sf-|sf-[a-z])/', $selector) !== 1) {
                    continue;
                }
                $checked++;
                preg_match_all('/\.docara-[a-z0-9_-]+|\[data-docara-[a-z-]+/', $selector, $anchors);
                self::assertNotSame([], $anchors[0], "[$selector] matches Framework components outside Docara chrome.");
                $chrome = array_filter($anchors[0], static fn (string $anchor): bool => ! in_array($anchor, $contentWrappers, true));
                if ($chrome === []) {
                    self::assertStringContainsString(':not(:where(.docara-example-inline *))', $selector, "[$selector] reaches inline examples.");
                }
            }
        }
        self::assertGreaterThan(20, $checked);
        self::assertStringContainsString('body[data-docara-shell] sf-button:not(:where(.docara-example-inline *)){display:block}', $css);
        self::assertStringNotContainsString("\nsf-alert,sf-button{display:block}", $css);
    }

    #[Test]
    public function navigation_disclosure_uses_framework_icon_button_geometry(): void
    {
        $root = dirname(__DIR__, 2);
        $css = file_get_contents($root . '/resources/smart/assets/navigation.css');
        $template = file_get_contents(
            $root . '/resources/smart/docara.navigation/templates/item.php',
        );

        self::assertIsString($css);
        self::assertIsString($template);
        // The documentation-tree row takes a 24 px toggle icon (C151 size 1).
        self::assertStringContainsString('sf-icon-button--size-1"', $template);
        self::assertStringContainsString('nextIcon=icon.cloneNode(false)', file_get_contents($root . '/resources/smart/assets/navigation.js'));
        self::assertStringContainsString('icon.replaceWith(nextIcon)', file_get_contents($root . '/resources/smart/assets/navigation.js'));

        self::assertMatchesRegularExpression(
            '~\[data-docara-disclosure\]\{[^}]*flex:0 0 auto;[^}]*\}~',
            $css,
        );
        self::assertStringNotContainsString('[data-docara-disclosure]{order:-1;', $css);
        self::assertDoesNotMatchRegularExpression(
            '~\[data-docara-disclosure\]\{[^}]*(?:min-(?:inline|block)-size|margin-(?:inline|block)|flex:0 0 var\()~',
            $css,
        );
    }

    #[Test]
    public function navigation_projects_coherent_hover_and_input_specific_focus_states(): void
    {
        $root = dirname(__DIR__, 2);
        $css = file_get_contents($root . '/resources/smart/assets/navigation.css');

        self::assertIsString($css);
        // Row hover and the current-page fill belong to Framework's
        // sf-menu--documentation-tree preset; Docara does not repaint them.
        self::assertStringNotContainsString(':hover{--sf-menu-element--background-color', $css);
        self::assertStringNotContainsString('--sf-menu-element--background-color', $css);
        self::assertStringContainsString(
            '[data-docara-disclosure]:focus{box-shadow:none}',
            $css,
        );
        // The ring reads the shared tokens, so re-theming the focus role reaches
        // it; ShellFocusRingTest holds every stylesheet this repository writes
        // to that, and this case keeps the disclosure's own selector named.
        self::assertStringContainsString(
            '[data-docara-disclosure]:focus-visible{outline:var(--sf-focus--width) '
            . 'var(--sf-focus--style) var(--sf-focus--color',
            $css,
        );
    }

    #[Test]
    public function navigation_rows_keep_one_gap_between_a_row_and_its_submenu(): void
    {
        $css = file_get_contents(dirname(__DIR__, 2) . '/resources/smart/assets/navigation.css');

        self::assertIsString($css);
        // The documentation-tree preset sets both the sibling gap and the gap
        // between a row and its submenu, so Docara sets neither.
        self::assertStringNotContainsString('.docara-navigation .sf-menu{gap:', $css);
        self::assertStringNotContainsString('--sf-menu-item--gap', $css);
    }

    #[Test]
    public function header_section_links_take_the_panel_rows_inline_padding(): void
    {
        $css = file_get_contents(dirname(__DIR__, 2) . '/resources/smart/assets/navigation.css');

        self::assertIsString($css);
        // Six sections stay in the header row from 1254 px: the section links
        // take space-1/2 at both ends, as the menu panel rows (C30), through
        // the sf-menu element's own padding variables and nothing else.
        self::assertStringContainsString(
            '.docara-header .sf-site-header-nav .sf-menu--horizontal>.sf-menu-item>.sf-menu-element{--sf-menu-element--padding-inline-start:var(--sf-space-1\/2);--sf-menu-element--padding-inline-end:var(--sf-space-1\/2)}',
            $css,
        );
    }

    #[Test]
    public function header_navigation_uses_the_horizontal_menu_presentation(): void
    {
        $root = dirname(__DIR__, 2);
        $css = file_get_contents($root . '/resources/smart/assets/navigation.css');
        $template = file_get_contents(
            $root . '/resources/smart/docara.navigation/templates/header.php',
        );

        self::assertIsString($css);
        self::assertIsString($template);
        // The row is the Framework sf-menu with overflow more (D-1): sections
        // that do not fit go under its More item; its printed list is the
        // menu's own classes, and the shell neither centres nor restyles it.
        self::assertStringContainsString('<sf-menu class="docara-navigation docara-header-navigation" orientation="horizontal" appearance="navigation" overflow="more" collapse="none"', $template);
        self::assertStringContainsString('sf-menu sf-menu--horizontal sf-menu--navigation docara-header-navigation-list', $template);
        self::assertStringContainsString('.docara-header-navigation{min-inline-size:0}', $css);
        self::assertStringNotContainsString('.docara-header-navigation-list{', $css);
        self::assertStringNotContainsString('.docara-header-navigation-link', $css);
    }
}
