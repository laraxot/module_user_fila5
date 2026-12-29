<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\ClientResource\Pages;

use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Pages\CreateOauthClient;
use Modules\User\Filament\Resources\ClientResource;

/**
 * La stessa creazione della risorsa nel gruppo Passport: si scrive li', in un posto solo.
 *
 * Classe della Resource legacy ritirata (story 6242, prototipo SsoProviderResource):
 * punta alla Resource legacy, quindi l'accesso resta quello ritirato (403, niente navigazione).
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource`
 */
class CreateClient extends CreateOauthClient
{
    protected static string $resource = ClientResource::class;
}
