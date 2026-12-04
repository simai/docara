---
noindex: true
---

# 快速入门

用十分钟完成第一笔测试付款：获取密钥、创建付款并检查通知。

## 1. 获取测试密钥

打开账户控制台的“密钥”页面，选择“创建测试密钥”。测试密钥以 `test_` 开头。

## 2. 创建付款

```bash {title="请求"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=100.00 \
  -d currency=RUB
```

## 3. 使用测试卡付款

打开响应中的 `confirmation_url`，输入卡号 `4111 1111 1111 1111`，有效期填写任意未来日期。
