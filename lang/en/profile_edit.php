<?php

declare(strict_types=1);

return [
    'fields' => [
        'email_password' => [
            'label' => 'Current password (only if you change your email address)',
        ],
        'current_password' => [
            'label' => 'Current Password',
        ],
        'new_password' => [
            'label' => 'New Password',
        ],
        'confirm_new_password' => [
            'label' => 'Confirm New Password',
        ],
        'first_name' => [
            'label' => 'First Name',
        ],
        'last_name' => [
            'label' => 'Last Name',
        ],
    ],
    'sections' => [
        'profile_information' => [
            'title' => 'Profile Information',
            'description' => 'Update your account\'s profile information and email address.',
        ],
        'update_password' => [
            'description' => 'Ensure your account is using a long, random password to stay secure.',
        ],
        'delete_account' => [
            'description' => 'If you delete your account you lose access immediately and the consents you gave are revoked. This page cannot undo it.',
        ],
    ],
    'actions' => [
        'update_profile' => [
            'label' => 'Update Profile',
        ],
        'update_password' => [
            'label' => 'Update Password',
        ],
        'delete_account' => [
            'label' => 'Delete Account',
        ],
    ],
    'modal' => [
        'delete_confirmation' => [
            'title' => 'Are you sure you want to delete your account?',
            'message' => 'Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.',
            'placeholder' => 'Enter your password to confirm deletion',
        ],
    ],
    'outcomes' => [
        'profile_updated' => 'Profile updated.',
        'email_changed' => 'Profile updated. We wrote to your new address: open the link to confirm it.',
        'email_changed_send_failed' => 'Profile updated with the new address, but we could not send the link to confirm it. In a few minutes, request another one from the verification page.',
        'password_updated' => 'Password updated.',
    ],
];
