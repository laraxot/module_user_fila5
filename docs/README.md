---
title: "User — documentazione"
type: documentation
status: active
qmd: "user module documentation authentication authorization roles teams tenants"
---

# Documentazione del modulo User

User fornisce capacità riusabili di identità, autenticazione,
autorizzazione, team, tenant, OAuth e gestione dei dispositivi. Questa
documentazione è volutamente agnostica: il progetto ospitante definisce
profili verticali, branding, ruoli applicativi e pagine pubbliche.

## Ingresso rapido

| Area | Documento |
| --- | --- |
| Indice curato | [index.md](./index.md) |
| Manuali per ruolo | [manuals/](./manuals/) |
| Decisioni architetturali | [adr/README.md](./adr/README.md) |
| Contratti delle Action | [contracts/README.md](./contracts/README.md) |
| Story attive | [stories/](./stories/) |
| Documenti storici | [archive/docs-legacy/](../archive/docs-legacy/) |

## Manuali

- [Utente front office](./manuals/manuale-utente-frontoffice.md)
- [Utente completo](./manuals/manuale-utente.md)
- [Admin](./manuals/manuale-admin.md)
- [Super admin](./manuals/manuale-super-admin.md)
- [Altre figure](./manuals/manuale-altre-figure.md)

## Confini del modulo

User gestisce:

- account, identità, login, logout, verifica email e recupero password;
- ruoli, permessi e policy;
- team, inviti e contesto tenant;
- OAuth/Passport e provider Socialite configurabili dall'host;
- log di autenticazione, dispositivi e sessioni;
- risorse Filament per gli utenti autorizzati.

Non gestisce il dominio operativo del progetto che lo installa. Un profilo
verticale, un dipendente, un cittadino o un altro tipo di attore devono essere
definiti dall'applicazione ospitante e collegati tramite contratti stabili.

## Regole di manutenzione

- Una promessa di un'Action vive in `contracts/`.
- Una decisione irreversibile vive in `adr/`.
- Il lavoro in corso vive in `stories/`.
- Non duplicare qui documentazione del progetto ospitante.
- Prima di aggiungere un Markdown cercare l'indice esistente e mantenere il
  limite di 100 file `.md` ricorsivi in `docs/`.

## Verifica

Dal progetto Laravel host:

```bash
./vendor/bin/phpstan analyse Modules/User
./vendor/bin/pest Modules/User
```

Per i contratti e gli indici Markdown, verificare anche i link relativi e la
coerenza con il codice owner.
