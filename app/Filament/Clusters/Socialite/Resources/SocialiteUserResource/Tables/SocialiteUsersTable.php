<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Models\SocialiteUser;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class SocialiteUsersTable extends XotBaseResourceTable
{
    /**
     * @var class-string<SocialiteUser>
     */
    protected static string $model = SocialiteUser::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'email' => TextColumn::make('email')->searchable()->sortable()->copyable(),
            'provider' => TextColumn::make('provider')->searchable()->sortable(),
            'provider_id' => TextColumn::make('provider_id')->searchable()->sortable(),
            'user_id' => TextColumn::make('user_id')->sortable(),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->placeholder('—'),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'provider' => SelectFilter::make('provider')
                ->label(__('user::socialite_users.filters.provider.label'))
                ->options(static fn (): array => SocialiteUser::query()->whereNotNull('provider')->where('provider', '!=', '')->distinct()->orderBy('provider')->pluck('provider', 'provider')->all())
                ->multiple(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::socialite_users.table.empty_heading'))
            ->emptyStateDescription(__('user::socialite_users.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
