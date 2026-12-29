<?php

declare(strict_types=1);

return [
    'common' => [
        'or' => [
            'label' => 'Or',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'confirm_password' => [
            'label' => 'Confirm Password',
        ],
    ],
    'register' => [
        'page' => [
            'title' => 'Registration',
        ],
        'sign_in' => [
            'label' => 'sign in to your account',
        ],
    ],
    'sections' => [
        'register' => [
            'title' => 'Create a new account',
        ],
        'verify' => [
            'title' => 'Verify your email address',
        ],
        'password_confirm' => [
            'title' => 'Confirm your password',
            'description' => 'Please confirm your password before continuing',
        ],
    ],
    'verify' => [
        'change_email' => [
            'title' => 'Is the address wrong?',
            'description' => 'The address on your account is :email. If it is wrong, enter the right one: we will send the verification link there.',
            'new_email' => [
                'label' => 'Correct email address',
            ],
            'submit' => [
                'label' => 'Correct the address and send the link',
            ],
            'done' => 'Address corrected. We have sent the verification link there: open it to confirm.',
            'same_address' => 'This is already the address on your account. To receive the link again, request another one.',
            'already_verified' => 'The address on your account has just been verified, so it was not changed. Reload the page to continue.',
            'send_failed' => 'Address corrected, but we could not send the verification link. In a few minutes, request another one from this page.',
        ],
        'sign_out' => [
            'label' => 'sign out',
        ],
        'resent' => [
            'message' => 'A fresh verification link has been sent to your email address.',
        ],
        'check_email' => [
            'description' => 'Before proceeding, please check your email for a verification link.',
        ],
        'not_received' => [
            'message' => 'If you did not receive the email,',
        ],
        'request_another' => [
            'label' => 'click here to request another',
            'sending' => 'sending…',
        ],
    ],
    'password_confirm' => [
        'submit' => [
            'label' => 'Confirm password',
        ],
    ],
    'password_email' => [
        'send_link' => [
            'description' => 'Send password reset link',
        ],
        'send_failed' => [
            'text' => 'We could not send the email. Please try again in a few minutes.',
        ],
    ],
];
