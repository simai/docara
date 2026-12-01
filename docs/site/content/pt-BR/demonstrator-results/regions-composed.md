---
noindex: true
---

# Reembolso de um pagamento

É possível reembolsar um pagamento total ou parcialmente em até 180 dias após a cobrança. Cada reembolso é criado em uma solicitação separada e recebe seu próprio status.

## Reembolso total

Envie o identificador do pagamento. O valor do reembolso será igual ao do pagamento.

```bash {title="Solicitação"}
curl https://api.acme-pay.example/v1/refunds \
  -u "$ACME_TEST_KEY:" \
  -d payment_id=pay_2Hk81
```

## Reembolso parcial

Inclua o valor `amount`. A soma dos reembolsos parciais deve ser igual ou inferior ao valor do pagamento.

## Status do reembolso

| Status | Significado |
| --- | --- |
| `pending` | O banco ainda está processando o reembolso |
| `succeeded` | O dinheiro foi enviado ao comprador |
| `canceled` | O banco recusou o reembolso |
