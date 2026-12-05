---
description: Markdown으로 Docara 페이지를 작성하는 방법을 설명합니다. 메타데이터, 제목, 강조, 목록, 인용, 링크, 이미지, 표, 코드, 각주를 다룹니다.
tags: [markdown, 마크업, front-matter, 표, 링크, 각주]
---

# Markdown

Docara 페이지는 일반 Markdown 파일입니다. H1 제목 하나로 시작하고 H2~H6 제목, 문단, 목록, 링크, 이미지, 인용문, 코드, 표와 각주로 내용을 구성합니다. Markdown만으로 표현하기 어려울 때 컴포넌트를 사용하세요.

```markdown
# 설치

이 페이지를 마치면 무엇을 할 수 있는지 간략히 설명합니다.

## 절차

1. 패키지를 설치합니다.
2. 사이트를 초기화합니다.

| 명령 | 결과 |
| --- | --- |
| `docara build production` | 정적 프로덕션 디렉터리 |
```

## 페이지 메타데이터

H1 앞에서 두 개의 `---` 줄 사이에 메타데이터(front matter)를 넣을 수 있습니다.

```markdown
---
title: 설치
description: 첫 Docara 사이트를 준비합니다.
tags: [start, install]
draft: false
translation_key: guide.install
---

# 설치
```

이 블록은 다음 키만 허용합니다. 다른 키를 사용하면 [`FRONT_MATTER_KEY_UNKNOWN`](/ko/reference/errors/content/#페이지-메타데이터-front-matter) 오류로 빌드가 중단됩니다.

- `title`, `description`은 페이지 제목과 설명입니다.
- `tags`는 한 줄로 작성하는 목록입니다. 예를 들어 `tags: [배포, 게시]`로 지정하면 [검색](/ko/settings/search/#페이지-태그로-동의어-추가)에서 태그로 페이지를 찾습니다.
- `draft`는 `true` 또는 `false`입니다. 초안은 게시되지 않으며 공개 `--page`로도 빌드할 수 없습니다.
- `noindex`는 `true` 또는 `false`입니다. `true`이면 페이지를 게시하면서 `<meta name="robots" content="noindex">`를 추가하고 `sitemap.xml`과 `llms.txt`에서 제외합니다([사이트 주소](/ko/settings/site-address/) 참고). 사이트 내부 검색은 `<route>.page.json`의 `"search": {"indexed": false}`로 별도 설정합니다.
- `translation_key`는 같은 페이지의 번역본을 연결하는 고정 키입니다.
- `profile`은 기본 제공 [검사 프로필](/ko/authoring/page-profiles/)입니다. `landing`, `article`, `tutorial`, `how_to`, `reference`, `explanation` 중에서 선택합니다.
- `template`은 `docara.authoring.json`의 [페이지 템플릿](/ko/authoring/page-templates/)입니다. 어떤 절을 어떤 순서로 쓸지 지정합니다.
- `template_omit`에는 이 페이지에서 의도적으로 생략한 템플릿 절을 한 줄로 나열합니다. 예: `template_omit: [classes]`.
- `composition_recipe`는 프로젝트 기준 Composition Recipe JSON 설명 파일 경로입니다. [Composition Recipe 확장 헤더 예제](/ko/demonstrator-recipes/expanded/)를 참고하세요.
- `sources`는 페이지가 설명하는 코드 파일로, `sources: [ui-source:src/smart/settings/index.js]`처럼 한 줄 목록으로 작성합니다. `page_sources` 소스가 사용합니다. [문서 최신성](/ko/authoring/documentation-tracking/#페이지가-설명하는-파일)을 참고하세요.

메타데이터에는 레이아웃, HTML, 임의 필드를 넣을 수 없습니다. 오류 메시지에는 원본 파일, 행, 열이 표시됩니다. 나머지 페이지 설정은 같은 디렉터리의 `<page>.page.json`에 지정합니다. [사이트, 섹션, 페이지](/ko/settings/levels-and-inheritance/)를 참고하세요.

## 제목과 본문

제목으로 글을 구분하고 Markdown 강조 문법으로 중요한 단어를 표시합니다. HTML을 직접 작성할 필요가 없습니다.

:::example {label="제목과 강조"}
```markdown
## 프로젝트 설정

먼저 **필수 매개변수**를 지정한 뒤 *도움이 되는
설명*을 추가합니다. 오래된 권장 사항은 일시적으로
~~사용 중단~~으로 표시하고, 독자가 눈여겨볼 내용은
==강조 표시==할 수 있습니다.
```
:::

| 표기 | 용도 |
| --- | --- |
| `#` | 페이지 제목. 한 번 사용 |
| `##` | 주요 절 |
| `###` | 주요 절의 하위 절 |
| `####`~`######` | 더 세분해야 하는 경우에 사용 |

글자 크기 때문에 제목 단계를 건너뛰지 마세요. 모양은 테마가 결정하고 제목 단계는 문서 구조를 나타냅니다.

```markdown
**중요한 내용**
*의미 강조*
~~오래된 문구~~
==독자가 찾는 부분==
`매개변수_이름`
```

핵심 결과에는 굵은 글씨, 짧은 강조에는 기울임꼴, 오래된 문구에는 취소선, 명령이나 파일, 값에는 인라인 코드를 사용합니다. 등호 두 개로 감싸면 형광펜으로 칠한 것처럼 표시되어 예제에서 일치하는 부분 등을 쉽게 찾을 수 있습니다. Markdown 대신 임의의 HTML을 넣지 마세요.

절 제목 아래 설명처럼 짧은 항목 여러 개를 한 줄에 쓸 때는 양쪽에 공백을 둔 가운뎃점 `•`으로 구분합니다. 이 점은 본문보다 작고 옅게 줄 가운데 표시되며 화면 낭독기는 건너뜁니다.

:::example {label="한 줄의 구분 기호"}
```markdown
`appearance` • 기본값 `default` • [참고 문서](#제목과-본문)
```
:::

양쪽에 공백이 없는 점과 코드 내부의 점은 일반 문자로 표시됩니다.

제목마다 일정한 규칙으로 앵커가 생성되므로 특정 절에 링크할 수 있습니다. 규칙은 [읽기 환경](/ko/settings/reading/#앵커-생성-방식)에 설명되어 있습니다. 제목을 바꾸면 프래그먼트 주소도 바뀌므로 수정 후 `verify-static`을 다시 실행하세요.

## 목록과 인용문

목록은 항목이나 작업 순서를 보여 주고 인용문은 다른 출처에서 그대로 인용한 문장을 본문과 구분합니다.

:::example {label="목록과 인용문"}
```markdown
1. 설정을 확인합니다.
2. 문서를 빌드합니다.
3. 완성된 페이지를 엽니다.

> 좋은 문서는 독자가 작업을 끝낼 수 있도록 돕습니다.
```
:::

순서가 중요하지 않으면 글머리 기호 목록을 사용합니다.

- 간단한 용도
- 허용되는 매개변수
- 알아 둘 제약

순서가 있는 절차에는 번호 목록을 사용합니다.

1. Markdown을 준비합니다.
2. 빌드를 실행합니다.
3. 링크와 화면을 확인합니다.

중첩 목록은 세부 사항을 구분할 때 사용하되 지나치게 깊게 만들지 마세요.

인용문에는 출처도 표시할 수 있습니다.

> 독자가 하려는 일을 먼저 파악한 뒤 시스템 구조를 설명하세요. {author="글쓴이" source="출처 제목" href="https://example.com/source"}

```markdown
> 독자가 하려는 일을 먼저 파악한 뒤 시스템 구조를 설명하세요.
{author="글쓴이" source="출처 제목" href="https://example.com/source"}
```

`author`에는 저자, `source`에는 출판물 이름을 지정하고 `href`로 안전한 링크를 추가합니다. 모르는 항목은 비워 두세요. 출처를 지어내기보다 서명 없는 인용문을 쓰는 편이 낫습니다.

## 체크리스트와 정의 목록

작업 목록은 완료 상태를 표시합니다. 정의 목록은 용어와 뜻을 일반 문단과 구분해 보여 줍니다.

:::example {label="체크리스트와 정의 목록"}
```markdown
- [x] 독자가 하려는 일 설명하기
- [ ] 브라우저에서 예제 확인하기

레시피
: Docara가 자동으로 작성하는 개별 페이지의 빌드 계획입니다.

컴포지션 문서
: 영역, 섹션, 블록을 갖춘 완성된 페이지입니다.
```
:::

`[x]`는 완료, `[ ]`는 미완료입니다. 빌드된 페이지에서는 체크 상태를 변경할 수 없습니다. 독자의 응답을 받는 양식이 아니라 현재 상태를 보여 주기 때문입니다. 출시 전 지침이나 작업 계획에 적합하며, 상태를 변경하려면 페이지를 편집합니다.

정의할 용어를 한 줄에 쓰고 다음 줄을 콜론과 공백으로 시작합니다. 용어는 원하는 만큼 연이어 쓸 수 있으며 한 용어에 여러 정의를 붙일 수 있습니다.

용어 자리에 링크를 쓰면 제목이 링크가 되고 설명은 그 아래 옅은 색으로 표시됩니다. [시작하기](/ko/start/)의 목차가 이런 방식입니다.

```markdown
[빠른 시작](/ko/start/quick-start/)
: 빈 디렉터리에서 시작해 HTTP로 사이트를 열기까지 네 단계로 진행합니다.
```

## 링크와 이미지

링크는 독자를 다음 단계로 안내하고 이미지는 내용을 시각적으로 설명합니다. 이미지에는 접근성을 위한 설명을 덧붙이세요.

:::example {label="링크와 이미지"}
```markdown
[컴포넌트 카탈로그 열기](/ko/components/)

![Docara 로고](../../assets/docara-mark.svg)
```
:::

링크 문구만 읽어도 목적지를 알 수 있도록 작성하세요.

- [빠른 시작 읽기](/ko/start/quick-start/)
- [역링크 페이지 열기](/ko/components/blocks/backlinks/)
- [Docara 저장소 보기](https://github.com/simai/docara)

‘여기를 클릭’ 같은 문구는 피하세요. 사이트 페이지에는 사이트 루트 기준 경로를, 이미지에는 프로젝트 파일의 상대 경로를 사용합니다. 생성기가 필요한 위치에 `base_url`을 추가합니다. 안전하지 않은 프로토콜은 거부됩니다.

![16:9 영역 안의 Docara 로고](../../assets/docara-icon.svg){ratio=16/9 fit=contain}

| 매개변수 | 값 | 용도 |
| --- | --- | --- |
| `ratio` | `auto`, `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | 이미지 영역의 가로세로비 |
| `fit` | `cover`, `contain` | 영역을 채우도록 자르거나 이미지 전체 표시 |

```markdown
![일러스트레이션이 있는 페이지](../../assets/markdown-scene.webp){ratio=16/9 fit=contain}
```

대체 텍스트에는 이미지의 역할이 드러나야 합니다. 장식 이미지로 제목이나 지침을 대신하지 마세요. 설명과 가로세로비가 있는 이미지는 [일러스트레이션](/ko/components/images-and-files/figure/) 컴포넌트로 표시합니다.

## 표

표를 사용하면 여러 항목을 같은 기준으로 간결하게 비교할 수 있습니다. 좁은 화면에서는 표 영역 안에서 가로로 스크롤됩니다.

:::example {label="표"}
```markdown
| 파일 | 역할 |
| --- | --- |
| `docara.json` | 사이트 설정 |
| `section.json` | 섹션 설정 |
| `.page.json` | 개별 페이지 설정 |
```
:::

표는 매개변수, 호환성, 짧은 비교를 정리하기에 적합합니다. 셀에 긴 문단이나 중첩 목록을 넣어야 한다면 일반 절로 나누는 편이 읽기 쉽습니다.

| 기능 | 전체 빌드 | 개별 빌드 | 결과 |
| --- | --- | --- | --- |
| Markdown | 선택된 모든 페이지 | 선택한 경로 하나 | HTML |
| 링크 검사 | 전체 사이트 | 저장된 전체 빌드 컨텍스트 | 끊어진 링크 0개 |
| 탐색 | 공통 순서 | 같은 순서 | 같은 페이지 이동 |

첫 행에는 열 제목을, 두 번째 행에는 구분 기호를 씁니다. 일반적인 Markdown 표이므로 복잡한 대화형 데이터 표현을 정의하는 용도로 사용하지 마세요.

## 코드

백틱 세 개로 감싼 코드 블록은 기본적으로 읽기 쉬운 정적 `<pre><code>`입니다. 버전이 고정된 SIMAI Framework가 언어 제목, 접근성을 갖춘 복사 버튼, 구문 강조, 긴 줄 스크롤을 추가합니다. 복사하면 화면 요소를 제외한 코드만 담깁니다. 언어 사전이 없어도 코드는 안전한 일반 텍스트로 표시됩니다. 언어 뒤 중괄호로 파일명, 줄 번호, 강조할 줄, 집중 표시, 터미널 모양을 지정할 수 있습니다. 예: `` ```php {title="app.php" highlight="2-3" numbers} ``. 전체 매개변수와 프로젝트 파일의 일부를 삽입하는 방법은 [코드](/ko/components/code-and-data/code/)와 [파일에서 코드 가져오기](/ko/components/code-and-data/code-from-file/)를 참고하세요.

일반 코드 블록 안의 지시문은 실행되지 않고 텍스트로 표시되므로 컴포넌트 호출 예제를 안전하게 보여 줄 수 있습니다.

````markdown
```markdown
:::ui.<component>
{"<prop>":"<value>"}
:::
```
````

## 각주와 출처

각주는 본문 흐름을 끊지 않고 설명이나 확인 가능한 출처를 덧붙입니다. 독자는 주석으로 이동한 뒤 원래 위치로 돌아올 수 있습니다.

:::example {label="각주"}
```markdown
Docara는 Markdown으로 문서를 빌드합니다.[^source]

[^source]: 프로젝트 안내서의 최신 버전과 게시 주소.
```
:::

`[^`와 `]` 사이에는 `source`, `api`, 숫자처럼 짧고 안정적인 표지를 넣습니다. 같은 표지가 본문의 참조와 아래쪽 정의 하나를 연결합니다.

| 요소 | 용도 |
| --- | --- |
| `[^source]` | 본문에서 각주 참조 |
| `[^source]: ...` | 주석 내용 또는 출처 설명 |
| 게시 주소 | 독자가 내용을 확인할 수 있는 위치 |

본문만으로도 내용을 이해할 수 있어야 합니다. 외부 출처에 근거한 내용에는 저자, 제목, 버전 또는 날짜, 접근 가능한 주소를 기재하세요.

## 컴포넌트가 필요한 경우

원시 HTML은 제거됩니다. 기본 Markdown만으로 충분하지 않다면 다음과 같이 진행합니다.

1. [컴포넌트 카탈로그](/ko/components/)를 엽니다.
2. 상태가 `supported`인 항목을 고릅니다.
3. 컴포넌트 페이지에서 정확한 호출 구문을 복사합니다.
4. 사이트를 다시 빌드하고 검사합니다.

스타일이 적용된 띠 영역에는 [Surface](/ko/components/layout/surface/), 첫 화면에는 [Hero](/ko/components/layout/hero/)를 사용합니다. Hero, Showcase, Promo에는 이미 공통 Surface 스타일이 적용됩니다. 이들을 Surface에 중첩하거나 CSS, 템플릿 경로, 별도 배경을 추가하지 마세요.

오래된 페이지나 다른 프로젝트에서 컴포넌트 매개변수를 복사하지 마세요. 정확한 사용 규약은 현재 빌드의 컴포넌트 카탈로그에서, 설명은 해당 컴포넌트 페이지에서 확인합니다. 전체 구조는 [컴포넌트 작동 방식](/ko/start/component-model/)에 설명되어 있습니다.

## 확인

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

`verify-static`은 존재하지 않는 페이지나 앵커로 향하는 링크, 중복 HTML `id`, 잘못된 프래그먼트 인코딩을 찾습니다.

## 관련 문서

- [메뉴와 섹션](/ko/authoring/navigation/) — 페이지가 메뉴에 포함되는 방식
- [컴포넌트 카탈로그](/ko/components/)
- [페이지 오류 코드](/ko/reference/errors/content/)
