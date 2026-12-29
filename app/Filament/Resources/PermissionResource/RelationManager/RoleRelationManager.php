<?php

declare(strict_types=1);
/**
 * @see https://github.com/Althinect/filament-spatie-roles-permissions/blob/2.x/src/resources/PermissionResource/RelationManager/RoleRelationManager.php
 */

namespace Modules\User\Filament\Resources\PermissionResource\RelationManager;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\User\Filament\Concerns\HasTranslatedRelationLabels;
use Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager;

class RoleRelationManager extends XotBaseRelationManager
{
    use HasTranslatedRelationLabels;

    protected static string $relationship = 'roles';

    protected static ?string $recordTitleAttribute = 'name';

    /**
     * @return array<string, Component>
     */
    #[\Override]
    public function getFormSchema(): array
    {
        return [
            'name' => TextInput::make('name'),
            'guard_name' => TextInput::make('guard_name'),
        ];
    }

    /**
     * @return array<string, Column>
     */
    #[\Override]
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable(),
            'guard_name' => TextColumn::make('guard_name')->searchable(),
        ];
    }
}
