---
description: "다음과 같은 방식으로 인터랙티브 예제를 보여주는 방법: 완성된 결과와 함께 원본 코드를 보여주고, 컴퓨터, 태블릿, 스마트폰의 화면 크기를 확인하며, 예제 호출 복사."
---

# 상호작용 예시

이 블록은 결과와 원본 데이터를 함께 보여줍니다. 사용자는 다양한 화면 크기에서 동작을 확인하며, 정확한 호출을 복사합니다.

## 예제

:::example
```markdown
:badge[완료]{variant=main scheme=success size=1/2}
```
:::

## 마크업

~~~markdown
:::example {label="결과 제목"}
```markdown
:badge[완료]{variant=main scheme=success}
```
:::
~~~

- 내부에는 코드 블록 내의 예제 원본이 있습니다. `markdown` 또는 `html` 블록이며, 선택적으로 `css` 및 `javascript`를 포함할 수 있습니다.
- `label`은 이미지 설명처럼 예제 아래에 작은 글씨로 표시되며 길면 줄바꿈됩니다. 첫 탭의 이름은 항상 ‘예제’(`lang.json`의 `examples.example`)이므로 코드 탭도 바로 보입니다. `label`을 생략하면 설명이 표시되지 않습니다.
- 원래 자료 대신, 프로젝트의 일반적인 예시를 참조할 수 있습니다: `id="…"`. 이 두 가지 방법을 혼합해서는 안 됩니다.
- 웹 페이지와 그 구성 요소를 전체적으로 표시하려면 `src`에 해당 주소를 입력하세요. 자세한 내용은 "전체 페이지 예시" 섹션에서 확인하세요.

## 사용 예

### HTML, CSS 및 JavaScript

작은 독립적인 인터페이스를 만들려면 HTML, 선택적인 CSS 및 JavaScript를 함께 사용하세요. 이 예제는 격리된 환경에서 실행되며, 문서 페이지를 참조하지 않습니다.

:::example {label="상호작용 예시"}
```html
<button class="example-button" type="button">누르세요</button>
<output class="example-result">완료</output>
```
```css
:root { color-scheme: light dark; }
body { color: CanvasText; background: Canvas; }
.example-button { padding: .5rem 1rem; }
.example-result { margin-inline-start: 1rem; }
```
```javascript
document.querySelector('.example-button').addEventListener('click', () => {
  document.querySelector('.example-result').textContent = '완료되었습니다';
});
```
:::

### 예시 일기

다음 예제를 통해 로그를 보여줄 수 있습니다. 이 예제에서 일어나는 이벤트와 콘솔을 보여줍니다. 사용자는 버튼을 누르자마자 예제가 어떤 정보를 제공하는지 확인할 수 있습니다 – 개발자 도구 없이도요. 로그는 예제의 일부이며, 예제의 내용이 아닙니다. 기본적으로 로그는 활성화되어 있지 않습니다.

:::example {label="링크" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/ko/start/"><span class="sf-button-text-container">지침서</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#매개변수"><span class="sf-button-text-container">레퍼런스</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">쓰다</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">(번역 없음)</span></button>
</div>
```
```css
.links { display: flex; flex-wrap: wrap; gap: .75rem; }
```
```javascript
document.querySelector('.links').addEventListener('click', (event) => {
  const button = event.target.closest('[data-href]');
  if (!button) return;
  const href = button.dataset.href;
  docara.example.log('navigate', { href, text: button.textContent.trim() });
  if (href.startsWith('ftp:')) {
    console.warn('다이어그램 ftp: 그녀의 브라우저가 열리지 않습니다');
  } else {
    console.log('이 행사는 취소되었습니다:', href);
  }
});
```
:::

이 로그는 예시 매개변수로 시작됩니다

~~~markdown
:::example {label="링크" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('이 행사는 취소되었습니다:', href);
```
:::
~~~

- `log`에는 이벤트 이름을 공백으로 구분해 입력합니다. 예: `log="click sf-button-press"`. Docara가 예제 자체보다 먼저 예제의 루트에서 이벤트를 수신하므로 예제가 전파를 중단한 이벤트도 기록됩니다. 각 줄에는 시간, 이벤트 이름, `event.detail`의 필드 최대 네 개가 표시됩니다. 긴 값은 말줄임표로 줄입니다. `click`처럼 자체 데이터가 없는 이벤트에는 요소와 그 텍스트가 표시됩니다.
- `log_console=true`는 예제의 `console.log`, `console.info`, `console.warn`, `console.error` 출력과 처리되지 않은 오류를 보여 주는 ‘콘솔’ 탭을 추가합니다. 경고와 오류는 색으로 구분합니다. `log`를 지정하지 않아도 로그가 활성화됩니다.
- `log_open=false` — 로그는 접힌 상태로 열립니다.
- 자체 코드 줄: `docara.example.log('submit', { plan: 'pro' })` – 이름과 선택적인 데이터. 이 함수는 로그를 사용하는 모든 코드 예제에서 사용 가능합니다.

새로운 줄들이 상단에 나타나고, 탭의 카운터는 몇 개 있는지 보여줍니다 (최근 200개 보관). 장바구기 버튼은 열려있는 탭을 삭제하고, 화살표는 로그를 닫습니다. 로그는 분리된 프레임에서도, 내장 예시에서도, 다양한 너비의 검사에서도 볼 수 있습니다.

내장된 예시도 기록을 생성할 수 있습니다. 예를 들어, 처음 보기까지 줄여서 기록하는 경우:

:::example {label="내장 예시" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">누르세요</span></button>
```
:::

내장된 예제가 스크립트를 실행하지 않습니다. 스크립트는 예제를 격리된 프레임으로 전환합니다. 따라서 내장된 예제의 "콘솔" 탭은 페이지 전체의 콘솔을 보여주며, 예제만의 콘솔은 아닙니다. 다양한 너비에서 내장된 예제는 프레임 내에서 열리고, 그 안에서 예제의 콘솔이 표시됩니다.

잘못되거나 중복된 이벤트 이름이 16개 이상일 경우, `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` 오류가 발생합니다. `log_open`이 `log` 또는 `log_console=true` 없이 사용될 경우, `MARKDOWN_EXAMPLE_LOG_REQUIRED` 오류가 발생합니다. 로그 문구는 `lang.json` 파일의 `examples.log_*` 문자열에서 가져옵니다.

### 본 예시의 특정 주제

일반적으로 예시는 페이지의 테마 영역에 표시되지만, 해당 예시 내의 테마 전환 기능은 작동하지 않습니다. 사용자는 전체 사이트의 테마를 선택합니다. 테마 전환 버튼을 표시하려면 `theme_switch=true`를 추가하면, 해당 예시 내에서만 테마가 변경됩니다

:::example {label="테마 전환" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">이 프레임 안에서만 주제가 변경됩니다.</p>
</div>
```
:::

- 예시는 항상 격리된 창에서 나타나고, 먼저 페이지의 주제를 가져옵니다. 사용자가 예시 내에서 주제를 선택하기 전까지, 창은 페이지의 주제를 따라 움직입니다.
- 프레임 내에서 `sf-button-group theme-switch`, 버튼 `sf-theme-button`, `SF.Loader.setTheme()` 기능이 작동합니다. 페이지 테마와 사이트 설정의 읽기 모드 선택은 변경되지 않으며, 예시에서의 선택은 어디에서도 저장되지 않습니다. 다시 로드하면 예시는 다시 페이지 테마로 돌아갑니다.
- `preview=inline`과 `theme_switch=true`를 함께 쓰면 스위치가 사이트 전체의 테마를 바꿀 수 있어 빌드가 `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` 오류로 중단됩니다. 잘못된 값에는 `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` 오류가 표시됩니다.

### 프로젝트의 일반적인 예

만약 예시가 여러 페이지에 걸쳐 있거나 모든 언어로 제공되는 경우, `examples/` 폴더의 최상위 폴더에 한 번만 저장하십시오

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html`은 필수이며, 나머지는 필요에 따라. 폴더 경로가 식별자로 사용됩니다

```markdown
:::example {id="utilities/animation-duration" label="결과"}
:::
```

Docara는 현재 존재하는 탭만 표시하고, `base_url`을 고려하여 필요한 파일을 게시합니다. 전체 예제를 변경한 후에는 완전 빌드를 실행해야 합니다. 부분 빌드가 중단되어 이전 버전의 다른 페이지가 남지 않도록 합니다.

`assets/` 폴더에 있는 파일들은 상대 경로로 지정해주세요: `assets/photo.svg`. 이러한 경로가 예시 공개 폴더로 연결됩니다. Docara의 내장 예시에서는 자체적으로 파일 경로를 속성에 다시 지정하는데, Smart 속성 내에서도 마찬가지입니다. 따라서, 이미지에 대한 `preview=sandbox`는 필요하지 않습니다. `assets/`의 예시 파일에 없는 파일의 텍스트와 파일 경로들은 그대로 유지됩니다.

### 예시의 그림들

이 SIMAI 문서 규칙 (D22)입니다. 다른 사이트에 참고 자료로 활용될 수 있지만, 자체적으로 이미지를 생성하지는 않습니다. SIMAI Framework의 고정된 쌍 (`--sf-<색조>-<명도>` – `distr/core/css/core.css`에서 생성된 평면 SVG 이미지를 사용합니다. 사진, 스톡 이미지, 외부 이미지 서비스 및 수동으로 선택된 색상은 사용되지 않습니다. 하나의 파일은 밝은 테마와 어두운 테마 모두에 적용됩니다.

- 세트. 8개의 그림이 포함된 5개의 세트: 장소, 상품, 인물(특징 없음), 문서 및 화면, 표지. 별도로, 필터, 흐림 및 유리 효과를 위한 하나의 색상 스케치.
- 형식: 1:1, 4:3, 3:4, 3:2, 2:3 및 16:9; 주요한 것은 화면의 중앙 부분에 위치하는 것입니다. 가로 길이는 1200px입니다.
- **이름.** `<세트>-<nn>-<비율>.svg` 형식입니다. 예: `place-03-16x9.svg`. 모서리에 번호와 비율을 표시한 버전(`place-03-16x9-label.svg`)은 갤러리, 슬라이더, 이미지 필드처럼 순서, 비율, 잘림을 설명할 때만 사용합니다.
- 설명: `alt`는 페이지의 언어로 작성된 매니페스트의 짧은 문구입니다. 장식적인 이미지의 경우 `alt`는 비워두고, 아바타의 경우 사람의 이름으로 설정합니다.

SIMAI 문서 사이트에는 스크립트, 이미지 및 `manifest.json` 파일이 `assets/illustrations/` 폴더에 있습니다. Docara는 샘플 폴더만 게시하므로, `node assets/illustrations/generate.mjs sync` 명령은 각 샘플에 필요한 이미지를 `assets/` 폴더로 복사하고, `sync --check`는 사이트 검사에 포함됩니다. 복사가 다르면, 더 이상 사용되지 않거나, 샘플에 래스터 이미지가 있는 경우에 오류가 발생합니다. 각 프레임워크 이미지 페어 업데이트 후, `generate.mjs`가 인자 없이 다시 그려집니다.

### 전체 페이지의 예

헤더, 메뉴, 레이아웃 영역, 섹션 설정은 전체 페이지에서만 볼 수 있습니다. 별도로 빌드한 페이지의 주소를 `src`에 넣고 블록 안에 구성 파일을 나열하세요. 각 `###` 제목이 탭이 되며 그 아래 [파일에서 가져온 코드](../../code-and-data/code-from-file/) 블록이 실제 파일을 읽습니다.

~~~markdown
::::example {src="/ko/demonstrator-results/region-header/" label="결과"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="20-37"}
:::

### Markdown 페이지

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::
~~~

- 외부 블록은 4개의 콜론으로 열리고, 중첩된 코드 블록은 3개의 콜론으로 닫습니다.
- `src`는 도메인 없는 사이트 루트 기준 경로입니다. 외부 주소는 허용되지 않습니다.
- 내 블록 안에는 `###` 제목과 `:::code` 블록만 있습니다. 코드는 항상 해당 파일에서 페이지를 구성한 내용과 일치합니다.
- 이 기사에서 페이지는 1280px의 열 너비로 컴퓨터 화면처럼 표시되며, 열의 너비로 축소됩니다. 너비 확인 버튼은 컴퓨터, 태블릿 또는 휴대폰의 전체 화면으로 열립니다.
- `id`, `preview`, 로그 (`log`), 로그 콘솔 (`log_console`), 로그 열기 (`log_open`) 및 `theme_switch`와 `src`는 호환되지 않습니다. 표시된 페이지는 독자적으로 작동합니다.

완성된 예제는 [동작 버튼이 있는 헤더](/ko/examples/region-header/)에서 확인하세요.

### 표현 방법

`preview`는 결과가 표시되는 위치를 선택합니다

- `auto`에서는 Docara가 빌드 시 결정합니다. 별도 스타일이나 스크립트가 없는 Markdown과 안전한 HTML은 페이지에 직접 넣고 나머지는 격리된 프레임에 표시합니다
- `inline`는 페이지 내에 직접 삽입됩니다. 예를 들어, 격리된 환경이 필요할 경우, 명확한 오류와 함께 빌드가 중단됩니다
- `sandbox`는 자체 스타일, 스크립트 또는 독립 환경이 필요한 예제를 격리 프레임에 표시합니다.

적응형 유틸리티 ( `sm:`, `md:`, `lg:`, `cq-md:` …)는 `auto` 모드로 열리는 프레임에서 사용됩니다. 이러한 유틸리티는 창의 너비에 따라 작동하며, 내장된 예시는 페이지의 너비만 표시합니다.

:::example {label="적응형 카드" preview=sandbox}
```html
<article class="adaptive-card">
  <strong>상품 카드</strong>
  <span>가격과 동작은 휴대폰에서 표시 위치를 변경합니다.</span>
  <button type="button">장바구니</button>
</article>
```
```css
.adaptive-card {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border: 1px solid currentColor;
  border-radius: 1rem;
}

.adaptive-card button {
  grid-column: 2;
  grid-row: 1 / span 2;
}

@media (max-width: 600px) {
  .adaptive-card {
    grid-template-columns: 1fr;
  }

  .adaptive-card button {
    grid-column: 1;
    grid-row: auto;
  }
}
```
:::

선택된 방식과 그 이유가 `build_<environment>.docara/examples.json`에 기록되어 있으며, `inspect page`를 통해 확인할 수 있습니다.

### 페이지에 어떤 요소가 포함되는지

내장된 예시는 실제 페이지와 동일하게 표시됩니다. 설명서의 텍스트 스타일은 적용되지 않습니다. 이 레이아웃을 사용하는 프레임워크 컴포넌트는 자동으로 연결됩니다.

내장된 HTML에서는 다음을 허용합니다:

- `data-docara-*`를 제외한 `data-*` 속성. 값은 `javascript:`, `vbscript:`, `data:` 스킴으로 시작할 수 없습니다
- 하이픈을 하나 이상 포함하고 `docara-`로 시작하지 않는 kebab-case `id`
- 간단한 kebab-case 값을 가진 `slot` 속성
- `action`, `method`, `target`, `enctype`, `name`이 없는 `form` 요소. Docara는 이러한 폼의 제출을 취소합니다
- `sf-*` Smart 요소에는 고정된 Framework 버전이 해당 태그에 선언한 속성을 사용할 수 있습니다.

`on*`, `href`, `src`, `srcdoc`, `style`, `action`, `formaction`, `form`, `autofocus`, `contenteditable` 속성은 인라인 예제에 허용되지 않습니다. `script`, `style`, `link`, `iframe`, `a`, `img` 등 허용 목록에 없는 요소를 사용한 예제도 별도 프레임에 표시됩니다.

인라인 예제의 `id`는 페이지 전체에서 고유해야 합니다. 다른 예제나 페이지 내 요소와 겹치면 `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` 오류로 빌드가 중단됩니다. `id`를 바꾸거나 `preview=sandbox`를 지정하세요.

## 상태

### 여러 화면 너비에서 확인하기

예제 상단의 기기 버튼을 누르면 전체 화면에서 데스크톱(1280px 또는 그보다 좁으면 화면 너비), 태블릿(768px), 휴대전화(390px) 너비를 선택할 수 있습니다. 격리 프레임의 실제 너비가 바뀌므로 별도 창과 같은 반응형 규칙이 적용됩니다. 인라인 예제는 확인 화면을 열 때 프레임을 로드하고 준비될 때까지 기존 결과를 보여 줍니다. 종료 버튼이나 Escape 키로 돌아갑니다.

### 긴 줄 자동 줄바꿈

소스 탭에서 줄바꿈 버튼을 누르면 긴 줄을 화면 너비에 맞춰 표시합니다. 원본과 복사 결과는 바뀌지 않습니다. 선택은 브라우저에 저장되며 페이지의 모든 예제와 코드 블록에 적용됩니다.

사이트, 섹션 또는 페이지 설정에서 두 버튼을 모두 끌 수 있습니다

```json
{
  "examples": {
    "fullscreen": false,
    "wrap": false
  }
}
```

개별 블록에서는 `:::example {fullscreen=false wrap=false}`로 지정합니다.

### 결과만 표시

홈이나 랜딩 페이지에는 보통 예제 옆에 코드가 필요하지 않습니다. `sources=false`는 소스 탭과 줄바꿈 버튼을 숨겨 결과만 표시합니다. 블록의 원본으로 계속 결과를 생성하며 화면 너비 확인 버튼은 남습니다.

:::example {label=결과 sources=false}
```markdown
**완료.** 사이트 빌드 및 검사 완료.
```
:::

이 블록의 소스:

~~~markdown
:::example {label=결과 sources=false}
```markdown
**완료.** 사이트 빌드 및 검사 완료.
```
:::
~~~

전체 페이지 예제에 `sources=false`를 쓰면 페이지 파일 목록을 생략할 수 있습니다. `:::example {src="/ko/start/" sources=false}`를 작성한 뒤 다음 줄에 `:::`를 놓으세요.

### 페이지 전체 너비

랜딩 페이지(`"preset": "landing"`)에서는 `layout=wide`를 지정해 예제를 창 양 끝까지 확장할 수 있습니다. 문서 페이지에서는 본문 열에 맞춥니다. 홈이나 랜딩 페이지의 쇼케이스를 결과만 표시하려면 `sources=false`와 함께 `:::example {layout=wide sources=false}`로 작성하세요.

### 데스크톱용 예제

헤더, 메뉴 바, 페이지 레이아웃처럼 넓은 화면을 전제로 한 예제에는 `viewport=desktop`을 지정하세요. 예제를 축소하지 않고 1280px로 표시합니다. 열 너비가 512px보다 크면 가로 스크롤을 사용할 수 있으며 가장자리 그림자와 ‘1280 · 100% · 스크롤’ 표시가 나타납니다. 휴대전화처럼 열 너비가 512px보다 작으면 열의 너비에 맞춥니다. 기기 미리 보기에서는 선택한 기기의 너비를 사용합니다.

:::example {viewport=desktop label="사이트 메뉴 바: 데스크톱에서는 메뉴 전체를 표시합니다"}
```html
<div class="flex items-cross-center gap-2 p-1 bg-surface-container radius-1">
  <strong>Docara</strong>
  <div class="hidden md:flex gap-2">
    <span>제품</span><span>문서</span><span>가격</span><span>블로그</span>
  </div>
  <span class="md:hidden">☰</span>
  <span class="m-inline-start-auto">로그인</span>
</div>
<p class="m-top-1">더 좁은 화면에서는 768 px 메뉴가 버튼 하나로 접힙니다.</p>
```
:::

이 예제는 항상 격리된 프레임에 표시됩니다. Docara는 넓은 예제를 자동으로 식별하지 않으므로 직접 지정하세요.

### 로드

격리 프레임은 화면과의 거리가 600px 이내가 되었을 때 로드되며 숨겨진 탭의 프레임은 탭을 열 때까지 기다립니다. 첫 화면 아래의 예제는 초기 로드를 지연시키지 않습니다. 프레임은 페이지의 테마, 글 방향, 글꼴, 색상 토큰을 사용합니다.

## 접근성

- 화살표 키로 예제의 탭을 바꾸고 Tab 키로 복사, 줄바꿈, 너비 확인 버튼에 포커스를 옮길 수 있습니다.
- 예제 프레임과 탭 이름에 사용하는 `label`에는 내용을 알 수 있는 레이블을 입력하세요.
- 데스크톱용 예제의 가로 스크롤 프레임은 포커스를 받을 수 있으며 ‘너비 1280의 예제, 가로 스크롤 가능’이라는 설명이 있습니다. 좌우 화살표로 스크롤할 수 있습니다.
- 너비 확인 창은 대화상자입니다. 포커스는 창 안에 머물고 Escape 키를 누르면 닫힌 뒤 버튼으로 포커스가 돌아갑니다.
- 예제 로그는 ‘예제 로그’라는 이름을 가진 영역입니다. 화살표 키로 탭을 바꿀 수 있고 스크린 리더는 각 행을 로그로 읽습니다. 접기 버튼은 현재 펼쳐진 상태인지 알려 줍니다.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `id` | 문자열 | — | 프로젝트의 `examples/` 폴더에 있는 공유 예제의 식별자입니다. |
| `src` | 문자열 | — | 전체 예제로 표시할 사이트 내 빌드된 페이지의 주소입니다. 블록 안의 탭으로 해당 페이지의 파일을 나열합니다. |
| `label` | 문자열 | `Example` | 예제 아래에 표시하는 설명입니다. 생략하면 설명이 없으며 프레임의 이름은 ‘예제’입니다. |
| `preview` | `auto`, `inline`, `sandbox` | `auto` | 결과 표시 방식입니다. `auto`는 내용에 따라 선택하고 `inline`은 페이지 안에, `sandbox`는 격리된 프레임에 표시합니다. |
| `fullscreen` | `true`, `false` | — | 데스크톱, 태블릿, 휴대전화 너비를 확인하는 버튼입니다. |
| `wrap` | `true`, `false` | — | 소스 코드의 긴 줄을 줄바꿈하는 버튼입니다. |
| `sources` | `true`, `false` | `true` | 소스 코드 탭을 제어합니다. `false`이면 결과만 표시합니다. |
| `layout` | `column`, `wide` | `column` | `column`은 본문 열에 맞추고 `wide`는 랜딩 페이지에서 창 너비만큼 확장합니다. |
| `viewport` | `column`, `desktop` | `column` | 대상 화면입니다. `column`은 본문 열, `desktop`은 1280px 데스크톱입니다. 데스크톱 예제는 가로로 스크롤하며, 512px보다 좁은 열에서는 열 너비에 맞춥니다. |
| `height` | 정수 | — | 예제를 로드하는 동안 사용할 프레임 높이(32~4000px)입니다. 첫 로드 시 레이아웃이 밀리지 않게 합니다. 렌더링이 끝나면 실제 높이에 맞추고 독자의 브라우저에 다음 방문용으로 저장합니다. 별도 프레임의 예제에서 작동합니다. |
| `log` | 문자열 | — | 예제 루트에서 기록할 이벤트의 이름을 공백으로 구분합니다. 예: `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | 로그의 ‘콘솔’ 탭에 예제의 `console.log`, `info`, `warn`, `error` 출력을 표시합니다. `log`를 생략해도 로그를 활성화합니다. |
| `log_open` | `true`, `false` | `true` | 처음에 로그를 펼칠지 지정합니다. `false`이면 접힌 상태로 시작합니다. |
| `theme_switch` | `true`, `false` | `false` | `true`이면 예제의 테마 전환이 페이지 전체에 영향을 주지 않고 해당 프레임에만 적용됩니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [코드](../../code-and-data/code/)
- [파일에서 가져온 코드](../../code-and-data/code-from-file/)
- [사이트, 섹션, 페이지](/ko/settings/levels-and-inheritance/)에서 `examples.fullscreen`과 `examples.wrap` 설정 상속을 확인하세요.
