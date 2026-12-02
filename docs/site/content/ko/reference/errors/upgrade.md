---
description: "docara upgrade 명령의 버전 선택, 후보 검증, 변경 계획 적용 및 롤백 오류 코드와 해결 방법입니다."
---

# 업데이트 오류

다음 오류는 `docara upgrade`에서 발생합니다. 검증을 통과하기 전에는 프로젝트 파일이 바뀌지 않습니다. 적용 중 오류가 발생하면 이전 `composer.lock`, `vendor/` 및 빌드 결과를 복원합니다. [Docara 업데이트](/en/build/update/)에서 작업 순서를 확인하세요.

## 버전 선택

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | `--check`, `--dry-run`, `--apply`, `--rollback` 중 둘 이상을 지정했습니다. **해결 방법:** 작업을 하나만 선택하세요. |
| `UPGRADE_TARGET_VERSION_INVALID` | `--to`가 정확한 안정 버전 `X.Y.Z`가 아닌 브랜치, 범위, `latest` 또는 사전 릴리스 버전입니다. **해결 방법:** `--to=3.7.0`처럼 버전을 정확히 지정하세요. |
| `UPGRADE_CURRENT_VERSION_INVALID` | `composer.lock`에서 설치된 Docara 버전을 확인할 수 없습니다. **해결 방법:** `composer install`을 실행한 뒤 다시 시도하세요. |
| `MAJOR_UPGRADE_REQUIRED` | 2.x 프로젝트에서 3.x를 요청하는 등 주 버전이 다릅니다. 자동 업데이트할 수 없습니다. **해결 방법:** [2.x에서 3.0으로 마이그레이션](/en/build/update/#moving-from-2-x-to-3-0)에 따라 수동으로 이전하세요. |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | 설치된 버전보다 이전 버전을 요청했습니다. **해결 방법:** 되돌리려면 `docara upgrade --rollback=latest`를 사용하세요. |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | 대개 `composer.json`의 버전 제약으로 인해 Composer가 요청과 다른 버전을 선택했습니다. **해결 방법:** `composer.json`의 `simai/docara` 버전 제약을 확인하세요. |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | 엔진 파일 소유권 기록(`.docara/engine`)을 도입하기 전에 만든 프로젝트입니다. **해결 방법:** 한 번만 `docara update --dry-run --adopt --json`으로 계획을 검토하고 `docara update --apply --json`으로 적용한 뒤 업데이트를 다시 실행하세요. |

## 프로젝트와 Composer

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | 프로젝트 디렉터리가 없거나 링크이거나 `docara.json` 등 필수 파일이 없습니다. **해결 방법:** 사이트 디렉터리에서 명령을 실행하세요. |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | 프로젝트 안에 자체 `composer.json`, `composer.lock`, `vendor/`가 없습니다. **해결 방법:** 사이트 디렉터리에서 `composer require simai/docara:^3.0`을 실행하고 다시 시도하세요. 이전 엔진은 변경하지 않습니다. |
| `UPGRADE_PROJECT_PATH_UNSAFE` | `.docara/upgrades`가 심볼릭 링크입니다. **해결 방법:** 링크를 제거하세요. |
| `UPGRADE_COMPOSER_MISSING` | `composer` 명령을 찾을 수 없습니다. **해결 방법:** Composer를 설치하거나 `PATH`에 추가하세요. |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | `composer.json` 또는 `composer.lock`이 손상됐습니다. **해결 방법:** 파일을 복원하고 `composer install`을 실행하세요. |
| `UPGRADE_COMPOSER_FAILED` | 네트워크 문제나 의존성 충돌 등으로 Composer가 새 버전을 설치하지 못했습니다. **해결 방법:** 메시지에 포함된 Composer 출력에서 원인을 찾아 해결한 뒤 다시 실행하세요. |

## 업데이트 후보 검증

Docara는 파일을 교체하기 전에 프로젝트 복사본에서 새 버전으로 사이트를 빌드하고 검사합니다.

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | 새 버전이 `doctor`, `validate`, 빌드 또는 `verify-static`을 통과하지 못했습니다. **해결 방법:** 메시지에 표시된 프로젝트 오류를 수정하거나 현재 버전을 유지하세요. |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | 새 버전을 적용한 프로젝트 복사본의 빌드가 완성되지 않았습니다. **해결 방법:** `docara upgrade`를 다시 실행하세요. |
| `UPGRADE_FAILED` | 별도의 코드가 없는 업데이트 오류입니다. **해결 방법:** 오류 메시지를 확인하세요. 프로젝트 파일은 복원되었습니다. |

## 계획과 적용

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | `--apply`에 전달한 식별자가 `--dry-run`이 반환한 값과 다릅니다. **해결 방법:** `--dry-run` 결과에서 `plan_sha256`을 복사하세요. |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | 계획이 없거나 변경됐습니다. **해결 방법:** `--dry-run`을 다시 실행하세요. |
| `UPGRADE_PLAN_STALE` | `--dry-run` 이후 프로젝트 파일이 바뀌었습니다. **해결 방법:** `--dry-run`으로 새 계획을 만든 뒤 적용하세요. |
| `UPGRADE_INCOMPLETE` | 이전 업데이트가 중단됐습니다. **해결 방법:** `docara upgrade --rollback=latest`를 실행한 뒤 다시 시도하세요. |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | 권한이나 디스크 공간이 부족하여 `vendor/`를 교체하거나 복원할 수 없습니다. **해결 방법:** 프로젝트 디렉터리 권한과 여유 공간을 확인하고 `composer install`을 실행하세요. |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | `.docara/upgrades/`의 내부 파일을 읽거나 쓸 수 없습니다. **해결 방법:** `.docara/` 디렉터리 권한을 확인하세요. |

## 롤백

| 코드 | 원인 및 해결 방법 |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | 롤백 식별자가 잘못됐습니다. **해결 방법:** `latest` 또는 `--apply` 결과의 `rollback_id`를 지정하세요. |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | 되돌릴 업데이트가 없습니다. **해결 방법:** 프로젝트에 이미 이전 버전이 적용되어 있으므로 롤백할 필요가 없습니다. |
| `UPGRADE_ROLLBACK_STALE` | 업데이트 이후 `vendor/`가 바뀌어 롤백하면 변경분을 덮어씁니다. **해결 방법:** `composer require simai/docara:<버전>`으로 원하는 버전을 직접 설치하세요. |
