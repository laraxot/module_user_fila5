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
        'user_id' => [
            'label' => 'Utente',
        ],
        'client_id' => [
            'label' => 'Client ID',
        ],
        'revoked' => [
            'label' => 'Revocato',
        ],
        'expires_at' => [
            'label' => 'Scade il',
        ],
        'scopes' => [
            'label' => 'Ambiti',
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
        'client' => ['name' => ['label' => 'Client']],
    ],
    'table' => [
        'empty_heading' => 'Nessun codice di autorizzazione OAuth',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'revoked' => [
            'label' => 'Revocato',
        ],
    ],
];
