---
noindex: true
---

# L’oggetto Payment

Ogni pagamento registra importo, valuta, stato e cronologia delle modifiche. Tutti i campi sono inclusi nella risposta alla creazione del pagamento e nelle notifiche.

| Campo | Tipo | Esempio | Descrizione |
|---|---|---|---|
| `id` | stringa | `pay_2Hk81` | Identificativo del pagamento |
| `amount` | stringa | `1500.00` | Importo con due cifre dopo il punto decimale |
| `currency` | stringa | `RUB` | Codice valuta ISO 4217 |
| `status` | stringa | `succeeded` | `pending`, `succeeded` o `canceled` |
| `created_at` | data e ora | `2026-11-02T10:15:00Z` | Data e ora di creazione in UTC |
| `confirmation_url` | stringa | `https://pay.acme-pay.example/c/2Hk81` | Pagina di pagamento per il cliente |
