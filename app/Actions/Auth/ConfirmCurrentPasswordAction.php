<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Spatie\QueueableAction\QueueableAction;

/**
 * Chiede la password attuale all'utente in sessione, con un solo contatore di tentativi per tutte le pagine (#1310).
 *
 * Il `throttle` di una pagina Folio frena l'apertura, non l'invio Livewire; un contatore per pagina ne regalava
 * altri cinque a ogni pagina. Un campo lasciato vuoto non consuma tentativi.
 */
final class ConfirmCurrentPasswordAction
{
    use QueueableAction;

    public const int MAX_ATTEMPTS = 5;

    /**
     * @param  string  $field  campo su cui mostrare l'errore, anche annidato (`data.current_password`)
     *
     * @throws ValidationException
     */
    public function execute(Authenticatable $user, string $password, string $field): void
    {
        $identifier = $user->getAuthIdentifier();
        $key = 'current-password:'.(is_scalar($identifier) ? (string) $identifier : '');
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            throw ValidationException::withMessages([
                $field => __('user::throttle.auth_form.retry.message', ['seconds' => RateLimiter::availableIn($key)]),
            ]);
        }

        if ($password !== '') {
            RateLimiter::increment($key);
        }

        // La regola `current_password` legge l'utente dalla guardia: deve essere lo stesso di cui si contano i tentativi.
        abort_unless(Auth::id() === $identifier, 403);
        Validator::make(
            Arr::undot([$field => $password]),
            [$field => ['required', 'current_password']],
            [],
            [$field => 'password'],
        )->validate();

        RateLimiter::clear($key);
    }
}
