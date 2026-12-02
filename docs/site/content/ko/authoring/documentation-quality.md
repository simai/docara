---
description: "문서 품질 점수(0~100점)의 검사 항목과 계산 방법, CI에서 최소 점수를 적용하는 방법, 문서 내용 검토 절차를 설명합니다."
tags: [품질, 점수, 검증, 보고서, ci, ai]
profile: reference
---

# 문서 품질

`docara qa report`는 빌드된 사이트를 검사하여 문서를 0~100점으로 평가합니다. 보고서에서 검토할 페이지와 먼저 고칠 항목을 확인할 수 있습니다. `docara qa review-packet`은 내용이 정확한지, 독자가 이해할 수 있는지, 페이지로 작업을 마칠 수 있는지 등 자동 평가하기 어려운 질문을 만듭니다. 사람이나 AI 보조 도구가 답합니다.

두 명령은 인터넷 없이 실행되며 페이지를 변경하지 않습니다. Docara가 직접 AI를 호출하지는 않습니다. 같은 사이트를 검사하면 같은 점수가 나옵니다.

## 실행 방법

먼저 사이트를 빌드하고 그 빌드 결과를 대상으로 보고서를 생성하세요.

```bash
php vendor/bin/docara build production
php vendor/bin/docara qa report --env=production
php vendor/bin/docara qa report --env=production --html --top=15
```

| 옵션 | 동작 |
| --- | --- |
| `--env` | 검사할 `build_<env>/`를 지정합니다. `docara build`와 같이 기본값은 `local`입니다. |
| `--top` | ‘Fix first’ 목록의 항목 수입니다. 기본값은 10입니다. |
| `--html` | 보고서를 HTML 페이지로도 저장합니다. |
| `--min-score` | 최소 점수를 지정합니다. 점수가 이에 못 미치면 명령이 실패합니다. |
| `--json` | 결과를 JSON으로 출력합니다. |

보고서는 빌드 디렉터리 옆의 `build_production.docara/quality-report.json`에 저장합니다. `--html`을 지정하면 `build_production.docara/quality-report.html`도 생성합니다. 게시할 사이트에는 포함되지 않습니다.

출력 예시입니다.

```text
Documentation quality: 93/100 — 102 page(s) scored, 48 need attention, 15 skipped.

  completeness   83
  freshness      n/a (documentation tracking off)
  findability    93
  readability    95
  accessibility  100
  links          100

Fix first:
  1. +0.07  /ko/components/images-and-files/figure/  QUALITY_DESCRIPTION_MISSING
       No description in front matter or in the page file. Add description: one sentence about what the reader gets from the page.

Biggest gains by check (fixed on every page):
  +2.86  QUALITY_DESCRIPTION_MISSING on 42 page(s)

Report (json): build_production.docara/quality-report.json
```

프로젝트에 `docara.authoring.json`이 있으면 `docara build`가 빌드 후 점수를 한 줄로 표시합니다.

```text
Documentation quality: 93/100, 48 page(s) need attention (docara qa report --env=production).
```

파일이 없으면 이 줄도 출력하지 않습니다. 품질 점수 때문에 빌드가 중단되지는 않습니다.

## 검사 항목

검사는 여섯 그룹으로 나뉩니다. 각 검사에는 고정 코드, 심각도 및 수정 지침이 있습니다. warning은 독자가 이용 중 어려움을 겪을 가능성이 높다는 뜻이고, advice는 작성자가 검토할 사항입니다.

| 그룹 | 확인하는 내용 |
| --- | --- |
| 완성도(completeness) | 페이지 프로필의 필수 요소가 있고 `description`이 40~160자이며 본문이 80단어 이상인지 확인합니다. `scaffold page`의 안내 문구나 게시되지 않은 초안으로 가는 링크가 남아 있어서는 안 됩니다. |
| 최신성(freshness) | 마지막 대조 이후 추적 중인 페이지의 원본이 바뀌었는지 확인합니다. [문서 추적](/ko/authoring/documentation-tracking/)을 켰을 때만 적용합니다. |
| 찾기 용이성(findability) | 메뉴와 검색에서 페이지를 찾을 수 있고 다른 페이지에서 링크하는지 확인합니다. 페이지 자체에도 내부 링크나 관련 문서 섹션이 있어야 합니다. 태그가 있거나 제목의 단어가 설명이나 첫 단락에 나와야 합니다. |
| 가독성(readability) | 문장당 평균 20단어 이하, 개별 문장 40단어 이하, 페이지 전체 2,500단어 이하인지 확인합니다. 600단어를 초과하면 `##` 섹션이 있어야 합니다. 5~6단계 제목은 피하고, 비라틴 문자 언어에서는 라틴 문자 단어가 25% 이하여야 합니다. 영문 용어는 용어집에 설명합니다. |
| 접근성(accessibility) | 이미지의 대체 텍스트(`alt`), 목적지를 알 수 있는 링크 문구, 단일 `#` 제목과 연속적인 제목 단계, 표 머리글 및 페이지 언어를 확인합니다. |
| 링크(links) | 대상 페이지·파일이 빌드에 존재하고 `#…` 프래그먼트가 대상 페이지에 있는지 확인합니다. |

원인과 해결 방법을 포함한 전체 코드는 [문서 품질 오류](/ko/reference/errors/quality/)에서 볼 수 있습니다.

단어 수에서 코드 블록, 라이브 예제와 버튼은 제외합니다. 라틴 문자 비율은 한국어, 러시아어, 우크라이나어, 중국어 등 다른 문자 체계를 쓰는 언어에서 검사합니다. 사이트 용어집은 `glossary.md`, 러시아어 관례에 해당하는 용어집 파일 이름 또는 `quality.glossary`가 지정한 페이지로 찾습니다. 소문자로 시작하는 라틴 문자 단어가 한 페이지에 두 번 이상 나오면 용어 후보입니다. Docara 같은 고유명사, JSON 같은 약어, source·output·title 같은 일반 단어는 제외합니다. 단수와 복수는 하나의 용어로 보므로 asset을 설명하면 assets도 포함합니다.

제목에서 네 글자 이상인 단어 하나라도 설명 또는 첫 단락에 나오면 주제가 명시된 것으로 봅니다. 활용형도 인정하며 하이픈으로 연결한 단어는 부분별로 비교합니다. 제목의 모든 단어가 세 글자 이하이면 이 검사는 생략합니다.

`noindex` 페이지는 사이트가 검색 대상에서 제외하므로 점수 계산에서도 제외합니다.

## 점수 계산 방법

모든 사이트에 같은 계산식을 적용합니다.

1. 페이지의 그룹별 점수는 100점에서 시작합니다. 실패한 검사마다 warning은 25점, advice는 10점을 뺍니다. 같은 검사를 한 페이지에서 여러 번 위반해도 한 번만 차감하며 최저점은 0점입니다.
2. 페이지 점수는 가중 평균입니다. 가중치는 완성도 25, 최신성 10, 찾기 용이성 20, 가독성 15, 접근성 15, 링크 15입니다. 문서 추적을 사용하지 않는 경우의 최신성처럼 적용할 수 없는 그룹은 제외하고 나머지 가중치의 비율을 유지합니다.
3. 사이트의 그룹별 점수와 전체 점수는 해당 페이지 점수들의 산술평균입니다.

예를 들어 페이지에 설명이 없고(completeness, warning) 주제도 명확하지 않으면(findability, advice) 완성도 75점, 찾기 용이성 90점, 나머지 그룹은 100점입니다. 문서 추적을 사용하지 않으면 가중치 합계는 90이므로 페이지 점수는 (25 × 75 + 20 × 90 + 15 × 100 × 3) / 90 ≈ 91입니다.

warning이 한 건이라도 있는 페이지를 ‘검토 필요’로 표시합니다.

## 무엇부터 고칠까

각 문제를 하나만 해결했을 때 사이트 점수가 얼마나 오르는지 계산하여 ‘Fix first’에 효과가 큰 순서대로 표시합니다. 같으면 warning을 먼저, 그다음에는 다른 페이지에서 더 많이 연결한 페이지를 먼저 표시합니다.

‘Biggest gains by check’는 특정 검사 항목을 모든 페이지에서 해결했을 때 얻는 점수입니다. 여러 문서를 한꺼번에 정비할 때 이 목록을 참고하세요.

## CI에서 최소 점수 적용하기

기본 보고서는 개선 사항만 제시합니다. CI 검사를 실패시키려면 최소 점수를 지정하세요.

```bash
php vendor/bin/docara qa report --env=production --min-score=80
```

또는 `docara.authoring.json`에 한 번 설정하세요.

```json
{
  "schema": "docara.authoring.v1",
  "quality": {
    "min_score": 80,
    "glossary": "/ko/reference/glossary/",
    "exclude": ["examples/**"]
  }
}
```

| 필드 | 용도 |
| --- | --- |
| `quality.min_score` | 최소 점수(0~100)입니다. 미달하면 `qa report`가 종료 코드 1과 `QUALITY_SCORE_BELOW_MINIMUM`을 반환합니다. `--min-score` 옵션이 우선합니다. |
| `quality.glossary` | 기본 이름인 `glossary` 등과 다른 경로에 있는 용어집 페이지의 주소입니다. |
| `quality.exclude` | 운영용 예제 등 평가에서 제외할 페이지입니다. `rules`처럼 언어 디렉터리 기준 경로를 사용합니다. `*`는 이름 일부, `**`는 모든 하위 디렉터리와 일치합니다. |

## 내용 검토

자동 검사로는 내용의 정확성을 판단할 수 없습니다. `docara qa review-packet`으로 사람이나 AI 보조 도구가 검토할 질문을 생성하세요.

```bash
php vendor/bin/docara qa review-packet /ko/start/quick-start/ --env=production
php vendor/bin/docara qa review-packet --env=production
```

주소를 지정하면 한 페이지, 생략하면 사이트 전체가 대상입니다. `build_production.docara/review-packets/`에 기계 판독용 JSON과 사람이 읽을 Markdown을 저장합니다. 패킷에는 다음이 포함됩니다.

- 페이지마다 출처와 일치하는지, 독자가 이해할 수 있는지, 작업을 해결하는지, 예제가 실행되는지를 묻는 네 가지 질문
- ‘첫 단계 전에 모든 사전 조건을 명시했는가?’ 등 페이지 프로필별 질문
- 페이지 본문과 프로필, `audiences`에 지정한 독자, 추적 중인 원본
- 최근 `qa report`에서 발견한 문제
- 질문별 답변 형식: 판정(`pass`, `fail`, `unsure`), 근거 인용 및 수정 사항

`docara init`이 만드는 `AGENTS.md`에는 AI 보조 도구가 변경한 각 페이지에 `qa report`와 `qa review-packet`을 실행하도록 안내합니다. MCP에서도 `docara_qa_report`와 `docara_qa_review_packet`을 사용할 수 있습니다.

## 보고서가 검사하지 않는 항목

- 외부 링크는 검사하지 않습니다. 인터넷 연결 없이 동작하기 때문입니다.
- 사실과 예제의 정확성은 내용 검토 패킷의 질문으로 확인합니다.
- 화면 구성과 레이아웃은 브라우저에서 `docara qa smart`, `region`, `layout`으로 검사합니다. [CLI 명령어](/ko/reference/cli/#qa)

## 관련 문서

- [페이지 프로필](/ko/authoring/page-profiles/) — 페이지 유형별 필수 요소
- [문서 최신성](/ko/authoring/documentation-tracking/) — 최신성 검사의 기준 소스
- [문서 품질 오류](/ko/reference/errors/quality/) — 전체 검사 코드
- [CLI 명령어](/ko/reference/cli/#qa) — `qa report` 및 `qa review-packet` 옵션
- [빌드 검증](/ko/build/verify/)
