<?php

declare(strict_types=1);

return [
    'trigger' => [
        'label' => 'Cambia team',
    ],
    'switched' => [
        'title' => 'Team cambiato',
        'helper_text' => 'Notifica dopo il cambio del team corrente',
        'tooltip' => 'Team cambiato',
    ],
    'mount' => [
        'invalid_user' => 'L\'utente deve implementare UserContract e HasTeamsContract',
    ],
];
