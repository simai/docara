---
description: "빈 프로젝트에서 첫 화면, 서비스의 장점, 가입 버튼이 있는 랜딩 페이지를 만드는 15분 실습입니다."
tags: [실습, landing, hero, 첫화면]
profile: tutorial
---

# 실습: 첫 랜딩 페이지

가상의 메모 서비스에 사용할 랜딩 페이지를 만듭니다. 첫 화면에 제목과 버튼을 배치하고 서비스의 장점 세 가지를 소개한 다음 가입을 안내합니다. 약 15분이 걸립니다.

다음 여섯 단계를 진행합니다.

1. 프로젝트를 만듭니다.
2. 랜딩 페이지 설정을 작성합니다.
3. 첫 화면을 추가합니다.
4. 장점을 소개합니다.
5. 가입을 유도하는 버튼을 추가합니다.
6. 사이트를 빌드하고 브라우저에서 엽니다.

[빠른 시작](/ko/start/quick-start/)과 마찬가지로 PHP 8.2 이상, Composer와 Node.js 20 이상이 필요합니다.

## 1. 프로젝트 만들기

```bash
mkdir notes-site
cd notes-site
composer require simai/docara:^3.0
php vendor/bin/docara init .
```

작은 영어 사이트가 생성됩니다. 홈페이지는 `content/en/index.md`에 있습니다.

## 2. 랜딩 페이지 설정하기

랜딩 페이지는 일반 페이지와 같은 방식으로 작성하지만 바깥 틀이 다릅니다. 사이드 메뉴가 없고 블록이 창 너비 전체를 사용합니다. 이 틀은 페이지 설정 파일에서 지정합니다. `content/en/product.page.json`을 만드세요.

```json {title="content/en/product.page.json"}
{
  "schema": "docara.page.v1",
  "title": "메모 서비스",
  "description": "메모 서비스의 기능과 시작 방법을 소개합니다.",
  "preset": "landing",
  "layout": { "container": { "max": 7 } },
  "navigation": { "hidden": true }
}
```

- `"preset": "landing"`은 랜딩 페이지의 틀을 선택합니다.
- `"navigation": { "hidden": true }`는 문서의 사이드 메뉴에서 이 페이지를 숨깁니다. 방문자는 보통 메뉴 대신 직접 링크를 통해 랜딩 페이지에 들어옵니다.

## 3. 첫 화면 추가하기

`content/en/product.md` 파일을 만들고 첫 화면을 작성하세요.

```markdown {title="content/en/product.md"}
:::hero {layout=centered padding=2xl}
# 필요한 메모를 바로 찾아보세요

메일과 채팅, 문서에 흩어진 메모를 모아 지금 작업하는 곳에서 보여 줍니다.

[무료로 시작하기](/getting-started/first-page/)
:::
```

[첫 화면](/ko/components/layout/hero/)에는 `#` 제목 하나, 설명, 버튼으로 표시할 링크를 넣습니다. `layout=centered`는 내용을 가운데 정렬하고 `padding=2xl`은 위아래 여백을 넓혀 줍니다.

## 4. 장점 소개하기

같은 파일에 이어서 작성하세요.

```markdown
## 주요 기능

:::features
- :icon[search]{size=2 container=square variant=tonal scheme=primary} **의미로 검색.** 정확한 표현이 기억나지 않아도 원하는 메모를 찾을 수 있습니다.
- :icon[sync]{size=2 container=square variant=tonal scheme=primary} **동기화.** 휴대전화와 컴퓨터에서 같은 메모를 확인하세요.
- :icon[lock]{size=2 container=square variant=tonal scheme=primary} **개인정보 보호.** 메모는 암호화하여 저장합니다.
:::
```

`features` 블록의 각 목록 항목이 아이콘, 굵은 제목, 본문이 있는 카드가 됩니다. 아이콘 이름은 [아이콘 문서](/ko/components/inline/icon/)에서 확인하세요.

## 5. 가입 버튼 추가하기

파일 끝에 다음 내용을 추가하세요.

```markdown
## 지금 사용해 보세요

처음 30일은 무료이며 카드 등록도 필요 없습니다.

:::cta
[계정 만들기](/getting-started/first-page/)
:::
```

`cta` 블록에는 링크 하나만 넣습니다. 제목과 안내 문구는 블록 앞에 일반 텍스트로 작성하세요.

## 6. 빌드하고 열기

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`http://127.0.0.1:8000/product/`를 여세요. 첫 화면에 ‘필요한 메모를 바로 찾아보세요’라는 제목과 버튼이 있고, 그 아래에 장점 카드 세 개와 ‘계정 만들기’ 버튼이 표시됩니다. 헤더 오른쪽의 톱니바퀴 메뉴에서 테마를 바꿔 밝은 테마와 어두운 테마 모두에서 확인하세요.

`Ctrl+C`로 미리보기를 종료합니다.

## 문제 해결

| 메시지 | 해결 방법 |
| --- | --- |
| `MARKDOWN_CTA_LINK_REQUIRED` | `cta` 안에는 링크 하나만 두고 제목과 본문은 블록 앞으로 옮기세요. |
| `MARKDOWN_BLOCK_UNCLOSED` | 블록 끝에 `:::` 줄이 없습니다. 모든 블록이 닫혔는지 확인하세요. |
| `MARKDOWN_HERO_H1_REQUIRED`, `MARKDOWN_HERO_STRUCTURE_INVALID` | 첫 화면은 `#` 제목 하나로 시작하고 본문, 링크, 이미지 순서로 작성하세요. |

다른 코드는 [콘텐츠 오류 목록](/ko/reference/errors/content/)을 참고하세요.

## 다음 단계

- 첫 화면에 그림을 추가하려면 `layout=split`을 사용하세요. [첫 화면](/ko/components/layout/hero/)에서 예시를 확인할 수 있습니다.
- 사용할 수 있는 블록은 [랜딩 페이지 블록](/ko/components/layout/landing-blocks/)을 참고하세요.
- 랜딩 페이지를 홈페이지로 사용할 수도 있습니다. [이 문서의 홈페이지](/ko/landing/)가 그 예입니다.
