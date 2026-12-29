<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Spatie\QueueableAction\QueueableAction;

/** Chiede il codice dell'app di autenticazione all'utente in sessione, con i tentativi contati come per la password. */
final class ConfirmSecondFactorCodeAction
{
    use QueueableAction;

    public static function provider(Authenticatable $user): ?AppAuthentication
    {
        foreach (Filament::getMultiFactorAuthenticationProviders() as $provider) {
            if ($provider instanceof AppAuthentication && $provider->isEnabled($user)) {
                return $provider;
            }
        }

        return null;
    }

    /** @throws ValidationException */
    public function execute(Authenticatable $user, string $code, string $field): void
    {
        abort_unless(Auth::id() === $user->getAuthIdentifier(), 403);
        $key = 'second-factor-code:'.RecordIdentityConfirmationAction::identifier($user);
        if (RateLimiter::tooManyAttempts($key, ConfirmCurrentPasswordAction::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages([
                $field => __('user::throttle.auth_form.retry.message', ['seconds' => RateLimiter::availableIn($key)]),
            ]);
        }
        RateLimiter::increment($key);

        // Un codice gia' usato non vale una seconda volta.
        if (self::provider($user)?->verifyCode($code, shouldPreventCodeReuse: true) !== true) {
            throw ValidationException::withMessages([$field => __('user::confirm_identity.errors.invalid_code')]);
        }

        RateLimiter::clear($key);
    }
}
