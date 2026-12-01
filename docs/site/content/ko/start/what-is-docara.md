---
description: "Docara의 용도와 제약, 빌드 요구 사항을 살펴보고 VitePress, Docusaurus, MkDocs와 비교합니다."
tags: [docara, 개요, 비교, vitepress, docusaurus, mkdocs, 요구사항]
---

# Docara란?

Docara는 문서용 정적 사이트 생성기입니다. Markdown으로 페이지를 작성하고 몇 개의 작은 JSON 파일에 설정을 담으면 Docara가 사이트를 빌드합니다. 메뉴, 검색, 페이지 목차, 이전·다음 페이지 링크, 실행 가능한 예제와 [SIMAI Framework](https://github.com/simai/ui) 컴포넌트로 구성한 공통 인터페이스가 포함됩니다. 결과물은 HTML, CSS, JavaScript 파일이므로 정적 파일을 제공하는 호스팅 서비스에 올릴 수 있습니다.

Docara는 Apache 2.0 라이선스의 오픈 소스 Composer 패키지 `simai/docara`로 배포됩니다. 한 프로젝트에서 문서와 랜딩 페이지를 함께 만들 수 있습니다. 페이지의 기본 보기로 문서형(`docs`)과 랜딩형(`landing`)을 제공합니다.

## 언제 Docara를 선택할까요?

- 팀이 PHP와 Composer를 사용하고 별도의 프런트엔드 빌드나 자체 테마를 관리하고 싶지 않을 때
- 저장소의 파일만으로 전체 사이트를 빌드하고 데이터베이스나 서버 코드 없이 정적 디렉터리로 배포할 때
- 엄격한 검사가 필요할 때. 알 수 없는 설정 필드나 잘못된 컴포넌트 매개변수는 빌드를 중단시킵니다. 배포 전 [`verify-static`](/ko/build/verify/)으로 결과물의 끊어진 링크, 누락된 앵커와 파일을 찾을 수 있습니다.
- 오른쪽에서 왼쪽으로 쓰는 언어를 포함해 여러 언어를 지원할 때. 언어별로 페이지 트리, UI 문구와 주소를 지정할 수 있습니다.
- 다른 SIMAI Framework 제품과 같은 인터페이스를 사용해야 할 때

## 제약 사항

- **정적 사이트 전용입니다.** 서버에서 프로젝트 PHP 코드가 실행되지 않으므로 폼 처리, 인증 등 서버 기능은 제공하지 않습니다.
- **페이지에 임의의 HTML이나 스크립트를 삽입할 수 없습니다.** Markdown에 넣은 HTML은 그대로 출력되지 않습니다. 확장은 매개변수가 정의되고 검증된 컴포넌트로 추가합니다.
- **한 번의 빌드에 문서 버전 하나를 담습니다.** 제품 버전이 다르면 사이트도 별도 디렉터리에 빌드합니다. 내장 버전 전환기는 없습니다.
- **검색은 단어 앞부분을 기준으로 합니다.** 브라우저에서 검색하며 오타를 교정하거나 형태소를 분석하지 않습니다. 동의어는 페이지 태그로 지정합니다.
- **제공되는 컴포넌트가 정해져 있습니다.** [카탈로그](/ko/components/)에서 사용 가능한 컴포넌트를 확인하세요. 새 컴포넌트는 개발자가 [검증 절차](/ko/development/smart-components/)를 거쳐 추가합니다.
- **현재 `showcase` 템플릿은 러시아어만 지원합니다.** `minimal` 템플릿으로는 영어 또는 러시아어 사이트를 생성할 수 있습니다.

## 필요한 환경

사이트를 빌드할 컴퓨터나 서버에 다음 도구를 설치하세요.

- PHP 8.2 이상과 `ctype`, `dom`, `intl`, `json`, `libxml`, `mbstring` 확장
- Composer
- `node` 명령으로 실행할 수 있는 Node.js 20 이상. 사이트를 빌드하지 않는 명령에는 Node.js가 필요하지 않습니다.

Docara 패키지에 고정된 버전의 SIMAI Framework가 포함되어 있어 따로 설치할 필요가 없습니다. 완성된 사이트를 배포할 서버에는 정적 파일을 제공할 웹 서버만 있으면 됩니다. PHP, Composer, Node.js는 빌드 환경에서만 사용합니다.

독자는 최신 브라우저로 사이트를 이용할 수 있습니다. Docara와 SIMAI Framework는 Chromium, Gecko, WebKit에서 공통으로 지원하는 웹 기능을 사용합니다. 한 엔진에서만 제공하는 기능은 지원할 때만 적용하며, 없어도 사이트는 정상 동작합니다.

## 다른 생성기와 비교

네 도구 모두 Markdown으로 정적 문서 사이트를 만듭니다. 가장 큰 차이는 빌드 환경과 확장 방식입니다.

| 항목 | Docara | VitePress | Docusaurus | MkDocs |
| --- | --- | --- | --- | --- |
| 빌드 환경 | PHP, Composer, Node.js | Node.js | Node.js | Python |
| 페이지 형식 | Markdown과 JSON 설정 | Markdown과 Vue 컴포넌트 | Markdown, MDX와 React 컴포넌트 | Markdown과 YAML 설정 |
| 인터페이스 | SIMAI Framework | Vue 기반 기본 테마 | React 기반 기본 테마 | Material for MkDocs 등의 테마 |
| 확장 방식 | 매개변수 명세에 따라 검증하는 컴포넌트 | Vue 컴포넌트와 Vite 플러그인 | 플러그인과 React 컴포넌트 | Python 플러그인 |
| 문서 버전 | 버전별로 별도 빌드 | 직접 구성 | 내장 | 외부 플러그인 |
| 검색 | 브라우저 내장 검색 | 내장 검색 또는 외부 서비스 | 외부 서비스 또는 플러그인 | 브라우저 내장 검색 |

이미 PHP와 SIMAI Framework를 쓰고 있거나 페이지에서 JavaScript를 자유롭게 작성하는 것보다 빌드 검증이 중요한 프로젝트라면 Docara가 적합합니다. Vue 또는 React로 직접 만든 인터랙티브 컴포넌트를 페이지에 넣으려면 VitePress나 Docusaurus가 팀에 더 익숙할 수 있습니다. 주로 Python을 쓰는 팀이라면 MkDocs가 편리합니다.

## 관련 문서

- [시작하기](/ko/start/) — 도구 소개부터 첫 빌드까지
- [빠른 시작](/ko/start/quick-start/) — 네 단계로 첫 사이트 만들기
- [프로젝트 파일](/ko/start/project-files/) — 프로젝트 구성
- [컴포넌트 구조](/ko/start/component-model/) — Markdown과 컴포넌트의 용도
