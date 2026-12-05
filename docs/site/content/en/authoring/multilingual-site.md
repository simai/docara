---
description: "A site in several languages: any number of locales by BCP 47 tags, each with its own address and direction, translations and interface labels."
tags: [i18n, l10n, translation, translations, localization, multilingual, language, languages]
---

# Multilingual site

Docara does not limit a project to one or two languages. A site declares any
number of locales by BCP 47 tags, for example `ar`, `zh-Hans`, `fr-CA` or
`sr-Latn-RS`. Each locale has its own Markdown tree, a public address prefix,
a writing direction and an explicit fallback chain for shared interface
labels. One command builds all declared locales.

In the example below English is the main language of the site and is
published under `/en/`. Texts are written in Russian (`/ru/`) and translated
from it into English and Arabic (`/ar/`). `/` steadily redirects to the main
locale.

## 1. Create the same content structure

```text
content/
  en/
    index.md
    guide/
      install.md
  ru/
    index.md
    guide/
      install.md
  ar/
    index.md
    guide/
      install.md
```

A minimal page, `content/en/index.md`:

```markdown
# Documentation

Start with the installation guide.
```

Create the pages of the other languages with the same relative paths. It is
the matching `index.md` and `guide/install.md` that link the pages for
`hreflang` and the language switcher; Docara does not guess a missing
translation.

Every language needs its own interface label file
`content/<language>/lang.json`: "Search", "Skip to content", "Copy" and
others. Without it the build stops with `MESSAGE_NOT_FOUND`. For English and
Russian take the ready files from the package:

```bash
cp vendor/simai/docara/stubs/minimal/en/content/en/lang.json content/en/lang.json
cp vendor/simai/docara/stubs/minimal/ru/content/ru/lang.json content/ru/lang.json
```

For another language translate one of them. The file may be incomplete if
the language has a fallback language: missing required strings come from
there, and for the rest Docara uses its built-in text (see step 2).

## 2. Declare the locales

Replace `docara.json` with a complete working registry:

```json
{
  "schema": "docara.site.v1",
  "title": "Acme Docs",
  "preset": "docs",
  "framework_lock": "simai-framework.lock.json",
  "content_root": "content/en",
  "default_locale": "en",
  "documentation_version": "current",
  "base_url": "/",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russian",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  },
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "translations.lock.json"
  },
  "branding": {
    "title": "Acme",
    "label": "Docs",
    "mode": "text",
    "size": "medium"
  },
  "search": {
    "enabled": true,
    "indexed": true
  }
}
```

Every locale in `fallbacks` must be in the same registry. The Arabic
`content/ar/lang.json` may be incomplete: missing required labels come from
the English `content/en/lang.json`. But the fallback mechanism does not
translate Markdown content. For RTL set `"direction": "rtl"` explicitly.

Each locale can also have its own top menu. For example,
`content/ar/section.json` holds Arabic labels:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "start", "label": "البدء السريع", "href": "/ar/start/quick-start/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

And `content/en/section.json` sets different items on its own:

```json
{
  "schema": "docara.section.v1",
  "header_navigation": {
    "enabled": true,
    "items": [
      {"id": "docs", "label": "Documentation", "href": "/en/"},
      {"id": "components", "label": "Components", "href": "/en/components/"},
      {"id": "github", "label": "GitHub", "href": "https://github.com/simai/docara"}
    ]
  }
}
```

Docara does not require the same number of items and does not translate the
labels automatically.

## 3. Keep translations current

`translation_tracking` does not change routing, fallback or
`missing_page_policy`. It compares the source Markdown and `lang.json` with
the source language (`source_locale`, Russian here) and builds a report without stopping the build:

```bash
php vendor/bin/docara translations status
php vendor/bin/docara translations status --locale=en
php vendor/bin/docara translations status --status=stale --json
```

Pages with the same relative path are linked automatically. If the paths
differ, give both pages the same `translation_key`. Docara does not link
pages by similar titles. A deliberate exclusion is stored in
`translations.lock.json` together with a required reason.

A translation must keep the shape of the page: heading levels, `:::` blocks
and their parameters, links, tables, lists and code blocks. If the shape
differs, the status is `structure_mismatch`. What a translation may change:

- the text of headings, labels, paragraphs and links;
- the language part of an internal link and the anchor: `/fr/start/#étapes`
  and `/en/start/#steps` count as one link, and so do `#étapes` and `#steps`;
- the address of an external link on the same site: `https://semver.org/lang/ru/`
  and `https://semver.org/` count as one link, so a translation can send the
  reader to the version of the outside page in their language;
- in the parameters of a `:::` block, the reader-facing text (`label`,
  `title`, `alt`, `caption`, `text`), the file size (`file_size`) and the
  selected tab (`default`), and the language part of an address in `src` and
  `href`: `/ru/demo/` and `/en/demo/` count as one address, as do
  `inputs.json` and `inputs.en.json`;
- the content of code blocks — comments and sample text. Only the number of
  blocks and their language are compared.

After reviewing a translation, first create a hash-bound plan, then apply
exactly its identifier:

```bash
php vendor/bin/docara translations accept \
  --locale=en --key=guide/install.md --review=ai_verified --dry-run --json
php vendor/bin/docara translations accept --apply=<plan-sha256> --json
```

A reviewed set is accepted with one plan. Repeat `--key`, name a section by
a key prefix, or accept the result of a filtered report:

```bash
# two keys
php vendor/bin/docara translations accept --locale=en \
  --key=guide/install.md --key=guide/update.md --review=human_reviewed --dry-run --json
# the whole guide/ section
php vendor/bin/docara translations accept --locale=en --prefix=guide/ --dry-run --json
# everything translations status --locale=en --status=unverified shows
php vendor/bin/docara translations accept --locale=en --status=unverified --dry-run --json
# lang.json strings
php vendor/bin/docara translations accept --locale=en --kind=lang --status=stale --dry-run --json
```

A set plan takes only the `unverified` and `stale` items of the selection,
listed in `accepted`. Items in other statuses (`orphan`, `missing`,
`structure_mismatch` and so on) do not change and are listed in `skipped`.
The plan is bound to the hashes of all files it read and is applied with the
same `--apply=<plan-sha256>` command. An exclusion (`--exclude-reason`) is
still set for one key.

If the Markdown, `lang.json`, the configuration or the lock file changed
between the commands, applying stops. `ai_verified` means a translation
checked by AI both technically and for meaning; `human_reviewed` is set after
a separate editorial review. The builder does not call AI or the network and
does not change the sources.

### Parts created automatically

Your script may build some parts of a page, such as a version line or a code
reference. They change with every release even though the text stayed the
same. To keep them from making a translation stale, put markers around such a
part, each on its own line:

```markdown
<!-- docara:generated -->
Current version: 2.4.1
<!-- /docara:generated -->
```

Nothing between the markers affects translation freshness or the comparison of
page structure. Your script must build this part for each language: Docara does
not translate or create it. The markers do not reach the site.

## Strict publish-current mode

In `report` mode the build publishes all translations as they are. To keep a
stale or unreviewed translation away from readers, turn on strict mode:

```json
{
  "translation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "publish-current",
    "lock_file": "translations.lock.json"
  }
}
```

The rule for each page of the target locale:

| Translation status | What is published at the translation's address |
|---|---|
| `current`, `excluded` | the translation as it is |
| `stale`, `unverified`, `structure_mismatch` | the source page with a notice in the translation's language |
| `orphan` | nothing: the page has no source |
| `missing` | as before, by `locales.missing_page_policy` |
| `duplicate_key` | the build stops: it is unclear which page to publish |

Why the source page and not a gap: the translation's address may already be
in links, bookmarks and the language switcher, and the source text is more
accurate than a stale translation. A missing page (`missing`) stays missing:
the `missing_page_policy` rule does not change.

A page with the source text:

- is built in the menu, theme and interface of the target locale
  (`lang="en"`) and takes its content and title from the source page;
- marks the source text with the original's language: `<article>` and the
  page outline items get the `lang` of the source locale (and `dir` if the
  writing direction differs), so a screen reader reads them in that
  language's voice; the notice and the interface stay in the target locale's
  language;
- starts with a notice that links to the original (the text is below);
- gets `<meta name="robots" content="noindex">` and a `canonical` to the
  source page, and takes no part in `hreflang` (neither its own nor the
  source page's), in site search or in `sitemap.xml`.

The default English notice reads “This page is being translated; the original is
shown ({source}).” Russian has its own default. You can customize the notice
in `content/<locale>/lang.json` with the `language.fallback_notice` key,
where `{source}` is replaced with a link to the source page:

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "language": {
    "fallback_notice": "This page is being translated; showing the Russian original ({source})."
  }
}
```

Interface strings from `lang.json` in the `stale`, `unverified` or
`structure_mismatch` status are replaced with the source locale's string. A
missing string is still taken by the locale's rules.

The build prints what was held back:

```text
Translations held back (mode publish-current): 2 page(s) show the source text, 1 page(s) withheld, 1 string(s) show the source text.
- source_fallback  stale        guide/install.md [en] content/en/guide/install.md
- source_fallback  unverified   components.md [en] content/en/components.md
- withheld         orphan       legacy.md [en] content/en/legacy.md
- source_string    lang:search.placeholder [en]
```

The same list is kept in the
`build_<environment>.docara/translation-publication.json` receipt. `report`
mode works exactly as before.

## 4. Build and check all languages

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

Check the `/` redirect, then `/ru/`, `/en/` and `/ar/`. On linked pages the
language switcher (a button with an icon), the locale menu and `hreflang`
must work; the root HTML of the Arabic page must have `lang="ar"` and
`dir="rtl"`. Search stores the locale of each record and does not mix the
same routes of different languages.

## When there is no translation

With `missing_page_policy: "skip"`, if `content/ar/guide/install.md` is
missing, the Arabic installation page is not created and the switcher does
not lead to a made-up URL. For strict symmetry choose `"error"`: the build
stops with the exact expected path. Do not copy the Russian Markdown as a
hidden fallback: when the address is needed before the translation, choose
`"redirect"` or `"source"` (see below). If an interface label really comes from `fallbacks`, the
translation report shows the fallback locale separately and still counts the
own translation as missing.

## Authoring language, language state and redirects

These settings follow the common SIMAI localization standard: pages are
written in one language and translated into English first, and a reader never
sees text in another language under the address of their own language.

```json
{
  "default_locale": "ru",
  "authoring_locale": "ru",
  "locales": {
    "missing_page_policy": "redirect",
    "ru": {"label": "Русский", "direction": "ltr", "content_root": "content/ru", "public_prefix": "ru"},
    "en": {"label": "English", "direction": "ltr", "content_root": "content/en", "public_prefix": "en"},
    "it": {"label": "Italiano", "direction": "ltr", "content_root": "content/it", "public_prefix": "it"},
    "de": {"label": "Deutsch", "direction": "ltr", "content_root": "content/de", "public_prefix": "de", "state": "in_progress"}
  }
}
```

- `authoring_locale` is the language pages are written in. It may differ
  from `default_locale`: the default language can later move to English
  without touching the source. When a language has no `fallbacks` list of its
  own, Docara builds the chain itself: English first, then the authoring
  language. In the example Italian has the chain `it → en → ru`, and English
  has `en → ru`. When `translation_tracking` is on, its `source_locale` must
  match `authoring_locale`.
- `state` of a language: `published` (the default) means everyone sees the
  language; `in_progress` means its pages are built only in a preview
  (`docara preview`) and are absent from a normal build; `planned` means the
  language is not built at all. A language that is not published is absent
  from the language picker, `hreflang` and the sitemap. The default language
  must always be published.
- `missing_page_policy: "redirect"`: when a published language lacks a page,
  its address leads to the same page in the first language of the chain that
  has it. In the example `/it/guide/install/` leads to `/en/guide/install/`,
  and when there is no English page either, to `/ru/guide/install/`. When the
  page exists in no language, there is no address and the server answers with
  the 404 page.
- `missing_page_policy: "source"`: the address of a missing page does not
  redirect; it shows, in place, the same page from the first language of the
  chain that has it (the same choice as `"redirect"`). The menu, header and
  interface stay in the language of the address (`<html lang="it">`), the
  article text is marked with the language of the original
  (`<article lang="en">`), and a notice in the language of the address with a
  link to the original comes first: the `language.fallback_notice` string from
  `lang.json`, the same one as in [publish-current mode](#strict-publish-current-mode).
  The page gets `<meta name="robots" content="noindex">` and
  `<link rel="canonical">` to the original and is left out of `sitemap.xml`,
  `hreflang` and the site search. The files and images of the source language
  are published under the prefix of the address's language so that the
  article's relative links work. In the build receipt
  `resolved-page-plans.json` such a page has `translation_fallback` with the
  status `missing`, the source locale and the path of the source file.
- Addresses of a language that is not published yet lead to the default
  language: in the example `/de/guide/install/` leads to `/ru/guide/install/`.

Docara builds a static site, so a redirect is a small HTML page with
`<meta http-equiv="refresh">`, `noindex` and a canonical link to the target
page. Its text is in the language of the address. This works on any static
hosting; a 302 response is possible only when the server itself is set up for
it. Redirects are not in the sitemap or `hreflang`, and the build writes the
list of all redirects to `locale-routes.json` next to its other reports. The
site root `/` leads to the default language the same way when
`locale_routing.root: "redirect"` is set.

## How languages work

### Separation of data

- `docara.json`, `section.json`, `*.page.json` and the component catalogue
  hold the structure, IDs, parameters and links;
- Markdown holds the translatable content of each locale;
- `content/<locale>/lang.json` holds only the repeated interface labels; page
  text and component parameters do not move there;
- PHP, JavaScript and templates use semantic message IDs and do not check for
  specific `ru` or `en` values.

So adding a language needs no new generator branch and no copied PHP code.

### Locale registry and addresses

```json
{
  "default_locale": "en",
  "locales": {
    "missing_page_policy": "skip",
    "en": {
      "label": "English",
      "direction": "ltr",
      "content_root": "content/en",
      "public_prefix": "en",
      "fallbacks": []
    },
    "ru": {
      "label": "Russian",
      "direction": "ltr",
      "content_root": "content/ru",
      "public_prefix": "ru",
      "fallbacks": []
    },
    "ar": {
      "label": "العربية",
      "direction": "rtl",
      "content_root": "content/ar",
      "public_prefix": "ar",
      "fallbacks": ["en"]
    },
    "fr-CA": {
      "label": "Français (Canada)",
      "direction": "ltr",
      "content_root": "content/fr-CA",
      "public_prefix": "fr-ca",
      "fallbacks": ["en"]
    }
  },
  "locale_routing": {
    "strategy": "prefixed",
    "root": "redirect",
    "detect_browser_language": false,
    "legacy_unprefixed_redirects": true
  }
}
```

The locale key is a canonical BCP 47 tag. `public_prefix` only sets the
address and does not have to repeat the tag. The `content_root` of different
locales must not overlap. The `locales` registry, `default_locale` and
`locale_routing` are set only in `docara.json`.

`locale_routing.strategy: "prefixed"` turns on symmetric addresses: every
locale needs a prefix, including the main one — English is published under
`/en/`, Russian under `/ru/`. `root: "redirect"` creates a static `/` page
that leads to `default_locale`. Automatic browser language detection is off
on purpose: one address has one stable language identity. With
`legacy_unprefixed_redirects: true` the build creates a redirect for every
former address without a prefix and records them in
`build_<environment>.docara/locale-routes.json`. Redirects of the project's
own addresses are set separately, in [`redirects.json`](/en/authoring/redirects/).

Existing projects need not move to prefixes at once. The
`strategy: "default_unprefixed"` mode keeps an empty prefix for the main
locale and publishes it at the root, as the earlier Docara did; the
`minimal` starter uses it too. Both modes pass the same check, but their
rules cannot be mixed in one configuration.

`locales.missing_page_policy: "skip"` publishes only the existing pages. The
`"error"` value requires the same set of addresses in all locales and stops
the build with `LOCALE_PAGE_MISSING` and the expected file path. The
`"redirect"` value sends the address of a missing page to a fallback
language, and `"source"` shows the fallback language's page at that address
with a notice, `noindex` and a canonical link to the original (see
[above](#authoring-language-language-state-and-redirects)). The other modes
take no page text from another locale.

### Interface labels and fallback

The shared labels of each locale are in `content/<locale>/lang.json`. For
some labels Docara ships default values: the copy and line-wrap buttons in
code, the labels of the responsive example preview, font size and page width,
the "Settings" heading and the "Reset settings" button in the settings panel,
the "Reading mode" and "Hide page contents" buttons, and the pause button of
the hero background animation (`effects.pause`, `effects.play`). The built-in
values exist in English and Russian. The language is chosen by the main part
of the locale tag: `ru` and `ru-RU` get Russian labels, locales without their
own set get English ones.

A key from `lang.json` always wins over a built-in value, so any label can be
overridden in the project. The main labels of the header, search, navigation
and settings panel are required: a locale without its own file stops the
build instead of silently taking labels from another language. The file may
be incomplete: Docara looks up a missing required string along the
explicitly declared `fallbacks` chain, and for strings with built-in text it
takes the built-in text. A fallback is never picked by guessing from the
language name and never replaces a Markdown page. All keys of the file are
listed in the [lang.json interface labels](/en/reference/lang-json/)
reference.

### Build result

Each locale gets an isolated address tree, its own `lang`, `dir`, navigation
and a localized component catalogue. Linked pages get `hreflang` and a
language switcher. Each content page gets a self-canonical, and
`hreflang="x-default"` points to the stable root redirect. For an RTL
language set `"direction": "rtl"` explicitly: Docara adds `dir="rtl"` to the
root HTML element and does not infer the direction from a list of known
languages.

If a page has no counterpart in another tree, the switcher does not invent a
translation: pages are linked only by the same relative content path or the
same `translation_key`.

### Translation statuses

`translation_tracking` is an independent reporting loop. It does not change
fallback, addresses or `missing_page_policy`, and shows the statuses
`current`, `stale`, `missing`, `unverified`, `orphan`, `duplicate_key`,
`structure_mismatch` and `excluded`. The `report` mode (the default) only
reports statuses; the `publish-current` mode is described
[above](#strict-publish-current-mode).

For each translation the report also shows the marks of the SIMAI standard:
`translation_status` is `machine` (no person has read the translation),
`reviewed` (read and accepted with `--review=human_reviewed`) or `outdated`
(the source changed after acceptance), and `translated_at` is the day the
translation text was accepted in its current form. The source fingerprint is
kept in `source_sha256`.

The text report starts with one line per language:

```text
ru       source 100%
en       100%  outdated 3
it        42%  missing 12  (in_progress)
```

`translations status --check` suits CI: the command exits with an error when
there is a duplicate key, a page without its source or an interface string
without an English translation. Missing, outdated and extra translations go
into the report but do not stop a release.

## How to add another language

One command adds a language:

```bash
php vendor/bin/docara locale add en --dry-run
php vendor/bin/docara locale add en
```

`--dry-run` shows every change and writes nothing. Without it the command:

1. Adds the locale to `locales` in `docara.json`: the label is the
   language's own name (`English`, `Deutsch`), the writing direction is the
   usual one for the language (`rtl` for Arabic, Hebrew, Persian), the address
   prefix is the code in lowercase (`fr-ca` for `fr-CA`). The label and the
   direction can be given explicitly:
   `--label="Français (Canada)" --direction=ltr`.
2. Creates the folder `content/<code>/` beside the folder of the default
   language and puts a `lang.json` in it. For English and Russian this is
   Docara's ready-made file; for other languages it is an empty file, and the
   source language is written to `fallbacks`: the interface labels come from
   it until you translate them.
3. If the folder has no pages yet, puts the source language's home page there
   marked `draft: true`. The build needs at least one page in every language,
   and a draft is not published: untranslated text does not reach the site.
   Translate the page and remove `draft: true`.
4. Turns on `translation_tracking` with the source language — the former
   default one, if tracking was not set up yet — and creates
   `translations.lock.json`. The report `translations status --locale=<code>`
   shows right away which pages still need a translation.

The command does not copy the other pages: a translation is created with the
same relative paths, and until it exists the page is skipped by the
`missing_page_policy` rule. If the language folder already exists with
translated pages in it, the command leaves them as they are and only
registers the language.

### Making the new language the default

The `--default` flag also makes the language the default one
(`default_locale`):

```bash
php vendor/bin/docara locale add en --default
```

The default language needs a published home page, so translate at least
`content/en/index.md` first; without it the command stops with the code
`LOCALE_DEFAULT_HOME_MISSING`. Then the command:

- moves every language to prefixed addresses (`strategy: "prefixed"`,
  `root: "redirect"`): `/` leads to `/en/`, and the former default language is
  published under its prefix, for example `/ru/`;
- writes to `redirects.json` a redirect for every published page of the
  former default language that had an address without a prefix:
  `guide/install` → `ru/guide/install`. Old links and bookmarks lead to the
  same page in the same language. If `legacy_unprefixed_redirects` created
  these redirects, the command writes them into the file and turns the flag
  off: otherwise, after the default changes, they would lead to another
  language;
- rewrites redirects that led to unprefixed pages of the former default
  language to their new addresses, so no redirect chains remain;
- keeps the former source language of translation: texts are still written
  in it, only the language the reader sees first changes.

If the site already used prefixes and had no `legacy_unprefixed_redirects`,
page addresses do not change and `redirects.json` stays as it was.

The command writes nothing if the language code is not a BCP 47 code with a
two- or three-letter language, the language is already in `locales`,
`docara.json` does not pass the check, or the site is built for a portal. All
files are written together; if writing fails, the files already written are
put back as they were. The error codes are in
[Site settings errors](/en/reference/errors/site/).

To add a language by hand:

1. Add the locale to `locales`.
2. Create its `content_root` and a Markdown tree with the same relative paths.
3. Create `content/<locale>/lang.json` with the shared interface labels.
4. Set explicit `fallbacks` if the file is incomplete.
5. Run `build` and `verify-static`.

## See also

- [lang.json interface labels](/en/reference/lang-json/) — all keys of the file
- [Redirects](/en/authoring/redirects/)
- [Menu and sections](/en/authoring/navigation/) — the top menu of each locale
