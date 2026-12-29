---
created: 2026-12-25
document_type: story
title: "Ogni ruolo entra da /login e trova la sua area di lavoro"
type: story
status: review
date: 2026-12-26
updated: 2026-12-26
module: User
related:
  - ../contracts/auth.md
qmd: "login operatore supervisore lettore pannello area di lavoro dashboard front office story"
---

# Ogni ruolo entra da /login e trova la sua area di lavoro

Issue: quaeris-tv/base_quaeris_fila5#1315.

## Context and Problem Statement

`/login` portava sempre al pannello principale, che rifiuta operatori, supervisori e lettori con «credenziali errate»
anche se la password è giusta. Chi entrava dal sito arrivava su una pagina con solo profilo e notifiche. Come fa ogni
ruolo ad arrivare al suo lavoro?

## Decision Drivers

- Non allargare chi può entrare in un pannello.
- Una sola fonte per la pagina di accesso e una sola regola per la porta.

## Considered Options

- Aprire il pannello principale a tutti i ruoli.
- Mandare `/login` al pannello Quaeris.
- Usare `GetLoginUrlAction` per `/login` e mostrare nella pagina d'arrivo i pannelli permessi.

## Decision Outcome

Chosen option: "usare `GetLoginUrlAction` e mostrare i pannelli permessi", because la scelta della pagina di accesso
esisteva già e `canAccessPanel()` resta l'unica regola. `GetUserWorkAreasAction` elenca i pannelli in cui si entra; dal
pannello principale si raggiungono gli altri, quindi lì basta un collegamento.

### Consequences

- Good, because nessun ruolo guadagna permessi: cambia solo dove viene portato.
- Bad, because dove il sito non ha una sua pagina di accesso `/login` porta ancora al pannello principale: lì operatori e
  supervisori usano `/quaeris/admin/login`.
- Neutral, because chi ha il secondo fattore ed entra dal sito viene rimandato al codice dal pannello, come prima.

### Confirmation

`User/tests/Feature/Auth/WorkAreasAfterLoginTest.php`, `User/tests/Feature/Auth/FrontOfficeAccessMatrixTest.php`.

## Acceptance Criteria

- [x] Operatore, supervisore e lettore hanno un collegamento al pannello Quaeris.
- [x] Chi non ha ruoli non vede aree di lavoro.
- [ ] Prova dal browser sul dominio di produzione.

## Esito

Pest verde sui due file, PHPStan 0 errori.
