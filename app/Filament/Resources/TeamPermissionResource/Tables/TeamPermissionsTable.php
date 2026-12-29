<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TeamPermissionResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Models\TeamPermission;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class TeamPermissionsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<TeamPermission>
     */
    protected static string $model = TeamPermission::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'permission' => TextColumn::make('permission')->searchable()->sortable(),
            'team.name' => TextColumn::make('team.name')->sortable()->placeholder('—'),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->placeholder('—'),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            'deleted_at' => TextColumn::make('deleted_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'permission' => SelectFilter::make('permission')
                ->label(__('user::team_permissions.filters.permission.label'))
                ->options(static fn (): array => TeamPermission::query()->whereNotNull('permission')->where('permission', '!=', '')->distinct()->orderBy('permission')->pluck('permission', 'permission')->all())
                ->multiple(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::team_permissions.table.empty_heading'))
            ->emptyStateDescription(__('user::team_permissions.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
