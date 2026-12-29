---
created: 2026-12-24
updated: 2026-12-29
title: "Il secondo fattore e il limite ai tentativi valgono su ogni pagina del front office"
type: story
status: review
date: 2026-12-24
module: User
related:
  - ../../../Xot/docs/adr/0047-mfa-mode-per-domain.md
  - ../../../../../docs/progetto/stories/phpstan-toolchain-verification.story.md
qmd: "bmad story secondo fattore mfa tentativi password profilo email front office volt folio livewire"
---

# Il secondo fattore e il limite ai tentativi valgono su ogni pagina del front office

Issue: [#1310](https://github.com/quaeris-tv/base_quaeris_fila5/issues/1310) · corsia `claude-wsl-verifica`.

## Context and Problem Statement

Due revisioni indipendenti del front office hanno trovato pagine dove bastava la password, senza il secondo fattore
attivo, e pagine dove la password attuale si poteva provare senza limite. Folio monta una rotta sola e Livewire ripete
solo i middleware di quella rotta: un controllo scritto sulla pagina non copre gli invii del componente. Dove vanno
messi i controlli perche' nessuna pagina li salti?

## Decision Drivers

- Il controllo deve valere per l'apertura della pagina e per ogni azione Livewire.
- Un solo contatore di tentativi per utente: uno per pagina ne regalava altri cinque a ogni pagina.
- Chi non ha attivato il secondo fattore continua a entrare: la modalita' la decide il dominio (ADR Xot 0047).
- Riuso di quanto esiste: middleware MFA di Xot, evento `PasswordReset`, `RevokeUserAccessAction` (#1308).

## Considered Options

1. Middleware sulla singola pagina Folio.
2. Controllo nel `boot()` del componente (trait) e regole password in due Action condivise.
3. Middleware globale su tutte le richieste Livewire.

## Decision Outcome

Scelta: **2**. La 1 lascia scoperti gli invii Livewire. La 3 toccherebbe anche i pannelli, che il controllo lo hanno gia'.

| Pezzo | Cosa fa |
|---|---|
| `RequiresMultiFactorChallenge` | nel `boot()` rinvia al login se il secondo fattore e' attivo e non superato |
| `ConfirmCurrentPasswordAction` | password attuale, 5 tentativi per utente su tutte le pagine, campo vuoto non contato |
| `ChangeOwnPasswordAction` | salva la password e lancia `PasswordReset`, che chiude gli altri accessi |
| `PasswordResetListener` | chiude anche il codice temporaneo (`is_otp`), oltre alla revoca di #1308 |
| reinvio della verifica (`ConsumeAuthSubmissionSlotAction`) | al massimo 3 invii in 10 minuti per indirizzo, 10 per IP |

Altre correzioni della stessa issue: il cambio di indirizzo nel pannello chiede la password e una nuova conferma; la
pagina profilo non rivela piu' quali indirizzi hanno un account; `account/delete` chiede la password; un parametro
ripetuto come array (`token[]=1`) riceve la risposta normale invece di un errore 500.

### Le pagine archiviate coprivano quelle vere

`resources/views/pages_old` conteneva componenti `@volt` con gli stessi nomi delle pagine vive. `Volt::test()` compila
tutte le viste e tiene l'ultima trovata: i test di profilo, verifica email e conferma password provavano l'archivio.
L'archivio e' ora in `resources/archive/pages`, fuori dalle viste, e `ScaffoldPagesRemovedTest` vieta nomi doppi.

### Consequences

- Buono: ogni difetto ha il suo test, e i test provano le pagine vere.
- Buono: una pagina nuova che chiede la password usa l'Action e ha gia' il limite.
- Cattivo: cinque errori su una pagina bloccano per un minuto anche le altre.

### Confirmation

- `User/tests/Feature/Auth/SecondFactorAndPasswordAttemptsTest.php`: un test per difetto.
- `Quaeris/tests/Feature/Gara/GuestArrayParametersTest.php`, `Notify/tests/Unit/ChannelInbox/WebhookInvokableActionsTest.php`.
- Eseguiti su MariaDB usa-e-getta in una rete privata, con l'ambiente sintetico della CI. Esito nella sezione sotto.

## Esito

| Prova | Risultato |
|---|---|
| Pest, 8 file di User legati alla issue | 55 passati, 2 saltati, 0 rossi |
| Pest, parametri ripetuti, CATI e lingua (Quaeris) | 78 passati, 0 rossi |
| Pest, modulo Gdpr intero | 239 passati, 24 saltati, 1 rosso estraneo (`RegisterPageTest`, gia' corretto su `dev`) |
| PHPStan `max` e Pint sui file toccati | 0 segnalazioni |

I 2 saltati chiedono il tema pubblico, che il dominio di prova non registra: vanno provati nel browser.

## Residui

- Gli utenti SPID/CIE non hanno una password: non possono cambiare indirizzo ne' chiudere l'account dal profilo.
- Nel codice non c'e' `trustProxies`: dietro un proxy i limiti per indirizzo IP sarebbero comuni a tutti.

## Seguito: freno del login provato con utenti veri

Il freno del login era controllato solo leggendo i sorgenti, e quel test era rimasto rosso perche' il codice era cambiato nella forma, non nei valori.
Ora `tests/Feature/Auth/LoginThrottleTest.php` prova cinque password sbagliate, il blocco di un minuto anche con quella giusta, l'azzeramento dopo un
accesso riuscito e il blocco dell'intero IP dopo venti tentativi su indirizzi diversi. `LoginSessionAndPasswordPolicyIsPinnedTest` (Quaeris) legge i
limiti dall'enum, e `politiche-sessione-e-password.md` elenca anche i freni aggiunti da questa story.

## Seguito del 29/12: recupero password, indirizzo sbagliato e profilo del pannello

- **Recupero password.** `ForgotPasswordWidget` mette in coda la richiesta intera (`SendPasswordResetLinkAction`), per ogni
  indirizzo, registrato o no: token e mail nascono nel worker, nella lingua della pagina. In coda va l'indirizzo, mai il
  token. Serve il worker della coda `default` (`docs/architettura/engineering/worker-coda.md`).
- **Indirizzo sbagliato.** `auth/verify` permette di correggerlo con la password attuale (`ChangeOwnEmailAction`): password,
  poi freno, poi «gia' in uso». La pagina ora segue anche la regola del secondo fattore.
- **Profilo del pannello.** `Auth\EditProfile` controlla la password attuale con `ConfirmCurrentPasswordAction`, prima degli
  altri campi: contatore comune, e nessuna indicazione sugli indirizzi gia' in uso.
- **Test.** `MyProfilePage` e' solo un rinvio: i casi del pannello provano `Auth\EditProfile`, compresa la revoca di token e
  altre sessioni. I test montano il componente (`user.auth.verify`), non la pagina, che ora e' un documento intero.
