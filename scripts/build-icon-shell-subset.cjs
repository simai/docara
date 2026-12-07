#!/usr/bin/env node
"use strict";

/*
 * Builds the shell icon subset: the one small font that draws the icons of
 * the Docara shell and of common documentation pages.
 *
 * Usage:
 *   node scripts/build-icon-shell-subset.cjs --ui-builder=<path to ui-builder> [--add=name,name]
 *
 * The icon names come from the current subset manifest plus --add. The font
 * is made by @simai/ui-builder (libs/iconSubset.js, the hb-subset generator:
 * subset by shaped glyph, layout closure off), with the weights 400 and 500.
 * The script writes the font, its CSS and manifest next to the old ones and
 * removes the old packet; then repin ICON_SUBSET_MANIFEST and its hashes in
 * src/Framework/FrameworkAssetPlanner.php from the printed values.
 */

const crypto = require("node:crypto");
const fs = require("node:fs");
const path = require("node:path");

const argument = (name, fallback = null) => {
    const prefix = `--${name}=`;
    const found = process.argv.slice(2).find(value => value.startsWith(prefix));
    return found ? found.slice(prefix.length) : fallback;
};
const sha256 = bytes => crypto.createHash("sha256").update(bytes).digest("hex");

(async () => {
    const repository = path.resolve(__dirname, "..");
    const uiBuilder = argument("ui-builder");
    if (!uiBuilder) {
        throw new Error("Pass --ui-builder=<path to a ui-builder checkout>");
    }
    const builderRoot = path.resolve(uiBuilder);
    const { buildIconSubset } = require(path.join(builderRoot, "libs/iconSubset.js"));
    const generatorRevision = `sha256:${sha256(fs.readFileSync(path.join(builderRoot, "libs/iconSubset.js")))}`;

    const sourceRoot = path.join(repository, "resources/portable/vendor/google/material-symbols");
    const revisions = fs.readdirSync(sourceRoot).filter(name => /^[a-f0-9]{40}$/.test(name));
    if (revisions.length !== 1) {
        throw new Error(`Expected one bundled Material Symbols revision, found ${revisions.length}`);
    }
    const revision = revisions[0];
    const source = fs.readFileSync(path.join(sourceRoot, revision, "MaterialSymbolsOutlined.woff2"));

    const subsetRoot = path.join(repository, "resources/portable/vendor/docara/icon-subset", revision);
    const old = fs.readdirSync(subsetRoot);
    const manifests = old.filter(name => name.endsWith(".manifest.json"));
    if (manifests.length !== 1) {
        throw new Error(`Expected one shell subset manifest in ${subsetRoot}`);
    }
    const previous = JSON.parse(fs.readFileSync(path.join(subsetRoot, manifests[0]), "utf8"));
    const added = (argument("add", "") || "").split(",").map(name => name.trim()).filter(Boolean);
    const icons = [...new Set([...previous.icons, ...added])].sort();

    const result = await buildIconSubset({
        axes: { FILL: [0], GRAD: [0], opsz: [24], wght: [400, 500] },
        family: "outlined",
        generatorRevision,
        icons,
        license: previous.license,
        provenance: previous.provenance,
        publicBase: `/_docara/vendor/docara/icon-subset/${revision}`,
        source,
        sourceRevision: revision,
        sourceSha256: sha256(source),
    });

    for (const name of old) {
        fs.unlinkSync(path.join(subsetRoot, name));
    }
    fs.writeFileSync(path.join(subsetRoot, result.files.font), result.font);
    fs.writeFileSync(path.join(subsetRoot, result.files.css), result.css);
    fs.writeFileSync(path.join(subsetRoot, result.files.manifest), result.manifestJson);

    process.stdout.write([
        `icons: ${icons.length}`,
        `font: ${result.files.font} ${result.font.length} bytes`,
        `manifest: vendor/docara/icon-subset/${revision}/${result.files.manifest}`,
        `manifest sha256: ${sha256(result.manifestJson)}`,
        `packet sha256: ${result.manifest.packet_sha256}`,
        "",
    ].join("\n"));
})().catch(error => {
    process.stderr.write(`${error.stack || error}\n`);
    process.exit(1);
});
