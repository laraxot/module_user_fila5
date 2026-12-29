<?php

declare(strict_types=1);

// Nuova autenticazione prima di esportazioni e cambi di ruolo (discussione 605).
return [
    'title' => 'Confirm your identity',
    'required' => 'A recent sign-in is needed to export data or change roles.',
    'description' => [
        'password' => 'Before exporting data or changing roles, enter your password again.',
        'code' => 'Before exporting data or changing roles, enter the code from your authentication app.',
        'none' => 'To export data or change roles, sign out and sign in again.',
    ],
    'fields' => [
        'password' => ['label' => 'Password'],
        'code' => ['label' => 'Authentication app code'],
    ],
    'actions' => [
        'confirm' => 'Confirm',
        'login_again' => 'Sign out and sign in again',
    ],
    'errors' => [
        'invalid_code' => 'The code is not valid or has already been used.',
    ],
];
