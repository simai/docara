---
noindex: true
---

# Notificações de pagamento

O Acme Pay envia uma notificação ao seu endereço sempre que o status de um pagamento ou reembolso muda. Assim, a loja recebe a confirmação sem consultar a API.

## Integração

Defina o endereço para notificações no painel. Ele deve usar HTTPS e responder com o código `200` em até cinco segundos.

## Formato da notificação

```json {title="Corpo da solicitação"}
{
  "event": "payment.succeeded",
  "payment_id": "pay_2Hk81",
  "amount": "1500.00"
}
```

## Reenvio

Se o seu servidor não responder, o Acme Pay fará novas tentativas após 1, 5 e 30 minutos e depois uma vez por hora durante 24 horas.
