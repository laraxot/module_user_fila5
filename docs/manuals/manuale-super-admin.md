---
created: 2026-11-30
updated: 2026-12-28
title: "Manuale super admin — User"
type: user-manual
status: active
screenshot: assets/user-admin-setting.webp
qmd: "manuale super admin oauth passport socialite provider reset password template dominio allow list configurazione"
---

# Manuale super admin — modulo User

Guida alla **configurazione a livello sistema** del modulo User: client
OAuth/Passport, provider sociali, template delle mail, allow-list domini e
impostazioni di sicurezza. Per il lavoro quotidiano sul pannello vedi
[manuale-admin.md](./manuale-admin.md); per la descrizione completa delle
schermate [manuale-utente.md](./manuale-utente.md).

> Super admin qui significa chi ha accesso alle sezioni avanzate del
> pannello `/user/admin` (gruppi OAuth, Sicurezza, Impostazioni provider
> socialite, Authentication). Il modulo espone la configurazione di
> Filament Shield tramite `GetSuperAdminConfigurationAction`
> ([contratto](../contracts/shield-configurazione.md)):
> `enabled`, `name`, `defined_via_gate`, `gate_interception_status`
> (default: `false`, `'Super Admin'`, `false`, `'block'`). La schermata di
> gestione degli utenti super admin non è in questo manuale perché nessuna
> risorsa dedicata è stata trovata nel perimetro verificato.

## 1. Client OAuth (Passport)

Risorse Filament del cluster Passport
(`app/Filament/Clusters/Passport/Resources/`): `OauthClientResource`,
`OauthAccessTokenResource`, `OauthAuthCodeResource`,
`OauthDeviceCodeResource`, `OauthPersonalAccessClientResource`,
`OauthRefreshTokenResource`. Le classi con lo stesso nome in
`app/Filament/Resources/`, insieme a `ClientResource` e
`PersonalAccessTokenResource`, restano nel codice ma l'accesso è negato
(`canAccess()` restituisce `false`): non compaiono nel menu.

Le Action di base (contratti in `docs/contracts/`):

- `CreateClientAction` / `CreateGenericClientAction` /
  `CreatePasswordClientAction` / `CreatePersonalAccessClientAction`:
  creano `oauth_clients` con UUID v4 come id e secret di 40 caratteri;
  `provider` vale `'users'` di default; i flag `personalAccess` e
  `password` passano senza controlli incrociati.
- `RegenerateClientSecretAction`: rigenera il secret.
- `RevokeClientAction`: revoca il client.
- `RevokeTokenAction`, `RevokeRefreshTokenAction`,
  `RevokeAllUserTokensAction`, `RevokeUserAccessAction`: revoca di token
  e accessi.

Flusso «device» (codice digitato su un altro schermo): **spento**.
`PassportServiceProvider` imposta `Passport::$deviceCodeGrantEnabled =
false` perché `/oauth/device` rispondeva 500 e il progetto non ha una
pagina per quel flusso (fix `a2620aaf21`, #1315). Non prometterlo a
nessun utente e non riaccenderlo senza pagina e collaudo dedicati. Le
risorse `OauthDeviceCodeResource` restano per consultare i codici
storici, non per avviare nuovi flussi.

Password grant: l'interruttore **«Abilita il password grant di Passport»**
nella pagina Impostazioni (`/user/admin/setting`,
`app/Filament/Pages/SettingPage.php`) abilita/disabilita il grant; la
modifica si applica al prossimo avvio dell'applicazione.
![Impostazioni](assets/user-admin-setting.webp)

*Figura: Impostazioni — screenshot reale del 28 dicembre 2026 (`/user/admin/setting`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## 2. Provider sociali (Socialite)

- **Impostazioni provider socialite** — pagina
  `SocialiteProviderSettingsPage` (menu «Credenziali dei
  provider social»).
  **Esiste solo in ambiente locale** (`canAccess()` richiede
  `app()->isLocal()`): in produzione le credenziali si mettono nella
  configurazione del server. In locale consente di configurare i provider OAuth
  (Google, GitHub, ecc.) dalla UI senza toccare `.env`. La configurazione
  viene salvata in `storage/app/private/socialite-config.php` e caricata da
  `SocialiteServiceProvider` al boot; il redirect URI è fornito da
  `GetProviderRedirectUriAction`.
- **Provider SSO** (`SsoProviderResource`) e **Autenticazione social**
  (`SocialProviderResource`, `SocialiteUserResource`) gestiscono i provider
  e gli utenti social collegati.
- Rotte frontoffice: `/{lang}/auth/login/{provider}` con provider
  `google|microsoft|github|auth0` (vedi
  [manuale-utente-frontoffice.md](./manuale-utente-frontoffice.md)).

Provider sociali supportati dalle dipendenze (`composer.json`):
`socialiteproviders/auth0` e `socialiteproviders/microsoft`, oltre ai
default Socialite.

## 3. Allow-list domini per il login social

`GetDomainAllowListAction` legge `config('socialite.domain_allowlist')` e
normalizza la lista (stringa → un elemento; elementi non scalari
scartati). Il confronto in `IsUserAllowedAction` è sensibile alle
maiuscole/minuscole e non normalizza spazi: la lista va scritta esattamente
come i domini email. Lista vuota = nessun vincolo (la logica di default
sta in `IsUserAllowedAction`; vedi
[contratto domain-allow-list](../contracts/socialite.md#get-domain-allow-list-action-a8c8ce2c58)).

## 4. Template mail di reset password

`EnsureResetPasswordMailTemplateAction`
([contratto](../contracts/auth.md#ensure-reset-password-mail-template-action-2d7fd8b23c))
garantisce il template `reset-password` (mailable `SpatieEmail`, slug
`reset-password`, layout `base.html`) in tutte le lingue `it`, `en`, `de`,
`es`. Un testo personalizzato **non viene mai sovrascritto**; il sistema
scrive solo se il campo è vuoto o contiene ancora il default legacy.

Il link inserito nella mail è costruito da `BuildPasswordResetUrlAction`
([contratto](../contracts/auth.md#build-password-reset-url-action-d24d03fc0b)):
radice da `config('app.url')` (mai dall'header `Host`, SEC-007), prefisso
di lingua della richiesta, `?email=` opzionale.

> Verificare che `APP_URL` sia l'URL pubblico corretto: un valore sbagliato
> produce link di reset non apribili.

## 5. Altre sezioni di configurazione

Dalla dashboard/sidebar (gruppi e voci verificate in
[manuale-utente.md](./manuale-utente.md)):

- **Impostazioni** (`SettingPage`): team personale automatico, password
  grant Passport, un solo gestore per il login SSO.
- **Password** (`Password` page): regole/rotazione password del pannello.
- **Funzionalità** (`FeatureResource`): feature flag. Il gruppo **Aspetto** è
  nel codice ma l'accesso è negato a tutti. I client applicativi stanno in **Passport / API**.
- **Dispositivi** e **Registro accessi**: vedi sezione audit in
  [manuale-admin.md](./manuale-admin.md).

## 6. Sicurezza — note operative

- Le API login hanno rate limiting via `build-api-login-limit-action`;
  sul pannello web il login è Filament standard.
- Tutti i token OAuth/Passport emessi sono elencati e revocabili dalle
  risorse OAuth: audit periodico consigliato su `OauthAccessTokenResource`.
- Gli eventi di autenticazione sono in `AuthenticationLogResource`
  (solo lettura per l'audit; l'Action di registrazione è
  `RecordAuthenticationLogAction`).

## Fonti verificabili

- Contratti: `get-super-admin-configuration-action.md`,
  `create-client-action.md`, `create-generic-client-action.md`,
  `create-password-client-action.md`,
  `create-personal-access-client-action.md`,
  `regenerate-client-secret-action.md`, `revoke-*-action.md`,
  `ensure-reset-password-mail-template-action.md`,
  `get-domain-allow-list-action.md`,
  `build-password-reset-url-action.md` in `docs/contracts/`.
- Codice: `app/Filament/Pages/SocialiteProviderSettingsPage.php`,
  `app/Filament/Pages/SettingPage.php`, `app/Providers/SocialiteServiceProvider.php`,
  `app/Providers/PassportServiceProvider.php`, `app/Filament/Resources/`.

## Riferimenti semantici per gli agenti AI (@see)

@see laravel/Modules/User/app/Filament/Pages/SocialiteProviderSettingsPage.php
@see laravel/Modules/User/app/Filament/Pages/SettingPage.php
@see laravel/Modules/User/app/Providers/SocialiteServiceProvider.php
@see laravel/Modules/User/app/Providers/PassportServiceProvider.php
@see laravel/Modules/User/app/Filament/Clusters/Passport/Resources
@see laravel/Modules/User/app/Filament/Clusters/Socialite/Resources
@see laravel/Modules/User/lang/it/setting.php
@see laravel/Modules/User/docs/manuals/screenshots.json
@see laravel/Modules/User/docs/manuals/manuale-admin.md
@see laravel/Modules/User/docs/manuals/manuale-utente.md
