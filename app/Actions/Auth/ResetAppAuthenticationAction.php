<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Spatie\QueueableAction\QueueableAction;

/**
 * Azzera il secondo fattore (app di autenticazione e codici di recupero) di un utente che ha
 * perso il telefono e non ha piu' i codici. Al login successivo l'MFA obbligatoria gli chiede di
 * configurarlo di nuovo prima di entrare.
 *
 * Procedura, con la verifica dell'identita' che deve precederla:
 * `Modules/Quaeris/docs/gara/gestione-account.md` (module_quaeris_fila5#118, REQ-02).
 */
class ResetAppAuthenticationAction
{
    use QueueableAction;

    public function execute(HasAppAuthentication&HasAppAuthenticationRecovery $user): void
    {
        $user->saveAppAuthenticationSecret(null);
        $user->saveAppAuthenticationRecoveryCodes(null);
    }
}
