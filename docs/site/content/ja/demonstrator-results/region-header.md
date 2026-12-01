---
noindex: true
---

# 初めての決済を受け付ける

決済を作成し、購入者を支払い画面に誘導して、結果の通知を待ちます。動作確認にはテストキーを使います。実際には課金されません。

## 1. 決済を作成する

```bash {title="リクエスト"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=1500.00 \
  -d currency=RUB \
  -d return_url=https://shop.example/thanks
```

レスポンスに支払い画面のアドレス `confirmation_url` が含まれます。購入者にこのアドレスを渡します。

## 2. 結果を待つ

| ステータス | 意味 |
| --- | --- |
| `pending` | 購入者はまだ支払っていません |
| `succeeded` | 入金されました |
| `canceled` | 購入者がキャンセルしたか、支払期限を過ぎました |

:::alert {type=info}
#### API のポーリングは不要です

ステータスは登録した通知先に届きます。
:::
