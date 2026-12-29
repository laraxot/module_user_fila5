<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

/**
 * Compatibilità per i riferimenti legacy: la risorsa Passport vive nel cluster.
 *
 * Duplicato RITIRATO (#1315 lotto A, stesso prototipo di SsoProviderResource):
 * sottoclasse della Resource nel cluster Passport: seconda voce di menu sullo stesso slug. La UI operativa e' `Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource`.
 * Questa non si apre piu': canAccess() falso (pagine 403), niente voce di
 * navigazione ne' ricerca globale. La classe resta perche' superficie
 * condivisa (ADR Quaeris 0249): cancellazione in story a parte.
 *
 * @deprecated usare `Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource`
 */
class OauthClientResource extends \Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource
{
    protected static bool $shouldRegisterNavigation = false;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    #[\Override]
    public static function canAccess(): bool
    {
        return false;
    }
    // ...
}
