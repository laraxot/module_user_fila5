<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\AuthenticationLog;
use Spatie\QueueableAction\QueueableAction;

/**
 * La query del registro accessi di **un** autenticabile: i suoi login, nient'altro.
 *
 * E' l'unica Action che costruisce questa query. Fino al 2026-12-15 ne esistevano tre, con lo
 * stesso corpo in tre namespace diversi (`Auth\GetAuthenticationLogQueryAction`,
 * `Authentication\GetAuthenticationLogQueryForAuthenticatableAction`): nessuna leggeva piu' del
 * dovuto, ma la prossima restrizione ne avrebbe toccata una sola e le altre due sarebbero
 * rimaste indietro in silenzio — che e' come `ScopesToSurveyTenant` di Quaeris e' nato
 * (module_quaeris_fila5#178). Resta questa perche' sta accanto a
 * `ScopeAuthenticationLogsToViewerAction`, l'altra Action che interroga lo stesso registro.
 *
 * Non confonderle: qui il filtro e' «questo autenticabile», li' e' «cosa puo' vedere chi
 * guarda». Chi mostra il registro a un utente vuole la seconda.
 *
 * @see docs/contracts/authentication-log-query-action.md
 *
 * @contract docs/contracts/authentication-log-query-action.md
 */
final class AuthenticationLogQueryAction
{
    use QueueableAction;

    /** @phpstan-return Builder<AuthenticationLog> */
    public function execute(Model $authenticatable): Builder
    {
        return AuthenticationLog::query()
            ->where('authenticatable_type', $authenticatable->getMorphClass())
            ->where('authenticatable_id', $authenticatable->getKey());
    }
}
