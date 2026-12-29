<?php

declare(strict_types=1);

return [
    'fields' => [
        'user_id' => [
            'label' => 'Utente',
            'placeholder' => 'user_id',
            'helper_text' => 'user_id',
            'description' => 'user_id',
        ],
        'provider' => [
            'label' => 'Provider',
            'placeholder' => 'provider',
            'helper_text' => 'provider',
            'description' => 'provider',
        ],
        'provider_id' => [
            'label' => 'ID presso il fornitore',
            'placeholder' => 'provider_id',
            'helper_text' => 'provider_id',
            'description' => 'provider_id',
        ],
        'provider_token' => [
            'label' => 'Token del fornitore',
            'placeholder' => 'provider_token',
            'helper_text' => 'provider_token',
            'description' => 'provider_token',
        ],
        'provider_refresh_token' => [
            'label' => 'Token di rinnovo del fornitore',
            'placeholder' => 'provider_refresh_token',
            'helper_text' => 'provider_refresh_token',
            'description' => 'provider_refresh_token',
        ],
        'provider_avatar' => [
            'label' => 'Immagine del profilo dal fornitore',
            'placeholder' => 'provider_avatar',
            'helper_text' => 'provider_avatar',
            'description' => 'provider_avatar',
        ],
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'name',
            'helper_text' => 'name',
            'description' => 'name',
        ],
    ],
    'sections' => [
        'empty' => [
            'label' => '',
            'heading' => 'empty',
        ],
    ],
];
