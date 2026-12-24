# Manuale superadmin — User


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


## Scopo — dichiarazione esplicita

**In questo modulo, sulle evidenze lette, un tipo di utente
«superadmin» non risulta esistere come figura propria**: il README
verificato e le letture reali mostrano `Role` e `Permission`
generici e un pannello Filament di gestione, ma nessun ruolo
nominato superadmin, nessun pannello separato e `app/Policies`
assente. Perciò questo manuale non descrive operazioni di un
superadmin di User: descrive cosa succede se l'applicazione ospite
definisce un ruolo con tutti i permessi, e cosa va verificato prima
di affermare che esista.

## Accesso

Nessun accesso separato provato. Se l'ospite crea un ruolo con tutti
i `Permission`, chi lo detiene accede come un admin
(vedi `admin.md`) ma senza limiti di permesso: è una scelta
dell'ospite, da documentare nella sua configurazione/seed dei ruoli,
non in User finché il codice non la dichiara.

## Operazioni passo passo (solo se l'ospite lo definisce)

1. Verifica nel seed/config dell'ospite nome esatto del ruolo e
   permessi assegnati; senza questa evidenza non chiamarlo
   superadmin nei manuali.
2. Assegnalo a pochissimi account nominativi, mai condivisi.
3. Registra ogni assegnazione/revoca e controlla
   `AuthenticationLog` e `Device` di quegli account.
4. Per OAuth Passport e provider social (`config/passport.php`,
   `config/socialite.php`) applica le stesse cautele di `admin.md`,
   con revoca immediata in caso di esposizione.

## Cosa non può fare (anche con tutti i permessi)

- Non sostituisce Tenant (isolamento/domini) né Employee
  (personale): restano moduli distinti.
- Non deve bypassare Notify per le comunicazioni né leggere o
  condividere segreti (client OAuth, password, token) in chiaro.
- Non rende vere funzionalità non presenti nel codice: se una
  Resource/Page non esiste in `app/Filament/`, nessun ruolo la crea.

## Errori frequenti

- **Assumere che il superadmin esista**: va provato in seed/config;
  qui non è provato.
- **Ruolo tutto-permesso assegnato per comodità**: viola il minimo
  privilegio; preferire ruoli mirati (`Role`/`Permission`).
- **Account superadmin condiviso**: impossibile attribuire azioni
  nei log; usare account nominativi.
- **Confondere admin ospite e superadmin modulo**: documentare
  sempre in quale dei due livelli vive il ruolo.

## Screenshot da catturare

Nessuno finché la figura non è provata. Se l'ospite la definisce:
schermata ruoli con il ruolo evidenziato e permessi assegnati —
ruolo detentore, dati fittizi, segreti oscurati.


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

