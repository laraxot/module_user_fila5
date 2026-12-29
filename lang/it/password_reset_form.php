<?php

declare(strict_types=1);

return [
    'sections' => [
        'Password Reset Information' => [
            'label' => 'Reimpostazione password',
            'heading' => 'Reimpostazione password',
        ],
    ],
    'fields' => [
        'email' => [
            'label' => 'E-mail',
            'placeholder' => 'email',
            'helper_text' => 'email',
            'description' => 'email',
        ],
        'token' => [
            'label' => 'Token',
            'placeholder' => 'token',
            'helper_text' => 'token',
            'description' => 'token',
        ],
    ],
];
