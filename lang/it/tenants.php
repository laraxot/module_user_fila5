<?php

declare(strict_types=1);

return [
    'fields' => [
        'edit' => [
            'label' => 'Modifica tenant',
            'icon' => 'edit',
        ],
        'delete' => [
            'label' => 'Elimina tenant',
            'icon' => 'delete',
        ],
        'layout' => [
            'icon' => 'layout',
        ],
        'view' => [
            'icon' => 'view',
        ],
        'name' => [
            'label' => 'Nome tenant',
        ],
        'slug' => [
            'label' => 'Slug',
        ],
        'domain' => [
            'label' => 'Dominio',
        ],
        'is_active' => [
            'label' => 'Attivo',
        ],
        'trial_ends_at' => [
            'label' => 'Fine del periodo di prova',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
        'email' => ['label' => 'E-mail'],
        'mobile_phone' => ['label' => 'Cellulare'],
        'user_id' => ['label' => 'ID utente'],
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
        'empty_heading' => 'Nessun tenant',
        'empty_description' => 'Non ci sono tenant da mostrare: crea il primo tenant o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'is_active' => [
            'label' => 'Attivo',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-building-office',
    ],
];
