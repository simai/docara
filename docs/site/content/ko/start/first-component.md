---
description: "20분 실습으로 프로젝트 컴포넌트의 기본 파일을 생성하고 SIMAI Framework 클래스로 꾸민 뒤 페이지에 추가합니다."
tags: [실습, project-component, smart, scaffold]
profile: tutorial
---

# 실습: 첫 프로젝트 컴포넌트

기본 블록만으로 표현하기 어려운 내용은 프로젝트 자체 컴포넌트로 만들 수 있습니다. 이 실습에서는 제목과 본문이 있는 공지 카드를 SIMAI Framework 클래스로 꾸미고 홈페이지에 추가합니다. 약 20분이 걸립니다.

다음 여섯 단계를 진행합니다.

1. 프로젝트 컴포넌트의 네임스페이스를 선언합니다.
2. 기본 파일 생성 계획을 확인합니다.
3. 계획을 적용합니다.
4. 템플릿을 꾸밉니다.
5. 페이지에 컴포넌트를 추가합니다.
6. 사이트를 빌드하고 결과를 확인합니다.

[빠른 시작](/ko/start/quick-start/)에서 만든 프로젝트가 필요합니다. 아래 예시는 `php vendor/bin/docara init .`으로 만든 기본 영어 프로젝트를 사용합니다.

## 1. 네임스페이스 선언하기

프로젝트의 모든 컴포넌트는 같은 이름으로 시작합니다. 이 접두사가 내장 컴포넌트와의 이름 충돌을 막습니다. `docara.json`에 `smart` 필드를 추가하세요.

```json {title="docara.json"}
{
  "smart": { "namespace": "project" }
}
```

다른 필드는 그대로 두세요. `ui`와 `docara`는 내장 컴포넌트가 사용하는 이름입니다.

## 2. 생성 계획 확인하기

```bash
php vendor/bin/docara scaffold smart project.notice-card --dry-run
```

이 명령은 파일을 쓰지 않습니다. 생성할 파일 목록을 보여 주고 `plan_id` 필드에 계획 ID를 반환합니다.

```text
"plan_id": "3fe97af5…"
```

## 3. 계획 적용하기

계획 ID 전체를 전달하세요.

```bash
php vendor/bin/docara scaffold --apply=<plan_id>
```

다음 세 파일이 생성됩니다.

```text
smart/project.notice-card/
  manifest.json          매개변수, 용도, 접근성 설명
  view/default.json      기본 보기
  template/default.php   HTML 출력 템플릿
```

`manifest.json`에는 필수 매개변수 `title`과 `text`가 이미 선언되어 있습니다. 생성된 컴포넌트를 검사하세요.

```bash
php vendor/bin/docara validate smart project.notice-card
```

응답의 모든 검사 항목에 `PASS`가 표시되어야 합니다.

## 4. 템플릿 꾸미기

템플릿은 `$props`로 매개변수를 받아 HTML을 출력합니다. `smart/project.notice-card/template/default.php`의 내용을 다음과 같이 바꾸세요.

```php {title="smart/project.notice-card/template/default.php"}
<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($props['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$text = htmlspecialchars((string) ($props['text'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo '<aside data-docara-smart="project.notice-card" class="flex flex-col gap-1/2 p-2 radius-surface border bg-surface-page m-bottom-1">'
    . '<strong>' . $title . '</strong>'
    . '<p class="m-0">' . $text . '</p>'
    . '</aside>';
```

- `htmlspecialchars`는 매개변수에 전달된 문자열을 이스케이프해 마크업으로 해석되지 않도록 합니다. 이 호출을 유지하세요.
- `flex`, `p-2`, `radius-surface`, `border`, `bg-surface-page`는 SIMAI Framework 유틸리티입니다. Docara가 스타일을 불러오며 밝은 테마와 어두운 테마에 맞게 색상이 바뀝니다.

## 5. 페이지에 컴포넌트 추가하기

`content/en/index.md` 끝에 다음 내용을 추가하세요.

```markdown
:::project.notice-card
{"title":"새 버전","text":"서비스를 업데이트해 검색이 더 빨라졌습니다."}
:::
```

두 `:::` 줄 사이에 매개변수를 JSON으로 작성합니다.

## 6. 빌드하고 확인하기

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

`http://127.0.0.1:8000/`을 열고 홈페이지 아래로 스크롤하세요. 테두리가 있는 카드에 ‘새 버전’이라는 제목과 본문이 표시됩니다. `Ctrl+C`로 미리보기를 종료하세요.

필수 매개변수 검사도 확인해 보세요. 컴포넌트 호출에서 `"text"`를 지우고 다시 빌드하면 다음 오류와 함께 중단됩니다.

```text
[PORTABLE_SMART_PROPS_INVALID] Portable Smart [project.notice-card] has invalid [props.text.required]. Source [content/en/index.md:38:1].
```

메시지에 누락된 매개변수와 페이지의 줄 번호가 표시됩니다. 확인 후 `"text"`를 복원하세요.

## 문제 해결

| 메시지 | 해결 방법 |
| --- | --- |
| `SCAFFOLD_NAMESPACE_FORBIDDEN` | 컴포넌트 이름이 `docara.json`의 네임스페이스로 시작해야 합니다. 1단계를 확인하고 `project.<name>` 형식으로 입력하세요. |
| `SCAFFOLD_PLAN_ID_INVALID` | `--apply`에 전달한 ID가 불완전합니다. `plan_id` 전체를 복사하세요. |
| `SCAFFOLD_TARGET_EXISTS` | 같은 이름의 컴포넌트가 이미 있습니다. 다른 이름을 선택하세요. |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | 페이지에서 호출한 이름과 일치하는 컴포넌트가 `smart/`에 없습니다. 철자를 확인하세요. |

다른 오류 코드는 [개발 도구 오류](/ko/reference/errors/developer/)와 [레이아웃 및 확장 오류](/ko/reference/errors/extend/#프로젝트-컴포넌트)에서 확인할 수 있습니다.

## 다음 단계

- `assets/`의 스타일과 스크립트, 보기와 프리셋 등 프로젝트 컴포넌트의 구조는 [Smart 컴포넌트](/ko/development/smart-components/)를 참고하세요.
- 개발자와 AI 에이전트를 위한 전체 작업 절차는 [개발자 및 AI 에이전트용 SDK](/ko/development/developer-sdk/)에 있습니다.
- 삽입 가능하다고 선언한 컴포넌트는 [Surface](/ko/components/layout/surface/) 안에 넣을 수 있습니다.
