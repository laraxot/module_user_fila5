<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Panel;
use Modules\User\Models\BaseUser;
use Modules\User\Models\User;

test('user model supports Filament app authentication and recovery contracts', function (): void {
    expect(User::class)
        ->toImplement(HasAppAuthentication::class)
        ->toImplement(HasAppAuthenticationRecovery::class);
});

test('inactive users cannot access a panel', function (): void {
    $user = new class extends BaseUser
    {
        public function hasRole($roles, ?string $guard = null): bool
        {
            return true;
        }
    };

    $user->is_active = false;

    expect($user->canAccessPanel(app(Panel::class)->id('quaeris')))->toBeFalse();
});
