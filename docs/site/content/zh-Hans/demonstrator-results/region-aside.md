---
noindex: true
---

# 支付通知

付款或退款状态发生变化时，Acme Pay 会向你指定的地址发送通知。网店无需轮询 API 即可获知付款结果。

## 配置通知

在账户控制台填写通知地址。该地址必须使用 HTTPS，并在五秒内返回状态码 `200`。

## 通知格式

```json {title="请求正文"}
{
  "event": "payment.succeeded",
  "payment_id": "pay_2Hk81",
  "amount": "1500.00"
}
```

## 重试

如果服务器未响应，Acme Pay 会在 1、5 和 30 分钟后重试，随后每小时重试一次，持续一天。
