<?php

declare(strict_types=1);

// Nuova autenticazione prima di esportazioni e cambi di ruolo (discussione 605).
return [
    'title' => 'Identität bestätigen',
    'required' => 'Für den Export von Daten oder Rollenänderungen ist eine aktuelle Anmeldung nötig.',
    'description' => [
        'password' => 'Geben Sie vor dem Export von Daten oder vor Rollenänderungen Ihr Passwort erneut ein.',
        'code' => 'Geben Sie vor dem Export von Daten oder vor Rollenänderungen den Code Ihrer Authentifizierungs-App ein.',
        'none' => 'Melden Sie sich ab und erneut an, um Daten zu exportieren oder Rollen zu ändern.',
    ],
    'fields' => [
        'password' => ['label' => 'Passwort'],
        'code' => ['label' => 'Code der Authentifizierungs-App'],
    ],
    'actions' => [
        'confirm' => 'Bestätigen',
        'login_again' => 'Abmelden und erneut anmelden',
    ],
    'errors' => [
        'invalid_code' => 'Der Code ist ungültig oder wurde bereits verwendet.',
    ],
];
