<?php

declare(strict_types=1);

namespace Modules\User\Models\Traits;

use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\User;

/**
 * Eloquent relationships for SsoProvider.
 */
trait SsoProviderRelationsTrait
{
    /**
     * Utenti entrati con questo provider. Il legame lo scrive il login in `socialite_users`, per nome del provider:
     * `users.sso_provider_id` non e' mai esistita e la scheda del provider andava in errore 500.
     *
     * @return HasManyThrough<User, SocialiteUser, $this>
     */
    public function users(): HasManyThrough
    {
        return $this->hasManyThrough(User::class, SocialiteUser::class, 'provider', 'id', 'name', 'user_id');
    }
}
