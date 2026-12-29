<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Models\OauthClient;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class OauthClientsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<OauthClient>
     */
    protected static string $model = OauthClient::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'owner.name' => TextColumn::make('owner.name')->placeholder('—'),
            'provider' => TextColumn::make('provider')->searchable()->sortable(),
            'grant_types' => TextColumn::make('grant_types')->badge(),
            'redirect_uris' => TextColumn::make('redirect_uris')->limit(60)->wrap(),
            'revoked' => IconColumn::make('revoked')->boolean()->sortable(),
            'owner_id' => TextColumn::make('owner_id')->toggleable(isToggledHiddenByDefault: true),
            'owner_type' => TextColumn::make('owner_type')->toggleable(isToggledHiddenByDefault: true),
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
            'revoked' => TernaryFilter::make('revoked')
                ->label(__('user::oauth_clients.filters.revoked.label')),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::oauth_clients.table.empty_heading'))
            ->emptyStateDescription(__('user::oauth_clients.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
