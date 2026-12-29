<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'OAuth Client',
        'group' => '',
        'icon' => 'heroicon-o-key',
        'sort' => 46,
    ],
    'label' => 'OAuth Client',
    'plural_label' => 'OAuth Clients',
    'fields' => [
        'redirect_uris' => [
            'label' => 'Redirect addresses',
            'placeholder' => 'https://example.com/callback',
            'helper_text' => 'Only for applications that sign users in: press Enter after each address. Leave empty for API credentials.',
        ],
        'id' => [
            'label' => 'ID',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'user_id' => [
            'label' => 'User',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'name' => [
            'label' => 'Name',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'secret' => [
            'label' => 'Secret',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'provider' => [
            'label' => 'Provider',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'redirect' => [
            'label' => 'Redirect',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'personal_access_client' => [
            'label' => 'Personal Access Client',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'password_client' => [
            'label' => 'Password Client',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'revoked' => [
            'label' => 'Revoked',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Created At',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Updated At',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create_client' => [
            'label' => 'Create Client',
        ],
        'revoke' => [
            'label' => 'Revoke',
        ],
        'create_personal' => [
            'label' => 'New personal access client',
            'success' => 'Personal access client created',
        ],
        'create_password' => [
            'label' => 'New password grant client',
        ],
        'create_client_credentials' => [
            'label' => 'New client credentials client',
        ],
    ],
    'messages' => [
        'credentials' => [
            'title' => 'Credentials created successfully',
            'once' => 'Copy the secret now: it cannot be shown again.',
        ],
    ],
];
