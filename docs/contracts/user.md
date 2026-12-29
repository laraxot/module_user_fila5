---
title: "Contratti: user — modulo User"
type: contract-group
module: User
owner: User
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "User Contratti: user contratto invarianti"
---

# Contratti: user

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [DeleteUserAction](#delete-user-action-9cbc29bbf7) · `contracts/delete-user-action.md` · stato accepted
- [GetNewPasswordAction](#get-new-password-action-5b4b5768be) · `contracts/get-new-password-action.md` · stato accepted
- [UpdateUserAction](#update-user-action-0ed07fee41) · `contracts/update-user-action.md` · stato accepted
- [User/CreateUserAction](#user-create-user-action-8a0f95a4e7) · `contracts/user-create-user-action.md` · stato accepted

<a id="delete-user-action-9cbc29bbf7"></a>

## DeleteUserAction

Fonte `contracts/delete-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — DeleteUserAction"
action: "Modules\\User\\Actions\\User\\DeleteUserAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "DeleteUserAction cancellazione utente conferma password logout delete messaggio errore hard delete token"
~~~

</details>

Regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/User/DeleteUserAction.php`.
Cancella **in modo fisico** l'account dell'utente che conferma con la propria password. Chiamanti: `Http/Livewire/Profile/DeleteAccount.php:49` e
`Filament/Widgets/Profile/DeleteAccountWidget.php:52`. Operazione irreversibile su dati personali. Non è il percorso di cancellazione del front office: quello è
`Modules/Gdpr/app/Actions/Account/DeleteAccountAction.php` (marca `deleted_at`, revoca i token con [RevokeUserAccessAction](oauth-client-e-token.md); vedi [ADR 0004](../adr/0004-deleted-accounts-are-filtered-by-auth-provider.md)).

### Input

- `Modules\User\Contracts\UserContract $user`: l'utente da cancellare. Attenzione: è `Modules\User\Contracts\UserContract`, non quello di Xot.
- `string $confirmPassword`: password in chiaro da verificare contro `users.password`.

### Output

- `array{success: bool, message: string}`: `success` falso con messaggio fisso in caso di password errata o di eccezione; vero con `Account deleted successfully`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| DELETE-USER-INV-1 | Con password mancante, non stringa o non corrispondente all'hash ritorna `success = false` e il messaggio `The password you entered is incorrect` (righe 33-39). | `DELETE-USER-INV-1` |
| DELETE-USER-INV-2 | Con password errata l'utente non viene cancellato e la sessione non viene chiusa: `logout()` e `delete()` non sono raggiunti (return alla riga 35 prima della riga 42). | — (non dimostrato: il test controlla solo il valore di ritorno) |
| DELETE-USER-INV-3 | Con password corretta il logout della guard avviene **prima** della cancellazione (righe 42-43). | — (non dimostrato) |
| DELETE-USER-INV-4 | Ogni `\Exception` durante logout o cancellazione è convertita in `success = false` senza rilancio (righe 49-53). | — (non dimostrato) |

Test: `tests/Unit/Actions/User/DeleteUserActionTest.php` («returns failure when password is incorrect») prova INV-1; `tests/Unit/Actions/AdditionalActionsTest.php:49` solo istanzia la classe.

### Effetti collaterali

In quest'ordine:

1. `Hasher::check($confirmPassword, $user->password)` (lettura, nessuna scrittura).
2. `Guard::logout()`: chiude la sessione dell'utente corrente.
3. `$user->delete()`: `DELETE FROM users WHERE id = ?`. I modelli utente non usano `SoftDeletes` (cercato con `rg` in `app/Models/BaseUser.php`, `User.php`, `Traits/`): la riga sparisce, e con essa i dati.

Nessuna transazione, nessun log, nessun evento propri (gli eventi Eloquent `deleting`/`deleted` del modello scattano). **Non revoca** token Passport, refresh token né remember token.

### Errori

- `\Exception` durante logout o cancellazione: assorbita e trasformata nel messaggio fisso `An error occurred while deleting the account` (INV-4). Non è registrata.

### Non fa

- Non controlla che l'utente stia cancellando se stesso: l'`$user` lo decidono i chiamanti.
- Non revoca i token e non gestisce cascate su altri dati (ticket, commenti, log di accesso).
- Non limita i tentativi di password: ogni chiamata prova l'hash.
- Non registra l'errore catturato (nessun `Log::`): una cancellazione fallita è invisibile all'operatore.

### Limiti noti

- Limite noto: i messaggi di ritorno sono stringhe inglesi fisse (righe 37, 47, 52), non chiavi di traduzione.
- Limite noto: `DeleteAccountWidget.php:52` scarta il risultato (`$result` non letto): password errata o errore non danno alcun riscontro all'utente (il Livewire `DeleteAccount.php:49-62` lo mostra).
- Se `delete()` fallisce, il logout è già avvenuto: l'utente resta disconnesso e non cancellato.
- Dopo la cancellazione fisica i token restano in `oauth_access_tokens` fino a una pulizia (non dimostrato qui il comportamento di Passport con un `user_id` inesistente).

<a id="get-new-password-action-5b4b5768be"></a>

## GetNewPasswordAction

Fonte `contracts/get-new-password-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "GetNewPasswordAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\User\\GetNewPasswordAction"
qmd: "GetNewPasswordAction nuova password temporanea pronunciabile hash salvataggio utente una sola volta"
~~~

</details>

Genera una nuova password temporanea pronunciabile, ne salva l'hash sull'utente e restituisce il valore in chiaro da comunicare una sola volta. Codice: `app/Actions/User/GetNewPasswordAction.php:14-34`.

### Input

- `UserContract $record`: deve essere un `Model` (riga 24).

### Output

- `string`: la password in chiaro, lunga 12 caratteri (riga 26).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NEW-PWD-INV-1 | Sul modello è salvato solo l'hash `Hash::make`, mai il valore in chiaro. Prova nel codice: righe 28-30. Test esistente senza group: `tests/Unit/Actions/User/GetNewPasswordActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| NEW-PWD-INV-2 | Il valore restituito è quello generato da `GetPronounceablePasswordAction` (Xot) con lunghezza 12. Prova nel codice: riga 26. Test esistente senza group: come sopra. | — (non dimostrato) |
| NEW-PWD-INV-3 | Un record che non è un `Model` lancia `InvalidArgumentException`. Prova nel codice: riga 24. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Un `save()` sul modello (eventi Eloquent inclusi). Nessuna transazione, nessuna notifica, nessuna invalidazione di sessioni.

### Errori

- `InvalidArgumentException` (Webmozart Assert) se il record non è un `Model`.

### Non fa

- Non notifica l'utente: il chiamante deve comunicare la password.
- Non imposta scadenza né `is_otp`.

<a id="update-user-action-0ed07fee41"></a>

## UpdateUserAction

Fonte `contracts/update-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UpdateUserAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\User\\UpdateUserAction"
qmd: "UpdateUserAction aggiornamento utente transazione email univoca password hash campi esclusi rollback log"
~~~

</details>

Aggiorna un utente dentro una transazione: esclude i campi di sistema, gestisce password ed email, valida l'unicità dell'email e rilegge il modello. Codice: `app/Actions/User/UpdateUserAction.php:15-161`.

### Input

- `Model $user`: utente da aggiornare (`execute`, riga 28).
- `array<string, mixed> $data`: campi da aggiornare.

### Output

- `Model`: l'utente riletto con `fresh()` dopo il commit (righe 59-64).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| UPDATE-USER-INV-1 | Non si aggiornano `id`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`. Prova nel codice: righe 87-95. Test esistente senza group: `tests/Unit/Actions/User/UpdateUserActionTest.php`, `tests/Unit/Actions/AdditionalActionsTest.php` (riferimenti alla classe). | — (non dimostrato) |
| UPDATE-USER-INV-2 | Una password vuota non cambia la password; una non vuota è salvata come hash. Prova nel codice: righe 98-107. Test esistente senza group: come sopra. | — (non dimostrato) |
| UPDATE-USER-INV-3 | L'email è salvata in minuscolo e non può coincidere con quella di un altro utente; altrimenti `ValidationException` sulla chiave `email`. Prova nel codice: righe 110-113, 127-138. Test esistente senza group: come sopra. | — (non dimostrato) |
| UPDATE-USER-INV-4 | Un'eccezione dopo l'avvio della transazione fa rollback e viene rilanciata. Prova nel codice: righe 36-75. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Nell'ordine: `beginTransaction`, `fill` + `save()` (eventi Eloquent), hook `afterUpdate` (vuoto di default), `commit`, log info con i nomi dei campi aggiornati, `fresh()`. In caso di errore: `rollBack`, log di errore, rilancio.

### Errori

- `ValidationException` se l'email è già usata da un altro utente (anche questa finisce nel log di errore, vedi Non fa).
- `\Exception` rilanciata dopo il rollback.

### Non fa

- Il log di errore (righe 68-72) include `$updateData`, che contiene la password già hashata e l'email in chiaro: dato sensibile in log. Da correggere (dubbio di sicurezza ad alta priorità).
- Il controllo di unicità email è applicativo: senza un vincolo UNIQUE a database due richieste concorrenti possono passare entrambe.
- Non intercetta `\Error`, solo `\Exception`.

<a id="user-create-user-action-8a0f95a4e7"></a>

## User/CreateUserAction

Fonte `contracts/user-create-user-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "User/CreateUserAction — contratto"
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\User\\CreateUserAction"
qmd: "User CreateUserAction creazione utente nome fallback first_name last_name email localpart users name NOT NULL"
~~~

</details>

Crea un utente dal form di registrazione, riempiendo il campo `name` quando manca (NOT NULL senza default). Codice: `app/Actions/User/CreateUserAction.php:10-36`.

Nota: esiste anche una `CreateUserAction` nella radice di `Actions/` con altro contratto. Questo file prende il prefisso `user-` per evitare la collisione di nome.

### Input

- `array<string, mixed> $data` (`execute`, riga 19). Chiavi lette per il fallback: `name`, `first_name`, `last_name`, `email`.

### Output

- `User` creato con `User::create` (righe 33-35).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-CREATE-INV-1 | Se `name` manca o è vuoto: nome = `first_name last_name` (trim); se vuoto, la parte prima di `@` dell'email; se anche quella manca, l'email intera. Prova nel codice: righe 23-30. Test esistente senza group: `tests/Unit/Actions/User/CreateUserActionTest.php` (riferimento per nome, non verificato per singolo caso). | — (non dimostrato) |
| USER-CREATE-INV-2 | Un `name` non vuoto fornito è mantenuto invariato. Prova nel codice: riga 23. Test esistente senza group: come sopra. | — (non dimostrato) |
| USER-CREATE-INV-3 | L'Action non cifra la password né valida l'email: sono responsabilità del chiamante. Prova nel codice: righe 33-35. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Un INSERT in `users` tramite `User::create`. Nessuna transazione, nessuna mail, nessun evento esplicito.

### Errori

- Nessuna gestione esplicita: errori di validazione del database si propagano.

### Non fa

- Non hash della password: se il modello non ha un cast o un mutator che la cifra, la password resta in chiaro (non verificato nel modello `User`).
- Se l'email non contiene `@` il nome diventa l'email intera (riga 29).
