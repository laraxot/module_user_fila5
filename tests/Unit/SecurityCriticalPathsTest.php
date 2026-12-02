<?php

declare(strict_types=1);
use Filament\Panel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Modules\User\Models\BaseUser;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('admin panel requires admin or super-admin role', function (): void {
    $user = new class extends BaseUser
    {
        public bool $superAdmin = false;

        public bool $hasAdminRole = false;

        public function isSuperAdmin(): bool
        {
            return $this->superAdmin;
        }

        public function isModuleAdmin(): bool
        {
            return false;
        }

        /**
         * @param  array<int, string>|Collection<int, string>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return $this->hasAdminRole;
        }
    };

    $panel = app(Panel::class)->id('admin');

    Assert::assertFalse($user->canAccessPanel($panel));

    $user->hasAdminRole = true;
    Assert::assertTrue($user->canAccessPanel($panel));
});

test('admin panel lets in module admins without global admin role', function (): void {
    $user = new class extends BaseUser
    {
        public bool $moduleAdmin = false;

        /**
         * @param  array<int, string>|Collection<int, string>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return false;
        }

        public function isModuleAdmin(): bool
        {
            return $this->moduleAdmin;
        }
    };

    $panel = app(Panel::class)->id('admin');

    Assert::assertFalse($user->canAccessPanel($panel));

    $user->moduleAdmin = true;
    Assert::assertTrue($user->canAccessPanel($panel));
});

test('expired password cannot access an admin panel', function (): void {
    $user = new class extends BaseUser
    {
        /** @param array<int, string>|Collection<int, string> $roles */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return true;
        }

        public function isModuleAdmin(): bool
        {
            return false;
        }
    };

    $user->password_expires_at = now()->subSecond();

    Assert::assertFalse($user->canAccessPanel(app(Panel::class)->id('admin')));
});

test('deactivated account cannot access an admin panel even with an admin role', function (): void {
    $user = new class extends BaseUser
    {
        /** @param array<int, string>|Collection<int, string> $roles */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return true;
        }

        public function isModuleAdmin(): bool
        {
            return false;
        }
    };

    $user->is_active = false;

    Assert::assertFalse($user->canAccessPanel(app(Panel::class)->id('admin')));
});

test('password mutator hashes long passphrases instead of storing plaintext', function (): void {
    $user = new class extends BaseUser {};
    $longPassphrase = 'this-is-a-very-long-passphrase-that-exceeds-thirty-two-characters';

    $user->password = $longPassphrase;

    $storedPassword = $user->getAttributes()['password'];
    Assert::assertTrue(Hash::check($longPassphrase, is_string($storedPassword) ? $storedPassword : ''));
});
