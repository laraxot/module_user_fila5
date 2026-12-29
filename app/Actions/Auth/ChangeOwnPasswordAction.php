<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Salva la password scelta dall'utente e annuncia `PasswordReset`: `PasswordResetListener` chiude token, "ricordami" e altre
 * sessioni, e toglie il codice temporaneo. Una pagina che salvava da se' dimenticava uno di questi passi (#1310).
 *
 * La password arriva in chiaro e si cifra una volta sola, qui.
 */
final class ChangeOwnPasswordAction
{
    use QueueableAction;

    public function execute(Model&Authenticatable $user, string $password): void
    {
        $user->forceFill([
            'password' => Hash::make($password),
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));
    }
}
