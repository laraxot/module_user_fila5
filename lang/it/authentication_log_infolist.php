<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'authenticatable_type' => [
            'label' => 'Tipo di utente autenticato',
        ],
        'authenticatable_id' => [
            'label' => 'ID dell\'utente autenticato',
        ],
        'ip_address' => [
            'label' => 'Indirizzo IP',
        ],
        'user_agent' => [
            'label' => 'Browser (user agent)',
        ],
        'login_at' => [
            'label' => 'Accesso il',
        ],
        'login_successful' => [
            'label' => 'Accesso riuscito',
        ],
        'logout_at' => [
            'label' => 'Uscita il',
        ],
        'cleared_by_user' => [
            'label' => 'Annullato dall\'utente',
        ],
        'location' => [
            'label' => 'Luogo',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Modificato il',
        ],
        'authenticatable' => ['name' => ['label' => 'Utente']],
    ],
];
