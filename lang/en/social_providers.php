<?php

declare(strict_types=1);

return [
    'table' => [
        'empty_heading' => 'No social providers',
        'empty_description' => 'There is nothing to show: clear the active filters.',
    ],
    'filters' => [
        'socialite' => [
            'label' => 'Socialite',
        ],
        'stateless' => [
            'label' => 'Stateless',
        ],
    ],
    'fields' => ['stateless' => ['label' => 'Stateless'], 'scopes' => ['label' => 'Scopes'], 'socialite' => ['label' => 'Socialite driver']],
];
