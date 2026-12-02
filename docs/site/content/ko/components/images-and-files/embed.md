---
description: "독자의 동작에 따라 동영상, 지도 등 외부 콘텐츠를 로드하고 화면 크기에 맞는 비율로 표시합니다."
---

# 외부 콘텐츠 삽입

동영상, 지도 또는 신뢰할 수 있는 다른 콘텐츠를 일정한 비율의 프레임에 표시합니다. 독자가 직접 실행하기 전에는 외부 사이트로 요청을 보내지 않습니다.

## 예제

:::example {label="삽입 동영상"}
```markdown
:::embed {provider=video label="외부 데모"}
[삽입 콘텐츠 열기](https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ)
:::
```
:::

## 마크업

```markdown
:::embed {provider=map ratio=4/3 label="대화형 지도"}
[지도 열기](https://www.openstreetmap.org/export/embed.html)
:::
```

- 블록 안에 Markdown 링크 하나를 작성하세요. URL이 삽입 대상이며 링크 텍스트가 로드 버튼의 레이블이 됩니다.
- 빌드할 때 주소를 검사합니다. 허용되지 않는 주소이면 `MARKDOWN_EMBED_ORIGIN_FORBIDDEN` 오류로 빌드가 중단됩니다.

## 사용 예

### 제공자

`provider`에 따라 허용하는 주소가 달라집니다

| `provider` | 허용되는 주소 |
| --- | --- |
| `generic` | 현재 사이트의 루트 기준 경로만 허용합니다. 예: `/demo/widget/` |
| `video` | `https`만 허용합니다: `youtube.com`, `www.youtube.com`, `youtube-nocookie.com`, `www.youtube-nocookie.com`, `player.vimeo.com` |
| `map` | `https`만 허용합니다: `openstreetmap.org`, `www.openstreetmap.org` |
| `external` | `consent=required`일 때만 임의의 `https` 주소를 사용할 수 있습니다 |

:::example {label="지도와 외부 위젯"}
```markdown
:::embed {provider=map ratio=4/3 label="대화형 지도"}
[지도 열기](https://www.openstreetmap.org/export/embed.html)
:::

:::embed {provider=external ratio=1/1 label="외부 위젯"}
[외부 위젯 열기](https://example.com/)
:::
```
:::

### 가로세로 비율

`ratio`로 프레임의 가로세로 비율을 지정합니다. 처음부터 공간을 확보하므로 콘텐츠가 로드되어도 페이지 위치가 바뀌지 않습니다.

## 상태

### 동의 전

`consent=required`이면 콘텐츠 대신 로드 버튼이 표시됩니다. 버튼을 누르면 같은 위치에 프레임이 로드됩니다.

### 즉시 로드

`consent=none`은 페이지를 열 때 바로 콘텐츠를 로드합니다. 같은 사이트의 주소에만 허용됩니다. 동영상, 지도, 외부 위젯에는 항상 독자의 동작이 필요합니다.

## 접근성

- 로드 전에는 링크 텍스트가 적힌 버튼이 표시됩니다. Tab 키로 버튼에 포커스를 옮길 수 있습니다.
- `label`은 스크린 리더에 제공할 프레임 이름입니다. 화면에는 나타나지 않지만 생략하면 프레임에 이름이 없으므로 항상 입력하세요.
- 프레임은 격리되어 있으며 삽입된 사이트는 문서 페이지에 접근할 수 없습니다.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `provider` | `generic`, `video`, `map`, `external` | `generic` | 삽입 유형입니다. `generic`은 페이지, `video`는 동영상, `map`은 지도, `external`은 외부 서비스입니다. |
| `id` | 문자열 | — | 페이지 안에서 `#id`로 연결할 수 있는 블록 앵커입니다. 라틴 문자, 숫자, 마침표, 하이픈, 밑줄을 사용할 수 있습니다. |
| `ratio` | `1/1`, `4/3`, `3/2`, `16/9`, `21/9` | `16/9` | 프레임의 가로세로 비율입니다. |
| `label` | 문자열 | `Embedded content` | 스크린 리더에서 읽을 콘텐츠 이름입니다. 이전 이름인 `title`도 허용되지만 경고가 표시됩니다. |
| `consent` | `required`, `none` | `required` | `required`는 독자가 동의한 후에만, `none`은 즉시 로드합니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [격리된 HTML](../../code-and-data/html/)
- [일러스트레이션](../figure/)
- [보안](/ko/reference/security-and-errors/)
