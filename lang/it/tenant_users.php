<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'icon' => 'create',
            'label' => 'Crea',
        ],
        'layout' => [
            'icon' => 'layout',
            'label' => 'Layout',
        ],
        'delete' => [
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
        'edit' => [
            'icon' => 'edit',
            'label' => 'Modifica',
        ],
        'view' => [
            'icon' => 'view',
            'label' => 'Visualizza',
        ],
    ],
    'fields' => [
        'user_id' => [
            'label' => 'Utente',
        ],
        'tenant_id' => [
            'label' => 'Tenant',
        ],
        'uuid' => [
            'label' => 'UUID',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Modificato il',
        ],
        'deleted_at' => [
            'label' => 'Eliminato il',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'role' => [
            'label' => 'Ruolo',
        ],
        'permissions' => [
            'label' => 'Permessi',
        ],
        'updated_by' => [
            'label' => 'Modificato da',
        ],
        'created_by' => [
            'label' => 'Creato da',
        ],
        'deleted_by' => [
            'label' => 'Eliminato da',
        ],
        'user' => ['name' => ['label' => 'Utente']],
        'tenant' => ['name' => ['label' => 'Tenant']],
        'name' => ['label' => 'Nome'],
        'email' => ['label' => 'E-mail'],
        'email_verified_at' => ['label' => 'E-mail verificata il'],
    ],
    'table' => [
        'empty_heading' => 'Nessun utente del tenant',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'role' => [
            'label' => 'Ruolo',
        ],
    ],
    'navigation' => ['label' => 'Utenti'],
    'title' => 'Utenti',
];
