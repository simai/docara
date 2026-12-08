---
description: "기기별 화면 너비에서 대화형 예제를 실행하고 결과와 함께 소스를 확인하거나 호출 코드를 복사하는 방법입니다."
---

# 대화형 예제

이 블록은 실행 결과와 소스 코드를 함께 보여 줍니다. 독자는 탭을 전환하고 화면 너비별 동작을 확인한 뒤 예제의 호출 코드를 그대로 복사할 수 있습니다.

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

- 예제 소스는 코드 블록에 넣습니다. `markdown` 블록 하나를 사용하거나, `html` 블록에 선택적으로 `css` 및 `javascript` 블록을 추가하세요.
- `label`은 이미지 설명처럼 예제 아래에 작은 글씨로 표시되며 길면 줄바꿈됩니다. 첫 탭의 이름은 항상 ‘예제’(`lang.json`의 `examples.example`)이므로 코드 탭도 바로 보입니다. `label`을 생략하면 설명이 표시되지 않습니다.
- 소스를 직접 작성하는 대신 `id="…"`로 프로젝트의 공유 예제를 참조할 수 있습니다. 두 방법을 함께 사용하지 마세요.
- 완성된 페이지와 그 구성 파일을 함께 표시하려면 `src`에 주소를 지정하세요. 아래의 전체 페이지 예제를 참조하세요.

## 사용 예

### HTML, CSS 및 JavaScript

작은 독립형 인터페이스는 HTML에 CSS와 JavaScript를 선택적으로 추가해 작성하세요. 예제는 격리된 프레임에서 실행되며 문서 페이지에 접근하지 못합니다.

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

예제 아래에 이벤트와 콘솔 출력을 보여 주는 로그를 추가할 수 있습니다. 독자는 개발자 도구를 열지 않고도 버튼을 누른 결과를 바로 확인할 수 있습니다. 로그는 예제 콘텐츠 바깥의 프레임에 속하며 기본적으로 표시되지 않습니다.

:::example {label="링크" log=click log_console=true}
```html
<div class="links">
  <button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-center" data-href="/ko/start/"><span class="sf-button-text-container">지침서</span></button>
  <button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center" data-href="#매개변수"><span class="sf-button-text-container">레퍼런스</span></button>
  <button type="button" class="sf-button sf-button--tonal sf-button--primary sf-button--size-1 inline-flex items-center" data-href="mailto:team@example.com"><span class="sf-button-text-container">문의하기</span></button>
  <button type="button" class="sf-button sf-button--link sf-button--primary sf-button--size-1 inline-flex items-center" data-href="ftp://example.com"><span class="sf-button-text-container">링크 아님</span></button>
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
    console.warn('FTP 스킴은 브라우저에서 열지 않습니다');
  } else {
    console.log('이동이 취소되었습니다:', href);
  }
});
```
:::

다음과 같이 예제의 매개변수로 로그를 켭니다.

~~~markdown
:::example {label="링크" log=click log_console=true}
```html
…
```
```javascript
docara.example.log('navigate', { href, text });
console.log('이동이 취소되었습니다:', href);
```
:::
~~~

- `log`에는 이벤트 이름을 공백으로 구분해 입력합니다. 예: `log="click sf-button-press"`. Docara가 예제 자체보다 먼저 예제의 루트에서 이벤트를 수신하므로 예제가 전파를 중단한 이벤트도 기록됩니다. 각 줄에는 시간, 이벤트 이름, `event.detail`의 필드 최대 네 개가 표시됩니다. 긴 값은 말줄임표로 줄입니다. `click`처럼 자체 데이터가 없는 이벤트에는 요소와 그 텍스트가 표시됩니다.
- `log_console=true`는 예제의 `console.log`, `console.info`, `console.warn`, `console.error` 출력과 처리되지 않은 오류를 보여 주는 ‘콘솔’ 탭을 추가합니다. 경고와 오류는 색으로 구분합니다. `log`를 지정하지 않아도 로그가 활성화됩니다.
- `log_open=false`이면 로그가 접힌 상태로 시작합니다.
- 예제 코드에서 `docara.example.log('submit', { plan: 'pro' })`를 호출해 이벤트 이름과 선택적 데이터를 기록할 수 있습니다. 로그가 켜진 예제에서 사용할 수 있습니다.

새 항목은 맨 위에 표시되며 탭에 개수가 표시됩니다. 최근 200개 항목을 보관합니다. 휴지통 버튼은 현재 탭의 로그를 지우고 화살표 버튼은 로그를 접습니다. 격리 프레임, 인라인 예제, 기기별 너비 확인 화면에서 모두 로그를 볼 수 있습니다.

인라인 예제에도 로그를 추가할 수 있습니다. 다음 예제는 처음에 로그를 접어 둡니다.

:::example {label="내장 예시" log=click log_open=false}
```html
<button type="button" class="sf-button sf-button--outline sf-button--primary sf-button--size-1 inline-flex items-center"><span class="sf-button-text-container">누르세요</span></button>
```
:::

자체 스크립트가 포함된 예제는 격리 프레임에서 실행됩니다. 인라인 예제의 ‘콘솔’ 탭은 페이지 전체의 콘솔을 보여 줍니다. 기기별 너비를 확인할 때는 인라인 예제도 프레임에 열리므로 해당 예제의 콘솔만 표시됩니다.

이벤트 이름이 잘못되었거나 중복되었을 때, 또는 이름이 16개를 초과하면 `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` 오류로 빌드가 중단됩니다. `log`와 `log_console=true` 중 어느 것도 없이 `log_open`을 지정하면 `MARKDOWN_EXAMPLE_LOG_REQUIRED` 오류가 발생합니다. 로그 레이블은 `lang.json`의 `examples.log_*` 문자열에서 가져옵니다.

### 본 예시의 특정 주제

기본적으로 예제는 페이지 테마를 따르며 예제 안의 테마 전환은 작동하지 않습니다. 독자는 사이트 전체에 사용할 테마를 선택합니다. 테마 전환기 자체를 시연하려면 `theme_switch=true`를 지정하세요. 그러면 해당 프레임 안에서만 테마가 변경됩니다.

:::example {label="테마 전환" theme_switch=true}
```html
<div class="flex flex-col gap-2 items-cross-start p-1 radius-1 bg-surface-1">
  <sf-button-group appearance="segmented" theme-switch size="1/2"></sf-button-group>
  <p class="m-0 text-1/2">이 프레임 안에서만 테마가 바뀝니다.</p>
</div>
```
:::

- 예제는 항상 격리 프레임으로 열리고 처음에는 페이지 테마를 사용합니다. 독자가 프레임 안에서 직접 테마를 선택하기 전까지 페이지 테마의 변경을 따릅니다.
- 프레임에서 `sf-button-group theme-switch`, `sf-theme-button`, `SF.Loader.setTheme()`을 사용할 수 있습니다. 페이지 테마와 독자의 사이트 설정은 바뀌지 않습니다. 예제 안의 선택은 저장되지 않으므로 새로 로드하면 페이지 테마로 돌아갑니다.
- `preview=inline`과 `theme_switch=true`를 함께 쓰면 스위치가 사이트 전체의 테마를 바꿀 수 있어 빌드가 `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` 오류로 중단됩니다. 잘못된 값에는 `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` 오류가 표시됩니다.

### 프로젝트의 일반적인 예

여러 페이지나 언어에서 재사용할 예제는 프로젝트 루트의 `examples/`에 한 번만 저장하세요.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.css
      index.js
      assets/
```

`index.html`은 필수이고 나머지 파일은 필요에 따라 추가합니다. 예제 폴더 경로가 식별자가 됩니다.

```markdown
:::example {id="utilities/animation-duration" label="결과"}
:::
```

Docara는 파일이 있는 탭만 표시하며 `base_url`에 맞게 필요한 파일을 게시합니다. 공유 예제를 바꾼 뒤에는 전체 빌드를 실행하세요. 페이지 단위 빌드는 다른 페이지에 이전 예제가 남지 않도록 중단됩니다.

번역 파일은 기본 파일과 같은 폴더에 둡니다. 예를 들어 `index.ko.html`을 추가하고 필요하면 `index.ko.css`와 `index.ko.js`도 추가합니다. 언어 코드는 `docara.json`의 `locales`에 선언한 값을 사용합니다. Docara는 미리보기와 코드 탭에서 각 파일을 페이지 언어에 맞게 선택하고, 해당 언어 파일이 없으면 같은 종류의 기본 파일을 사용합니다. 모든 언어가 같은 `id`와 `assets/` 폴더를 공유합니다. 번역 파일이 있어도 기본 파일인 `index.html`은 반드시 있어야 합니다. 선언되지 않은 언어 코드를 사용하면 `PROJECT_EXAMPLE_FILE_FORBIDDEN` 오류로 빌드가 중단됩니다.

```text
examples/
  utilities/
    animation-duration/
      index.html
      index.ko.html
      index.css
```

`assets/` 파일은 `assets/photo.svg`처럼 상대 경로로 지정합니다. 프레임에서는 게시된 예제 폴더를 기준으로 열립니다. 인라인 예제에서는 Docara가 속성에 적힌 파일 경로를 게시 폴더 주소로 바꿉니다. Smart 속성의 JSON 값 안에 있는 경로에도 적용됩니다. 이미지 때문에 `preview=sandbox`를 지정할 필요는 없습니다. 일반 텍스트와 예제의 `assets/`에 없는 파일 경로는 그대로 유지됩니다.

### 예시의 그림들

SIMAI 문서 규칙 D22를 소개합니다. Docara가 직접 검사하거나 이미지를 생성하지 않지만 다른 사이트에서도 참고할 수 있습니다. SIMAI 문서와 예제에는 고정된 SIMAI Framework 버전 쌍의 정적 팔레트(`distr/core/css/core.css`의 `--sf-<색조>-<톤>`)로 스크립트 하나가 그린 평면 SVG를 사용합니다. 사진, 스톡 이미지, 외부 이미지 서비스, 임의로 선택한 색은 사용하지 않습니다. 같은 파일을 밝은 테마와 어두운 테마에서 사용합니다.

- **세트.** 장소, 상품, 얼굴 특징을 생략한 인물, 문서와 화면, 표지까지 다섯 세트에 각각 이미지 여덟 장이 있습니다. 필터, 흐림, 유리 효과를 위한 색상 예제 한 장도 별도로 제공합니다.
- **형태.** 비율은 1:1, 4:3, 3:4, 3:2, 2:3, 16:9입니다. 주요 피사체는 중앙 3분의 1 영역에 놓고 긴 변은 1200px로 만듭니다.
- **이름.** `<세트>-<nn>-<비율>.svg` 형식입니다. 예: `place-03-16x9.svg`. 모서리에 번호와 비율을 표시한 버전(`place-03-16x9-label.svg`)은 갤러리, 슬라이더, 이미지 필드처럼 순서, 비율, 잘림을 설명할 때만 사용합니다.
- **대체 텍스트.** `alt`에는 매니페스트에서 페이지 언어에 해당하는 짧은 문장을 넣습니다. 장식용 표지는 `alt`를 비우고 아바타에는 사람 이름을 넣습니다.

SIMAI 문서 사이트에서는 스크립트, 이미지, `manifest.json`을 `assets/illustrations/`에 보관합니다. Docara는 예제 자체의 폴더만 게시하므로 `node assets/illustrations/generate.mjs sync`로 필요한 이미지를 각 예제의 `assets/`에 복사합니다. 사이트 검사에 포함되는 `sync --check`는 복사본이 다르거나 더 이상 사용되지 않거나 예제에 래스터 이미지가 있으면 실패합니다. 고정된 Framework 버전 쌍을 갱신한 뒤에는 인수 없이 `generate.mjs`를 실행해 이미지를 다시 생성하세요.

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
- 블록 안에는 `###` 제목과 `:::code` 블록만 넣습니다. 표시되는 코드는 페이지를 빌드한 파일과 항상 일치합니다.
- 문서 본문에서는 데스크톱 너비 1280px로 구성한 페이지를 본문 열에 맞춰 축소해 보여 줍니다. 너비 확인 버튼을 누르면 데스크톱, 태블릿, 휴대전화의 실제 너비로 전체 화면에서 볼 수 있습니다.
- `src`로 표시하는 페이지는 독립적으로 작동하므로 `id`, `preview`, 로그 매개변수(`log`, `log_console`, `log_open`), `theme_switch`와 함께 사용할 수 없습니다.

완성된 예제는 [동작 버튼이 있는 헤더](/ko/examples/region-header/)에서 확인하세요.

### 표현 방법

`preview`로 결과를 표시할 위치를 정합니다.

- `auto`에서는 Docara가 빌드 시 결정합니다. 별도 스타일이나 스크립트가 없는 Markdown과 안전한 HTML은 페이지에 직접 넣고 나머지는 격리된 프레임에 표시합니다
- `inline`은 결과를 페이지에 직접 표시합니다. 예제에 격리가 필요하면 빌드가 오류를 표시하고 중단됩니다.
- `sandbox`는 자체 스타일, 스크립트 또는 독립 환경이 필요한 예제를 격리 프레임에 표시합니다.

반응형 유틸리티(`sm:`, `md:`, `lg:`, `cq-md:` 등)가 포함된 마크업은 `auto` 모드에서 프레임에 표시됩니다. 이 유틸리티는 창의 너비에 반응하므로 인라인 예제로 표시하면 예제 대신 문서 페이지의 너비를 기준으로 배치됩니다.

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

### 프레임에서 사용할 수 없는 것

예제 프레임은 사이트와 분리되어 있습니다. 프레임의 문서에는 고유한 주소가 없습니다(불투명 출처). 그래서 프레임 안에서는 다음과 같습니다.

- `localStorage`, `sessionStorage`, 쿠키, IndexedDB가 없습니다. 사용하려 해도 아무것도 저장되지 않거나 오류가 발생합니다.
- 주소를 지정한 `history.replaceState()`와 `history.pushState()`는 `#앵커` 하나만 지정해도 오류가 발생합니다. 예제는 페이지 주소를 바꾸지 않습니다.
- 양식은 `submit` 이벤트를 발생시키지만 제출 자체는 어디로도 전송되지 않습니다. 이벤트는 예제 스크립트에서 처리하세요.

예제의 상태는 스크립트 변수 같은 메모리에 보관하세요. 페이지를 다시 불러오면 예제는 처음부터 시작합니다.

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
<p class="m-top-1">768px보다 좁은 화면에서는 메뉴가 버튼 하나로 접힙니다.</p>
```
:::

이 예제는 항상 격리된 프레임에 표시됩니다. Docara는 넓은 예제를 자동으로 식별하지 않으므로 직접 지정하세요.

### 태블릿용 예제

`viewport=tablet`은 태블릿에 대해 같은 일을 합니다. 예제는 기기별 미리보기의 '태블릿'과 같은 768px 너비로 표시됩니다. 열 너비가 768px보다 좁고 512px보다 넓으면 프레임이 가로로 스크롤되고 예제 위에 '768 · 100% · 가로로 스크롤'이 표시됩니다. 열 너비가 768px 이상이면 예제는 스크롤 없이 768px 너비로 표시됩니다. 열 너비가 512px보다 좁을 때와 기기별 미리보기에서는 데스크톱용 예제와 같이 동작합니다.

:::example {viewport=tablet label="카드: 태블릿에서는 사진과 텍스트가 나란히 놓입니다"}
```html
<div class="md:hidden p-1 bg-surface-container radius-1">
  휴대전화: 사진이 텍스트 위에 있습니다.
</div>
<div class="hidden md:flex gap-2 p-1 bg-surface-container radius-1">
  <strong>사진</strong>
  <span>태블릿: 704px부터 사진과 텍스트가 나란히 놓입니다.</span>
</div>
```
:::

이 예제도 항상 분리된 프레임을 받습니다.

### 프레임 안에서 스크롤

보통 예제 프레임은 내용에 맞춰 커집니다. `scroll=true`를 `height`와 함께 지정하면 반대로 동작합니다. 프레임은 정확히 `height` 픽셀 높이를 유지하고, 예제 페이지는 그 높이의 화면처럼 프레임 안에서 스크롤됩니다. 긴 페이지, 고정 머리글, '맨 위로' 버튼을 보여 줄 때 사용합니다.

:::example {height=320 scroll=true label="긴 페이지: 머리글이 위에 남습니다"}
```html
<header class="demo-head">Docara · 가이드</header>
<main>
  <h2>긴 페이지</h2>
</main>
<button type="button" class="demo-top" hidden>맨 위로</button>
```
```css
.demo-head {
  position: sticky;
  top: 0;
  padding: 0.75rem 1rem;
  background: var(--sf-surface-container);
  font-weight: 600;
}

main {
  padding: 0 1rem 1rem;
}

.demo-top {
  position: fixed;
  inset-inline-end: 1rem;
  bottom: 1rem;
}
```
```javascript
const main = document.querySelector('main');
for (let index = 1; index <= 12; index++) {
  const paragraph = document.createElement('p');
  paragraph.textContent = `섹션 ${index}. 프레임 안에서 페이지를 스크롤해 보세요. 머리글은 위에 남습니다.`;
  main.append(paragraph);
}
const button = document.querySelector('.demo-top');
addEventListener('scroll', () => {
  button.hidden = scrollY < 200;
});
button.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
```
:::

- `height`는 필수입니다. 없으면 빌드가 `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`로 중단됩니다. 높이는 스크롤이 없을 때와 같이 32~4000px입니다. 독자에게 기억된 높이는 이 예제에 적용되지 않습니다.
- 마우스 휠은 예제 페이지가 더 스크롤될 수 있는 동안 그 페이지를 스크롤하고, 그다음에는 문서를 스크롤합니다.
- 예제는 Markdown 예제를 포함해 항상 분리된 프레임에서 열립니다. `scroll=true`와 `preview=inline`을 함께 쓰면 빌드가 `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED`로 중단됩니다.
- 기기별 미리보기에서는 프레임이 창 높이 전체를 차지하고, 예제 페이지는 계속 프레임 안에서 스크롤됩니다. `viewport=tablet`과 `viewport=desktop`은 너비를 정하며 `scroll=true`와 함께 쓸 수 있습니다. `wrap`은 소스 코드에만 해당합니다.
- 페이지 전체 예제(`src`)는 고유한 배율을 쓰므로 `scroll`과 함께 쓸 수 없습니다. 빌드가 `MARKDOWN_EXAMPLE_SRC_CONFLICT`로 중단됩니다.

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
| `height` | 정수 | — | 예제를 로드하는 동안 사용할 프레임 높이(32~4000px)입니다. 첫 로드 시 레이아웃이 밀리지 않게 합니다. 렌더링이 끝나면 실제 높이에 맞추고 독자의 브라우저에 다음 방문용으로 저장합니다. 별도 프레임의 예제에서 작동합니다. 높이는 예제의 `html`이나 `body`에 `min-height`를 주지 말고 여기에서 확보하세요. 프레임 높이는 내용을 따르므로 프레임이 그 값을 초기화합니다. |
| `scroll` | `true`, `false` | `false` | 프레임 안에서 스크롤. `true`이면 프레임이 `height` 높이를 유지하고, 예제 페이지는 그 높이의 화면처럼 프레임 안에서 스크롤됩니다. `height`가 없으면 빌드가 `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED`로 중단됩니다. 기기별 미리보기에서는 프레임이 창 높이 전체를 차지합니다. |
| `log` | 문자열 | — | 예제 루트에서 기록할 이벤트의 이름을 공백으로 구분합니다. 예: `"click sf-button-press"`. |
| `log_console` | `true`, `false` | `false` | 로그의 ‘콘솔’ 탭에 예제의 `console.log`, `info`, `warn`, `error` 출력을 표시합니다. `log`를 생략해도 로그를 활성화합니다. |
| `log_open` | `true`, `false` | `true` | 처음에 로그를 펼칠지 지정합니다. `false`이면 접힌 상태로 시작합니다. |
| `theme_switch` | `true`, `false` | `false` | `true`이면 예제의 테마 전환이 페이지 전체에 영향을 주지 않고 해당 프레임에만 적용됩니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [코드](../../code-and-data/code/)
- [파일에서 가져온 코드](../../code-and-data/code-from-file/)
- [사이트, 섹션, 페이지](/ko/settings/levels-and-inheritance/)에서 `examples.fullscreen`과 `examples.wrap` 설정 상속을 확인하세요.
