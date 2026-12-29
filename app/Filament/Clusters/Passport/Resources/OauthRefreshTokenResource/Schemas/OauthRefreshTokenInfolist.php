<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthRefreshTokenResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio in sola lettura, con le stesse colonne della tabella. Non mostra l'identificativo del token di rinnovo.
 */
class OauthRefreshTokenInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'access_token_id' => TextEntry::make('access_token_id')->copyable(),
            'revoked' => IconEntry::make('revoked')->boolean(),
            'expires_at' => TextEntry::make('expires_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }
}
