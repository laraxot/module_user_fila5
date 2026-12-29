<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;
use Laravel\Passport\Client;
use Laravel\Passport\Contracts\AuthorizationViewResponse;
use Modules\User\Models\Role;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class OauthClientForm extends XotBaseResourceForm
{
    /**
     * @return array<string, Field>
     */
    public function getFormSchema(): array
    {
        return [
            'name' => TextInput::make('name')
                // Senza nome di tabella: il controllo usa il modello, che sta sul database degli utenti e non su quello predefinito.
                ->unique(ignoreRecord: true)
                ->required()
                ->maxLength(255),
            // Chi non e' super-admin sceglie fra i propri utenti; un client senza proprietario non lo vedrebbe nemmeno.
            // Il client agisce come il suo utente: un super-admin lo sceglie solo un altro super-admin.
            'user_id' => Select::make('user_id')
                ->relationship('user', 'name', modifyQueryUsing: static function (Builder $query): Builder {
                    $userIds = app(GetUserIdsVisibleToViewerAction::class)->execute();

                    return $userIds === null ? $query : $query
                        ->whereIn($query->getModel()->getQualifiedKeyName(), $userIds)
                        ->whereDoesntHave('roles', static fn (Builder $roles): Builder => $roles->whereIn('name', Role::SUPER_ADMIN_NAMES));
                })
                ->required(static fn (): bool => app(GetUserIdsVisibleToViewerAction::class)->execute() !== null)
                ->searchable(),
            // Passport legge `redirect_uris`: la vecchia colonna `redirect` vale solo se questa e' vuota.
            'redirect_uris' => TagsInput::make('redirect_uris')
                ->nestedRecursiveRules(['url', 'max:2000'])
                ->visible(static fn (?Model $record): bool => $record instanceof Client
                    ? $record->hasGrantType('authorization_code') || $record->redirect_uris !== []
                    : self::usersCanAuthorizeClients())
                ->required(static fn (?Model $record): bool => $record instanceof Client && $record->hasGrantType('authorization_code')),
            'provider' => self::providerField(),
        ];
    }

    /**
     * Un nome che non e' fra i provider configurati fa fallire ogni lettura dell'utente del client.
     */
    public static function providerField(): Select
    {
        $providers = array_map(strval(...), array_keys(Config::array('auth.providers')));

        return Select::make('provider')
            ->options(array_combine($providers, $providers))
            ->default('users');
    }

    /**
     * Senza la pagina di consenso (`Passport::authorizationView()`) l'accesso degli utenti da un'altra applicazione da' errore 500.
     */
    private static function usersCanAuthorizeClients(): bool
    {
        return app()->bound(AuthorizationViewResponse::class);
    }
}
