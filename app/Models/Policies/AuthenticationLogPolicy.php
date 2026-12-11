<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Actions\Activity\ScopeAuthenticationLogsToViewerAction;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Contracts\UserContract;

/**
 * Il registro degli accessi si consulta, non si modifica (REQ-27 della gara Viveracqua).
 *
 * Il pacchetto lo scrive con l'Eloquent diretto, senza passare dal Gate: negare qui le
 * abilità di scrittura ferma l'interfaccia, non la registrazione degli accessi.
 *
 * `XotBasePolicy::before()` darebbe `true` a super-admin e `user::admin` su qualsiasi
 * abilità, quindi per il registro lo si sovrascrive. I cinque metodi restano dichiarati
 * (e restituiscono `false`) perché Filament, se la policy non ha il metodo, considera
 * l'abilità consentita senza interrogare `before()`.
 *
 * @see docs/bmad/stories/0174-gara-registro-accessi-append-only-e-matrice-permessi.story.md
 */
class AuthenticationLogPolicy extends UserBasePolicy
{
    /** @var list<string> abilità che modificano il registro: negate a tutti */
    private const array MUTATING_ABILITIES = [
        'create',
        'update',
        'delete',
        'deleteAny',
        'restore',
        'restoreAny',
        'forceDelete',
        'forceDeleteAny',
        'replicate',
        'reorder',
    ];

    public function before(UserContract $user, string $ability): ?bool
    {
        if (\in_array($ability, self::MUTATING_ABILITIES, true)) {
            return false;
        }

        return parent::before($user, $ability);
    }

    public function viewAny(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate(
            'authentication-log.view.any'
        );
    }

    public function view(UserContract $user, AuthenticationLog $authenticationLog): bool
    {
        $userIdentifier = $user->getAuthIdentifier();
        $logIdentifier = $authenticationLog->getAttribute('authenticatable_id');
        $sameIdentifier = (is_int($userIdentifier) && is_int($logIdentifier))
            || (is_string($userIdentifier) && is_string($logIdentifier));
        $isOwnLog = $authenticationLog->authenticatable_type === $user->getMorphClass()
            && $sameIdentifier
            && $userIdentifier === $logIdentifier;

        if ($user->hasRole('super-admin') || $isOwnLog) {
            return true;
        }

        return $user->hasPermissionToOrCreate('authentication-log.view')
            && app(ScopeAuthenticationLogsToViewerAction::class)
                ->execute($user)
                ->whereKey($authenticationLog)
                ->exists();
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function delete(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function restore(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }
}
