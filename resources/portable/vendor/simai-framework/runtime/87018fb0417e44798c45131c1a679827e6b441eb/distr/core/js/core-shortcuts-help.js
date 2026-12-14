"use strict";
(self["webpackChunk"] = self["webpackChunk"] || []).push([[173493379889369],{

/***/ "571c22df775f"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   fillShortcut: () => (/* binding */ fillShortcut),
/* harmony export */   fillShortcuts: () => (/* binding */ fillShortcuts),
/* harmony export */   markSquareKey: () => (/* binding */ markSquareKey),
/* harmony export */   markSquareKeys: () => (/* binding */ markSquareKeys)
/* harmony export */ });
/* harmony import */ var _shortcut_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("151a293c8c90");
/* harmony import */ var _spoken_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("a17921630512");
/* harmony import */ var _lang_index_mjs__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__("da0387538de6");
// A combination in running text (owner decision C191 (9) and (10),
// 2026-11-15; ui-control research 2026-11-14-recipe-parts, #q-kb-text and
// #q-kb-names). An author writes the notation once, as a host's `shortcut`
// setting takes it, on a plain <kbd>:
//
//   Нажмите <kbd data-sf-shortcut="mod+k"></kbd>, чтобы открыть поиск.
//
// or the id of an action registered with SF.shortcuts (component.kbd 1.8.0),
// whose keys the registry holds: <kbd data-sf-shortcut="block.duplicate">.
//
// and this fills it with the caps the shared helper draws for every host
// (js/shortcut.js shortcutView): ⌘ K on a Mac, Ctrl K elsewhere -- caps stand
// apart in text, and the + between Windows words is written as the hosts write
// it (.sf-kbd-join), shown only where keys are plain glyphs (a tooltip, a
// menu). No new component (D11e): like data-sf-copy (C48), an attribute on
// the element the page already has, which works in Markdown, PHP and
// templates.
//
// The caps are hidden from a screen reader and the names of the keys stand
// beside them, read and never seen, in the page's language (js/spoken.js,
// lang/<locale>.json): «Command K», «Ctrl K», «Shift Command Z», «Ввод». A
// product adds a language with SF.language.register('sf-kbd', code, words).
//
// Markup added later is filled too (one observer for the document, as the
// copy route keeps), and so is a changed value, the page's language or a
// [lang] above a combination.



const SELECTOR = 'kbd[data-sf-shortcut]';
const ATTRIBUTE = 'data-sf-shortcut'; // Read, never seen; inline as well, so the words take no room before the
// sheet has arrived (the sheet holds the same, .sf-kbd-spoken).

const UNSEEN = 'position:absolute;inline-size:1px;block-size:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap'; // The words through Core's language rule (SF.pageText, core/js/page-language.js:
// a word registered for sf-kbd, the shipped one, the language without its
// region, English), read from the page's SF so this bundle does not carry a
// second copy of the rule. Without Core, the nearest [lang] and English.

function say(word, node) {
  const pageText = globalThis.SF?.pageText;
  if (typeof pageText === 'function') return pageText(_lang_index_mjs__WEBPACK_IMPORTED_MODULE_2__["default"], word, node, 'sf-kbd');
  const lang = String(node?.closest?.('[lang]')?.getAttribute('lang') || 'en').toLowerCase().split('-')[0];
  return _lang_index_mjs__WEBPACK_IMPORTED_MODULE_2__["default"][lang]?.[word] ?? _lang_index_mjs__WEBPACK_IMPORTED_MODULE_2__["default"].en[word] ?? word;
}
/**
 * Fills one <kbd data-sf-shortcut>: the caps (aria-hidden) and the words a
 * reader says. Again only when what it would write differs.
 */


function fillShortcut(element, apple = (0,_shortcut_js__WEBPACK_IMPORTED_MODULE_0__.isApplePlatform)()) {
  if (!element || element.localName !== 'kbd' || !element.hasAttribute(ATTRIBUTE)) return false;
  const value = element.getAttribute(ATTRIBUTE);
  const view = (0,_shortcut_js__WEBPACK_IMPORTED_MODULE_0__.shortcutView)(value, apple);
  const spoken = (0,_spoken_js__WEBPACK_IMPORTED_MODULE_1__.spokenText)(view.keys, word => say(word, element));
  const mark = `${value}\u0000${(0,_shortcut_js__WEBPACK_IMPORTED_MODULE_0__.resolveKeys)(value)}\u0000${apple}\u0000${spoken}`;
  if (element.__sfShortcut === mark) return false;
  element.__sfShortcut = mark;
  const doc = element.ownerDocument;
  const parts = [];

  if (view.keys.length) {
    const words = doc.createElement('span');
    words.className = 'sf-kbd-spoken';
    words.setAttribute('style', UNSEEN);
    words.textContent = spoken;
    parts.push(words);
  }

  view.keys.forEach((key, at) => {
    if (at && view.join) {
      const join = doc.createElement('span');
      join.className = 'sf-kbd-join';
      join.setAttribute('aria-hidden', 'true');
      join.textContent = '+';
      parts.push(join);
    }

    const cap = doc.createElement('kbd');
    if (key.square) cap.className = 'sf-kbd--square';
    cap.setAttribute('aria-hidden', 'true');
    cap.textContent = key.text;
    parts.push(cap);
  });
  element.classList.add('sf-kbd--group');
  element.replaceChildren(...parts);
  return true;
} // A key of one character is a square (C38): the component decides it, not
// the author (C04). An author wrote <kbd>S</kbd> and got a key wider than
// its height unless the page also wrote sf-kbd--square, while the keys
// data-sf-shortcut fills were squares (content study Kl1, 2026-11-16). A
// key -- a <kbd> with no element inside -- whose text is one character takes
// the class; marked here (data-sf-kbd-square), it gives the class back when
// its text grows. A class the author wrote stays.

const SQUARE = 'sf-kbd--square';
const SQUARE_MARK = 'data-sf-kbd-square';

function oneCharacter(text) {
  return [...String(text || '').trim()].length === 1;
}

function markSquareKey(element) {
  if (!element || element.localName !== 'kbd' || element.firstElementChild) return false;
  if (element.classList.contains('sf-kbd--group')) return false;
  const square = oneCharacter(element.textContent);
  const marked = element.hasAttribute(SQUARE_MARK);

  if (square && !element.classList.contains(SQUARE)) {
    element.classList.add(SQUARE);
    element.setAttribute(SQUARE_MARK, '');
    return true;
  }

  if (!square && marked) {
    element.classList.remove(SQUARE);
    element.removeAttribute(SQUARE_MARK);
    return true;
  }

  return false;
}
/** Marks every one-character key in `root` (and `root` itself). */

function markSquareKeys(root = globalThis.document) {
  if (!root) return 0;
  let marked = 0;
  if (root.localName === 'kbd' && markSquareKey(root)) marked += 1;
  root.querySelectorAll?.('kbd').forEach(element => {
    if (markSquareKey(element)) marked += 1;
  });
  return marked;
}
/** Fills every combination in `root` (and `root` itself). */

function fillShortcuts(root = globalThis.document) {
  if (!root) return 0;
  const apple = (0,_shortcut_js__WEBPACK_IMPORTED_MODULE_0__.isApplePlatform)();
  let filled = 0;
  if (root.matches?.(SELECTOR) && fillShortcut(root, apple)) filled += 1;
  root.querySelectorAll?.(SELECTOR).forEach(element => {
    if (fillShortcut(element, apple)) filled += 1;
  });
  return filled;
} // Once per document, whichever copy of this bundle runs first.

if (typeof document !== 'undefined' && !document.__sfShortcutRoute) {
  document.__sfShortcutRoute = true;

  const fillAll = () => fillShortcuts(document);

  const squareAll = () => markSquareKeys(document);

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      fillAll();
      squareAll();
    }, {
      once: true
    });
  }

  fillAll();
  squareAll(); // Added combinations, a changed value, and a changed [lang] above one. The
  // keys this writes inside a combination carry no data-sf-shortcut, so they
  // ask for nothing again.

  new MutationObserver(records => {
    let languageChanged = false;

    for (const record of records) {
      if (record.type === 'attributes') {
        if (record.attributeName === 'lang') languageChanged = true;else if (record.target instanceof Element) fillShortcuts(record.target);
        continue;
      }

      record.addedNodes.forEach(node => {
        if (node instanceof Element) {
          fillShortcuts(node);
          markSquareKeys(node);
        }
      }); // A key whose text changed: its new text nodes land in the key.

      if (record.target instanceof Element && record.target.localName === 'kbd') markSquareKey(record.target);
    }

    if (languageChanged) fillAll();
  }).observe(document.documentElement, {
    childList: true,
    subtree: true,
    attributes: true,
    attributeFilter: [ATTRIBUTE, 'lang']
  }); // SF.language.use() and words a product registers.

  globalThis.SF?.language?.onChange?.(fillAll); // An action's id as the value (data-sf-shortcut="block.duplicate") reads
  // its keys from the page's registry (SF.shortcuts, core.runtime 1.82.0):
  // drawn again when the registry changes.

  globalThis.SF?.shortcuts?.onChange?.(fillAll);
}

/***/ },

/***/ "151a293c8c90"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   ariaKeyShortcuts: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.ariaKeyShortcuts),
/* harmony export */   formatShortcut: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.formatShortcut),
/* harmony export */   isApplePlatform: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.isApplePlatform),
/* harmony export */   isCharacterShortcut: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.isCharacterShortcut),
/* harmony export */   isCommandShortcut: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.isCommandShortcut),
/* harmony export */   isEditableTarget: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.isEditableTarget),
/* harmony export */   isNotation: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.isNotation),
/* harmony export */   matchesShortcut: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.matchesShortcut),
/* harmony export */   parseShortcut: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.parseShortcut),
/* harmony export */   parseShortcuts: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.parseShortcuts),
/* harmony export */   resolveKeys: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.resolveKeys),
/* harmony export */   shortcutCaps: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.shortcutCaps),
/* harmony export */   shortcutId: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.shortcutId),
/* harmony export */   shortcutView: () => (/* reexport safe */ _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__.shortcutView)
/* harmony export */ });
/* harmony import */ var _core_js_shortcuts_keys_mjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("1277f1ac8cba");
// A key combination as a `shortcut` setting writes it: the one notation, its
// parser, its formatter and its matching live in core since core.runtime
// 1.82.0 (core/js/shortcuts/keys.mjs, beside the page's registry
// SF.shortcuts). This module keeps the names every host imports (sf-button,
// sf-input, sf-search, sf-tooltip, sf-menu-context, the tooltip component and
// the kbd route) and gives core's own functions: there is one table of key
// glyphs and one reading of a combination in the Framework.


/***/ },

/***/ "a17921630512"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   spokenParts: () => (/* binding */ spokenParts),
/* harmony export */   spokenText: () => (/* binding */ spokenText)
/* harmony export */ });
// What a screen reader says for a combination (owner decision C191 (10),
// 2026-11-15): the name of each key in the page's language -- «Command»,
// «Ввод», «Стрелка вверх» -- while the caps stay as printed (⌘, ↵, ↑; on
// Russian keyboards the caps are Latin too). ⌘ alone is read as «place of
// interest» or not at all, so the caps are hidden from the reader and these
// words stand in their place.
//
// The names follow the caps the shared helper prints (js/shortcut.js
// shortcutView), so a combination is heard as it is drawn, on either
// platform: ⌘ is Command, ⌃ Control, ⌥ Option on a Mac; Ctrl, Alt and Win
// elsewhere. A cap without a name of its own -- a letter, a digit, F5, / --
// is said as printed. Each name is a key of the kbd component's words
// (lang/<locale>.json, runtime); nothing here reads the page.
// A cap's word, by what it prints.
const CAP_WORDS = {
  '⌘': 'command',
  '⌃': 'control',
  '⌥': 'option',
  '⇧': 'shift',
  Ctrl: 'ctrl',
  Alt: 'alt',
  Shift: 'shift',
  Win: 'win',
  '↵': 'enter',
  Esc: 'escape',
  Tab: 'tab',
  Space: 'space',
  '⌫': 'backspace',
  Del: 'delete',
  '⌦': 'delete',
  '↑': 'up',
  '↓': 'down',
  '←': 'left',
  '→': 'right',
  Home: 'home',
  End: 'end',
  PgUp: 'pageup',
  PgDn: 'pagedown',
  '+': 'plus'
}; // The signs a key text a page wrote for people (⇧⌘L, given as one cap
// because it is not the notation) is read sign by sign.

const SIGNS = new Set(['⌘', '⌃', '⌥', '⇧', '↵', '⌫', '⌦', '↑', '↓', '←', '→']);
/**
 * The parts a reader says for printed caps, in order: `{word}` for a key
 * with a name of its own (a key of the words), `{text}` for one said as
 * printed.
 */

function spokenParts(caps) {
  const parts = [];

  for (const cap of caps ?? []) {
    const text = String(cap?.text ?? '');
    if (!text) continue;
    const word = CAP_WORDS[text];

    if (word) {
      parts.push({
        word
      });
      continue;
    } // A cap of the page's own text: its signs by name, the rest as printed.


    let rest = '';

    for (const sign of text) {
      if (SIGNS.has(sign)) {
        if (rest.trim()) parts.push({
          text: rest.trim()
        });
        rest = '';
        parts.push({
          word: CAP_WORDS[sign]
        });
      } else {
        rest += sign;
      }
    }

    if (rest.trim()) parts.push({
      text: rest.trim()
    });
  }

  return parts;
}
/** The words for printed caps, each part said by `say(word)`, one space apart. */

function spokenText(caps, say) {
  return spokenParts(caps).map(part => part.word ? say(part.word) : part.text).join(' ');
}

/***/ },

/***/ "da0387538de6"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__),
/* harmony export */   files: () => (/* binding */ files)
/* harmony export */ });
/* harmony import */ var _en_json__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("ea38bd73e984");
// Written by scripts/build-language-packs.mjs from src/core/lang/built-in.json
// (owner decision C282); do not edit. The words this bundle carries: the
// built-in languages' (en); every other language comes from
// a language file (core/lang/<code>.js or its parts).


const files = { en: { runtime: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime } };

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({ en: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime });


/***/ },

/***/ "55a1d1f8ab61"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   closeShortcutsHelp: () => (/* binding */ closeShortcutsHelp),
/* harmony export */   openShortcutsHelp: () => (/* binding */ openShortcutsHelp)
/* harmony export */ });
/* harmony import */ var _component_kbd_js_index_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("571c22df775f");
// The help sheet of SF.shortcuts (core.runtime 1.82.0): every registered
// shortcut by group, with its scope and its keys, in an sf-modal. A chunk of
// its own (core-shortcuts-help), fetched only when a page opens it -- by
// SF.shortcuts.openHelp() or the keys enableHelp() registers («?» outside a
// field, mod+/ anywhere) -- so a page that never asks pays nothing for it.
//
// Built from the Framework's own parts, nothing drawn here: sf-modal holds
// the sheet (its heading, Escape, the close button, focus and its return);
// each combination is a <kbd data-sf-shortcut> that the kbd component fills
// with the platform's caps and the words a screen reader says (C04, C191),
// written by the registry's own formatter. Layout values are the systems'
// (spacing roles: groups apart by --sf-space-1, H6; a heading and its rows
// by --sf-space-1/4, H3; a name and its keys by --sf-space-1/2, H2; the
// heading on the text ladder's step 1/2); no colour of its own.


const MARK = 'data-sf-shortcuts-help';

// English and Russian ship here; a product adds a language with
// SF.language.register('sf-shortcuts', code, words).
const WORDS = {
  en: {
    title: 'Keyboard shortcuts',
    other: 'General',
    field: 'in a field',
    component: 'in a component',
    region: 'in an area',
    global: '',
    empty: 'No keyboard shortcuts on this page.',
  },
  ru: {
    title: 'Сочетания клавиш',
    other: 'Общие',
    field: 'в поле',
    component: 'в компоненте',
    region: 'в области',
    global: '',
    empty: 'На этой странице нет сочетаний клавиш.',
  },
};

function say(word, node) {
  const pageText = globalThis.SF?.pageText;
  if (typeof pageText === 'function') return pageText(WORDS, word, node, 'sf-shortcuts');
  const lang = String(node?.closest?.('[lang]')?.getAttribute('lang') || 'en').toLowerCase().split('-')[0];
  return WORDS[lang]?.[word] ?? WORDS.en[word] ?? word;
}

const SCOPE_ORDER = ['field', 'component', 'region', 'global'];

// The sheet's body: a heading per group, a row per action -- its name, its
// scope when it is not the page's, its keys at the end.
function renderBody(doc, entries, node) {
  // sf-modal shows a slot holder's children: the holder carries the slot,
  // the list inside it the layout.
  const holder = doc.createElement('div');
  holder.setAttribute('slot', 'content');
  const body = doc.createElement('div');
  body.setAttribute('data-sf-shortcuts-list', '');
  body.setAttribute('style', 'display:flex;flex-direction:column;gap:var(--sf-space-1)');
  holder.append(body);
  if (!entries.length) {
    const empty = doc.createElement('p');
    empty.textContent = say('empty', node);
    body.append(empty);
    return holder;
  }
  const groups = new Map();
  for (const entry of entries) {
    const name = entry.group || say('other', node);
    if (!groups.has(name)) groups.set(name, []);
    groups.get(name).push(entry);
  }
  for (const [name, rows] of groups) {
    const section = doc.createElement('section');
    section.setAttribute('style', 'display:flex;flex-direction:column;gap:var(--sf-space-1\\/4)');
    const heading = doc.createElement('h3');
    heading.textContent = name;
    heading.setAttribute('style', 'margin:0;font-size:var(--sf-text-size-1\\/2);line-height:var(--sf-text-height-1\\/2);font-weight:var(--sf-weight--medium);color:var(--sf-on-surface-variant)');
    const list = doc.createElement('ul');
    list.setAttribute('style', 'display:flex;flex-direction:column;margin:0;padding:0;list-style:none');
    rows.sort((a, b) => SCOPE_ORDER.indexOf(a.scope) - SCOPE_ORDER.indexOf(b.scope));
    for (const entry of rows) {
      const row = doc.createElement('li');
      row.setAttribute('style', 'display:flex;align-items:center;justify-content:space-between;gap:var(--sf-space-1\\/2)');
      row.dataset.sfShortcutId = entry.id;
      const label = doc.createElement('span');
      label.textContent = entry.label || entry.id;
      const scope = say(entry.scope, node);
      if (scope) {
        const where = doc.createElement('span');
        where.textContent = ` · ${scope}`;
        where.setAttribute('style', 'color:var(--sf-on-surface-variant)');
        label.append(where);
      }
      const keys = doc.createElement('kbd');
      keys.setAttribute('data-sf-shortcut', entry.keys.split(' ')[0]);
      (0,_component_kbd_js_index_js__WEBPACK_IMPORTED_MODULE_0__.fillShortcut)(keys);
      row.append(label, keys);
      list.append(row);
    }
    section.append(heading, list);
    body.append(section);
  }
  return holder;
}

async function defined(doc, tag, ms = 10000) {
  const registry = doc.defaultView?.customElements;
  if (!registry || registry.get(tag)) return Boolean(registry);
  return Promise.race([
    registry.whenDefined(tag).then(() => true),
    new Promise((settle) => globalThis.setTimeout(() => settle(false), ms)),
  ]);
}

/** Opens the sheet over `doc`, built afresh from the registry's entries. */
async function openShortcutsHelp(registry, {document: doc = globalThis.document, within} = {}) {
  if (!doc?.body) return false;
  const node = within ?? doc.activeElement ?? doc.body;
  let modal = doc.querySelector(`sf-modal[${MARK}]`);
  if (!modal) {
    modal = doc.createElement('sf-modal');
    modal.setAttribute(MARK, '');
    modal.setAttribute('show-footer', 'false');
    doc.body.append(modal);
  }
  modal.setAttribute('heading', say('title', node));
  const entries = registry.list().map((entry) => (entry.id === 'sf.shortcuts.help' && !entry.label ? {...entry, label: say('title', node)} : entry));
  modal.querySelector(':scope > [slot="content"]')?.remove();
  modal.append(renderBody(doc, entries, node));
  if (!(await defined(doc, 'sf-modal'))) return false;
  const answer = await modal.open?.();
  return answer?.outcome ? answer.outcome === 'applied' : true;
}

/** Closes the sheet when it is open. */
async function closeShortcutsHelp(doc = globalThis.document) {
  const modal = doc?.querySelector?.(`sf-modal[${MARK}]`);
  if (!modal?.close) return false;
  await modal.close();
  return true;
}


/***/ },

/***/ "ea38bd73e984"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"title":"Keyboard key","runtime":{"command":"Command","control":"Control","option":"Option","shift":"Shift","ctrl":"Ctrl","alt":"Alt","win":"Windows","enter":"Enter","escape":"Escape","tab":"Tab","space":"Space","backspace":"Backspace","delete":"Delete","up":"Up Arrow","down":"Down Arrow","left":"Left Arrow","right":"Right Arrow","home":"Home","end":"End","pageup":"Page Up","pagedown":"Page Down","plus":"Plus"}}');

/***/ }

}]);