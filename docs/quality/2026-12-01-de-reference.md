# German reference and schema descriptions

The German reference directory contains all 20 Markdown pages and 22 metadata files from the Russian reference directory. The diagnostic tables preserve the order and identifiers of 669 source rows. The language dictionary reference preserves 171 UI keys, their English source labels, and the placeholders in their German examples.

The German schema dictionary at `resources/schema-descriptions/de.json` contains 215 field descriptions and 18 descriptions of derived defaults (commit `ffe167c2`). It covers all 210 field keys in the Russian dictionary and five additional entries from the current Framework lock schema. These describe the package projections collection, the projection object, its mount and requires properties, and the smart source tree.

The local source check resolved all 203 reference links. The German update guide contains the fragment targeted by the CLI and upgrade diagnostics (`635a1886`). The preceding isolated three-language build verified 66,407 local references across 741 HTML files with zero broken references.

The entry for `FRONT_MATTER_SYNTAX_INVALID` now demonstrates a supported frontmatter key with the German example `title: Beispiel`. The Docara parser read the example and returned the title `Beispiel`. This last copy edit was checked against the parser and reference sources. The HTML build figures above apply to the preceding snapshot. The scope covers repository content and local verification only.
