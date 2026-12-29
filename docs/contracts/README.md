---
status: active
title: "Contratti — modulo User"
type: index
module: User
tags: [contracts, actions, interfaces, user, autenticazione]
created: 2026-11-18
updated: 2026-12-08
owner: User
qmd: "User contract comportamentali autenticazione ruoli permessi SPID CIE invarianti pest group copertura backlog"
---

# Contratti del modulo User

Cosa promettono le Action di User che scrivono utenti, token, log o mandano email, e le interfacce di `app/Contracts` documentate qui. Un contratto descrive una singola operazione pubblica (input, output, invarianti con ID stabile, effetti collaterali, errori, cosa non fa), senza trasformare ogni metodo interno in un contratto, e distingue il **promesso** dal **dimostrato**: la colonna `Group Pest` contiene l'ID solo se esiste un test con `->group('<ID>')` (`cd laravel && vendor/bin/pest --group=<ID>`), altrimenti «— (non dimostrato)».

Leggili prima di chiamare, modificare o imitare un'Action di autenticazione. Perché le scelte di User sono quelle: [ADR del modulo](../adr/README.md).

## Formato

Le Action sono riunite in un file per dominio, `type: contract-group`, con una sezione per Action: nei metadati della sezione c'è `action: <FQCN>` e i sei titoli sono di terzo livello. Un contratto può anche restare da solo, nome in kebab-case della classe, sei sezioni nell'ordine `Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`. ID invariante nel formato `USER-INV-N` o, per operazione, `USER-<OPERAZIONE>-INV-<N>`.

Il docblock della classe contiene `@see` e il marker `@contract docs/contracts/<file>.md`, quello verificato dai test; la riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare. Contratto, codice e test cambiano nello stesso commit.

Regola e formato: [action-behavioral-contract](../../../Xot/docs/adr/rules/action-behavioral-contract.md), ADR [0012](../../../Xot/docs/adr/0012-behavioral-contract-governance.md). Scheletro: [_template](_template.md).

## File per dominio

- [Contratti: auth](auth.md): 12 contratti
- [Client OAuth e token Passport](oauth-client-e-token.md): 9 contratti
- [Contratti: operazioni generali](operazioni-generali.md): 6 contratti
- [Contratti: otp](otp.md): 4 contratti
- [Registro accessi e dispositivi](registro-accessi.md): 8 contratti
- [Configurazione Shield e permessi](shield-configurazione.md): 9 contratti
- [Provider Socialite](socialite-provider.md): 8 contratti
- [Contratti: socialite](socialite.md): 18 contratti
- [Contratti: user](user.md): 4 contratti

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

| Contratto | Scopo | Invarianti dimostrate |
|---|---|---|
| [UpsertUserFromDigitalIdentityAction](auth.md#upsert-user-from-digital-identity-action-05057fb608) | Trova o crea l'utente SPID/CIE per codice fiscale; collega per email solo se verificata. | 5/6 |
| [ProcessCallbackAction](socialite.md#process-callback-action-81aabd65af) | Ritorno OAuth: decide chi entra e chi viene registrato dopo il consenso del provider. | 2/7 |
| [LoginUserAction](socialite.md#login-user-action-24f0546781) | Apre la sessione per l'utente collegato al provider; rifiuta l'account cancellato. | 3/4 |
| [RegisterOauthUserAction](socialite.md#register-oauth-user-action-48d7926240) | Crea in transazione un nuovo utente e il collegamento OAuth per un cittadino sconosciuto. | 2/3 |
| [RegisterSocialiteUserAction](socialite.md#register-socialite-user-action-e23824f3dc) | Collega un provider OAuth a un utente locale già esistente (stessa email). | 0/3 |
| [SetDefaultRolesBySocialiteUserAction](socialite.md#set-default-roles-by-socialite-user-action-c6b5420e48) | Assegna ruoli di default in base al dominio dell'email del provider. | 2/3 |
| [IsUserAllowedAction](socialite.md#is-user-allowed-action-60c6a610c4) | Allowlist dei domini email ammessi al login OAuth. | 1/3 |
| [HasVerifiedIdentityAction](auth.md#has-verified-identity-action-4877bc985f) | Cancello «identità verificata»: email verificata oppure accesso `spid`/`cie`. | 3/5 |
| [BuildActiveUserProviderAction](auth.md#build-active-user-provider-action-9352f3d836) | Provider utenti che esclude gli account cancellati (`deleted_at`). | 4/4 |
| [RevokeUserAccessAction](operazioni-generali.md#revoke-user-access-action-9757a5effe) | Revoca token Passport, refresh token e cookie «ricordami» alla cancellazione dell'account. | 3/4 |
| [RevokeAllUserTokensAction](oauth-client-e-token.md#revoke-all-user-tokens-action-a72b3d5bd5) | Revoca in blocco gli access token Passport di un utente (admin Filament). | 2/2 |
| [DeleteUserAction](user.md#delete-user-action-9cbc29bbf7) | Cancellazione fisica dell'account con conferma password (percorso legacy del modulo User). | 1/4 |
| [SendOtpByUserAction](otp.md#send-otp-by-user-action-1b7ca20d9e) | Sostituisce la password con un OTP hashato e lo manda per email. | 2/3 |
| [ConsumeAuthSubmissionSlotAction](auth.md#consume-auth-submission-slot-action-25612812a0) | Conta un invio di registrazione/recupero password per IP ed email (freno anti-bot). | 4/4 |
| [RecordAuthenticationLogAction](registro-accessi.md#record-authentication-log-action-9a73526bcf) | Scrive il registro degli accessi senza mai rompere il login. | 2/4 |

## Altri contratti (bozze ereditate)

| Contratto | Scopo | Invarianti dimostrate |
|---|---|---|
| [AnalyzeSocialiteEmailDomainAction](socialite.md#analyze-socialite-email-domain-action-0a04c33373) | Dice se la email di un utente SSO appartiene al dominio di primo livello (`first_party`) o a quello cliente (`client`) configurati per il provider. Co | 0/3 |
| [AuthenticationLogQueryAction](registro-accessi.md#authentication-log-query-action-23fb9b7331) | Unica query dei log di autenticazione di un modello autenticabile (stessi filtri morph e chiave). Codice: `app/Actions/Activity/AuthenticationLogQueryAction.php:24-29`. Perché non ci sono copie: [issue 178](../../../../../docs/progetto/stories/issue-178-query-registro-accessi.story.md). | 0/2 |
| [BuildApiLoginLimitAction](auth.md#build-api-login-limit-action-b75ac45209) | Costruisce il limite di frequenza del `POST /api/user/login` (D-08, DCP-282), registrato come limiter `user-login` in `UserServiceProvider`. Codice: ` | 0/3 |
| [BuildPasswordResetUrlAction](auth.md#build-password-reset-url-action-d24d03fc0b) | Costruisce l'URL assoluto del link di reset password inserito nell'email (SEC-007). Codice: `app/Actions/Auth/BuildPasswordResetUrlAction.php:16-42`. | 0/4 |
| [CreateClientAction](oauth-client-e-token.md#create-client-action-2a05e5a4e1) | Crea e salva un client OAuth2 Passport (`oauth_clients`). Codice: `app/Actions/Passport/CreateClientAction.php`. | 0/3 |
| [CreateGenericClientAction](oauth-client-e-token.md#create-generic-client-action-652f98dbf0) | Crea e salva un client OAuth2 Passport con i flag di tipo passati dal chiamante. È la base usata da `CreatePasswordClientAction` e `CreatePersonalAcce | 0/2 |
| [CreatePasswordClientAction](oauth-client-e-token.md#create-password-client-action-99d91e655d) | Crea un client OAuth2 di tipo *password grant* delegando a `CreateGenericClientAction` con `password: true` e `personalAccess: false`. Codice: `app/Ac | 0/2 |
| [CreatePersonalAccessClientAction](oauth-client-e-token.md#create-personal-access-client-action-b3b10e7b04) | Crea un client OAuth2 di tipo *personal access* delegando a `CreateGenericClientAction` con `personalAccess: true` e `password: false`. Codice: `app/A | 0/1 |
| [CreateSocialiteUserAction](socialite.md#create-socialite-user-action-f857c606ea) | Crea il record `SocialiteUser` che collega un utente locale a un'identità del provider OAuth. Codice: `app/Actions/Socialite/CreateSocialiteUserAction | 0/2 |
| [CreateUserAction](operazioni-generali.md#create-user-action-c7beb149dd) | Crea un nuovo utente con nome, email e password hashata; include due passi che oggi sono solo log. Codice: `app/Actions/CreateUserAction.php` (namespa | 0/3 |
| [EnsureResetPasswordMailTemplateAction](auth.md#ensure-reset-password-mail-template-action-2d7fd8b23c) | Garantisce il template `reset-password` della mail di reimpostazione password, in tutte le lingue del sito (DCP-285, D-05). Codice: `app/Actions/Auth/ | 0/4 |
| [GetCurrentDeviceAction](registro-accessi.md#get-current-device-action-bab42262ca) | Trova o crea la riga `Device` del dispositivo che sta facendo la richiesta, e ne aggiorna browser e versione. Codice: `app/Actions/GetCurrentDeviceAct | 0/3 |
| [GetDomainAllowListAction](socialite.md#get-domain-allow-list-action-a8c8ce2c58) | Restituisce la lista dei domini ammessi al login SSO da `config('socialite.domain_allowlist')`, normalizzata. Codice: `app/Actions/Socialite/GetDomain | 0/2 |
| [GetGuardAction](socialite.md#get-guard-action-b1fccc12a8) | Restituisce il guard di autenticazione indicato da `config('filament.auth.guard')`. Codice: `app/Actions/Socialite/GetGuardAction.php`. | 0/1 |
| [GetLoginHistoryAction](registro-accessi.md#get-login-history-action-73eec656cf) | Serie storica degli accessi, bucket per giorno o per mese, letta da `authentication_logs`. Codice: `app/Actions/Login/GetLoginHistoryAction.php:23-113 | 0/4 |
| [GetLoginRedirectRouteAction](socialite.md#get-login-redirect-route-action-ddea27bc96) | Restituisce il nome di rotta verso cui reindirizzare dopo il login SSO. Codice: `app/Actions/Socialite/GetLoginRedirectRouteAction.php`. | 0/1 |
| [GetLoginStatsAction](registro-accessi.md#get-login-stats-action-c6cfe70845) | Statistiche di accesso per il widget di monitoraggio: totale, oggi, ieri, ultimi 7 e 30 giorni, variazione e trend a 7 giorni. Codice: `app/Actions/Lo | 0/4 |
| [GetMissingProviderSettingsAction](socialite-provider.md#get-missing-provider-settings-action-f15da1cbcb) | Elenca le variabili d'ambiente che mancano, o sono segnaposto, perché un provider OAuth sia utilizzabile. Codice: `app/Actions/Socialite/GetMissingPro | 0/2 |
| [GetNewPasswordAction](user.md#get-new-password-action-5b4b5768be) | Genera una nuova password temporanea pronunciabile, ne salva l'hash sull'utente e restituisce il valore in chiaro da comunicare una sola volta. Codice | 0/3 |
| [GetPermissionModelAction](shield-configurazione.md#get-permission-model-action-7d0759f30d) | Restituisce il nome della classe modello dei permessi, da config, con default Spatie. Codice: `app/Actions/GetPermissionModelAction.php:11-24`. | 0/2 |
| [GetPostLoginUrlAction](auth.md#get-post-login-url-action-62b1f30bc8) | Restituisce la pagina d'arrivo dopo login e registrazione quando nessuna pagina l'ha richiesta: l'area personale localizzata. Codice: `app/Actions/Aut | 0/2 |
| [GetProviderButtonsAction](socialite-provider.md#get-provider-buttons-action-4b9018bbad) | Dovrebbe restituire i pulsanti di login per i provider. Oggi restituisce sempre una lista vuota. Codice: `app/Actions/Socialite/GetProviderButtonsActi | 0/1 |
| [GetProviderRedirectUriAction](socialite-provider.md#get-provider-redirect-uri-action-8a6b90cd26) | Restituisce l'URI di callback da registrare presso il provider, costruito nella lingua predefinita e non in quella della pagina. Codice: `app/Actions/ | 0/2 |
| [GetProviderScopesAction](socialite-provider.md#get-provider-scopes-action-0b135dc367) | Restituisce gli scope OAuth configurati per un provider in `config('services.<provider>.scopes')`. Codice: `app/Actions/Socialite/GetProviderScopesAct | 0/2 |
| [GetProviderSetupGuideAction](socialite-provider.md#get-provider-setup-guide-action-1bcc5b2e6c) | Prepara i segnaposto del testo di guida `user::auth.provider-setup-guide`: nome del provider, variabili mancanti, console per creare le credenziali, U | 0/3 |
| [GetUserModelAttributesFromSocialiteAction](socialite-provider.md#get-user-model-attributes-from-socialite-action-a6b7cac5a1) | Traduce l'identità OAuth in un DTO di attributi per il modello utente, con validazioni esplicite. Codice: `app/Actions/Socialite/GetUserModelAttribute | 0/4 |
| [GetUserTeamsOptionAction](operazioni-generali.md#get-user-teams-option-action-5fc432d563) | Costruisce le opzioni di una Select con i team dell'utente corrente. Codice: `app/Actions/Team/GetUserTeamsOptionAction.php:10-31`. | 0/3 |
| [HashOtpValueAction](otp.md#hash-otp-value-action-3d3df2e5d8) | Calcola l'hash di un valore OTP con l'hasher Illuminate. Codice: `app/Actions/Otp/HashOtpValueAction.php:10-21`. | 0/1 |
| [IsNotificationSchemaReadableAction](operazioni-generali.md#is-notification-schema-readable-action-dfc4dca4e6) | Verifica che la tabella `notifications` esista sulla connessione del modello prima di interrogarla dal front office. Codice: `app/Actions/Notification | 0/2 |
| [IsProviderConfiguredAction](socialite-provider.md#is-provider-configured-action-c4ff050074) | Dice se un provider OAuth ha tutte le impostazioni reali. Codice: `app/Actions/Socialite/IsProviderConfiguredAction.php`. | 0/1 |
| [IsRegistrationEnabledAction](socialite.md#is-registration-enabled-action-b5da1aaf18) | Dice se la registrazione di nuovi utenti via SSO è abilitata. Codice: `app/Actions/Socialite/IsRegistrationEnabledAction.php`. | 0/1 |
| [IsUserDatabaseConfiguredAction](operazioni-generali.md#is-user-database-configured-action-60dcc201ac) | Dice se la connessione `user` ha un database configurato, senza aprirla. Codice: `app/Actions/Database/IsUserDatabaseConfiguredAction.php:23-33`. | 0/2 |
| [LogRegistrationAction](operazioni-generali.md#log-registration-action-4b88910a36) | Scrive nel log di attività la registrazione di un nuovo utente. Codice: `app/Actions/Activity/LogRegistrationAction.php:10-28`. | 0/2 |
| [LogoutUserAction](socialite.md#logout-user-action-2a9d575884) | Chiude l'accesso di un utente: revoca il suo access token Passport e i refresh token collegati, e marca il logout sui dispositivi. Codice: `app/Action | 0/3 |
| [OtpHashNeedsRehashAction](otp.md#otp-hash-needs-rehash-action-9c410468b7) | Dice se un hash OTP va ricalcolato con l'algoritmo corrente. Codice: `app/Actions/Otp/OtpHashNeedsRehashAction.php:10-21`. | 0/1 |
| [RecordLoginPulseAction](registro-accessi.md#record-login-pulse-action-6f7bf7f5f4) | Registra un accesso nel contatore aggregato di Laravel Pulse. Codice: `app/Actions/Login/RecordLoginPulseAction.php:10-22`. | 0/2 |
| [RedirectToLoginAction](socialite.md#redirect-to-login-action-dfe11b4757) | Riporta l'utente alla pagina di login FO con un messaggio di errore, mostrato sia come notifica Filament sia come errore sul campo `email`. Codice: `a | 0/3 |
| [RegenerateClientSecretAction](oauth-client-e-token.md#regenerate-client-secret-action-74945f076d) | Sostituisce il `secret` di un client OAuth2 con uno nuovo casuale e lo restituisce in chiaro. Codice: `app/Actions/Passport/RegenerateClientSecretActi | 0/2 |
| [RememberLoginReturnUrlAction](auth.md#remember-login-return-url-action-fd10e731a0) | Ricorda la pagina che ha mandato l'utente al login, così che `redirectIntended()` lo riporti indietro. Codice: `app/Actions/Auth/RememberLoginReturnUr | 0/4 |
| [ResendEmailVerificationAction](auth.md#resend-email-verification-action-2792566df9) | Reinvia la mail di verifica dell'indirizzo, senza verificare nulla (DCP-285, D-04). Codice: `app/Actions/Auth/ResendEmailVerificationAction.php:16-33` | 0/2 |
| [GetExclusionsConfigurationAction](shield-configurazione.md#get-exclusions-configuration-action-2072d56eb2) | Legge da `config/filament-shield.php` la configurazione delle esclusioni (generale, risorse, pagine, widget) e la normalizza. Codice: `app/Actions/Shi | 0/2 |
| [GetFilamentUserConfigurationAction](shield-configurazione.md#get-filament-user-configuration-action-13b4aa7714) | Riassume la configurazione del ruolo "filament user" di Shield, leggendola da `FilamentShieldData`. Codice: `app/Actions/Shield/GetFilamentUserConfigu | 0/2 |
| [GetNotifiableEmailAction](auth.md#get-notifiable-email-action-eb511f5f71) | Risolve l'indirizzo a cui spedire le email di autenticazione (reset password, verifica email). Codice: `app/Actions/Auth/GetNotifiableEmailAction.php: | 0/3 |
| [GetPermissionsConfigurationAction](shield-configurazione.md#get-permissions-configuration-action-31d1d03443) | Raccoglie in un array la configurazione di permessi ed entità di Filament Shield (prefissi, flag di entità, modelli Role/Permission) e fornisce due he | 0/2 |
| [GetShieldAuthenticationConfigurationAction](shield-configurazione.md#get-shield-authentication-configuration-action-77f71e3070) | Riassume guard e modello di autenticazione usati da Filament Shield. Codice: `app/Actions/Shield/GetShieldAuthenticationConfigurationAction.php`. | 0/3 |
| [GetShieldResourceConfigurationAction](shield-configurazione.md#get-shield-resource-configuration-action-6d798e31bc) | Riassume la configurazione della risorsa Shield (slug, navigazione, ricerca globale) e verifica se la RoleResource è pubblicata. Codice: `app/Actions/ | 0/3 |
| [GetSuperAdminConfigurationAction](shield-configurazione.md#get-super-admin-configuration-action-372d2f001a) | Riassume la configurazione del super admin di Filament Shield (abilitazione, nome, definizione via gate, stato di intercettazione del gate). Codice: ` | 0/1 |
| [GetUserNameFieldsFromSocialiteAction](socialite-provider.md#get-user-name-fields-from-socialite-action-1a7bb81d09) | Ricava nome e cognome da un'identità OAuth, con tre fonti in ordine: attributo `name`, campo `name` dei dati grezzi, parte locale dell'email. Codice:  | 0/3 |
| [RetrieveOauthUserAction](socialite.md#retrieve-oauth-user-action-58d3c18b4b) | Completa lo scambio OAuth con il provider e restituisce l'utente. Su `InvalidStateException` dispatcha `InvalidState` e ritorna `null`. Codice: `app/A | 0/2 |
| [RetrieveSocialiteUserAction](socialite.md#retrieve-socialite-user-action-fc32c33b19) | Cerca il collegamento SSO per provider e id esterno e ne aggiorna il campo `token` con il token ricevuto dal provider. Codice: `app/Actions/Socialite/ | 0/3 |
| [RevokeClientAction](oauth-client-e-token.md#revoke-client-action-4da1a3c705) | Marca un client OAuth2 come revocato e, se richiesto, revoca in blocco i suoi access token. Codice: `app/Actions/Passport/RevokeClientAction.php`. | 0/3 |
| [RevokeRefreshTokenAction](oauth-client-e-token.md#revoke-refresh-token-action-c7278c03a9) | Revoca un singolo refresh token Passport. Codice: `app/Actions/Passport/RevokeRefreshTokenAction.php`. | 0/2 |
| [RevokeTokenAction](oauth-client-e-token.md#revoke-token-action-05430e0edc) | Revoca un access token Passport e, se presente, il suo refresh token. Codice: `app/Actions/Passport/RevokeTokenAction.php`. | 0/3 |
| [GetPermissionModelAction](shield-configurazione.md#shield-get-permission-model-action-58dfbb2030) | Restituisce il FQCN del modello Permission da usare, letto da `config('permission.models.permission')` con default `Spatie\Permission\Models\Permissio | 0/2 |
| [ShieldUtilsAction](shield-configurazione.md#shield-utils-action-88eccac248) | Contenitore legacy di una cinquantina di metodi statici che leggono la configurazione di Filament Shield. Il `execute()` d'istanza non fa nulla. Il do | 0/3 |
| [CreateUserAction](socialite.md#socialite-create-user-action-d045b51a38) | Crea un utente locale a partire dagli attributi dell'identità OAuth, gli assegna i ruoli di default e restituisce l'istanza aggiornata. Codice: `app/A | 0/3 |
| [StoreIntendedUrlAction](auth.md#store-intended-url-action-648e24cfa6) | Ricorda la pagina a cui tornare dopo il login, per gli ospiti che non passano dal middleware `auth` (CMT-022). Codice: `app/Actions/Auth/StoreIntended | 0/3 |
| [UpdateUserAction](user.md#update-user-action-0ed07fee41) | Aggiorna un utente dentro una transazione: esclude i campi di sistema, gestisce password ed email, valida l'unicità dell'email e rilegge il modello. C | 0/4 |
| [CreateUserAction](user.md#user-create-user-action-8a0f95a4e7) | Crea un utente dal form di registrazione, riempiendo il campo `name` quando manca (NOT NULL senza default). Codice: `app/Actions/User/CreateUserAction | 0/3 |
| [ValidateProviderAction](socialite.md#validate-provider-action-1814114c8b) | Si assicura che il provider OAuth sia configurato, altrimenti lancia `ProviderNotConfigured`. Codice: `app/Actions/Socialite/ValidateProviderAction.ph | 0/2 |
| [VerifyOtpHashAction](otp.md#verify-otp-hash-action-8adbffed7c) | Verifica che un valore OTP in chiaro corrisponda all'hash salvato. Codice: `app/Actions/Otp/VerifyOtpHashAction.php:10-21`. | 0/1 |

Le Action rinominate `Get*Action` (ADR Xot [0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)) hanno un solo contratto, `get-*-action.md`, citato dal docblock `@contract`. I duplicati `resolve-*-action.md` sono stati tolti il 2026-12-22.

## Backlog contract

Action in `app/Actions` senza contratto (nessuna scrive dati o chiama servizi esterni):

| File | Motivo |
|---|---|
| `Filament/NormalizeFormSchemaAction.php` | normalizza uno schema di form in memoria; nessun effetto esterno |
| `Login/Concerns/GetLoginLogQuery.php` | trait di supporto, non è un'Action |
| `Otp/Hasher.php` | adattatore di hashing senza stato |
| `Socialite/ProcessCallbackSession.php` | contiene la chiave di sessione `KEY` (coperta da [process-callback-action](socialite.md#process-callback-action-81aabd65af)) |
| `Socialite/Utils/EmailDomainAnalyzer.php` | riconoscimento del dominio che decide i ruoli di default: coperto indirettamente da [set-default-roles-by-socialite-user-action](socialite.md#set-default-roles-by-socialite-user-action-c6b5420e48); un contratto proprio è utile se la configurazione `email_domains` viene attivata |
| `Socialite/Utils/UserNameFieldsResolver.php` | ricava nome e cognome dai dati del provider; coperta da [get-user-name-fields-from-socialite-action](socialite-provider.md) |

Da rileggere contro il codice per prime, tra le bozze ereditate (scrivono dati personali o credenziali): `create-client-action`, `create-generic-client-action`,
`create-password-client-action`, `create-personal-access-client-action`, `regenerate-client-secret-action`, `revoke-client-action`, `revoke-token-action`,
`revoke-refresh-token-action` (client e token Passport); `logout-user-action`, `update-user-action`, `create-user-action`, `user-create-user-action`,
`socialite-create-user-action`, `get-new-password-action` (utenti e password); `resend-email-verification-action`, `ensure-reset-password-mail-template-action` (posta).

## Backlog test

Invarianti non dimostrate dei contratti sensibili (ognuna ha bisogno di un test nuovo o di un'annotazione su un test che oggi non esiste):

| Contratto | Invarianti senza group |
|---|---|
| [UpsertUserFromDigitalIdentityAction](auth.md#upsert-user-from-digital-identity-action-05057fb608) | USER-SPID-UPSERT-INV-6 |
| [ProcessCallbackAction](socialite.md#process-callback-action-81aabd65af) | USER-SOCIAL-CALLBACK-INV-2, USER-SOCIAL-CALLBACK-INV-4, USER-SOCIAL-CALLBACK-INV-5, USER-SOCIAL-CALLBACK-INV-6, USER-SOCIAL-CALLBACK-INV-7 |
| [LoginUserAction](socialite.md#login-user-action-24f0546781) | SOCIALITE-LOGIN-INV-2 |
| [RegisterOauthUserAction](socialite.md#register-oauth-user-action-48d7926240) | SOCIALITE-REGISTER-OAUTH-INV-3 |
| [RegisterSocialiteUserAction](socialite.md#register-socialite-user-action-e23824f3dc) | SOCIALITE-REGISTER-SU-INV-1, SOCIALITE-REGISTER-SU-INV-2, SOCIALITE-REGISTER-SU-INV-3 |
| [SetDefaultRolesBySocialiteUserAction](socialite.md#set-default-roles-by-socialite-user-action-c6b5420e48) | SOCIALITE-DEFAULT-ROLES-INV-3 |
| [IsUserAllowedAction](socialite.md#is-user-allowed-action-60c6a610c4) | SOCIALITE-ALLOWED-INV-2, SOCIALITE-ALLOWED-INV-3 |
| [HasVerifiedIdentityAction](auth.md#has-verified-identity-action-4877bc985f) | USER-VERIFIED-INV-4, USER-VERIFIED-INV-5 |
| [RevokeUserAccessAction](operazioni-generali.md#revoke-user-access-action-9757a5effe) | USER-REVOKE-INV-4 |
| [DeleteUserAction](user.md#delete-user-action-9cbc29bbf7) | DELETE-USER-INV-2, DELETE-USER-INV-3, DELETE-USER-INV-4 |
| [SendOtpByUserAction](otp.md#send-otp-by-user-action-1b7ca20d9e) | USER-OTP-SEND-INV-3 |
| [RecordAuthenticationLogAction](registro-accessi.md#record-authentication-log-action-9a73526bcf) | USER-AUTHLOG-INV-2, USER-AUTHLOG-INV-4 |

Casi particolari:

- `login-user-action` (SOCIALITE-LOGIN-INV-2): esistono due test («throws when related user is not authenticatable») ma sono rossi, perché confrontano il messaggio
  `User instance must implement Authenticatable.` mentre il codice lancia `User instance must implement Authenticatable and UserContract.`
  (`LoginUserAction.php:44`). Va allineato il test, poi si può annotare.
- `set-default-roles-by-socialite-user-action` (INV-3): il test «assigns default roles for first party domain» chiude con `assertGreaterThanOrEqual(0, ...)`, sempre vero.
- `record-authentication-log-action` (INV-1, INV-3): i due group sono su test source-level che leggono il sorgente, non eseguono l'Action.
- `process-callback-action` (INV-1, INV-3): il test prova lettura/consumo della lingua e il redirect 302 senza `code`, non il ripiego su `$lang` né la chiave del messaggio.

Per le bozze ereditate, gli ID senza group sono elencati nella tabella `Invarianti` di ciascun file.

## Difetti di codice emersi (non corretti: solo documentazione)

- `UpsertUserFromDigitalIdentityAction.php:77`: un utente trovato per email verificata con un `fiscal_code` diverso viene sovrascritto col nuovo codice fiscale.
- `ProcessCallbackAction.php:54-57` con `canAccessSocialite()` sempre vero (`app/Models/User.php:169-173`): un provider che accetta email non verificate può agganciarsi a un account locale con la stessa email.
- `SetDefaultRolesBySocialiteUserAction.php:57-64`: con `role_names_search` vuoto su un dominio riconosciuto si assegnano tutti i ruoli della guard.
- `config/socialite.php:11,14`: allowlist vuota e registrazione abilitata di serie.
- `DeleteUserAction.php:43`: cancellazione fisica senza revoca dei token; `DeleteAccountWidget.php:52` scarta il risultato.

## Altri file della cartella

- INDEX: inventario machine-readable di tutti i contratti. index: registro operativo di tutti i contratti con invarianti e comandi per i group. L'elenco storico `archive/docs-legacy/contracts/INDEX.md` non è più nel repository (verificato il 2026-12-08).
- [HasTeamsAndUserContract](hasteamsandusercontract.md) e [TeamContract](teamcontract.md): appunti sulle due interfacce, `type: concept` e senza invarianti: non sono contratti di Action e l'audit li segnala. Proposta: spostarli in `docs/models/` (non spostati).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/User** (repository Git `module_user_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](../adr/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.
