<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Pages;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Actions\Passport\CreateGenericClientAction;
use Modules\User\Actions\Passport\SendClientCredentialsNotificationAction;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource;
use Modules\User\Models\OauthClient;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Webmozart\Assert\Assert;

class CreateOauthClient extends XotBaseCreateRecord
{
    protected static string $resource = OauthClientResource::class;

    /**
     * Il salvataggio diretto dei campi lasciava il client senza tipo di autorizzazione e senza segreto: inutilizzabile.
     *
     * @param  array<string, mixed>  $data
     */
    #[\Override]
    protected function handleRecordCreation(array $data): Model
    {
        $name = $data['name'] ?? null;
        $redirectUris = $data['redirect_uris'] ?? [];
        $provider = $data['provider'] ?? null;
        Assert::stringNotEmpty($name);
        Assert::isArray($redirectUris);
        Assert::allStringNotEmpty($redirectUris);
        Assert::nullOrString($provider);

        $user = filled($data['user_id'] ?? null) ? XotData::make()->getUserClass()::query()->find($data['user_id']) : null;
        Assert::nullOrIsInstanceOf($user, UserContract::class);

        return app(CreateGenericClientAction::class)->execute(
            name: $name,
            redirect: array_values($redirectUris),
            personalAccess: false,
            password: false,
            user: $user,
            provider: $provider,
        );
    }

    protected function afterCreate(): void
    {
        $client = $this->getRecord();
        Assert::isInstanceOf($client, OauthClient::class);

        app(SendClientCredentialsNotificationAction::class)->execute($client);
    }
}
