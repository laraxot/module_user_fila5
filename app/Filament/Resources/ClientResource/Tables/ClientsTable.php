<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\ClientResource\Tables;

use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Tables\OauthClientsTable as ClusterOauthClientsTable;

/**
 * Le stesse colonne della risorsa nel gruppo Passport.
 *
 * La copia di prima mostrava `redirect`, `personal_access_client` e `password_client`, che Passport non scrive piu'.
 */
class ClientsTable extends ClusterOauthClientsTable
{
    // ...
}
