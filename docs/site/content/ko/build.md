# 빌드와 배포

빌드에는 PHP와 Node.js 20 이상이 필요합니다. Vite나 npm 패키지 등 별도의 프런트엔드 빌드 도구를 설치할 필요는 없습니다. 빌드 명령은 Markdown과 JSON을 읽고 Framework 잠금 파일을 검증한 후 배포할 정적 디렉터리를 만듭니다. Node.js는 SIMAI Framework의 페이지 구성 코드를 실행합니다.

## 배포 절차

:::steps
1. `production` 환경으로 빌드합니다.
2. `verify-static`으로 결과를 검증합니다.
3. `serve --no-build`로 같은 결과를 HTTP에서 열어 확인합니다.
4. 검증한 디렉터리를 스테이징 환경으로 옮깁니다.
5. 해시가 일치하는지 확인하고 주요 기능을 테스트한 후에 트래픽을 전환합니다.
6. 문제가 생기면 보관해 둔 이전 디렉터리로 복구합니다.

:::

```bash
php vendor/bin/docara build production
php vendor/bin/docara verify-static build_production
php vendor/bin/docara serve production --host=127.0.0.1 --port=8000 --no-build
```

미리보기가 실행되는 동안 터미널이 사용됩니다. 종료하려면 `Ctrl+C`를 누르세요. 페이지를 `file://`로 열지 마세요.

## 관련 안내서

- [사이트 빌드](/ko/build/php-only/) — 명령, 출력 디렉터리, 재현 가능한 빌드
- [로컬 미리보기](/ko/build/local-preview/)
- [빌드 검증](/ko/build/verify/)
- [CI 빌드](/ko/build/ci/) — CI 공통 명령과 GitHub Pages에 배포하는 GitHub Actions 워크플로
- [호스팅 설정](/ko/build/hosting/)
- [배포와 롤백](/ko/build/publish/)
- [포털용 빌드](/ko/build/portal/)
- [Docara 업데이트](/ko/build/update/) — 2.x에서 3.0으로 이전하는 방법 포함

로컬 검증을 통과한 뒤에는 공개 릴리스와 프로덕션 배포에 필요한 승인을 별도로 받으세요.
