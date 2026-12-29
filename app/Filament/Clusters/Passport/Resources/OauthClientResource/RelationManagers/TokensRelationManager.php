<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Modules\User\Actions\Passport\RevokeTokenAction;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource;
use Modules\User\Filament\Concerns\HasTranslatedRelationLabels;
use Modules\User\Models\OauthToken;
use Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager;

use function Safe\json_encode;

/**
 * Relation manager per i token OAuth del client.
 */
class TokensRelationManager extends XotBaseRelationManager
{
    use HasTranslatedRelationLabels;

    protected static string $relationship = 'tokens';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $title = 'Token OAuth';

    /**
     * @return array<string, Column>
     */
    #[\Override]
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')
                ->searchable()
                ->sortable(),
            'scopes' => TextColumn::make('scopes')
                ->limit(30)
                ->tooltip(
                    /** @param list<string>|string|null $state 'scopes' column state: the JSON-cast list, or one of its items. */
                    function (array|string|null $state): ?string {
                        return is_array($state) ? json_encode($state) : $state;
                    }
                )
                ->formatStateUsing(
                    /** @param list<string>|string|null $state 'scopes' column state: the JSON-cast list, or one of its items. */
                    function (array|string|null $state): string {
                        return is_array($state) ? implode(', ', array_filter($state, is_string(...))) : ($state ?? '');
                    }
                ),
            'revoked' => IconColumn::make('revoked')
                ->boolean()
                ->color(fn (bool $state): string => $state ? 'danger' : 'success'),
            'created_at' => TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
            'expires_at' => TextColumn::make('expires_at')
                ->dateTime()
                ->sortable()
                ->placeholder('—')
                ->color(static fn (mixed $state): ?string => $state instanceof \DateTimeInterface && $state < now() ? 'danger' : null),
        ];
    }

    /**
     * @return array<string, Filter>
     */
    #[\Override]
    public function getTableFilters(): array
    {
        return [
            'revoked' => Filter::make('revoked')
                ->label(__('user::hardcoded_ui.revoked'))
                ->query(fn (Builder $query) => $query->where('revoked', true)),
            'expired' => Filter::make('expired')
                ->label(__('user::hardcoded_ui.expired'))
                ->query(fn (Builder $query) => $query->where('expires_at', '<', now())),
            'valid' => Filter::make('valid')
                ->label(__('user::hardcoded_ui.valid'))
                ->query(fn (Builder $query) => $query->where('revoked', false)->where('expires_at', '>', now())),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableActions(): array
    {
        return [
            'view' => Action::make('view')
                ->label(__('user::hardcoded_ui.view'))
                ->icon('heroicon-o-eye')
                ->iconButton()
                ->tooltip(__('user::hardcoded_ui.view'))
                ->url(fn (OauthToken $record): string => OauthAccessTokenResource::getUrl('view', ['record' => $record])),
            'revoke' => Action::make('revoke')
                ->label(__('user::hardcoded_ui.revoke'))
                ->icon('heroicon-o-x-circle')
                ->iconButton()
                ->tooltip(__('user::hardcoded_ui.revoke'))
                ->color('danger')
                ->requiresConfirmation()
                ->action(function (OauthToken $record): void {
                    if (app(RevokeTokenAction::class)->execute($record)) {
                        Notification::make()
                            ->title(__('user::hardcoded_ui.token_revoked'))
                            ->success()
                            ->send();
                    }
                })
                ->visible(fn (OauthToken $record): bool => ! $record->revoked),
            'delete' => DeleteAction::make()->iconButton(),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableHeaderActions(): array
    {
        return [];
    }
}
