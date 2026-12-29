<?php

declare(strict_types=1);

return [
    'table' => [
        'empty_heading' => 'No tenants',
        'empty_description' => 'There are no tenants to show: create the first tenant or clear the active filters.',
    ],
    'filters' => [
        'is_active' => [
            'label' => 'Active',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-building-office',
    ],
    'fields' => ['email' => ['label' => 'Email'], 'mobile_phone' => ['label' => 'Mobile phone'], 'user_id' => ['label' => 'User ID'], 'team' => ['name' => ['label' => 'Team']], 'slug' => ['label' => 'Slug']],
];
