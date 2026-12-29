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
        'permission' => [
            'label' => 'Permesso',
        ],
        'team_id' => [
            'label' => 'Team',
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
        'uuid' => [
            'label' => 'UUID',
        ],
        'permission_id' => [
            'label' => 'Permesso',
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
        'team' => ['name' => ['label' => 'Team']],
        'user' => ['name' => ['label' => 'Utente']],
    ],
    'table' => [
        'empty_heading' => 'Nessun permesso di team',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'permission' => [
            'label' => 'Permesso',
        ],
    ],
];
