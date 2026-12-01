---
description: "了解 Docara 版本号的组成、主版本、次版本和补丁版本的变更范围，以及如何查看变更日志、处理弃用警告和升级软件包。"
tags: [版本, 变更日志, changelog, 更新, 弃用]
---

# 版本与变更

Docara 遵循[语义化版本规范](https://semver.org/lang/zh-CN/)，按 `major.minor.patch` 编号，例如 `3.10.0`。

| 版本号部分 | 变更内容 | 是否需要修改项目 |
| --- | --- | --- |
| patch: `3.10.0` → `3.10.1` | 修复错误 | 否 |
| minor: `3.9` → `3.10` | 添加组件、参数或命令；旧名称仍可使用，但会产生警告 | 否；建议在下一个次版本之前处理警告 |
| major: `2.x` → `3.0` | 引入与旧项目不兼容的变更 | 是，请按照迁移说明操作 |

错误码在版本之间保持稳定，因此按错误码找到的解决方案在更新后仍然适用。

## 变更日志

Docara 仓库的 [CHANGELOG.md](https://github.com/simai/docara/blob/main/CHANGELOG.md) 以英文记录每个版本的所有变更，分为 Added（新增）、Changed（变更）、Fixed（修复）和 Deprecated（弃用）。[Releases](https://github.com/simai/docara/releases) 中的版本说明也会发布相同内容。日志顶部的 Unreleased 列出下个版本计划发布的变更。

在 `composer.lock` 中可以查看项目当前安装的版本，也可以运行：

```bash
composer show simai/docara
```

## 已弃用的名称

参数名称或值被替换后，旧写法仍可使用到下一个次版本。构建会继续，并报告剩余旧名称的数量。运行 `docara validate page <地址>` 可查看每处旧写法及其替换项（代码 `MARKDOWN_PARAMETER_DEPRECATED`）。详见[已弃用的参数名称](/zh-hans/start/component-model/#已弃用的参数名称)。

升级到下一个次版本前，请检查构建是否仍有警告：

```bash
php vendor/bin/docara build production
```

## 如何更新

在同一主版本内升级时，运行 `docara upgrade`。它选择新版本，在项目副本中构建并验证网站，成功后才替换文件。跨主版本升级需要手动迁移。这两种操作均见[更新 Docara](/zh-hans/build/update/)。

## 另请参阅

- [更新 Docara](/zh-hans/build/update/)
- [错误代码](/zh-hans/reference/errors/)
- [CLI 命令](/zh-hans/reference/cli/)
