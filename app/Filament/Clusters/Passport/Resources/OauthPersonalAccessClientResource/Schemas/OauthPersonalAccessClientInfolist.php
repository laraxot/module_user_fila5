<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthPersonalAccessClientResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Dettaglio in sola lettura, con le stesse colonne della tabella.
 */
class OauthPersonalAccessClientInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'client_id' => TextEntry::make('client_id')->copyable(),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'updated_at' => TextEntry::make('updated_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }
}
