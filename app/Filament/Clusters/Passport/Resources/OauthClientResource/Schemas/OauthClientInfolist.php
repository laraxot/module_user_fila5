<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio in sola lettura, con le stesse colonne della tabella. Non mostra il segreto del client.
 */
class OauthClientInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'id' => TextEntry::make('id')->copyable(),
            'name' => TextEntry::make('name'),
            'provider' => TextEntry::make('provider')->placeholder('—'),
            'grant_types' => TextEntry::make('grant_types')->badge()->placeholder('—'),
            'redirect_uris' => TextEntry::make('redirect_uris')->listWithLineBreaks()->placeholder('—'),
            'revoked' => IconEntry::make('revoked')->boolean(),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'updated_at' => TextEntry::make('updated_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }
}
