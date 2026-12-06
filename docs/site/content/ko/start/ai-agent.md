---
description: "AI 에이전트에 Docara 스킬을 설치하고 사이트 생성, 문서 이전과 편집, 검증, 배포 준비를 맡기는 방법을 설명합니다."
tags: [ai, agent, skill, claude, codex]
---

# AI 에이전트와 작업하기

Docara 스킬을 사용하면 AI 에이전트가 문서 사이트의 프로젝트를 만들고 페이지를 작성하며 컴포넌트 추가, 빌드, 검증을 수행할 수 있습니다. 에이전트는 프로젝트 폴더에서 작업하고 사용자는 일상 언어로 요청합니다. 스킬은 Apache 2.0 라이선스로 공개되며 Docara 외에 별도 도구가 필요하지 않습니다.

## 설치

스킬은 Docara 패키지에 함께 들어 있습니다. `composer require simai/docara`를 실행하면 프로젝트의 `vendor/simai/docara/skills/docara` 폴더에 설치됩니다. 프로젝트 루트에서 심볼릭 링크로 연결하면 `composer update`를 실행할 때마다 스킬도 Docara와 함께 업데이트됩니다.

```bash
# Claude Code, 모든 프로젝트용
mkdir -p ~/.claude/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.claude/skills/docara
# Claude Code, 이 프로젝트 전용
mkdir -p .claude/skills
ln -s ../../vendor/simai/docara/skills/docara .claude/skills/docara
# Codex
mkdir -p ~/.codex/skills
ln -s "$PWD/vendor/simai/docara/skills/docara" ~/.codex/skills/docara
```

[Agent Skills](https://agentskills.io/specification) 형식을 지원하는 다른 에이전트에서도 사용할 수 있습니다. 스킬 경로는 해당 에이전트의 문서를 참고하세요. 빌드에는 직접 실행할 때와 같은 [PHP, Composer와 Node.js](/ko/start/templates/)가 필요합니다.

## 어떤 작업을 맡길 수 있나요?

프로젝트에 `docara.json`이 있거나 요청에 Docara를 언급하면 에이전트가 스킬을 선택합니다. 다음처럼 요청해 보세요.

- “라이브러리 문서 사이트를 한국어와 영어로 만들어 줘.”
- “`docs/` 폴더의 문서를 Docara로 옮기고 메뉴를 구성해 줘.”
- “운영체제별 탭이 있는 설치 페이지를 추가해 줘.”
- “Docara를 최신 버전으로 업데이트하고 사이트가 빌드되는지 확인해 줘.”
- “빌드 오류의 원인을 찾아서 고쳐 줘.”

스킬은 `docara capabilities --json`으로 프로젝트에 설치된 버전에서 지원하는 명령을 확인합니다. 작업을 마치면 에이전트가 변경 사항과 실행한 검사를 알려 줍니다.

## 배포

에이전트는 사이트를 빌드하고 `verify-static`을 실행한 뒤 로컬 주소에서 결과를 보여 줍니다. 완성된 `build_production/` 폴더는 [정적 호스팅 서비스에 배포](/ko/build/publish/)할 수 있습니다. 운영 서버에 대한 접근 권한과 백업, 배포 승인은 사용자가 관리합니다. 스킬이 자동으로 운영 서버에 배포하지는 않습니다.

## AGENTS.md 파일

`init`은 새 프로젝트에 `AGENTS.md`를 생성합니다. 여기에는 스킬을 설치하지 않은 에이전트도 따를 수 있는 페이지 작성 규칙과 검사 명령이 들어 있습니다. 스킬은 여기에 설정, 컴포넌트, 업데이트, 오류 진단 방법을 더합니다.

## 관련 문서

- [빠른 시작](/ko/start/quick-start/) — 에이전트 없이 직접 진행하는 방법
- [개발자 SDK](/ko/development/developer-sdk/) — JSON 출력 명령과 에이전트용 MCP 서버
- [문서 품질](/ko/authoring/documentation-quality/) — 에이전트가 작성한 문서 검토하기
