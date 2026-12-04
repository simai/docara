---
noindex: true
---

# 取消付款

买家付款前，可以取消状态为 `pending` 的付款。如果买家已经付款，可另行申请退款。

## 请求

```bash {title="请求"}
curl -X POST https://api.acme-pay.example/v1/payments/pay_2Hk81/cancel \
  -u "$ACME_TEST_KEY:"
```

## 响应

付款状态变为 `canceled`，付款页面随即关闭。

## 限制

付款创建后 24 小时内可以取消。超过时限后系统会自动取消。
