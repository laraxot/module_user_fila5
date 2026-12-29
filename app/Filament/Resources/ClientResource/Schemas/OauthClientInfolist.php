<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\ClientResource\Schemas;

use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Schemas\OauthClientInfolist as ClusterOauthClientInfolist;

/**
 * Lo stesso dettaglio della risorsa nel gruppo Passport: si scrive li', in un posto solo.
 *
 * @see ClusterOauthClientInfolist
 */
class OauthClientInfolist extends ClusterOauthClientInfolist
{
    // ...
}
