<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Autenticazione',
        'label' => 'Credenziali dei provider social',
        'icon' => 'socialite provider settings.navigation',
    ],
    'fields' => [
        'google' => [
            'enabled' => [
                'label' => 'Attivo',
                'placeholder' => 'google.enabled',
                'helper_text' => 'google.enabled',
                'description' => 'google.enabled',
            ],
            'client_id' => [
                'label' => 'Client ID',
                'placeholder' => 'google.client_id',
                'helper_text' => 'google.client_id',
                'description' => 'google.client_id',
            ],
            'client_secret' => [
                'label' => 'Client secret',
                'placeholder' => 'google.client_secret',
                'helper_text' => 'google.client_secret',
                'description' => 'google.client_secret',
            ],
            'scopes' => [
                'label' => 'Ambiti (scope)',
                'placeholder' => 'google.scopes',
                'helper_text' => 'google.scopes',
                'description' => 'google.scopes',
            ],
            'redirect' => [
                'label' => 'URL di ritorno',
                'placeholder' => 'google.redirect',
                'helper_text' => 'google.redirect',
                'description' => 'google.redirect',
            ],
        ],
        'github' => [
            'enabled' => [
                'label' => 'Attivo',
                'placeholder' => 'github.enabled',
                'helper_text' => 'github.enabled',
                'description' => 'github.enabled',
            ],
            'client_id' => [
                'label' => 'Client ID',
                'placeholder' => 'github.client_id',
                'helper_text' => 'github.client_id',
                'description' => 'github.client_id',
            ],
            'client_secret' => [
                'label' => 'Client secret',
                'placeholder' => 'github.client_secret',
                'helper_text' => 'github.client_secret',
                'description' => 'github.client_secret',
            ],
            'scopes' => [
                'label' => 'Ambiti (scope)',
                'placeholder' => 'github.scopes',
                'helper_text' => 'github.scopes',
                'description' => 'github.scopes',
            ],
            'redirect' => [
                'label' => 'URL di ritorno',
                'placeholder' => 'github.redirect',
                'helper_text' => 'github.redirect',
                'description' => 'github.redirect',
            ],
        ],
        'microsoft' => [
            'enabled' => [
                'label' => 'Attivo',
                'placeholder' => 'microsoft.enabled',
                'helper_text' => 'microsoft.enabled',
                'description' => 'microsoft.enabled',
            ],
            'client_id' => [
                'label' => 'Client ID',
                'placeholder' => 'microsoft.client_id',
                'helper_text' => 'microsoft.client_id',
                'description' => 'microsoft.client_id',
            ],
            'client_secret' => [
                'label' => 'Client secret',
                'placeholder' => 'microsoft.client_secret',
                'helper_text' => 'microsoft.client_secret',
                'description' => 'microsoft.client_secret',
            ],
            'scopes' => [
                'label' => 'Ambiti (scope)',
                'placeholder' => 'microsoft.scopes',
                'helper_text' => 'microsoft.scopes',
                'description' => 'microsoft.scopes',
            ],
            'redirect' => [
                'label' => 'URL di ritorno',
                'placeholder' => 'microsoft.redirect',
                'helper_text' => 'microsoft.redirect',
                'description' => 'microsoft.redirect',
            ],
        ],
    ],
    'actions' => [
        'showPassword' => [
            'label' => 'Mostra password',
        ],
        'hidePassword' => [
            'label' => 'Nascondi password',
        ],
        'copy' => [
            'label' => 'Copia',
        ],
        'save' => [
            'label' => 'Salva',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
    ],
    'title' => 'Credenziali dei provider social',
];
