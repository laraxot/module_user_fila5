<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Mockery\MockInterface;
use Modules\User\Actions\Socialite\GetDomainAllowListAction;
use Modules\User\Actions\Socialite\IsUserAllowedAction;
use Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction;
use Modules\User\Database\Factories\RoleFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Issue #121 (REQ-03): la tabella sso_providers e' letta nel flusso di accesso.
 * Copre il percorso oggi non testato: GetDomainAllowListAction che unisce la config
 * alle whitelist di tabella, IsUserAllowedAction che rifiuta i domini fuori whitelist,
 * e SetDefaultRolesBySocialiteUserAction quando la mappa vive in tabella.
 * Non eseguire senza DB di test usa-e-getta (regola di progetto).
 */

uses(TestCase::class);

describe('Issue121 sso_providers table', function (): void {
    $getMockUser = static function (string $email): SocialiteUserContract {
        return configureMock(SocialiteUserContract::class, static function (MockInterface $mock) use ($email): void {
            $mock->allows([
                'getEmail' => $email,
                'getId' => uniqid(),
                'getName' => 'Test User',
            ]);
        });
    };

    beforeEach(function (): void {
        Config::set('socialite.domain_allowlist', []);
    });

    test('domain allowlist merges config and active provider whitelists', function (): void {
        Config::set('socialite.domain_allowlist', ['intra.example.com']);
        SsoProviderFactory::new()->createOne([
            'name' => 'google-test',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        $domains = app(GetDomainAllowListAction::class)->execute('google-test');

        Assert::assertContains('intra.example.com', $domains);
        Assert::assertContains('gestore.it', $domains);
    })->group('ISSUE-121-SSO-TABLE-1');

    test('user with domain outside provider whitelist is rejected', function () use ($getMockUser): void {
        SsoProviderFactory::new()->createOne([
            'name' => 'google-test',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        $allowed = app(IsUserAllowedAction::class)->execute($getMockUser('utente@esterno.example'), 'google-test');

        Assert::assertFalse($allowed);
    })->group('ISSUE-121-SSO-TABLE-2');

    test('user with domain inside provider whitelist is allowed', function () use ($getMockUser): void {
        SsoProviderFactory::new()->createOne([
            'name' => 'google-test',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        $allowed = app(IsUserAllowedAction::class)->execute($getMockUser('utente@gestore.it'), 'google-test');

        Assert::assertTrue($allowed);
    })->group('ISSUE-121-SSO-TABLE-3');

    test('role_mapping from table assigns the mapped role', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['gestore.it' => 'user'],
        ]);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('utente@gestore.it'));

        Assert::assertTrue($user->hasRole('user'));
    })->group('ISSUE-121-SSO-TABLE-4');

    test('unmapped group receives the documented minimum role, never admin roles of other domains', function () use ($getMockUser): void {
        $user = UserFactory::new()->createOne();
        RoleFactory::new()->createOne(['name' => 'user', 'guard_name' => 'web']);
        RoleFactory::new()->createOne(['name' => 'admin', 'guard_name' => 'web']);
        SsoProviderFactory::new()->createOne([
            'name' => 'google',
            'type' => 'oauth',
            'is_active' => true,
            'domain_whitelist' => ['gestore.it'],
            'role_mapping' => ['altro-dominio.it' => 'admin'],
        ]);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('google', $user, $getMockUser('utente@gestore.it'));

        Assert::assertTrue($user->hasRole('user'));
        Assert::assertFalse($user->hasRole('admin'));
    })->group('ISSUE-121-SSO-TABLE-5');
});
