<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'My Profile',
        'plural' => 'My Profile',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'My Profile',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'label' => 'My Profile',
    'plural_label' => 'My Profile',
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'email' => [
            'label' => 'email',
        ],
        'current_password' => [
            'label' => 'Password attuale',
        ],
        'password_confirmation' => [
            'label' => 'Conferma password',
        ],
        'password' => [
            'label' => 'password',
        ],
        'code' => [
            'label' => 'Codice',
        ],
        'recoveryCode' => [
            'label' => 'recoveryCode',
        ],
    ],
    'actions' => [
        'updateProfileAction' => [
            'label' => 'Aggiorna profilo',
        ],
        'updatePasswordAction' => [
            'label' => 'Aggiorna password',
        ],
        'showPassword' => [
            'label' => 'showPassword',
        ],
        'hidePassword' => [
            'label' => 'hidePassword',
        ],
        'setUpAppAuthentication' => [
            'label' => 'setUpAppAuthentication',
        ],
        'regenerateAppAuthenticationRecoveryCodes' => [
            'label' => 'regenerateAppAuthenticationRecoveryCodes',
        ],
        'showNewRecoveryCodes' => [
            'label' => 'showNewRecoveryCodes',
        ],
        'disableAppAuthentication' => [
            'label' => 'disableAppAuthentication',
        ],
    ],
];
