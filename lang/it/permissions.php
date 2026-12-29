<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'icon' => 'create',
            'label' => 'create',
        ],
        'layout' => [
            'icon' => 'layout',
            'label' => 'layout',
        ],
        'delete' => [
            'icon' => 'delete',
            'label' => 'delete',
        ],
        'view' => [
            'icon' => 'view',
            'label' => 'view',
        ],
        'edit' => [
            'icon' => 'edit',
            'label' => 'edit',
        ],
        'Attach Role' => [
            'label' => 'Attach Role',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'display_name' => [
            'label' => 'Nome visualizzato',
        ],
        'guard_name' => [
            'label' => 'Guard',
        ],
        'active' => [
            'label' => 'Attivo',
        ],
        'description' => [
            'label' => 'Descrizione',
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
        'role' => [
            'label' => 'Ruolo',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun permesso',
        'empty_description' => 'Non ci sono permessi da mostrare: crea il primo permesso o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'guard_name' => [
            'label' => 'Guardia',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-key',
    ],
];
