<?php

declare(strict_types=1);

return [
    'table' => [
        'empty_heading' => 'No tenant users',
        'empty_description' => 'There is nothing to show: clear the active filters.',
    ],
    'filters' => [
        'role' => [
            'label' => 'Role',
        ],
    ],
    'fields' => ['user' => ['name' => ['label' => 'User']], 'tenant' => ['name' => ['label' => 'Tenant']], 'name' => ['label' => 'Name'], 'email' => ['label' => 'Email'], 'email_verified_at' => ['label' => 'Email verified at']],
    'navigation' => ['label' => 'Users'],
    'title' => 'Users',
];
