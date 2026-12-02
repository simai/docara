# 기존 사이트 이전

다른 생성기로 만든 사이트를 Docara로 옮기려면 새 디렉터리를 만들고 Docara가 지원하는 콘텐츠를 복사합니다. 기존 사이트와 새 사이트의 결과를 비교한 다음 배포 대상을 전환하세요.

이미 Docara 2.x로 빌드하는 프로젝트는 기존 디렉터리를 그대로 쓸 수 있습니다. [2.x에서 3.0으로 업그레이드](/ko/build/update/#2-x에서-3-0으로-업그레이드)를 따르세요.

## 이전 절차

1. 원본의 리비전과 공개 URL 목록을 기록하고 정상 작동하는 빌드 결과를 보관합니다.
2. 빈 디렉터리에서 `docara init`으로 프로젝트를 만듭니다.
3. Markdown과 프로젝트 리소스를 옮기고 설정을 `docara.json`, `section.json`, `<page>.page.json`에 작성합니다.
4. 이전 공개 URL을 `redirects.json`에 기록합니다.
5. `build production`과 `verify-static build_production`을 실행합니다.
6. HTTP로 두 사이트를 열어 콘텐츠, 경로, 검색, 테마, 화면 너비에 따른 레이아웃을 비교합니다.
7. 배포된 디렉터리의 백업을 만들고 이전 버전으로 복구할 수 있는지 확인합니다.

새 사이트의 인터페이스는 등록된 컴포넌트와 SIMAI Framework로 구성됩니다. 이전 사이트의 코드, 템플릿, 프런트엔드 빌드 구성은 옮길 필요가 없습니다.

:::ui.alert
{"type":"info","variant":"default","title":"콘텐츠를 직접 옮기세요","supporting-text":"init 명령은 새 프로젝트를 만듭니다. 기존 디렉터리를 자동으로 변환하지 않습니다.","closable":false,"aria-label":"새 디렉터리로 사이트 이전"}

:::
