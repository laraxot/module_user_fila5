<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Registro accessi',
        'group' => 'Sicurezza',
        'icon' => 'heroicon-o-shield-check',
        'sort' => 5,
    ],
    'actions' => [
        'reorderRecords' => [
            'icon' => 'reorderRecords',
        ],
        'openColumnManager' => [
            'icon' => 'openColumnManager',
        ],
        'edit' => [
            'icon' => 'edit',
        ],
        'delete' => [
            'icon' => 'delete',
        ],
        'detach' => [
            'icon' => 'detach',
        ],
        'attach' => [
            'icon' => 'attach',
        ],
        'create' => [
            'icon' => 'create',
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
        'resetColumnManager' => [
            'icon' => 'resetColumnManager',
        ],
        'save' => [
            'icon' => 'save',
        ],
    ],
    'label' => 'Accesso',
    'plural_label' => 'Registro accessi',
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
        'ip_address' => [
            'label' => 'Indirizzo IP',
        ],
        'user_agent' => [
            'label' => 'Browser (user agent)',
        ],
        'login_successful' => [
            'label' => 'Accesso riuscito',
        ],
        'login_at' => [
            'label' => 'Accesso il',
        ],
        'logout_at' => [
            'label' => 'Uscita il',
        ],
        'location' => [
            'label' => 'Luogo',
        ],
    ],
];
