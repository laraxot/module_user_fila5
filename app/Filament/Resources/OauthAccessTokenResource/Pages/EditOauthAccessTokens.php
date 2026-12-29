<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\OauthAccessTokenResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Modules\User\Filament\Resources\OauthAccessTokenResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;

/**
 * Class EditOauthAccessTokens.
 *
 * Classe della Resource legacy ritirata (story 6242, prototipo SsoProviderResource):
 * punta alla Resource legacy, quindi l'accesso resta quello ritirato (403, niente navigazione).
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource`
 */
class EditOauthAccessTokens extends XotBaseEditRecord
{
    protected static string $resource = OauthAccessTokenResource::class;

    /**
     * @return array<string, Action>
     */
    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            'delete' => DeleteAction::make(),
        ];
    }
}
