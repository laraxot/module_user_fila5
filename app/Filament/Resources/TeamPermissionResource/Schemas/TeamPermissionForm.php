<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TeamPermissionResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rules\Unique;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class TeamPermissionForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'section01' => Section::make([
                'team_id' => Select::make('team_id')
                    ->relationship('team', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                // Permesso della squadra, non del singolo utente: `team_permissions` non ha `user_id`.
                'permission' => TextInput::make('permission')
                    ->required()
                    ->maxLength(255)
                    ->unique(
                        ignoreRecord: true,
                        modifyRuleUsing: static fn (Unique $rule, Get $get): Unique => $rule->where('team_id', SafeStringCastAction::cast($get('team_id'))),
                    ),
                'name' => TextInput::make('name')
                    ->maxLength(255),
            ]),
        ];
    }
}
