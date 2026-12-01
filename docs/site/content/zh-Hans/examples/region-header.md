---
description: "在 page.json 中添加一个部分，即可在网站页头的标志旁放置主行动按钮，无需编写 HTML。"
---

# 带行动按钮的页头

网站标志旁可以显示“获取密钥”“开始”或“下载”等主行动按钮。只需在 `page.json` 中添加一个部分，无需编写 HTML。

::::example {src="/zh-hans/demonstrator-results/region-header/" label="效果"}
### page.json

:::code {src="../demonstrator-results/region-header.page.json" lang=json highlight="12-29"}
:::

### 页面的 Markdown 源码

:::code {src="../demonstrator-results/region-header.md" lang=markdown}
:::
::::

点击示例上方的“检查响应式布局”并切换宽度。在宽屏上，按钮位于右侧搜索框之前。在手机上，页头折叠，按钮与导航项一起移入侧滑菜单。

## 工作原理

1. 页头由多个部分组成。第一部分 `docara.header` 是 Docara 的标准页头，包含站点名称、导航、搜索和设置。
2. 第二部分添加 SIMAI Framework 的 `ui.button` 按钮。Docara 将添加到页头的内容放在右侧、搜索框之前。
3. Docara 在构建时检查按钮参数。参数名有拼写错误时，构建会停止并提示出错原因。

:::code {src="../demonstrator-results/region-header.page.json" lang=json lines="10-31" highlight="3-20" dedent=true}
:::

“Acme Pay”名称和页头导航项由演示栏目的公共 `section.json` 定义，因此本页的 `page.json` 中没有这些设置。实际网站通常在 `docara.json` 中统一配置。

## 可调整的设置

| 参数 | 作用 |
|---|---|
| `text` | 按钮文字 |
| `preset` | 按钮样式：`primary` 为主按钮，`secondary` 为次按钮 |
| `aria-label` | 供屏幕阅读器使用的按钮名称，适用于按钮文字不足以说明用途的情况 |
| 各部分的顺序 | 页头中各元素的排列顺序 |

若要在栏目内所有页面上显示按钮，请将 `layout` 从 `page.json` 移至该栏目的 `section.json`。

## 另请参阅

- [布局区域](/zh-hans/settings/layout-and-regions/)
- [SIMAI Framework 组件](/zh-hans/components/simai-framework/smart-ui/)
