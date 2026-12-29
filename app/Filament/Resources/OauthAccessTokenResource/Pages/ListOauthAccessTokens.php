<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\OauthAccessTokenResource\Pages;

use Filament\Actions\Action;
// Added
use Modules\User\Filament\Resources\OauthAccessTokenResource;
/**
 * Class ListOauthAccessTokens.
 */
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

/**
 * Classe della Resource legacy ritirata (story 6242, prototipo SsoProviderResource):
 * punta alla Resource legacy, quindi l'accesso resta quello ritirato (403, niente navigazione).
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource`
 */
class ListOauthAccessTokens extends XotBaseListRecords
{
    protected static string $resource = OauthAccessTokenResource::class;

    /**
     * @return array<string, Action>
     */
    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            // OAuth tokens are typically created through the OAuth flow, so no create action
            // 'create' => CreateAction::make(),
        ];
    }
}
