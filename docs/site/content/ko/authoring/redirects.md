---
description: "페이지 경로가 바뀌었을 때 redirects.json에서 기존 주소를 새 주소로 연결하는 방법입니다. Markdown 대체 페이지나 PHP 코드 없이 설정합니다."
---

# 리디렉션

게시한 페이지의 경로가 바뀌더라도 기존 링크가 내용상 같은 페이지로 이어져야 할 때 리디렉션(`redirect`)을 사용합니다. 이식 가능한 Docara 사이트에서는 별도 Markdown 페이지나 프로젝트 PHP 코드 없이 빌드 입력 파일에 규칙을 선언합니다.

## 설정하기

사이트 설정에서 파일을 지정합니다.

```json
{
  "schema": "docara.site.v1",
  "redirects_file": "redirects.json"
}
```

`redirects.json`을 작성합니다.

```json
{
  "schema": "docara.redirects.v1",
  "version": 1,
  "redirects": [
    {
      "from": "guide/old-install",
      "to": "start"
    }
  ]
}
```

`from`과 `to`에는 앞뒤 `/`를 제외한 경로 슬러그를 씁니다. 빈 `to`는 현재 `base_url`의 루트 페이지를 의미합니다. 빈 `from`은 시스템 로캘 리디렉션을 위한 값으로 사용자 파일에 지정할 수 없습니다. 빌더가 `base_url`을 적용합니다.

### 페이지의 특정 절로 이동하기

기존 페이지를 다른 페이지의 한 절로 옮겼다면 주소에 표시되는 그대로 `to` 뒤에 `#`와 절 앵커를 추가합니다.

```json
{ "from": "components/tree-item", "to": "components/blocks/tree#트리-노드" }
```

독자는 곧바로 ‘트리 노드’ 제목으로 이동합니다. 앵커에는 어떤 언어든 사용할 수 있습니다. 빌드가 게시 주소에 인코딩한 값(예: `%ED%8A%B8…`)을 넣고 브라우저는 원래 텍스트로 제목을 찾습니다. 대상 페이지에 해당 `id`의 요소가 없으면 `verify-static` 검사가 실패합니다.

대칭 언어 라우팅에서는 별도 게시기가 `/` → `/<default_locale>/`를 생성합니다. `legacy_unprefixed_redirects`를 켜면 이전의 접두사 없는 페이지마다 리디렉션도 생성합니다. 이 규칙은 `build_<environment>.docara/locale-routes.json`에 기록되므로 `redirects.json`에 중복해서 넣을 필요가 없습니다.

## 빌드 결과

원래 경로에는 다음 요소가 있는 정적 `index.html`이 생성됩니다.

- 대상 페이지를 가리키는 `canonical`(절 앵커 제외)
- `robots: noindex`;
- meta refresh;
- 같은 대상 주소로 가는 일반 텍스트 링크

`build_<environment>.docara/redirects.json`에는 정규화한 원본의 SHA-256, 로캘, `documentation_version`, `base_url`, 출력 위치, 최종 URL도 기록됩니다. 이 파일은 `verify-static`과 게시 단계에서 사용하는 빌드 기록입니다. JSON 서식이나 항목 순서를 바꿔도 해시는 유지됩니다.

정적 대체 페이지의 HTTP 응답이 `301` 또는 `308`이 될지는 호스팅 환경에 달려 있습니다. 공개 사이트의 SEO 이전에 이런 상태 코드가 필요하면 검증한 동일한 목록으로 서버 규칙을 생성해 별도로 승인받아야 합니다.

## 오류가 발생하면 빌드를 중단하는 조건

다음 경우에는 기존 출력물을 정리하기 전에 빌드가 중단됩니다.

- 대상 경로가 실제 생성된 페이지가 아닌 경우
- 원래 경로가 페이지, 디렉터리, 자산 또는 시스템 경로와 겹치는 경우
- 원래 경로와 대상 경로가 같은 경우
- 대상이 다른 리디렉션의 원래 경로여서 연쇄 또는 순환이 생기는 경우
- 외부 URL, 쿼리, 경로 이탈 또는 안전하지 않은 인코딩이 있는 경우
- 절 앵커가 비었거나 공백 또는 두 번째 `#`가 있는 경우
- 파일이 심볼릭 링크나 하드 링크 경계를 통과하거나 스키마에 맞지 않는 경우

입력 배열의 항목 순서는 결과에 영향을 주지 않습니다. 빌드 기록과 출력은 정규 순서로 정렬됩니다.

## 언어

리디렉션만으로 콘텐츠가 동등하다고 볼 수는 없습니다. 404를 피하려고 다른 언어 페이지로 보내지 마세요. 기존 참고 페이지를 보존하거나 별도 사이트 버전에 같은 언어로 된 페이지를 준비하세요.

변경 후 다음 명령을 실행합니다.

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
```

동일한 빌드 결과를 HTTP로 열어 원래 URL과 일반 대상 페이지를 모두 확인합니다.

## 관련 문서

- [메뉴와 섹션](/ko/authoring/navigation/) — 페이지 주소가 바뀌는 경우
- [다국어 사이트](/ko/authoring/multilingual-site/) — 언어 접두사가 없는 주소의 리디렉션
- [리디렉션 오류 코드](/ko/reference/errors/site/#리디렉션)
