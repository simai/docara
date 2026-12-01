---
noindex: true
---

# クイックスタート

10 分で初めてのテスト決済を試します。キーを取得し、決済を作成して通知を確認します。

## 1. テストキーを取得する

管理画面の「キー」を開き、「テストキーを作成」を押します。テストキーは `test_` で始まります。

## 2. 決済を作成する

```bash {title="リクエスト"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=100.00 \
  -d currency=RUB
```

## 3. テストカードで支払う

レスポンスの `confirmation_url` を開き、カード番号 `4111 1111 1111 1111` と、将来の任意の有効期限を入力します。
