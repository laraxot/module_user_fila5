<?php

declare(strict_types=1);

return [
    'sections' => [
        'profile' => [
            'heading' => 'Your details',
            'description' => 'The name other people see and the email you sign in with.',
        ],
        'password' => [
            'heading' => 'Change password',
            'description' => 'Choose a long one you do not use elsewhere.',
        ],
    ],
    'fields' => [
        'name' => ['label' => 'Name'],
        'email' => ['label' => 'Email'],
        'current_password' => ['label' => 'Current password', 'wrong' => 'The current password is not right.'],
        'new_password' => ['label' => 'New password'],
        'password_confirmation' => ['label' => 'Repeat the new password'],
    ],
    'actions' => [
        'save' => ['label' => 'Save'],
        'change_password' => ['label' => 'Change password'],
    ],
];
