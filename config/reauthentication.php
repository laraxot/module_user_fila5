<?php

declare(strict_types=1);

return [
    // Nuova autenticazione prima di esportazioni e cambi di ruolo (discussione 605).
    'enabled' => true,

    // Minuti per cui vale l'ultima autenticazione (accesso o conferma).
    'valid_minutes' => 15,
];
