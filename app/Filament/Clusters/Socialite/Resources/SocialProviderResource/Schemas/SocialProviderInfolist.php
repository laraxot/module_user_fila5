<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio in sola lettura, con le stesse colonne della tabella. Non mostra `client_id` e `client_secret`.
 */
class SocialProviderInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name'),
            'active' => IconEntry::make('active')->boolean(),
            'socialite' => IconEntry::make('socialite')->boolean(),
            'stateless' => IconEntry::make('stateless')->boolean(),
            'scopes' => TextEntry::make('scopes')->badge()->placeholder('—'),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'updated_at' => TextEntry::make('updated_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }
}
