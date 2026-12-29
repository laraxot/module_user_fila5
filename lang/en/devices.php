<?php

declare(strict_types=1);

return [
    'fields' => [
        'login_at' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'logout_at' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'is_desktop' => ['label' => 'Desktop'],
        'is_mobile' => ['label' => 'Mobile'],
        'is_phone' => ['label' => 'Phone'],
        'is_tablet' => ['label' => 'Tablet'],
        'is_robot' => ['label' => 'Robot'],
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'table' => [
        'empty_heading' => 'No devices',
        'empty_description' => 'There is nothing to show: clear the active filters.',
    ],
    'filters' => [
        'platform' => [
            'label' => 'Platform',
        ],
        'is_robot' => [
            'label' => 'Robot',
        ],
    ],
];
