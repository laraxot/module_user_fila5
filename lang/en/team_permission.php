<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Team permission',
        'plural' => 'Team permissions',
        'label' => 'Team permissions',
        'group' => [
            'name' => 'Teams',
            'description' => 'Team-specific permissions',
        ],
        'sort' => 15,
        'icon' => 'heroicon-o-shield-check',
    ], 'label' => 'Team permission', 'plural_label' => 'Team permissions', 'actions' => ['create' => ['label' => 'New team permission']],
];
