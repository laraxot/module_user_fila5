<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Client OAuth',
        'plural_label' => 'Client OAuth',
        'group' => 'OAuth',
        'icon' => 'heroicon-o-key',
        'sort' => 89,
    ],
    'label' => 'Client OAuth',
    'plural_label' => 'Client OAuth',
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'tooltip' => 'Nome del client',
            'placeholder' => 'Inserisci il nome',
            'helper_text' => 'Nome identificativo del client',
            'description' => 'Nome del client OAuth',
        ],
        'redirect' => [
            'label' => 'Redirect URI',
            'tooltip' => 'URI di redirect',
            'placeholder' => 'https://esempio.it/callback',
            'helper_text' => 'URI dove sarà reindirizzato dopo l\'autenticazione',
            'description' => 'URI di redirect per OAuth',
        ],
        'user_id' => [
            'label' => 'Utente proprietario',
        ],
        'provider' => [
            'label' => 'Provider degli utenti',
        ],
        'redirect_uris' => [
            'label' => 'Indirizzi di ritorno',
            'placeholder' => 'https://esempio.it/callback',
            'helper_text' => 'Solo per le applicazioni che fanno accedere gli utenti: premere Invio dopo ogni indirizzo. Vuoto per le credenziali delle API.',
        ],
        'secret' => [
            'label' => 'Secret',
            'tooltip' => 'Secret del client',
            'placeholder' => 'Inserisci il secret',
            'helper_text' => 'Secret per l\'autenticazione',
            'description' => 'Secret del client',
        ],
        'password_client' => [
            'label' => 'Client Password',
            'tooltip' => 'Tipo client password',
            'helper_text' => 'Indica se è un client di tipo password',
            'description' => 'Flag per client di tipo password',
        ],
        'redirect_callback' => [
            'label' => 'Redirect Callback',
            'tooltip' => 'URI di callback',
            'placeholder' => 'https://esempio.it/callback',
            'helper_text' => 'URI per il callback',
            'description' => 'URI di callback',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea client',
            'tooltip' => 'Crea un nuovo client',
            'helper_text' => 'Crea un nuovo client OAuth',
            'description' => 'Azione per creare',
        ],
        'edit' => [
            'label' => 'Modifica client',
            'tooltip' => 'Modifica il client',
            'helper_text' => 'Modifica il client esistente',
            'description' => 'Azione per modificare',
        ],
        'delete' => [
            'label' => 'Elimina client',
            'tooltip' => 'Elimina il client',
            'helper_text' => 'Elimina il client',
            'description' => 'Azione per eliminare',
        ],
        'logout' => [
            'label' => 'Logout',
            'tooltip' => 'Disconnettiti',
            'helper_text' => 'Esci dall\'account',
            'description' => 'Azione di logout',
            'icon' => 'heroicon-o-arrow-right-on-rectangle',
        ],
        'create_personal' => [
            'label' => 'Nuovo client di accesso personale',
            'success' => 'Client di accesso personale creato',
        ],
        'create_password' => [
            'label' => 'Nuovo client password grant',
        ],
        'create_client_credentials' => [
            'label' => 'Nuovo client credenziali',
        ],
    ],
    'messages' => [
        'created' => 'Client creato con successo',
        'updated' => 'Client aggiornato con successo',
        'deleted' => 'Client eliminato con successo',
        'credentials' => [
            'title' => 'Credenziali create con successo',
            'once' => 'Copiare il segreto adesso: non si potrà più rileggere.',
        ],
    ],
];
