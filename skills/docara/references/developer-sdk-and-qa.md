# Developer and AI SDK, preview, test, and QA

> Source: simai/docara (https://github.com/simai/docara): docs/site/content/ru/reference/cli.md, docs/site/content/ru/development/developer-sdk.md, tools/mcp-docara · Checked: 2026-10-30 · Version: 3.9.1 (tag v3.9.1, 521b035f)

## Contents

- [Read-only discovery](#read-only-discovery)
- [Hash-bound scaffolding](#hash-bound-scaffolding)
- [Source-backed documentation tracking](#source-backed-documentation-tracking)
- [Validation and tests](#validation-and-tests)
- [Preview](#preview)
- [Page templates, AGENTS.md and the quality report (3.9)](#page-templates-agentsmd-and-the-quality-report-39)
- [Project page templates and generated regions (3.11)](#project-page-templates-and-generated-regions-311)
- [Structured QA](#structured-qa)
- [Optional MCP adapter](#optional-mcp-adapter)

The SDK delegates to production registries, schemas, the Smart Gateway,
composition, and `PageBuilder`. It is not a parallel implementation path.

## Read-only discovery

Run from an initialized project:

```bash
php vendor/bin/docara            # or `docara list`: list the commands
php vendor/bin/docara --version
php vendor/bin/docara capabilities --json
php vendor/bin/docara doctor --json
php vendor/bin/docara list smart --json
php vendor/bin/docara list page --json
php vendor/bin/docara list source --json
php vendor/bin/docara list layout --json
php vendor/bin/docara inspect smart ui.alert --json
php vendor/bin/docara inspect layout docara.docs --json
php vendor/bin/docara inspect page /en/guide/ --json   # route as built: /guide/ when the default locale has no prefix
php vendor/bin/docara inspect source <source>:<key> --json   # only for a source that `list source` shows
php vendor/bin/docara schema smart --json
php vendor/bin/docara schema authoring --json
php vendor/bin/docara schema documentation-source --json
php vendor/bin/docara schema documentation-tracking --json
php vendor/bin/docara atlas --json
```

Treat `capabilities` as the package-owned compatibility handshake. It derives
the exact installed version/revision, command definitions, schemas, SDK types,
receipts, tracking and lifecycle support from the product runtime. Do not copy
that catalogue into the skill or infer a newer command from another project.

Available discovery kinds depend on the exact package and include page, Smart,
binding, layout, view, section, block, provider, fixture, state, and schema
surfaces. Human and `--json` outputs project one operation result with stable
diagnostics, ownership, provenance, and suggestions.

Use discovery before writing component/design IDs or props. Do not derive an
authoring contract from rendered HTML alone.

`inspect page` returns the physical source, public route, locale, front matter,
effective settings with provenance, optional authoring profile, component
`docs_ref` relations, examples, links, translation relation, project lock
descriptors, revisions, hashes, and diagnostics in
`docara.page_inspection.v1`.

## Hash-bound scaffolding

Create a review plan first:

```bash
php vendor/bin/docara scaffold smart project.notice \
  --dry-run --json
php vendor/bin/docara scaffold design project.docs \
  --dry-run --json
php vendor/bin/docara scaffold page guides/new-page \
  --locale=en --title="New page" --profile=how_to --dry-run --json
```

Review target paths, contents, input hashes, and `plan_id`. Apply only that
unchanged plan:

```bash
php vendor/bin/docara scaffold --apply=<exact-plan-sha256> --json
```

Any changed input, namespace, config, target, or hash makes the plan stale.
Smart/design scaffolding is create-only inside its owned roots. Page
scaffolding creates only an absent draft Markdown file inside the selected
locale content root. Source-aware page scaffolding may also create an absent
reusable example under `examples/`, but only from a complete source-owned
template; it never invents markup, parameters or states. It cannot overwrite a
page/example or write to engine, locks, build output, or external paths. Edit
existing Markdown directly, then validate, build and verify it.

```bash
php vendor/bin/docara scaffold page components/new-component \
  --source=simai-framework --entity=component.new-component \
  --locale=ru --profile=reference --dry-run --json
```

## Source-backed documentation tracking

When `documentation_tracking` is enabled, use the source contract as the
machine-readable work queue for the configured base locale:

```bash
php vendor/bin/docara documentation status --json
php vendor/bin/docara documentation status \
  --source=<source> --kind=component --status=changed --json
php vendor/bin/docara validate source <source>:<key> --json
```

Statuses are `current`, `new`, `changed`, `missing`, `missing_example`,
`unverified`, `orphan`, and `excluded`. A compatibility-adapter diagnostic
means the pinned source predates the neutral contract and status has limited
public-surface precision; do not silently accept ambiguous mappings.

For `new` or `changed`, inspect the exact entity and page, update Markdown and
reusable examples while preserving public classes, parameters, states, links
and technical structure, then validate/build/verify. Accept only a reviewed,
unambiguous relation:

```bash
php vendor/bin/docara documentation accept \
  --source=<source> --key=<key> \
  --route=/ru/components/buttons/ \
  --example=default=components/buttons/basic \
  --review=ai_verified --dry-run --json
php vendor/bin/docara documentation accept --apply=<exact-plan-sha256> --json
```

Any change to config, source contract, page, examples or previous lock makes
the plan stale. `status`, `validate` and build do not call AI/network or edit
Markdown, examples or `documentation.lock.json`. `human_reviewed` requires an
explicit human editorial review. Translation tracking remains independent.

## Validation and tests

```bash
php vendor/bin/docara validate project --json
php vendor/bin/docara validate page /en/guide/ --json
php vendor/bin/docara validate source <source>:<key> --json
php vendor/bin/docara validate smart project.notice --json
php vendor/bin/docara validate layout project.docs --json
php vendor/bin/docara test smart project.notice \
  --page=/ru/project-demos/ --json
php vendor/bin/docara test layout project.docs \
  --page=/en/project-demos/ --json
```

Use a real page that resolves the artifact. Layout test/QA must fail when the
route does not select that layout; never substitute a convenient unrelated
page.

Tests are focused artifact evidence. Complete build, static verification, and
browser acceptance remain separate when the change affects a real site.

`validate` does not catch everything: it reports absolute dead links, but relative
links and invalid component props surface only in `build` and `verify-static`, so
run those too before calling a page correct.

Page profile gaps and semantic checklist items are report-only. Invalid
Markdown, unsafe paths, missing assets/examples, broken technical links, or an
invalid authoring schema remain technical validation errors. Build warns about
authoring diagnostics but does not call AI, use the network, or edit sources.

## Preview

```bash
php vendor/bin/docara preview page \
  --page=/ru/project-demos/
php vendor/bin/docara preview smart \
  --page=/en/project-demos/ --selector=project.notice
php vendor/bin/docara preview region \
  --page=/en/project-demos/ --selector=footer
php vendor/bin/docara preview layout \
  --page=/en/project-demos/
```

Add `--watch` for PHP-only bounded dependency watching. Preview publishes an
isolated production-path surface. It is not an accepted production receipt and
must not be deployed as a site build.

## Page templates, AGENTS.md and the quality report (3.9)

- `docara scaffold page --type=how_to --title="..."` creates a page with the
  sections of its type, a `description` placeholder, `profile` and
  `draft: true`, in English or Russian after the locale. `--type` equals
  `--profile`; `--locale` defaults to the default locale; without a route the
  page goes into its type's directory. On the command line it is created in
  one step; `--dry-run` keeps plan-and-apply (Smart and design scaffolds
  always need it).
- `docara init` writes `AGENTS.md` (project, page types and required parts,
  writing rules, commands before finishing). An existing `AGENTS.md` is never
  overwritten: the guide goes to `docs/AGENTS.docara.md`. The same standard is
  `documentation_standard` in `docara capabilities --json` and the read-only
  MCP tool `docara_authoring_standard`. AI contract version 1.2.0.
- `docara qa report [--env=<env>] [--min-score=N] [--html]` scores a built site
  0–100 offline (`--env` defaults to `local`; pass `--env=production` for a
  production build): 27 `QUALITY_*` checks in six groups (completeness,
  freshness, findability, readability, accessibility, links). `quality.min_score` in `docara.authoring.json`
  or `--min-score` fails the command below the threshold
  (`QUALITY_SCORE_BELOW_MINIMUM`). `docara build` prints one quality line.
- `docara qa review-packet [route]` writes the questions only a reader can
  answer (accuracy, clarity, task fit, working examples) with page text,
  profile, sources and findings into `build_<env>.docara/review-packets/`;
  Docara never answers them. MCP: `docara_qa_report`,
  `docara_qa_review_packet`.

## Project page templates and generated regions (3.11)

- `templates` in `docara.authoring.json` declares the `##` sections a kind of
  page must have. Each section: `id`, `heading` (a string or `{locale: text}`),
  optional `required`, `example` (a live example inside the section),
  `example_per_subsection` (an example under every `###`), `generated` (written
  by the project's program, not by hand) and `hint`.
- A page gets a template from a `rules` entry (`{"match": "<path or glob>",
  "template": "<id>"}`, paths relative to the content root) or from front
  matter `template:`. `template_omit: [<section id>]` leaves a section out on
  purpose. Without templates nothing changes.
- `docara validate page` reports each difference as a warning:
  `PAGE_TEMPLATE_SECTION_MISSING`, `PAGE_TEMPLATE_SECTION_ORDER`,
  `PAGE_TEMPLATE_SECTION_UNKNOWN`, `PAGE_TEMPLATE_EXAMPLE_MISSING`,
  `PAGE_TEMPLATE_SUBSECTION_EXAMPLE_MISSING`,
  `PAGE_TEMPLATE_GENERATED_SECTION_EDITED`,
  `PAGE_TEMPLATE_GENERATED_REGION_INVALID`, `PAGE_TEMPLATE_LOCALE_UNDECLARED`.
  `docara qa report` counts them as `QUALITY_TEMPLATE_MISMATCH`.
- `docara scaffold page --template <id>` starts a page with every section in
  order, the hints as comments and an empty generated region.
- A generated region is `<!-- docara:generated -->` … `<!-- /docara:generated -->`.
  A program rewrites it; a `generated` section holds nothing written by hand
  outside its region (else `PAGE_TEMPLATE_GENERATED_SECTION_EDITED`). Its
  content does not make a
  translation stale; a broken pair fails with
  `TRANSLATION_GENERATED_REGION_INVALID`.
- Needs simai/docara ≥ 3.11: raise the composer pin before adding `templates`.

## Structured QA

Create an immutable draft plan (`--page` is required with `--dry-run`;
otherwise `QA_DRY_RUN_REQUIRED`):

```bash
php vendor/bin/docara qa smart project.notice \
  --page=/en/project-demos/ --dry-run --json
```

The plan binds the artifact, page, selector, desktop/mobile, light/dark, and
LTR/RTL scenarios as applicable. Optional browser tooling records reference
draft screenshots. Then:

```bash
php vendor/bin/docara qa \
  --finalize-reference=<exact-draft-plan-sha256> --json
php vendor/bin/docara qa \
  --verify=<exact-finalized-plan-sha256> --json
```

The finalized identity covers target, page, artifact, ordered scenarios,
screenshot paths, and every screenshot hash. Verification re-hashes reference
and candidate bytes and checks the full manifest seal. Do not accept a reported
zero-pixel diff without complete identity, screenshot, accessibility, console,
overflow, and scenario evidence.

The acceptance verdict and browser matrix belong to whoever tests the project.

## Optional MCP adapter

An exact package checkout may expose:

```bash
php tools/mcp-docara/server.php
```

The stdio adapter projects the same capabilities and application operations. It is read-only by
default. If explicitly launched with `--allow-writes`, apply still requires the
unchanged hash-bound plan and remains confined to the current project root.

MCP is optional development tooling. It is not part of the static site runtime,
does not grant write authority, and must not duplicate product validation or
rendering logic.
