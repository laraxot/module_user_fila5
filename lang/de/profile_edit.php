<?php

declare(strict_types=1);

return [
    'sections' => [
        'profile_information' => [
            'title' => 'Profilinformationen',
            'description' => 'Aktualisieren Sie die Profilinformationen und die E-Mail-Adresse Ihres Kontos.',
        ],
        'update_password' => [
            'description' => 'Stellen Sie sicher, dass Ihr Konto ein langes, zufälliges Passwort verwendet, um sicher zu bleiben.',
        ],
        'delete_account' => [
            'description' => 'Wenn Sie Ihr Konto löschen, verlieren Sie sofort den Zugang und Ihre Einwilligungen werden widerrufen. Auf dieser Seite lässt sich das nicht rückgängig machen.',
        ],
    ],
    'fields' => [
        'email_password' => [
            'label' => 'Aktuelles Passwort (nur bei Änderung der E-Mail-Adresse)',
        ],
        'first_name' => [
            'label' => 'Vorname',
        ],
        'last_name' => [
            'label' => 'Nachname',
        ],
        'current_password' => [
            'label' => 'Aktuelles Passwort',
        ],
        'new_password' => [
            'label' => 'Neues Passwort',
        ],
        'confirm_new_password' => [
            'label' => 'Neues Passwort bestätigen',
        ],
    ],
    'actions' => [
        'update_profile' => [
            'label' => 'Profil aktualisieren',
        ],
        'update_password' => [
            'label' => 'Passwort aktualisieren',
        ],
        'delete_account' => [
            'label' => 'Konto löschen',
        ],
    ],
    'modal' => [
        'delete_confirmation' => [
            'title' => 'Möchten Sie Ihr Konto wirklich löschen?',
            'message' => 'Sobald Ihr Konto gelöscht ist, werden alle zugehörigen Ressourcen und Daten dauerhaft gelöscht. Bitte geben Sie Ihr Passwort ein, um zu bestätigen, dass Sie Ihr Konto dauerhaft löschen möchten.',
            'placeholder' => 'Geben Sie Ihr Passwort ein, um das Löschen zu bestätigen',
        ],
    ],
    'outcomes' => [
        'profile_updated' => 'Profil aktualisiert.',
        'email_changed' => 'Profil aktualisiert. Wir haben an Ihre neue Adresse geschrieben: Öffnen Sie den Link, um sie zu bestätigen.',
        'email_changed_send_failed' => 'Profil mit der neuen Adresse aktualisiert, aber wir konnten den Bestätigungslink nicht senden. Fordern Sie in einigen Minuten auf der Bestätigungsseite einen neuen an.',
        'password_updated' => 'Passwort aktualisiert.',
    ],
];
