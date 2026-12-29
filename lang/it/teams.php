<?php

declare(strict_types=1);

return [
    'name' => 'Team',
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Inserisci il nome del team',
            'helper_text' => 'Nome identificativo del team',
            'description' => 'Il nome che identifica questo team',
            'tooltip' => '',
        ],
        'personal_team' => [
            'label' => 'Team personale',
            'helper_text' => 'Indica se questo è un team personale',
            'description' => 'Un team personale è associato a un singolo utente',
            'tooltip' => '',
        ],
        'owner' => [
            'label' => 'Proprietario',
            'helper_text' => 'Utente proprietario del team',
            'description' => 'L\'utente che ha creato e gestisce questo team',
            'tooltip' => '',
            'name' => ['label' => 'Proprietario'],
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'helper_text' => 'Data di creazione del team',
            'description' => 'Data e ora in cui è stato creato il team',
            'tooltip' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'helper_text' => 'Data dell\'ultima modifica',
            'description' => 'Data e ora dell\'ultima modifica al team',
            'tooltip' => '',
        ],
        'users_count' => [
            'label' => 'Utenti',
        ],
        'slug' => [
            'label' => 'Codice',
        ],
        'description' => [
            'label' => 'Descrizione',
        ],
        'user_id' => [
            'label' => 'Utente',
        ],
        'uuid' => [
            'label' => 'UUID',
        ],
        'id' => [
            'label' => 'ID',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuovo team',
            'tooltip' => 'Crea un nuovo team',
            'icon' => 'create',
        ],
        'edit' => [
            'label' => 'Modifica',
            'tooltip' => 'Modifica i dati del team',
        ],
        'delete' => [
            'label' => 'Elimina',
            'tooltip' => 'Elimina il team',
            'icon' => 'delete',
        ],
        'view' => [
            'label' => 'Visualizza',
            'tooltip' => 'Visualizza i dettagli del team',
        ],
        'layout' => [
            'icon' => 'layout',
            'label' => 'layout',
        ],
    ],
    'messages' => [
        'success' => [
            'created' => 'Team creato con successo',
            'updated' => 'Team aggiornato con successo',
            'deleted' => 'Team eliminato con successo',
        ],
        'error' => [
            'create' => 'Errore durante la creazione del team',
            'update' => 'Errore durante l\'aggiornamento del team',
            'delete' => 'Errore durante l\'eliminazione del team',
        ],
        'confirm' => [
            'delete' => 'Sei sicuro di voler eliminare questo team?',
        ],
    ],
    'relationships' => [
        'members' => [
            'label' => 'Membri',
            'description' => 'Utenti che fanno parte di questo team',
        ],
        'owner' => [
            'label' => 'Proprietario',
            'description' => 'Utente che ha creato questo team',
        ],
    ],
    'navigation' => [
        'name' => 'Team',
        'plural' => 'Team',
        'group' => [
            'name' => 'Generale',
            'description' => 'Impostazioni generali',
        ],
        'label' => 'Team',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'label' => 'Team',
    'plural_label' => 'Team',
    'table' => [
        'empty_heading' => 'Nessun team',
        'empty_description' => 'Non ci sono team da mostrare: crea il primo team o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'personal_team' => [
            'label' => 'Team personale',
        ],
    ],
];
