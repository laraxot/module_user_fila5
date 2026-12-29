<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Actions\Passport\CreateGenericClientAction;
use Modules\User\Actions\Passport\SendClientCredentialsNotificationAction;
use Modules\User\Filament\Concerns\HasTranslatedRelationLabels;
use Modules\User\Models\OauthClient;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager;
use Webmozart\Assert\Assert;

class ClientsRelationManager extends XotBaseRelationManager
{
    use HasTranslatedRelationLabels;

    protected static string $relationship = 'clients';

    protected static ?string $recordTitleAttribute = 'name';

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
        ];
    }

    /**
     * @return array<string, Column>
     */
    #[\Override]
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')
                ->label(__('user::hardcoded_ui.name')),
            'id' => IDColumn::make('id')
                ->label(__('user::hardcoded_ui.client_id'))
                ->copyable()
                ->copyMessage('Client ID copiato')
                ->copyMessageDuration(1500),
            'secret' => TextColumn::make('secret')
                ->label(__('user::hardcoded_ui.client_secret'))
                ->formatStateUsing(static fn (): string => 'Mostrato solo alla creazione')
                ->tooltip(__('user::hardcoded_ui.client_secret_tooltip')),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableHeaderActions(): array
    {
        /** @var array<string, Action> $actions */
        $actions = parent::getTableHeaderActions();

        $create = $actions['create'];
        Assert::isInstanceOf($create, CreateAction::class);
        $create
            ->authorize($this->canManageOwnerClients(...))
            // Il salvataggio diretto del solo nome lasciava un client senza tipo di autorizzazione e senza segreto.
            ->using(function (array $data): OauthClient {
                $owner = $this->getOwnerRecord();
                Assert::isInstanceOf($owner, UserContract::class);
                Assert::stringNotEmpty($data['name'] ?? null);

                return app(CreateGenericClientAction::class)->execute(
                    name: $data['name'],
                    redirect: '',
                    personalAccess: false,
                    password: false,
                    user: $owner,
                );
            })
            ->successNotification(null)
            ->after(static function (OauthClient $record): void {
                app(SendClientCredentialsNotificationAction::class)->execute($record);
            });

        $actions['associateExistingClient'] = Action::make('associateExistingClient')
            ->label(__('user::hardcoded_ui.associate_existing_client'))
            ->icon('heroicon-o-link')
            // I client senza proprietario sono della piattaforma, non di un gestore.
            ->authorize(static fn (): bool => Auth::user()?->hasRole('super-admin') ?? false)
            ->schema([
                Select::make('client_id')
                    ->label(__('user::hardcoded_ui.client'))
                    ->searchable()
                    ->required()
                    ->getSearchResultsUsing(static function (string $search): array {
                        return self::unownedClients()
                            ->where('name', 'like', "%{$search}%")
                            ->limit(25)
                            ->pluck('name', 'id')
                            ->toArray();
                    })
                    ->getOptionLabelUsing(static function (?string $value): ?string {
                        if ($value === null) {
                            return null;
                        }

                        /** @var OauthClient|null $client */
                        $client = self::unownedClients()->find($value);

                        return $client?->name;
                    }),
            ])
            ->action(function (array $data): void {
                $ownerRecord = $this->getOwnerRecord();

                if (! $ownerRecord instanceof AuthUser) {
                    Notification::make()
                        ->title(__('user::hardcoded_ui.client_user_invalid'))
                        ->danger()
                        ->send();

                    return;
                }

                /** @var AuthUser $owner */
                $owner = $ownerRecord;
                $clientId = $data['client_id'] ?? null;
                /** @var OauthClient|null $client */
                $client = $clientId !== null ? self::unownedClients()->find($clientId) : null;

                if ($client === null) {
                    Notification::make()
                        ->title(__('user::hardcoded_ui.client_not_found'))
                        ->danger()
                        ->send();

                    return;
                }

                // Passport 13 riconosce il proprietario da owner_id/owner_type (MorphTo `owner`):
                // solo user_id lasciava il client fuori da `clients()` (issue #97).
                $client->owner()->associate($owner);
                $client->forceFill([
                    'user_id' => $owner->getKey(),
                ]);
                $client->save();

                Notification::make()
                    ->title(__('user::hardcoded_ui.client_associated'))
                    ->success()
                    ->send();
            });

        return $actions;
    }

    /**
     * Override del default `XotBaseRelationManager::getTableActions()`: aggiunge
     * `->tooltip()` ai pulsanti icon-only, unico meccanismo di accessibilita'
     * (aria-label) per bottoni icona-sola in Filament.
     *
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableActions(): array
    {
        $me = $this;

        return [
            'edit' => EditAction::make()
                ->authorize($this->canManageOwnerClients(...))
                ->iconButton()
                ->tooltip(trans('user::user.actions.edit.tooltip'))
                ->visible(static function (?Model $record) use ($me): bool {
                    if ($record === null) {
                        return false;
                    }

                    return $me->canEdit($record);
                }),
            // `clients()` e' una MorphMany: DetachAction chiamerebbe detach(), che esiste solo su
            // BelongsToMany (BadMethodCallException). Si dissocia azzerando owner e user_id (issue #97).
            'dissociateClient' => Action::make('dissociateClient')
                ->authorize($this->canManageOwnerClients(...))
                ->iconButton()
                ->icon('heroicon-o-link-slash')
                ->color('danger')
                ->requiresConfirmation()
                ->tooltip(trans('user::user.actions.detach.tooltip'))
                ->visible(static function (?Model $record) use ($me): bool {
                    if ($record === null) {
                        return false;
                    }

                    return $me->canDetach($record);
                })
                ->action(static function (Model $record): void {
                    if (! $record instanceof OauthClient) {
                        return;
                    }

                    $record->owner()->dissociate();
                    $record->forceFill(['user_id' => null]);
                    $record->save();

                    Notification::make()
                        ->title(__('user::hardcoded_ui.client_detached'))
                        ->success()
                        ->send();
                }),
        ];
    }

    /**
     * Un client agisce via API come il suo proprietario: lo gestisce solo chi puo' modificare quell'utente. La regola di
     * `OauthClientPolicy` non basta, perche' `user::admin` la scavalca e potrebbe intestare un client a un super-admin.
     */
    private function canManageOwnerClients(): bool
    {
        return Gate::allows('update', $this->getOwnerRecord());
    }

    /**
     * @return Builder<OauthClient>
     */
    private static function unownedClients(): Builder
    {
        return OauthClient::query()->whereNull('owner_id')->whereNull('owner_type');
    }
}
