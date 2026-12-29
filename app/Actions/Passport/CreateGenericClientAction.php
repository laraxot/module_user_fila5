<?php

declare(strict_types=1);

namespace Modules\User\Actions\Passport;

use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\ClientRepository;
use Modules\User\Models\OauthClient;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * Crea un client OAuth con `ClientRepository`, che scrive tipo di autorizzazione, indirizzi di ritorno e segreto.
 *
 * Il segreto in chiaro è in `plainSecret` solo sull'oggetto restituito: in tabella ne resta l'impronta.
 *
 * @contract docs/contracts/oauth-client-e-token.md
 */
class CreateGenericClientAction
{
    use QueueableAction;

    /**
     * Senza indirizzo di ritorno, e se non è di accesso personale o con password, il client usa le proprie credenziali.
     *
     * @param  string|list<string>  $redirect
     */
    public function execute(
        string $name,
        string|array $redirect,
        bool $personalAccess,
        bool $password,
        ?UserContract $user = null,
        ?string $provider = null,
    ): OauthClient {
        // Il client agira' come il proprietario: chi e' connesso lo intesta solo a chi puo' modificare. Console e job non hanno un utente.
        if ($user !== null && Auth::check()) {
            Gate::authorize('update', $user);
        }

        $clients = app(ClientRepository::class);
        $redirectUris = array_values(array_filter((array) $redirect, static fn (string $uri): bool => $uri !== ''));

        $client = match (true) {
            $personalAccess => $clients->createPersonalAccessGrantClient($name),
            $password => $clients->createPasswordGrantClient($name, confidential: true),
            $redirectUris !== [] => $clients->createAuthorizationCodeGrantClient($name, $redirectUris),
            default => $clients->createClientCredentialsGrantClient($name),
        };
        Assert::isInstanceOf($client, OauthClient::class);

        $client->provider = $provider ?? 'users';
        if ($user !== null) {
            Assert::isInstanceOf($user, AuthUser::class);
            // Le API riconoscono il proprietario, non il solo `user_id`.
            $client->owner()->associate($user);
            $client->user_id = $user->id;
        }
        $client->save();

        return $client;
    }
}
