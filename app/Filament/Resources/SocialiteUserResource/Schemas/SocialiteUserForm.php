<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\SocialiteUserResource\Schemas;

use Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource\Schemas\SocialiteUserForm as ClusterSocialiteUserForm;

/**
 * Gli stessi campi della risorsa nel gruppo Socialite: si scrivono li', in un posto solo.
 *
 * @see ClusterSocialiteUserForm
 */
class SocialiteUserForm extends ClusterSocialiteUserForm
{
    // ...
}
