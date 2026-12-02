---
description: "Docara 버전 번호의 의미와 주 버전, 부 버전, 패치 버전에서 바뀌는 내용, 변경 이력을 읽는 위치와 사용 중단 경고를 설명합니다."
tags: [versions, changelog, update, deprecated]
---

# 버전과 변경 사항

Docara의 버전 번호는 [유의적 버전](https://semver.org/lang/ko/) 규칙에 따라 `major.minor.patch` 순서로 표기합니다. 예를 들어 `3.10.0`입니다.

| 버전 구분 | 변경 사항 | 프로젝트 수정 여부 |
| --- | --- | --- |
| patch: `3.10.0` → `3.10.1` | 오류 수정 | 필요 없음 |
| minor: `3.9` → `3.10` | 컴포넌트, 매개변수 및 명령 추가. 이전 이름을 사용하면 경고가 표시되며 기존 기능은 계속 작동합니다. | 필요 없음. 다음 부 버전으로 업데이트하기 전에 경고 원인을 해결하는 것이 좋습니다. |
| major: `2.x` → `3.0` | 기존 프로젝트와 호환되지 않는 변경 | 필요함. 마이그레이션 안내를 따르세요. |

버전이 바뀌어도 오류 코드는 유지되므로 업데이트한 뒤에도 같은 코드의 해결 방법을 참고할 수 있습니다.

## 변경 이력

버전별 변경 사항은 Docara 저장소의 [CHANGELOG.md](https://github.com/simai/docara/blob/main/CHANGELOG.md)에 Added(추가), Changed(변경), Fixed(수정), Deprecated(사용 중단 예정)로 나누어 기록합니다. [Releases](https://github.com/simai/docara/releases)의 릴리스 설명에서도 같은 내용을 볼 수 있습니다. 맨 위의 Unreleased는 다음 버전에 포함할 변경 사항입니다.

프로젝트에 설치된 버전은 `composer.lock`이나 다음 명령으로 확인하세요.

```bash
composer show simai/docara
```

## 사용 중단 예정인 이름

매개변수 이름이나 값이 바뀌면 이전 이름은 다음 부 버전까지 사용할 수 있습니다. 빌드는 계속되며 경고에 바꿔 쓸 이름이 표시됩니다. [사용 중단 예정인 매개변수 이름](/ko/start/component-model/#사용-중단-예정인-매개변수-이름)을 참고하세요.

새 부 버전으로 업데이트하기 전에 다음 명령으로 경고가 남아 있는지 확인하세요.

```bash
php vendor/bin/docara build production
```

## 업데이트 방법

같은 주 버전 내에서는 `docara upgrade`로 업데이트하세요. 이 명령은 새 버전을 선택해 프로젝트 복사본을 빌드하고 검증한 뒤, 검증에 성공한 경우에만 파일을 교체합니다. 주 버전이 바뀌면 수동으로 마이그레이션해야 합니다. [Docara 업데이트](/en/build/update/)에서 두 절차를 확인할 수 있습니다.

## 관련 문서

- [Docara 업데이트](/en/build/update/)
- [오류 코드](/ko/reference/errors/)
- [CLI 명령어](/ko/reference/cli/)
