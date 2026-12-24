# Manuale admin — User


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

Amministrare identità e accessi dal pannello Filament di gestione
dichiarato nel README verificato (`app/Filament/` con `Resources`,
`Pages`, `Widgets`, `Clusters`, `Forms`, `Tables`, `Actions`):
utenti, ruoli, permessi, team, inviti e OAuth. Le etichette esatte
di menu/Resource non sono state lette per il 429: questo manuale usa
i nomi reali dei modelli e dichiara il limite invece di inventare
etichette.

## Accesso

1. Accedi all'applicazione ospite con un account a cui l'ospite ha
   assegnato ruoli/permessi di gestione (`Role`, `Permission`).
2. Apri il pannello Filament dell'ospite: User vi contribuisce con
   le proprie Resource/Pages/Widgets.
3. Se non vedi le sezioni di gestione, il tuo ruolo non ha i
   permessi: non è aggirabile da User, va corretto da chi assegna i
   ruoli.

## Operazioni passo passo

### Utenti e profili
1. Apri l'elenco utenti (`User`) nel pannello.
2. Cerca per nome/email, apri la scheda e verifica `Profile`,
   dispositivi (`Device`) e log (`AuthenticationLog`).
3. Correggi i dati anagrafici di sistema; per dati da dipendente
   (contratti, ferie) rimanda a Employee.

### Ruoli e permessi
1. Apri ruoli (`Role`) e permessi (`Permission`).
2. Assegna a un ruolo solo i permessi necessari (minimo privilegio).
3. Assegna il ruolo all'utente o al team e verifica con un account
   di prova che l'accesso sia quello atteso.
4. Nota: `app/Policies` non esiste nel repo letto; dove vivano le
   policy configurabili va documentato (vedi errori sotto).

### Team e inviti
1. Crea o apri un team (`Team`).
2. Invita membri (`TeamInvitation`) o aggiungi appartenenze
   (`TeamUser`, `Membership`) secondo il flusso esposto dall'ospite.
3. Revoca inviti pendenti non più validi e rimuovi appartenenze
   obsolete: i permessi derivati devono sparire con esse.

### OAuth e login social
1. Per le API, gestisci client e token Laravel Passport secondo
   `config/passport.php`; non condividere mai segreti client.
2. Per il login social verifica provider abilitati
   (`SocialProvider`, `SsoProvider`, `config/socialite.php`).
3. In caso di compromissione, revoca token/dispositivi (`Device`)
   e forza il reset password (`PasswordReset`) dell'utente.

### Configurazioni collegate
`config/passport.php`, `config/socialite.php`,
`config/password.php` e retention dei dati sono dichiarate nel
README verificato: modificarle è attività da sviluppatore/ospite,
non da pannello, salvo quanto l'ospite espone.

## Cosa non puoi fare

- Non configuri domini/isolamento per organizzazione: è Tenant.
  I modelli `Tenant`/`TenantUser` in User sono solo il lato
  appartenenza e vanno tenuti allineati con Tenant.
- Non gestisci il personale come dipendenti: è Employee.
- Non invii notifiche da User: passano da Notify.
- Non devi creare un ruolo «tutto permesso» senza decisione
  esplicita dell'ospite: vedi `superadmin.md`.

## Errori frequenti

- **Utente creato ma senza accesso**: manca ruolo/permesso o
  appartenenza al team giusto.
- **Permessi residui dopo rimozione dal team**: verifica
  `TeamUser`/`Membership` e ruoli diretti sull'utente.
- **Due anagrafiche Tenant divergenti**: `Tenant`/`TenantUser` in
  User non allineati con il modulo Tenant.
- **Token OAuth esposto**: revoca subito client/token Passport e
  ruota il segreto; non incollarlo in ticket o chat.
- **Login social duplicato**: collega `SocialiteUser` all'account
  esistente invece di crearne un secondo.
- **Policy non trovate**: `app/Policies` assente; prima di cercare
  un bug di autorizzazione, individua dove l'ospite registra le
  policy.

## Screenshot da catturare

Pannello Filament: elenco utenti, scheda utente con
dispositivi/log, ruoli/permessi, team/inviti, client OAuth (segreti
oscurati) — ruolo admin, dati fittizi. Nessuno screenshot verificato
in repo in questo passaggio.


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

