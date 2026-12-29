---
title: "Contratti: operazioni generali — modulo User"
type: contract-group
module: User
owner: User
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "User Contratti: operazioni generali contratto invarianti"
---

# Contratti: operazioni generali

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [<operazione> — contratto comportamentale](_template.md) · `contracts/_template.md` · stato proposed
- [CreateUserAction](#create-user-action-c7beb149dd) · `contracts/create-user-action.md` · stato accepted
- [GetUserTeamsOptionAction](#get-user-teams-option-action-5fc432d563) · `contracts/get-user-teams-option-action.md` · stato accepted
- [IsNotificationSchemaReadableAction](#is-notification-schema-readable-action-dfc4dca4e6) · `contracts/is-notification-schema-readable-action.md` · stato accepted
- [IsUserDatabaseConfiguredAction](#is-user-database-configured-action-60dcc201ac) · `contracts/is-user-database-configured-action.md` · stato accepted
- [LogRegistrationAction](#log-registration-action-4b88910a36) · `contracts/log-registration-action.md` · stato accepted
- [RevokeUserAccessAction](#revoke-user-access-action-9757a5effe) · `contracts/revoke-user-access-action.md` · stato accepted

<a id="create-user-action-c7beb149dd"></a>

## CreateUserAction

Fonte `contracts/create-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "CreateUserAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\CreateUserAction"
qmd: "CreateUserAction creazione utente password hash validazione nome email log welcome stub"
~~~

</details>

Crea un nuovo utente con nome, email e password hashata; include due passi che oggi sono solo log. Codice: `app/Actions/CreateUserAction.php` (namespace `Modules\User\Actions`), righe 22-77. Non è il `execute()` standard: l'entrypoint è `handle()`.

### Input

- Costruttore: `string $name`, `string $email`, `string $password`, `?array $data` (righe 29-34).

### Output

- `User` appena creato (`handle()`, riga 45).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CREATE-USER-INV-1 | Nome e email non vuoti ed email valida, altrimenti `InvalidArgumentException` alla costruzione. Prova nel codice: righe 36-42. Test esistente senza group: Test: riferimenti per nome in `tests/Unit/Actions/AdditionalActionsTest.php`, `tests/Unit/Actions/User/CreateUserActionTest.php`, `tests/Unit/QuickWins/UserQuickWinsCoverageTest.php`; non attribuiti con certezza a questa classe (esiste anche `User/CreateUserAction`). | — (non dimostrato) |
| CREATE-USER-INV-2 | La password è salvata solo come hash `Hash::make`, salvo che `$data` contenga una chiave `password` che la sovrascrive (spread dopo). Prova nel codice: righe 48-53. Test esistente senza group: come sopra. | — (non dimostrato) |
| CREATE-USER-INV-3 | `$data` può sovrascrivere anche `name` ed `email` già impostati. Prova nel codice: riga 52. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Nell'ordine: INSERT in `users` tramite `User::create`; poi `Log::info` con l'indirizzo email (riga 69) e `Log::info` di audit (riga 75). Nessuna mail, nessun evento esplicito, nessuna transazione.

### Errori

- `InvalidArgumentException` dal costruttore per nome/email vuoti o email non valida.
- Errori del database si propagano.

### Non fa

- Non invia la mail di benvenuto: `sendWelcomeEmail` scrive solo un log.
- Non scrive un audit log: `createAuditLog` scrive solo un log.
- Problema: il log in riga 69 contiene l'email (dato personale) in chiaro.
- Non è richiamabile con `execute()` dal trait `QueueableAction`: va costruita e chiamata con `handle()`.


<a id="get-user-teams-option-action-5fc432d563"></a>

## GetUserTeamsOptionAction

Fonte `contracts/get-user-teams-option-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "GetUserTeamsOptionAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Team\\GetUserTeamsOptionAction"
qmd: "GetUserTeamsOptionAction opzioni select team utente team_user placeholder authId"
~~~

</details>

Costruisce le opzioni di una Select con i team dell'utente corrente. Codice: `app/Actions/Team/GetUserTeamsOptionAction.php:10-31`.

### Input

- Nessuno: usa l'utente della richiesta tramite `authId()` (riga 19).

### Output

- `array<int|string, string>`: placeholder `'' => '--- Select ---'` seguito da `id team => nome team` (righe 22-29).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEAMS-OPT-INV-1 | Il placeholder è sempre la prima voce. Prova nel codice: riga 22. Test esistente senza group: `tests/Unit/Actions/Team/GetUserTeamsOptionActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| TEAMS-OPT-INV-2 | Compaiono solo i team collegati tramite `team_user` all'utente corrente. Prova nel codice: riga 19. Test esistente senza group: come sopra. | — (non dimostrato) |
| TEAMS-OPT-INV-3 | Le righe orfane (team cancellato) sono saltate. Prova nel codice: riga 24. Test esistente senza group: come sopra; anche `tests/Unit/QuickWins/UserQuickWinsCoverageTest.php` (riferimento). | — (non dimostrato) |

### Effetti collaterali

Sola lettura (eager load di `team`).

### Errori

- Nessuna gestione esplicita.

### Non fa

- Non pagina: restituisce tutti i team dell'utente.
- Dubbio: se `authId()` è `null` la clausola diventa `user_id IS NULL` (comportamento di `where` con valore null), non un risultato vuoto esplicito. Da verificare.


<a id="is-notification-schema-readable-action-dfc4dca4e6"></a>

## IsNotificationSchemaReadableAction

Fonte `contracts/is-notification-schema-readable-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "IsNotificationSchemaReadableAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Notification\\IsNotificationSchemaReadableAction"
qmd: "IsNotificationSchemaReadableAction tabella notifications connessione User verifica schema front office"
~~~

</details>

Verifica che la tabella `notifications` esista sulla connessione del modello prima di interrogarla dal front office. Codice: `app/Actions/Notification/IsNotificationSchemaReadableAction.php:14-30`.

### Input

- Nessuno.

### Output

- `bool`: `hasTable` della tabella del modello `Notification` (riga 28).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIF-SCHEMA-INV-1 | Se il modello non dichiara connessione si usa la connessione di default (`mysql` se la config non è una stringa). Prova nel codice: righe 22-26. Test esistente senza group: `tests/Unit/UserExecuteCoverage50Test.php` (riferimento alla classe). | — (non dimostrato) |
| NOTIF-SCHEMA-INV-2 | Restituisce solo l'esistenza della tabella, non le colonne. Prova nel codice: riga 28. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Interrogazione dello schema (information_schema). Nessuna scrittura.

### Errori

- Nessuna gestione esplicita: un errore di connessione si propaga.

### Non fa

- Non verifica le colonne né i permessi.


<a id="is-user-database-configured-action-60dcc201ac"></a>

## IsUserDatabaseConfiguredAction

Fonte `contracts/is-user-database-configured-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "IsUserDatabaseConfiguredAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Database\\IsUserDatabaseConfiguredAction"
qmd: "IsUserDatabaseConfiguredAction connessione user database configurato DB_DATABASE_USER audit login skip"
~~~

</details>

Dice se la connessione `user` ha un database configurato, senza aprirla. Codice: `app/Actions/Database/IsUserDatabaseConfiguredAction.php:23-33`.

### Input

- Nessuno: legge `database.connections.user.database`.

### Output

- `bool`: `true` se il valore è una stringa non vuota dopo `trim` (riga 31).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-DB-CONFIGURED-INV-1 | Non apre la connessione né interroga lo schema. Prova nel codice: righe 27-32. Test esistente senza group: `tests/Unit/Actions/Database/IsUserDatabaseConfiguredActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| USER-DB-CONFIGURED-INV-2 | Un valore non stringa o vuoto dà `false`. Prova nel codice: riga 31. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione.

### Non fa

- Non verifica che il database sia raggiungibile né che la tabella esista.


<a id="log-registration-action-4b88910a36"></a>

## LogRegistrationAction

Fonte `contracts/log-registration-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "LogRegistrationAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Activity\\LogRegistrationAction"
qmd: "LogRegistrationAction registrazione utente activity log ip user agent GDPR RegisterWidget"
~~~

</details>

Scrive nel log di attività la registrazione di un nuovo utente. Codice: `app/Actions/Activity/LogRegistrationAction.php:10-28`.

### Input

- `User $user`: l'utente appena registrato (usato solo per `type`).
- `array<string, mixed> $properties`: proprietà extra (default `[]`).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LOG-REG-INV-1 | Le proprietà registrate sono `type` dell'utente, `ip_address` e `user_agent` della richiesta, unite con `$properties`; in caso di chiave uguale vince `$properties`. Prova nel codice: righe 22-26. Test esistente senza group: `tests/Unit/Actions/Activity/LogRegistrationActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| LOG-REG-INV-2 | La descrizione del log è fissa: `User registered via GDPR-compliant RegisterWidget`. Prova nel codice: riga 27. Test esistente senza group: `tests/Unit/Actions/Activity/LogRegistrationActionTest.php` (riferimento alla classe). | — (non dimostrato) |

### Effetti collaterali

Una riga nel log di attività (`activity()` di spatie/activitylog). Nessuna transazione, nessun evento, nessuna coda.

### Errori

- Nessun errore proprio. Fuori da una richiesta HTTP `request()->ip()` e `userAgent()` possono valere `null`.

### Non fa

- Non verifica che l'utente sia persistito né che la registrazione sia andata a buon fine: lo decide il chiamante.
- Registra indirizzo IP e user agent: dati personali (il nome della descrizione cita un widget specifico, accoppiamento da notare).


<a id="revoke-user-access-action-9757a5effe"></a>

## RevokeUserAccessAction

Fonte `contracts/revoke-user-access-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RevokeUserAccessAction"
action: "Modules\\User\\Actions\\Auth\\RevokeUserAccessAction"
module: User
status: accepted
created: 2026-11-24
updated: 2026-12-24
issues: [1308]
tags: [contract, action, passport, account, sicurezza, token, account-cancellato, sec-05]
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Perché esiste: [ADR 0004](../adr/0004-deleted-accounts-are-filtered-by-auth-provider.md).
Sorgente: `app/Actions/Auth/RevokeUserAccessAction.php`. Chiamanti: cancellazione/disattivazione account (comportamento predefinito), reset password e reset MFA. Chiude gli accessi già concessi: token Passport, refresh token, cookie «ricordami» e, su richiesta esplicita, sessioni database.

### Input

- `Modules\User\Models\BaseUser $user`: l'utente (già salvato) di cui chiudere gli accessi.
- `DatabaseSessionRevocation $sessions = DatabaseSessionRevocation::None`: `None` lascia lo storage delle sessioni invariato; `All` revoca tutte le sessioni database dell'utente (reset MFA); `ExceptCurrent` esclude l'ID della sessione corrente, quando disponibile (reset password).

### Output

- `int`: numero di **access token** revocati ora (i refresh token non sono contati).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-REVOKE-INV-1 | Tutti gli access token non revocati dell'utente passano a `revoked = true`, i suoi refresh token pure, e i token di altri utenti restano intatti; il ritorno è il numero di access token revocati. | `USER-REVOKE-INV-1` |
| USER-REVOKE-INV-2 | Se l'utente ha un remember token, questo è **ruotato** (nuova stringa casuale di 60 caratteri, scritta solo su quella colonna senza `save()`: un save annidato nell'evento `updated` della disattivazione rilanciava la revoca all'infinito), non azzerato: il vecchio cookie «ricordami» non vale più. | `USER-REVOKE-INV-2` |
| USER-REVOKE-INV-3 | Un utente senza remember token (stringa vuota) non viene salvato né modificato. | `USER-REVOKE-INV-3` |
| USER-REVOKE-INV-4 | I refresh token sono revocati per **tutti** i token dell'utente, anche per quelli già revocati: un refresh token valido rigenererebbe l'accesso (sottoquery su `oauth_access_tokens`). | — (non dimostrato) |
| USER-REVOKE-INV-5 | Con driver `database` e modalità esplicita, controllo schema e DELETE avvengono sulla medesima connessione `session.connection`; `All` rimuove anche la sessione corrente, `ExceptCurrent` la conserva; altri utenti e sessioni anonime restano intatti. | `USER-REVOKE-INV-5` |

I test `PasswordResetRevokesAccessTest.php` e `ResetTwoFactorRevokesAccessTest.php` usano anche una connessione SQLite `:memory:` dedicata, con tabella assente sul default; da eseguire sul checkout di test isolato. I test (`tests/Feature/Auth/DeletedAccountAccessTest.php`) creano righe in `oauth_access_tokens` e `oauth_refresh_tokens` e richiedono un database di test migrato.

### Effetti collaterali

In quest'ordine:

1. `SELECT id FROM oauth_access_tokens WHERE user_id = ? AND revoked = 0` (elenco in memoria).
2. `UPDATE oauth_refresh_tokens SET revoked = 1` per tutti i refresh token non revocati dei token dell'utente (una sola query con sottoquery).
3. `UPDATE oauth_access_tokens SET revoked = 1` per gli id letti al punto 1 (solo se l'elenco non è vuoto).
4. `users.remember_token` ruotato (solo se non vuoto) con UPDATE mirato senza `save()`; sincronizzato l'attributo originale del modello.
5. Solo in modalità esplicita con storage `database` e tabella/colonna presenti: DELETE delle sessioni del solo utente, eventualmente escludendo l'ID corrente.

Nessuna transazione propria (la apre il chiamante), nessuna coda, nessuna email, nessuna chiamata esterna.

### Errori

- Nessuna eccezione propria. Errori del database (connessione `user`, tabelle Passport assenti, errore sulla connessione sessioni) risalgono al chiamante e, in `DeleteAccountAction`, annullano la transazione.

### Non fa

- Non cancella l'utente né imposta `deleted_at`: lo fa il chiamante (`DeleteAccountAction`, modulo Gdpr).
- Con `None` non tocca lo storage delle sessioni: nel caso della cancellazione/disattivazione, il [BuildActiveUserProviderAction](auth.md#build-active-user-provider-action-9352f3d836) impedisce il nuovo accesso. Non pretende di revocare sessioni indicizzate diversamente da `database`; tabella non valida o assente/colonna `user_id` assente conservano il no-op precedente.
- Non revoca i client OAuth dell'utente né altri token (Sanctum, personal access token fuori da `oauth_access_tokens`).
- Non controlla i permessi di chi la invoca.

### Limiti noti

- Limite noto: il tipo del parametro è la classe interna `BaseUser`, non `UserContract`. Un modello utente di progetto che non estende `BaseUser` non può usarla.
- Esiste [RevokeAllUserTokensAction](oauth-client-e-token.md#revoke-all-user-tokens-action-a72b3d5bd5) (solo access token, senza refresh né remember token): non è un sostituto di questa.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/RevokeUserAccessAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
