<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Panel;
use Illuminate\Support\Collection;
use Modules\User\Models\BaseUser;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

test('user model supports Filament app authentication and recovery contracts', function (): void {
    expect(User::class)
        ->toImplement(HasAppAuthentication::class)
        ->toImplement(HasAppAuthenticationRecovery::class);
});

test('inactive users cannot access a panel', function (): void {
    $user = new class extends BaseUser
    {
        /**
         * @param  array<int, string>|Collection<int, string>  $roles
         */
        public function hasRole($roles, ?string $guard = null): bool
        {
            return true;
        }
    };

    $user->is_active = false;

    expect($user->canAccessPanel(app(Panel::class)->id('quaeris')))->toBeFalse();
});
