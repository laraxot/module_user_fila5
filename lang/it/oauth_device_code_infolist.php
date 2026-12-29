<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'user_id' => ['label' => 'ID utente'],
        'client_id' => ['label' => 'Client ID'],
        'revoked' => ['label' => 'Revocato'],
        'scopes' => ['label' => 'Ambiti (scope)'],
        'user_approved_at' => ['label' => 'Approvato il'],
        'last_polled_at' => ['label' => 'Ultima richiesta'],
        'expires_at' => ['label' => 'Scade il'],
    ],
];
