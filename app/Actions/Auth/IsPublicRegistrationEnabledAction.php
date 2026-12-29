<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Support\Facades\Config;
use Spatie\QueueableAction\QueueableAction;

/**
 * Solo l'autoregistrazione pubblica: account creati dagli amministratori e SSO hanno regole proprie.
 * Chiusa se la chiave manca o non e' un booleano: un refuso in configurazione non deve aprire la raccolta di account.
 */
final class IsPublicRegistrationEnabledAction
{
    use QueueableAction;

    public function execute(): bool
    {
        return Config::get('auth.registration_enabled') === true;
    }
}
