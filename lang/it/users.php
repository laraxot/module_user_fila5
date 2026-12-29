<?php

declare(strict_types=1);

// Etichette della tabella utenti (UsersTable / BaseUsersTable).

return [
    'fields' => [
        'name' => [
            'label' => 'Nome visualizzato',
        ],
        'email' => [
            'label' => 'E-mail',
        ],
        'first_name' => [
            'label' => 'Nome',
        ],
        'last_name' => [
            'label' => 'Cognome',
        ],
        'is_active' => [
            'label' => 'Attivo',
        ],
        'email_verified_at' => [
            'label' => 'E-mail verificata il',
        ],
        'is_otp' => [
            'label' => 'Password temporanea',
        ],
        'lang' => [
            'label' => 'Lingua',
        ],
        'current_team_id' => [
            'label' => 'Team attuale',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'state' => [
            'label' => 'Stato',
        ],
        'password_expires_at' => [
            'label' => 'Password scade il',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Modificato il',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'create',
            'icon' => 'create',
            'tooltip' => 'create',
        ],
        'delete' => [
            'label' => 'delete',
            'icon' => 'delete',
            'tooltip' => 'delete',
        ],
        'change_password' => [
            'label' => 'Cambia password',
            'tooltip' => 'Imposta una nuova password',
        ],
        'deactivate' => [
            'label' => 'Disattiva',
            'tooltip' => "Disattiva l'utente",
            'icon' => 'deactivate',
            'modal_heading' => 'Disattivare questo utente?',
            'modal_description' => "L'utente non potrà più accedere e sparirà dall'elenco. I suoi dati restano nel database.",
        ],
        'edit' => [
            'label' => 'edit',
            'tooltip' => 'edit',
            'icon' => 'edit',
        ],
        'view' => [
            'label' => 'view',
            'tooltip' => 'view',
            'icon' => 'view',
        ],
        'verify_email' => [
            'label' => 'Verifica e-mail',
            'tooltip' => 'verify_email',
            'icon' => 'verify_email',
        ],
        'export' => [
            'label' => 'Esporta',
            'icon' => 'export',
            'tooltip' => 'export',
        ],
        'layout' => [
            'label' => 'layout',
            'icon' => 'layout',
            'tooltip' => 'layout',
        ],
        'changePassword' => [
            'label' => 'Cambia password',
            'icon' => 'changePassword',
            'tooltip' => 'changePassword',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun utente',
        'empty_description' => 'Non ci sono utenti da mostrare: crea il primo utente o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'is_active' => [
            'label' => 'Attivo',
        ],
        'lang' => [
            'label' => 'Lingua',
        ],
        'email_verified_at' => [
            'label' => 'Email verificata',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-users',
    ],
];
