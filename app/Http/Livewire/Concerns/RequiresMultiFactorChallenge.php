<?php

declare(strict_types=1);

namespace Modules\User\Http\Livewire\Concerns;

use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

/**
 * Componente che non lavora in una sessione aperta con la sola password, se l'utente ha un secondo fattore (#1310).
 *
 * Livewire riapplica agli invii solo i middleware della rotta, e Folio ha una rotta sola senza middleware propri: il
 * controllo sulla pagina non copre le azioni. `boot` gira all'apertura e a ogni invio.
 *
 * Chi non ha ancora un fattore passa: chi avesse la sua password potrebbe comunque registrarne uno, e bloccarlo qui
 * chiuderebbe il profilo a chi non entra nel pannello dove si registra.
 */
trait RequiresMultiFactorChallenge
{
    public function bootRequiresMultiFactorChallenge(): void
    {
        $user = Auth::user();
        if ($user === null || ! EnsureMultiFactorChallengePassedMiddleware::isChallengeDue($user)) {
            return;
        }

        $loginUrl = EnsureMultiFactorChallengePassedMiddleware::closeUnverifiedSession(app(Session::class));

        // Non AuthenticationException: lanciata durante la resa della pagina Blade la avvolge in un errore 500.
        throw new HttpResponseException(redirect()->guest($loginUrl ?? url('/')));
    }
}
