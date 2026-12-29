---
created: 2026-12-24
title: "User in breve: decisioni, regole e contratti"
document_type: synthesis
module: User
status: active
updated: 2026-12-24
qmd: "user sintesi decisioni regole contratti login mfa sso ruoli permessi team tenant passport otp"
issues:
  - "https://github.com/quaeris-tv/base_quaeris_fila5/issues/1290"
---

# User in breve

Da leggere per prima. Riassume ciò che vale oggi, controllato sul codice il 24 dicembre 2026.
I dettagli stanno nei contratti e negli ADR collegati. Se questa pagina e il codice divergono, vale il codice.

## Che cosa fa

User possiede identità, accesso, ruoli, permessi, team e tenant. Gestisce login, registrazione, password, secondo
fattore, SSO, token API e registro degli accessi ([ADR 0007](../adr/0007-user-owns-identity-and-roles.md)).

| Serve | Punto di ingresso |
|---|---|
| Definire utente, profilo o tenant del progetto | estendere `BaseUser`, `BaseProfile`, `BaseTenant` |
| Indicare un utente in una firma | `Modules\Xot\Contracts\UserContract` |
| Scrivere una policy | estendere `Models\Policies\UserBasePolicy` |
| Controllare un permesso | `$user->hasPermissionToOrCreate('...')` |
| Pretendere una conferma recente dell'identità | `Auth\EnsureRecentIdentityConfirmationAction` |
| Creare un utente | `Actions\User\CreateUserAction` |
| Mandare una password temporanea | `Otp\SendOtpByUserAction` |
| Revocare gli accessi di un account | `Auth\RevokeUserAccessAction` |
| Sapere se la registrazione è aperta | `Auth\IsPublicRegistrationEnabledAction` |
| Chiudere il ritorno dal fornitore SSO | `Socialite\ProcessCallbackAction` |
| Mostrare login e registrazione in un tema | `Filament\Widgets\Auth\LoginWidget`, `RegisterWidget` |

Le esportazioni di Xot, il backup di Setting e gli export di Quaeris chiedono la conferma dell'identità. Gdpr usa la
registrazione, la revoca e l'evento `UserRegistered`.

| Rotta | Nota |
|---|---|
| `POST /api/user/login` | limite `user-login`; 403 `mfa_required` se serve il secondo fattore |
| `GET /api/v2/user`, `GET /api/v2/logout` | richiedono `auth:api` |
| `GET /{lang}/auth/login/{provider}` | `google`, `microsoft`, `github`, `auth0` |
| `GET /email/verify/{id}/{hash}` | utente autenticato e link firmato |

`routes/auth.php` e `routes/web_tall.php` non vengono caricati. Il ritorno dallo SSO è una pagina Folio del tema.

Comandi utili: `user:super-admin`, `user:assign-role`, `user:permission-matrix`, `user:reset-mfa`,
`user:change-password`, `user:sso-preflight`, `user:passport:install`.

## Regole

1. Registrazione e recupero password contano i tentativi prima di validare: per IP 10, per email 5 in registrazione e 3 nel
   recupero, ogni 10 minuti ([ADR 0001](../adr/0001-auth-submission-throttle-before-validation.md)).
2. Il registro degli accessi sta sulla connessione `user` e non deve rompere il login
   ([ADR 0002](../adr/0002-authentication-log-never-breaks-login.md), [contratto](../contracts/registro-accessi.md)).
3. Gli account cancellati si escludono nel provider di autenticazione, non in ogni pagina
   ([ADR 0004](../adr/0004-deleted-accounts-are-filtered-by-auth-provider.md)). Il provider esclude anche `is_active` falso.
4. L'utente SPID o CIE si riconosce dal codice fiscale, poi dall'email verificata
   ([ADR 0005](../adr/0005-digital-identity-upsert-by-fiscal-code.md)).
5. La pagina di login del front office segue il tema ([ADR 0006](../adr/0006-frontoffice-login-page-ownership.md)).
6. Controllare un permesso non lo crea: se manca dal catalogo l'accesso è negato e resta un avviso nel log
   ([ADR 0008](../adr/0008-catalogo-permessi-dichiarato-non-autocreato.md)). Il nome `hasPermissionToOrCreate` è storico.
7. Gli indici stanno nella migrazione che crea la tabella ([ADR 0009](../adr/0009-query-indexes-in-owner-create-migration.md)).
8. SAML non è installato; si aggiunge solo se un gestore lo chiede
   ([ADR 0020](../adr/0020-saml-su-richiesta-con-socialiteproviders-saml2-spento-finche-non-serve.md)).
9. Dal pannello solo un super-admin assegna il ruolo super-admin (`Role::mayAssignSuperAdmin`). I comandi da console
   non fanno questo controllo.
10. Un pannello di modulo si apre con il suo ruolo `{modulo}::admin` o con `::operator`, `::supervisor`, `::reader`. Il super-admin li apre tutti.
    La regola è in `BaseUser::canAccessPanel()`.

## Dati

- I modelli usano la connessione `user`. Se il tenant non la dichiara, coincide con quella predefinita. Fa eccezione
  `GuestAccessLink`, che resta sulla connessione predefinita.
- Utenti e tenant hanno chiave UUID, i team un intero. `fiscal_code` è unico.
- I ruoli usano i team di spatie (`teams` attivo, chiave `team_id`). Le tabelle ponte sono al singolare:
  `model_has_role`, `model_has_permission`, `role_has_permission`, `team_user`, `tenant_user`.
- Le altre tabelle principali sono `authentication_logs`, `socialite_users`, `sso_providers`, `oauth_*`, `profiles`, `features`.
- Disattivare un utente revoca i token. Le sessioni non si cancellano: cadono alla richiesta successiva, tramite il provider.

## Configurazione

- Regole della password: `config/{tenant}/password.php` o, se il file manca come oggi, i valori predefiniti di
  `PasswordData`: password non presente tra quelle violate note, minimo 8 caratteri con maiuscole, numeri e simboli, scadenza 60 giorni, password temporanea valida 5
  minuti. `PasswordData` riporta entro limiti fissi i valori estremi.
- `user.reauthentication`: la conferma dell'identità vale 15 minuti.
- `user.passport`: token 15 giorni, refresh 30 giorni, token personali 6 mesi ([contratto](../contracts/oauth-client-e-token.md)).
- `xra.multi_factor_authentication`: se manca vale `required`; è `disabled` in `config/local/quaeris`.
- `auth.registration_enabled`: la registrazione è aperta solo con il booleano `true`; chiave assente o valore non booleano la tengono chiusa.
- I provider SSO partono spenti e non registrano utenti nuovi senza `SOCIALITE_REGISTRATION`. Senza una lista di
  domini sono ammessi tutti, salvo `SOCIALITE_REQUIRE_DOMAIN_ALLOWLIST` ([contratto](../contracts/socialite.md)).
- `PERMISSION_AUTO_CREATE_MISSING`, spento, riattiva la creazione automatica dei permessi.
- Il registro degli accessi tiene 365 giorni se non impostato. La pulizia è pianificata in `laravel/routes/console.php`.

## Trappole

- Le uscite registrate prima del 24/12/2026 sono righe senza `login_at` e senza `logout_at`, con `login_successful` falso:
  sembrano accessi falliti (#1314). Dal 24/12 `LogoutListener` scrive `logout_at` sulla riga della
  propria sessione, il cui id è in sessione (`GetCurrentLoginLogAction`). Le righe già salvate non sono state toccate.
- `RecordAuthenticationLogAction` salta la scrittura se manca la tabella, ma non intercetta gli altri errori del database:
  la garanzia dell'ADR 0002 è più debole di come è scritta.
- L'alias `user` indica il modello scelto in `auth.providers.users.model`, che cambia con il tenant: quello di Quaeris o
  quello di User. L'altra classe usa come `model_type` il proprio nome, e nei dati possono esserci entrambe le forme: i ruoli
  dati con una classe possono non vedersi dall'altra. Per contare chi ha un ruolo leggere la tabella
  ponte, non `Role::users()`, come fa `quaeris:censimento-bypass`.
- Il trait `Models\Traits\HasRoles` del modulo non è usato. `BaseUser` usa `HasSpatiePermission`.
- `config/it/quaeris/auth.php` dà alla guardia `api` il driver `token` invece di `passport`: con quel tenant i token
  Passport non dovrebbero essere accettati da `auth:api`.
- `UpsertUserFromDigitalIdentityAction` non ha chiamanti in questo repo: l'accesso SPID o CIE qui non è attivo.
- Un utente nuovo da SSO riceve il ruolo `user` (`SOCIALITE_DEFAULT_ROLE`) solo se quel ruolo esiste in tabella. Altrimenti
  resta senza ruoli.
- `GetProviderButtonsAction` restituisce una lista vuota: non serve a mostrare i pulsanti SSO.
- `AssignFreeCreditsListener` dipende da un modulo Predict che non c'è, e non è registrato.
- `otp_length` non cambia la password temporanea, che ha 12 caratteri.
- Esistono tre `CreateUserAction`: in `Actions`, `Actions\User` e `Actions\Socialite`. Controllare l'import.
- L'ADR 0006 dice che `resources/views/pages/` manca di proposito. Oggi la cartella esiste, con login, registrazione e area
  personale; le pagine del tema Zero hanno la precedenza.
- L'ADR 0009 dice rimossa `2026_11_04_220000_add_query_supporting_indexes.php`: c'è ancora. Utenti, profili, team e ruoli
  hanno più migrazioni `create_*`, contro l'[ADR 0004 di Xot](../../../Xot/docs/adr/0004-one-model-one-migration.md).
- L'ADR 0004 dice che `DeleteAccountAction` di Gdpr non esiste: esiste, e revoca gli accessi.
- Le tabelle del modulo stanno sulla connessione `user`. `->unique('nome_tabella')` cerca invece su quella predefinita e può
  dare errore 500: usare `->unique(ignoreRecord: true)`, che parte dal modello.
- I codici di autorizzazione e i codici dispositivo di Passport non hanno la relazione `user`: si mostra `user_id`.
- Un client OAuth si crea solo con `ClientRepository` di Passport (`CreateGenericClientAction`): scrivere i campi a mano
  lascia vuoto `grant_types`. Il segreto si legge una volta, nell'avviso dopo la creazione.
- `grant_types` vuoto indica un client più vecchio della colonna: `OauthClientMutators` ne ricava i tipi dalle vecchie colonne.
- `/oauth/authorize` dà errore 500: manca `Passport::authorizationView()`. Le API usano `client_credentials` con un proprietario.

Molte invarianti nell'indice dei contratti risultano senza test: descrivono il codice, ma nessuna prova le difende.

## Dove cercare il resto

- [Contratti delle operazioni](../contracts/index.md) e [decisioni](../adr/index.md).
- [Autenticazione](argomenti/autenticazione.md), [team, ruoli e permessi](argomenti/team-ruoli-permessi.md),
  [sicurezza e privacy](argomenti/sicurezza-e-privacy.md) e [indice per argomento](index.md).
- Story aperte: [prima parte](argomenti/storie-aperte-0001-0275.md), [seconda](argomenti/storie-aperte-2.md),
  [terza](argomenti/storie-aperte-3.md).
- Le pagine `reference/raccolta-*.md` sono in gran parte materiale storico: servono a ricostruire un perché, non come regola.
