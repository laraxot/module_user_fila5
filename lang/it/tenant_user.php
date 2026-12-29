<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Utente tenant',
        'plural' => 'Utenti tenant',
        'label' => 'Utenti tenant',
        'group' => [
            'name' => 'Gestione utenti',
            'description' => 'Gestione degli utenti associati ai tenant',
        ],
        'sort' => 87,
        'icon' => 'heroicon-o-building-office',
    ],
    'label' => 'Utente tenant',
    'plural_label' => 'Utenti tenant',
    'fields' => [
        'edit' => [
            'label' => 'Modifica tenant user',
        ],
        'delete' => [
            'label' => 'Elimina tenant user',
            'icon' => 'delete',
        ],
        'resetColumnManager' => [
            'icon' => 'resetColumnManager',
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
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea utente tenant',
        ],
        'createAnother' => [
            'label' => 'Crea e aggiungi un altro',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
        'applyFilters' => [
            'label' => 'Applica filtri',
        ],
        'resetFilters' => [
            'label' => 'Azzera filtri',
        ],
        'openFilters' => [
            'label' => 'Filtri',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'label' => 'Scegli colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Ripristina colonne',
        ],
        'reorderRecords' => [
            'label' => 'Riordina',
        ],
    ],
];
