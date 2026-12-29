<?php

declare(strict_types=1);

// Nuova autenticazione prima di esportazioni e cambi di ruolo (discussione 605).
return [
    'title' => 'Conferma la tua identità',
    'required' => 'Per esportare dati o cambiare ruoli serve un accesso recente.',
    'description' => [
        'password' => 'Prima di esportare dati o cambiare ruoli, reinserisci la password.',
        'code' => 'Prima di esportare dati o cambiare ruoli, inserisci il codice della tua app di autenticazione.',
        'none' => 'Per esportare dati o cambiare ruoli esci e accedi di nuovo.',
    ],
    'fields' => [
        'password' => ['label' => 'Password'],
        'code' => ['label' => 'Codice dell\'app di autenticazione'],
    ],
    'actions' => [
        'confirm' => 'Conferma',
        'login_again' => 'Esci e accedi di nuovo',
    ],
    'errors' => [
        'invalid_code' => 'Il codice non è valido o è già stato usato.',
    ],
];
