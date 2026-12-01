---
noindex: true
---

# 決済のキャンセル

購入者が支払う前であれば、ステータスが `pending` の決済をキャンセルできます。支払い済みの決済には返金を作成してください。

## リクエスト

```bash {title="リクエスト"}
curl -X POST https://api.acme-pay.example/v1/payments/pay_2Hk81/cancel \
  -u "$ACME_TEST_KEY:"
```

## レスポンス

決済が `canceled` になり、支払い画面を開けなくなります。

## 制限事項

決済の作成から 24 時間以内であればキャンセルできます。それ以降は自動的にキャンセルされます。
