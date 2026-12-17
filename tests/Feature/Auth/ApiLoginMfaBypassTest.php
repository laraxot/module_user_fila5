<?php

declare(strict_types=1);

use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * QA avversaria #84: il login API (email+password) emetteva un token Passport personale
 * senza secondo fattore. Per un utente con MFA attiva (o in un dominio dove la MFA e'
 * obbligatoria) la sola password non deve bastare: niente token, fail-closed.
 * Il token avrebbe aperto le rotte auth:api saltando la challenge del pannello.
 */

beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
});

test('api login does not issue a token to a user with mfa enrolled', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'mfa-api.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $response = $this->postJson('/api/user/login', [
        'email' => (string) $user->email,
        'password' => 'password123',
    ]);

    $response->assertForbidden();
    Assert::assertStringNotContainsString('token', (string) $response->getContent());
});

test('api login does not issue a token when mfa is required and not yet enrolled', function (): void {
    $xot = XotData::make();
    $previous = $xot->multi_factor_authentication;
    $xot->multi_factor_authentication = MultiFactorAuthenticationModeEnum::Required;

    try {
        $user = UserFactory::new()->createOne(['email' => 'mfa-req.'.uniqid().'@example.com']);

        $response = $this->postJson('/api/user/login', [
            'email' => (string) $user->email,
            'password' => 'password123',
        ]);

        $response->assertForbidden();
        Assert::assertStringNotContainsString('token', (string) $response->getContent());
    } finally {
        $xot->multi_factor_authentication = $previous;
        $prop = new ReflectionProperty(XotData::class, 'instance');
        $prop->setValue(null, $xot);
    }
});
