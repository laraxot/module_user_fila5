<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\SocialProviderResource\Schemas;

use Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource\Schemas\SocialProviderForm as ClusterSocialProviderForm;

/**
 * Gli stessi campi della risorsa nel gruppo Socialite: si scrivono li', in un posto solo.
 *
 * @see ClusterSocialProviderForm
 */
class SocialProviderForm extends ClusterSocialProviderForm
{
    // ...
}
