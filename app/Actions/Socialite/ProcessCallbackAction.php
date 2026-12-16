<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\User\Events\RegistrationNotEnabled;
use Modules\User\Events\UserNotAllowed;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/process-callback-action.md
 *
 * @contract docs/contracts/process-callback-action.md
 */
final class ProcessCallbackAction
{
    use QueueableAction;

    public function execute(string $lang, string $provider): RedirectResponse
    {
        $entryLang = session()->pull(ProcessCallbackSession::KEY);
        $supported = LaravelLocalization::getSupportedLanguagesKeys();
        app()->setLocale(is_string($entryLang) && in_array($entryLang, $supported, true) ? $entryLang : $lang);

        app(ValidateProviderAction::class)->execute($provider);
        $oauthUser = app(RetrieveOauthUserAction::class)->execute($provider);
        if ($oauthUser === null || ! $this->hasUsableEmail($oauthUser)) {
            // Nessun utente, nessuna email, o email che il provider dichiara
            // NON verificata: stesso esito generico, senza dire quale dei tre
            // (niente enumerazione, niente dati dell'IdP in pagina, #122).
            return app(RedirectToLoginAction::class)->execute('auth.login-failed');
        }
        if (! app(IsUserAllowedAction::class)->execute($oauthUser, $provider)) {
            UserNotAllowed::dispatch($oauthUser);

            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }

        $socialiteUser = app(RetrieveSocialiteUserAction::class)->execute($provider, $oauthUser);
        if ($socialiteUser) {
            return app(LoginUserAction::class)->execute($socialiteUser);
        }
        if (! app(IsRegistrationEnabledAction::class)->execute()) {
            RegistrationNotEnabled::dispatch($provider, $oauthUser);

            return app(RedirectToLoginAction::class)->execute('auth.registration-not-enabled');
        }

        $userClass = XotData::make()->getUserClass();
        /** @var UserContract|null $user */
        $user = $userClass::query()->firstWhere(['email' => $oauthUser->getEmail()]);
        $socialiteUser = $user !== null
            ? app(RegisterSocialiteUserAction::class)->execute($provider, $oauthUser, $user)
            : app(RegisterOauthUserAction::class)->execute($provider, $oauthUser);
        $socialiteUserObj = $socialiteUser->user;
        if ($socialiteUserObj === null || ! $socialiteUserObj->canAccessSocialite()) {
            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }
        /** @var UserContract|null $authUser */
        $authUser = Auth::user();
        if ($authUser !== null && method_exists($authUser, 'canAccessSocialite') && ! $authUser->canAccessSocialite()) {
            return redirect()->route(Auth::check() ? 'filament.user.pages.dashboard' : 'filament.user.auth.login');
        }

        return app(LoginUserAction::class)->execute($socialiteUser);
    }

    /**
     * L'aggancio all'account locale avviene per email (INV-7 del contratto):
     * serve un'email presente e non dichiarata falsa dal provider. Il claim
     * `email_verified` assente non blocca (Entra ID di un tenant gestore puo'
     * non emetterlo: la fiducia e' nel tenant concordato, #84); un `false`
     * esplicito si', perche' altrimenti chi registra quell'email presso un
     * provider permissivo entra nell'account locale altrui.
     */
    private function hasUsableEmail(SocialiteUserContract $oauthUser): bool
    {
        $email = $oauthUser->getEmail();
        if (! is_string($email) || trim($email) === '') {
            return false;
        }

        if (method_exists($oauthUser, 'getRaw')) {
            $raw = $oauthUser->getRaw();
            $verified = is_array($raw) ? ($raw['email_verified'] ?? null) : null;
            if ($verified === false || $verified === 0 || $verified === '0' || $verified === 'false') {
                return false;
            }
        }

        return true;
    }
}
