<?php

declare(strict_types=1);

namespace Modules\User\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chiude la registrazione pubblica quando `auth.registration_enabled` è false: la pagina non esiste (404).
 * Senza la chiave (o con un valore diverso da false) la registrazione resta aperta, come prima.
 */
class EnsureRegistrationEnabled
{
    /**
     * @param  \Closure(Request):Response  $next
     */
    public function handle(Request $request, \Closure $next): Response
    {
        abort_if(Config::get('auth.registration_enabled') === false, 404);

        return $next($request);
    }
}
