<?php

declare(strict_types=1);

return [
    'fields' => [
        'attach' => [
            'label' => 'Collega account social',
            'icon' => 'heroicon-o-link',
            'tooltip' => 'Collega questo account social al profilo',
        ],
        'detach' => [
            'label' => 'Scollega account social',
            'icon' => 'heroicon-o-link-slash',
            'tooltip' => 'Scollega questo account social dal profilo',
        ],
        'save' => [
            'label' => 'Salva',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Salva il collegamento social',
        ],
        'provider' => ['label' => 'Provider'],
        'provider_id' => ['label' => 'ID presso il provider'],
        'provider_avatar' => ['label' => 'Foto'],
        'created_at' => ['label' => 'Creato il'],

    ],
    'navigation' => [
        'name' => 'Utente social',
        'plural' => 'Utenti social',
        'label' => 'Utenti social',
        'group' => '',
        'icon' => 'heroicon-o-link',
        'sort' => 73,
    ],
    'label' => 'Utente social',
    'plural_label' => 'Utenti social',
];
