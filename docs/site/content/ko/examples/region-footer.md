---
description: "page.json의 footer 영역으로 HTML 없이 페이지 하단에 텍스트와 링크를 추가합니다."
---

# 페이지 바닥글

페이지 하단에 회사 소개 한 줄과 링크가 나타납니다. 기본적으로 바닥글은 꺼져 있으며 이 페이지에서만 켭니다.

::::example {src="/ko/demonstrator-results/region-footer/" label="결과"}
### page.json

:::code {src="../demonstrator-results/region-footer.page.json" lang=json highlight="7-30"}
:::

### 페이지 Markdown

:::code {src="../demonstrator-results/region-footer.md" lang=markdown}
:::
::::

예제 창의 페이지를 끝까지 스크롤하면 바닥글이 보입니다.

## 작동 방식

1. `footer` 영역은 기본적으로 모든 페이지에서 꺼져 있습니다. `"enabled": true`로 켭니다.
2. 바닥글에는 `docara.shell` 하나가 있으며 그 안에 문단과 링크를 넣습니다.
3. Docara가 위쪽 구분선과 여백을 적용합니다. 바닥글의 시작 위치는 메뉴 항목과 일치하므로 별도의 CSS가 필요하지 않습니다.

:::code {src="../demonstrator-results/region-footer.page.json" lang=json lines="7-30" highlight="2,7" dedent=true}
:::

## 변경할 수 있는 설정

| 매개변수 | 효과 |
|---|---|
| `enabled` | 바닥글 표시 여부 |
| `tag` | 요소 유형(`p`, `a`, `span`, `div`) |
| `text` | 요소 텍스트(최대 500자) |
| `href` | 링크 주소. 사이트 내부 경로나 `#앵커` |
| `utilities` | 여백, 배경, 배치에 사용할 SIMAI Framework 클래스 |

모든 페이지에 바닥글을 표시하려면 `layout`을 `docara.json`으로 옮기세요.

## 관련 문서

- [메뉴 아래 도움말](../region-sidebar/)
- [세 단계의 설정](../composition-inheritance/)
- [레이아웃 영역](/ko/settings/layout-and-regions/)
