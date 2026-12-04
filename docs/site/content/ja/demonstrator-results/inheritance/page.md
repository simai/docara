---
noindex: true
---

# Payment オブジェクト

決済には金額、通貨、ステータス、変更履歴が保存されます。すべてのフィールドが決済作成のレスポンスと通知に含まれます。

| フィールド | 種類 | 使用例 | 説明 |
| --- | --- | --- | --- |
| `id` | 文字列 | `pay_2Hk81` | 決済 ID |
| `amount` | 文字列 | `1500.00` | 小数点以下 2 桁で表した金額 |
| `currency` | 文字列 | `RUB` | ISO 4217 の通貨コード |
| `status` | 文字列 | `succeeded` | `pending`、`succeeded`、`canceled` |
| `created_at` | 日時 | `2026-11-02T10:15:00Z` | UTC での作成日時 |
| `confirmation_url` | 文字列 | `https://pay.acme-pay.example/c/2Hk81` | 購入者向け支払い画面 |
