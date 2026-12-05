---
description: "Markdown 페이지의 메타데이터, 블록, 컴포넌트와 매개변수, 이미지, 링크 및 목차 오류의 원인과 해결 방법입니다."
---

# 페이지와 Markdown 오류

이 오류는 한 페이지에 관한 것입니다. 대개 코드 뒤에 파일 경로와 행 번호가 표시됩니다. 블록 작성법은 [Markdown](/ko/authoring/markdown/)과 [컴포넌트 참조](/ko/components/)를 참고하세요.

## 페이지 메타데이터(front matter)

front matter는 페이지 시작 부분의 두 `---` 행 사이에 작성합니다. Docara는 `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile`, `template`, `template_omit`, `composition_recipe`, `sources` 키를 한 줄에 하나씩 받습니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `FRONT_MATTER_UNTERMINATED` | `---`로 시작한 블록이 닫히지 않았습니다. 끝에 `---` 한 줄을 추가하세요. |
| `FRONT_MATTER_SYNTAX_INVALID` | 대문자 키나 여러 줄 값 등으로 행이 `key: value` 형식을 따르지 않습니다. 한 줄에 한 쌍씩 작성하세요. |
| `FRONT_MATTER_KEY_UNKNOWN` | 지원하지 않는 키입니다. 키를 제거하거나 해당 설정을 `<page>.page.json`으로 옮기세요. |
| `FRONT_MATTER_KEY_DUPLICATE` | 같은 키가 두 번 나옵니다. 하나만 남기세요. |
| `FRONT_MATTER_VALUE_EMPTY` | 키에 값이 없거나 따옴표 안의 문자열이 비었습니다. 값을 지정하거나 키를 지우세요. |
| `FRONT_MATTER_STRING_INVALID` | 큰따옴표 안의 값이 올바른 JSON 문자열이 아니거나 따옴표 없는 값에 `[`, `]`, `{`, `}`가 있습니다. `title: "필드 [beta]"`처럼 큰따옴표로 감싸세요. |
| `FRONT_MATTER_DRAFT_INVALID` | `draft`가 불리언이 아닙니다. `draft: true` 또는 `draft: false`를 사용하세요. |
| `FRONT_MATTER_NOINDEX_INVALID` | `noindex`가 불리언이 아닙니다. `noindex: true` 또는 `noindex: false`를 사용하세요. |
| `FRONT_MATTER_TAGS_INVALID` | `tags`가 대괄호 목록이 아닙니다. `tags: [ui, status]`처럼 작성하세요. |
| `FRONT_MATTER_TAG_INVALID` | 태그에 대문자, 공백 또는 허용하지 않는 기호가 있습니다. 각 언어의 소문자, 숫자, `.`, `_`, `-`를 사용하세요. 예: `tags: [배포, i18n]`. |
| `FRONT_MATTER_TAG_DUPLICATE` | 태그가 중복됐습니다. 하나만 남기세요. |
| `FRONT_MATTER_TRANSLATION_KEY_INVALID` | `translation_key`가 소문자 식별자가 아닙니다. `start.install`처럼 영문 소문자, 숫자, `.`, `_`, `-`를 사용하세요. |
| `FRONT_MATTER_PROFILE_INVALID` | 알 수 없는 페이지 프로필입니다. `landing`, `article`, `tutorial`, `how_to`, `reference`, `explanation` 중 하나를 지정하세요. |
| `FRONT_MATTER_TEMPLATE_INVALID` | `template` 값이 템플릿 ID 형식이 아닙니다. `docara.authoring.json`에 등록된 ID를 사용하세요. 영문 소문자, 숫자, `_`, `-`를 사용할 수 있습니다. |
| `FRONT_MATTER_TEMPLATE_OMIT_INVALID` | `template_omit`이 대괄호 목록이 아니거나 ID가 잘못됐습니다. `template_omit: [classes]`처럼 템플릿 섹션 ID를 나열하세요. |
| `FRONT_MATTER_SOURCES_INVALID` | `sources`가 대괄호 목록이 아니거나 경로가 200개를 넘습니다. `sources: [ui-source:src/smart/settings/index.js]`처럼 작성하세요. |
| `FRONT_MATTER_SOURCE_PATH_INVALID` | `sources`의 경로가 절대 경로이거나 `.`, `..`, `\` 또는 빈 부분을 포함하거나, 마지막 부분이 아닌 곳에 `*`/`?` 패턴이 있거나, 중복됩니다. `ui-source:src/smart/settings/*.scss`처럼 루트에서 시작하는 경로나 사이트 디렉터리 기준 `docs/config.json`처럼 작성하세요. |
| `FRONT_MATTER_COMPOSITION_RECIPE_INVALID` | `composition_recipe`가 안전한 `.json` 상대 경로가 아닙니다. 프로젝트 루트를 기준으로 `..`와 `//` 없이 작성하세요. |

## 블록 공통 규칙

Markdown 블록은 `:::name` 행으로 시작하고 `:::` 행으로 끝납니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_BLOCK_UNCLOSED` | 블록을 닫는 `:::`가 없습니다. 메시지의 시작 행을 참고해 블록 내용 뒤에 `:::`를 추가하세요. |
| `MARKDOWN_BLOCK_EMPTY` | 블록이 내용 없이 닫혔습니다. 내용을 추가하거나 블록을 제거하세요. |
| `MARKDOWN_BLOCK_NESTING_UNSUPPORTED` | 다른 Docara 블록이나 Smart 블록이 중첩돼 있습니다. 안쪽 블록을 바깥으로 옮기세요. 기본 Markdown은 블록 안에서도 쓸 수 있으며 `grid` 안의 `card`와 `columns`에는 중첩 예외가 있습니다. |
| `MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED` | 목록이나 인용문 안에서 들여쓰기로 블록을 시작했습니다. `:::name`을 페이지 최상위에서 들여쓰기 없이 작성하세요. |
| `MARKDOWN_BLOCK_LIMIT_EXCEEDED`, `FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED` | 블록 및 컴포넌트 시작 행이 64개를 초과합니다. 페이지를 나누세요. |
| `MARKDOWN_BLOCK_INPUT_INVALID`, `MARKDOWN_INLINE_INPUT_INVALID` | 파일이 UTF-8이 아닙니다. UTF-8로 저장하세요. |
| `MARKDOWN_COMPONENT_ATTRIBUTES_INVALID` | 블록 이름 뒤 `{...}`의 속성 문법이 잘못됐습니다. `{name=value}`로 작성하고 공백이 포함된 값은 큰따옴표로 감싸세요. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_DUPLICATE` | 속성을 중복 지정했습니다. 예를 들어 배지에 이전 이름 `type`과 새 이름 `variant`를 함께 썼습니다. 새 이름 하나만 남기세요. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN` | 해당 블록에서 지원하지 않는 속성입니다. [컴포넌트 카탈로그](/ko/components/)의 블록 페이지에서 허용 속성을 확인하세요. |
| `MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID` | 속성값이 허용 목록에 없습니다. 블록 설명의 값을 사용하세요. |
| `MARKDOWN_PARAMETER_DEPRECATED` | 이전 매개변수 이름이나 값을 사용했다는 경고입니다. 예: `layout` 대신 `view`, `ratio=16/9` 대신 `ratio=16x9`. 화면은 그대로이며 빌드는 경고 요약 한 줄을 남기고 계속됩니다. `docara validate page <주소>`에서 행과 새 이름을 확인해 교체하세요. [사용 중단 예정인 매개변수 이름](/ko/start/component-model/#사용-중단-예정인-매개변수-이름) |
| `PRESERVED_NOT_SHOWN` | 페이지의 `:::preserved` 블록을 알리는 경고입니다. 내용은 원본 Markdown에 남지만 빌드한 페이지, 제목, 설명에는 나타나지 않습니다. 빌드는 요약 한 줄을 남기고 계속됩니다. 의도한 동작이면 그대로 두세요. 내용을 표시하려면 블록 밖으로 옮기거나 여는 `:::preserved`와 닫는 `:::` 행을 제거하세요. `docara validate page <주소>`에서 각 블록 위치를 확인할 수 있습니다. 안에 다른 블록이 있으면 `::::preserved`와 `::::`처럼 더 긴 구분자를 쓰세요. |
| `MARKDOWN_RAW_HTML_FORBIDDEN` | Markdown에 HTML 태그가 있습니다. Docara는 이를 페이지에 그대로 삽입하지 않습니다. Markdown으로 다시 작성하거나 격리된 프레임에서 표시하는 [html](/ko/components/code-and-data/html/) 또는 [example](/ko/components/blocks/example/) 블록에 넣으세요. |
| `MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID`, `MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID`, `FRAMEWORK_PLACEHOLDER_CARDINALITY_INVALID` | 페이지 텍스트가 우연히 내부 블록 위치 표시와 일치합니다. 주변 텍스트를 바꾸고 반복되면 Docara 저장소에 보고하세요. |

## 링크와 이미지

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_LINK_URL_UNSAFE`, `MARKDOWN_IMAGE_URL_UNSAFE` | 링크나 이미지가 `javascript:`, `data:` 등 안전하지 않은 URL 스킴을 사용합니다. `https://`, `mailto:` 또는 사이트 내부 경로를 사용하세요. |
| `MARKDOWN_LOCAL_IMAGE_UNSAFE` | `/assets/...` 이미지가 없거나 사이트의 `assets/` 밖에 있거나 링크를 통과하거나 지원하지 않는 형식입니다. `docara.json` 옆의 `assets/`에 AVIF, GIF, JPEG, PNG, SVG 또는 WebP 파일을 두세요. |
| `MARKDOWN_LOCAL_IMAGE_CASE_MISMATCH` | 경로와 파일 이름의 대소문자가 다릅니다(예: `Logo.png`, `logo.png`). Linux 서버에서도 열리도록 정확한 경로로 고치세요. |
| `MARKDOWN_LOCAL_IMAGE_CONTEXT_INVALID`, `MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID` | 언어 콘텐츠 디렉터리 밖의 파일이 `/assets/` 이미지를 사용합니다. 이런 이미지는 `content/<언어>/` 안의 페이지에서 사용하세요. |

## 페이지 블록

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_ALERT_CONTENT_REQUIRED` | alert에 텍스트가 없습니다. 안내 문구를 추가하세요. |
| `MARKDOWN_BANNER_CONTENT_REQUIRED` | 이전 형식인 `:::banner` 블록이 비어 있습니다. 제목 없는 [alert](/ko/components/blocks/alert/)로 교체하고 본문을 추가하세요. |
| `MARKDOWN_DETAILS_HEADING_REQUIRED` | [details](/ko/components/blocks/details/)가 2~4단계 제목으로 시작하지 않습니다. 첫 행에 펼치기 버튼의 레이블로 사용할 제목을 넣으세요. |
| `MARKDOWN_DETAILS_CONTENT_REQUIRED` | details의 제목 뒤에 본문이 없습니다. 내용을 추가하세요. |
| `MARKDOWN_STEPS_ORDERED_LIST_REQUIRED` | [steps](/ko/components/blocks/steps/)에 번호 매긴 목록이 정확히 하나 있지 않습니다. `1.`, `2.`, `3.` 형식의 목록 하나만 남기세요. |
| `MARKDOWN_TABS_ITEMS_REQUIRED` | [tabs](/ko/components/blocks/tabs/)의 탭이 두 개 미만입니다. 탭은 3단계 제목과 그 아래 본문으로 구성됩니다. 내용이 있는 `###` 제목을 둘 이상 추가하세요. |
| `MARKDOWN_TABS_ITEM_INVALID` | 탭 레이블 또는 본문이 없습니다. 각 `###` 제목에 텍스트와 본문을 지정하세요. |
| `MARKDOWN_TABS_DEFAULT_NOT_FOUND` | [tabs](/ko/components/blocks/tabs/)의 `default`가 존재하지 않는 탭을 가리킵니다. 메시지의 탭 목록에서 레이블 또는 해당 레이블을 소문자로 바꾸고 기호를 하이픈으로 치환한 이름을 지정하세요. |
| `MARKDOWN_TREE_LIST_REQUIRED` | [tree](/ko/components/blocks/tree/)가 중첩된 글머리 기호 목록 하나로 구성되지 않았습니다. 하위 항목이 있는 `-` 목록 하나를 남기세요. |
| `MARKDOWN_FIGURE_IMAGE_REQUIRED` | [figure](/ko/components/images-and-files/figure/)에 이미지가 정확히 하나 있지 않거나 불필요한 텍스트가 있습니다. 이미지 하나와 선택적인 설명 단락 하나만 남기세요. |
| `MARKDOWN_MEDIA_CONTENT_REQUIRED` | [media](/ko/components/images-and-files/media/)에 이미지나 텍스트가 없습니다. 이미지 한 장과 옆에 표시할 텍스트를 추가하세요. |
| `MARKDOWN_GRID_CARD_REQUIRED` | [grid](/ko/components/layout/grid/) 안에 `card` 이외의 내용이 있습니다. 내용을 [card](/ko/components/layout/card/) 블록 안에 넣으세요. |
| `MARKDOWN_GRID_COLUMNS_MIN_CONFLICT` | [grid](/ko/components/layout/grid/)에 `columns`와 `min`을 동시에 지정했습니다. 정확한 열 수는 `columns`, 공간에 맞춰 카드 수를 정하려면 `min`을 사용하세요. |
| `MARKDOWN_DOWNLOAD_LINK_REQUIRED` | [download](/ko/components/images-and-files/download/) 안에 링크가 정확히 하나 있지 않습니다. 파일 링크 하나만 남기세요. |
| `MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED` | 서명 있는 인용문에 저자나 출처가 없습니다. 둘 중 하나를 지정하세요. |
| `MARKDOWN_MATH_SOURCE_REQUIRED` | [math](/ko/components/code-and-data/math/)가 비었습니다. TeX 수식을 추가하세요. |
| `MARKDOWN_DIAGRAM_SOURCE_REQUIRED` | [diagram](/ko/components/code-and-data/diagram/)이 비었습니다. 다이어그램 설명을 추가하세요. |
| `MARKDOWN_DIAGRAM_LABEL_EMPTY` | [다이어그램](/ko/components/code-and-data/diagram/)의 `label`이 비어 있습니다. 스크린 리더가 사용할 텍스트이므로 도식의 내용을 설명하거나, `title`을 읽도록 `label`을 생략하세요. |
| `MARKDOWN_DIAGRAM_SOURCE_FENCED` | [다이어그램](/ko/components/code-and-data/diagram/) 안의 코드를 ```` ```mermaid ````로 감쌌습니다. 블록 자체가 Mermaid를 지정하므로 구분자까지 텍스트로 전달되어 오류가 납니다. ```` ``` ```` 행을 제거하고 다이어그램 정의만 남기세요. |
| `MARKDOWN_HTML_FENCE_REQUIRED` | [html](/ko/components/code-and-data/html/)에 HTML 코드 블록이 정확히 하나 있지 않습니다. 언어가 `html`인 코드 블록 하나만 남기세요. |
| `MARKDOWN_BACKLINKS_LIMIT_INVALID` | [backlinks](/ko/components/blocks/backlinks/)의 `limit`이 범위를 벗어났습니다. 1~50 사이의 수를 지정하세요. |
| `MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID` | `schema_reference`의 `fields`에 없는 필드나 공백이 있습니다. `fields=reading,search`처럼 최상위 필드를 쉼표로 구분하고 공백을 넣지 마세요. |
| `MARKDOWN_INLINE_COMPONENT_LABEL_REQUIRED` | `:badge[...]` 또는 `:kbd[...]` 같은 인라인 컴포넌트가 비었습니다. `:kbd[Esc]`처럼 대괄호 안에 텍스트를 넣으세요. |
| `MARKDOWN_ATLAS_FILTER_INVALID` | Atlas 필터에 허용되지 않은 문자가 있습니다. 영문 소문자, 숫자, `.`, `_`, `-`로 된 식별자를 쉼표로 구분하세요. |

## 파일에서 코드 가져오기

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_CODE_SOURCE_REQUIRED` | [파일에서 코드 가져오기](/ko/components/code-and-data/code-from-file/) 블록에 `src`가 없습니다. `src`에 파일 경로를 지정하세요. |
| `MARKDOWN_CODE_SOURCE_UNSAFE` | `src`가 절대 경로이거나 프로젝트 밖이나 심볼릭 링크를 가리키거나 파일이 없습니다. 페이지 기준으로 기존 파일의 상대 경로를 지정하세요. |
| `MARKDOWN_CODE_SOURCE_INVALID` | 파일이 1MiB를 초과하거나 UTF-8이 아닙니다. 더 작은 UTF-8 파일을 쓰거나 `lines`로 필요한 부분을 선택하세요. |
| `MARKDOWN_CODE_LINES_INVALID` | `lines`가 `N` 또는 `N-M` 형식이 아닙니다. `lines=5` 또는 `lines=5-12`처럼 작성하세요. |
| `MARKDOWN_CODE_LANGUAGE_INVALID` | 구문 강조 언어에 잘못된 문자가 있습니다. `php`, `json`처럼 소문자로 지정하세요. |
| `MARKDOWN_CODE_RANGE_INVALID` | [코드 블록](/ko/components/code-and-data/code/)의 `highlight` 또는 `focus`에 없는 행, 역순 범위 또는 숫자가 아닌 값이 있거나 `start_after`와 `end_before` 사이에 행이 없습니다. 첫 행을 1로 하여 `highlight="1,4-6"`처럼 지정하세요. |
| `MARKDOWN_CODE_REGION_UNKNOWN` | 파일에 `region`이 없거나 `#endregion`으로 닫히지 않았거나 `start_after` 또는 `end_before`에 해당하는 텍스트가 없습니다. `// #region name`과 `// #endregion name`으로 구간을 표시하거나 이름 및 표시 텍스트를 고치세요. |
| `MARKDOWN_CODE_OPTIONS_CONFLICT` | `lines`를 `region` 또는 `start_after`·`end_before`와 함께 지정했습니다. 파일 구간 선택 방식은 하나만 사용하세요. |

## 컴포넌트 참조

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID` | [컴포넌트 참조](/ko/components/code-and-data/component-reference/)의 `component`가 비었거나 태그 형식이 아닙니다. `component=sf-view-table`처럼 영문 소문자, 숫자 및 하이픈을 사용하고 하이픈을 하나 이상 포함하세요. |
| `MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID` | `sections`에 알 수 없는 부분, 중복된 부분 또는 공백이 있습니다. `overview`, `attributes`, `events`, `methods`, `css`, `accessibility`에서 골라 공백 없이 쉼표로 구분하세요. |
| `COMPONENT_REFERENCE_MANIFEST_MISSING` | `component` 태그에 해당하는 `components/<폴더>/smart.manifest.json`이 없습니다. 폴더 이름은 태그에서 `sf-`를 뺀 값입니다. 매니페스트를 복사하거나 태그를 수정하세요. |
| `COMPONENT_REFERENCE_MANIFEST_INVALID` | `smart.manifest.json`이나 `component.json`이 JSON 객체가 아니거나 4MB를 초과하거나 심볼릭 링크입니다. `custom_element`가 다른 태그를 가리키거나 `inputs`, `events`, `methods`, `accessibility`, `css-variables`가 객체가 아닌 경우도 있습니다. 릴리스 매니페스트를 그대로 복사하고 `custom_element`와 `component`가 같은지 확인하세요. |
| `COMPONENT_REFERENCE_DICTIONARY_INVALID` | 언어 폴더의 `component-reference.json`이 JSON이 아니거나 `"schema": "docara.component_reference.v1"` 및 `strings`가 없거나 불필요한 키나 빈 번역이 있습니다. `schema`, `strings`, 선택적인 `$comment`만 두고 각 문구에 비어 있지 않은 번역을 작성하세요. |
| `COMPONENT_REFERENCE_TRANSLATION_MISSING` | 블록이 표시할 매니페스트 문구가 언어 사전에 없습니다. 보통 매니페스트를 갱신한 뒤 발생합니다. 메시지가 가리키는 사전의 `strings`에 원문을 그대로 키로 넣고 번역을 추가하세요. CSS 변수 키는 `css:<이름>`입니다. |
| `COMPONENT_REFERENCE_TRANSLATION_STALE` | 어떤 `:::component_reference` 블록에서도 사용하지 않는 문구가 사전에 있습니다. 매니페스트 원문이 바뀌었거나 해당 컴포넌트가 페이지에서 제거됐을 수 있습니다. 전체 빌드에서만 검사합니다. 사용하지 않는 문구를 지우거나 새 원문으로 키를 갱신하세요. |

## 외부 콘텐츠 삽입 및 미리보기

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_EMBED_LINK_REQUIRED` | [embed](/ko/components/images-and-files/embed/)에는 삽입할 자료의 링크가 정확히 하나 있어야 합니다. 링크 하나만 남기세요. |
| `MARKDOWN_EMBED_LABEL_REQUIRED` | embed 링크에 텍스트가 없습니다. 로드하기 전에 독자가 볼 링크 문구를 작성하세요. |
| `MARKDOWN_EMBED_URL_UNSAFE` | embed 링크가 안전하지 않은 URL 스킴을 사용합니다. `https://` 주소를 사용하세요. |
| `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` | 선택한 공급자나 동의 방식에 맞지 않는 주소입니다. `provider`에 지정한 서비스의 주소를 사용하세요. 허용 주소는 [embed](/ko/components/images-and-files/embed/)를 참고하세요. |
| `MARKDOWN_EMBED_ID_INVALID` | embed의 `id`에 허용되지 않는 문자가 있습니다. 영문 소문자, 숫자와 하이픈을 사용하세요. |
| `MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED` | 사이트 페이지 미리보기에 링크가 정확히 하나 있어야 합니다. 링크 하나만 남기세요. |
| `MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED` | 미리보기 프레임 제목이 없습니다. 스크린 리더가 읽을 제목을 추가하세요. |
| `MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE` | 링크가 다른 사이트를 가리키거나 루트 기준 경로가 아닙니다. `/`로 시작하는 같은 사이트의 경로를 지정하세요. |

## 코드 예제

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED` | [example](/ko/components/blocks/example/) 안에 코드 블록이 없습니다. Markdown 코드 블록 또는 HTML, CSS, JavaScript 코드 블록을 추가하세요. |
| `MARKDOWN_EXAMPLE_SOURCE_ONLY` | example에서 코드 블록 밖에 텍스트가 있습니다. 설명을 example 바깥으로 옮기세요. |
| `MARKDOWN_EXAMPLE_HTML_REQUIRED` | CSS 또는 JavaScript는 있지만 HTML이 없습니다. `html` 코드 블록을 추가하세요. |
| `MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID` | Markdown 예제와 HTML, CSS, JavaScript를 섞었습니다. 두 개의 예제로 나누세요. |
| `MARKDOWN_EXAMPLE_SOURCE_DUPLICATE` | 같은 언어의 코드 블록이 두 개 있습니다. 하나로 합치세요. |
| `MARKDOWN_EXAMPLE_LABEL_INVALID` | 예제 레이블이 비어 있습니다. 레이블을 작성하거나 속성을 지우세요. |
| `MARKDOWN_EXAMPLE_PREVIEW_INVALID` | `preview` 값이 잘못됐습니다. `auto`, `inline`, `sandbox` 중 하나를 지정하세요. |
| `MARKDOWN_EXAMPLE_INLINE_NOT_ADMITTED` | `preview=inline`인데 예제에 스크립트·스타일, 테마 전환(`theme_switch=true`) 또는 데스크톱 보기(`viewport=desktop`)가 있어 격리 프레임이 필요합니다. `preview=inline`을 제거하거나 `preview=sandbox`를 지정하세요. |
| `MARKDOWN_EXAMPLE_ID_INVALID` | `examples/`의 예제 `id` 형식이 잘못됐습니다. `examples/` 아래의 경로를 소문자로 쓰고 `/`로 구분하세요. |
| `MARKDOWN_EXAMPLE_ID_BODY_CONFLICT` | 예제에 `id`와 본문 코드가 모두 있습니다. 하나만 사용하세요. |
| `MARKDOWN_EXAMPLE_SRC_UNSAFE` | 예제의 `src`가 다른 사이트를 가리키거나 경로 형식이 잘못됐습니다. `/ko/demo/`처럼 이 사이트의 루트 기준 주소를 지정하세요. |
| `MARKDOWN_EXAMPLE_SRC_CONFLICT` | 전체 페이지 예제에서 `src`와 `id`, `preview`, 로그(`log`, `log_console`, `log_open`), `theme_switch` 또는 `viewport`를 함께 썼습니다. `src`만 남기세요. |
| `MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED` | 예제에 `scroll=true`가 있지만 `height`가 없습니다. 예제 페이지가 스크롤될 높이가 프레임에 없습니다. `height=480`처럼 `height`를 픽셀로 지정하거나 `scroll=true`를 제거하세요. |
| `MARKDOWN_EXAMPLE_LOG_REQUIRED` | 로그를 켜지 않고 `log_open`이나 `log_console=false`를 지정했습니다. `log`에 이벤트를 나열하거나 `log_console=true`를 켜세요. 로그가 필요 없으면 해당 속성을 제거하세요. |
| `MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID` | 전체 페이지 예제에 탭이 없거나, 탭이 비었거나 중복됐거나, 첫 `###` 앞에 텍스트가 있습니다. `### 파일 이름`으로 시작하고 각 제목 아래에 `:::code` 블록을 두세요. |
| `MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED` | 프로젝트 빌드 밖에서 `id`로 예제를 사용했습니다. 사이트 디렉터리에서 `docara build`로 페이지를 빌드하세요. |
| `MARKDOWN_EXAMPLE_INLINE_ID_DUPLICATE` | 한 페이지에 식별자가 같은 예제가 둘 있습니다. 서로 다른 `id`나 레이블을 지정하세요. |
| `MARKDOWN_EXAMPLE_INLINE_ID_CHECK_FAILED` | 예제 검사를 위해 페이지를 분석할 수 없습니다. 빌드 메시지가 가리키는 예제 주변의 마크업을 수정하세요. |

## 랜딩 페이지 블록

### Hero

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_HERO_H1_REQUIRED` | [hero](/ko/components/layout/hero/)가 1단계 제목으로 시작하지 않습니다. 첫 행에 `# 제목`을 작성하세요. |
| `MARKDOWN_HERO_DESCRIPTION_REQUIRED` | 설명 단락이 한두 개 있어야 합니다. 제목 다음에 단락을 한두 개 작성하세요. |
| `MARKDOWN_HERO_STRUCTURE_INVALID` | hero에 제목, 단락, 버튼 링크, 이미지 이외의 내용이 있습니다. 목록, 표 및 다른 블록을 제거하세요. |
| `MARKDOWN_HERO_LINK_REQUIRED` | 버튼에 텍스트가 없습니다. 링크 문구를 작성하세요. |
| `MARKDOWN_HERO_LINK_UNSAFE`, `MARKDOWN_HERO_IMAGE_UNSAFE` | 링크나 이미지가 안전하지 않은 URL 스킴을 사용합니다. `https://` 주소나 사이트 경로를 쓰세요. |
| `MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID` | 이미지가 둘 이상입니다. 한 장만 남기세요. |
| `MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED` | `media=side` 또는 `media=background`인데 이미지가 없습니다. 한 장을 추가하세요. |
| `MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN` | `media=none`인데 hero에 이미지가 있습니다. 이미지를 지우거나 `media=side`를 지정하세요. |
| `MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE` | `layout=split` 없이 `media=side`를 사용했습니다. `layout=split`을 추가하세요. |
| `MARKDOWN_HERO_SIDE_ALT_REQUIRED` | 옆에 표시할 이미지의 대체 텍스트가 비어 있습니다. `![설명](...)` 안에 이미지 설명을 적으세요. |
| `MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN` | 배경 이미지에 대체 텍스트가 있습니다. 장식용 배경을 스크린 리더가 읽지 않도록 `![](...)`처럼 비워 두세요. |
| `MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED` | `media=background` 없이 배경 설정을 지정했습니다. `media=background`를 추가하거나 배경 설정을 제거하세요. |
| `MARKDOWN_HERO_SIDE_IMAGE_UNSAFE`, `MARKDOWN_HERO_BACKGROUND_UNSAFE` | 사이트의 `assets/`에서 이미지를 찾을 수 없거나 형식이 지원되지 않습니다. `assets/`에 파일을 넣고 `/assets/...` 경로를 지정하세요. |
| `MARKDOWN_HERO_SIDE_IMAGE_CASE_MISMATCH`, `MARKDOWN_HERO_BACKGROUND_CASE_MISMATCH` | 경로의 대소문자가 파일 이름과 다릅니다. 경로를 수정하세요. |
| `MARKDOWN_HERO_SIDE_IMAGE_CONTEXT_INVALID`, `MARKDOWN_HERO_BACKGROUND_CONTEXT_INVALID` | `content/<언어>/` 밖의 파일이 `/assets/` 이미지를 사용합니다. hero는 언어 디렉터리의 페이지에서 사용하세요. |
| `MARKDOWN_HERO_EFFECT_INVALID` | `effect`가 카탈로그의 효과 이름이나 `https://.../effect.json` 주소가 아닙니다. `aurora-curtain` 같은 효과 이름을 지정하세요. |
| `MARKDOWN_HERO_EFFECT_REQUIRED` | `effect` 없이 `effect_theme`, `effect_settings` 또는 `effect_data`를 지정했습니다. `effect`를 추가하거나 해당 속성을 제거하세요. |
| `MARKDOWN_HERO_EFFECT_SETTINGS_INVALID` | `effect_settings`가 JSON 객체가 아닙니다. `{"speed": 0.5}`처럼 작성하세요. |
| `MARKDOWN_HERO_EFFECT_DATA_MISSING` | 사이트 폴더에 `effect_data` 파일이 없습니다. `docara.json`이 있는 폴더를 기준으로 경로를 확인하세요. |
| `MARKDOWN_HERO_EFFECT_DATA_INVALID` | `effect_data` 파일을 JSON으로 읽을 수 없거나 1MiB를 초과합니다. JSON을 수정하거나 크기를 줄이세요. |
| `MARKDOWN_HERO_EFFECT_DATA_UNSAFE` | `effect_data`가 절대 경로, `..`가 있는 경로, 링크 또는 `.json` 이외의 파일이거나 URL의 효과 이름이 `id` 형식과 맞지 않습니다. 사이트 폴더 안에 `.json` 파일을 두고 상대 경로를 지정하세요. |
| `MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT` | 배경 효과와 배경 이미지를 동시에 지정했습니다. 하나만 사용하세요. |

`docara.json`의 배경 효과 설정 오류는 [배경 효과](/ko/reference/errors/site/#배경-효과)를 참고하세요.

### Features, logos, CTA, showcase, promo, columns, surface

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED` | features에 중첩되지 않은 글머리 기호 목록 하나가 있어야 합니다. 하위 항목 없는 `-` 목록만 남기세요. |
| `MARKDOWN_FEATURES_ITEM_COUNT_INVALID` | 항목 수가 2개 미만이거나 6개를 초과합니다. 2~6개로 조정하세요. |
| `MARKDOWN_FEATURES_ITEM_CONTENT_INVALID` | 한 항목에 여러 단락이나 지원하지 않는 요소가 있습니다. 텍스트 단락 하나만 남기세요. |
| `MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED` | 항목에 표시할 텍스트가 없습니다. 텍스트를 추가하세요. |
| `MARKDOWN_FEATURES_IMAGE_UNSAFE` | 항목 이미지가 안전하지 않은 URL 스킴을 사용합니다. `https://` 또는 사이트 경로를 사용하세요. |
| `MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED` | [logos](/ko/components/images-and-files/logos/)는 중첩 없는 목록 하나를 받습니다. `-` 목록 하나만 남기세요. |
| `MARKDOWN_LOGOS_ITEM_COUNT_INVALID` | 로고 수가 2개 미만이거나 12개를 초과합니다. 2~12개로 조정하세요. |
| `MARKDOWN_LOGOS_ITEM_CONTENT_INVALID` | 각 항목에 단락이 정확히 하나 있어야 합니다. 이미지 하나 또는 이미지를 포함한 링크 하나만 남기세요. |
| `MARKDOWN_CTA_LINK_REQUIRED` | cta에 텍스트가 있는 링크가 정확히 하나 있어야 합니다. 버튼 링크 하나만 남기세요. |
| `MARKDOWN_CTA_LINK_UNSAFE` | 링크가 안전하지 않은 URL 스킴을 사용합니다. `https://`나 사이트 경로를 사용하세요. |
| `MARKDOWN_SHOWCASE_HEADING_REQUIRED`, `MARKDOWN_PROMO_HEADING_REQUIRED` | 블록이 필요한 단계의 제목으로 시작하지 않습니다. 첫 행에 제목을 쓰세요. |
| `MARKDOWN_SHOWCASE_STRUCTURE_INVALID`, `MARKDOWN_PROMO_STRUCTURE_INVALID` | 블록에 단락, 링크, 맨 끝의 이미지 한 장 이외의 내용이 있습니다. 다른 내용을 제거하고 이미지를 마지막에 두세요. |
| `MARKDOWN_SHOWCASE_DESCRIPTION_REQUIRED`, `MARKDOWN_PROMO_DESCRIPTION_REQUIRED` | 설명 단락이 없습니다. 제목 다음에 단락을 추가하세요. |
| `MARKDOWN_SHOWCASE_IMAGE_REQUIRED`, `MARKDOWN_PROMO_IMAGE_REQUIRED` | 이미지가 없습니다. 블록의 마지막 행에 이미지를 넣으세요. |
| `MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED` | 대체 텍스트가 비어 있습니다. 이미지 설명을 적으세요. |
| `MARKDOWN_SHOWCASE_IMAGE_UNSAFE`, `MARKDOWN_PROMO_IMAGE_UNSAFE`, `MARKDOWN_SHOWCASE_LINK_UNSAFE`, `MARKDOWN_PROMO_LINK_UNSAFE` | 이미지나 링크가 안전하지 않은 URL 스킴을 사용합니다. `https://` 또는 사이트 경로를 쓰세요. |
| `MARKDOWN_SHOWCASE_LINK_REQUIRED`, `MARKDOWN_PROMO_LINK_REQUIRED` | 링크에 텍스트가 없습니다. 링크 문구를 작성하세요. |
| `MARKDOWN_COLUMNS_REGION_COUNT_INVALID` | columns에 열이 2개 미만이거나 4개를 초과합니다. 내용을 2~4개 열로 나누세요. |
| `MARKDOWN_COLUMNS_SEPARATOR_INVALID` | 열 사이에 올바른 구분자가 없습니다. `---`를 한 행에 두고 그 앞뒤에 빈 행을 넣으세요. |
| `MARKDOWN_COLUMNS_REGION_EMPTY` | 빈 열이 있습니다. 텍스트를 넣거나 열 수를 줄이세요. |
| `MARKDOWN_COLUMNS_RATIO_MISMATCH` | `ratio`에 지정한 비율 수가 열 수와 다릅니다(예: 두 열에 `ratio=2/1/1`). `ratio=2/1`처럼 열당 하나를 지정하거나 매개변수를 생략하세요. |
| `MARKDOWN_CONTAINER_WIDTH_REQUIRED` | [container](/ko/components/layout/columns/#블록-너비)에 `width`가 없습니다. `width=1/2`처럼 열의 비율을 지정하거나 `width=full`을 사용하세요. |
| `MARKDOWN_CONTAINER_ALIGN_INVALID` | 너비가 `1/4` 또는 `3/4`인 `container`는 12열 그리드에서 여백을 똑같이 나눌 수 없어 가운데 정렬할 수 없습니다. `1/3`, `1/2`, `2/3`를 사용하거나 `align=start` 또는 `align=end`를 지정하세요. |
| `MARKDOWN_CONTAINER_CONTENT_REQUIRED` | `container` 안에 표시할 내용이 없습니다. 텍스트나 블록을 추가하거나 빈 블록을 제거하세요. |
| `MARKDOWN_SURFACE_CONTENT_REQUIRED` | [surface](/ko/components/layout/surface/)가 비었습니다. 내용을 추가하세요. |
| `MARKDOWN_SURFACE_BACKGROUND_REQUIRED` | `background_image` 없이 배경 위치를 지정했습니다. `background_image`를 추가하거나 위치 설정을 제거하세요. |
| `MARKDOWN_SURFACE_OVERLAY_REQUIRED` | `overlay=none`인데 `overlay_strength`를 지정했습니다. `overlay=light` 또는 `overlay=dark`를 사용하세요. |
| `MARKDOWN_SURFACE_BACKGROUND_UNSAFE`, `MARKDOWN_SURFACE_BACKGROUND_CASE_MISMATCH`, `MARKDOWN_SURFACE_BACKGROUND_CONTEXT_INVALID` | `assets/`에 배경 이미지가 없거나 경로의 대소문자가 다르거나 페이지가 `content/<언어>/` 밖에 있습니다. `assets/`에 파일을 두고 정확한 `/assets/...` 경로를 쓰세요. |

## 인라인 컴포넌트 — 아이콘, 배지, 버튼 및 키 표시

문단 안에서 `:icon[name]{...}`, `:badge[텍스트]{...}`, `:button[텍스트]{...}`, `:kbd[키]` 형식으로 작성합니다. 각 매개변수는 [아이콘](/ko/components/inline/icon/), [배지](/ko/components/inline/badge/), [링크 버튼](/ko/components/inline/button/), [키 표시](/ko/components/inline/kbd/)를 참고하세요.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `CONTENT_COMPONENT_ICON_UNKNOWN` | Docara에 포함된 Material Symbols에 해당 아이콘이 없습니다. 흔한 원인은 `:icon[settings]`를 `:icon[setings]`로 잘못 쓰는 경우입니다. [전체 아이콘 목록](/ko/components/inline/icon/#전체-아이콘-이름)에서 정확한 이름을 확인하세요. |
| `CONTENT_COMPONENT_SLOT_INVALID` | 아이콘 이름에 `:icon[Search]`처럼 대문자, 공백 또는 허용되지 않는 기호가 있습니다. `check_circle`처럼 영문 소문자, 숫자, `_`를 사용하세요. |
| `CONTENT_COMPONENT_PROP_UNKNOWN` | `:kbd[Esc]{size=1}`처럼 지원하지 않는 매개변수를 사용했습니다. 컴포넌트 문서를 확인해 이름을 수정하거나 제거하세요. |
| `CONTENT_COMPONENT_PROP_INVALID` | `:icon[search]{weight=bold}`처럼 허용하지 않는 값이거나 버튼에 안전한 `href`가 없습니다. 컴포넌트 문서에 나오는 값을 사용하세요. |
| `CONTENT_COMPONENT_PROP_COMBINATION_INVALID` | 각 매개변수는 유효하지만 조합이 잘못됐습니다. 예를 들어 컨테이너 없이 `:icon[search]{variant=main}`을 사용했습니다. `container=square` 또는 `container=circle`을 추가하거나 `variant`를 제거하세요. |
| `CONTENT_COMPONENT_ICON_CATALOG_INVALID` | 설치된 Docara의 아이콘 파일이 손상됐거나 서로 일치하지 않습니다. Composer로 다시 설치하고 반복되면 Docara 저장소에 보고하세요. |

## 컴포넌트와 매개변수

SIMAI Framework 컴포넌트는 JSON 매개변수를 가진 블록으로 호출합니다. 매개변수는 [컴포넌트 카탈로그](/ko/components/)의 해당 페이지를 참고하세요.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `FRAMEWORK_COMPONENT_UNSUPPORTED` | 현재 Docara 버전의 카탈로그에 없는 컴포넌트입니다. 카탈로그에 있는 컴포넌트를 사용하세요. 비슷한 HTML 요소로 대체하지 마세요. |
| `FRAMEWORK_COMPONENT_ID_INVALID` | 컴포넌트 이름이 잘못됐습니다. 해당 페이지에서 정확한 이름을 복사하세요. |
| `FRAMEWORK_DIRECTIVE_UNCLOSED` | 컴포넌트 블록이 닫히지 않았습니다. 닫는 행을 추가하세요. |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | 매개변수가 유효한 JSON이 아닙니다. 따옴표와 쉼표를 확인하세요. |
| `FRAMEWORK_DIRECTIVE_PROPS_INVALID` | 매개변수가 `{...}` 객체가 아닙니다. 중괄호로 감싸세요. |
| `FRAMEWORK_DIRECTIVE_NESTING_UNSUPPORTED` | 다른 컴포넌트나 블록 안에 중첩했습니다. 페이지 최상위로 옮기세요. |
| `FRAMEWORK_DIRECTIVE_INDENTATION_UNSUPPORTED` | 컴포넌트 블록 시작 행이 들여쓰기돼 있습니다. 들여쓰기를 제거하세요. |
| `FRAMEWORK_DIRECTIVE_MARKDOWN_INVALID` | 페이지가 UTF-8이 아닙니다. 파일을 UTF-8로 저장하세요. |
| `FRAMEWORK_PROP_UNKNOWN` | 지원하지 않는 매개변수입니다. 메시지에 `컴포넌트:매개변수`가 표시됩니다. 이름을 수정하거나 매개변수를 제거하세요. |
| `FRAMEWORK_PROP_REQUIRED` | 필수 매개변수가 없습니다. 해당 값을 추가하세요. |
| `FRAMEWORK_PROP_MANAGED` | 식별자 등 Docara가 정하는 값을 직접 지정했습니다. 호출에서 제거하세요. |
| `FRAMEWORK_PROP_TYPE_INVALID` | 문자열을 숫자 대신 사용한 경우처럼 자료형이 잘못됐습니다. 메시지에 나온 자료형으로 수정하세요. |
| `FRAMEWORK_PROP_ENUM_INVALID` | 허용 목록에 없는 값입니다. 컴포넌트 문서에서 값을 선택하세요. |
| `FRAMEWORK_PROP_MINIMUM_INVALID`, `FRAMEWORK_PROP_MAXIMUM_INVALID` | 최솟값 미만이거나 최댓값을 초과합니다. 허용 범위 안의 수를 지정하세요. |
| `FRAMEWORK_PROP_MIN_LENGTH_INVALID`, `FRAMEWORK_PROP_MAX_LENGTH_INVALID` | 문자열이 허용 길이를 벗어났습니다. 텍스트 길이를 조정하세요. |
| `FRAMEWORK_PROP_PATTERN_INVALID` | 문자열이 매개변수 형식에 맞지 않습니다. 컴포넌트 문서의 형식을 확인하세요. |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | 사이트의 `simai-framework.lock.json`에서 금지한 값입니다. 예를 들어 정적 사이트의 `ui.alert`는 `"closable": true`나 `"type": "success"`를 지원하지 않습니다. 메시지에서 `컴포넌트:매개변수`를 확인하고 다른 값을 선택하세요. [ui.* Smart 컴포넌트](/ko/components/simai-framework/smart-ui/)에 제한 사항이 있습니다. |
| `SMART_PROPS_INVALID` | Smart 컴포넌트 매개변수가 검증에 실패했습니다. 메시지의 필드 경로와 컴포넌트 설명을 비교하세요. |
| `TYPED_COMPONENT_UNSUPPORTED` | Docara에 해당 블록이 없습니다. [컴포넌트 카탈로그](/ko/components/)에서 이름을 확인하세요. |

## 페이지 구조

Docara는 페이지를 출력하기 전에 블록을 분석하고, 열린 블록이 모두 닫혔는지와 허용된 위치에 배치됐는지를 확인합니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DOCUMENT_TYPED_DIRECTIVE_UNCLOSED`, `DOCUMENT_COMPONENT_BLOCK_UNCLOSED`, `DOCUMENT_SMART_UNCLOSED` | 닫는 행이 없습니다. `:::`처럼 여는 행과 같은 수의 콜론으로 닫으세요. |
| `DOCUMENT_TYPED_DIRECTIVE_NESTED_FORBIDDEN`, `DOCUMENT_COMPONENT_BLOCK_NESTED_FORBIDDEN`, `DOCUMENT_SMART_NESTED_FORBIDDEN` | 중첩을 허용하지 않는 블록 안에 다른 블록이 있습니다. 안쪽 블록을 바깥으로 옮기세요. [surface](/ko/components/layout/surface/), [grid](/ko/components/layout/grid/), [card](/ko/components/layout/card/)만 다른 블록을 받습니다. 어떤 조합을 허용하는지는 각 블록 문서에서 확인하세요. |
| `DOCUMENT_COMPONENT_ALIAS_UNKNOWN` | `:::` 뒤의 이름이 Docara 블록이나 프로젝트 컴포넌트 이름이 아닙니다. [컴포넌트 카탈로그](/ko/components/)에서 확인하세요. |
| `DOCUMENT_COMPONENT_BLOCK_CONTENT_REQUIRED`, `DOCUMENT_COMPONENT_SLOT_REQUIRED` | 표시할 내용이 필요한 블록이 비었습니다. 본문을 넣거나 블록을 제거하세요. |
| `DOCUMENT_COMPONENT_BLOCK_CHILD_INVALID`, `DOCUMENT_IR_EXAMPLE_COMPONENT_BOUNDARY_INVALID` | 코드 블록의 시작과 끝이 다른 블록 경계를 가로지릅니다. `:::` 행 전에 코드 블록을 닫으세요. 코드 자체에 `:::`가 있으면 백틱 네 개 또는 `~~~`처럼 더 긴 구분자를 사용하세요. |
| `DOCUMENT_IR_CODE_BLOCK_UNCLOSED` | 코드 블록이 닫히지 않았습니다. 시작 구분자와 같은 문자로 닫는 행을 추가하세요. |
| `DOCUMENT_IR_CODE_BLOCK_OPENING_INVALID` | 코드 블록의 시작 구분자가 세 문자보다 짧거나 백틱과 `~`를 섞었습니다. 백틱 또는 물결표를 세 개 이상 쓴 다음 언어를 지정하세요. |
| `DOCUMENT_IR_EXAMPLE_UNCLOSED` | [예제](/ko/components/blocks/example/)를 닫는 `:::`가 없습니다. 마지막 코드 블록 뒤에 추가하세요. |
| `DOCUMENT_HTML_COMMENT_UNCLOSED` | `<!--` 주석이 닫히지 않았습니다. `-->`를 추가하세요. |
| `DOCUMENT_DIRECTIVE_LIMIT_EXCEEDED` | 페이지에 블록이 128개를 초과합니다. 여러 페이지로 나누세요. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MIN` | surface 또는 grid가 비어 있습니다. 내용을 넣거나 블록을 제거하세요. |
| `DOCUMENT_CONTAINER_CHILD_COUNT_MAX` | 허용 수를 초과하는 하위 요소가 있습니다. 예를 들어 surface 안에 카드가 64개를 초과합니다. 여러 블록으로 나누세요. |
| `DOCUMENT_CONTAINER_CHILD_FORBIDDEN`, `DOCUMENT_CONTAINER_SMART_CHILD_FORBIDDEN` | 허용하지 않는 블록이 중첩됐습니다. 예를 들어 surface 안의 surface 또는 삽입 가능하다고 선언하지 않은 프로젝트 컴포넌트입니다. 안쪽 블록을 밖으로 옮기고 허용 조합을 블록 문서에서 확인하세요. |
| `DOCUMENT_CONTAINER_DEPTH_EXCEEDED` | 블록 중첩이 너무 깊습니다. 가장 깊은 허용 구조인 ‘surface → grid → card’ 이내로 줄이세요. |
| `DOCUMENT_SMART_PROPS_JSON_INVALID` | 프로젝트 컴포넌트 매개변수의 JSON이 잘못됐습니다. 따옴표와 쉼표를 확인하세요. |
| `DOCUMENT_SMART_PROPS_INVALID` | 매개변수가 `{…}` 객체가 아닙니다. 중괄호로 감싸세요. |
| `DOCUMENT_IR_INPUT_INVALID` | 페이지를 UTF-8 텍스트로 읽을 수 없습니다. UTF-8로 저장하세요. |

## 프로젝트 컴포넌트

프로젝트 컴포넌트는 `smart/` 폴더에 두고 JSON 매개변수가 있는 `:::project.name` 블록으로 호출합니다. 생성 방법은 [Smart 컴포넌트](/ko/development/smart-components/)를 참고하세요.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PROJECT_SMART_ROOT_UNSAFE` | `docara.json`에 `smart` 네임스페이스를 선언했지만 `smart/`가 없거나 링크입니다. 프로젝트 루트에 일반 디렉터리 `smart/`를 만드세요. |
| `PROJECT_SMART_TREE_UNSAFE` | `smart/` 안에 심볼릭 링크 또는 일반 파일이 아닌 항목이 있습니다. 링크를 실제 파일로 교체하세요. |
| `PROJECT_SMART_CONFIGURATION_INVALID` | `docara.json`의 `smart` 설정이 잘못됐습니다. `{"smart": {"namespace": "project"}}`처럼 작성하세요. |
| `PORTABLE_SMART_PROPS_INVALID`, `PORTABLE_SMART_PROP_POLICY_FORBIDDEN` | 매개변수가 검증에 실패했거나 Markdown에서 지정할 수 없습니다. 메시지에 나온 컴포넌트와 매개변수를 `docara inspect smart <이름> --json` 출력과 비교하세요. |
| `PORTABLE_SMART_VIEW_UNKNOWN`, `PORTABLE_SMART_PRESET_UNKNOWN` | 없는 뷰(`view`) 또는 프리셋(`preset`)입니다. `docara inspect smart <이름> --json`에서 이름을 확인하거나 매개변수를 제거하세요. |
| `PORTABLE_SMART_REQUIRED_SLOT_MISSING` | 드롭다운 항목 등 필수 슬롯이 비었습니다. 해당 슬롯에 하위 요소를 추가하세요. |
| `PORTABLE_SMART_CHILD_SLOT_FORBIDDEN`, `PORTABLE_SMART_CHILD_COUNT_INVALID`, `PORTABLE_SMART_CHILD_INVALID`, `PORTABLE_SMART_CHILDREN_INVALID`, `PORTABLE_SMART_CHILDREN_COLLISION`, `PORTABLE_SMART_SLOTS_INVALID` | 하위 요소의 슬롯, 개수 또는 유형이 잘못됐거나 호출과 뷰 양쪽에서 중복 지정했습니다. `docara inspect smart <이름> --json`과 비교하세요. |
| `PORTABLE_SMART_PARENT_FORBIDDEN` | 이 컴포넌트를 허용하지 않는 상위 컴포넌트에 넣었습니다. 밖으로 옮기거나 허용된 상위 컴포넌트를 사용하세요. |
| `PORTABLE_SMART_COMPOSITION_DEPTH_EXCEEDED` | 컴포넌트 중첩이 너무 깊습니다. 깊이를 줄이세요. |
| `PORTABLE_SMART_ARTIFACT_INVALID`, `PORTABLE_SMART_ARTIFACT_UNSAFE`, `PORTABLE_SMART_CONTRACT_INVALID`, `PORTABLE_SMART_PROVIDER_MISMATCH`, `PORTABLE_SMART_LEGACY_ADAPTER_INVALID` | `smart/<이름>/`의 파일이 손상됐거나 `manifest.json`의 설명과 다르거나 위치가 잘못됐습니다. `docara validate smart <이름>`으로 파일을 찾아 수정하세요. 새 컴포넌트는 `docara scaffold smart <이름> --dry-run`부터 시작하세요. |

## examples 폴더의 공통 예제

공통 예제는 `examples/<경로>/`에 저장하며 `:::example {id="<경로>"}`로 호출합니다. [프로젝트의 공통 예제](/ko/components/blocks/example/#프로젝트의-일반적인-예)

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PROJECT_EXAMPLES_ROOT_MISSING` | 프로젝트 루트에 `examples/`가 없습니다. `docara.json` 옆에 폴더를 만드세요. |
| `PROJECT_EXAMPLE_NOT_FOUND` | 지정한 `id`의 폴더가 없습니다. 예를 들어 `id="utilities/animation-duration"`은 `examples/utilities/animation-duration/`를 찾습니다. 경로를 확인하세요. |
| `PROJECT_EXAMPLE_CASE_COLLISION` | `id`의 대소문자가 폴더 이름과 다르거나 대소문자만 다른 파일이 둘 있습니다. 소문자 경로를 사용하고 중복 이름을 바꾸세요. |
| `PROJECT_EXAMPLE_PATH_ESCAPE`, `PROJECT_EXAMPLE_PATH_INVALID` | 예제 경로가 `examples/` 밖에 있거나 폴더를 읽을 수 없습니다. `examples/` 안의 일반 폴더에 링크 없이 예제를 두세요. |
| `PROJECT_EXAMPLE_FILE_FORBIDDEN` | 기본 파일 외에는 `assets/` 폴더와 HTML, CSS, JS의 언어별 파일만 허용됩니다. 파일명에는 `docara.json`의 `locales`에 선언한 언어 코드를 사용하고 다른 파일은 `assets/`로 옮기세요. |
| `PROJECT_EXAMPLE_BASE_SOURCE_MISSING` | `index.ko.html` 같은 언어별 파일은 있지만 기본 파일이 없습니다. HTML 번역이 없는 언어에서 사용할 `index.html`을 추가하세요. |
| `PROJECT_EXAMPLE_SOURCE_INVALID` | `index.html`, `index.css`, `index.js`가 1MiB를 초과하거나 UTF-8이 아니거나 심볼릭 링크나 하드 링크입니다. 일반 파일을 UTF-8로 저장하고 크기를 줄이세요. |
| `PROJECT_EXAMPLE_ASSET_ROOT_INVALID` | 예제 폴더의 `assets`가 일반 디렉터리가 아닙니다. 실제 디렉터리로 교체하세요. |
| `PROJECT_EXAMPLE_ASSET_INVALID` | `assets/` 파일이 링크이거나 10MiB를 초과하거나 텍스트 파일이 UTF-8이 아닙니다. 제한에 맞는 일반 파일로 교체하세요. |
| `PROJECT_EXAMPLE_ASSET_TYPE_FORBIDDEN` | `assets/`에서 지원하지 않는 파일 형식입니다. AVIF, CSS, GIF, ICO, JPEG, JS, JSON, MP3, MP4, OTF, PDF, PNG, SVG, TTF, TXT, WAV, WebM, webmanifest, WebP, WOFF 또는 WOFF2를 사용하세요. |
| `PROJECT_EXAMPLE_ASSET_TOTAL_LIMIT` | 예제 하나의 `assets/`가 합계 50MiB를 초과합니다. 큰 파일을 줄이거나 제거하세요. |

## 페이지 검증

다음 항목은 빌드 전 `docara validate page <주소>`와 `docara inspect page`에서 확인할 수 있습니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `PAGE_LINK_TARGET_MISSING` | 존재하지 않는 사이트 내부 페이지를 가리킵니다. 링크 주소를 수정하세요. |
| `PAGE_ASSET_MISSING` | 이미지 파일이 없습니다. `assets/`에 파일을 넣거나 경로를 수정하세요. |

## 목차와 페이지 내 검색

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `DOCUMENT_OUTLINE_DEPTH_INVALID` | `reading.toc_depth`가 범위를 벗어났습니다. 2~6 사이의 수를 지정하세요. |
| `DOCUMENT_OUTLINE_HEADING_TEXT_REQUIRED` | 제목에 텍스트가 없습니다. 예를 들어 대체 텍스트 없는 이미지만 들어 있습니다. 제목 텍스트나 이미지의 대체 텍스트를 추가하세요. |
| `DOCUMENT_OUTLINE_INVALID_UTF8`, `SEARCH_TEXT_INVALID_UTF8` | 페이지에 UTF-8이 아닌 바이트가 있습니다. 파일을 UTF-8로 저장하세요. |
