<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\FeatureResource\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class FeatureForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'name' => TextInput::make('name')->required()->maxLength(255),
            'scope' => TextInput::make('scope')->required()->maxLength(255),
            'value' => Textarea::make('value')->required(),
        ];
    }
}
