<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Contracts\Auth\Authenticatable;
use Spatie\QueueableAction\QueueableAction;

/**
 * Segna in sessione che l'utente si e' appena autenticato (accesso o conferma). Il segno e' legato all'utente: chi
 * entra dopo di lui sullo stesso browser non lo eredita.
 */
final class RecordIdentityConfirmationAction
{
    use QueueableAction;

    public const string SESSION_KEY = 'user.identity_confirmed';

    public function execute(Authenticatable $user): void
    {
        session()->put(self::SESSION_KEY, ['user' => self::identifier($user), 'at' => now()->getTimestamp()]);
    }

    public static function forget(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public static function identifier(Authenticatable $user): string
    {
        $id = $user->getAuthIdentifier();

        return is_scalar($id) ? (string) $id : '';
    }
}
