<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TenantResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * Tenant = gestore (`customers`): solo le colonne che la tabella ha. Dominio, indirizzo e colori sono di `tenants`
 * (vedi TenantForm): qui venivano chiesti e poi persi, e `unique` cercava nel database sbagliato (#1315).
 */
class CustomerForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'main' => Section::make()
                ->schema([
                    'name' => TextInput::make('name')
                        ->required()
                        ->maxLength(191)
                        ->unique(ignoreRecord: true)
                        ->live(onBlur: true)
                        ->afterStateUpdated(static function (callable $set, ?string $state, string $context): void {
                            if (is_string($state) && $context === 'create') {
                                $set('slug', Str::slug($state));
                            }
                        })
                        ->columnSpanFull(),
                    'slug' => TextInput::make('slug')
                        ->required()
                        ->maxLength(191)
                        ->disabled(static fn (string $context): bool => $context !== 'create')
                        ->unique(ignoreRecord: true),
                    'email' => TextInput::make('email')
                        ->email()
                        ->maxLength(191),
                    'mobile_phone' => TextInput::make('mobile_phone')
                        ->tel()
                        ->maxLength(191),
                ])
                ->columns(2),
        ];
    }
}
