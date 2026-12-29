<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Profili',
        'plural' => 'Profili',
        'group' => [
            'label' => 'Gestione utenti',
            'description' => 'Gestione dei profili utente',
        ],
        'icon' => 'user-profile-animated',
        'sort' => 73,
    ],
    'fields' => [
        'first_name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome',
            'help' => 'Nome dell\'utente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'last_name' => [
            'label' => 'Cognome',
            'placeholder' => 'Inserisci il cognome',
            'help' => 'Cognome dell\'utente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'email' => [
            'label' => 'Email',
            'placeholder' => 'Inserisci l\'email',
            'help' => 'Indirizzo email dell\'utente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'phone' => [
            'label' => 'Telefono',
            'placeholder' => 'Inserisci il numero di telefono',
            'help' => 'Numero di telefono dell\'utente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'birth_date' => [
            'label' => 'Data di nascita',
            'placeholder' => 'Seleziona la data di nascita',
            'help' => 'Data di nascita dell\'utente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'gender' => [
            'label' => 'Genere',
            'male' => 'Maschio',
            'female' => 'Femmina',
            'other' => 'Altro',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'is_active' => [
            'label' => 'Attivo',
            'help' => 'Stato attivo del profilo',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'id' => [
            'label' => 'ID',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'ente' => [
            'label' => 'Ente',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'matr' => [
            'label' => 'Matricola',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'photo' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Foto',
        ],
        'user' => [
            'name' => [
                'label' => 'Utente',
            ],
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'name',
            'helper_text' => 'name',
            'description' => 'name',
        ],
        'password' => [
            'label' => 'Password',
            'placeholder' => 'password',
            'helper_text' => 'password',
            'description' => 'password',
        ],
        'passwordConfirmation' => [
            'label' => 'Conferma password',
            'placeholder' => 'passwordConfirmation',
            'helper_text' => 'passwordConfirmation',
            'description' => 'passwordConfirmation',
        ],
        'currentPassword' => [
            'label' => 'Password attuale',
            'placeholder' => 'currentPassword',
            'helper_text' => 'currentPassword',
            'description' => 'currentPassword',
        ],
        'email_verified_at' => [
            'label' => 'E-mail verificata il',
            'placeholder' => 'email_verified_at',
            'helper_text' => 'email_verified_at',
            'description' => 'email_verified_at',
        ],
        'password_confirmation' => [
            'label' => 'Conferma password',
            'placeholder' => 'password_confirmation',
            'helper_text' => 'password_confirmation',
            'description' => 'password_confirmation',
        ],
        'updated_at' => [
            'label' => 'Modificato il',
        ],
        'code' => [
            'label' => 'Codice',
        ],
        'recoveryCode' => [
            'label' => 'recoveryCode',
        ],
    ],
    'actions' => [
        'edit' => [
            'label' => 'Modifica',
            'success' => 'Profilo aggiornato con successo!',
            'error' => 'Errore durante l\'aggiornamento del profilo',
            'icon' => 'edit',
        ],
        'delete' => [
            'label' => 'Elimina',
            'success' => 'Profilo eliminato con successo!',
            'error' => 'Errore durante l\'eliminazione del profilo',
            'icon' => 'delete',
        ],
        'layout' => [
            'icon' => 'layout',
        ],
        'create' => [
            'icon' => 'create',
            'label' => 'Crea profilo',
        ],
        'showPassword' => [
            'icon' => 'showPassword',
            'label' => 'showPassword',
        ],
        'hidePassword' => [
            'icon' => 'hidePassword',
            'label' => 'hidePassword',
        ],
        'attach' => [
            'icon' => 'attach',
        ],
        'detach' => [
            'icon' => 'detach',
        ],
        'view' => [
            'icon' => 'view',
        ],
        'save' => [
            'icon' => 'save',
            'label' => 'save',
        ],
        'back' => [
            'icon' => 'back',
            'label' => 'back',
        ],
        'createAnother' => [
            'icon' => 'createAnother',
            'label' => 'Crea e aggiungi un altro',
        ],
        'applyFilters' => [
            'icon' => 'applyFilters',
            'label' => 'Applica filtri',
        ],
        'openFilters' => [
            'icon' => 'openFilters',
            'label' => 'Filtri',
        ],
        'resetFilters' => [
            'icon' => 'resetFilters',
            'label' => 'Azzera filtri',
        ],
        'applyTableColumnManager' => [
            'icon' => 'applyTableColumnManager',
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'icon' => 'openColumnManager',
            'label' => 'Scegli colonne',
        ],
        'resetColumnManager' => [
            'icon' => 'resetColumnManager',
            'label' => 'Ripristina colonne',
        ],
        'reorderRecords' => [
            'icon' => 'reorderRecords',
            'label' => 'Riordina',
        ],
        'submit' => [
            'icon' => 'submit',
            'label' => 'submit',
        ],
        'cancel' => [
            'icon' => 'cancel',
            'label' => 'cancel',
        ],
        'setUpAppAuthentication' => [
            'label' => 'setUpAppAuthentication',
        ],
        'regenerateAppAuthenticationRecoveryCodes' => [
            'label' => 'regenerateAppAuthenticationRecoveryCodes',
        ],
        'showNewRecoveryCodes' => [
            'label' => 'showNewRecoveryCodes',
        ],
        'disableAppAuthentication' => [
            'label' => 'disableAppAuthentication',
        ],
        'download' => [
            'label' => 'Scarica',
        ],
        'next' => [
            'label' => 'next',
        ],
        'previous' => [
            'label' => 'previous',
        ],
        'copy' => [
            'label' => 'copy',
        ],
        'useRecoveryCode' => [
            'label' => 'useRecoveryCode',
        ],
    ],
    'messages' => [
        'update_success' => 'Profilo aggiornato con successo!',
        'no_permission' => 'Non hai i permessi per modificare questo profilo.',
    ],
    'privacy_policy' => [
        'title' => 'Informativa sulla privacy',
        'description' => 'Come trattiamo i tuoi dati personali.',
        'not_configured' => 'L\'informativa sulla privacy non è ancora stata configurata per questo sito.',
    ],
    'label' => 'Profilo',
    'plural_label' => 'Profili',
    'delete_account' => [
        'title' => 'Elimina account',
        'description' => 'Una volta eliminato l\'account, tutte le sue risorse e i suoi dati verranno eliminati definitivamente. Prima di procedere, scarica i dati che desideri conservare.',
        'password_confirmation' => 'Conferma la tua password',
        'button' => 'Elimina account',
        'delete' => 'Elimina account',
    ],
    'my_profile' => 'Il mio profilo',
    'subheading' => 'I tuoi dati personali e la password',
    'steps' => [
        'app' => [
            'label' => 'app',
        ],
        'recovery' => [
            'label' => 'recovery',
        ],
    ],
    'sections' => ['profile_information' => ['heading' => 'Informazioni del profilo'], 'update_password' => ['heading' => 'Cambia password']],
];
