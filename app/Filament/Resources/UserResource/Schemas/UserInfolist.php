<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

class UserInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component|Htmlable|string>
     *
     * Campi basati sul Model User.php -> id, name, first_name, last_name, email, email_verified_at, current_team_id, profile_photo_path, lang, is_active, is_otp, password_expires_at, type, state
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name'),
            'first_name' => TextEntry::make('first_name')->placeholder('—'),
            'last_name' => TextEntry::make('last_name')->placeholder('—'),
            'email' => TextEntry::make('email'),
            'email_verified_at' => TextEntry::make('email_verified_at')
                ->dateTime(),
            'currentTeam.name' => TextEntry::make('currentTeam.name')->placeholder('—'),
            'lang' => TextEntry::make('lang'),
            'is_active' => IconEntry::make('is_active')->boolean(),
            'is_otp' => IconEntry::make('is_otp')->boolean(),
            'password_expires_at' => TextEntry::make('password_expires_at')->dateTime()->placeholder('—'),
            'type' => TextEntry::make('type'),
            'state' => TextEntry::make('state'),
            'created_at' => TextEntry::make('created_at')
                ->dateTime(),
            'updated_at' => TextEntry::make('updated_at')
                ->dateTime(),
            'id' => TextEntry::make('id')->copyable(),
        ];
    }
}
