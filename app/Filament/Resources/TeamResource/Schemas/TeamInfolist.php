<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TeamResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

class TeamInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component|Htmlable|string>
     *
     * Campi basati su Model Team.php -> id, uuid, user_id, owner_id, name, personal_team, code, slug, description, avatar_path, settings
     */
    public function getInfolistSchema(): array
    {
        return [
            'owner.name' => TextEntry::make('owner.name')->placeholder('—'),
            'name' => TextEntry::make('name'),
            'slug' => TextEntry::make('slug')->placeholder('—'),
            'description' => TextEntry::make('description')->placeholder('—'),
            'personal_team' => IconEntry::make('personal_team')->boolean(),
            'created_at' => TextEntry::make('created_at')->dateTime(),
            'updated_at' => TextEntry::make('updated_at')->dateTime(),
            'id' => TextEntry::make('id')->copyable(),
        ];
    }
}
