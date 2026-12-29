---
title: "User · Altri argomenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, altri-argomenti]
qmd: "User Altri argomenti"
---

# User · Altri argomenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Implementazione degli Avatar](#avatar-implementation-2-01af03f328) · `avatar-implementation-2.md`
  - variante [`avatar-implementation-1.md`](#avatar-implementation-1-a35e4cd9e3)
- [User Module - Business Logic Analysis](#business-logic-analysis-2-7439c7f035) · `business-logic-analysis-2.md`
- [Glossario di dominio User](#glossary-d3ab3df725) · `glossary.md`
- [#104 — Catalogo dei permessi dichiarato: decisione e piano in due fasi](#permessi-catalogo-dichiarato-d054272300) · `permessi-catalogo-dichiarato.md` · stato decision-needed
- [Gestione delle Sessioni](#session-management-2-5734a2e4db) · `session-management-2.md`

<a id="avatar-implementation-2-01af03f328"></a>

## Implementazione degli Avatar

Fonte `avatar-implementation-2.md`

#### Collegamenti correlati
- [README modulo User](../../README.md)
- [Implementazione Header con Selettore Lingua](../reference/raccolta-funzionalita.md#header-language-selector-with-flags-7912c07d6d)
- [Implementazione Header con Selettore Lingua](../reference/raccolta-funzionalita.md#header-language-selector-with-flags-238902928e)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

#### Panoramica

Questo documento descrive l'implementazione degli avatar utente , con particolare attenzione agli avatar SVG predefiniti utilizzati quando l'utente non ha un'immagine del profilo personalizzata.

#### Struttura degli Avatar SVG

Gli avatar SVG sono posizionati nella directory `/laravel/Modules/UI/resources/svg/avatars/` seguendo le convenzioni di healthcare_app per i componenti SVG. Sono stati creati quattro avatar predefiniti con design simpatici e colorati:

1. **default-1.svg**: Avatar con sfondo viola e silhouette semplice
2. **default-2.svg**: Avatar con sfondo verde e volto sorridente
3. **default-3.svg**: Avatar con sfondo rosa e espressione vivace
4. **default-4.svg**: Avatar con sfondo arancione e espressione sorpresa

Questi avatar vengono registrati automaticamente come componenti Blade con il prefisso `ui-avatars` grazie al sistema di registrazione delle icone di healthcare_app.

#### Componente Avatar

Il componente `x-ui.avatar` è stato implementato per gestire sia gli avatar personalizzati degli utenti che gli avatar SVG predefiniti:

```php
@props(['user' => null, 'size' => 'md', 'randomSeed' => null])

@php
    $sizes = [
        'sm' => 'h-6 w-6',
        'md' => 'h-8 w-8',
        'lg' => 'h-10 w-10',
        'xl' => 'h-12 w-12',
        '2xl' => 'h-16 w-16',
    ];
    
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    
    // Determina l'avatar da utilizzare
    $hasCustomAvatar = $user && isset($user->profile_photo_url) && $user->profile_photo_url;
    
    // Se non c'è un avatar personalizzato, seleziona un avatar SVG casuale
    if (!$hasCustomAvatar) {
        // Usa il seed fornito o l'ID utente o un valore casuale
        $seed = $randomSeed ?? ($user ? $user->id : rand(1, 1000));
        $avatarNumber = ($seed % 4) + 1; // Genera un numero da 1 a 4
    }
@endphp

@if($hasCustomAvatar)
    <img 
        src="{{ $user->profile_photo_url }}" 
        alt="{{ $user->name ?? 'User' }}"
        {{ $attributes->merge(['class' => "{$sizeClass} rounded-full object-cover"]) }}
    >
@else
    <div {{ $attributes->merge(['class' => "{$sizeClass} rounded-full overflow-hidden bg-primary-100 flex items-center justify-center"]) }}>
        @switch($avatarNumber)
            @case(1)
                <x-ui-avatars.default-1 class="w-full h-full" />
                @break
            @case(2)
                <x-ui-avatars.default-2 class="w-full h-full" />
                @break
            @case(3)
                <x-ui-avatars.default-3 class="w-full h-full" />
                @break
            @case(4)
                <x-ui-avatars.default-4 class="w-full h-full" />
                @break
            @default
                <x-ui-avatars.default-1 class="w-full h-full" />
        @endswitch
    </div>
@endif
```

##### Caratteristiche del Componente

1. **Dimensioni Configurabili**: Il componente supporta diverse dimensioni (`sm`, `md`, `lg`, `xl`, `2xl`) per adattarsi a diversi contesti dell'interfaccia.
2. **Selezione Deterministica**: Gli avatar SVG vengono selezionati in modo deterministico basandosi sull'ID utente, garantendo che ogni utente abbia sempre lo stesso avatar.
3. **Fallback Casuale**: Se non è disponibile un ID utente, viene utilizzato un seed casuale per selezionare un avatar.
4. **Supporto per Avatar Personalizzati**: Se l'utente ha un'immagine del profilo personalizzata, questa viene utilizzata invece dell'avatar SVG.

#### Utilizzo nel Dropdown Utente

Il componente avatar viene utilizzato nel dropdown utente nell'header:

```php
<x-ui.avatar 
    :user="auth()->user()" 
    size="md" 
    class="ring-2 ring-white ring-opacity-50 shadow-sm"
/>
```

#### Vantaggi dell'Approccio SVG

1. **Prestazioni**: Gli SVG sono leggeri e si caricano rapidamente rispetto alle immagini raster.
2. **Scalabilità**: Gli SVG si ridimensionano perfettamente su qualsiasi dispositivo senza perdita di qualità.
3. **Personalizzazione**: Gli SVG possono essere facilmente personalizzati con CSS per adattarsi al tema dell'applicazione.
4. **Accessibilità**: Gli SVG possono includere attributi di accessibilità per migliorare l'esperienza degli utenti con disabilità.
5. **Coerenza**: L'utilizzo di avatar SVG predefiniti garantisce un'esperienza utente coerente e professionale.

#### Estensioni Future

Il sistema di avatar può essere esteso in futuro per includere:

1. **Più Varianti**: Aggiungere più avatar SVG per una maggiore varietà.
2. **Avatar Generati**: Implementare un sistema per generare avatar basati sul nome utente o altre caratteristiche.
3. **Personalizzazione Utente**: Permettere agli utenti di selezionare il proprio avatar SVG preferito.
4. **Temi Dinamici**: Adattare i colori degli avatar al tema dell'applicazione.

#### Riferimenti

- [Documentazione SVG](https://developer.mozilla.org/en-US/docs/Web/SVG)
- [Blade Components Documentation](https://laravel.com/docs/10.x/blade#components)
- [Architettura Modulare healthcare_app](/docs/architettura-modulare.md)

<a id="avatar-implementation-1-a35e4cd9e3"></a>

Variante `avatar-implementation-1.md` di `avatar-implementation-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione degli Avatar"
type: concept
tags: [avatar, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "avatar-implementation-1 implementazione degli avatar"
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

> Gli avatar SVG sono posizionati nella directory `/laravel/Modules/UI/resources/svg/avatars/` seguendo le convenzioni di <nome progetto> per i componenti SVG. Sono stati creati quattro avatar predefiniti con design simpatici e colorati:
>
> Questi avatar vengono registrati automaticamente come componenti Blade con il prefisso `ui-avatars` grazie al sistema di registrazione delle icone di <nome progetto>.
>
> - [Architettura Modulare <nome progetto>](/docs/architettura-modulare.md)


<a id="business-logic-analysis-2-7439c7f035"></a>

## User Module - Business Logic Analysis

Fonte `business-logic-analysis-2.md`

#### Overview
The User module provides comprehensive user management, authentication, authorization, and team-based access control for the Quaeris platform. It serves as the foundation for all user-related operations across the entire application.

#### Business Purpose
- **Authentication**: Secure user authentication with multiple options
- **Authorization**: Role-based access control (RBAC) system
- **Team Management**: Team-based collaboration and access control
- **Multi-factor Authentication**: Enhanced security with 2FA
- **Social Login**: OAuth integration for ease of access
- **User Lifecycle**: Complete user lifecycle management

#### Core Business Logic

##### 1. User Authentication
**Purpose**: Secure user access with multiple authentication methods
**Scope**: Platform-wide authentication and session management

**Key Components**:
- Standard email/password authentication
- Multi-factor authentication (2FA)
- OAuth social login integration
- Password policy enforcement
- Session management and security

**Business Rules**:
- Passwords must meet complexity requirements
- Failed login attempts trigger account lockout
- Sessions expire after inactivity period
- 2FA required for privileged accounts
- Password expiry forces renewal

##### 2. Role-Based Access Control (RBAC)
**Purpose**: Fine-grained permission management
**Scope**: Application-wide authorization

**Key Components**:
- Roles and permissions system
- User role assignments
- Permission inheritance
- Resource-based permissions
- Dynamic permission checking

**Business Rules**:
- Users must have at least one role
- Permissions are additive across roles
- Super admin role bypasses all checks
- Permissions checked at controller and view level
- Role changes require approval for sensitive roles

##### 3. Team Management
**Purpose**: Collaborative workspace organization
**Scope**: Multi-tenant team collaboration

**Key Components**:
- Team creation and management
- Team member invitations
- Role-based team permissions
- Team resource isolation
- Team switching functionality

**Business Rules**:
- Teams have owners and members
- Team owners can invite/remove members
- Resources belong to teams
- Users can belong to multiple teams
- Team deletion requires owner confirmation

##### 4. User Profile Management
**Purpose**: User information and preferences
**Scope**: Personal user data and settings

**Key Components**:
- Profile information management
- Language and localization preferences
- Notification preferences
- Avatar and media management
- Account settings and privacy

**Business Rules**:
- Email addresses must be unique
- Profile changes logged for audit
- Privacy settings respected across platform
- Data retention policies enforced
- GDPR compliance for EU users

#### Database Schema Analysis

##### Core Tables
- `users`: Main user information and authentication
- `roles`: Available system roles
- `permissions`: Granular permissions
- `model_has_roles`: User role assignments
- `model_has_permissions`: Direct user permissions
- `teams`: Team management
- `team_user`: Team membership with roles
- `oauth_*`: OAuth authentication tables

##### Issues Identified
1. **Password Security**: Password expiry tracking needs optimization
2. **Session Management**: Session cleanup not automated
3. **Team Relationships**: Missing cascade deletions
4. **Audit Trail**: User changes not fully logged

##### Schema Improvements
```sql
-- Add indexes for performance
CREATE INDEX idx_users_email_verified ON users(email, email_verified_at);
CREATE INDEX idx_team_user_team_role ON team_user(team_id, role);
CREATE INDEX idx_users_type_active ON users(type, is_active);

-- Add foreign key constraints
ALTER TABLE team_user ADD CONSTRAINT fk_team_user_team
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE;

-- Optimize password expiry queries
CREATE INDEX idx_users_password_expires ON users(password_expires_at);
```

#### Filament 4 Improvements

##### Current Implementation Issues
1. **Basic User Forms**: Limited field validation and UX
2. **Team Management**: No advanced team management interface
3. **Permission Management**: Complex permissions hard to manage
4. **User Analytics**: No user behavior analytics

##### Recommended Upgrades

###### 1. Enhanced User Management
```php
// Advanced user form with Filament 4
public static function getFormSchema(): array
{
    return [
        Forms\Components\Tabs::make('User Information')
            ->tabs([
                Forms\Components\Tabs\Tab::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, Forms\Set $set) =>
                                $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('type')
                            ->options([
                                'admin' => 'Administrator',
                                'customer' => 'Customer User',
                                'analyst' => 'Data Analyst',
                            ])
                            ->required(),
                    ]),
                Forms\Components\Tabs\Tab::make('Security')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                        Forms\Components\Toggle::make('is_otp')
                            ->label('Require 2FA'),
                        Forms\Components\DateTimePicker::make('password_expires_at')
                            ->label('Password Expires')
                            ->minDate(now()->addDays(30)),
                    ]),
                Forms\Components\Tabs\Tab::make('Teams & Roles')
                    ->schema([
                        Forms\Components\Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),
                        Forms\Components\Select::make('teams')
                            ->relationship('teams', 'name')
                            ->multiple()
                            ->preload(),
                    ]),
            ]),
    ];
}
```

###### 2. Team Management Interface
```php
// Advanced team management with nested resources
class TeamResource extends XotBaseResource
{
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeam::route('/create'),
            'edit' => Pages\EditTeam::route('/{record}/edit'),
            'members' => Pages\ManageTeamMembers::route('/{record}/members'),
            'permissions' => Pages\ManageTeamPermissions::route('/{record}/permissions'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\MembersRelationManager::class,
            RelationManagers\PermissionsRelationManager::class,
        ];
    }
}
```

###### 3. Permission Management Dashboard
```php
// Permission matrix with visual interface
Forms\Components\Grid::make(3)
    ->schema([
        Forms\Components\Section::make('User Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('user_permissions')
                    ->options(Permission::where('group', 'users')->pluck('name', 'id'))
                    ->columns(2),
            ]),
        Forms\Components\Section::make('Survey Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('survey_permissions')
                    ->options(Permission::where('group', 'surveys')->pluck('name', 'id'))
                    ->columns(2),
            ]),
        Forms\Components\Section::make('System Permissions')
            ->schema([
                Forms\Components\CheckboxList::make('system_permissions')
                    ->options(Permission::where('group', 'system')->pluck('name', 'id'))
                    ->columns(2),
            ]),
    ]),
```

#### Code Quality Issues

##### Current Challenges
1. **Complex Relationships**: User-team-permission relationships complex
2. **Authorization Logic**: Spread across multiple classes
3. **Password Policies**: Hard-coded password rules
4. **Session Handling**: Manual session management

##### Improvements Needed
```php
// Centralized authorization service
class AuthorizationService
{
    public function userCan(User $user, string $permission, $resource = null): bool
    {
        // Check direct permissions
        if ($user->hasDirectPermission($permission)) {
            return true;
        }

        // Check role permissions
        if ($user->hasPermissionViaRole($permission)) {
            return true;
        }

        // Check team permissions if resource is team-scoped
        if ($resource && $this->isTeamScoped($resource)) {
            return $this->checkTeamPermission($user, $permission, $resource);
        }

        return false;
    }

    private function checkTeamPermission(User $user, string $permission, $resource): bool
    {
        $team = $this->getResourceTeam($resource);
        return $user->teams()
            ->where('team_id', $team->id)
            ->whereHas('pivot.permissions', fn($q) => $q->where('name', $permission))
            ->exists();
    }
}

// Password policy service
class PasswordPolicyService
{
    public function validatePassword(string $password, ?User $user = null): ValidationResult
    {
        $rules = [
            'min_length' => config('auth.password.min_length', 8),
            'require_uppercase' => config('auth.password.require_uppercase', true),
            'require_numbers' => config('auth.password.require_numbers', true),
            'require_symbols' => config('auth.password.require_symbols', true),
        ];

        return $this->applyRules($password, $rules, $user);
    }
}
```

#### Integration Points

##### Dependencies
- **Xot Module**: Base classes and utilities
- **Activity Module**: User action logging
- **Notify Module**: User notifications and communications

##### Provides To All Modules
- Authentication services
- Authorization checking
- User context and information
- Team-based access control

#### Performance Considerations

##### Current Issues
1. **Permission Checking**: N+1 queries in authorization
2. **Team Loading**: Eager loading optimization needed
3. **Session Storage**: Database session storage optimization
4. **User Queries**: Missing indexes for common patterns

##### Optimization Strategies
```php
// Optimized user loading with permissions
class UserRepository
{
    public function findWithPermissions(int $userId): ?User
    {
        return User::with([
            'roles.permissions',
            'permissions',
            'teams.permissions'
        ])->find($userId);
    }

    public function getActiveUsersForTeam(int $teamId): Collection
    {
        return User::whereHas('teams', fn($q) => $q->where('team_id', $teamId))
            ->where('is_active', true)
            ->with(['roles', 'teams'])
            ->get();
    }
}

// Permission caching
class CachedAuthorizationService extends AuthorizationService
{
    public function userCan(User $user, string $permission, $resource = null): bool
    {
        $cacheKey = "user_permission_{$user->id}_{$permission}_" .
                   ($resource ? class_basename($resource) . "_{$resource->id}" : 'global');

        return Cache::remember($cacheKey, 300, function () use ($user, $permission, $resource) {
            return parent::userCan($user, $permission, $resource);
        });
    }
}
```

#### Security Considerations

##### Current Implementation
- Standard Laravel authentication
- Spatie permission package
- Basic 2FA implementation
- OAuth integration

##### Security Enhancements
```php
// Enhanced security service
class UserSecurityService
{
    public function checkLoginAttempts(string $email): bool
    {
        $attempts = Cache::get("login_attempts_{$email}", 0);
        return $attempts < config('auth.max_login_attempts', 5);
    }

    public function recordFailedLogin(string $email): void
    {
        $attempts = Cache::get("login_attempts_{$email}", 0) + 1;
        Cache::put("login_attempts_{$email}", $attempts, now()->addMinutes(15));

        if ($attempts >= config('auth.max_login_attempts', 5)) {
            event(new AccountLockedEvent($email, $attempts));
        }
    }

    public function requiresPasswordChange(User $user): bool
    {
        if (!$user->password_expires_at) {
            return false;
        }

        return $user->password_expires_at < now();
    }
}

// API rate limiting
class ApiRateLimitingMiddleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        $user = $request->user();
        $key = "api_rate_limit_{$user->id}";

        if (RateLimiter::tooManyAttempts($key, $perMinute = 60)) {
            throw new TooManyRequestsHttpException(
                RateLimiter::availableIn($key)
            );
        }

        RateLimiter::hit($key);
        return $next($request);
    }
}
```

#### Business Workflows

##### User Onboarding Workflow
1. User registration or invitation
2. Email verification
3. Profile completion
4. Team assignment
5. Role and permission assignment
6. Welcome notification and training

##### Team Management Workflow
1. Team creation by owner
2. Member invitation
3. Role assignment
4. Permission configuration
5. Resource access setup
6. Team activity monitoring

##### User Lifecycle Management
1. Account creation and activation
2. Regular access review
3. Role and permission updates
4. Password and security maintenance
5. Account deactivation
6. Data archival and cleanup

#### Development Priorities

##### High Priority
1. **Performance Optimization**: Fix N+1 queries and add caching
2. **Security Hardening**: Implement comprehensive security measures
3. **Filament Interface**: Upgrade to advanced Filament 4 features
4. **Authorization Cleanup**: Consolidate and optimize authorization logic

##### Medium Priority
1. **API Development**: RESTful API for user management
2. **Advanced 2FA**: Support for multiple 2FA methods
3. **User Analytics**: User behavior and access analytics
4. **Audit Logging**: Comprehensive user action logging

##### Low Priority
1. **SSO Integration**: Enterprise SSO solutions
2. **Advanced Teams**: Hierarchical team structures
3. **User Self-Service**: Advanced self-service capabilities
4. **Machine Learning**: User behavior analysis and recommendations

#### Business Value
- **Security**: Robust authentication and authorization
- **Collaboration**: Team-based access and collaboration
- **Scalability**: Supports large user bases efficiently
- **Compliance**: GDPR and security compliance
- **User Experience**: Intuitive user management interface

#### Success Metrics
- User login success rate (>99%)
- Average session duration
- Permission errors (minimize)
- User satisfaction scores
- Security incident reduction
- Team collaboration effectiveness


<a id="glossary-d3ab3df725"></a>

## Glossario di dominio User

Fonte `glossary.md`

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/User/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Utente | Persona che accede al back office; modello autenticabile del modulo. | `app/Models/BaseUser.php` |
| Profilo | Dati anagrafici collegati all'utente. | `app/Models/BaseProfile.php` |
| Team | Gruppo di appartenenza dell'utente. | `app/Models/BaseTeam.php`, `app/Models/BaseTeamUser.php` |
| Tenant | Contesto multi-ente a cui l'utente può appartenere. | `app/Models/BaseTenant.php` |
| Dispositivo | Dispositivo associato all'accesso. | `app/Models/Device.php`, `app/Models/DeviceUser.php` |
| Email di notifica | Indirizzo per reset password e verifica email. | `app/Actions/Auth/GetNotifiableEmailAction.php` |
| Ruoli e permessi | Configurazione Shield letta dalle Action `Get*Configuration`. | `app/Actions/Shield/GetPermissionsConfigurationAction.php` |


<a id="permessi-catalogo-dichiarato-d054272300"></a>

## #104 — Catalogo dei permessi dichiarato: decisione e piano in due fasi

Fonte `permessi-catalogo-dichiarato.md` · stato decision-needed

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: note
updated: 2026-12-16
title: "Catalogo dei permessi dichiarato: decisione e piano in due fasi"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
status: decision-needed
date: 2026-12-11
module: User
~~~

</details>

#### Stato misurato (2026-12-11, sul codice di `dev`)

- `Modules/User/app/Models/Traits/HasSpatiePermission.php:14` —
  `hasPermissionToOrCreate()` crea il permesso se manca, poi verifica. **Non concede
  accesso** (`hasPermissionTo()` resta falso senza ruolo): non è un buco di sicurezza.
  È un difetto di contratto: il catalogo dei permessi è un effetto collaterale delle
  query, non un elenco dichiarato. Un refuso crea un nome nuovo che nessuno ha, e il
  controllo «fallisce in silenzio».
- Chiamate a `hasPermissionToOrCreate`: **189** fuori dalla definizione del trait
  (`grep -rn --include='*.php'`, conteggio di questo batch).
- Nomi letterali distinti passati alle chiamate: **168**, in 38 file. Tutte le chiamate
  trovate usano un letterale (unico argomento non letterale: la firma del trait);
  i letterali su più righe esistono (es. `OauthAccessTokenPolicy.php:17`) e l'estrazione
  deve gestirli.
- `Modules/User/database/seeders/PermissionSeeder.php` ne dichiara **23**
  (2 `authentication-log.*` + 21 `oauth-*.*`, tutti anche tra i 168 controllati).
  **Divario: 145 nomi controllati ma non dichiarati.**
- Il comando di sola lettura esiste già:
  `php artisan user:permission-matrix [--csv] [--guard=web]`
  (`Modules/User/app/Console/Commands/PermissionMatrixCommand.php`) — produce la matrice
  ruolo → permesso dal DB e conta gli orfani e gli utenti con ruoli bypass. Va lanciato
  in produzione per l'offerta: in sviluppo le tabelle sono vuote.
- Bypass dichiarato e legittimo: `Modules/Xot/app/Models/Policies/XotBasePolicy.php`
  (`before()`) lascia passare `super-admin` e `{modulo}::admin`. In offerta va detto
  chi ha quei ruoli: minimo privilegio e ruolo che vede tutto convivono solo se il
  secondo è nominativo e ristretto.
- Residui noti non toccati qui: `PermissionsSeeder` e `RolesSeeder` (plurali) non
  chiamati da nessuno, stesso contenuto — cancellazione = decisione dell'utente;
  le righe già in produzione non sono toccate dai seeder.

#### Decisione proposta (da approvare prima della Fase 1)

Il piano in due fasi è quello dell'issue: prima dichiarare, poi sostituire. La Fase 1
semina il catalogo completo derivato dalle policy; solo dopo, la sostituzione rende
visibile un nome assente ( `hasPermissionTo()` lancia `PermissionDoesNotExist` )
invece di creare la riga al volo.

##### Fase 1 — catalogo dichiarato nel seeder

Aggiungere a `PermissionSeeder` i 145 nomi dell'Appendice A (168 totali controllati
meno i 23 già dichiarati), con descrizione per modulo scritta dai rispettivi owner.
Nessun cambio di comportamento: `hasPermissionToOrCreate` continua a funzionare,
ma il catalogo esiste prima dei controlli e la matrice è allegabile all'offerta.

##### Fase 2 — sostituzione a ondate

Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` modulo per modulo
(189 siti), partendo dai moduli il cui catalogo è in Fase 1. Ogni ondata è reversibile
e verificabile: un nome mancante diventa eccezione visibile in staging, non una riga
nuova in produzione. Il trait resta disponibile finché resta un chiamante.

##### Ruoli del capitolato (REQ-20)

Il bando parla di «ruoli e competenze assegnate». Proposta minima da approvare:

| Ruolo | Vede / fa | Non vede |
|---|---|---|
| `gestore` | tutto il perimetro del proprio gestore: rilevazioni, contatti, export, dizionario | dati di altri gestori |
| `rilevatore` | risposte e stato di avanzamento delle rilevazioni assegnate | export massivi, ruoli, permessi |
| `supervisore` | dashboard ed export aggregati, configurazione questionari | dettaglio individuale di altri gestori |
| `lettore` | dashboard aggregate e benchmarking consentito | dati personali, configurazioni |

Super-admin e `{modulo}::admin` restano fuori dalla matrice nominale e vanno
dichiarati a parte (chi li ha, perché). La matrice effettiva si legge con
`user:permission-matrix` dopo la Fase 1.

#### Test di drift (Fase 1)

`Modules/User/tests/Unit/Issue104PermissionCatalogDriftTest.php` confronta
staticamente i letterali controllati (tutti i moduli, solo `app/`) con i nomi
dichiarati in `PermissionSeeder.php` e fallisce elencando i mancanti.
**Oggi è rosso per costruzione** (145 nomi mancanti): è il test di accettazione
della Fase 1 e va mergiato insieme alla dichiarazione del catalogo, non prima.

#### Appendice A — nomi controllati e non dichiarati (145)

Generata il 2026-12-11 con:

```bash
perl -0777 -ne 'while (/hasPermissionToOrCreate\(\s*'\''([^'\'']+)'\''/g) { print "$1\n" }' \
  $(grep -rln "hasPermissionToOrCreate" laravel/Modules/ --include="*.php") | sort -u
```

- `consent.create`
- `consent.delete`
- `consent.forceDelete`
- `consent.restore`
- `consent.update`
- `consent.view`
- `consent.viewAny`
- `contact_simple.create`
- `contact_simple.forceDelete`
- `customer.create`
- `customer.delete`
- `customer_user.create`
- `customer_user.delete`
- `customer_user.forceDelete`
- `customer_user.restore`
- `customer_user.update`
- `device-profile.create`
- `device-profile.delete`
- `device-profile.force-delete`
- `device-profile.restore`
- `device-profile.update`
- `device-profile.view`
- `device-profile.view.any`
- `device-user.create`
- `device-user.delete`
- `device-user.force-delete`
- `device-user.restore`
- `device-user.update`
- `device-user.view`
- `device-user.view.any`
- `event.create`
- `event.delete`
- `event.forceDelete`
- `event.restore`
- `event.update`
- `event.view`
- `event.viewAny`
- `existing.permission`
- `extra.create`
- `extra.delete`
- `extra.force-delete`
- `extra.forceDelete`
- `extra.restore`
- `extra.update`
- `extra.view`
- `extra.view.any`
- `feature.create`
- `feature.delete`
- `feature.force-delete`
- `feature.restore`
- `feature.update`
- `feature.view`
- `feature.view.any`
- `membership.create`
- `membership.delete`
- `membership.force-delete`
- `membership.restore`
- `membership.update`
- `membership.view`
- `membership.view.any`
- `model-has-permission.create`
- `model-has-permission.delete`
- `model-has-permission.force-delete`
- `model-has-permission.restore`
- `model-has-permission.update`
- `model-has-permission.view`
- `model-has-permission.view.any`
- `model-has-role.create`
- `model-has-role.delete`
- `model-has-role.force-delete`
- `model-has-role.restore`
- `model-has-role.update`
- `model-has-role.view`
- `model-has-role.view.any`
- `newly.created.permission`
- `oauth-device-code.create`
- `oauth-device-code.delete`
- `oauth-device-code.force-delete`
- `oauth-device-code.restore`
- `oauth-device-code.update`
- `oauth-device-code.view`
- `oauth-device-code.view.any`
- `oauth-personal-access-client.create`
- `oauth-personal-access-client.delete`
- `oauth-personal-access-client.force-delete`
- `oauth-personal-access-client.restore`
- `oauth-personal-access-client.update`
- `oauth-personal-access-client.view`
- `oauth-personal-access-client.view.any`
- `pdf_style.create`
- `pdf_style.forceDelete`
- `permission-role.create`
- `permission-role.delete`
- `permission-role.force-delete`
- `permission-role.restore`
- `permission-role.update`
- `permission-role.view`
- `permission-role.view.any`
- `permission-user.create`
- `permission-user.delete`
- `permission-user.force-delete`
- `permission-user.restore`
- `permission-user.update`
- `permission-user.view`
- `permission-user.view.any`
- `profile.create`
- `profile.delete`
- `profile.forceDelete`
- `profile.restore`
- `profile.update`
- `profile.view`
- `profile.viewAny`
- `question-chart.create`
- `role-has-permission.create`
- `role-has-permission.delete`
- `role-has-permission.force-delete`
- `role-has-permission.restore`
- `role-has-permission.update`
- `role-has-permission.view`
- `role-has-permission.view.any`
- `social-provider.create`
- `social-provider.delete`
- `social-provider.force-delete`
- `social-provider.restore`
- `social-provider.update`
- `social-provider.view`
- `social-provider.view.any`
- `survey-pdf.create`
- `survey-pdf.dashboard`
- `survey-pdf.view`
- `survey-pdf.viewAny`
- `tenant.create`
- `tenant.delete`
- `tenant.force-delete`
- `tenant.restore`
- `tenant.update`
- `tenant.view`
- `tenant.view.any`
- `treatment.create`
- `treatment.delete`
- `treatment.forceDelete`
- `treatment.restore`
- `treatment.update`
- `treatment.view`
- `treatment.viewAny`

#### Condizione di completamento

1. Approvazione di questa decisione (Fasi 1–2 e ruoli) da parte dell'utente/committente.
2. Fase 1 mergiata → il test di drift diventa verde e resta verde.
3. Fase 2 a ondate → `hasPermissionToOrCreate` senza chiamanti in `app/`.
4. `user:permission-matrix` lanciato in produzione e allegato all'offerta.

#### Aggiornamento 2026-12-16 (swarm #104)

Fase 1 e autocreazione spenta di default sono su `dev`. In piu': cancellato
`PermissionsSeeder` (plurale, `*_doctors`+`moderator`), rimossi i cataloghi
duplicati con concessioni di `UserSeeder` e `UserMassSeeder`, dichiarati
`create team`, `log.view`, `log.viewAny`, `customer.export-data`, guardia
drift estesa a costanti, controlli `hasPermissionTo()` fuori dalle policy
generate e seeder creatori. Dettaglio e residui (ruoli capitolato, produzione,
668 nomi delle policy generate): `docs/stories/issue-104-vie-di-creazione-permessi-chiuse.story.md`.
Completamento stimato: 70%.


<a id="session-management-2-5734a2e4db"></a>

## Gestione delle Sessioni

Fonte `session-management-2.md`

#### Panoramica
Questo documento fornisce linee guida per la gestione delle sessioni utente all'interno di un modulo Laravel, garantendo una gestione sicura ed efficiente dello stato utente.

#### Principi Chiave
1. **Sicurezza**: Proteggere i dati di sessione per prevenire l'accesso o la manipolazione non autorizzati.
2. **Esperienza Utente**: Mantenere lo stato di sessione per fornire un'esperienza senza interruzioni tra le pagine.
3. **Prestazioni**: Ottimizzare l'archiviazione delle sessioni per minimizzare l'impatto sulla velocità dell'applicazione.

#### Linee Guida per l'Implementazione
##### 1. Configurazione della Sessione
- Configurare le impostazioni della sessione nel file `config/session.php` di Laravel per definire le opzioni di archiviazione, durata e sicurezza.
  ```php
  // Esempio di Configurazione della Sessione
  'driver' => env('SESSION_DRIVER', 'file'),
  'lifetime' => env('SESSION_LIFETIME', 120),
  'encrypt' => true,
  ```

##### 2. Gestione della Sessione
- Utilizzare la facciata o l'aiuto della sessione di Laravel per archiviare e recuperare i dati di sessione.
  ```php
  // Archiviazione dei Dati di Sessione
  session(['key' => 'value']);

  // Recupero dei Dati di Sessione
  $value = session('key');
  ```

##### 3. Invalidazione della Sessione
- Invalidare le sessioni al logout per garantire la sicurezza dell'utente.
  ```php
  // Logout con Invalidazione della Sessione
  public function logout()
  {
      auth()->logout();
      session()->invalidate();
      session()->regenerateToken();
      return redirect('/');
  }
  ```

##### 4. Dati Flash della Sessione
- Utilizzare i dati flash per messaggi temporanei come notifiche di successo o errore dopo le azioni.
  ```php
  // Impostazione dei Dati Flash
  session()->flash('success', 'Azione completata con successo.');

  // Recupero dei Dati Flash in Blade
  @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  ```

#### Problemi Comuni e Soluzioni
- **Scadenza della Sessione**: Assicurarsi che la durata della sessione sia configurata in modo appropriato per evitare la disconnessione prematura dell'utente.
- **Perdita di Dati**: Verificare che il driver della sessione (file, database, ecc.) sia configurato correttamente per evitare la perdita di dati.
- **Violazioni della Sicurezza**: Utilizzare sessioni crittografate e cookie sicuri per proteggere i dati di sessione.

#### Test e Verifica
- Testare la persistenza della sessione tra le navigazioni delle pagine per assicurarsi che i dati siano mantenuti come previsto.
- Verificare l'invalidazione della sessione al logout tentando di accedere a route protette dopo il logout.

#### Documentazione e Aggiornamenti
- Documentare eventuali configurazioni personalizzate della gestione delle sessioni o misure di sicurezza nella cartella di documentazione del modulo pertinente.
- Aggiornare questo documento se vengono identificate nuove strategie di gestione delle sessioni o problemi.

#### Collegamenti a Documentazione Correlata
- [Indice del Modulo Utente](../../README.md)
- [Modello BaseUser](../reference/raccolta-funzionalita.md#baseuser-9d3c211d0b)
- [Implementazione delle Pagine di Autenticazione](autenticazione.md#auth-pages-implementation-15d477f30c)
- [Gestione del Profilo](autenticazione.md#profile-management-2-2b669962f3)
- [Best Practices per il Routing](../../routing-best-practices-2.md)
- [Best Practices di Sicurezza](../../security_best_practices.md)
- [Documentazione Volt](../../volt-blade-implementation-3.md)
- [Tema One Documentation](../../../../themes/one/docs/readme.md) 
- [Indice del Modulo Utente](../../README.md)
- [Modello BaseUser](../reference/raccolta-funzionalita.md#baseuser-9d3c211d0b)
- [Implementazione delle Pagine di Autenticazione](autenticazione.md#auth-pages-implementation-15d477f30c)
- [Gestione del Profilo](../reference/raccolta-funzionalita.md#profile-management-2ad99e32c3)
- [Best Practices per il Routing](../reference/raccolta-conoscenza.md#routing-best-practices-febb78cf9a)
- [Best Practices di Sicurezza](../../SECURITY_BEST_PRACTICES.md)
- [Documentazione Volt](../reference/raccolta-interfaccia.md#volt-blade-implementation-3f8ea188d9)
- [Tema One Documentation](../../../../Themes/One/docs/README.md)
