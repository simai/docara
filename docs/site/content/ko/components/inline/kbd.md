---
description: "안내문에서 키와 키 조합을 본문 및 코드와 구별해 표시하는 방법입니다."
---

# 키보드 입력

키보드의 키를 안내문에서 본문이나 코드와 구별하여 표시합니다.

## 예제

:::example {label="키"}
```markdown
누르세요 :kbd[Esc], 키를 눌러 창을 닫습니다.
```
:::

## 마크업

```markdown
:kbd[Ctrl]
```

- 대괄호 안에는 키보드에 표시된 키 이름을 일반 텍스트로 적으세요. HTML은 해석되지 않으며 `<`와 `>`도 그대로 표시됩니다.
- 빈 키 `:kbd[]`를 쓰면 `CONTENT_COMPONENT_SLOT_REQUIRED` 오류로 빌드가 중단됩니다.

## 사용 예

### 키 조합

각 키를 따로 작성하고 사이에 일반 텍스트로 `+`를 넣으세요. SIMAI Framework는 `+`로 연결된 키를 하나의 조합으로 묶고 기호 없이 나란히 표시합니다. 키 사이에 ‘그런 다음’처럼 순서를 나타내는 단어가 있으면 각각 별도의 키로 표시됩니다.

:::example {label="키 조합"}
```markdown
검색을 열려면 다음 키를 누르세요: :kbd[⌘] + :kbd[K], 그런 다음 누르세요: :kbd[Enter].
```
:::

## 접근성

- 키는 SIMAI Framework의 `<kbd class="sf-kbd">` 요소로 표시됩니다. `⌘`나 `K`처럼 한 글자인 키는 정사각형입니다. 조합은 바깥쪽 `<kbd class="sf-kbd--group">` 요소에 키를 모아 표시하며 `+` 기호는 마크업에 `.sf-kbd-join` 요소로 남습니다. 스크린 리더는 이를 키보드 입력으로 인식합니다.
- `Esc`, `Enter`, `⌘`처럼 키보드에 적힌 이름이나 기호를 사용하세요.
- 메뉴 명령, 파일 이름, 코드는 일반 텍스트나 백틱으로 작성하세요.

## 매개변수

<!-- docara:component-parameters:start -->

매개변수가 없습니다.

<!-- docara:component-parameters:end -->

`:kbd[Esc]{size=1}`처럼 매개변수를 지정하면 `CONTENT_COMPONENT_PROP_UNKNOWN` 오류로 빌드가 중단됩니다.

## 관련 문서

- [배지](../badge/)
- [코드](../../code-and-data/code/)
