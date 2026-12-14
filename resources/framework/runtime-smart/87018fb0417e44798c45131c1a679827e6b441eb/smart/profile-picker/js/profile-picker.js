/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "cb6d39a52a42"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   PanelScrollbar: () => (/* binding */ PanelScrollbar),
/* harmony export */   scrollbarTakesRoom: () => (/* binding */ scrollbarTakesRoom)
/* harmony export */ });
// The scrollbar of a dropping panel stands in the inline-end inset only while
// it takes room (owner C07, docs review R029, 2026-11-07): the area that
// scrolls the rows gives up its inline-end padding then, and keeps it beside an
// overlay scrollbar or none. The sheets draw the track (the inset, the thumb,
// the inset -- src/component/context-menu/scss/_panel.scss); this marks the
// area with a class while its scrollbar takes room, read from offsetWidth -
// clientWidth past the borders whenever the area is drawn or changes its size
// (a narrowed search, a panel fitted to its room, a window made smaller).
// Used by sf-menu-context, sf-dropdown's list, sf-input-lookup and
// sf-profile-picker.
function scrollbarTakesRoom(area) {
  const style = getComputedStyle(area);
  const borders = (parseFloat(style.borderLeftWidth) || 0) + (parseFloat(style.borderRightWidth) || 0);
  return area.offsetWidth - area.clientWidth - borders > 0;
}
class PanelScrollbar {
  constructor() {
    this.area = null;
    this.name = '';
    this.observer = null;
  } // Watch `area` (or nothing, given null) and mark it with `name`. A new area
  // releases the old one and takes its mark off.


  watch(area, name) {
    if (area !== this.area || name !== this.name) {
      this.observer?.disconnect();
      if (this.area && this.name) this.area.classList.remove(this.name);
      this.area = area ?? null;
      this.name = name;

      if (this.area && typeof ResizeObserver === 'function') {
        // The mark moves the area's padding, so it is written on the next
        // frame: written in the observer's own call it would resize what is
        // observed while the observer delivers (a ResizeObserver loop).
        this.observer ??= new ResizeObserver(() => requestAnimationFrame(() => this.mark()));
        this.observer.observe(this.area);
      }
    }

    this.mark();
  }

  mark() {
    const area = this.area;
    if (!area?.isConnected || !this.name) return;
    const takesRoom = scrollbarTakesRoom(area);
    if (area.classList.contains(this.name) !== takesRoom) area.classList.toggle(this.name, takesRoom);
  }

  disconnect() {
    this.observer?.disconnect();
    this.observer = null;
    if (this.area && this.name) this.area.classList.remove(this.name);
    this.area = null;
    this.name = '';
  }

}

/***/ },

/***/ "4dcf76c21762"
(module, __webpack_exports__, __webpack_require__) {

__webpack_require__.a(module, async (__webpack_handle_async_dependencies__, __webpack_async_result__) => { try {
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   anchorFloating: () => (/* binding */ anchorFloating),
/* harmony export */   floatEngine: () => (/* binding */ floatEngine),
/* harmony export */   supportsCssAnchoring: () => (/* binding */ supportsCssAnchoring)
/* harmony export */ });
/* harmony import */ var _position_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("116963e5e31b");
var __webpack_async_dependencies__ = __webpack_handle_async_dependencies__([_position_js__WEBPACK_IMPORTED_MODULE_0__]);
var __webpack_async_dependencies_result__ = (__webpack_async_dependencies__.then ? (await __webpack_async_dependencies__)() : __webpack_async_dependencies__);
_position_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_async_dependencies_result__[0];
/* harmony import */ var _position_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_position_js__WEBPACK_IMPORTED_MODULE_0__);
// The floating-surface engine of C59 (owner decision 2026-11-11), internal to
// the Framework. It is not on window.SF and not in the public JS API contract
// (dispatcher 2026-11-11: a public engine name is an owner-level API decision,
// taken once the later kinds prove the shape).
//
// Decision C452 (owner, 2026-11-29): every Framework popup -- menus, dropdowns,
// filter windows, tooltips, popovers -- is moved by the browser (CSS anchor
// positioning) or lives inside the scrolling container. The script engine
// (SF.Position, Floating UI) is only a fallback, never switched on for good by
// one stale read, and no per-frame script moves a popup on scroll. Every
// component that anchors a surface does it here, not through
// SF.Position.anchor() directly.
//
// It places a panel by CSS anchor positioning (anchor-name, position-area,
// position-try-fallbacks and @position-try rules) where the browser has it and
// the panel stands in the top layer, and by SF.Position (Floating UI)
// everywhere else: no CSS anchor positioning, a reference that draws no single
// box, a panel outside the top layer. The CSS tactics follow SF.Position's
// middleware: flip to the other side, shift along the edge (an aligned panel
// to the window's edge less the padding), fit the height (the side with more
// room, a panel that misses it by less than the padding taking its whole
// height, R018) and take the reference's width (matchWidth). Only when no
// tactic keeps the panel in the window clear of its trigger -- read once the
// page is at rest -- does the script place it, and the browser takes it back
// at the next rest where a tactic fits again. It builds on SF.Position's
// public API only; position.js itself is not changed here.
//
// While the page scrolls the browser moves the panel and nothing is read:
// during a scroll Chrome reports an anchored panel's box a frame stale (a
// sticky chip row that un-sticks read 2-40 px over the chip, owner remark R42),
// and such a read once switched the script on for the rest of the opening.
// The side, the arrow and onPosition are read again when the scroll ends.
//
// Both engines say the side the panel took in data-sf-side (block-start,
// block-end, inline-start, inline-end) and, asked (arrow: true), where the
// reference's centre is in the panel's box: --sf-position-arrow-x and -y, in
// px, kept arrowPadding from the panel's corners.


const positioning = () => globalThis.SF?.Position || (_position_js__WEBPACK_IMPORTED_MODULE_0___default()); // <html data-sf-position-engine="script"> keeps the script on a page (a
// diagnostic, and the tests' way to drive the fallback).


const ENGINE_ATTRIBUTE = 'data-sf-position-engine'; // Anchor names are document-wide: every bundle that carries this module counts
// on one shared counter, not on a module-scope one of its own.

const COUNTER = Symbol.for('sf.float-anchor.names');

function nextAnchorName() {
  globalThis[COUNTER] = (globalThis[COUNTER] || 0) + 1;
  return `--sf-anchor-${globalThis[COUNTER]}`;
} // The name is given by a rule, not by the reference's inline style: a Smart
// host's \`style\` is its author style, handed to its template root (an inline
// anchor-name never reached the host's box), and its style attribute is
// rewritten on every render. The reference carries the names in
// data-sf-float-anchor; one adopted sheet per document or shadow root holds a
// rule per name, and the panel's @position-try rules, kept on a shared global
// as the counter is.


const ANCHOR_ATTRIBUTE = 'data-sf-float-anchor';
const SHEETS = Symbol.for('sf.float-anchor.sheets');

function anchorSheet(root) {
  if (!root || !('adoptedStyleSheets' in root)) return null;
  const sheets = globalThis[SHEETS] || (globalThis[SHEETS] = new WeakMap());
  let entry = sheets.get(root);

  if (!entry) {
    const view = (root.ownerDocument || root).defaultView || globalThis;
    if (typeof view.CSSStyleSheet !== 'function') return null;
    entry = {
      sheet: new view.CSSStyleSheet(),
      rules: new Map()
    };
    root.adoptedStyleSheets = [...root.adoptedStyleSheets, entry.sheet];
    sheets.set(root, entry);
  }

  return entry;
}

function writeAnchorRules(entry) {
  entry.sheet.replaceSync([...entry.rules.values()].join('\n'));
}

function supportsCssAnchoring() {
  try {
    return typeof CSS !== 'undefined' && CSS.supports('anchor-name: --sf-a') && CSS.supports('position-area: bottom span-right') && CSS.supports('position-try-fallbacks: flip-block') && CSS.supports('justify-self: anchor-center');
  } catch {
    return false;
  }
} // The keyword a fitted height is written with: the room the area leaves, less
// the gap (a margin).

function stretchKeyword() {
  try {
    if (CSS.supports('max-height: stretch')) return 'stretch';
    if (CSS.supports('max-height: -webkit-fill-available')) return '-webkit-fill-available';
  } catch {
    /* no CSS.supports */
  }

  return '';
}

function supportsAnchorSize() {
  try {
    return CSS.supports('width: anchor-size(width)');
  } catch {
    return false;
  }
}

function inTopLayer(element) {
  try {
    return element.matches(':popover-open') || element.matches(':modal');
  } catch {
    return false;
  }
}

const drawsNoBox = element => getComputedStyle(element).display === 'contents'; // The box CSS anchors to: the reference itself, or for a host that draws no
// box of its own (every Smart host is display: contents) the one box it draws
// -- sf-button's <button>. A host that draws several boxes, or none, has no
// single box to anchor to: the script measures their union.


function cssAnchorOf(reference) {
  if (!(reference instanceof Element)) return null;
  if (!drawsNoBox(reference)) return reference;
  const found = [];

  const walk = element => {
    for (const child of element.children) {
      if (drawsNoBox(child)) walk(child);else if (child.getClientRects().length) found.push(child);
      if (found.length > 1) return;
    }
  };

  walk(reference);
  return found.length === 1 ? found[0] : null;
}
/** The engine a panel is placed by: 'css' or 'script'. */


function floatEngine(reference, floating, options = {}) {
  if (floating?.ownerDocument?.documentElement?.getAttribute(ENGINE_ATTRIBUTE) === 'script') return 'script';
  if (!supportsCssAnchoring()) return 'script';
  if (options.fitHeight && !stretchKeyword()) return 'script';
  if (options.matchWidth && !supportsAnchorSize()) return 'script';
  const box = cssAnchorOf(reference);
  if (!box) return 'script';
  if (!anchorSheet(box.getRootNode())) return 'script';
  if (box.getRootNode() !== floating.getRootNode() || !inTopLayer(floating)) return 'script';
  return 'css';
} // Floating UI mirrors start/end alignment for a right-to-left element; the CSS
// area is physical, so the mirrored placement is written out.

function mirroredPlacement(placement, rtl) {
  const [side, align] = placement.split('-');
  if (!rtl || !align || side !== 'top' && side !== 'bottom') return placement;
  return `${side}-${align === 'start' ? 'end' : 'start'}`;
}

const OPPOSITE = {
  top: 'bottom',
  bottom: 'top',
  left: 'right',
  right: 'left'
};
const OTHER_ALIGN = {
  start: 'end',
  end: 'start'
};

function measuredSide(box, panel) {
  if (panel.bottom <= box.top + 1) return 'top';
  if (panel.top >= box.bottom - 1) return 'bottom';
  if (panel.right <= box.left + 1) return 'left';
  return 'right';
} // One way to stand at the anchor, as declarations: the side, the alignment
// (start, end, or none -- centred), shifted (along the edge, to the window's
// edge less the padding) or not, and the height: natural, loose (natural, into
// the far padding: a panel that misses its room by less than the padding takes
// its whole height, R018) or fitted (the room on that side). The area carries
// the gap as a margin and the window's padding as insets; across the side the
// insets are SF.Position's edges (a field nearer the window's edge than the
// padding lets its panel reach that edge too).


function placementDeclarations({
  side,
  align,
  shift = false,
  height = 'natural'
}, metrics) {
  const across = side === 'top' || side === 'bottom';
  const [low, high] = across ? ['left', 'right'] : ['top', 'bottom'];
  const span = shift || !align ? 'span-all' : across ? align === 'start' ? 'span-right' : 'span-left' : align === 'start' ? 'span-bottom' : 'span-top';
  const insets = {
    top: metrics.padding,
    right: metrics.padding,
    bottom: metrics.padding,
    left: metrics.padding
  };
  insets[OPPOSITE[side]] = '0px';
  if (height === 'loose') insets[side] = '0px';
  insets[low] = metrics.edges[low];
  insets[high] = metrics.edges[high];
  if (align && !shift) insets[align === 'start' ? low : high] = '0px';
  const margins = {
    top: '0px',
    right: '0px',
    bottom: '0px',
    left: '0px'
  };
  margins[OPPOSITE[side]] = metrics.gap;
  if (align && !shift && metrics.alignment) margins[align === 'start' ? low : high] = metrics.alignment;
  const declarations = [['position-area', `${side} ${span}`]];

  for (const edge of ['top', 'right', 'bottom', 'left']) declarations.push([edge, insets[edge]], [`margin-${edge}`, margins[edge]]); // Physical words: start and end of self-alignment follow the direction, the
  // area does not (a shifted panel in RTL stood at the wrong edge).


  const self = !align ? 'anchor-center' : !shift ? 'normal' : across ? align === 'start' ? 'right' : 'left' : align === 'start' ? 'end' : 'start';
  declarations.push([across ? 'justify-self' : 'align-self', self], [across ? 'align-self' : 'justify-self', 'normal']);
  if (height === 'fit') declarations.push(['max-height', metrics.stretch]);
  return declarations;
} // The browser tries at most five fallbacks (Chrome 153: a sixth is never
// reached), so the plan decides at rest what does not change while the page
// scrolls -- across the side for a panel above or below (a vertical scroll
// moves it along the side only), the side itself for a panel beside -- and
// leaves the browser only what a scroll can change.
//
// Above or below: the alignment that keeps the panel in the window, else the
// shift (tactic 'shift', SF.Position's order: the preferred alignment, else
// shifted; tactic 'flip', sf-popover's since C59 S1 and a point's: the
// preferred, the other, else shifted). The browser tries the other side, then
// -- fitHeight -- the side with more room loose (R018) and fitted, as
// SF.Position's flip and size choose when neither side fits.
//
// Beside: the side that has the room (else the one with more), and the browser
// tries the other alignment (tactic 'flip') and the shift along the side.


function plan(side, align, settings, geometry) {
  const across = side === 'top' || side === 'bottom';
  const flipped = OPPOSITE[side];
  const {
    box,
    width: panelWidth,
    viewport,
    gap,
    padding,
    edges
  } = geometry;
  const rooms = {
    top: box.top,
    bottom: viewport.height - box.bottom,
    left: box.left,
    right: viewport.width - box.right
  };

  if (across) {
    let cross = {
      align
    };

    if (align && Number.isFinite(panelWidth)) {
      const fits = a => a === 'start' ? box.left + panelWidth <= viewport.width - edges.right + 0.5 : box.right - panelWidth >= edges.left - 0.5;

      if (!fits(align)) {
        if (settings.tactic === 'flip' && fits(OTHER_ALIGN[align])) cross = {
          align: OTHER_ALIGN[align]
        };else if (settings.shift) cross = {
          align,
          shift: true
        };
      }
    }

    const tries = settings.flip ? [{
      side: flipped,
      ...cross
    }] : [];

    if (settings.fitHeight) {
      const more = settings.flip && rooms[flipped] > rooms[side] ? flipped : side;
      tries.push({
        side: more,
        ...cross,
        height: 'loose'
      }, {
        side: more,
        ...cross,
        height: 'fit'
      });
    }

    return {
      base: {
        side,
        ...cross
      },
      tries
    };
  }

  let chosen = side;

  if (settings.flip && Number.isFinite(panelWidth)) {
    const fits = s => rooms[s] >= gap + panelWidth + padding - 0.5;

    if (!fits(side)) chosen = fits(flipped) || rooms[flipped] > rooms[side] ? flipped : side;
  }

  const tries = [];
  if (align && settings.tactic === 'flip') tries.push({
    side: chosen,
    align: OTHER_ALIGN[align]
  });
  if (align && settings.shift) tries.push({
    side: chosen,
    align,
    shift: true
  });
  return {
    base: {
      side: chosen,
      align
    },
    tries,
    room: rooms[chosen]
  };
}

const CSS_WRITTEN = ['position', 'top', 'right', 'bottom', 'left', 'margin', 'max-width', 'max-height', 'position-anchor', 'position-area', 'position-try-fallbacks', 'position-try-order', 'justify-self', 'align-self'];
const ARROW_WRITTEN = ['--sf-position-arrow-x', '--sf-position-arrow-y']; // A scroll that has not ended: no event for this long, or a scrollend.

const SETTLE_MS = 120;
/**
 * Keeps `floating` anchored to `reference`, by CSS where it can and by
 * SF.Position.anchor() where it cannot. options: SF.Position.anchor()'s
 * (side, align, offset, padding, flip, shift, fitHeight, matchWidth,
 * alignmentOffset, topLayer, onPosition) plus arrow, arrowPadding and tactic
 * ('shift', SF.Position's order, or 'flip', sf-popover's). As in
 * SF.Position.anchor(), the panel is lifted into the top layer unless
 * topLayer is false. Returns {update(), stop(), side, engine}.
 */

function anchorFloating(reference, floating, options = {}) {
  const Position = positioning(); // A point -- a reference of no size, where a right-click or a long press
  // was (sf-menu-context, C164 (1)) -- opens as system menus do: the other
  // alignment first, then the other side (SF.Position flips a point on both
  // axes).

  const point = reference instanceof Element && reference.getClientRects().length > 0 && reference.getBoundingClientRect().width === 0 && reference.getBoundingClientRect().height === 0;
  const settings = {
    side: 'block-end',
    align: 'start',
    offset: 'var(--sf-space-1\\/4)',
    padding: 'var(--sf-space-1\\/2)',
    alignmentOffset: 0,
    flip: true,
    shift: true,
    fitHeight: false,
    matchWidth: false,
    topLayer: true,
    arrow: false,
    arrowPadding: 'var(--sf-space-1)',
    tactic: point ? 'flip' : 'shift',
    ...options
  };
  const style = floating.style;
  const written = [...CSS_WRITTEN, ...(settings.matchWidth === 'min' ? ['min-width'] : settings.matchWidth ? ['width'] : [])];
  const saved = [...written, ...ARROW_WRITTEN].map(name => [name, style.getPropertyValue(name), style.getPropertyPriority(name)]);

  const restore = names => {
    for (const [name, value, priority] of saved) {
      if (!names.includes(name)) continue;
      if (value) style.setProperty(name, value, priority);else style.removeProperty(name);
    }
  }; // Lifted before its caps are read and its engine chosen, as SF.Position
  // lifts it: the panel is measured where it is drawn.


  const lower = settings.topLayer ? Position.liftToTopLayer?.(floating) ?? null : null;
  const forced = floating.ownerDocument?.documentElement?.getAttribute(ENGINE_ATTRIBUTE) === 'script';
  const controller = {
    side: settings.side,
    engine: floatEngine(reference, floating, settings),
    stopped: false
  };
  const view = floating.ownerDocument.defaultView;
  const anchorBox = cssAnchorOf(reference);
  let script = null;
  let anchorName = '';
  let lastScroll = -Infinity;
  let written_ = ''; // The panel's natural width and what it was measured for: the anchor's
  // width and inline place, the window, and the panel's own size changes.

  let natural = NaN;
  let measuredFor = '';

  const writeArrow = (box, panel) => {
    if (!settings.arrow) return;
    const inset = Position.resolveLength(settings.arrowPadding, reference.parentElement);

    const clamp = (value, whole) => {
      const edge = Math.min(inset, whole / 2);
      return Math.max(edge, Math.min(whole - edge, value));
    };

    style.setProperty('--sf-position-arrow-x', `${Math.round(clamp(box.left + box.width / 2 - panel.left, panel.width))}px`);
    style.setProperty('--sf-position-arrow-y', `${Math.round(clamp(box.top + box.height / 2 - panel.top, panel.height))}px`);
  }; // The panel's anchor: its name in the anchor box's data-sf-float-anchor and
  // a rule that gives the box that name, beside any it already has. If
  // something takes the attribute away, it is written again before the next
  // paint (a MutationObserver runs in the same task's microtasks).
  // The sheet the name was written in: an anchor taken out of the document
  // (a row removed while its menu closes) has no sheet of its own any more,
  // and its rules are still released from the sheet that holds them.


  let nameSheet = null;

  const holdAnchorName = () => {
    const entry = anchorName ? nameSheet : anchorSheet(anchorBox.getRootNode());
    if (!entry) return;

    if (!anchorName) {
      anchorName = nextAnchorName();
      nameSheet = entry;
      const current = getComputedStyle(anchorBox).getPropertyValue('anchor-name').trim();
      const names = current && current !== 'none' ? current.split(',').map(name => name.trim()).filter(Boolean) : [];
      entry.rules.set(anchorName, `[${ANCHOR_ATTRIBUTE}~="${anchorName}"] { anchor-name: ${[...names, anchorName].join(', ')}; }`);
      writeAnchorRules(entry);
    }

    const held = (anchorBox.getAttribute(ANCHOR_ATTRIBUTE) || '').split(/\s+/u).filter(Boolean);
    if (!held.includes(anchorName)) anchorBox.setAttribute(ANCHOR_ATTRIBUTE, [...held, anchorName].join(' '));
  };

  const releaseAnchorName = () => {
    if (!anchorName) return;
    const entry = nameSheet;
    nameSheet = null;

    if (entry) {
      entry.rules.delete(anchorName);
      entry.rules.delete(`${anchorName}|try`);
      writeAnchorRules(entry);
    }

    const rest = (anchorBox.getAttribute(ANCHOR_ATTRIBUTE) || '').split(/\s+/u).filter(name => name && name !== anchorName);
    if (rest.length) anchorBox.setAttribute(ANCHOR_ATTRIBUTE, rest.join(' '));else anchorBox.removeAttribute(ANCHOR_ATTRIBUTE);
    anchorName = '';
    written_ = '';
    natural = NaN;
  }; // The script: SF.Position.anchor(), which writes data-sf-side itself; the
  // arrow is read after each placement. It is the fallback: the panel was
  // lifted here, so it does not lift it again.


  const startScript = () => {
    controller.engine = 'script';
    script = Position.anchor(reference, floating, { ...settings,
      topLayer: false,
      onPosition: position => {
        controller.side = position.side;
        writeArrow(Position.referenceRect(reference), floating.getBoundingClientRect());
        settings.onPosition?.({ ...position,
          engine: 'script'
        });
      }
    });
  };

  const stopScript = () => {
    script?.stop();
    script = null;
  }; // The author's caps, read before anything is written inline.


  const authored = getComputedStyle(floating);

  const capOf = value => Number.isFinite(parseFloat(value)) && !String(value).trim().endsWith('%') ? parseFloat(value) : Infinity;

  const widthCap = capOf(authored.maxWidth);
  const heightCap = capOf(authored.maxHeight); // The gap and the padding in pixels, for the plan's decisions (each length
  // of a token is a probe that restyles the page: once per window size and
  // density, never per frame).

  let lengths = null;

  const lengthsNow = () => {
    const context = reference.parentElement;
    const density = reference.closest?.('[data-sf-density]')?.getAttribute('data-sf-density') || '';
    const key = `${view.innerWidth}x${view.innerHeight}|${density}`;

    if (!lengths || lengths.key !== key) {
      lengths = {
        key,
        gap: Position.resolveLength(settings.offset, context),
        padding: Position.resolveLength(settings.padding, context)
      };
    }

    return lengths;
  }; // CSS: the browser places it. The area, the tries and the caps are written
  // at an opening, a resize, a size change and the end of a scroll -- never
  // per frame -- and only when they changed.


  const writeCss = (box, measuredWidth, measure = false) => {
    const rtl = getComputedStyle(reference).direction === 'rtl'; // The gap and the window's padding are written as the lengths they were
    // given (var(--sf-space-…) follows a density change at once, with no
    // resize and no reopen); only the caps and the plan need numbers.

    const length = value => typeof value === 'number' ? `${value}px` : String(value || 0);

    const width = document.documentElement.clientWidth;
    const height = document.documentElement.clientHeight;
    const padding = length(settings.padding);
    const numbers = lengthsNow(); // SF.Position's edges: a field nearer the window's edge than the padding
    // lets its panel reach that edge too.

    const nearest = distance => Math.max(0, Math.round(distance));

    const near = distance => `min(${padding}, ${nearest(distance)}px)`;

    const metrics = {
      gap: length(settings.offset),
      padding,
      alignment: settings.alignmentOffset ? length(settings.alignmentOffset) : '',
      stretch: stretchKeyword(),
      edges: {
        left: near(box.left),
        right: near(width - box.right),
        top: padding,
        bottom: padding
      }
    };
    const placement = mirroredPlacement(Position.physicalPlacement(settings.side, settings.align, rtl), rtl);
    const [side, align = ''] = placement.split('-'); // Measuring, the panel stands below its anchor across the whole window
    // (its natural width, as SF.Position measures it: in a narrow area a box
    // of no set width shrinks to fit).

    const {
      base,
      tries,
      room
    } = measure ? {
      base: {
        side: 'bottom',
        align: 'start',
        shift: true
      },
      tries: []
    } : plan(side, align, settings, {
      box,
      width: measuredWidth,
      viewport: {
        width,
        height
      },
      gap: numbers.gap,
      padding: numbers.padding,
      edges: {
        left: Math.min(numbers.padding, nearest(box.left)),
        right: Math.min(numbers.padding, nearest(width - box.right))
      }
    });
    const across = side === 'top' || side === 'bottom'; // Beside its anchor a panel is at most the room on its side (SF.Position's
    // size): the side is chosen at rest, and a vertical scroll does not change it.

    const crossRoom = across ? `${width}px - ${metrics.edges.left} - ${metrics.edges.right}` : Number.isFinite(room) ? `${Math.floor(room - numbers.gap - numbers.padding)}px` : `${width}px - 2 * ${padding}`;
    const maxWidth = Number.isFinite(widthCap) ? `min(${widthCap}px, max(0px, ${crossRoom}))` : `max(0px, ${crossRoom})`; // Beside its row a fitted panel may take the window's height less the
    // padding, and shifts to stay in it (SF.Position's size with shift).

    const maxHeight = settings.fitHeight && !across ? `min(${Number.isFinite(heightCap) ? `${heightCap}px` : '100vh'}, max(0px, ${height}px - 2 * ${padding}))` : '';
    const widthRule = settings.matchWidth ? `min(anchor-size(width), max(0px, ${crossRoom}))` : '';
    const signature = JSON.stringify([base, tries, metrics, maxWidth, maxHeight, widthRule, measure]);
    holdAnchorName();
    const entry = nameSheet;
    if (!entry || signature === written_) return;
    written_ = signature;
    const names = tries.map((_, index) => `${anchorName}-try-${index + 1}`);
    const rules = tries.map((tactic, index) => `@position-try ${names[index]} { ${placementDeclarations(tactic, metrics).map(([name, value]) => `${name}: ${value};`).join(' ')} }`);
    entry.rules.set(`${anchorName}|try`, rules.join('\n'));
    writeAnchorRules(entry);
    style.position = 'fixed';

    for (const [name, value] of placementDeclarations(base, metrics)) style.setProperty(name, value);

    style.setProperty('position-anchor', anchorName);
    style.setProperty('position-try-fallbacks', names.length ? names.join(', ') : 'none');
    style.setProperty('position-try-order', 'normal');
    style.maxWidth = maxWidth;
    if (maxHeight) style.maxHeight = maxHeight;else style.removeProperty('max-height');
    if (settings.matchWidth === 'min') style.minWidth = widthRule;else if (settings.matchWidth) style.width = widthRule;
  }; // Measured, then written: the panel's natural width says whether it keeps
  // its alignment or shifts (or, beside its anchor, which side has the room).
  // Both in one task: no frame shows the measuring. The width is measured
  // again only when what it depends on changed -- not because the page
  // scrolled: a rewrite of an anchored panel while the compositor scrolls
  // draws it a scroll step off its anchor in Chrome (GB23 lag gate: the
  // end of each wheel step re-wrote it, and every popup was 20 px off).


  const placeCss = () => {
    const box = anchorBox.getBoundingClientRect();
    const key = [box.left, box.right, box.height].map(Math.round).concat([document.documentElement.clientWidth, document.documentElement.clientHeight]).join(' ');

    if (!Number.isFinite(natural) || key !== measuredFor) {
      writeCss(box, NaN, true);
      natural = floating.getBoundingClientRect().width;
      measuredFor = key;
    }

    writeCss(box, natural);
  }; // Where the browser put it: the side, the arrow, and whether it stayed in
  // the window clear of its trigger. Read only at rest, where the boxes are
  // the ones drawn.


  const readCss = () => {
    const box = anchorBox.getBoundingClientRect();
    const panel = floating.getBoundingClientRect();
    const width = document.documentElement.clientWidth;
    const height = document.documentElement.clientHeight;
    const out = panel.left < -0.5 || panel.top < -0.5 || panel.right > width + 0.5 || panel.bottom > height + 0.5;
    const visible = box.bottom > 0 && box.top < height && box.right > 0 && box.left < width; // A panel wider than the room on either side of its anchor is slid back
    // into the window by the browser -- over its own trigger, the side read
    // as the wrong one (a 180 px start/end panel at a 120 px trigger in a 390
    // window covered 45 px of it and said inline-end for start: C59 S1
    // acceptance D2).

    const covers = Math.min(panel.right, box.right) - Math.max(panel.left, box.left) > 0.5 && Math.min(panel.bottom, box.bottom) - Math.max(panel.top, box.top) > 0.5;
    return {
      box,
      panel,
      bad: (out || covers) && visible
    };
  };

  const report = ({
    box,
    panel
  }) => {
    const rtl = getComputedStyle(reference).direction === 'rtl';
    const physical = measuredSide(box, panel);
    controller.side = Position.logicalSide(physical, rtl);
    if (floating.dataset.sfSide !== controller.side) floating.dataset.sfSide = controller.side;
    writeArrow(box, panel);
    settings.onPosition?.({
      side: controller.side,
      placement: physical,
      x: panel.left,
      y: panel.top,
      engine: 'css'
    });
  }; // Hands the panel to the script: no tactic keeps it in the window clear of
  // its trigger. Floating UI shifts and narrows it.


  const toScript = () => {
    restore(written);
    releaseAnchorName();
    startScript();
  };

  const scrolling = () => view.performance.now() - lastScroll < SETTLE_MS;

  let confirm = 0; // One placement by CSS, at rest. A bad read is trusted only when a second
  // frame says so too (or, for the first placement of an opening, at once:
  // its boxes were laid out just now).

  const settleCss = (first = false) => {
    // While the page scrolls the browser keeps the panel at its anchor and
    // nothing is read or written: the boxes read then are a frame stale.
    if (scrolling() && !first) return;
    placeCss();
    if (scrolling()) return;
    const read = readCss();

    if (!read.bad) {
      if (confirm) view.cancelAnimationFrame(confirm);
      confirm = 0;
      report(read);
      return;
    }

    if (first) {
      toScript();
      return;
    }

    if (confirm) return;
    confirm = view.requestAnimationFrame(() => {
      confirm = 0;
      if (controller.stopped || controller.engine !== 'css' || scrolling()) return;
      const again = readCss();
      if (again.bad) toScript();else report(again);
    });
  }; // The fallback gives the panel back to the browser at rest where a tactic
  // keeps it in the window again. The two engines are swapped in one task, so
  // no frame shows the panel between them.


  const retryCss = () => {
    if (forced || !script || !anchorBox || floatEngine(reference, floating, settings) !== 'css') return;
    stopScript();
    controller.engine = 'css';
    placeCss();
    const read = readCss();
    if (read.bad) toScript();else report(read);
  };

  const settle = () => {
    // A panel or anchor out of the document has nothing to be placed at.
    if (controller.stopped || !floating.isConnected || !anchorBox?.isConnected) return;
    if (controller.engine === 'css') settleCss();else retryCss();
  }; // What brings a placement: an opening, a resize, a size change of the panel
  // or its anchor, and the end of a scroll anywhere (capture) -- one per
  // frame. A scroll itself only says the page is not at rest.


  let frame = 0;
  let quiet = 0;

  const soon = () => {
    if (frame || controller.stopped) return;
    frame = view.requestAnimationFrame(() => {
      frame = 0;
      settle();
    });
  };

  const onScroll = event => {
    // A scroll inside the panel moves nothing outside it.
    if (event?.target instanceof Node && floating.contains(event.target)) return;
    lastScroll = view.performance.now();
    view.clearTimeout(quiet);
    quiet = view.setTimeout(() => {
      lastScroll = -Infinity;
      soon();
    }, SETTLE_MS);
  };

  const onScrollEnd = event => {
    if (event?.target instanceof Node && floating.contains(event.target)) return;
    view.clearTimeout(quiet);
    lastScroll = -Infinity;
    soon();
  };

  const onResize = () => soon();

  controller.update = () => {
    if (controller.engine === 'css') {
      settleCss();
      return Promise.resolve(null);
    }

    return script ? script.update() : Promise.resolve(null);
  };

  view.addEventListener('scroll', onScroll, {
    capture: true,
    passive: true
  });
  view.addEventListener('scrollend', onScrollEnd, {
    capture: true,
    passive: true
  });
  view.addEventListener('resize', onResize, {
    passive: true
  }); // A size change of the panel (its content) or of its anchor asks for a new
  // measure; the panel's size after a placement that changed nothing is the
  // one written, so it does not ask again.

  let sized = '';
  const sizes = typeof view.ResizeObserver === 'function' ? new view.ResizeObserver(() => {
    const now = [floating.offsetWidth, floating.offsetHeight, anchorBox.offsetWidth, anchorBox.offsetHeight].join(' ');
    if (now === sized) return;
    sized = now;
    natural = NaN;
    if (controller.engine === 'css') soon();
  }) : null;
  sizes?.observe(floating);
  if (anchorBox) sizes?.observe(anchorBox);
  const restyled = anchorBox && typeof view.MutationObserver === 'function' ? new view.MutationObserver(() => {
    if (!controller.stopped && controller.engine === 'css') holdAnchorName();
  }) : null;
  restyled?.observe(anchorBox, {
    attributes: true,
    attributeFilter: [ANCHOR_ATTRIBUTE]
  });

  controller.stop = () => {
    controller.stopped = true;
    view.removeEventListener('scroll', onScroll, {
      capture: true
    });
    view.removeEventListener('scrollend', onScrollEnd, {
      capture: true
    });
    view.removeEventListener('resize', onResize);
    sizes?.disconnect();
    restyled?.disconnect();
    if (frame) view.cancelAnimationFrame(frame);
    if (confirm) view.cancelAnimationFrame(confirm);
    view.clearTimeout(quiet);
    stopScript();
    releaseAnchorName();
    delete floating.dataset.sfSide;
    restore([...written, ...ARROW_WRITTEN]);
    lower?.();
  };

  if (controller.engine === 'css') settleCss(true);else startScript();
  return controller;
}
__webpack_async_result__();
} catch(e) { __webpack_async_result__(e); } });

/***/ },

/***/ "ad5bbe113041"
(module, __webpack_exports__, __webpack_require__) {

__webpack_require__.a(module, async (__webpack_handle_async_dependencies__, __webpack_async_result__) => { try {
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   SfProfilePicker: () => (/* binding */ SfProfilePicker)
/* harmony export */ });
/* harmony import */ var lit__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("2a080a730149");
/* harmony import */ var _core_js_smart_base__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("deb1a4d61565");
/* harmony import */ var _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__("5b7d7695b41b");
/* harmony import */ var _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__("4dcf76c21762");
/* harmony import */ var _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__("bf0cea966575");
/* harmony import */ var _core_js_layer_stack__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__("18003344cff0");
/* harmony import */ var _component_panel_scrollbar__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__("cb6d39a52a42");
/* harmony import */ var _js_templates_default__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__("4a548d247667");
/* harmony import */ var _component_json__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__("816c0ad0728a");
/* harmony import */ var _aliases_json__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__("9ad70024c464");
/* harmony import */ var _lang_index_mjs__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__("dc3fe1efc927");
/* harmony import */ var _scss_index_scss__WEBPACK_IMPORTED_MODULE_11__ = __webpack_require__("9b0fd2c3adba");
var __webpack_async_dependencies__ = __webpack_handle_async_dependencies__([lit__WEBPACK_IMPORTED_MODULE_0__, _core_js_smart_base__WEBPACK_IMPORTED_MODULE_1__, _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__, _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_3__, _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__, _core_js_layer_stack__WEBPACK_IMPORTED_MODULE_5__, _js_templates_default__WEBPACK_IMPORTED_MODULE_7__]);
([lit__WEBPACK_IMPORTED_MODULE_0__, _core_js_smart_base__WEBPACK_IMPORTED_MODULE_1__, _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__, _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_3__, _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__, _core_js_layer_stack__WEBPACK_IMPORTED_MODULE_5__, _js_templates_default__WEBPACK_IMPORTED_MODULE_7__] = __webpack_async_dependencies__.then ? (await __webpack_async_dependencies__)() : __webpack_async_dependencies__);
/* harmony import */ var lit__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(lit__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _core_js_smart_base__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_core_js_smart_base__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var _core_js_layer_stack__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(_core_js_layer_stack__WEBPACK_IMPORTED_MODULE_5__);
// sf-profile-picker: the one way a person chooses, makes, renames, removes and
// resets a profile -- the admin menu's profiles, a record's views, and
// whatever has profiles next (owner, 2026-10-14, from the approved
// prototype). It picks a settings profile -- a named set of menu rows, of a
// record's view, of a table's columns -- never an account or an organisation
// (owner decision C163 (1): those are the person menu's, sf-menu-context).
// Folded it is the standard button naming the profile in use (sf-button ghost
// with a chevron, C163 (2)); open, everything happens in its panel: a row per
// profile, its rename and remove behind the row's «⋯» (C163 (3)), a new
// profile made inline, a reset at the foot. On a phone the panel is the
// Framework's bottom sheet, sf-drawer placement=bottom (C163 (4), C157 (5)).
//
// The profiles and what may be done with them are the host's: the component
// draws them and says what the person asked for, with one event per act --
// sf-profile-picker-select, -create, -rename, -delete, -reset (the old
// sf-profile-* names follow until 2026-12-01). It does not change its own
// list; the host answers by setting `profiles` (and `current`), or by setting
// `message` to say why not.
//
// From its component.json (standard simai.smart-component 1.3.8 §3, §4, §8):
// settings and values are made by core/js/element-manifest.js, the words are
// lang/<locale>.json, and skeleton.html is its first paint before the host's
// profiles arrive (§5.4).










 // Only the words on screen ship in the bundle, English only (owner decision
// C282): Russian and every other language come from a language file. The
// title, settings and events stay in the language files for the Studio and the
// docs (localization study LC-2).


const ProfilePickerElement = (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__.elementFromManifest)(_component_json__WEBPACK_IMPORTED_MODULE_8__, {
  base: (_core_js_smart_base__WEBPACK_IMPORTED_MODULE_1___default()),
  lang: _lang_index_mjs__WEBPACK_IMPORTED_MODULE_10__.files,
  source: 'ru',
  aliases: _aliases_json__WEBPACK_IMPORTED_MODULE_9__
}); // On a phone -- below the md breakpoint, where core declares
// --sf-breakpoint-md -- the panel is a sheet at the bottom of the screen
// (owner decisions C32, C106 (8): a panel holding a form is a bottom sheet on
// a phone; C163 (4), C157 (5): the one bottom sheet is sf-drawer
// placement=bottom, a lazy relation). A page without sf-drawer gets the
// picker's own sheet, the panel at the bottom of the screen.

const onPhone = () => !getComputedStyle(document.documentElement).getPropertyValue('--sf-breakpoint-md').trim(); // The row's buttons are reached by the arrows' F2 and Delete, not by Tab: the
// menu is one stop (sf-button-icon draws its native button late, so it is
// tamed as it appears).


const tameButtons = panel => {
  for (const button of panel?.querySelectorAll('.sf-profile-picker-actions button') ?? []) button.tabIndex = -1;
}; // Asks the Loader for a lazy relation and answers whether it is defined.
// A press asks (the sheet, the change menu): the wait goes on while its code
// is on its way (SF.Loader.ensure press, GB18 L2; GB19).


const ensureElement = async tag => {
  if (globalThis.customElements?.get(tag)) return true;

  try {
    await globalThis.SF?.Loader?.ensure?.([tag], {
      press: true
    });
  } catch {// Not on this page: the caller's fallback.
  }

  return Boolean(globalThis.customElements?.get(tag));
}; // The template names its words in camelCase; the language files in kebab-case.


const kebab = key => String(key).replace(/[A-Z]/gu, letter => `-${letter.toLowerCase()}`);

class SfProfilePicker extends ProfilePickerElement {
  constructor() {
    super();
    this._profiles = [];
    this._rights = {};
    this.state = {
      open: false,
      sheet: false,
      drawer: false,
      mode: null,
      target: null,
      draft: {
        name: '',
        shared: false
      }
    };
  }

  static get props() {
    return { ...super.props,
      templateName: {
        attribute: 'template',
        default: 'default'
      },
      rootClass: {
        default: ''
      }
    };
  } // [{id, label, shared, builtin, editable}]: editable false is a profile this
  // person may see and choose but not change; builtin is the standard one,
  // never renamed or removed.


  get profiles() {
    return this._profiles;
  }

  set profiles(value) {
    this._profiles = Array.isArray(value) ? value.filter(entry => entry && entry.id !== undefined) : []; // A host that answers with the list has answered the act in progress.

    if (this.state.mode && this.state.mode !== 'delete-confirm') this.state = { ...this.state,
      mode: null,
      target: null
    };

    if (this.state.mode === 'delete-confirm' && !this._profiles.some(entry => String(entry.id) === this.state.target)) {
      this.state = { ...this.state,
        mode: null,
        target: null
      };
    }

    this.requestComponentUpdate('profiles');
  } // {create: {personal, shared}, reset}: what this person may make. A
  // personal profile is one per person, so a host that has one says so.


  get rights() {
    return this._rights;
  }

  set rights(value) {
    this._rights = value && typeof value === 'object' ? value : {};
    this.requestComponentUpdate('rights');
  } // Size 1 by default (owner decision C22): a compact admin gets its smaller
  // step from data-sf-density, a phone from the ladder; 1/2 was the default
  // and made a phone's trigger 24 high. size="1/2" is still drawn as asked.


  get size() {
    return this.getAttribute('size') === '1/2' ? '1/2' : '1';
  }

  set size(value) {
    if (value === null || value === undefined || value === '') this.removeAttribute('size');else this.setAttribute('size', String(value));
  }

  get current() {
    return this.getAttribute('current') ?? String(this._profiles[0]?.id ?? '');
  }

  set current(value) {
    if (value === null || value === undefined) this.removeAttribute('current');else this.setAttribute('current', String(value));
  }

  text(key) {
    return this.sfWord(kebab(key));
  }

  currentProfile() {
    return this._profiles.find(entry => String(entry.id) === String(this.current)) ?? this._profiles[0] ?? null;
  }

  mayChange(profile) {
    return Boolean(profile) && profile.editable !== false && !profile.builtin;
  }

  canCreate() {
    const create = this._rights.create ?? {};
    return Boolean(create.personal || create.shared);
  }

  panel() {
    if (this.state.drawer) return this._sheetBody?.querySelector('.sf-profile-picker-panel') ?? null;
    return this.querySelector(':scope > .sf-profile-picker > .sf-profile-picker-panel');
  } // The trigger's native button (sf-button's host lays out as
  // display:contents, so the box and the focus are its button's).


  trigger() {
    const host = this.querySelector(':scope > .sf-profile-picker > .sf-profile-picker-trigger');
    return host?.querySelector(':scope > button') ?? null;
  } // ─── opening ───────────────────────────────────────────────────────────


  async open() {
    if (this.disabled) return {
      outcome: 'refused',
      reason: 'disabled'
    };
    if (this.state.open) return (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__.applied)();

    if (onPhone() && !this._noDrawer) {
      this.state = { ...this.state,
        open: true,
        sheet: true,
        drawer: true,
        mode: null,
        target: null
      };
      this.requestComponentUpdate('open');
      if (await ensureElement('sf-drawer')) return this.openSheet(); // No bottom sheet on this page: the picker's own.

      this._noDrawer = true;
      if (!this.state.open || !this.isConnected) return {
        outcome: 'refused',
        reason: 'closed'
      };
      this.state = { ...this.state,
        open: false,
        sheet: false,
        drawer: false
      };
    }

    this.state = { ...this.state,
      open: true,
      sheet: onPhone(),
      drawer: false,
      mode: null,
      target: null
    };
    this.requestComponentUpdate('open');
    await this.whenRendered?.(); // Closed or taken out while it drew (§7.7): nothing is started, or the
    // listeners, the placement and the layer it registers would outlive it.
    // The action answers cancelled when its scope has ended (element-manifest.js).

    if (!this.state.open || !this.isConnected) return {
      outcome: 'refused',
      reason: 'closed'
    };
    const panel = this.panel();
    const trigger = this.trigger();
    if (!panel || !trigger) return (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__.applied)();

    if (typeof panel.showPopover === 'function') {
      panel.setAttribute('popover', 'manual');
      if (!panel.matches(':popover-open')) panel.showPopover();
    }

    this.place();

    this._onResize = () => {
      if (this.state.open && onPhone() !== this.state.sheet) {
        this.state = { ...this.state,
          sheet: onPhone()
        };
        this.requestComponentUpdate('sheet');
        this.whenRendered?.().then(() => this.place());
      }
    };

    window.addEventListener('resize', this._onResize);
    tameButtons(panel);
    this._tamer = typeof MutationObserver === 'function' ? new MutationObserver(() => tameButtons(this.panel())) : null;
    this._tamer?.observe(panel, {
      childList: true,
      subtree: true
    }); // The scrollbar stands in the panel's inline-end inset while it takes
    // room (owner C07, docs review R029).

    this._scrollbar ??= new _component_panel_scrollbar__WEBPACK_IMPORTED_MODULE_6__.PanelScrollbar();

    this._scrollbar.watch(panel, 'sf-profile-picker-panel--scrollbar'); // The open panel owns Escape: the root says so, and a drawer or record
    // panel listening on the document stands back. A press outside the picker
    // and its panel closes it, heard through the layer stack's one listener
    // while it is the top layer (§19.3).


    (0,_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__.holdOpenSurfaceMark)(this, true, {
      root: () => this.panel(),
      onOutsidePress: () => this.close({
        restoreFocus: false
      }),
      // An Escape whose focus is not in a row (the page, after a press
      // outside the rows) still closes the open panel.
      onEscape: () => {
        if (this.state.mode) this.setMode(null);else this.close();
        return true;
      },
      // A sheet covers the page, so Tab goes round inside it.
      onTab: event => {
        if (!this.state.sheet) return;
        const controls = (0,_core_js_layer_stack__WEBPACK_IMPORTED_MODULE_5__.focusablesIn)(this.panel());
        if (!controls.length) return;
        const first = controls[0];
        const last = controls[controls.length - 1];

        if (event.shiftKey && document.activeElement === first) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          first.focus();
        }
      }
    });
    (panel.querySelector('.sf-profile-picker-row[aria-checked="true"]') ?? panel.querySelector('.sf-profile-picker-row'))?.focus({
      preventScroll: true
    });
    return (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__.applied)();
  } // ─── the bottom sheet on a phone ────────────────────────────────────────
  // sf-drawer placement=bottom, made once and kept in the host so it carries
  // the picker's language, direction and theme to its portal. The drawer
  // draws the head (the picker's name and its close button), holds the focus
  // and the scrim, closes on Escape, the scrim and a swipe down, and gives the
  // focus back to the trigger; the picker draws its rows into the body.


  sheetDrawer() {
    if (this._sheet?.isConnected && this._sheet.parentNode === this) return this._sheet;
    const sheet = document.createElement('sf-drawer');
    sheet.setAttribute('placement', 'bottom');
    sheet.setAttribute('modal', '');
    const body = document.createElement('div');
    body.className = 'sf-profile-picker-sheet-body';
    sheet.append(body);
    sheet.addEventListener('sf-drawer-opened', () => this.focusSheetRow());
    sheet.addEventListener('sf-drawer-closed', () => this.sheetClosed());
    this.append(sheet);
    this._sheet = sheet;
    this._sheetBody = body;
    return sheet;
  }

  async openSheet() {
    await this.whenRendered?.();
    if (!this.state.open || !this.isConnected) return {
      outcome: 'refused',
      reason: 'closed'
    };
    const sheet = this.sheetDrawer(); // The sheet's title, which also names its dialog.

    sheet.setAttribute('heading', this.label || this.text('label'));
    sheet.setAttribute('close-label', this.text('close'));
    this.renderSheet(); // The drawer focuses its panel when it opens (and again when its sheet
    // has come on a first open); the picker hands that focus on to the
    // current row, as the dropping panel opens on it.

    this._sheetFocus ??= event => {
      const panel = this._sheetBody?.closest('[data-sf-drawer-panel]');
      if (this.state.drawer && panel && event.target === panel) this.focusSheetRow();
    };

    document.addEventListener('focusin', this._sheetFocus, true);
    this._tamer?.disconnect();
    this._tamer = typeof MutationObserver === 'function' ? new MutationObserver(() => tameButtons(this.panel())) : null;
    this._tamer?.observe(this._sheetBody, {
      childList: true,
      subtree: true
    });
    await sheet.open?.();
    tameButtons(this.panel());
    return (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__.applied)();
  }

  focusSheetRow() {
    const panel = this.panel();
    if (!this.state.drawer || !panel || this.state.mode) return;
    (panel.querySelector('.sf-profile-picker-row[aria-checked="true"]') ?? panel.querySelector('.sf-profile-picker-row'))?.focus({
      preventScroll: true
    });
  }

  renderSheet() {
    if (!this._sheetBody) return;
    (0,lit__WEBPACK_IMPORTED_MODULE_0__.render)((0,_js_templates_default__WEBPACK_IMPORTED_MODULE_7__.renderProfilePickerSheet)(this.templateContext()), this._sheetBody);
  } // The drawer closed itself (its close button, the scrim, Escape, a swipe):
  // the picker is closed too; the drawer has given the focus back.


  sheetClosed() {
    if (!this.state.drawer) return;
    this.finishClose();
    this.requestComponentUpdate('close');
  } // Every update of the element draws the sheet's body too while it is open.


  renderTemplateResult(templateResult) {
    super.renderTemplateResult(templateResult);
    if (this.state.drawer) this.renderSheet();
  } // Anchored under the trigger, at least its width; a sheet at the bottom of
  // the screen on a phone (the stylesheet's sf-profile-picker-panel--sheet).


  place() {
    const panel = this.panel();
    const trigger = this.trigger();
    this._position?.stop();
    this._position = null;
    if (!panel || !trigger) return;

    if (this.state.sheet) {
      panel.style.removeProperty('min-inline-size');

      for (const property of ['top', 'left', 'right', 'bottom', 'inset', 'translate', 'transform', 'max-block-size', 'max-height']) panel.style.removeProperty(property);

      return;
    } // At least the trigger's width, wider for a long name.


    panel.style.minInlineSize = `${Math.round(trigger.getBoundingClientRect().width)}px`;
    this._position = (0,_core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_3__.anchorFloating)(trigger, panel, {
      side: 'block-end',
      align: 'start',
      flip: true,
      shift: true,
      fitHeight: true
    });
  }

  close({
    restoreFocus = true
  } = {}) {
    if (!this.state.open) return {
      outcome: 'refused',
      reason: 'closed'
    };
    this._actions?.close?.({
      restoreFocus: false
    });

    if (this.state.drawer) {
      // The drawer gives the focus back to what opened it, the trigger.
      const sheet = this._sheet;
      this.finishClose();
      this.requestComponentUpdate('close');
      sheet?.close?.({
        reason: 'close'
      });
      return (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__.applied)();
    }

    this.finishClose();
    this._position?.stop();
    this._position = null;
    window.removeEventListener('resize', this._onResize);
    this._tamer?.disconnect();
    this._tamer = null;
    this._scrollbar?.disconnect();
    (0,_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_4__.holdOpenSurfaceMark)(this, false);
    const panel = this.panel();
    if (panel?.matches?.(':popover-open')) panel.hidePopover();
    this.requestComponentUpdate('close');
    if (restoreFocus) this.trigger()?.focus({
      preventScroll: true
    });
    return (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_2__.applied)();
  } // What every close does, whoever closed: the state, the listeners.


  finishClose() {
    this.state = { ...this.state,
      open: false,
      sheet: false,
      drawer: false,
      mode: null,
      target: null
    };
    if (this._sheetFocus) document.removeEventListener('focusin', this._sheetFocus, true);
    this._tamer?.disconnect();
    this._tamer = null;
    if (this._sheetBody) (0,lit__WEBPACK_IMPORTED_MODULE_0__.render)((0,_js_templates_default__WEBPACK_IMPORTED_MODULE_7__.renderProfilePickerSheet)(this.templateContext()), this._sheetBody);
  }

  toggle() {
    return this.state.open ? this.close() : this.open();
  } // ─── a row's «⋯» (owner decision C163 (3)) ─────────────────────────────
  // One menu per picker, the standard sf-menu-context as a popup (a lazy
  // relation): «Переименовать» (F2) and, after a line, «Удалить…» in the
  // danger colour, which asks first in the row. It stands above the panel and
  // the sheet, and gives the focus back to the «⋯» it opened from.


  async openActions(id, from) {
    const profile = this._profiles.find(entry => String(entry.id) === String(id));

    if (!this.mayChange(profile) || !(await ensureElement('sf-menu-context'))) return;
    if (!this.state.open || !this.isConnected) return;

    if (!this._actions?.isConnected) {
      const menu = document.createElement('sf-menu-context');
      menu.setAttribute('popup', '');
      menu.className = 'sf-profile-picker-actions-menu';
      menu.addEventListener('sf-menu-context-select', event => {
        const chosen = event.detail?.id;
        const target = this._actionsFor;
        if (!target || chosen !== 'rename' && chosen !== 'delete') return; // The row's form takes the focus once it is drawn.

        setTimeout(() => this.setMode(chosen === 'rename' ? 'rename' : 'delete-confirm', target), 0);
      });
      this.append(menu);
      this._actions = menu;
    }

    const menu = this._actions;
    menu.setAttribute('aria-label', `${this.text('actions')}: ${profile.label ?? id}`);
    menu.entries = [{
      id: 'rename',
      text: this.text('rename'),
      icon: 'edit',
      shortcut: 'F2'
    }, {
      type: 'separator'
    }, {
      id: 'delete',
      text: this.text('removeAsk'),
      icon: 'delete',
      danger: true,
      shortcut: 'Delete'
    }];
    this._actionsFor = String(id);
    const anchor = from?.querySelector?.(':scope > button') ?? from;
    await menu.toggleFor?.(anchor);
  }

  disconnectedCallback() {
    this.close({
      restoreFocus: false
    });
    this._actions?.close?.({
      restoreFocus: false
    });
    super.disconnectedCallback();
  } // ─── acts ──────────────────────────────────────────────────────────────
  // sf-profile-picker-<verb> (§8); the old sf-profile-<verb> follows.


  announce(name, detail, {
    cancelable = false
  } = {}) {
    return this.sfEmit(name, detail, {
      cancelable
    });
  }

  setMode(mode, target = null) {
    const current = this.currentProfile();
    const create = this._rights.create ?? {};
    const draft = mode === 'create' ? {
      name: '',
      shared: create.personal ? false : true
    } : this.state.draft; // Leaving a form, the focus goes back to the row it was opened from (or
    // to «Новый профиль…»), so the next Escape still reaches the panel: it
    // fell to the page with the form, and the panel stayed open.

    const back = mode ? null : this.state.mode === 'create' ? 'add' : this.state.target;
    this.state = { ...this.state,
      mode,
      target: target === null ? null : String(target),
      draft
    };
    this.setAttribute('message', '');
    this.requestComponentUpdate('mode');
    this.whenRendered?.().then(() => {
      const panel = this.panel();

      if (!mode) {
        if (!this.state.open || !panel || panel.contains(document.activeElement) && document.activeElement !== panel) return;
        const row = back === 'add' ? panel.querySelector('.sf-profile-picker-add') : back !== null && [...panel.querySelectorAll('.sf-profile-picker-row[data-id]')].find(entry => entry.dataset.id === back) || panel.querySelector('.sf-profile-picker-row[aria-checked="true"]');
        row?.focus({
          preventScroll: true
        });
        return;
      }

      const field = panel?.querySelector('.sf-profile-picker-field');
      field?.focus();
      field?.select?.();
    });
    return current;
  }

  choose(id) {
    if (String(id) !== String(this.current)) this.announce('select', {
      id: String(id),
      ids: [String(id)]
    });
    this.close();
  }

  submitCreate(name, shared) {
    const label = String(name ?? '').trim();

    if (!label) {
      this.setAttribute('message', this.text('nameEmpty'));
      return;
    }

    const create = this._rights.create ?? {};
    const kind = shared && create.shared || !create.personal ? true : Boolean(shared);
    this.announce('create', {
      label,
      shared: kind,
      from: String(this.currentProfile()?.id ?? ''),
      kind: kind ? 'shared' : 'personal'
    });
  }

  submitRename(id, name) {
    const label = String(name ?? '').trim();

    if (!label) {
      this.setAttribute('message', this.text('nameEmpty'));
      return;
    }

    this.announce('rename', {
      id: String(id),
      label,
      title: label
    });
  }

  submitDelete(id) {
    this.announce('delete', {
      id: String(id),
      ids: [String(id)]
    });
  }

  reset() {
    this.announce('reset', {
      id: String(this.currentProfile()?.id ?? '')
    });
    this.close();
  }

  handleKeyDown(event) {
    if (event.key === 'Escape') {
      // Consumed: the press closes the panel (or leaves its form), not the
      // drawer or the window the picker sits in.
      event.preventDefault();
      event.stopPropagation();
      if (this.state.mode) this.setMode(null);else this.close();
      return;
    }

    const rows = [...(this.panel()?.querySelectorAll('.sf-profile-picker-row[tabindex]') ?? [])];
    const at = rows.indexOf(event.target);
    if (at < 0) return;
    const row = rows[at];

    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      event.preventDefault();
      rows[(at + (event.key === 'ArrowDown' ? 1 : rows.length - 1)) % rows.length]?.focus();
    } else if (event.key === 'Home' || event.key === 'End') {
      event.preventDefault();
      rows[event.key === 'Home' ? 0 : rows.length - 1]?.focus();
    } else if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      row.click();
    } else if (event.key === 'F2' && row.dataset.id) {
      const profile = this._profiles.find(entry => String(entry.id) === row.dataset.id);

      if (this.mayChange(profile)) {
        event.preventDefault();
        this.setMode('rename', row.dataset.id);
      }
    } else if (event.key === 'Delete' && row.dataset.id) {
      const profile = this._profiles.find(entry => String(entry.id) === row.dataset.id);

      if (this.mayChange(profile)) {
        event.preventDefault();
        this.setMode('delete-confirm', row.dataset.id);
      }
    } else if ((event.key === 'ContextMenu' || event.key === 'F10' && event.shiftKey) && row.dataset.id) {
      // The row's «⋯» from the keyboard: its menu, as a context menu opens.
      const more = row.querySelector('.sf-profile-picker-more');

      if (more) {
        event.preventDefault();
        this.openActions(row.dataset.id, more);
      }
    }
  }

  templateContext() {
    return this.createTemplateContext({ ...this.getPropsContext(),
      component: this,
      // The page language's «Profile» when the host names nothing.
      heading: this.label || this.text('label'),
      size: this.size,
      profiles: this._profiles,
      current: this.current,
      currentProfile: this.currentProfile(),
      rights: this._rights,
      state: this.state,
      message: this.message,
      resettable: this.resettable,
      text: key => this.text(key),
      rootClass: this.getRootClass()
    });
  }

  template() {
    return (0,_js_templates_default__WEBPACK_IMPORTED_MODULE_7__.renderProfilePickerTemplate)(this.templateContext());
  }

}

SfProfilePicker.define('sf-profile-picker');
globalThis.SF = globalThis.SF || {};

__webpack_async_result__();
} catch(e) { __webpack_async_result__(e); } });

/***/ },

/***/ "4a548d247667"
(module, __webpack_exports__, __webpack_require__) {

__webpack_require__.a(module, async (__webpack_handle_async_dependencies__, __webpack_async_result__) => { try {
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   renderProfilePickerSheet: () => (/* binding */ renderProfilePickerSheet),
/* harmony export */   renderProfilePickerTemplate: () => (/* binding */ renderProfilePickerTemplate)
/* harmony export */ });
/* harmony import */ var lit__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("2a080a730149");
var __webpack_async_dependencies__ = __webpack_handle_async_dependencies__([lit__WEBPACK_IMPORTED_MODULE_0__]);
var __webpack_async_dependencies_result__ = (__webpack_async_dependencies__.then ? (await __webpack_async_dependencies__)() : __webpack_async_dependencies__);
lit__WEBPACK_IMPORTED_MODULE_0__ = __webpack_async_dependencies_result__[0];
/* harmony import */ var lit__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(lit__WEBPACK_IMPORTED_MODULE_0__);


const icon = (name, className = '') => (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<i class="sf-icon ${className}" aria-hidden="true">${name}</i>`;

const kindIcon = profile => profile?.shared ? 'group' : 'person';

const fill = (text, values) => Object.entries(values).reduce((out, [key, value]) => out.replace(`{${key}}`, value), text); // A row's icon buttons are one step below the picker's size, so they sit in
// its row (sf-button-icon, PP-5; they were own buttons with raw glyphs).


const BUTTON_SIZE = {
  '1': '1/2',
  '1/2': '1/3'
};

const iconButton = (context, {
  icon: name,
  label,
  title,
  className = '',
  popup = false,
  onClick
}) => (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<sf-button-icon
  class=${['sf-profile-picker-icon-button', className].filter(Boolean).join(' ')}
  icon=${name} size=${BUTTON_SIZE[context.size] ?? '1/2'} appearance="ghost" scheme="on-surface"
  aria-label=${label} aria-haspopup=${popup ? 'menu' : lit__WEBPACK_IMPORTED_MODULE_0__.nothing} title=${title ?? lit__WEBPACK_IMPORTED_MODULE_0__.nothing} @click=${onClick}></sf-button-icon>`;

function renderRow(context, profile) {
  const {
    component,
    state,
    text
  } = context;
  const id = String(profile.id);
  const current = String(context.currentProfile?.id ?? '') === id;
  const may = component.mayChange(profile);

  if (state.mode === 'rename' && state.target === id) {
    let value = profile.label ?? '';
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-profile-picker-edit" data-id=${id}>
      <input class="sf-profile-picker-field" .value=${value} aria-label=${text('name')}
             @input=${event => {
      value = event.target.value;
    }}
             @keydown=${event => {
      if (event.key === 'Enter') {
        event.preventDefault();
        component.submitRename(id, event.target.value);
      }
    }}>
      ${iconButton(context, {
      icon: 'check',
      label: text('save'),
      title: text('save'),
      onClick: event => component.submitRename(id, event.currentTarget.closest('.sf-profile-picker-edit').querySelector('input').value)
    })}
      ${iconButton(context, {
      icon: 'close',
      label: text('cancel'),
      title: text('cancel'),
      onClick: () => component.setMode(null)
    })}
    </div>`;
  }

  if (state.mode === 'delete-confirm' && state.target === id) {
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-profile-picker-confirm" role="alertdialog" aria-label=${fill(text('removeQuestion'), {
      name: profile.label ?? id
    })}>
      <div>${fill(text('removeQuestion'), {
      name: profile.label ?? id
    })}${profile.shared ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)` ${text('removeShared')}` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}</div>
      <div class="sf-profile-picker-buttons">
        <sf-button size=${context.size} status="danger" text=${text('remove')} @click=${() => component.submitDelete(id)}></sf-button>
        <sf-button size=${context.size} appearance="ghost" scheme="on-surface" text=${text('cancel')} @click=${() => component.setMode(null)}></sf-button>
      </div>
    </div>`;
  } // The profile in use is the row's fill alone (owner decisions C08, C106
  // (3): a single choice is the fill, no check); aria-checked says it.
  // A profile the person may change has one «⋯» at its end (owner decision
  // C163 (3)): its menu holds «Переименовать» (F2) and «Удалить…» (Delete);
  // the pencil and the red bin stood on every row.


  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-profile-picker-row" role="menuitemradio" tabindex="-1" data-id=${id}
                   aria-checked=${String(current)} @click=${event => {
    if (!event.target.closest('button, .sf-profile-picker-icon-button')) component.choose(id);
  }}>
    ${icon(kindIcon(profile), 'sf-profile-picker-kind')}
    <span class="sf-profile-picker-text">
      <span class="sf-profile-picker-label">${profile.label ?? id}</span>
      <span class="sf-profile-picker-caption">${profile.shared ? text('shared') : text('personal')}${profile.builtin ? ` · ${text('builtin')}` : ''}</span>
    </span>
    ${may ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class="sf-profile-picker-actions">
          ${iconButton(context, {
    icon: 'more_horiz',
    className: 'sf-profile-picker-more',
    popup: true,
    label: `${text('actions')}: ${profile.label ?? id}`,
    title: text('actions'),
    onClick: event => component.openActions(id, event.currentTarget)
  })}
        </span>` : profile.editable === false ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<span class="sf-profile-picker-lock" title=${text('locked')}>${icon('lock')}</span>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
  </div>`;
}

function renderCreate(context) {
  const {
    component,
    state,
    text,
    rights
  } = context;
  const create = rights.create ?? {};

  if (state.mode !== 'create') {
    if (!component.canCreate()) return lit__WEBPACK_IMPORTED_MODULE_0__.nothing;
    return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-profile-picker-row sf-profile-picker-add" role="menuitem" tabindex="-1"
                     @click=${() => component.setMode('create')}>
      ${icon('add', 'sf-profile-picker-kind')}
      <span class="sf-profile-picker-text"><span class="sf-profile-picker-label">${text('newProfile')}</span></span>
    </div>`;
  }

  const shared = create.personal ? state.draft.shared : true;

  const choose = value => {
    component.state = { ...state,
      draft: { ...state.draft,
        shared: value
      }
    };
    component.requestComponentUpdate('draft');
  };

  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-profile-picker-form">
    <input class="sf-profile-picker-field" placeholder=${text('name')} aria-label=${text('name')} .value=${state.draft.name}
           @input=${event => {
    state.draft.name = event.target.value;
  }}
           @keydown=${event => {
    if (event.key === 'Enter') {
      event.preventDefault();
      component.submitCreate(event.target.value, shared);
    }
  }}>
    <sf-segmented class="sf-profile-picker-kinds" size=${context.size} full-width aria-label=${text('kind')}
                  items=${JSON.stringify([{
    value: 'personal',
    label: text('personal'),
    icon: 'person',
    disabled: !create.personal
  }, {
    value: 'shared',
    label: text('shared'),
    icon: 'group',
    disabled: !create.shared
  }])}
                  value=${shared ? 'shared' : 'personal'}
                  @change=${event => {
    event.stopPropagation();
    choose(event.detail?.value === 'shared');
  }}></sf-segmented>
    <div class="sf-profile-picker-hint">${fill(text('copyOf'), {
    name: context.currentProfile?.label ?? ''
  })} ${shared ? text('seenByAll') : text('seenByYou')}${// Why a kind cannot be chosen: said under the switch (a disabled
  // segment takes no pointer, so its tooltip never showed).
  !create.personal ? ` ${text('personalTaken')}.` : !create.shared ? ` ${text('sharedDenied')}.` : ''}</div>
    <div class="sf-profile-picker-buttons">
      <sf-button size=${context.size} text=${text('create')}
                 @click=${event => component.submitCreate(event.target.closest('.sf-profile-picker-form').querySelector('input').value, shared)}></sf-button>
      <sf-button size=${context.size} appearance="ghost" scheme="on-surface" text=${text('cancel')} @click=${() => component.setMode(null)}></sf-button>
    </div>
  </div>`;
} // What the open panel holds: a row per profile, the new-profile row or its
// form, the host's refusal and the reset. The same content stands in the
// dropping panel and in the bottom sheet on a phone.


function renderContent(context) {
  const {
    component,
    text
  } = context;
  const current = context.currentProfile;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
    ${context.profiles.map(profile => renderRow(context, profile))}
    <div class="sf-profile-picker-separator" role="separator"></div>
    ${renderCreate(context)}
    ${context.message ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<p class="sf-profile-picker-message" role="alert">${context.message}</p>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
    ${context.resettable && component.mayChange({ ...current,
    builtin: false
  }) ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-profile-picker-footer">
          <sf-button size=${context.size} appearance="outline" scheme="on-surface" icon-start="restart_alt"
                     text=${text('reset')} @click=${() => component.reset()}></sf-button>
        </div>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
  `;
}

const rootClasses = (context, extra = '') => ['sf-profile-picker', `sf-profile-picker--size-${context.size === '1' ? '1' : '1-2'}`, extra, context.rootClass].filter(Boolean).join(' '); // The bottom sheet's body on a phone (owner decisions C163 (4), C157 (5)): the
// Framework's sheet, sf-drawer placement=bottom, draws the head -- the
// picker's name and its close button -- and this is what stands under it,
// the rows (60 under a finger, C49) and the new-profile form in the same sheet.


function renderProfilePickerSheet(context) {
  const {
    component
  } = context;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="${rootClasses(context, 'sf-profile-picker--sheet')}">
    <div class="sf-profile-picker-panel sf-profile-picker-panel--in-sheet" role="menu" aria-label=${context.heading}
         @keydown=${event => component.handleKeyDown(event)}>
      ${context.state.open ? renderContent(context) : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
    </div>
  </div>`;
}
function renderProfilePickerTemplate(context) {
  const {
    component,
    state,
    text
  } = context;
  const current = context.currentProfile; // The trigger is the standard button (owner decision C163 (2)): sf-button
  // ghost on-surface with the kind's glyph and a chevron, as tall as the
  // toolbar buttons beside it; it was a field-like button of its own.

  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
    <div class=${rootClasses(context)}>
      <sf-button class="sf-profile-picker-trigger" size=${context.size} appearance="ghost" scheme="on-surface"
                 icon-start=${kindIcon(current)} icon-end="expand_more"
                 text=${`${context.heading}: ${current?.label ?? ''}`}
                 aria-haspopup="menu" expanded=${state.open ? '' : 'false'} ?disabled=${context.disabled}
                 @click=${() => component.toggle()}></sf-button>
      <div class=${`sf-profile-picker-panel${state.sheet ? ' sf-profile-picker-panel--sheet' : ''}`} role="menu" aria-label=${context.heading}
           ?hidden=${!state.open || state.drawer}
           @keydown=${event => component.handleKeyDown(event)}>
        ${state.open && state.sheet && !state.drawer ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-profile-picker-sheet-head" role="presentation">
          <span class="sf-profile-picker-sheet-title">${context.heading}</span>
          <sf-button-icon class="sf-profile-picker-sheet-close" icon="close" appearance="ghost" scheme="on-surface"
                          aria-label=${text('close')} @click=${() => component.close()}></sf-button-icon>
        </div>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
        ${state.open && !state.drawer ? renderContent(context) : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
      </div>
    </div>
  `;
}
__webpack_async_result__();
} catch(e) { __webpack_async_result__(e); } });

/***/ },

/***/ "9b0fd2c3adba"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "5b7d7695b41b"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("element-manifest", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("element-manifest", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "18003344cff0"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("layer-stack", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("layer-stack", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "2a080a730149"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("lit", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("lit", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "bf0cea966575"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("open-surface-mark", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("open-surface-mark", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "116963e5e31b"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("position", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("position", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "deb1a4d61565"
(module) {

module.exports = (globalThis.SF && globalThis.SF.runtimeModule ? globalThis.SF.runtimeModule("smart-base", 1) : new Promise((resolve, reject) => globalThis.addEventListener("sf-runtime-ready", () => globalThis.SF.runtimeModule("smart-base", 1).then(resolve, reject), { once: true })));

/***/ },

/***/ "dc3fe1efc927"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__),
/* harmony export */   files: () => (/* binding */ files)
/* harmony export */ });
/* harmony import */ var _en_json__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("ad1b3554788b");
// Written by scripts/build-language-packs.mjs from src/core/lang/built-in.json
// (owner decision C282); do not edit. The words this bundle carries: the
// built-in languages' (en); every other language comes from
// a language file (core/lang/<code>.js or its parts).


const files = { en: { runtime: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime } };

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({ en: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime });


/***/ },

/***/ "9ad70024c464"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"$comment":"Dated aliases of sf-profile-picker for the shim (core/js/aliases.js, standard §16 item 20). mode: same-detail (the shim sends the new and the old name), detail-adds (the new detail holds the old fields), attribute-and-property, host-attribute (no shim), manifest-only (the DOM name does not change), retired (no new name; kept and noted by the component until the date).","component":"sf-profile-picker","since":"2026-10-27","remove_after":"2026-12-01","aliases":[{"from":"sf-profile-select","to":"sf-profile-picker-select","kind":"event","component":"sf-profile-picker","since":"2026-10-27","remove_after":"2026-12-01","mode":"detail-adds","section":"vocabulary §7: the DOM name takes the tag","note":"the old name follows with the same detail, which holds the old fields"},{"from":"sf-profile-create","to":"sf-profile-picker-create","kind":"event","component":"sf-profile-picker","since":"2026-10-27","remove_after":"2026-12-01","mode":"detail-adds","section":"vocabulary §7: the DOM name takes the tag","note":"the old name follows with the same detail, which holds the old fields"},{"from":"sf-profile-rename","to":"sf-profile-picker-rename","kind":"event","component":"sf-profile-picker","since":"2026-10-27","remove_after":"2026-12-01","mode":"detail-adds","section":"vocabulary §7: the DOM name takes the tag","note":"the old name follows with the same detail, which holds the old fields"},{"from":"sf-profile-delete","to":"sf-profile-picker-delete","kind":"event","component":"sf-profile-picker","since":"2026-10-27","remove_after":"2026-12-01","mode":"detail-adds","section":"vocabulary §7: the DOM name takes the tag","note":"the old name follows with the same detail, which holds the old fields"},{"from":"sf-profile-reset","to":"sf-profile-picker-reset","kind":"event","component":"sf-profile-picker","since":"2026-10-27","remove_after":"2026-12-01","mode":"same-detail","section":"vocabulary §7: the DOM name takes the tag","note":"the old name follows with the same detail"}]}');

/***/ },

/***/ "816c0ad0728a"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"id":"smart.profile-picker","tag":"sf-profile-picker","version":"1.9.3","kind":"leaf","settings":{"label":{"type":"string","default-from":"runtime.label"},"size":{"type":"enum","values":["1/2","1"],"default":"1"},"resettable":{"type":"boolean","default":false},"message":{"type":"string","default":""},"disabled":{"type":"boolean","default":false},"profiles":{"type":"list","of":{"id":"id","label":"string","shared":"boolean","builtin":"boolean","editable":"boolean"}},"rights":{"type":"object"}},"values":{"current":{"type":"string","default":""}},"events":{"select":{"carries":{"id":"string","ids":"list"}},"create":{"carries":{"label":"string","shared":"boolean","from":"string","kind":{"type":"enum","values":["personal","shared"]}}},"rename":{"carries":{"id":"string","label":"string","title":"string"}},"delete":{"carries":{"id":"string","ids":"list"}},"reset":{"carries":{"id":"string"}}},"actions":{"open":{},"close":{},"toggle":{}},"presentation":{"skeleton":{"file":"skeleton.html","late":["profiles"]}},"css-variables":{"--sf-profile-picker-background-color":{"type":"color","state":"default"},"--sf-profile-picker-border-color":{"type":"color","state":"default"},"--sf-profile-picker-radius":{"type":"length","state":"default"},"--sf-profile-picker-color":{"type":"color","state":"default"},"--sf-profile-picker-panel-background-color":{"type":"color","state":"default"}}}');

/***/ },

/***/ "ad1b3554788b"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"title":"Settings profiles","runtime":{"actions":"Actions","builtin":"standard","cancel":"Cancel","close":"Close","copy-of":"A copy of \\"{name}\\".","create":"Create","kind":"Who sees the profile","label":"Profile","locked":"You cannot change it","name":"Profile name","name-empty":"Give the profile a name.","new-profile":"New profile…","personal":"Personal","personal-taken":"You already have a personal profile","remove":"Delete","remove-ask":"Delete…","remove-question":"Delete \\"{name}\\"?","remove-shared":"It goes for everyone on the site.","rename":"Rename","reset":"Back to everyone\'s view","save":"Save","seen-by-all":"Seen by everyone on the site.","seen-by-you":"Seen only by you.","shared":"For everyone","shared-denied":"You cannot make shared profiles"}}');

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
/******/ 	/* webpack/runtime/async module */
/******/ 	(() => {
/******/ 		const hasSymbol = typeof Symbol === "function";
/******/ 		const webpackQueues = hasSymbol ? Symbol("webpack queues") : "__webpack_queues__";
/******/ 		const webpackExports = hasSymbol ? Symbol("webpack exports") : "__webpack_exports__";
/******/ 		const webpackError = hasSymbol ? Symbol("webpack error") : "__webpack_error__";
/******/
/******/ 		const resolveQueue = (queue) => {
/******/ 			if(queue?.d < 1) {
/******/ 				queue.d = 1;
/******/ 				queue.forEach((fn) => (fn.r--));
/******/ 				queue.forEach((fn) => (fn.r-- ? fn.r++ : fn()));
/******/ 			}
/******/ 		}
/******/ 		const wrapDeps = (deps) => (deps.map((dep) => {
/******/ 			if(dep !== null && typeof dep === "object") {
/******/
/******/ 				if(dep[webpackQueues]) return dep;
/******/ 				if(dep.then) {
/******/ 					const queue = [];
/******/ 					queue.d = 0;
/******/ 					dep.then((r) => {
/******/ 						obj[webpackExports] = r;
/******/ 						resolveQueue(queue);
/******/ 					}, (e) => {
/******/ 						obj[webpackError] = e;
/******/ 						resolveQueue(queue);
/******/ 					});
/******/ 					const obj = {};
/******/
/******/ 					obj[webpackQueues] = (fn) => (fn(queue));
/******/ 					return obj;
/******/ 				}
/******/ 			}
/******/ 			const ret = {};
/******/ 			ret[webpackQueues] = x => {};
/******/ 			ret[webpackExports] = dep;
/******/ 			return ret;
/******/ 		}));
/******/ 		__webpack_require__.a = (module, body, hasAwait) => {
/******/ 			let queue;
/******/ 			hasAwait && ((queue = []).d = -1);
/******/ 			const depQueues = new Set();
/******/ 			const exports = module.exports;
/******/ 			let currentDeps;
/******/ 			let outerResolve;
/******/ 			let reject;
/******/ 			const promise = new Promise((resolve, rej) => {
/******/ 				reject = rej;
/******/ 				outerResolve = resolve;
/******/ 			});
/******/ 			promise[webpackExports] = exports;
/******/ 			promise[webpackQueues] = (fn) => (queue && fn(queue), depQueues.forEach(fn), promise["catch"](x => {}));
/******/ 			module.exports = promise;
/******/ 			const handle = (deps) => {
/******/ 				currentDeps = wrapDeps(deps);
/******/ 				let fn;
/******/ 				const getResult = () => (currentDeps.map((d) => {
/******/
/******/ 					if(d[webpackError]) throw d[webpackError];
/******/ 					return d[webpackExports];
/******/ 				}))
/******/ 				const promise = new Promise((resolve) => {
/******/ 					fn = () => (resolve(getResult));
/******/ 					fn.r = 0;
/******/ 					const fnQueue = (q) => (q !== queue && !depQueues.has(q) && (depQueues.add(q), q && !q.d && (fn.r++, q.push(fn))));
/******/ 					currentDeps.map((dep) => (dep[webpackQueues](fnQueue)));
/******/ 				});
/******/ 				return fn.r ? promise : getResult();
/******/ 			}
/******/ 			const done = (err) => ((err ? reject(promise[webpackError] = err) : outerResolve(exports)), resolveQueue(queue))
/******/ 			body(handle, done);
/******/ 			queue?.d < 0 && (queue.d = 0);
/******/ 		};
/******/ 	})();
/******/
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	(() => {
/******/ 		// getDefaultExport function for compatibility with non-harmony modules
/******/ 		__webpack_require__.n = (module) => {
/******/ 			const getter = module && module.__esModule ?
/******/ 				() => (module['default']) :
/******/ 				() => (module);
/******/ 			__webpack_require__.d(getter, { a: getter });
/******/ 			return getter;
/******/ 		};
/******/ 	})();
/******/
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
/******/
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module used 'module' so it can't be inlined
/******/ 	let __webpack_exports__ = __webpack_require__("ad5bbe113041");
/******/
/******/ })()
;