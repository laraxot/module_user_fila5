<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Team invitations',
        'group' => 'Teams',
        'icon' => 'heroicon-o-envelope',
        'sort' => 34,
    ],
    'label' => 'Team invitation',
    'plural_label' => 'Team invitations',
    'actions' => ['create' => ['label' => 'New invitation']],
    'fields' => ['email' => ['label' => 'Email'], 'role' => ['label' => 'Role'], 'expires_at' => ['label' => 'Expires at']],
];
