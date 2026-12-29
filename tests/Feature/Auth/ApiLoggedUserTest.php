<?php

declare(strict_types=1);

namespace Modules\User\Tests\Feature\Auth;

use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;

use function Pest\Laravel\getJson;

uses(TestCase::class);

/*
 * `GET /api/v2/user` con un token vero di Passport: `actingAs()` salterebbe proprio la guardia da provare.
 */
beforeEach(function (): void {
    TestCase::skipUnlessUserTable('oauth_clients');

    ensurePersonalAccessClient();
});

it('risponde 401 a chi non ha un token', function (): void {
    getJson('/api/v2/user')->assertUnauthorized();
});

it('restituisce i dati dell\'utente del token, senza segreti', function (): void {
    $user = UserFactory::new()->createOne([
        'email' => 'api-user-'.uniqid('', true).'@example.com',
        'email_verified_at' => now(),
        'is_active' => true,
    ]);
    $token = $user->createToken('prova')->accessToken;

    $response = getJson('/api/v2/user', ['Authorization' => 'Bearer '.$token]);

    $response->assertOk()->assertJsonPath('data.email', $user->email);
    $data = $response->json('data');
    expect($data)->toBeArray()
        ->and($data)->not->toHaveKeys(['password'])
        ->and($data)->not->toHaveKeys(['remember_token'])
        ->and($data)->not->toHaveKeys(['two_factor_secret'])
        ->and($data)->not->toHaveKeys(['app_authentication_secret']);
});
