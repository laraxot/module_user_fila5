<?php

declare(strict_types=1);

return [
    'table' => [
        'empty_heading' => 'No authentication logs',
        'empty_description' => 'There is nothing to show: clear the active filters.',
    ],
    'filters' => [
        'login_successful' => [
            'label' => 'Successful login',
        ],
    ],
    'fields' => ['authenticatable' => ['name' => ['label' => 'User']], 'authenticatable_id' => ['label' => 'User ID']],
];
