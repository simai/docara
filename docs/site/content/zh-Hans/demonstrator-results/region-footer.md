---
noindex: true
---

# API 错误代码

请求失败时，API 返回 HTTP 状态码以及一个 `error` 对象，其中包含机器可读的错误代码和说明。

| 代码 | HTTP | 处理方法 |
|---|---|---|
| `invalid_amount` | 400 | 用字符串传入金额，保留两位小数 |
| `invalid_key` | 401 | 检查密钥以及当前使用的是测试模式还是正式模式 |
| `payment_not_found` | 404 | 检查付款标识符 |
| `rate_limited` | 429 | 等待 `Retry-After` 响应头指定的时间后重试 |
