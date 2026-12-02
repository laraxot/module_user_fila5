---
title: "Contratti — modulo User"
type: index
module: User
tags: [contracts, actions, interfaces, user, autenticazione]
created: 2026-11-18
updated: 2026-11-26
owner: User
qmd: "User contract comportamentali autenticazione ruoli permessi SPID CIE invarianti pest group copertura backlog"
---

# Contratti del modulo User

## Metodo Harness

Un contratto descrive una singola operazione pubblica con effetti collaterali, chiamate esterne o invarianti di dominio. Documenta il comportamento osservabile, inclusi errori e non-goals, senza trasformare ogni metodo interno in un contratto.

Un contratto descrive cosa **promette** un'Action (input, output, invarianti con ID stabile, effetti collaterali, errori, cosa non fa) e distingue il
**promesso** dal **dimostrato**: la colonna `Group Pest` contiene l'ID solo se esiste un test con `->group('<ID>')`
(`cd laravel && vendor/bin/pest --group=<ID>`), altrimenti «— (non dimostrato)». Regola e formato:
[action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md), ADR [0012](../../../Xot/docs/adr/0012-behavioral-contract-governance.md).
Un file per Action, nome in kebab-case della classe, sei sezioni nell'ordine `Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`;
il docblock della classe contiene `@see` e `@contract docs/contracts/<file>.md`. Scheletro: [_template](_template.md). Perché le scelte di User sono quelle:
[ADR del modulo](../adr/README.md).

Ogni invariante ha un ID stabile, nel formato `USER-INV-N` o, per operazione, `USER-<OPERAZIONE>-INV-<N>`; il test Pest
corrispondente usa lo stesso ID come group. La classe implementatrice deve contenere `@contract docs/contracts/<file>.md`;
contratto, codice e test cambiano nello stesso commit.

Cosa promettono le Action di User che scrivono utenti, token, log o mandano email, e le interfacce di `app/Contracts`
documentate qui. Il group Pest, se c'è, prova l'invariante
(`vendor/bin/pest Modules/User/tests --group=<ID>`), «—» è debito dichiarato.

Leggili prima di chiamare, modificare o imitare un'Action di autenticazione. Formato e regola:
`Modules/Xot/docs/rules/action-behavioral-contract.md`.

## Stato di copertura (misurato il 2026-11-26)

| Misura | Valore |
|---|---|
| Contratti con `action:` valido e classe esistente | 78 (84 file `.php` in `app/Actions`; i 6 senza contratto sono elencati nel backlog) |
| Invarianti con ID | 208 |
| Invarianti dimostrate (group Pest) | 36 (17%) |
| Invarianti non dimostrate | 172 |
| Contratti riscritti e verificati contro il codice il 2026-11-26 | 15 (sezione «Contratti sensibili»): 36/59 invarianti dimostrate |
| Bozze ereditate dal merge con `laraxot/dev` | 63: 0/149 invarianti dimostrate; sei sezioni e tabella portate al formato, controllate a campione (`create-client`, `revoke-token`), non rilette una per una |

I group sono stati aggiunti il 2026-11-26 ai test che provano davvero l'invariante (solo l'annotazione `->group()`, nessun test nuovo). Un gruppo non garantisce che il test sia verde:
i test con database richiedono un database di test migrato e non sono stati eseguiti in questo passaggio (nessuna esecuzione Pest, per non scrivere sul database di sviluppo).

## Contratti sensibili (verificati)

Autenticazione, registrazione, OAuth, identità SPID/CIE, token, ruoli: chi può fare cosa. Ogni riga è stata riletta contro il sorgente e i test.

Il docblock dell'Action rimanda al file con il marker `@contract docs/contracts/<file>.md`, quello verificato dai test; la
riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare. Chi cambia il comportamento aggiorna il
contratto nello stesso commit.

## Contratti di Action

- [HasVerifiedIdentityAction](has-verified-identity-action.md) — decide se l'utente è verificato: email verificata oppure accesso `spid`/`cie`; senza utente risponde `false`, non scrive nulla.
- [UpsertUserFromDigitalIdentityAction](upsert-user-from-digital-identity-action.md) — trova o crea l'utente SPID/CIE per codice fiscale.
- [RevokeUserAccessAction](revoke-user-access-action.md) — revoca token Passport, refresh token e cookie "ricordami".
- [ConsumeAuthSubmissionSlotAction](consume-auth-submission-slot-action.md) — conta un invio di registrazione/recupero per IP ed email.
- [SendOtpByUserAction](send-otp-by-user-action.md) — sostituisce la password con un OTP hashato e lo manda per email.
- [RecordAuthenticationLogAction](record-authentication-log-action.md) — scrive il registro degli accessi senza mai rompere il login.
- [BuildActiveUserProviderAction](build-active-user-provider-action.md) — provider utenti che esclude gli account cancellati (`deleted_at`).
- [SetDefaultRolesBySocialiteUserAction](set-default-roles-by-socialite-user-action.md) — ruoli di default all'utente che entra con Socialite.

La cartella contiene un contratto per quasi ogni Action di `app/Actions`: qui sono elencati quelli di autenticazione e identità, i più sensibili; le Action senza contratto sono in [INDEX](index.md).

## Interfacce (`app/Contracts`)

- [HasTeamsAndUserContract](hasteamsandusercontract.md) — unione di `HasTeamsContract` e `UserContract`, con i metodi di ruolo nel team.
- [TeamContract](teamcontract.md) — cosa deve offrire un modello team (membri, permessi, inviti).

## Indice e template

- [INDEX](index.md) — tabella operativa operazione, contratto, classe, invarianti; è un elenco precedente a questo README e alcuni suoi nomi di file e classi non coincidono con i contratti qui sopra.
- [Template di contratto](template.md) — scheletro con le sei sezioni e la tabella degli invarianti, da copiare per una nuova Action.
