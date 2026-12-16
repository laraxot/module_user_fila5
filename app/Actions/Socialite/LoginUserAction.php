<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

// use DutchCodingCompany\FilamentSocialite\FilamentSocialite;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Modules\User\Datas\UserConfigData;
use Modules\User\Events\SocialiteUserConnected;
use Modules\User\Models\SocialiteUser;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/login-user-action.md
 *
 * @contract docs/contracts/login-user-action.md
 */
class LoginUserAction
{
    use QueueableAction;

    /**
     * Execute the action.
     */
    public function execute(SocialiteUser $socialiteUser): RedirectResponse
    {
        // Relazione gia' caricata (callback OAuth, test) o letta ora dal database.
        $related = $socialiteUser->relationLoaded('user')
            ? $socialiteUser->getRelation('user')
            : $socialiteUser->user()->first();

        if ($related === null) {
            throw new \InvalidArgumentException('Socialite user has no related user.');
        }

        if (! $related instanceof Authenticatable || ! $related instanceof UserContract) {
            throw new \LogicException('User instance must implement Authenticatable and UserContract.');
        }

        // Un account eliminato dal titolare (Gdpr DeleteAccountAction, `deleted_at`) resta chiuso anche con Google:
        // l'informativa dice che l'account e' disattivato subito, come per il login con password (LoginWidget).
        // Letto dagli attributi grezzi: un modello appena creato non ha la colonna caricata e
        // Model::preventAccessingMissingAttributes() farebbe fallire getAttribute().
        $attributes = $related instanceof Model ? $related->getAttributes() : [];
        if (($attributes['deleted_at'] ?? null) !== null || in_array($attributes['is_active'] ?? true, [false, 0, '0'], true)) {
            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }

        // Un utente che entra via SSO sta con un solo gestore (REQ-03, laraxot/module_quaeris_fila5#84): con la chiave
        // accesa chi ne ha zero o piu' di uno non entra. Spenta di default; il super-admin e' fuori (lo staff del fornitore).
        if ($this->violatesSingleTenant($related)) {
            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }
        event(new SocialiteUserConnected($socialiteUser));

        Filament::auth()->login($related);

        return redirect()->intended('/');
    }

    private function violatesSingleTenant(UserContract $user): bool
    {
        if (! UserConfigData::make()->sso_require_single_tenant) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return false;
        }

        return $user->tenants()->count() !== 1;
    }
}
