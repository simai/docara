---
description: "Docara 코드 블록에서 언어와 파일 이름, 구문 강조, 줄 번호, 줄 강조, 변경 내용, 포커스, 터미널, 복사, 줄바꿈을 설정합니다."
---

# 코드

백틱 세 개로 감싼 HTML, PHP, JSON, 터미널 명령, 설정 또는 일반 텍스트는 모두 코드 블록이 됩니다. Docara는 코드를 실행하지 않고 공백과 줄바꿈을 유지하며 구문 강조와 복사 기능을 제공합니다.

## 예제

:::example {label="코드 블록"}
````markdown
```php {title="config/app.php"}
return [
    'name' => 'Docara',
];
```
````
:::

## 마크업

~~~markdown
```php {title="install.php" highlight=2 numbers}
<?php
echo '완료';
```
~~~

- 코드 펜스 여는 백틱 바로 다음에 언어를 적으세요. 언어에 따라 구문 강조가 적용되고 블록 제목에 언어가 표시됩니다. 생략하면 제목은 `Code`입니다.
- 언어 다음 중괄호 안에 매개변수를 순서에 관계없이 작성합니다. `numbers`처럼 값이 없는 매개변수는 기능을 켭니다.
- 블록의 첫 줄을 1로 셉니다. 줄 번호가 블록 길이를 넘거나 범위를 거꾸로 입력하면 `MARKDOWN_CODE_RANGE_INVALID` 오류로 빌드가 중단됩니다.

MkDocs Material처럼 언어 다음에 이름으로 매개변수를 지정하며 Docara에서는 중괄호로 감쌉니다. VitePress와 같이 변경 주석 `[!code ++]`를 지원하며 `` ```js{1,4-6} `` 형식으로 줄을 강조할 수 있습니다.

코드 블록은 SIMAI Framework의 구문 강조 컴포넌트(`sf-highlight`)를 사용합니다.

## 사용 예

### 줄 강조와 줄 번호

`highlight`는 줄을 강조하고 `numbers`는 줄 번호를 표시합니다. `numbers=42`처럼 원본 파일의 줄 번호로 시작할 수 있습니다.

:::example {label="강조된 줄과 줄 번호"}
````markdown
```php {highlight="2-3" numbers}
$site = new Site('docs');
$site->theme('light');
$site->build();
echo '완료';
```
````
:::

### 코드 변경 표시

추가나 삭제를 표시하려면 해당 언어의 주석 문법으로 줄 끝에 `// [!code ++]`, `# [!code --]`, `<!-- [!code ++] -->` 같은 표식을 붙이세요. Docara는 화면에 표시할 때 표식을 제거합니다.

| 레이블 | 의미 |
| --- | --- |
| `[!code ++]` | 추가된 줄 |
| `[!code --]` | 삭제된 줄 |
| `[!code focus]` | 포커스된 줄 |
| `[!code highlight]` | 강조된 줄 |

:::example {label="추가된 줄과 삭제된 줄"}
````markdown
```js
const site = createSite();
site.build(); // [!code --]
await site.build(); // [!code ++]
```
````
:::

표식 자체를 보여 주려면 느낌표를 두 개 사용하세요. `[!!code ++]`는 `[!code ++]`로 표시됩니다. `markdown` 블록에서는 예제 마크업을 그대로 보여 주기 위해 표식을 해석하지 않습니다.

### 포커스

`focus`는 지정한 줄만 선명하게 표시하고 나머지를 흐리게 합니다. 블록에 포인터를 올리거나 키보드로 포커스를 옮기면 모든 줄이 다시 보입니다.

:::example {label="한 줄에 포커스"}
````markdown
```js {focus=2}
const site = createSite();
site.theme('dark');
site.build();
```
````
:::

### 터미널

`layout=terminal`은 블록을 터미널 창처럼 표시합니다. `$ `로 시작하는 줄을 명령으로 취급하고 `$` 기호는 별도로 표시해 복사에서 제외합니다. 나머지 줄은 명령 출력입니다.

:::example {label="터미널 명령과 출력"}
````markdown
```bash {layout=terminal}
$ composer require simai/docara
Using version ^3.9 for simai/docara
$ php vendor/bin/docara build
Built 12 page(s) into build_local.
```
````
:::

## 상태

### 긴 줄 자동 줄바꿈

긴 줄은 기본적으로 블록 안에서 가로로 스크롤되므로 페이지가 넓어지지 않습니다. 줄바꿈 버튼으로 화면에 맞게 표시할 수 있으며 원본, 들여쓰기, 복사 결과는 그대로입니다. 선택은 브라우저에 저장되며 페이지의 모든 코드 블록에 적용됩니다.

사이트, 섹션 또는 페이지의 `code.wrap` 설정으로 버튼을 끌 수 있습니다

```json
{
  "code": {
    "wrap": false
  }
}
```

### 복사

복사 버튼은 재사용할 코드만 복사합니다

- 줄 번호, 더하기·빼기 기호, `[!code …]` 표식은 제외합니다
- 삭제된 줄은 제외하고 변경 후의 코드만 복사합니다
- 터미널에서는 `$` 기호와 출력을 제외한 명령만 복사합니다.

## 접근성

- Tab 키로 복사 및 줄바꿈 버튼에 포커스를 옮길 수 있습니다. 키보드로 이동하면 포커스 테두리가 표시됩니다.
- 추가된 줄은 ‘+’와 녹색 배경, 삭제된 줄은 ‘−’와 빨간색 배경으로 표시해 색 없이도 차이를 알 수 있습니다. 스크린 리더는 해당 줄 앞에서 추가 또는 삭제 상태를 읽습니다. 레이블은 `lang.json`의 `code.added`, `code.removed`에서 변경할 수 있습니다.
- 예제에 비밀번호, 토큰 등 비밀 정보를 넣지 마세요. 실행이 필요한 코드라면 환경과 예상 결과를 별도로 설명하세요.

## 매개변수

<!-- docara:component-parameters:start -->

| 매개변수 | 허용값 | 기본값 | 설명 |
| --- | --- | --- | --- |
| `title` | 문자열 | — | 파일 이름 등 코드 위에 표시할 제목입니다. 생략하면 언어가 표시됩니다. |
| `highlight` | 문자열 | — | 강조할 줄 번호 또는 범위를 쉼표로 구분합니다. 예: `1,4-6`. |
| `numbers` | 문자열 | `false` | 줄 번호를 표시하려면 `true` 또는 첫 줄 번호를 지정합니다. |
| `focus` | 문자열 | — | 포커스할 줄입니다. 나머지는 흐리게 표시합니다. 형식은 `highlight`와 같습니다. |
| `layout` | `default`, `terminal` | `default` | `terminal`은 명령 앞에 `$` 프롬프트가 있는 터미널 창 모양으로 표시합니다. |

<!-- docara:component-parameters:end -->

## 관련 문서

- [파일에서 가져온 코드](../code-from-file/)는 같은 매개변수를 사용해 프로젝트 파일의 일부를 표시합니다.
- [Markdown에서 코드 작성](/ko/authoring/markdown/#코드)
- [대화형 예제](../../blocks/example/)
