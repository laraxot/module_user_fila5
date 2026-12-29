<?php

declare(strict_types=1);

return [
    'table' => [
        'empty_heading' => 'No OAuth authorization codes',
        'empty_description' => 'There is nothing to show: clear the active filters.',
    ],
    'filters' => [
        'revoked' => [
            'label' => 'Revoked',
        ],
    ],
    'fields' => ['client' => ['name' => ['label' => 'Client']]],
];
