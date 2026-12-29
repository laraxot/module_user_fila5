<?php

declare(strict_types=1);
/**
 * @see https://github.com/rappasoft/laravel-authentication-log/blob/main/src/Listeners/LogoutListener.php
 */

namespace Modules\User\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\User\Actions\Activity\GetCurrentLoginLogAction;
use Modules\User\Actions\GetCurrentDeviceAction;
use Modules\User\Contracts\HasAuthentications;
use Modules\User\Contracts\UserContract;
use Modules\User\Models\AuthenticationLog;
use Modules\User\Models\DeviceUser;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

class LogoutListener
{
    protected Request $request;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Handle the event.
     */
    public function handle(Logout $event): void
    {
        EnsureMultiFactorChallengePassedMiddleware::forgetSessionVerification();

        try {
            // Verifica se l'utente esiste prima di procedere
            if (! $event->user) {
                Log::warning('Tentativo di logout per un utente non autenticato');

                return;
            }

            $device = app(GetCurrentDeviceAction::class)->execute();

            // Aggiorna il pivot solo se abbiamo sia l'utente che il device
            if ($device) {
                try {
                    $pivot = DeviceUser::firstOrCreate([
                        'user_id' => $event->user->getAuthIdentifier(),
                        'device_id' => $device->id,
                    ]);
                    $pivot->update(['logout_at' => now()]);
                } catch (\Exception $e) {
                    // Nei log va la classe, mai il messaggio: quello di una
                    // QueryException contiene i bindings interpolati (IP, user
                    // agent) e li copierebbe fuori dal registro ristretto per
                    // gestore e fuori dalla sua retention (#165, #49).
                    Log::error('Errore durante l\'aggiornamento del pivot device-user', [
                        'exception' => $e::class,
                        'user_id' => $event->user->getAuthIdentifier(),
                        'device_id' => $device->id,
                    ]);
                }
            }

            // Gestione delle autenticazioni
            if ($event->user instanceof Model && $event->user instanceof UserContract && $event->user instanceof HasAuthentications) {
                try {
                    $this->recordLogout($event->user);
                } catch (\Exception $e) {
                    Log::error('Errore durante la creazione del log di autenticazione', [
                        'exception' => $e::class,
                        'user_id' => $event->user->getAuthIdentifier(),
                    ]);
                }
            }

            // Log dell'evento
            Log::debug('Logout effettuato', [
                'user_id' => $event->user->getAuthIdentifier(),
                'device_id' => $device->id,
                'timestamp' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Errore durante il logout', [
                'exception' => $e::class,
                'user_id' => $event->user->getAuthIdentifier(),
            ]);
        }
    }

    /**
     * Il logout chiude la riga con cui e' cominciata la sessione ({@see GetCurrentLoginLogAction}).
     *
     * Se l'accesso non si trova (riga gia' cancellata dalla retention) resta comunque traccia dell'uscita in una
     * riga senza `login_at`. `login_successful` e' vero perche' esce solo chi era entrato: falso la farebbe leggere
     * come un accesso fallito.
     */
    private function recordLogout(Model&UserContract&HasAuthentications $user): void
    {
        $login = app(GetCurrentLoginLogAction::class)->execute($user, $this->request);
        session()->forget(GetCurrentLoginLogAction::SESSION_KEY);

        if ($login instanceof AuthenticationLog) {
            // Gia' chiusa da «esci dagli altri dispositivi»: vale la prima uscita.
            if ($login->logout_at === null) {
                $login->update(['logout_at' => now()]);
            }

            return;
        }

        $user->authentications()->create([
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
            'login_successful' => true,
            'logout_at' => now(),
        ]);
    }
}
