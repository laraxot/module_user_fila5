<?php

declare(strict_types=1);

return [
    'trigger' => [
        'label' => 'Switch team',
    ],
    'switched' => [
        'title' => 'Team switched',
        'helper_text' => 'Notification after the current team is switched',
        'tooltip' => 'Team switched',
    ],
    'mount' => [
        'invalid_user' => 'User must implement UserContract and HasTeamsContract',
    ],
];
