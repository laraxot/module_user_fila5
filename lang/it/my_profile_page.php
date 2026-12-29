<?php

declare(strict_types=1);

return [
    'sections' => [
        'profile' => [
            'heading' => 'I tuoi dati',
            'description' => 'Il nome che vedono gli altri e l\'email con cui entri.',
        ],
        'password' => [
            'heading' => 'Cambia password',
            'description' => 'Scegline una lunga che non usi altrove.',
        ],
    ],
    'fields' => [
        'name' => ['label' => 'Nome'],
        'email' => ['label' => 'Email'],
        'current_password' => ['label' => 'Password attuale', 'wrong' => 'La password attuale non è giusta.'],
        'new_password' => ['label' => 'Nuova password'],
        'password_confirmation' => ['label' => 'Ripeti la nuova password'],
    ],
    'actions' => [
        'save' => ['label' => 'Salva'],
        'change_password' => ['label' => 'Cambia password'],
    ],
];
