<?php

declare(strict_types=1);

return [
    'register' => [
        'page' => [
            'title' => 'Registrierung',
        ],
        'sign_in' => [
            'label' => 'melden Sie sich bei Ihrem Konto an',
        ],
    ],
    'sections' => [
        'register' => [
            'title' => 'Neues Konto erstellen',
        ],
        'password_confirm' => [
            'title' => 'Passwort bestätigen',
            'description' => 'Bitte bestätigen Sie Ihr Passwort, bevor Sie fortfahren',
        ],
        'verify' => [
            'title' => 'Bestätigen Sie Ihre E-Mail-Adresse',
        ],
    ],
    'password_confirm' => [
        'submit' => [
            'label' => 'Passwort bestätigen',
        ],
    ],
    'password_email' => [
        'send_link' => [
            'description' => 'Link zum Zurücksetzen des Passworts senden',
        ],
    ],
    'common' => [
        'confirm_password' => [
            'label' => 'Passwort bestätigen',
        ],
        'or' => [
            'label' => 'Oder',
        ],
        'name' => [
            'label' => 'Name',
        ],
    ],
    'verify' => [
        'change_email' => [
            'title' => 'Ist die Adresse falsch?',
            'description' => 'Die Adresse Ihres Kontos ist :email. Wenn sie falsch ist, geben Sie die richtige ein: Wir senden den Bestätigungslink dorthin.',
            'new_email' => [
                'label' => 'Richtige E-Mail-Adresse',
            ],
            'submit' => [
                'label' => 'Adresse korrigieren und Link senden',
            ],
            'done' => 'Adresse korrigiert. Wir haben den Bestätigungslink dorthin gesendet: Öffnen Sie ihn zur Bestätigung.',
            'same_address' => 'Das ist bereits die Adresse Ihres Kontos. Um den Link erneut zu erhalten, fordern Sie einen neuen an.',
            'already_verified' => 'Die Adresse Ihres Kontos wurde gerade bestätigt und daher nicht geändert. Laden Sie die Seite neu, um fortzufahren.',
            'send_failed' => 'Adresse korrigiert, aber wir konnten den Bestätigungslink nicht senden. Fordern Sie in einigen Minuten auf dieser Seite einen neuen an.',
        ],
        'sign_out' => [
            'label' => 'abmelden',
        ],
        'resent' => [
            'message' => 'Ein neuer Bestätigungslink wurde an Ihre E-Mail-Adresse gesendet.',
        ],
        'check_email' => [
            'description' => 'Bevor Sie fortfahren, prüfen Sie bitte Ihr E-Mail-Postfach auf den Bestätigungslink.',
        ],
        'not_received' => [
            'message' => 'Wenn Sie die E-Mail nicht erhalten haben,',
        ],
        'request_another' => [
            'label' => 'klicken Sie hier, um eine weitere anzufordern',
            'sending' => 'wird gesendet…',
        ],
    ],
];
