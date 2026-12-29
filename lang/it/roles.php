<?php

declare(strict_types=1);

return [
    'fields' => [
        'edit' => [
            'label' => 'Modifica ruoli',
            'icon' => 'edit',
        ],
        'delete' => [
            'label' => 'Elimina ruoli',
            'icon' => 'delete',
        ],
        'layout' => [
            'icon' => 'layout',
        ],
        'view' => [
            'icon' => 'view',
        ],
        'name' => [
            'label' => 'Nome ruolo',
        ],
        'display_name' => [
            'label' => 'Nome visualizzato',
        ],
        'guard_name' => [
            'label' => 'Guard',
        ],
        'description' => [
            'label' => 'Descrizione',
        ],
        'team_id' => [
            'label' => 'ID Team',
        ],
        'created_at' => [
            'label' => 'Data creazione',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
        ],
        'team' => ['name' => ['label' => 'Team']],
    ],
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
        'layout' => [
            'label' => 'layout',
        ],
        'view' => [
            'label' => 'view',
        ],
        'edit' => [
            'label' => 'edit',
        ],
        'delete' => [
            'label' => 'delete',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun ruolo',
        'empty_description' => 'Non ci sono ruoli da mostrare: crea il primo ruolo o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'guard_name' => [
            'label' => 'Guardia',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-identification',
    ],
];
