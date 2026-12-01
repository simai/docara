---
noindex: true
---

# Objeto Payment

O pagamento armazena valor, moeda, status e histórico de alterações. Todos os campos são retornados na resposta à criação do pagamento e nas notificações.

| Campo | Tipo | Exemplo | Descrição |
| --- | --- | --- | --- |
| `id` | string | `pay_2Hk81` | Identificador do pagamento |
| `amount` | string | `1500.00` | Valor com duas casas decimais após o ponto |
| `currency` | string | `RUB` | Moeda conforme a ISO 4217 |
| `status` | string | `succeeded` | `pending`, `succeeded` ou `canceled` |
| `created_at` | data e hora | `2026-11-02T10:15:00Z` | Data e hora de criação em UTC |
| `confirmation_url` | string | `https://pay.acme-pay.example/c/2Hk81` | Página de pagamento para o comprador |
