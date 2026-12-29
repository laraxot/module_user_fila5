<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\QueueableAction\QueueableAction;

/**
 * Reinvia la mail di verifica indirizzo, senza verificare nulla (DCP-285, D-04).
 *
 * Un indirizzo gia' verificato non riceve nulla. L'evento `Verified` non si lancia qui: dice che l'indirizzo E' STATO verificato,
 * e lo emettono solo i controller che controllano id e hash prima di `markEmailAsVerified()`.
 *
 * Tetto di 6 invii al minuto per indirizzo, valido per ogni chiamante; un modulo pubblico consuma anche un posto con
 * `ConsumeAuthSubmissionSlotAction`, che conta per IP.
 *
 * @see docs/contracts/auth.md
 *
 * @contract docs/contracts/auth.md
 */
class ResendEmailVerificationAction
{
    use QueueableAction;

    /**
     * @return bool true se la notifica e' stata inviata, false se l'indirizzo era gia' verificato
     */
    public function execute(MustVerifyEmail $user): bool
    {
        if ($user->hasVerifiedEmail()) {
            return false;
        }

        // Story 6030: il throttle della pagina non copre le chiamate Livewire, il tetto sta qui.
        // sha256 e non sha1: la chiave non deve esporre l'indirizzo in chiaro in cache, e sha1 e' vietata dalla regola arch security.
        $key = 'verify-email:'.hash('sha256', $user->getEmailForVerification());
        abort_if(RateLimiter::tooManyAttempts($key, 6), 429);
        RateLimiter::increment($key, 60);

        $user->sendEmailVerificationNotification();

        return true;
    }
}
