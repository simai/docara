---
description: "줄 번호, 이름이 지정된 영역 또는 표식 줄을 기준으로 프로젝트 파일의 일부를 문서에 넣어 원본과 일치시킵니다."
---

# 파일에서 가져온 코드

프로젝트 파일의 일부를 Markdown에 복사하지 않고 표시합니다. 빌드 시 파일을 읽으므로 페이지의 코드가 게시 시점의 원본과 일치합니다.

## 예제

:::example {label="파일에서 가져온 코드"}
```markdown
:::code {src="../../../../snippets/install.ko.php" lines="1-8"}
:::
```
:::

## 마크업

```markdown
:::code {src="../../../../snippets/install.ko.php" lines="1-8"}
:::
```

- 블록 내부는 비웁니다. 코드는 `src` 파일에서 읽습니다. 경로는 페이지 폴더를 기준으로 하며 프로젝트 밖을 가리킬 수 없습니다.
- 파일 이름으로 언어와 제목을 정합니다. `lang`과 `title`로 직접 지정할 수도 있습니다.
- 범위를 지정할 때는 `lines`, `region`, 또는 `start_after`와 `end_before` 쌍 중 하나를 선택하세요. 방식을 섞으면 `MARKDOWN_CODE_OPTIONS_CONFLICT` 오류로 빌드가 중단됩니다.
- `highlight`, `numbers`, `focus`, `layout`은 [일반 코드 블록](../code/)과 같은 방식으로 작동합니다.

## 사용 예

### 파일의 줄 지정

`lines`에는 1부터 시작하는 한 줄(`4`)이나 범위(`4-12`)를 입력합니다. 끝 번호가 파일 길이를 넘으면 마지막 줄까지 표시합니다.

### 파일의 영역 지정

파일 언어에 맞는 주석으로 영역을 표시하세요. 예: `// #region build`와 `// #endregion build`. `# region build` 또는 `<!-- #region build -->`도 사용할 수 있습니다. 표식 줄 자체는 표시되지 않습니다.

:::example {label="영역 build 원본 파일 줄 번호 포함"}
```markdown
:::code {src="../../../../snippets/site-builder.php" region=build dedent=true numbers highlight=3}
:::
```
:::

`numbers`는 원본 파일의 줄 번호를 표시합니다. `highlight`는 선택한 조각의 첫 줄부터 셉니다. `dedent=true`로 모든 줄에 공통으로 붙은 들여쓰기를 제거할 수 있습니다.

### 표식 줄 사이의 코드

영역이 정의되어 있지 않다면 앞뒤 줄의 텍스트로 범위를 지정할 수 있습니다. `start_after`와 `end_before` 텍스트를 포함하는 줄은 결과에서 제외됩니다.

:::example {label="두 표식-사이의 코드"}
```markdown
:::code {src="../../../../snippets/site-builder.php" start_after="#region read" end_before="#endregion read"}
:::
```
:::

## 상태

### 빌드 시 검사

빌더는 파일을 읽기 전에 다음 조건을 검사합니다. 해당하는 문제가 있으면 빌드가 중단됩니다

- 절대 경로이거나 프로젝트 루트 밖으로 나가는 경로
- 파일이 없거나 디렉터리 또는 심볼릭 링크를 가리키는 경우
- 파일 크기가 1MiB보다 크거나 인코딩이 UTF-8이 아닌 경우
- `lines` 형식이 잘못되었거나 끝 번호가 시작 번호보다 작거나 시작 번호가 파일의 마지막 줄 너머인 경우
- `region` 영역 또는 `start_after`, `end_before` 텍스트가 파일에 없는 경우

오류 코드와 해결 방법은 오류 레퍼런스의 [파일에서 가져온 코드](/ko/reference/errors/content/#파일에서-코드-가져오기)에서 확인하세요.

## 접근성

- 일반 코드 블록과 모양과 동작이 같습니다. 복사, 줄바꿈, 변경 표시를 그대로 사용할 수 있습니다.
- 기본 제목은 파일 이름입니다. 파일의 일부만 표시한다면 `title="install.php, 설치"`처럼 내용을 설명하는 제목을 지정하세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `src`(필수) | 문자열 | — | 코드를 읽어 올 프로젝트 파일 경로입니다. |
| `lang` | 문자열 | `text` | 구문 강조에 사용할 언어입니다. |
| `lines` | 문자열 | — | 원본 파일에서 읽을 줄 범위입니다. 예: `10-24`. |
| `title` | 문자열 | — | 코드 위에 표시할 제목입니다. 생략하면 파일 이름을 표시합니다. |
| `highlight` | 문자열 | — | 강조할 줄 번호나 범위를 쉼표로 구분합니다. |
| `numbers` | 문자열 | `false` | 줄 번호를 표시하려면 `true` 또는 첫 줄 번호를 지정합니다. |
| `focus` | 문자열 | — | 집중해서 보여 줄 줄입니다. 나머지 줄은 흐리게 표시합니다. |
| `layout` | `default`, `terminal` | `default` | `terminal`은 블록을 터미널 창처럼 표시합니다. |
| `region` | 문자열 | — | 파일에 `#region`과 `#endregion` 주석으로 표시된 영역 이름입니다. |
| `start_after` | 문자열 | — | 시작 표식입니다. 이 줄 다음부터 코드를 읽습니다. |
| `end_before` | 문자열 | — | 종료 표식입니다. 이 줄 직전까지 코드를 읽습니다. |
| `dedent` | `true`, `false` | `false` | 선택한 모든 줄의 공통 들여쓰기를 제거합니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [코드](../code/)
- [대화형 예제](../../blocks/example/)에서 프로젝트의 공유 예제를 확인하세요.
- [프로젝트 파일](/ko/start/project-files/)
