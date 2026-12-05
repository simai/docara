---
description: "content/<locale>/lang.json에서 검색, 목차, 복사 버튼, 페이지 탐색과 접근성 문구를 설정하는 방법 및 전체 문자열 목록입니다."
tags: [lang-json, 문구, 번역, 인터페이스, i18n]
---

# lang.json 인터페이스 문구

각 언어의 공통 인터페이스 문구는 `content/<locale>/lang.json`에 저장합니다. 검색, 목차, 복사 버튼, 페이지 탐색 및 스크린 리더용 레이블이 여기에 들어갑니다. 페이지 본문과 컴포넌트 설명은 Markdown에 작성합니다.

## `lang.json` 만들기

다음은 `content/ko/lang.json`의 예입니다.

```json
{
  "schema": "docara.lang.v1",
  "version": 1,
  "search": {
    "placeholder": "문서 검색"
  },
  "code": {
    "copy": "복사",
    "copied": "복사됨"
  }
}
```

최상위 그룹은 `resources/schemas/lang.schema.json`에서 정한 공통 UI 어휘로 제한됩니다. `accessibility`, `atlas`, `blocks`, `code`, `common`, `copy`, `effects`, `error`, `examples`, `language`, `navigation`, `reader`, `redirect`, `reference`, `search`, `shell`, `toc`, `transitions`를 사용할 수 있습니다. `examples`는 반응형 보기 버튼 등 예제의 조작 문구에 사용합니다. `blocks`와 `atlas`는 빌드 시 생성하는 블록과 Design Atlas 목록의 레이블에, `reference`는 [컴포넌트 참조 문서](/ko/components/code-and-data/component-reference/)의 레이블에 사용합니다. `pages`, `components`, `catalog` 그룹은 사용할 수 없습니다. 페이지 본문과 컴포넌트 설명은 Markdown에 작성하세요.

## 언어 등록하기

`docara.json`에 콘텐츠 디렉터리, 주소 접두사, 쓰기 방향과 대체 언어(`fallbacks`)를 지정합니다.

```json
{
  "label": "한국어",
  "direction": "ltr",
  "content_root": "content/ko",
  "public_prefix": "ko",
  "fallbacks": ["en"]
}
```

위 설정은 `docara.json`의 `locales.ko` 항목에 넣습니다. 한국어 `lang.json`에 공통 문구가 없으면 Docara는 명시한 대체 언어의 `content/en/lang.json`에서 가져올 수 있습니다. 이 방식으로 Markdown 페이지를 대체하지는 않습니다.

## 사이트 검사하기

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

빌드 시 `lang.json` 스키마, BCP 47 언어 태그, 대체 언어 연결 관계, 실제로 사용되는 인터페이스 문구를 검사합니다. 다음 오류가 발생할 수 있습니다.

- `LOCALE_FALLBACK_NOT_CONFIGURED` — 대체 언어가 `locales`에 등록되지 않았습니다.
- `LOCALE_FALLBACK_CYCLE` — 대체 언어가 서로 순환 참조합니다.
- `MESSAGE_NOT_FOUND` — 현재 언어와 모든 대체 언어에서 공통 문구를 찾을 수 없습니다.

Docara에는 별도의 언어 팩이나 `language_pack` 필드, `languages/` 디렉터리가 없습니다.

## 전체 인터페이스 문구

아래 표에는 Docara가 인식하는 인터페이스 문구를 모두 정리했습니다. `lang.json`에서는 키를 중첩 객체로 작성합니다. 예를 들어 `search.placeholder`는 `{"search": {"placeholder": "..."}}`로 작성합니다. `{count}` 같은 중괄호 자리표시자는 실제 값으로 치환되므로 번역할 때 그대로 두세요.

원본 표는 `php scripts/capture-lang-reference.php`로 Docara 코드에서 생성하므로 새 문자열도 목록에 포함됩니다.

<!-- docara:lang-reference:start -->

### 필수 문구

각 언어의 `lang.json` 또는 `fallbacks`에 등록한 대체 언어에서 이 문구를 제공해야 합니다. 없으면 빌드가 `MESSAGE_NOT_FOUND` 오류로 중단됩니다. 런타임 기본값은 없으며, `docara init`은 영어 또는 러시아어 문구를 초기 파일에 작성합니다. 아래 표의 한국어 열은 한국어 사이트에서 사용할 문구를 보여 줍니다.

| 키와 표시 위치 | 영어 | 한국어 |
| --- | --- | --- |
| `shell.skip_to_content` — 페이지 시작 부분에서 키보드로 본문에 바로 이동하는 링크 | Skip to content | 본문으로 건너뛰기 |
| `navigation.open` — 모바일 탐색 메뉴 열기 버튼 | Open navigation | 탐색 메뉴 열기 |
| `navigation.mobile_title` — 모바일 메뉴 제목 | Navigation | 탐색 메뉴 |
| `navigation.primary` — 스크린 리더용 상단 메뉴 이름 | Primary | 기본 탐색 |
| `navigation.sections` — 왼쪽 섹션 메뉴 이름 | Documentation | 문서 |
| `navigation.title` — 섹션 목록 제목 | Sections | 섹션 |
| `navigation.close` — 모바일 메뉴 닫기 버튼 | Close navigation | 탐색 메뉴 닫기 |
| `navigation.breadcrumbs` — 스크린 리더용 현재 페이지 경로 | Breadcrumbs | 현재 위치 |
| `navigation.breadcrumbs_expand` — 숨겨진 탐색 경로 단계 펼치기 버튼 | Show hidden breadcrumb levels | 숨겨진 상위 경로 표시 |
| `navigation.outline` — 현재 페이지 목차 | Contents | 이 페이지의 목차 |
| `navigation.outline_close` — 목차 닫기 버튼 | Close page outline | 목차 닫기 |
| `navigation.previous_next` — 이전·다음 페이지 탐색 영역 | Page navigation | 이전 및 다음 페이지 |
| `navigation.previous` — 이전 페이지 링크 | Previous | 이전 |
| `navigation.next` — 다음 페이지 링크 | Next | 다음 |
| `navigation.expand` — 메뉴 섹션 펼치기 버튼 | "Expand: " | 펼치기:  |
| `navigation.collapse` — 메뉴 섹션 접기 버튼 | "Collapse: " | 접기:  |
| `navigation.contains_current` — 현재 페이지가 포함된 섹션 표시 | , contains the current page | , 현재 페이지 포함 |
| `language.label` — 언어 선택기 이름 | Language | 언어 |
| `search.open` — 검색 열기 버튼 | Open documentation search | 문서 검색 열기 |
| `search.label` — 검색 영역 이름 | Search | 검색 |
| `search.title` — 검색 창 제목 | Search documentation | 문서 검색 |
| `search.close` — 검색 창 닫기 버튼 | Close search | 검색 닫기 |
| `search.query` — 검색 입력란의 접근성 이름 | Query | 검색어 |
| `search.placeholder` — 검색 입력란의 안내 문구 | For example, inheritance | 예: 상속 |
| `search.idle` — 검색어 입력 전 안내 | Enter at least 2 characters | 두 글자 이상 입력하세요. |
| `search.loading` — 검색 색인을 불러오는 동안의 안내 | Loading search… | 검색을 불러오는 중… |
| `search.found` — 검색 결과 수 | Found: {count} | 검색 결과 {count}개 |
| `search.empty` — 검색 결과가 없을 때의 안내 | No results found | 검색 결과가 없습니다. |
| `search.error` — 검색 오류 안내 | Search is temporarily unavailable. Reload the page and try again. | 지금은 검색할 수 없습니다. 페이지를 새로 고친 뒤 다시 시도하세요. |
| `search.navigate` — 키보드로 검색 결과 이동 | navigate | 이동 |
| `search.open_result` — 선택한 검색 결과 열기 | open | 열기 |
| `search.dismiss` — 검색 창 닫기 단축키 | close | 닫기 |
| `reader.open` — 독자 설정 열기 버튼 | Open reading settings | 읽기 설정 열기 |
| `reader.close` — 독자 설정 닫기 버튼 | Close reading settings | 읽기 설정 닫기 |
| `reader.theme_title` — 테마 설정 제목 | Theme | 테마 |
| `reader.theme_description` — 테마 설정 설명 | Choose a light or dark appearance. | 밝은 테마 또는 어두운 테마를 선택하세요. |
| `reader.theme_system` — 시스템 테마 선택지 | Use system setting | 시스템 설정 따르기 |
| `reader.theme_light` — 밝은 테마 선택지 | Light | 밝게 |
| `reader.theme_dark` — 어두운 테마 선택지 | Dark | 어둡게 |
| `reader.saved` — 설정 저장 완료 알림 | Saved: {setting} — {value}. | 저장됨: {setting} — {value}. |
| `reader.applied_not_saved` — 설정은 적용했으나 저장하지 못했을 때의 알림 | The setting was applied. The browser did not allow the choice to be saved. | 설정을 적용했습니다. 브라우저에서 저장을 허용하지 않아 저장하지 못했습니다. |
| `reader.restored` — 설정을 복원했을 때의 알림 | The site settings have been restored. | 사이트의 기본 설정을 복원했습니다. |
| `redirect.title` — 리디렉션 페이지 제목 | Page moved | 페이지가 이동했습니다 |
| `redirect.message` — 리디렉션 진행 안내 | The page address has changed. | 이 페이지의 주소가 변경되었습니다. |
| `redirect.link` — 대상 페이지로 직접 이동하는 링크 | Open the current page | 새 주소로 이동 |

### 선택 문구

`lang.json`에서 생략하면 Docara는 러시아어 사이트에는 러시아어 기본 문구를, 그 밖의 언어에는 영어 기본 문구를 사용합니다.

| 키와 표시 위치 | 영어 | 한국어 |
| --- | --- | --- |
| `code.copy` — 코드 복사 버튼 | Copy | 복사 |
| `code.copied` — 복사 완료 알림 | Copied | 복사됨 |
| `code.plain` — 언어를 지정하지 않은 코드 블록의 레이블 | Code | 코드 |
| `code.wrap` — 긴 코드 줄 바꿈 켜기 | Wrap source lines | 긴 코드 줄 바꿈 |
| `code.unwrap` — 긴 코드 줄 바꿈 끄기 | Keep original source lines | 줄 바꿈 없이 코드 표시 |
| `code.added` — 추가된 코드 줄의 접근성 문구 | added | 추가됨 |
| `code.removed` — 삭제된 코드 줄의 접근성 문구 | removed | 삭제됨 |
| `navigation.repository` — 저장소 링크 이름 | Source repository | 저장소 |
| `effects.pause` — 배경 애니메이션 일시 정지 | Pause background animation | 배경 애니메이션 일시 정지 |
| `effects.play` — 배경 애니메이션 재생 | Play background animation | 배경 애니메이션 재생 |
| `effects.skip` — 배경 효과 건너뛰기 | Skip the scene | 장면 건너뛰기 |
| `examples.example` — 예제 레이블 | Example | 예제 |
| `examples.viewer` — 예제의 반응형 보기 열기 | Check responsive preview | 반응형 미리보기 열기 |
| `examples.viewer_exit` — 반응형 보기에서 나가기 | Exit responsive preview | 반응형 미리보기 종료 |
| `examples.viewer_dialog` — 반응형 보기 대화 상자의 이름 | Responsive example preview | 예제 반응형 미리보기 |
| `examples.desktop_scroll` — 데스크톱 보기에서 스크롤 | 1280 · 100 % · scroll | 1280 · 100% · 가로로 스크롤 |
| `examples.desktop_scroll_label` — 데스크톱 스크롤 영역의 이름 | Example 1280 px wide, scrolls sideways | 너비 1280픽셀의 예제. 가로로 스크롤할 수 있습니다. |
| `examples.tablet_scroll` — 태블릿 보기에서 스크롤 | 768 · 100 % · scroll | 768 · 100% · 가로로 스크롤 |
| `examples.tablet_scroll_label` — 태블릿 스크롤 영역의 이름 | Example 768 px wide, scrolls sideways | 너비 768픽셀의 예제. 가로로 스크롤할 수 있습니다. |
| `examples.viewport_group` — 미리보기 화면 크기 선택 그룹 | Preview width | 미리보기 너비 |
| `examples.viewport_desktop` — 데스크톱 너비 선택지 | Desktop | 데스크톱 |
| `examples.viewport_tablet` — 태블릿 너비 선택지 | Tablet | 태블릿 |
| `examples.viewport_mobile` — 모바일 너비 선택지 | Mobile | 스마트폰 |
| `examples.log_title` — 예제 로그 제목 | Example log | 예제 로그 |
| `examples.log_events` — 이벤트 로그 탭 | Events | 이벤트 |
| `examples.log_console` — 콘솔 로그 탭 | Console | 콘솔 |
| `examples.log_clear` — 로그 지우기 버튼 | Clear the log | 로그 지우기 |
| `examples.log_collapse` — 로그 접기 버튼 | Collapse the log | 로그 접기 |
| `examples.log_expand` — 로그 펼치기 버튼 | Expand the log | 로그 펼치기 |
| `examples.log_events_empty` — 이벤트가 없을 때의 안내 | The example's events appear here | 예제에서 발생한 이벤트가 여기에 표시됩니다. |
| `examples.log_console_empty` — 콘솔 출력이 없을 때의 안내 | The console is empty | 콘솔이 비어 있습니다. |
| `reader.font_size_title` — 글자 크기 설정 제목 | Font size | 글자 크기 |
| `reader.font_size_description` — 글자 크기 설정 설명 | Changes the size of the whole documentation interface. | 문서 화면 전체의 글자 크기를 조정합니다. |
| `reader.font_size_small` — 작은 글자 선택지 | Small | 작게 |
| `reader.font_size_normal` — 기본 글자 크기 선택지 | Normal | 보통 |
| `reader.font_size_large` — 큰 글자 선택지 | Large | 크게 |
| `reader.content_width_title` — 본문 너비 설정 제목 | Page width | 본문 너비 |
| `reader.content_width_description` — 본문 너비 설정 설명 | Wide uses the full window and does not limit line length. | 전체 너비를 선택하면 줄 길이 제한 없이 창 너비에 맞춰 본문을 표시합니다. |
| `reader.content_width_normal` — 기본 너비 선택지 | Normal | 기본 너비 |
| `reader.content_width_wide` — 넓은 너비 선택지 | Wide | 전체 너비 |
| `reader.density_title` — 인터페이스 밀도 설정 제목 | Density | 화면 밀도 |
| `reader.density_description` — 밀도 설정 설명 | Compact makes every element one size smaller, so more fits on the screen. | 촘촘하게 표시하면 각 요소가 한 단계 작아져 한 화면에 더 많은 내용을 볼 수 있습니다. |
| `reader.density_normal` — 기본 밀도 선택지 | Normal | 기본 |
| `reader.density_compact` — 조밀한 배치 선택지 | Compact | 촘촘하게 |
| `reader.color_title` — 색상 설정 제목 | Colour | 색상 |
| `reader.color_description` — 색상 설정 설명 | The main colour of the site design. | 사이트의 기본 색상입니다. |
| `reader.color_site` — 사이트 기본 색상 선택지 | Site colour | 사이트 색상 |
| `reader.outline_hide` — 목차 숨기기 | Hide page contents | 목차 숨기기 |
| `reader.outline_show` — 목차 표시 | Show page contents | 목차 표시 |
| `reader.focus_mode` — 집중 모드 켜기 | Reading mode | 집중해서 읽기 |
| `reader.focus_mode_exit` — 집중 모드 종료 | Exit reading mode (Esc) | 집중 읽기 종료(Esc) |
| `reader.reset_all` — 독자 설정 전체 초기화 | Reset settings | 설정 초기화 |
| `reader.panel_title` — 독자 설정 패널 제목 | Settings | 설정 |
| `navigation.backlinks_heading` — 역링크 블록 제목 | Referenced by | 이 페이지를 참조하는 문서 |
| `navigation.backlinks_empty` — 역링크가 없을 때의 안내 | No backlinks yet. | 이 페이지를 참조하는 문서가 아직 없습니다. |

### 빌드 시 생성하는 문구

`lang.json`의 `error`, `language`, `blocks`, `atlas`, `examples` 그룹에서도 문구를 지정할 수 있습니다. 생략하면 러시아어 사이트에서는 러시아어 기본 문구를, 그 밖의 언어에서는 영어 기본 문구를 사용합니다.

| 키와 표시 위치 | 영어 | 한국어 |
| --- | --- | --- |
| `error.not_found.title` — 404 페이지 제목 | Page not found | 페이지를 찾을 수 없습니다 |
| `error.not_found.message` — 404 페이지 안내 | There is no page at this address. It may have moved, or the address has a typo. | 이 주소에 해당하는 페이지가 없습니다. 페이지가 이동했거나 주소에 오타가 있을 수 있습니다. |
| `error.not_found.home` — 404 페이지의 홈 링크 | Go to the home page | 홈으로 이동 |
| `error.not_found.search` — 404 페이지의 검색 버튼 | Search the documentation | 문서 검색 |
| `language.fallback_notice` — 원문을 대신 표시할 때의 안내 | This page is being translated; the original is shown ({source}). | 이 페이지는 아직 번역되지 않아 원문({source})을 표시합니다. |
| `examples.preview_title` — 예제 미리보기 제목 | Example result | 예제 미리보기 |
| `blocks.diagram` — 다이어그램 블록 이름 | Diagram | 다이어그램 |
| `blocks.math` — 수식 블록 이름 | Mathematical formula | 수식 |
| `blocks.html` — HTML 블록 이름 | HTML example | HTML 예제 |
| `atlas.empty` — Design Atlas에 항목이 없을 때의 안내 | The accepted Atlas has no entries for this filter. | 게시된 아틀라스에 조건과 일치하는 항목이 없습니다. |
| `atlas.owner` — Design Atlas의 소유자 열 | Owner | 담당자 |
| `atlas.namespace` — Design Atlas의 네임스페이스 열 | namespace | 네임스페이스 |
| `atlas.origin` — Design Atlas의 출처 열 | origin | 출처 |
| `atlas.provider` — Design Atlas의 공급자 열 | provider | 공급자 |
| `atlas.authoring` — Design Atlas의 작성 방식 열 | authoring | 작성 모드 |
| `atlas.capabilities` — Design Atlas의 기능 열 | Capabilities | 기능 |
| `atlas.container` — Design Atlas의 컨테이너 열 | Container | 컨테이너 |
| `set.version` — 컴포넌트 세트의 버전 | {title} {version} | {title} {version} |
| `set.build` — 세트의 빌드 번호 | {title}, build {revision} | {title} (빌드 {revision}) |
| `set.framework_from` — 세트에 필요한 최소 Framework 버전 | For SIMAI Framework {version} and later | SIMAI Framework {version}부터 지원 |
| `set.framework` — 세트의 Framework 버전 | For SIMAI Framework {range} | 지원하는 SIMAI Framework 버전: {range} |
| `set.licence` — 세트 라이선스 | Licence: {licence} | 라이선스: {licence} |
| `set.source` — 세트 소스 링크 | Source code | 소스 코드 |
| `set.history` — 세트 버전 이력 링크 | Version history | 버전 기록 |
| `reference.tag` — `:::component_reference`의 컴포넌트 태그 | Tag | 태그 |
| `reference.summary` — `:::component_reference`의 컴포넌트 요약 | Purpose | 용도 |
| `reference.contract` — `:::component_reference`의 컴포넌트 규약 | Contract | 인터페이스 계약 |
| `reference.contract_version` — `:::component_reference`의 규약 버전 | {id}, version {version} | {id} (버전 {version}) |
| `reference.lifecycle` — `:::component_reference`의 수명 주기 상태 | Lifecycle | 수명 주기 |
| `reference.lifecycle_experimental` — `:::component_reference`의 실험 단계 표시 | experimental: the API may change between releases | 실험 단계: 버전이 바뀌면 API가 변경될 수 있습니다. |
| `reference.lifecycle_stable` — `:::component_reference`의 안정 단계 표시 | stable | 안정 |
| `reference.section_attributes` — `:::component_reference`의 속성 섹션 제목 | Attributes | 속성 |
| `reference.section_events` — `:::component_reference`의 이벤트 섹션 제목 | Events | 이벤트 |
| `reference.section_methods` — `:::component_reference`의 메서드 섹션 제목 | Methods | 메서드 |
| `reference.section_css` — `:::component_reference`의 CSS 변수 섹션 제목 | CSS variables | CSS 변수 |
| `reference.section_accessibility` — `:::component_reference`의 접근성 섹션 제목 | Accessibility | 접근성 |
| `reference.attribute` — `:::component_reference`의 속성 이름 열 | Attribute | 속성 |
| `reference.values` — `:::component_reference`의 허용 값 열 | Values | 값 |
| `reference.default` — `:::component_reference`의 기본값 열 | Default | 기본값 |
| `reference.description` — `:::component_reference`의 설명 열 | Description | 설명 |
| `reference.required` — `:::component_reference`의 필수 항목 표시 | required | 필수 |
| `reference.empty` — `:::component_reference`의 항목이 없을 때의 안내 | empty | 비어 있음 |
| `reference.event` — `:::component_reference`의 이벤트 이름 열 | Event | 이벤트 |
| `reference.detail` — `:::component_reference`의 이벤트 데이터 열 | Data in detail | detail 내용 |
| `reference.former_events` — `:::component_reference`의 이전 이벤트 이름 | Former names, still sent after the current event with the same detail: | 현재 이벤트가 발생한 뒤 이전 이름의 이벤트도 동일한 detail 값으로 발생합니다. |
| `reference.method` — `:::component_reference`의 메서드 이름 열 | Method | 메서드 |
| `reference.returns` — `:::component_reference`의 반환값 열 | Returns | 반환값 |
| `reference.variable` — `:::component_reference`의 CSS 변수 이름 열 | Variable | 변수 |
| `reference.type` — `:::component_reference`의 자료형 열 | Type | 유형 |
| `reference.role` — `:::component_reference`의 접근성 역할 | Role | 역할 |
| `reference.accessible_name` — `:::component_reference`의 접근성 이름 | Accessible name | 접근성 이름 |
| `reference.name_required` — `:::component_reference`의 접근성 이름 필수 표시 | required | 필수 |
| `reference.name_optional` — `:::component_reference`의 접근성 이름 선택 표시 | optional | 선택 사항 |
| `reference.keyboard` — `:::component_reference`의 키보드 조작 | Keyboard | 키보드 |
| `reference.focus` — `:::component_reference`의 포커스 처리 | Focus | 포커스 |
| `reference.none` — `:::component_reference`의 값 없음 표시 | Not declared in the manifest. | 매니페스트에 명시되지 않았습니다. |

### 변경할 수 없는 기본 문구

이 문구는 Docara가 빌드 시 영어 또는 러시아어로 작성하며 `lang.json`으로 변경할 수 없습니다. 이 파일의 `schema` 키는 파일 자체의 스키마 식별자로 예약돼 있으며, Docara 제작 표시는 브랜드 표기 검사를 따릅니다. 한국어 열은 각 문구의 뜻을 설명합니다.

| 키와 표시 위치 | 영어 | 한국어 |
| --- | --- | --- |
| `examples.result_label` — 예제 결과 레이블 | Result | 결과 |
| `schema.field` — 설정 필드 표의 필드 이름 | Field | 필드 |
| `schema.description` — 필드 설명 열 | What it does | 설명 |
| `schema.default` — 필드 기본값 | Default | 기본값 |
| `schema.required` — 필수 필드 표시 | required | 필수 |
| `schema.details` — 필드의 기술 정보 펼치기 | Technical details | 기술 정보 |
| `schema.type` — 필드 자료형 | Type | 자료형 |
| `schema.scope` — 설정이 적용되는 범위 | Level | 범위 |
| `schema.validation` — 검증 규칙 | Validation | 검증 |
| `schema.provenance` — 스키마 출처 | Schema | 스키마 |
| `schema.description_missing` — 필드 설명이 없을 때의 안내 | No description yet. | 아직 설명이 없습니다. |
| `schema.inherited` — 상속된 값 표시 | inherited | 상속됨 |
| `schema.default_inherited` — 상속값이 없을 때의 기본값 | inherited; otherwise {value} | 상속값이 없으면 {value} |
| `schema.path` — 필드 경로 | Path | 경로 |
| `schema.key_region` — 영역 키의 자리표시자 | region | 영역 |
| `schema.key_locale` — 언어 키의 자리표시자 | locale | 언어 |
| `schema.key_any` — 임의 키의 자리표시자 | key | 키 |
| `branding.credit` — 메뉴 하단의 제작 도구 표시 | Made with {docara} | {docara}로 제작 |

### 현재 사용하지 않는 키

`docara init` 템플릿은 `reader.appearance`, `reader.appearance_description`, `reader.help`를 초기 파일에 기록하지만 현재 Docara 3.x 화면에는 표시하지 않습니다.

<!-- docara:lang-reference:end -->

## 관련 문서

- [다국어 사이트](/ko/authoring/multilingual-site/) — 언어 및 대체 언어 구성
- [lang.json 오류 코드](/ko/reference/errors/site/#인터페이스-문구-lang-json)
- [배경 효과](/ko/components/layout/effects/) — 일시 정지 버튼 문구
