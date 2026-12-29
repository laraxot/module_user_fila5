<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio in sola lettura, con le stesse colonne della tabella. Non mostra il token del fornitore.
 */
class SocialiteUserInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name')->placeholder('—'),
            'email' => TextEntry::make('email')->placeholder('—'),
            'provider' => TextEntry::make('provider'),
            'provider_id' => TextEntry::make('provider_id'),
            'user_id' => TextEntry::make('user_id')->placeholder('—'),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'updated_at' => TextEntry::make('updated_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }
}
