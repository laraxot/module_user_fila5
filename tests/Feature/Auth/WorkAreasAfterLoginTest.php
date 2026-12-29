<?php

declare(strict_types=1);

use Modules\User\Actions\Auth\GetUserWorkAreasAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

afterEach(fn () => setPublicTheme(false));

/*
 * Operatori, supervisori e lettori entravano da `/login` sul pannello principale, che li rifiuta con «credenziali
 * errate»; dal sito arrivavano su una pagina senza collegamenti al loro lavoro (#1315).
 */
it('gives each role a link to the panel it can enter', function (string $role): void {
    $user = UserFactory::new()->createOne(['email_verified_at' => now()]);
    $user->assignRole(Role::findOrCreate($role, 'web'));

    expect(app(GetUserWorkAreasAction::class)->execute($user))->toBe([
        url('/quaeris/admin') => 'Area di lavoro Quaeris',
    ]);

    $this->actingAs($user)->get('/it/dashboard')->assertOk()->assertSee(url('/quaeris/admin'), false);
})->with([
    'quaeris::operator',
    'quaeris::supervisor',
    'quaeris::reader',
]);

it('gives the super-admin one link, to the main panel', function (): void {
    $user = UserFactory::new()->createOne();
    $user->assignRole(Role::findOrCreate('super-admin', 'web'));

    expect(app(GetUserWorkAreasAction::class)->execute($user))->toBe([url('/admin') => 'Area di lavoro']);
});

it('gives no work area to a user without roles', function (): void {
    expect(app(GetUserWorkAreasAction::class)->execute(UserFactory::new()->createOne()))->toBe([]);
});

it('sends /login to the site login page where the site has one', function (): void {
    setPublicTheme(true);
    $this->get('/login')->assertRedirect(url('/it/auth/login'));

    setPublicTheme(false);
    $this->get('/login')->assertRedirect(url('/admin/login'));
});
