<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class SocialProviderForm extends XotBaseResourceForm
{
    /**
     * @return array<string, Component>
     */
    #[\Override]
    public function getFormSchema(): array
    {
        return [
            'name' => TextInput::make('name')
                ->required()
                ->maxLength(255),
            'scopes' => KeyValue::make('scopes'),
            'parameters' => KeyValue::make('parameters'),
            'stateless' => Toggle::make('stateless'),
            'active' => Toggle::make('active'),
            'socialite' => Toggle::make('socialite'),
            'svg' => Textarea::make('svg')
                ->columnSpanFull(),
        ];
    }
}
