<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Mockery\MockInterface;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Http\Middleware\EnsureMultiFactorOnPassportInteractionMiddleware;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;

uses(TestCase::class);

/*
 * QA avversaria quarto giro #84: chiusi login API, export e cancellazione
 * account, restavano due ingressi token con la sola password/sessione.
 *
 * 1. Password grant Passport (`POST /oauth/token`, grant_type=password):
 *    `validateForPassportPasswordGrant()` controllava solo la password,
 *    quindi un privilegiato con MFA attiva (o dominio MFA required)
 *    otteneva un token auth:api senza secondo fattore.
 * 2. Rotte di interazione Passport (`oauth/authorize`, device,
 *    token/refresh transiente): solo `web`+`auth`, quindi una sessione
 *    con sola password o solo SSO approvava un client OAuth o si faceva
 *    emettere il token transiente saltando la challenge del pannello.
 */

beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
});

test('password grant rifiuta chi ha la MFA attiva anche con password giusta', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'mfa-grant.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    expect($user->validateForPassportPasswordGrant('password123'))->toBeFalse();
});

test('password grant rifiuta in dominio MFA required anche senza fattore', function (): void {
    $xot = XotData::make();
    $previous = $xot->multi_factor_authentication;
    $xot->multi_factor_authentication = MultiFactorAuthenticationModeEnum::Required;

    try {
        $user = UserFactory::new()->createOne(['email' => 'mfa-grant-req.'.uniqid().'@example.com']);

        expect($user->validateForPassportPasswordGrant('password123'))->toBeFalse();
    } finally {
        $xot->multi_factor_authentication = $previous;
        $prop = new ReflectionProperty(XotData::class, 'instance');
        $prop->setValue(null, $xot);
    }
});

test('password grant resta possibile senza MFA e fuori da dominio required', function (): void {
    $xot = XotData::make();
    $previous = $xot->multi_factor_authentication;
    $xot->multi_factor_authentication = MultiFactorAuthenticationModeEnum::Optional;

    try {
        $user = UserFactory::new()->createOne(['email' => 'mfa-grant-ok.'.uniqid().'@example.com']);

        expect($user->validateForPassportPasswordGrant('password123'))->toBeTrue()
            ->and($user->validateForPassportPasswordGrant('password-sbagliata'))->toBeFalse();
    } finally {
        $xot->multi_factor_authentication = $previous;
        $prop = new ReflectionProperty(XotData::class, 'instance');
        $prop->setValue(null, $xot);
    }
});

test('le rotte di interazione Passport stanno sotto la challenge MFA', function (string $name): void {
    $route = Route::getRoutes()->getByName($name);
    // gatherMiddleware non espande il gruppo `web`: il wrapper MFA sta li',
    // dopo StartSession, e agisce solo sui nomi rotta Passport di interazione.
    $webGroup = app('router')->getMiddlewareGroups()['web'] ?? [];

    expect($route)->not->toBeNull()
        ->and($route?->gatherMiddleware())->toContain('web')
        ->and($webGroup)->toContain(EnsureMultiFactorOnPassportInteractionMiddleware::class);
})->with([
    'passport.authorizations.authorize',
    'passport.authorizations.approve',
    'passport.device',
    'passport.device.authorizations.authorize',
    'passport.device.authorizations.approve',
    'passport.token.refresh',
]);

test('il wrapper delega alla challenge MFA solo sulle rotte Passport di interazione', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'mfa-device.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    /** @var StatefulGuard&MockInterface $guard */
    $guard = Mockery::mock(StatefulGuard::class);
    $guard->shouldReceive('user')->andReturn($user);
    $guard->shouldReceive('logout')->once();
    /** @var Panel&MockInterface $panel */
    $panel = Mockery::mock(Panel::class);
    $panel->shouldReceive('isMultiFactorAuthenticationRequired')->andReturn(true);
    $panel->shouldReceive('getSetUpRequiredMultiFactorAuthenticationUrl')->andReturn('/set-up-required');
    Filament::shouldReceive('auth')->andReturn($guard);
    Filament::shouldReceive('getMultiFactorAuthenticationProviders')->andReturn(['app' => AppAuthentication::make()]);
    Filament::shouldReceive('getUserScopedAuthIdentifier')->andReturn('chiave-di-prova');
    Filament::shouldReceive('getLoginUrl')->andReturn('/quaeris/admin/login');
    Filament::shouldReceive('getCurrentOrDefaultPanel')->andReturn($panel);

    $makeRequest = static function (string $routeName): Request {
        $request = Request::create('/oauth/device', 'GET');
        $request->setLaravelSession(app('session.store'));
        $route = new RoutingRoute('GET', 'oauth/device', []);
        $route->name($routeName);
        $request->setRouteResolver(static fn (): RoutingRoute => $route);

        return $request;
    };
    $wrapper = new EnsureMultiFactorOnPassportInteractionMiddleware;

    // Rotta non Passport: passa senza toccare la challenge.
    expect($wrapper->handle($makeRequest('home'), static fn (): Response => new Response('ok'))->getContent())->toBe('ok');

    // Rotta Passport con sessione non verificata e fattore attivo: chiusa.
    $thrown = null;
    try {
        $wrapper->handle($makeRequest('passport.device.authorizations.authorize'), static fn (): Response => new Response('approva'));
    } catch (AuthenticationException $e) {
        $thrown = $e;
    }
    expect($thrown)->toBeInstanceOf(AuthenticationException::class);
});
