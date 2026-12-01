---
description: "docara upgrade 错误代码参考：版本选择、候选版本验证、计划应用和回滚，以及各项原因和修复方法。"
---

# 升级错误

这些代码由 `docara upgrade` 命令输出。在检查未通过前，项目文件不会发生更改，若在应用 Docara 阶段出现错误，则会恢复之前的 `composer.lock`、`vendor/` 及构建文件。更新顺序请参见页面 [Docara 更新](/zh-hans/build/update/)。

## 版本选择

| 代码 | 原因和处理方法 |
| --- | --- |
| `UPGRADE_ACTION_CONFLICT` | 指定了多个操作：`--check`，`--dry-run`，`--apply`，`--rollback`。**处理方法：** 仅保留一个操作。 |
| `UPGRADE_TARGET_VERSION_INVALID` | `--to` — 不是精确稳定的版本 `X.Y.Z`，而是分支、范围、`latest` 或预发布版本。**处理方法：** 请指定精确版本，例如 `--to=3.7.0`。 |
| `UPGRADE_CURRENT_VERSION_INVALID` | Docara 在 `composer.lock` 中的版本未识别到。**处理方法：** 运行 `composer install` 并重新尝试。 |
| `MAJOR_UPGRADE_REQUIRED` | 请求了另一个主版本，例如将 2.x 项目升级到 3.x。该版本不会自动安装。**处理方法：** 请手动按照说明[从 2.x 迁移至 3.0](/zh-hans/build/update/#从-2-x-迁移到-3-0)操作。 |
| `UPGRADE_DOWNGRADE_FORBIDDEN` | 请求的版本早于已安装版本。**处理方法：** 请使用 `docara upgrade --rollback=latest` 进行回滚。 |
| `UPGRADE_TARGET_RESOLUTION_MISMATCH` | Composer 选择了错误的版本，通常是由于 `composer.json` 中的限制导致的。**处理方法：** 检查 `composer.json` 中 `simai/docara` 的限制。 |
| `UPGRADE_ENGINE_ADOPTION_REQUIRED` | 项目创建于尚未生成引擎所有权文件（`.docara/engine`）之前。**处理方法：** 一次执行 `docara update --dry-run --adopt --json`，检查更新计划，然后执行 `docara update --apply --json`，再重复执行 `upgrade`。 |

## 项目与 Composer

| 代码 | 原因和处理方法 |
| --- | --- |
| `UPGRADE_PROJECT_UNSAFE`, `UPGRADE_PROJECT_INVALID` | 项目目录未找到，是链接形式，或缺少必要的项目文件（例如 `docara.json`）。**处理方法：** 在网站目录中运行该命令。 |
| `PROJECT_LOCAL_RUNTIME_REQUIRED` | 项目中没有自己的 `composer.json`、`composer.lock` 和 `vendor/`：Docara 未安装在项目中。**处理方法：** 在网站目录中执行 `composer require simai/docara:^3.0`，然后重新操作。旧版本引擎保持不变。 |
| `UPGRADE_PROJECT_PATH_UNSAFE` | 目录 `.docara/upgrades` 是符号链接。**处理方法：** 删除该链接。 |
| `UPGRADE_COMPOSER_MISSING` | 未找到命令 `composer`。**处理方法：** 安装 Composer 或将其添加到 `PATH` 中。 |
| `UPGRADE_COMPOSER_INVALID`, `UPGRADE_COMPOSER_LOCK_INVALID` | `composer.json` 或 `composer.lock` 文件已损坏。**处理方法：** 修复该文件并执行 `composer install`。 |
| `UPGRADE_COMPOSER_FAILED` | Composer 无法安装新版本：无网络连接，依赖冲突。错误信息请参见输出。**处理方法：** 修复 Composer 输出中指出的问题后重新尝试。 |

## 候选版本验证

在替换 Docara 之前，会构建并检查项目副本的网站。

| 代码 | 原因和处理方法 |
| --- | --- |
| `UPGRADE_CANDIDATE_CHECK_FAILED` | 在新版本中检查未通过：`doctor`、`validate`、构建或 `verify-static`。详细信息请参见消息。**处理方法：** 修复项目中的发现错误，或继续使用当前版本。 |
| `UPGRADE_CANDIDATE_INCOMPLETE`, `UPGRADE_CANDIDATE_INVALID` | 项目副本已部分构建完成。**处理方法：** 重新运行 `docara upgrade`。 |
| `UPGRADE_FAILED` | 更新时的通用错误（无具体错误码）。**处理方法：** 阅读错误信息；项目文件已恢复。 |

## 计划与应用

| 代码 | 原因和处理方法 |
| --- | --- |
| `UPGRADE_PLAN_ID_INVALID` | `--apply` 获取的标识符与 `--dry-run` 输出的不一致。**处理方法：** 从 `--dry-run` 的结果中复制 `plan_sha256`。 |
| `UPGRADE_PLAN_NOT_FOUND`, `UPGRADE_PLAN_INVALID`, `UPGRADE_PLAN_HASH_MISMATCH` | 未找到或已更改计划。**处理方法：** 重新运行 `--dry-run`。 |
| `UPGRADE_PLAN_STALE` | 项目文件在执行 `--dry-run` 后已更改。**处理方法：** 重新运行 `--dry-run` 并应用新的计划。 |
| `UPGRADE_INCOMPLETE` | 之前的更新已中断。**处理方法：** 执行 `docara upgrade --rollback=latest` 并重新尝试。 |
| `UPGRADE_PROMOTION_FAILED`, `UPGRADE_COMPENSATION_FAILED` | 无法替换或恢复 `vendor/`：没有权限或磁盘空间不足。**处理方法：** 检查项目目录的权限和磁盘空间。然后执行 `composer install`。 |
| `UPGRADE_STATE_COLLISION`, `UPGRADE_STATE_COPY_FAILED`, `UPGRADE_STATE_WRITE_FAILED`, `UPGRADE_STATE_CLEANUP_FAILED`, `UPGRADE_JOURNAL_INVALID` | 无法写入或读取 `.docara/upgrades/` 目录中的辅助文件。**处理方法：** 检查 `.docara/` 目录的权限。 |

## 回滚

| 代码 | 原因和处理方法 |
| --- | --- |
| `UPGRADE_ROLLBACK_ID_INVALID` | 错误的回滚标识符。**处理方法：** 请指定 `latest` 或 `rollback_id`（来自 `--apply` 的结果）。 |
| `UPGRADE_ROLLBACK_UNAVAILABLE` | 没有可以回滚的更新。**处理方法：** 无需回滚：项目已处于之前的版本。 |
| `UPGRADE_ROLLBACK_STALE` | 更新 `vendor/` 后发生变更，回滚会覆盖这些更改。**处理方法：** 手动恢复版本：`composer require simai/docara:<version>` |
