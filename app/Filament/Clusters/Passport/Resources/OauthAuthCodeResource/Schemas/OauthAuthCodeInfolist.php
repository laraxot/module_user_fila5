<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthAuthCodeResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio in sola lettura, con le stesse colonne della tabella. Non mostra il codice di autorizzazione (`id`).
 */
class OauthAuthCodeInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'user_id' => TextEntry::make('user_id')->placeholder('—'),
            'client_id' => TextEntry::make('client_id')->copyable(),
            'revoked' => IconEntry::make('revoked')->boolean(),
            'scopes' => TextEntry::make('scopes')->badge()->placeholder('—'),
            'expires_at' => TextEntry::make('expires_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }
}
