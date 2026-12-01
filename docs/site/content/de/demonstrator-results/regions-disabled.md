---
noindex: true
---

# Nutzungsbedingungen der API

Diese Bedingungen gelten für alle Shops, die Zahlungen über Acme Pay annehmen.
Lesen Sie sie vollständig. Ohne Menü und Inhaltsverzeichnis steht dem Text die gesamte Breite
zur Verfügung.

## 1. Zugangsschlüssel

Der Shop hält seine Schlüssel geheim und gibt sie niemals an den Browser des Kunden weiter. Besteht der Verdacht,
dass ein Schlüssel offengelegt wurde, widerrufen Sie ihn noch am selben Tag im
Dashboard.

## 2. Kundendaten

Kartennummern gelangen nicht auf den Shopserver. Kunden geben sie auf der Zahlungsseite von
Acme Pay ein. Der Shop erhält nur die letzten vier Ziffern und das Ablaufdatum.

## 3. Beschränkungen

Pro Schlüssel sind höchstens 100 Anfragen pro Sekunde zulässig. Bei Überschreitung antwortet die API
mit Statuscode `429`.
