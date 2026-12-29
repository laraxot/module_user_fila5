<?php

declare(strict_types=1);

namespace Modules\User\Listeners;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Actions\Auth\RevokeUserAccessAction;
use Modules\User\Datas\PasswordData;
use Modules\User\Enums\DatabaseSessionRevocation;
use Modules\Xot\Contracts\UserContract;

/**
 * Il reset della password chiude gli accessi gia' concessi
 * (laraxot/module_quaeris_fila5#84, #76, sesto giro).
 *
 * Il reset MFA lo faceva dal quinto giro, il reset password no: chi
 * recuperava l'account perche' la password era compromessa la cambiava,
 * ma un token Passport gia' emesso e le sessioni su database degli altri
 * dispositivi restavano ingressi validi, senza secondo fattore su
 * `auth:api`. La recovery non chiudeva l'attaccante fuori.
 *
 * L'evento `PasswordReset` e' emesso da tutti i flussi (pannello
 * Filament, widget, Volt, cambio password dal profilo): qui si revocano
 * token Passport, refresh e cookie "ricordami" (`RevokeUserAccessAction`,
 * la stessa di disattivazione/cancellazione/reset MFA) e si cancellano
 * le sessioni database dell'utente tranne quella corrente, che e' di chi
 * ha appena dimostrato il controllo dell'account.
 *
 * Controlla il contratto `UserContract`, non `BaseUser` (guardia `tests/Unit/Contracts/UserContractBoundaryTest.php`).
 *
 * @see Modules/User/docs/auth-security.md
 */
class PasswordResetListener
{
    /** @see Modules/User/docs/auth-security.md */
    public function handle(PasswordReset $event): void
    {
        $user = $event->user;
        if (! $user instanceof UserContract || ! $user instanceof Model) {
            return;
        }

        $this->endTemporaryPassword($user);
        app(RevokeUserAccessAction::class)->execute($user, DatabaseSessionRevocation::ExceptCurrent);
    }

    /**
     * Chi sceglie una password sua non ha piu' un codice temporaneo da sostituire (#1310). Senza, `PasswordExpiryMiddleware`
     * lo rimandava a «password scaduta», che chiede il codice ricevuto per email, ormai scaduto: nessuna via d'uscita.
     * La scadenza parte da qui, perche' con `is_otp` attivo `HasPasswordExpiry` non l'ha calcolata.
     */
    private function endTemporaryPassword(UserContract&Model $user): void
    {
        if (! (bool) $user->getAttribute('is_otp')) {
            return;
        }

        $user->forceFill([
            'is_otp' => false,
            'otp_expires_at' => null,
            'password_expires_at' => now()->addDays(PasswordData::make()->expires_in),
        ])->save();
    }
}
