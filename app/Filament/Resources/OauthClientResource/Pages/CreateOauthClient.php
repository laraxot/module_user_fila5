<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\OauthClientResource\Pages;

use Modules\User\Filament\Resources\OauthClientResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

/**
 * Class CreateOauthClient.
 *
 * Classe della Resource legacy ritirata (story 6242, prototipo SsoProviderResource):
 * punta alla Resource legacy, quindi l'accesso resta quello ritirato (403, niente navigazione).
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource`
 */
class CreateOauthClient extends XotBaseCreateRecord
{
    protected static string $resource = OauthClientResource::class;
}
