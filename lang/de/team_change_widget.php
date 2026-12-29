<?php

declare(strict_types=1);

return [
    'trigger' => [
        'label' => 'Team wechseln',
    ],
    'switched' => [
        'title' => 'Team gewechselt',
        'helper_text' => 'Benachrichtigung nach dem Wechsel des aktuellen Teams',
        'tooltip' => 'Team gewechselt',
    ],
    'mount' => [
        'invalid_user' => 'Der Benutzer muss UserContract und HasTeamsContract implementieren',
    ],
];
