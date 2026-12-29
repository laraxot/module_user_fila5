---
title: "User · Traduzioni e lingue"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, traduzioni]
qmd: "User Traduzioni e lingue"
---

# User · Traduzioni e lingue

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Implementazione del Selettore di Lingua e Avatar Utente nell'Header](#header-language-avatar-implementation-3-07672a4091) · `header-language-avatar-implementation-3.md`
  - variante [`header-language-avatar-implementation-2.md`](#header-language-avatar-implementation-2-65fa04c5ec)
  - variante [`header-language-avatar-implementation-1.md`](#header-language-avatar-implementation-1-36dbb57372)
- [Implementazione del Selettore di Lingua con Bandiere SVG](#header-language-selector-with-flags-2-84f6b905aa) · `header-language-selector-with-flags-2.md`
  - variante [`header-language-selector-with-flags-1-1.md`](#header-language-selector-with-flags-1-1-821d20e8b2)
  - variante [`header-language-selector-with-flags-1.md`](#header-language-selector-with-flags-1-aa51c95c6b)
- [Archiviazione Contracts orfani e backup lang (ponytail audit)](#contracts-and-lang-backup-archival-30-6bf3d635e7) · `wiki/decisions/contracts-and-lang-backup-archival-30.md`
- [Archiviazione Contracts orfani e backup lang (ponytail audit)](#contracts-and-lang-backup-archival-archiviazione-orfani-ponytail-audit-211d49c9c5) · `wiki/decisions/contracts-and-lang-backup-archival-archiviazione-orfani-ponytail-audit.md`

<a id="header-language-avatar-implementation-3-07672a4091"></a>

## Implementazione del Selettore di Lingua e Avatar Utente nell'Header

Fonte `header-language-avatar-implementation-3.md`

#### Collegamenti correlati
- [README modulo User](../../README.md)
- [Convenzioni Path](../reference/raccolta-funzionalita.md#path-conventions-user-5f86453620)
- [Volt Folio Logout](../../volt-folio-logout-2.md)
- [Implementazione Logout](../../logout-blade-implementation-2.md)
- [README modulo User](../../README.md)
- [Convenzioni Path](../reference/raccolta-funzionalita.md#path-conventions-d8d1cf82c2)
- [Volt Folio Logout](../reference/raccolta-funzionalita.md#volt-folio-logout-6a210aaedb)
- [Implementazione Logout](../reference/raccolta-interfaccia.md#logout-blade-implementation-8746aec8e1)

#### Panoramica

Questo documento descrive come implementare nell'header di SaluteOra:

#### Panoramica

Questo documento descrive come implementare nell'header di healthcare_app:
1. Un selettore di lingua
2. Un dropdown con l'avatar dell'utente contenente il link di logout

#### Struttura Attuale dell'Header

L'header di healthcare_app è gestito tramite:
- **Componente Blade**: `/Themes/One/resources/views/components/sections/header.blade.php`
- **Configurazione JSON**: `/config/local/healthcare_app/database/content/sections/1.json`

Il componente header legge i blocchi dal file JSON e li renderizza in base alla lingua corrente. Attualmente l'header contiene:
- Un logo
- Un menu di navigazione
- Un blocco di azioni con pulsanti

#### Implementazione del Selettore di Lingua

##### 1. Creazione del Componente Blade

Creare un nuovo componente per il selettore di lingua:

```php
// /Themes/One/resources/views/components/blocks/language-selector.blade.php
@props(['items' => [], 'currentLocale' => app()->getLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button
        @click="open = !open"
        @click.away="open = false"
        class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"
    >
        <span class="uppercase font-medium">{{ $currentLocale }}</span>
        <svg class="ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
    </button>
    
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-40 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
    >
        <div class="py-1">
            @foreach($items as $locale => $label)
                <a
                    href="{{ '/' . $locale . request()->getPathInfo() }}"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $locale ? 'bg-gray-100' : '' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>
```

##### 2. Aggiornamento del File JSON

Aggiungere un nuovo blocco nel file JSON dell'header:

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "pub_theme::components.blocks.language-selector",
        "items": {
            "it": "Italiano",
            "en": "English"
        }
    }
}
```

#### Implementazione del Dropdown Avatar Utente

##### 1. Creazione del Componente Blade

Creare un nuovo componente per l'avatar utente con dropdown:

```php
// /Themes/One/resources/views/components/blocks/user-avatar.blade.php
@props(['user' => Auth::user()])

@auth
    <div class="relative ml-3" x-data="{ open: false }">
        <div>
            <button
                @click="open = !open"
                @click.away="open = false"
                class="flex rounded-full bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
            >
                <span class="sr-only">{{ __('user.dropdown.open_menu') }}</span>
                @if($user->profile_photo_path)
                    <img class="h-8 w-8 rounded-full" src="{{ Storage::url($user->profile_photo_path) }}" alt="{{ $user->name }}">
                @else
                    <div class="h-8 w-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-800 font-semibold">
                        {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                    </div>
                @endif
            </button>
        </div>
        
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
        >
            <div class="px-4 py-2 text-sm text-gray-900 border-b">
                <div class="font-medium">{{ $user->first_name }} {{ $user->last_name }}</div>
                <div class="text-gray-500 truncate">{{ $user->email }}</div>
            </div>
            
            <a href="{{ '/' . app()->getLocale() . '/profile' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                {{ __('user.profile.link') }}
            </a>
            
            <a href="{{ '/' . app()->getLocale() . '/dashboard' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                {{ __('user.dashboard.link') }}
            </a>
            
            <form action="{{ '/' . app()->getLocale() . '/auth/logout' }}" method="post" class="border-t">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                    {{ __('auth.logout') }}
                </button>
            </form>
        </div>
    </div>
@else
    <div class="flex items-center space-x-4">
        <a href="{{ '/' . app()->getLocale() . '/auth/login' }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
            {{ __('auth.login.link') }}
        </a>
        <x-filament::button
            tag="a"
            href="{{ '/' . app()->getLocale() . '/auth/register' }}"
            size="sm"
        >
            {{ __('auth.register.link') }}
        </x-filament::button>
    </div>
@endauth
```

##### 2. Aggiornamento del File JSON

Aggiungere un nuovo blocco nel file JSON dell'header:

```json
{
    "name": {
        "it": "Avatar Utente",
        "en": "User Avatar"
    },
    "type": "user-avatar",
    "data": {
        "view": "pub_theme::components.blocks.user-avatar"
    }
}
```

#### Aggiornamento Completo del File JSON

Ecco come dovrebbe apparire il file JSON completo dell'header dopo le modifiche:

```json
{
    "id": "1",
    "name": {
        "it": "Header Principale",
        "en": "Main Header"
    },
    "slug": "header",
    "blocks": {
        "it": [
            {
                "name": {
                    "it": "Logo",
                    "en": "Logo"
                },
                "type": "logo",
                "data": {
                    "view": "pub_theme::components.blocks.logo",
                    "src": "patient::images/logo.svg",
                    "alt": "Logo healthcare_app",
                    "width": 150,
                    "height": 32
                }
            },
            {
                "name": {
                    "it": "Menu di Navigazione",
                    "en": "Navigation Menu"
                },
                "type": "navigation",
                "data": {
                    "view": "pub_theme::components.blocks.navigation",
                    "items": [
                        {
                            "label": "Home",
                            "url": "/",
                            "type": "link"
                        },
                        {
                            "label": "Servizi",
                            "url": "/servizi",
                            "type": "link"
                        },
                        {
                            "label": "Chi Siamo",
                            "url": "/chi-siamo",
                            "type": "link"
                        },
                        {
                            "label": "Contatti",
                            "url": "/contatti",
                            "type": "link"
                        }
                    ],
                    "alignment": "start",
                    "orientation": "horizontal"
                }
            },
            {
                "name": {
                    "it": "Selettore Lingua",
                    "en": "Language Selector"
                },
                "type": "language-selector",
                "data": {
                    "view": "pub_theme::components.blocks.language-selector",
                    "items": {
                        "it": "Italiano",
                        "en": "English"
                    }
                }
            },
            {
                "name": {
                    "it": "Avatar Utente",
                    "en": "User Avatar"
                },
                "type": "user-avatar",
                "data": {
                    "view": "pub_theme::components.blocks.user-avatar"
                }
            }
        ],
        "en": [
            {
                "name": {
                    "it": "Logo",
                    "en": "Logo"
                },
                "type": "logo",
                "data": {
                    "view": "pub_theme::components.blocks.logo",
                    "src": "patient::images/logo.svg",
                    "alt": "healthcare_app Logo",
                    "width": 150,
                    "height": 32
                }
            },
            {
                "name": {
                    "it": "Menu di Navigazione",
                    "en": "Navigation Menu"
                },
                "type": "navigation",
                "data": {
                    "view": "pub_theme::components.blocks.navigation",
                    "items": [
                        {
                            "label": "Home",
                            "url": "/",
                            "type": "link"
                        },
                        {
                            "label": "Services",
                            "url": "/services",
                            "type": "link"
                        },
                        {
                            "label": "About Us",
                            "url": "/about-us",
                            "type": "link"
                        },
                        {
                            "label": "Contact",
                            "url": "/contact",
                            "type": "link"
                        }
                    ],
                    "alignment": "start",
                    "orientation": "horizontal"
                }
            },
            {
                "name": {
                    "it": "Selettore Lingua",
                    "en": "Language Selector"
                },
                "type": "language-selector",
                "data": {
                    "view": "pub_theme::components.blocks.language-selector",
                    "items": {
                        "it": "Italiano",
                        "en": "English"
                    }
                }
            },
            {
                "name": {
                    "it": "Avatar Utente",
                    "en": "User Avatar"
                },
                "type": "user-avatar",
                "data": {
                    "view": "pub_theme::components.blocks.user-avatar"
                }
            }
        ]
    },
    "attributes": {
        "class": "sticky top-0 z-50 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800",
        "id": "main-header"
    }
}
```

#### Considerazioni Importanti

1. **Localizzazione degli URL**: Tutti gli URL utilizzano `app()->getLocale()` per garantire che mantengano la lingua corrente.

2. **Componenti Filament**: Utilizziamo i componenti Blade nativi di Filament per garantire coerenza con il resto dell'applicazione.

3. **Accessibilità**: I componenti includono attributi ARIA e testo per screen reader.

4. **Responsive Design**: I componenti sono progettati per funzionare sia su desktop che su dispositivi mobili.

5. **Sicurezza**: Il form di logout utilizza il metodo POST con token CSRF per prevenire attacchi CSRF.

#### Implementazione Tecnica

1. Creare i componenti Blade descritti sopra
2. Aggiornare il file JSON dell'header
3. Testare la funzionalità in diverse lingue
4. Verificare il comportamento per utenti autenticati e non autenticati

#### Collegamenti Utili

- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Filament](https://filamentphp.com/docs) - Per i componenti UI
- [Documentazione Laravel Localization](https://laravel.com/docs/10.x/localization) - Per la gestione delle lingue

<a id="header-language-avatar-implementation-2-65fa04c5ec"></a>

Variante `header-language-avatar-implementation-2.md` di `header-language-avatar-implementation-3.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione del Selettore di Lingua e Avatar Utente nell'Header"
type: concept
tags: [header, language, avatar, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "header-language-avatar-implementation-2 implementazione del selettore di lingua e avatar utente nell'header"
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

> Questo documento descrive come implementare nell'header di Quaeris:
>
> L'header di Quaeris è gestito tramite:
>
> - **Configurazione JSON**: `/config/local/Quaeris/database/content/sections/1.json`

~~~~text
"alt": "Logo Quaeris",
"alt": "Quaeris Logo",
~~~~

<a id="header-language-avatar-implementation-1-36dbb57372"></a>

Variante `header-language-avatar-implementation-1.md` di `header-language-avatar-implementation-3.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione del Selettore di Lingua e Avatar Utente nell'Header"
type: concept
tags: [header, language, avatar, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "header-language-avatar-implementation-1 implementazione del selettore di lingua e avatar utente nell'header"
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

> Questo documento descrive come implementare nell'header di <nome progetto>:
>
> L'header di <nome progetto> è gestito tramite:
>
> - **Configurazione JSON**: `/config/local/<nome progetto>/database/content/sections/1.json`

~~~~text
                    "alt": "Logo <nome progetto>",
                    "alt": "<nome progetto> Logo",
~~~~


<a id="header-language-selector-with-flags-2-84f6b905aa"></a>

## Implementazione del Selettore di Lingua con Bandiere SVG

Fonte `header-language-selector-with-flags-2.md`

#### Collegamenti correlati
- [README modulo User](../../README.md)
- [Convenzioni Path](../reference/raccolta-funzionalita.md#path-conventions-user-5f86453620)
- [Best Practices Chiavi di Traduzione](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-best-practices-6e9e94307a)
- [Implementazione Header](/laravel/modules/user/docs/header_language_avatar-implementation.md)
- [README modulo User](../../README.md)
- [Convenzioni Path](../reference/raccolta-funzionalita.md#path-conventions-d8d1cf82c2)
- [Best Practices Chiavi di Traduzione](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-best-practices-6e9e94307a)
- [Implementazione Header](/laravel/Modules/User/docs/header_language_avatar_implementation.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

#### Panoramica

Questo documento descrive come migliorare il selettore di lingua nell'header di healthcare_app utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.

#### Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/var/www/html/healthcare_app/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

##### Come Funziona la Registrazione

Il `XotBaseServiceProvider` registra automaticamente tutti gli SVG nella directory `/svg` di un modulo come componenti Blade con il prefisso del nome del modulo in minuscolo. Per il modulo UI, questo significa che tutte le bandiere sono accessibili con il prefisso `ui-`.

```php
// Nel XotBaseServiceProvider.php
public function registerBladeIcons(): void
{
    // ...
    $svgPath = module_path($this->name, $relativePath.'/../svg');
    // ...
    Config::set('blade-icons.sets.'.$this->nameLower.'.path', $svgPath);
    Config::set('blade-icons.sets.'.$this->nameLower.'.prefix', $this->nameLower);
}
```

#### Componente Selettore di Lingua Migliorato

Ecco un'implementazione migliorata del selettore di lingua che utilizza le bandiere SVG:

```php
// /Themes/One/resources/views/components/blocks/language-selector.blade.php
@props(['items' => [], 'currentLocale' => app()->getLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button
        @click="open = !open"
        @click.away="open = false"
        class="inline-flex items-center justify-center rounded-md p-2 text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"
        aria-label="{{ __('common.language_selector.toggle_button') }}"
    >
        {{-- Mostra la bandiera della lingua corrente --}}
        <span class="flex items-center">
            <x-dynamic-component 
                :component="'ui-flags.' . $currentLocale" 
                class="w-6 h-6 rounded-full shadow-sm border border-gray-200"
                aria-hidden="true"
            />
            <span class="ml-2 font-medium text-sm uppercase">{{ $currentLocale }}</span>
            <svg class="ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </span>
    </button>
    
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
    >
        <div class="py-1">
            @foreach($items as $locale => $label)
                <a
                    href="{{ '/' . $locale . request()->getPathInfo() }}"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $locale ? 'bg-gray-100' : '' }}"
                >
                    <x-dynamic-component 
                        :component="'ui-flags.' . $locale" 
                        class="w-5 h-5 rounded-full mr-3"
                        aria-hidden="true"
                    />
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
```

##### Aggiornamento del File JSON

Aggiornare il blocco del selettore di lingua nel file JSON dell'header:

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "pub_theme::components.blocks.language-selector",
        "items": {
            "it": "Italiano",
            "en": "English",
            "fr": "Français",
            "de": "Deutsch",
            "es": "Español"
        }
    }
}
```

#### Esempio Visivo

Il selettore di lingua nell'header apparirà così:

1. **Stato Chiuso**: Mostra la bandiera della lingua corrente con il codice lingua
   ```
   [🇮🇹 IT ▼]
   ```

2. **Stato Aperto**: Mostra un menu dropdown con tutte le lingue disponibili
   ```
   [🇮🇹 IT ▼]
   ┌───────────────┐
   │ 🇮🇹 Italiano   │
   │ 🇬🇧 English    │
   │ 🇫🇷 Français   │
   │ 🇩🇪 Deutsch    │
   │ 🇪🇸 Español    │
   └───────────────┘
   ```

#### Considerazioni di Accessibilità

1. **Aria Labels**: Aggiunti attributi `aria-label` e `aria-hidden` per migliorare l'accessibilità
2. **Contrasto**: Utilizzato colori con contrasto sufficiente per il testo
3. **Feedback Visivo**: Evidenziazione della lingua corrente e degli elementi al passaggio del mouse
4. **Tastiera**: Il dropdown è navigabile tramite tastiera

#### Implementazione Tecnica

1. Creare il componente Blade come descritto sopra
2. Aggiornare il file JSON dell'header per utilizzare il nuovo componente
3. Verificare che le bandiere SVG vengano caricate correttamente
4. Testare il selettore con diverse lingue

#### Vantaggi dell'Utilizzo delle Bandiere SVG

1. **Maggiore Visibilità**: Le bandiere rendono il selettore di lingua immediatamente riconoscibile
2. **Migliore UX**: Fornisce un feedback visivo chiaro sulla lingua corrente e sulle opzioni disponibili
3. **Prestazioni**: Gli SVG sono leggeri e si ridimensionano perfettamente su qualsiasi dispositivo
4. **Coerenza**: Utilizza componenti già disponibili nel sistema

#### Traduzioni Necessarie

Assicurarsi di aggiungere le seguenti chiavi di traduzione:

```php
// resources/lang/it/common.php
return [
    'language_selector' => [
        'toggle_button' => 'Cambia lingua',
        'current_language' => 'Lingua corrente: :language',
    ],
];

// resources/lang/en/common.php
return [
    'language_selector' => [
        'toggle_button' => 'Change language',
        'current_language' => 'Current language: :language',
    ],
];
```

#### Collegamenti Utili

- [Documentazione Blade Icons](https://github.com/blade-ui-kit/blade-icons)
- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Accessibilità WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/menubutton/)

<a id="header-language-selector-with-flags-1-1-821d20e8b2"></a>

Variante `header-language-selector-with-flags-1-1.md` di `header-language-selector-with-flags-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione del Selettore di Lingua con Bandiere SVG"
type: concept
tags: [header, language, selector, flags]
created: 2026-07-14
updated: 2026-07-14
qmd: "header-language-selector-with-flags-1-1 implementazione del selettore di lingua con bandiere svg"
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

> Questo documento descrive come migliorare il selettore di lingua nell'header di SaluteOra utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.
>
> Le bandiere SVG sono disponibili in `/var/www/html/saluteora/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

<a id="header-language-selector-with-flags-1-aa51c95c6b"></a>

Variante `header-language-selector-with-flags-1.md` di `header-language-selector-with-flags-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Implementazione del Selettore di Lingua con Bandiere SVG"
type: concept
tags: [header, language, selector, flags]
created: 2026-07-14
updated: 2026-07-14
qmd: "header-language-selector-with-flags-1 implementazione del selettore di lingua con bandiere svg"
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

> Questo documento descrive come migliorare il selettore di lingua nell'header di <nome progetto> utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.
>
> Le bandiere SVG sono disponibili in `Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.


<a id="contracts-and-lang-backup-archival-30-6bf3d635e7"></a>

## Archiviazione Contracts orfani e backup lang (ponytail audit)

Fonte `wiki/decisions/contracts-and-lang-backup-archival-30.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Archiviazione Contracts orfani e backup lang (ponytail audit)"
type: decision
tags: [user, ponytail, contracts, lang, archive, audit]
created: 2026-06-30
updated: 2026-06-30
qmd: "User module Contracts ModelContract PassportHasApiTokensContract lang backup archive ponytail audit"
related:
  - ../../00-INDEX.md
~~~

</details>

#### Contesto

L'audit ponytail (`docs/qualita/audit/ponytail-audit.md`) segnalava in `Modules/User/`:
1. `app/Contracts/`: 7 file contratto senza implementatori nel repo.
2. `lang/`: 281 file `*.backup_*` ridondanti (backup di traduzioni già storicizzate in git).

Regola d'oro applicata: nessun contratto è stato rimosso senza prima tracciare TUTTI i
chiamanti/implementatori con `rg` sull'intero repository (non solo `Modules/User`).

#### Cosa è stato verificato (contratti)

| Contratto | Implementatori/usi reali | Esito |
|---|---|---|
| `HasAuthentications` | `BaseUser implements HasAuthentications` | **Mantenuto** |
| `HasShieldPermissions` | usato dinamicamente in `Modules/User/app/Support/Utils.php` via `class_implements($resourceClass)` | **Mantenuto** |
| `TeamContract` | `BaseTeam implements TeamContract`, ~100 riferimenti repo-wide | **Mantenuto** |
| `TenantContract` | `BaseTenant implements TenantContract` | **Mantenuto** |
| `UserContract` | alias tipizzato verso `Modules\Xot\Contracts\UserContract` (SSoT), ~900 riferimenti | **Mantenuto** |
| `ModelContract` | interfaccia vuota, dichiarata "deprecata" nel proprio docblock; zero `implements` e zero riferimenti a `Modules\User\Contracts\ModelContract` nel repo (i due `implements ModelContract` trovati nei test Xot usano la versione `Modules\Xot\Contracts\ModelContract`, non quella di User) | **Archiviato** → `ModelContract.php.bak` |
| `PassportHasApiTokensContract` | duplicato quasi identico di `Modules\Xot\Contracts\PassportHasApiTokensContract` (la versione canonica, citata nella documentazione storica di risoluzione PHPStan livello 10). Zero `implements` e zero import della versione `Modules\User\Contracts\PassportHasApiTokensContract` nel repo | **Archiviato** → `PassportHasApiTokensContract.php.bak` |

In più è stato trovato un file orfano non conteggiato tra i 7 contratti perché privo di
estensione `.php` (quindi mai autoloaded): `app/Contracts/UserContract.php.to_xot`
(117 righe, bozza di migrazione verso Xot mai completata, zero riferimenti nel codice).
Archiviato anch'esso → `UserContract.php.to_xot.bak`.

Tutti gli archivi sono stati fatti con `git mv` (rename tracciato, reversibile via
`git restore --staged` / `git mv` inverso), **mai** `git rm`.

#### Cosa è stato verificato e corretto (backup lang)

I 281 file `lang/**/*.backup_*` erano già stati rimossi da git in un commit precedente
(`4901f3525`) e fisicamente spostati in `Modules/User/lang/archive.bak/` (cartella
ignorata da git tramite la regola `*.bak` presente in tutti i `.gitignore` di modulo).

**Difetto riscontrato durante questa sessione**: lo spostamento in `archive.bak/`
aveva appiattito la struttura per-locale (`lang/{locale}/{file}.backup_{timestamp}`)
in un'unica cartella piatta, causando collisioni di nome tra locale diverse con lo
stesso nome file e timestamp (es. `filament-shield.php.backup_20260216_092227`
esisteva in 4 locale diverse) → solo 194 dei 281 file erano sopravvissuti in
`archive.bak/`, gli altri 87 erano stati sovrascritti silenziosamente. Per recuperarli
senza perdite sono stati ripristinati dalla history git
(`git show 4901f3525~1:<path>`) in una struttura per-locale temporanea, confermando
tutti e 281 i file recuperabili.

**Stato finale (convergenza con lavoro parallelo su questo stesso modulo)**: nel
frattempo un altro agente ha applicato la convenzione canonica del progetto —
niente cartelle `archive.bak/`/`Legacy`/`Old` sotto `lang/` (anti-pattern, vedi
`docs/wiki/concepts/no-legacy-folders-code.md`) — spostando i 281 backup **in-place**
come `lang/{locale}/nome.php.bak` (stesso path del file attivo, solo suffisso `.bak`).
Questa è la struttura finale attualmente sul disco; vedi dettagli e comando di verifica
in
[`wiki/concepts/lang-backup-in-place.md`](../reference/raccolta-conoscenza.md#lang-backup-in-place-cf17d0580e).
Nessuna perdita di dati: tutti e 281 i file sono presenti come `*.php.bak` per locale.

Verificato con `rg` che nessun file PHP del repo referenzia path `*.backup_*` o
cartelle `archive.bak`.

#### Esito quality gate

- **PHPStan** (`Modules/User`, livello da `phpstan.neon`): nessun errore.
- **PHPMD** (`Modules/User`, ruleset modulo): zero violazioni nella directory
  `app/Contracts/` (sia prima che dopo, dato che i file rinominati `.bak` non sono più
  scansionati in quanto privi di estensione `.php`). Il modulo intero ha violazioni
  pre-esistenti non correlate a questo intervento (debito tecnico fuori scope).
- **PHPInsights**: bloccato da un problema ambientale pre-esistente
  ("composer.lock not found" durante il check di sicurezza, nonostante il file esista),
  aggravato da spazio disco quasi esaurito sulla VM (partizione root al 100%,
  pochi MB liberi e fluttuanti). Non eseguibile in modo affidabile in questa sessione.
- **Pest** (`Modules/User/tests`): 1013/1015 test falliti per causa ambientale
  pre-esistente e non correlata: manca il file
  `database/predict_user_test.sqlite` (esistono solo `database.sqlite`,
  `database_test.sqlite`, `predict_user.sqlite`). Nessun fallimento menziona
  `ModelContract`, `PassportHasApiTokensContract` o `UserContract.php.to_xot`.

#### Blocchi ambientali (non correlati al codice)

1. Spazio disco quasi esaurito sulla partizione root (`/`, 460G al 100%, pochi MB
   liberi, fluttuanti) — ha causato fallimenti intermittenti di comandi con output
   ampio durante questa sessione.
2. Manca `database/predict_user_test.sqlite` per i test Pest del modulo User.
3. PHPInsights non trova `composer.lock` nonostante sia presente in `laravel/`.

Questi tre punti sono pre-esistenti all'intervento e vanno segnalati/risolti a livello
di infrastruttura, non di codice del modulo User.


<a id="contracts-and-lang-backup-archival-archiviazione-orfani-ponytail-audit-211d49c9c5"></a>

## Archiviazione Contracts orfani e backup lang (ponytail audit)

Fonte `wiki/decisions/contracts-and-lang-backup-archival-archiviazione-orfani-ponytail-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Archiviazione Contracts orfani e backup lang (ponytail audit)"
type: decision
tags: [user, ponytail, contracts, lang, archive, audit]
created: 2026-06-30
updated: 2026-06-30
qmd: "User module Contracts ModelContract PassportHasApiTokensContract lang backup archive ponytail audit"
related:
  - ../../00-index.md
~~~

</details>

Testo uguale o quasi a [Archiviazione Contracts orfani e backup lang (ponytail audit)](#contracts-and-lang-backup-archival-30-6bf3d635e7). Originale: `git cat-file -p a69ca7859f78f38f86d41b90815b516d7b5e709d`.
