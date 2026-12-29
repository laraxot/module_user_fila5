<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\SsoProviderResource\Schemas;

use Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource\Schemas\SsoProviderForm as ClusterSsoProviderForm;

/**
 * Gli stessi campi della risorsa nel gruppo Socialite: si scrivono li', in un posto solo.
 *
 * @see ClusterSsoProviderForm
 */
class SsoProviderForm extends ClusterSsoProviderForm
{
    // ...
}
