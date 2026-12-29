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
        'display_name' => [
            'label' => 'Nome visualizzato',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'is_active' => [
            'label' => 'Attivo',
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
        'uuid' => [
            'label' => 'UUID',
        ],
        'slug' => [
            'label' => 'Codice',
        ],
        'provider' => [
            'label' => 'Provider',
        ],
        'updated_by' => [
            'label' => 'Modificato da',
        ],
        'created_by' => [
            'label' => 'Creato da',
        ],
        'entity_id' => [
            'label' => 'ID dell\'entità',
        ],
        'redirect_url' => [
            'label' => 'URL di ritorno',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun provider SSO',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'type' => [
            'label' => 'Tipo',
        ],
    ],
];
