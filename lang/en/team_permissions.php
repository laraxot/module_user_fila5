<?php

declare(strict_types=1);

return [
    'table' => [
        'empty_heading' => 'No team permissions',
        'empty_description' => 'There is nothing to show: clear the active filters.',
    ],
    'filters' => [
        'permission' => [
            'label' => 'Permission',
        ],
    ],
    'fields' => ['team' => ['name' => ['label' => 'Team']], 'user' => ['name' => ['label' => 'User']]],
];
