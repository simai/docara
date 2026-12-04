---
description: 在隔离框架中显示受信任的静态 HTML 片段，禁止执行脚本及访问文档页面。
---

# 隔离的 HTML

此块在隔离框架中显示 HTML 片段。片段无法访问文档页面或执行脚本。只有 Markdown 无法表达所需内容时才使用它。

## 示例

:::example {label="隔离的 HTML"}
````markdown
:::html
```html
<article>
  <h2>独立的内容片段</h2>
  <p>此标记独立于文档界面显示。</p>
</article>
```
:::
````
:::

## 标记语法

~~~markdown
:::html
```html
<p>受信任的静态片段。</p>
```
:::
~~~

- 块内必须有且仅有一个标记为 `html` 的代码块，否则构建停止并报告 `MARKDOWN_HTML_FENCE_REQUIRED`。
- 站点样式不会进入框架。片段使用自身的样式。

## 用法

此块没有外观参数。

## 状态

### 隔离

Docara 将标记写入独立文档，并置于带空 `sandbox` 属性的 `iframe` 中。浏览器会同时应用所有沙箱限制：

- 禁止执行脚本或提交表单；
- 片段无法访问文档页面、站点样式或读者数据；
- 框架无法打开窗口或跳转到其他页面。

读者滚动到框架附近时才开始加载。

## 无障碍

- Docara 使用当前页面语言的 `blocks.html` 文案作为框架的无障碍名称。如果读者需要借助片段才能理解正文，请在框架旁说明片段的内容。
- 框架内适用普通 HTML 无障碍规则。请在片段中提供标题、图片替代文本和表单控件标签。
- 正文、链接、图片和组件应优先使用 Markdown，方便搜索、目录和屏幕阅读器处理。

## 参数

<!-- docara:component-parameters:start -->

无参数。

<!-- docara:component-parameters:end -->

## 另请参阅

- [嵌入内容](../../images-and-files/embed/)
- [交互示例](../../blocks/example/)
- [安全性](/zh-hans/reference/security-and-errors/)
