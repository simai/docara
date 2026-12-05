---
description: "Interface labels in content/<locale>/lang.json: search, contents, copying, page links and accessibility. Every string and its default value."
tags: [lang-json, labels, translation, interface, i18n]
---

# lang.json interface labels

Each locale keeps its repeated interface labels in one file:
`content/<locale>/lang.json`. It holds search, the contents, the copy button,
page links and labels for screen readers. Page text and component
descriptions stay in Markdown.

## Create `lang.json`

For example, `content/fr-CA/lang.json`:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "Rechercher dans la documentation"
  },
  "code": {
    "copy": "Copier",
    "copied": "Copié"
  }
}
```

The root groups are limited to the shared UI vocabulary from
`resources/schemas/lang.schema.json`: `accessibility`, `atlas`, `blocks`,
`code`, `common`, `copy`, `effects`, `error`, `examples`, `language`,
`navigation`, `reader`, `redirect`, `reference`, `search`, `shell`, `toc`
and `transitions`. The `examples` group holds only the interface labels of
examples, such as the responsive preview button; `blocks` and `atlas` hold
the labels of blocks and of the Design Atlas list that Docara writes at build
time, `reference` the labels of the
[component reference](/en/components/code-and-data/component-reference/). The groups `pages`, `components` and `catalog` are forbidden: page text
and component descriptions belong to Markdown.

## Declare the locale

In `docara.json`, give the content folder, the address prefix, the writing
direction and explicit fallback languages (`fallbacks`):

```json
{
  "label": "Français (Canada)",
  "direction": "ltr",
  "content_root": "content/fr-CA",
  "public_prefix": "fr-ca",
  "fallbacks": ["en"]
}
```

This is the content of the `locales.fr-CA` entry, not a separate
`docara.json`. If a shared label is missing from the French `lang.json`,
Docara can take it from the explicitly configured `content/en/lang.json`.
Markdown pages are never replaced this way.

## Check the site

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

The build checks the `lang.json` schema, BCP 47 tags, fallback language
chains and that the interface strings actually in use are present. Common
errors:

- `LOCALE_FALLBACK_NOT_CONFIGURED` — a fallback language is not declared in
  `locales`;
- `LOCALE_FALLBACK_CYCLE` — the fallback chain loops back on itself;
- `MESSAGE_NOT_FOUND` — a shared label is in neither the language nor its
  fallback languages.

Docara has no separate language pack, no `language_pack` field and no
`languages/` folder.

## All interface strings

Below are all the interface strings Docara knows. A key from the table is
written in `lang.json` as nested objects: `search.placeholder` is
`{"search": {"placeholder": "..."}}`. Docara replaces curly braces in the
text, for example `{count}`, with a value; keep them in the translation.

Choose Russian in the language menu to see the corresponding Russian strings.
Docara generates the tables in that edition from the interface code and starter templates using
`php scripts/capture-lang-reference.php`.

<!-- docara:lang-reference:start -->

### Required strings

Set them in the `lang.json` of every language or in its fallback language from `fallbacks`; otherwise the build stops with `MESSAGE_NOT_FOUND`. The build has no default for these keys. The English and Russian starters supply them when you run `docara init`.

| Key and where it shows | English | Placeholders |
| --- | --- | --- |
| `shell.skip_to_content` — The keyboard "skip to content" link at the start of the page | Skip to content | — |
| `navigation.open` — The button that opens the menu on a phone | Open navigation | — |
| `navigation.mobile_title` — The menu title on a phone | Navigation | — |
| `navigation.primary` — The label of the top menu for screen readers | Primary | — |
| `navigation.sections` — The label of the section menu on the left | Documentation | — |
| `navigation.title` — The title of the section list | Sections | — |
| `navigation.close` — The button that closes the menu on a phone | Close navigation | — |
| `navigation.breadcrumbs` — The label of the path to the page for screen readers | Breadcrumbs | — |
| `navigation.breadcrumbs_expand` — The button that shows hidden levels of the path | Show hidden breadcrumb levels | — |
| `navigation.outline` — The title of the page outline | Contents | — |
| `navigation.outline_close` — The button that closes the outline on a phone | Close page outline | — |
| `navigation.previous_next` — The label of the "previous" and "next" link block | Page navigation | — |
| `navigation.previous` — The link to the previous page | Previous | — |
| `navigation.next` — The link to the next page | Next | — |
| `navigation.expand` — The start of the label of the button that expands a menu section | "Expand: " | — |
| `navigation.collapse` — The start of the label of the button that collapses a menu section | "Collapse: " | — |
| `navigation.contains_current` — Added to the label of the section that holds the open page | , contains the current page | — |
| `language.label` — The label of the language switcher | Language | — |
| `search.open` — The button that opens search | Open documentation search | — |
| `search.label` — The label of the search button | Search | — |
| `search.title` — The title of the search window | Search documentation | — |
| `search.close` — The button that closes the search window | Close search | — |
| `search.query` — The label of the query field | Query | — |
| `search.placeholder` — The hint in the empty search field | For example, inheritance | — |
| `search.idle` — The text before a query is typed | Enter at least 2 characters | — |
| `search.loading` — The text while the search index loads | Loading search… | — |
| `search.found` — The number of results; `{count}` is the count | Found: {count} | `{count}` |
| `search.empty` — The text when nothing is found | No results found | — |
| `search.error` — The text when search did not load | Search is temporarily unavailable. Reload the page and try again. | — |
| `search.navigate` — Key hint: move through the results | navigate | — |
| `search.open_result` — Key hint: open a result | open | — |
| `search.dismiss` — Key hint: close search | close | — |
| `reader.open` — The button that opens the reader settings panel | Open reading settings | — |
| `reader.close` — The button that closes the settings panel | Close reading settings | — |
| `reader.theme_title` — The name of the theme setting | Theme | — |
| `reader.theme_description` — The explanation of the theme setting | Choose a light or dark appearance. | — |
| `reader.theme_system` — The "as in the system" theme option | Use system setting | — |
| `reader.theme_light` — The light theme option | Light | — |
| `reader.theme_dark` — The dark theme option | Dark | — |
| `reader.saved` — The message about a saved setting; `{setting}` is the setting, `{value}` the value | Saved: {setting} — {value}. | `{setting}`, `{value}` |
| `reader.applied_not_saved` — The message when the browser did not allow saving the setting | The setting was applied. The browser did not allow the choice to be saved. | — |
| `reader.restored` — The message after the settings are reset | The site settings have been restored. | — |
| `redirect.title` — The title of the redirect page | Page moved | — |
| `redirect.message` — The text of the redirect page | The page address has changed. | — |
| `redirect.link` — The link to the new address on the redirect page | Open the current page | — |

### Optional strings

If a string is missing from `lang.json`, Docara takes the built-in text: Russian for the Russian language, English for the others.

| Key and where it shows | English | Placeholders |
| --- | --- | --- |
| `code.copy` — The copy code button | Copy | — |
| `code.copied` — The confirmation after copying | Copied | — |
| `code.plain` — Label for a code block with no specified language | Code | — |
| `code.wrap` — The button that turns on wrapping of long code lines | Wrap source lines | — |
| `code.unwrap` — The button that turns off wrapping of long code lines | Keep original source lines | — |
| `code.added` — The word a screen reader says before an added code line | added | — |
| `code.removed` — The word a screen reader says before a removed code line | removed | — |
| `navigation.repository` — The label of the repository icon in the header | Source repository | — |
| `effects.pause` — The button that stops the hero background animation | Pause background animation | — |
| `effects.play` — The button that starts the hero background animation | Play background animation | — |
| `effects.skip` — The keyboard link that skips a hero layout=stage scene | Skip the scene | — |
| `examples.example` — The label of a live example | Example | — |
| `examples.viewer` — The button that checks an example at different widths | Check responsive preview | — |
| `examples.viewer_exit` — The button that leaves the width check | Exit responsive preview | — |
| `examples.viewer_dialog` — The label of the width check window | Responsive example preview | — |
| `examples.desktop_scroll` — The line above a desktop example that scrolls sideways | 1280 · 100 % · scroll | — |
| `examples.desktop_scroll_label` — The name of a desktop example's scroll area | Example 1280 px wide, scrolls sideways | — |
| `examples.tablet_scroll` — The line above a tablet example that scrolls sideways | 768 · 100 % · scroll | — |
| `examples.tablet_scroll_label` — The name of a tablet example's scroll area | Example 768 px wide, scrolls sideways | — |
| `examples.viewport_group` — The label of the width switcher | Preview width | — |
| `examples.viewport_desktop` — The "desktop" width option | Desktop | — |
| `examples.viewport_tablet` — The "tablet" width option | Tablet | — |
| `examples.viewport_mobile` — The "phone" width option | Mobile | — |
| `examples.log_title` — The label of the log under an example | Example log | — |
| `examples.log_events` — The events tab of the example log | Events | — |
| `examples.log_console` — The console tab of the example log | Console | — |
| `examples.log_clear` — The button that clears the example log | Clear the log | — |
| `examples.log_collapse` — The button that collapses the example log | Collapse the log | — |
| `examples.log_expand` — The button that expands the example log | Expand the log | — |
| `examples.log_events_empty` — The text of an empty events tab | The example's events appear here | — |
| `examples.log_console_empty` — The text of an empty console tab | The console is empty | — |
| `reader.font_size_title` — The name of the font size setting | Font size | — |
| `reader.font_size_description` — The explanation of the font size setting | Changes the size of the whole documentation interface. | — |
| `reader.font_size_small` — The small font option | Small | — |
| `reader.font_size_normal` — The normal font option | Normal | — |
| `reader.font_size_large` — The large font option | Large | — |
| `reader.content_width_title` — The name of the page width setting | Page width | — |
| `reader.content_width_description` — The explanation of the page width setting | Wide uses the full window and does not limit line length. | — |
| `reader.content_width_normal` — The normal width option | Normal | — |
| `reader.content_width_wide` — The wide page option | Wide | — |
| `reader.density_title` — The name of the interface density setting | Density | — |
| `reader.density_description` — The explanation of the interface density setting | Compact makes every element one size smaller, so more fits on the screen. | — |
| `reader.density_normal` — The normal density option | Normal | — |
| `reader.density_compact` — The compact interface option | Compact | — |
| `reader.color_title` — The name of the site colour setting | Colour | — |
| `reader.color_description` — The explanation of the site colour setting | The main colour of the site design. | — |
| `reader.color_site` — The site's own colour option | Site colour | — |
| `reader.outline_hide` — The button that hides the page outline | Hide page contents | — |
| `reader.outline_show` — The button that brings back a hidden page outline | Show page contents | — |
| `reader.focus_mode` — The reading mode button | Reading mode | — |
| `reader.focus_mode_exit` — The button that leaves reading mode | Exit reading mode (Esc) | — |
| `reader.reset_all` — The button that resets all reader settings | Reset settings | — |
| `reader.panel_title` — The title of the settings panel | Settings | — |
| `navigation.backlinks_heading` — The heading of the `:::backlinks` block | Referenced by | — |
| `navigation.backlinks_empty` — The text of the backlinks block when there are no links | No backlinks yet. | — |

### Strings Docara writes at build time

You can also set them in `lang.json`, in the groups `error`, `language`, `blocks`, `atlas` and `examples`. Without them Docara writes the built-in text: Russian for the Russian language, English for the others.

| Key and where it shows | English | Placeholders |
| --- | --- | --- |
| `error.not_found.title` — The title of the 404 page | Page not found | — |
| `error.not_found.message` — The text of the 404 page | There is no page at this address. It may have moved, or the address has a typo. | — |
| `error.not_found.home` — The home page link on the 404 page | Go to the home page | — |
| `error.not_found.search` — The search button on the 404 page | Search the documentation | — |
| `language.fallback_notice` — The notice on a page whose translation is not ready yet; `{source}` is a link to the original | This page is being translated; the original is shown ({source}). | `{source}` |
| `examples.preview_title` — The label of the frame with the result of an example | Example result | — |
| `blocks.diagram` — The label of a diagram without its own `title` | Diagram | — |
| `blocks.math` — The name of a formula for screen readers when it has no `label` | Mathematical formula | — |
| `blocks.html` — The name of the frame of an HTML example | HTML example | — |
| `atlas.empty` — The text of an empty Design Atlas list | The accepted Atlas has no entries for this filter. | — |
| `atlas.owner` — The owner label in the Design Atlas | Owner | — |
| `atlas.namespace` — The namespace label in the Design Atlas | namespace | — |
| `atlas.origin` — The origin label in the Design Atlas | origin | — |
| `atlas.provider` — The provider label in the Design Atlas | provider | — |
| `atlas.authoring` — The label of the connection method in the Design Atlas | authoring | — |
| `atlas.capabilities` — The capabilities label in the Design Atlas | Capabilities | — |
| `atlas.container` — The label of the container nesting rules in the Design Atlas | Container | — |
| `set.version` — The component set's name and release number in the footer (`shell.set-passport`) | {title} {version} | `{title}`, `{version}` |
| `set.build` — The set's name and short build code while the set has no release number | {title}, build {revision} | `{title}`, `{revision}` |
| `set.framework_from` — Which SIMAI Framework the set needs, when a lower bound is given | For SIMAI Framework {version} and later | `{version}` |
| `set.framework` — Which SIMAI Framework the set needs, for any other range | For SIMAI Framework {range} | `{range}` |
| `set.licence` — The set's licence in the footer | Licence: {licence} | `{licence}` |
| `set.source` — The link to the set's source code in the footer | Source code | — |
| `set.history` — The link to the version history in the footer | Version history | — |
| `reference.tag` — The component tag label in the `:::component_reference` block | Tag | — |
| `reference.summary` — The component purpose label in the `:::component_reference` block | Purpose | — |
| `reference.contract` — The contract label: the manifest id and version in the `:::component_reference` block | Contract | — |
| `reference.contract_version` — The contract and manifest version; `{id}` and `{version}` are the values in the `:::component_reference` block | {id}, version {version} | `{id}`, `{version}` |
| `reference.lifecycle` — The component lifecycle label in the `:::component_reference` block | Lifecycle | — |
| `reference.lifecycle_experimental` — The `experimental` lifecycle in the `:::component_reference` block | experimental: the API may change between releases | — |
| `reference.lifecycle_stable` — The `stable` lifecycle in the `:::component_reference` block | stable | — |
| `reference.section_attributes` — The heading of the attributes part in the `:::component_reference` block | Attributes | — |
| `reference.section_events` — The heading of the events part in the `:::component_reference` block | Events | — |
| `reference.section_methods` — The heading of the methods part in the `:::component_reference` block | Methods | — |
| `reference.section_css` — The heading of the CSS variables part in the `:::component_reference` block | CSS variables | — |
| `reference.section_accessibility` — The heading of the accessibility part in the `:::component_reference` block | Accessibility | — |
| `reference.attribute` — The attribute column header in the `:::component_reference` block | Attribute | — |
| `reference.values` — The attribute values column header in the `:::component_reference` block | Values | — |
| `reference.default` — The default value column header in the `:::component_reference` block | Default | — |
| `reference.description` — The description column header in the `:::component_reference` block | Description | — |
| `reference.required` — The mark of a required attribute in the `:::component_reference` block | required | — |
| `reference.empty` — An empty string as a value in the `:::component_reference` block | empty | — |
| `reference.event` — The event column header in the `:::component_reference` block | Event | — |
| `reference.detail` — The event data column header in the `:::component_reference` block | Data in detail | — |
| `reference.former_events` — The line before the former event names in the `:::component_reference` block | Former names, still sent after the current event with the same detail: | — |
| `reference.method` — The method column header in the `:::component_reference` block | Method | — |
| `reference.returns` — The method result column header in the `:::component_reference` block | Returns | — |
| `reference.variable` — The CSS variable column header in the `:::component_reference` block | Variable | — |
| `reference.type` — The CSS variable type column header in the `:::component_reference` block | Type | — |
| `reference.role` — The role label in the `:::component_reference` block | Role | — |
| `reference.accessible_name` — The accessible name label in the `:::component_reference` block | Accessible name | — |
| `reference.name_required` — The `required` accessible name in the `:::component_reference` block | required | — |
| `reference.name_optional` — The `optional` accessible name in the `:::component_reference` block | optional | — |
| `reference.keyboard` — The keyboard label in the `:::component_reference` block | Keyboard | — |
| `reference.focus` — The focus behaviour label in the `:::component_reference` block | Focus | — |
| `reference.none` — The text of a part the manifest does not declare in the `:::component_reference` block | Not declared in the manifest. | — |

### Built-in strings that do not change

Docara writes these strings at build time in English or Russian; the schema table labels (`schema.*`) and `branding.credit` are also built in for Chinese, Spanish, Portuguese, Japanese, German, French, Italian, Korean and Arabic. You cannot change them through `lang.json`: the `schema` key in `lang.json` is taken by the schema of the file itself, and the "made with Docara" line belongs to the branding check.

| Key and where it shows | English | Placeholders |
| --- | --- | --- |
| `examples.result_label` — The result label in an example created by `docara scaffold` | Result | — |
| `schema.field` — The "Field" column header in the settings reference | Field | — |
| `schema.description` — The description column header in the settings reference | What it does | — |
| `schema.default` — The default value label under a field description | Default | — |
| `schema.required` — The mark of a required field | required | — |
| `schema.details` — The label of the expandable technical details of a field | Technical details | — |
| `schema.type` — The field type label | Type | — |
| `schema.scope` — The settings level label | Level | — |
| `schema.validation` — The validation rule label | Validation | — |
| `schema.provenance` — The label of the place in the schema | Schema | — |
| `schema.description_missing` — The text when a field has no description | No description yet. | — |
| `schema.inherited` — The value is inherited | inherited | — |
| `schema.default_inherited` — The value is inherited, otherwise built-in; `{value}` is the built-in value | inherited; otherwise {value} | `{value}` |
| `schema.path` — The label of the exact path of the field | Path | — |
| `schema.key_region` — The region name in the field path | region | — |
| `schema.key_locale` — The language code in the field path | locale | — |
| `schema.key_any` — An arbitrary key in the field path | key | — |
| `branding.credit` — The "Made with Docara" line; `{docara}` is a link | Made with {docara} | `{docara}` |

### Keys that are not used

The `docara init` starters write `reader.appearance`, `reader.appearance_description` and `reader.help`, but the Docara 3.x interface does not show them now.

<!-- docara:lang-reference:end -->

## See also

- [Multilingual site](/en/authoring/multilingual-site/) — how languages and fallback languages work
- [lang.json error codes](/en/reference/errors/site/#lang-json-interface-strings)
- [Background effects](/en/components/layout/effects/) — the labels of the pause button
