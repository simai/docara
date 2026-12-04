---
noindex: true
---

# 实用项目组件

这些示例位于网站自身的 `smart/` 目录中，接入时无需修改 Docara 引擎。可以从[自定义项目组件](/zh-hans/examples/extensions/)示例打开本页；本页不会出现在菜单中。

## 安装命令

选择操作系统、安装方式、软件包、版本和选项。组件仅生成并复制命令，不会下载文件或执行命令。

:::project.install-builder
{"view":"zh-hans","title":"生成安装命令","package":"simai/docara","version":"^3.0"}
:::

## 产品配置器

通过下拉列表更改基础套餐，通过复选框添加选项。浏览器会重新计算总价。此示例不会发送数据或创建订单。

:::project.product-configurator
{"view":"zh-hans","title":"配置示例产品","base_price":2500,"team_price":4500,"business_price":8000,"currency":"CNY"}
:::
