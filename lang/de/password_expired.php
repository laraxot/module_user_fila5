<?php

declare(strict_types=1);

return [
    // Navigazione pannello (module_quaeris_fila5#15): senza queste chiavi
    // la pagina, pur nascosta, risolveva gruppo di ripiego e icona punto
    // interrogativo nel censimento del pannello.
    'navigation' => [
        'label' => 'Passwort abgelaufen',
        'icon' => 'heroicon-o-key',
        'group' => [
            'name' => 'Konto',
            'description' => 'Konto',
        ],
        'sort' => 99,
    ],
    'fields' => [
        'password' => 'Passwort',
        'password_confirmation' => 'Passwort bestätigen',
    ],
    'title' => 'Passwort abgelaufen, Passwort zurücksetzen',
    'sub_heading' => 'Ihr Passwort ist abgelaufen, bitte erstellen Sie ein neues Passwort',
    'actions' => [
        'reset_password' => [
            'label' => 'Passwort zurücksetzen',
        ],
    ],
];
