<?php

declare(strict_types=1);

return [
    'fields' => [
        'email' => [
            'label' => 'Email address',
            'placeholder' => 'name@example.com',
            'helper_text' => 'Use the email address you will use to sign in.',
            'description' => 'Email',
        ],
        'password' => [
            'label' => 'Password',
            'placeholder' => 'Enter a strong password',
            'helper_text' => 'At least 12 characters, with an uppercase letter, a number and a symbol.',
            'description' => 'Account password',
            'create_help' => 'Temporary password: the user must change it at first sign-in. Use at least 12 characters, mixing upper and lower case, digits and symbols.',
            'edit_help' => 'Leave empty to keep the current password.',
        ],
        'remember' => [
            'label' => 'Remember me',
            'placeholder' => '',
            'helper_text' => 'Prolonged session on a trusted device',
            'description' => 'Keep the session active on this device',
        ],
        'first_name' => [
            'label' => 'First name',
            'placeholder' => 'John',
            'helper_text' => 'Given name',
            'description' => 'First name',
        ],
        'last_name' => [
            'label' => 'Last name',
            'placeholder' => 'Smith',
            'helper_text' => 'Family name',
            'description' => 'Last name',
        ],
        'password_confirmation' => [
            'label' => 'Confirm password',
            'placeholder' => 'Repeat your password',
            'helper_text' => 'Must match the password entered above.',
            'description' => 'Confirm password',
        ],
        'name' => [
            'label' => 'Display name',
            'helper_text' => 'The name shown on the site and in the panels.',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
        'roles' => ['not_assignable' => 'Roles you cannot assign: :roles'],
    ],
    'actions' => [
        'showPassword' => [
            'label' => 'Show password',
            'icon' => 'heroicon-o-eye',
            'tooltip' => 'Show password',
        ],
        'hidePassword' => [
            'label' => 'Hide password',
            'icon' => 'heroicon-o-eye-slash',
            'tooltip' => 'Hide password',
        ],
    ],
    'sections' => ['signin' => ['heading' => 'Sign-in'], 'access' => ['heading' => 'Roles and access'], 'status' => ['heading' => 'Status'], 'record_info' => ['heading' => 'Record information']],
];
