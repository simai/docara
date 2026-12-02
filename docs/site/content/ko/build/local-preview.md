---
description: "serve 명령으로 사이트를 로컬에서 빌드하고 브라우저에서 확인하는 방법입니다."
---

# 로컬 미리보기

`serve`는 선택한 환경에 맞게 사이트를 빌드한 다음 PHP 내장 서버를 실행합니다.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000
```

이미 빌드한 사이트를 보려면 `--no-build`를 추가하세요.

```bash
php vendor/bin/docara serve local --host=localhost --port=8000 --no-build
```

ServBay 등 로컬 웹 서버를 사용한다면 문서 루트를 `build_local` 또는 `build_production` 디렉터리로 지정하세요. Markdown이나 JSON 원본 디렉터리를 지정하지 마세요.

서버를 시작한 후 루트 페이지와 하위 경로를 열어 보세요. 밝은 테마와 어두운 테마를 확인하고 개발자 도구의 네트워크 탭과 콘솔을 확인하세요.

H2 및 H3 제목이 여러 개인 페이지에서는 다음 항목도 확인하세요.

- 데스크톱에서는 목차가 오른쪽에 고정되고 탐색 경로와 이전·다음 링크가 올바른 페이지로 연결됩니다.
- 화면 너비가 1152px 이하이면 본문 위의 기본 details 요소를 펼쳐 목차를 볼 수 있습니다.
- 화면 너비가 704px 이하이면 이전·다음 링크가 한 열로 배치되며 가로로 넘치지 않습니다.
- Tab 키로 이동할 때 포커스가 눈에 띄고 Enter 키로 링크를 열 수 있어야 합니다. `#fragment` 링크를 열면 해당 제목이 화면에 보여야 합니다.
- 밝은 테마와 어두운 테마 모두에서 세 탐색 요소(목차, 탐색 경로, 이전·다음 링크)의 대비가 충분해야 합니다.

## 관련 문서

- [빌드 검증](/ko/build/verify/)
- [사이트 빌드](/ko/build/php-only/)
- [serve 명령](/ko/reference/cli/)
