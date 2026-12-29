---
created: 2026-11-30
updated: 2026-12-28
title: "Manuale admin — User"
type: user-manual
status: active
screenshot: assets/user-admin-users.webp
qmd: "manuale admin pannello user gestione utenti ruoli permessi team tenant impostazioni"
---

# Manuale admin — modulo User

Guida al **lavoro quotidiano nel pannello** `/user/admin` per
l'amministratore di tenant. Per la descrizione completa di ogni schermata
(campi, colonne, passi) resta il riferimento
[manuale-utente.md](./manuale-utente.md); questo manuale riassume e
organizza per compito. La **configurazione avanzata** (client OAuth,
provider sociali, template mail, allow-list domini, super admin) è nel
[manuale-super-admin.md](./manuale-super-admin.md).

Tutte le immagini sono gli stessi screenshot reali di
`manuale-utente.md` (dati sintetici, `screenshots.json`).

## 1. Accesso

Pagina `/user/admin/login` — vedi
[manuale-utente.md](./manuale-utente.md) sezione «Accesso».

![Login del pannello User](assets/user-admin-login.webp)

*Figura: Login del pannello User — screenshot reale del 28 dicembre 2026 (`/user/admin/login`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Campi: Email, Password (con **Mostra password**), **Ricordami**, link
**Hai smarrito la password?**, pulsante **Accedi**.

## 2. Dashboard

`/user/admin`. Barra laterale raggruppata in Sicurezza, Autenticazione, Team,
Gestione accessi, Gestione utenti e Configurazione, con contatori sulle voci.
**Aspetto** è nel codice ma negato a tutti; le credenziali dei provider social
si vedono solo in ambiente locale.

![Dashboard del pannello User](assets/user-admin-dashboard.webp)

*Figura: Dashboard del pannello User — screenshot reale del 28 dicembre 2026 (`/user/admin`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Widget: **Accessi al giorno**, **Accessi recenti** e **Accessi utenti** con
filtro **Ultime 24 ore** (la serie viene da `GetLoginHistoryAction`,
[contratto](../contracts/registro-accessi.md#get-login-history-action-73eec656cf)).

## 3. Gestione utenti

`/user/admin/users`. Quattro schede riassuntive (utenti totali, attivi,
email verificate, accessi ultime 24h) e tabella con icone per riga.
Creazione: `/user/admin/users/create` — campi Nome, Cognome, Nome visualizzato,
email (obbligatoria e unica), password temporanea (l'utente deve
cambiarla al primo accesso), interruttore **Attivo**.

![Elenco utenti](assets/user-admin-users.webp)

*Figura: Elenco utenti — screenshot reale del 28 dicembre 2026 (`/user/admin/users`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*
![Nuovo utente](assets/user-admin-users-create.webp)

*Figura: Nuovo utente — screenshot reale del 28 dicembre 2026 (`/user/admin/users/create`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Dettaglio completo: [manuale-utente.md](./manuale-utente.md) sezione
«Utenti» e `app/Filament/Resources/UserResource/`.

### Cosa non puoi fare sugli account

Con il ruolo `user::admin` gestisci gli utenti dei tuoi gestori, ma
(`BaseUserPolicy`) non puoi: modificare o eliminare un super-admin, eliminare
te stesso, ripristinare un account eliminato o eliminarlo definitivamente,
azzerare la 2FA a te stesso o a un super-admin.

### Autenticazione a due fattori (2FA)

La tabella utenti mostra la colonna **2FA** (icona: app di autenticazione
configurata o no) e il filtro **2FA abilitata/disabilitata**
(`BaseUsersTable`, stato calcolato da `GetTwoFactorStatusAction`: abilitata
quando il segreto è presente). Per un utente con 2FA abilitata l'icona
**Reset 2FA** (scudo, nella riga) azzera segreto e codici di recupero con
conferma (`ResetTwoFactorAction`, permessi `update` sull'utente): al
prossimo accesso l'utente deve configurarla di nuovo. Usare solo dopo aver
verificato l'identità dell'utente (procedura in
`Modules/Quaeris/docs/gara/gestione-account.md`); in alternativa da console:
`user:reset-mfa --email=... --ticket=...` (riferimento della richiesta, obbligatorio, #371). Se il dominio è in modalità `required`
(es. trade, story 0176), chi non ha la 2FA viene mandato allo set-up
obbligatorio al login e non può saltarlo.

## 4. Ruoli e permessi

- **Ruoli** — `/user/admin/roles`: lista (Nome ruolo, Nome visualizzato, Guard,
  Team, Data creazione), filtro Guardia, pulsante **Crea ruolo**.
  ![Ruoli](assets/user-admin-roles.webp)

  *Figura: Ruoli — screenshot reale del 28 dicembre 2026 (`/user/admin/roles`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*
- **Permessi** — `/user/admin/permissions`: Nome, Creato il; filtro
  Guardia.
  ![Permessi](assets/user-admin-permissions.webp)

  *Figura: Permessi — screenshot reale del 28 dicembre 2026 (`/user/admin/permissions`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Il modello di autorizzazione è RBAC via Spatie Permission; le sezioni del
pannello compaiono solo se l'utente ha i permessi corrispondenti
(risorse Filament con policy).

## 5. Team e tenant

- **Team** — `/user/admin/teams`: Nome, Utenti, Codice, Team
  personale, Proprietario, Data creazione; pulsante **Crea team**.
  ![Team](assets/user-admin-teams.webp)

  *Figura: Team — screenshot reale del 28 dicembre 2026 (`/user/admin/teams`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*
- **Tenant** — `/user/admin/tenants`: Nome, E-mail, Cellulare, Slug, Team,
  Creato il; pulsante **Crea tenant**.
  ![Tenant](assets/user-admin-tenants.webp)

  *Figura: Tenant — screenshot reale del 28 dicembre 2026 (`/user/admin/tenants`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Voci collegate nel menu: Inviti ai team, Utenti team, Permessi team, Utenti
tenant.

## 6. Audit e sicurezza quotidiani

- **Registro accessi** (`AuthenticationLogResource`): registro di ogni
  tentativo di accesso (successo/fallimento, IP, user agent); query
  ristrette a chi guarda da `ScopeAuthenticationLogsToViewerAction` (il
  gestore vede i propri utenti e i colleghi, il super-admin tutto), e per un
  singolo autenticabile da `AuthenticationLogQueryAction`
  ([contratto](../contracts/registro-accessi.md#authentication-log-query-action-23fb9b7331)).
- **Dispositivi** (`DeviceResource`): browser/app registrati dagli utenti;
  `GetCurrentDeviceAction` aggiorna browser e versione a ogni richiesta.
- **Reimpostazioni password** (`PasswordResetResource`): token di reset emessi.
- **Profilo personale** — `/user/admin/my-profile-page`: nome, email e
  cambio password; le regole, scritte sotto il campo, si decidono in
  `/user/admin/password`.
  ![Il mio profilo](assets/user-admin-my-profile.webp)

  *Figura: Il mio profilo — screenshot reale del 28 dicembre 2026 (`/user/admin/my-profile-page`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## 7. Impostazioni del pannello

`/user/admin/setting` (voce **Impostazioni**, gruppo Configurazione):

- «Crea un team personale per ogni nuovo utente» (nella prova: spento).
- «Abilita il password grant di Passport» (nella prova: acceso; si applica
  al prossimo avvio).
- «Richiedi un solo gestore per il login SSO» (spento di default).

La pagina è riservata al super-admin.

![Impostazioni](assets/user-admin-setting.webp)

*Figura: Impostazioni — screenshot reale del 28 dicembre 2026 (`/user/admin/setting`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

> Le modifiche a client OAuth, provider sociali, template mail di reset,
> allow-list domini e configurazione super admin **non** sono compiti
> quotidiani: vedi [manuale-super-admin.md](./manuale-super-admin.md).

## 8. Impersonation

**Non presente.** Nessuna Action, risorsa o dipendenza di impersonation
(Spatie/Impersonate o simili) è presente nel modulo: non documentare una
funzionalità inesistente.

## Note

Le etichette inglesi e le chiavi grezze segnalate il 1° dicembre 2026 sono state
tradotte il 28 dicembre 2026.

## Fonti verificabili

- Stessi screenshot e fonti di `manuale-utente.md` (`screenshots.json`,
  `app/Filament/Resources/`, `app/Filament/Pages/MyProfilePage.php`).
- Contratti in `docs/contracts/` per log, dispositivi e query storiche.

## Riferimenti semantici per gli agenti AI (@see)

@see laravel/Modules/User/app/Filament/Pages/MyProfilePage.php
@see laravel/Modules/User/app/Datas/PasswordData.php
@see laravel/Modules/User/app/Filament/Resources/UserResource/Schemas/UserForm.php
@see laravel/Modules/User/app/Filament/Resources/UserResource/Tables/BaseUsersTable.php
@see laravel/Modules/User/app/Filament/Resources/AuthenticationLogResource
@see laravel/Modules/User/app/Filament/Resources/DeviceResource
@see laravel/Modules/User/app/Filament/Resources/PasswordResetResource
@see laravel/Modules/User/lang/it/password.php
@see laravel/Modules/User/lang/it/setting.php
@see laravel/Modules/User/docs/manuals/screenshots.json
@see laravel/Modules/User/docs/manuals/manuale-utente.md
@see laravel/Modules/User/docs/manuals/manuale-super-admin.md
