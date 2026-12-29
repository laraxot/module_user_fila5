<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\SocialiteUserResource\Pages;

use Filament\Actions\Action;
use Modules\User\Filament\Resources\SocialiteUserResource;
/**
 * Class ListSocialiteUsers.
 */
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

/**
 * Classe della Resource legacy ritirata (story 6242, prototipo SsoProviderResource):
 * punta alla Resource legacy, quindi l'accesso resta quello ritirato (403, niente navigazione).
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource`
 */
class ListSocialiteUsers extends XotBaseListRecords
{
    protected static string $resource = SocialiteUserResource::class;

    /**
     * @return array<string, Action>
     */
    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            // Socialite users are typically created through authentication, so no create action
            // CreateAction::make(),
        ];
    }
}
