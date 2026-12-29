<?php

declare(strict_types=1);

return [
    'common' => [
        'or' => [
            'label' => 'Oppure',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'confirm_password' => [
            'label' => 'Conferma password',
        ],
    ],
    'register' => [
        'page' => [
            'title' => 'Registrazione',
        ],
        'sign_in' => [
            'label' => 'accedi al tuo account',
        ],
    ],
    'sections' => [
        'register' => [
            'title' => 'Crea un nuovo account',
        ],
        'verify' => [
            'title' => 'Verifica il tuo indirizzo email',
        ],
        'password_confirm' => [
            'title' => 'Conferma la tua password',
            'description' => 'Conferma la tua password prima di continuare',
        ],
    ],
    'verify' => [
        'change_email' => [
            'title' => 'Hai scritto male l’indirizzo?',
            'description' => 'L’indirizzo del tuo account è :email. Se è sbagliato, scrivi quello giusto: ti manderemo lì il link di verifica.',
            'new_email' => [
                'label' => 'Indirizzo email corretto',
            ],
            'submit' => [
                'label' => 'Correggi l’indirizzo e invia il link',
            ],
            'done' => 'Indirizzo corretto. Ti abbiamo mandato lì il link di verifica: aprilo per confermare.',
            'same_address' => 'È già l’indirizzo del tuo account. Per ricevere di nuovo il link, richiedine un altro.',
            'already_verified' => 'La verifica dell’indirizzo del tuo account è appena riuscita: non è stato cambiato. Ricarica la pagina per continuare.',
            'send_failed' => 'Indirizzo corretto, ma non siamo riusciti a inviare il link di verifica. Tra qualche minuto richiedine un altro da questa pagina.',
        ],
        'sign_out' => [
            'label' => 'Esci',
        ],
        'resent' => [
            'message' => 'Un nuovo link di verifica è stato inviato al tuo indirizzo email.',
        ],
        'check_email' => [
            'description' => 'Prima di procedere, controlla la tua email per trovare il link di verifica.',
        ],
        'not_received' => [
            'message' => 'Se non hai ricevuto l\'email,',
        ],
        'request_another' => [
            'label' => 'clicca qui per richiederne un altro',
            'sending' => 'invio in corso…',
        ],
    ],
    'password_confirm' => [
        'submit' => [
            'label' => 'Conferma password',
        ],
    ],
    'password_email' => [
        'send_link' => [
            'description' => 'Invia il link per reimpostare la password',
        ],
        'send_failed' => [
            'text' => "Non siamo riusciti a inviare l'email. Riprova tra qualche minuto.",
        ],
    ],
];
