---
noindex: true
---

# Codici di errore dell’API

Se la richiesta fallisce, l’API restituisce un codice HTTP e un oggetto `error` con un codice elaborabile dall’applicazione e una spiegazione.

| Codice | HTTP | Come intervenire |
|---|---|---|
| `invalid_amount` | 400 | Invia l’importo come stringa con due cifre dopo il punto decimale. |
| `invalid_key` | 401 | Verifica che la chiave corrisponda alla modalità usata: prova o produzione. |
| `payment_not_found` | 404 | Controlla l’identificativo del pagamento. |
| `rate_limited` | 429 | Ripeti la richiesta dopo il tempo indicato nell’intestazione `Retry-After`. |
