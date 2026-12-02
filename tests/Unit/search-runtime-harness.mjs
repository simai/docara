// Runs resources/portable/search.js against a stub page and answers one query.
// argv: <search.js> <page lang> <index json file> <query>
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const [script, lang, indexFile, query] = process.argv.slice(2);
const indexText = readFileSync(indexFile, 'utf8');
const index = JSON.parse(indexText);
const origin = 'https://docs.test';
const indexUrl = '/_docara/search-index.json?docara_v=' + index.content_sha256;
let host = null;
const search = {
    dataset: { docaraSearchIndex: indexUrl },
    connectPort(port) { host = port; },
};
const context = {
    URL, Promise, Set, Array, Object, String, JSON, Math, Error,
    console,
    Element: class {},
    localStorage: { getItem: () => null, setItem: () => {}, removeItem: () => {} },
    window: null,
    document: {
        documentElement: { lang },
        querySelector: (selector) => selector.startsWith('sf-search') ? search : null,
        addEventListener: () => {},
    },
    fetch: async () => ({ ok: true, json: async () => JSON.parse(indexText) }),
};
context.window = { location: { href: origin + '/zh-Hans/', origin }, customElements: { whenDefined: async () => {} }, localStorage: context.localStorage };
context.window.customElements = context.window.customElements;
context.customElements = context.window.customElements;
vm.createContext(context);
vm.runInContext(readFileSync(script, 'utf8'), context);
await new Promise((resolve) => setTimeout(resolve, 0));
const answer = await host.raise('query.change', { query, sequence: 1 });
process.stdout.write(JSON.stringify(answer));
