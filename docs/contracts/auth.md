---
title: "Contratti: auth — modulo User"
type: contract-group
module: User
owner: User
status: accepted
created: 2026-12-24
updated: 2026-12-29
qmd: "User Contratti: auth contratto invarianti"
---

# Contratti: auth

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [BuildActiveUserProviderAction](#build-active-user-provider-action-9352f3d836) · `contracts/build-active-user-provider-action.md` · stato accepted
- [BuildApiLoginLimitAction](#build-api-login-limit-action-b75ac45209) · `contracts/build-api-login-limit-action.md` · stato accepted
- [BuildPasswordResetUrlAction](#build-password-reset-url-action-d24d03fc0b) · `contracts/build-password-reset-url-action.md` · stato accepted
- [ConsumeAuthSubmissionSlotAction](#consume-auth-submission-slot-action-25612812a0) · `contracts/consume-auth-submission-slot-action.md` · stato accepted
- [EnsureResetPasswordMailTemplateAction](#ensure-reset-password-mail-template-action-2d7fd8b23c) · `contracts/ensure-reset-password-mail-template-action.md` · stato accepted
- [GetNotifiableEmailAction](#get-notifiable-email-action-eb511f5f71) · `contracts/get-notifiable-email-action.md` · stato accepted
- [GetPostLoginUrlAction](#get-post-login-url-action-62b1f30bc8) · `contracts/get-post-login-url-action.md` · stato accepted
- [HasVerifiedIdentityAction](#has-verified-identity-action-4877bc985f) · `contracts/has-verified-identity-action.md` · stato accepted
- [RememberLoginReturnUrlAction](#remember-login-return-url-action-fd10e731a0) · `contracts/remember-login-return-url-action.md` · stato accepted
- [ResendEmailVerificationAction](#resend-email-verification-action-2792566df9) · `contracts/resend-email-verification-action.md` · stato accepted
- [StoreIntendedUrlAction](#store-intended-url-action-648e24cfa6) · `contracts/store-intended-url-action.md` · stato accepted
- [UpsertUserFromDigitalIdentityAction](#upsert-user-from-digital-identity-action-05057fb608) · `contracts/upsert-user-from-digital-identity-action.md` · stato accepted

<a id="build-active-user-provider-action-9352f3d836"></a>

## BuildActiveUserProviderAction

Fonte `contracts/build-active-user-provider-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — BuildActiveUserProviderAction"
action: "Modules\\User\\Actions\\Auth\\BuildActiveUserProviderAction"
module: User
status: accepted
created: 2026-11-26
updated: 2026-11-26
tags: [contract, action, autenticazione, account-cancellato, sec-05]
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0004](../adr/0004-deleted-accounts-are-filtered-by-auth-provider.md)
(0003 è la stessa decisione, superata da 0004). Sorgente: `app/Actions/Auth/BuildActiveUserProviderAction.php`.
Registrata da `UserServiceProvider::registerActiveUserProvider()` (`app/Providers/UserServiceProvider.php`, funzione che installa il driver `eloquent`)
al posto del driver di serie: è il punto che tiene fuori dal sistema gli account cancellati dal titolare. Punto di autorizzazione.

### Input

- `Illuminate\Contracts\Hashing\Hasher $hasher`.
- `string $model`: classe del modello autenticabile (`auth.providers.*.model`).

### Output

- Un `Illuminate\Auth\EloquentUserProvider` con una query di filtro (`withQuery`, riga 40): per i modelli `Modules\Xot\Contracts\UserContract` che hanno la
  colonna `deleted_at` aggiunge `whereNull(<tabella>.deleted_at)`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-PROVIDER-INV-1 | Un utente con `deleted_at` valorizzato non è mai restituito da `retrieveById`, `retrieveByCredentials` né `retrieveByToken`: non entra con credenziali, sessione già aperta o cookie «ricordami» (righe 42-44). | `USER-PROVIDER-INV-1` |
| USER-PROVIDER-INV-2 | Il filtro si applica solo se il modello è `UserContract` **e** ha la colonna `deleted_at` (`ModelHasColumnAction`): una tabella legacy senza la colonna non produce un `where` su colonna inesistente (righe 40-45). | `USER-PROVIDER-INV-2` |
| USER-PROVIDER-INV-3 | Il driver `eloquent` dei provider (per esempio `users`) risolve a questo provider: `Auth::createUserProvider('users')` ha la callback di filtro valorizzata. | `USER-PROVIDER-INV-3` |
| USER-PROVIDER-INV-4 | Il filtro vale anche per il grant password di Passport e per `POST /api/user/login`: nessun token a un account cancellato. | `USER-PROVIDER-INV-4` (tre test: login web, login API con 401 e nessun token, `findForPassport`) |

Tutti i test stanno in `tests/Feature/Auth/DeletedAccountAccessTest.php` e richiedono un database di test migrato (colonna `deleted_at` di `users`).

### Effetti collaterali

- Nessuno alla costruzione: non scrive e non legge dal database.
- Ogni query del provider (login, sessione, ricordami) porta la condizione `deleted_at IS NULL`; la verifica della colonna (`ModelHasColumnAction`) può leggere lo schema.

### Errori

- Nessuno proprio. Il `UserServiceProvider` fa `Assert::stringNotEmpty` sul nome del modello (`auth.providers.*.model` deve essere una stringa non vuota).

### Non fa

- Non cancella né revoca nulla: i token e il remember token si chiudono con [RevokeUserAccessAction](oauth-client-e-token.md).
- Non usa `SoftDeletes` né uno scope globale: `User::query()` direttamente vede anche gli account cancellati (voluto: back office e purga differita).
- Non protegge un provider custom o un driver diverso da `eloquent`: chi lo definisce aggira il filtro.
- Non decide se un account possa essere cancellato né chi lo cancella.

### Limiti noti

- Limite noto: la garanzia dipende dalla registrazione del driver in `register()` (non in `boot()`, per non lasciare guard già in cache col provider di serie).
  Chi risolve una guard prima di `UserServiceProvider::register()` ottiene il provider di serie finché `forgetGuards()` non l'ha ricreata.

<a id="build-api-login-limit-action-b75ac45209"></a>

## BuildApiLoginLimitAction

Fonte `contracts/build-api-login-limit-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BuildApiLoginLimitAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\BuildApiLoginLimitAction"
qmd: "BuildApiLoginLimitAction limite frequenza login API throttle 429 email IP user-login"
~~~

</details>

Costruisce il limite di frequenza del `POST /api/user/login` (D-08, DCP-282), registrato come limiter `user-login` in `UserServiceProvider`. Codice: `app/Actions/Auth/BuildApiLoginLimitAction.php:19-42`.

### Input

- `Request $request`: legge `email` (se stringa) e l'IP del client (`execute`, riga 27).

### Output

- `Illuminate\Cache\RateLimiting\Limit` con chiave `email|IP` (email in minuscolo e traslitterata), 5 richieste per 60 secondi, e una risposta 429 personalizzata (righe 32-41).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| API-LOGIN-LIMIT-INV-1 | Il limite è `MAX_ATTEMPTS = 5` richieste per `DECAY_SECONDS = 60` secondi. Prova nel codice: righe 21-25, 32. Test esistente senza group: Test: nessuno (il docblock cita un test di coerenza con `LoginWidget` non trovato in `tests/`). | — (non dimostrato) |
| API-LOGIN-LIMIT-INV-2 | Se l'email non è una stringa la parte email della chiave è vuota: tutte le richieste senza email dallo stesso IP condividono il contatore. Prova nel codice: riga 30. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| API-LOGIN-LIMIT-INV-3 | Alla risposta di blocco il corpo è JSON con `success` false, `data` vuoto, stato 429 e header `Retry-After` inoltrati; i secondi vengono dall'header o da `DECAY_SECONDS`. Prova nel codice: righe 33-41. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Nessuno al momento della costruzione. Il contatore è in cache, incrementato dal middleware di rate limiting (non da questa Action).

### Errori

- Nessuna eccezione propria. La risposta 429 è generata dalla closure di `response()`.

### Non fa

- Non conta solo i tentativi errati: a differenza del `LoginWidget` conta ogni richiesta (scelta dichiarata nel docblock, righe 15-17).
- Non azzera il contatore al successo.

<a id="build-password-reset-url-action-d24d03fc0b"></a>

## BuildPasswordResetUrlAction

Fonte `contracts/build-password-reset-url-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BuildPasswordResetUrlAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\BuildPasswordResetUrlAction"
qmd: "BuildPasswordResetUrlAction link reset password email app.url SEC-007 lingua token"
~~~

</details>

Costruisce l'URL assoluto del link di reset password inserito nell'email (SEC-007). Codice: `app/Actions/Auth/BuildPasswordResetUrlAction.php:16-42`.

### Input

- `string $token`: token di reset (`execute`, riga 21).
- `?string $email`: se non vuoto viene aggiunto come query `?email=` (precompilazione della pagina).

### Output

- `string`: `config('app.url')` senza slash finale, più il percorso `password.reset` relativo, con la lingua della richiesta e l'eventuale `email` (righe 23-40).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PWD-URL-INV-1 | La radice dell'URL viene da `config('app.url')`, mai dall'header `Host` della richiesta. Prova nel codice: righe 23, 40. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| PWD-URL-INV-2 | Se la lingua della richiesta è tra quelle supportate, il prefisso `/xx` del percorso è sostituito con quella lingua. Prova nel codice: righe 25-34. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| PWD-URL-INV-3 | `email` viene aggiunta solo se non vuota, con `&` se il percorso ha già una query. Prova nel codice: righe 36-38. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| PWD-URL-INV-4 | Il locale dell'applicazione è ripristinato dopo la generazione del percorso. Prova nel codice: righe 25-27. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Nessuno sul database. Modifica temporaneamente il locale dell'applicazione (`setLocale`) e lo ripristina nella stessa chiamata.

### Errori

- Nessuna eccezione propria. Se `app.url` non è una stringa la radice è vuota e il link risulta relativo (riga 40).

### Non fa

- Non genera né salva il token: lo riceve.
- Non invia l'email.

<a id="consume-auth-submission-slot-action-25612812a0"></a>

## ConsumeAuthSubmissionSlotAction

Fonte `contracts/consume-auth-submission-slot-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ConsumeAuthSubmissionSlotAction"
action: "Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction"
module: User
status: accepted
created: 2026-11-24
updated: 2026-12-29
tags: [contract, action, rate-limit, sicurezza, throttle, registrazione, recupero-password, sec-012]
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0001](../adr/0001-auth-submission-throttle-before-validation.md).
Sorgente: `app/Actions/Auth/ConsumeAuthSubmissionSlotAction.php`, costanti in `app/Enums/AuthThrottleScope.php`.
Chiamanti: `RegisterWidget::submit()` (`app/Filament/Widgets/Auth/RegisterWidget.php:78`) e `ForgotPasswordWidget::sendResetLink()`
(`app/Filament/Widgets/Auth/ForgotPasswordWidget.php:51`). Protegge due moduli aperti agli anonimi: uno crea utenti, l'altro manda email.
Altri chiamanti: `resend()` di `pages/auth/verify.blade.php` (scope `VerifyEmail`) e `ChangeOwnEmailAction` (scope `ChangeEmail`), usata dalla pagina di verifica e da `pages/profile/edit.blade.php`.
`ChangeEmail` conta l'identificativo dell'utente, non l'indirizzo scritto: altrimenti chiunque, scrivendo l'indirizzo di un altro, gli bloccherebbe il reinvio del link.
`ForgotPasswordWidget` dopo il freno accoda `SendPasswordResetLinkAction`: stesso lavoro per ogni indirizzo, la durata della risposta non rivela gli account (#1310).
Vale solo se la coda predefinita ha un worker (`database`, `redis`): con `QUEUE_CONNECTION=sync` il lavoro gira dentro la richiesta e la durata torna a rivelarli. In produzione lo segnala come avviso su `/health` `QueueConnectionConfigurationCheck` (modulo Xot); lo staging usa `sync` per scelta e non ha questa protezione.

### Input

- `AuthThrottleScope $scope`: `Register` (5 invii per email) o `ForgotPassword` e `VerifyEmail` (3 invii per email) o `ChangeEmail` (5 per utente); `MAX_PER_IP` = 10 per tutti.
- `string $email`: come digitata (anche vuota o non valida); con `ChangeEmail` l'identificativo dell'utente.
- `?string $ip`: IP del chiamante; `null` vale `unknown`.

### Output

- `int`: secondi da attendere; `0` = invio consentito **e già conteggiato**; `>= 1` = bloccato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-AUTH-THROTTLE-INV-1 | Ogni chiamata consentita conta in entrambe le finestre (IP ed email, se l'email non è vuota) e ritorna `0`; il limite per email scatta anche cambiando IP (righe 28-45). | `USER-AUTH-THROTTLE-INV-1` |
| USER-AUTH-THROTTLE-INV-2 | Oltre `maxPerEmail()` per email o `MAX_PER_IP` per IP ritorna almeno 1 secondo; quando blocca ritorna subito, senza contare l'invio bloccato (righe 36-38). | `USER-AUTH-THROTTLE-INV-2` |
| USER-AUTH-THROTTLE-INV-3 | L'email è normalizzata (`trim` + minuscolo) e i due scope sono separati: `Mario@Example.org` e `mario@example.org` condividono il contatore, `register` e `forgot-password` no (righe 28-31, 50). | `USER-AUTH-THROTTLE-INV-3` |
| USER-AUTH-THROTTLE-INV-4 | Le chiavi del rate limiter contengono solo l'hash `sha256` di IP ed email (`auth-submit:<scope>:<ip\|email>:<hash>`): in cache non restano dati personali in chiaro (riga 50). | `USER-AUTH-THROTTLE-INV-4` |

Test: `tests/Unit/Actions/Auth/ConsumeAuthSubmissionSlotActionTest.php` (store `array`, nessun database).
(Il vecchio ID `AUTH-SUBMIT-INV-*` di una bozza precedente non è mai stato usato in un test: vale `USER-AUTH-THROTTLE-INV-*`, già nei test.)

### Effetti collaterali

1. Lettura dei contatori (`RateLimiter::tooManyAttempts`, `availableIn`) per la chiave IP e, se c'è un'email, per la chiave email.
2. Se nessuna finestra è piena: `RateLimiter::hit` su ogni chiave per `AuthThrottleScope::DECAY_SECONDS` (600 s).

Solo cache (store di default). Nessun database, nessuna coda, nessuna email, nessuna chiamata esterna.

### Errori

- Nessuna eccezione propria: un invio bloccato è un valore di ritorno (`>= 1`), non un errore. Un errore dello store di cache risale al chiamante.

### Non fa

- Non valida l'email né il resto del modulo, non scrive utenti, non invia posta.
- Non frena il login: ha il suo conteggio dei tentativi errati in `LoginWidget`.
- Non risponde con un messaggio: il widget traduce i secondi con `user::throttle.auth_form.retry.message`.
- Non distingue invii validi e non validi (INV-1: contano tutti).

### Limiti noti

- Limite noto: l'ordine «prima il controllo, poi `getState()`» è un dovere dei chiamanti e non ha test. Oggi vale: `RegisterWidget.php:78` precede `getState()` (riga 86),
  `ForgotPasswordWidget.php:51` precede `getState()` (riga 59). Un widget nuovo che dimentica la chiamata resta aperto ai bot.
- Dietro un proxy che non propaga l'IP reale, `request()->ip()` è quello del proxy e `MAX_PER_IP` colpisce tutti insieme.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/ConsumeAuthSubmissionSlotAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

<a id="ensure-reset-password-mail-template-action-2d7fd8b23c"></a>

## EnsureResetPasswordMailTemplateAction

Fonte `contracts/ensure-reset-password-mail-template-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "EnsureResetPasswordMailTemplateAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\EnsureResetPasswordMailTemplateAction"
qmd: "EnsureResetPasswordMailTemplateAction template mail reset-password lingue it en de es placeholder reset_password_url DCP-285"
~~~

</details>

Garantisce il template `reset-password` della mail di reimpostazione password, in tutte le lingue del sito (DCP-285, D-05). Codice: `app/Actions/Auth/EnsureResetPasswordMailTemplateAction.php:20-78`.

### Input

- Nessuno.

### Output

- `MailTemplate` esistente o appena creato (riga 53).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MAIL-TPL-INV-1 | Il template è identificato da `mailable` = `SpatieEmail` e `slug` = `reset-password`; se manca viene creato con layout `base.html`. Prova nel codice: righe 24, 38-41. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| MAIL-TPL-INV-2 | Per ogni lingua in `it`, `en`, `de`, `es` il testo è scritto solo se la lingua è vuota oppure contiene ancora il default legacy e non il segnaposto URL. Prova nel codice: righe 27-30, 43-45, 56-65. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| MAIL-TPL-INV-3 | Un testo personalizzato non viene mai sovrascritto. Prova nel codice: righe 60-64. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| MAIL-TPL-INV-4 | Il salvataggio avviene solo se il modello è sporco: una seconda esecuzione a contenuto invariato non scrive. Prova nel codice: righe 49-51. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Ordine: `firstOrCreate` (eventuale INSERT), poi scrittura per lingua in memoria, poi un solo `save()` se sporco. Nessuna transazione esplicita, nessun invio di mail, nessuna coda.

### Errori

- Nessuna gestione esplicita: gli errori del database si propagano.

### Non fa

- Non invia mail né verifica che il layout `base.html` esista.
- Controlla solo il campo `html_template` per decidere se riscrivere una lingua: `subject` e `text_template` non sono valutati singolarmente (dubbio: una lingua con HTML personalizzato e `subject` vuoto resta senza oggetto).

<a id="get-notifiable-email-action-eb511f5f71"></a>

## GetNotifiableEmailAction

Fonte `contracts/get-notifiable-email-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "GetNotifiableEmailAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\GetNotifiableEmailAction"
qmd: "GetNotifiableEmailAction indirizzo email notifica reset password verifica getEmailForPasswordReset attributo email"
~~~

</details>

Nome file storico: la classe si chiamava `ResolveNotifiableEmailAction` e il docblock di `GetNotifiableEmailAction` cita ancora `docs/contracts/get-notifiable-email-action.md`.

Risolve l'indirizzo a cui spedire le email di autenticazione (reset password, verifica email). Codice: `app/Actions/Auth/GetNotifiableEmailAction.php:18-40`.

### Input

- `Model $notifiable` (`execute`, riga 22).

### Output

- `?string`: l'indirizzo, oppure `null` se il modello non ne ha.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RESOLVE-EMAIL-INV-1 | Se il modello espone `getEmailForPasswordReset()` il suo valore ha la precedenza sull'attributo `email`. Prova nel codice: righe 24-29. Test esistente senza group: `tests/Unit/Actions/Auth/GetNotifiableEmailActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| RESOLVE-EMAIL-INV-2 | Un valore non stringa lancia un'eccezione (`Webmozart Assert`) e la mail non parte. Prova nel codice: righe 26, 36. Test esistente senza group: come sopra. | — (non dimostrato) |
| RESOLVE-EMAIL-INV-3 | Senza metodo e senza attributo `email` valorizzato il risultato è `null`. Prova nel codice: righe 31-33. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- `InvalidArgumentException` (Webmozart Assert) se il valore non è stringa.

### Non fa

- Non valida il formato dell'indirizzo.
- Incoerenza: il docblock (riga 15) promette `null` quando il modello non ha un indirizzo, ma se `getEmailForPasswordReset()` esiste e restituisce `null` l'`Assert::string` lancia (riga 26). Il contratto segue il codice; la discrepanza va sistemata in un intervento dedicato.

<a id="get-post-login-url-action-62b1f30bc8"></a>

## GetPostLoginUrlAction

Fonte `contracts/get-post-login-url-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "GetPostLoginUrlAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\GetPostLoginUrlAction"
qmd: "GetPostLoginUrlAction pagina dopo login area-personale post_login_path locale localizeURL tenant"
~~~

</details>

Restituisce la pagina d'arrivo dopo login e registrazione quando nessuna pagina l'ha richiesta: l'area personale localizzata. Codice: `app/Actions/Auth/GetPostLoginUrlAction.php:21-39`.

### Input

- Nessuno: legge la lingua corrente e la config.

### Output

- `string`: URL localizzato con `LaravelLocalization::localizeURL` (riga 37).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| POST-LOGIN-INV-1 | Se la lingua corrente non è tra quelle supportate si usa `app.locale` (default `it`). Prova nel codice: righe 28-31. Test esistente senza group: `tests/Feature/Auth/AuthFlowRedirectsTest.php` e `tests/Unit/Filament/Widgets/Auth/LoginWidgetLocalizationTest.php` (riferimento alla classe). | — (non dimostrato) |
| POST-LOGIN-INV-2 | Il percorso è letto da `auth.post_login_path`, con default `/area-personale`. Prova nel codice: righe 35-37. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non verifica che la pagina di arrivo esista né che l'utente sia autenticato.
- Incoerenza da correggere: il docblock (riga 18) cita la chiave `xra.post_login_path`, mentre il codice legge `auth.post_login_path` (riga 35). Il contratto segue il codice.

<a id="has-verified-identity-action-4877bc985f"></a>

## HasVerifiedIdentityAction

Fonte `contracts/has-verified-identity-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — HasVerifiedIdentityAction"
action: "Modules\\User\\Actions\\Auth\\HasVerifiedIdentityAction"
module: User
status: accepted
created: 2026-11-26
updated: 2026-11-26
tags: [contract, action, autorizzazione, identita, spid, cie]
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Auth/HasVerifiedIdentityAction.php`.
Decide se un utente ha «identità verificata»: è il cancello che il middleware `app/Http/Middleware/EnsureVerifiedIdentity.php`
e i widget del progetto host usano per proteggere i flussi autenticati. Sbagliare qui significa far passare
(o bloccare) chi non dovrebbe: è un punto di autorizzazione. (Il vecchio ID `HAS-VERIFIED-INV-*` non è mai stato usato in un test: qui diventa `USER-VERIFIED-INV-*`.)

### Input

- `?Authenticatable $user`: l'utente corrente, anche `null`.

### Output

- `bool`: `true` se l'identità è verificata, `false` altrimenti. Nessuna eccezione propria.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-VERIFIED-INV-1 | Senza utente (`null`, ospite) risponde sempre `false` (riga 34). | `USER-VERIFIED-INV-1` |
| USER-VERIFIED-INV-2 | Un utente con email verificata è verificato; un utente con email non verificata e senza `auth_method` fidato (`spid`/`cie`) non lo è (righe 38-45). | `USER-VERIFIED-INV-2` |
| USER-VERIFIED-INV-3 | Un utente che ha fatto accesso con `spid` o `cie` è verificato anche con `email_verified_at` null, e `hasVerifiedEmail()` resta falso: l'email segnaposto `@noemail.local` non diventa mai «verificata» (righe 44-45). | `USER-VERIFIED-INV-3` |
| USER-VERIFIED-INV-4 | Un utente il cui modello non implementa `MustVerifyEmail` è considerato verificato (riga 38). | — (non dimostrato) |
| USER-VERIFIED-INV-5 | `auth_method` si legge dagli attributi grezzi (`getAttributes()`), mai con `getAttribute()`: su un database non migrato non scatta `preventAccessingMissingAttributes()` (riga 45). | — (non dimostrato) |

Test: `tests/Unit/Actions/Auth/HasVerifiedIdentityActionTest.php` (modelli non salvati, nessun database).

### Effetti collaterali

- Nessuno: non scrive, non chiama servizi, non usa cache. Chiama `hasVerifiedEmail()` del modello (lettura di un attributo già caricato).

### Errori

- Nessuno proprio. Il valore fidato di `auth_method` è la costante `TRUSTED_IDENTITY_METHODS = ['spid', 'cie']`: un altro valore non verifica l'utente.

### Non fa

- Non verifica l'email né invia link di verifica.
- Non controlla ruoli, permessi o `deleted_at`: un account cancellato è bloccato dal provider utenti ([BuildActiveUserProviderAction](#build-active-user-provider-action-9352f3d836)).
- Non controlla che `auth_method` sia stato scritto da un flusso SPID/CIE reale: si fida della colonna (la scrive [UpsertUserFromDigitalIdentityAction](#upsert-user-from-digital-identity-action-05057fb608)).

### Limiti noti

- Limite noto: INV-4 apre il cancello a ogni `Authenticatable` senza `MustVerifyEmail` (per esempio un modello utente legacy). Con il modello di progetto
  (`BaseUser`) non succede; chi introduce un altro modello autenticabile deve saperlo.
- Una modifica a `users.auth_method` da qualunque altro percorso (admin Filament, import) rende l'utente verificato senza passare dall'IdP.

<a id="remember-login-return-url-action-fd10e731a0"></a>

## RememberLoginReturnUrlAction

Fonte `contracts/remember-login-return-url-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "RememberLoginReturnUrlAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\RememberLoginReturnUrlAction"
qmd: "RememberLoginReturnUrlAction redirect login url.intended referer stesso host open redirect pagine auth"
~~~

</details>

Ricorda la pagina che ha mandato l'utente al login, così che `redirectIntended()` lo riporti indietro. Codice: `app/Actions/Auth/RememberLoginReturnUrlAction.php:22-79`.

### Input

- `Request $request`: query `redirect` e header `Referer` (`execute`, riga 26).

### Output

- `void`. Effetto: eventuale scrittura di `url.intended` in sessione.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| REMEMBER-RET-INV-1 | Sono accettati solo URL http/https sullo stesso host della richiesta; `//`, backslash, caratteri di controllo e altri schemi sono rifiutati. Prova nel codice: righe 46-78. Test esistente senza group: `tests/Feature/Auth/AuthFlowRedirectsTest.php` (riferimento alla classe). | — (non dimostrato) |
| REMEMBER-RET-INV-2 | Percorsi che contengono un segmento `auth` non sono mai memorizzati (non si torna al login). Prova nel codice: righe 72-74. Test esistente senza group: come sopra. | — (non dimostrato) |
| REMEMBER-RET-INV-3 | Il parametro `redirect` esplicito prevale e sovrascrive `url.intended` già presente. Prova nel codice: righe 29-34. Test esistente senza group: come sopra. | — (non dimostrato) |
| REMEMBER-RET-INV-4 | Senza `redirect` valido, un `url.intended` già presente non viene sovrascritto dal Referer. Prova nel codice: righe 36-38. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Solo scrittura di sessione (`url.intended`). Nessun redirect, nessun database.

### Errori

- Errori di `parse_url` (`UrlException`) sono catturati e trattati come candidato non valido.

### Non fa

- Non esegue il redirect: lo fa `redirectIntended()` del chiamante.

<a id="resend-email-verification-action-2792566df9"></a>

## ResendEmailVerificationAction

Fonte `contracts/resend-email-verification-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ResendEmailVerificationAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\ResendEmailVerificationAction"
qmd: "ResendEmailVerificationAction reinvia mail verifica indirizzo email DCP-285 evento Verified"
~~~

</details>

Reinvia la mail di verifica dell'indirizzo, senza verificare nulla (DCP-285, D-04). Codice: `app/Actions/Auth/ResendEmailVerificationAction.php:16-33`.

### Input

- `MustVerifyEmail $user` (`execute`, riga 23).

### Output

- `bool`: `true` se la notifica è stata inviata, `false` se l'indirizzo era già verificato (righe 25-31).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RESEND-VERIFY-INV-1 | Un indirizzo già verificato non riceve alcuna notifica. Prova nel codice: righe 25-27. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| RESEND-VERIFY-INV-2 | L'Action non emette l'evento `Verified`: lo emettono solo i controller che hanno validato id e hash. Prova nel codice: docblock righe 13-14, nessun dispatch nel corpo. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Invia la notifica di verifica tramite `sendEmailVerificationNotification()` dell'utente. Se la notifica è in coda, l'invio effettivo è asincrono: non verificato per il tipo di notifica usato. Nessuna scrittura diretta.

### Errori

- Nessuna gestione esplicita: errori di invio si propagano.

### Non fa

- Non marca l'indirizzo come verificato.
- Non applica limiti di frequenza: il freno, se c'è, è del chiamante (vedi [consume-auth-submission-slot-action](#consume-auth-submission-slot-action-25612812a0)).

<a id="store-intended-url-action-648e24cfa6"></a>

## StoreIntendedUrlAction

Fonte `contracts/store-intended-url-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "StoreIntendedUrlAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\StoreIntendedUrlAction"
qmd: "StoreIntendedUrlAction url.intended redirect login CMT-022 percorso interno open redirect commento accedi"
~~~

</details>

Ricorda la pagina a cui tornare dopo il login, per gli ospiti che non passano dal middleware `auth` (CMT-022). Codice: `app/Actions/Auth/StoreIntendedUrlAction.php:19-41`.

### Input

- `mixed $target`: atteso un percorso interno, per esempio `/it/blog/...` (`execute`, riga 23).

### Output

- `bool`: `true` se `url.intended` è stato scritto, `false` altrimenti (righe 25-31).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| STORE-INTENDED-INV-1 | Sono accettati solo stringhe che iniziano con un singolo `/`, senza `\` e senza spazi o caratteri di controllo. Prova nel codice: righe 25, 34-40. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| STORE-INTENDED-INV-2 | Un input rifiutato non tocca la sessione. Prova nel codice: righe 25-27. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| STORE-INTENDED-INV-3 | Il valore salvato è `url($target)`, cioè assoluto sull'host della richiesta. Prova nel codice: riga 29. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Solo scrittura di sessione (`url.intended`). Nessun database, nessun evento.

### Errori

- Nessuna eccezione: l'input non valido produce `false`.

### Non fa

- Non verifica che il percorso esista come rotta.
- Usa `url()`, che prende l'host dalla richiesta: è la stessa fonte che `BuildPasswordResetUrlAction` evita per SEC-007. Il rischio qui è basso perché il valore resta nella sessione dello stesso utente, ma la scelta è incoerente con quella motivazione (dubbio aperto).

<a id="upsert-user-from-digital-identity-action-05057fb608"></a>

## UpsertUserFromDigitalIdentityAction

Fonte `contracts/upsert-user-from-digital-identity-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — UpsertUserFromDigitalIdentityAction"
action: "Modules\User\Actions\Auth\UpsertUserFromDigitalIdentityAction"
module: User
status: accepted
created: 2026-11-24
updated: 2026-11-26
tags: [contract, action, spid, cie, identita-digitale, dati-personali]
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0005](../adr/0005-digital-identity-upsert-by-fiscal-code.md).
Sorgente: `app/Actions/Auth/UpsertUserFromDigitalIdentityAction.php`. I chiamanti
sono i controller di identità digitale del tema o dell'applicazione host, per
esempio un controller SPID o CIE. Dati personali: codice fiscale, nome,
cognome, email.

### Input

- `string $authMethod`: solo `spid` o `cie` (`HasVerifiedIdentityAction::TRUSTED_IDENTITY_METHODS`).
- `array $attributes`: chiavi usate `fiscal_code` (obbligatoria), `name`, `surname`, `email`; le altre si ignorano.
- `bool $emailVerified`: l'IdP garantisce l'email.
- `?string $identityProvider`: nome dell'IdP; se assente vale `$authMethod`.

### Output

- Il modello utente di progetto (`XotData::make()->getUserClass()`, `UserContract&Model`), creato o aggiornato e salvato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-SPID-UPSERT-INV-1 | Un metodo diverso da `spid`/`cie` è rifiutato prima di ogni lettura o scrittura (riga 37). | `USER-SPID-UPSERT-INV-1` |
| USER-SPID-UPSERT-INV-2 | Il codice fiscale è normalizzato (trim, maiuscolo, prefisso `TINIT-` tolto) e deve rispettare `^[A-Z0-9]{11,16}$`; altrimenti eccezione prima di ogni scrittura (righe 39, 92-104). | `USER-SPID-UPSERT-INV-2` |
| USER-SPID-UPSERT-INV-3 | Lo stesso codice fiscale ritrova sempre lo stesso utente: mai un secondo record (ricerca per `fiscal_code`, riga 48; la colonna è `unique`, migrazione `2026_11_11_000001`). | `USER-SPID-UPSERT-INV-3` |
| USER-SPID-UPSERT-INV-4 | Senza utente per codice fiscale, un account esistente si collega per email quando l'IdP dichiara quell'email verificata (righe 49-51); l'email diventa verificata (righe 72-76). | `USER-SPID-UPSERT-INV-4` |
| USER-SPID-UPSERT-INV-5 | Un'email non verificata non viene mai salvata: il nuovo utente riceve `<metodo>.<cf minuscolo>@noemail.local` con `email_verified_at` null (righe 80-81). | `USER-SPID-UPSERT-INV-5` |
| USER-SPID-UPSERT-INV-6 | Un'email non verificata non collega mai un account esistente (la ricerca per email avviene solo se `$verifiedEmail !== null`, riga 49). | — (non dimostrato: nessun test copre il ramo negativo) |

I casi che scrivono su `users` (INV-3, INV-4, INV-5) stanno in `tests/Feature/Auth/DigitalIdentityUserUpsertTest.php` e richiedono un database di
test migrato con le colonne `fiscal_code`, `auth_method`, `identity_provider`; INV-1 e INV-2 non scrivono e girano senza colonne.

### Effetti collaterali

1. Letture su `users`: per `fiscal_code`, poi (solo con email verificata) per `email`.
2. Una sola scrittura: `forceFill($data)->save()` (riga 77 se l'utente esiste, 83 se è nuovo) con `fiscal_code`, `auth_method`, `identity_provider`,
   `last_login_at = now()` e, se presenti, `first_name`, `last_name`, `name`; `email`/`email_verified_at` solo come da INV-4/INV-5.
3. Nessuna transazione esplicita, nessuna coda, nessuna email. Gli eventi Eloquent e gli observer del modello utente scattano come per ogni `save()`.

### Errori

- `Webmozart\Assert\InvalidArgumentException`: metodo non ammesso (INV-1), codice fiscale assente o malformato (INV-2).
- Errori del database (vincolo `unique` su `fiscal_code` o `email`, colonne mancanti) risalgono al chiamante.

### Non fa

- Non autentica l'utente né apre la sessione: lo fa il controller del tema che la chiama.
- Non assegna ruoli né team.
- Non salva altri attributi SAML/OIDC (data di nascita, indirizzo, telefono): minimizzazione dei dati personali.
- Non verifica la firma della risposta dell'IdP: i dati arrivano già validati dal controller.
- Non rende «verificata» l'email segnaposto: l'identità è garantita da [HasVerifiedIdentityAction](#has-verified-identity-action-4877bc985f), non da `email_verified_at`.

### Limiti noti

- Limite noto: se l'utente è trovato per email verificata (INV-4) e ha già un `fiscal_code` diverso, `forceFill` (riga 77) lo sovrascrive col nuovo
  codice fiscale: un secondo cittadino che l'IdP dichiara con la stessa email verificata prende l'account del primo. Nessun test copre il caso.
  Difetto da decidere con un umano (rifiutare il collegamento se `fiscal_code` è già valorizzato e diverso).
- Il legacy non è modello per codice nuovo (ADR 0012 di Xot).

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/UpsertUserFromDigitalIdentityAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
