/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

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

/***/ "6f9dd815d727"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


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

/***/ "1277f1ac8cba"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   MODIFIERS: () => (/* binding */ MODIFIERS),
/* harmony export */   ariaKeyShortcuts: () => (/* binding */ ariaKeyShortcuts),
/* harmony export */   formatShortcut: () => (/* binding */ formatShortcut),
/* harmony export */   isApplePlatform: () => (/* binding */ isApplePlatform),
/* harmony export */   isCharacterShortcut: () => (/* binding */ isCharacterShortcut),
/* harmony export */   isCommandShortcut: () => (/* binding */ isCommandShortcut),
/* harmony export */   isEditableTarget: () => (/* binding */ isEditableTarget),
/* harmony export */   isNotation: () => (/* binding */ isNotation),
/* harmony export */   matchesShortcut: () => (/* binding */ matchesShortcut),
/* harmony export */   parseShortcut: () => (/* binding */ parseShortcut),
/* harmony export */   parseShortcuts: () => (/* binding */ parseShortcuts),
/* harmony export */   resolveKeys: () => (/* binding */ resolveKeys),
/* harmony export */   shortcutCaps: () => (/* binding */ shortcutCaps),
/* harmony export */   shortcutId: () => (/* binding */ shortcutId),
/* harmony export */   shortcutView: () => (/* binding */ shortcutView)
/* harmony export */ });
// The one notation of a key combination in the SIMAI Framework, and the one
// place that reads, draws and hears it (core.runtime 1.82.0, owner decision
// 2026-12-10 on the shortcuts study, ui-control
// prototypes/2026-12-10-shortcuts). Three copies stood before: this helper in
// component/kbd/js/shortcut.js (which now re-exports it), sf-search's own
// parseShortcuts/matchesShortcut, and the glyph strings of
// core/js/composition/overlay.mjs ("⌥↑", "⌘D"). All three read through here.
//
// A combination as a `shortcut` setting writes it (sf-button, an entry of
// sf-menu-context, a row of sf-search, SF.shortcuts.register): words joined
// by +, the modifiers first and the key last -- mod+k, shift+/, /, escape.
// `mod` is the platform's command modifier: Cmd on Apple platforms, Ctrl
// elsewhere. Several combinations for one action are separated by spaces
// ("? mod+/"); the first is the one drawn. The glyph form a host already
// wrote ("⌥↑", "⌘D", "⇧⌘Z", "⌫") is read too: ⌘ is mod, ⌃ ctrl, ⌥ alt, ⇧
// shift.
//
// The kbd component owns how a combination reads (owner decision 2026-11-07,
// docs review R030, rule C04): on an Apple platform the modifiers are glyphs
// in the platform's order, side by side (⇧⌘P); elsewhere they are words in
// Ctrl+Shift+P order, and shortcutView() says to join them with + -- the kbd
// sheet shows the joins where keys are plain glyphs (a menu row, a tooltip)
// and hides them between caps, which stand apart. A host renders the view
// and never styles the keys. The caps below are the only table of key
// glyphs in the Framework.
//
// Nothing here holds state: every bundle may carry its own copy. The
// registry that does hold state is SF.shortcuts (./registry.mjs), published
// by core alone on the page's one SF.

const MODIFIERS = Object.freeze(['mod', 'ctrl', 'alt', 'shift', 'meta']);

// What a person reads on a key cap, per platform.
const MAC_CAPS = {mod: '⌘', meta: '⌘', ctrl: '⌃', alt: '⌥', shift: '⇧'};
const OTHER_CAPS = {mod: 'Ctrl', meta: 'Win', ctrl: 'Ctrl', alt: 'Alt', shift: 'Shift'};
// A cap of one character -- a letter, ⌘, ⇧, ↵ -- is a square key; a cap of
// several letters (Esc, Ctrl, Shift) hugs its word (sheet:
// .sf-button-shortcut-key--square). A modifier's cap is the platform's own
// word, so a page printed on a Mac and drawn on Windows widens by the
// difference: the keys are true to their caps, not to the widest platform
// (docs review R010, 2026-11-06).
const KEY_CAPS = {
  enter: '↵', return: '↵', escape: 'Esc', esc: 'Esc', tab: 'Tab', space: 'Space', backspace: '⌫', delete: 'Del',
  up: '↑', down: '↓', left: '←', right: '→', arrowup: '↑', arrowdown: '↓', arrowleft: '←', arrowright: '→',
  home: 'Home', end: 'End', pageup: 'PgUp', pagedown: 'PgDn',
};
// An Apple keyboard's own signs where they differ (component.kbd 1.3.3, CM-9
// of ui-control research 2026-11-14-context-menu): forward delete is ⌦, as
// macOS menus print it; Del is a Windows word.
const MAC_KEY_CAPS = {delete: '⌦'};
// The names of KeyboardEvent.key for the words above.
const KEY_NAMES = {
  enter: 'Enter', return: 'Enter', escape: 'Escape', esc: 'Escape', tab: 'Tab', space: ' ', backspace: 'Backspace',
  delete: 'Delete', up: 'ArrowUp', down: 'ArrowDown', left: 'ArrowLeft', right: 'ArrowRight', arrowup: 'ArrowUp',
  arrowdown: 'ArrowDown', arrowleft: 'ArrowLeft', arrowright: 'ArrowRight', home: 'Home', end: 'End',
  pageup: 'PageUp', pagedown: 'PageDown',
};
// KeyboardEvent.code of the punctuation a shortcut is usually written with,
// so the combination is heard on any keyboard layout.
const PUNCTUATION_CODES = {'/': 'Slash', '.': 'Period', ',': 'Comma', ';': 'Semicolon', "'": 'Quote', '[': 'BracketLeft', ']': 'BracketRight', '-': 'Minus', '=': 'Equal', '`': 'Backquote', '\\': 'Backslash'};
// The glyph form: a modifier sign, and the signs a key is written with.
const GLYPH_MODIFIERS = {'⌘': 'mod', '⌃': 'ctrl', '⌥': 'alt', '⇧': 'shift'};
const GLYPH_KEYS = {'↑': 'up', '↓': 'down', '←': 'left', '→': 'right', '⏎': 'enter', '↵': 'enter', '⎋': 'escape', '⌫': 'backspace', '⌦': 'delete'};
// A function key (F1-F24) reads as its name.
const FUNCTION_KEY = /^f(?:[1-9]|1[0-9]|2[0-4])$/u;

function isApplePlatform() {
  const platform = globalThis.navigator?.userAgentData?.platform || globalThis.navigator?.platform || '';
  return /mac|iphone|ipad|ipod/iu.test(platform);
}

// The glyph form ("⌥↑", "⌘D", "⇧⌘Z", "⌫", "Enter") as words, or null when the
// value is not written so.
function fromGlyphs(text) {
  let rest = text;
  const words = [];
  while ([...rest].length > 1 && GLYPH_MODIFIERS[rest[0]]) {
    words.push(GLYPH_MODIFIERS[rest[0]]);
    rest = rest.slice(1);
  }
  if (!words.length && !GLYPH_KEYS[rest]) return null;
  const key = GLYPH_KEYS[rest] ?? rest.toLowerCase();
  if (!key || /[\s+]/u.test(key)) return null;
  return [...words, key];
}

// Whether a written value is the notation above rather than text a page
// already wrote for people (⇧⌘L, «Ctrl K»): every word but the last a
// modifier, the last one character, a named key or a function key.
function isNotation(value) {
  const text = String(value ?? '').trim().toLowerCase();
  if (!text || /\s/u.test(text.replace(/\s*\+\s*/gu, '+'))) return false;
  if (text === '+') return true;
  const words = text.split('+').map((word) => word.trim());
  if (words.some((word) => !word)) return false;
  const key = words.at(-1) === 'plus' ? '+' : words.at(-1);
  return words.slice(0, -1).every((word) => MODIFIERS.includes(word))
    && ([...key].length === 1 || key in KEY_CAPS || FUNCTION_KEY.test(key));
}

// The keys a value stands for: a registered action's id ("block.duplicate")
// gives that action's keys, read from the page's one registry, so a menu
// entry, a tooltip or a <kbd data-sf-shortcut> names the action and never
// repeats its keys. Anything else is the value itself.
function resolveKeys(value) {
  const text = String(value ?? '').trim();
  if (!text || isNotation(text)) return text;
  const entry = globalThis.SF?.shortcuts?.get?.(text);
  return entry && typeof entry.keys === 'string' ? entry.keys : text;
}

// The first of several combinations written for one action ("? mod+/" is
// "?"); a value that is not a list of notations stays whole.
function firstCombination(value) {
  const text = String(value ?? '').trim();
  const parts = text.replace(/\s*\+\s*/gu, '+').split(/\s+/u);
  return parts.length > 1 && parts.every((one) => isNotation(one)) ? parts[0] : text;
}

/**
 * The combination as parts: `{modifiers: Set, key}`, or null when there is
 * none. `+` as the key itself is written `mod+plus`. The glyph form is read
 * too, and a registered action's id gives its first combination.
 */
function parseShortcut(value) {
  const raw = firstCombination(resolveKeys(value));
  if (!raw) return null;
  const glyphs = isNotation(raw) && !GLYPH_KEYS[raw] ? null : fromGlyphs(raw);
  const text = raw.toLowerCase();
  const words = glyphs ?? (text === '+' ? ['+'] : text.split('+').map((word) => word.trim()).filter(Boolean));
  if (!words.length) return null;
  const key = words.at(-1) === 'plus' ? '+' : words.at(-1);
  const modifiers = new Set(words.slice(0, -1).filter((word) => MODIFIERS.includes(word)));
  return {modifiers, key};
}

/**
 * Every combination a value names, separated by spaces ("? mod+/"), each as
 * parseShortcut gives it. A registered action's id gives all of its keys.
 */
function parseShortcuts(value) {
  const text = resolveKeys(value).trim();
  if (!text) return [];
  const parts = text.replace(/\s*\+\s*/gu, '+').split(/\s+/u);
  return parts.map((one) => parseShortcut(one)).filter(Boolean);
}

/**
 * The combination in one canonical form for this platform, so two
 * spellings of one press compare equal: mod is meta on an Apple platform
 * and ctrl elsewhere, the modifiers in ctrl, alt, shift, meta order and the
 * key last, a named key by one name ("esc" is "escape", "up" "arrowup").
 */
function shortcutId(parsed, apple = isApplePlatform()) {
  if (!parsed) return '';
  const has = (name) => parsed.modifiers.has(name);
  const held = {
    ctrl: has('ctrl') || (has('mod') && !apple),
    alt: has('alt'),
    shift: has('shift'),
    meta: has('meta') || (has('mod') && apple),
  };
  const key = KEY_NAMES[parsed.key] ? KEY_NAMES[parsed.key].toLowerCase().replace(/^ $/u, 'space') : parsed.key;
  return [...Object.keys(held).filter((name) => held[name]), key].join('+');
}

/**
 * What the keys read, one cap per key in the platform's words: {text, square},
 * square when the cap is one character.
 */
function shortcutCaps(parsed, apple = isApplePlatform()) {
  if (!parsed) return [];
  const caps = apple ? MAC_CAPS : OTHER_CAPS;
  const order = apple ? ['ctrl', 'alt', 'shift', 'mod', 'meta'] : ['mod', 'ctrl', 'meta', 'alt', 'shift'];
  const modifiers = [];
  for (const name of order.filter((one) => parsed.modifiers.has(one))) {
    // On a Mac mod and meta are one key, elsewhere mod and ctrl.
    if (modifiers.includes(caps[name])) continue;
    modifiers.push(caps[name]);
  }
  const key = (apple ? MAC_KEY_CAPS[parsed.key] : undefined) ?? KEY_CAPS[parsed.key] ?? (parsed.key.length === 1 ? parsed.key.toUpperCase() : parsed.key.charAt(0).toUpperCase() + parsed.key.slice(1));
  return [...modifiers, key].map((text) => ({text, square: [...text].length === 1}));
}

/**
 * What a host draws for a `shortcut` value: {keys: [{text, square}], join},
 * the keys in this platform's words and whether they are joined with + (not
 * on an Apple platform, and only between keys). A registered action's id
 * draws that action's first combination. A value that is not the notation --
 * text a page wrote for people, such as ⇧⌘L -- is one key of that text.
 * Empty: no keys.
 */
function shortcutView(value, apple = isApplePlatform()) {
  const text = firstCombination(resolveKeys(value));
  if (!text) return {keys: [], join: false};
  if (!isNotation(text)) return {keys: [{text, square: [...text].length === 1}], join: false};
  const keys = shortcutCaps(parseShortcut(text), apple);
  return {keys, join: !apple && keys.length > 1};
}

/**
 * The combination as one line of text in this platform's words, for a
 * place that holds text only (a title, a status message): ⇧⌘Z on an Apple
 * platform, Ctrl+Shift+Z elsewhere.
 */
function formatShortcut(value, apple = isApplePlatform()) {
  const view = shortcutView(value, apple);
  return view.keys.map((key) => key.text).join(view.join ? '+' : '');
}

/** The value of aria-keyshortcuts (WAI-ARIA 1.2): Meta+K, Control+K, /. */
function ariaKeyShortcuts(parsed, apple = isApplePlatform()) {
  if (!parsed) return '';
  const names = [];
  if (parsed.modifiers.has('ctrl') || (parsed.modifiers.has('mod') && !apple)) names.push('Control');
  if (parsed.modifiers.has('alt')) names.push('Alt');
  if (parsed.modifiers.has('shift')) names.push('Shift');
  if (parsed.modifiers.has('meta') || (parsed.modifiers.has('mod') && apple)) names.push('Meta');
  const key = KEY_NAMES[parsed.key] ?? (parsed.key === ' ' ? 'Space' : parsed.key.length === 1 ? parsed.key.toUpperCase() : parsed.key);
  return [...names, key === ' ' ? 'Space' : key].join('+');
}

// Whether the event's key is the combination's key. The printed key
// (KeyboardEvent.key) decides first. The physical key (KeyboardEvent.code)
// stands in only when the printed key is not a key of the same kind: a letter
// binding hears its code when the key printed no Latin letter (Cyrillic,
// Greek, a Mac's Option glyph), a digit binding when it printed no digit
// (AZERTY's & é "), punctuation as before. So mod+k works where the key types
// «л», while on QWERTZ, where Z and Y swap places, mod+z is the key that
// prints z and never the one in Y's place (desk return R1, 2026-12-11: the
// code match made one press fit both mod+z and mod+y).
function sameKey(event, key) {
  const name = KEY_NAMES[key];
  if (name) return event.key === name;
  const printed = String(event.key);
  if (printed.toLowerCase() === key) return true;
  if (/^[a-z]$/u.test(key)) return !/^[a-z]$/iu.test(printed) && event.code === `Key${key.toUpperCase()}`;
  if (/^[0-9]$/u.test(key)) return !/^[0-9]$/u.test(printed) && event.code === `Digit${key}`;
  return PUNCTUATION_CODES[key] !== undefined && event.code === PUNCTUATION_CODES[key];
}

/**
 * Whether a keydown is the combination. `modEither`: mod (and ctrl or meta
 * written alone) is Command or Control, whichever is held, on every platform
 * -- sf-search's and the composition overlay's reading, kept as they were.
 */
function matchesShortcut(event, parsed, apple = isApplePlatform(), {modEither = false} = {}) {
  if (!parsed || !event) return false;
  const has = (name) => parsed.modifiers.has(name);
  if (modEither) {
    const command = has('mod') || has('ctrl') || has('meta');
    const both = has('ctrl') && has('meta');
    const ctrl = Boolean(event.ctrlKey);
    const meta = Boolean(event.metaKey);
    if (both ? !(ctrl && meta) : command ? ctrl === meta : (ctrl || meta)) return false;
  } else {
    const wants = {
      ctrl: has('ctrl') || (has('mod') && !apple),
      meta: has('meta') || (has('mod') && apple),
    };
    if (Boolean(event.ctrlKey) !== wants.ctrl || Boolean(event.metaKey) !== wants.meta) return false;
  }
  if (Boolean(event.altKey) !== has('alt')) return false;
  // Shift is part of typing a punctuation mark on many layouts (? is shift+/):
  // a combination that does not name it does not mind it for punctuation, and
  // minds it for a letter, a digit or a named key.
  const punctuation = parsed.key.length === 1 && !/^[a-z0-9]$/u.test(parsed.key);
  if (!punctuation && Boolean(event.shiftKey) !== has('shift')) return false;
  if (punctuation && has('shift') && !event.shiftKey) return false;
  return sameKey(event, parsed.key);
}

/** A combination with mod, ctrl, alt or meta is a command even in a field. */
function isCommandShortcut(parsed) {
  return Boolean(parsed) && ['mod', 'ctrl', 'alt', 'meta'].some((name) => parsed.modifiers.has(name));
}

/** A combination that types a character when pressed in a field: a key of one character, with or without Shift. */
function isCharacterShortcut(parsed) {
  return Boolean(parsed) && !isCommandShortcut(parsed) && [...parsed.key].length === 1;
}

/** Whether focus is where a person types: a field, a select or editable text. */
function isEditableTarget(target) {
  const element = typeof globalThis.Element === 'function' && target instanceof globalThis.Element ? target : null;
  if (!element) return false;
  if (element.isContentEditable) return true;
  const tag = element.localName;
  if (tag === 'textarea' || tag === 'select') return true;
  if (tag !== 'input') return false;
  const type = (element.getAttribute('type') || 'text').toLowerCase();
  return !['button', 'submit', 'reset', 'checkbox', 'radio', 'range', 'color', 'file', 'image', 'hidden'].includes(type);
}


/***/ },

/***/ "ea38bd73e984"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"title":"Keyboard key","runtime":{"command":"Command","control":"Control","option":"Option","shift":"Shift","ctrl":"Ctrl","alt":"Alt","win":"Windows","enter":"Enter","escape":"Escape","tab":"Tab","space":"Space","backspace":"Backspace","delete":"Delete","up":"Up Arrow","down":"Down Arrow","left":"Left Arrow","right":"Right Arrow","home":"Home","end":"End","pageup":"Page Up","pagedown":"Page Down","plus":"Plus"}}');

/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	const __webpack_module_cache__ = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		const cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		const module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		if (!(moduleId in __webpack_modules__)) {
/******/ 			delete __webpack_module_cache__[moduleId];
/******/ 			const e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/************************************************************************/
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter/value functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			if(Array.isArray(definition)) {
/******/ 				var i = 0;
/******/ 				while(i < definition.length) {
/******/ 					var key = definition[i++];
/******/ 					var binding = definition[i++];
/******/ 					if(!__webpack_require__.o(exports, key)) {
/******/ 						if(binding === 0) {
/******/ 							Object.defineProperty(exports, key, { enumerable: true, value: definition[i++] });
/******/ 						} else {
/******/ 							Object.defineProperty(exports, key, { enumerable: true, get: binding });
/******/ 						}
/******/ 					} else if(binding === 0) { i++; }
/******/ 				}
/******/ 			} else {
/******/ 				for(var key in definition) {
/******/ 					if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 						Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 					}
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/
/************************************************************************/
let __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be isolated against other modules in the chunk.
(() => {
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _scss_index_scss__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("6f9dd815d727");
/* harmony import */ var _js_index_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("571c22df775f");
 // A combination written as notation in text, <kbd data-sf-shortcut="mod+k">
// (owner decision C191, 2026-11-15): filled with the shared helper's caps and
// the spoken names of the keys.


})();

/******/ })()
;