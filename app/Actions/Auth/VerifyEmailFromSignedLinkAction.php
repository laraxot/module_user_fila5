<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\QueueableAction\QueueableAction;

/**
 * Rotta `verification.verify` (PRD-02): segna l'indirizzo come verificato dopo i controlli su utente, id e hash.
 *
 * `id` e `hash` si leggono per nome dalla rotta: il dispatcher passa i parametri scalari per posizione, e un prefisso
 * `{lang}` li sposterebbe (`$id` riceverebbe la lingua).
 */
class VerifyEmailFromSignedLinkAction
{
    use QueueableAction;

    public function execute(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user instanceof MustVerifyEmail || ! $user instanceof Model) {
            throw new AuthorizationException;
        }

        $id = $request->route('id');
        $hash = $request->route('hash');
        if (! \is_string($id) || ! \is_string($hash)) {
            throw new AuthorizationException;
        }

        $userId = $user->getAuthIdentifier();
        if (! \is_scalar($userId) || ! hash_equals((string) $userId, $id)) {
            throw new AuthorizationException;
        }

        $checkedEmail = $user->getEmailForVerification();
        if (! hash_equals(sha1($checkedEmail), $hash)) {
            throw new AuthorizationException;
        }

        if (! $user->hasVerifiedEmail()) {
            $this->markAsVerified($user, $checkedEmail);
        }

        // Senza una pagina "intended" ancora valida si va dove porta il login, che ogni sito configura: `/tickets/create`
        // esiste solo dove c'e' il modulo delle segnalazioni, altrove era un 404 dopo la conferma (#1310).
        return redirect()->intended(app(GetPostLoginUrlAction::class)->execute());
    }

    /**
     * Verifica solo l'indirizzo su cui e' stato controllato l'hash: se intanto l'utente lo ha cambiato, il link del vecchio
     * non deve confermare il nuovo.
     *
     * @throws AuthorizationException
     */
    private function markAsVerified(MustVerifyEmail&Model $user, string $checkedEmail): void
    {
        $marked = $user->newModelQuery()
            ->whereKey($user->getKey())
            ->where('email', $checkedEmail)
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => $user->freshTimestamp()]);
        $user->refresh();

        if ($marked > 0) {
            event(new Verified($user));

            return;
        }

        // Nessuna riga: o un'altra richiesta l'ha gia' verificato, e va bene, o l'indirizzo non e' piu' quello.
        if ($user->getEmailForVerification() !== $checkedEmail) {
            throw new AuthorizationException;
        }
    }
}
