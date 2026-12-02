---
title: "SIMAI Framework의 ui.* 컴포넌트"
description: "버튼, 알림, 배지, 태그, 툴팁, 아바타, 진행 표시줄, 링크 카드, 복사 버튼 등 SIMAI Framework의 ui.* Smart 컴포넌트를 lock 파일에서 허용하고 Markdown에서 사용하는 방법입니다."
tags: [smart, ui, framework, sf-button, sf-alert, sf-badge, sf-tag, sf-tooltip, sf-avatar, sf-progress-bar, sf-reference-link, sf-button-copy]
---

# SIMAI Framework의 ui.* 컴포넌트

`ui.*` Smart 컴포넌트는 SIMAI Framework가 제공하는 버튼, 알림, 입력 필드 등의 UI 요소입니다. Markdown에서는 `:::ui.이름` 블록에 JSON 매개변수를 넣어 호출합니다. Docara는 빌드 중에 컴포넌트 정의와 매개변수를 대조합니다. 브라우저에서는 다른 SIMAI Framework 제품과 같은 방식으로 작동합니다.

일반 Docara 컴포넌트와의 차이는 다음과 같습니다

- 일반 컴포넌트는 Markdown 본문으로 작성하며 대부분의 문서에 적합합니다. 예: [알림](/ko/components/blocks/alert/) `:::alert`.
- Smart 컴포넌트는 Framework가 정의한 매개변수를 사용합니다. 로딩 상태를 표시하는 버튼이나 제목과 보조 텍스트를 가진 알림 등 실제 Framework 요소가 필요할 때 선택하세요.

## 사이트에서 컴포넌트 허용하기

사이트는 `docara.json` 옆의 `simai-framework.lock.json` 파일에서 `manifests`에 나열한 Smart 컴포넌트만 호출할 수 있습니다. 각 항목에 공급자, 정확한 버전, 정의의 체크섬, 정적 사이트용 제약 조건이 고정되어 있습니다

```json
{
  "manifests": {
    "ui.button": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "235e049d…"
    },
    "ui.alert": {
      "provider_revision": "4b055d09926fec4c32f2ae43b2e7e0a6f64d7663",
      "sha256": "056329bb…",
      "consumer_policy": {
        "blocked": [
          {"prop": "closable", "value": true, "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"},
          {"prop": "type", "value": "success", "code": "FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME"}
        ]
      }
    }
  }
}
```

`docara init`이 이 파일을 생성하며 Docara를 업데이트해도 바뀌지 않습니다. 빌더는 구성에 적힌 체크섬을 Docara에 포함된 컴포넌트 정의와 대조합니다. lock에 컴포넌트가 없거나 정의가 일치하지 않으면 빌드가 중단됩니다. 이 사이트는 새 프로젝트와 같이 `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link`, `ui.button-copy`를 허용합니다. 각 필드는 [Framework lock](/ko/reference/framework-lock/)을 참조하세요.

## 버튼 ui.button

```markdown
:::ui.button
{"preset":"primary","text":"계속","aria-label":"설정 계속하기"}
:::
```

결과:

:::ui.button
{"preset":"primary","text":"계속","aria-label":"설정 계속하기"}
:::

`preset`으로 `primary`, `secondary`, `tonal_on_surface`, `outline`, `outline_on_surface`, `link`, `link_on_surface`, `on_surface` 중 하나를 선택합니다. 나머지 매개변수는 다음과 같습니다

| 매개변수 | 값 |
| --- | --- |
| `text` | 버튼 텍스트, 최대 120자 |
| `aria-label` | 스크린 리더용 레이블, 최대 120자 |
| `size` | `1/3`, `1/2`, `1`, `2`, `3` 중 하나 |
| `loading` | `true`이면 로딩 상태를 표시합니다 |
| `disabled` | `true`이면 버튼을 비활성화합니다 |
| `native-type` | `button`, `submit`, `reset` 중 하나 |

:::ui.button
{"preset":"outline","text":"저장 중","loading":true,"disabled":true,"native-type":"button","aria-label":"저장 중입니다"}
:::

`ui.button`은 인터페이스 동작을 실행합니다. 다른 페이지로 이동하려면 [링크 버튼](/ko/components/inline/button/) `:button[...]` 또는 [cta](/ko/components/layout/landing-blocks/#cta-동작-버튼) 블록을 사용하세요.

## 알림 ui.alert

```markdown
:::ui.alert
{"type":"info","variant":"default","title":"빌드 시 매개변수를 검사합니다","supporting-text":"알 수 없는 매개변수나 값이 있으면 게시 전에 빌드가 중단됩니다.","closable":false,"aria-label":"빌드 시 매개변수를 검사합니다"}
:::
```

결과:

:::ui.alert
{"type":"info","variant":"default","title":"빌드 시 매개변수를 검사합니다","supporting-text":"알 수 없는 매개변수나 값이 있으면 게시 전에 빌드가 중단됩니다.","closable":false,"aria-label":"빌드 시 매개변수를 검사합니다"}
:::

| 매개변수 | 값 |
| --- | --- |
| `type` | `clear`, `info`, `warning`, `danger` 중 하나 |
| `variant` | `default`, `flat`, `outlined` 중 하나 |
| `title` | 제목, 최대 160자 |
| `supporting-text` | 보조 텍스트, 최대 500자 |
| `closable` | `false`만 허용합니다. 정적 사이트에서는 알림을 닫을 수 없습니다 |
| `aria-label` | 스크린 리더용 레이블 |

:::ui.alert
{"type":"warning","variant":"outlined","title":"카탈로그 주소 확인","supporting-text":"외부 주소는 특정 커밋에 고정하세요.","closable":false,"aria-label":"카탈로그 주소 확인"}
:::

이 사이트의 lock은 정적 환경에서 지원할 수 없는 `type=success`와 `closable=true`를 금지합니다. 지정하면 `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` 오류로 빌드가 중단됩니다. `id`는 Docara가 할당합니다.

## 배지 ui.badge

상태, 유형 또는 숫자를 표시하는 짧은 레이블입니다.

```markdown
:::ui.badge
{"text":"결제 완료","status":"success"}
:::
```

결과:

:::ui.badge
{"text":"결제 완료","status":"success"}
:::

| 매개변수 | 값 |
| --- | --- |
| `text` | 레이블, 최대 80자 |
| `status` | `info`, `success`, `warning`, `error` 중 배지가 전달할 상태 |
| `appearance` | `tonal`(기본값), `outline`, `main`. `main`은 상태가 `error`인 카운터에만 사용합니다 |
| `scheme` | `neutral`, `primary`, `secondary`, `tertiary`, `on-surface` 중 하나 |
| `size` | `1/3`(기본값), `1/2`, `1` 중 하나 |
| `line` | 표 행이나 본문 줄 높이가 바뀌지 않게 설정하는 줄 높이. `1/2`, `1`, `2`, `text` 중 하나 |
| `activity` | 작업 상태. `running`, `waiting`, `done`, `stopped`, `failed`, `paused`, `queued` 중 하나를 지정하면 배지가 아이콘과 페이지 언어의 상태 이름을 표시합니다 |
| `icon`, `icon-position` | 아이콘 이름과 위치(`start` 또는 `end`) |
| `icon-only` | `true`이면 아이콘만 표시하고 스크린 리더에는 텍스트를 제공합니다 |
| `tight` | `true`이면 좁은 영역에 맞게 여백을 줄입니다 |
| `aria-label` | 스크린 리더용 레이블, 최대 120자 |

:::ui.badge
{"text":"PHP 8.4","appearance":"outline","scheme":"on-surface","size":"1/2"}
:::

:::ui.badge
{"activity":"running"}
:::

본문 안에는 Docara의 [인라인 배지](/ko/components/inline/badge/) `:badge[...]`가 더 편리합니다.

## 태그 ui.tag

태그는 짧은 단어로 콘텐츠를 분류합니다. `checkbox` 유형은 클릭할 때마다 선택 상태가 바뀌는 필터 스위치입니다.

```markdown
:::ui.tag
{"text":"컴포넌트","kind":"checkbox","count":"12"}
:::
```

결과:

:::ui.tag
{"text":"컴포넌트","kind":"checkbox","count":"12"}
:::

| 매개변수 | 값 |
| --- | --- |
| `text` | 레이블, 최대 80자 |
| `kind` | `default`(기본값)는 레이블, `checkbox`는 토글입니다 |
| `status` | `info`, `success`, `warning`, `error` 중 하나 |
| `appearance` | `default`, `outline`, `ghost` 중 하나 |
| `size` | `1/3`, `1/2`(기본값), `1`, `2`, `3` 중 하나 |
| `height` | `low`, `default`, `high`, `highest` 중 하나 |
| `inline` | `true`이면 다른 요소와 같은 줄에 놓습니다 |
| `count` | 레이블 다음의 숫자. 예: `12`, `99+` |
| `disabled` | `true`이면 태그가 비활성화됩니다 |
| `aria-label` | 스크린 리더용 레이블 |

:::ui.tag
{"text":"PHP 8.4","appearance":"outline"}
:::

정적 사이트에는 삭제나 메뉴 열기 동작을 처리할 핸들러가 없으므로 Docara는 닫기 버튼이 있거나 메뉴를 여는 태그를 허용하지 않습니다.

## 툴팁 ui.tooltip

Framework의 툴팁 본체에 짧은 텍스트, 보조 줄, 키 조합을 표시합니다. 여기서는 보통 툴팁을 여는 대상 요소 없이 본체만 보여 줍니다.

```markdown
:::ui.tooltip
{"text":"주소 복사","shortcut":"mod+c","arrow":"top-center"}
:::
```

결과:

:::ui.tooltip
{"text":"주소 복사","shortcut":"mod+c","arrow":"top-center"}
:::

| 매개변수 | 값 |
| --- | --- |
| `text` | 기본 텍스트, 최대 160자 |
| `supporting-text` | 두 번째 줄, 최대 300자 |
| `shortcut` | 키 조합. 예: `mod+c`, `shift+/` |
| `appearance` | `dark`(기본값) 또는 `light` |
| `arrow` | 꼬리 위치. `none`(기본값), `top-center`, `bottom-center`, `inline-start`, `inline-end`, `bottom-inline-start`, `bottom-inline-end` 중 하나 |

SIMAI Framework의 툴팁은 크기가 한 가지입니다. `size`를 지정하면 빌드가 `FRAMEWORK_PROP_UNKNOWN` 오류로 중단됩니다.

:::ui.tooltip
{"text":"초안","supporting-text":"이 페이지는 본인만 볼 수 있습니다.","appearance":"light","arrow":"inline-start"}
:::

## 아바타 ui.avatar

사람이나 조직을 나타내며 이름의 이니셜, 아이콘, 모서리의 상태 표시를 사용할 수 있습니다.

```markdown
:::ui.avatar
{"heading":"안나 스미르노바","hue":"auto","status":"online"}
:::
```

결과:

:::ui.avatar
{"heading":"안나 스미르노바","hue":"auto","status":"online"}
:::

| 매개변수 | 값 |
| --- | --- |
| `heading` | 이니셜과 스크린 리더용 레이블의 기준이 될 이름 |
| `text` | 이름에서 가져온 이니셜 대신 사용할 텍스트, 최대 8자 |
| `icon` | 봇이나 서비스 등에 사용할 아이콘. 이니셜 대신 표시합니다 |
| `size` | `1/4`, `1/3`, `1/2`, `1`(기본값), `2`, `3` 중 하나 |
| `shape` | `circle`(기본값)은 사람, `square`는 조직·프로젝트·그룹을 나타냅니다 |
| `hue` | 이니셜 색상. `auto`는 이름에 따라 선택하며 `red`, `teal`, `indigo` 등의 색상 이름을 직접 쓸 수도 있습니다 |
| `status` | 모서리 표시. `online`, `away`, `offline`, `company`, `verified`, `none` 중 하나 |
| `badge-count`, `badge-dot` | 아바타 위에 표시할 카운터 또는 점 |
| `line` | 텍스트와 나란히 놓을 때 줄 높이. `1/2`, `1`, `2` 중 하나 |
| `aria-label` | 스크린 리더용 레이블 |

:::ui.avatar
{"heading":"문서 팀","shape":"square","hue":"indigo","status":"verified"}
:::

## 진행 표시줄 ui.progress-bar

완료한 작업의 비율이나 디스크 공간처럼 전체 용량 중 사용한 양을 표시합니다.

```markdown
:::ui.progress-bar
{"value":40,"label":"로드","text-position":"top"}
:::
```

결과:

:::ui.progress-bar
{"value":40,"label":"로딩","text-position":"top"}
:::

| 매개변수 | 값 |
| --- | --- |
| `value` | 완료율(0~100%) |
| `label` | 진행 중인 작업을 설명하는 레이블 |
| `value-text` | 스크린 리더에 제공할 값 설명. 예: ‘파일 8개 중 3개’ |
| `text-position` | 백분율 위치. `none`(기본값), `top`(막대 위), `inline-end`(줄 끝) |
| `status` | 색상. 생략하면 테마 기본색이며 `neutral`, `info`, `success`, `warning`, `error` 중 하나를 지정할 수 있습니다 |
| `warning-at`, `error-at` | 이 비율에 도달하면 막대가 자동으로 경고 또는 오류 상태로 바뀝니다 |
| `indeterminate` | 전체 작업량을 아직 알 수 없음을 나타내기 위해 막대 위에 움직이는 구간을 표시합니다 |
| `paused` | 작업 일시 정지 |
| `meter` | 진행률 대신 디스크나 할당량의 사용 비율을 표시합니다 |
| `inline` | 표 셀처럼 줄 끝에 짧은 막대를 표시합니다. `meter`와 함께 사용하세요 |
| `size` | `1/3`, `1/2`, `1`(기본값), `2`, `3` 중 하나 |
| `aria-label` | 스크린 리더용 레이블 |

:::ui.progress-bar
{"value":83,"label":"디스크","meter":true,"warning-at":80,"error-at":95,"text-position":"top"}
:::

:::ui.progress-bar
{"label":"준비","indeterminate":true}
:::

## 링크 카드 ui.reference-link

다른 페이지로 연결되는 카드입니다. 이름, 짧은 보조 레이블, 유형 아이콘을 표시합니다. 본문 링크보다 강조해야 할 때 사용하세요.

```markdown
:::ui.reference-link
{"label":"컴포넌트 구조","href":"/ko/start/component-model/","text":"시작"}
:::
```

결과:

:::ui.reference-link
{"label":"컴포넌트 구조","href":"/ko/start/component-model/","text":"시작"}
:::

| 매개변수 | 값 |
| --- | --- |
| `label` | 링크 이름 |
| `href` | 사이트 내부 주소(`/…`, `./…`, `#…`) 또는 `https://…` 외부 주소 |
| `text` | 이름 옆의 짧은 표시. 섹션, 출처, 번호 등 |
| `appearance` | `card`(기본값)는 별도 카드, `inline`은 문장 안의 링크, `plain`은 별도 줄에 놓인 링크입니다 |
| `icon` | 이름 앞에 표시할 아이콘. 생략하면 카드에 화살표가 표시됩니다 |
| `target` | `_self`(기본값) 또는 `_blank`(새 탭에서 열기) |
| `state` | 페이지를 열 수 없는 이유. `missing`은 삭제됨, `forbidden`은 권한 없음이며 링크가 작동하지 않습니다 |
| `disabled` | 링크 비활성화 |
| `size`, `line` | `1/2`, `1`, `2` 중 폼 필드 크기 또는 줄 높이를 지정합니다. 표 셀 등에 사용합니다 |
| `aria-label` | 스크린 리더용 레이블 |

:::ui.reference-link
{"label":"이전 페이지","state":"missing"}
:::

## 복사 버튼 ui.button-copy

값이나 페이지 요소의 텍스트를 복사한 뒤 체크 표시를 잠깐 보여 주고 결과를 스크린 리더에 안내합니다.

```markdown
:::ui.button-copy
{"value":"composer require simai/docara","label":"명령 복사"}
:::
```

결과:

:::ui.button-copy
{"value":"composer require simai/docara","label":"명령 복사"}
:::

| 매개변수 | 값 |
| --- | --- |
| `value` | 복사할 텍스트 |
| `target` | `value` 대신 대상 페이지 요소의 `#id`를 지정해 텍스트나 필드 값을 가져옵니다. `value`와 함께 쓰지 마세요 |
| `text` | 화면에 표시할 레이블. 생략하면 아이콘만 보입니다 |
| `label` | 복사할 대상을 안내하는 스크린 리더용 설명. 예: ‘명령 복사’. 생략하면 ‘복사’입니다 |
| `size` | `1/3`, `1/2`, `1`(기본값), `2`, `3` 중 하나 |
| `appearance` | `ghost`(기본값), `outline`, `tonal`, `plain`. `plain`은 배경 없는 아이콘만 표시합니다 |
| `icon`, `success-icon` | 복사 전 아이콘(`content_copy`)과 성공 아이콘(`check`) |
| `success-text`, `error-text` | 성공 및 오류 상태에 표시할 사용자 지정 텍스트 |
| `duration` | 결과 표시 시간(밀리초). 기본값은 2000입니다 |

:::ui.button-copy
{"value":"https://docara.io/","text":"링크 복사","icon":"link","appearance":"tonal"}
:::

## 기타 컴포넌트

- Docara에는 `ui.input`, `ui.checkbox`, `ui.dropdown`, `ui.list-item`(`ui.dropdown` 안의 텍스트 변형만)도 포함됩니다. [확장 예제](/ko/examples/extensions/)의 설치 명령 구성 도구처럼 사이트 자체 컴포넌트에서 사용합니다. Markdown에서 직접 호출하려면 사이트의 lock이 허용해야 합니다.
- Framework의 탭(`sf-tabs`)은 Docara의 [탭](/ko/components/blocks/tabs/)을 통해 사용하며 `ui.tabs`를 직접 호출할 수 없습니다. `ui.dataview`도 아직 허용되지 않으므로 Docara의 [표](/ko/authoring/markdown/#표)를 사용하세요.

사용 가능한 컴포넌트 목록은 `php vendor/bin/docara atlas --json`으로, 개별 컴포넌트의 상세 정보는 `php vendor/bin/docara inspect smart ui.button --json`으로 확인할 수 있습니다. 내부 구조와 직접 만드는 방법은 [Docara Smart 컴포넌트](/ko/development/smart-components/)를 참조하세요.

## 오류

잘못 호출하면 빌드가 중단됩니다. 자주 발생하는 오류는 다음과 같습니다

| 코드 | 원인 |
| --- | --- |
| `FRAMEWORK_DIRECTIVE_JSON_INVALID` | 매개변수가 올바른 JSON이 아닙니다 |
| `FRAMEWORK_PROP_UNKNOWN` | 컴포넌트에 해당 매개변수가 없습니다 |
| `FRAMEWORK_PROP_ENUM_INVALID` | 허용 목록에 없는 값입니다 |
| `FRAMEWORK_PROP_MANAGED` | `id`처럼 Docara가 관리하는 매개변수입니다 |
| `FRAMEWORK_PROP_UNSUPPORTED_IN_BOUNDED_RUNTIME` | 정적 사이트용 lock에서 허용하지 않는 값입니다 |

전체 오류의 원인과 해결 방법은 [페이지 오류](/ko/reference/errors/content/#컴포넌트와-매개변수)를 참조하세요.
