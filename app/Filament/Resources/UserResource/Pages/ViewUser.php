<?php

declare(strict_types=1);
/**
 * @see https://github.com/ryangjchandler/filament-user-resource/blob/main/src/resources/UserResource/Pages/EditUser.php
 */

namespace Modules\User\Filament\Resources\UserResource\Pages;

use Modules\User\Filament\Resources\UserResource;

/**
 * Scheda di un utente in sola lettura, con le relazioni in fondo.
 *
 * Il filtro «Start date / End date» che stava in cima non era letto da nessun widget: tolto, era un controllo morto.
 */
class ViewUser extends BaseViewUser
{
    protected static string $resource = UserResource::class;
}
