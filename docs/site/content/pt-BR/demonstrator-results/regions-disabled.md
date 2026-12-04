---
noindex: true
---

# Termos de uso da API

Estes termos se aplicam a todas as lojas que recebem pagamentos pelo Acme Pay. Leia-os por completo. A página usa toda a largura para o texto, sem menu nem sumário.

## 1. Chaves de acesso

A loja deve guardar as chaves em segredo e mantê-las fora do navegador do comprador. Em caso de possível exposição a terceiros, revogue a chave no painel no mesmo dia.

## 2. Dados dos compradores

Os números de cartão são digitados na página de pagamento do Acme Pay e não passam pelo servidor da loja. A loja recebe somente os últimos quatro dígitos e a data de validade.

## 3. Limites

Cada chave pode fazer até 100 solicitações por segundo. Acima desse limite, a API responde com o código `429`.
