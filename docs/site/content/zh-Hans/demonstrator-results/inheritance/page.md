---
noindex: true
---

# Payment 对象

付款对象包含金额、币种、状态和变更记录。创建付款的响应及后续通知都会返回以下字段。

| 字段 | 类型 | 示例 | 说明 |
|---|---|---|---|
| `id` | 字符串 | `pay_2Hk81` | 付款标识符 |
| `amount` | 字符串 | `1500.00` | 金额，保留两位小数 |
| `currency` | 字符串 | `RUB` | ISO 4217 币种代码 |
| `status` | 字符串 | `succeeded` | `pending`、`succeeded` 或 `canceled` |
| `created_at` | 日期和时间 | `2026-11-02T10:15:00Z` | 创建时间（UTC） |
| `confirmation_url` | 字符串 | `https://pay.acme-pay.example/c/2Hk81` | 买家的付款页面 |
