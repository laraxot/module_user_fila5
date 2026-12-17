<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\User\Models\BaseUser;
use Spatie\QueueableAction\QueueableAction;

/**
 * Azzera il secondo fattore (app di autenticazione e codici di recupero) di un utente che ha
 * perso il telefono e non ha piu' i codici. Al login successivo l'MFA obbligatoria gli chiede di
 * configurarlo di nuovo prima di entrare.
 *
 * Procedura, con la verifica dell'identita' che deve precederla:
 * `Modules/Quaeris/docs/gara/gestione-account.md` (module_quaeris_fila5#118, REQ-02).
 *
 * Il reset chiude anche gli accessi gia' concessi (token Passport e
 * refresh, cookie "ricordami", sessioni su database): senza, il telefono
 * perso o una sessione rubata restavano un ingresso `auth:api` senza
 * secondo fattore anche dopo la recovery (quinto giro #84). Revoca prima
 * dell'azzeramento: se la revoca fallisce il fattore resta e si riprova.
 */
class ResetAppAuthenticationAction
{
    use QueueableAction;

    public function execute(HasAppAuthentication&HasAppAuthenticationRecovery $user): void
    {
        if ($user instanceof BaseUser) {
            app(RevokeUserAccessAction::class)->execute($user);
            $this->deleteDatabaseSessions($user);
        }

        $user->saveAppAuthenticationSecret(null);
        $user->saveAppAuthenticationRecoveryCodes(null);
    }

    /**
     * Sessioni web aperte su altri dispositivi: con driver `database` si
     * cancellano le righe dell'utente; con altri driver non c'e' un
     * indice per utente e restano revoca token e rotazione "ricordami".
     */
    private function deleteDatabaseSessions(BaseUser $user): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        $table = config('session.table', 'sessions');
        if (! is_string($table) || $table === '' || ! Schema::hasTable($table) || ! Schema::hasColumn($table, 'user_id')) {
            return;
        }

        $connection = config('session.connection');
        DB::connection(is_string($connection) ? $connection : null)->table($table)
            ->where('user_id', $user->getKey())
            ->delete();
    }
}
