<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Utente team',
        'plural' => 'Utenti team',
        'label' => 'Utenti team',
        'group' => [
            'name' => 'Team',
            'description' => 'Gestione degli utenti associati ai team',
        ],
        'sort' => 65,
        'icon' => 'heroicon-o-user-group',
    ],
    'label' => 'Utente team',
    'plural_label' => 'Utenti team',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'team' => [
            'name' => [
                'label' => 'Team',
            ],
        ],
        'user' => [
            'name' => [
                'label' => 'Utente',
            ],
        ],
        'role' => [
            'label' => 'Ruolo',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea utente team',
            'icon' => 'create',
        ],
        'edit' => [
            'label' => 'Modifica team user',
        ],
        'delete' => [
            'label' => 'Elimina team user',
            'icon' => 'delete',
        ],
        'createAnother' => [
            'icon' => 'createAnother',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'applyFilters' => [
            'icon' => 'applyFilters',
        ],
        'openFilters' => [
            'icon' => 'openFilters',
        ],
        'resetFilters' => [
            'icon' => 'resetFilters',
        ],
        'applyTableColumnManager' => [
            'icon' => 'applyTableColumnManager',
        ],
        'openColumnManager' => [
            'icon' => 'openColumnManager',
        ],
        'resetColumnManager' => [
            'icon' => 'resetColumnManager',
        ],
        'reorderRecords' => [
            'icon' => 'reorderRecords',
        ],
    ],
    'sections' => [
        'empty' => [
            'label' => '',
            'heading' => '',
        ],
    ],
];
