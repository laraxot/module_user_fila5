<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Token',
        'plural' => 'Tokens',
        'group' => [
            'name' => 'User management',
            'description' => 'Manage access tokens',
        ],
        'label' => 'Token',
        'sort' => '29',
        'icon' => 'user-user-token',
    ],
    'fields' => [
        'name' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'create' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'edit' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'delete' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'toggleColumns' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reorderRecords' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'scopes' => ['label' => 'Scopes'],
        'revoked' => ['label' => 'Revoked'],
        'created_at' => ['label' => 'Created at'],
        'expires_at' => ['label' => 'Expires at'],
    ],
    'label' => 'Token',
    'plural_label' => 'Tokens',
];
