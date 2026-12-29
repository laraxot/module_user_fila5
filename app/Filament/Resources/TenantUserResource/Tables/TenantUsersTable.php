<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TenantUserResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Models\TenantUser;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class TenantUsersTable extends XotBaseResourceTable
{
    /**
     * @var class-string<TenantUser>
     */
    protected static string $model = TenantUser::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'user.name' => TextColumn::make('user.name')->sortable()->placeholder('—'),
            'tenant.name' => TextColumn::make('tenant.name')->sortable()->placeholder('—'),
            'role' => TextColumn::make('role')->badge(),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'uuid' => TextColumn::make('uuid')->copyable()->toggleable(isToggledHiddenByDefault: true),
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
            'role' => SelectFilter::make('role')
                ->label(__('user::tenant_users.filters.role.label'))
                ->options(static fn (): array => TenantUser::query()->whereNotNull('role')->where('role', '!=', '')->distinct()->orderBy('role')->pluck('role', 'role')->all())
                ->multiple(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::tenant_users.table.empty_heading'))
            ->emptyStateDescription(__('user::tenant_users.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
