<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'user_id' => [
            'label' => 'Utente',
        ],
        'client_id' => [
            'label' => 'Client ID',
        ],
        'revoked' => [
            'label' => 'Revocato',
        ],
        'user_approved_at' => [
            'label' => 'Approvato il',
        ],
        'expires_at' => [
            'label' => 'Scade il',
        ],
        'last_polled_at' => [
            'label' => 'Ultima verifica',
        ],
        'scopes' => [
            'label' => 'Ambiti',
        ],
    ],
    'actions' => [
        'create' => [
            'icon' => 'create',
        ],
        'view' => [
            'icon' => 'view',
        ],
        'edit' => [
            'icon' => 'edit',
        ],
        'delete' => [
            'icon' => 'delete',
        ],
        'layout' => [
            'icon' => 'layout',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun codice dispositivo OAuth',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'revoked' => [
            'label' => 'Revocato',
        ],
    ],
];
