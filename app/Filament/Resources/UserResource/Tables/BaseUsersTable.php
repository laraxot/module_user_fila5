<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Actions\Auth\GetTwoFactorStatusAction;
use Modules\User\Enums\TwoFactorStatus;
use Modules\User\Filament\Resources\UserResource\Actions\VerifyEmailAction;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Modules\User\Models\User;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

abstract class BaseUsersTable extends XotBaseResourceTable
{
    /**
     * @var class-string<User>
     */
    protected static string $model = User::class;

    /**
     * @return array<int|string, Action|ActionGroup>
     */
    #[Override]
    public function getTableActions(): array
    {
        return [
            'verify_email' => VerifyEmailAction::make()->iconButton(),
            ...parent::getTableActions(),
        ];
    }

    /**
     * @return array<string, Column>
     *
     * @see Modules/User/docs/admin-panel-navigation.md
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'email' => TextColumn::make('email')->searchable()->sortable()->copyable(),
            // Nome e cognome sono gia' in `name`: colonne attivabili, nascoste di default (tabella senza scroll a 1440 px).
            'first_name' => TextColumn::make('first_name')->searchable()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            'last_name' => TextColumn::make('last_name')->searchable()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            'is_active' => IconColumn::make('is_active')->boolean()->sortable(),
            'email_verified_at' => TextColumn::make('email_verified_at')->dateTime()->sortable()->placeholder('—'),
            'is_otp' => IconColumn::make('is_otp')->boolean()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'two_factor' => IconColumn::make('two_factor')
                ->label(trans('user::two_factor.fields.status.label'))
                ->boolean()
                ->state(static fn (UserContract $record): bool => $record instanceof HasAppAuthentication
                    && app(GetTwoFactorStatusAction::class)->execute($record) === TwoFactorStatus::Enabled),
            'lang' => TextColumn::make('lang')->toggleable(isToggledHiddenByDefault: true),
            'current_team_id' => TextColumn::make('current_team_id')->toggleable(isToggledHiddenByDefault: true),
            'type' => TextColumn::make('type')->toggleable(isToggledHiddenByDefault: true),
            'state' => TextColumn::make('state')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'password_expires_at' => TextColumn::make('password_expires_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->placeholder('—')->toggleable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            // Colonna dell'MFA nativo Filament (module_quaeris_fila5#117): `two_factor_secret`
            // e' il residuo dell'impianto Fortify mai attivo, leggerla dava sempre "nessuno".
            'two_factor' => TernaryFilter::make('app_authentication_secret')
                ->label(trans('user::two_factor.label'))
                ->trueLabel(trans('user::two_factor.filters.enabled'))
                ->falseLabel(trans('user::two_factor.filters.disabled'))
                ->queries(
                    true: static fn (Builder $query): Builder => $query->whereNotNull('app_authentication_secret'),
                    false: static fn (Builder $query): Builder => $query->whereNull('app_authentication_secret'),
                ),
            'is_active' => TernaryFilter::make('is_active')
                ->label(__('user::users.filters.is_active.label')),
            'lang' => SelectFilter::make('lang')
                ->label(__('user::users.filters.lang.label'))
                ->options(static fn (): array => XotData::make()->getUserClass()::query()->distinct()->whereNotNull('lang')->orderBy('lang')->pluck('lang', 'lang')->toArray())
                ->multiple(),
            'email_verified_at' => TernaryFilter::make('email_verified_at')
                ->label(__('user::users.filters.email_verified_at.label'))
                ->queries(
                    true: static fn (Builder $query): Builder => $query->whereNotNull('email_verified_at'),
                    false: static fn (Builder $query): Builder => $query->whereNull('email_verified_at'),
                ),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::users.table.empty_heading'))
            ->emptyStateDescription(__('user::users.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
