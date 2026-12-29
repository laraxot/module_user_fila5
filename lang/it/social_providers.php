<?php

declare(strict_types=1);

return [
    'fields' => [
        'edit' => [
            'label' => 'Modifica social providers',
            'icon' => 'edit',
        ],
        'delete' => [
            'label' => 'Elimina social providers',
            'icon' => 'delete',
        ],
        'layout' => [
            'icon' => 'layout',
        ],
        'view' => [
            'icon' => 'view',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'active' => [
            'label' => 'Attivo',
        ],
        'stateless' => [
            'label' => 'Senza sessione (stateless)',
        ],
        'socialite' => [
            'label' => 'Driver Socialite',
        ],
        'scopes' => [
            'label' => 'Ambiti (scope)',
        ],
        'parameters' => [
            'label' => 'Parametri',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun provider social',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'socialite' => [
            'label' => 'Socialite',
        ],
        'stateless' => [
            'label' => 'Senza stato',
        ],
    ],
];
