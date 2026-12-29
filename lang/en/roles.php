<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'name' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'team_id' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'team' => ['name' => ['label' => 'Team']],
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
        'empty_heading' => 'No roles',
        'empty_description' => 'There are no roles to show: create the first role or clear the active filters.',
    ],
    'filters' => [
        'guard_name' => [
            'label' => 'Guard',
        ],
    ],
];
