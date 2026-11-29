---
description: "Documentation freshness: an optional check of pages and examples against the project's public contract."
title: "Documentation freshness"
profile: reference
---

# Documentation freshness

Docara can show which reference pages and examples match the current public
API of the project. The mechanism is optional: without
`documentation_tracking` the site works as before.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## Sources

The built-in `simai_framework` provider takes Core, utilities, ordinary and
Smart components from the exact hash-bound contract of the pinned Framework
runtime. An older runtime without such a pointer is read through a compatible
`rule.json` adapter and gets a warning about limited precision. For another
project use `provider: "contract_json"` and a file with the
`docara.documentation_source.v1` schema. The contract holds only stable keys
and public behaviour; internal formatting of the sources does not affect the
fingerprint.

## Files a page describes

The `page_sources` provider suits any code in any language: a page lists the
files it describes, and Docara records the SHA-256 of their contents when the
page is accepted. When any of those files changes, the page gets the status
`changed`, and the report shows which files changed.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Settings
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots` — names for code folders: relative to the site folder
  (`../ui-source`) or absolute. A `root:path` path starts from such a folder; a
  path without a root name starts from the site folder.
- `routes` — sections without the language prefix. A source-locale page in
  them without `sources` gets the status `unbound`. Without `routes` every
  source-locale page is watched.
- Only the `source_locale` page declares `sources`; translations follow it
  through [translation tracking](/en/authoring/multilingual-site/).
- `*` and `?` are allowed in the last path segment only: `src/view/*.scss`.
  A pattern that matches no file and a missing file give the status `missing`.
- Paths are relative only: an absolute path, `..`, `\` and a symbolic link
  leading outside the root stop the check with an error.
- The file bytes are hashed as they are: an edited comment or formatting also
  makes the page `changed`. List the narrowest files.

Acceptance is the same plan; the page's key is its address:

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

Exclude a page without code with a reason:
`--key=/ru/guide/overview/ --exclude-reason="An overview without code" --dry-run`.

### Strict sections

`strict_sections` lists sections without the language prefix. A page with the
status `changed` or `missing` in such a section stops the build with
`DOCUMENTATION_STRICT_SECTION_BLOCKED`, and `docara documentation status`
exits with a non-zero code. The statuses `new`, `unverified` and `unbound` and
pages outside strict sections stay in the report and do not stop the build.
Without `strict_sections` everything is a report only.

## Statuses

- `current` — the source, the Markdown and the required examples are accepted;
- `new` and `changed` — an entity appeared or its public contract changed;
- `missing` and `missing_example` — a page or a required example is gone;
- `unverified` — an accepted Markdown page or example was edited;
- `orphan` — the source entity is gone;
- `excluded` — documentation is not needed on purpose, with a stated reason;
- `unbound` — a page in a `page_sources` section declares no `sources`.

For `page_sources`, `changed` means at least one declared file changed (listed
in `changed_sources`), and `missing` means a path matched no file (listed in
`missing_sources`).

Technical key conflicts and ambiguous links stay diagnostics. An editorial
status does not hide them.

## Checking against a Framework release

The optional `linkage` block of a source in `documentation_tracking.sources`
links pages to the change journal of a SIMAI Framework release by the
`simai.linkage` standard. Its fields are `inventory`, `since`, `changes`,
`journal`, `usage` and `brought_up_on`. The `docara documentation linkage`
command shows which pages describe components changed since the `since`
release, with a quote from the journal; the build writes the same to
`build_<environment>.docara/framework-linkage.json` and does not stop because
of what it finds. The options are in the
[command reference](/en/reference/cli/).

## Safe work for an agent

An agent first reads `documentation status` and the exact `inspect source`,
then edits the Markdown and the shared examples and runs `validate project`,
the build and `verify-static`. Acceptance is a separate `documentation accept
--dry-run`; any change of the inputs invalidates the prepared plan. Docara
does not call AI or the network and does not edit the documentation itself.

## See also

- [Page profiles](/en/authoring/page-profiles/) — another optional page check
- [Multilingual site](/en/authoring/multilingual-site/) — translation freshness
- [CLI commands](/en/reference/cli/) — the `documentation` commands
