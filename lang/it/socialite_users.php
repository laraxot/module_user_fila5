<?php

declare(strict_types=1);

return [
    'fields' => [
        'edit' => [
            'label' => 'Modifica Socialite users',
            'icon' => 'edit',
        ],
        'delete' => [
            'label' => 'Elimina Socialite users',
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
        'email' => [
            'label' => 'email',
        ],
        'provider' => [
            'label' => 'Fornitore',
        ],
        'provider_id' => [
            'label' => 'ID presso il fornitore',
        ],
        'user_id' => [
            'label' => 'Utente',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun utente social',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'provider' => [
            'label' => 'Provider',
        ],
    ],
];
