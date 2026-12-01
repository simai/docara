---
description: "在网站的 smart/ 目录中添加描述文件、模板、脚本和样式，即可集成自定义交互组件，无需修改 Docara。"
---

# 自定义项目组件

内置区块无法满足需求时，可以在网站中添加自定义组件。此处演示三个组件：安装命令生成器、套餐计算器和页脚链接。组件位于网站自身的 `smart/` 目录中，无需修改 Docara。

::::example {src="/zh-hans/project-demos/" label="效果"}
### 页面的 Markdown 源码

:::code {src="../project-demos.md" lang=markdown highlight="13-15,21-23"}
:::

### manifest.json

:::code {src="../../../smart/project.install-builder/manifest.json" lang=json highlight="18-32"}
:::

### 基础视图（view/default.json）

:::code {src="../../../smart/project.install-builder/view/default.json" lang=json}
:::

### template/default.php

:::code {src="../../../smart/project.install-builder/template/default.php" lang=php}
:::
::::

在示例中切换操作系统或版本，安装命令会立即更新。点击“复制”即可复制命令。

## 工作原理

1. 每个组件在 `smart/` 下都有独立目录，名称格式为 `project.name`。
2. `manifest.json` 描述组件的参数（`props`）、可容纳子元素的插槽（`slots`）以及所用的样式和脚本文件。
3. 视图将 SIMAI Framework 的现成元素组合成组件，包括下拉列表 `ui.dropdown`、输入框 `ui.input` 和复选框 `ui.checkbox`。源码选项卡展示基础视图。实际示例使用的简体中文标签位于 `view/zh-hans.json`，中文页面通过 `"view":"zh-hans"` 选择该视图。
4. `template/default.php` 提供 Docara 在构建时输出的标记，`assets/` 中的脚本为其添加浏览器交互。

在页面中，项目组件与 SIMAI Framework 组件使用相同的调用方式：

:::code {src="../project-demos.md" lang=markdown lines="13-15"}
:::

## 可调整的设置

| 文件 | 可调整的内容 |
|---|---|
| `manifest.json` | 组件参数及允许嵌套的元素 |
| `view/zh-hans.json` | 内部元素及其标签 |
| `template/default.php` | 包裹元素的标记 |
| `assets/*.css`, `assets/*.js` | 浏览器中的外观和行为 |

这些示例组件不会发送网络请求。命令生成器只生成命令，计算器直接在浏览器中计算总额。

## 另请参阅

- [SIMAI Framework 组件](/zh-hans/components/simai-framework/smart-ui/)
- [页脚](../region-footer/)
