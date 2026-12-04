# Arabic introduction and interface verification

On 2026-12-01, headless Chrome opened the Arabic homepage, the Getting Started overview, and all eight Getting Started articles. Each returned HTTP 200 at viewport widths of 390 and 1440 CSS pixels. All ten documents declared Arabic and RTL, had Arabic headings, and rendered their main content right to left. No page exceeded its viewport width. Chrome reported no uncaught JavaScript errors.

## Scope and build

| Input | Revision or setting |
| --- | --- |
| Docara compiler | 3.20.0, `fba1c8be` |
| Arabic interface dictionary | `b652a756` |
| Homepage and Getting Started content | `2bd6fe0b`, `167da1c5` |
| Local site configuration | Existing English and Russian site, plus a private Arabic entry with `direction: rtl` and `public_prefix: ar` |
| Arabic source routes | `/ar/`, `/ar/start/`, and the eight slugs below |

The article slugs were `ai-agent`, `component-model`, `first-component`, `first-landing`, `project-files`, `quick-start`, `templates`, and `what-is-docara`. The local snapshot included exactly these ten Arabic pages. No partial translations from other Arabic chapters were included.

The native `docara build production` generated 285 pages. The native `docara verify-static build_production` checked 44,607 local references across 614 HTML files. It reported 90 references to 39 distinct Arabic destinations outside the ten-page snapshot, including the components overview and CI guide. All 332 links between the ten included pages resolved, including 117 links with fragments. Repeat the site-wide check with the complete Arabic chapter set before enabling the locale publicly.

## Interaction and text direction

- At 390 px, the Arabic navigation button opened the mobile panel and exposed its expanded state. Selecting «الدليل» opened the Getting Started overview. At 1440 px, the same desktop header link opened the overview directly.
- At both widths, «ابدأ الآن» opened the quick start. On the homepage, selecting the Markdown tab exposed the Arabic steps source and selecting the example tab restored the preview. Both tabs updated their selected state.
- Commands in the quick start, including `mkdir /path/to/my-docara`, rendered in isolated LTR code blocks. The inline path `vendor/bin/docara` appeared inside an RTL paragraph. Character positions increased from left to right for every character, including the two slashes, at both widths.
- The search query «التثبيت» returned five options, with the live status «5 نتائج». The shipped Arabic search dictionary contains all six plural categories. Chromium selected the expected category for 0, 1, 2, 3, 11, and 102, giving «لا نتائج», «نتيجة واحدة», «نتيجتان», «3 نتائج», «11 نتيجة», and «102 نتيجة».
- The Arabic dictionary provides 158 message strings. All 146 required, optional, and overridable build-time IDs enumerated by the compiler have Arabic values. The project placeholders match those in the Japanese dictionary. The standalone count message uses «عدد النتائج: {count}», which works with any count.
- The built static homepage contains English labels on example and code controls. After JavaScript initialization, the copy button exposed «نسخ» and the example controls acquired their Arabic names. The English label `Wrap source lines` remained in the homepage DOM even though the dictionary supplies `code.wrap`. This is a compiler/runtime follow-up. These checks inspected DOM names and live-region text; no screen-reader audio session was run.
