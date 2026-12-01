---
noindex: true
---

# 接收第一笔付款

创建付款，将买家引导至付款页面，然后等待结果通知。使用测试密钥即可完成测试，系统不会实际扣款。

## 1. 创建付款

```bash {title="请求"}
curl https://api.acme-pay.example/v1/payments \
  -u "$ACME_TEST_KEY:" \
  -d amount=1500.00 \
  -d currency=RUB \
  -d return_url=https://shop.example/thanks
```

响应中的 `confirmation_url` 是付款页面的地址。请将此地址提供给买家。

## 2. 等待结果

| 状态 | 含义 |
|---|---|
| `pending` | 买家尚未付款 |
| `succeeded` | 已收款 |
| `canceled` | 买家取消了付款或付款已超时 |

:::alert {type=info}
#### 无需轮询 API

状态会发送到你设置的通知地址。
:::
