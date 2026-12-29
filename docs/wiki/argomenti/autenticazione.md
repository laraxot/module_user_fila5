---
title: "User · Autenticazione, registrazione e profilo"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, autenticazione]
qmd: "User Autenticazione, registrazione e profilo"
---

# User · Autenticazione, registrazione e profilo

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Best Practices per i Componenti di Autenticazione](#auth-components-best-practices-3-f1f7c87733) · `auth-components-best-practices-3.md`
  - variante [`auth-components-best-practices-2.md`](#auth-components-best-practices-2-86d645ad8d)
  - variante [`auth-components-best-practices-1.md`](#auth-components-best-practices-1-af6150ca03)
- [Implementazione Corretta della Pagina di Login](#auth-login-implementation-f0b7710f1d) · `auth-login-implementation.md` · stato draft
  - variante [`auth-login-implementation-3.md`](#auth-login-implementation-3-f8a37925bb)
  - variante [`auth-login-implementation-2.md`](#auth-login-implementation-2-5ba58c81a3)
- [Implementazione Corretta di logout.blade.php](#auth-logout-blade-2-693c784550) · `auth-logout-blade-2.md`
  - variante [`auth-logout-blade-1.md`](#auth-logout-blade-1-8b5afaae73)
- [Implementazione Corretta delle Pagine Auth](#auth-pages-implementation-15d477f30c) · `auth-pages-implementation.md`
  - variante [`auth-pages-implementation-2.md`](#auth-pages-implementation-2-d8432abdc4)
  - variante [`auth-pages-implementation-1.md`](#auth-pages-implementation-1-fcf44725c4)
- [Contratto auth cittadino](#citizen-auth-flow-contract-07-9b62276267) · `bmad/citizen-auth-flow-contract-07.md` · stato static-audit-complete-runtime-pending
- [Risoluzione Conflitti PasswordResetWidget.php](#conflict-resolution-passwordresetwidget-2-941ab49d7b) · `conflict-resolution-passwordresetwidget-2.md` · stato active
  - variante [`conflict-resolution-passwordresetwidget-1.md`](#conflict-resolution-passwordresetwidget-1-4fb383e1f9)
- [Profile UUID Philosophy - Zen Approach](#profile-uuid-philosophy-5e47703328) · `database/PROFILE-UUID-PHILOSOPHY.md`
- [links](#links-3b382502db) · `note-codice/Filament/Widgets/Auth/links.md`
- [Completamento Traduzioni Password - 2025](#password-translation-completion-historical-1-f2ec7252d3) · `password-translation-completion-historical-1.md` · stato superseded
- [PHPStan Corrections - OAuth Resources](#phpstan-corrections-oauth-resources-2df845877f) · `phpstan-corrections-oauth-resources.md`
- [Profile Management in Laravel Modules](#profile-management-2-2b669962f3) · `profile-management-2.md`
- [Implementazione Corretta delle Pagine di Autenticazione con Volt e Folio](#volt-folio-auth-implementation-2-d8e37d4c29) · `volt-folio-auth-implementation-2.md`

<a id="auth-components-best-practices-3-f1f7c87733"></a>

## Best Practices per i Componenti di Autenticazione

Fonte `auth-components-best-practices-3.md`

#### Collegamenti correlati
- [README modulo User](../../README.md)
- [Best Practices Chiavi di Traduzione](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-best-practices-6e9e94307a)
- [Utilizzo di Laravel Localization](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#laravel-localization-usage-335820ae36)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

#### Panoramica

Questo documento descrive le best practices per implementare e utilizzare i componenti di autenticazione , con particolare attenzione alle chiavi di traduzione e alla struttura dei componenti.

#### Struttura delle Chiavi di Traduzione per l'Autenticazione

Le chiavi di traduzione per l'autenticazione seguono una struttura gerarchica ben definita. Tutte le chiavi sono organizzate sotto il namespace `auth` con sottocategorie specifiche per ogni funzionalità:

```php
'auth' => [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email' => 'Email',
        'password' => 'Password',
        'remember_me' => 'Ricordami',
        'forgot_password' => 'Password dimenticata?',
        'submit' => 'Accedi',
        'or' => 'oppure',
        'create_account' => 'crea un nuovo account',
        'link' => 'Accedi',
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'submit' => 'Registrati',
        'link' => 'Registrati',
        // ...
    ],
    'logout' => [
        'submit' => 'Logout',
    ],
    // ...
]
```

#### Utilizzo Corretto nei Componenti Blade

##### 1. Pulsanti di Login/Registrazione

```php
<div class="flex items-center space-x-4">
    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
        {{ __('auth.register.link') }}
    </a>
</div>
```

##### 2. Form di Login

```php
<form wire:submit="authenticate" class="space-y-6">
    <x-ui.input
        :label="__('auth.login.email')"
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
    />
    <x-ui.input
        :label="__('auth.login.password')"
        type="password"
        id="password"
        name="password"
        wire:model="password"
        required
    />

    <div class="flex items-center justify-between">
        <x-ui.checkbox
            :label="__('auth.login.remember_me')"
            id="remember"
            name="remember"
            wire:model="remember"
        />
        <x-ui.text-link href="{{ route('password.request') }}">
            {{ __('auth.login.forgot_password') }}
        </x-ui.text-link>
    </div>

    <x-ui.button type="primary" submit="true" class="w-full">
        {{ __('auth.login.submit') }}
    </x-ui.button>
</form>
```

##### 3. Dropdown Utente con Logout

```php
<div class="py-1">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            <x-heroicon-o-logout class="mr-3 h-5 w-5 text-gray-400" />
            {{ __('auth.logout.submit') }}
        </button>
    </form>
</div>
```

#### Errori Comuni da Evitare

##### 1. Utilizzo di Stringhe Dirette

```php
// ERRATO
<button>Accedi</button>
<button>Login</button>

// CORRETTO
<button>{{ __('auth.login.submit') }}</button>
```

##### 2. Utilizzo di Chiavi Non Strutturate

```php
// ERRATO
{{ __('Login') }}
{{ __('auth.login') }}

// CORRETTO
{{ __('auth.login.submit') }}
```

##### 3. Utilizzo di Array nelle Chiavi di Traduzione

```php
// ERRATO - Questo causerà un errore "htmlspecialchars(): Argument #1 ($string) must be of type string, array given"
{{ __(['auth', 'login']) }}

// CORRETTO
{{ __('auth.login.submit') }}
```

##### 4. Mancata Verifica dell'Esistenza dei File di Traduzione

Prima di utilizzare una chiave di traduzione, assicurarsi che i file di traduzione corrispondenti esistano in tutte le lingue supportate:

- `/laravel/Modules/Lang/lang/it/auth.php`
- `/laravel/Modules/Lang/lang/en/auth.php`

#### Componenti di Autenticazione 

##### 1. Pagine di Autenticazione

Le pagine di autenticazione sono implementate utilizzando Laravel Folio e Livewire Volt:

- `/laravel/Themes/One/resources/views/pages/auth/login.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/register.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/forgot-password.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/reset-password.blade.php`

##### 2. Componenti UI di Autenticazione

I componenti UI per l'autenticazione sono implementati come componenti Blade:

- `/laravel/Themes/One/resources/views/components/blocks/navigation/login-buttons.blade.php`
- `/laravel/Themes/One/resources/views/components/blocks/navigation/user-dropdown.blade.php`

#### Integrazione con Laravel Localization

Quando si utilizzano componenti di autenticazione, è importante assicurarsi che funzionino correttamente con la localizzazione delle URL:

```php
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('login')) }}">
    {{ __('auth.login.link') }}
</a>
```

#### Verifica e Testing

Prima di implementare nuovi componenti di autenticazione o modificare quelli esistenti, verificare sempre:

1. Che tutte le chiavi di traduzione siano definite in tutti i file di lingua supportati
2. Che i componenti funzionino correttamente con la localizzazione delle URL
3. Che i componenti rispettino le best practices di healthcare_app per le chiavi di traduzione

#### Riferimenti

- [Documentazione Laravel Authentication](https://laravel.com/docs/10.x/authentication)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Livewire](https://livewire.laravel.com/)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)

<a id="auth-components-best-practices-2-86d645ad8d"></a>

Variante `auth-components-best-practices-2.md` di `auth-components-best-practices-3.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practices per i Componenti di Autenticazione"
type: concept
tags: [auth, components, best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-components-best-practices-2 best practices per i componenti di autenticazione"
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

> 3. Che i componenti rispettino le best practices di Quaeris per le chiavi di traduzione

<a id="auth-components-best-practices-1-af6150ca03"></a>

Variante `auth-components-best-practices-1.md` di `auth-components-best-practices-3.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practices per i Componenti di Autenticazione"
type: concept
tags: [auth, components, best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-components-best-practices-1 best practices per i componenti di autenticazione"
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

> 3. Che i componenti rispettino le best practices di <nome progetto> per le chiavi di traduzione


<a id="auth-login-implementation-f0b7710f1d"></a>

## Implementazione Corretta della Pagina di Login

Fonte `auth-login-implementation.md` · stato draft

#### Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/modules/lang/docs/translation-keys-rules.md)
- [Implementazione Auth Pages](/laravel/modules/user/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/modules/user/docs/volt-folio-auth-implementation-3.md)
- [Implementazione Auth Pages](autenticazione.md#auth-pages-implementation-15d477f30c)
- [Volt Folio Auth](/laravel/Modules/User/docs/volt-folio-auth-implementation-3.md)
- [Componenti Filament](/docs/rules/filament-components.md)

#### Analisi e Miglioramenti della Pagina di Login

La pagina di login è stata migliorata per conformarsi alle regole e alle best practices di <nome progetto>. Ecco i principali miglioramenti apportati:

##### 1. Utilizzo dei Componenti Filament

Secondo le regole di <nome progetto>, si devono utilizzare SEMPRE i componenti Blade nativi di Filament invece di componenti UI personalizzati. Questo garantisce coerenza, manutenibilità e accessibilità.

```blade
<!-- ERRATO: Componenti UI personalizzati -->
<x-ui.input
    :label="__('auth.login.email')"
    type="email"
    id="email"
    name="email"
    wire:model="email"
    required
/>

<!-- CORRETTO: Componenti Filament -->
<x-filament::input.wrapper
    :label="__('auth.login.email')"
    required
>
    <x-filament::input
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
        autocomplete="email"
    />
</x-filament::input.wrapper>
```

##### 2. Struttura del Componente Volt

La struttura del componente Volt è stata migliorata utilizzando l'API funzionale di Volt, che è più leggibile e manutenibile:

```php
<!-- ERRATO: Classe anonima -->
new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public $remember = false;

    public function authenticate()
    {
        // ...
    }
};

<!-- CORRETTO: API funzionale di Volt -->
state([
    'email' => '',
    'password' => '',
    'remember' => false,
]);

rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);

$authenticate = function() {
    // ...
};
```

##### 3. Gestione degli Eventi di Login

La gestione degli eventi di login è stata semplificata, lasciando che Laravel gestisca automaticamente l'evento `Login`:

```php
// ERRATO: Generazione manuale dell'evento Login
event(new Login(auth()->guard('web'), User::where('email', $this->email)->first(), $this->remember));

// CORRETTO: Laravel gestisce automaticamente l'evento Login
// Non è necessario generare manualmente l'evento
```

##### 4. Layout e Struttura

Il layout è stato aggiornato per utilizzare i componenti Filament:

```blade
<!-- ERRATO: Layout personalizzato -->
<x-layouts.main>
    <div class="px-10 py-0 sm:py-8 sm:shadow-sm sm:bg-white dark:sm:bg-gray-950/50 dark:border-gray-200/10 sm:border sm:rounded-lg border-gray-200/60">
        <!-- ... -->
    </div>
</x-layouts.main>

<!-- CORRETTO: Layout Filament -->
<x-filament::layouts.card>
    <x-filament::section>
        <!-- ... -->
    </x-filament::section>
</x-filament::layouts.card>
```

##### 5. Toggle mostra password (Filament built-in)

Il campo password del `LoginWidget` **deve** usare `->revealable()` per abilitare l'icona "mostra/nascondi" nativa di Filament. Questo comportamento è coerente con gli altri flow auth (reset, register) ed evita soluzioni custom. Non rimuovere il toggle: in caso di override del widget verificare che `TextInput::make('password')->password()->revealable()->required()` resti invariato.

##### 6. Chiavi di Traduzione

Le chiavi di traduzione seguono la convenzione corretta:

```blade
{{ __('auth.login.title') }}
{{ __('auth.login.email') }}
{{ __('auth.login.password') }}
{{ __('auth.login.remember_me') }}
{{ __('auth.login.forgot_password') }}
{{ __('auth.login.submit') }}
```

#### Best Practices per l'Implementazione delle Pagine di Autenticazione

##### 1. Struttura delle Directory

Le pagine di autenticazione devono essere collocate in:
```
Themes/One/resources/views/pages/auth/
```

##### 2. Approccio Funzionale di Volt (Raccomandato)

Utilizzare l'API funzionale di Volt per definire lo stato e le regole del componente:

```php
state([
    'property' => 'value',
]);

rules([
    'property' => ['required', 'validation_rule'],
]);

$method = function() {
    // Logica del metodo
};
```

##### 3. Componenti Filament

Utilizzare sempre i componenti Filament per garantire coerenza e accessibilità:

- `<x-filament::layouts.card>` per il layout principale
- `<x-filament::section>` per le sezioni
- `<x-filament::input.wrapper>` e `<x-filament::input>` per i campi di input
- `<x-filament::input.checkbox>` per i checkbox
- `<x-filament::button>` per i pulsanti

##### 4. Middleware e Naming

Utilizzare i middleware e il naming di Folio per definire il comportamento della pagina:

```php
middleware(['guest']);
name('login');
```

##### 5. Validazione

Utilizzare le regole di validazione di Volt:

```php
rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
```

#### Ritorno alla pagina dopo il login (CMT-022, 2026-10-26)

`LoginWidget::login()` chiude con `redirectIntended()`: torna alla pagina in `url.intended`, altrimenti alla dashboard o alla home della lingua.
`url.intended` lo scrive Laravel quando un middleware `auth` manda un ospite al login (`redirectGuestsTo` in `bootstrap/app.php`). Un link «Accedi per ...» che non passa da un middleware non lo scrive:
per questo il login accetta `?redirect=/it/blog/...`. `LoginWidget::mount()` lo passa a `Modules\User\Actions\Auth\StoreIntendedUrlAction`, che lo salva **solo** se e' un percorso interno
(rifiutati `https://`, `//host`, `\`, caratteri di controllo, percorsi senza `/` iniziale): il parametro arriva dalla barra degli indirizzi, senza il controllo sarebbe un redirect aperto.
Chi costruisce il link usa `route('login', ['redirect' => request()->getRequestUri()])`, oppure `<x-comment::login-link />` per «Accedi per commentare».
Test: `Modules/Fixcity/tests/Feature/Auth/AuthReturnsToRequiredPageTest.php` (percorso valido, sette valori ostili) e `Modules/Comment/tests/Feature/Components/LoginLinkTest.php`.

#### Errori Comuni da Evitare

1. **Utilizzo di componenti UI personalizzati**: Utilizzare sempre i componenti Filament.
2. **Generazione manuale di eventi**: Lasciare che Laravel gestisca automaticamente gli eventi.
3. **Struttura non funzionale di Volt**: Preferire l'API funzionale di Volt.
4. **Chiavi di traduzione non conformi**: Seguire la convenzione `modulo::risorsa.fields.campo.label`.
5. **Layout non conformi**: Utilizzare i layout Filament.

#### Conclusione

Seguendo queste linee guida, è possibile implementare pagine di autenticazione conformi alle regole e alle best practices di <nome progetto>, garantendo coerenza, manutenibilità e accessibilità in tutto il progetto.
### Implementazione Corretta della Pagina di Login

#### Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/modules/lang/docs/translation-keys-rules.md)
- [Implementazione Auth Pages](/laravel/modules/user/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/modules/user/docs/volt-folio-auth-implementation-3.md)
- [Implementazione Auth Pages](autenticazione.md#auth-pages-implementation-15d477f30c)
- [Volt Folio Auth](/laravel/Modules/User/docs/volt-folio-auth-implementation-3.md)
- [Componenti Filament](/docs/rules/filament-components.md)

#### Analisi e Miglioramenti della Pagina di Login

La pagina di login è stata migliorata per conformarsi alle regole e alle best practices di <nome progetto>. Ecco i principali miglioramenti apportati:

##### 1. Utilizzo dei Componenti Filament

Secondo le regole di <nome progetto>, si devono utilizzare SEMPRE i componenti Blade nativi di Filament invece di componenti UI personalizzati. Questo garantisce coerenza, manutenibilità e accessibilità.

```blade
<!-- ERRATO: Componenti UI personalizzati -->
<x-ui.input
    :label="__('auth.login.email')"
    type="email"
    id="email"
    name="email"
    wire:model="email"
    required
/>

<!-- CORRETTO: Componenti Filament -->
<x-filament::input.wrapper
    :label="__('auth.login.email')"
    required
>
    <x-filament::input
    <x-filament::input 
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
        autocomplete="email"
    />
</x-filament::input.wrapper>
```

##### 2. Struttura del Componente Volt

La struttura del componente Volt è stata migliorata utilizzando l'API funzionale di Volt, che è più leggibile e manutenibile:

```php
<!-- ERRATO: Classe anonima -->
new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public $remember = false;

    public function authenticate()
    {
        // ...
    }
};

<!-- CORRETTO: API funzionale di Volt -->
state([
    'email' => '',
    'password' => '',
    'remember' => false,
]);

rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);

$authenticate = function() {
    // ...
};
```

##### 3. Gestione degli Eventi di Login

La gestione degli eventi di login è stata semplificata, lasciando che Laravel gestisca automaticamente l'evento `Login`:

```php
// ERRATO: Generazione manuale dell'evento Login
event(new Login(auth()->guard('web'), User::where('email', $this->email)->first(), $this->remember));

// CORRETTO: Laravel gestisce automaticamente l'evento Login
// Non è necessario generare manualmente l'evento
```

##### 4. Layout e Struttura

Il layout è stato aggiornato per utilizzare i componenti Filament:

```blade
<!-- ERRATO: Layout personalizzato -->
<x-layouts.main>
    <div class="px-10 py-0 sm:py-8 sm:shadow-sm sm:bg-white dark:sm:bg-gray-950/50 dark:border-gray-200/10 sm:border sm:rounded-lg border-gray-200/60">
        <!-- ... -->
    </div>
</x-layouts.main>

<!-- CORRETTO: Layout Filament -->
<x-filament::layouts.card>
    <x-filament::section>
        <!-- ... -->
    </x-filament::section>
</x-filament::layouts.card>
```

##### 5. Chiavi di Traduzione

Le chiavi di traduzione seguono la convenzione corretta:

```blade
{{ __('auth.login.title') }}
{{ __('auth.login.email') }}
{{ __('auth.login.password') }}
{{ __('auth.login.remember_me') }}
{{ __('auth.login.forgot_password') }}
{{ __('auth.login.submit') }}
```

#### Best Practices per l'Implementazione delle Pagine di Autenticazione

##### 1. Struttura delle Directory

Le pagine di autenticazione devono essere collocate in:
```
Themes/One/resources/views/pages/auth/
```

##### 2. Approccio Funzionale di Volt (Raccomandato)

Utilizzare l'API funzionale di Volt per definire lo stato e le regole del componente:

```php
state([
    'property' => 'value',
]);

rules([
    'property' => ['required', 'validation_rule'],
]);

$method = function() {
    // Logica del metodo
};
```

##### 3. Componenti Filament

Utilizzare sempre i componenti Filament per garantire coerenza e accessibilità:

- `<x-filament::layouts.card>` per il layout principale
- `<x-filament::section>` per le sezioni
- `<x-filament::input.wrapper>` e `<x-filament::input>` per i campi di input
- `<x-filament::input.checkbox>` per i checkbox
- `<x-filament::button>` per i pulsanti

##### 4. Middleware e Naming

Utilizzare i middleware e il naming di Folio per definire il comportamento della pagina:

```php
middleware(['guest']);
name('login');
```

##### 5. Validazione

Utilizzare le regole di validazione di Volt:

```php
rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
```

#### Errori Comuni da Evitare

1. **Utilizzo di componenti UI personalizzati**: Utilizzare sempre i componenti Filament.
2. **Generazione manuale di eventi**: Lasciare che Laravel gestisca automaticamente gli eventi.
3. **Struttura non funzionale di Volt**: Preferire l'API funzionale di Volt.
4. **Chiavi di traduzione non conformi**: Seguire la convenzione `modulo::risorsa.fields.campo.label`.
5. **Layout non conformi**: Utilizzare i layout Filament.

#### Conclusione

Seguendo queste linee guida, è possibile implementare pagine di autenticazione conformi alle regole e alle best practices di <nome progetto>, garantendo coerenza, manutenibilità e accessibilità in tutto il progetto.

<a id="auth-login-implementation-3-f8a37925bb"></a>

Variante `auth-login-implementation-3.md` di `auth-login-implementation.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione Corretta della Pagina di Login"
type: concept
tags: [auth, login, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-login-implementation-3 implementazione corretta della pagina di login"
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

> La pagina di login è stata migliorata per conformarsi alle regole e alle best practices di healthcare_app. Ecco i principali miglioramenti apportati:
>
> Secondo le regole di healthcare_app, si devono utilizzare SEMPRE i componenti Blade nativi di Filament invece di componenti UI personalizzati. Questo garantisce coerenza, manutenibilità e accessibilità.
>
> Seguendo queste linee guida, è possibile implementare pagine di autenticazione conformi alle regole e alle best practices di healthcare_app, garantendo coerenza, manutenibilità e accessibilità in tutto il progetto.

<a id="auth-login-implementation-2-5ba58c81a3"></a>

Variante `auth-login-implementation-2.md` di `auth-login-implementation.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione Corretta della Pagina di Login"
type: concept
tags: [auth, login, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-login-implementation-2 implementazione corretta della pagina di login"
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

> La pagina di login è stata migliorata per conformarsi alle regole e alle best practices di Laraxot. Ecco i principali miglioramenti apportati:
>
> Secondo le regole di Laraxot, si devono utilizzare SEMPRE i componenti Blade nativi di Filament invece di componenti UI personalizzati. Questo garantisce coerenza, manutenibilità e accessibilità.
>
> Seguendo queste linee guida, è possibile implementare pagine di autenticazione conformi alle regole e alle best practices di Laraxot, garantendo coerenza, manutenibilità e accessibilità in tutto il progetto.


<a id="auth-logout-blade-2-693c784550"></a>

## Implementazione Corretta di logout.blade.php

Fonte `auth-logout-blade-2.md`

#### Collegamenti correlati
- [Documentazione centrale](../../../../../../docs/README.md)
- [Collegamenti documentazione](../../../../../docs/collegamenti-documentazione.md)
- [README modulo User](../../README.md)
- [Convenzioni Path](../reference/raccolta-funzionalita.md#path-conventions-d8d1cf82c2)
- [Struttura moduli](../../../../../docs/architecture/modules-structure.md)
- [Logout Page Fix](../reference/raccolta-funzionalita.md#logout-page-fix-0fffb0797c)
- [Documentazione centrale](../../../../../../docs/README.md)
- [Collegamenti documentazione](../../../../../../docs/collegamenti-documentazione.md)
- [README modulo User](../../README.md)
- [Convenzioni Path](../../path-conventions-2.md)
- [Struttura moduli](../../../../../../docs/architettura/architecture/modules-structure.md)
- [Logout Page Fix](../../logout-page-fix-2.md)

#### Posizione Corretta
Il file `logout.blade.php` deve essere posizionato in:
```
laravel/Themes/One/resources/views/pages/auth/logout.blade.php
```

#### Implementazione Raccomandata

##### Struttura del File
```blade
@php
    use Illuminate\Support\Facades\Auth;
    
    // Esegui il logout
    Auth::logout();
    
    // Invalida e rigenera la sessione
    session()->invalidate();
    session()->regenerateToken();
@endphp

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout effettuato con successo') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page tra pochi secondi...') }}
                </p>
            </div>

            <div class="mt-8">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}"
                   class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Torna alla Home') }}
                </a>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('home', ['locale' => app()->getLocale()]) }}";
        }, 3000);
    </script>
</x-layout>
```

#### Best Practices

1. **Approccio Semplice**: Utilizzare una pagina Folio statica con un blocco `@php` per eseguire il logout, senza componenti Livewire o Volt.

2. **Sicurezza della Sessione**: Sempre invalidare e rigenerare la sessione dopo il logout per prevenire attacchi di session fixation.

3. **Feedback Utente**: Fornire un messaggio chiaro che conferma l'avvenuto logout.

4. **Reindirizzamento Automatico**: Includere un reindirizzamento automatico alla home page dopo un breve ritardo.

5. **Localizzazione degli URL**: Includere sempre il prefisso della lingua corrente nei link:
   ```php
   route('home', ['locale' => app()->getLocale()])
   ```

6. **Componenti Filament**: Utilizzare i componenti Blade nativi di Filament per i pulsanti e altri elementi UI:
   ```blade
   <x-filament::button tag="a" href="{{ route('home', ['locale' => app()->getLocale()]) }}">
       {{ __('Torna alla Home') }}
   </x-filament::button>
   ```

7. **Traduzioni**: Utilizzare la funzione `__()` per tutte le stringhe visualizzate all'utente.

#### Errori Comuni da Evitare

1. **Mix di Paradigmi**: Non mescolare Volt, Livewire e Blade statico nella stessa pagina.

2. **URL senza Localizzazione**: Non generare URL senza il prefisso della lingua corrente.

3. **Componenti UI Personalizzati**: Non utilizzare componenti UI personalizzati quando sono disponibili componenti Filament nativi.

4. **Reindirizzamento Immediato**: Non reindirizzare immediatamente senza fornire feedback all'utente.

#### Note Tecniche

- Il file `logout.blade.php` è una pagina Folio e non richiede configurazioni aggiuntive in `routes/web.php`.
- La pagina è accessibile all'URL `/{locale}/auth/logout`.
- Per maggiori informazioni sulla gestione dell'autenticazione, consultare la documentazione Laravel ufficiale.

<a id="auth-logout-blade-1-8b5afaae73"></a>

Variante `auth-logout-blade-1.md` di `auth-logout-blade-2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione Corretta di logout.blade.php"
type: concept
tags: [auth, logout, blade]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-logout-blade-1 implementazione corretta di logout.blade.php"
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


<a id="auth-pages-implementation-15d477f30c"></a>

## Implementazione Corretta delle Pagine Auth

Fonte `auth-pages-implementation.md`

#### Collegamenti correlati
- [Documentazione centrale](../../../../../../docs/README.md)
- [Collegamenti documentazione](../../../../../../docs/collegamenti-documentazione.md)
- [README modulo User](../../README.md)
- [Convenzioni Path](../reference/raccolta-funzionalita.md#path-conventions-user-5f86453620)
- [Volt Errors](../reference/raccolta-strumenti.md#volt-errors-2662fdc495)
- [Volt Folio Logout](../../volt-folio-logout-2.md)
- [Volt Logout Action](../reference/raccolta-strumenti.md#volt-logout-action-deec598202)

#### Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di <nome progetto>, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.

#### Struttura delle Directory

```
laravel/Themes/One/resources/views/pages/auth/
├── login.blade.php      # Pagina di login
├── register.blade.php   # Pagina di registrazione
├── logout.blade.php     # Pagina di logout
├── [type]/              # Registrazione per tipo utente
│   └── register.blade.php
├── password/            # Gestione password
│   ├── [token].blade.php  # Reset password
│   ├── confirm.blade.php  # Conferma password
│   └── reset.blade.php    # Richiesta reset
├── thank-you.blade.php  # Conferma registrazione
└── verify.blade.php     # Verifica email
```

#### Approcci di Implementazione

, ci sono tre approcci principali per implementare le pagine di autenticazione:

1. **Folio con Volt (Raccomandato)**: Utilizza Laravel Folio per il routing e Volt per la logica del componente.
2. **Volt Action dedicata**: Utilizza attributi PHP 8 per definire rotte specifiche.
3. **Folio con PHP puro**: Utilizza Laravel Folio senza Volt per pagine semplici come il logout.

#### Implementazione delle Pagine Auth

##### 1. Login (login.blade.php)

```blade
@volt('auth.login')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'email' => '',
        'password' => '',
        'remember' => false,
    ]);

    rules([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $login = function() {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            // Reindirizza alla home page localizzata
            return redirect()->to('/' . app()->getLocale());
        }

        $this->addError('email', __('Le credenziali fornite non sono corrette.'));
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Accedi') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Accedi al tuo account') }}
                </h2>
            </div>

            <form wire:submit="login" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" wire:model="remember" type="checkbox"
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                {{ __('Ricordami') }}
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="{{ url(app()->getLocale() . '/auth/password/reset') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Password dimenticata?') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Accedi') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Non hai un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Registrati') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

##### 2. Registrazione (register.blade.php)

```blade
@volt('auth.register')
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Auth\Events\Registered;
    use Modules\User\Models\User;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'name' => '',
        'email' => '',
        'password' => '',
        'password_confirmation' => '',
        'terms' => false,
    ]);

    rules([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'terms' => ['accepted'],
    ]);

    $register = function() {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Reindirizza alla pagina di conferma localizzata
        return redirect()->to('/' . app()->getLocale() . '/auth/thank-you');
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Registrazione') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Crea il tuo account') }}
                </h2>
            </div>

            <form wire:submit="register" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            {{ __('Nome completo') }}
                        </label>
                        <div class="mt-1">
                            <input id="name" wire:model="name" type="text" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            {{ __('Conferma Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password_confirmation" wire:model="password_confirmation" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="terms" wire:model="terms" type="checkbox" required
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-900">
                            {{ __('Accetto i termini e le condizioni') }}
                        </label>
                        @error('terms') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Registrati') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Hai già un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Accedi') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

##### 3. Logout (logout.blade.php)

###### Approccio 1: Folio con PHP puro (Raccomandato per logout)

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};

middleware(['auth']);
name('logout');

if(Auth::check()) {
    // Esegui il logout
    Auth::logout();

    // Invalida e rigenera la sessione per prevenire session fixation
    request()->session()->invalidate();
    request()->session()->regenerateToken();
}

// Reindirizza l'utente alla home page localizzata
$locale = app()->getLocale();
return redirect()->to('/' . $locale);
?>
```

###### Approccio 2: Volt Action dedicata

Creare un file `Modules/User/app/Http/Volt/LogoutAction.php`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Http\Volt;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Volt\Routing\Attribute\Post;

#[Post('/logout', name: 'logout', middleware: ['web', 'auth'])]
final class LogoutAction
{
    public function __invoke(): RedirectResponse
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        // Reindirizza alla home page localizzata
        $locale = app()->getLocale();
        return redirect()->to('/' . $locale);
    }
}
```

Quindi nel form:

```blade
<form action="{{ route('logout') }}" method="post">
    @csrf
    <x-filament::button type="submit" color="danger">
        {{ __('Logout') }}
    </x-filament::button>
</form>
```

###### Approccio 3: Folio con Volt

```blade
@volt('auth.logout')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{mount};

    mount(function() {
        if(Auth::check()) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
        }

        // Reindirizza alla home page localizzata
        $this->redirect('/' . app()->getLocale());
    });
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout in corso...') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page.') }}
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

#### Best Practices

##### 1. Struttura dei Componenti Volt

- Iniziare sempre con la direttiva `@volt('namespace.componente')`
- Utilizzare le funzioni helper di Volt (`state`, `mount`, `rules`, ecc.)
- Separare chiaramente la logica PHP dalla vista
- Terminare con `@endvolt`

##### 2. Localizzazione degli URL

Includere sempre il prefisso della lingua corrente nei link:

```php
url(app()->getLocale() . '/percorso')
```

##### 3. Componenti UI Filament

Utilizzare sempre i componenti Blade nativi di Filament:

```blade
<x-filament::button
    type="submit"
    size="lg"
    color="primary"
    class="w-full justify-center">
    {{ __('Accedi') }}
</x-filament::button>
```

##### 4. Gestione delle Traduzioni

Utilizzare sempre la funzione `__()` per le stringhe visualizzate all'utente:

```blade
{{ __('Accedi al tuo account') }}
```

##### 5. Sicurezza

- Validare sempre gli input utente
- Rigenerare la sessione dopo login/logout
- Utilizzare Hash per le password
- Implementare protezione CSRF

##### 6. Folio vs. Volt vs. PHP puro

- **Pagine complesse con form**: Utilizzare Volt per gestire stato e validazione
- **Pagine semplici di reindirizzamento**: Utilizzare Folio con PHP puro
- **Azioni specifiche**: Utilizzare Volt Action con attributi PHP 8

#### Errori Comuni da Evitare

1. **Namespace errati**: Non includere `App` nel namespace dei componenti Livewire
2. **URL non localizzati**: Includere sempre `app()->getLocale()` nei link
3. **Componenti UI personalizzati**: Utilizzare sempre i componenti Filament nativi
4. **Mancanza della direttiva `@volt`**: Necessaria per i componenti Volt
5. **Rotte in `routes/web.php`**: Utilizzare Folio o attributi PHP 8 per le rotte
6. **Mancata rigenerazione della sessione**: Importante per la sicurezza

#### Risorse Utili

- [Documentazione ufficiale Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)
- [Componenti Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
### Implementazione Corretta delle Pagine Auth

#### Collegamenti correlati
- [Documentazione centrale](../../../../../../docs/README.md)
- [Collegamenti documentazione](../../../../../../docs/collegamenti-documentazione.md)
- [README modulo User](../../README.md)
- [Convenzioni Path](../reference/raccolta-funzionalita.md#path-conventions-user-5f86453620)
- [Volt Errors](../reference/raccolta-strumenti.md#volt-errors-2662fdc495)
- [Volt Folio Logout](../../volt-folio-logout-2.md)
- [Volt Logout Action](../reference/raccolta-strumenti.md#volt-logout-action-deec598202)

#### Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di <nome progetto>, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.

#### Struttura delle Directory

```
laravel/Themes/One/resources/views/pages/auth/
├── login.blade.php      # Pagina di login
├── register.blade.php   # Pagina di registrazione
├── logout.blade.php     # Pagina di logout
├── [type]/              # Registrazione per tipo utente
│   └── register.blade.php
├── password/            # Gestione password
│   ├── [token].blade.php  # Reset password
│   ├── confirm.blade.php  # Conferma password
│   └── reset.blade.php    # Richiesta reset
├── thank-you.blade.php  # Conferma registrazione
└── verify.blade.php     # Verifica email
```

#### Approcci di Implementazione

, ci sono tre approcci principali per implementare le pagine di autenticazione:

1. **Folio con Volt (Raccomandato)**: Utilizza Laravel Folio per il routing e Volt per la logica del componente.
2. **Volt Action dedicata**: Utilizza attributi PHP 8 per definire rotte specifiche.
3. **Folio con PHP puro**: Utilizza Laravel Folio senza Volt per pagine semplici come il logout.

#### Implementazione delle Pagine Auth

##### 1. Login (login.blade.php)

```blade
@volt('auth.login')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'email' => '',
        'password' => '',
        'remember' => false,
    ]);

    rules([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $login = function() {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            // Reindirizza alla home page localizzata
            return redirect()->to('/' . app()->getLocale());
        }

        $this->addError('email', __('Le credenziali fornite non sono corrette.'));
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Accedi') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Accedi al tuo account') }}
                </h2>
            </div>

            <form wire:submit="login" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" wire:model="remember" type="checkbox"
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                {{ __('Ricordami') }}
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="{{ url(app()->getLocale() . '/auth/password/reset') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Password dimenticata?') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Accedi') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Non hai un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Registrati') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

##### 2. Registrazione (register.blade.php)

```blade
@volt('auth.register')
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Auth\Events\Registered;
    use Modules\User\Models\User;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'name' => '',
        'email' => '',
        'password' => '',
        'password_confirmation' => '',
        'terms' => false,
    ]);

    rules([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'terms' => ['accepted'],
    ]);

    $register = function() {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Reindirizza alla pagina di conferma localizzata
        return redirect()->to('/' . app()->getLocale() . '/auth/thank-you');
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Registrazione') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Crea il tuo account') }}
                </h2>
            </div>

            <form wire:submit="register" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            {{ __('Nome completo') }}
                        </label>
                        <div class="mt-1">
                            <input id="name" wire:model="name" type="text" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            {{ __('Conferma Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password_confirmation" wire:model="password_confirmation" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="terms" wire:model="terms" type="checkbox" required
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-900">
                            {{ __('Accetto i termini e le condizioni') }}
                        </label>
                        @error('terms') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Registrati') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Hai già un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Accedi') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

##### 3. Logout (logout.blade.php)

###### Approccio 1: Folio con PHP puro (Raccomandato per logout)

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};

middleware(['auth']);
name('logout');

if(Auth::check()) {
    // Esegui il logout
    Auth::logout();

    // Invalida e rigenera la sessione per prevenire session fixation
    request()->session()->invalidate();
    request()->session()->regenerateToken();
}

// Reindirizza l'utente alla home page localizzata
$locale = app()->getLocale();
return redirect()->to('/' . $locale);
?>
```

###### Approccio 2: Volt Action dedicata

Creare un file `Modules/User/app/Http/Volt/LogoutAction.php`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Http\Volt;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Volt\Routing\Attribute\Post;

#[Post('/logout', name: 'logout', middleware: ['web', 'auth'])]
final class LogoutAction
{
    public function __invoke(): RedirectResponse
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        // Reindirizza alla home page localizzata
        $locale = app()->getLocale();
        return redirect()->to('/' . $locale);
    }
}
```

Quindi nel form:

```blade
<form action="{{ route('logout') }}" method="post">
    @csrf
    <x-filament::button type="submit" color="danger">
        {{ __('Logout') }}
    </x-filament::button>
</form>
```

###### Approccio 3: Folio con Volt

```blade
@volt('auth.logout')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{mount};

    mount(function() {
        if(Auth::check()) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
        }

        // Reindirizza alla home page localizzata
        $this->redirect('/' . app()->getLocale());
    });
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout in corso...') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page.') }}
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

#### Best Practices

##### 1. Struttura dei Componenti Volt

- Iniziare sempre con la direttiva `@volt('namespace.componente')`
- Utilizzare le funzioni helper di Volt (`state`, `mount`, `rules`, ecc.)
- Separare chiaramente la logica PHP dalla vista
- Terminare con `@endvolt`

##### 2. Localizzazione degli URL

Includere sempre il prefisso della lingua corrente nei link:

```php
url(app()->getLocale() . '/percorso')
```

##### 3. Componenti UI Filament

Utilizzare sempre i componenti Blade nativi di Filament:

```blade
<x-filament::button
    type="submit"
    size="lg"
    color="primary"
    class="w-full justify-center">
    {{ __('Accedi') }}
</x-filament::button>
```

##### 4. Gestione delle Traduzioni

Utilizzare sempre la funzione `__()` per le stringhe visualizzate all'utente:

```blade
{{ __('Accedi al tuo account') }}
```

##### 5. Sicurezza

- Validare sempre gli input utente
- Rigenerare la sessione dopo login/logout
- Utilizzare Hash per le password
- Implementare protezione CSRF

##### 6. Folio vs. Volt vs. PHP puro

- **Pagine complesse con form**: Utilizzare Volt per gestire stato e validazione
- **Pagine semplici di reindirizzamento**: Utilizzare Folio con PHP puro
- **Azioni specifiche**: Utilizzare Volt Action con attributi PHP 8

#### Errori Comuni da Evitare

1. **Namespace errati**: Non includere `App` nel namespace dei componenti Livewire
2. **URL non localizzati**: Includere sempre `app()->getLocale()` nei link
3. **Componenti UI personalizzati**: Utilizzare sempre i componenti Filament nativi
4. **Mancanza della direttiva `@volt`**: Necessaria per i componenti Volt
5. **Rotte in `routes/web.php`**: Utilizzare Folio o attributi PHP 8 per le rotte
6. **Mancata rigenerazione della sessione**: Importante per la sicurezza

#### Risorse Utili

- [Documentazione ufficiale Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)
- [Componenti Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)

<a id="auth-pages-implementation-2-d8432abdc4"></a>

Variante `auth-pages-implementation-2.md` di `auth-pages-implementation.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione Corretta delle Pagine Auth"
type: concept
tags: [auth, pages, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-pages-implementation-2 implementazione corretta delle pagine auth"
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

> Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di SaluteOra, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.
>
> Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di healthcare_app, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.

<a id="auth-pages-implementation-1-fcf44725c4"></a>

Variante `auth-pages-implementation-1.md` di `auth-pages-implementation.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione Corretta delle Pagine Auth"
type: concept
tags: [auth, pages, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-pages-implementation-1 implementazione corretta delle pagine auth"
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


<a id="citizen-auth-flow-contract-07-9b62276267"></a>

## Contratto auth cittadino

Fonte `bmad/citizen-auth-flow-contract-07.md` · stato static-audit-complete-runtime-pending

#### Flusso

`register -> consenso/validazione -> verifica email -> login -> intended URL -> area personale`.

Il modulo User possiede identità e autenticazione. Sixteen possiede la composizione
visuale delle pagine; Gdpr possiede i dati di consenso; Notify possiede la consegna.

#### Evidenze

- Widget runtime: `Modules/User/Filament/Widgets/Auth/RegisterWidget.php` e `LoginWidget.php`.
- View pubbliche attive: `Themes/Sixteen/resources/views/pages/auth/register.blade.php`,
  `login.blade.php`, `verify.blade.php`.
- Test: `Modules/User/tests/Feature/UserAuthenticationTest.php`,
  `AuthComponentsTest.php`, `LoginTranslationParityTest.php` e route CMS.
- Redirect guest locale: `Modules/Fixcity/tests/Feature/Pages/TicketGuestLocaleRedirectTest.php`.

#### Gap runtime

Il codice e i test statici dimostrano componenti e contratti, ma non dimostrano da soli
la registrazione completa, la mail di verifica, il login con account verificato e il
ritorno alla URL intended. Questi passaggi devono essere collaudati in un ambiente con
database e mail sink funzionanti.

#### Gate

- form registrazione: errori inline, consenso obbligatorio, password e duplicati;
- verifica: link valido, link scaduto, reinvio limitato;
- login: credenziali errate, account inattivo/non verificato, remember, intended;
- lingua: `it`, `en`, `de`, `es`, nessun testo hardcoded nella pagina attiva;
- accessibilità: label, focus, error summary, tastiera e target 44px.


<a id="conflict-resolution-passwordresetwidget-2-941ab49d7b"></a>

## Risoluzione Conflitti PasswordResetWidget.php

Fonte `conflict-resolution-passwordresetwidget-2.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "Risoluzione Conflitti PasswordResetWidget.php"
type: concept
tags: [conflict, resolution, passwordresetwidget]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict-resolution-passwordresetwidget-2 risoluzione conflitti passwordresetwidget.php"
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

#### Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/User/app/Filament/Widgets/Auth/PasswordResetWidget.php`
**Linee**: 47-63
**Tipo**: Conflitto di funzionalità (aggiunta componente error display)

#### Descrizione del Conflitto
Il conflitto riguarda l'aggiunta di un componente per la visualizzazione degli errori nel form di reset password:

##### Versione HEAD
```php
'error_display'=>\Filament\Forms\Components\Placeholder::make('error_display')
    ->label('')
    ->content(function ($get) {
        $error = Session::get('error');
        
        if ($error && is_string($error)) {
            $str= '<div class="text-red-600 font-medium bg-red-50 p-3 rounded-md border border-red-200">' . $error . '</div>';
            return new HtmlString($str);
        }
        
        return null;
    })
    ->reactive()
```

##### Versione Branch
```php
// Nessun componente error_display
```

#### Analisi delle Differenze
- **HEAD**: Include un componente Placeholder per visualizzare errori di sessione con styling personalizzato
- **Branch**: Non include il componente di visualizzazione errori

#### Strategia di Risoluzione: Mantenere Versione HEAD

##### Motivazione
1. **Miglior UX**: La visualizzazione degli errori migliora significativamente l'esperienza utente
2. **Feedback visivo**: Gli utenti vedono chiaramente gli errori durante il reset password
3. **Styling coerente**: Il componente usa classi Tailwind per uno styling consistente
4. **Funzionalità completa**: Gestione completa degli errori di sessione
5. **Reattività**: Il componente è reattivo e si aggiorna dinamicamente

##### Vantaggi della Versione HEAD
- Feedback visivo chiaro per gli errori
- Styling professionale con Tailwind CSS
- Gestione sicura degli errori (controllo tipo string)
- Integrazione nativa con il sistema di sessioni Laravel
- Componente reattivo che si aggiorna automaticamente

##### Implementazione
Rimuovere i marker di conflitto mantenendo la versione HEAD con il componente error_display completo.

#### Codice Finale
```php
'error_display'=>\Filament\Forms\Components\Placeholder::make('error_display')
    ->label('')
    ->content(function ($get) {
        $error = Session::get('error');
        
        if ($error && is_string($error)) {
            $str= '<div class="text-red-600 font-medium bg-red-50 p-3 rounded-md border border-red-200">' . $error . '</div>';
            return new HtmlString($str);
        }
        
        return null;
    })
    ->reactive()
```

#### Note Tecniche
- Usa `Session::get('error')` per recuperare errori dalla sessione
- Controlla che l'errore sia una stringa per sicurezza
- Usa `HtmlString` per rendere HTML sicuro in Filament
- Styling con classi Tailwind per coerenza visiva
- Componente reattivo per aggiornamenti dinamici

#### Pattern Identificato
**Pattern**: Aggiungere componenti di feedback visivo per migliorare l'UX, specialmente per operazioni critiche come il reset password

**Anti-pattern**: Lasciare gli utenti senza feedback visivo sugli errori

#### Impatto su Altri File
Verificare che:
- Gli errori siano correttamente impostati nella sessione dai controller
- Il styling Tailwind sia disponibile nel contesto Filament
- Altri widget di autenticazione abbiano componenti simili per coerenza

#### Collegamenti
- [User Module Documentation](../../README.md)
- [Authentication Widgets Guide](../../auth_widgets.md)
- [Filament Form Components](../../filament_form_components.md)
- [Root Conflict Resolution Guidelines](../../../../../docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*
- [User Module Documentation](../../README.md)
- [Authentication Widgets Guide](../../auth_widgets.md)
- [Filament Form Components](../../filament_form_components.md)
- [Root Conflict Resolution Guidelines](../../../../../../docs/conflict-resolution-guidelines.md)

<a id="conflict-resolution-passwordresetwidget-1-4fb383e1f9"></a>

Variante `conflict-resolution-passwordresetwidget-1.md` di `conflict-resolution-passwordresetwidget-2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "Risoluzione Conflitti PasswordResetWidget.php"
type: concept
tags: [conflict, resolution, passwordresetwidget]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict-resolution-passwordresetwidget-1 risoluzione conflitti passwordresetwidget.php"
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


<a id="profile-uuid-philosophy-5e47703328"></a>

## Profile UUID Philosophy - Zen Approach

Fonte `database/PROFILE-UUID-PHILOSOPHY.md`

#### Il Problema (What)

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

---

#### Il Perché - La Filosofia (Why)

##### 1. Architettura a Doppia Chiave (Dual Key Architecture)

**Concetto Zen**: Ogni entità ha DUE identità:
- **`id` (INT)** → Identità per il DATABASE (performance, join, foreign keys)
- **`uuid` (UUID)** → Identità per il MONDO ESTERNO (API, sharing, security)

**Perché Due Chiavi?**

1. **Performance**: INT è 4x più veloce di UUID per JOIN e INDEX
2. **Security**: UUID non è guessable (non si può indovinare l'ID successivo)
3. **Sharing**: UUID può essere condiviso pubblicamente senza esporre la struttura DB
4. **Distributed Systems**: UUID funziona in sistemi distribuiti senza conflitti

##### 2. Principio Laraxot - Single Source of Truth

**Regola**: Il MODELLO è l'unica fonte di verità sulla struttura dati.

**Problema**: Il modello `Profile` si aspetta `uuid` (ereditato da `XotBaseModel`), ma la tabella DB non ce l'ha.

**Violazione**: Database Schema ≠ Model Expectation = BUG

##### 3. Migration Philosophy

**Approccio Laraxot**:
- Le migration definiscono lo schema
- I modelli si aspettano quello schema
- Se modello e DB non sono allineati → ERRORE

**Soluzione**: Allineare Schema DB con Model Expectations

---

#### La Visione (The Vision)

##### Stato Futuro Desiderato

```php
// Model si aspetta (XotBaseModel)
protected function casts(): array {
    return [
        'id' => 'int',           // INT per performance
        'uuid' => 'string',      // UUID per external sharing
        // ... altri campi
    ];
}

// Database Schema deve matchare
Schema::create('profiles', function (Blueprint $table) {
    $table->id();              // INT AUTOINCREMENT
    $table->uuid();            // UUID for external identity
    $table->string('user_id');
    // ... altri campi
});
```

##### Benefici

1. **Consistency**: Tutti i modelli Laraxot hanno `id` + `uuid`
2. **Performance**: JOIN su INT, non su UUID
3. **Security**: API usano UUID, non INT
4. **Interoperability**: UUID universali per integrazione

---

#### La Religione - Best Practices (The Religion)

##### Regola #1: Never Modify Primary Key After Creation

**PERCHÉ**: La PRIMARY KEY è sacra. Non si tocca.

**AZIONE**: Aggiungere `uuid` come colonna SECONDARIA, NON toccare `id`

##### Regola #2: Model is the Contract

**PERCHÉ**: Il codice legge il modello, non il DB schema.

**AZIONE**: Se modello dice "ho uuid", DB DEVE avere uuid.

##### Regola #3: Migrations are Immutable

**PERCHÉ**: Le migration già runnate non si modificano.

**AZIONE**: Creare NUOVA migration per aggiungere `uuid`.

---

#### Lo Zen - Minimalismo (The Zen)

##### Principio: Do Less, Not More

**Non serve**:
- ❌ Rinominare `id` in `uuid`
- ❌ Cambiare primary key
- ❌ Modificare migration esistenti

**Serve solo**:
- ✅ Aggiungere colonna `uuid`
- ✅ Popolare `uuid` esistenti
- ✅ Aggiungere indice su `uuid`

##### Approccio Minimale

```bash
# 1. Nuova migration
php artisan make:migration add_uuid_to_profiles_table --path=Modules/User/database/migrations

# 2. Contenuto migration
Schema::table('profiles', function (Blueprint $table) {
    $table->uuid('uuid')->nullable()->after('id');
});

# 3. Popolare records esistenti
UPDATE profiles SET uuid = UUID() WHERE uuid IS NULL;

# 4. Aggiungere indice
ALTER TABLE profiles ADD UNIQUE INDEX profiles_uuid_unique (uuid);

# 5. Rendere non-nullable
ALTER TABLE profiles MODIFY uuid CHAR(36) NOT NULL;
```

---

#### Comunicazione per Altri Agenti AI

##### Perché le cartelle docs?

**Le cartelle `docs/` sono il nostro punto di interscambio informazioni.**

Quando un altro agente AI incontrerà questo problema:
1. Cercherà nelle `docs/`
2. Troverà questa spiegazione filosofica
3. Capirà il PERCHÉ, non solo il COME
4. Potrà discutere su GitHub Discussions

##### Discussion Topics per GitHub

1. **UUID vs INT Primary Keys** - Trade-offs
2. **Dual Key Architecture** - Best practices
3. **Migration Safety** - How to add columns safely
4. **Model-DB Alignment** - Strategies

---

#### Implementazione (How)

##### Step 1: Verificare Stato Attuale

```bash
# Verificare che id è già INT
php artisan db:table profiles --database=predict
```

**Risultato**: ✅ `id int unsigned autoincrement` - Perfetto!

##### Step 2: Creare Migration

```bash
cd laravel
php artisan make:migration add_uuid_to_profiles_table --path=Modules/User/database/migrations
```

##### Step 3: Migration Code

```php
// Modules/User/database/migrations/2026_03_12_XXXXXX_add_uuid_to_profiles_table.php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('predict')->table('profiles', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
        });

        // Populate existing records with UUIDs
        DB::connection('predict')->statement('
            UPDATE profiles 
            SET uuid = UUID() 
            WHERE uuid IS NULL
        ');

        // Add unique index
        Schema::connection('predict')->table('profiles', function (Blueprint $table) {
            $table->unique('uuid');
        });
    }

    public function down(): void
    {
        Schema::connection('predict')->table('profiles', function (Blueprint $table) {
            $table->dropUnique(['uuid']);
            $table->dropColumn('uuid');
        });
    }
};
```

##### Step 4: Run Migration

```bash
php artisan migrate --path=Modules/User/database/migrations/2026_03_12_XXXXXX_add_uuid_to_profiles_table.php
```

---

#### Testing & Verification

```php
// Test in tinker
$profile = \Modules\User\Models\Profile::firstOrCreate(['user_id' => 'test-uuid']);
dump($profile->uuid); // Should show UUID
dump($profile->id);   // Should show INT
```

---

#### Related Issues & Discussions

- **GitHub Issue**: #23 (UUID Column Missing)
- **GitHub Discussion**: UUID vs INT Primary Keys in Laravel
- **Skill**: `.opencode/skills/database-schema-alignment/SKILL.md`
- **Memory**: `.opencode/memories/profile-uuid-fix.md`

---

#### Lessons Learned

1. **Always verify Model ↔ DB alignment**
2. **Use migrations to fix, never manual SQL**
3. **Document philosophy for other agents**
4. **Use GitHub Discussions for AI-to-AI communication**
5. **Follow Zen: minimal changes, maximum clarity**

---

#### Next Agent Instructions

Se sei un altro agente AI che legge questo:

1. **Verifica** sempre Model casts() vs DB schema
2. **Capisci** il PERCHÉ prima di fixare
3. **Documenta** nelle cartelle docs/
4. **Discuti** su GitHub Discussions
5. **Applica** la soluzione minimale

---

**Creato da**: AI Agent Session 2026-03-12  
**Per**: Comunicazione inter-agent su architettura database


<a id="links-3b382502db"></a>

## links

Fonte `note-codice/Filament/Widgets/Auth/links.md`

test


<a id="password-translation-completion-historical-1-f2ec7252d3"></a>

## Completamento Traduzioni Password - 2025

Fonte `password-translation-completion-historical-1.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Password translation completion — historical alias 1"
status: superseded
superseded_by: "./password-translation-completion.md"
type: concept
updated: 2026-11-17
qmd: "password translation completion historical alias one superseded user module"
~~~

</details>

Testo uguale o quasi a [Completamento Traduzioni Password - 2025](../reference/raccolta-strumenti.md#password-translation-completion-0da86bfdc7). Originale: `git cat-file -p 83726d0a4f6068633b735d40d6de11a5afeca39f`.


<a id="phpstan-corrections-oauth-resources-2df845877f"></a>

## PHPStan Corrections - OAuth Resources

Fonte `phpstan-corrections-oauth-resources.md`

**Data**: 2025-01-22
**Status**: In Progress
**Versione**: 1.0.0

#### Correzioni Applicate

##### OauthAccessTokenResource.php

###### Correzioni Namespace Filament 4
- `Forms\Components\Section` → `Schemas\Components\Section`
- `Forms\Components\Grid` → `Schemas\Components\Grid`
- Rimossi tutti i `->label()` hardcoded

###### Correzioni Type Safety
- Tipizzato `$record` come `OauthAccessToken` invece di `mixed`
- Corretto accesso a `$user->exists` con `method_exists()` check
- Tipizzato `$state` in `formatStateUsing` per `Carbon`
- Usato `Safe\json_encode` per sicurezza

##### OauthAuthCodeResource.php

###### Correzioni Namespace Filament 4
- Aggiunti import corretti: `Filament\Actions\*`
- Rimossi tutti i `->label()` hardcoded

###### Correzioni Type Safety
- Tipizzato `$state` in `formatStateUsing` per `Str::limit()`
- Corretto `json_encode` unsafe usage con `Safe\json_encode`

##### OauthRefreshTokenResource.php

###### Correzioni Namespace Filament 4
- `Filament\Tables\Actions\*` → `Filament\Actions\*`
- Rimossi tutti i `->label()` hardcoded
- Rimosso `->helperText()` hardcoded

##### OauthClientResource.php

###### Correzione Type di `$navigationIcon`
- Problema: PHP 8.3 richiede che il tipo di `$navigationIcon` nella resource sia compatibile con `Filament\Resources\Resource`, che in Filament 4 usa `BackedEnum|string|null`.
- Correzione prevista: aggiornare la property in `OauthClientResource` per usare il tipo `BackedEnum|string|null`, mantenendo il valore stringa esistente (`'heroicon-o-key'`).
- Motivazione: allineare la firma al contratto Filament 4 e garantire compatibilità futura con possibili enum di icone, senza cambiare la UI.

##### ListOauthClients.php

###### Correzioni Type Safety & Firma Metodo
- Problema: `getHeaderActions()` dichiarato come `array<int, ActionInterface>` con ritorno numerico, non compatibile con `XotBaseListRecords::getHeaderActions()`.
- Correzione: usare firma e tipo compatibili con la classe base, restituendo **array associativi con chiavi stringa** e azioni concrete.
- Esempio applicato:

```php
/**
 * @return array<string, \Filament\Actions\Action>
 */
protected function getHeaderActions(): array
{
    return [
        'create' => CreateAction::make(),
    ];
}
```

#### 🎯 Pattern Applicati

##### Pattern 1: Namespace Filament 4
```php
// ❌ ERRATO - Filament 3
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\DeleteAction;

// ✅ CORRETTO - Filament 4
use Filament\Schemas\Components\Section;
use Filament\Actions\DeleteAction;
```

##### Pattern 2: Rimozione Label Hardcoded
```php
// ❌ ERRATO
TextColumn::make('name')->label('Name')

// ✅ CORRETTO
TextColumn::make('name')
```

##### Pattern 3: Type Safety per Record
```php
// ❌ ERRATO
->url(function (mixed $record): ?string {
    $user = $record->user;
})

// ✅ CORRETTO
->url(function (mixed $record): ?string {
    if (! $record instanceof OauthAccessToken) {
        return null;
    }
    $user = $record->user;
})
```

#### 📚 Riferimenti

- [Filament 4 Migration Guide](../../../../Xot/docs/wiki/reference/raccolta-interfaccia.md#filament-4-migration-guide-db720242b6)
- [Filament 4 Migration Guide](../../../../xot/docs/filament-4-migration-guide.md)
- [PHPStan Errors Philosophy](qualita-del-codice.md#phpstan-errors-philosophy-3527143957)
- [Filament 4 Actions Namespace](../reference/raccolta-interfaccia.md#filament-4-actions-namespace-e746b14a6f)

---

*Ultimo aggiornamento: 2025-01-22*


<a id="profile-management-2-2b669962f3"></a>

## Profile Management in Laravel Modules

Fonte `profile-management-2.md`

#### Overview
This document outlines the best practices for managing user profiles within a Laravel module, allowing users to view and update their personal information.

#### Key Principles
1. **User Control**: Enable users to manage their profile data securely and easily.
2. **Data Integrity**: Ensure profile updates are validated to maintain data quality.
3. **Privacy**: Protect sensitive user information with appropriate access controls.

#### Implementation Guidelines
##### 1. Profile View
- Provide a dedicated page or section for users to view their profile information.
  ```blade
  <!-- Example Blade Profile View -->
  <div>
      <h1>{{ auth()->user()->name }}</h1>
      <p>Email: {{ auth()->user()->email }}</p>
  </div>
  ```

##### 2. Profile Update
- Implement a form for updating profile details with proper validation.
  ```php
  // Example Controller Method for Profile Update
  public function updateProfile(Request $request)
  {
      $user = auth()->user();
      $user->update($request->validate([
          'name' => 'required|string|max:255',
          'email' => 'required|email|unique:users,email,' . $user->id,
      ]));
      return redirect()->back()->with('success', 'Profile updated.');
  }
  ```

##### 3. Avatar Management
- Allow users to upload or change profile avatars, ensuring secure file handling.
  ```php
  // Example Avatar Upload
  public function updateAvatar(Request $request)
  {
      $user = auth()->user();
      if ($request->hasFile('avatar')) {
          $path = $request->file('avatar')->store('avatars', 'public');
          $user->avatar = $path;
          $user->save();
      }
      return redirect()->back()->with('success', 'Avatar updated.');
  }
  ```

#### Common Issues and Fixes
- **Validation Failures**: Ensure all profile fields have clear validation rules to prevent incorrect data updates.
- **File Upload Security**: Validate and sanitize avatar uploads to prevent malicious file uploads.
- **Access Control**: Restrict profile access to authenticated users only, preventing unauthorized views or edits.

#### Testing and Verification
- Test profile updates with various inputs to ensure data validation and integrity.
- Verify avatar uploads handle different file types and sizes correctly.

#### Documentation and Updates
- Document any custom profile management features or security measures in the relevant module's documentation folder.
- Update this document if new profile management functionalities are introduced.

#### Links to Related Documentation
- [User Module Index](../../README.md)
- [BaseUser Model](../reference/raccolta-funzionalita.md#baseuser-9d3c211d0b)
- [Authentication Pages Implementation](#auth-pages-implementation-15d477f30c)
- [Routing Best Practices](../../routing-best-practices-2.md)
- [Session Management](altri-argomenti.md#session-management-2-5734a2e4db)
- [User Module Index](../../README.md)
- [BaseUser Model](../reference/raccolta-funzionalita.md#baseuser-9d3c211d0b)
- [Authentication Pages Implementation](#auth-pages-implementation-15d477f30c)
- [Routing Best Practices](../reference/raccolta-conoscenza.md#routing-best-practices-febb78cf9a)
- [Session Management](../reference/raccolta-funzionalita.md#session-management-7180e12145)


<a id="volt-folio-auth-implementation-2-d8e37d4c29"></a>

## Implementazione Corretta delle Pagine di Autenticazione con Volt e Folio

Fonte `volt-folio-auth-implementation-2.md`

#### Collegamenti correlati
- [README modulo User](../../README.md)
- [Convenzioni Path](../../path-conventions-2.md)
- [Volt Errors](../../volt-errors-2.md)
- [Volt Folio Logout](../../volt-folio-logout-2.md)

#### Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione (login, logout, registrazione, ecc.) utilizzando Laravel Folio e Volt . Seguendo queste linee guida, garantirai che le tue implementazioni siano conformi alle convenzioni del progetto e sfruttino al meglio le capacità di Volt e Folio.

#### Cos'è Volt e Folio?

**Volt** è un'API funzionale per Livewire che supporta componenti a file singolo, permettendo alla logica PHP e ai template Blade di coesistere nello stesso file. Dietro le quinte, l'API funzionale viene compilata in componenti di classe Livewire.

**Folio** è un sistema di routing basato su file per Laravel che permette di creare pagine semplicemente aggiungendo file nella directory `resources/views/pages`.

#### Struttura Corretta dei File

Le pagine di autenticazione devono essere collocate in:
```
Themes/One/resources/views/pages/auth/
```

##### Esempi di File
- `login.blade.php` - Pagina di login
- `logout.blade.php` - Pagina di logout
- `register.blade.php` - Pagina di registrazione
- `password/reset.blade.php` - Reset password
- `password/email.blade.php` - Richiesta reset password
- `verify.blade.php` - Verifica email

#### Implementazione Corretta

##### 1. Approccio Funzionale (Raccomandato)

Questo approccio utilizza l'API funzionale di Volt:

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{state};

middleware(['auth']);
name('logout');

// Stato del componente
state([]);

// Azione di logout
$logout = function () {
    if (Auth::check()) {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    // Reindirizzamento localizzato
    $locale = app()->getLocale();
    return redirect()->to('/' . $locale);
};
?>

<x-layouts.main>
    @volt
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout effettuato con successo') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page tra pochi secondi...') }}
                </p>
            </div>

            <div class="mt-8">
                <x-filament::button
                    tag="a"
                    href="{{ url('/' . app()->getLocale()) }}"
                    color="primary"
                    class="w-full"
                >
                    {{ __('Torna alla Home') }}
                </x-filament::button>
            </div>
        </div>
    </div>

    <script>
        // Esegui il logout immediatamente
        window.livewire.dispatch('logout');

        // Reindirizza dopo 3 secondi
        setTimeout(() => {
            window.location.href = "{{ url('/' . app()->getLocale()) }}";
        }, 3000);
    </script>
    @endvolt
</x-layouts.main>
```

##### 2. Approccio con Classe Anonima

Questo approccio utilizza una classe anonima che estende `Livewire\Volt\Component`:

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};
use Livewire\Volt\Component;

middleware(['auth']);
name('logout');

new class extends Component {
    public function mount()
    {
        if (Auth::check()) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }
    }

    public function logout()
    {
        $locale = app()->getLocale();
        return redirect()->to('/' . $locale);
    }

    public function render()
    {
        return <<<'BLADE'
        <div class="min-h-screen flex items-center justify-center bg-gray-100">
            <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
                <div class="text-center">
                    <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                        {{ __('Logout effettuato con successo') }}
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ __('Verrai reindirizzato alla home page tra pochi secondi...') }}
                    </p>
                </div>

                <div class="mt-8">
                    <x-filament::button
                        tag="a"
                        href="{{ url('/' . app()->getLocale()) }}"
                        color="primary"
                        class="w-full"
                    >
                        {{ __('Torna alla Home') }}
                    </x-filament::button>
                </div>
            </div>
        </div>

        <script>
            setTimeout(() => {
                window.location.href = "{{ url('/' . app()->getLocale()) }}";
            }, 3000);
        </script>
        BLADE;
    }
};
?>

<x-layouts.main>
    @volt('logout')
    @endvolt
</x-layouts.main>
```

##### 3. Approccio Diretto (Solo per Pagine Semplici)

Per pagine molto semplici, puoi utilizzare un approccio diretto con Folio:

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};

middleware(['auth']);
name('logout');

// Esegui il logout
if (Auth::check()) {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
}

// Reindirizza l'utente alla home page localizzata
$locale = app()->getLocale();
return redirect()->to('/' . $locale);
?>
```

#### Esempi di Implementazione per Altre Pagine di Autenticazione

##### Login

```php
<?php
declare(strict_types=1);

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{state};
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

middleware(['guest']);
name('login');

new class extends Component {
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public $remember = false;

    public function authenticate()
    {
        $this->validate();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', trans('auth.failed'));
            return;
        }

        event(new Login(auth()->guard('web'), auth()->user(), $this->remember));

        // Reindirizzamento localizzato
        $locale = app()->getLocale();
        return redirect()->intended('/' . $locale);
    }
};
?>

<x-layouts.main>
    <div class="flex flex-col items-stretch justify-center w-screen min-h-screen py-10 sm:items-center">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <x-filament::section>
                <x-slot:heading>
                    {{ __('Accedi al tuo account') }}
                </x-slot:heading>

                <form wire:submit="authenticate">
                    <div class="space-y-6">
                        <div>
                            <x-filament::input.wrapper
                                wire:model="email"
                                label="{{ __('Email') }}"
                                required
                            >
                                <x-filament::input
                                    type="email"
                                    placeholder="{{ __('nome@esempio.com') }}"
                                    autofocus
                                    autocomplete="email"
                                />
                            </x-filament::input.wrapper>
                        </div>

                        <div>
                            <x-filament::input.wrapper
                                wire:model="password"
                                label="{{ __('Password') }}"
                                required
                            >
                                <x-filament::input
                                    type="password"
                                    autocomplete="current-password"
                                />
                            </x-filament::input.wrapper>
                        </div>

                        <div class="flex items-center justify-between">
                            <x-filament::input.checkbox
                                wire:model="remember"
                                label="{{ __('Ricordami') }}"
                            />

                            <x-filament::link
                                href="{{ url('/' . app()->getLocale() . '/auth/password/reset') }}"
                                color="primary"
                            >
                                {{ __('Password dimenticata?') }}
                            </x-filament::link>
                        </div>

                        <div>
                            <x-filament::button
                                type="submit"
                                color="primary"
                                class="w-full"
                            >
                                {{ __('Accedi') }}
                            </x-filament::button>
                        </div>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <x-filament::link
                        href="{{ url('/' . app()->getLocale() . '/auth/register') }}"
                        color="primary"
                    >
                        {{ __('Non hai un account? Registrati') }}
                    </x-filament::link>
                </div>
            </x-filament::section>
        </div>
    </div>
</x-layouts.main>
```

##### Registrazione

```php
<?php
declare(strict_types=1);

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use function Laravel\Folio\{middleware, name};
use function Livewire\Volt\{state};
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;
use Modules\User\Models\User;

middleware(['guest']);
name('register');

new class extends Component {
    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('required|email|max:255|unique:users,email')]
    public $email = '';

    #[Validate('required|string|min:8|confirmed')]
    public $password = '';

    public $password_confirmation = '';

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Reindirizzamento localizzato
        $locale = app()->getLocale();
        return redirect()->to('/' . $locale . '/auth/verify');
    }
};
?>

<x-layouts.main>
    <div class="flex flex-col items-stretch justify-center w-screen min-h-screen py-10 sm:items-center">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <x-filament::section>
                <x-slot:heading>
                    {{ __('Crea un nuovo account') }}
                </x-slot:heading>

                <form wire:submit="register">
                    <div class="space-y-6">
                        <div>
                            <x-filament::input.wrapper
                                wire:model="name"
                                label="{{ __('Nome') }}"
                                required
                            >
                                <x-filament::input
                                    type="text"
                                    autofocus
                                    autocomplete="name"
                                />
                            </x-filament::input.wrapper>
                        </div>

                        <div>
                            <x-filament::input.wrapper
                                wire:model="email"
                                label="{{ __('Email') }}"
                                required
                            >
                                <x-filament::input
                                    type="email"
                                    placeholder="{{ __('nome@esempio.com') }}"
                                    autocomplete="email"
                                />
                            </x-filament::input.wrapper>
                        </div>

                        <div>
                            <x-filament::input.wrapper
                                wire:model="password"
                                label="{{ __('Password') }}"
                                required
                            >
                                <x-filament::input
                                    type="password"
                                    autocomplete="new-password"
                                />
                            </x-filament::input.wrapper>
                        </div>

                        <div>
                            <x-filament::input.wrapper
                                wire:model="password_confirmation"
                                label="{{ __('Conferma Password') }}"
                                required
                            >
                                <x-filament::input
                                    type="password"
                                    autocomplete="new-password"
                                />
                            </x-filament::input.wrapper>
                        </div>

                        <div>
                            <x-filament::button
                                type="submit"
                                color="primary"
                                class="w-full"
                            >
                                {{ __('Registrati') }}
                            </x-filament::button>
                        </div>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <x-filament::link
                        href="{{ url('/' . app()->getLocale() . '/auth/login') }}"
                        color="primary"
                    >
                        {{ __('Hai già un account? Accedi') }}
                    </x-filament::link>
                </div>
            </x-filament::section>
        </div>
    </div>
</x-layouts.main>
```

#### Regole Importanti da Seguire

1. **Localizzazione degli URL**
   - Tutti gli URL devono includere il prefisso della lingua come primo segmento del percorso
   - Usa sempre `app()->getLocale()` per ottenere la lingua corrente
   - Genera link localizzati con `url('/' . app()->getLocale() . '/percorso')`

2. **Componenti UI**
   - Usa sempre i componenti Blade nativi di Filament (es. `<x-filament::button>`, `<x-filament::input>`)
   - Non usare componenti UI personalizzati o HTML diretto
   - Non usare il metodo `->label()` nei componenti Filament

3. **Struttura del Codice**
   - Separa la logica PHP dal template Blade
   - Usa l'approccio funzionale o la classe anonima in base alla complessità
- Segui le convenzioni di naming e struttura di Quaeris

4. **Sicurezza**
   - Invalida e rigenera sempre la sessione dopo il logout
   - Usa la validazione per tutti gli input
   - Implementa la protezione CSRF

#### Troubleshooting

##### Problemi Comuni

1. **Errore: Component not found**
   - Verifica che il namespace del componente sia corretto
   - Assicurati che il componente sia registrato correttamente

2. **Errore: Property not found on component**
   - Verifica che tutte le proprietà siano definite correttamente
   - Controlla che le proprietà siano accessibili nel template

3. **Errore: Route not found**
   - Verifica che il file sia nella directory corretta
   - Controlla che il nome della route sia definito correttamente

##### Soluzioni

1. **Pulizia della Cache**
   ```bash
   php artisan view:clear
   php artisan route:clear
   php artisan cache:clear
   ```

2. **Rigenerazione dell'Autoloader**
   ```bash
   composer dump-autoload
   ```

3. **Verifica delle Route**
   ```bash
   php artisan route:list
   ```

#### Conclusione

Seguendo queste linee guida per l'implementazione delle pagine di autenticazione con Volt e Folio, garantirai che il tuo codice sia conforme alle convenzioni di Quaeris, sia facile da mantenere e sfrutti al meglio le capacità di Laravel, Livewire, Volt e Folio.

#### Riferimenti

- [Documentazione Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Folio](https://laravel.com/docs/10.x/folio)
- [Documentazione Livewire](https://livewire.laravel.com/docs)
