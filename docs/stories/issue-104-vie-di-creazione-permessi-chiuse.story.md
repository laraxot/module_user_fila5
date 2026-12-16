---
document_type: story
updated: 2026-12-16
title: "Issue 104: vie di creazione dei permessi chiuse, catalogo deterministico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
status: in-progress
date: 2026-12-16
module: User
completion: 78%
---

# #104 — Minimo privilegio: catalogo permessi deterministico (2026-12-16)

Base: `laraxot/dev` 75ec814080, worktree swarm-104. Criteri gara art.6/8.1:
minimo privilegio e segregazione totale anche admin/API/export (segregazione
cross-gestore resta #72/#163; qui nessuna concessione nuova, quindi nessun
allargamento di accesso).

## Analyst — stato misurato su dev

- Autocreazione gia' spenta di default: `HasSpatiePermission` nega e logga,
  creazione solo con `permission.auto_create_missing=true` (ADR User 0008).
- Catalogo dichiarato in `PermissionSeeder`, guardia drift verde sui nomi
  `hasPermissionToOrCreate` letterali.
- Buchi trovati misurando, non noti all'issue:
  1. `PermissionsSeeder` (plurale, non chiamato dall'orchestratore) ricreava
     `*_doctors` e il ruolo `moderator` con concessioni.
  2. `UserSeeder` creava un secondo catalogo (30 permessi tipo `manage users`,
     `impersonate users`) e ruoli `system-admin`/`moderator`/`user` con
     concessioni, fuori da ogni matrice.
  3. `UserMassSeeder` creava 14 permessi e ruoli `system-architect`,
     `data-analyst` (con `view-financial-data`), `billing-manager`,
     `integration-specialist` con concessioni.
  4. Controlli `hasPermissionTo()` semplici fuori dalle policy generate non
     erano nel catalogo: `create team` (HasTeams), `log.viewAny`
     (AuthorizeLogAccessAction), `log.view` (Xot LogPolicy). Senza riga nel
     catalogo: `PermissionDoesNotExist` per i non super-admin e permesso non
     assegnabile dall'editor dei ruoli.
  5. `customer.export-data` (#164) controllato via costante
     `CustomerPolicy::EXPORT_DATA_PERMISSION`: la guardia letterale era rossa
     su dev (174/175) e il nome non era nel catalogo, quindi non assegnabile.
  6. Debito misurato e non toccato: 674 nomi distinti con `hasPermissionTo()`
     semplice in `Modules/*/app`, 668 assenti dal seeder, quasi tutti policy
     generate dei moduli condivisi (Limesurvey 357, Xot 73, Geo 77, ...).
     Seminarli in blocco dichiarerebbe un catalogo mai deciso: resta decisione.

## Dev — implementato

- Cancellato `PermissionsSeeder.php`.
- `UserSeeder`: rimossa `seedSystemRolesAndPermissions()` (restano i team).
- `UserMassSeeder`: rimossa `createAdvancedRolesAndPermissions()` (resta la
  massa dati). Nessuno dei due e' chiamato da `UserDatabaseSeeder`.
- `PermissionSeeder`: dichiarati `create team`, `log.view`, `log.viewAny`,
  `customer.export-data`. Seminarli non concede niente a nessuno.
- Guardia `Issue104PermissionCatalogDriftTest` estesa (6 casi):
  - risolve `self::COSTANTE` nella stessa classe come nome deterministico;
  - `hasPermissionTo()` semplice fuori da `Models/Policies/` deve stare nel
    catalogo (commenti rimossi via tokenizer: un docblock non e' un controllo);
  - i seeder creano permessi solo da `PermissionSeeder` e `RoleMatrixSeeder`
    (matrice Quaeris #120).

## QA — verifiche eseguite davvero

- Pest drift: **6 passed** (11 assertions). Rosso provato: seeder temporaneo
  creatore di permessi fa fallire la guardia (poi rimosso).
- Pest collegati: RolesSeederTest 2 passed; SeedersWithoutConsoleTest 1 rosso
  **preesistente su dev** (il commento in `RolesSeeder.php` contiene la parola
  `moderator`, file non toccato qui, corsia #120).
- `php -l` sui 4 file toccati: OK. Pint: PASS 4 file. PHPStan (config repo,
  nessun `--level`): nessun errore sui 4 file.
- Non eseguiti: Pest pannello/DB, lancio seeder in produzione, matrice in
  produzione. Vendor via `cp -al`, `.env.testing` locale gitignored, scaffold
  `laravel/tests/Pest.php` locale rimosso prima del commit.

## PM — completamento 70% (7/10)

Fatti: catalogo dichiarato; guardia drift (letterali+costanti+plain+seeder);
autocreazione spenta fail-closed; comando matrice sola lettura; `*_doctors`
rimossi ovunque; cataloghi duplicati con concessioni rimossi; controlli
plain/costante assegnabili.

Residui, con proprietario:
1. **Decisione ruoli capitolato** (responsabile offerta): gestore=
   `quaeris::admin`, rilevatore=`quaeris::operator` da confermare; lettore
   (solo viewAny/view/dashboard/xlsExport) da aggiungere a `role-matrix.php`;
   supervisore da definire (tocca benchmarking #80). Collegata a #120 (70%).
2. **Produzione** (chi ha accesso): `db:seed --class=PermissionSeeder`, poi
   `user:permission-matrix --csv` per allegato offerta e censimento bypass
   (`super-admin`, `{modulo}::admin` nominativi e ristretti).
3. **Catalogo policy generate**: decidere i 668 nomi o sostituire a ondate
   `hasPermissionToOrCreate` (207 occorrenze grep inclusi test) ora che il
   trait e' fail-closed e il catalogo esiste.

— Rat-Man 🐀

## Secondo giro swarm 2026-12-16 (104b) — QA avversaria escalation

Base `laraxot/dev` 6703d4ca93, worktree swarm-104b. Buchi trovati attaccando le
vie di concessione rimaste, tutti provati rossi prima del fix:

1. **`PermissionPolicy` concedeva create/update/delete a ogni autenticato**
   (a differenza di `RolePolicy`, gia' chiusa): creare/rinominare/cancellare voci
   del catalogo fuori matrice, concedendo o togliendo accessi. Ora mutazioni
   negate; super-admin e `user::admin` passano da `XotBasePolicy::before()`.
2. **`EditRole::afterSave()` azzerava i permessi del ruolo a ogni salvataggio**
   (il `RoleForm` non ha campi permesso, sincronizzava l'insieme vuoto) e le
   chiavi form con `_` diventavano permessi creati con `firstOrCreate` fuori
   catalogo. Tolti creazione/sync da `EditRole`/`CreateRole`: i ruoli nascono
   senza permessi, le concessioni stanno in matrice/relazioni. Guardia drift
   stretta: in `app/` crea permessi solo `HasSpatiePermission` (con
   `auto_create_missing` acceso).
3. **`TeamPermissionPolicy` vuota**: metodi mancanti = Filament consente.
   Assegnazioni permessi di team ora negate fuori da super-admin/`user::admin`.
   Restano altre 11 policy vuote in User (profilo, tenant-user, oauth-client,
   ...): pannelli di modulo riservati a `{modulo}::admin`/super-admin, ma la
   chiusura sistematica e' decisione/matrice, non questo giro.

Verifica: Pest mirati 22 passati (79 asserzioni) + PoliciesTest/UserPolicyBehavior
21 passati; rosso provato su PermissionPolicy, TeamPermissionPolicy e guardia
drift. `php -l`, Pint e PHPStan puliti sui 10 file PHP toccati. Non rieseguiti i
test DB su MySQL condiviso (`PermissionTest`: duplicati da DB di test condiviso
tra swarm, non toccato da questo diff).

Completamento **78%**: vie di creazione/concessione fuori matrice chiuse anche
in UI/policy. Residui invariati: decisione ruoli capitolato (#120, matrice
15/16), produzione (seed + matrice CSV + censimento bypass), catalogo delle
~668 policy generate da decidere.
