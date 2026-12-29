<?php

declare(strict_types=1);

// SettingPage des Moduls (BaseSettingPage, Xot). Alle Schlüssel, die AutoLabelAction liest, stehen
// hier: Ohne sie erzeugt das erste Rendern sie mit rohen Werten.
return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'create_personal_team' => [
            'label' => 'Für jeden neuen Benutzer ein persönliches Team erstellen',
            'placeholder' => '',
            'helper_text' => 'Beim Erstellen eines Benutzers wird auch sein persönliches Team erstellt, das zum aktuellen Team wird.',
            'tooltip' => '',
            'description' => '',
        ],
        'passport_enable_password_grant' => [
            'label' => 'Password Grant von Passport aktivieren',
            'placeholder' => '',
            'helper_text' => 'Erlaubt Apps, mit E-Mail und Passwort ein Token zu erhalten. Wirkt ab dem nächsten Start der Anwendung.',
            'tooltip' => '',
            'description' => '',
        ],
        'sso_require_single_tenant' => [
            'label' => 'Einen einzigen Betreiber für die SSO-Anmeldung verlangen',
            'placeholder' => '',
            'helper_text' => 'Wer sich mit SSO anmeldet, muss zu genau einem Betreiber gehören: ohne Betreiber oder mit mehr als einem wird die Anmeldung abgelehnt. Standardmäßig aus.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
