<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Provider SSO',
        'group' => 'Authentication',
        'icon' => 'heroicon-o-identification',
        'sort' => 3,
    ],
    'label' => 'Provider SSO',
    'plural_label' => 'Provider SSO',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'display_name' => [
            'label' => 'Nome visualizzato',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'is_active' => [
            'label' => 'Attivo',
        ],
        'entity_id' => [
            'label' => 'Identificativo SAML (entity ID)',
        ],
        'client_id' => [
            'label' => 'ID client',
        ],
        'client_secret' => [
            'label' => 'Segreto client',
            'placeholder' => 'Lascia vuoto per non cambiarlo',
            'helper_text' => 'Il segreto salvato non viene mostrato. Scrivilo solo per sostituirlo.',
        ],
        'redirect_url' => [
            'label' => 'Indirizzo di ritorno',
        ],
        'metadata_url' => [
            'label' => 'Indirizzo dei metadati',
        ],
        'scopes' => [
            'label' => 'Permessi richiesti',
        ],
        'settings' => [
            'label' => 'Altre impostazioni',
        ],
        'domain_whitelist' => [
            'label' => 'Domini email ammessi',
        ],
        'role_mapping' => [
            'label' => 'Ruoli per gruppo o dominio',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea provider SSO',
        ],
        'edit' => [
            'label' => 'Modifica provider SSO',
        ],
        'delete' => [
            'label' => 'Elimina provider SSO',
        ],
    ],
];
