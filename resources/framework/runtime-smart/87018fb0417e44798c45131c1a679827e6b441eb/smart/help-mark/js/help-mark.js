/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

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

/***/ "6723cc45152d"
(module, __webpack_exports__, __webpack_require__) {

__webpack_require__.a(module, async (__webpack_handle_async_dependencies__, __webpack_async_result__) => { try {
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _core_js_smart_base__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("deb1a4d61565");
/* harmony import */ var _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("5b7d7695b41b");
/* harmony import */ var _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__("4dcf76c21762");
/* harmony import */ var _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__("bf0cea966575");
/* harmony import */ var _core_js_layer_stack__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__("18003344cff0");
/* harmony import */ var _js_templates_default__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__("eaf281324a90");
/* harmony import */ var _component_json__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__("cd1ae22812c1");
/* harmony import */ var _aliases_json__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__("850094d8ffb2");
/* harmony import */ var _lang_index_mjs__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__("88ff0da5b6ae");
/* harmony import */ var _scss_index_scss__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__("48eb1fd0f69f");
var __webpack_async_dependencies__ = __webpack_handle_async_dependencies__([_core_js_smart_base__WEBPACK_IMPORTED_MODULE_0__, _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__, _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_2__, _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_3__, _core_js_layer_stack__WEBPACK_IMPORTED_MODULE_4__, _js_templates_default__WEBPACK_IMPORTED_MODULE_5__]);
([_core_js_smart_base__WEBPACK_IMPORTED_MODULE_0__, _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__, _core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_2__, _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_3__, _core_js_layer_stack__WEBPACK_IMPORTED_MODULE_4__, _js_templates_default__WEBPACK_IMPORTED_MODULE_5__] = __webpack_async_dependencies__.then ? (await __webpack_async_dependencies__)() : __webpack_async_dependencies__);
/* harmony import */ var _core_js_smart_base__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_core_js_smart_base__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _core_js_layer_stack__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_core_js_layer_stack__WEBPACK_IMPORTED_MODULE_4__);
// sf-help-mark: a «?» beside a label that opens a short explanation -- a
// toggletip (owner-approved assignment, 2026-10-14). A press opens and closes
// it, never a hover, so it works by touch and keyboard alike; the
// explanation is announced politely when it opens, so a screen reader hears it
// without leaving the button. An explanation holding a link or a control
// follows the button in the focus order and closes when the focus leaves both.
//
// From its component.json (standard simai.smart-component 1.3.8 §3, §4, §8):
// the settings are made by core/js/element-manifest.js (title is heading's
// dated alias), open and close are the actions and answer outcomes, and the
// facts are sf-help-mark-opened and -closed, the old -open and -close their
// dated aliases (aliases.json).








 // Only the words on screen ship in the bundle, English only (owner decision
// C282): Russian and every other language come from a language file. The
// title, settings and events stay in the language files for the Studio and the
// docs (localization study LC-2).


const PLACEMENTS = {
  auto: 'block-end',
  bottom: 'block-end',
  top: 'block-start',
  start: 'inline-start',
  end: 'inline-end'
};
let sequence = 0;
const HelpMarkElement = (0,_core_js_element_manifest__WEBPACK_IMPORTED_MODULE_1__.elementFromManifest)(_component_json__WEBPACK_IMPORTED_MODULE_6__, {
  base: (_core_js_smart_base__WEBPACK_IMPORTED_MODULE_0___default()),
  lang: _lang_index_mjs__WEBPACK_IMPORTED_MODULE_8__.files,
  source: 'ru',
  aliases: _aliases_json__WEBPACK_IMPORTED_MODULE_7__,
  actions: {
    open() {
      return this.runOpen();
    },

    close() {
      return this.runClose();
    }

  }
});

class SfHelpMark extends HelpMarkElement {
  constructor() {
    super();
    this._id = `sf-help-mark-${++sequence}`;
    this.isOpen = false;
    this.announcement = ''; // An open explanation owns Escape as the innermost open layer, and says so
    // on the root through the shared mark, so a record panel listening in
    // capture before it stands back instead of closing with it.

    this._onKey = event => {
      if (!this.isOpen || event.key !== 'Escape' || event.defaultPrevented || !(0,_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_3__.isTopOpenSurface)(this)) return;
      event.preventDefault();
      event.stopPropagation();
      this.runClose();
    };

    this.addEventListener('focusout', event => {
      // Focus left both the button and the explanation: an explanation one
      // could tab into closes; one without anything to reach stays.
      if (!this.isOpen || !this.interactive()) return;
      if (event.relatedTarget && this.contains(event.relatedTarget)) return;
      this.runClose({
        restoreFocus: false
      });
    });
  }

  panel() {
    return this.querySelector(':scope .sf-help-mark-panel');
  }

  button() {
    return this.querySelector(':scope .sf-help-mark-button button') ?? this.querySelector(':scope .sf-help-mark-button');
  }

  interactive() {
    return Boolean(this.panel()?.querySelector(_core_js_layer_stack__WEBPACK_IMPORTED_MODULE_4__.FOCUSABLE));
  } // The template's press: a helper, not an action (the actions are open and
  // close).


  toggle() {
    return this.isOpen ? this.close() : this.open();
  } // The action open (component.json).


  async runOpen() {
    if (this.isOpen) return {
      outcome: 'applied'
    };
    this.isOpen = true;
    this.sfHostState('data-open', true);
    this.requestComponentUpdate('open');
    await this.whenRendered?.(); // Closed while it was drawing: it must not raise a mark nobody releases.

    if (!this.isOpen) return {
      outcome: 'cancelled'
    };
    const panel = this.panel();
    const button = this.button();
    if (!panel || !button) return {
      outcome: 'applied'
    };

    if (typeof panel.showPopover === 'function') {
      panel.setAttribute('popover', 'manual');
      if (!panel.matches(':popover-open')) panel.showPopover();
    }

    this._position = (0,_core_js_float_anchor_js__WEBPACK_IMPORTED_MODULE_2__.anchorFloating)(button, panel, {
      side: PLACEMENTS[this.placement],
      align: 'center',
      flip: true,
      shift: true,
      fitHeight: true
    }); // A press outside closes it, heard through the layer stack's one listener
    // while it is the top layer (§19.3).

    (0,_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_3__.holdOpenSurfaceMark)(this, true, {
      onOutsidePress: () => this.runClose({
        restoreFocus: false
      })
    });
    document.addEventListener('keydown', this._onKey, true); // Said once it is open: the text a screen reader hears is the text shown.

    this.announcement = '';
    this.requestComponentUpdate('announce-clear');
    setTimeout(() => {
      if (!this.isOpen) return;
      this.announcement = [this.heading, this.text || panel.querySelector('.sf-help-mark-body')?.textContent?.trim()].filter(Boolean).join('. ');
      this.requestComponentUpdate('announce');
    }, 50);
    this.sfEmit('opened', {});
    return {
      outcome: 'applied'
    };
  } // The action close (component.json); inside, an outside press or focus
  // leaving both parts closes without taking the focus back.


  runClose({
    restoreFocus = true
  } = {}) {
    if (!this.isOpen) return {
      outcome: 'applied'
    };
    this.isOpen = false;
    this.sfHostState('data-open', false);
    this.announcement = '';
    this._position?.stop();
    this._position = null;
    (0,_core_js_open_surface_mark__WEBPACK_IMPORTED_MODULE_3__.holdOpenSurfaceMark)(this, false);
    document.removeEventListener('keydown', this._onKey, true);
    const panel = this.panel();
    if (panel?.matches?.(':popover-open')) panel.hidePopover();
    this.requestComponentUpdate('close');
    if (restoreFocus) this.button()?.focus({
      preventScroll: true
    });
    this.sfEmit('closed', {});
    return {
      outcome: 'applied'
    };
  }

  disconnectedCallback() {
    this.runClose({
      restoreFocus: false
    });
    super.disconnectedCallback?.();
  }

  templateContext() {
    return this.createTemplateContext({ ...this.getPropsContext(),
      component: this,
      id: this._id,
      size: this.size,
      heading: this.heading,
      name: this.label,
      open: this.isOpen,
      announcement: this.announcement,
      body: this.hasSlotContent?.('content') ? this.getSlotContent('content') : null,
      rootClass: this.getRootClass()
    });
  }

  template() {
    return (0,_js_templates_default__WEBPACK_IMPORTED_MODULE_5__.renderHelpMarkTemplate)(this.templateContext());
  }

}

SfHelpMark.define('sf-help-mark');
__webpack_async_result__();
} catch(e) { __webpack_async_result__(e); } });

/***/ },

/***/ "eaf281324a90"
(module, __webpack_exports__, __webpack_require__) {

__webpack_require__.a(module, async (__webpack_handle_async_dependencies__, __webpack_async_result__) => { try {
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   renderHelpMarkTemplate: () => (/* binding */ renderHelpMarkTemplate)
/* harmony export */ });
/* harmony import */ var lit__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("2a080a730149");
var __webpack_async_dependencies__ = __webpack_handle_async_dependencies__([lit__WEBPACK_IMPORTED_MODULE_0__]);
var __webpack_async_dependencies_result__ = (__webpack_async_dependencies__.then ? (await __webpack_async_dependencies__)() : __webpack_async_dependencies__);
lit__WEBPACK_IMPORTED_MODULE_0__ = __webpack_async_dependencies_result__[0];
/* harmony import */ var lit__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(lit__WEBPACK_IMPORTED_MODULE_0__);

function renderHelpMarkTemplate(context) {
  const panelId = `${context.id}-panel`;
  return (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`
    <span class=${['sf-help-mark', context.rootClass].filter(Boolean).join(' ')}>
      <sf-button-icon class="sf-help-mark-button" size=${context.size} appearance="plain"
                      icon="help" aria-label=${context.name} tooltip="off"
                      aria-expanded=${String(Boolean(context.open))} aria-controls=${panelId}
                      @click=${() => context.component.toggle()}></sf-button-icon>
      <div class="sf-help-mark-panel" id=${panelId} ?hidden=${!context.open}>
        ${context.heading ? (0,lit__WEBPACK_IMPORTED_MODULE_0__.html)`<div class="sf-help-mark-title">${context.heading}</div>` : lit__WEBPACK_IMPORTED_MODULE_0__.nothing}
        <div class="sf-help-mark-body">${context.body ?? context.text}</div>
      </div>
      <span class="sf-help-mark-live" role="status" aria-live="polite" aria-atomic="true">${context.announcement}</span>
    </span>
  `;
}
__webpack_async_result__();
} catch(e) { __webpack_async_result__(e); } });

/***/ },

/***/ "48eb1fd0f69f"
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

/***/ "88ff0da5b6ae"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__),
/* harmony export */   files: () => (/* binding */ files)
/* harmony export */ });
/* harmony import */ var _en_json__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("c07ccd74494d");
// Written by scripts/build-language-packs.mjs from src/core/lang/built-in.json
// (owner decision C282); do not edit. The words this bundle carries: the
// built-in languages' (en); every other language comes from
// a language file (core/lang/<code>.js or its parts).


const files = { en: { runtime: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime } };

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({ en: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime });


/***/ },

/***/ "850094d8ffb2"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"$comment":"Dated aliases of sf-help-mark for the shim (stands/18-aliases-ci/alias.mjs, standard §16 item 20). mode: same-detail (the shim sends the new and the old name), split / detail-adds (a detail adapter, refused by the shim), attribute-and-property, method, property, manifest-only (the DOM name does not change), host-attribute (no shim), retired.","component":"sf-help-mark","since":"2026-10-27","remove_after":"2026-12-01","aliases":[{"from":"title","to":"heading","kind":"setting","component":"sf-help-mark","since":"2026-10-27","remove_after":"2026-12-01","section":"§3.1, §16 item 26","note":"title is a property of every element (§3.1); the shim maps the attribute, the browser keeps its title property"},{"from":"sf-help-mark-open","to":"sf-help-mark-opened","kind":"event","component":"sf-help-mark","since":"2026-10-27","remove_after":"2026-12-01","mode":"same-detail","section":"§8, vocabulary §4","note":"sent after the explanation opened: a fact, so the past form"},{"from":"sf-help-mark-close","to":"sf-help-mark-closed","kind":"event","component":"sf-help-mark","since":"2026-10-27","remove_after":"2026-12-01","mode":"same-detail","section":"§8, vocabulary §4","note":"sent after the explanation closed: a fact, so the past form"}]}');

/***/ },

/***/ "cd1ae22812c1"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"id":"smart.help-mark","tag":"sf-help-mark","version":"1.7.1","kind":"leaf","settings":{"text":{"type":"string","default":""},"heading":{"type":"string","default":""},"label":{"type":"string","default-from":"runtime.label"},"size":{"type":"enum","values":["1/3","1/2","1"],"default":"1/2"},"placement":{"type":"enum","values":["auto","top","bottom","start","end"],"default":"auto"}},"values":{},"events":{"opened":{"carries":{}},"closed":{"carries":{}}},"actions":{"open":{"waits":true},"close":{}},"host-states":{"data-open":"boolean"},"css-variables":{"--sf-help-mark-background-color":{"type":"color","state":"open"},"--sf-help-mark-color":{"type":"color","state":"open"},"--sf-help-mark-border-color":{"type":"color","state":"open"},"--sf-help-mark-radius":{"type":"length","state":"default"},"--sf-help-mark-max-width":{"type":"length","state":"default"},"--sf-help-mark-padding-inline":{"type":"length","state":"default"},"--sf-help-mark-padding-block":{"type":"length","state":"default"},"--sf-help-mark-gap":{"type":"length","state":"default"}}}');

/***/ },

/***/ "c07ccd74494d"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"title":"Help mark","runtime":{"label":"More information"}}');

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
/******/ 	let __webpack_exports__ = __webpack_require__("6723cc45152d");
/******/
/******/ })()
;