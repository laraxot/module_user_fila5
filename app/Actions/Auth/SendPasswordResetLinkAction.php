<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Support\Facades\Password;
use Spatie\QueueableAction\QueueableAction;

/**
 * Manda il link per scegliere una nuova password, in coda: si lancia con `->onQueue()` (#1310).
 *
 * In coda va la richiesta intera, non la sola mail: per un indirizzo registrato il broker cifra e scrive anche il token, e
 * quel tempo in piu' nella risposta direbbe chi ha un account. Cosi' la pagina fa lo stesso lavoro per ogni indirizzo.
 * Il token nasce qui: non resta in chiaro nella tabella dei job e la sua scadenza parte quando la mail parte.
 *
 * @see docs/architettura/engineering/worker-coda.md
 */
final class SendPasswordResetLinkAction
{
    use QueueableAction;

    public int $tries = 3;

    /** Sotto il `retry_after` (90) della connessione `database`. */
    public int $timeout = 60;

    /**
     * Attese sopra `auth.passwords.users.throttle` (60 s): prima, il broker troverebbe il token del tentativo fallito e
     * non manderebbe niente, senza errore.
     *
     * @var non-empty-list<int>
     */
    public array $backoff = [70, 140];

    /**
     * @param  string  $locale  lingua della pagina: il worker partirebbe da quella predefinita
     */
    public function execute(string $email, string $locale): void
    {
        $previousLocale = app()->getLocale();
        app()->setLocale($locale);

        try {
            Password::sendResetLink(['email' => $email]);
        } finally {
            app()->setLocale($previousLocale);
        }
    }
}
