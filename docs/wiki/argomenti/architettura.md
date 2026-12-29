---
title: "User · Architettura e principi"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, architettura]
qmd: "User Architettura e principi"
---

# User · Architettura e principi

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Filosofia dei Console Commands in Laraxot (Standard Supremo)](#console-commands-philosophy-2-b4bd680e70) · `console-commands-philosophy-2.md`
  - variante [`console-commands-philosophy-1.md`](#console-commands-philosophy-1-5e643c709c)
- [Filosofia dei Comandi Console - Modulo User](#console-commands-philosophy-2-be363f0321) · `console_commands/console-commands-philosophy-2.md`
- [Architettura Modulo User](#architecture-42ae31eb74) · `core/architecture.md`
- [Logout Implementation With Laravel Localization 3](#logout-implementation-with-laravel-localization-3-166696522c) · `logout-implementation-with-laravel-localization-3.md`
  - variante [`logout-implementation-with-laravel-localization-2.md`](#logout-implementation-with-laravel-localization-2-5281ce0a00)
- [User Module Philosophy](#philosophy-a3f9d1c49d) · `root-md-files/philosophy.md` · stato active

<a id="console-commands-philosophy-2-b4bd680e70"></a>

## Filosofia dei Console Commands in Laraxot (Standard Supremo)

Fonte `console-commands-philosophy-2.md`

#### Filosofia Fondamentale

##### Principi Immutabili
- **Strict Types**: `declare(strict_types=1);` sempre obbligatorio
- **Laravel Prompts Moderni**: Solo `text()`, `select()`, `confirm()` - mai `ask()` o `choice()` obsolete
- **Contracts e XotData**: Mai accesso diretto ai modelli, sempre tramite `UserContract` e `XotData::make()`
- **Error Handling Robusto**: Controlli preventivi con `method_exists()`, `is_null()`, validazioni
- **Enum Handling Moderno**: Gestione con `tryFrom()`, `getLabel()`, type safety completa
- **Array Helpers Eleganti**: `Arr::mapWithKeys()`, `Arr::where()` per manipolazioni funzionali

##### Religione dei Command
- *"Non avrai altro framework di prompts all'infuori di Laravel Prompts"*
- *"Non avrai altro accesso ai modelli all'infuori di XotData e Contracts"*
- *"Non avrai altro error handling all'infuori di quello preventivo e chiaro"*

##### Politica Architetturale
- **Centralizzazione**: Tutto passa per XotData, nessun bypass
- **Contracts**: Astrazione obbligatoria, mai implementation coupling
- **Type Safety**: PHPDoc completo, generics, union types quando necessari
- **User Experience**: Feedback chiaro, errori comprensibili, flusso logico

##### Zen dell'Interaction Design
- Serenità nel flusso utente: prompts chiari, opzioni ben definite
- Error handling che non confonde: messaggi specifici, return immediato
- Code commentato per evoluzioni future: activity logging, audit trail
- Documentazione che guida: PHPDoc completo, esempi pratici

#### Template Supremo per Command

```php
<?php

declare(strict_types=1);

namespace Modules\\{ModuleName}\\Console\\Commands;

use Illuminate\\Console\\Command;
use Modules\\Xot\\Contracts\\UserContract;
use Modules\\Xot\\Datas\\XotData;
use Illuminate\\Support\\Arr;

use function Laravel\\Prompts\\text;
use function Laravel\\Prompts\\select;
use function Laravel\\Prompts\\confirm;

class {CommandName}Command extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = '{module}:{action}';

    /**
     * The console command description.
     *
     * @var string|null
     */
    protected $description = 'Detailed description of what this command does';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // Input gathering with Laravel Prompts
        $input = text('Prompt description?');
        
        // Data retrieval via XotData and Contracts
        /** @var UserContract */
        $entity = XotData::make()->getMethodByParameter($input);
        
        // Robust error handling
        if (!$entity) {
            $this->error(\"Entity with '{$input}' not found.\");
            return;
        }
        
        // Method existence checking
        if (!method_exists($entity, 'requiredMethod')) {
            $this->error('Entity does not have required method.');
            return;
        }
        
        // Current state information
        $this->info(\"Current state: {$entity->currentValue}\");
        
        // Options preparation with Array helpers
        $options = Arr::mapWithKeys($entity->getOptions(),
            function ($item, string $key) use ($someClass) {
                $label = $someClass::tryFrom($key)->getLabel();
                return [$key => $label];
            }
        );
        
        // User selection
        $newValue = select('Select new option:', $options);
        
        // Confirmation for destructive actions
        if (!confirm('Are you sure?')) {
            $this->info('Operation cancelled.');
            return;
        }
        
        // State update
        $entity->property = $newValue;
        $entity->save();
        
        // Success feedback
        $this->info(\"Operation completed successfully for {$input}\");
        
        // Future implementation placeholders
        // $this->logActivity($entity, $oldValue, $newValue);
        // $this->sendNotification($entity);
    }
}
```

#### Esempi Concreti per Diversi Scenari

##### Command per User Management
```php
// user:change-type, user:activate, user:deactivate
$email = text('User email?');
$user = XotData::make()->getUserByEmail($email);
```

##### Command per Data Migration
```php
// data:migrate, data:clean, data:validate
$source = select('Source:', ['database', 'file', 'api']);
$target = select('Target:', ['production', 'staging', 'local']);
```

##### Command per System Management
```php
// system:backup, system:restore, system:health-check
$operation = select('Operation:', $this->getSystemOperations());
$force = confirm('Force operation without confirmation prompts?');
```

#### Anti-Pattern da Evitare Assolutamente

##### ❌ Framework Prompts Obsoleti
```php
// MAI USARE
$email = $this->ask('Email?');
$type = $this->choice('Type?', $options);
```

##### ❌ Accesso Diretto ai Modelli
```php
// MAI USARE
$user = User::where('email', $email)->first();
```

##### ❌ Error Handling Scarso
```php
// MAI USARE
$user->type = $newType; // Senza controlli preventivi
```

##### ❌ Array Manipulation Primitiva
```php
// MAI USARE
foreach ($types as $key => $type) {
    $options[$key] = $type->getLabel();
}
```

#### Checklist Qualità Command

- [ ] `declare(strict_types=1);` presente
- [ ] Namespace corretto del modulo
- [ ] Laravel Prompts utilizzati correttamente
- [ ] XotData e Contracts per data access
- [ ] Error handling preventivo e chiaro
- [ ] Method existence checking dove necessario
- [ ] Enum handling moderno con tryFrom()
- [ ] Array helpers per manipolazioni eleganti
- [ ] Feedback utente chiaro (info/error)
- [ ] PHPDoc completo con tipi
- [ ] Future implementation commentata
- [ ] Confirmation per azioni distruttive

#### Collegamenti
- [ChangeTypeCommand.php](../../../app/Console/Commands/ChangeTypeCommand.php) - Il comando supremo di riferimento
- [README.md](../../README.md)
- [.cursor/rules/console-commands-philosophy.mdc](../../../../../.cursor/rules/console-commands-philosophy.mdc)
- [.windsurf/rules/console-commands-philosophy.mdc](../../../../../.windsurf/rules/console-commands-philosophy.mdc)

- [README.md](../../README.md)
- [.cursor/rules/console-commands-philosophy.mdc](../../../../../.cursor/rules/console-commands-philosophy.mdc)
- [.windsurf/rules/console-commands-philosophy.mdc](../../../../../.windsurf/rules/console-commands-philosophy.mdc)

*Ultimo aggiornamento: giugno 2025 - Standard estratto dal capolavoro ChangeTypeCommand.php*

<a id="console-commands-philosophy-1-5e643c709c"></a>

Variante `console-commands-philosophy-1.md` di `console-commands-philosophy-2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filosofia dei Console Commands in Laraxot (Standard Supremo)"
type: concept
tags: [console, commands, philosophy]
created: 2026-07-14
updated: 2026-07-14
qmd: "console-commands-philosophy-1 filosofia dei console commands in laraxot (standard supremo)"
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


<a id="console-commands-philosophy-2-be363f0321"></a>

## Filosofia dei Comandi Console - Modulo User

Fonte `console_commands/console-commands-philosophy-2.md`

#### Principi Fondamentali

##### 1. Interattività Moderna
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
$email = $this->ask('Inserisci l\'email dell\'utente:');
$password = $this->secret('Inserisci la nuova password:');
$modules = $this->choice('Seleziona moduli:', $options);
```

##### 2. Type Safety Rigorosa
Ogni comando deve implementare **type safety rigorosa** con:
- `declare(strict_types=1);` obbligatorio
- Tipi di ritorno espliciti per tutti i metodi
- Type hints per tutti i parametri
- PHPDoc completi per proprietà e metodi

```php
/**
 * Recupera l'utente tramite email.
 *
 * @param string $email Email dell'utente
 * @return \Modules\User\Models\User|null Utente trovato o null
 */
private function getUserByEmail(string $email): ?\Modules\User\Models\User
{
    // Implementazione
}
```

##### 3. Gestione Errori Robusta
La gestione degli errori deve essere **preventiva e informativa**:

```php
public function handle(): int
{
    try {
        // Controlli preventivi
        if (empty($email)) {
            $this->error('Email non fornita.');
            return Command::FAILURE;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email non valida: ' . $email);
            return Command::FAILURE;
        }
        
        // Logica principale
        $result = $this->processCommand();
        
        $this->info('Operazione completata con successo!');
        return Command::SUCCESS;
        
    } catch (\Exception $e) {
        $this->error('Errore durante l\'esecuzione: ' . $e->getMessage());
        return Command::FAILURE;
    }
}
```

##### 4. Return Codes Standardizzati
Tutti i comandi devono utilizzare i **return codes standardizzati** di Laravel:

```php
return Command::SUCCESS;   // 0 - Operazione completata
return Command::FAILURE;   // 1 - Errore durante l'esecuzione
return Command::INVALID;   // 2 - Input non valido (se applicabile)
```

#### Architettura e Design

##### 1. Separazione delle Responsabilità
Ogni comando deve seguire il principio di **separazione delle responsabilità**:

```php
class ChangePasswordCommand extends Command
{
    // Metodo principale - coordinamento
    public function handle(): int { /* ... */ }
    
    // Metodi privati - responsabilità specifiche
    private function getUserEmail(): string { /* ... */ }
    private function getUserByEmail(string $email): ?User { /* ... */ }
    private function displayUserInfo(User $user): void { /* ... */ }
    private function getNewPassword(): string { /* ... */ }
    private function confirmPassword(string $password): ?string { /* ... */ }
    private function updateUserPassword(User $user, string $password): void { /* ... */ }
}
```

##### 2. Pattern di Validazione
La validazione deve seguire un **pattern consistente**:

```php
// 1. Controllo esistenza
if (empty($value)) {
    $this->error('Valore non fornito.');
    return Command::FAILURE;
}

// 2. Controllo formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Formato non valido: ' . $email);
    return Command::FAILURE;
}

// 3. Controllo business logic
if (!$this->businessRuleCheck($value)) {
    $this->error('Regola business non soddisfatta.');
    return Command::FAILURE;
}
```

##### 3. Feedback Utente
Il feedback deve essere **chiaro e informativo**:

```php
// Informazioni utente
$this->info('=== Informazioni Utente ===');
$this->info("ID: {$user->id}");
$this->info("Email: {$user->email}");
$this->info('==========================');

// Successo
$this->info('Operazione completata con successo!');
$this->info("Utente: {$user->email}");

// Errori
$this->error('Errore durante l\'operazione: ' . $message);

// Warning
$this->warn('Attenzione: ' . $warning);
```

#### Integrazione con Laraxot

##### 1. Utilizzo di XotData
I comandi devono utilizzare **XotData** per l'accesso ai dati:

```php
// ✅ CORRETTO
$user = XotData::make()->getUserByEmail($email);

// ❌ ERRATO
$user = User::where('email', $email)->first();
```

##### 2. Contracts e Interfacce
Utilizzare sempre **contracts e interfacce** per type safety:

```php
use Modules\Xot\Contracts\UserContract;

private function getUserByEmail(string $email): ?UserContract
{
    return XotData::make()->getUserByEmail($email);
}
```

##### 3. Eventi e Notifiche
I comandi devono **dispatched eventi appropriati**:

```php
// Dopo operazione di successo
event(new NewPasswordSet($user));

// Dopo assegnazione ruolo
event(new RoleAssigned($user, $role));

// Dopo creazione utente
event(new UserCreated($user));
```

#### Best Practices per UX

##### 1. Prompts Intelligenti
I prompts devono essere **intelligenti e contestuali**:

```php
// Con placeholder informativo
$email = text('Inserisci l\'email dell\'utente:')
    ->placeholder('es. admin@example.com');

// Con validazione in tempo reale
$email = text('Inserisci l\'email dell\'utente:')
    ->validate(fn (string $value): string|bool => 
        filter_var($value, FILTER_VALIDATE_EMAIL) ? true : 'Email non valida'
    );

// Con opzioni predefinite
$modules = multiselect(
    label: 'Seleziona moduli',
    options: $modules_opts,
    default: $currentModules,  // Pre-checked
    required: false,
    scroll: 10,
);
```

##### 2. Conferme e Validazioni
Implementare **conferme e validazioni** appropriate:

```php
// Conferma password
$password = password('Inserisci la nuova password:');
$confirmPassword = password('Conferma la nuova password:');

if ($password !== $confirmPassword) {
    $this->error('Le password non coincidono!');
    return Command::FAILURE;
}

// Conferma operazioni distruttive
if (!$this->confirm('Sei sicuro di voler eliminare questo utente?')) {
    $this->info('Operazione annullata.');
    return Command::SUCCESS;
}
```

##### 3. Output Strutturato
L'output deve essere **strutturato e leggibile**:

```php
// Header informativo
$this->info('=== GESTIONE UTENTI ===');
$this->info('Comando: ' . $this->getName());
$this->info('Timestamp: ' . now()->format('d/m/Y H:i:s'));
$this->info('========================');

// Dettagli operazione
$this->info('Operazione completata:');
$this->info("  - Utente: {$user->email}");
$this->info("  - Ruolo: {$role->name}");
$this->info("  - Timestamp: {$user->updated_at->format('d/m/Y H:i:s')}");

// Footer
$this->info('========================');
$this->info('Operazione completata con successo!');
```

#### Sicurezza e Compliance

##### 1. Validazione Input
Implementare **validazione input rigorosa**:

```php
// Sanitizzazione
$email = trim($email);
$email = strtolower($email);

// Validazione formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Email non valida: ' . $email);
    return Command::FAILURE;
}

// Validazione business rules
if (strlen($password) < 8) {
    $this->error('Password troppo corta (minimo 8 caratteri)');
    return Command::FAILURE;
}
```

##### 2. Audit Trail
Mantenere **audit trail completo**:

```php
// Tracciamento operazioni
$user->update([
    'password' => Hash::make($password),
    'updated_by' => 'console-command',
    'updated_at' => now(),
]);

// Logging
\Log::info('Password cambiata via console', [
    'user_id' => $user->id,
    'email' => $user->email,
    'command' => $this->getName(),
    'timestamp' => now(),
]);
```

##### 3. Controlli di Accesso
Implementare **controlli di accesso appropriati**:

```php
// Verifica permessi
if (!$this->userCanPerformAction($action)) {
    $this->error('Non hai i permessi per eseguire questa operazione.');
    return Command::FAILURE;
}

// Verifica ambiente
if (app()->environment('production')) {
    if (!$this->confirm('Stai operando in produzione. Continuare?')) {
        $this->info('Operazione annullata.');
        return Command::SUCCESS;
    }
}
```

#### Testing e Qualità

##### 1. Test Unitari
Ogni comando deve avere **test unitari completi**:

```php
#[Test]
#[Group('console-commands')]
public function it_changes_user_password_successfully(): void
{
    // Arrange
    $user = User::factory()->create();
    
    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => $user->email
    ]);
    
    // Assert
    $result->assertExitCode(Command::SUCCESS);
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'updated_by' => 'console-command',
    ]);
}
```

##### 2. Test di Integrazione
Implementare **test di integrazione** per scenari complessi:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_nonexistent_user_gracefully(): void
{
    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => 'nonexistent@example.com'
    ]);
    
    // Assert
    $result->assertExitCode(Command::FAILURE);
    $result->expectsOutput('Utente con email \'nonexistent@example.com\' non trovato.');
}
```

##### 3. Test di Performance
Verificare **performance e scalabilità**:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_large_datasets_efficiently(): void
{
    // Arrange
    User::factory()->count(1000)->create();
    
    // Act & Assert
    $startTime = microtime(true);
    
    $result = $this->artisan('user:list');
    
    $endTime = microtime(true);
    $executionTime = $endTime - $startTime;
    
    $this->assertLessThan(5.0, $executionTime, 'Comando troppo lento');
    $result->assertExitCode(Command::SUCCESS);
}
```

#### Evoluzione e Manutenzione

##### 1. Versioning
Mantenere **versioning chiaro** per ogni comando:

```php
/**
 * ChangePasswordCommand
 * 
 * @version 2.0
 * @since 2025-01-27
 * @author Laraxot Team
 */
class ChangePasswordCommand extends Command
{
    // ...
}
```

##### 2. Changelog
Mantenere **changelog dettagliato**:

```markdown
## Changelog

### 2.0 - 2025-01-27
- ✅ Migrazione a Laravel Prompts
- ✅ Validazione email migliorata
- ✅ Gestione errori robusta
- ✅ Return codes standardizzati

### 1.0 - 2025-01-20
- ✅ Funzionalità base
- ✅ Interfaccia console
- ✅ Gestione password
```

##### 3. Deprecation Policy
Implementare **politica di deprecazione**:

```php
// Metodo deprecato
/**
 * @deprecated Since version 2.0, use getNewPassword() instead
 */
private function getPasswordLegacy(): string
{
    trigger_error('Method ' . __METHOD__ . ' is deprecated', E_USER_DEPRECATED);
    return $this->getNewPassword();
}
```

#### Collegamenti
- [README Comandi Console](../reference/raccolta-funzionalita.md#readme-aa742122e3)
- [README Comandi Console](../reference/raccolta-funzionalita.md#readme-aa742122e3)
- [ChangePasswordCommand](../reference/raccolta-strumenti.md#change-password-command-fbd1c93ba9)
- [AssignModuleCommand](../reference/raccolta-funzionalita.md#assign-module-command-f039f349d7)
- [Testing Strategy](../../testing/console-commands-testing.md)
- [Security Guidelines](../../security/console-commands-security.md)

#### Aggiornamenti

##### 2025-01-27 - Versione 2.0
- ✅ **Filosofia Documentata**: Principi e best practice completi
- ✅ **Pattern Architetturali**: Separazione responsabilità e type safety
- ✅ **UX Guidelines**: Prompts intelligenti e feedback strutturato
- ✅ **Security Framework**: Validazione, audit trail e controlli accesso
- ✅ **Testing Strategy**: Test unitari, integrazione e performance
- ✅ **Maintenance Policy**: Versioning, changelog e deprecation

*Ultimo aggiornamento: 2025-01-27*


<a id="architecture-42ae31eb74"></a>

## Architettura Modulo User

Fonte `core/architecture.md`

#### 🏗️ Panoramica Architetturale

Il modulo User è il **modulo fondamentale** per la gestione degli utenti, autenticazione e autorizzazione nel sistema Laraxot.

#### 🎯 Principi Fondamentali

##### **DRY (Don't Repeat Yourself)**
- **Classe Base Unica:** Ogni modello estende solo il proprio BaseModel
- **Service Provider Centralizzati:** Funzionalità comuni in XotBaseServiceProvider
- **Template Standardizzati:** Strutture uniformi per tutti i componenti

##### **KISS (Keep It Simple, Stupid)**
- **Ereditarietà Lineare:** Struttura semplice e prevedibile
- **Convenzioni Uniche:** Una sola convenzione per tutto il sistema
- **Interfacce Minimali:** Solo i metodi essenziali nelle classi base

#### 🏛️ Struttura delle Classi Base

##### **BaseModel (Modulo User)**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Modules\Xot\Models\XotBaseModel;

abstract class BaseModel extends XotBaseModel
{
    // Funzionalità specifiche per tutti i modelli del modulo User
}
```

##### **User Model**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * User model.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $email_verified_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Team> $teams
 * @property-read Collection<int, Permission> $permissions
 */
class User extends BaseModel
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /** @var list<string> */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get user teams.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Team>
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_user')
                    ->withTimestamps();
    }

    /**
     * Get user permissions.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Permission>
     */
    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }
}
```

#### 🔄 Flusso di Ereditarietà

```
XotBaseModel → BaseModel (User) → User concreto
XotBaseResource → Resource (User) → UserResource concreta
XotBaseRelationManager → RelationManager (User) → RelationManager concreto
XotBaseServiceProvider → ServiceProvider (User) → UserServiceProvider concreto
```

#### 📋 Regole di Implementazione

##### **1. Estensione Obbligatoria**
- **MAI** estendere direttamente `Illuminate\Database\Eloquent\Model`
- **MAI** estendere direttamente `Filament\Resources\Resource`
- **SEMPRE** estendere le classi base appropriate del modulo

##### **2. Naming Conventions**
- **File:** lowercase con hyphens (`user-model.md`)
- **Cartelle:** lowercase con hyphens (`filament-resources/`)
- **Classi:** PascalCase (`UserModel`)
- **Metodi:** camelCase (`getUserData`)

##### **3. Struttura Standard**
```
app/
├── models/          # Modelli dati
├── services/        # Servizi business
├── actions/         # Azioni specifiche
├── traits/          # Trait e comportamenti
├── notifications/   # Notifiche
├── mail/            # Mail e comunicazioni
├── datas/           # DTO e oggetti dati
├── enums/           # Enum e costanti
├── view/            # View e componenti
├── http/            # Controller e middleware
├── console/         # Comandi console
└── providers/       # Service provider
```

#### 🚫 Anti-pattern da Evitare

##### **1. Estensione Diretta**
```php
// MAI fare questo
class User extends \Illuminate\Database\Eloquent\Model
{
    // ...
}
```

##### **2. Duplicazione Funzionalità**
```php
// MAI duplicare funzionalità già presenti nelle classi base
class CustomUser extends BaseModel
{
    public function getTableName() // Già presente in XotBaseModel
    {
        return $this->table;
    }
}
```

##### **3. Convenzioni Inconsistenti**
```php
// MAI usare convenzioni diverse
class UserModel extends BaseModel // ✅ Corretto
class user_model extends BaseModel // ❌ Sbagliato
```

#### ✅ Best Practices

##### **1. Utilizzo Classi Base**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Modules\User\Models\BaseModel;

class Profile extends BaseModel
{
    // Implementazione specifica del modulo User
}
```

##### **2. Override Metodi Base**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Modules\User\Models\BaseModel;

class Profile extends BaseModel
{
    /**
     * Override del metodo base per personalizzazione
     */
    protected function getTableName(): string
    {
        return 'user_profiles';
    }
}
```

##### **3. Estensione Funzionalità**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Modules\User\Models\BaseModel;

class Profile extends BaseModel
{
    /**
     * Nuova funzionalità specifica del modulo User
     */
    public function getFullName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
```

#### 🔧 Configurazione e Setup

##### **1. Autoload Composer**
```json
{
    "autoload": {
        "psr-4": {
            "Modules\\User\\": "Modules/User/"
        }
    }
}
```

##### **2. Service Provider Registration**
```php
// config/app.php
'providers' => [
    // ...
    Modules\User\Providers\UserServiceProvider::class,
],
```

##### **3. Configurazione Modulo**
```php
// Modules/User/config/config.php
return [
    'name' => 'User Module',
    'version' => '1.0.0',
    // ...
];
```

#### 📊 Metriche di Qualità

##### **PHPStan Compliance**
- **Livello Minimo:** 9
- **Livello Target:** 10
- **Tipizzazione:** 100% esplicita
- **PHPDoc:** Completo per tutte le classi

##### **Code Coverage**
- **Test Unitari:** 100% delle classi base
- **Test di Integrazione:** 100% delle funzionalità core
- **Test di Regressione:** Dopo ogni modifica

#### 🔗 Collegamenti

- [Best Practices Sistema](../../../../../docs/core/best-practices.md)
- [Convenzioni Sistema](../../../../../docs/core/conventions.md)
- [Template Modulo](../../../../../docs/templates/module-template.md)
- [PHPStan Guide](../../development/phpstan-guide.md)

---

**Ultimo aggiornamento:** Gennaio 2025  
**Versione:** 2.0 - Consolidata DRY + KISS


<a id="logout-implementation-with-laravel-localization-3-166696522c"></a>

## Logout Implementation With Laravel Localization 3

Fonte `logout-implementation-with-laravel-localization-3.md`

- [README modulo User](../../README.md)
- [Best Practices Componenti di Autenticazione](../reference/raccolta-interfaccia.md#auth-components-best-practices-cdfca02aea)
- [Utilizzo di Laravel Localization](/laravel/Modules/Lang/docs/LARAVEL_LOCALIZATION_USAGE.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/Modules/Lang/docs/TRANSLATION_KEYS_RULES.md)
- [Utilizzo di Laravel Localization](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#laravel-localization-usage-335820ae36)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-rules-e159120be0)
- [Componenti Filament](/docs/rules/filament-components.md)

#### Panoramica

Questo documento descrive l'implementazione corretta del processo di logout , con particolare attenzione all'utilizzo di Livewire Volt, LaravelLocalization e componenti Filament.

#### Problematiche del Logout Diretto

L'implementazione del logout direttamente nel codice PHP di una pagina Folio causa diversi problemi:

1. **Logout Automatico**: Il logout viene eseguito automaticamente al caricamento della pagina, senza conferma dell'utente
2. **Reindirizzamento Immediato**: L'utente viene reindirizzato immediatamente, senza feedback
3. **Gestione Errori Limitata**: Non c'è una gestione adeguata degli errori che potrebbero verificarsi durante il processo di logout
4. **Problemi di UX**: L'utente non ha la possibilità di annullare l'operazione

#### Soluzione Raccomandata: Volt con mount()

La soluzione raccomandata per implementare il logout  è utilizzare un componente Volt con il metodo `mount()` per gestire il processo di logout:

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{mount};
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

middleware(['auth']);
name('logout');

mount(function() {
    if (Auth::check()) {
        // Dispatch dell'evento prima del logout
        Event::dispatch('auth.logout.attempting', [Auth::user()]);
        
        // Esegui il logout
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        
        // Dispatch dell'evento dopo il logout
        Event::dispatch('auth.logout.successful');
    }
    
    // Reindirizza l'utente alla home page localizzata
    $this->redirect(LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), route('home')));
});
```

#### Utilizzo Corretto di LaravelLocalization

Per garantire la compatibilità con il sistema di localizzazione di SaluteOra, è importante utilizzare le funzioni del pacchetto `mcamara/laravel-localization` invece di `app()->getLocale()`:

```php
// ERRATO
$locale = app()->getLocale();
$this->redirect('/' . $locale);

// CORRETTO
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
$this->redirect(LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), route('home')));
```

Questo garantisce che l'utente venga reindirizzato alla versione localizzata della home page dopo il logout, rispettando le convenzioni di SaluteOra per la gestione della localizzazione.

#### Template Blade con Componenti Filament

Il template Blade per il logout dovrebbe utilizzare i componenti Filament e mostrare un indicatore di caricamento durante il processo di logout:

```blade
<x-filament::layouts.card>
    @volt('auth.logout')
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full space-y-8 p-8">
            <div class="text-center">
                <x-filament::loading-indicator class="h-12 w-12 mx-auto" />
                <h2 class="mt-6 text-2xl font-bold text-gray-900 dark:text-white">
                    {{ __('auth.logout.title') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('auth.logout.message') }}
                </p>
            </div>
        </div>
    </div>
    @endvolt
</x-filament::layouts.card>
```

#### Vantaggi dell'Approccio con mount()

1. **Esecuzione Automatica**: Il logout viene eseguito automaticamente al caricamento della pagina, ma in modo controllato
2. **Feedback Visivo**: L'utente riceve un feedback chiaro durante il processo di logout
3. **Gestione Errori Robusta**: Gli errori vengono catturati e gestiti appropriatamente
4. **Esperienza Utente Migliorata**: L'interfaccia è più intuitiva e reattiva
5. **Localizzazione Corretta**: Gli URL generati rispettano le convenzioni di SaluteOra per la localizzazione

#### Chiavi di Traduzione per il Logout

Per garantire la coerenza nelle traduzioni, è importante utilizzare chiavi di traduzione strutturate per tutti i testi relativi al logout, seguendo la convenzione `modulo::risorsa.fields.campo.label`:

```php
// Errato
__('Logout')
__('Logout effettuato')
__('Sei stato disconnesso con successo.')

// Corretto
__('auth.logout.title')
__('auth.logout.message')
```

Queste chiavi devono essere definite nel file di traduzione `auth.php` per ogni lingua supportata:

```php
'logout' => [
    'title' => 'Logout in corso...',
    'message' => 'Verrai reindirizzato alla home page.',
    'success_title' => 'Logout effettuato',
    'success_message' => 'Sei stato disconnesso con successo.',
    'error_title' => 'Errore durante il logout',
    'error_message' => 'Si è verificato un errore durante il logout.',
    'back_to_home' => 'Torna alla Home',
],
```

#### Regole Fondamentali da Ricordare

1. **MAI creare rotte aggiungendole in web.php**
   - Filament e Folio gestiscono automaticamente le rotte
   - Non creare file di rotte personalizzati

2. **MAI creare controller personalizzati**
   - Utilizzare le funzionalità di Filament e Folio
   - Evitare di creare controller HTTP tradizionali

3. **Utilizzo Corretto di LaravelLocalization**
   - Utilizzare `LaravelLocalization::getCurrentLocale()` invece di `app()->getLocale()`
   - Utilizzare `LaravelLocalization::getSupportedLocales()` per le lingue supportate
   - Utilizzare `LaravelLocalization::getLocalizedURL()` per generare URL localizzati

4. **Utilizzo dei Componenti Filament**
   - Utilizzare sempre i componenti Blade nativi di Filament
   - Evitare di utilizzare componenti UI personalizzati

#### Conclusione

Seguendo queste best practices, è possibile implementare un processo di logout robusto e user-friendly , che rispetta le convenzioni del progetto per la localizzazione e l'utilizzo dei componenti Filament.
---
module: theme
topic: logout_implementation_with_laravel_localization
canonical: ../../../Themes/docs/shared-components/logout-implementation-with-laravel-localization-3.md
---

See canonical documentation: ../../../Themes/docs/shared-components/logout-implementation-with-laravel-localization-3.md

<a id="logout-implementation-with-laravel-localization-2-5281ce0a00"></a>

Variante `logout-implementation-with-laravel-localization-2.md` di `logout-implementation-with-laravel-localization-3.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione del Logout con LaravelLocalization"
type: concept
tags: [logout, implementation, laravel, localization]
created: 2026-07-14
updated: 2026-07-14
qmd: "logout-implementation-with-laravel-localization-2 implementazione del logout con laravellocalization"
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

> Implementazione del Logout con LaravelLocalization
>
> Collegamenti correlati
>
> Per garantire la compatibilità con il sistema di localizzazione di Quaeris, è importante utilizzare le funzioni del pacchetto `mcamara/laravel-localization` invece di `app()->getLocale()`:
>
> Questo garantisce che l'utente venga reindirizzato alla versione localizzata della home page dopo il logout, rispettando le convenzioni di Quaeris per la gestione della localizzazione.
>
> 5. **Localizzazione Corretta**: Gli URL generati rispettano le convenzioni di Quaeris per la localizzazione


<a id="philosophy-a3f9d1c49d"></a>

## User Module Philosophy

Fonte `root-md-files/philosophy.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Philosophy"
module: User
type: note
status: active
updated: '2026-11-23'
~~~

</details>

Centralized authentication, authorization, identity management, and multi-team roles for all 47 modules.

#### First Principle

> **One `id` stays the same across tokens, logs, teams, and devices.**

Every user has a stable identity regardless of team context, authentication method, or session duration. Violating this breaks audit trails and role inheritance.

#### The Rules

##### 1. BaseUser via Single-Table Inheritance

Extend `BaseUser` model on the `user` connection:
```php
namespace Modules\User\Models;

class User extends BaseUser
{
    // module-specific properties
}
```

**Why:** Consistent columns (created_by, updated_by, deleted_at). Casting rules apply everywhere. Audit trails point to one table.

##### 2. Spatie Permissions Per Team

Roles and permissions are scoped to team:
```php
$user->hasRole('admin', 'team-id') // true if admin in this team only
```

**Never** use global roles without team context.

**Why:** Users change teams and roles should change with them. No global permissions = no privilege escalation across tenants.

##### 3. Passport for OAuth2, Not Direct Token Creation

Social login and OAuth2 go through Passport:
- Password grants
- Social authentication via Socialite
- Personal access tokens for APIs

**Never** create auth tokens outside of Passport.

**Why:** Unified token expiry, refresh logic, and revocation. Session clustering for distributed systems depends on it.

##### 4. MyProfile + Settings Per User

User settings live in polymorphic `Setting` model:
```php
$user->setting('notifications.email')->value === true
```

**Never** add columns to users table for settings.

**Why:** Settings scale; user table stays lean. Migrations don't need every new pref.

##### 5. SocialiteProvider for Third-Party Auth

External logins (Google, GitHub, etc.) integrate via `SocialiteProvider`:
```php
class GoogleProvider extends SocialiteProvider
{
    public function getUser() { /* handle OAuth callback */ }
}
```

**Why:** Adding a new provider is one class, not touching User model. Decoupled from Laravel Socialite API changes.

##### 6. Soft Deletes + Cascade Restore

Users are soft-deleted, not hard-deleted. Related records cascade:
```php
$user->delete() // soft delete
$user->restore() // restore + all team_memberships, roles restored
```

**Why:** Audit trails need users to exist. Accidental deletes are reversible.

#### The Zen of User

> **Trust the ID, trust the token, trust the role.**

- One user = one stable ID across time and teams
- One token = proof of authentication and delegated access
- One role assignment = permission set for one team and one context
- Settings inherit from templates; users override
- Third-party auth extends, not replaces, password flow

#### Breaking the Rules

If you think a rule is wrong:
1. **Document the exception** in your module's README.
2. **Notify maintainers** if it affects authentication or roles.
3. **Update User docs** if the exception becomes a pattern.
4. **Never silently bypass** Passport or Spatie permissions — audit trail depends on it.

#### See Also

- `ARCHITECTURE.md` — multi-tenant identity design
- `TESTING.md` — auth testing strategies
- `architecture.md` — multi-tenant identity design
- `testing.md` — auth testing strategies
- `docs/oauth2-flows.md` — Passport configuration
- `docs/spatie-permissions-per-team.md` — role scoping rules
- `docs/socialite-providers.md` — adding new social login providers
