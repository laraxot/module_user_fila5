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
        'name' => [
            'label' => 'Nome',
        ],
        'provider' => [
            'label' => 'Provider',
        ],
        'grant_types' => [
            'label' => 'Tipi di autorizzazione',
        ],
        'redirect_uris' => [
            'label' => 'Indirizzi di ritorno',
        ],
        'revoked' => [
            'label' => 'Revocato',
        ],
        'owner' => [
            'name' => [
                'label' => 'Proprietario',
            ],
        ],
        'owner_id' => [
            'label' => 'ID del proprietario',
        ],
        'owner_type' => [
            'label' => 'Tipo di proprietario',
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
        'user_id' => [
            'label' => 'Utente',
        ],
        'redirect' => [
            'label' => 'URL di ritorno',
        ],
        'personal_access_client' => [
            'label' => 'Client di accesso personale',
        ],
        'password_client' => [
            'label' => 'Client password',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun client OAuth',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'revoked' => [
            'label' => 'Revocato',
        ],
    ],
];
