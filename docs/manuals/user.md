# Manuale utente normale — User


> **Base di verifica (BMAD + second brain).** Manuale dedotto dal
> `README.md` preparato e verificato in
> `~/workspace/fabrino-repos-top/module_user_fila5/README.md` e dalle
> letture reali via GitHub `get_file_contents` su
> `laraxot/module_user_fila5` effettuate prima di un HTTP 429 del
> provider (stop obbligatorio, nessuna ulteriore richiesta in questo
> passaggio): root del repo, `app/` e `app/Filament/`
> (`Actions`, `Clusters`, `Forms`, `Pages`, `Resources`, `Tables`,
> `Widgets`), assenza di `app/Policies`. Non sono stati verificati in
> questo passaggio, per il 429: contenuto di Resources/Pages/Widgets,
> `lang/it`, `routes`, `config`, `module.json`, `composer.json`,
> `docs/` esistenti e screenshot in repo. Dove un nome non è provato
> dal codice letto, il manuale lo dichiara invece di inventarlo.
> Nessuno screenshot è referenziato: nessuno è stato verificato.


## Scopo

Accedere all'applicazione ospite e gestire la propria identità:
account (`User`), profilo (`Profile`), dispositivi collegati
(`Device`), sessioni/log di autenticazione (`AuthenticationLog`),
password (`PasswordReset`), appartenenza ai team (`Team`,
`TeamUser`, `TeamInvitation`, `Membership`) e login social
(`SocialProvider`, `SocialiteUser`, `SsoProvider`).

## Accesso

1. Apri l'applicazione ospite (URL e pannello li definisce l'ospite;
   User è montato in `laravel/Modules/User` e non dichiara qui un
   URL proprio verificato).
2. Accedi con le credenziali dell'account oppure, se l'ospite lo ha
   abilitato, con un provider social/OAuth configurato
   (`config/socialite.php`, provider in `module.json` e
   `app/Providers/` secondo il README verificato).
3. Se hai dimenticato la password, usa il reset password
   (`PasswordReset`); le comunicazioni arrivano tramite Notify,
   non da User direttamente.

## Operazioni passo passo

### Profilo
1. Dopo il login apri l'area profilo dell'app ospite.
2. Aggiorna i dati del tuo `Profile` e salva.
3. Verifica che le modifiche compaiano ricaricando la pagina.

### Dispositivi e accessi
1. Apri l'elenco dispositivi collegati (`Device`).
2. Controlla i log di autenticazione (`AuthenticationLog`) per
   accessi che non riconosci.
3. Se un dispositivo non è tuo, scollegalo se l'ospite espone
   l'azione e cambia password; in caso contrario avvisa un admin.

### Team e inviti
1. Se ricevi un invito (`TeamInvitation`), aprilo dal canale
   previsto dall'ospite (notifiche via Notify).
2. Accetta solo se riconosci team e mittente: l'accettazione crea
   l'appartenenza (`TeamUser`/`Membership`).
3. Da quel momento i permessi del team si sommano ai tuoi ruoli
   (`Role`/`Permission`) secondo la configurazione dell'ospite.

### Login social
1. Nella schermata di accesso scegli il provider social abilitato.
2. Completa l'autorizzazione presso il provider.
3. Al ritorno, l'account social risulta collegato
   (`SocialiteUser`); se l'email coincide con un account esistente,
   segui le indicazioni dell'ospite per non creare duplicati.

## Cosa non puoi fare

- Non puoi assegnarti ruoli o permessi (`Role`, `Permission`):
  li gestisce un admin.
- Non puoi creare o configurare tenant/organizzazioni: è il modulo
  Tenant, non User.
- Non gestisci qui contratti, timbrature o ferie: è Employee.
- Non puoi vedere credenziali OAuth altrui né token Passport di
  altri utenti.

## Errori frequenti

- **Password rifiutata dopo il reset**: il link di `PasswordReset`
  può essere scaduto o già usato; richiedine uno nuovo.
- **Login social crea un secondo account**: email social diversa da
  quella dell'account esistente; accedi prima con le credenziali e
  collega il provider dal profilo, se l'ospite lo consente.
- **Invito team non arriva**: le notifiche passano da Notify;
  controlla spam e chiedi all'admin di verificare `TeamInvitation`.
- **Accesso negato a una sezione**: manca un permesso; non è un
  guasto del login, chiedi all'admin il ruolo corretto.
- **Dispositivo sconosciuto nei log**: cambia password e avvisa un
  admin; non ignorare `AuthenticationLog` anomali.

## Screenshot da catturare

Login, reset password, profilo, dispositivi/log, invito team,
scelta provider social — ruolo utente normale, dati fittizi, nessun
segreto visibile. Nessuno screenshot verificato in repo in questo
passaggio.


## Errori e incoerenze trovati (con correzione proposta)

1. **Versione PHP incoerente** — Evidenza: README preparato riporta
   `module.json` PHP `^8.3` e badge README `^8.4`, «da allineare».
   Correzione esatta: scegliere la versione reale supportata e
   allineare badge README, `module.json` e `composer.json` allo
   stesso vincolo.
2. **`app/Policies` assente** — Evidenza: `get_file_contents` su
   `app/Policies` ha risposto che il percorso non esiste, mentre il
   README preparato parla di «policy configurabili». Correzione
   esatta: individuare dove vivono le policy (o crearle in
   `app/Policies`) e documentare percorso e nomi reali; finché non è
   fatto, non citare policy specifiche nei manuali.
3. **Duplicazione Tenant** — Evidenza: README preparato segnala
   modelli `Tenant`/`TenantUser` in User «da tenere allineati» con
   il modulo Tenant. Correzione esatta: un'unica anagrafica in
   Tenant; in User solo il lato appartenenza, con contratto scritto
   in `docs/contracts/` e test di coerenza.
4. **Ruolo superadmin non provato** — Evidenza: nelle letture
   effettuate e nel README preparato compaiono `Role`/`Permission`
   generici, nessun ruolo nominato `superadmin`. Correzione esatta:
   verificare seed/config dei ruoli; se il ruolo esiste, nominarlo
   qui con i permessi reali; se non esiste, rimuovere ogni
   riferimento a un superadmin di modulo e lasciare la figura
   all'applicazione ospite.
5. **Root del repo affollata di report** — Evidenza: listing root
   con `ANALYST-REPORT.md`, `STORY-USER-AUDIT-IMPROVEMENTS.md`,
   `PHILOSOPHY.md`, `MAX_GIT_OBJECTS` (0 byte), `apache-local.conf`.
   Correzione esatta: spostare report e storie in `docs/wiki/` o
   `docs/bmad/` con nomi semantici senza date, rimuovere
   `MAX_GIT_OBJECTS` se vuoto e inutile, tenere in root solo
   README, CHANGELOG, LICENSE, composer/module e config di modulo.
6. **Documentazione citata non riverificata** — Evidenza: il README
   preparato cita `docs/00-index.md`,
   `docs/auth-login-implementation.md`,
   `docs/auth-pages-implementation.md`, `docs/sso/`, `docs/adr/`,
   `docs/contracts/`, `docs/wiki/`, `docs/bmad/`; il 429 ha impedito
   di riverificarli in questo passaggio. Correzione esatta: al
   prossimo passaggio senza 429, controllare esistenza e link di
   ciascun percorso e correggere i riferimenti morti.
7. **Screenshot assenti/non verificati** — Evidenza: nessuno
   screenshot verificato in repo in questo passaggio. Correzione
   esatta: catturare le schermate elencate in «Screenshot da
   catturare» con app in esecuzione e dati di esempio non reali.

