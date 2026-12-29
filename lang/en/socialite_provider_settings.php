<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Socialite Provider',
        'plural' => 'Socialite Providers',
        'group' => [
            'name' => 'Authentication',
            'description' => 'User module configuration',
        ],
        'label' => 'Social provider credentials',
        'sort' => 30,
        'icon' => 'heroicon-o-key',
    ], 'fields' => ['google' => ['enabled' => ['label' => 'Enabled'], 'client_id' => ['label' => 'Client ID'], 'client_secret' => ['label' => 'Client secret'], 'scopes' => ['label' => 'Scopes'], 'redirect' => ['label' => 'Redirect URL']], 'github' => ['enabled' => ['label' => 'Enabled'], 'client_id' => ['label' => 'Client ID'], 'client_secret' => ['label' => 'Client secret'], 'scopes' => ['label' => 'Scopes'], 'redirect' => ['label' => 'Redirect URL']], 'microsoft' => ['enabled' => ['label' => 'Enabled'], 'client_id' => ['label' => 'Client ID'], 'client_secret' => ['label' => 'Client secret'], 'scopes' => ['label' => 'Scopes'], 'redirect' => ['label' => 'Redirect URL']]], 'title' => 'Social provider credentials',
];
