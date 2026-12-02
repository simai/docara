---
description: "파일을 내려받기 전에 이름, 형식, 크기, 체크섬을 확인할 수 있도록 다운로드 블록을 작성합니다."
---

# 다운로드

다운로드 블록은 파일을 내려받는 동작을 명확히 표시합니다. 독자는 클릭하기 전에 파일 이름과 형식, 크기, 필요한 경우 체크섬을 볼 수 있습니다.

## 예제

:::example {label="다운로드"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB"}
[로고 다운로드: Docara](../../../assets/docara-mark.svg)
:::
```
:::

## 마크업

```markdown
:::download {title="archive.zip" format="ZIP" file_size="4,8 MB"}
[압축 파일 다운로드](../../../files/archive.zip)
:::
```

- 블록 안에는 파일로 연결되는 Markdown 링크를 정확히 하나만 넣으세요. 링크가 없으면 빌드가 중단됩니다.
- 링크 텍스트가 버튼 레이블이 됩니다. 무엇을 내려받는지 알 수 있도록 동작과 파일 이름을 적으세요.
- 모든 매개변수는 선택 사항입니다. 생략하면 다운로드 버튼만 표시됩니다.

## 사용 예

### 파일 정보

`title`, `format`, `file_size`, `checksum`이 버튼 옆에 표시됩니다. 확인한 값만 입력하세요.

:::example {label="체크섬 포함"}
```markdown
:::download {title="docara-mark.svg" format="SVG" file_size="1 KB" checksum="SHA-256: 061e…fa90"}
[다운로드 후 확인](../../../assets/docara-mark.svg)
:::
```
:::

### 동작

`action=download`는 파일 저장을 제안하고 `action=open`은 브라우저에서 엽니다. PDF나 이미지는 브라우저에서 열 수 있습니다.

:::example {label="브라우저에서 열기"}
```markdown
:::download {title="docara-mark.svg" format="SVG" action=open}
[로고 열기: Docara](../../../assets/docara-mark.svg)
:::
```
:::

## 접근성

- 버튼은 링크입니다. Tab 키로 포커스를 옮기고 Enter 키로 실행합니다.
- 스크린 리더는 링크 텍스트를 이름으로 읽습니다. ‘다운로드’보다는 ‘문서 압축 파일 다운로드’처럼 구체적으로 작성하세요.
- 버튼 옆에 형식과 크기를 텍스트로 표시하므로 누르기 전에 어떤 파일인지 알 수 있습니다.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `title` | 문자열 | — | 독자에게 보이는 파일 이름입니다. 이전 이름인 `name`도 허용되지만 경고가 표시됩니다. |
| `format` | 문자열 | — | 파일 형식입니다. 예: `PDF`, `ZIP`. |
| `file_size` | 문자열 | — | 파일 크기입니다. 예: `2 MB`. 이전 이름인 `size`도 허용되지만 경고가 표시됩니다. |
| `checksum` | 문자열 | — | 파일을 검증할 체크섬입니다. |
| `action` | `download`, `open` | `download` | `download`는 파일을 내려받고 `open`은 브라우저에서 엽니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- 파일 정보 없이 이동만 하려면 [링크 버튼](../../inline/button/)을 사용하세요.
- [일러스트레이션](../figure/)
- [링크와 이미지](/ko/authoring/markdown/#링크와-이미지)
