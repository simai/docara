---
noindex: true
---

# 支付退款

付款后 180 天内可全额或部分退款。每笔退款都通过单独的请求创建，并有独立的状态。

## 全额退款

传入付款标识符。退款金额将与付款金额相同。

```bash {title="请求"}
curl https://api.acme-pay.example/v1/refunds \
  -u "$ACME_TEST_KEY:" \
  -d payment_id=pay_2Hk81
```

## 部分退款

通过 `amount` 指定金额。多笔部分退款的总额不能超过付款金额。

## 退款状态

| 状态 | 含义 |
|---|---|
| `pending` | 银行正在处理退款 |
| `succeeded` | 款项已退给买家 |
| `canceled` | 银行拒绝了退款 |
