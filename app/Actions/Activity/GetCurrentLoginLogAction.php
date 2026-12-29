<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Modules\User\Models\AuthenticationLog;
use Spatie\QueueableAction\QueueableAction;

/**
 * La riga del registro accessi con cui e' cominciata la sessione corrente.
 *
 * `LoginListener` ne segna l'id in sessione: IP e browser non bastano, perche' due sessioni dello stesso utente
 * dietro lo stesso NAT, o una finestra anonima, sono uguali. Si guardano solo per le sessioni aperte prima che
 * l'id venisse segnato.
 */
final class GetCurrentLoginLogAction
{
    use QueueableAction;

    public const string SESSION_KEY = 'user.authentication_log_id';

    public function execute(Model $authenticatable, Request $request): ?AuthenticationLog
    {
        // La query del registro riconosce tutte le forme del tipo (alias e FQCN); la relazione solo la corrente.
        $logins = app(AuthenticationLogQueryAction::class)->execute($authenticatable)
            ->where('login_successful', true)
            ->whereNotNull('login_at');

        $id = session()->get(self::SESSION_KEY);
        if (is_int($id) || is_string($id)) {
            return $logins->whereKey($id)->first();
        }

        return $logins
            ->where('ip_address', $request->ip())
            ->where('user_agent', $request->userAgent())
            ->whereNull('logout_at')
            ->latest('login_at')
            ->first();
    }
}
