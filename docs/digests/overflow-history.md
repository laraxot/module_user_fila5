---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 211 file oltre target 100.

### `BMAD-SECOND-BRAIN.md` — BMAD + Second Brain — Fix Log

# BMAD + Second Brain — Fix Log

## Diagnosi
- `main_module=''` → `XotData::getProfileClass()` falliva (`InvalidArgumentException`)
- `IsProfileTrait.php`: duplicato `use UserContract`
- `BaseProfile.php`: `id` UUID mancante (`PDOException` 1364)
- PHPStan: 309 `class.notFound` (mancanti `User`/`Profile` nei test, Riferimenti `<nome progetto>`)

## Fix applicati (SSoT)
- `Modules\Xot\Contracts\UserContract` / `ProfileContract`
- `XotData.php:31` → `main_module = 'User'`
- `IsProfileTrait.php`: rimosso duplicato
- `Profile.php:50` → `@property-read UserContract|null $user`
- `BaseProfile.php`: `$incrementing=false`, `$keyType='string'`, UUID `booted()`
- Gdpr actions: `UserContract $user` (nessun modello concreto in public type-hints)

## Docs aggiornati
- `Modules/User/docs/` → SSoT contra

### `BMAD-SESSION.md` — BMAD + Second Brain — Session Summary (2026-09-04)

# BMAD + Second Brain — Session Summary (2026-09-04)

## Bootstrap
- Repo: `/var/www/_bases/base_restaurant_fila5/laravel`
- Stack: Laravel 13.30.1 + PHP 8.4 + MariaDB 10.11
- Moduli attivi: User, Gdpr, Xot, Activity, Cms, Geo, UI, Restaurant
- SSoT contratti: `Modules\Xot\Contracts\UserContract`, `ProfileContract`

## Diagnose
- PHPStan 485 errori: 309 `class.notFound` (test `User`, `Profile`, `<nome progetto>`), duplicati import
- `XotData::getProfileClass()`: `main_module=''` → `InvalidArgumentException`
- `Profile.php`: `@property-read User|null $user` (non esistente)
- `IsProfileTrait.php`: `use UserContract` duplicato
- `BaseProfile.php`: `id` `char(36)` senza UUID in `booted()` → `PDOException` 1364
- DB `restaurant_user`: `profiles.id` UUID, senza default

## Fix (SSoT — mai concre

### `BUSINESS-LOGIC-DEEP-DIVE.md` — User Module - Business Logic Deep Dive

# User Module - Business Logic Deep Dive

## 🎯 Module Overview

Il modulo User è il foundation layer per l'authentication, authorization e multi-tenancy dell'intera applicazione. Gestisce utenti, ruoli, permessi, team e tenant con integrazione sociale OAuth.

## 🏗️ Core Architecture

### Authentication Layer
```
BaseUser (Authenticatable)
├── HasApiTokens (Passport)
├── MustVerifyEmail
├── HasFactory
├── Notifiable
├── HasRoles (Spatie)
├── HasPermissions (Spatie)
├── HasTeams (Custom)
├── HasMedia (Spatie)
└── HasTenants (Filament)

### `BUSINESS_LOGIC_ANALYSIS.md` — User Module - Business Logic Analysis

# User Module - Business Logic Analysis

## Overview
The User module provides comprehensive user management, authentication, authorization, and team-based access control for the <nome progetto> platform. It serves as the foundation for all user-related operations across the entire application.

## Business Purpose
- **Authentication**: Secure user authentication with multiple options
- **Authorization**: Role-based access control (RBAC) system
- **Team Management**: Team-based collaboration and access control
- **Multi-factor Authentication**: Enhanced security with 2FA
- **Social Login**: OAuth integration for ease of access
- **User Lifecycle**: Complete user lifecycle management

## Core Business Logic

### 1. User Authentication
**Purpose**: Secure user access with multiple authenticat

### `CODE-QUALITY-ANALYSIS.md` — Code Quality Analysis - User Module

# Code Quality Analysis - User Module

## 🚨 Critical Issues Identified

### 1. Authentication Performance Issues (HIGH)

#### OtherDeviceLogoutListener - N+1 Updates
**Location**: `Modules/User/app/Listeners/OtherDeviceLogoutListener.php:42`
**Problem**: Individual updates in loop causing 50+ queries
```php
// ❌ PROBLEMATIC CODE
foreach ($user->authentications()->whereLoginSuccessful(true)->whereNull('logout_at')->get() as $log) {
    if ($log->getKey() !== $authenticationLog->getKey()) {
        $log->update([
            'cleared_by_user' => true,
            'logout_at' => now(),
        ]); // 💀 INDIVIDUAL UPDATE QUERIES
    }
}
```

### `MODEL_INHERITANCE_FIXES.md` — Correzioni Ereditarietà Modelli - Modulo User

# Correzioni Ereditarietà Modelli - Modulo User

## Data Implementazione
15 Ottobre 2025

## Obiettivo
Correggere tutti i modelli del modulo User che estendevano direttamente `Illuminate\Database\Eloquent\Model` per farli estendere le classi base corrette del modulo.

## Modelli Corretti

### 1. Tenant.php
**Prima:**
```php
class Tenant extends Model
```

**Dopo:**
```php
class Tenant extends BaseModel
```

### `PANDOC-GUIDE.md` — Pandoc Documentation Generation


# Pandoc Documentation Generation

This guide explains how to generate distributable documentation for this module using Pandoc.

## Installation

Pandoc is installed at `~/.local/bin/pandoc`. Verify:

```bash
pandoc --version
# pandoc 3.10.1
# Features: +server +lua
```

## Generate HTML

Convert markdown files to standalone HTML:

```bash

### `QUALITY-REPORT.md` — Quality Report — User


# Quality Report — User

Aggiornato: 2026-08-24. Rigenera con: `bashscripts/tools/quality-report.sh User`

| Metrica | Valore |
|---|---|
| File PHP (app/) | 664 |
| LOC app/ | 38321 |
| File test | 164 |
| LOC test | 20860 |
| Test/App LOC ratio | 54.4% |
| PHPStan (level max) |  |

## Come misurare la coverage Pest

```bash
cd laravel
XDEBUG_MODE=coverage php -d memory_limit=2G ./vendor/bin/pest Modules/User/tests \
  --coverage-text --colors=never

### `QUERY-OPTIMIZATION-ANALYSIS.md` — User Module - Query Optimization Analysis

# User Module - Query Optimization Analysis

## Overview
The User module has several critical performance issues related to authentication, authorization, and user management. As the foundation for all user operations, these inefficiencies cascade throughout the entire application.

## Critical Query Issues Identified

### 1. Authentication Log Processing (CRITICAL IMPACT)

**File**: `Modules/User/app/Listeners/OtherDeviceLogoutListener.php:42`
**Current Implementation**:
```php
foreach ($user->authentications()->whereLoginSuccessful(true)->whereNull('logout_at')->get() as $log) {
    if ($log->getKey() !== $authenticationLog->getKey()) {
        $log->update([
            'cleared_by_user' => true,
            'logout_at' => now(),
        ]);
    }
}

### `SPATIE-PERMISSIONS-METHODS.md` — User Module - Spatie Permission Methods Reference

# User Module - Spatie Permission Methods Reference

## Overview

Il modulo User utilizza i package **Spatie Permission** che forniscono automaticamente tutti i metodi necessari per la gestione di ruoli e permessi tramite i trait:

- `Spatie\Permission\Traits\HasRoles`
- `Spatie\Permission\Traits\HasPermissions`

## ⚠️ IMPORTANTE: Non Duplicare i Metodi

**BaseUser NON deve sovrascrivere i metodi forniti dai trait Spatie** a meno che non sia necessario un comportamento personalizzato.

### Metodi Rimossi da BaseUser (2025-10-15)

I seguenti metodi sono stati rimossi perché **già forniti dai trait**:

```php
// ❌ RIMOSSO - Duplicato dal trait HasRoles
public function hasRole(...): bool

### `WIDGET-RENDERING-ANALYSIS.md` — 🔍 Analisi Rendering LoginWidget - Docs.Italia.it Style

# 🔍 Analisi Rendering LoginWidget - Docs.Italia.it Style

## 📋 Problema Analizzato

Il login dovrebbe apparire come in https://docs.italia.it/accounts/login/ - design pulito, professionale, conforme Bootstrap Italia.

### 🎯 Requisiti

1. **Design Conforme**: Seguire le linee guida Bootstrap Italia / Design Comuni
2. **Widget Filament 4**: Incorporare correttamente il widget Filament
3. **Form Rendering**: Il form deve renderizzarsi dentro il widget

## 🔍 Analisi Architetturale

### Componenti Coinvolti

#### 1. LoginWidget (PHP)
**Path**: `Modules/User/Filament/Widgets/Auth/LoginWidget.php`

```php

### `accessor-delegation-pattern.md` — Accessor Delegation Pattern (SACRO)


# Accessor Delegation Pattern (SACRO)

Questo documento descrive il pattern di delegazione per gli accessor Eloquent con auto-persistenza, utilizzato per garantire performance e pulizia nei modelli del modulo User (es. BaseUser).

## Descrizione

Il pattern separa l'orchestrazione dell'accessor dalla logica di calcolo pura. Questo garantisce testabilità, performance e pulizia del codice.

### Struttura

1.  **Accessor (`getSomeValueAttribute`)**: Gestisce il controllo della cache (DB), l'orchestrazione e la persistenza silenziosa.
2.  **Metodo Puro (`getSomeValue`)**: Contiene la logica di calcolo complessa, senza dipendenze dal DB o effetti collaterali. Deve essere posizionato **vicino** all'accessor per facilità di lettura.

## Esempio

```php
protected function getSomeValueAttribute(?f

### `architecture/component-registration.md` — Registrazione dei Componenti Blade nel Modulo User


# Registrazione dei Componenti Blade nel Modulo User

> **NOTA IMPORTANTE**: Questo documento è un riferimento specifico per il modulo User.
> La documentazione principale e completa si trova nel [modulo UI](../../../ui/docs/architecture/component-registration.md).
> La documentazione principale e completa si trova nel [modulo UI](../../../ui/project_docs/architecture/component-registration.md).
## Implementazione Corretta nel Modulo User
Nel modulo User, tutti i componenti Blade devono seguire la struttura standard:
```
Modules/
└── User/
    └── View/
        └── Components/
            └── Profile/
                ├── Dropdown.php
                └── DropdownLink.php
Il `UserServiceProvider` **non deve** registrare manualmente i componenti Blade, poiché questo avviene automaticamente t

### `baseuser-refactoring-completed.deprecated.md` — baseuser-refactoring-completed.deprecated


> Questo file è stato rinominato in [baseuser-refactoring-completed-.deprecated.md](./baseuser-refactoring-completed.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

### `baseuser.md` — BaseUser Model in Laravel Modules


# BaseUser Model in Laravel Modules

## Overview
This document outlines the structure and usage of the `BaseUser` model within a Laravel module, serving as the foundation for user-related functionality.

## Key Principles
1. **Inheritance**: `BaseUser` provides common attributes and methods for all user types, allowing for easy extension.
2. **Modularity**: Designed to be reusable across projects without modification.
3. **Customization**: Can be extended to include specific user types like admin or customer.

## Implementation Guidelines
### 1. Model Structure
- The `BaseUser` model includes essential fields like `id`, `name`, `email`, and authentication-related attributes.
  ```php
  namespace Modules\User\Models;

  use Illuminate\Foundation\Auth\User as Authenticatable;

  class BaseU

### `best-practices/component-verification-rules.md` — Regole per la Verifica dei Componenti Blade


# Regole per la Verifica dei Componenti Blade

## ERRORE CRITICO DA NON RIPETERE MAI

**NON usare mai componenti Blade senza verificarne l'esistenza nella documentazione ufficiale!**

### Errore Commesso

```blade
{{-- ERRORE GRAVE: Componenti inesistenti --}}
<x-filament::layouts.card>
<x-filament::section>
<x-filament::input.wrapper>
<x-filament::input>
<x-filament::button>
```

**Risultato**: Internal Server Error - `Unable to locate a class or view for component [filament::layouts.card]`


### `bmad/audit.md` — Audit BMAD — User


# Audit BMAD — User

SSoT dettagliata: [audits/user-audit.md](./audits/user-audit.md)

## Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` | 713 |
| Test | 233 |
| Resources | 26 |
| Actions | 83 |
| Services | 0 |
| Policy `return true` | 8 |
| Marker | 0 |

## Lo scopo in una frase **User risponde a tre domande e non ad altre: chi sei, cosa puoi fare, per conto di chi. Tutto il resto che si sa di una persona appartiene al dominio, non a User.**

## Gate

### `bmad/citizen-auth-flow-contract-07.md` — Contratto auth cittadino


# Contratto auth cittadino

## Flusso

`register -> consenso/validazione -> verifica email -> login -> intended URL -> area personale`.

Il modulo User possiede identità e autenticazione. Sixteen possiede la composizione
visuale delle pagine; Gdpr possiede i dati di consenso; Notify possiede la consegna.

## Evidenze

- Widget runtime: `Modules/User/Filament/Widgets/Auth/RegisterWidget.php` e `LoginWidget.php`.
- View pubbliche attive: `Themes/Sixteen/resources/views/pages/auth/register.blade.php`,
  `login.blade.php`, `verify.blade.php`.
- Test: `Modules/User/tests/Feature/UserAuthenticationTest.php`,
  `AuthComponentsTest.php`, `LoginTranslationParityTest.php` e route CMS.
- Redirect guest locale: `Modules/Fixcity/tests/Feature/Pages/TicketGuestLocaleRedirectTest.php`.

## Gap runtime

### `bmad/coverage-full.md` — 0 /var/www/_bases/base_app_fila5_mono/laravel/vendor/laravel/framework/src/Illuminate/Foundation/Vit



   FAIL  Modules\User\tests\Feature\AuthComponentsTest
  ⨯ Auth Components Tests → auth components exist and work correctly     0.41s  
  ⨯ Auth Components Tests → auth layout components exist and work corre… 0.23s  
  ⨯ Auth Components Tests → login page loads correctly                   1.14s  
  ⨯ Auth Components Tests → register page loads correctly                0.73s  
  ⨯ Auth Components Tests → auth-session-status component renders corre… 0.23s  
  ⨯ Auth Components Tests → auth header component exists and renders     0.23s  
  ⨯ Authentication Flow with Reorganized Components → login form compon… 0.75s  
  ⨯ Authentication Flow with Reorganized Components → password confirma… 0.50s  
  ⨯ User Profile Components Tests → profile pages use reorganized compo… 0.81s  

   FAIL  Modu

### `bmad/decision-log.md` — Decision log — SuperAdmin Livewire → Filament widget


# Decision log — SuperAdmin Livewire → Filament widget

  - ./filament-blueprint.md
updated: 2026-10-26
tags: [docs, user, bmad]
qmd: "decision log   superadmin livewire → filament widget user"

# Decision log: User

**Scopo:** User e' il confine di identita' del cittadino e dell'operatore (auth, OAuth localizzato, profilo, RBAC/tenant): i temi vestono le pagine, Fixcity/Gdpr possiedono dominio e consensi, User possiede login/registrazione e i contratti Filament/Socialite.

## Hub (solo link)

- Standing PHPStan: [phpstan-modules-zero-standing-order](../../../Xot/docs/wiki/memories/phpstan-modules-zero-standing-order.md)
- `graphify-out/`: [graphify-out-gitignore](../../../Xot/docs/bmad/graphify-out-gitignore.md)
- UI admin/FO auth: [filament-blueprint.md](./filament-blueprint.md)

## [20

### `bmad/epics/epic-1-identity-core.md` — Epic 1 — Superficie pubblica di identità


# Epic 1 — Superficie pubblica di identità

> **SUMMARY**: epic che porta a una sola sorgente i punti d'ingresso autenticazione e creazione utente del modulo User (login, logout, `CreateUserAction`, `GetPermissionModelAction`), allinea le Resource OAuth2 del cluster `Passport` alle Action esistenti e rende unica la sorgente delle migrazioni. Scope limitato a `Modules/User`.

## Numero e nome

Epic 1 — "User public surface: un solo login, un solo logout, una sola creazione utente".

## Perché ora

L'epic nasce dalle duplicazioni elencate in [../brainstorming.md](../brainstorming.md) (A1–A5): ogni entry point duplicato moltiplica traduzioni da allineare, test da mantenere e superficie esposta ad altri moduli. Il modulo ha già 187 file di test: aggiungere un quinto percorso di login non è so

### `bmad/livewire-inventory.md` — Inventario piattaforma: Livewire HTTP → Filament widget


# Inventario piattaforma: Livewire HTTP → Filament widget

**SSoT cross-modulo.** Fonte canonica unica per la campagna di conversione Livewire HTTP → widget Filament.
Ogni modulo mantiene il proprio inventario locale in `docs/bmad/livewire-inventory.md`; questo file
coordina le decisioni di piattaforma e il verdetto per ogni componente.

## Metodo

Per ogni classe in `Modules/<Mod>/app/Http/Livewire` (e `Modules/<Mod>/app/Livewire`) sono stati
verificati, sull’intero repository:

```bash
find Modules/<Mod> -path '*/vendor/*' -prune -o -name '*.php' -path '*Livewire*' -print
grep -rn "@livewire(" Modules/<Mod> --include="*.blade.php"
grep -rn "<livewire:" Modules/<Mod> --include="*.blade.php"
grep -rn "Livewire::component" Modules/<Mod>
grep -rn "Http\\Livewire\\" Modules/<Mod>
grep -rnE "

### `bmad/livewire-widget-conversion.md` — livewire-widget-conversion


Canon modulo: [livewire-inventory.md](./livewire-inventory.md) (audit per classe + cluster).
Mappa hook provider: [livewire-widget-admin-panel-provider.md](./livewire-widget-admin-panel-provider.md).
Canon piattaforma: [Xot/docs/bmad/livewire-widget-conversion.md](livewire-widget-conversion.md).

Stato 2026-09-21: chrome convertito (3 hook FQCN); residui Cluster C (10.4) e cache `_components.json`.

### `bmad/livewire-widget-epics.md` — livewire-widget-epics


Canon epic modulo: [epics.md](./epics.md) (Epic 9 SuperAdmin + Epic 10 restante). Non usare le
lettere A–D; non esiste Epic 11.
Canon piattaforma: [Xot/docs/bmad/livewire-widget-epics.md](livewire-widget-epics.md).

### `bmad/perfection-brainstorming.md` — Brainstorming: audit a 360 gradi, modulo User verso la perfezione assoluta


# Brainstorming: audit a 360 gradi, modulo User verso la perfezione assoluta

## Metodo

Audit read-only, 7 dimensioni indipendenti, eseguito da agenti `general-purpose` con
tool reali (Bash/Read/Grep, verificati `tool_uses > 0` in ogni notifica). Nessun file
modificato, nessuna scrittura su DB, nessuna migration eseguita. Ogni finding qui sotto
è citato a `file:riga` con il comando/verifica reale che lo ha prodotto — dove un claim

è citato a `file:riga` con il comando/verifica reale che lo ha prodotto: dove un claim
di documentazione preesistente non era riproducibile nel codice attuale, l'ho segnalato
esplicitamente (git/codice batte la doc, standing order #3).

Copre l'intero modulo (112 model, 357 file Filament, 57 Actions, 310 test, 103
migration, 3832 file `docs/`), non solo la cam

### `bmad/perfection-decision-log.md` — Decision log: audit "perfezione assoluta" — 2026-09-22


# Decision log: audit "perfezione assoluta" — 2026-09-22

updated: 2026-10-07
tags: [docs, user, bmad]
qmd: "decision log: audit 'perfezione assoluta'   2026-09-22 user"

# Decision log: audit "perfezione assoluta": 2026-09-22

## [2026-09-22] Scope: audit dell'intero modulo, non solo la campagna widget

**Decision:** richiesta utente ("studia a fondo il modulo User... porta alla
perfezione assoluta... solo documentare") coperta con un audit a 7 dimensioni
indipendenti (sicurezza, architettura, qualita' codice/Filament, test, performance,
schema/migrazioni, documentazione), separato dalla campagna Epic 9/10 gia' in
corso (SuperAdmin widget + ritiro Livewire), che resta autonoma e non viene
toccata.

**Rationale:** Epic 9/10 copre solo il chrome UI del toggle SuperAdmin e la
migrazione Liv

### `bmad/setup-guide.md` — User — BMAD Setup Guide


# User — BMAD Setup Guide

## Scopo

Rendere ripetibile e verificabile l'uso del BMAD Method per il modulo User.

## Cosa è "BMAD" qui (Business Logic)

In questo modulo, BMAD serve a:
- **Centralizzare le decisioni di identità**: provider auth, social, 2FA sono definiti in PRD
- **Abilitare l'audit trail**: ogni azione utente viene tracciata in AuthenticationLog
- **Supportare la sicurezza**: PHPStan level 10, code review, test coprono la sicurezza
- **Facilitare la multi-tenancy**: configurazioni tenant isolate

## Struttura Directory (Canonical)

- **`_bmad/`**: moduli/agent/skills + configurazione
- **`_bmad-output/`**: artefatti generati (contesto, prd, architettura, ui spec, ecc.)
- **`docs/bmad/`**: questa documentazione

### `bmad/stories/phpstan-l10-user-lang-fix.story.md` — PHPStan L10 User + Lang Modules Fix


# PHPStan L10 User + Lang Modules Fix

## Status: DONE

Parallel subagent analysis completed with findings and partial implementation.

## Summary

### User Module (Story 8.1)
**✅ VERIFIED CLEAN**

Confirmation that 77 offsetAccess errors from Story 8.1 remain resolved:
- Migration file `2026_10_05_174817_create_permission_tables.php`: PHPStan L10 `[OK] No errors`
- Type casting pattern: `(array) config('permission.table_names')`
- Type narrowing: `/** @var string $varname */` on extracted variables
- Conditional narrowing: @var tags in conditional blocks for team_foreign_key
- No regressions, no suppressions needed

### Lang Module (Story 8.10/8.11)

### `bmad/stories/phpstan-l10-user-phase2.story.md` — PHPStan L10 User Module — Phase 2


# PHPStan L10 User Module — Phase 2

**Status: IN PROGRESS** — Resource constraints (WSL2 memory) prevent full-module analysis; using targeted file-by-file review.

## Findings (Session 2026-10-06)

### Fix 1: HasModules trait — Malformed PHPDoc (READY)

**File**: `Modules/User/app/Models/Traits/HasModules.php`
**Line**: 39
**Issue**: `/* @var ... */` (single-asterisk comment) should be `/** @var ... */` (double-asterisk PHPDoc)
**Impact**: PHPStan L10 may not recognize the type hint
**Fix**: Change line 39

```php
// BEFORE
/* @var array<string, Module> $result */

// AFTER

### `bmad-brainstorming.md` — Domanda guida


# Domanda guida

Come tenere chrome Filament (user menu/widget) senza reintrodurre Livewire HTTP legacy?

## 5 Whys (sintesi)

1. L'utente sente frizione o opacita sul valore di **User**.
2. La frizione nasce da confini poco chiari tra owner e consumer.
3. I confini si offuscano quando UI, persistenza e policy vivono nello stesso file "comodo".
4. Senza contratto, ogni fix locale crea una seconda verita.
5. Serve planning BMAD + blueprint Filament + docs owner come unica memoria operativa.

## Starbursting

- **Chi:** cittadino, operatore PA, super-admin
- **Cosa:** Identita e autorizzazione permettono a cittadini e PA di agire in sicurezza nel proprio tenant.
- **Quando:** a ogni incremento che tocca questo owner; decisioni in decision-log.
- **Dove:** `laravel/Modules/User/docs/` (+ `do

### `bmad-second-brain.md` — BMAD + Second Brain: Fix Log

# BMAD + Second Brain: Fix Log

## Diagnosi
- `main_module=''` → `XotData::getProfileClass()` falliva (`InvalidArgumentException`)
- `IsProfileTrait.php`: duplicato `use UserContract`
- `BaseProfile.php`: `id` UUID mancante (`PDOException` 1364)
- PHPStan: 309 `class.notFound` (mancanti `User`/`Profile` nei test, Riferimenti `<nome progetto>`)

## Fix applicati (SSoT)
- `Modules\Xot\Contracts\UserContract` / `ProfileContract`
- `XotData.php:31` → `main_module = 'User'`
- `IsProfileTrait.php`: rimosso duplicato
- `Profile.php:50` → `@property-read UserContract|null $user`
- `BaseProfile.php`: `$incrementing=false`, `$keyType='string'`, UUID `booted()`
- Gdpr actions: `UserContract $user` (nessun modello concreto in public type-hints)

## Docs aggiornati
- `Modules/User/docs/` → SSoT contrat

### `bug-fixes/parse-error-orphan-methods-27.md` — parse-error-orphan-methods-27



### `bug-fixes/parse-error-orphan-methods.deprecated.md` — parse-error-orphan-methods.deprecated


> Questo file è stato rinominato in [parse-error-orphan-methods-.deprecated.md](./parse-error-orphan-methods.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

### `bugfix-phpmd-cleanup.md` — Bug fix + cleanup phpmd (Modules/User, 2026-07-12)


# Bug fix + cleanup phpmd (Modules/User, 2026-07-12)

## Bug reali corretti

- **`Filament/Widgets/EditUserWidget.php::updateUser()`**: il metodo
  raccoglieva `$data`/`$record` dal form e ritornava subito
  `redirect()->back()` senza mai delegare all'action (`$this->action`,
  costruita in `mount()` seguendo lo stesso pattern documentato in
  `docs/filament/widgets/edit-user-widget.md`). Il salvataggio non avveniva
  mai. Aggiunta la chiamata `app($this->action)->execute($record, $data)`,
  stesso pattern già usato in `RegistrationWidget::register()`.
- **`Filament/Clusters/Passport/Resources/OauthAccessTokenResource.php`**:
  l'azione bulk `revoke_all_for_user` calcolava `$count` (token revocati) ma
  la notifica di successo non lo passava mai al placeholder `:count` della
  traduzione 

### `business-logic-analysis-2.md` — User Module - Business Logic Analysis


# User Module - Business Logic Analysis

## Overview
The User module provides comprehensive user management, authentication, authorization, and team-based access control for the Quaeris platform. It serves as the foundation for all user-related operations across the entire application.

## Business Purpose
- **Authentication**: Secure user authentication with multiple options
- **Authorization**: Role-based access control (RBAC) system
- **Team Management**: Team-based collaboration and access control
- **Multi-factor Authentication**: Enhanced security with 2FA
- **Social Login**: OAuth integration for ease of access
- **User Lifecycle**: Complete user lifecycle management

## Core Business Logic

### 1. User Authentication
**Purpose**: Secure user access with multiple authentication met

### `business_logic_analysis.md` — User Module - Business Logic Analysis

# User Module - Business Logic Analysis

## Overview
The User module provides comprehensive user management, authentication, authorization, and team-based access control for the <nome progetto> platform. It serves as the foundation for all user-related operations across the entire application.

## Business Purpose
- **Authentication**: Secure user authentication with multiple options
- **Authorization**: Role-based access control (RBAC) system
- **Team Management**: Team-based collaboration and access control
- **Multi-factor Authentication**: Enhanced security with 2FA
- **Social Login**: OAuth integration for ease of access
- **User Lifecycle**: Complete user lifecycle management

## Core Business Logic

### 1. User Authentication
**Purpose**: Secure user access with multiple authenticat

### `case-variant-collisions.md` — Collisioni di nome per sola differenza di maiuscole

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/User -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

### `code_quality_analysis.md` — Code Quality Analysis - User Module

# Code Quality Analysis - User Module

## 🚨 Critical Issues Identified

### 1. Authentication Performance Issues (HIGH)

#### OtherDeviceLogoutListener - N+1 Updates
**Location**: `Modules/User/app/Listeners/OtherDeviceLogoutListener.php:42`
**Problem**: Individual updates in loop causing 50+ queries
```php
// ❌ PROBLEMATIC CODE
foreach ($user->authentications()->whereLoginSuccessful(true)->whereNull('logout_at')->get() as $log) {
    if ($log->getKey() !== $authenticationLog->getKey()) {
        $log->update([
            'cleared_by_user' => true,
            'logout_at' => now(),
        ]); // 💀 INDIVIDUAL UPDATE QUERIES
    }
}
```

### `codebase-overview.md` — Panoramica codebase User


# Panoramica codebase User

## Responsabilità

Autenticazione, utenti, ruoli, team, tenant e OAuth.

## Fotografia verificata

- File PHP applicativi: **642**
- Queueable Actions: **48**
- Modelli: **104**
- Test PHP: **148**
- Documenti Markdown rilevati: **1690**

Directory e contesti principali: Actions, Application, Contracts, Datas, Events, Filament, Livewire, Models, Notifications e Providers.

I conteggi sono una fotografia del repository, non obiettivi architetturali. Prima di aggiungere codice va cercata e riusata l'implementazione già presente, soprattutto nelle Actions e nelle classi base Xot.

## Confini

### `commands/assign-module-command.md` — AssignModuleCommand - Gestione Moduli Utente


# AssignModuleCommand - Gestione Moduli Utente

## Descrizione
Il comando `user:assign-module` permette di assegnare o revocare moduli a/da un utente tramite un'interfaccia interattiva con multiselect.

## Funzionalità

### Caratteristiche Principali
- **Multiselect Interattivo**: Mostra tutti i moduli disponibili con checkbox
- **Stato Corrente**: I moduli già assegnati all'utente sono pre-checked
- **Assegnazione/Revoca**: Permette di assegnare nuovi moduli e revocare quelli esistenti
- **Feedback Visivo**: Mostra chiaramente le operazioni eseguite
- **Gestione Errori**: Controlli preventivi per utenti non trovati

### Comportamento
1. **Input Email**: Richiede l'email dell'utente
2. **Verifica Utente**: Controlla che l'utente esista
3. **Mostra Stato Corrente**: Visualizza i moduli att

### `commands/change-password-command.md` — ChangePasswordCommand


# ChangePasswordCommand

## Panoramica
Il comando `ChangePasswordCommand` permette di cambiare la password di un utente esistente tramite interfaccia console interattiva o parametri da riga di comando.

## Comando
```bash
php artisan user:change-password [--email=user@example.com]
```

## Funzionalità

### Caratteristiche Principali
- **Interfaccia Interattiva**: Utilizzo di Laravel Prompts per input utente
- **Validazione Email**: Controllo formato email prima del processing
- **Controllo Esistenza**: Verifica che l'utente esista e sia persistente
- **Gestione Password**: Hash sicuro e aggiornamento scadenza
- **Reset OTP**: Disattivazione automatica del flag OTP
- **Eventi**: Dispatched dell'evento NewPasswordSet

### `commands/console_commands_philosophy.md` — Filosofia dei Comandi Console - Modulo User

# Filosofia dei Comandi Console - Modulo User

## Principi Fondamentali

### 1. Interattività Moderna
I comandi console del modulo User seguono la filosofia di **interattività moderna** utilizzando esclusivamente Laravel Prompts invece delle API legacy di Laravel Console.

**✅ CORRETTO**:
```php
use function Laravel\Prompts\text;
use function Laravel\Prompts\password;
use function Laravel\Prompts\multiselect;

$email = text('Inserisci l\'email dell\'utente:');
$password = password('Inserisci la nuova password:');
$modules = multiselect('Seleziona moduli:', $options);
```

**❌ ERRATO**:
```php

### `completion-status.md` — User: cosa manca per completare


# User: cosa manca per completare

Fotografia misurata il 2026-10-28 (sola lettura). Si rigenera con gli stessi controlli: story nel frontmatter,
PHPStan livello 10, blade troncate, traduzioni, test. Riepilogo di progetto: `Modules/Xot/docs/project-completion-status.md`.

## Indicatori

| Indicatore | Valore |
|---|---|
| File PHP in `app/` | 676 |
| Errori PHPStan livello 10 | 0 |
| Blade (troncate in testa) | 156 (0) |
| File di test (`*Test.php`) | 172 |
| TODO/FIXME nel codice | 6 |
| Traduzioni it / en (solo in it) | 227 / 90 (138) |
| Story/epic BMAD (aperte) | 155 (101) |

## Problemi noti e prossimi passi


### `conflict_resolution_passwordresetwidget.md` — Risoluzione Conflitti PasswordResetWidget.php

# Risoluzione Conflitti PasswordResetWidget.php

## Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/User/app/Filament/Widgets/Auth/PasswordResetWidget.php`
**Linee**: 47-63
**Tipo**: Conflitto di funzionalità (aggiunta componente error display)

## Descrizione del Conflitto
Il conflitto riguarda l'aggiunta di un componente per la visualizzazione degli errori nel form di reset password:

### Versione HEAD
```php
'error_display'=>\Filament\Forms\Components\Placeholder::make('error_display')
    ->label('')
    ->content(function ($get) {
        $error = Session::get('error');
        
        if ($error && is_string($error)) {
            $str= '<div class="text-red-600 font-medium bg-red-50 p-3 rounded-md border border-red-200">' . $error . '</div>';
            return

### `conflict_resolution_report.md` — Risoluzione dei Conflitti Git nel Modulo User

# Risoluzione dei Conflitti Git nel Modulo User

## Panoramica

Questo documento descrive i conflitti Git risolti nel modulo User e le decisioni architetturali prese durante il processo di risoluzione. Il documento segue i principi descritti nella [Filosofia della Documentazione](/var/www/html/_bases/base_predict_fila5_mono/docs/DOCUMENTATION_PHILOSOPHY.md) e nelle [Linee Guida per la Risoluzione dei Conflitti](/var/www/html/_bases/base_predict_fila5_mono/docs/CONFLICT_RESOLUTION.md).

## Conflitti Risolti

### 1. File di Traduzione (auth.php)

#### Problema
Il file `lang/it/auth.php` presentava numerosi conflitti nelle chiavi di traduzione, con due approcci diversi:
- Versione HEAD: chiavi di traduzione semplici e struttura piatta
- Versione aurmich/dev: chiavi di traduzione strutturate i

### `core/architecture.md` — Architettura Modulo User


# Architettura Modulo User

## 🏗️ Panoramica Architetturale

Il modulo User è il **modulo fondamentale** per la gestione degli utenti, autenticazione e autorizzazione nel sistema Laraxot.

## 🎯 Principi Fondamentali

### **DRY (Don't Repeat Yourself)**
- **Classe Base Unica:** Ogni modello estende solo il proprio BaseModel
- **Service Provider Centralizzati:** Funzionalità comuni in XotBaseServiceProvider
- **Template Standardizzati:** Strutture uniformi per tutti i componenti

### **KISS (Keep It Simple, Stupid)**
- **Ereditarietà Lineare:** Struttura semplice e prevedibile
- **Convenzioni Uniche:** Una sola convenzione per tutto il sistema
- **Interfacce Minimali:** Solo i metodi essenziali nelle classi base

## 🏛️ Struttura delle Classi Base

### `coverage-full.md` — 0 /var/www/_bases/base_app_fila5/laravel/vendor/laravel/framework/src/Illuminate/Foundation/Vite.php



   FAIL  Modules\User\tests\Feature\AuthComponentsTest
  ⨯ Auth Components Tests → auth components exist and work correctly     0.41s
  ⨯ Auth Components Tests → auth layout components exist and work corre… 0.23s
  ⨯ Auth Components Tests → login page loads correctly                   1.14s
  ⨯ Auth Components Tests → register page loads correctly                0.73s
  ⨯ Auth Components Tests → auth-session-status component renders corre… 0.23s
  ⨯ Auth Components Tests → auth header component exists and renders     0.23s
  ⨯ Authentication Flow with Reorganized Components → login form compon… 0.75s
  ⨯ Authentication Flow with Reorganized Components → password confirma… 0.50s
  ⨯ User Profile Components Tests → profile pages use reorganized compo… 0.81s

   FAIL  Modules\User\tests\Fea

### `cross-database-relations-issue-belongstomanyx-sqlite-problem.md` — Cross Database Relations Issue - belongsToManyX SQLite Problem


# Cross Database Relations Issue - belongsToManyX SQLite Problem

## Problema Identificato

**Errore**: `SQLSTATE[HY000]: General error: 1 no such table: <nome progetto>_data.customer_user`

**Contesto**: Il trait `HasTenants` utilizza `belongsToManyX` per creare relazioni cross-database tra User (<nome progetto>_user) e Customer (<nome progetto>_data).

## Analisi del Trait HasTenants

### Codice Problematico
```php
// In HasTenants.php, riga 62
return $this->belongsToManyX($tenant_class);
```

### Flusso di Esecuzione
1. `User::tenants()` chiama `belongsToManyX(Customer::class)`
2. `belongsToManyX` rileva che User è in `<nome progetto>_user` e Customer è in `<nome progetto>_data`

### `cross-database-relations-issue-belongstomanyx-sqlite.md` — Cross Database Relations Issue - belongsToManyX SQLite Problem


# Cross Database Relations Issue - belongsToManyX SQLite Problem

## Problema Identificato

**Errore**: `SQLSTATE[HY000]: General error: 1 no such table: app_data.customer_user`

**Contesto**: Il trait `HasTenants` utilizza `belongsToManyX` per creare relazioni cross-database tra User (app_user) e Customer (app_data).

## Analisi del Trait HasTenants

### Codice Problematico
```php
// In HasTenants.php, riga 62
return $this->belongsToManyX($tenant_class);
```

### Flusso di Esecuzione
1. `User::tenants()` chiama `belongsToManyX(Customer::class)`
2. `belongsToManyX` rileva che User è in `app_user` e Customer è in `app_data`

### `cross_database_relations_issue.md` — Cross Database Relations Issue - belongsToManyX SQLite Problem

# Cross Database Relations Issue - belongsToManyX SQLite Problem

## Problema Identificato

**Errore**: `SQLSTATE[HY000]: General error: 1 no such table: <nome progetto>_data.customer_user`

**Contesto**: Il trait `HasTenants` utilizza `belongsToManyX` per creare relazioni cross-database tra User (<nome progetto>_user) e Customer (<nome progetto>_data).

## Analisi del Trait HasTenants

### Codice Problematico
```php
// In HasTenants.php, riga 62
return $this->belongsToManyX($tenant_class);
```

### Flusso di Esecuzione
1. `User::tenants()` chiama `belongsToManyX(Customer::class)`
2. `belongsToManyX` rileva che User è in `<nome progetto>_user` e Customer è in `<nome progetto>_data`
3. Cerca la tabella pivot `CustomerUser` nel database `<nome progetto>_data`

### `database/MIGRATION-SAFETY-RULES.md` — Migration Safety Rules - NEVER Destroy Data

# Migration Safety Rules - NEVER Destroy Data

## Regola ASSOLUTA

**🚨 MAI E POI MAI eseguire questi comandi:**

```bash
❌ php artisan migrate:fresh
❌ php artisan migrate --force
❌ php artisan db:wipe
❌ php artisan db:fresh
❌ php artisan migrate:refresh
❌ php artisan migrate:reset
```

**🚨 MAI usare trait in produzione:**

```php
❌ use RefreshDatabase;  // Solo in tests!
❌ use DatabaseMigrations; // Solo in tests!

### `database/PROFILE-UUID-PHILOSOPHY.md` — Profile UUID Philosophy - Zen Approach

# Profile UUID Philosophy - Zen Approach

## Il Problema (What)

**Errore**: `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'uuid' in 'field list'`

**Query Fallita**:
```sql
INSERT INTO `profiles` (`user_id`, `uuid`, `updated_at`, `created_at`) 
VALUES (...)
```

**Tabella Attuale**:
```
profiles:
- id: INT UNSIGNED AUTOINCREMENT ✅ (PRIMARY KEY)
- user_id: VARCHAR(191) ✅
- first_name, last_name, email, slug, extra, timestamps ✅
- MANCA: uuid column ❌
```

### `docs/filament-version.md` — Filament Version Declaration — {ModuleOrThemeName}

# Filament Version Declaration — {ModuleOrThemeName}

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer) — template propagato ai package `docs/`

### `docs-archive-policy.md` — Docs archive policy

# Docs archive policy

`docs/archive/` is local-only scratch/history and must not be used as a canonical documentation source.

Active module knowledge belongs in normal `docs/*.md`, `docs/wiki/**`, or a precise topical subdirectory. This keeps QMD ingestion deterministic and prevents stale duplicates from outranking current documentation.

The module `.gitignore` ignores `docs/archive/`; when a useful archived note is still valid, promote it into a live document outside `archive` and link it from the local docs index.

### `fullcalendar-scheduler-documentation-summary-completa.md` — FullCalendar Scheduler - Documentazione Completa


# FullCalendar Scheduler - Documentazione Completa

## Panoramica

Questa documentazione fornisce una guida completa per la gestione delle licenze FullCalendar Scheduler nel progetto <nome progetto>, basata sulla ricerca approfondita della documentazione ufficiale e dei problemi comuni riscontrati nella community.

## Documenti Disponibili

### 📚 Documentazione Principale

#### 1. [FullCalendar Scheduler Troubleshooting](./fullcalendar-scheduler-license-troubleshooting.md)
**Documento principale** - Guida completa e dettagliata che copre:
- Tipi di licenza disponibili (Commerciale, Non-Profit, GPLv3)
- Problemi comuni e soluzioni dettagliate
- Configurazione completa per Laravel/Filament
- Best practices per <nome progetto>
- Testing e debugging avanzato
- Sicurezza e gestione ambienti


### `fullcalendar-scheduler-quick-reference-2.md` — FullCalendar Scheduler - Riferimento Rapido


# FullCalendar Scheduler - Riferimento Rapido

## 🚨 Problemi Comuni e Soluzioni Immediate

### ❌ "Unknown option 'schedulerLicenseKey'"

**Causa:** Plugin premium non importato
```javascript
// ✅ SOLUZIONE: Importare plugin premium
import resourceTimelinePlugin from '@fullcalendar/resource-timeline';

var calendar = new Calendar(calendarEl, {
  schedulerLicenseKey: 'YOUR-KEY',
  plugins: [resourceTimelinePlugin], // ← NECESSARIO
  initialView: 'resourceTimelineWeek'
});
```

**Workaround TypeScript/Angular:**

### `git-conflicts-resolution.deprecated.md` — git-conflicts-resolution.deprecated


> Questo file è stato rinominato in [git-conflicts-resolution-.deprecated.md](./git-conflicts-resolution.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

### `git-conflicts-resolution.md` — Risoluzione Conflitti Git - Modulo User (2025-01-27)


# Risoluzione Conflitti Git - Modulo User (2025-01-27)

## Data
2025-01-27

## Riepilogo
Documentazione della risoluzione dei conflitti Git nel modulo User, inclusi i file modificati e le decisioni prese per migliorare la stabilità del sistema.

## Collegamenti correlati
- [Indice documentazione User](/laravel/modules/user/project_docs/index.md)
- [README User](/laravel/modules/user/project_docs/README.md)
- [Auth Components Best Practices](/laravel/modules/user/project_docs/auth-components-best-practices.md)
- [Filament Widgets Structure](/laravel/modules/user/project_docs/widgets-structure-2.md)
- [BaseUser Documentation](/laravel/modules/user/project_docs/baseuser.md)

## File Risolti

### 1. Modelli e Trait


### `git-push-lfs-issue-28.md` — User Module — Git Push & LFS Issue (2026-07-28)


# User Module — Git Push & LFS Issue (2026-07-28)

## Problem

Push to `provtv/module_user_fila5` fails with LFS (Git Large File Storage) error:

```
remote: error: GH008: Your push referenced at least 11 unknown Git LFS objects:
  e400cd031a594c8b3ea19d7711c0394f1315eeabb182f13351602aaf935cde53
  d82a070ef9ee39f25805bce168450feaeabef237ff9b9177afdb77ed88860b26
  5375e5ef35f8c770fd8d39c1702e6c90f715fd6752c8fec51c9d0f9b410f4f48
  (8 more...)
```

## Root Cause

Latest commit `45470612` references 11 image files tracked as LFS pointers:
- docs/img/{create_user.jpg, create-user.jpg, roles_list.jpg, roles-list.jpg, set_password.jpg, set-password.jpg}
- docs/screenshots/event-detail-page.png

### `git-push-lfs-issue.md` — User Module — Git Push & LFS Issue (2026-07-28)


# User Module — Git Push & LFS Issue (2026-07-28)

## Problem

Push to `provtv/module_user_fila5` fails with LFS (Git Large File Storage) error:

```
remote: error: GH008: Your push referenced at least 11 unknown Git LFS objects:
  e400cd031a594c8b3ea19d7711c0394f1315eeabb182f13351602aaf935cde53
  d82a070ef9ee39f25805bce168450feaeabef237ff9b9177afdb77ed88860b26
  5375e5ef35f8c770fd8d39c1702e6c90f715fd6752c8fec51c9d0f9b410f4f48
  (8 more...)
```

## Root Cause

Latest commit `45470612` references 11 image files tracked as LFS pointers:
- docs/img/{create_user.jpg, create-user.jpg, roles_list.jpg, roles-list.jpg, set_password.jpg, set-password.jpg}
- docs/screenshots/event-detail-page.png

### `hasteams-currentteam-method-choice-trait.md` — Choice of currentTeam() Method in HasTeams Trait


# Choice of currentTeam() Method in HasTeams Trait

## Analysis and Decision

In the `HasTeams.php` trait, there are two definitions of the `currentTeam()` method. After analysis, the following decision was made:

- **Chosen Method**: The second definition (lines 223-243) was retained as the active method. This version is more comprehensive, including logic for default team switching if no team is selected and handling edge cases like empty team lists. It also uses `TeamContract` for return type hinting, which aligns with the project's preference for abstraction via contracts/interfaces.

- **Commented Method**: The first definition was commented out due to its simplicity and direct use of the `Team` class instead of `TeamContract`. It lacked the additional logic for context switching and

### `hasteams-traituplicate-methods.md` — Analisi metodi duplicati in HasTeams (trait)


# Analisi metodi duplicati in HasTeams (trait)

## Introduzione
Nel trait `HasTeams` sono presenti diversi metodi con lo stesso nome ma implementazioni differenti. Questo documento elenca i metodi in ordine alfabetico, individua i duplicati e fornisce criteri oggettivi per decidere quale versione mantenere in fase di refactor.

## Elenco metodi (in ordine alfabetico)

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

### `hasteams_trait_duplicate_methods.md` — Analisi metodi duplicati in HasTeams (trait)

# Analisi metodi duplicati in HasTeams (trait)

## Introduzione
Nel trait `HasTeams` sono presenti diversi metodi con lo stesso nome ma implementazioni differenti. Questo documento elenca i metodi in ordine alfabetico, individua i duplicati e fornisce criteri oggettivi per decidere quale versione mantenere in fase di refactor.

## Elenco metodi (in ordine alfabetico)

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

### `hasteams_trait_filosofia_e_correzione_completa.md` — HasTeams Trait - Filosofia Laraxot e Strategia di Correzione Completa

# HasTeams Trait - Filosofia Laraxot e Strategia di Correzione Completa

## 🧠 LA FILOSOFIA LARAXOT: Perché `belongsToManyX` invece di `belongsToMany`

### La Religione del Codice Laraxot
La preferenza per `belongsToManyX` non è casuale, ma rappresenta una **filosofia architetturale profonda**:

#### 1. **AUTOMAZIONE INTELLIGENTE**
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

### `img/create-user.jpg.md` — ..-nhx1ʆ6ߎcJ

 JFIF  ` `  Exif  MM *    ;      Ji      R      
   
   >    
                                                                                                                                                                                                                                                                         Davide                   03      03  
   
      
                                                                                                                                                                                                                                                                         2024:07:18 16:17:31 2024:07:18 16:17:31   D a v i d e   http://ns.adobe.com/xap/1.0/ <?xpacket begin='﻿' id='W5M0MpCehiH

### `img/roles-list.jpg.md` — 1]h70M4wi"+cڠg=*폍4(/;Z&ت,˻tLzXtF3)[h^VbWNy{

 JFIF  ` `  Exif  MM *    ;      Ji      R      
   
   >    
                                                                                                                                                                                                                                                                         Davide                   65      65  
   
      
                                                                                                                                                                                                                                                                         2024:07:18 16:33:58 2024:07:18 16:33:58   D a v i d e   http://ns.adobe.com/xap/1.0/ <?xpacket begin='﻿' id='W5M0MpCehiH

### `img/set-password.jpg.md` — set-password.jpg

 JFIF  ` `  Exif  MM *    ;      Ji      R      
   
   >    
                                                                                                                                                                                                                                                                         Davide                   32      32  
   
      
                                                                                                                                                                                                                                                                         2024:07:18 16:24:02 2024:07:18 16:24:02   D a v i d e   http://ns.adobe.com/xap/1.0/ <?xpacket begin='﻿' id='W5M0MpCehiH

### `lfs-resolution-28.md` — LFS Corruption Resolution (2026-07-28)


# LFS Corruption Resolution (2026-07-28)

## Problem

Git push failed with error:
```
remote: error: GH008: Your push referenced at least 11 unknown Git LFS objects
```

### Root Cause
- 11 image files were tracked via Git LFS (Large File Storage)
- LFS objects were missing from local filesystem (not downloaded/synced)
- GitHub pre-receive hook rejected push because LFS objects couldn't be verified
- Files affected: docs/img/*.jpg, docs/screenshots/*.png, resources/favicon.png, resources/img/*.png

### Why LFS Objects Were Corrupted
LFS objects can become missing when:
1. Working tree is fresh-cloned but LFS objects not downloaded (missing `git lfs pull`)
2. LFS tracking rules changed but objects not migrated

### `lfs-resolution.md` — LFS Corruption Resolution (2026-07-28)


# LFS Corruption Resolution (2026-07-28)

## Problem

Git push failed with error:
```
remote: error: GH008: Your push referenced at least 11 unknown Git LFS objects
```

### Root Cause
- 11 image files were tracked via Git LFS (Large File Storage)
- LFS objects were missing from local filesystem (not downloaded/synced)
- GitHub pre-receive hook rejected push because LFS objects couldn't be verified
- Files affected: docs/img/*.jpg, docs/screenshots/*.png, resources/favicon.png, resources/img/*.png

### Why LFS Objects Were Corrupted
LFS objects can become missing when:
1. Working tree is fresh-cloned but LFS objects not downloaded (missing `git lfs pull`)
2. LFS tracking rules changed but objects not migrated

### `limesurveyatabase-commands.md` — Database Analysis Commands and Tools for app_survey


# Database Analysis Commands and Tools for app_survey
# Database Analysis Commands and Tools for <nome progetto>_survey

## Essential Database Queries

### 1. Survey Structure Analysis
```sql
-- List all active surveys in the database
SELECT sid, surveyls_title, startdate, expires
FROM lime_surveys
WHERE active = 'Y';

-- Get all questions for a specific survey
SELECT q.qid, q.type, q.title, q.question, ql.question as text
FROM lime_questions q
LEFT JOIN lime_question_l10ns ql ON ql.qid = q.qid
WHERE q.sid = [SURVEY_ID]
ORDER BY q.group_order, q.question_order;


### `loginwidget-error-analysis.md` — Analisi Errore LoginWidget: Problema Logico e Soluzione


# Analisi Errore LoginWidget: Problema Logico e Soluzione

## Problema Identificato

Il `LoginWidget` non mostrava errori di credenziali errate a causa di un **errore logico critico** nel metodo `login()` (poi rinominato `save()`).

## Analisi del Problema

### ❌ Codice Problematico (PRIMA)
```php
public function login(): void
{
    $data = $this->form->getState();

    if (Auth::attempt($data)) {
        session()->regenerate();
        redirect()->intended(route('filament.admin.pages.dashboard'));
    }


### `logout-page-implementation-implementazione-pagina-tema-one.md` — Implementazione della Pagina di Logout nel Tema One


# Implementazione della Pagina di Logout nel Tema One

## Struttura Corretta

Il file `logout.blade.php` deve essere implementato come una pagina Folio statica nel tema One, seguendo queste linee guida:

### 1. Posizione del File
```
/var/www/html/<nome progetto>/laravel/Themes/One/resources/views/pages/auth/logout.blade.php
```

### 2. Implementazione Corretta
```blade
@php
    use Illuminate\Support\Facades\Auth;

    // Esegui il logout
    Auth::logout();


### `mcp_integration.md` — Integrazione dei Server MCP con il Modulo User


# Integrazione dei Server MCP con il Modulo User

## Panoramica

Questo documento fornisce linee guida per l'integrazione dei server MCP (Model Context Protocol) con il modulo User, seguendo le regole di sviluppo e le convenzioni di codice stabilite per i progetti base_predict_fila5.

## Server MCP Consigliati

Per il modulo User, si consigliano i seguenti server MCP:

### 1. Memory

**Scopo**: Memorizzazione delle preferenze degli utenti, sessioni e dati temporanei.

**Casi d'uso**:
- Memorizzazione delle preferenze dell'interfaccia utente
- Gestione delle sessioni utente
- Memorizzazione di dati temporanei dell'utente
- Caching delle informazioni del profilo

### `missing-features-analysis.md` — Analisi Funzionalità Mancanti - Modulo User


# Analisi Funzionalità Mancanti - Modulo User

**Data Analisi**: 2026-01-22
**Versione LimeSurvey Upstream**: 5.4.x+
**Repository Upstream**: https://github.com/LimeSurvey/LimeSurvey

## Scopo del Modulo

Il modulo **User** fornisce:

- Sistema autenticazione multi-metodo (credentials, OAuth, SSO)
- Sistema autorizzazione avanzato (Spatie Laravel Permission)
- Gestione multi-tenant completa
- Gestione team e ruoli
- Tracciamento sessioni e dispositivi
- Integrazione social authentication

**Architettura**: Modulo infrastrutturale per autenticazione e autorizzazione; utilizzato da tutti gli altri moduli.


### `missing-features.md` — Analisi Funzionalità Mancanti - Modulo User


# Analisi Funzionalità Mancanti - Modulo User

**Data Analisi**: [DATE]  
**Versione LimeSurvey Upstream**: 5.4.x+  
**Repository Upstream**: https://github.com/LimeSurvey/LimeSurvey

## Scopo del Modulo

Il modulo **User** fornisce:

- Sistema autenticazione multi-metodo (credentials, OAuth, SSO)
- Sistema autorizzazione avanzato (Spatie Laravel Permission)
- Gestione multi-tenant completa
- Gestione team e ruoli
- Tracciamento sessioni e dispositivi
- Integrazione social authentication

**Architettura**: Modulo infrastrutturale per autenticazione e autorizzazione; utilizzato da tutti gli altri moduli.


### `model_inheritance_fixes.md` — Correzioni Ereditarietà Modelli - Modulo User

# Correzioni Ereditarietà Modelli - Modulo User

## Data Implementazione
15 Ottobre 2025

## Obiettivo
Correggere tutti i modelli del modulo User che estendevano direttamente `Illuminate\Database\Eloquent\Model` per farli estendere le classi base corrette del modulo.

## Modelli Corretti

### 1. Tenant.php
**Prima:**
```php
class Tenant extends Model
```

**Dopo:**
```php
class Tenant extends BaseModel
```

### `modelli-factory-seeder-analisi-modulo-user.md` — Analisi Modelli, Factory e Seeder - Modulo User


# Analisi Modelli, Factory e Seeder - Modulo User

## Panoramica
Questo documento analizza tutti i modelli del modulo User verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

## Modelli Attivi e Business Logic

### Modelli Core Authentication (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **User** | ✅ UserFactory | ✅ UserSeeder | Core - Utente base del sistema |
| **Profile** | ✅ ProfileFactory | ❌ | Core - Profilo utente esteso |
| **Team** | ✅ TeamFactory | ❌ | Core - Team collaboration |
| **TeamUser** | ✅ TeamUserFactory | ❌ | Core - Relazione team-utente |
| **Tenant** | ✅ TenantFactory | ❌ | Core - Multi-tenancy |
| **Tenant

### `multi-org-sync-laraxot-provtv.md` — Sincronizzazione multi-organizzazione (laraxot + provtv)


# Sincronizzazione multi-organizzazione (laraxot + provtv)

## Cosa è stato fatto

Questo repository è tracciato da due remote GitHub (`laraxot` = org upstream canonica,
`provtv` = org operativa del progetto ptvx). Il 2026-07-21 è stata eseguita una
sincronizzazione completa seguendo `bashscripts/tools/prompts/02-gitmodules-sync.md`:
fetch di tutti i remote, quality gates (PHPStan L10, PHPMD), risincronizzazione dopo ogni modifica.

## Problemi riscontrati e risolti

- **Clone shallow**: il repo era stato clonato con storia troncata, causando push
  respinti (`did not receive expected object`). Fix: `git fetch --unshallow` su tutti i remote.
- **Storie scollegate ("unrelated histories")**: root commit diversi tra org.
  **2026-07-23:** `laraxot` = tip `3ea7273a` (`0 0`); `provtv` = unrela

### `navigation-translationses.md` — Correzioni Traduzioni Navigation - Modulo User


# Correzioni Traduzioni Navigation - Modulo User

## Data Intervento
**[DATE]** - Sistemazione traduzioni secondo regole DRY + KISS

## Problemi Identificati

### File: `lang/it/device.php`
**Problema**: Chiavi hardcoded con ".navigation" nella sezione navigation
```php
// ❌ PRIMA (Problematico)
'navigation' => [
    'label' => 'device.navigation',
    'group' => 'device.navigation', 
    'icon' => 'device.navigation',
]
```

**Soluzione**: Traduzioni localizzate e appropriate

### `optimization-recommendations-1.md` — Raccomandazioni di Ottimizzazione - Modulo User


# Raccomandazioni di Ottimizzazione - Modulo User

## 🎯 Stato Attuale e Problemi Critici

### ❌ PROBLEMI CRITICI IDENTIFICATI

#### 1. Documentazione Gigantesca e Frammentata
- **README.md**: 955 righe (troppo lungo per essere utile)
- **Duplicazioni**: Versioni HEAD/Incoming multiple
- **Collegamenti**: 500+ link nel README (confusione)
- **Struttura**: Informazioni sparse senza organizzazione logica

#### 2. Riusabilità Compromessa  
- **141+ occorrenze hardcoded** di "Quaeris"
- **210+ occorrenze** di `User::` senza XotData
- **Import diretti** da moduli project-specific
- **Path hardcoded** in documentazione

#### 3. Architettura Confusa

### `optimization-recommendations-raccomandazioni-ottimizzazione-modulo-user.md` — Raccomandazioni di Ottimizzazione - Modulo User


# Raccomandazioni di Ottimizzazione - Modulo User

## 🎯 Stato Attuale e Problemi Critici

### ❌ PROBLEMI CRITICI IDENTIFICATI

#### 1. Documentazione Gigantesca e Frammentata
- **README.md**: 955 righe (troppo lungo per essere utile)
- **Duplicazioni**: Versioni HEAD/Incoming multiple
- **Collegamenti**: 500+ link nel README (confusione)
- **Struttura**: Informazioni sparse senza organizzazione logica

#### 2. Riusabilità Compromessa
- **141+ occorrenze hardcoded** di "<nome progetto>"
- **210+ occorrenze** di `User::` senza XotData
- **Import diretti** da moduli project-specific
- **Path hardcoded** in documentazione

#### 3. Architettura Confusa

### `phpstan-array-types-fixes.md` — phpstan-array-types-fixes

- [Xot - PHPStan Missing Array Types](../Xot/docs/phpstan-missing-array-types-fixes.md)
- [Xot - PHPStan Critical Rules](../Xot/docs/phpstan-critical-rules.md)
- [docs_project - PHPStan Intouchable Rule](../../../docs_project/phpstan-intouchable-rule.md)

---

**Data Analisi**: Gennaio 2025  
**Errori Identificati**: ~45 errori nel modulo User  
**phpstan.neon**: ✅ INTOCCATO  
**Stato**: 📋 Analisi Completata - Pronto per Correzioni
---
module: theme
topic: phpstan-array-types-fixes
canonical: ../../../Themes/docs/shared-components/phpstan-array-types-fixes-Modules.md
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"

### `phpstan-compliance.md` — PHPStan Compliance - User Module


# PHPStan Compliance - User Module

## Status: ✅ FULLY COMPLIANT

**Analysis Date:** September 22, 2025
**PHPStan Level:** 9 (Maximum)
**Files Analyzed:** 772
**Errors Found:** 0

## Compliance Summary

The User module is fully compliant with PHPStan level 9 analysis, demonstrating:

- ✅ Rigorous type hints implementation
- ✅ Proper null handling
- ✅ Correct array structure definitions
- ✅ Filament 4.x compatibility
- ✅ Safe function usage
- ✅ Strict types declaration

### `phpstan-corrections-oauth-resources.md` — PHPStan Corrections - OAuth Resources


# PHPStan Corrections - OAuth Resources

**Data**: 2025-01-22
**Status**: In Progress
**Versione**: 1.0.0

## Correzioni Applicate

### OauthAccessTokenResource.php

#### Correzioni Namespace Filament 4
- `Forms\Components\Section` → `Schemas\Components\Section`
- `Forms\Components\Grid` → `Schemas\Components\Grid`
- Rimossi tutti i `->label()` hardcoded

#### Correzioni Type Safety
- Tipizzato `$record` come `OauthAccessToken` invece di `mixed`
- Corretto accesso a `$user->exists` con `method_exists()` check
- Tipizzato `$state` in `formatStateUsing` per `Carbon`

### `phpstan-final-progress.md` — PHPStan Level 10 - Progresso Finale


# PHPStan Level 10 - Progresso Finale

**Data**: 2025-01-22
**Status**: In Progress
**Versione**: 1.0.0

## 📊 Statistiche Progresso

### Errori Totali
- **Iniziale**: ~221 errori
- **Dopo correzioni OAuth**: 115 errori
- **Dopo correzioni namespace**: 34 errori
- **Dopo correzioni ActionInterface**: 17 errori
- **Attuale**: 15 errori
- **Riduzione Totale**: 206 errori risolti (93% di progresso)

## ✅ Correzioni Applicate

### Categoria 1: Namespace Filament 4

### `phpstan-fix-plan.md` — User Module - PHPStan Level 10 Fix Plan

# User Module - PHPStan Level 10 Fix Plan

## Analysis Date
2026-03-02

## Error Summary
**Total Errors**: 7+ errors across 10+ files

## Error Analysis

### 1. UserContract Property/Method Access (Major Impact)

**Files Affected**:
- `app/Models/Policies/UserPolicy.php` (Multiple lines)
- `app/Models/Policies/TeamPolicy.php` (Multiple lines)
- `app/Models/Policies/BaseUserPolicy.php` (Multiple lines)
- `app/Console/Commands/**/*.php` (Multiple lines)
- `app/Actions/Passport/**/*.php` (Multiple lines)
- `app/Actions/Socialite/**/*.php` (Multiple lines)


### `phpstan-fixes.deprecated.md` — phpstan-fixes.deprecated


> Questo file è stato rinominato in [phpstan-fixes-.deprecated.md](./phpstan-fixes.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

### `phpstan-progress-report.md` — phpstan-progress-report

*Ultimo aggiornamento: 2025-01-22*
---
module: theme
topic: phpstan-progress-report
canonical: ../../../Themes/docs/shared-components/phpstan-progress-report.md
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

See canonical documentation: ../../../Themes/docs/shared-components/phpstan-progress-report.md

### `ponytail-audit.deprecated.md` — ponytail-audit.deprecated


> Questo file è stato rinominato in [ponytail-audit-.deprecated.md](./ponytail-audit.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

### `profile-management-2.md` — Profile Management in Laravel Modules


# Profile Management in Laravel Modules

## Overview
This document outlines the best practices for managing user profiles within a Laravel module, allowing users to view and update their personal information.

## Key Principles
1. **User Control**: Enable users to manage their profile data securely and easily.
2. **Data Integrity**: Ensure profile updates are validated to maintain data quality.
3. **Privacy**: Protect sensitive user information with appropriate access controls.

## Implementation Guidelines
### 1. Profile View
- Provide a dedicated page or section for users to view their profile information.
  ```blade
  <!-- Example Blade Profile View -->
  <div>
      <h1>{{ auth()->user()->name }}</h1>
      <p>Email: {{ auth()->user()->email }}</p>
  </div>

### `profile-management.md` — Profile Management in Laravel Modules


# Profile Management in Laravel Modules

## Overview
This document outlines the best practices for managing user profiles within a Laravel module, allowing users to view and update their personal information.

## Key Principles
1. **User Control**: Enable users to manage their profile data securely and easily.
2. **Data Integrity**: Ensure profile updates are validated to maintain data quality.
3. **Privacy**: Protect sensitive user information with appropriate access controls.

## Implementation Guidelines
### 1. Profile View
- Provide a dedicated page or section for users to view their profile information.
  ```blade
  <!-- Example Blade Profile View -->
  <div>
      <h1>{{ auth()->user()->name }}</h1>
      <p>Email: {{ auth()->user()->email }}</p>
  </div>

### `profile_management.md` — Profile Management in Laravel Modules


# Profile Management in Laravel Modules

## Overview
This document outlines the best practices for managing user profiles within a Laravel module, allowing users to view and update their personal information.

## Key Principles
1. **User Control**: Enable users to manage their profile data securely and easily.
2. **Data Integrity**: Ensure profile updates are validated to maintain data quality.
3. **Privacy**: Protect sensitive user information with appropriate access controls.

## Implementation Guidelines
### 1. Profile View
- Provide a dedicated page or section for users to view their profile information.
  ```blade
  <!-- Example Blade Profile View -->
  <div>
      <h1>{{ auth()->user()->name }}</h1>
      <p>Email: {{ auth()->user()->email }}</p>
  </div>

### `quality-gates-28.md` — Quality Gates Analysis — laravel/Modules/User


# Quality Gates Analysis — laravel/Modules/User

## Execution Summary

**Date:** 2026-07-28  
**Executor:** Claude Code (Session continuation)  
**Scope:** Entire `laravel/Modules/User` directory  
**Tools:** PHPStan L10, PHPMD, PHP Insights

---

## 1. LFS Issue Resolution ✅

### Problem
Git push failed with "GH008: Your push referenced at least 11 unknown Git LFS objects"

### Root Cause
11 image files tracked as Git LFS pointers (in commit 4547061) but LFS objects missing from filesystem.


### `quality-gates.md` — Quality Gates Analysis — laravel/Modules/User


# Quality Gates Analysis — laravel/Modules/User

## Execution Summary

**Date:** 2026-07-28  
**Executor:** Claude Code (Session continuation)  
**Scope:** Entire `laravel/Modules/User` directory  
**Tools:** PHPStan L10, PHPMD, PHP Insights

---

## 1. LFS Issue Resolution ✅

### Problem
Git push failed with "GH008: Your push referenced at least 11 unknown Git LFS objects"

### Root Cause
11 image files tracked as Git LFS pointers (in commit 4547061) but LFS objects missing from filesystem.


### `quality-status.md` — Modulo User — Stato Qualità


# Modulo User — Stato Qualità

## Status Summary

| Aspetto | Status | Ultimo Aggiornamento |
|---------|--------|----------------------|
| **Merge Conflicts** | ✅ Risolti | 2026-07-08 |
| **PHPStan `app/` lvl10** | ✅ OK | 2026-07-08 |
| **PHP Insights `app/`** | ✅ OK | 2026-07-08 |
| **PHPMD** | ⚠️ Warning noti (StaticAccess, complexity) | 2026-07-08 |
| **Pest** | ✅ Unit HasTeams + DebugConfig su MySQL | 2026-07-08 |
| **Git push** | ⚠️ Richiede `pull --rebase` prima di push | 2026-07-08 |
| **Documentazione** | ✅ Aggiornata | 2026-07-08 |

## PHPStan

```bash
cd laravel
XDEBUG_MODE=off ./vendor/bin/phpstan analyse Modules/User/app --level=10

### `quality.md` — User Module - Quality Status (November 2025)


# User Module - Quality Status (November 2025)

## 🎯 Overview

Modulo critico per autenticazione ridotto da 13 errori a ~5 errori PHPStan livello max.

## 📊 Static Analysis Results

### PHPStan Level MAX ⚠️
```bash
Status: IMPROVED (13 → ~5 errors)
Priority: CRITICAL (authentication/authorization module)
```

## ✅ Fixes Applied

### 1. ChangeTypeCommand.php
**Issue**: Access to undefined method `BackedEnum::getLabel()` + mixed type operations


### `redundancy-audit-21.md` — User redundancy audit 2026-05-21


# User redundancy audit 2026-05-21

High-risk findings:
- Duplicate FQCNs exist in both root-level folders and `app/`: `CreateUserAction`, `UserRegistered`, ownership use-case contracts.
- Duplicate factory path: `Database/factories/DeviceProfileFactory.php` and `database/factories/DeviceProfileFactory.php`.
- Several migrations are byte-identical or near-identical with different timestamps, including teams, devices, team_user, tenant_user, roles, permissions, and model_has_roles.
- UI components are byte-identical to `Modules/UI`, including button, modal, input, checkbox, badge, link, nav-link, text-link, placeholder, layout, and marketing components.
- Docs include case-only duplicates such as `QUERY_OPTIMIZATION_ANALYSIS.md` and `query_optimization_analysis.md`.

Risk:
- Duplicate FQCN

### `redundancy-audit.deprecated.md` — redundancy-audit.deprecated


> Questo file è stato rinominato in [redundancy-audit-.deprecated.md](./redundancy-audit.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

### `redundancy-audit.md` — User redundancy audit 2026-05-21


# User redundancy audit 2026-05-21

High-risk findings:
- Duplicate FQCNs exist in both root-level folders and `app/`: `CreateUserAction`, `UserRegistered`, ownership use-case contracts.
- Duplicate factory path: `Database/factories/DeviceProfileFactory.php` and `database/factories/DeviceProfileFactory.php`.
- Several migrations are byte-identical or near-identical with different timestamps, including teams, devices, team_user, tenant_user, roles, permissions, and model_has_roles.
- UI components are byte-identical to `Modules/UI`, including button, modal, input, checkbox, badge, link, nav-link, text-link, placeholder, layout, and marketing components.
- Docs include case-only duplicates such as `query-optimization-analysis.md` and `query_optimization-analysis-2.md`.

Risk:
- Duplicate FQ

### `redundancy-fixes.md` — Correzioni Ridondanze - Gennaio 2026


See canonical documentation: ../../../Themes/docs/shared-components/redundancy-fixes-january.md
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
status: draft
---

# Correzioni Ridondanze - Gennaio 2026

## Problema Identificato

Durante l'implementazione della gestione completa di Passport, sono state introdotte due ridondanze critiche che violano il principio DRY:

1. **HasXotTable ridondante** in RelationManager
2. **Passport policies** registrate in `UserServiceProvider` invece che in `PassportServiceProvider`

## Correzioni Applicate

### 1. Rimozione HasXotTable Ridondante

### `registration-widget-documentation.md` — Registration Widget Documentation


# Registration Widget Documentation

## Overview

Il file `RegistrationWidget.php` si trova in `/var/www/html/<nome progetto>/laravel/Modules/User/app/Filament/Widgets/RegistrationWidget.php`. Questo widget è utilizzato per la registrazione di diversi tipi di utenti in applicazioni basate su Laravel con Filament. Il modulo `User` è progettato per essere riutilizzabile in vari progetti, quindi la logica del widget deve essere flessibile e adattabile a contesti diversi.

## Current Issues

Dopo aver esaminato il codice, ho notato che manca la parte relativa al salvataggio vero e proprio dei dati dell'utente e all'impostazione dello stato dell'utente dopo la registrazione. Questo è essenziale per completare il flusso di registrazione. Inoltre, il widget deve gestire diversi tipi di utenti, q

### `relazioni-utenti-team.md` — Relazione utenti-team: tabella pivot `doctor_team`

# Relazione utenti-team: tabella pivot `doctor_team`

## Contesto
Questa documentazione descrive la relazione many-to-many tra utenti e team nel modulo User. La tabella pivot `doctor_team` è necessaria per collegare utenti e team secondo le convenzioni del progetto.

## Errore riscontrato
**Errore:** Tabella `doctor_team` mancante nel database, causava QueryException nelle relazioni Eloquent.

## Soluzione
- Creata la migrazione per la tabella `doctor_team` estendendo `XotBaseMigration`.
- Seguite le best practice documentate in [docs/database-migrations.md](mdc:../../../../docs/database-migrations.md).

## Collegamenti
- [Documentazione generale sulle migrazioni](mdc:../../../../docs/database-migrations.md)
- [Best practice XotBaseMigration](migrations.md)

---

**Collegamento bidireziona

### `roadmap.md` — User Module - Complete Roadmap 2026


# User Module - Complete Roadmap 2026

**Generated**: 2026-01-02
**Status**: Authentication & Authorization Foundation
**Methodology**: Super Mucca (DRY + KISS + Deep Understanding)
**PHPStan Level**: 10 ✅ (0 errors)

---

## 🎯 **MODULE IDENTITY**

### **Domain**: Authentication & Authorization
### **Purpose**: Enterprise-grade security and user management foundation
### **Philosophy**: "Security is not a feature - it's the foundation"

**Core Mission**: Provide bulletproof authentication, granular authorization, and seamless multi-tenant user management that scales from startup to enterprise while maintaining zero-compromise security.

---


### `session-management-2.md` — Gestione delle Sessioni


# Gestione delle Sessioni

## Panoramica
Questo documento fornisce linee guida per la gestione delle sessioni utente all'interno di un modulo Laravel, garantendo una gestione sicura ed efficiente dello stato utente.

## Principi Chiave
1. **Sicurezza**: Proteggere i dati di sessione per prevenire l'accesso o la manipolazione non autorizzati.
2. **Esperienza Utente**: Mantenere lo stato di sessione per fornire un'esperienza senza interruzioni tra le pagine.
3. **Prestazioni**: Ottimizzare l'archiviazione delle sessioni per minimizzare l'impatto sulla velocità dell'applicazione.

## Linee Guida per l'Implementazione
### 1. Configurazione della Sessione
- Configurare le impostazioni della sessione nel file `config/session.php` di Laravel per definire le opzioni di archiviazione, durata e sic

### `session-management.md` — Gestione delle Sessioni


# Gestione delle Sessioni

## Panoramica
Questo documento fornisce linee guida per la gestione delle sessioni utente all'interno di un modulo Laravel, garantendo una gestione sicura ed efficiente dello stato utente.

## Principi Chiave
1. **Sicurezza**: Proteggere i dati di sessione per prevenire l'accesso o la manipolazione non autorizzati.
2. **Esperienza Utente**: Mantenere lo stato di sessione per fornire un'esperienza senza interruzioni tra le pagine.
3. **Prestazioni**: Ottimizzare l'archiviazione delle sessioni per minimizzare l'impatto sulla velocità dell'applicazione.

## Linee Guida per l'Implementazione
### 1. Configurazione della Sessione
- Configurare le impostazioni della sessione nel file `config/session.php` di Laravel per definire le opzioni di archiviazione, durata e sic

### `session_management.md` — Gestione delle Sessioni


# Gestione delle Sessioni

## Panoramica
Questo documento fornisce linee guida per la gestione delle sessioni utente all'interno di un modulo Laravel, garantendo una gestione sicura ed efficiente dello stato utente.

## Principi Chiave
1. **Sicurezza**: Proteggere i dati di sessione per prevenire l'accesso o la manipolazione non autorizzati.
2. **Esperienza Utente**: Mantenere lo stato di sessione per fornire un'esperienza senza interruzioni tra le pagine.
3. **Prestazioni**: Ottimizzare l'archiviazione delle sessioni per minimizzare l'impatto sulla velocità dell'applicazione.

## Linee Guida per l'Implementazione
### 1. Configurazione della Sessione
- Configurare le impostazioni della sessione nel file `config/session.php` di Laravel per definire le opzioni di archiviazione, durata e sic

### `status-blockers-28.md` — User Module — Status & Critical Blockers (2026-07-28)


# User Module — Status & Critical Blockers (2026-07-28)

## Executive Summary

User module has **2 critical infrastructure blockers** preventing completion of quality gates:

1. **Git Push Blocked** — Git LFS infrastructure inconsistency between remotes
2. **PHPStan L10 Incomplete** — 48 type errors require deeper investigation or framework updates

Both require escalation beyond forward-only git discipline.

---

## Blocker 1: Git LFS Object Storage Failure ⛔

**Status:** BLOCKED_ON_INFRASTRUCTURE  
**Impact:** Cannot push code to remote (provtv/module_user_fila5)  
**Severity:** CRITICAL


### `status-blockers.md` — User Module — Status & Critical Blockers (2026-07-28)


# User Module — Status & Critical Blockers (2026-07-28)

## Executive Summary

User module has **2 critical infrastructure blockers** preventing completion of quality gates:

1. **Git Push Blocked** — Git LFS infrastructure inconsistency between remotes
2. **PHPStan L10 Incomplete** — 48 type errors require deeper investigation or framework updates

Both require escalation beyond forward-only git discipline.

---

## Blocker 1: Git LFS Object Storage Failure ⛔

**Status:** BLOCKED_ON_INFRASTRUCTURE  
**Impact:** Cannot push code to remote (provtv/module_user_fila5)  
**Severity:** CRITICAL


### `stories/06-phpstan-cleanup-user.story.md` — [STORY] PHPStan cleanup modulo User


# [STORY] PHPStan cleanup modulo User

## User Request

> «sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalita', non sull'errore;
> aumenta la qualita' del codice; usa enum al posto delle costanti».

Gruppo: `User` — 108 errori in 43 file (`laravel/Modules/User/**`), livello `max`.

## Analysis

Ogni segnalazione e' stata letta come sintomo dello *scopo* del codice, non come riga da zittire.

| Area | Scopo del codice | Cosa diceva l'errore davvero |
|------|------------------|------------------------------|
| Migrazione `2026_10_05_174817_create_permission_tables` (+ 2 copie legacy) | Creare le tabelle Spatie **con i nomi di `config/permission.php`** (immutabili: `model_has_permission`, ...) | `config()` e' `mixed`: i `@var` inline erano finti e PHPStan (`

### `stories/10.3.retire-auth-livewire-twins.story.md` — 10.3: Ritiro auth Livewire HTTP (gemelli)


# 10.3: Ritiro auth Livewire HTTP (gemelli)

**Story ID:** 10.3  
**Epic:** 10 — Http/Livewire restante → widget  

**Epic:** 10: Http/Livewire restante → widget  
**Slug:** retire-auth-livewire-twins  
**Status:** done

> **Non implementare ora.** Non toccare `AdminPanelProvider`.

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [laraxot/module_user_fila5#100](https://github.com/laraxot/module_user_fila5/issues/100) | Campagna padre |
| [discussions/101](https://github.com/laraxot/module_user_fila5/discussions/101) | Architettura widget-only |

## Story

### `stories/2.1.profile-contract-migration.story.md` — Story 2.1: User/Profile Contract Migration — User Module

# Story 2.1: User/Profile Contract Migration — User Module

**Status**: awaiting-analysis
**Module**: User (core, used by Lang + others)
**Pattern**: Replace <nome progetto>\Profile with Xot\Contracts\ProfileContract
**Effort**: TBD (depends on scope)
**Owned by**: TBD (high priority)

## Rationale

User module contains ProfileContract. Earlier session (Lang fix 2026-09-06) replaced <nome progetto>\Profile with XotContract globally. Need to verify User module itself exports the correct contract and that all references are updated.

## Discovery

- Lang module: Replaced <nome progetto>\Profile with Xot\Contracts\ProfileContract FQCN
- User module: Need to scan for:
  - Old <nome progetto>\Profile references
  - ProfileContract interface definition
  - FQCN consistency across module


### `stories/3.11.admin-manual-email-verification.story.md` — 3.11: Admin — verifica manuale email account (nessuna mail inviata)


# 3.11: Admin — verifica manuale email account (nessuna mail inviata)

**Story ID:** 3.11
**Epic:** 3 — Access Control & Security
**Slug:** admin-manual-email-verification
**Status:** done

## Story

Come amministratore del pannello Filament,
voglio un bottone/azione su ogni account (in `EditUser` e/o nella tabella `ListUsers`) che marchi l'email come verificata con un click,
così da poter sbloccare un account bloccato da `email-verification/prompt` senza dover inviare (o far inviare) nessuna email di verifica reale.

## Contesto / trigger

In produzione (manager.<nome progetto>.it), dopo aver configurato il driver SMS in Impostazioni ed essere loggato come admin, l'utente è stato reindirizzato a `/<nome progetto>/admin/email-verification/prompt` mentre tentava di lanciare il comando di m

### `stories/9.4.super-admin-widget-tests.story.md` — 9.4: Test Pest SuperAdmin widget


# 9.4: Test Pest SuperAdmin widget

**Story ID:** 9.4  
**Epic:** 9 — SuperAdmin user-menu widget  

**Epic:** 9: SuperAdmin user-menu widget  
**Slug:** super-admin-widget-tests  
**Status:** ready-for-dev

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| DA CREARE | issue `laraxot/module_user_fila5` |
| DA CREARE | discussion |

```bash
gh -R laraxot/module_user_fila5 issue create --title "9.4 Pest SuperAdminWidget" --body "Canon: laravel/Modules/User/docs/stories/9.4.super-admin-widget-tests.story.md"
```

### `stories/auth-i18n-all-locales-07.story.md` — Pagine auth e segnalazioni in tutte le lingue (it, en, de, es)

# Pagine auth e segnalazioni in tutte le lingue (it, en, de, es)

- Stato: done (2026-10-07)
- Fase BMAD: Quick Flow (audit sistematico, fix, test di regressione)
- Owner: Modules/User (lang auth), Modules/Fixcity (lang ticket/global), tema Sixteen (lang navigation, view logout)

## Problema

`/en/auth/login` era in italiano. Causa strutturale: `fallback_locale = it`, quindi una chiave mancante in en/de/es mostra l'italiano
senza errori. Il difetto riguardava tutte le lingue e piu' pagine.

## Metodo

`bashscripts/tools/i18n/audit-locales.py` (vedi `bashscripts/docs/i18n-locale-audit.md`): per ogni pagina e lingua confronta le righe
visibili con la stessa pagina in italiano (identiche = non tradotte) e cerca chiavi grezze `ns::gruppo.chiave`.

## Trovato e corretto

- `/auth/password/reset

### `stories/auth-pages-i18n-en-de-es-.story.md` — Login e registrazione in inglese, tedesco e spagnolo

# Login e registrazione in inglese, tedesco e spagnolo

- Stato: done (2026-10-07), con aperti elencati sotto
- Fase BMAD: Quick Flow (analisi, fix, verifica a browser e test)
- Owner: Modules/User (lang), Themes/Sixteen (view)
- Collegata a: [login-page-it-translations-fix-2026-10-07.story.md](./login-page-it-translations-fix-2026-10-07.story.md)
  (la sua voce "Aperto" sui locali non italiani e' chiusa qui)

## Problema

`/en/auth/login` mostrava titolo e tutti i testi in italiano, e le etichette dei campi come chiavi
grezze minuscole (`email*`, `password*`, `remember` due volte). `de` e `es` avevano lo stesso difetto.

## Cause radice

1. `login_page.*` mancava in en/de/es e `register_page.*` in de/es: Laravel ricade sul locale
   di fallback (`it`).
2. Le 4 chiavi `login.no_account`, `

### `stories/auth-pages-i18n-en-de-es.story.md` — Login e registrazione in inglese, tedesco e spagnolo

# Login e registrazione in inglese, tedesco e spagnolo

- Stato: done (2026-10-07), con aperti elencati sotto
- Fase BMAD: Quick Flow (analisi, fix, verifica a browser e test)
- Owner: Modules/User (lang), Themes/Sixteen (view)
- Collegata a: [login-page-it-translations-fix-2026-10-07.story.md](./login-page-it-translations-fix-2026-10-07.story.md)
  (la sua voce "Aperto" sui locali non italiani e' chiusa qui)

## Problema

`/en/auth/login` mostrava titolo e tutti i testi in italiano, e le etichette dei campi come chiavi
grezze minuscole (`email*`, `password*`, `remember` due volte). `de` e `es` avevano lo stesso difetto.

## Cause radice

1. `login_page.*` mancava in en/de/es e `register_page.*` in de/es: Laravel ricade sul locale
   di fallback (`it`).
2. Le 4 chiavi `login.no_account`, `

### `stories/cache-store-env-var-test-infra-21.story.md` — phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE


# phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE

## Contesto

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

## Causa radice

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.

### `stories/cache-store-env-var-test-infra.story.md` — phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE


# phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE

## Contesto

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table '<nome progetto>_data_test.cache' doesn't exist

```

## Causa radice

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />`: nessun effetto,

### `stories/continuation-11.story.md` — User Module — Continuation Task

# User Module — Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`

### `stories/dashboard-lang-collateral-damage-21.story.md` — STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a


# STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a

## Contesto

Utente ha riportato un `TypeError` reale (report Laravel/Filament completo:
stack trace, request, query log) su `GET /user/admin`,
`192.168.1.35:8000`, PHP 8.4.25, Laravel 13.26.1:

```
array_replace_recursive(): Argument #2 must be of type array, int given
```

`vendor/laravel/framework/.../Translation/FileLoader.php:129`, dentro
`loadNamespaceOverrides()`, chiamato da
`Modules/Lang/app/Actions/Filament/AutoLabelAction.php:113` (`trans($label_key)`),
agganciato via `Action::configureUsing()` in `LangServiceProvider` a OGNI
Filament Action — incluse le action del menu utente sulla Dashboard, da cui il 500.

## Root cause

### `stories/docs-index-audit.story.md` — Story: audit indice documentazione (Modules/User/docs)


# Story: audit indice documentazione (Modules/User/docs)

## User story

Come manutentore del modulo User, voglio un `docs/index.md` organizzato per argomento su tutti i ~3238 file `.md` presenti, cosi' da poter trovare la documentazione corrente senza scorrere manualmente le cartelle `archive/`, `legacy/`, `wiki-archive/` e le decine di varianti duplicate (`-1`, `_underscore`, `.deprecated`, snapshot datati).

## Acceptance criteria

- [x] `docs/index.md` creato/aggiornato con 26 sezioni tematiche e link relativi a 1170 file attivi (root + sottocartelle)
- [x] Nessun file `.md` esistente rinominato, spostato o cancellato
- [x] Duplicati e contenuto storico raggruppati sotto "Storico / da consolidare" (cartelle di archivio in blocco con conteggio, varianti root/sottocartella per cluster, 

### `stories/docs-merge-conflict-markers-cleanup.story.md` — User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice


# User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice

# User: marker di conflitto git residui in docs/: pulizia + aggiornamento indice

## Contesto

Story figlia del follow-up second-brain segnalato (ma non eseguito) in
`uppercase-root-dirs-database-application.story.md`: "`Modules/User/docs/` ha
rumore evidente da ripulire in una story dedicata". Task delegato con lock
`laravel/Modules/User:docs` (non l'intero modulo — un'altra sessione lavorava

`laravel/Modules/User:docs` (non l'intero modulo: un'altra sessione lavorava
in parallelo su `Application/`/`Database/` a root modulo, esplicitamente
esclusi da questa story).

## Investigazione

Il comando di ricerca inizialmente suggerito
(`grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/`) dava troppi falsi

### `stories/docs-user-studio-e-ingressi.story.md` — User: studio del modulo, ingressi docs e cause dei link rotti


# User: studio del modulo, ingressi docs e cause dei link rotti

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

## Richiesta

Studiare `laravel/Modules/User`, confrontare codice e `docs/`, correggere gli ingressi con fatti verificati e spiegare perche' i link
sono rotti in massa (audit di partenza: 3360 file `.md`, 1538 nella radice, 16149 link, 56% rotti, 632 stub, 1100 corpi duplicati).
Vietato spostare, rinominare o cancellare file e lanciare `dups --fix`.

## Analisi

**Il modulo.** `Modules\User`: 50 modelli e 39 policy, 14 trait, 59 Actions, 232 file Filament (26 risorse), 14 componenti Livewire,
16 comandi Artisan, 102 migrazioni, 32 cartelle `lang/`, 316 file in `tests/` (185 `.php`). Rotte caricate: `POST /logout`,
`P

### `stories/form-column-parity.story.md` — Story: parita' Forms/Components ↔ Tables/Columns (User)


# Story: parita' Forms/Components ↔ Tables/Columns (User)

## User story

Come sviluppatore del modulo User,
voglio `UserColumn` e `SingleRoleSelectColumn` come gemelli di `UserSection` e `SingleRoleSelect`,
allineandomi alla regola piattaforma gia' applicata in Ptv.

## Acceptance criteria

- [x] `UserColumn` raggruppa `first_name`, `last_name`, `email`
- [x] `SingleRoleSelectColumn` riusa le stesse opzioni di `SingleRoleSelect`
- [x] Test `FormColumnParityTest` verde
- [x] Documentazione [form-column-parity.md](../form-column-parity.md)

## Riferimenti

- [form-column-parity.md](../form-column-parity.md)
- [Ptv form-column-parity.md](../form-column-parity.md)

### `stories/login-page-it-translations-fix-07.story.md` — Login FO /it/auth/login: traduzioni mancanti e copy errato

# Login FO /it/auth/login: traduzioni mancanti e copy errato

- Stato: done (2026-10-07)
- Fase BMAD: Quick Flow (analisi, fix, verifica)
- Owner: Modules/User (lang, UserForm), tema Sixteen (view widget)

## Problema

La pagina mostrava 12 chiavi grezze (`user::login.no_account`, `user::auth.login_page.*`),
il bottone in inglese ("Login"), "Parola d'ordine" al posto di "Password" e la regola
di registrazione ("Minimo 12 caratteri...") sotto la password del login.

## Cause radice

1. `lang/it/login.php` svuotato nel commit 6c1a42617: persi `no_account`, `register_now`,
   `forgot_password_text`, `reset_it`.
2. `user::auth.login_page.*` non esisteva in nessun lang file.
3. `Modules/Fixcity/lang/it.json`: `"Password": "Parola d'ordine"` (override globale).
4. `UserForm` e' condiviso da logi

### `stories/login-unknown-database-fixcity-user-07.story.md` — Login FO: Unknown database 'fixcity_user'

# Login FO: Unknown database 'fixcity_user'

- Stato: parziale (2026-10-07)
- Fase BMAD: Quick Flow (investigate, fix, verifica)
- Owner: Modules/User (connessione `user`), toccati Media, Rating, Fixcity (migrazioni)

## Problema

`POST /livewire/update` da `/it/auth/login`: `SQLSTATE[1049] Unknown database 'fixcity_user'`
in `LoginWidget::login()` (`Auth::attempt`).

## Causa radice

I database `fixcity_user` e `fixcity_data` non esistevano su MariaDB locale (solo `fixcity_data_test`).
Non e' un bug di codice. Lo script citato dalla wiki (`provision-local-mysql.sh`) non esiste piu'.

## Azioni

- `CREATE DATABASE IF NOT EXISTS` per `fixcity_user` e `fixcity_data` (utf8mb4_unicode_ci, come `trade_*`).
- `php artisan migrate --database=user`: su DB fresco falliva per migrazioni raw (`Schema

### `stories/logout-post-localized-route-07.story.md` — Logout: POST /{lang}/auth/logout rispondeva 405

# Logout: POST /{lang}/auth/logout rispondeva 405

- Stato: done (2026-10-07)
- Fase BMAD: Quick Flow (errore da trace, causa, fix, verifica HTTP)
- Owner: Modules/User (`LogoutAction`), route dell'app (`laravel/routes/web.php`)

## Problema

`MethodNotAllowedHttpException`: "The POST method is not supported for route it/auth/logout.
Supported methods: GET, HEAD." Gli header del tema inviano un form POST con CSRF a `route('logout')`.

## Cause radice

1. `route('logout')` e' la pagina Folio `auth/logout`, che accetta solo GET/HEAD.
2. L'handler POST esisteva ma in `Modules/User/routes/web.php`, che **non viene mai caricato**:
   `XotBaseRouteServiceProvider::map()` e' disabilitato di proposito ("Folio + Volt").
3. `LogoutAction` faceva `redirect()->route('home')`, route inesistente: avrebb

### `stories/phpstan-merge-bootstrap.story.md` — User: PHP merge-marker bootstrap


# User: PHP merge-marker bootstrap

## GateGuard (first touch)

1. **Existing related docs (not duplicates of this scope):**
   - `docs-merge-conflict-markers-cleanup.story.md` — solo `docs/`, già done
   - `resolve-conflict-markers-user-app-tests.story.md` — 10 file storici, status blocked-verification; inventory attuale è 150 PHP
   - `resolve-conflict-markers-user-lang.story.md` — 6 file lang storici
   - `user-nested-conflict-marker-cleanup.story.md` — cleanup nested docs/markers legacy
2. **Linked from:** claim table di questa lane swarm; riferimenti crociati nelle story `supersedes`/`related` sopra; write-back progress in questa story.
3. **Perché nuovo file:** nome canonico richiesto dal task multi-agente (`phpstan-merge-bootstrap.story.md`) con claim table su **tutti** i PHP User 

### `stories/phpstan-modules-zero-remediation.story.md` — PHPStan zero errori nel modulo User


# PHPStan zero errori nel modulo User

## Scopo

Portare a zero gli errori di `phpstan analyse Modules` nel perimetro `laravel/Modules/User/`, correggendo la sorgente e non il messaggio: niente `@phpstan-ignore*`, niente baseline, niente `mixed` come scorciatoia, niente modifiche a `laravel/phpstan.neon`. L'inventario di partenza contava 96 errori in 7 file, di cui 91 in due test Pest (`tests/Unit/PermissionTest.php` e `tests/Feature/Filament/Resources/UserResourceTest.php`).

Ogni test deve continuare a guardare lo stesso comportamento; Pest non e' eseguibile in questo ambiente (vedi Verifica).

## Causa alla sorgente

**1. `PermissionTest.php` (61 errori, `property.nonObject`, `method.nonObject`, `offsetAccess.nonOffsetAccessible`, `argument.type`).**
Il test voleva dare a ogni caso un 

### `stories/register-logout-verify-email-07.story.md` — Registrazione, logout e verifica email (FO)

# Registrazione, logout e verifica email (FO)

- Stato: done (2026-10-07)
- Fase BMAD: Quick Flow (investigate, fix, verifica nel browser reale)
- Owner: Modules/User; toccati Notify (mail), Themes/Sixteen (Folio, header)

## Problemi trovati

1. Logout: gli header POSTano a `route('logout')`, che e la pagina Folio `auth/logout` (solo GET): `405 Method Not Allowed`.
   `LogoutAction` esisteva ma non era collegata a nessuna route e rimandava a `route('home')`, inesistente.
2. Da `/en` il form di logout puntava a `/it/auth/logout` (la route Folio risolve sempre il locale di default).
3. Registrazione: utente creato ma risposta 500, nessuna mail: `verification.verify` non definita; poi layout mail rotto
   (`html_layout_path` NULL, sintassi Handlebars in un motore Mustache), poi template di v

### `stories/register-page-ui-ux-07.story.md` — Registrazione FO /it/auth/register: traduzioni, struttura card, mobile

# Registrazione FO /it/auth/register: traduzioni, struttura card, mobile

- Stato: done (2026-10-07). Parte posta: vedi `../auth-register-email.md`
- Fase BMAD: Quick Flow (analisi, fix, verifica nel browser)
- Owner: Modules/User (lang, widget), tema Sixteen (view e CSS)

## Problema

9 chiavi `user::...` grezze (titolo, sottotitolo, sidebar, pulsante, "hai gia' un account"), quattro riquadri annidati,
contenuto tagliato su mobile, campo password senza larghezza per colpa del pulsante "Mostra password",
CTA come contorno bianco mentre il login ha il CTA pieno.

## Cause radice

1. Chiavi mai definite in `lang/it` (`auth.register_page.*` e `registration.actions.register.*`, `registration.already_registered`).
2. `register.blade.php` del widget annidava `x-filament::section` e padding dentr

### `stories/roles-teams-scoping-disabled-by-override.md` — Story: il team scoping dei ruoli e' disattivato da un override di `roles()`


# Story: il team scoping dei ruoli e' disattivato da un override di `roles()`

## GitHub (tracciamento)

Repository letto con `cd laravel/Modules/User && git remote -v`:
**`laraxot/module_user_fila5`**.

| Risorsa | Stato | URL |
|---|---|---|
| Issue | DA CREARE | https://github.com/laraxot/module_user_fila5/issues |
| Discussion | DA CREARE | https://github.com/laraxot/module_user_fila5/discussions |

`gh` non e' autenticato in questa sessione e i repository sono privati.

## Story

Come **responsabile della sicurezza di una piattaforma multi-tenant**, voglio
**che un ruolo assegnato a un utente dentro un tenant valga solo dentro quel
tenant**, cosi' che **l'isolamento fra clienti non dipenda da quale schermata si

### `stories/superadmin-widget-crown-icons-21.story.md` — SuperAdminWidget: icone corona + fix bug reale @svg()


# SuperAdminWidget: icone corona + fix bug reale @svg()

## Richiesta

"metti una icona stile marvel per superadmin, qualcosa se vuoi divertente elegante
stile outline, con leggera animazione fatti i 2 svg" — evoluzione della story
precedente (`superadmin-widget-icons-2026-09-21.story.md`).

Nota copyright: nessun logo Marvel riprodotto (rischio trademark). Direzione presa:
corona outline generica (tema "super"-admin), non un personaggio specifico.

## Bug reale trovato e corretto

Durante l'ennesima riscrittura concorrente del file (5a+ versione della stessa
sessione pomeridiana), e' comparsa questa chiamata:

```blade
@svg('user::svg.super-admin', 'w-7 h-7 ...')
```

### `stories/superadmin-widget-icons-21.story.md` — SuperAdminWidget: icone piu' adeguate


# SuperAdminWidget: icone piu' adeguate

## Richiesta

"sul filament widget superuser devi migliorare le 2 icone .. magari qualcosa di piu'
adeguato" — icone originali (`git diff` verso HEAD): `fas-chess-king` (FontAwesome)
usata due volte, seconda copia ruotata 180 gradi via CSS (`rotate-180`) per
rappresentare lo stato "negato". Design fragile: stessa icona, trucco CSS, nessun
significato visivo immediato.

## Race multi-agente sullo stesso file (5+ versioni in pochi minuti)

`Modules/User/resources/views/filament/widgets/profile/super-admin.blade.php` e'
stato riscritto da una sessione concorrente mentre lavoravo, in sequenza:

1. `user-superadmin` / `user-negate-superadmin` (icon set custom, mai registrato in
   `config/blade-icons.php` — nomi morti, probabile 404 icona)
2. `heroicon-

### `stories/superadmin-widget-negate-icon-fix-21.story.md` — SuperAdminWidget: icona "negato" ambigua, ripristinata a simbolo di divieto standard

# SuperAdminWidget: icona "negato" ambigua, ripristinata a simbolo di divieto standard

Status: done
Data: 2026-09-21
Modulo owner: User

## Richiesta

"sul filament widget superuser devi migliorare le 2 icone .. magari qualcosa di piu' adeguato".

## Analisi BMAD

**B (business)**: il widget `SuperAdminWidget` mostra un solo toggle icona, stato attivo (corona,
`color="warning"`) o negato (corona sbarrata, `color="danger"`). L'icona negata deve comunicare
"accesso vietato" a colpo d'occhio, non un'astrazione ambigua.

**M (model)**: icone risolte via `blade-ui-kit/blade-icons`, set `user` (prefix `user`, path
`Modules/User/resources/svg/`) — vedi `config/blade-icons.php` (sets vuoto in config, il set
`user` e' registrato altrove nel bootstrap Filament del modulo, confermato via
`app(\Blade

### `stories/user-hash-password-solo-nelle-actions.story.md` — Password hashate solo in un'Action


# Password hashate solo in un'Action

Fase BMAD: Dev (analisi chiusa, pronta per l'implementazione senza DB).

## Richiesta

Come maintainer del modulo User voglio che l'hash della password si calcoli in un solo posto (una Action piu' il mutator del model come rete di sicurezza), cosi' che widget, pagine e form Filament non decidano da soli come si cambia una password.

Il brief temeva un doppio hash per un cast `'password' => 'hashed'`. Quel cast non e' attivo. Il rischio vero e' un altro, ed e' piu' grave: vedi "Stato misurato".

## Scopo

Cambiare, reimpostare o creare una password deve sempre: hashare una volta sola, rinnovare la scadenza (`password_expires_at`), azzerare `is_otp`, ruotare il `remember_token` e lanciare `NewPasswordSet`. Oggi ogni sito lo fa a modo suo (alcuni dimenti

### `stories/user-module-closure-11.story.md` — User: chiusura modulo 2026-09-11


# User: chiusura modulo 2026-09-11

## Story

Come manutentore, voglio chiudere il modulo User secondo il protocollo
standard (pillar 5: phpstan + phpmd + phpinsights + pest, coverage.md,
commit+push su tutti i remote) dopo le modifiche fatte oggi in questo
modulo durante la saga `XotBaseManageRelatedRecords` (migrazione
`ManageRolePermissions` ai 5 hook, fix conflitto `git stash` in
`BaseProfilesTable.php`), così che l'utente non debba chiedermelo di nuovo
e le cose "da risolvere" restanti (root+User non ancora committati) siano
gestite subito, non rimandate con una domanda.

## Contesto / Baseline

`git status --porcelain` nel modulo User mostra un diff MOLTO più ampio
delle mie sole modifiche: ~50 file `Tables/*.php` toccati, 20 file
`.github/workflows/*` CANCELLATI, `.codeclimate.yml`

### `stories/user-nested-conflict-marker-cleanup-22.story.md` — User: marker di conflitto annidati residui + disposizione .wip/.corrected


# User: marker di conflitto annidati residui + disposizione .wip/.corrected

## Contesto

Audit richiesto dall'utente il 2026-09-22 sul repo indipendente
`laravel/Modules/User` (remote `laraxot` = `git@github.com:laraxot/module_user_fila5.git`,
branch `dev`). `git status` all'apertura: 9 file `M` non staged (nessun rebase attivo),
branch **diverged da laraxot/dev: 58 commit avanti, 79 indietro**.

Firma nota (memoria second brain `project-local-autocommit-daemon-per-module.md`):
uno script della famiglia `merge_remote_repo_2.sh`/`dummy_push()` ha eseguito merge
automatici che hanno committato marker letterali non risolti — **gia' presenti anche
sul remote `laraxot/dev`** (verificato con `git show laraxot/dev:<path>`, non solo
locale). Commit-hash ricorrenti nei marker: `87273113 (.)` (qua

### `stories/user-nested-conflict-marker-cleanup.story.md` — User: marker di conflitto annidati residui + disposizione .wip/.corrected


# User: marker di conflitto annidati residui + disposizione .wip/.corrected

## Contesto

Audit richiesto dall'utente il 2026-09-22 sul repo indipendente
`laravel/Modules/User` (remote `laraxot` = `git@github.com:laraxot/module_user_fila5.git`,
branch `dev`). `git status` all'apertura: 9 file `M` non staged (nessun rebase attivo),
branch **diverged da laraxot/dev: 58 commit avanti, 79 indietro**.

Firma nota (memoria second brain `project-local-autocommit-daemon-per-module.md`):
uno script della famiglia `merge_remote_repo_2.sh`/`dummy_push()` ha eseguito merge
automatici che hanno committato marker letterali non risolti — **gia' presenti anche
sul remote `laraxot/dev`** (verificato con `git show laraxot/dev:<path>`, non solo
locale). Commit-hash ricorrenti nei marker: `87273113 (.)` (qua

### `stories/user-pagine-appearance-salvataggio-o-nascondi.story.md` — Pagine Appearance di User: implementare il salvataggio o nasconderle


# Pagine Appearance di User: implementare il salvataggio o nasconderle

Fase BMAD: Analisi chiusa, in attesa della decisione dell'utente; poi Dev.

## Richiesta
Come maintainer del pannello `user::admin` voglio che ogni voce di menu faccia qualcosa di vero, cosi' che chi preme "Salva" non trovi un errore.
Oggi sei pagine del cluster Appearance sono nel menu e "Salva" lancia `LogicException`: il salvataggio non e' mai stato scritto e nessun codice legge quei valori.

## Scopo
Le sei pagine (Logo, Colors, Background, Alignment, Favicon, CustomCss) erano il pannello "aspetto" copiato da uno scaffold di terze parti (ipotesi, non verificabile: nessun pacchetto in `vendor`; i campi sono quelli tipici di un pannello auth: logo chiaro/scuro, 5 colori, sfondo con overlay, allineamento, favicon, CS

### `stories/user-passport-create-client-credentials-button.md` — STORY — Pulsante "Nuovo cliente OAuth" nella Passport Dashboard


# STORY — Pulsante "Nuovo cliente OAuth" nella Passport Dashboard

## Contesto

Emerso durante il ripristino del servizio invii automatici dopo il trasloco
server (vedi
[<nome progetto>-bulk-invite-job-resilience.md](../../laravel/Modules/<nome progetto>/docs/stories/<nome progetto>-bulk-invite-job-resilience.md)):
l'amministratore di questo server **non ha accesso SSH**. Onboardare un
nuovo cliente (es. un quinto cliente oltre ad ATS/Clara/Smat/Vivaservizi)
richiede oggi 3 passi, di cui uno bloccato:

1. Creare l'account utente — già possibile via UI, nessun problema
2. **Creare le credenziali OAuth con `php artisan passport:client --client`
   — BLOCCATO, richiede SSH**
3. Associare il client all'utente (`user_id`) — già possibile via UI,
   il form di modifica del client OAuth ha già q

### `stories/user-profile-volt-instanceof-wrong-user-class.md` — STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata


# STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata

## Contesto

Emersa due volte, in modo indipendente, in due sessioni concorrenti lo stesso
giorno (2026-09-03/04): un `phpstan analyse Modules` di routine segnalava 4
errori `cast.string` / `argument.type` / `method.nonObject` su
`ProfileEditVoltComponent.php` (mount/updateProfile/updatePassword/deleteAccount).

## Problema

`config/auth.php`:

```php
//'model' => env('AUTH_MODEL', Modules\User\Models\User::class),
'model' => Modules\<nome progetto>\Models\User::class,
```

Il model di auth reale e' `Modules\<nome progetto>\Models\User`, non

### `stories/user-quality-gate-04.story.md` — Story: Quality-gate closure — Modules/User (2026-09-04)

# Story: Quality-gate closure — Modules/User (2026-09-04)

## BMAD phase
Build + Measure (standing order pillar 5 — chiusura gate qualità di modulo).

## Contesto
PHPStan era già stato misurato a 0 errori su `Modules/User` in una sessione precedente della stessa
giornata (2026-09-04), con e senza path arg, dopo un refresh `ide-helper:generate/meta/models`. Questa
story copre il resto del gate: phpmd, phpinsights (verificato non disponibile), pest, coverage, git.

## Coordinamento
- Letti `docs/chat/*.md` per note/collisioni su User prima di editare. Rilevanti:
  `swarm-sync-user-cloudstorage-ownership.md` (fix `dddx()` hot-path pregressi, non in conflitto),
  `user-profile-instanceof-two-independent-fixes.md` (`ProfileEditVoltComponent.php` — due varianti dello
  stesso fix di sicurezza gi

### `stories/user-stringhe-ui-tradotte.story.md` — Stringhe UI del Filament User tradotte


# Stringhe UI del Filament User tradotte

Fase BMAD: Dev (inventario completo, lavoro diviso in 5 tranche con PHPStan).

## Richiesta

Come utente o amministratore che usa il pannello in italiano, inglese o tedesco voglio che ogni etichetta, segnaposto, suggerimento e titolo di notifica del modulo User venga da `lang/`, cosi' che non compaiano testi in una lingua sola o inglese dentro un'interfaccia italiana.

La story 12.2 ha fatto l'inventario di 23 etichette in 8 file ed e' ancora in backlog. Questa ne misura l'intero perimetro (83 righe, 19 file) e lo spezza in tranche eseguibili.

## Scopo

Le stringhe scritte nel codice (`->label('Nome')`) scavalcano il sistema di chiavi di Xot: la chiave attesa e' `user::<classe_in_snake>.fields.<campo>.label` (regola in `Modules/Xot/app/Actions/Ge

### `stories/user-tenant-fillable-cast-e-colonne.story.md` — Tenant User: fillable, cast e colonne allineati alla migration


# Tenant User: fillable, cast e colonne allineati alla migration

Fase BMAD: Dev (verifica dei fatti fatta, pronta per l'implementazione senza DB).

## Richiesta

Come maintainer del modulo User voglio che `Modules\User\Models\Tenant` dichiari `$fillable`, `casts()` e `@property` coerenti con le colonne che la migration crea davvero, cosi' che form, tabelle e test leggano e scrivano `domain`, `is_active`, `trial_ends_at` e `settings` con il tipo giusto.

Oggi il model non casta nulla: `is_active` torna come intero, `trial_ends_at` come stringa e `settings` come JSON grezzo. I test lo aggirano a mano.

## Scopo

La tabella `tenants` (connessione `user`) descrive i clienti multi-tenant: nome, slug, dominio, database dedicato, attivo si/no, fine prova e impostazioni. Chi la usa sono la `Tena

### `stories/user-test-igiene-phpunit-testcase-e-svuotati.story.md` — Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit


# Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit

Fase BMAD: Dev (story pronta; i test non si lanciano finche' la guardia DB non e' dentro).

## Richiesta
Come maintainer del modulo User voglio che ogni test scritto giri davvero e possa fallire, cosi' che il verde significhi qualcosa.
Oggi due file con test veri non sono mai caricati, 26 test non possono fallire e 7 classi sono in stile PHPUnit mentre il progetto usa Pest.

## Scopo
I test servono a proteggere il comportamento di User (auth, team, ruoli, OAuth). Un test dentro un `try` con `catch` vuoto, o in un file che `phpunit.xml` non vede, da' copertura apparente: la regola e' "riscritti o rimossi alla fonte" (`7.2.phpstan-test-harness-contracts.story.md`, criterio 3). Il lavoro sul database (`RefreshDatabase`, `T

### `stories/user-test-senza-refresh-database.story.md` — Test User senza RefreshDatabase


# Test User senza RefreshDatabase

Fase BMAD: Dev (story pronta, esecuzione dei test bloccata fino alla guardia e al verdetto utente).

## Richiesta

Come maintainer del modulo User voglio che nessun test del modulo possa lanciare `migrate:fresh`, cosi' che un agente o un CI che esegue Pest non possa mai cancellare lo schema di un database.

Il 2026-10-20 un agente ha eseguito Pest su file User con `RefreshDatabase`. La regola di progetto lo vieta (`bashscripts/ai/wiki/rules/data-sacred-no-destructive-db.md`, sezione "Cosa fare invece / Test"): l'isolamento si ottiene con `DatabaseTransactions` nel `TestCase` del modulo.

## Scopo

I test dei model User (Device, Permission, Profile, Team, Tenant, BaseUser), dell'action `GetCurrentDeviceAction` e della logica utente/ruoli/permessi devono v

### `tasks/001-user-management-system.md` — Task 001: Implement User Management and Authentication System

# Task 001: Implement User Management and Authentication System

## Description
Create comprehensive user management system with authentication, authorization, profiles, teams, and social authentication.

## Context
The User module is critical for the entire system. It needs robust user management, authentication, authorization, and team functionality with security best practices.

## Requirements

### Functional Requirements
- User management (CRUD)
- Authentication (login, logout, registration, password reset)
- Authorization (roles, permissions, policies)
- User profiles
- Team management
- Social authentication (OAuth)
- Two-factor authentication
- User settings and preferences
- User activity tracking

### `tasks/audit-dipendenze-user.md` — Task: Audit Completo Dipendenze User

# Task: Audit Completo Dipendenze User

**Modulo**: User  
**Fase**: 1 - Correzione Violazioni Architetturali  
**Priorità**: Alta  
**Stima**: 4-6 ore

## Obiettivo

Verificare che il modulo User non dipenda da moduli business specifici e sia riutilizzabile al 100%.

## Sottotask

- [ ] Analizzare tutti gli import nel modulo User
- [ ] Identificare dipendenze circolari
- [ ] Verificare che User sia modulo base riutilizzabile
- [ ] Correggere eventuali violazioni
- [ ] Documentare regole dipendenze

## Dipendenze

### `tasks/auditipendenze-user.md` — auditipendenze-user


See canonical documentation: ../../../../Themes/docs/shared-components/audit-dipendenze-user.md

### `tasks/aumentare-copertura-test-user.md` — Task: Aumentare Copertura Test User

# Task: Aumentare Copertura Test User

**Modulo**: User  
**Fase**: 2 - Testing e Qualità  
**Priorità**: Media  
**Stima**: 10-15 ore

## Obiettivo

Portare la copertura test del modulo User da ~85% a > 95%.

## Sottotask

- [ ] Test unitari per tutti i Models
- [ ] Test feature per Actions
- [ ] Test integration per Resources Filament
- [ ] Test widget authentication (Login, Register, Logout)
- [ ] Test team management
- [ ] Test permission system


### `tasks/features/two-factor-authentication.md` — Two-Factor Authentication (2FA) - User

# Two-Factor Authentication (2FA) - User

**Task ID**: USER-FEATURE-001
**Module**: User
**Priority**: High
**Percentage Complete**: 30%
**Estimated Completion**: 2026-02-28
**Status**: In Progress

## Description
Implement enhanced two-factor authentication support with multiple 2FA methods (TOTP, SMS, Email), backup codes, and recovery options.

## Requirements
- [ ] Create TwoFactorAuth model
- [ ] Implement TOTP authentication
- [ ] Add SMS-based 2FA
- [ ] Add email-based 2FA
- [ ] Create backup codes system
- [ ] Build 2FA setup UI


### `tasks/fix-doc-merge-markers.md` — Task: Fix Documentation Merge Markers (User Module)

# Task: Fix Documentation Merge Markers (User Module)

## 📋 Obiettivo
Rimuovere residui di conflitti Git (`<<<<<<<`, `=======`, `>>>>>>>`) da tutti i file di documentazione del modulo User, garantendo una lettura pulita e professionale.

## 🚨 File Identificati (Esempi)
- `Modules/User/docs/README.md`
- `Modules/User/docs/roadmap.md` (già creato pulito, ma verificare altri)
- Molti altri file nella directory `docs/`.

## ✅ Checklist
- [ ] Cercare ricorsivamente i marker `<<<<<<<`, `=======`, `>>>>>>>` in `Modules/User/docs/`.
- [ ] Per ogni file trovato:
    - [ ] Analizzare le due versioni in conflitto.
    - [ ] Scegliere la versione più recente/corretta (spesso quella post-upgrade).
    - [ ] Rimuovere i marker e unificare il testo.
- [ ] Verificare la formattazione Markdown dopo la puli

### `tasks/fixoc-merge-kers.md` — fixoc-merge-kers


See canonical documentation: ../../../../Themes/docs/shared-components/fix-doc-merge-markers.md

### `tasks/query-optimization-user.md` — Task: Query Optimization User

# Task: Query Optimization User

**Modulo**: User  
**Fase**: 3 - Performance e Ottimizzazioni  
**Priorità**: Media  
**Stima**: 8-12 ore

## Obiettivo

Eliminare N+1 queries e ottimizzare le query per large datasets (User, Profile, Roles, Teams).

## Sottotask

- [ ] Analizzare query con Laravel Debugbar
- [ ] Aggiungere eager loading dove necessario
- [ ] Ottimizzare relazioni User → Profile → Roles
- [ ] Ottimizzare Team queries
- [ ] Benchmark performance prima/dopo

## Dipendenze

### `tasks/spostamento-widget-violante.md` — Task: Spostamento Widget Violante

# Task: Spostamento Widget Violante

**Modulo**: User  
**Fase**: 1 - Correzione Violazioni Architetturali  
**Priorità**: Critica  
**Stima**: 2-3 ore

## Obiettivo

Spostare `UserTypeRegistrationsChartWidget` dal modulo User al modulo appropriato (es. ExternalProject). User non può dipendere da moduli business specifici.

## Sottotask

- [ ] Identificare widget `UserTypeRegistrationsChartWidget` e sue dipendenze
- [ ] Analizzare dove collocarlo (ExternalProject o altro modulo)
- [ ] Spostare widget e aggiornare namespace
- [ ] Rimuovere file originale da User
- [ ] Verificare con script controllo dipendenze
- [ ] Test di regressione
- [ ] Aggiornare documentazione

### `tasks/tasks-index.md` — Indice task - Modulo User

# Indice task - Modulo User

Lista dei task del modulo con link ai file .md separati. Ogni task è un file nella cartella `tasks/`.

## Fase 1: Correzione Violazioni Architetturali

| Task | File | Priorità | Stima |
|------|------|----------|-------|
| Spostamento Widget Violante | [spostamento-widget-violante.md](spostamento-widget-violante.md) | Critica | 2-3 h |
| Audit Completo Dipendenze | [audit-dipendenze-user.md](audit-dipendenze-user.md) | Alta | 4-6 h |

## Fase 2: Testing e Qualità

| Task | File | Priorità | Stima |
|------|------|----------|-------|
| Aumentare Copertura Test | [aumentare-copertura-test-user.md](aumentare-copertura-test-user.md) | Media | 10-15 h |

## Fase 3: Performance

| Task | File | Priorità | Stima |

### `tasks/user-cleanup-docs.md` — Task: User Docs Cleanup

# Task: User Docs Cleanup

## 📋 Obiettivo
Riorganizzare la mastodontica cartella docs del modulo User (550+ file) che contiene anni di analisi sovrapposte.

## 🚨 Problemi Identificati
- Ripetizioni infinite di analisi (es. `logout-blade-analysis-1.md`, `logout-blade-analysis.md`, `logout-blade-corrected-analysis.md`).
- File duplicati per conflitti Git non risolti (`dry-kiss-analysis-conflict-018b09.md`).
- File temporanei e log di coverage enormi (`coverage_full.txt` da 600kb).

## ✅ Checklist
- [ ] Eliminazione di tutti i file `.txt` di log pesanti (se non necessari per auditing storico).
- [ ] Consolidamento delle 10+ guide sul logout in un unico "Logout Architecture Guide".
- [ ] Rimozione sistematica dei duplicati `-1.md` e `-2.md`.
- [ ] Spostamento massivo in `archive/` di analisi r

### `tasks/user-cleanupocs.md` — user-cleanupocs


See canonical documentation: ../../../../Themes/docs/shared-components/user-cleanup-docs.md

### `tasks/user-filament-v5-alignment.md` — Task: User Filament v5 Alignment (Clusters)

# Task: User Filament v5 Alignment (Clusters)

## 📋 Obiettivo
Utilizzare la nuova funzionalità "Clusters" di Filament v5 per organizzare le numerose risorse del modulo User in gruppi logici, migliorando la navigazione e l'esperienza utente nell'Admin Panel.

## 🏗️ Struttura Proposta
- **IdentityCluster**: User, Profile, AuthenticationLog.
- **AccessControlCluster**: Role, Permission.
- **ApiCluster**: Passport Clients, Tokens, OAuth resources.
- **OrganizationCluster**: Team, Tenant.

## ✅ Checklist
- [ ] Creazione delle classi Cluster in `app/Filament/Clusters/`.
- [ ] Assegnazione di ogni risorsa al rispettivo Cluster.
- [ ] Aggiornamento delle icone e dei label dei Cluster (utilizzando traduzioni automatiche).
- [ ] Verifica che i permessi (Spatie) funzionino correttamente con la nuova 

### `tasks/user-filament-v5.md` — Task: User Filament v5 Alignment (Clusters)

# Task: User Filament v5 Alignment (Clusters)

## 📋 Obiettivo
Organizzare la gestione degli utenti e della sicurezza in Cluster dedicati per una navigazione più pulita.

## 🏗️ Struttura Proposta
- **IdentityCluster**:
    - **UserResource**: Gestione anagrafica utenti.
    - **RoleResource**: Gestione ruoli (Spatie).
    - **PermissionResource**: Gestione permessi granulari.
- **SecurityCluster**:
    - **OauthClientResource**: Gestione client Passport.
    - **AuditLogResource**: Storico accessi e modifiche.
    - **SessionResource**: Gestione sessioni attive.

## ✅ Checklist
- [ ] Registrazione dei due nuovi Cluster.
- [ ] Migrazione delle risorse esistenti.
- [ ] Aggiornamento dei link nelle dashboard.


### `tasks/user-management-system.md` — user-management-system


See canonical documentation: ../../../../Themes/docs/shared-components/001-user-management-system.md

### `team-bindings-fix-binding-models-modulo-user.md` — Fix Binding Team Models nel Modulo User


# Fix Binding Team Models nel Modulo User

## Panoramica

Questo documento descrive la risoluzione dell'errore critico `BindingResolutionException` per i modelli team nel modulo User, che impediva l'utilizzo delle funzionalità di team in tutto il sistema.

## Problema Identificato

### Errore
```
Illuminate\Contracts\Container\BindingResolutionException
Target class [team_user_model] does not exist.
```

### Causa
Il trait `HasTeams` utilizzava binding dinamici del container Laravel per i modelli team, ma questi binding non erano mai stati registrati nel `UserServiceProvider`.

## Binding Registrati


### `translation-city-field-refactor-08.md` — Refactor Completo Campi "Città" - Modulo User

# Refactor Completo Campi "Città" - Modulo User

## Riepilogo Intervento

Sono stati identificati e corretti tutti i file di traduzione non italiani contenenti "Città" nel modulo User, applicando la struttura completa a 7 elementi secondo gli standard Laraxot SaluteOra.

## File Corretti

### 1. `/lang/de/registration.php`
**Problema**: Campo 'city' conteneva testo in italiano invece di tedesco
**Soluzione**: Applicata struttura completa con traduzione tedesca corretta

```php
// Prima (❌ ERRATO)
'city' => [
    'label' => 'Città',
    'placeholder' => 'Inserisci la città',
    'help' => 'Città di residenza o domicilio',
],


### `translation-city-field-refactor.deprecated.md` — translation-city-field-refactor.deprecated


> Questo file è stato rinominato in [translation-city-field-refactor-.deprecated.md](./translation-city-field-refactor.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

### `translation-syntax-fixes.md` — Correzioni Errori di Sintassi nei File di Traduzione - 2025


# Correzioni Errori di Sintassi nei File di Traduzione - 2025

## Data
2025-01-15

## Problema Identificato
Errori di sintassi PHP nei file di traduzione del modulo User che impedivano il corretto funzionamento dell'applicazione.

## Errori Risolti

### 1. File `user-resource.php` (Italiano)
- **Errore**: Mancanza di parentesi di chiusura per l'array `permissions`
- **Riga**: 132
- **Causa**: Struttura di array annidati non chiusa correttamente
- **Soluzione**: Aggiunta parentesi di chiusura mancante per l'array `permissions`

### 2. File `registration.php` (Italiano e Inglese)
- **Errore**: Nessun errore di sintassi rilevato
- **Stato**: Verificato e confermato corretto

### `user-factory-advanced-integration-2.md` — UserFactory Advanced Integration - Modulo User & Quaeris


# UserFactory Advanced Integration - Modulo User & Quaeris

## Post Deep-Study Analysis 

Dopo uno studio approfondito dei modelli User, Patient, Doctor e Admin, l'integrazione UserFactory ha raggiunto un livello di eccellenza enterprise-grade con supporto completo per:

## 🎯 STI Architecture Completamente Implementata

### Hierarchy Mapping
```
BaseUser (User Module)
├── User (Quaeris) - STI Base + Business Logic
    ├── Patient (HasParent) - Healthcare Consumer
    ├── Doctor (HasParent) - Healthcare Provider  
    └── Admin (HasParent) - System Administrator
```

### Cross-Module Compatibility Matrix


### `user-factory-advanced-integration-userfactory-modulo-quaeris.md` — UserFactory Advanced Integration - Modulo User & <nome progetto>


# UserFactory Advanced Integration - Modulo User & <nome progetto>

## Post Deep-Study Analysis

Dopo uno studio approfondito dei modelli User, Patient, Doctor e Admin, l'integrazione UserFactory ha raggiunto un livello di eccellenza enterprise-grade con supporto completo per:

## 🎯 STI Architecture Completamente Implementata

### Hierarchy Mapping
```
BaseUser (User Module)
├── User (<nome progetto>) - STI Base + Business Logic
    ├── Patient (HasParent) - Healthcare Consumer
    ├── Doctor (HasParent) - Healthcare Provider
    └── Admin (HasParent) - System Administrator
```

### Cross-Module Compatibility Matrix


### `userfactory-advanced-implementation-complete-1.md` — UserFactory Advanced Implementation - COMPLETE ✅


# UserFactory Advanced Implementation - COMPLETE ✅

## 🎉 Mission Accomplished

L'implementazione **avanzata** della UserFactory del modulo Quaeris è stata **completata con successo**, elevando la factory da ottima a **eccellenza enterprise-grade**.

## 📊 Results Summary

| Metric | Before | After | Improvement |
|--------|--------|-------|-------------|
| **States Supported** | 5 basic | 7 complete + transitions | +40% |
| **Healthcare Realism** | Generic | Italian medical domain | +200% |
| **GDPR Compliance** | None | Complete | +∞ |
| **Testing Scenarios** | Basic | Comprehensive datasets | +300% |
| **Cross-Module Support** | Limited | Full integration | +500% |
| **Code Quality** | PHPStan L9 | Enterprise grade | ✅ |

## 🏆 Advanced Features Delivered


### `userfactory-advanced-implementation-complete-mission-accomplished.md` — UserFactory Advanced Implementation - COMPLETE ✅


# UserFactory Advanced Implementation - COMPLETE ✅

## 🎉 Mission Accomplished

L'implementazione **avanzata** della UserFactory del modulo <nome progetto> è stata **completata con successo**, elevando la factory da ottima a **eccellenza enterprise-grade**.

## 📊 Results Summary

| Metric | Before | After | Improvement |
|--------|--------|-------|-------------|
| **States Supported** | 5 basic | 7 complete + transitions | +40% |
| **Healthcare Realism** | Generic | Italian medical domain | +200% |
| **GDPR Compliance** | None | Complete | +∞ |
| **Testing Scenarios** | Basic | Comprehensive datasets | +300% |
| **Cross-Module Support** | Limited | Full integration | +500% |
| **Code Quality** | PHPStan L9 | Enterprise grade | ✅ |

## 🏆 Advanced Features Delivered


### `widget_translation_rules.md` — Widget Translation Rules - SaluteOra Project

# Widget Translation Rules - SaluteOra Project

## Core Principles

### Translation File Structure
- All widget translations MUST be in `Modules/{ModuleName}/lang/{locale}/widgets.php`
- Use expanded structure with `label`, `placeholder`, `help` for all fields
- Never use hardcoded strings in widgets or views

### Widget Implementation Rules
- NEVER use `->label()`, `->placeholder()`, or `->help()` in form components
- NEVER use `__()` or `trans()` functions directly in form components
- Let LangServiceProvider handle automatic translation loading
- Use translation keys for select options and dynamic content

### View Path Convention
- Widget views MUST use path: `modulename::filament.widgets.widget-name`
- NEVER use `modulename::widgets.widget-name` (missing filament prefix)
- Views locat

### `widgets/edit-user-widget.md` — EditUserWidget Documentation


# EditUserWidget Documentation

## Overview
The `EditUserWidget` is a comprehensive Filament widget designed for editing user profile information within the User module. This widget provides a structured interface for modifying user data including personal information, preferences, security settings, and administrative configurations.
## Purpose
The widget serves as a reusable component for user profile editing across different parts of the application, maintaining consistency in user experience and following the project's architectural patterns.
## Analysis of Related Files
### Registration Widget Pattern
Based on the analysis of `RegistrationWidget` in the same module, the following patterns were identified:
* Extension of `XotBaseWidget` as the base class
* Implementation of `HasForms`

### `wiki/concepts/code-redundancy-user.md` — Ridondanza: User


# Ridondanza: User

## Scopo

Identità, ruoli/permessi (Spatie teams), Passport OAuth, widget login/registrazione, profilo. È il **owner** dell’auth: ogni duplicato qui si propaga a tutti i temi.

## P0: LoginWidget doppio

| File | Uso |
|------|-----|
| `Filament/Widgets/Auth/LoginWidget.php` | **Canonico**: registrato in `UserServiceProvider`, temi `@livewire` |
| `Filament/Widgets/LoginWidget.php` | Test (`LoginWidgetTest`): **non** nel provider |

**Consiglio:** deprecare `Widgets/LoginWidget.php`; spostare test su `Auth\LoginWidget`. **Religione:** un solo widget login.

## P0: alberi Filament duplicati

Risorse presenti sia in `Filament/Resources/` sia in `Filament/Clusters/Passport/` o `Clusters/Socialite/`:


### `wiki/integrations/PHPSTAN-L10.md` — PHPStan Level 10 Compliance — User Module


# PHPStan Level 10 Compliance — User Module

## Summary

| Aspect | Value |
|--------|-------|
| **PHPStan L10** | ✅ 0 errors |
| **Status** | Complete |
| **Last verified** | 2026-08-02 |

## Patterns Applied

### 1. User Model Types
```php
/** @return Collection<User> */
public function users(): Collection { }

/** @var class-string<User> */
protected $modelClass = User::class;

### `wiki/integrations/PHPSTAN-STATUS.md` — PHPStan Status — User Module


# PHPStan Status — User Module

## Latest Analysis

- **Updated:** 2026-08-02
- **Status:** See `build/phpstan-final-2026-08-02.txt` for full results
- **Strategy:** See `build/PHPSTAN_102_ERRORS_CONSOLIDATED.md` for remediation plan

## Progress

- Fixed errors in this module are tracked in `docs/chat/`
- Lock coordination: Check `docs/chat/multi-agent-standing-coordination.md`

## Next Steps

Use BMAD orchestration per `build/PHPSTAN_102_ERRORS_CONSOLIDATED.md` Phase 1-3.

---
*This file is auto-generated. Do not edit manually.*

### `wiki/integrations/business-consolidated.md` — business — Consolidated Documentation


# business — Consolidated Documentation

Consolidated from **12** individual files.

## Table of Contents

- [---](#business-logic-analysis-3)
- [---](#business-logic-analysis-4)
- [---](#business-logic-analysis-5)
- [---](#business-logic-analysis)
- [---](#business-logic-deep-dive-3)
- [---](#business-logic-deep-dive-4)
- [---](#business-logic-deep-dive-5)
- [---](#business-logic-deep-dive)
- [---](#business-logic)
- [---](#business-logiceepive)
- [User Module - Business Logic Analysis](#business_logic_analysis)
- [User Module - Business Logic Deep Dive](#business_logic_deep_dive)


### `wiki/integrations/git-consolidated.md` — git — Consolidated Documentation


# git — Consolidated Documentation

Consolidated from **21** individual files.

## Table of Contents

- [---](#git-conflict-resolution)
- [---](#git-conflicts-models-phpdoc)
- [---](#git-conflicts-resolution-.deprecated)
- [---](#git-conflicts-resolution-)
- [---](#git-conflicts-resolution-3)
- [---](#git-conflicts-resolution-4)
- [---](#git-conflicts-resolution-5)
- [---](#git-conflicts-resolution-6)
- [---](#git-conflicts-resolution-conflict-06cb77)
- [---](#git-conflicts-resolution-conflict)
- [---](#git-conflicts-resolution-local-swarm-backup)
- [---](#git-conflicts-resolution-summary)
- [---](#git-conflicts-resolution.deprecated)

### `wiki/integrations/model-consolidated.md` — model — Consolidated Documentation


# model — Consolidated Documentation

Consolidated from **18** individual files.

## Table of Contents

- [---](#model-classification)
- [---](#model-inheritance-analysis-3)
- [---](#model-inheritance-analysis-4)
- [---](#model-inheritance-analysis-5)
- [---](#model-inheritance-analysis)
- [---](#model-inheritance-fixes-3)
- [---](#model-inheritance-fixes-4)
- [---](#model-inheritance-fixes-5)
- [---](#model-inheritance-fixes)
- [---](#model-inheritance-rules)
- [---](#model-inheritance)
- [---](#model-inheritancees)
- [Analisi Ereditarietà Modelli - Modulo User](#model_inheritance_analysis)

### `wiki/integrations/widget-consolidated.md` — widget — Consolidated Documentation


# widget — Consolidated Documentation

Consolidated from **12** individual files.

## Table of Contents

- [---](#widget-rendering-analysis-3)
- [---](#widget-rendering-analysis-4)
- [---](#widget-rendering-analysis-5)
- [---](#widget-rendering-analysis)
- [---](#widget-rendering)
- [---](#widget-translation-rules-3)
- [---](#widget-translation-rules)
- [---](#widget-translation)
- [🔍 Analisi Rendering LoginWidget - Docs.Italia.it Style](#widget_rendering_analysis)
- [Widget Translation Rules - SaluteOra Project](#widget_translation_rules)
- [---](#widgets-structure)
- [widgets_structure - User](#widgets_structure)


### `wiki/rules/can-comment-retired-wrong-placement.md` — CanComment — non più in User


# CanComment — non più in User

`CanComment` era capability **solo Model** ma finì in `app/Contracts/` — viola [models-contracts-placement](../../../../../../docs/wiki/rules/models-contracts-placement.md).

- Ritirato: `app/Contracts/CanComment.php` → `app/Contracts/CanComment.php.old`
- Precedente archivio: `app/Models/Contracts/CanComment.php.old`
- Nessuna SSOT attiva in `User`: il modulo identity non espone contratti o trait di Comment.
- `BaseUser` non deve implementare `CanComment` né usare trait/comment relations di moduli opzionali.

## Verifica

- `grep -rn "Modules\\\\Comment" laravel/Modules/User/app/` → 0 risultati
- `grep -rn "CanComment" laravel/Modules/User/app/` → 0 risultati (solo `.old` archived)
- Test `NoCommentModuleDependencyTest.php` passa

Non reintrodurre alias at

### `wiki/skills/filament-translation-audit.md` — Skill — Audit traduzioni Filament User


# Skill — Audit traduzioni Filament User

> Procedura on-demand per verificare che le UI Filament del modulo `User` rispettino ownership delle traduzioni e regole XotBase.

## Trigger

Usa questa skill quando:

- tocchi page, resource o widget Filament del modulo `User`
- trovi `->label()`, `->placeholder()`, `->tooltip()` o testi inline sospetti
- devi capire se una stringa appartiene al tema o al modulo

## Checklist

- [ ] cercare `->label(`, `->placeholder(`, `->helperText(` e `->tooltip(` nei file toccati
- [ ] confermare che le traduzioni vivano nel modulo `User`, non nel tema
- [ ] verificare che le chiavi seguano la struttura `user::context.collection.element.type`
- [ ] controllare se la page/resource deve estendere classi `XotBase*`
- [ ] aggiornare log wiki modulo/root se la re

### `wiki/topics/auth-components.md` — Topic auth-components


# Topic auth-components

Sintesi automatica di 4 documenti (chiave `auth-components`).

## Best Practices per i Componenti di Autenticazione

_Fonte: `auth-components-best-practices-1.md`_

# Best Practices per i Componenti di Autenticazione

## Collegamenti correlati
- [README modulo User](./README.md)
- [Best Practices Chiavi di Traduzione](/laravel/modules/lang/docs/translation_keys_best_practices.md)
- [Utilizzo di Laravel Localization](/laravel/modules/lang/docs/laravel_localization_usage.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive le best practices per implementare e utilizzare i componenti di autenticazione , con particolare attenzione alle chiavi di traduzione e alla struttura dei componenti.

### `wiki/topics/auth-logout.md` — Topic auth-logout


# Topic auth-logout

Sintesi automatica di 4 documenti (chiave `auth-logout`).

## Implementazione Corretta di logout.blade.php

_Fonte: `auth-logout-blade-1.md`_

# Implementazione Corretta di logout.blade.php

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](./README.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Struttura moduli](../../../../docs/architecture/modules-structure.md)
- [Logout Page Fix](./logout-page-fix-2.md)

## Posizione Corretta

### `wiki/topics/auth-pages.md` — Topic auth-pages


# Topic auth-pages

Sintesi automatica di 3 documenti (chiave `auth-pages`).

## Implementazione Corretta delle Pagine Auth

_Fonte: `auth-pages-implementation-1.md`_

# Implementazione Corretta delle Pagine Auth

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](./README.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Volt Errors](./volt-errors-2.md)
- [Volt Folio Logout](./volt-folio-logout-2.md)
- [Volt Logout Action](./volt-logout-action-2.md)


### `wiki/topics/avatar-implementation.md` — Topic avatar-implementation


# Topic avatar-implementation

Sintesi automatica di 3 documenti (chiave `avatar-implementation`).

## Implementazione degli Avatar

_Fonte: `avatar-implementation-1.md`_

# Implementazione degli Avatar

## Collegamenti correlati
- [README modulo User](./README.md)
- [Implementazione Header con Selettore Lingua](/laravel/modules/user/docs/header-language-selector-with-flags.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive l'implementazione degli avatar utente , con particolare attenzione agli avatar SVG predefiniti utilizzati quando l'utente non ha un'immagine del profilo personalizzata.


### `wiki/topics/base-classes.md` — Topic base-classes


# Topic base-classes

Sintesi automatica di 4 documenti (chiave `base-classes`).

## Correzione Estensioni Classi Base - Modulo User

_Fonte: `bug-tracking/base-classes-corrections.md`_

# Correzione Estensioni Classi Base - Modulo User

**Data:** 15 Ottobre 2025  
**Tipo:** Bug Fix / Refactoring Architetturale  
**Severità:** Alta  
**Stato:** ✅ Completato

## Problema Identificato

Diversi modelli nel modulo User estendevano direttamente `Illuminate\Database\Eloquent\Model` invece delle classi base appropriate del modulo, violando il principio architetturale fondamentale di Laraxot.


### `wiki/topics/conflict-resolution.md` — Topic conflict-resolution


# Topic conflict-resolution

Sintesi automatica di 4 documenti (chiave `conflict-resolution`).

## Risoluzione Conflitti PasswordResetWidget.php

_Fonte: `conflict-resolution-passwordresetwidget-1.md`_

# Risoluzione Conflitti PasswordResetWidget.php

## Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/User/app/Filament/Widgets/Auth/PasswordResetWidget.php`
**Linee**: 47-63
**Tipo**: Conflitto di funzionalità (aggiunta componente error display)

## Descrizione del Conflitto
Il conflitto riguarda l'aggiunta di un componente per la visualizzazione degli errori nel form di reset password:

### Versione HEAD

### `wiki/topics/console-commands.md` — Topic console-commands


# Topic console-commands

Sintesi automatica di 7 documenti (chiave `console-commands`).

## Filosofia dei Comandi Console - Modulo User

_Fonte: `commands/console-commands-philosophy-2.md`_

# Filosofia dei Comandi Console - Modulo User

## Principi Fondamentali

### 1. Interattività Moderna
I comandi console del modulo User seguono la filosofia di **interattività moderna** utilizzando esclusivamente Laravel Prompts invece delle API legacy di Laravel Console.

**✅ CORRETTO**:
```php
use function Laravel\Prompts\text;
use function Laravel\Prompts\password;

### `wiki/topics/contracts-and.md` — Topic contracts-and


# Topic contracts-and

Sintesi automatica di 3 documenti (chiave `contracts-and`).

## Archiviazione Contracts orfani e backup lang (ponytail audit)

_Fonte: `wiki/decisions/contracts-and-lang-backup-archival-30.md`_

# Archiviazione Contracts orfani e backup lang (ponytail audit)

## Contesto

L'audit ponytail (`docs/audit/ponytail-audit.md`) segnalava in `Modules/User/`:
1. `app/Contracts/`: 7 file contratto senza implementatori nel repo.
2. `lang/`: 281 file `*.backup_*` ridondanti (backup di traduzioni già storicizzate in git).

Regola d'oro applicata: nessun contratto è stato rimosso senza prima tracciare TUTTI i
chiamanti/implementatori con `rg` sull'intero repository (non solo `Modules/User`).


### `wiki/topics/copilot-redundancy.md` — Topic copilot-redundancy


# Topic copilot-redundancy

Sintesi automatica di 3 documenti (chiave `copilot-redundancy`).

## copilot-redundancy-audit-25

_Fonte: `copilot-redundancy-audit-25.md`_

Copilot Redundancy Audit — 2026-05-25

Sintesi
- Scansione preliminare mostra ridondanze documentali e duplicatione di traduzioni e config (es.: README.md, index.md, validation.php).

Raccomandazioni
- Linkare i contenuti comuni verso un documento canonico in laravel/Modules/docs/.
- Raggruppare traduzioni condivise in resources/lang/shared/ con istruzioni nel file canonical.
- Aggiungere YAML front-matter ai documenti per miglior indicizzazione e ricerca del "second brain".

Note per il team

### `wiki/topics/dry-kiss.md` — Topic dry-kiss


# Topic dry-kiss

Sintesi automatica di 3 documenti (chiave `dry-kiss`).

## DRY & KISS Analysis - Modulo User

_Fonte: `dry-kiss-analysis-15.md`_

# DRY & KISS Analysis - Modulo User

**Data:** 15 Ottobre 2025  
**Modulo:** User  
**DRY Score:** ✅ 95%  
**KISS Score:** ✅ 92%

## 📊 Stato Attuale

### ✅ Punti di Forza


### `wiki/topics/hasteams-trait.md` — Topic hasteams-trait


# Topic hasteams-trait

Sintesi automatica di 4 documenti (chiave `hasteams-trait`).

## Analisi metodi duplicati in HasTeams (trait)

_Fonte: `hasteams-trait-duplicate-methods-2.md`_

# Analisi metodi duplicati in HasTeams (trait)

## Introduzione
Nel trait `HasTeams` sono presenti diversi metodi con lo stesso nome ma implementazioni differenti. Questo documento elenca i metodi in ordine alfabetico, individua i duplicati e fornisce criteri oggettivi per decidere quale versione mantenere in fase di refactor.

## Elenco metodi (in ordine alfabetico)

- allTeams()
- belongsToTeam()
- belongsToTeams()
- canAddTeamMember()

### `wiki/topics/header-language.md` — Topic header-language


# Topic header-language

Sintesi automatica di 7 documenti (chiave `header-language`).

## Implementazione del Selettore di Lingua e Avatar Utente nell'Header

_Fonte: `header-language-avatar-implementation-1.md`_

# Implementazione del Selettore di Lingua e Avatar Utente nell'Header

## Collegamenti correlati
- [README modulo User](./README.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Volt Folio Logout](./volt-folio-logout-2.md)
- [Implementazione Logout](./logout-blade-implementation-2.md)

## Panoramica

Questo documento descrive come implementare nell'header di <nome progetto>:

### `wiki/topics/logout-blade.md` — Topic logout-blade


# Topic logout-blade

Sintesi automatica di 4 documenti (chiave `logout-blade`).

## Analisi del File logout.blade.php

_Fonte: `logout-blade-analysis-2.md`_

# Analisi del File logout.blade.php

## Collegamenti correlati
- [README modulo User](./README.md)
- [Volt Folio Logout](./volt-folio-logout-2.md)
- [Auth Pages Implementation](./auth-pages-implementation.md)
- [Logout Blade Implementation](./logout-blade-implementation-2.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Analisi dell'Errore di Implementazione](./volt-blade-implementation-error-3.md)

## Panoramica

### `wiki/topics/logout-filament.md` — Topic logout-filament


# Topic logout-filament

Sintesi automatica di 3 documenti (chiave `logout-filament`).

## Implementazione Corretta del Logout con Widget Filament

_Fonte: `logout-filament-widget-corrected-2.md`_

# Implementazione Corretta del Logout con Widget Filament

## Collegamenti correlati
- [Documentazione centrale](/docs/readme.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Implementazione Auth Pages](auth-pages-implementation.md)
- [Implementazione Logout](logout-blade-implementation-2.md)
- [Analisi Errore Logout](logout-blade-error-analysis-3.md)
- [Struttura Widget](widgets-structure-2.md)
- [Documentazione Auth Tema One](/laravel/themes/one/docs/auth.md)


### `wiki/topics/logout-implementation.md` — Topic logout-implementation


# Topic logout-implementation

Sintesi automatica di 3 documenti (chiave `logout-implementation`).

## Analisi dell'Errore nell'Implementazione del Logout

_Fonte: `logout-implementation-error-analisi-dell-errore.md`_

# Analisi dell'Errore nell'Implementazione del Logout

## Collegamenti correlati
- [Documentazione centrale](/docs/readme.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Implementazione Auth Pages](auth-pages-implementation.md)
- [Implementazione Logout](logout-blade-implementation-posizione-corretta.md)
- [Analisi Logout](logout-blade-analysis-panoramica.md)
- [Conclusioni Logout](logout-blade-conclusions-sintesi-dell.md)
- [Documentazione Auth Tema One](/laravel/themes/one/docs/auth.md)


### `wiki/topics/model-inheritance.md` — Topic model-inheritance


# Topic model-inheritance

Sintesi automatica di 5 documenti (chiave `model-inheritance`).

## Analisi Ereditarietà Modelli - Modulo User

_Fonte: `MODEL-INHERITANCE-ANALYSIS.md`_

# Analisi Ereditarietà Modelli - Modulo User

## Regola Fondamentale

**Nessun modello dentro i moduli deve estendere direttamente `Illuminate\Database\Eloquent\Model`.**

Ogni modulo deve avere le proprie classi base che estendono le classi `XotBase*` del modulo Xot:

### Gerarchia Corretta

```

### `wiki/topics/phpstan-belongstomany.md` — Topic phpstan-belongstomany


# Topic phpstan-belongstomany

Sintesi automatica di 3 documenti (chiave `phpstan-belongstomany`).

## PHPStan: BelongsToMany covarianza — HasTeams / UserContract

_Fonte: `wiki/memories/phpstan-belongstomany-covariance-06.md`_

# PHPStan: BelongsToMany covarianza — HasTeams / UserContract

## Problema

`HasTeams::teams()` (aliasato come `membershipTeams()` in `BaseUser`) chiama
`$this->belongsToManyX($teamClass)` che ha `@return BelongsToMany<TRelated, $this, Pivot>`.

Il parametro `TDeclaringModel` di `BelongsToMany` **non è covariante** — PHPStan
non accetta `$this(BaseUser)` quando il contratto dichiara `Model` come owner.

**Errore PHPStan:**

### `wiki/topics/phpstan-dry.md` — Topic phpstan-dry


# Topic phpstan-dry

Sintesi automatica di 3 documenti (chiave `phpstan-dry`).

## PHPStan Level 10 + DRY/KISS Improvements - User Module

_Fonte: `phpstan-dry-kiss-improvements-17.md`_

# PHPStan Level 10 + DRY/KISS Improvements - User Module

## Summary

Il modulo User è stato analizzato e migliorato per conformità PHPStan Level 10, principi DRY e KISS.

### Risultati User Module

- ✅ **PHPStan Level 10**: 0 errori (da 16)
- ✅ **Duplicate $connection rimosse**: 7 file
- ✅ **PHPDoc corretti**: 8 file

### `wiki/topics/phpstan-errors.md` — Topic phpstan-errors


# Topic phpstan-errors

Sintesi automatica di 3 documenti (chiave `phpstan-errors`).

## phpstan-errors-philosophy

_Fonte: `phpstan-errors-philosophy.md`_

- [Filament 4 Migration Guide](../../Xot/docs/filament-4-migration-guide.md)
- [Type Safety Best Practices](../../Xot/docs/type-safety-best-practices.md)

---

*Ricorda: La type safety è sacra. Non profanarla mai.*
---
module: theme
topic: phpstan-errors-philosophy
canonical: ../../../Themes/docs/shared-components/phpstan-errors-philosophy.md
related:

### `wiki/topics/phpstan-fixes.md` — Topic phpstan-fixes


# Topic phpstan-fixes

Sintesi automatica di 5 documenti (chiave `phpstan-fixes`).

## User Module - PHPStan Fixes Session 2025-10-01

_Fonte: `phpstan-fixes-01.md`_

# User Module - PHPStan Fixes Session 2025-10-01

## ⚠️ Stato: IN PROGRESS - 95 errori rimanenti

**Data correzione**: 1 Ottobre 2025  
**Analizzati**: ~400 file  
**Errori iniziali**: ~100+ (bloccavano analisi)  
**Errori attuali**: 95  
**Errori critici risolti**: 7 (syntax errors)

---

### `wiki/topics/phpstan-level10.md` — Topic phpstan-level10


# Topic phpstan-level10

Sintesi automatica di 3 documenti (chiave `phpstan-level10`).

## phpstan-level10-analysis

_Fonte: `phpstan-level10-analysis.md`_

- [Passport Documentation](file:///var/www/_bases/base_ptvx_fila4_mono/laravel/Modules/User/docs/passport.md)

---

**Status**: 📋 Ready for Implementation  
**Estimated Time**: 25 minutes  
**Complexity**: ⭐⭐ Simple  
**Priority**: 🟡 Medium
---
module: theme
topic: phpstan-level10-analysis

### `wiki/topics/phpstan-widget.md` — Topic phpstan-widget


# Topic phpstan-widget

Sintesi automatica di 3 documenti (chiave `phpstan-widget`).

## PHPStan widget property types

_Fonte: `wiki/troubleshooting/phpstan-widget-property-types-06.md`_

# PHPStan widget property types

## Contesto

Durante la scansione `./vendor/bin/phpstan analyse Modules`, diversi widget del modulo User fallivano per proprieta' Livewire non tipizzate e per valori dinamici restituiti da resource/action.

File coinvolti nel batch:

- `app/Filament/Clusters/Passport/Pages/PassportDashboard.php`
- `app/Filament/Widgets/EditUserWidget.php`
- `app/Filament/Widgets/RegistrationWidget.php`

### `wiki/topics/ponytail-audit.md` — Topic ponytail-audit


# Topic ponytail-audit

Sintesi automatica di 4 documenti (chiave `ponytail-audit`).

## Ponytail-audit 2026-07-02: User module findings

_Fonte: `ponytail-audit-02.md`_

# Ponytail-audit 2026-07-02: User module findings

Source: repo-wide ponytail-audit follow-up, published in module_user_fila5 discussion
(see Related section below).

## Finding

`app/Contracts/UserContract.php.to_xot` was an orphaned rename artifact: a `.to_xot`
suffixed file (117 lines, an abandoned draft of a migration toward
`Modules\Xot\Contracts\UserContract`) sitting next to the real, active
`app/Contracts/UserContract.php`.

### `wiki/topics/stories:oauth-access-token-permi.md` — Topic stories:oauth-access-token-permi


# Topic stories:oauth-access-token-permi

Sintesi automatica di 3 documenti (chiave `stories:oauth-access-token-permi`).

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

_Fonte: `stories/oauth-access-token-permission-self-heal-21.story.md`_

# Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Status: done
Data: 2026-09-21
Modulo owner: User

## Bug

`GET /user/admin/users` -> 500. `Spatie\Permission\Exceptions\PermissionDoesNotExist`: "There is no permission
named `oauth-access-token.view.any` for guard `web`." Origine: `OauthAccessTokenPolicy::viewAny()` ->
`$user->hasPermissionTo('oauth-access-token.view.any')`. Ambiente: 192.168.1.35:8000, PHP 8.4.25, Laravel 13.26.1.

### `wiki/topics/stories:xotbaseresourcetable-mod.md` — Topic stories:xotbaseresourcetable-mod


# Topic stories:xotbaseresourcetable-mod

Sintesi automatica di 3 documenti (chiave `stories:xotbaseresourcetable-mod`).

## Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)

_Fonte: `stories/xotbaseresourcetable-model-audit-batch-user-oauth.story.md`_

# Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)

## Story

Come sviluppatore che mantiene le Resource Filament del modulo User, voglio che ogni
classe `XotBaseResourceTable` dichiari esplicitamente il proprio `$model` (copiato
dalla Resource sorella, mai indovinato dal nome del file) e che le colonne in
`getTableColumns()` siano verificate contro lo schema reale della connessione
corretta, cosi' che non si scoprano a runtime colonne inesistenti o Table duplicate
mai

### `wiki/topics/volt-blade.md` — Topic volt-blade


# Topic volt-blade

Sintesi automatica di 5 documenti (chiave `volt-blade`).

## Implementazione dei Form con Widget Filament

_Fonte: `volt-blade-implementation-2.md`_

# Implementazione dei Form con Widget Filament

## Collegamenti correlati
- [README modulo User](./README.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Best Practices Volt e Folio](../../xot/docs/volt_folio_best_practices.md)
- [Analisi dell'Errore di Implementazione](./volt-blade-implementation-error-3.md)

## Introduzione

Questo documento descrive l'implementazione corretta dei form nel tema One utilizzando widget Filament invece di form personalizzati. Questo approccio garantisce coerenza, riutilizzabilità e adattabilità a diverse grafiche, evitando di "reinventare la ruota".

### `wiki/topics/volt-folio.md` — Topic volt-folio


# Topic volt-folio

Sintesi automatica di 3 documenti (chiave `volt-folio`).

## Implementazione Corretta delle Pagine di Autenticazione con Volt e Folio

_Fonte: `volt-folio-auth-implementation-2.md`_

# Implementazione Corretta delle Pagine di Autenticazione con Volt e Folio

## Collegamenti correlati
- [README modulo User](./README.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Volt Errors](./volt-errors-2.md)
- [Volt Folio Logout](./volt-folio-logout-2.md)

## Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione (login, logout, registrazione, ecc.) utilizzando Laravel Folio e Volt . Seguendo queste linee guida, garantirai che le tue implementazioni siano conformi alle convenzioni del progetto e sfruttino al meglio le capacità di Volt 

### `wiki/topics/widget-translation.md` — Topic widget-translation


# Topic widget-translation

Sintesi automatica di 5 documenti (chiave `widget-translation`).

## Widget Translation Rules - FixCity Project

_Fonte: `best-practices/widget-translation-rules.md`_

# Widget Translation Rules - FixCity Project

## Core Principles
### Translation File Structure
- All widget translations MUST be in `Modules/{ModuleName}/lang/{locale}/widgets.php`
- Use expanded structure with `label`, `placeholder`, `help` for all fields
- Never use hardcoded strings in widgets or views
### Widget Implementation Rules
- NEVER use `->label()`, `->placeholder()`, or `->help()` in form components
- NEVER use `__()` or `trans()` functions directly in form components
- Let LangServiceProvider handle automatic translation loading

### `wiki/troubleshooting/git-merge-conflict-inventory.deprecated.md` — git-merge-conflict-inventory.deprecated


> Questo file è stato rinominato in [git-merge-conflict-inventory-.deprecated.md](./git-merge-conflict-inventory.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

### `wiki/troubleshooting/git-merge-conflict-inventory.md` — Git — inventario conflitti merge (User)


# Git — inventario conflitti merge (User)

## Stato 2026-11-16

- Marker PHP User risolti (bootstrap `UserServiceProvider` + BaseUser/BaseTenant/Socialite/UserForm):
  [phpstan-conflict-markers-bootstrap](../../bmad/stories/phpstan-conflict-markers-bootstrap.story.md).
- Scan marker su `*.php` / `*.blade.php` → **NONE**.
- Aggiorna (non sostituisce) lo storico 2026-07; link da story BMAD e `git-conflicts-resolution.md`.

## Stato 2026-07-08

- **Rebase abortito** su `dev` (328 pick, 623 file `AA`) — causa: tentativo rebase sopra `laraxot/dev` con storico LFS corrotto.
- Dopo `git rebase --abort`: **0** marker `<<<<<<<` nei `.md` tracciati (`git grep`).
- Push risolto con squash → [git-push-lfs-missing-objects](./git-push-lfs-missing-objects.md).

## Inventario storico (2026-04-28)

File c
