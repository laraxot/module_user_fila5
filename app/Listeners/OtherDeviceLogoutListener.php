<?php

declare(strict_types=1);

namespace Modules\User\Listeners;

use Illuminate\Auth\Events\OtherDeviceLogout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Modules\User\Actions\Activity\AuthenticationLogQueryAction;
use Modules\User\Actions\Activity\GetCurrentLoginLogAction;
use Modules\User\Contracts\HasAuthentications;
use Modules\User\Contracts\UserContract;

class OtherDeviceLogoutListener
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Chiude nel registro gli altri accessi ancora aperti dell'utente. Resta aperto solo quello della sessione
     * da cui parte la richiesta ({@see GetCurrentLoginLogAction}).
     */
    public function handle(OtherDeviceLogout $event): void
    {
        // Identità = UserContract; capability log = HasAuthentications (+ Model per Eloquent).
        if (! $event->user instanceof UserContract
            || ! $event->user instanceof Model
            || ! $event->user instanceof HasAuthentications) {
            return;
        }

        $current = app(GetCurrentLoginLogAction::class)->execute($event->user, $this->request);

        app(AuthenticationLogQueryAction::class)->execute($event->user)
            ->where('login_successful', true)
            ->whereNull('logout_at')
            ->when($current !== null, static fn (Builder $query): Builder => $query->whereKeyNot($current?->getKey()))
            ->update([
                'cleared_by_user' => true,
                'logout_at' => now(),
            ]);
    }
}
