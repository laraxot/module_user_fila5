<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Inviti ai team',
        'group' => 'Team',
        'icon' => 'heroicon-o-envelope',
        'sort' => 34,
    ],
    'label' => 'Invito al team',
    'plural_label' => 'Inviti ai team',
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
        'email' => ['label' => 'E-mail'],
        'role' => ['label' => 'Ruolo'],
        'expires_at' => ['label' => 'Scade il'],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea invito',
        ],
        'edit' => [
            'label' => 'Modifica team invitation',
        ],
        'delete' => [
            'label' => 'Elimina team invitation',
        ],
    ],
];
