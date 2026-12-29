<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasDefaultTenant;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Modules\User\Filament\Pages\Auth\ConfirmIdentity;
use Spatie\QueueableAction\QueueableAction;

/**
 * Nuova autenticazione prima di esportazioni e cambi di ruolo (discussione 605): se l'ultima e' piu' vecchia di
 * `user.reauthentication.valid_minutes`, ferma la richiesta e porta alla pagina di conferma, che poi torna qui.
 *
 * Il controllo sta sul server, dentro l'operazione: un popup lato browser si salterebbe. Senza utente (coda, console) o
 * senza sessione (API con token) non c'e' una sessione aperta da proteggere e non fa nulla.
 */
final class EnsureRecentIdentityConfirmationAction
{
    use QueueableAction;

    public function execute(): void
    {
        $user = Auth::user();
        if ($user === null || config('user.reauthentication.enabled') !== true || ! request()->hasSession() || self::isRecent($user)) {
            return;
        }

        $url = $this->confirmationUrl($user);
        // Nessuna pagina raggiungibile: si nega, non si lascia passare.
        abort_if($url === null, 403, (string) __('user::confirm_identity.required'));

        // Una `fetch()` seguirebbe il redirect e riceverebbe la pagina al posto dei dati: le si dice dove andare.
        if (request()->expectsJson() && ! request()->hasHeader('X-Livewire')) {
            redirect()->setIntendedUrl(url()->previous());
            throw new HttpResponseException(response()->json([
                'message' => (string) __('user::confirm_identity.required'),
                'confirm_url' => $url,
            ], 423));
        }

        // Non un'eccezione di autenticazione: la sessione resta valida, e Livewire segue il redirect.
        throw new HttpResponseException(redirect()->guest($url));
    }

    public static function isRecent(Authenticatable $user): bool
    {
        $confirmation = session()->get(RecordIdentityConfirmationAction::SESSION_KEY);
        if (! is_array($confirmation) || ($confirmation['user'] ?? null) !== RecordIdentityConfirmationAction::identifier($user)) {
            return false;
        }
        $at = $confirmation['at'] ?? null;
        $minutes = config('user.reauthentication.valid_minutes');
        $elapsed = is_int($at) ? now()->getTimestamp() - $at : -1;

        return is_int($minutes) && $elapsed >= 0 && $elapsed < $minutes * 60;
    }

    /**
     * Un file si puo' scaricare anche da un indirizzo fuori dai pannelli: li' il pannello predefinito puo' essere
     * chiuso a questo utente, quindi si prende il primo che lo fa entrare.
     */
    private function confirmationUrl(Authenticatable $user): ?string
    {
        foreach (array_filter([Filament::getCurrentPanel(), Filament::getDefaultPanel(), ...Filament::getPanels()]) as $panel) {
            if (! in_array(ConfirmIdentity::class, $panel->getPages(), true)
                || ($user instanceof FilamentUser && ! $user->canAccessPanel($panel))) {
                continue;
            }
            $parameters = [];
            if ($panel->hasTenancy()) {
                $tenant = $panel === Filament::getCurrentPanel() ? Filament::getTenant() : null;
                $tenant ??= $this->defaultTenant($user, $panel);
                if ($tenant === null) {
                    continue;
                }
                $parameters['tenant'] = $tenant;
            }

            return ConfirmIdentity::getUrl($parameters, panel: $panel->getId());
        }

        return null;
    }

    /** Come `Filament::getUserDefaultTenant()`, che pero' guarda solo il pannello corrente. */
    private function defaultTenant(Authenticatable $user, Panel $panel): ?Model
    {
        $tenant = $user instanceof HasDefaultTenant ? $user->getDefaultTenant($panel) : null;
        if ($tenant === null && $user instanceof HasTenants) {
            $tenant = Arr::first($user->getTenants($panel));
        }

        return $tenant instanceof Model ? $tenant : null;
    }
}
