---
title: "Contratti: socialite — modulo User"
type: contract-group
module: User
owner: User
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "User Contratti: socialite contratto invarianti"
---

# Contratti: socialite

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [AnalyzeSocialiteEmailDomainAction](#analyze-socialite-email-domain-action-0a04c33373) · `contracts/analyze-socialite-email-domain-action.md` · stato accepted
- [CreateSocialiteUserAction](#create-socialite-user-action-f857c606ea) · `contracts/create-socialite-user-action.md` · stato accepted
- [GetDomainAllowListAction](#get-domain-allow-list-action-a8c8ce2c58) · `contracts/get-domain-allow-list-action.md` · stato accepted
- [GetGuardAction](#get-guard-action-b1fccc12a8) · `contracts/get-guard-action.md` · stato accepted
- [GetLoginRedirectRouteAction](#get-login-redirect-route-action-ddea27bc96) · `contracts/get-login-redirect-route-action.md` · stato accepted
- [IsRegistrationEnabledAction](#is-registration-enabled-action-b5da1aaf18) · `contracts/is-registration-enabled-action.md` · stato accepted
- [IsUserAllowedAction](#is-user-allowed-action-60c6a610c4) · `contracts/is-user-allowed-action.md` · stato accepted
- [LoginUserAction](#login-user-action-24f0546781) · `contracts/login-user-action.md` · stato accepted
- [LogoutUserAction](#logout-user-action-2a9d575884) · `contracts/logout-user-action.md` · stato accepted
- [ProcessCallbackAction](#process-callback-action-81aabd65af) · `contracts/process-callback-action.md` · stato accepted
- [RedirectToLoginAction](#redirect-to-login-action-dfe11b4757) · `contracts/redirect-to-login-action.md` · stato accepted
- [RegisterOauthUserAction](#register-oauth-user-action-48d7926240) · `contracts/register-oauth-user-action.md` · stato accepted
- [RegisterSocialiteUserAction](#register-socialite-user-action-e23824f3dc) · `contracts/register-socialite-user-action.md` · stato accepted
- [RetrieveOauthUserAction](#retrieve-oauth-user-action-58d3c18b4b) · `contracts/retrieve-oauth-user-action.md` · stato accepted
- [RetrieveSocialiteUserAction](#retrieve-socialite-user-action-fc32c33b19) · `contracts/retrieve-socialite-user-action.md` · stato accepted
- [SetDefaultRolesBySocialiteUserAction](#set-default-roles-by-socialite-user-action-c6b5420e48) · `contracts/set-default-roles-by-socialite-user-action.md` · stato accepted
- [CreateUserAction (Socialite)](#socialite-create-user-action-d045b51a38) · `contracts/socialite-create-user-action.md` · stato accepted
- [ValidateProviderAction](#validate-provider-action-1814114c8b) · `contracts/validate-provider-action.md` · stato accepted

<a id="analyze-socialite-email-domain-action-0a04c33373"></a>

## AnalyzeSocialiteEmailDomainAction

Fonte `contracts/analyze-socialite-email-domain-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "AnalyzeSocialiteEmailDomainAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\AnalyzeSocialiteEmailDomainAction"
qmd: "AnalyzeSocialiteEmailDomainAction analisi dominio email SSO first_party client services tld"
~~~

</details>

Dice se la email di un utente SSO appartiene al dominio di primo livello (`first_party`) o a quello cliente (`client`) configurati per il provider. Codice: `app/Actions/Socialite/AnalyzeSocialiteEmailDomainAction.php`.

### Input

- `SocialiteUserContract $oauthUser`: utente restituito dal provider.
- `string $provider`: chiave in `config/services.php`; non può essere vuota.

### Output

- `SocialiteEmailDomainAnalysisData`: `hasFirstPartyDomain` e `hasClientDomain`, entrambi `bool`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-DOMAIN-INV-1 | Provider vuoto: `InvalidArgumentException`. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/AnalyzeSocialiteEmailDomainActionTest.php:30`. | — (non dimostrato) |
| SOCIALITE-DOMAIN-INV-2 | Il confronto è sulla parte dopo `@` di email e di `services.<provider>.email_domains.<kind>.tld`, con `===` (sensibile alle maiuscole). Prova nel codice: `matchesConfiguredDomain()`. Test esistente senza group: `AnalyzeSocialiteEmailDomainActionTest.php:39`. | — (non dimostrato) |
| SOCIALITE-DOMAIN-INV-3 | Email o configurazione mancanti/vuote: `false`, senza eccezione. Prova nel codice: `matchesConfiguredDomain()`. | — (non dimostrato) |

### Effetti collaterali

Nessuno: sola lettura di config e dell'utente SSO.

### Errori

- `InvalidArgumentException` se `$provider` è vuoto.

### Non fa

- Non assegna ruoli (lo fa `SetDefaultRolesBySocialiteUserAction`).
- Duplica la logica di confronto di `Utils/EmailDomainAnalyzer`.
- Nessun chiamante in produzione nel perimetro cercato (solo test).

<a id="create-socialite-user-action-f857c606ea"></a>

## CreateSocialiteUserAction

Fonte `contracts/create-socialite-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "CreateSocialiteUserAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\CreateSocialiteUserAction"
qmd: "CreateSocialiteUserAction crea record socialite_users provider provider_id user_id avatar email"
~~~

</details>

Crea il record `SocialiteUser` che collega un utente locale a un'identità del provider OAuth. Codice: `app/Actions/Socialite/CreateSocialiteUserAction.php`.

### Input

- `string $provider`, `SocialiteUserContract $oauthUser`, `UserContract $user`.

### Output

- `SocialiteUser`: il record creato da `create()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-CREATE-SU-INV-1 | Il record ha `user_id`, `provider`, `provider_id`, `name`, `email`, `avatar` presi da input e provider. Prova nel codice: `execute()`, array attributi. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteCoreActionsCoverageTest.php:133`. | — (non dimostrato) |
| SOCIALITE-CREATE-SU-INV-2 | Il nickname non è salvato (riga commentata). Prova nel codice: `execute()`. | — (non dimostrato) |

### Effetti collaterali

Un INSERT su `socialite_users` via `create()` (eventi Eloquent del modello). Nessuna transazione propria: quando è chiamata da `RegisterOauthUserAction` è dentro la sua transazione. Nessun evento dell'Action.

### Errori

- Nessuna eccezione propria. Una violazione di vincolo di unicità (stesso provider e stesso id) si propagherebbe dal database: non verificato se esiste un indice unico.

### Non fa

- Non controlla se il collegamento esiste già.
- Non salva il token (lo fa `RetrieveSocialiteUserAction`).

<a id="get-domain-allow-list-action-a8c8ce2c58"></a>

## GetDomainAllowListAction

Fonte `contracts/get-domain-allow-list-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "GetDomainAllowListAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-12-16
action: "Modules\\User\\Actions\\Socialite\\GetDomainAllowListAction"
qmd: "GetDomainAllowListAction allowlist domini socialite config domain_allowlist login SSO"
~~~

</details>

Restituisce la lista dei domini ammessi al login SSO: `config('socialite.domain_allowlist')` **piu'** la `domain_whitelist` del provider attivo in `sso_providers` agganciato per solo `name` normalizzato (trim/minuscolo, anche su righe gia' salvate) quando il provider e' noto (#121; `type` e' la categoria e unirebbe le whitelist di gestori diversi). Senza provider noto, unione di tutti i provider attivi (compatibilita' legacy). Codice: `app/Actions/Socialite/GetDomainAllowListAction.php`.

### Input

- Nessuno. Riceve per iniezione `Illuminate\Support\Arr`, usato per `wrap()`.

### Output

- `array<int, string>`: lista indicizzata. Vuota se la config è assente o di tipo non gestito.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-ALLOW-INV-1 | Una stringa diventa lista di un elemento. Prova nel codice: `execute()`, ramo `is_string`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:31`. | — (non dimostrato) |
| SOCIALITE-ALLOW-INV-3 | `hasConfiguredAllowList()` distingue filtro mai scritto da filtro scritto ma effettivamente vuoto (voci invalide/disattivate): il secondo chiude cancello e ruoli, non riapre a ogni dominio (#121, quarto giro). | — (non dimostrato) |
| SOCIALITE-ALLOW-INV-2 | Elementi non scalari né `Stringable` sono scartati; resta una lista indicizzata. Prova nel codice: `execute()`, `array_filter`. Test esistente senza group: `SocialiteUtilityActionsTest.php:39,47`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione propria.

### Non fa

- Normalizza ogni voce (config stringa/lista e tabella) con `SsoProvider::normalizeDomain()`: trim, minuscolo, `@` iniziale e punto finale tolti, voci non-dominio scartate, `*` conservata come «tutti i domini».
- Chiamante in produzione: `IsUserAllowedAction`.

<a id="get-guard-action-b1fccc12a8"></a>

## GetGuardAction

Fonte `contracts/get-guard-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "GetGuardAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetGuardAction"
qmd: "GetGuardAction guard autenticazione filament auth guard config StatefulGuard"
~~~

</details>

Restituisce il guard di autenticazione indicato da `config('filament.auth.guard')`. Codice: `app/Actions/Socialite/GetGuardAction.php`.

### Input

- Nessuno.

### Output

- `StatefulGuard|Guard`: il guard risolto con `auth()->guard()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-GUARD-INV-1 | Il nome del guard deve essere una stringa. Prova nel codice: `Assert::string()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:102`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- `AssertionFailedException` se la configurazione non è stringa.
- Un nome di guard sconosciuto: comportamento di Laravel, non verificato qui.

### Non fa

- Non è usato in produzione nel perimetro cercato. Il guard di `GetShieldAuthenticationConfigurationAction` è invece hardcoded a `'web'`.

<a id="get-login-redirect-route-action-ddea27bc96"></a>

## GetLoginRedirectRouteAction

Fonte `contracts/get-login-redirect-route-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "GetLoginRedirectRouteAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetLoginRedirectRouteAction"
qmd: "GetLoginRedirectRouteAction rotta redirect dopo login socialite dashboard filament admin"
~~~

</details>

Restituisce il nome di rotta verso cui reindirizzare dopo il login SSO. Codice: `app/Actions/Socialite/GetLoginRedirectRouteAction.php`.

### Input

- Nessuno.

### Output

- `string`: sempre `'filament.admin.pages.dashboard'`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-LOGIN-ROUTE-INV-1 | Il valore è costante. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:108`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione.

### Non fa

- Ignora la configurazione `filament-socialite.login_redirect_route` (riga commentata).
- Nessun chiamante in produzione nel perimetro cercato. Il redirect effettivo del login è in `LoginUserAction` (`redirect()->intended('/')`).

<a id="is-registration-enabled-action-b5da1aaf18"></a>

## IsRegistrationEnabledAction

Fonte `contracts/is-registration-enabled-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "IsRegistrationEnabledAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\IsRegistrationEnabledAction"
qmd: "IsRegistrationEnabledAction registrazione abilitata socialite config registration default attiva"
~~~

</details>

Dice se la registrazione di nuovi utenti via SSO è abilitata. Codice: `app/Actions/Socialite/IsRegistrationEnabledAction.php`.

### Input

- Nessuno.

### Output

- `bool`: `true` se `config('socialite.registration')` è null o assente; altrimenti `(bool)` del valore.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REG-ENABLED-INV-1 | Config assente o null: registrazione attiva. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:55,63`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione.

### Non fa

- Il cast `(bool)` di una stringa è `true` anche per `'false'`: se la config arriva da una variabile d'ambiente come stringa, un valore `false` testuale abilita comunque la registrazione. Da verificare in `config/socialite.php`.
- Chiamante in produzione: `ProcessCallbackAction`.

<a id="is-user-allowed-action-60c6a610c4"></a>

## IsUserAllowedAction

Fonte `contracts/is-user-allowed-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — IsUserAllowedAction"
action: "Modules\\User\\Actions\\Socialite\\IsUserAllowedAction"
module: User
status: accepted
updated: 2026-12-16
qmd: "IsUserAllowedAction allowlist domini login socialite email dominio ammesso"
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/IsUserAllowedAction.php`.
Primo cancello del ritorno OAuth: chiamata da `ProcessCallbackAction.php:36` (e dal controller `Http/Controllers/Socialite/ProcessCallbackController.php:50`)
prima di cercare o creare qualunque utente. Legge la lista da [GetDomainAllowListAction](#get-domain-allow-list-action-a8c8ce2c58) (`config('socialite.domain_allowlist')`).
Punto di autorizzazione: decide quali account del provider possono entrare.

### Input

- `Laravel\Socialite\Contracts\User $user`: l'utente restituito dal provider; serve solo `getEmail()`.

### Output

- `bool`: `true` se l'accesso è consentito, `false` se il dominio dell'email non è in lista.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-ALLOWED-INV-1 | Con allowlist mai configurata ritorna `true` (filtro spento, contratto modulo condiviso), salvo `socialite.require_domain_allowlist=true` che la rende fail-closed; allowlist scritta ma senza domini validi/attivi (whitelist tutta disattivata o voci illeggibili) ritorna `false` sempre; email nulla/malformata ritorna sempre `false` (#121, quarto giro). | `SOCIALITE-ALLOWED-INV-1` |
| SOCIALITE-ALLOWED-INV-2 | Con allowlist non vuota vale solo il dominio dopo l'ultima `@`, in minuscolo, uguale a una voce della lista; nessun altro valore dell'email conta (righe 38-44). | — (non dimostrato) |
| SOCIALITE-ALLOWED-INV-3 | Email nulla/malformata (niente `@`, parte locale/dominio vuoti, spazi) ritorna `false`, mai eccezione e mai match con una voce di allowlist uguale all'intera stringa. | `ISSUE-121-SSO-TABLE-9` |

Il test esistente (`tests/Unit/Actions/IsUserAllowedActionTest.php`, «returns true for allowed email domain») imposta `socialite.domain_allowlist = []`:
dimostra INV-1, non il ramo con una lista.

### Effetti collaterali

- Nessuno: sola lettura della configurazione (`GetDomainAllowListAction`). Non scrive, non emette eventi, non usa cache.
  L'evento `UserNotAllowed` lo emette il chiamante quando riceve `false`.

### Errori

- `Webmozart\Assert\InvalidArgumentException` con email nulla e allowlist non vuota (INV-3).

### Non fa

- Non verifica che il provider abbia dichiarato l'email verificata.
- Non controlla `socialite.registration`, ruoli o `deleted_at`: sono passi successivi di [ProcessCallbackAction](#process-callback-action-81aabd65af) e [LoginUserAction](#login-user-action-24f0546781).
- Normalizza voci ed email con `SsoProvider::normalizeDomain()`/`emailDomain()` (trim, minuscolo, `@` iniziale, punto finale); voce `*` esplicita ammette ogni dominio, nessun wildcard di sottodominio.

### Limiti noti

- Limite noto: `config/socialite.php:11` ha `'domain_allowlist' => []` e `:14` ha `'registration' => true`. Con questi valori di serie **qualunque account** del provider
  configurato può accedere e, se nuovo, registrarsi. Eventuali override locali
  appartengono all'applicazione host e devono essere dichiarati nella sua
  configurazione; il modulo non assume un path o un prodotto specifico.
- Il confronto è esatto: `comune.example.it` non ammette `mail.comune.example.it`.

<a id="login-user-action-24f0546781"></a>

## LoginUserAction

Fonte `contracts/login-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — LoginUserAction"
action: "Modules\\User\\Actions\\Socialite\\LoginUserAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "LoginUserAction login SSO Filament auth utente collegato evento SocialiteUserConnected deleted_at redirect"
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Perché l'account cancellato resta chiuso: [ADR 0004](../adr/0004-deleted-accounts-are-filtered-by-auth-provider.md).
Sorgente: `app/Actions/Socialite/LoginUserAction.php`. Chiamanti: `ProcessCallbackAction.php:44` (collegamento già esistente) e `:68` (dopo una registrazione),
più il controller `Http/Controllers/Socialite/ProcessCallbackController.php:66,103`. Apre la sessione autenticata: è il punto di ingresso del login con provider.

### Input

- `Modules\User\Models\SocialiteUser $socialiteUser`: usa la relazione `user` se già caricata (anche `null`), altrimenti la legge dal database (righe 35-37).

### Output

- `Illuminate\Http\RedirectResponse`: `redirect()->intended('/')` se l'utente è autenticato (riga 60); redirect al login con `auth.user-not-allowed` se l'account ha `deleted_at` (riga 53).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-LOGIN-INV-1 | Senza utente collegato lancia `InvalidArgumentException` e non autentica nessuno (righe 39-41). | `SOCIALITE-LOGIN-INV-1` |
| SOCIALITE-LOGIN-INV-2 | Un utente collegato che non è `Authenticatable` **e** `UserContract` lancia `LogicException` (righe 43-45). | — (non dimostrato: il test esistente è rosso, vedi sotto) |
| SOCIALITE-LOGIN-INV-3 | Un account con `deleted_at` valorizzato non viene autenticato: redirect al login, nessun evento `SocialiteUserConnected`, nessun `login()`. Il valore si legge dagli attributi grezzi (righe 51-54). | `SOCIALITE-LOGIN-INV-3` |
| SOCIALITE-LOGIN-INV-4 | Un account attivo viene autenticato sulla guard Filament e l'evento `SocialiteUserConnected` parte **prima** del `login()` (righe 56-58). | `SOCIALITE-LOGIN-INV-4` |

Test: INV-3 e INV-4 in `tests/Feature/Actions/LoginUserActionTest.php` («refuses a Google login for an account its owner deleted»; «authenticates connected socialite user and dispatches event»);
INV-1 in `tests/Feature/Actions/Socialite/LoginUserActionTest.php` («handles null user assertion gracefully»). Tutti richiedono un database di test migrato.
Il test INV-3 verifica ospite + nessun evento, non la chiave del messaggio di errore.

Test rosso: «throws when related user is not authenticatable» (in entrambi i file) confronta il messaggio con `User instance must implement Authenticatable.` mentre il codice (riga 44) dice
`User instance must implement Authenticatable and UserContract.`: il confronto `assertSame` fallisce. Non porta il group finché non è allineato (backlog test).

### Effetti collaterali

In quest'ordine, nel percorso di successo:

1. Lettura della relazione `user` (una query se non caricata).
2. Evento `SocialiteUserConnected` (dispatch sincrono, riga 56).
3. `Filament::auth()->login($related)`: la sessione viene aperta; nessun `remember` (nessun secondo argomento).
4. Redirect `intended('/')`.

Nel percorso «account cancellato»: solo [RedirectToLoginAction](#process-callback-action-81aabd65af) con la chiave `auth.user-not-allowed` (notifica Filament persistente), nessun evento, nessun login.

### Errori

- `InvalidArgumentException` (INV-1), `LogicException` (INV-2): risalgono al chiamante; nessuna eccezione per account cancellato (è un redirect).

### Non fa

- Non verifica l'allowlist né la registrazione: sono passi precedenti di `ProcessCallbackAction`.
- Non controlla `is_active`, ruoli o email verificata.
- Non applica il freno del login: lo ha solo `LoginWidget` (password).
- Non usa `hasVerifiedEmail()`; un utente creato da OAuth entra con `email_verified_at` null.

### Limiti noti

- Limite noto: il fallback `redirect()->intended('/')` è fisso, senza prefisso lingua.
- Nel flusso di registrazione via [RegisterSocialiteUserAction](#register-socialite-user-action-e23824f3dc) `SocialiteUserConnected` parte due volte (nella registrazione e qui): `ProcessCallbackAction.php:56` poi `:68`.

<a id="logout-user-action-2a9d575884"></a>

## LogoutUserAction

Fonte `contracts/logout-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "LogoutUserAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\LogoutUserAction"
qmd: "LogoutUserAction logout revoca access token refresh token Passport device logout_at"
~~~

</details>

Chiude l'accesso di un utente: revoca il suo access token Passport e i refresh token collegati, e marca il logout sui dispositivi. Codice: `app/Actions/Socialite/LogoutUserAction.php`.

### Input

- `UserContract $user`: deve avere un token attivo (`$user->token()`).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-LOGOUT-INV-1 | Senza token: `AssertionFailedException`. Prova nel codice: `Assert::notNull`. | — (non dimostrato) |
| SOCIALITE-LOGOUT-INV-2 | I refresh token con `access_token_id` del token sono revocati (non cancellati). Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:152` (chiamata). | — (non dimostrato) |
| SOCIALITE-LOGOUT-INV-3 | I `DeviceUser` dell'utente hanno `logout_at` = ora. Prova nel codice: `execute()`. Test esistente senza group: stesso riferimento. | — (non dimostrato) |

### Effetti collaterali

Ordine: UPDATE su `oauth_refresh_tokens`, `revoke()` sull'access token, UPDATE su `device_users`. Nessuna transazione: un errore dopo la prima scrittura lascia le modifiche parziali. Nessun evento.

### Errori

- `AssertionFailedException` se il token manca.

### Non fa

- Non cancella nulla: la revoca lascia il token per audit.
- Il logout dei dispositivi mobile (`MobileDeviceUser`) è commentato nel codice.
- Non invalida la sessione web.

<a id="process-callback-action-81aabd65af"></a>

## ProcessCallbackAction

Fonte `contracts/process-callback-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ProcessCallbackAction (callback OAuth)"
action: "Modules\\User\\Actions\\Socialite\\ProcessCallbackAction"
module: User
status: accepted
created: 2026-11-26
updated: 2026-12-16
tags: [contract, action, oauth, socialite, login, registrazione, autorizzazione]
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/ProcessCallbackAction.php`.
È la pagina Folio di ritorno da Google/Microsoft/Auth0 (`/{lang}/auth/login/{provider}/callback`, test `tests/Feature/Socialite/OauthCallbackFolioPageTest.php`):
decide **chi entra e chi viene registrato** dopo il consenso OAuth. Orchestra altre Action (`ValidateProviderAction`, `RetrieveOauthUserAction`,
[IsUserAllowedAction](#is-user-allowed-action-60c6a610c4), `RetrieveSocialiteUserAction`, [LoginUserAction](#login-user-action-24f0546781),
`IsRegistrationEnabledAction`, [RegisterSocialiteUserAction](#register-socialite-user-action-e23824f3dc), [RegisterOauthUserAction](#register-oauth-user-action-48d7926240)).

### Input

- `string $lang`: lingua dell'URL di ritorno.
- `string $provider`: nome del provider (`google`, `auth0`, …).
- Dalla sessione: `ProcessCallbackSession::KEY`, la lingua d'ingresso salvata alla partenza (letta e consumata con `session()->pull`).

### Output

- Sempre un `Illuminate\Http\RedirectResponse`: verso il login localizzato con un errore, oppure (da `LoginUserAction`) verso `intended('/')` con l'utente autenticato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-SOCIAL-CALLBACK-INV-1 | La lingua d'ingresso è letta e **consumata** dalla sessione e usata solo se è tra le lingue supportate; altrimenti vale `$lang` (righe 27-29). | `USER-SOCIAL-CALLBACK-INV-1` (il test prova lettura, consumo e uso di `en`; non il ripiego su `$lang`) |
| USER-SOCIAL-CALLBACK-INV-2 | Un provider senza `client_id`, `client_secret` o `redirect` validi lancia `ProviderNotConfigured` prima di leggere l'utente OAuth (riga 31). | — (non dimostrato) |
| USER-SOCIAL-CALLBACK-INV-3 | Se il provider non restituisce un utente (stato non valido, consenso negato, `code` assente, scambio fallito), o il `provider_id` e' vuoto/soli spazi, o l'email e' assente o dichiarata non verificata (`email_verified`/`verified_email`/`xms_edov` falsi in ogni serializzazione, anche `no`/`off`), il cittadino torna al login localizzato con `auth.login-failed` generico: nessun utente letto o creato, nessun dettaglio IdP riflesso (#122, `OauthCallbackFailSafeTest`). | `USER-SOCIAL-CALLBACK-INV-3` (il test prova il redirect 302 a `/it/auth/login` senza `code`; non la chiave del messaggio) |
| USER-SOCIAL-CALLBACK-INV-4 | Se `IsUserAllowedAction` rifiuta (dominio fuori allowlist), parte l'evento `UserNotAllowed` e si torna al login con `auth.user-not-allowed`: nessun login, nessuna creazione (righe 36-40). | — (non dimostrato) |
| USER-SOCIAL-CALLBACK-INV-5 | Un collegamento già esistente (`provider` + `provider_id`) porta direttamente al login, senza creare né cercare utenti per email (righe 42-45). | — (non dimostrato) |
| USER-SOCIAL-CALLBACK-INV-6 | Con `socialite.registration` falso e nessun collegamento, parte `RegistrationNotEnabled` e si torna al login con `auth.registration-not-enabled`: nessuna creazione (righe 46-50). | — (non dimostrato) |
| USER-SOCIAL-CALLBACK-INV-7 | Se esiste già un utente con la stessa email (`firstWhere(['email' => ...])`) il nuovo collegamento si aggancia a quell'utente; altrimenti si crea un utente nuovo (righe 52-57). | — (non dimostrato) |

### Effetti collaterali

In quest'ordine (ogni passo può terminare il flusso con un redirect):

1. Sessione: `pull(ProcessCallbackSession::KEY)` e `app()->setLocale()`.
2. Chiamata esterna al provider OAuth: `Socialite::driver($provider)->user()` (scambio del `code`), dentro `RetrieveOauthUserAction`.
3. Eventi `UserNotAllowed`, `RegistrationNotEnabled`, `InvalidState` (dispatch, non in coda per definizione di questa Action).
4. `RetrieveSocialiteUserAction`: `UPDATE socialite_users SET token` sul collegamento esistente.
5. Creazione: `INSERT users` + `INSERT socialite_users` in transazione ([RegisterOauthUserAction](#register-oauth-user-action-48d7926240)) oppure solo `INSERT socialite_users` ([RegisterSocialiteUserAction](#register-socialite-user-action-e23824f3dc)), con ruoli di default ([SetDefaultRolesBySocialiteUserAction](#set-default-roles-by-socialite-user-action-c6b5420e48)).
6. Login: guard Filament `login($user)` ed evento `SocialiteUserConnected` ([LoginUserAction](#login-user-action-24f0546781)); notifica Filament persistente per gli errori (`RedirectToLoginAction`).

### Errori

- `Modules\User\Exceptions\ProviderNotConfigured` (INV-2): non è catturata qui, risale alla pagina (la cattura il gestore eccezioni).
- `UnexpectedValueException`/`RuntimeException` di Action interne (email vuota nei dati OAuth in `GetUserModelAttributesFromSocialiteAction`) risalgono; durante la registrazione nuova annullano la transazione.
- Gli esiti «attesi» (INV-3, INV-4, INV-6) sono redirect, non eccezioni.

### Non fa

- Rifiuta un `email_verified: false` esplicito, ma se il claim e' assente si fida di `getEmail()` (tenant concordato, #84): la prova su IdP reale deve confermare quali claim emette il gestore.
- Non assegna `email_verified_at` e non invia mail di verifica.
- Non sostituisce il login con password né applica il freno del login (`LoginWidget`).
- Non gestisce SPID/CIE: hanno controller propri nel tema ([UpsertUserFromDigitalIdentityAction](auth.md#upsert-user-from-digital-identity-action-05057fb608)).

### Limiti noti

- Limite noto residuo (rischio di presa di un account): INV-7 collega il provider a un utente locale con la stessa email senza chiedere la password locale. Dal 2026-12-16 un
  `email_verified: false` esplicito blocca il giro (#122); resta il caso claim **assente** da un provider che accetta email non verificate: li' la protezione e' la scelta del
  provider/tenant concordato col gestore (#84) e la whitelist per provider (#121), non questo codice. Il controllo `canAccessSocialite()` non protegge: i modelli di progetto
  lo implementano come `return true`.
- La stessa email in maiuscolo/minuscolo diversa dal record locale dipende dalla collation di `users.email`: nessuna normalizzazione qui.
- Le righe 58-66 (`canAccessSocialite`) sono oggi codice che non respinge mai nessuno con i modelli di progetto.

<a id="redirect-to-login-action-dfe11b4757"></a>

## RedirectToLoginAction

Fonte `contracts/redirect-to-login-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "RedirectToLoginAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\RedirectToLoginAction"
qmd: "RedirectToLoginAction redirect login messaggio errore notifica Filament traduzione lingua corrente"
~~~

</details>

Riporta l'utente alla pagina di login FO con un messaggio di errore, mostrato sia come notifica Filament sia come errore sul campo `email`. Codice: `app/Actions/Socialite/RedirectToLoginAction.php`.

### Input

- `string $message`: chiave di traduzione relativa a `user::`.
- `array<string, string> $replace = []`: segnaposto `:chiave`.

### Output

- `RedirectResponse` verso l'URL di `GetLoginUrlAction` (Folio `/{lang}/auth/login` se la rotta `login` esiste, altrimenti il login del pannello) con `withErrors(['email' => [testo]])`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REDIRECT-LOGIN-INV-1 | L'URL di login è quello servito: Folio localizzato se `Route::has('login')`, altrimenti `filament.admin.auth.login`. Prova nel codice: `GetLoginUrlAction::execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:166` (chiamata). | — (non dimostrato) |
| SOCIALITE-REDIRECT-LOGIN-INV-2 | Il testo ha i segnaposti sostituiti e i bordi tagliati. Prova nel codice: `execute()`, `strtr`. | — (non dimostrato) |
| SOCIALITE-REDIRECT-LOGIN-INV-3 | Ogni chiamata invia una notifica persistente di tipo danger. Prova nel codice: `Notification::make()`. | — (non dimostrato) |

### Effetti collaterali

Notifica Filament inviata (persistente, in sessione) e redirect con error bag. Nessun evento, nessuna scrittura su database.

### Errori

- `Assert` se l'URL o la traduzione non sono stringhe.
- Una chiave mancante non lancia eccezione: `__()` restituisce la chiave stessa, che finisce nell'interfaccia.

### Non fa

- Non registra log del motivo del rifiuto.
- Chiamanti in produzione: 4 riferimenti nel perimetro cercato (`ProcessCallbackAction`, `LoginUserAction` e altri).

<a id="register-oauth-user-action-48d7926240"></a>

## RegisterOauthUserAction

Fonte `contracts/register-oauth-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RegisterOauthUserAction"
action: "Modules\\User\\Actions\\Socialite\\RegisterOauthUserAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "RegisterOauthUserAction registrazione nuovo utente OAuth transazione CreateUserAction CreateSocialiteUserAction evento Registered"
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/RegisterOauthUserAction.php`.
Registra un cittadino sconosciuto che arriva da un provider OAuth: **crea un nuovo account**. Chiamanti: `ProcessCallbackAction.php:57` (solo se `socialite.registration` è vero e non esiste un utente con quell'email)
e il controller `Http/Controllers/Socialite/ProcessCallbackController.php:86`. Scrive dati personali (nome, email, avatar dal provider).

### Input

- `string $provider`: nome del provider.
- `Laravel\Socialite\Contracts\User $oauthUser`: id, nome, email, avatar dal provider (l'email è obbligatoria per `GetUserModelAttributesFromSocialiteAction`).

### Output

- `Modules\User\Models\SocialiteUser`: il collegamento creato (con la relazione `user`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REGISTER-OAUTH-INV-1 | Crea un utente locale (`name`, `first_name`, `last_name`, `email`, senza password né `email_verified_at`) e un collegamento `socialite_users` con `provider`, `provider_id` e avatar del provider; ritorna il collegamento (righe 31-41; `CreateUserAction.php:44-49`). | `SOCIALITE-REGISTER-OAUTH-INV-1` |
| SOCIALITE-REGISTER-OAUTH-INV-2 | `Modules\User\Events\Registered` parte **dopo** la transazione, con il `SocialiteUser` creato: una registrazione annullata non lo emette (righe 29-44). | `SOCIALITE-REGISTER-OAUTH-INV-2` (parte «dopo la transazione» non dimostrata) |
| SOCIALITE-REGISTER-OAUTH-INV-3 | Utente e collegamento sono atomici: se uno dei due inserimenti fallisce, nessuno dei due resta (`DatabaseManager::transaction`, riga 29). | — (non dimostrato: nessun test fa fallire il secondo inserimento) |

Test: `tests/Feature/Actions/Socialite/RegisterOauthUserActionTest.php` («registers oauth user successfully»; «dispatches registered event»), con database di test. Esiste una copia
parziale in `tests/Unit/Actions/RegisterOauthUserActionTest.php` (stessi nomi, nessun group).
Il vecchio ID INV-1 prometteva l'atomicità: qui è INV-3, perché i test provano la creazione e non il rollback.

### Effetti collaterali

In quest'ordine:

1. Transazione sulla connessione di default (`DatabaseManager::transaction`): `INSERT users` (`CreateUserAction` di Socialite, `app/Actions/Socialite/CreateUserAction.php:44`),
   assegnazione dei ruoli di default (`CreateUserAction.php:56`, [SetDefaultRolesBySocialiteUserAction](#set-default-roles-by-socialite-user-action-c6b5420e48)), `refresh()` dell'utente, poi `INSERT socialite_users`.
2. Fuori dalla transazione: dispatch sincrono di `Registered` (riga 44).

Nessuna email, nessuna coda dall'Action; i listener di `Registered` possono farne.

### Errori

- Errori del database o eccezioni di `CreateUserAction` (email vuota nei dati OAuth): la transazione è annullata e l'eccezione risale al chiamante.

### Non fa

- Non apre la sessione: il login nell'Action è commentato (righe 46-47); lo fa [LoginUserAction](#login-user-action-24f0546781) dal chiamante.
- Non controlla che l'email esista già, né l'allowlist, né `socialite.registration`: sono passi precedenti di [ProcessCallbackAction](#process-callback-action-81aabd65af).
- Non imposta una password né `email_verified_at`: l'utente creato entra solo con il provider finché non imposta una password.
- Non verifica che l'email sia verificata dal provider.

### Limiti noti

- Limite noto: se `Registered` ha listener che falliscono, l'account è già stato creato (l'evento è fuori dalla transazione).
- La transazione usa la connessione di default, mentre `users` e `socialite_users` stanno sulla connessione `user` (`BaseModel::$connection = 'user'`): se le due connessioni sono diverse,
  `DatabaseManager::transaction` copre solo la prima. Non verificato in questo passo (richiede la configurazione del database).

<a id="register-socialite-user-action-e23824f3dc"></a>

## RegisterSocialiteUserAction

Fonte `contracts/register-socialite-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RegisterSocialiteUserAction"
action: "Modules\\User\\Actions\\Socialite\\RegisterSocialiteUserAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "RegisterSocialiteUserAction collega utente esistente SSO socialite_users ruoli default evento SocialiteUserConnected"
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/RegisterSocialiteUserAction.php`.
Collega un provider OAuth a un utente locale **già esistente** (stessa email). Chiamanti: `ProcessCallbackAction.php:56` (quando trova l'utente per email) e il controller
`Http/Controllers/Socialite/ProcessCallbackController.php:84`. È il passo che trasforma «ha la stessa email» in «può entrare con quel provider»: punto di autorizzazione.

### Input

- `string $provider`: nome del provider.
- `Laravel\Socialite\Contracts\User $oauthUser`: id, nome, email, avatar dal provider.
- `Modules\Xot\Contracts\UserContract $user`: l'utente locale già salvato a cui collegare.

### Output

- `Modules\User\Models\SocialiteUser`: il collegamento appena creato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REGISTER-SU-INV-1 | Crea sempre una nuova riga `socialite_users` per l'utente fornito, con `provider`, `provider_id`, nome, email, avatar del provider (`CreateSocialiteUserAction.php:34-44`, `create`, non `updateOrCreate`; riga 36 di questa Action). | — (non dimostrato) |
| SOCIALITE-REGISTER-SU-INV-2 | I ruoli di default si assegnano **dopo** il collegamento, delegati a [SetDefaultRolesBySocialiteUserAction](#set-default-roles-by-socialite-user-action-c6b5420e48), che non fa nulla se l'utente ha già ruoli (righe 42-46). | — (non dimostrato) |
| SOCIALITE-REGISTER-SU-INV-3 | L'evento `SocialiteUserConnected` parte per ultimo, con il collegamento creato (riga 48). | — (non dimostrato: `tests/Unit/Actions/AdditionalActionsTest.php:17-20` istanzia soltanto la classe) |

### Effetti collaterali

In quest'ordine, senza transazione:

1. `INSERT INTO socialite_users` (connessione `user`).
2. Eventuale `assignRole()` sulla tabella pivot dei ruoli.
3. Dispatch sincrono di `Modules\User\Events\SocialiteUserConnected`.

### Errori

- Errori del database o del dispatch risalgono al chiamante. Un errore al passo 2 o 3 lascia il collegamento già inserito (nessun rollback).

### Non fa

- Non apre la sessione: la apre [LoginUserAction](#login-user-action-24f0546781), che il chiamante invoca subito dopo.
- Non crea né modifica l'utente locale.
- Non controlla che l'email del provider sia verificata, né che `provider` + `provider_id` esistano già.
- Non verifica `deleted_at` dell'utente: lo fa `LoginUserAction` (INV-3 di quel contratto).

### Limiti noti

- Limite noto: nessuna transazione e nessuna unicità controllata dall'Action; un secondo collegamento per lo stesso `provider_id` dipende da un eventuale indice unico del database (non verificato qui).
- Limite noto (rischio di presa di un account): collegare un provider a un utente locale per sola uguaglianza di email è deciso da `ProcessCallbackAction.php:54-57`; vedi il limite in [ProcessCallbackAction](#process-callback-action-81aabd65af).
- `SocialiteUserConnected` parte due volte nel flusso (qui e in `LoginUserAction`).

<a id="retrieve-oauth-user-action-58d3c18b4b"></a>

## RetrieveOauthUserAction

Fonte `contracts/retrieve-oauth-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "RetrieveOauthUserAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-12-16
action: "Modules\\User\\Actions\\Socialite\\RetrieveOauthUserAction"
qmd: "RetrieveOauthUserAction scambio codice OAuth socialite driver user InvalidStateException evento InvalidState"
~~~

</details>

Completa lo scambio OAuth con il provider e restituisce l'utente. Su `InvalidStateException` dispatcha `InvalidState` e ritorna `null`; su **qualunque altro fallimento** dello scambio (consenso negato, `code` scaduto, rete, token endpoint che rifiuta) ritorna `null` registrando solo provider e classe dell'eccezione — mai messaggio, `error_description`, `code` o token (ritorno SSO fail-safe, module_quaeris_fila5#122). Codice: `app/Actions/Socialite/RetrieveOauthUserAction.php`.

### Input

- `string $provider`.

### Output

- `?SocialiteUserContract`: utente del provider, oppure `null` in caso di stato OAuth non valido o di qualunque fallimento dello scambio.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-RETRIEVE-OAUTH-INV-1 | `InvalidStateException` produce evento `InvalidState` e `null`. Prova nel codice: `execute()`, `handleInvalidStateException()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteCoreActionsCoverageTest.php:86,115`. | — (non dimostrato) |
| SOCIALITE-RETRIEVE-OAUTH-INV-2 | Ogni altra eccezione dello scambio torna `null` con log di sola classe (niente dati IdP/utente). Prova: `tests/Feature/Socialite/OauthCallbackFailSafeTest.php`. | — |

### Effetti collaterali

Chiamata di rete verso il provider (`Socialite::driver()->user()`). Evento `InvalidState` solo nel ramo di errore di stato.

### Errori

- Nessuna eccezione dello scambio si propaga: il chiamante rimanda al login generico. `ProviderNotConfigured` resta a monte (`ValidateProviderAction`), fuori da questa Action.

### Non fa

- Non decide chi entra: restituisce l'utente o `null`, la policy e' di `ProcessCallbackAction`.

<a id="retrieve-socialite-user-action-fc32c33b19"></a>

## RetrieveSocialiteUserAction

Fonte `contracts/retrieve-socialite-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "RetrieveSocialiteUserAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\RetrieveSocialiteUserAction"
qmd: "RetrieveSocialiteUserAction ricerca socialite_users provider provider_id aggiorna token reflection placeholder no_token"
~~~

</details>

Cerca il collegamento SSO per provider e id esterno e ne aggiorna il campo `token` con il token ricevuto dal provider. Codice: `app/Actions/Socialite/RetrieveSocialiteUserAction.php`.

### Input

- `string $provider` (non vuoto), `SocialiteUserContract $user`.

### Output

- `?SocialiteUser`: il collegamento con `user` caricato e `token` aggiornato, oppure `null` se non esiste.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-RETRIEVE-SU-INV-1 | Provider vuoto: `InvalidArgumentException`. Prova nel codice: `execute()`. | — (non dimostrato) |
| SOCIALITE-RETRIEVE-SU-INV-2 | ID non stringa né intero: `RuntimeException`. Prova nel codice: `execute()`. | — (non dimostrato) |
| SOCIALITE-RETRIEVE-SU-INV-3 | Senza token leggibile, il campo riceve `'no_token_'.time()`. Prova nel codice: `execute()`, fallback. Test esistente senza group: `tests/Unit/UserGapAttackCoverageTest.php:175-187` (istanza). | — (non dimostrato) |

### Effetti collaterali

Una SELECT con eager load di `user`. Se il collegamento esiste: UPDATE di `socialite_users.token`. Nessuna transazione, evento o coda.

### Errori

- `InvalidArgumentException` e `RuntimeException` come sopra.
- `ReflectionException` è catturata e ignorata in silenzio.

### Non fa

- Scrive nel database il token di accesso del provider. Se il modello non lo cifra (cast), il token è in chiaro: da verificare in `SocialiteUser`.
- Il valore placeholder `no_token_<timestamp>` finisce nel database come se fosse un token.
- Il token è letto con reflection da più fonti; l'ordine è `getToken()`, `token()`, proprietà `token`, accesso diretto.
- Chiamanti in produzione: 2 riferimenti nel perimetro cercato.

<a id="set-default-roles-by-socialite-user-action-c6b5420e48"></a>

## SetDefaultRolesBySocialiteUserAction

Fonte `contracts/set-default-roles-by-socialite-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SetDefaultRolesBySocialiteUserAction"
action: "Modules\\User\\Actions\\Socialite\\SetDefaultRolesBySocialiteUserAction"
module: User
status: accepted
updated: 2026-12-16
qmd: "SetDefaultRolesBySocialiteUserAction ruoli di default socialite dominio email role_names_search first_party client tld sso_providers roleNamesForEmail"
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/SetDefaultRolesBySocialiteUserAction.php`.
**Assegna ruoli (permessi) a un utente** in base al dominio della sua email: è un punto di autorizzazione. Chiamanti: `CreateUserAction.php:56` (nuovo utente OAuth),
`RegisterSocialiteUserAction.php:42` (collegamento di un utente esistente) e `Http/Controllers/Socialite/ProcessCallbackController.php:64`. Il riconoscimento del dominio è di `Actions/Socialite/Utils/EmailDomainAnalyzer.php`.

### Percorso tabella `sso_providers` (SSoT sul modello)

**Precedenza (#121, 2026-12-16): tabella prima, legacy dopo.** L'Action legge il provider attivo per solo `name` (`type` e' la categoria saml/oidc/oauth, non l'identita' del gestore) e delega a **`SsoProvider::roleNamesForEmail(string $email): list<string>`** (mapping case-insensitive: dominio, `*`, `default`; oppure elenco semplice; mappa per dominio non si allarga). Solo se la tabella non produce nomi si prova la config legacy `services.<provider>.email_domains.*`, poi il ripiego `socialite.default_role`. Eccezione di sicurezza: se il provider in tabella ha una whitelist esplicita che esclude il dominio, **nessun ruolo** viene assegnato, nemmeno il minimo e nemmeno dal legacy. Test: `Issue121SsoProviderTableTest` (gruppi `ISSUE-121-SSO-TABLE-6/7/8`), `SsoProviderDomainAndRolesTest`, `SsoDefaultRoleConfigTest`.

### Input

- `string $provider`: nome del provider, usato nelle chiavi di configurazione.
- `Modules\Xot\Contracts\UserContract $userModel`: l'utente a cui assegnare i ruoli.
- `Laravel\Socialite\Contracts\User $oauthUser`: fornisce l'email.

Configurazione letta: `services.<provider>.email_domains.first_party.tld` e `.client.tld` (dominio riconosciuto), `.first_party.role_names_search` e `.client.role_names_search` (nomi di ruolo).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-DEFAULT-ROLES-INV-1 | Se l'utente ha già almeno un ruolo non cambia nulla: nessun ruolo aggiunto o tolto (righe 42-44). | `SOCIALITE-DEFAULT-ROLES-INV-1` |
| SOCIALITE-DEFAULT-ROLES-INV-2 | Con un dominio che non è né `first_party` né `client` nessun ruolo è assegnato: i permessi si danno a mano (righe 49-51, `EmailDomainAnalyzer::hasUnrecognizedDomain()`). Senza configurazione ogni dominio è non riconosciuto. | `SOCIALITE-DEFAULT-ROLES-INV-2` |
| SOCIALITE-DEFAULT-ROLES-INV-3 | Con dominio riconosciuto i ruoli assegnati sono solo quelli il cui `name` corrisponde con `LIKE` a una voce di `role_names_search` del gruppo (first-party o client) **e** con `guard_name` pari alla guard di default del modello utente (righe 53-64). | — (non dimostrato: il test first-party asserisce `>= 0`, sempre vero) |

Test: `tests/Feature/Actions/Socialite/SetDefaultRolesBySocialiteUserActionTest.php` («assigns no roles when user already has roles» per INV-1; «does nothing for unrecognized domain» per INV-2),
con database di test. «assigns default roles for first party domain» (riga 50) chiude con `assertGreaterThanOrEqual(0, ...)`: non prova INV-3.

### Effetti collaterali

In quest'ordine:

1. Lettura della configurazione `services.<provider>.email_domains.*` e della guard di default (`Spatie\Permission\Guard`).
2. `SELECT COUNT(*)` sui ruoli dell'utente (`roles()->count()`).
3. `SELECT` dei `Role` per `LIKE` + `guard_name` (solo con dominio riconosciuto).
4. `assignRole($rolesToSet)`: inserimenti nella tabella pivot ruoli-utenti (riga 67).

Nessun evento, nessuna notifica, nessuna coda, nessuna transazione.

### Errori

- `InvalidArgumentException` se `$provider` è vuoto (`EmailDomainAnalyzer.php:18`).
- Errori del database risalgono al chiamante.

### Non fa

- Non crea né rimuove ruoli e non toglie ruoli già assegnati.
- Non controlla che l'email sia verificata dal provider: il dominio è dedotto da una stringa non verificata.
- Non distingue maiuscole/minuscole nel dominio (confronto esatto `===` in `EmailDomainAnalyzer.php:57,79`; il dominio non è abbassato).

### Limiti noti

- Limite noto (rischio di privilegi): se un dominio è riconosciuto (`tld` configurato) ma `role_names_search` manca o è vuoto, il `where` annidato non ha condizioni
  (Laravel scarta un gruppo senza clausole: `Illuminate\Database\Query\Builder::addNestedWhereQuery`, `if (count($query->wheres))`), quindi la query seleziona **tutti i ruoli della guard**
  e `assignRole` li dà tutti (compresi i ruoli amministrativi). Con la configurazione assente oggi (nessun `email_domains` in `services`) non si verifica, perché il dominio è non riconosciuto (INV-2).
  Nessun test copre la configurazione vuota. Difetto da decidere con un umano.
- Il pattern `LIKE` non è escapato: `%` e `_` nella configurazione fanno da jolly.
- Il commento alla riga 66 riporta un errore PHPStan aperto su `assignRole()` (si passa una `Collection` dove la firma attende un array).
- Un utente senza ruoli perché li ha persi (non perché nuovo) li riceve di nuovo al prossimo login con provider (INV-1 vale solo se ne ha già).

<a id="socialite-create-user-action-d045b51a38"></a>

## CreateUserAction (Socialite)

Fonte `contracts/socialite-create-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "CreateUserAction (Socialite) — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\CreateUserAction"
qmd: "CreateUserAction Socialite crea utente locale da identità OAuth nome cognome email ruoli default"
~~~

</details>

Crea un utente locale a partire dagli attributi dell'identità OAuth, gli assegna i ruoli di default e restituisce l'istanza aggiornata. Codice: `app/Actions/Socialite/CreateUserAction.php`. Il basename `CreateUserAction` esiste anche in `app/Actions/` e in `app/Actions/User/`: questo contract copre solo la versione Socialite.

### Input

- `string $provider`, `SocialiteUserContract $oauthUser`.

### Output

- `UserContract`: l'utente ricaricato con `refresh()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-CREATE-USER-INV-1 | `first_name` riceve il nome completo risolto, non il solo primo nome. Prova nel codice: `execute()`, array di `create()`. Test esistente senza group: nessuno sul valore. | — (non dimostrato) |
| SOCIALITE-CREATE-USER-INV-2 | Il modello creato deve essere `Model` e `UserContract`, altrimenti asserzione fallita. Prova nel codice: `Assert::isInstanceOf`. | — (non dimostrato) |
| SOCIALITE-CREATE-USER-INV-3 | Ruoli assegnati da `SetDefaultRolesBySocialiteUserAction` prima del `refresh()`. Prova nel codice: `execute()`. | — (non dimostrato) |

### Effetti collaterali

Ordine: risoluzione attributi (`GetUserModelAttributesFromSocialiteAction`), INSERT utente, assegnazione ruoli (eventuali INSERT sulla tabella pivot), `refresh()` (SELECT). Nessuna transazione propria: il chiamante `RegisterOauthUserAction` la apre. Nessun evento dell'Action (restano quelli Eloquent).

### Errori

- `AssertionFailedException` (webmozart) se la classe utente non è né `Model` né `UserContract`.
- Errori di database propagati.

### Non fa

- Non cerca utenti esistenti con la stessa email: il controllo è in `ProcessCallbackAction`.
- Il valore di `name`, `last_name` e `email` dipende da `UserNameFieldsResolver` (vedi il suo contract, se presente).
- Test: solo istanziazione in `tests/Unit/Actions/AdditionalActionsTest.php:35-38`.

<a id="validate-provider-action-1814114c8b"></a>

## ValidateProviderAction

Fonte `contracts/validate-provider-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ValidateProviderAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\ValidateProviderAction"
qmd: "ValidateProviderAction valida provider OAuth configurato eccezione ProviderNotConfigured client_id secret redirect"
~~~

</details>

Si assicura che il provider OAuth sia configurato, altrimenti lancia `ProviderNotConfigured`. Codice: `app/Actions/Socialite/ValidateProviderAction.php`.

### Input

- `string $provider`.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-VALIDATE-PROVIDER-INV-1 | Con variabili mancanti o segnaposto: `ProviderNotConfigured` con provider e elenco. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:93`. | — (non dimostrato) |
| SOCIALITE-VALIDATE-PROVIDER-INV-2 | Provider configurato: nessuna eccezione. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteUtilityActionsTest.php:88`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- `Modules\User\Exceptions\ProviderNotConfigured`.

### Non fa

- Non verifica le credenziali presso il provider: solo la presenza e la forma dei valori.
- Chiamanti in produzione: `ProcessCallbackAction` e `app/Http/Controllers/Socialite/RedirectToProviderController.php`.
