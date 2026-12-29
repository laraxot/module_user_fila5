<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Reset Password',
        'plural' => 'Reset Password',
        'label' => 'Reimpostazioni password',
        'group' => ['name' => 'Sicurezza', 'description' => 'Gestione dei reset password e recupero credenziali'],
        'sort' => 4,
        'icon' => 'heroicon-o-key',
    ],
    'label' => 'Reimpostazione password',
    'plural_label' => 'Reimpostazioni password',
    'fields' => [
        'edit' => ['label' => 'Modifica Password Reset'],
        'delete' => ['label' => 'Elimina Password Reset'],
    ],
];
