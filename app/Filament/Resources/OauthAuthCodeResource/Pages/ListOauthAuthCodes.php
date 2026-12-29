<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\OauthAuthCodeResource\Pages;

use Modules\User\Filament\Resources\OauthAuthCodeResource;
/**
 * Class ListOauthAuthCodes.
 */
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

/**
 * Classe della Resource legacy ritirata (story 6242, prototipo SsoProviderResource):
 * punta alla Resource legacy, quindi l'accesso resta quello ritirato (403, niente navigazione).
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Passport\Resources\OauthAuthCodeResource`
 */
class ListOauthAuthCodes extends XotBaseListRecords
{
    protected static string $resource = OauthAuthCodeResource::class;
}
