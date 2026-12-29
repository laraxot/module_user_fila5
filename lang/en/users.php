<?php

declare(strict_types=1);

// Users table labels (UsersTable / BaseUsersTable).
return [
    'fields' => [
        'name' => ['label' => 'Display name'],
        'email' => ['label' => 'Email'],
        'first_name' => ['label' => 'First name'],
        'last_name' => ['label' => 'Last name'],
        'is_active' => ['label' => 'Active'],
        'email_verified_at' => ['label' => 'Email verified at'],
        'is_otp' => ['label' => 'Temporary password'],
        'lang' => ['label' => 'Language'],
        'current_team_id' => ['label' => 'Current team'],
        'type' => ['label' => 'Type'],
        'state' => ['label' => 'State'],
        'password_expires_at' => ['label' => 'Password expires at'],
        'id' => ['label' => 'ID'],
        'created_at' => ['label' => 'Created at'],
        'updated_at' => ['label' => 'Updated at'],
    ],
    'actions' => [
        'create' => ['label' => 'New user'],
        'delete' => ['label' => 'Delete'],
        'change_password' => ['label' => 'Change password', 'tooltip' => 'Set a new password'],
        'deactivate' => ['label' => 'Deactivate', 'tooltip' => 'Deactivate the user', 'modal_heading' => 'Deactivate this user?', 'modal_description' => 'The user will no longer be able to sign in and will leave this list. Their data stays in the database.'],
        'edit' => ['label' => 'Edit'],
        'view' => ['label' => 'View'],
        'verify_email' => ['label' => 'Mark email as verified'],
        'export' => ['label' => 'Export'],
    ],
    'table' => [
        'empty_heading' => 'No users',
        'empty_description' => 'There are no users to show: create the first user or clear the active filters.',
    ],
    'filters' => [
        'is_active' => [
            'label' => 'Active',
        ],
        'lang' => [
            'label' => 'Language',
        ],
        'email_verified_at' => [
            'label' => 'Email verified',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-users',
    ],
];
