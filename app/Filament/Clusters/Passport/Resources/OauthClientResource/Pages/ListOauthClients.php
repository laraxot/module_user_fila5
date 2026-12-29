<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Passport;
use Modules\User\Actions\Passport\CreateGenericClientAction;
use Modules\User\Actions\Passport\CreatePasswordClientAction;
use Modules\User\Actions\Passport\CreatePersonalAccessClientAction;
use Modules\User\Actions\Passport\SendClientCredentialsNotificationAction;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Schemas\OauthClientForm;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListOauthClients extends XotBaseListRecords
{
    protected static string $resource = OauthClientResource::class;

    /**
     * Riservati al super-admin come le credenziali del cruscotto: creano client senza proprietario, che gli altri non vedono.
     *
     * @return array<string, ActionGroup>
     */
    protected function getHeaderActions(): array
    {
        return [
            'create' => ActionGroup::make([
                'create_personal_access_client' => Action::make('create_personal_access_client')
                    ->visible(static fn (): bool => self::viewerIsSuperAdmin())
                    ->label(static::trans('actions.create_personal.label'))
                    ->icon('heroicon-o-key')
                    ->schema([
                        TextInput::make('name')
                            ->default(self::configString('app.name').' '.static::trans('actions.create_personal.label'))
                            ->required()
                            ->maxLength(255),
                    ])
                    ->action(
                        /** @param array<string, mixed> $data */
                        function (array $data): void {
                            app(CreatePersonalAccessClientAction::class)->execute(
                                name: self::dataString($data, 'name'),
                                redirect: '',
                                user: null,
                                provider: null,
                            );
                            Notification::make()
                                ->title(static::trans('actions.create_personal.success'))
                                ->success()
                                ->send();
                        }
                    ),

                'create_password_grant_client' => Action::make('create_password_grant_client')
                    ->visible(static fn (): bool => self::viewerIsSuperAdmin() && Passport::$passwordGrantEnabled)
                    ->label(static::trans('actions.create_password.label'))
                    ->icon('heroicon-o-lock-closed')
                    ->schema([
                        TextInput::make('name')
                            ->default(self::configString('app.name').' '.static::trans('actions.create_password.label'))
                            ->required()
                            ->maxLength(255),
                        OauthClientForm::providerField()->required(),
                    ])
                    ->action(
                        /** @param array<string, mixed> $data */
                        function (array $data): void {
                            $client = app(CreatePasswordClientAction::class)->execute(
                                name: self::dataString($data, 'name'),
                                redirect: '',
                                user: null,
                                provider: self::dataString($data, 'provider'),
                            );
                            app(SendClientCredentialsNotificationAction::class)->execute($client);
                        }
                    ),

                'create_client_credentials_client' => Action::make('create_client_credentials_client')
                    ->visible(static fn (): bool => self::viewerIsSuperAdmin())
                    ->label(static::trans('actions.create_client_credentials.label'))
                    ->icon('heroicon-o-server')
                    ->schema([
                        TextInput::make('name')
                            ->default(self::configString('app.name').' '.static::trans('actions.create_client_credentials.label'))
                            ->required()
                            ->maxLength(255),
                    ])
                    ->action(
                        /** @param array<string, mixed> $data */
                        function (array $data): void {
                            $client = app(CreateGenericClientAction::class)->execute(
                                name: self::dataString($data, 'name'),
                                redirect: '',
                                personalAccess: false,
                                password: false,
                                user: null,
                                provider: 'users',
                            );
                            app(SendClientCredentialsNotificationAction::class)->execute($client);
                        }
                    ),
            ])
                ->label(static::trans('actions.create.label'))
                ->icon('heroicon-o-plus')
                ->visible(static fn (): bool => self::viewerIsSuperAdmin())
                ->button(),
        ];
    }

    private static function viewerIsSuperAdmin(): bool
    {
        return (bool) Auth::user()?->hasRole('super-admin');
    }

    private static function configString(string $key, string $default = ''): string
    {
        $value = config($key);

        return is_string($value) ? $value : $default;
    }

    /**
     * @param  array<array-key, mixed>  $data
     */
    private static function dataString(array $data, string $key, string $default = ''): string
    {
        $value = $data[$key] ?? null;

        return is_string($value) ? $value : $default;
    }
}
