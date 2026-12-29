<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthRefreshTokenResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Models\OauthRefreshToken;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class OauthRefreshTokensTable extends XotBaseResourceTable
{
    /**
     * @var class-string<OauthRefreshToken>
     */
    protected static string $model = OauthRefreshToken::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'access_token_id' => TextColumn::make('access_token_id')->sortable()->copyable(),
            'revoked' => IconColumn::make('revoked')->boolean()->sortable(),
            'expires_at' => TextColumn::make('expires_at')->dateTime()->sortable()->placeholder('—'),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'revoked' => TernaryFilter::make('revoked')
                ->label(__('user::oauth_refresh_tokens.filters.revoked.label')),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::oauth_refresh_tokens.table.empty_heading'))
            ->emptyStateDescription(__('user::oauth_refresh_tokens.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
