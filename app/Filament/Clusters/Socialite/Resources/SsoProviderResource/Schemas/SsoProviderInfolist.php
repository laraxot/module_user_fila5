<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio in sola lettura, con le stesse colonne della tabella. Non mostra `client_id` e `client_secret`.
 */
class SsoProviderInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'display_name' => TextEntry::make('display_name'),
            'name' => TextEntry::make('name'),
            'type' => TextEntry::make('type'),
            'is_active' => IconEntry::make('is_active')->boolean(),
            'entity_id' => TextEntry::make('entity_id')->placeholder('—'),
            'redirect_url' => TextEntry::make('redirect_url')->placeholder('—'),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'updated_at' => TextEntry::make('updated_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }
}
