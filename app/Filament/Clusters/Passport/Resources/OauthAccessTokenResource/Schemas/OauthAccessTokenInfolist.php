<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio in sola lettura, con le stesse colonne della tabella. Non mostra l'identificativo del token.
 */
class OauthAccessTokenInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name')->placeholder('—'),
            'user.name' => TextEntry::make('user.name')->placeholder('—'),
            'client.name' => TextEntry::make('client.name')->placeholder('—'),
            'revoked' => IconEntry::make('revoked')->boolean(),
            'scopes' => TextEntry::make('scopes')->badge()->placeholder('—'),
            'expires_at' => TextEntry::make('expires_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'updated_at' => TextEntry::make('updated_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }
}
