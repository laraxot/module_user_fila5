---
created: 2026-12-24
updated: 2026-12-24
title: "Chi esporta dati o cambia ruoli si autentica di nuovo"
type: story
status: review
date: 2026-12-24
module: User
related:
  - ./0523-secondo-fattore-e-tentativi-password-front-office.story.md
qmd: "bmad story nuova autenticazione conferma identita password codice secondo fattore esportazioni cambi di ruolo discussione 605"
---

# Chi esporta dati o cambia ruoli si autentica di nuovo

Issue: [#1309](https://github.com/quaeris-tv/base_quaeris_fila5/issues/1309) · discussione
[605](https://github.com/quaeris-tv/base_quaeris_fila5/discussions/605).

## Context and Problem Statement

Una sessione lasciata aperta bastava per scaricare risposte e recapiti o per dare un ruolo a qualcuno. La discussione
605 chiede una nuova autenticazione prima di queste operazioni. Chi entra con SPID, CIE o accesso unico pero' non ha
una password da reinserire.

## Decisione, da confermare prima del rilascio

- Chi ha una password reinserisce la password.
- Chi non ha una password inserisce il codice della sua app di autenticazione.
- Chi non ha ne' l'una ne' l'altro esce e accede di nuovo.

L'autenticazione vale 15 minuti (`user.reauthentication.valid_minutes`), anche quella dell'accesso. Il rientro con
«ricordami» non vale. `user.reauthentication.enabled` spegne tutto.

## Come funziona

- `EnsureRecentIdentityConfirmationAction` ferma la richiesta sul server e porta a `ConfirmIdentity`, che poi torna alla
  pagina di partenza. Se nessun pannello puo' mostrare la pagina, nega con 403.
- Le esportazioni passano da `RefuseExportByRoleMatrixAction` (Quaeris) e dalle azioni di esportazione di Xot; le altre
  la chiamano da sole.
- I ruoli: apertura e salvataggio delle pagine di utenti e ruoli, le azioni che collegano o scollegano ruoli, utenti e
  permessi, il nuovo utente di un gestore, il pulsante super-admin e il cambio password dalla tabella utenti.
- Il dump del database (`Setting`, `BackupMysql`) chiede la conferma ed e' riservato al super-admin.
- Una `fetch()` riceve 423 con `confirm_url` al posto del redirect.
- Code, console e API con token non hanno una sessione aperta da proteggere: non cambia nulla.
- I tentativi sono contati: cinque sulla password (contatore comune alle altre pagine), cinque sul codice.

## Limiti noti, da valutare con la conferma della scelta

- Uscire e rientrare con l'accesso unico vale come conferma anche se il provider non chiede di nuovo la password.
- Se i 15 minuti scadono con un modulo aperto, al salvataggio i dati scritti si perdono.
- Il download dei log (super-admin, dati mascherati) e gli allegati di Media non chiedono la conferma.

## Verifica

`Modules/User/tests/Feature/Auth/ReauthenticationTest.php`. Nelle altre prove la richiesta e' spenta da
`XotBaseTestCase`, perche' gli utenti di prova entrano senza un accesso.
