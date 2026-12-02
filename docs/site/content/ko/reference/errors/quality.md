---
description: "docara qa report가 검사하는 문서 완성도, 최신성, 찾기 용이성, 가독성, 접근성 및 링크 문제의 원인과 해결 방법입니다."
tags: [품질, 점수, 오류]
---

# 문서 품질 오류

[`docara qa report`](/ko/authoring/documentation-quality/)가 반환하는 코드입니다. `quality-report.json`의 페이지별 결과와 ‘Fix first’ 목록에서 확인할 수 있습니다. 이 항목들은 빌드를 중단하지 않습니다. warning은 독자가 이용 중 어려움을 겪을 가능성이 높다는 뜻이고, advice는 작성자가 검토할 항목입니다. 실패한 검사마다 해당 페이지의 그룹 점수에서 warning은 25점, advice는 10점을 뺍니다.

## 완성도

| 코드 | 심각도 | 원인 및 해결 방법 |
| --- | --- | --- |
| `QUALITY_PROFILE_PART_MISSING` | warning | 번호 매긴 단계처럼 프로필에 필요한 내용이 없습니다. 추정한 프로필이면 심각도는 advice입니다. **해결 방법:** 빠진 내용을 추가하거나 적절한 프로필을 지정하세요. 자세한 결과는 `docara validate page <주소>`에서 확인하세요. |
| `QUALITY_TEMPLATE_MISMATCH` | warning | 페이지가 `docara.authoring.json`의 템플릿과 다릅니다. 필수 섹션이나 라이브 예제가 없거나, 섹션이 추가됐거나 순서가 다르거나, 자동 생성 영역을 직접 편집했습니다. **해결 방법:** 템플릿에 맞추고 의도적으로 생략한 섹션은 `template_omit`에 지정하세요. 생성 영역은 생성기를 다시 실행하세요. `docara validate page <주소>` 및 [페이지 템플릿](/en/authoring/page-templates/)을 참고하세요. |
| `QUALITY_DESCRIPTION_MISSING` | warning | front matter와 `<page>.page.json` 모두에 `description`이 없습니다. 첫 단락에서 자동으로 가져온 설명은 집계하지 않습니다. **해결 방법:** 독자가 이 페이지에서 얻을 내용을 한 문장으로 작성하세요. |
| `QUALITY_DESCRIPTION_LENGTH` | advice | 설명이 40자 미만이거나 160자를 초과합니다. **해결 방법:** 지정 범위 내의 한 문장으로 작성하세요. |
| `QUALITY_PAGE_STUB` | warning | 코드 블록 밖의 본문이 80단어 미만입니다. **해결 방법:** 내용을 보완하거나 관련 페이지와 합치거나 `draft: true`로 표시하세요. |
| `QUALITY_PLACEHOLDER_LEFT` | warning | `docara scaffold page`가 생성한 템플릿의 안내 문구가 본문에 남았습니다. 코드 블록 안은 제외합니다. **해결 방법:** 안내 문구를 실제 내용으로 바꾸세요. |
| `QUALITY_DRAFT_LINKED` | warning | 게시되지 않은 `draft: true` 페이지로 연결됩니다. **해결 방법:** 초안을 게시하거나 링크를 제거하세요. |

## 최신성

| 코드 | 심각도 | 원인 및 해결 방법 |
| --- | --- | --- |
| `QUALITY_SOURCE_CHANGED` | warning | 마지막 대조 이후 추적 중인 원본이 변경됐습니다. [문서 추적](/ko/authoring/documentation-tracking/)을 사용할 때만 적용됩니다. **해결 방법:** 페이지를 업데이트하고 `docara documentation plan`과 `apply`로 대조 결과를 승인하세요. |

## 찾기 용이성

| 코드 | 심각도 | 원인 및 해결 방법 |
| --- | --- | --- |
| `QUALITY_NOT_IN_NAVIGATION` | advice | 사이트의 어느 메뉴에서도 이 페이지로 갈 수 없습니다. **해결 방법:** 메뉴에 표시하거나 섹션 개요 페이지에서 링크하세요. |
| `QUALITY_NOT_IN_SEARCH` | advice | 검색이 활성화됐지만 페이지가 색인에 없습니다. **해결 방법:** `search.indexed: false`를 없애거나 운영용 페이지라면 `quality.exclude`로 평가 대상에서 제외하세요. |
| `QUALITY_ORPHAN_PAGE` | warning | 다른 페이지 본문에서 이 페이지로 연결하는 링크가 없습니다. 메뉴 링크는 집계하지 않으며 언어별 홈페이지는 검사 대상에서 제외합니다. **해결 방법:** 독자가 앞서 읽는 페이지에 링크를 추가하세요. |
| `QUALITY_NO_RELATED_LINKS` | advice | 본문에 사이트 내부 링크와 관련 문서 섹션이 모두 없습니다. **해결 방법:** 본문이나 관련 문서 섹션에 링크를 추가하세요. |
| `QUALITY_TOPIC_UNCLEAR` | advice | 페이지에 태그가 없고, 제목의 네 글자 이상 단어가 설명이나 첫 단락에 활용형으로도 나타나지 않습니다. **해결 방법:** `tags`를 추가하거나 설명에서 제목의 주제를 명시하세요. |

## 가독성

| 코드 | 심각도 | 원인 및 해결 방법 |
| --- | --- | --- |
| `QUALITY_SENTENCES_LONG` | advice | 문장당 평균 길이가 20단어를 초과합니다. 인라인 코드는 한 단어로 계산하며 표와 아이콘 목록 같은 코드 이름 나열은 제외합니다. **해결 방법:** 한 문장에 한 가지 내용을 담도록 긴 문장을 나누세요. |
| `QUALITY_SENTENCE_TOO_LONG` | advice | 문장 하나가 40단어를 초과합니다. 표와 코드 이름 나열은 제외합니다. **해결 방법:** 두세 문장으로 나누세요. |
| `QUALITY_PAGE_TOO_LONG` | advice | 코드 블록 밖의 본문이 2,500단어를 초과합니다. **해결 방법:** 작업이나 주제에 따라 페이지를 나누세요. |
| `QUALITY_NO_SUBHEADINGS` | advice | 600단어를 초과하지만 `##` 섹션이 없습니다. **해결 방법:** 내용을 빠르게 훑어볼 수 있도록 섹션을 추가하세요. |
| `QUALITY_HEADING_TOO_DEEP` | advice | 5단계 또는 6단계 제목이 있습니다. **해결 방법:** 제목을 4단계 이내로 구성하거나 페이지를 나누세요. |
| `QUALITY_LATIN_HEAVY` | advice | 비라틴 문자 언어인데 코드 밖 단어의 25%를 초과하는 단어가 라틴 문자로 작성됐습니다. **해결 방법:** 용어를 번역하거나 설명하고 파일 이름, 필드와 명령은 코드로 표시하세요. |
| `QUALITY_TERM_NOT_IN_GLOSSARY` | advice | 적어도 두 번씩 등장하는 영문 용어 세 개 이상이 사이트 용어집에 없습니다. source, output, title 같은 일반 단어는 제외하며, 용어집이 있는 사이트에서만 검사합니다. **해결 방법:** 용어집에 설명을 추가하거나 쉬운 표현으로 바꾸세요. |

## 접근성

| 코드 | 심각도 | 원인 및 해결 방법 |
| --- | --- | --- |
| `QUALITY_IMAGE_ALT_MISSING` | warning | 이미지에 대체 텍스트가 없습니다. **해결 방법:** `![빌드 흐름](scheme.png)`처럼 이미지 내용을 설명하세요. |
| `QUALITY_LINK_TEXT_GENERIC` | warning | 링크 문구가 비어 있거나 ‘여기’, ‘자세히’, ‘click here’처럼 목적지를 설명하지 않습니다. **해결 방법:** `[사이트 게시](/ko/build/publish/)`처럼 목적지를 명시하세요. |
| `QUALITY_HEADING_ORDER` | warning | 페이지가 단일 `#` 제목으로 시작하지 않거나 같은 수준의 제목이 여러 개 있습니다. **해결 방법:** 페이지 맨 앞에 `#` 제목을 하나만 남기세요. |
| `QUALITY_HEADING_LEVEL_SKIPPED` | warning | `##` 다음에 `####`가 오는 등 제목 단계를 건너뜁니다. **해결 방법:** 하위 제목은 한 단계씩 낮추세요. |
| `QUALITY_TABLE_HEADER_MISSING` | warning | 표에 머리글 행이 없습니다. **해결 방법:** 첫 행에 열 이름을 추가하세요. |
| `QUALITY_LANG_MISSING` | warning | 빌드된 페이지에 `lang`이 없거나 페이지 언어와 다릅니다. **해결 방법:** `docara.json`의 페이지 언어를 확인하세요. 빌드가 이 값으로 `lang`을 생성합니다. |

## 링크

| 코드 | 심각도 | 원인 및 해결 방법 |
| --- | --- | --- |
| `QUALITY_LINK_BROKEN` | warning | 본문 링크가 빌드에 없는 페이지나 파일을 가리키거나 사이트 범위를 벗어납니다. **해결 방법:** 주소를 수정하거나 누락된 페이지를 복원하세요. |
| `QUALITY_ANCHOR_MISSING` | warning | 대상 페이지에 링크의 `#…` 프래그먼트가 없습니다. **해결 방법:** 현재 제목에 맞는 프래그먼트를 지정하세요. 제목을 바꾸면 프래그먼트도 바뀝니다. |

## 명령 실행 오류

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `QUALITY_BUILD_MISSING` | 검사할 전체 빌드가 없습니다. `build_<env>/_docara/`에 `page-metadata.json`이 없습니다. **해결 방법:** `--page` 없이 `docara build <env>`를 실행하고 같은 `--env`로 보고서를 다시 생성하세요. |
| `QUALITY_ENVIRONMENT_INVALID` | `--env`의 환경 이름에 허용되지 않는 문자가 있습니다. **해결 방법:** `docara build`와 같이 문자, 숫자, `_`, `-`를 사용하세요. |
| `QUALITY_MIN_SCORE_INVALID` | `--min-score`가 0~100의 정수가 아닙니다. **해결 방법:** `--min-score=80`처럼 정수를 지정하세요. |
| `QUALITY_TOP_INVALID` | `--top`이 정수가 아닙니다. **해결 방법:** `--top=15`처럼 정수를 지정하세요. |
| `QUALITY_OUTPUT_UNSAFE` | `build_<env>.docara` 또는 보고서 파일이 심볼릭 링크이거나 디렉터리 형식 또는 쓰기에 문제가 있습니다. **해결 방법:** 링크를 제거한 뒤 다시 빌드하세요. |
| `QUALITY_SCORE_BELOW_MINIMUM` | 엄격 모드에서 점수가 `--min-score` 또는 `quality.min_score`보다 낮아 종료 코드 1을 반환했습니다. **해결 방법:** ‘Fix first’ 항목을 수정하거나 기준 점수를 낮추세요. |

## 관련 문서

- [문서 품질](/ko/authoring/documentation-quality/) — 점수 계산 방법
- [페이지 프로필](/en/authoring/page-profiles/)
- [오류 코드](/ko/reference/errors/)
