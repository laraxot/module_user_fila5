<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Permesso Team',
        'plural' => 'Permessi team',
        'label' => 'Permessi team',
        'group' => [
            'name' => 'Team',
            'description' => 'Gestione permessi specifici per team',
        ],
        'sort' => 15,
        'icon' => 'heroicon-o-shield-check',
    ],
    'fields' => [
        'edit' => [
            'label' => 'Modifica permesso team',
            'success' => 'Permesso team aggiornato con successo',
            'error' => 'Errore durante l\'aggiornamento del permesso team',
        ],
        'delete' => [
            'label' => 'Elimina permesso team',
            'success' => 'Permesso team eliminato con successo',
            'error' => 'Errore durante l\'eliminazione del permesso team',
            'confirmation' => 'Sei sicuro di voler eliminare questo permesso team?',
            'icon' => 'delete',
        ],
        'createAnother' => [
            'icon' => 'createAnother',
        ],
        'save' => [
            'icon' => 'save',
        ],
    ],
    'label' => 'Permesso team',
    'plural_label' => 'Permessi team',
    'actions' => ['create' => ['label' => 'Crea permesso team']],
];
