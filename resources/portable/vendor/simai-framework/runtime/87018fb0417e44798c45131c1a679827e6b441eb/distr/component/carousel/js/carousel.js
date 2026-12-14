/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "3dd11dde264f"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   bindCarousel: () => (/* binding */ bindCarousel),
/* harmony export */   initCarouselTree: () => (/* binding */ initCarouselTree),
/* harmony export */   pauseCarousel: () => (/* binding */ pauseCarousel),
/* harmony export */   playCarousel: () => (/* binding */ playCarousel),
/* harmony export */   refreshCarousel: () => (/* binding */ refreshCarousel),
/* harmony export */   unbindCarousel: () => (/* binding */ unbindCarousel)
/* harmony export */ });
/* harmony import */ var _core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("06e8cd089f28");
/* harmony import */ var _slider_js_slider_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("9e5aefb3c7c5");

 // One slider (decision C143 (1), owner 2026-11-14): sf-slider took this
// block's region name and its mandatory pause button. .sf-carousel keeps
// working as an old name until 2027-01-01 and is noted once in
// SF.deprecations (journal class-sf-carousel-to-sf-slider).

const DEPRECATED = {
  since: '2026-11-14',
  remove_after: '2027-01-01'
};
const CAROUSEL_SELECTOR = '.sf-carousel'; // Until it is removed the carousel runs through the slider's code (owner
// decision C247, component.carousel 1.4.0): the region and its slides are
// named in the page's language («карусель», «слайд», «1 из 3»), the dots are
// one Tab stop paged by ArrowLeft / ArrowRight, Home and End, an arrow with
// nowhere to go is a disabled button, the pause button changes its glyph with
// its name and is hidden when nothing turns (RG-OT 10-13). Its own classes
// and look (the glass switches, its dots) stay until the date.

const CAROUSEL_PARTS = {
  main: '.sf-carousel-slider.swiper, .swiper',
  prev: '.sf-carousel-switch--left, .sf-carousel-switch--prev',
  next: '.sf-carousel-switch--right, .sf-carousel-switch--next',
  pagination: '.sf-carousel-pagination',
  thumbs: '',
  rotation: '.sf-carousel-rotation',
  bulletClass: 'sf-carousel-pagination-item',
  bulletActiveClass: 'sf-carousel-pagination-item--active',
  // The carousel always drew dots; it keeps them.
  counter: false,
  // Its former motion: 450 ms unless data-speed says otherwise.
  speed: 450,
  delay: 5000,
  // Its former word for a stopped rotation (data-rotation="paused").
  stopped: 'paused',
  // Its own dots keep their look: no timed position.
  timed: false
};

function emitChange(root) {
  const slider = root._sfCarousel;
  if (!slider) return;
  root.dispatchEvent(new CustomEvent('sf:carousel-change', {
    bubbles: true,
    detail: {
      index: slider.realIndex ?? slider.activeIndex ?? 0,
      playing: Boolean(slider.autoplay?.running)
    }
  }));
}

function bindCarousel(root) {
  if (!(root instanceof HTMLElement)) return null;
  if (root._sfCarousel) return root._sfCarousel;
  if (!root.querySelector(CAROUSEL_PARTS.main)) return null;
  (0,_core_js_deprecations_js__WEBPACK_IMPORTED_MODULE_0__.noteDeprecated)({
    component: 'sf-carousel',
    kind: 'class',
    from: 'sf-carousel',
    to: 'sf-slider',
    ...DEPRECATED
  });
  const slider = (0,_slider_js_slider_js__WEBPACK_IMPORTED_MODULE_1__.bindSlider)(root, CAROUSEL_PARTS);

  if (!slider) {
    // The engine is still loading: the slider adapter binds when it arrives.
    const wait = window.setInterval(() => {
      if (!root.isConnected || root._sfCarousel) {
        window.clearInterval(wait);
        return;
      }

      if (root._sfSlider) {
        window.clearInterval(wait);
        adopt(root, root._sfSlider);
      }
    }, 50);
    window.setTimeout(() => window.clearInterval(wait), 2500);
    return null;
  }

  return adopt(root, slider);
}

function adopt(root, slider) {
  root._sfCarousel = slider;

  const onChange = () => emitChange(root);

  ['slideChange', 'autoplayStart', 'autoplayStop'].forEach(name => slider.on?.(name, onChange));
  root._sfCarouselChange = onChange;
  emitChange(root);
  return slider;
}

function pauseCarousel(root, reason = 'api') {
  if (!root?._sfCarousel || !root._sfSliderRotation) return false;

  root._sfSliderRotation.stop();

  root.dataset.pauseReason = reason;
  return true;
}

function playCarousel(root, reason = 'api') {
  if (!root?._sfCarousel || !root._sfSliderRotation) return false;

  root._sfSliderRotation.start();

  delete root.dataset.pauseReason;
  root.dataset.playReason = reason;
  return true;
}

function unbindCarousel(root) {
  if (!(root instanceof HTMLElement)) return;
  const slider = root._sfCarousel;

  if (slider && root._sfCarouselChange) {
    ['slideChange', 'autoplayStart', 'autoplayStop'].forEach(name => slider.off?.(name, root._sfCarouselChange));
  }

  (0,_slider_js_slider_js__WEBPACK_IMPORTED_MODULE_1__.unbindSlider)(root);
  delete root._sfCarousel;
  delete root._sfCarouselChange;
  delete root.dataset.pauseReason;
  delete root.dataset.playReason;
}

function refreshCarousel(root) {
  const slider = root?._sfCarousel || bindCarousel(root);
  slider?.update?.();
  return slider || null;
}

function initCarouselTree(target = document) {
  if (target instanceof Element && target.matches?.(CAROUSEL_SELECTOR)) bindCarousel(target);
  target.querySelectorAll?.(CAROUSEL_SELECTOR).forEach(bindCarousel);
}

if (typeof window !== 'undefined') {
  window.SF = window.SF || {};
  window.SF.Carousel = {
    bind: bindCarousel,
    refresh: refreshCarousel,
    unbind: unbindCarousel,
    next: root => root?._sfCarousel?.slideNext?.(),
    previous: root => root?._sfCarousel?.slidePrev?.(),
    goTo: (root, index) => root?._sfCarousel?.slideTo?.(Number(index)),
    play: playCarousel,
    pause: pauseCarousel,
    getState: root => ({
      index: root?._sfCarousel?.realIndex ?? 0,
      playing: Boolean(root?._sfCarousel?.autoplay?.running)
    })
  };
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => initCarouselTree(), {
    once: true
  });
} else {
  initCarouselTree();
}

new MutationObserver(mutations => mutations.forEach(mutation => {
  mutation.addedNodes.forEach(node => {
    if (node instanceof Element) initCarouselTree(node);
  });
})).observe(document.documentElement, {
  childList: true,
  subtree: true
});


/***/ },

/***/ "86406e5b1eb4"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _carousel__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("3dd11dde264f");
/*
* Main JS file for including JS for component.
*
* Imports:
* - Base function component (_component_name.js)
*/


/***/ },

/***/ "9e5aefb3c7c5"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   bindSlider: () => (/* binding */ bindSlider),
/* harmony export */   initExistingSliders: () => (/* binding */ initExistingSliders),
/* harmony export */   refreshSlider: () => (/* binding */ refreshSlider),
/* harmony export */   unbindSlider: () => (/* binding */ unbindSlider)
/* harmony export */ });
/* harmony import */ var _core_js_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("4a85acfb05c1");
/* harmony import */ var _core_js_page_language__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("8489d1f5bab4");
/* harmony import */ var _core_js_breakpoints_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__("1373e294ec38");
/* harmony import */ var _lang_index_mjs__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__("209b36906371");


 // The words a slider says about itself (SL-5), for the class block: lang/,
// English built in, the other languages from a language file (C282);
// sf-slider hands its own from its lang/ through the root's attributes, which
// win. A product adds a language with SF.language.register('sf-slider', code, words).


const SLIDER_SELECTOR = '.sf-slider'; // Up to seven slides are dots; from eight a counter «2 / 12» stands in their
// place (C143 (4), as sf-gallery counts pictures, C97).

const DOTS_LIMIT = 7; // Cards (sf-slider--content: news, reviews, products) show the next card's
// edge (C143 (7)): 1.15 cards on a phone, 2.2 from the sm step up.

const PEEK_PER_VIEW = 1.15;
const PEEK_PER_VIEW_WIDE = 2.2; // The parts of a slider block. sf-carousel, the slider's former name until
// 2027-01-01, binds through the same code with its own class names and keeps
// its look (owner decision C247): one path, one set of keys, names and words.

const SLIDER_PARTS = {
  main: '.sf-slider-main.swiper, .swiper',
  prev: '.sf-slider-button-prev',
  next: '.sf-slider-button-next',
  pagination: '.sf-slider-pagination',
  thumbs: '.sf-slider-thumbnails.swiper',
  rotation: '.sf-slider-rotation',
  bulletClass: 'sf-slider-dots-dot',
  bulletActiveClass: 'active',
  // From eight slides a counter stands in the dots' place.
  counter: true,
  // The motion: the slider's own duration token.
  speed: undefined,
  delay: 3000,
  stopped: 'stopped',
  // While the slides turn by themselves the dots are the timed position
  // (sf-slider-dots--timed, owner decision 2026-11-21).
  timed: true
};
const SLIDER_BOUND_FLAG = 'sfSliderBound';
const SLIDER_WAITING_FLAG = 'sfSliderWaiting';
const SWIPER_NESTED_OPTION_PREFIXES = ['a11y', 'autoplay', 'cardsEffect', 'coverflowEffect', 'creativeEffect', 'cubeEffect', 'fadeEffect', 'flipEffect', 'freeMode', 'grid', 'keyboard', 'mousewheel', 'scrollbar', 'thumbs', 'virtual'];

function toBoolean(value, fallback = false) {
  if (value === undefined || value === null || value === '') return fallback;
  if (typeof value === 'boolean') return value;
  return ['1', 'true', 'yes', 'on'].includes(String(value).toLowerCase());
}

function toNumber(value, fallback) {
  const parsed = Number.parseFloat(String(value ?? ''));
  return Number.isFinite(parsed) ? parsed : fallback;
}

function toSlidesPerView(value, fallback = 1) {
  if (String(value || '').trim().toLowerCase() === 'auto') return 'auto';
  return toNumber(value, fallback);
}

function resolveCssLength(element, property, fallback = 0) {
  if (!(element instanceof HTMLElement)) return fallback;
  const probe = document.createElement('span');
  probe.setAttribute('aria-hidden', 'true');
  probe.style.cssText = ['position:absolute', 'visibility:hidden', 'pointer-events:none', 'inline-size:0', `margin-inline-start:var(${property})`].join(';');
  element.append(probe);
  const value = Number.parseFloat(getComputedStyle(probe).marginInlineStart);
  probe.remove();
  return Number.isFinite(value) ? value : fallback;
}

function resolveCssDuration(element, property, fallback = 300) {
  if (!(element instanceof HTMLElement)) return fallback;
  const probe = document.createElement('span');
  probe.setAttribute('aria-hidden', 'true');
  probe.style.cssText = ['position:absolute', 'visibility:hidden', 'pointer-events:none', `transition-duration:var(${property})`].join(';');
  element.append(probe);
  const value = getComputedStyle(probe).transitionDuration.trim();
  probe.remove();
  const parsed = Number.parseFloat(value);
  if (!Number.isFinite(parsed)) return fallback;
  return value.endsWith('ms') ? parsed : parsed * 1000;
}

function prefersReducedMotion() {
  return typeof window.matchMedia === 'function' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function getOption(root, element, name) {
  return element?.dataset?.[name] ?? root?.dataset?.[name];
}

function lowerFirst(value = '') {
  return value ? value.charAt(0).toLowerCase() + value.slice(1) : '';
}

function parseDataValue(value) {
  const normalized = String(value ?? '').trim();
  if (normalized === '') return '';
  if (normalized === 'true') return true;
  if (normalized === 'false') return false;
  if (normalized === 'null') return null;
  if (/^-?\d+(\.\d+)?$/.test(normalized)) return Number(normalized);

  if (normalized.startsWith('{') && normalized.endsWith('}') || normalized.startsWith('[') && normalized.endsWith(']')) {
    try {
      return JSON.parse(normalized);
    } catch (error) {
      console.warn('SF slider: invalid data-swiper-options JSON', error);
    }
  }

  return normalized;
}

function isPlainObject(value) {
  return value && typeof value === 'object' && !Array.isArray(value) && !(value instanceof Element);
}

function deepMerge(target = {}, source = {}) {
  const result = { ...target
  };
  Object.entries(source || {}).forEach(([key, value]) => {
    if (isPlainObject(value) && isPlainObject(result[key])) {
      result[key] = deepMerge(result[key], value);
      return;
    }

    result[key] = value;
  });
  return result;
}

function setSwiperDataOption(options, datasetKey, value) {
  if (!datasetKey.startsWith('swiper') || datasetKey === 'swiperOptions') {
    return;
  }

  const optionName = lowerFirst(datasetKey.slice('swiper'.length));
  if (!optionName) return;
  const nestedPrefix = SWIPER_NESTED_OPTION_PREFIXES.find(prefix => {
    const rest = optionName.slice(prefix.length);
    return optionName === prefix || optionName.startsWith(prefix) && /^[A-Z]/.test(rest);
  });

  if (nestedPrefix && optionName !== nestedPrefix) {
    const nestedName = lowerFirst(optionName.slice(nestedPrefix.length));
    options[nestedPrefix] = { ...(isPlainObject(options[nestedPrefix]) ? options[nestedPrefix] : {}),
      [nestedName]: value
    };
    return;
  }

  options[optionName] = value;
}

function collectSwiperDataOptions(...elements) {
  return elements.reduce((options, element) => {
    if (!element?.dataset) return options;

    if (element.dataset.swiperOptions) {
      const parsedOptions = parseDataValue(element.dataset.swiperOptions);

      if (isPlainObject(parsedOptions)) {
        options = deepMerge(options, parsedOptions);
      }
    } // Only the data-swiper-* attributes are options; the block's own words
    // (data-slide-label «{n} из {count}») are not JSON and stay unread here.


    Object.entries(element.dataset).forEach(([key, value]) => {
      if (!key.startsWith('swiper') || key === 'swiperOptions') return;
      setSwiperDataOption(options, key, parseDataValue(value));
    });
    return options;
  }, {});
}

function normalizeAutoplayOptions(options = {}) {
  if (options.autoplay === true) {
    options.autoplay = {
      enabled: true
    };
  } else if (isPlainObject(options.autoplay)) {
    options.autoplay = {
      enabled: true,
      ...options.autoplay
    };
  }

  return options;
}

function createPaginationOptions(paginationEl, slidesCount, parts = SLIDER_PARTS) {
  if (!paginationEl) return undefined; // From eight slides the dots give way to a counter; the slides' own names
  // («2 из 12») and the live strip say it to a reader, so the counter is
  // only drawn.

  if (parts.counter && slidesCount > DOTS_LIMIT) {
    paginationEl.classList.add('sf-slider-dots--count');
    paginationEl.setAttribute('aria-hidden', 'true');
    return {
      el: paginationEl,
      type: 'fraction',
      currentClass: 'sf-slider-dots-current',
      totalClass: 'sf-slider-dots-total'
    };
  }

  paginationEl.classList.remove('sf-slider-dots--count');
  paginationEl.removeAttribute('aria-hidden');
  return {
    el: paginationEl,
    bulletActiveClass: parts.bulletActiveClass,
    bulletClass: parts.bulletClass,
    bulletElement: 'button',
    clickable: true,
    // One Tab stop for all the dots; the arrow keys page (C143 (5)).
    keyboard: true
  };
}

function isContentSlider(root) {
  return root.classList.contains('sf-slider--content');
} // Cards peek (C143 (7)) unless the page chose how many are in view.


function hasAuthoredPerView(root, element) {
  return getOption(root, element, 'slidesPerView') !== undefined || [root, element].some(node => node?.dataset?.swiperSlidesPerView !== undefined || /slidesPerView|breakpoints/.test(node?.dataset?.swiperOptions || ''));
}

function createNavigationOptions(prevEl, nextEl) {
  if (!prevEl && !nextEl) return undefined;
  return {
    disabledClass: 'swiper-button-disabled',
    hiddenClass: 'swiper-button-hidden',
    lockClass: 'swiper-button-lock',
    nextEl,
    prevEl
  };
} // The Framework's slider takes no `thumbs` option, so a thumbnail was a picture
// that did nothing. A thumbnail moves the main slider to its slide, and the one
// shown is marked.
// A thumbnail is a button (GL-2, SL-12): named by its picture's alt, else
// «Перейти к слайду 2»; the thumbnails are one Tab stop -- the current one --
// and ArrowLeft / ArrowRight (mirrored right to left), Home and End move the
// slide and the focus with it, as the dots do (C143 (5)); Enter and Space
// press it.


function thumbnailName(root, slide, index) {
  const alt = slide.querySelector('img[alt], [aria-label]');
  const own = alt?.getAttribute('alt') ?? alt?.getAttribute('aria-label');
  return own?.trim() || sliderWord(root, 'thumb').replaceAll('{n}', String(index + 1));
}

function linkThumbnails(root, slider, thumbs) {
  if (!slider || !thumbs?.slides?.length) return () => {};
  const slides = Array.from(thumbs.slides);
  const authored = slides.map(slide => ({
    role: slide.getAttribute('role'),
    tabindex: slide.getAttribute('tabindex'),
    label: slide.getAttribute('aria-label')
  })); // The page's own name, as the engine kept it before writing «1 / 6».

  const names = slides.map((slide, index) => (slide.__sfAuthoredLabel ?? authored[index].label)?.trim?.() || thumbnailName(root, slide, index));

  const name = () => slides.forEach((slide, index) => {
    slide.setAttribute('role', 'button');
    slide.setAttribute('aria-label', names[index]);
  }); // The shown thumbnail is scrolled into view inside its strip (DEV
  // msg-0bea9d3c): a strip longer than its place showed the first ones only.
  // Only the strip moves, never the page.


  const reveal = () => {
    const strip = thumbs.wrapperEl;
    const slide = slides[slider.activeIndex];
    if (!(strip instanceof HTMLElement) || !slide || strip.scrollWidth <= strip.clientWidth + 1) return;
    const box = strip.getBoundingClientRect();
    const own = slide.getBoundingClientRect();
    const inset = Number.parseFloat(getComputedStyle(strip).paddingInlineStart) || 0;
    let delta = 0;
    if (own.left < box.left + inset) delta = own.left - box.left - inset;else if (own.right > box.right - inset) delta = own.right - box.right + inset;
    if (Math.abs(delta) < 1) return;
    strip.scrollTo({
      left: strip.scrollLeft + delta,
      behavior: prefersReducedMotion() ? 'instant' : 'smooth'
    });
  };

  const mark = () => {
    slides.forEach((slide, index) => {
      const active = index === slider.activeIndex;
      slide.classList.toggle('swiper-slide-thumb-active', active);
      slide.tabIndex = active ? 0 : -1;
      if (active) slide.setAttribute('aria-current', 'true');else slide.removeAttribute('aria-current');
    });
    reveal();
  };

  const listeners = slides.map((slide, index) => {
    const listener = () => slider.slideTo(index);

    slide.addEventListener('click', listener);
    return [slide, listener];
  });

  const onKey = event => {
    if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
    const slide = event.target instanceof Element ? event.target.closest('.swiper-slide') : null;
    const at = slides.indexOf(slide);
    if (at < 0) return;
    const rtl = getComputedStyle(thumbs.el).direction === 'rtl';
    const last = slides.length - 1;
    let next;
    if (event.key === 'Enter' || event.key === ' ') next = at;else if (event.key === 'ArrowRight') next = at + (rtl ? -1 : 1);else if (event.key === 'ArrowLeft') next = at + (rtl ? 1 : -1);else if (event.key === 'Home') next = 0;else if (event.key === 'End') next = last;else return;
    event.preventDefault(); // The thumbnails' own keys: the strip's keyboard option does not page twice.

    event.stopPropagation();
    if (slider.params?.loop) next = (next % (last + 1) + last + 1) % (last + 1);
    next = Math.min(Math.max(next, 0), last);
    slider.slideTo(next);
    mark();
    slides[next]?.focus?.({
      preventScroll: true
    });
  }; // The thumbnails' engine names its slides again on every update.


  const onUpdate = () => {
    name();
    mark();
  };

  thumbs.el.addEventListener('keydown', onKey);
  thumbs.on?.('update', onUpdate); // The thumbnails' engine lays its own first stop again on a resize.

  thumbs.on?.('resize', reveal);
  slider.on?.('slideChange', mark);
  name();
  mark();
  return () => {
    listeners.forEach(([slide, listener]) => slide.removeEventListener('click', listener));
    thumbs.el.removeEventListener('keydown', onKey);
    thumbs.off?.('update', onUpdate);
    thumbs.off?.('resize', reveal);
    slider.off?.('slideChange', mark);
    slides.forEach((slide, index) => {
      if (!slide.isConnected) return;
      [['role', authored[index].role], ['tabindex', authored[index].tabindex], ['aria-label', authored[index].label]].forEach(([attr, value]) => value === null ? slide.removeAttribute(attr) : slide.setAttribute(attr, value));
      slide.removeAttribute('aria-current');
    });
  };
}

function getNavigationLabels(prevEl, nextEl) {
  return [[prevEl, 'prevSlideMessage'], [nextEl, 'nextSlideMessage']].filter(([element]) => element instanceof Element).map(([element, message]) => ({
    element,
    message,
    authored: element.getAttribute('aria-label')
  }));
}

function applyNavigationLabelDefaults(options, labels) {
  if (options.a11y === false) return;
  const defaults = {};
  labels.forEach(({
    message,
    authored
  }) => {
    if (authored?.trim()) defaults[message] = authored;
  });
  options.a11y = { ...defaults,
    ...(isPlainObject(options.a11y) ? options.a11y : {})
  };
}

function createAutoplayOptions(root, element, parts = SLIDER_PARTS) {
  const autoplay = toBoolean(getOption(root, element, 'autoplay'), false);
  if (!autoplay) return undefined;
  return {
    enabled: true,
    // data-delay is the carousel's former word for the same delay.
    delay: toNumber(getOption(root, element, 'autoplayDelay') ?? getOption(root, element, 'delay'), parts.delay),
    disableOnInteraction: toBoolean(getOption(root, element, 'autoplayDisableOnInteraction'), true),
    pauseOnMouseEnter: toBoolean(getOption(root, element, 'autoplayPauseOnMouseEnter'), false),
    reverseDirection: toBoolean(getOption(root, element, 'autoplayReverseDirection'), false),
    stopOnLastSlide: toBoolean(getOption(root, element, 'autoplayStopOnLastSlide'), false)
  };
}

function createBaseOptions(root, element, fallbackSlidesPerView = 1, parts = SLIDER_PARTS) {
  const peek = element instanceof Element && !element.classList.contains('sf-slider-thumbnails') && isContentSlider(root) && !hasAuthoredPerView(root, element);
  let options = {
    centeredSlides: toBoolean(getOption(root, element, 'centeredSlides'), false),
    loop: toBoolean(getOption(root, element, 'loop'), false),
    slidesPerView: toSlidesPerView(getOption(root, element, 'slidesPerView'), fallbackSlidesPerView),
    spaceBetween: toNumber(getOption(root, element, 'spaceBetween'), resolveCssLength(root, '--sf-slider--space-between', 0)),
    speed: toNumber(getOption(root, element, 'speed'), parts.speed ?? resolveCssDuration(root, '--sf-slider--duration', 300)),
    watchSlidesProgress: true
  };

  if (peek) {
    options.slidesPerView = PEEK_PER_VIEW; // From the sm step of the Framework's ladder (rem, as the sheets write it),
    // read against the slider's own width, not the window's (C181 (2), RG-OT
    // 7): a 264 column on a wide screen shows 1.15 cards, not 2.2 cards of 113.

    const from = Number.parseFloat(_core_js_breakpoints_js__WEBPACK_IMPORTED_MODULE_2__.BREAKPOINTS.sm) * 16;
    options.breakpoints = {
      [from]: {
        slidesPerView: PEEK_PER_VIEW_WIDE
      }
    };
    options.breakpointsBase = 'container';
  }

  const autoplay = createAutoplayOptions(root, element, parts);

  if (autoplay) {
    options.autoplay = autoplay;
  }

  options = deepMerge(options, collectSwiperDataOptions(root, element));

  if (prefersReducedMotion()) {
    options.speed = 0;
    delete options.autoplay;
  }

  return normalizeAutoplayOptions(options);
} // Hidden slides leave the Tab order and an edge arrow is a disabled button:
// the engine does both since swiper 1.2.0 (owner decision C245), so the
// slider, the carousel and any later strip get them from one place.
// Autoplay turns the slides only with a pause button the person can see
// (C143 (6), WCAG 2.2.2, as sf-carousel required): .sf-slider-rotation, a
// button or an sf-button-icon host whose button carries it. Without one the
// slider does not turn.


function findRotationButton(root, selector = '.sf-slider-rotation') {
  const marked = root.querySelector(selector);
  if (!(marked instanceof HTMLElement)) return null;
  const button = marked.matches('button') ? marked : marked.querySelector('button');
  return button instanceof HTMLButtonElement ? button : null;
}

function isShown(element) {
  if (typeof element.checkVisibility === 'function') {
    return element.checkVisibility({
      checkOpacity: true,
      checkVisibilityCSS: true
    });
  }

  return element.getClientRects().length > 0;
} // The rotation is the person's: the pause button stops and starts it, and a
// keyboard focus inside the slider stops it until the button starts it again
// (APG carousel). The pointer over the slider and a hidden tab only hold it
// while they last. The button is named by what it does next (C12: no
// aria-pressed on a toggle whose name changes).
// The glyph shows the action the name says (C12): «pause» while the slides
// turn, «play_arrow» when stopped. The Smart host takes it as its icon
// attribute; class markup (a button with an .sf-icon inside) had its name
// changed and kept the pause glyph (RG-OT 8, 13). A glyph the page drew in
// another way (a picture, its own word) is left alone.


const ROTATION_GLYPHS = ['pause', 'play_arrow'];

function paintRotationGlyph(button, stopped) {
  const glyph = button.querySelector('.sf-icon');
  if (!glyph || !ROTATION_GLYPHS.includes(glyph.textContent.trim())) return;
  const next = stopped ? 'play_arrow' : 'pause';
  if (glyph.textContent.trim() !== next) glyph.textContent = next;
}

function createAutoplayGuard(root, slider, rotationButton, words = {}) {
  if (!slider?.autoplay || !slider.params?.autoplay || prefersReducedMotion()) return () => {};
  const holds = new Set();
  let stopped = false;
  let applying = false;
  const host = rotationButton?.closest?.((0,_core_js_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__.tagSelector)('sf-button-icon')) || null;

  const label = key => (key === 'pause' ? root.dataset.pauseLabel : root.dataset.playLabel) || sliderWord(root, key);

  const paint = () => {
    if (!rotationButton) return;
    const key = stopped ? 'play' : 'pause';
    rotationButton.removeAttribute('aria-pressed');

    if (host) {
      host.setAttribute('icon', stopped ? 'play_arrow' : 'pause');
      host.setAttribute('aria-label', label(key));
    } else {
      rotationButton.setAttribute('aria-label', label(key));
      paintRotationGlyph(rotationButton, stopped);
    }

    root.dataset.rotation = stopped ? words.stopped || 'stopped' : 'playing';
  }; // Stopped is the person's; a hold (the pointer over the slider, a hidden
  // tab) only pauses the turn and keeps its time, so the timed position
  // freezes with it and goes on from there (data-rotation-held).


  const apply = () => {
    const run = !stopped && root.isConnected;
    const held = run && holds.size > 0;
    applying = true;
    if (run && !slider.autoplay.running) slider.autoplay.start();else if (!run && slider.autoplay.running) slider.autoplay.stop();
    if (held) slider.autoplay.pause?.();else if (run) slider.autoplay.resume?.();
    applying = false;
    root.toggleAttribute('data-rotation-held', held && slider.autoplay.running);
  };

  const stop = () => {
    stopped = true;
    paint();
    apply();
  };

  const start = () => {
    stopped = false;
    paint();
    apply();
  };

  const hold = reason => {
    holds.add(reason);
    apply();
  };

  const release = reason => {
    holds.delete(reason);
    apply();
  }; // The engine stops by itself on a swipe (disableOnInteraction): that is the
  // person's stop too, and the button says so.


  const onEngineStop = () => {
    if (applying) return;
    stopped = true;
    paint();
    root.removeAttribute('data-rotation-held');
  };

  const onRotation = event => {
    event.preventDefault();
    if (stopped) start();else stop();
  };

  const onFocusIn = event => {
    if (event.target === rotationButton) return;
    if (event.target instanceof Element && event.target.matches(':focus-visible')) stop();
  };

  const onPointerEnter = () => hold('pointer');

  const onPointerLeave = () => release('pointer');

  const onVisibilityChange = () => {
    if (document.hidden) hold('visibility');else release('visibility');
  };

  slider.on?.('autoplayStop', onEngineStop);
  rotationButton?.addEventListener('click', onRotation);
  root.addEventListener('focusin', onFocusIn);
  root.addEventListener('pointerenter', onPointerEnter);
  root.addEventListener('pointerleave', onPointerLeave);
  document.addEventListener('visibilitychange', onVisibilityChange);
  onVisibilityChange();
  paint(); // The page's own stop and start (SF.Carousel.pause / play) are the person's.

  root._sfSliderRotation = {
    start,
    stop
  };
  return () => {
    delete root._sfSliderRotation;
    slider.off?.('autoplayStop', onEngineStop);
    rotationButton?.removeEventListener('click', onRotation);
    root.removeEventListener('focusin', onFocusIn);
    root.removeEventListener('pointerenter', onPointerEnter);
    root.removeEventListener('pointerleave', onPointerLeave);
    document.removeEventListener('visibilitychange', onVisibilityChange);
    delete root.dataset.rotation;
    root.removeAttribute('data-rotation-held');
  };
} // The block is a region the reader can find and leave, named and described as
// a carousel, its slides «слайд, 2 из 5» (SL-5, as the APG carousel and
// sf-carousel). A name or role the page wrote stays; unbinding puts back what
// was there before.


function sliderWord(root, key) {
  return (0,_core_js_page_language__WEBPACK_IMPORTED_MODULE_1__.pageText)(_lang_index_mjs__WEBPACK_IMPORTED_MODULE_3__["default"], key, root, 'sf-slider');
}

function applyRegionSemantics(root) {
  const authored = {
    role: root.getAttribute('role'),
    roleDescription: root.getAttribute('aria-roledescription'),
    label: root.getAttribute('aria-label')
  };
  if (!authored.role) root.setAttribute('role', 'region');
  if (!authored.roleDescription) root.setAttribute('aria-roledescription', sliderWord(root, 'carousel'));

  if (!authored.label && !root.hasAttribute('aria-labelledby')) {
    root.setAttribute('aria-label', root.dataset.label || sliderWord(root, 'label'));
  }

  return authored;
}

function restoreRegionSemantics(root, authored) {
  if (!authored) return;
  [['role', authored.role], ['aria-roledescription', authored.roleDescription], ['aria-label', authored.label]].forEach(([name, value]) => {
    if (value === null) root.removeAttribute(name);else root.setAttribute(name, value);
  });
}

function slideMessages(root) {
  const position = root.dataset.slideLabel || sliderWord(root, 'position');
  return {
    itemRoleDescriptionMessage: root.dataset.slideRoledescription || sliderWord(root, 'slide'),
    // {n} / {count}, or the former carousel words {{index}} / {{count}}.
    slideLabelMessage: position.replaceAll('{n}', '{{index}}').replaceAll('{{count}}', '{{slidesLength}}').replaceAll('{count}', '{{slidesLength}}')
  };
} // While autoplay turns the slides, the change is not announced; stopped, the
// new slide is announced politely (APG carousel).


function createLiveRegionGuard(slider, mainEl) {
  if (!(mainEl instanceof HTMLElement) || typeof slider?.on !== 'function') return () => {};
  const authored = mainEl.getAttribute('aria-live');

  const sync = () => mainEl.setAttribute('aria-live', slider.autoplay?.running ? 'off' : 'polite');

  const events = ['init', 'autoplayStart', 'autoplayStop'];
  events.forEach(name => slider.on(name, sync));
  sync();
  return () => {
    events.forEach(name => slider.off?.(name, sync));
    if (authored === null) mainEl.removeAttribute('aria-live');else mainEl.setAttribute('aria-live', authored);
  };
} // The position inside the picture (owner decision C398, 2026-11-21; carousel
// study #inside-r3, way B): a picture slider or a hero with
// data-indicator="inside" draws its bare dots (or «2 / 12») over the bottom of
// the picture, with no plate and no veil. The ink is the picture's: the strip
// of the shown picture behind the row is measured on a small canvas, and the
// row takes the light ink (--sf-on-surface-media) or the dark one
// (--sf-surface-media-active), whichever stands out more from that strip --
// for an even picture the switch falls at a relative luminance of about 0.2,
// where both give the same contrast, the weakest dot at 3.3:1 or more. A
// picture that cannot be measured (another site without CORS, a video, one
// still loading, a background image), a strip of high variance (light and
// dark parts at 3:1 or more to each other: one half light, one half dark, or
// fine detail such as stripes; read at the row's own pixel size so that fine
// detail is not averaged away) and a strip where the better ink still holds
// less than 3:1 take way A: light dots with a 1 px dark ring, every dot at
// full strength, so that the fill or the ring reads at 3:1 or more against
// any part of the picture (WCAG 1.4.11; owner return CAR-2, 2026-11-21).
// It is measured again on every slide change, when a picture loads and when
// the block changes size; the ink changes over --sf-duration-normal (the
// sheet; at once under reduced motion). The page may set the ink:
// data-indicator-ink="light | dark | outline" (auto, the default, measures),
// or the public variable --sf-slider-indicator-ink, which wins over both.
// The strip is read at the row's own size in CSS pixels, at most this many.


const INK_SAMPLE_MAX_WIDTH = 320;
const INK_SAMPLE_MAX_HEIGHT = 48;
const INK_MIN_CONTRAST = 3;
const INK_WORDS = new Set(['light', 'dark', 'outline']);

function indicatorBar(root) {
  if (root.dataset.indicator !== 'inside' || isContentSlider(root)) return null;
  if (root.querySelector(':scope > .sf-slider-thumbnails')) return null;
  const bar = root.querySelector(':scope > .sf-slider-controls > .sf-slider-dots--bare');
  return bar instanceof HTMLElement ? bar : null;
}

function channel(value) {
  return value <= 0.04045 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4;
}

function luminance([r, g, b]) {
  return 0.2126 * channel(r) + 0.7152 * channel(g) + 0.0722 * channel(b);
}

function contrast(a, b) {
  return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
} // A computed colour as sRGB 0..1 and its alpha: rgb(), rgba() or color(srgb).


function parseColour(value = '') {
  const numbers = (String(value).match(/-?[\d.]+(e-?\d+)?/gi) || []).map(Number);
  if (numbers.length < 3) return null;
  const unit = /^color\(/i.test(String(value).trim()) ? 1 : 255;
  return {
    rgb: numbers.slice(0, 3).map(n => Math.min(1, Math.max(0, n / unit))),
    alpha: numbers.length > 3 ? Math.min(1, Math.max(0, numbers[3])) : 1
  };
}

function readInk(root, property) {
  const probe = document.createElement('span');
  probe.setAttribute('aria-hidden', 'true');
  probe.style.cssText = `position:absolute;visibility:hidden;pointer-events:none;color:var(${property})`;
  root.append(probe);
  const colour = parseColour(getComputedStyle(probe).color);
  probe.remove();
  return colour;
} // The ink laid over a pixel: the colour the eye sees on that pixel.


function inkOver(ink, alpha, rgb) {
  return luminance(ink.rgb.map((value, i) => alpha * value + (1 - alpha) * rgb[i]));
} // Where the picture is drawn on screen, for object-fit fill, contain,
// cover, none and scale-down and a percentage object-position.


function drawnBox(img) {
  const frame = img.getBoundingClientRect();
  const width = img.naturalWidth;
  const height = img.naturalHeight;
  if (!width || !height || !frame.width || !frame.height) return null;
  const style = getComputedStyle(img);
  const fit = style.objectFit || 'fill';
  let drawnWidth = frame.width;
  let drawnHeight = frame.height;

  if (fit !== 'fill') {
    const contain = Math.min(frame.width / width, frame.height / height);
    let scale = fit === 'cover' ? Math.max(frame.width / width, frame.height / height) : fit === 'none' ? 1 : contain;
    if (fit === 'scale-down') scale = Math.min(1, contain);
    drawnWidth = width * scale;
    drawnHeight = height * scale;
  }

  const [posX, posY] = String(style.objectPosition || '50% 50%').split(/\s+/);

  const place = (token, room) => String(token).endsWith('%') ? Number.parseFloat(token) / 100 * room : Number.parseFloat(token) || 0;

  return {
    left: frame.left + place(posX, frame.width - drawnWidth),
    top: frame.top + place(posY, frame.height - drawnHeight),
    width: drawnWidth,
    height: drawnHeight
  };
}

function covers(element, x, y) {
  const box = element.getBoundingClientRect();
  return box.width > 0 && box.height > 0 && x >= box.left && x <= box.right && y >= box.top && y <= box.bottom;
} // The pixels behind the row: a picture's strip, or the opaque fill of the
// deepest box of the slide under it. null with a reason when they cannot be
// read.


function stripPixels(slide, box) {
  const x = (box.left + box.right) / 2;
  const y = (box.top + box.bottom) / 2;
  const under = [slide, ...slide.querySelectorAll('*')].filter(element => covers(element, x, y));
  const media = under.filter(element => element.matches('img, video, canvas, svg, iframe, object, embed')).pop();

  if (media) {
    if (!(media instanceof HTMLImageElement)) return {
      reason: 'media'
    };
    if (!media.complete || !media.naturalWidth) return {
      reason: 'loading'
    };
    const drawn = drawnBox(media);
    if (!drawn) return {
      reason: 'outside'
    };

    try {
      // The whole picture as it is drawn, scaled so the row's box fills the
      // canvas at the row's own pixel size (fine detail stays); what lies
      // outside the picture stays transparent.
      const width = Math.max(1, Math.min(INK_SAMPLE_MAX_WIDTH, Math.round(box.width)));
      const height = Math.max(1, Math.min(INK_SAMPLE_MAX_HEIGHT, Math.round(box.height)));
      const canvas = document.createElement('canvas');
      canvas.width = width;
      canvas.height = height;
      const context = canvas.getContext('2d', {
        willReadFrequently: true
      });
      const kx = width / box.width;
      const ky = height / box.height;
      context.drawImage(media, (drawn.left - box.left) * kx, (drawn.top - box.top) * ky, drawn.width * kx, drawn.height * ky);
      const data = context.getImageData(0, 0, width, height).data;
      const pixels = [];

      for (let i = 0; i < data.length; i += 4) {
        if (data[i + 3] < 128) continue;
        pixels.push([data[i] / 255, data[i + 1] / 255, data[i + 2] / 255]);
      }

      return pixels.length ? {
        pixels,
        from: 'picture'
      } : {
        reason: 'transparent'
      };
    } catch (error) {
      // A picture from another site without CORS taints the canvas.
      return {
        reason: 'cross-origin'
      };
    }
  }

  for (const element of under.reverse()) {
    const style = getComputedStyle(element);
    if (style.backgroundImage && style.backgroundImage !== 'none') return {
      reason: 'background-image'
    };
    const fill = parseColour(style.backgroundColor);
    if (fill && fill.alpha >= 1) return {
      pixels: [fill.rgb],
      from: 'fill'
    };
  }

  return {
    reason: 'no-picture'
  };
}

function percentile(values, share) {
  const sorted = [...values].sort((a, b) => a - b);
  return sorted[Math.min(sorted.length - 1, Math.floor(sorted.length * share))];
}

function measureInk(root, slider, bar) {
  const authored = String(root.dataset.indicatorInk || '').trim().toLowerCase();
  if (INK_WORDS.has(authored)) return {
    ink: authored,
    reason: 'author'
  };
  const slide = slider.slides?.[slider.activeIndex];
  if (!(slide instanceof HTMLElement)) return {
    ink: 'outline',
    reason: 'no-slide'
  };
  const row = bar.getBoundingClientRect();
  if (!row.width || !row.height) return {
    ink: 'outline',
    reason: 'hidden'
  }; // The row over the slide where the slide will rest: a slide still on its
  // way (a smooth scroll after an arrow or a dot) is read at its stop.

  const frame = slider.el?.getBoundingClientRect?.();
  const own = slide.getBoundingClientRect();
  const dx = frame ? own.left - frame.left : 0;
  const dy = frame ? own.top - frame.top : 0;
  const box = {
    left: row.left + dx,
    right: row.right + dx,
    top: row.top + dy,
    bottom: row.bottom + dy,
    width: row.width,
    height: row.height
  };
  const strip = stripPixels(slide, box);
  if (!strip.pixels) return {
    ink: 'outline',
    reason: strip.reason
  };
  const light = readInk(root, '--sf-slider-indicator--ink-light');
  const dark = readInk(root, '--sf-slider-indicator--ink-dark');
  if (!light || !dark) return {
    ink: 'outline',
    reason: 'no-ink'
  }; // The weakest dot is one that is not the current one: the sheet's opacity
  // for it (read from the block, not from a dot that may be fading).

  const share = getComputedStyle(root).getPropertyValue('--sf-slider-indicator--dot-opacity').trim();
  const weak = bar.querySelector('.sf-slider-dots-dot') && share ? Math.min(1, Math.max(0, Number.parseFloat(share) / (share.endsWith('%') ? 100 : 1))) || 1 : 1;
  const lums = strip.pixels.map(luminance);

  const score = ink => percentile(strip.pixels.map((rgb, i) => contrast(inkOver(ink, ink.alpha * weak, rgb), lums[i])), 0.1);

  const scores = {
    light: score(light),
    dark: score(dark)
  };
  const best = scores.dark > scores.light ? 'dark' : 'light';
  const mean = lums.reduce((sum, value) => sum + value, 0) / lums.length; // High variance: the strip's light parts and its dark parts stand 3:1 or
  // more apart (the 90th and the 10th percentile), so no single ink reads
  // over all of it.

  const spread = contrast(percentile(lums, 0.9), percentile(lums, 0.1));
  const busy = spread >= INK_MIN_CONTRAST;
  const holds = !busy && scores[best] >= INK_MIN_CONTRAST;
  return {
    ink: holds ? best : 'outline',
    reason: holds ? strip.from : busy ? 'high-variance' : 'low-contrast',
    luminance: Math.round(mean * 1000) / 1000,
    spread: Math.round(spread * 100) / 100,
    contrast: {
      light: Math.round(scores.light * 100) / 100,
      dark: Math.round(scores.dark * 100) / 100
    }
  };
}

function createIndicatorInk(root, slider) {
  const bar = indicatorBar(root);
  if (!bar || typeof slider?.on !== 'function') return () => {};
  let frame = 0;

  const apply = () => {
    frame = 0;
    if (!root.isConnected) return;
    const result = measureInk(root, slider, bar);
    if (root.dataset.ink !== result.ink) root.dataset.ink = result.ink;
    root._sfSliderInk = result;
  };

  const schedule = () => {
    if (!frame) frame = window.requestAnimationFrame(apply);
  };

  const events = ['slideChange', 'transitionEnd', 'resize', 'update'];
  events.forEach(name => slider.on(name, schedule)); // A picture's load does not bubble; the block hears it on the way down, a
  // picture that was still loading and one whose source changed alike.

  root.addEventListener('load', schedule, true);
  const observer = typeof ResizeObserver === 'function' ? new ResizeObserver(schedule) : null;
  observer?.observe(root); // At once (the first frame shows the ink), and again once the layout settles.

  apply();
  schedule();
  return () => {
    events.forEach(name => slider.off?.(name, schedule));
    root.removeEventListener('load', schedule, true);
    observer?.disconnect();
    if (frame) window.cancelAnimationFrame(frame);
    delete root.dataset.ink;
    delete root._sfSliderInk;
  };
}

function getSlidesCount(element) {
  return element?.querySelectorAll?.('.swiper-wrapper > .swiper-slide')?.length || 0;
}

function hasPendingSmartArrowRender(root) {
  const arrowHosts = Array.from(root.querySelectorAll?.(`${(0,_core_js_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__.tagSelector)('sf-button-icon')}[root-class*="sf-slider-button-"]`) || []);
  if (!arrowHosts.length) return false;
  return arrowHosts.some(host => !host.querySelector('.sf-icon-button'));
}

function waitForSliderReady(root) {
  if (root.dataset[SLIDER_WAITING_FLAG] === 'true') return null;
  root.dataset[SLIDER_WAITING_FLAG] = 'true';
  let attempts = 0;

  const retry = () => {
    if (!document.documentElement.contains(root)) {
      delete root.dataset[SLIDER_WAITING_FLAG];
      return;
    }

    if (typeof window.Swiper === 'function' && !hasPendingSmartArrowRender(root)) {
      delete root.dataset[SLIDER_WAITING_FLAG];
      bindSlider(root);
      return;
    }

    attempts += 1;

    if (attempts < 40) {
      window.setTimeout(retry, 50);
    } else {
      delete root.dataset[SLIDER_WAITING_FLAG];
    }
  };

  window.setTimeout(retry, 0);
  return null;
}

function bindSlider(root, parts) {
  if (!(root instanceof HTMLElement)) return null;
  if (root.dataset[SLIDER_BOUND_FLAG] === 'true') return root._sfSlider;
  if (parts) root._sfSliderParts = { ...SLIDER_PARTS,
    ...parts
  };
  parts = root._sfSliderParts || SLIDER_PARTS;

  if (typeof window === 'undefined' || typeof window.Swiper !== 'function') {
    return waitForSliderReady(root);
  }

  const mainEl = root.querySelector(parts.main);
  if (!(mainEl instanceof HTMLElement)) return null;

  if (hasPendingSmartArrowRender(root)) {
    return waitForSliderReady(root);
  }

  const prevEl = root.querySelector(parts.prev);
  const nextEl = root.querySelector(parts.next);
  const paginationEl = root.querySelector(parts.pagination);
  const thumbsEl = parts.thumbs ? root.querySelector(parts.thumbs) : null;
  let thumbs = null;
  const thumbsCount = getSlidesCount(thumbsEl);

  if (thumbsEl instanceof HTMLElement && thumbsCount > 0) {
    thumbs = new window.Swiper(thumbsEl, { ...createBaseOptions(root, thumbsEl, Math.min(thumbsCount, 6), parts),
      loop: false,
      centeredSlides: false,
      spaceBetween: toNumber(getOption(root, thumbsEl, 'spaceBetween'), resolveCssLength(root, '--sf-slider-thumbnails--space-between', 0)),
      slidesPerView: Math.min(thumbsCount, 6),
      slideToClickedSlide: false,
      // A thumbnail is pressed, not dragged: the strip is as wide as they are.
      allowTouchMove: false,
      // The thumbnails never turn by themselves; data-autoplay is the slides'.
      autoplay: false
    });
  }

  const sliderOptions = { ...createBaseOptions(root, mainEl, 1, parts)
  };
  const navigation = createNavigationOptions(prevEl, nextEl);
  const pagination = createPaginationOptions(paginationEl, getSlidesCount(mainEl), parts);
  const rotationButton = findRotationButton(root, parts.rotation);

  if (sliderOptions.autoplay && !(rotationButton && isShown(rotationButton))) {
    delete sliderOptions.autoplay;
  } // A pause button with nothing to pause (no autoplay, or reduced motion) is
  // not shown.


  const rotationHost = rotationButton?.closest?.((0,_core_js_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__.tagSelector)('sf-button-icon')) || rotationButton;

  if (rotationHost && !sliderOptions.autoplay) {
    rotationHost.hidden = true;
    root._sfSliderRotationHidden = rotationHost;
  }

  if (navigation) {
    sliderOptions.navigation = navigation;
  }

  if (pagination) {
    sliderOptions.pagination = pagination;
  }

  if (thumbs) {
    sliderOptions.thumbs = {
      swiper: thumbs
    };
  } // The timed position while the slides turn (sf-slider-dots--timed): the
  // current dot fills for the slide's time.


  const timed = Boolean(parts.timed && sliderOptions.autoplay && pagination && pagination.type !== 'fraction');
  paginationEl?.classList.toggle('sf-slider-dots--timed', timed);
  if (timed) paginationEl.style.setProperty('--sf-slider-dots--delay', `${toNumber(sliderOptions.autoplay.delay, parts.delay)}ms`);
  root._sfSliderTimed = timed ? paginationEl : null; // The keys listen on the whole block: the arrows and the dots, where the
  // focus is, sit outside the strip (SL-3). ArrowLeft / ArrowRight page while
  // the focus is in the slider unless the page turns them off
  // (data-swiper-keyboard="false"; on by default since sf-slider 2.0.0, the
  // carousel study 2026-11-21).

  const keyboardOff = sliderOptions.keyboard === false || isPlainObject(sliderOptions.keyboard) && sliderOptions.keyboard.enabled === false;

  if (!keyboardOff) {
    sliderOptions.keyboard = { ...(isPlainObject(sliderOptions.keyboard) ? sliderOptions.keyboard : {}),
      enabled: true,
      el: root
    };
  }

  const navigationLabels = getNavigationLabels(prevEl, nextEl);
  applyNavigationLabelDefaults(sliderOptions, navigationLabels);

  if (sliderOptions.a11y !== false) {
    sliderOptions.a11y = { ...slideMessages(root),
      ...sliderOptions.a11y
    };
  }

  root._sfSliderRegion = applyRegionSemantics(root);
  const slider = new window.Swiper(mainEl, sliderOptions);
  root._sfSliderCleanup = [createAutoplayGuard(root, slider, rotationButton, parts), linkThumbnails(root, slider, thumbs), createLiveRegionGuard(slider, mainEl), createIndicatorInk(root, slider)];
  root._sfSliderNavigationLabels = navigationLabels.map(label => ({ ...label,
    applied: label.element.getAttribute('aria-label')
  }));
  root.dataset[SLIDER_BOUND_FLAG] = 'true';
  root._sfSlider = slider;
  root._sfSliderThumbs = thumbs;
  return slider;
}

function refreshSlider(root) {
  if (!(root instanceof HTMLElement)) return null;
  const slider = root._sfSlider || bindSlider(root);
  if (!slider) return null;
  root._sfSliderThumbs?.update?.();
  slider.update?.();
  slider.navigation?.update?.();
  slider.pagination?.update?.();

  if (typeof slider.activeIndex === 'number') {
    slider.slideTo?.(slider.activeIndex, 0, false);
  }

  return slider;
}

function unbindSlider(root) {
  if (!(root instanceof HTMLElement)) return;
  root._sfSliderCleanup?.forEach(cleanup => cleanup());
  root._sfSlider?.destroy?.(true, true);
  root._sfSliderThumbs?.destroy?.(true, true);
  root._sfSliderNavigationLabels?.forEach(({
    element,
    authored,
    applied
  }) => {
    // Do not undo a later author edit; restore only the value owned by Swiper.
    if (element.getAttribute('aria-label') !== applied) return;
    if (authored === null) element.removeAttribute('aria-label');else element.setAttribute('aria-label', authored);
  });
  if (root._sfSliderRotationHidden) root._sfSliderRotationHidden.hidden = false;

  if (root._sfSliderTimed) {
    root._sfSliderTimed.classList.remove('sf-slider-dots--timed');

    root._sfSliderTimed.style.removeProperty('--sf-slider-dots--delay');
  }

  delete root._sfSliderTimed;
  delete root._sfSliderRotationHidden;
  restoreRegionSemantics(root, root._sfSliderRegion);
  delete root._sfSliderRegion;
  delete root._sfSliderNavigationLabels;
  delete root._sfSliderCleanup;
  delete root._sfSlider;
  delete root._sfSliderThumbs;
  delete root._sfSliderParts;
  delete root.dataset[SLIDER_BOUND_FLAG];
}

function initSliderTree(target) {
  if (!(target instanceof Element) && target !== document) return;

  if (target instanceof Element && target.matches?.(SLIDER_SELECTOR)) {
    bindSlider(target);
  }

  target.querySelectorAll?.(SLIDER_SELECTOR).forEach(bindSlider);
}

function initExistingSliders(scope = document) {
  initSliderTree(scope);
}

if (typeof window !== 'undefined') {
  window.SF = window.SF || {};
  window.SF.Slider = window.SF.Slider || {};
  window.SF.Slider.bind = bindSlider;
  window.SF.Slider.refresh = refreshSlider;
  window.SF.Slider.unbind = unbindSlider;
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => initExistingSliders());
} else {
  initExistingSliders();
}

const sliderObserver = new MutationObserver(mutations => {
  mutations.forEach(mutation => {
    mutation.addedNodes.forEach(node => {
      if (!(node instanceof Element)) return;
      initSliderTree(node);
    });
  });
});
sliderObserver.observe(document.documentElement, {
  childList: true,
  subtree: true
});


/***/ },

/***/ "f49a716b86bd"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   ALIAS_KINDS: () => (/* binding */ ALIAS_KINDS),
/* harmony export */   ALIAS_MODES: () => (/* binding */ ALIAS_MODES),
/* harmony export */   TAG_ALIAS_KIND: () => (/* binding */ TAG_ALIAS_KIND),
/* harmony export */   aliasExpired: () => (/* binding */ aliasExpired),
/* harmony export */   propertyOf: () => (/* binding */ propertyOf),
/* harmony export */   readAliasTable: () => (/* binding */ readAliasTable),
/* harmony export */   readTagAliases: () => (/* binding */ readTagAliases)
/* harmony export */ });
// The dated alias table of one component (standard simai.smart-component
// 1.3.8 §16.20, vocabulary 1.1.5 §9): what the migration converter writes as
// <component>/aliases.json, read and checked here before core/js/aliases.js
// installs it on an element. Pure data, no DOM, so a build, a lint and the
// runtime share one reading of it.
//
// A table is a list of rows, or {tag, aliases: [rows]}. A row:
//
//   {from, to, kind, since, remove_after, mode?, when?, setting?, tag?}
//
//   kind      event | setting | attribute | action | value
//   since     the first day the new name exists, YYYY-MM-DD
//   remove_after
//             the last day the old name is promised, YYYY-MM-DD
//   mode      events only: same-detail (default) | detail-adds | split
//   when      events only, optional: {<detail field>: <value>}; the old name
//             is sent only for a new event whose detail matches (two old
//             names folded into one new name, as modal:after-hide and
//             modal:after-show into change)
//   setting   values only: the attribute the value belongs to
//
// A row that does not hold is refused with a reason, never thrown: the rest of
// the table still installs, and the refusals are reported.
//
// A `tag` row renames the element itself ({from: 'sf-close', to:
// 'sf-button-close', kind: 'tag', since, remove_after}). It is not installed on
// an element: the Smart base defines the old tag as a subclass when it defines
// the new one (core/js/tag-aliases.js), so readAliasTable leaves it out and
// readTagAliases reads it.
const ALIAS_KINDS = Object.freeze(['event', 'setting', 'attribute', 'action', 'value']);
const ALIAS_MODES = Object.freeze(['same-detail', 'detail-adds', 'split']);
const DAY = 86400000;
const DATE = /^\d{4}-\d{2}-\d{2}$/u;
const ATTRIBUTE = /^[a-z][a-z0-9-]*$/u;
const MEMBER = /^[A-Za-z_$][\w$]*$/u;

function dateOf(text) {
  if (typeof text !== 'string' || !DATE.test(text)) return NaN;
  const time = Date.parse(`${text}T00:00:00Z`); // 2026-02-30 parses in some engines; it must print back as itself.

  return Number.isNaN(time) || new Date(time).toISOString().slice(0, 10) !== text ? NaN : time;
} // `remove_after` is the last promised day, whole, in UTC: the old name is
// open until the end of it and expired from the next midnight.


function aliasExpired(row, now = Date.now()) {
  const last = dateOf(row?.remove_after);
  return Number.isFinite(last) && now >= last + DAY;
} // kebab-case attribute -> camelCase property: backdrop-blur -> backdropBlur.

function propertyOf(attribute) {
  return String(attribute).replace(/-([a-z0-9])/gu, (_, letter) => letter.toUpperCase());
}
const TAG_ALIAS_KIND = 'tag'; // A custom element name of the Framework or of a package: lower case, a hyphen.

const ELEMENT = /^[a-z][a-z0-9]*-[a-z0-9-]+$/u;

function primitive(value) {
  return value === null || ['string', 'number', 'boolean'].includes(typeof value);
}

function checkRow(row) {
  if (!row || typeof row !== 'object' || Array.isArray(row)) return 'not-an-object';
  const {
    from,
    to,
    kind,
    since,
    mode = 'same-detail',
    when,
    setting
  } = row;
  if (!ALIAS_KINDS.includes(kind)) return 'unknown-kind';
  if (typeof from !== 'string' || !from) return 'no-from';
  if (to === null || to === undefined || to === '') return 'no-new-name';
  if (typeof to !== 'string') return 'no-to';
  if (from === to) return 'same-name';
  const start = dateOf(since);
  const end = dateOf(row.remove_after);
  if (Number.isNaN(start)) return 'bad-since';
  if (Number.isNaN(end)) return 'bad-remove-after';
  if (end < start) return 'remove-after-before-since';
  if (!ALIAS_MODES.includes(mode)) return 'unknown-mode';
  if (kind !== 'event' && mode !== 'same-detail') return 'mode-on-non-event';

  if (when !== undefined) {
    if (kind !== 'event') return 'when-on-non-event';
    if (!when || typeof when !== 'object' || Array.isArray(when) || !Object.values(when).every(primitive)) return 'bad-when';
  }

  if (kind === 'setting' || kind === 'attribute') {
    if (!ATTRIBUTE.test(from) || !ATTRIBUTE.test(to)) return 'bad-attribute-name';
  }

  if (kind === 'action' && (!MEMBER.test(from) || !MEMBER.test(to))) return 'bad-member-name';

  if (kind === 'value') {
    if (typeof setting !== 'string' || !ATTRIBUTE.test(setting)) return 'value-needs-setting';
  } else if (setting !== undefined) {
    return 'setting-on-non-value';
  }

  return null;
}

function normal(row, tag) {
  const out = {
    kind: row.kind,
    from: row.from,
    to: row.to,
    since: row.since,
    remove_after: row.remove_after,
    tag: typeof row.tag === 'string' && row.tag ? row.tag : tag
  };

  if (row.kind === 'event') {
    out.mode = row.mode || 'same-detail';
    if (row.when) out.when = { ...row.when
    };
  }

  if (row.kind === 'value') out.setting = row.setting;
  return Object.freeze(out);
} // -> {tag, rows: [frozen rows], refused: [{index, from, to, kind, reason}]}


function readAliasTable(table, {
  tag = ''
} = {}) {
  const list = Array.isArray(table) ? table : table?.aliases;
  const owner = !Array.isArray(table) && typeof table?.tag === 'string' && table.tag || tag || '';
  const rows = [];
  const refused = [];

  if (!Array.isArray(list)) {
    refused.push({
      index: -1,
      from: null,
      to: null,
      kind: null,
      reason: 'not-a-table'
    });
    return {
      tag: owner,
      rows,
      refused
    };
  }

  const refuse = (index, row, reason) => refused.push({
    index,
    from: row?.from ?? null,
    to: row?.to ?? null,
    kind: row?.kind ?? null,
    reason
  });

  const seen = new Map();
  list.forEach((row, index) => {
    if (row?.kind === TAG_ALIAS_KIND) return;
    const reason = checkRow(row);
    if (reason) return refuse(index, row, reason);
    const one = normal(row, owner); // An attribute, a property or a method has one new name; an event's old
    // name may be sent beside several new ones (split, folded names).

    const identity = one.kind === 'event' ? `event|${one.from}|${one.to}|${JSON.stringify(one.when ?? null)}` : one.kind === 'value' ? `value|${one.setting}|${one.from}` : `${one.kind === 'action' ? 'action' : 'name'}|${one.from}`;
    const before = seen.get(identity);
    if (before) return refuse(index, row, before.to === one.to ? 'duplicate' : 'conflict');
    seen.set(identity, one);
    rows.push({
      index,
      row: one
    });
  }); // Two old names folded into one new name by their detail: without `when`
  // each would be sent on every new event, the wrong one among them.

  const folded = new Map();

  for (const entry of rows) {
    const {
      row
    } = entry;
    if (row.kind !== 'event' || row.mode === 'same-detail' || row.when) continue;
    folded.set(row.to, [...(folded.get(row.to) ?? []), entry]);
  }

  const ambiguous = new Set();

  for (const group of folded.values()) if (group.length > 1) for (const entry of group) ambiguous.add(entry);

  const kept = [];

  for (const entry of rows) {
    if (ambiguous.has(entry)) refuse(entry.index, entry.row, 'needs-when');else kept.push(entry.row);
  }

  refused.sort((a, b) => a.index - b.index);
  return {
    tag: owner,
    rows: kept,
    refused
  };
} // The `tag` rows of a table: -> {tag, rows: [{from, to, since, remove_after}],
// refused: [{index, from, to, reason}]}. A row renames the table's own tag:
// its `to` is that tag when the table names one.

function readTagAliases(table, {
  tag = ''
} = {}) {
  const list = Array.isArray(table) ? table : table?.aliases;
  const owner = !Array.isArray(table) && typeof table?.component === 'string' && table.component || !Array.isArray(table) && typeof table?.tag === 'string' && table.tag || tag || '';
  const rows = [];
  const refused = [];
  if (!Array.isArray(list)) return {
    tag: owner,
    rows,
    refused
  };
  const seen = new Set();
  list.forEach((row, index) => {
    if (row?.kind !== TAG_ALIAS_KIND) return;

    const refuse = reason => refused.push({
      index,
      from: row.from ?? null,
      to: row.to ?? null,
      reason
    });

    if (typeof row.from !== 'string' || !ELEMENT.test(row.from)) return refuse('bad-old-tag');
    if (typeof row.to !== 'string' || !ELEMENT.test(row.to)) return refuse('bad-new-tag');
    if (row.from === row.to) return refuse('same-name');
    if (owner && row.to !== owner) return refuse('not-this-tag');
    const start = dateOf(row.since);
    const end = dateOf(row.remove_after);
    if (Number.isNaN(start)) return refuse('bad-since');
    if (Number.isNaN(end)) return refuse('bad-remove-after');
    if (end < start) return refuse('remove-after-before-since');
    if (seen.has(row.from)) return refuse('duplicate');
    seen.add(row.from);
    rows.push(Object.freeze({
      from: row.from,
      to: row.to,
      since: row.since,
      remove_after: row.remove_after
    }));
  });
  return {
    tag: owner,
    rows,
    refused
  };
}

/***/ },

/***/ "1373e294ec38"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   BREAKPOINTS: () => (/* binding */ BREAKPOINTS),
/* harmony export */   breakpointMedia: () => (/* binding */ breakpointMedia),
/* harmony export */   breakpointQuery: () => (/* binding */ breakpointQuery),
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__),
/* harmony export */   matchesBreakpoint: () => (/* binding */ matchesBreakpoint)
/* harmony export */ });
// The Framework's breakpoints for scripts (reuse audit 2026-11-02, finding 6).
// The sheets switch at the steps of core/scss/vars/_sf_var__breakpoint.scss;
// a component that also decides in script (sf-contents, sf-site-header,
// sf-search) had copied the steps by hand, word for word, and nine such
// constants (48rem, 60rem, 1023px, 1024) had drifted apart elsewhere, so one
// admin screen switched at two points. The same values here, and
// tests/breakpoint-ladder.contract.test.mjs holds the two files equal.

/** The ladder: each name is the width it starts at, in rem as the sheets write it. */
const BREAKPOINTS = Object.freeze({
  xs: '0rem',
  sm: '32rem',
  // g6, 512px
  md: '44rem',
  // h1, 704px
  lg: '60rem',
  // h5, 960px
  xl: '72rem',
  // h8, 1152px
  xxl: '80rem' // i0, 1280px

}); // The step under a threshold, as the sheets' media-breakpoint-down writes it:
// one pixel less, in rem (_mix__breakpoint.scss breakpoint-max).

const PIXEL_REM = 1 / 16;
/**
 * The media query of a breakpoint: from its width up, or with `below: true`
 * the widths under it -- the two sides the sheets switch on. An unknown name
 * is null, so a typo is not a query that always matches.
 *
 *   breakpointQuery('md')                  (min-width: 44rem)
 *   breakpointQuery('md', {below: true})   (max-width: 43.9375rem)
 */

function breakpointQuery(name, {
  below = false
} = {}) {
  if (!Object.hasOwn(BREAKPOINTS, name)) return null;
  const rem = Number.parseFloat(BREAKPOINTS[name]);
  if (below) return rem > 0 ? `(max-width: ${rem - PIXEL_REM}rem)` : 'not all';
  return `(min-width: ${rem}rem)`;
}
/** The page's MediaQueryList for a breakpoint, to read and to follow; null without matchMedia or for an unknown name. */

function breakpointMedia(name, {
  below = false,
  view = globalThis
} = {}) {
  const query = breakpointQuery(name, {
    below
  });
  return query && typeof view?.matchMedia === 'function' ? view.matchMedia(query) : null;
}
/** Whether the page is at least as wide as the breakpoint now (or under it, with `below`). */

function matchesBreakpoint(name, options = {}) {
  return breakpointMedia(name, options)?.matches === true;
}
const Breakpoints = Object.freeze({
  ladder: BREAKPOINTS,
  query: breakpointQuery,
  media: breakpointMedia,
  matches: matchesBreakpoint
}); // Core publishes the helper; component bundles that carry their own copy reuse
// an already published one instead of replacing it.

if (typeof globalThis !== 'undefined') {
  globalThis.SF = globalThis.SF || {};
  if (!globalThis.SF.breakpoints) globalThis.SF.breakpoints = Breakpoints;
}

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Breakpoints);

/***/ },

/***/ "06e8cd089f28"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   clearDeprecations: () => (/* binding */ clearDeprecations),
/* harmony export */   listDeprecations: () => (/* binding */ listDeprecations),
/* harmony export */   noteDeprecated: () => (/* binding */ noteDeprecated)
/* harmony export */ });
// What a page still uses that the Framework keeps only for compatibility. Every
// legacy attribute, value or name a component resolves is noted here once, so a
// person, a probe or an AI upgrading a product can read the list off a running
// page (SF.deprecations.list()) instead of searching the source for it. The
// records behind the names are in contracts/changes/journal.json.
//
// Nothing is printed by default: a page opts in to console warnings with
// <html data-sf-deprecations="warn"> or SF.deprecations.warn = true. A dated
// alias (core/js/aliases.js, standard simai.smart-component §16.20) also
// records `tag`, `since` and `remove_after`; once its date has passed the
// record turns `expired` and that is printed once whatever the page opted
// into, because the name can leave with the next sweep.
//
// Every bundle carries its own copy of this module, so a Map of its own made one
// list per bundle, and SF.deprecations.list() answered with whichever bundle set
// it last -- [] on a page printing seven warnings from others. The notes live on
// one shared global instead, whichever copy writes or reads them.
function sharedNotes() {
  const root = globalThis.SF = globalThis.SF || {};

  if (!(root.__deprecationNotes instanceof Map)) {
    Object.defineProperty(root, '__deprecationNotes', {
      value: new Map(),
      configurable: true
    });
  }

  return root.__deprecationNotes;
}

function warnEnabled() {
  const root = globalThis.document?.documentElement;
  return root?.dataset?.sfDeprecations === 'warn' || globalThis.SF?.deprecations?.warn === true;
}

function noteDeprecated({
  component = '',
  kind = 'attribute',
  attribute = '',
  from,
  to = null,
  tag,
  since,
  remove_after: removeAfter,
  expired,
  package: pkg
} = {}) {
  if (!from) return;
  const key = [component, kind, attribute, from].join('|');
  const notes = sharedNotes();
  let note = notes.get(key);
  const firstExpiry = expired === true && note?.expired !== true;

  if (note) {
    note.count += 1;
  } else {
    note = {
      component,
      kind,
      attribute,
      from,
      to,
      count: 1
    };
    notes.set(key, note);
  } // The dated fields are kept only when a caller knows them, so the records of
  // the Framework's undated aliases keep their shape.


  if (tag !== undefined) note.tag = tag;
  if (since !== undefined) note.since = since;
  if (removeAfter !== undefined) note.remove_after = removeAfter; // The component package that ships the new name, for a package's element.

  if (pkg) note.package = pkg;
  if (expired === true) note.expired = true;

  if (firstExpiry) {
    globalThis.console?.warn?.(`[SIMAI Framework] ${describe(note)} was due to leave after ${note.remove_after || 'its date'}${to ? `; write ${to}` : ''}. See contracts/changes/journal.json.`);
  } else if (note.count === 1 && warnEnabled()) {
    globalThis.console?.warn?.(`[SIMAI Framework] ${describe(note)} is a legacy name${note.remove_after ? ` until ${note.remove_after}` : ''}${to ? `; write ${to}` : ''}. See contracts/changes/journal.json.`);
  }
}

function describe({
  component,
  kind,
  attribute,
  from
}) {
  const where = component ? `${component}: ` : '';
  const what = kind === 'value' ? `${attribute}="${from}"` : `${kind} ${from}`;
  return `${where}${what}`;
}

function listDeprecations() {
  return [...sharedNotes().values()].map(note => ({ ...note
  }));
}
function clearDeprecations() {
  sharedNotes().clear();
}

if (typeof globalThis !== 'undefined') {
  globalThis.SF = globalThis.SF || {};
  const api = globalThis.SF.deprecations || {};
  api.list = listDeprecations;
  api.clear = clearDeprecations;
  api.note = noteDeprecated;
  globalThis.SF.deprecations = api;
}

/***/ },

/***/ "8489d1f5bab4"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   followLanguage: () => (/* binding */ followLanguage),
/* harmony export */   isRussianPage: () => (/* binding */ isRussianPage),
/* harmony export */   language: () => (/* binding */ language),
/* harmony export */   localeText: () => (/* binding */ localeText),
/* harmony export */   pageLanguage: () => (/* binding */ pageLanguage),
/* harmony export */   pageLocale: () => (/* binding */ pageLocale),
/* harmony export */   pageText: () => (/* binding */ pageText),
/* harmony export */   pageWord: () => (/* binding */ pageWord),
/* harmony export */   refreshLanguage: () => (/* binding */ refreshLanguage),
/* harmony export */   registeredWord: () => (/* binding */ registeredWord)
/* harmony export */ });
/* harmony import */ var _tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("4a85acfb05c1");
/* harmony import */ var _lang_built_in_mjs__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("feccc97e5d7d");
// What language a component speaks, and how a product adds one.
//
// The Framework speaks English by default and whatever the page says otherwise:
// the language is the nearest [lang] above the node, else the document's, else
// English. One rule for every component, so a page never mixes two because two
// components looked in different places.
//
// Until 2026-10-10 that was the whole of it, and every component carried a
// dictionary of exactly two languages written into its source. Adding a third
// meant editing sixteen files, and a product that needed one could not add it
// at all. There will be many more than two (owner, 2026-10-11), so the
// dictionaries a component ships are now a FLOOR rather than the whole set:
// anything can be registered beside them, for any language, including one the
// Framework has never heard of.
//
// Where a word comes from, in order:
//
//   1. the component's own attribute — a consumer who names a word has named
//      it, and no language changes it;
//   2. a word registered for the resolved language;
//   3. the word the component ships for that language;
//   4. the same two again for the language without its region (`pt-BR` → `pt`);
//   5. the same two again for English;
//   6. the same two again for Russian, the language the content is written
//      in (SIMAI localization standard 1.0 §8: requested, without region,
//      en, ru), so a word a product registered only in Russian is still said;
//   7. the key itself, which is a visible defect rather than a blank.
//
// Registering is additive and reversible, and it does not require the
// Framework to know the language exists.
// The state is shared between every copy of this module, which there are
// several of: core, each smart component and each composite are separate
// bundles, and each one carries its own copy of this file. With the registry
// in module scope the page had as many registries as bundles -- `SF.language`
// was published from core's copy, the table read its own, and registering a
// language changed nothing on screen. Only a browser shows that, and it did
// (2026-10-11).
 // The languages built into the bundles (owner decision C282): English; every
// other language, Russian too, is a language file (core/js/language-packs.js).



const STORE = (() => {
  const root = typeof globalThis !== 'undefined' ? globalThis : {};
  const key = '__sfPageLanguage';

  if (!root[key]) {
    root[key] = {
      listeners: new Set(),
      registered: new Map(),
      chosen: null
    };
  }

  return root[key];
})();

const LISTENERS = STORE.listeners;
const REGISTERED = STORE.registered; // Language packs (owner decision C177, 2026-11-14; C282, 2026-11-17): every
// language but English, the one built in, is one file per language and
// delivery, fetched only by a page that speaks it (or included before core as
// its script form, core/lang/<code>.js). A pack's words go into the same registry as words registered one
// by one -- so a bundle built before packs existed reads them too -- a
// Framework pack's beneath what is there, any other pack's over it: a product
// overrides a Framework word whichever arrived first. The fetching is core's
// (core/js/language-packs.js); each bundle only asks for a language. A STORE
// made by an older bundle has no packs yet: they are added here.

const PACKS = STORE.packs ??= {
  loaded: new Map(),
  pending: new Map(),
  request: null
}; // The languages built into the bundles: English, and in a rollback build Russian
// too (src/core/lang/built-in.json, C282).
// Which registered words came from a Framework pack and nothing has said over
// since: name -> code -> Set of keys. A Framework pack is the Framework's own
// words in a file, so for a component that names itself by a dated alias of
// its record's tag (sf-message-log, the heir of sf-list-feed, both under
// sf-list-feed's record) they are the successor's words, not its own: the
// words that component ships win over them (ui-control evidence
// 2026-11-18-pro-over-1ed6: «Лента» instead of «Переписка» once the ru pack
// was fetched). A word a product registers, or a product pack, is still over
// everything. Kept beside the words, not instead of them, so a copy of this
// module from before it reads the registry as it did. A STORE made by an older
// bundle has none yet: added here.

const FLOOR = STORE.floor ??= new Map();

const floorOf = (name, code) => {
  if (!FLOOR.has(name)) FLOOR.set(name, new Map());
  const byLanguage = FLOOR.get(name);
  if (!byLanguage.has(code)) byLanguage.set(code, new Set());
  return byLanguage.get(code);
};

const notFloor = (name, code, keys) => {
  const marked = FLOOR.get(name)?.get(code);
  if (!marked) return;

  for (const key of keys) marked.delete(key);
}; // Whether the word registered for `key` stands for the successor of the
// component asking, so that its own shipped word is said instead: the asker
// names a dated alias (its tag is not its record's), and the registered word
// is a Framework pack's that no product has said over.


function successorWord(owner, candidate, key) {
  if (!owner) return false;
  const name = normalise(owner);
  const record = (0,_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__.canonicalTag)(name);
  return record !== name && Boolean(FLOOR.get(record)?.get(candidate)?.has(key));
}

const isBuiltIn = code => code === 'en' || (_lang_built_in_mjs__WEBPACK_IMPORTED_MODULE_1__["default"]?.built_in ?? []).includes(code);
/**
 * Ask core for the pack of a language this page speaks (nothing for a
 * built-in language), and for the part that holds `component`'s words: the Framework's pack
 * comes in parts by family (core/js/language-packs.js). A core from before
 * parts takes the language alone.
 */


function needPack(code, component) {
  const wanted = normalise(code);
  const base = wanted.split('-')[0];
  if (!base || isBuiltIn(base)) return;
  const name = component ? (0,_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__.canonicalTag)(component) : undefined;

  if (typeof PACKS.request !== 'function') {
    // Core has not run yet: a Smart bundle placed before core.js (a Docara
    // page and its example frames load core last) draws before anyone can
    // fetch. The ask is kept and core makes it when it starts
    // (core/js/language-packs.js), so the family's part still comes.
    const early = PACKS.early ??= new Map();
    const named = aliasOf(wanted);

    for (const one of new Set([base, wanted, ...(named ? [named] : [])])) {
      if (!early.has(one)) early.set(one, new Set());
      early.get(one).add(name ?? '');
    }

    return;
  }

  PACKS.request(base, name);
  if (wanted !== base) PACKS.request(wanted, name);
  const named = aliasOf(wanted);
  if (named && named !== wanted && named !== base) PACKS.request(named, name);
} // Words are kept under a component's current tag: a product that registered
// them for a renamed tag (sf-datepicker, now sf-input-date) keeps its words
// while the old tag is a dated alias, whichever name the element was written
// with (core/js/tag-aliases.js).


const wordsOf = component => REGISTERED.get((0,_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__.canonicalTag)(component));

function normalise(value) {
  return String(value ?? '').trim().toLowerCase().replace('_', '-');
} // The pack a page language takes. Two tables, both from the localization
// registry (C278) and both on the shared store, so a bundle carries neither:
// core/lang/index.json `aliases` (the shipped packs: zh-cn, zh-sg and zh take
// zh-hans, pt takes pt-br; PACKS.aliases, set by core) and the registry's
// second names of every language (STORE.aliases, core/js/language-packs.js).
// A word registered for the alias itself still comes first; any other code
// is its own.


function packOf(code) {
  const one = PACKS?.aliases?.[code] ?? STORE?.aliases?.[code];
  return typeof one === 'string' && one ? one : code;
}

function aliasOf(code) {
  const named = packOf(code);
  return named !== code ? named : null;
} // The fallback languages after the page's own, in order (SIMAI localization
// standard 1.0 §2 and §8): English, which more readers understand, then
// Russian, the language SIMAI content is written in. Until 2026-12-04 the
// chain stopped at English.


const FALLBACKS = Object.freeze(['en', 'ru']);
/**
 * The languages to try, most specific first, then the fallbacks: the
 * language, the pack it is an alias of, the language without its region and
 * that one's pack, English, Russian. zh-CN: zh-cn, zh-hans, zh, en, ru;
 * zh-TW: zh-tw, zh, zh-hans, en, ru; pt-PT: pt-pt, pt, pt-br, en, ru; ru-RU:
 * ru-ru, ru, en. Until 2026-11-18 a zh-CN or pt page found no pack and spoke
 * English.
 */

const chain = language => {
  const wanted = normalise(language);
  const base = wanted.split('-')[0];
  const order = [];

  for (const candidate of [wanted, packOf(wanted), base, packOf(base), ...FALLBACKS]) {
    if (candidate && !order.includes(candidate)) order.push(candidate);
  }

  return order;
}; // Whether `candidate` is a fallback for a page in `order[0]`'s language: a
// word found there is said for want of one in the page's own language.


const isFallback = (candidate, order) => {
  if (!FALLBACKS.includes(candidate)) return false;
  const own = order[0] ?? '';
  const base = own.split('-')[0];
  return candidate !== own && candidate !== base && candidate !== packOf(own) && candidate !== packOf(base);
};
/** Which component a node belongs to, for words registered against one. */


const componentOf = node => {
  const tag = node?.tagName;
  return typeof tag === 'string' ? tag.toLowerCase() : null;
}; // A layer drawn in a portal carries a copy of its host's language, stamped by
// carryLayerOrigin (§19.1). When that copy came from the page itself, it has
// to follow the page before the listeners draw: a word read inside a drawer
// during SF.language.use() answered the language the page had just left, and
// the portal was carried again only later, with nothing to draw it again
// (simai/ui-source#55, found by ui-mail). A portal whose host sits in a
// section with a language of its own is not touched: that section means it.


const carryPageLanguage = () => {
  const doc = globalThis.document;
  if (!doc?.querySelectorAll) return;
  const lang = doc.documentElement?.getAttribute('lang') || '';

  for (const portal of doc.querySelectorAll('[data-sf-layer-lang="page"]')) {
    if (lang) portal.setAttribute('lang', lang);else portal.removeAttribute('lang');
  }
};

const announce = () => {
  carryPageLanguage();

  for (const listener of [...LISTENERS]) {
    try {
      listener();
    } catch {// A listener that throws is not allowed to stop the others: a page that
      // half-changed language would be worse than one that did not change.
    }
  }
}; // The nearest element that says its language, looking past shadow roots: a
// pagination drawn inside a data view's shadow root found no [lang] there,
// fell back to <html lang> and spoke English inside a Russian admin whose
// language was set on the shell around it.


function langOwner(node) {
  let current = node;

  while (current) {
    const owner = typeof current.closest === 'function' ? current.closest('[lang]') : null;
    if (owner) return owner;
    const root = typeof current.getRootNode === 'function' ? current.getRootNode() : null;
    current = root && root !== current && root.host ? root.host : null;
  }

  return null;
} // The language of a part of the page wins over the language chosen for the
// whole page (owner, 2026-10-26; standard simai.smart-component 1.3.8 §11.1):
//   1. a word given on the element itself (the component's own attribute);
//   2. the nearest [lang] below <html>;
//   3. the page's choice, SF.language.use(), which also sets <html lang>;
//   4. <html lang>;
//   5. English.
// Until 2026-10-27 the choice won over a section's [lang], so an English
// section inside a Russian page that had called use('ru') spoke Russian.


function languageSource(node) {
  const owner = langOwner(node);
  const root = globalThis.document?.documentElement ?? null;
  if (owner && owner !== root) return owner.getAttribute('lang');
  if (STORE.chosen) return STORE.chosen;
  return owner?.getAttribute('lang') || root?.lang || 'en';
}
/**
 * The page's language for this node: the nearest [lang] below <html>, else
 * the language the page chose, else <html lang>, else English.
 */


function pageLanguage(node) {
  // The language without its region, whichever way it was set: a page that
  // chose 'pt-BR' is a Portuguese page, as a page whose markup says
  // lang="pt-BR" is. The chosen value kept its region and answered 'pt-br',
  // which matched no dictionary keyed by language and made isRussianPage false
  // on a page that chose 'ru-RU'. The region stays in pageLocale.
  return normalise(languageSource(node)).split('-')[0] || 'en';
}
/** The page's language with its region kept, which is what formatting wants. */

function pageLocale(node) {
  return normalise(languageSource(node)) || 'en';
}
/**
 * Follows `lang` in the document (§11.1 «changes are followed»): one observer
 * for the page, whichever bundle starts it, and the elements under a changed
 * [lang] draw again. `element.requestComponentUpdate('language')` is what a
 * Smart element does; anything else passes its own `redraw`. Returns the way
 * to stop following.
 */

function followLanguage(element, redraw = () => element.requestComponentUpdate?.('language')) {
  const root = typeof globalThis !== 'undefined' ? globalThis : {};
  const doc = element?.ownerDocument ?? root.document;
  const Observer = doc?.defaultView?.MutationObserver ?? root.MutationObserver;
  if (!doc?.documentElement || typeof Observer !== 'function') return () => {};

  if (!root.__sfLanguageWatch || root.__sfLanguageWatch.document !== doc) {
    const watch = {
      document: doc,
      elements: new Map(),
      observer: null
    };
    watch.observer = new Observer(records => {
      const changed = [...new Set(records.map(record => record.target))];

      for (const [one, again] of [...watch.elements]) {
        if (changed.some(target => within(target, one))) {
          try {
            again();
          } catch {// One element that fails to draw does not keep the others in the
            // old language.
          }
        }
      }
    });
    watch.observer.observe(doc.documentElement, {
      attributes: true,
      attributeFilter: ['lang'],
      subtree: true
    });
    root.__sfLanguageWatch = watch;
  }

  const watch = root.__sfLanguageWatch;
  watch.elements.set(element, redraw);
  return () => watch.elements.delete(element);
} // Whether `node` is `target` or below it, across shadow roots.

function within(target, node) {
  for (let current = node; current;) {
    if (current === target) return true;
    current = current.parentNode || current.host || null;
  }

  return false;
}
/**
 * Tell the page's components that words changed without a registration: the
 * composition editor words arrive in a chunk of their own (LC-1) and the
 * forms drawn before them draw again.
 */


function refreshLanguage() {
  announce();
}
function isRussianPage(node) {
  return pageLanguage(node) === 'ru';
}
/**
 * Text for `key` in the page's language.
 *
 * `dictionary` is what the component ships; `component` names it for the
 * registry and defaults to the node's own tag, so a component calling with
 * `this` identifies itself without saying so twice.
 */

function pageText(dictionary, key, node, component) {
  return localeText(dictionary, key, pageLocale(node), component ?? componentOf(node));
}
/**
 * Text for `key` in a named language, with no node to read it from: a server
 * fallback or a form drawn before it is placed. The same order as pageText --
 * words registered for `component`, then the shipped ones, for the language,
 * the language without its region and English -- and the key last.
 */

function localeText(dictionary, key, locale, component) {
  const order = chain(locale || 'en');
  needPack(order[0], component);

  for (const candidate of order) {
    let added = component ? wordsOf(component)?.get(candidate)?.[key] : undefined;
    if (added !== undefined && dictionary?.[candidate]?.[key] !== undefined && successorWord(component, candidate, key)) added = undefined;

    if (added !== undefined) {
      if (isFallback(candidate, order) && added !== '') warnFallback(order, component, key, candidate);
      return added;
    }

    const shipped = dictionary?.[candidate]?.[key];

    if (shipped !== undefined) {
      if (isFallback(candidate, order) && shipped !== '') warnFallback(order, component, key, candidate);
      return shipped;
    }
  }

  return key;
} // A language the Framework does not ship (owner decision C177 (4)) may come
// partly translated: a word it lacks is said in the fallback language,
// English, and that is shown, not silent (localization study LC-6). One
// warning per page and language (de-AT and de are one), naming the first word
// missed; every word missed is kept by language for SF.language.missing(),
// and the language files' coverage is scripts/language-coverage.mjs. Kept on
// the shared global, because every bundle carries this module.

function warnFallback(order, owner, key, said = 'en') {
  const wanted = packOf(String(order[0] || '').split('-')[0]); // While its pack is on its way the English is a moment, not a gap (the
  // registry name's pack too: zh-hans for a zh-CN page). Before core runs
  // nothing can be on its way yet: the word is asked again when the pack core
  // fetches arrives, and only a word still missing then is one (ui-view
  // example frames reported sf-pagination "of-pages", which the ru pack holds,
  // on loads where the bundle ran before core).

  if (!wanted || wanted === said || typeof PACKS.request !== 'function' || order.some(code => code !== 'en' && PACKS.pending.has(code))) return;
  const root = globalThis;
  if (!(root.__sfMissingWords instanceof Map)) root.__sfMissingWords = new Map();
  const seen = root.__sfMissingWords;

  if (!seen.has(wanted)) {
    seen.set(wanted, new Set());
    root.console?.warn?.(`[SIMAI Framework] "${wanted}": words missing, said in ${said === 'ru' ? 'Russian' : 'English'} (first: ${owner || 'component'} "${key}"); SF.language.missing('${wanted}') lists them`);
  }

  seen.get(wanted).add(`${owner || 'component'}|${key}`);
} // Missing words are said once per component, word and language: a page that
// draws a hundred rows must not print a hundred warnings. The marks are kept on
// the shared global, because every bundle carries this module.


function warnWord(owner, key, locale, said) {
  const root = typeof globalThis !== 'undefined' ? globalThis : {};
  if (!(root.__sfWordWarnings instanceof Set)) root.__sfWordWarnings = new Set();
  const mark = `${owner}|${key}|${locale}|${said}`;
  if (root.__sfWordWarnings.has(mark)) return;

  root.__sfWordWarnings.add(mark);

  globalThis.console?.warn?.(`[SIMAI Framework] ${owner || 'component'}: no word "${key}" for ${locale}${said === 'key' ? '; the key is shown' : `; said in ${said}`}`);
}

function fill(text, locale, count, vars) {
  return String(text).replace(/\{([a-z][\w-]*)\}/giu, (whole, name) => {
    if (name === 'n' && count !== undefined) {
      try {
        return new Intl.NumberFormat(locale).format(count);
      } catch {
        return String(count);
      }
    }

    return vars && Object.prototype.hasOwnProperty.call(vars, name) ? String(vars[name]) : whole;
  });
}
/**
 * A component's own word (standard simai.smart-component 1.3.8 §11, §11.1).
 *
 * `dictionary` is `{<locale>: {<key>: word}}` from the component's language
 * files. A word given on the element itself is the caller's to prefer; this
 * resolves the rest: words registered for the element's language, then the
 * shipped ones, the language without its region, English, the component's
 * source language and, last, the key. The last two warn once. A word that
 * takes a number is an object of plural forms chosen by Intl.PluralRules of
 * the language the word was found in; `{n}` is the number in that language's
 * format and `{name}` takes `vars.name`.
 *
 * `former` names the key the same word had before a rename (one key or a
 * list): a product that registered its words under the old key keeps them
 * until the alias's day. For each language the word registered under the new
 * key wins, then one registered under an old key, then the shipped one; a
 * word taken by an old key is reported to `onFormer(oldKey)`, which notes the
 * deprecation.
 */


function pageWord(dictionary, key, node, {
  component,
  source = '',
  count,
  vars,
  former,
  onFormer
} = {}) {
  const owner = component ?? componentOf(node);
  const locale = pageLocale(node);
  const order = chain(locale);
  const sourceLanguage = normalise(source);
  if (sourceLanguage && !order.includes(sourceLanguage)) order.push(sourceLanguage);
  const formerKeys = former === undefined || former === null ? [] : [].concat(former);
  needPack(locale, owner);

  for (const candidate of order) {
    const registered = owner ? wordsOf(owner)?.get(candidate) : undefined;
    let added = registered?.[key];
    if (added !== undefined && dictionary?.[candidate]?.[key] !== undefined && successorWord(owner, candidate, key)) added = undefined;

    if (added === undefined && registered) {
      const old = formerKeys.find(name => registered[name] !== undefined && registered[name] !== null);

      if (old !== undefined) {
        added = registered[old];
        onFormer?.(old);
      }
    }

    const word = added !== undefined ? added : dictionary?.[candidate]?.[key];
    if (word === undefined || word === null) continue; // A word said in the source language or in Russian, the last fallback,
    // is named once per word, also before core runs.

    if (candidate === sourceLanguage && !chain(locale).includes(candidate) || candidate === 'ru' && isFallback(candidate, order)) warnWord(owner, key, locale, candidate);
    if (isFallback(candidate, order) && word !== '') warnFallback(chain(locale), owner, key, candidate);

    if (typeof word === 'object') {
      let form = 'other';

      if (count !== undefined) {
        try {
          form = new Intl.PluralRules(candidate).select(Number(count));
        } catch {
          form = 'other';
        }
      }

      const picked = word[form] ?? word.other;
      if (picked === undefined) continue;
      return fill(picked, candidate, count, vars);
    }

    return fill(word, candidate, count, vars);
  }

  warnWord(owner, key, locale, 'key');
  return key;
}
/**
 * The word a product registered (SF.language.register, or a product pack)
 * under `key` for the node's language, its base language, English or Russian; the
 * words a component ships are not read. Undefined when none is registered.
 * A removed word key kept as a dated alias reads this: the old phrase is
 * said only while a product still writes the old key.
 */

function registeredWord(component, key, node) {
  const byLanguage = wordsOf(component ?? componentOf(node));
  if (!byLanguage) return undefined;

  for (const candidate of chain(pageLocale(node))) {
    const word = byLanguage.get(candidate)?.[key];
    if (word !== undefined && word !== null) return word;
  }

  return undefined;
}
const language = {
  /** What the page resolves to for this node, region and all. */
  current(node = globalThis.document?.documentElement ?? null) {
    return pageLocale(node);
  },

  /**
   * Choose a language for the whole page, whatever its markup says. `null`
   * returns to following the document, which is the default and what a
   * server-rendered page wants.
   */
  use(value) {
    const next = value === null || value === undefined ? null : normalise(value);
    if (next === STORE.chosen) return STORE.chosen;
    STORE.chosen = next;
    if (next) needPack(next); // The choice is the page's language: <html lang> says it too (§11.1), so
    // the browser, a screen reader and CSS :lang() agree with the words.
    // use(null) gives the markup's own language back.

    const root = globalThis.document?.documentElement;

    if (root) {
      const holder = globalThis;

      if (next) {
        if (holder.__sfMarkupLanguage === undefined) holder.__sfMarkupLanguage = root.getAttribute('lang');
        if (root.getAttribute('lang') !== next) root.setAttribute('lang', next);
      } else if (holder.__sfMarkupLanguage !== undefined) {
        if (holder.__sfMarkupLanguage === null) root.removeAttribute('lang');else root.setAttribute('lang', holder.__sfMarkupLanguage);
        holder.__sfMarkupLanguage = undefined;
      }
    }

    announce();
    return STORE.chosen;
  },

  /**
   * Add or replace one component's words for one language.
   *
   * The words are merged, so a product can correct a single label without
   * restating the rest, and `null` removes what it added.
   */
  register(component, value, words) {
    const name = (0,_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__.canonicalTag)(component ?? '');
    const code = normalise(value);
    if (!name || !code) throw new TypeError('a component and a language are required');
    if (!REGISTERED.has(name)) REGISTERED.set(name, new Map());
    const byLanguage = REGISTERED.get(name);

    if (words === null) {
      byLanguage.delete(code);
      FLOOR.get(name)?.delete(code);
    } else {
      byLanguage.set(code, { ...(byLanguage.get(code) ?? {}),
        ...words
      });
      notFloor(name, code, Object.keys(words ?? {}));
    }

    announce();
    return this;
  },

  /**
   * A language pack (schema simai.language-pack, schema_version 1; schema
   * core/contracts/language-pack.v1.schema.json): every word of one language
   * for one delivery, by component. A Framework pack's words go beneath the
   * words already registered, any other pack's over them, as register() does.
   * The page draws again once. Answers what was taken, or null for something
   * that is not a pack.
   */
  registerPack(pack, url = null) {
    const code = normalise(pack?.lang);

    if (pack?.schema !== 'simai.language-pack' || pack.schema_version !== 1 || !code || !pack.words || typeof pack.words !== 'object') {
      globalThis.console?.warn?.(`[SIMAI Framework] not a language pack (simai.language-pack, schema_version 1)${url ? `: ${url}` : ''}`);
      return null;
    }

    const under = (pack.delivery ?? 'framework') === 'framework';
    let words = 0;

    for (const [component, byKey] of Object.entries(pack.words)) {
      if (!byKey || typeof byKey !== 'object') continue;
      const name = (0,_tag_aliases_js__WEBPACK_IMPORTED_MODULE_0__.canonicalTag)(component);
      if (!REGISTERED.has(name)) REGISTERED.set(name, new Map());
      const byLanguage = REGISTERED.get(name);
      const now = byLanguage.get(code) ?? {};
      byLanguage.set(code, under ? { ...byKey,
        ...now
      } : { ...now,
        ...byKey
      });

      if (under) {
        const marked = floorOf(name, code);

        for (const key of Object.keys(byKey)) if (!Object.prototype.hasOwnProperty.call(now, key) || marked.has(key)) marked.add(key);
      } else {
        notFloor(name, code, Object.keys(byKey));
      }

      words += Object.keys(byKey).length;
    }

    const info = {
      lang: code,
      delivery: pack.delivery ?? 'framework',
      status: pack.status ?? null,
      coverage: pack.coverage ?? null,
      words,
      url
    };
    PACKS.loaded.set(code, [...(PACKS.loaded.get(code) ?? []), info]); // Core registers the parts that arrived together and draws once
    // (PACKS.quiet while it does).

    if (!PACKS.quiet) announce();
    return info;
  },

  /**
   * Name a pack file to fetch when the page needs its language: one line for
   * a product or a page (also SF_BOOT_CONFIG.languages = {code: url}). Core
   * fetches it once, with the Framework's own pack of that language.
   */
  addPack(value, url) {
    return PACKS.add ? PACKS.add(normalise(value), url) : false;
  },

  /** Fetch the packs of a language now; resolves when they are registered. */
  load(value) {
    return PACKS.load ? PACKS.load(normalise(value)) : Promise.resolve([]);
  },

  /** The packs on the page: {code: [{lang, delivery, status, coverage, words, url}]}. */
  packs() {
    return Object.fromEntries([...PACKS.loaded].map(([code, list]) => [code, list.map(info => ({ ...info
    }))]));
  },

  /** One language across many components: `{ 'sf-input-date': {...}, ... }`. */
  registerAll(value, byComponent = {}) {
    for (const [component, words] of Object.entries(byComponent)) {
      this.register(component, value, words);
    }

    return this;
  },

  /** The languages something has registered words for. */
  known(component) {
    return [...(wordsOf(component ?? '')?.keys() ?? [])];
  },

  /**
   * The words the page has said in English so far for want of one in
   * `value` (C177 (4): a language may ship partly; what it lacks is visible).
   * `['sf-pagination|pages-label', ...]`; every language's when none is named.
   */
  missing(value) {
    const seen = globalThis.__sfMissingWords instanceof Map ? globalThis.__sfMissingWords : new Map();
    if (value === undefined) return Object.fromEntries([...seen].map(([code, words]) => [code, [...words]]));
    return [...(seen.get(packOf(normalise(value).split('-')[0])) ?? [])];
  },

  /** Every component something has been registered for. */
  components() {
    return [...REGISTERED.keys()];
  },

  /**
   * Called whenever the chosen language or the registered words change, so a
   * component can draw itself again. Returns the way to stop listening.
   */
  onChange(listener) {
    if (typeof listener !== 'function') return () => {};
    LISTENERS.add(listener);
    return () => LISTENERS.delete(listener);
  },

  /** Everything registered is forgotten. For tests, and for a product reset. */
  forget() {
    REGISTERED.clear();
    FLOOR.clear();
    PACKS.loaded.clear(); // The asks kept before core ran go too: they were for the words forgotten.

    PACKS.early?.clear?.();
    STORE.chosen = null;
    announce();
    return this;
  }

}; // Reachable by a consumer, which it was not: `sf-admin-menu` had written its
// own reading of the rule because the shared one was an internal module, and
// the two then disagreed about a region that names its own language. A product
// composing its own elements gets the same rule here.

if (typeof window !== 'undefined') {
  window.SF = window.SF || {}; // Every bundle publishes its copy; they share one store, so any copy
  // answers alike -- except that a bundle built before language packs
  // (an older package on the page) has no registerPack, addPack, load or
  // packs. Once a copy with them is published, an older one does not
  // replace it (C177).

  const holder = window.SF;

  if (!Object.getOwnPropertyDescriptor(holder, 'language')?.set) {
    let published = holder.language;
    Object.defineProperty(holder, 'language', {
      configurable: true,
      enumerable: true,
      get: () => published,
      set: value => {
        if (typeof value?.registerPack === 'function' || typeof published?.registerPack !== 'function') published = value;
      }
    });
  }

  holder.language = language;
  window.SF.pageLanguage = pageLanguage;
  window.SF.pageText = pageText;
}

/***/ },

/***/ "f28a9d913ce0"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
// Generated from the `tag` rows of src/smart/*/aliases.json and the element_aliases of
// src/core/contracts/packages/*.package.json by scripts/tag-alias-table.mjs; do not edit.
// The dated tag aliases of the Framework and of its component packages, read by core/js/tag-aliases.js.
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Object.freeze([Object.freeze({
  from: 'sf-avatars',
  to: 'sf-avatar-group',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-button-group',
  to: 'sf-segmented',
  since: '2026-11-08',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-change-confirm',
  to: 'sf-confirm-change',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-close',
  to: 'sf-button-close',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-code-input',
  to: 'sf-input-code',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-color',
  to: 'sf-input-color',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-composition-overlay',
  to: 'sf-editor-overlay',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-content-editor',
  to: 'sf-editor-content',
  since: '2026-11-03',
  remove_after: '2027-01-01',
  package: 'pro'
}), Object.freeze({
  from: 'sf-context-menu',
  to: 'sf-menu-context',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-copy-button',
  to: 'sf-button-copy',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-country-code',
  to: 'sf-input-country',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-data-view',
  to: 'sf-view',
  since: '2026-11-03',
  remove_after: '2027-01-01',
  package: 'pro'
}), Object.freeze({
  from: 'sf-datepicker',
  to: 'sf-input-date',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-download-file',
  to: 'sf-file-download',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-icon-button',
  to: 'sf-button-icon',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-image-field',
  to: 'sf-input-image',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-inline-editor',
  to: 'sf-editor-inline',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-lookup',
  to: 'sf-input-lookup',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-page-header',
  to: 'sf-header-page',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-property-view',
  to: 'sf-view-properties',
  since: '2026-11-03',
  remove_after: '2027-01-01',
  package: 'pro'
}), Object.freeze({
  from: 'sf-quantity',
  to: 'sf-input-quantity',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-range-slider',
  to: 'sf-slider-range',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-rich-text',
  to: 'sf-input-rich',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-site-header',
  to: 'sf-header-site',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-table',
  to: 'sf-view-table',
  since: '2026-11-03',
  remove_after: '2027-01-01',
  package: 'pro'
}), Object.freeze({
  from: 'sf-textarea',
  to: 'sf-input-textarea',
  since: '2026-11-03',
  remove_after: '2027-01-01'
}), Object.freeze({
  from: 'sf-thread-list',
  to: 'sf-chat-threads',
  since: '2026-11-03',
  remove_after: '2027-01-01',
  package: 'pro'
})]));

/***/ },

/***/ "4a85acfb05c1"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   canonicalTag: () => (/* binding */ canonicalTag),
/* harmony export */   defineTagAliases: () => (/* binding */ defineTagAliases),
/* harmony export */   isTag: () => (/* binding */ isTag),
/* harmony export */   listTagAliases: () => (/* binding */ listTagAliases),
/* harmony export */   noteTagAlias: () => (/* binding */ noteTagAlias),
/* harmony export */   registerTagAliasRows: () => (/* binding */ registerTagAliasRows),
/* harmony export */   registerTagAliases: () => (/* binding */ registerTagAliases),
/* harmony export */   tagNames: () => (/* binding */ tagNames),
/* harmony export */   tagSelector: () => (/* binding */ tagSelector)
/* harmony export */ });
/* harmony import */ var _deprecations_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("06e8cd089f28");
/* harmony import */ var _alias_table_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("f49a716b86bd");
/* harmony import */ var _tag_aliases_generated_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__("f28a9d913ce0");
// Dated tag aliases (rename plan R0, ui-control RENAME-PLAN-2026-11-03; change
// lifecycle: contracts/changes/journal.json, kind "tag"). When a Smart
// component takes a new tag, the old tag keeps working until its
// `remove_after` day:
//
// - Definition. defineTagAliases(Class, tag) defines each old tag as a trivial
//   subclass of the class that defines the new one (the Smart base calls it
//   from define()). The Loader's rule lists the old tag beside the new one, so
//   markup with the old tag alone loads the bundle.
// - Note. The first old-tag element a page connects is noted in
//   SF.deprecations (kind "tag") and named once on the console with the new tag
//   and the date, whatever the page opted into: an element name is the most
//   visible thing a page writes, and the old one is going.
// - Script. Code that finds a renamed element by name asks for both names
//   through one helper instead of a literal:
//
//     import {tagSelector, isTag} from '../../core/js/smart-base';
//     host.querySelector(`.sf-tag > ${tagSelector('sf-button-close')}`);
//     if (isTag(node, 'sf-button-close')) ...
//
// - Sheets. A selector that names the new tag names the old one beside it in
//   source, `:is(sf-button-close, sf-close)`, for as long as the alias lives
//   (scripts/rename-smart-tag.mjs writes it, --sweep takes it out; the
//   contract test tests/tag-aliases.contract.test.mjs holds both).
//
// The aliases are a static table (tag-aliases.generated.js, written by
// scripts/tag-alias-table.mjs from every component's aliases.json and from the
// element_aliases of the component package references,
// contracts/packages/*.package.json), so a lookup finds an old tag before the
// renamed component's bundle has run, a package's (sf-table, rename plan R2)
// as well as the Framework's. A package's component adds its rows again when it
// is defined, which matters only for a package the pair does not reference. Every copy of this
// module shares one state on the page (a global symbol); the Smart bundles
// reach it through the shared runtime (smart-base re-exports it).



const STATE = Symbol.for('simai.sf.tag-aliases');

function state() {
  if (!globalThis[STATE]) {
    const shared = {
      byOld: new Map(),
      byNew: new Map(),
      noted: new Set()
    };
    Object.defineProperty(globalThis, STATE, {
      value: shared,
      configurable: true
    });

    for (const row of _tag_aliases_generated_js__WEBPACK_IMPORTED_MODULE_2__["default"]) addRow(shared, row);
  }

  return globalThis[STATE];
}

function addRow(shared, row) {
  if (shared.byOld.has(row.from)) return;
  shared.byOld.set(row.from, row);
  shared.byNew.set(row.to, [...(shared.byNew.get(row.to) ?? []), row.from]);
} // Rows from a component's aliases.json (its `tag` rows); the Framework's are
// already known, a package's are added here.


function registerTagAliases(table, tag) {
  const {
    rows
  } = (0,_alias_table_js__WEBPACK_IMPORTED_MODULE_1__.readTagAliases)(table, {
    tag
  });
  const shared = state();

  for (const row of rows) addRow(shared, row);

  return rows;
} // Rows a component set gives at runtime (SF.RuleLoader.registerPackage(name,
// {aliases})): {from, to, since, remove_after}, the set's own former tags, so
// SIMAI Framework needs no table row for a set it does not know. Answers the
// rows taken; a row whose old tag is already known keeps the first.

function registerTagAliasRows(rows) {
  const shared = state();
  const taken = [];

  for (const row of Array.isArray(rows) ? rows : []) {
    if (!row || typeof row.from !== 'string' || typeof row.to !== 'string') continue;
    if (shared.byOld.has(row.from)) continue;
    const clean = Object.freeze({
      from: row.from,
      to: row.to,
      since: String(row.since ?? ''),
      remove_after: String(row.remove_after ?? ''),
      ...(typeof row.package === 'string' && row.package ? {
        package: row.package
      } : {})
    });
    addRow(shared, clean);
    taken.push(clean);
  }

  return taken;
} // The open old names of a tag, its own first: ['sf-button-close', 'sf-close'].

function tagNames(tag) {
  const name = String(tag || '').toLowerCase();
  return [name, ...(state().byNew.get(name) ?? [])];
} // A selector for the tag that matches its old names too:
// ':is(sf-button-close, sf-close)', or the tag itself when it has none.

function tagSelector(tag) {
  const names = tagNames(tag);
  return names.length > 1 ? `:is(${names.join(', ')})` : names[0];
} // Whether an element is the tag, under its own or an old name.

function isTag(element, tag) {
  const name = element?.localName;
  return Boolean(name) && tagNames(tag).includes(name);
} // The current name of a tag: 'sf-button-close' for 'sf-close'. An old tag the
// page still has as an element of its own stays itself: a component package
// built before its rename (rules naming sf-table alone) beside a pair whose
// table already knows the new name, where the new tag would never upgrade.

function canonicalTag(tag) {
  const name = String(tag || '').toLowerCase();
  const row = state().byOld.get(name);
  if (!row) return name;
  const own = globalThis.customElements?.get?.(name);
  if (own && !own.sfTagAliasOf) return name;
  let rules = null;

  try {
    rules = globalThis.SF?.Loader?.getCustomElementRules?.() ?? null;
  } catch {
    rules = null;
  }

  if (rules && rules[name] && !rules[row.to]) return name;
  return row.to;
} // Every open row: [{from, to, since, remove_after}].

function listTagAliases() {
  return [...state().byOld.values()].map(row => ({ ...row
  }));
} // The page met an element under an old name: once per old tag.

function noteTagAlias(row) {
  const shared = state();
  const expired = (0,_alias_table_js__WEBPACK_IMPORTED_MODULE_1__.aliasExpired)(row);
  (0,_deprecations_js__WEBPACK_IMPORTED_MODULE_0__.noteDeprecated)({
    component: row.to,
    kind: 'tag',
    from: row.from,
    to: row.to,
    tag: row.to,
    since: row.since,
    remove_after: row.remove_after,
    expired,
    package: row.package
  });
  if (shared.noted.has(row.from)) return;
  shared.noted.add(row.from); // deprecations.js prints an expired name itself, and every name when the
  // page opted in; the note here is for the rest.

  const optedIn = globalThis.document?.documentElement?.dataset?.sfDeprecations === 'warn' || globalThis.SF?.deprecations?.warn === true;
  if (expired || optedIn) return; // A package's element says which package ships it now (C174 NM-3).

  const where = row.package ? ` from the component package ${row.package}` : '';
  globalThis.console?.warn?.(`[SIMAI Framework] <${row.from}> is now <${row.to}>; the old tag works until ${row.remove_after}. Write <${row.to}>${where}. See contracts/changes/journal.json.`);
} // Defines each old tag of `tag` as a subclass of `Base` (the class that
// defines `tag`), through `define(name, Class)`: the Smart base passes its
// definition queue, so both names are defined in the same batch. Returns the
// rows defined.

function defineTagAliases(Base, tag, {
  table = Base?.aliases,
  define
} = {}) {
  if (table) registerTagAliases(table, tag);
  const rows = (state().byNew.get(tag) ?? []).map(from => state().byOld.get(from));
  const registry = globalThis.customElements;
  const defined = [];

  for (const row of rows) {
    if (!registry || registry.get(row.from)) continue;

    class TagAlias extends Base {
      connectedCallback() {
        noteTagAlias(row);
        super.connectedCallback?.();
      }

    }

    Object.defineProperty(TagAlias, 'sfTagAliasOf', {
      value: row.to
    });
    (define ?? ((name, Class) => registry.define(name, Class)))(row.from, TagAlias);
    defined.push(row);
  }

  return defined;
}

if (typeof globalThis !== 'undefined') {
  globalThis.SF = globalThis.SF || {}; // For scripts that are not Smart bundles (class components, a page):
  // SF.tags.selector('sf-button-close').

  if (!globalThis.SF.tags) {
    globalThis.SF.tags = Object.freeze({
      names: tagNames,
      selector: tagSelector,
      is: isTag,
      canonical: canonicalTag,
      list: listTagAliases
    });
  }
}

/***/ },

/***/ "dd165f7a3739"
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "209b36906371"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__),
/* harmony export */   files: () => (/* binding */ files)
/* harmony export */ });
/* harmony import */ var _en_json__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("39172fd0fcd2");
// Written by scripts/build-language-packs.mjs from src/core/lang/built-in.json
// (owner decision C282); do not edit. The words this bundle carries: the
// built-in languages' (en); every other language comes from
// a language file (core/lang/<code>.js or its parts).


const files = { en: { runtime: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime } };

/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({ en: _en_json__WEBPACK_IMPORTED_MODULE_0__.runtime });


/***/ },

/***/ "feccc97e5d7d"
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _built_in_json__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("6a56aa4367e4");
// The languages built into the component bundles (owner decision C282),
// for page-language.js: built-in.json, the build switch
// scripts/build-language-packs.mjs reads too. A module, as lang/index.mjs, so
// the bundle and Node read the JSON alike.


/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (_built_in_json__WEBPACK_IMPORTED_MODULE_0__);


/***/ },

/***/ "39172fd0fcd2"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"runtime":{"label":"Slides","carousel":"carousel","slide":"slide","position":"{n} of {count}","pause":"Stop slides","play":"Start slides","thumb":"Go to slide {n}"}}');

/***/ },

/***/ "6a56aa4367e4"
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"schema":"simai.language-built-in","schema_version":1,"$comment":"The languages built into the component bundles (owner decision C282, 2026-11-17): English only. Russian and every other language ship as language files (core/lang/<code>.js before core.js, or the parts core/lang/<code>/<family>.json core fetches). complete: the languages that must say every word (scripts/language-coverage.mjs exits 1 on a gap). Rollback: built_in [\\"en\\", \\"ru\\"], then node scripts/build-language-packs.mjs and a rebuild put Russian back into the bundles (the language files still ship, so a page that includes ru.js stays right).","built_in":["en"],"complete":["en","ru"]}');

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
/* harmony import */ var _scss_index_scss__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__("dd165f7a3739");
/* harmony import */ var _js_index_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__("86406e5b1eb4");
/**
* SIMAI Framework
* Copyright 2008-2026 SIMAI Ltd
* http://simai.studio
* Read the license: http://framework.simai.studio/license/
* Documentation: http://framework.simai.studio/
* Support: http://simai.studio/support/
*
* CAROUSEL
*
* Entry point for importing components from this directory.
* Simplifies the import process in other parts of the project.
* Instead of importing individual files, all component can be imported through this file.
*/


})();

/******/ })()
;