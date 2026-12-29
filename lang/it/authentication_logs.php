<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'icon' => 'create',
        ],
        'layout' => [
            'icon' => 'layout',
        ],
        'delete' => [
            'icon' => 'delete',
        ],
        'view' => [
            'icon' => 'view',
        ],
        'edit' => [
            'icon' => 'edit',
        ],
    ],
    'fields' => [
        'authenticatable_id' => [
            'label' => 'ID utente',
        ],
        'ip_address' => [
            'label' => 'Indirizzo IP',
        ],
        'login_at' => [
            'label' => 'Accesso il',
        ],
        'login_successful' => [
            'label' => 'Accesso riuscito',
        ],
        'logout_at' => [
            'label' => 'Uscita il',
        ],
        'cleared_by_user' => [
            'label' => 'Annullato dall\'utente',
        ],
        'user_agent' => [
            'label' => 'Browser (user agent)',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Modificato il',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'uuid' => [
            'label' => 'UUID',
        ],
        'location' => [
            'label' => 'Luogo',
        ],
        'updated_by' => [
            'label' => 'Modificato da',
        ],
        'created_by' => [
            'label' => 'Creato da',
        ],
        'authenticatable' => ['name' => ['label' => 'Utente']],
    ],
    'table' => [
        'empty_heading' => 'Nessun registro di autenticazione',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'login_successful' => [
            'label' => 'Accesso riuscito',
        ],
    ],
];
