---
description: "菜单和设计区域、外壳组合、项目组件、design/ 目录中的模板以及配方的错误代码：含原因及解决方法。**处理方法：**"
tags: [错误, 布局, 区域, smart, design, 配方, 绑定]
---

# 外观与扩展错误

这些错误涉及页面外壳的构建，包括菜单、布局区域、自定义外壳分区、`smart/` 中的项目组件、`design/` 中的布局与分区，以及组合配方。有关其工作方式，请参阅[布局区域](/zh-hans/settings/layout-and-regions/)和[界面组合](/zh-hans/development/composition/)。

## 菜单与布局

| 代码 | 原因和处理方法 |
| --- | --- |
| `DECLARATIVE_NAVIGATION_DEPTH_EXCEEDED` | 菜单层级深度达到五个层级。**处理方法：** 将第五个层级及以下的页面上移，或合并分区。 |
| `DECLARATIVE_CONTAINER_MAX_INVALID` | `layout.container.max` — 不是 1 到 8 之间的整数。**处理方法：** 请指定 1 到 8 之间的数字；大多数网站使用 `7`。 |
| `DECLARATIVE_CONTENT_GAP_INVALID` | `layout.content.gap` — 不是 0 到 8 之间的整数。**处理方法：** 对于普通文章请设置为 `0`，对于着陆页请设置为 0 到 8 之间的数字。 |
| `DECLARATIVE_REQUIRED_REGION_DISABLED` | 主区域 `main` 已禁用。**处理方法：** 将 `layout.regions.main.enabled: false` 注释掉。 |
| `DECLARATIVE_LAYOUT_CONFIGURATION_INVALID` | `layout.key` 指的是未注册的布局。**处理方法：** 请指定 `docara.docs` 或从 `design/layouts/` 中的项目布局模板。 |
| `DECLARATIVE_SHELL_BRANDING_INVALID` | 深色主题的徽标尚未设置主徽标，或选择了 `logo` 模式但未提供徽标文件。**处理方法：** 在 `brand` 分区中指定主徽标。 |

## 自定义区域组合

区域 `layout.regions.<region>.sections` 由若干节和组件构成。

| 代码 | 原因和处理方法 |
| --- | --- |
| `DECLARATIVE_REGION_UNKNOWN` | 在 `layout.regions` 中指定了布局图中不存在的区域。**处理方法：** 使用 `header`、`sidebar`、`main`、`outline` 或 `footer`。 |
| `DECLARATIVE_REGION_CONFIGURATION_INVALID`, `DECLARATIVE_REGION_SECTION_INVALID`, `DECLARATIVE_REGION_BLOCK_INVALID`, `DECLARATIVE_REGION_ELEMENT_INVALID` | 区域、部分或区块的描述错误：不是对象，缺少 `id` 或 `section`，或未知字段。**处理方法：** 检查记录并与[“自定义区域组合”](/zh-hans/settings/layout-and-regions/#自定义区域内容)部分的示例进行对比。 |
| `DECLARATIVE_REGION_SECTION_LIMIT_EXCEEDED`, `DECLARATIVE_REGION_BLOCK_LIMIT_EXCEEDED` | 分区数量超过8个，或单个分区超过12个块。**处理方法：** 合并或删除多余部分。 |
| `DECLARATIVE_SECTION_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_BLOCK_INSTANCE_ID_DUPLICATED`, `DECLARATIVE_DOCUMENT_NODE_ID_DUPLICATED` | 两个元素具有相同的 `id`。**处理方法：** 为每个部分和区块分配唯一的 `id`。 |
| `DECLARATIVE_DOCUMENT_REGION_MANAGED` | `main` 区域由页面本身填充，无法通过若干部分来描述。**处理方法：** 删除 `main` 中的 `sections`。 |
| `DECLARATIVE_SECTION_CAPABILITY_MISMATCH`, `DECLARATIVE_SECTION_REGION_FORBIDDEN` | 该部分不适用于此区域。**处理方法：** 将其放置到其适用的区域中——详情请参见 `docara atlas --json`。 |
| `DECLARATIVE_BLOCK_SECTION_FORBIDDEN`, `DECLARATIVE_BLOCK_SLOT_FORBIDDEN`, `DECLARATIVE_REGION_BLOCK_KIND_FORBIDDEN`, `DECLARATIVE_BLOCK_PAYLOAD_MISMATCH` | 该块不能放置到此部分或该部分的此位置，或其数据与块的类型不匹配。**处理方法：** 使用 `shell.element` 或 `shell.smart`，并将其字段与示例进行核对。 |
| `DECLARATIVE_ELEMENT_INVALID`, `DECLARATIVE_ELEMENT_HREF_FORBIDDEN`, `DECLARATIVE_ELEMENT_HREF_INVALID`, `DECLARATIVE_ELEMENT_ARIA_LABEL_INVALID` | 元素 `shell.element` 格式错误：`href` 未分配给链接元素，链接指向的不是该网站地址，或屏幕访问程序的签名为空。**处理方法：** 仅将 `href` 分配给 `a` 元素，填写从网站根路径开始的地址，并填写签名。 |
| `DECLARATIVE_REGION_SET_PASSPORT_INVALID`, `SET_PASSPORT_PACKAGE_UNKNOWN`, `SET_PASSPORT_INVALID` | 块 `shell.set-passport` 配置错误，应不在底部区域或指定的包并非 `simai-framework.lock.json` 中组件集合；或集合描述文件 `set.json` 无法读取，或其中缺少名称。**处理方法：** 将块放置于 `footer` 区域，`package` 字段中指定来自锁定文件的集合名称，`history` 字段中填写从网站根路径开始的地址；若 `set.json` 出错，请重新加载集合包。 |
| `DECLARATIVE_VIEW_UTILITY_NOT_ALLOWED` | 在 `utilities` 中指定了一个在 SIMAI Framework锁定版本中不存在的类。**处理方法：** 请使用 [框架工具参考](https://ui.simai.io/) 中的类。 |
| `DECLARATIVE_AUTHOR_EXECUTABLE_SURFACE_FORBIDDEN` | 在 `layout` 设置中，存在一个类似模板或代码的字段（名称为 `template`、`html`、`script`、`style`、`php`、`path` 等），或包含 `<script`、`<style`、`<?php`、`javascript:` 等内容的值。仅允许选择已注册的部分。**处理方法：** 删除该字段；将自定义布局放在 `design/` 目录下的一个独立部分中。 |

## 站点外壳的数据绑定

| 代码 | 原因和处理方法 |
| --- | --- |
| `DECLARATIVE_REGION_BINDING_FORBIDDEN`, `DECLARATIVE_BINDING_CAPABILITY_MISMATCH` | `bind` 指的是未知的绑定或不适用于该区域的绑定。**处理方法：** 从 `docara atlas --json` 中获取目标区域的绑定。 |
| `BINDING_SMART_MISMATCH`, `BINDING_PRESENTATION_FORBIDDEN` | 绑定无法填充此组件或其视图。**处理方法：** 选择绑定中指定的组件和视图。 |
| `BINDING_OWNED_PROP_COLLISION` | 该参数既在绑定中指定，也手动设置。**处理方法：** 从 `props` 中移除该参数。 |

## 项目组件

项目组件存放在 `smart/<name>/` 中。可使用 `docara scaffold smart <name> --dry-run` 生成创建计划。

| 代码 | 原因和处理方法 |
| --- | --- |
| `SMART_PROJECT_NAMESPACE_RESERVED` | 命名空间 `ui` 或 `docara` 已被内置组件占用。**处理方法：** 请在 `smart.namespace` 中选择其他名称，例如 `project`。 |
| `SMART_PROVIDER_NAMESPACE_INVALID`, `SMART_PROVIDER_NAMESPACE_REQUIRED`, `SMART_PROVIDER_NAMESPACE_NOT_OWNED`, `SMART_PROVIDER_NAMESPACE_COLLISION` | 组件名称不以项目命名空间开头，或与他人名称冲突。**处理方法：** 将文件夹命名为 `smart/<namespace>.<name>/`，例如 `smart/project.notice/`。 |
| `SMART_PROVIDER_JSON_INVALID`, `SMART_MANIFEST_INVALID`, `DECLARATIVE_SMART_MANIFEST_INVALID` | `manifest.json` 或模板文件——JSON格式不正确或缺少必要字段，例如Atlas的参数示例。**处理方法：** 运行 `docara validate smart <name>` 并修正指定字段。 |
| `SMART_PROVIDER_TEMPLATE_REQUIRED` | 在组件的 `template/` 文件夹中没有一个 `.php` 或 `.blade.php` 模板文件。**处理方法：** 添加一个模板，例如 `template/default.php`。 |
| `SMART_PROVIDER_ASSET_INVALID` | 在 `manifest.json` 文件的 `assets` 分区中指定样式或脚本的路径不是字符串，或文件不存在。**处理方法：** 将文件放入组件文件夹，并以字符串形式指定路径。 |
| `SMART_PROVIDER_ALIASES_INVALID` | `extensions.docara.aliases` 中组件的额外名称填写错误。**处理方法：** 请以 `{"other.name": "原因"}` 的对象形式填写，并确保原因字段非空。 |
| `SMART_PROVIDER_ROOT_UNSAFE`, `SMART_PROVIDER_PATH_UNSAFE`, `SMART_PROVIDER_SYMLINK_FORBIDDEN` | 组件文件夹中存在符号链接或路径超出 `smart/`。**处理方法：** 将链接替换为普通文件。 |
| `SMART_REGISTRY_COMPONENT_NOT_FOUND` | 页面或命令引用了不存在的组件——通常是在 `:::` 之后的名称拼写错误。**处理方法：** 从 `docara list smart` 中获取正确的名称。 |
| `DECLARATIVE_COMPOSITE_PRESET_UNKNOWN`, `DECLARATIVE_COMPOSITE_PRESET_INVALID` | 复合组件中不存在此类预设，或其未以字符串形式记录。**处理方法：** 从 `docara inspect smart <name> --json` 中获取预设名称。 |
| `DECLARATIVE_COMPOSITE_PROPS_INVALID`, `DECLARATIVE_COMPOSITE_MANIFEST_INVALID` | 复合组件的参数与描述不符，或描述已损坏。**处理方法：** 检查 `docara inspect smart <name> --json`。 |

## 项目布局与分区

您的布局、视图、分区和区块位于 `design/layouts/`, `design/views/`, `design/sections/` 和 `design/blocks/`。

| 代码 | 原因和处理方法 |
| --- | --- |
| `DESIGN_PROJECT_NAMESPACE_RESERVED` | 命名空间 `docara`、`content`、`shell` 或 `ui` 被占用。**处理方法：** 使用项目命名空间。 |
| `DESIGN_ARTIFACT_JSON_INVALID` | `design/` 目录中的文件不是有效的 JSON。**处理方法：** 修正语法。 |
| `DESIGN_ARTIFACT_ID_INVALID`, `DESIGN_VIEW_ID_INVALID` | 文件名或 `id` 有误。**处理方法：** 将视图命名为 `layout.<namespace>.<name>` 或 `section.<namespace>.<name>`。 |
| `DESIGN_ARTIFACT_NAMESPACE_FORBIDDEN`, `DESIGN_NAMESPACE_COLLISION` | 描述使用了外部命名空间。**处理方法：** 使用项目命名空间。 |
| `DESIGN_ARTIFACT_DUPLICATE` | 两个具有相同 `id` 的描述。**处理方法：** 重命名其中一个。 |
| `DESIGN_ARTIFACT_PATH_INVALID`, `DESIGN_ARTIFACT_OUTSIDE_ROOT`, `DESIGN_PROVIDER_ROOT_INVALID`, `DESIGN_PROVIDER_ROOT_MISSING`, `DESIGN_PROVIDER_DIRECTORY_INVALID` | 文件夹 `design/` 或其子文件夹——链接无效，不存在，或文件未位于其子文件夹中。**处理方法：** 将文件放在普通文件夹 `design/layouts`、`views`、`sections`、`blocks` 中。 |
| `DESIGN_DEFAULT_LAYOUT_INVALID` | 没有模板或多个模板被指定为默认模板。**处理方法：** 仅保留一个。 |
| `DESIGN_LAYOUT_VIEW_INVALID`, `DESIGN_LAYOUT_REGION_CONTRACT_INVALID`, `DECLARATIVE_LAYOUT_VIEW_REGIONS_MISMATCH` | 模板引用了不存在的视图，或视图未设置所有模板区域，或重复设置了某些区域。**处理方法：** 每个模板区域在视图中仅设置一次。 |
| `DESIGN_SECTION_VIEW_INVALID`, `DESIGN_SECTION_SLOT_CONTRACT_INVALID`, `DESIGN_SECTION_REGION_CONTRACT_INVALID`, `DESIGN_SECTION_BLOCK_CONTRACT_INVALID`, `DECLARATIVE_SECTION_VIEW_SLOTS_MISMATCH` | 该部分引用了不存在的视图或块，其位置与视图不匹配，或不属于指定区域。**处理方法：** 运行命令 `docara validate section <id>` 检查该部分。 |
| `DESIGN_VIEW_TREE_INVALID`, `DECLARATIVE_VIEW_TAG_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_NOT_ALLOWED`, `DECLARATIVE_VIEW_ATTRIBUTE_INVALID`, `DECLARATIVE_VIEW_UTILITY_INVALID`, `DECLARATIVE_VIEW_NODE_INVALID`, `DECLARATIVE_VIEW_TARGET_DUPLICATED` | 视图树使用了禁用的标签或属性，记录有误或同一位置重复了。**处理方法：** 使用允许的标签和属性；列表由 `docara schema view --json` 显示。 |
| `DECLARATIVE_DEFINITION_NOT_ALLOWED`, `DESIGN_ARTIFACT_NOT_FOUND` | 指定了一个未注册的描述。**处理方法：** 从 `docara list layout`、`view`、`section` 或 `block` 中获取 `id`。 |

## 组合配方

配方组合（页面标题中的 `composition_recipe`）将页面组装成预先准备好的部分。

| 代码 | 原因和处理方法 |
| --- | --- |
| `COMPOSITION_RECIPE_PAGE_CONTENT_CONFLICT` | 食谱页面有其自身的文本。**处理方法：** 将可见文本移至食谱源文件中，页面文件中仅保留 `---` 之间的设置区块。 |
| `COMPOSITION_RECIPE_PLAN_PARITY_FAILED`, `COMPOSITION_RECIPE_DOCUMENT_INVALID` | 食谱修改了它本应仅重复的页面计划，或页面描述不完整。**处理方法：** 重新构建整个网站；如果错误再次出现，请报告此问题。 |
| `COMPOSITION_RECIPE_LOCK_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_CONFLICT` | 配方同时正在构建另一份构建。**处理方法：** 等待其完成后再重新尝试。 |
| `COMPOSITION_RECIPE_SNAPSHOT_MISSING`, `COMPOSITION_RECIPE_SNAPSHOT_UNKNOWN`, `COMPOSITION_RECIPE_SNAPSHOT_INTEGRITY_FAILED`, `COMPOSITION_RECIPE_SNAPSHOT_COLLISION`, `COMPOSITION_RECIPE_HEAD_INVALID`, `COMPOSITION_RECIPE_HEAD_COLLISION`, `COMPOSITION_RECIPE_DIGEST_INVALID`, `COMPOSITION_RECIPE_PAGE_KEY_INVALID`, `COMPOSITION_RECIPE_RESULT_INVALID`, `COMPOSITION_RECIPE_ACTIVATION_FAILED`, `COMPOSITION_RECIPE_ACTIVATION_REVISION_INVALID` | 配方保存的结果已损坏、被手动修改或无法保存。**处理方法：** 删除项目根目录下的 `.docara/composition-recipe/` 文件夹，并执行完整构建。 |

## 另请参阅

- [布局区域](/zh-hans/settings/layout-and-regions/)
- [界面组成](/zh-hans/development/composition/)
- [智能组件](/zh-hans/development/smart-components/)
- [错误代码](/zh-hans/reference/errors/)
