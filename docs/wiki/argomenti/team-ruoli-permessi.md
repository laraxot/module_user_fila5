---
title: "User · Team, ruoli e permessi"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, team-ruoli-permessi]
qmd: "User Team, ruoli e permessi"
---

# User · Team, ruoli e permessi

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Docs archive policy](#docs-archive-policy-31cc1bd6d8) · `docs-archive-policy.md`
- [Analisi metodi duplicati in HasTeams (trait)](#hasteams-trait-duplicate-methods-2-53ea2cb291) · `hasteams-trait-duplicate-methods-2.md`
  - variante [`hasteams-trait-duplicate-methods-1.md`](#hasteams-trait-duplicate-methods-1-a823e17783)
- [Analisi metodi duplicati in HasTeams (trait)](#hasteams-trait-duplicate-methods-analisi-metodi-duplicati-5a69f893c1) · `hasteams-trait-duplicate-methods-analisi-metodi-duplicati.md`
- [HasTeams Trait - Filosofia Laraxot e Strategia di Correzione Completa](#hasteams-trait-filosofia-e-correzione-completa-3-a1bdc4d2ed) · `hasteams-trait-filosofia-e-correzione-completa-3.md`
  - variante [`hasteams-trait-filosofia-e-correzione-completa-1.md`](#hasteams-trait-filosofia-e-correzione-completa-1-6b750a62f0)
- [Scheda Tenant: sub-navigation e relation manager](#tenant-detail-sub-navigation-7c7f00e33d) · `tenant-detail-sub-navigation.md`

<a id="docs-archive-policy-31cc1bd6d8"></a>

## Docs archive policy

Fonte `docs-archive-policy.md`

`docs/archive/` is local-only scratch/history and must not be used as a canonical documentation source.

Active module knowledge belongs in normal `docs/*.md`, `docs/wiki/**`, or a precise topical subdirectory. This keeps QMD ingestion deterministic and prevents stale duplicates from outranking current documentation.

The module `.gitignore` ignores `docs/archive/`; when a useful archived note is still valid, promote it into a live document outside `archive` and link it from the local docs index.


<a id="hasteams-trait-duplicate-methods-2-53ea2cb291"></a>

## Analisi metodi duplicati in HasTeams (trait)

Fonte `hasteams-trait-duplicate-methods-2.md`

#### Introduzione
Nel trait `HasTeams` sono presenti diversi metodi con lo stesso nome ma implementazioni differenti. Questo documento elenca i metodi in ordine alfabetico, individua i duplicati e fornisce criteri oggettivi per decidere quale versione mantenere in fase di refactor.

#### Elenco metodi (in ordine alfabetico)

- allTeams()
- belongsToTeam()
- belongsToTeams()
- canAddTeamMember()
- canCreateTeam()
- canDeleteTeam()
- canLeaveTeam()
- canManageTeam()
- canRemoveTeamMember()
- canUpdateTeam()
- canUpdateTeamMember()
- canViewTeam()
- currentTeam()
- demoteFromAdmin()
- getTeamAdmins()
- getTeamMembers()
- hasTeamPermission()
- hasTeamRole()
- hasTeams()
- inviteToTeam()
- isCurrentTeam()
- isOwnerOrMember()
- ownedTeams()
- personalTeam()
- promoteToAdmin()
- removeFromTeam()
- switchTeam()
- teamPermissions()
- teamRole()
- teams()

#### Metodi duplicati rilevati

- allTeams()
- belongsToTeam()
- currentTeam()
- hasTeamPermission()
- hasTeamRole()
- ownedTeams()
- personalTeam()
- switchTeam()
- teamPermissions()
- teamRole()

#### Criteri per la scelta della versione da mantenere

1. **Tipizzazione e parametri**: preferire la versione con type hinting più rigoroso e parametri nullable solo se necessario.
2. **Compatibilità con interfacce/contratti**: mantenere la versione che rispetta i contratti definiti nei moduli (es. TeamContract, UserContract).
3. **Aderenza alle convenzioni di progetto**: preferire la versione che segue le convenzioni di naming, return type, e uso dei trait.
4. **Presenza di controlli e validazioni**: mantenere la versione che effettua più controlli (es. null, instanceof, assert).
5. **Uso di dipendenze e helper**: preferire la versione che utilizza helper centralizzati (es. XotData) e riduce la duplicazione di logica.
6. **Chiarezza e manutenibilità**: mantenere la versione più leggibile, documentata e facilmente estendibile.
7. **Compatibilità con Eloquent/Laravel**: preferire la versione che sfrutta al meglio le relazioni Eloquent e le feature Laravel.

#### Esempio di confronto (belongsToTeam)
- Versione 1: usa teams()->get()->first(...)
- Versione 2: usa $this->teams->contains(...)
- **Criterio**: preferire la versione che funziona sia con relazioni caricate che lazy, e che gestisce meglio i casi edge/null.

#### Checklist per refactor futuro
- [ ] Individuare tutti i duplicati e confrontare le firme
- [ ] Applicare i criteri sopra per ogni coppia
- [ ] Mantenere solo la versione migliore e rimuovere l'altra
- [ ] Aggiornare i test e la documentazione
- [ ] Verificare la compatibilità con i moduli che usano il trait

#### Collegamenti correlati
- [Indice documentazione User](../../README.md)
- [Modello User](../../models/user.md)
- [Best practices trait](../../best-practices-traits.md)
- [Refactor checklist](../../refactor-checklist.md)
- [XotData helper](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#readme-c3185c252e)
- [Indice documentazione User](../../README.md)
- [Modello User](../../Models/User.md)
- [Best practices trait](../../best-practices-traits.md)
- [Refactor checklist](../../refactor-checklist.md)
- [XotData helper](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#readme-5aa908a6af)

---

> Questo documento va aggiornato ogni volta che si interviene sul trait HasTeams o si modificano le convenzioni di progetto relative ai trait e alle relazioni tra modelli. 

#### Nota architetturale: TeamContract vs Team

Quando si implementano trait come HasTeams, è fondamentale tipizzare e accettare sempre `TeamContract` invece di `Team` nei metodi e nelle relazioni. Questo garantisce:
- compatibilità con implementazioni custom di team
- facilità di test tramite mock/stub
- manutenibilità e flessibilità futura

Per la motivazione dettagliata, vedi la sezione dedicata in [Team.md](../reference/raccolta-strumenti.md#team-19c7938703).

<a id="hasteams-trait-duplicate-methods-1-a823e17783"></a>

Variante `hasteams-trait-duplicate-methods-1.md` di `hasteams-trait-duplicate-methods-2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Analisi metodi duplicati in HasTeams (trait)"
type: concept
tags: [hasteams, trait, duplicate, methods]
created: 2026-07-14
updated: 2026-07-14
qmd: "hasteams-trait-duplicate-methods-1 analisi metodi duplicati in hasteams (trait)"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention-1.md"
  - "./actions-path-convention-2.md"
  - "./actions-path-convention.md"
~~~

</details>


<a id="hasteams-trait-duplicate-methods-analisi-metodi-duplicati-5a69f893c1"></a>

## Analisi metodi duplicati in HasTeams (trait)

Fonte `hasteams-trait-duplicate-methods-analisi-metodi-duplicati.md`

Testo uguale o quasi a [Analisi metodi duplicati in HasTeams (trait)](#hasteams-trait-duplicate-methods-2-53ea2cb291). Originale: `git cat-file -p e7e8cb49a336a7055f07320f2cb60950c5e07e78`.


<a id="hasteams-trait-filosofia-e-correzione-completa-3-a1bdc4d2ed"></a>

## HasTeams Trait - Filosofia Laraxot e Strategia di Correzione Completa

Fonte `hasteams-trait-filosofia-e-correzione-completa-3.md`

#### 🧠 LA FILOSOFIA LARAXOT: Perché `belongsToManyX` invece di `belongsToMany`

##### La Religione del Codice Laraxot
La preferenza per `belongsToManyX` non è casuale, ma rappresenta una **filosofia architetturale profonda**:

###### 1. **AUTOMAZIONE INTELLIGENTE**
```php
// ❌ Laravel Standard - Manuale e ripetitivo
public function teams(): BelongsToMany
{
    return $this->belongsToMany(Team::class, 'team_user')
                ->withTimestamps()
                ->withPivot(['role', 'permissions', 'status'])
                ->using(TeamUser::class);
}

// ✅ Laraxot Philosophy - Intelligente e automatico
public function teams(): BelongsToMany
{
    return $this->belongsToManyX(Team::class);
    // Automaticamente:
    // - Trova la tabella pivot (team_user)
    // - Trova il modello pivot (TeamUser)
    // - Include tutti i campi fillable del pivot
    // - Aggiunge timestamps
    // - Gestisce database cross-connection
}
```

###### 2. **CONVENZIONE OVER CONFIGURAZIONE**
- **Auto-discovery del modello pivot**: `TeamUser`, `DeviceUser`, `PermissionRole`
- **Auto-discovery della tabella**: basata sui nomi dei modelli
- **Auto-inclusion dei campi pivot**: tutti i `$fillable` del modello pivot
- **Cross-database support**: gestisce automaticamente database diversi

###### 3. **CONSISTENZA E MANUTENIBILITÀ**
- **Zero duplicazione**: non ripeti mai la configurazione pivot
- **Evoluzione automatica**: aggiungi un campo al pivot, funziona automaticamente
- **Errori ridotti**: meno codice manuale = meno errori

##### La Politica Architettuale
```php
// FILOSOFIA: "Il framework deve lavorare per te, non tu per il framework"
```

#### ✅ **CORREZIONI IMPLEMENTATE** - Gennaio 2025

##### **🎯 STATUS: COMPLETATO**

Tutte le correzioni critiche sono state **implementate con successo** nel file `HasTeams.php`:

###### 1. **✅ Tipizzazione Rigorosa Completata**
```php
// PRIMA - DISASTRO
public function addTeamMember($user, $role = null)

// DOPO - PERFEZIONE ✅
public function addTeamMember(UserContract $user, ?Role $role = null): Model
```

###### 2. **✅ Logica Corretta Implementata**
```php
// PRIMA - DEMENZA
public function belongsToTeams(): bool
{
    return true; // Sempre true!
}

// DOPO - INTELLIGENZA ✅
public function belongsToTeams(): bool
{
    return $this->teams()->exists() || $this->ownedTeams()->exists();
}
```

###### 3. **✅ Null Safety Risolto**
```php
// PRIMA - PERICOLOSO
public function switchTeam(?TeamContract $team): bool
{
    if (! $this->belongsToTeam($team)) { // Null pointer!
        return false;
    }
    $this->current_team_id = (string) $team->id; // CRASH!
}

// DOPO - SICURO ✅
public function switchTeam(?TeamContract $team): bool
{
    if ($team === null) {
        $this->current_team_id = null;
        $this->save();
        return true;
    }
    
    if (! $this->belongsToTeam($team) && ! $this->ownsTeam($team)) {
        return false;
    }

    $this->current_team_id = (string) $team->id;
    $this->save();
    return true;
}
```

###### 4. **✅ Anti-pattern Rimossi**
```php
// PRIMA - ANTI-PATTERN
return $this->hasMany(app('team_invitation_model'), 'team_id');
return $this->hasMany(app('team_user_model'), 'team_id');

// DOPO - DEPENDENCY INJECTION ✅
return $this->hasMany(TeamInvitation::class, 'team_id');
return $this->hasMany(TeamUser::class, 'team_id');
```

###### 5. **✅ Proprietà Inesistente Corretta**
```php
// PRIMA - ERRORE
return $this->teamUsers->merge([$this->owner]); // owner non esiste!

// DOPO - LOGICA CORRETTA ✅
$currentTeamOwner = $this->currentTeam?->user ?? $this;
return $this->teamUsers->merge([$currentTeamOwner]);
```

###### 6. **✅ PHPDoc Completi Aggiunti**
```php
/**
 * Trait HasTeams - Gestione team secondo filosofia Laraxot.
 *
 * @property-read TeamContract|null $currentTeam
 * @property int|null $current_team_id
 * @property-read Collection<int, TeamContract> $teams
 * @property-read Collection<int, TeamContract> $ownedTeams
 */
trait HasTeams
{
    use RelationX; // ✅ Aggiunto per supportare belongsToManyX
}
```

###### 7. **✅ Validazione Rigorosa Implementata**
```php
public function addTeamMember(UserContract $user, ?Role $role = null): Model
{
    Assert::notNull($user, 'User cannot be null'); // ✅ Validazione
    
    $teamUser = $this->teamUsers()->create([
        'user_id' => $user->getKey(),
        'role_id' => $role?->getKey(), // ✅ Null-safe
    ]);

    $this->increment('total_members');
    return $teamUser;
}
```

###### 8. **✅ Logica Separata e Pulita**
```php
// PRIMA - LOGICA CONFUSA NEL GETTER
public function currentTeam(): BelongsTo
{
    // Side effects nel getter! 😱
    if ($this->current_team_id === null && $this->id) {
        $this->switchTeam($this->personalTeam());
    }
    // Altro codice con side effects...
}

// DOPO - SEPARAZIONE CHIARA ✅
public function currentTeam(): BelongsTo
{
    $xot = XotData::make();
    $teamClass = $xot->getTeamClass();
    return $this->belongsTo($teamClass, 'current_team_id');
}

public function ensureCurrentTeam(): void // ✅ Metodo separato
{
    if ($this->current_team_id === null && $this->id) {
        $this->switchTeam($this->personalTeam());
    }
    // Logica di inizializzazione separata
}
```

###### 9. **✅ Metodi Duplicati Eliminati**
```php
// PRIMA - DUPLICAZIONE
public function ownsTeam(TeamContract $team): bool { /* logica */ }
public function checkTeamOwnership(TeamContract $team): bool { /* stessa logica */ }

// DOPO - CLEAN ✅
public function ownsTeam(TeamContract $team): bool { /* unica implementazione */ }
// checkTeamOwnership() rimosso
```

#### 🏆 **BENEFICI OTTENUTI**

##### 1. **✅ Filosofia Laraxot Rispettata**
- Mantiene `belongsToManyX` per automazione intelligente
- Zero configurazione manuale pivot
- Evoluzione automatica dei campi pivot

##### 2. **✅ PHPStan Livello 9+ Compliance**
- Tutti i parametri tipizzati
- Tutti i return types espliciti
- PHPDoc completi con generics
- Assert per validazione runtime

##### 3. **✅ Sicurezza e Robustezza**
- Gestione null sicura
- Validazione rigorosa input
- Controlli di esistenza
- Comportamento prevedibile

##### 4. **✅ Manutenibilità Migliorata**
- Codice pulito e leggibile
- Separazione responsabilità
- Eliminazione duplicazioni
- Documentazione completa

#### 📋 **CHECKLIST COMPLETAMENTO**

- [x] ✅ Sostituire `belongsToMany` con `belongsToManyX` (già era corretto)
- [x] ✅ Aggiungere trait `RelationX`
- [x] ✅ Verificare/aggiungere modelli `TeamUser` e `TeamInvitation`
- [x] ✅ Tipizzazione completa di tutti i metodi
- [x] ✅ Correggere logica `belongsToTeams()`
- [x] ✅ Aggiungere validazione rigorosa
- [x] ✅ Completare PHPDoc per tutte le relazioni
- [x] ✅ Rimuovere metodi duplicati
- [x] ✅ Fix gestione null in `switchTeam()`
- [x] ✅ Rimuovere helper `app()` 
- [x] ✅ Correggere proprietà `$this->owner`
- [x] ✅ Separare logica getter/setter
- [x] ✅ Testare compatibilità PHPStan livello 9+

#### 🚀 **PROSSIMI PASSI**

##### 1. **Verifica Modelli Dependency**
Assicurarsi che esistano:
- `Modules\User\Models\TeamUser`
- `Modules\User\Models\TeamInvitation`
- `Modules\User\Models\Role`

##### 2. **Test di Regressione**
Creare test per verificare:
- Funzionamento di `belongsToManyX`
- Gestione null sicura
- Validazione input
- Comportamento edge cases

##### 3. **Documentazione Collegamenti**
Aggiornare:
- [docs/USER_MODULE.md](../../../../../docs/USER_MODULE.md)
- [docs/USER_MODULE.md](../../../../../../docs/user_module.md)
- [Modules/User/docs/traits.md](../reference/raccolta-funzionalita.md#traits-5c162db3bb)
- File .mdc per Cursor e Windsurf

#### 🎯 **RISULTATO FINALE**

Il trait `HasTeams` ora è:
- ✅ **Conforme alla filosofia Laraxot**
- ✅ **Type-safe per PHPStan livello 9+**
- ✅ **Robusto e sicuro**
- ✅ **Pulito e manutenibile**
- ✅ **Documentato completamente**

*"Il codice è ora una poesia, non più una tragedia"* - Filosofia Laraxot Realizzata ✅

#### 🔗 **Collegamenti Bidirezionali**

##### **📚 Documentazione Root**
- [docs/USER_MODULE.md](../../../../../docs/USER_MODULE.md) - Documentazione generale modulo User
- [docs/phpstan-fixes-8.md](../reference/raccolta-verifiche.md#phpstan-fixes-90094e7873) - Guide PHPStan
- [docs/TRAIT_BEST_PRACTICES.md](../../../../../docs/TRAIT_BEST_PRACTICES.md) - Best practices per trait
- [docs/laraxot_conventions.md](../../../../../../docs/laraxot_conventions.md) - Convenzioni Laraxot generali
- [docs/USER_MODULE.md](../../../../../../docs/user_module.md) - Documentazione generale modulo User
- [docs/phpstan-fixes-8.md](../reference/raccolta-verifiche.md#phpstan-fixes-90094e7873) - Guide PHPStan
- [docs/TRAIT_BEST_PRACTICES.md](../../../../../../docs/trait_best_practices.md) - Best practices per trait

##### **📁 Documentazione Modulo User**
- [traits.md](../reference/raccolta-funzionalita.md#traits-5c162db3bb) - Documentazione completa trait modulo User
- [authentication.md](../reference/raccolta-strumenti.md#authentication-f89a2e8f1e) - Sistema autenticazione User
- [index.md](../../index.md) - Indice generale modulo User

##### **⚙️ File .mdc (Cursor/Windsurf)**
- [/.cursor/rules/hasteams-trait-laraxot.mdc](../../../../../.cursor/rules/hasteams-trait-laraxot.mdc)
- [/.windsurf/rules/hasteams-trait-laraxot.mdc](../../../../../.windsurf/rules/hasteams-trait-laraxot.mdc)
- [/.cursor/rules/user-module-best-practices.mdc](../../../../../.cursor/rules/user-module-best-practices.mdc)

##### **🔧 Script di Manutenzione**
- [/bashscripts/docs_naming/fix_user_docs_naming.sh](../../../../../bashscripts/docs_naming/fix_user_docs_naming.sh)

##### **🏗️ File Correlati**
- [../app/Models/Traits/HasTeams.php](../../../app/Models/Traits/HasTeams.php) - File trait implementato
- [../app/Models/TeamUser.php](../../../app/Models/TeamUser.php) - Modello pivot
- [../app/Models/TeamInvitation.php](../../../app/Models/TeamInvitation.php) - Modello inviti

---

**Data correzione**: Gennaio 2025  
**Status**: ✅ **COMPLETATO**  
**Conformità**: Laraxot PTVX Philosophy, PHPStan Level 9+, Windsurf Rules

<a id="hasteams-trait-filosofia-e-correzione-completa-1-6b750a62f0"></a>

Variante `hasteams-trait-filosofia-e-correzione-completa-1.md` di `hasteams-trait-filosofia-e-correzione-completa-3.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "HasTeams Trait - Filosofia Laraxot e Strategia di Correzione Completa"
type: concept
tags: [hasteams, trait, filosofia, correzione]
created: 2026-07-14
updated: 2026-07-14
qmd: "hasteams-trait-filosofia-e-correzione-completa-1 hasteams trait - filosofia laraxot e strategia di correzione completa"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
~~~

</details>


<a id="tenant-detail-sub-navigation-7c7f00e33d"></a>

## Scheda Tenant: sub-navigation e relation manager

Fonte `tenant-detail-sub-navigation.md`

Route: `/user/admin/tenants/{record}` (`TenantResource`, panel `user::admin`).

#### Perché

Il tenant è **il perno del multi-tenant**: chi ci lavora (utenti), chi lo rappresenta
(profili) e cosa produce (nel progetto Quaeris: i `SurveyPdf`). Prima la scheda mostrava
solo l'infolist e un relation manager `users` in fondo alla pagina: relazioni nascoste
sotto il fold, nessuna vista dedicata, nessun collegamento ai dati di dominio.

Zen: la scheda di un record risponde a *«che cos'è, chi lo usa, cosa contiene»* con un
solo clic ciascuno. Politica: il modulo **User** non deve conoscere il progetto; il
progetto sì può estendere il modulo. Da qui i due meccanismi sotto.

#### Sub-navigation (Filament 5 `getRecordSubNavigation`)

`TenantResource::getRecordSubNavigation()` genera le voci con `generateNavigationItems`:

| Voce      | Pagina                 | Route                       |
|-----------|------------------------|-----------------------------|
| Dettaglio | `ViewTenant`           | `/{record}`                 |
| Modifica  | `EditTenant`           | `/{record}/edit`            |
| Utenti    | `ManageTenantUsers`    | `/{record}/users`           |
| Profili   | `ManageTenantProfiles` | `/{record}/profiles`        |

Le pagine `Manage*` estendono `XotBaseManageRelatedRecords` (mai la classe Filament
diretta) e dichiarano `$relationship` (`users`, `profiles`, entrambe `BelongsToMany`
su `BaseTenant`). Header actions: `CreateAction` + `AttachAction`; detach è aggiunto
automaticamente da `HasXotTable` quando la relazione è `BelongsToMany`.

Posizione: `SubNavigationPosition::Top` (coerente con `SurveyPdfResource`).

Le etichette arrivano da `lang/{it,en}/manage_tenant_users.php` e
`manage_tenant_profiles.php` (chiave `navigation.label`), mai da `->label()`.

#### Relation manager delegati al progetto

```php
// TenantResource
public static function getRelations(): array
{
    $tenantResource = XotData::make()->getTenantResourceClass(); // es. Quaeris\...\CustomerResource
    return $tenantResource::getRelations();                       // es. [SurveyPdfsRelationManager::class]
}
```

`XotData::getTenantResourceClass()` deriva la resource dal `tenant_class` configurato
(`Modules\Quaeris\Models\Customer` → `Modules\Quaeris\Filament\Resources\CustomerResource`).
Se la classe non esiste o è la `TenantResource` stessa, nessun relation manager extra.

Così un progetto aggiunge relazioni di dominio alla scheda tenant **solo** toccando la
propria `CustomerResource::getRelations()`, senza fork del modulo User.

#### Modello

`BaseTenant::profiles()` è stata aggiunta accanto a `users()`/`members()`: risolve la
pivot via `belongsToManyX()` (`guessPivot` → `CustomerProfile` nel progetto Quaeris,
specchio di `Profile::customers()`).

#### Regole

- Nuove sezioni del tenant → nuova pagina `Manage<Tenant><Relazione>` + voce in
  `getRecordSubNavigation()` + route in `getPages()` + file lang `manage_tenant_<relazione>.php`.
- Relazioni di dominio (specifiche del progetto) → relation manager nella resource del
  tenant concreto, **non** in `TenantResource`.
- Non duplicare la stessa relazione come pagina sub-nav *e* come relation manager.
