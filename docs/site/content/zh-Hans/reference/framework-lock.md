---
description: "simai-framework.lock.json 参考：锁文件记录的 Core 和 Smart 精确修订版本、清单、使用方策略、哈希值和资源投影。"
---

# Framework 锁定文件

`simai-framework.lock.json`（Framework 锁文件）将 Core 与 Smart 的精确修订版本、注册表标识、清单、使用方策略、哈希和资源投影关联起来。除 Smart 构件与排版资源外，它还锁定本地 Core 运行时包，包括启动 JavaScript、必要的 webpack 分块和语言分块、Material Symbols、已准入组件的资源及 Docara 使用的工具类。

## 为什么单独使用锁文件

外观配置 JSON 用于选择页面外观，不能用它批准新的 Smart 组件。运行时功能范围由独立且不可变的输入确定，便于验证并在多次构建间进行比较。

不允许使用 `main`、`master`、`latest` 等可变引用。发布前通过 SHA-256 核对投影到本地的文件内容。运行时包清单记录每个相对于分发目录的路径，以及按路径排序的汇总清单。路径相对于 `distr` 保存，因为 Core 会根据 `window.sfPath` 加载按需分块和工具类。

## 检查事项

1. 锁文件的模式为 `docara.framework_lock.v1`。
2. 每个修订版本均不可变。
3. 随包清单和提供方修订版本与锁文件一致。
4. 资源计划只包含允许的依赖以及允许省略资源的契约。
5. 使用完全相同的输入执行构建和 `verify-static`，两者均通过。

Docara 构建不依赖 jsDelivr、Google Fonts 或其他外部资源站点。Inter、Material Symbols、Core、工具类和已准入的 Smart 组件资源都会发布到 `_docara/vendor` 和 `_docara/framework`。正文中指向外站的普通链接不构成运行时依赖。

文件或组件名的存在本身并不足以证明组件已获准使用。准入还要求完整的编写契约、清单、依赖、宿主渲染器、无障碍支持、测试和使用方策略。

当前站点使用的精确标识可在 `simai-framework.lock.json`、`build_<environment>.docara/resolved-page-plans.json` 和 `_docara/component-catalog.json` 中查看。不要将提交号、配对 ID 或组件列表抄入手工维护的参考文档；生成的文件会准确反映该次构建。

Framework 还负责 Core 中提供交互行为的组件。例如，`sf-scrollbar` 提供 `overlay`、`persistent`、`standard` 和 `hidden` 模式。Docara 通过 `layout.scrollbar.preset` 选择预设，滚动条的具体实现由 Core 提供。

## 文件字段

`docara init` 在初始化项目时生成此文件。通常无需手动编辑，因为构建时会以哈希校验锁定的文件。下表列出各类锁定信息。

### SIMAI Framework 版本与构建

:::schema_reference {schema=framework-lock scope=lock fields=schema,version,runtime,nonclaims}
:::

### 文件与资源

:::schema_reference {schema=framework-lock scope=lock fields=runtime_projection,asset_projection,dynamic_asset_projection,package_projections}
:::

### 图标与字体

:::schema_reference {schema=framework-lock scope=lock fields=icon_projection,typography_projection}
:::

### 组件清单

:::schema_reference {schema=framework-lock scope=lock fields=manifests}
:::

## 验证 Smart 组件

使用 `docara atlas --json` 和 `docara inspect smart <id> --json` 查看实际支持情况。中立标识为 `sf.smart_artifact_abi / 1.0.0 / sf-smart-artifact-abi-v1`。存储兼容别名、提供方适配器和模板 ABI 将分别列出。

已获准使用的表单组件包括 `ui.input`、`ui.dropdown` 和 `ui.checkbox`。带选项的下拉菜单依赖锁定精确版本的纯文本组件 `ui.list-item`。关联的图标、头像和标签不在此准入范围内。

发布前，每个 Smart 组件都要经过模式、软件包归属、命名空间、模板、资源、浏览器端激活和哈希校验。

## 浏览器存储的备用方案

如果锁定的 Core 使用浏览器存储，集成层可以仅为当前页面提供受限的内存存储作为后备。该存储不会持久化，也不会引入另一套 SIMAI Framework 实现。

## 锁文件的适用范围

Framework 锁文件证明特定构建满足限定的使用方契约。本地包中存在某个原始 Framework 组件文件，并不意味着该组件已获准使用。锁文件也不证明整个生态系统已就绪、可投产或可公开发布，亦不授予分发其他上游文件的权利。

## 另请参阅

- [JSON 模式](/zh-hans/reference/schemas/)
- [更新 Docara](/zh-hans/build/update/) — 如何更新锁定的版本。
- [Smart 组件](/zh-hans/development/smart-components/) — 如何通过锁文件批准组件。
