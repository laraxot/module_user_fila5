<?php

declare(strict_types=1);

return [
    'account' => [
        'heading' => 'Konto',
        'description' => 'Name, E-Mail und Passwort, mit denen Sie sich anmelden.',
    ],
    'two_factor' => [
        'heading' => 'Zwei-Schritt-Verifizierung',
        'description_optional' => 'Optional. Wenn Sie sie aktivieren, geben Sie nach dem Passwort einen 6-stelligen Code aus einer App auf Ihrem Telefon ein. Speichern Sie die Wiederherstellungscodes: Sie brauchen sie, wenn Sie Ihr Telefon verlieren.',
        'description_required' => 'Auf dieser Website erforderlich. Geben Sie nach dem Passwort einen 6-stelligen Code aus einer App auf Ihrem Telefon ein. Speichern Sie die Wiederherstellungscodes: Sie brauchen sie, wenn Sie Ihr Telefon verlieren.',
        'description_enabled' => 'Aktiv. Sie haben die Authenticator-App bereits eingerichtet. Entfernen oder deaktivieren Sie sie unten bei Bedarf. Telefon verloren? Verwenden Sie einen Wiederherstellungscode oder setzen Sie die 2FA im Admin-Profil zurueck.',
    ],
];
