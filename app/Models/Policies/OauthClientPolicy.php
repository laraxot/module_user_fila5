<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Modules\User\Models\OauthClient;
use Modules\Xot\Contracts\UserContract;

/**
 * Un client OAuth agisce via API come il suo proprietario (`GetActingUserAction`): chi lo gestisce ne prende i poteri.
 * Percio' `user::admin` gestisce solo i client degli utenti che puo' modificare ({@see BaseUserPolicy::update()}), mai
 * quelli di un super-admin ne' quelli senza proprietario, che sono della piattaforma (#1315). Tutti gli altri ruoli
 * non hanno nessuna abilita' (laraxot/module_quaeris_fila5#104).
 */
class OauthClientPolicy extends UserBasePolicy
{
    /**
     * Solo il super-admin passa a priori: il bypass generico per `{modulo}::admin` salterebbe il controllo sul proprietario.
     */
    public function before(UserContract $user, string $_ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(UserContract $user): bool
    {
        return $this->isModuleAdmin($user);
    }

    public function view(UserContract $user, OauthClient $oauthClient): bool
    {
        return $this->managesOwner($user, $oauthClient);
    }

    public function create(UserContract $user): bool
    {
        return $this->isModuleAdmin($user);
    }

    public function update(UserContract $user, OauthClient $oauthClient): bool
    {
        return $this->managesOwner($user, $oauthClient);
    }

    public function delete(UserContract $user, OauthClient $oauthClient): bool
    {
        return $this->managesOwner($user, $oauthClient);
    }

    public function restore(UserContract $user, OauthClient $oauthClient): bool
    {
        return $this->managesOwner($user, $oauthClient);
    }

    public function forceDelete(UserContract $user, OauthClient $oauthClient): bool
    {
        return $this->managesOwner($user, $oauthClient);
    }

    private function isModuleAdmin(UserContract $user): bool
    {
        return $user->hasRole('user::admin');
    }

    private function managesOwner(UserContract $user, OauthClient $client): bool
    {
        $owner = $client->owner;

        return $this->isModuleAdmin($user) && $owner instanceof Model && Gate::forUser($user)->allows('update', $owner);
    }
}
