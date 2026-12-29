<?php

declare(strict_types=1);

namespace Modules\User\Tests\Feature;

use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\OtherDeviceLogout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\User\Actions\Activity\GetCurrentLoginLogAction;
use Modules\User\Listeners\LogoutListener;
use Modules\User\Listeners\OtherDeviceLogoutListener;
use Modules\User\Models\AuthenticationLog;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Registro accessi: l'uscita chiude la riga dell'accesso, non ne aggiunge una che sembra un accesso fallito (#1314).
 */
function logoutLogRequest(string $ip, string $userAgent): Request
{
    return Request::create('/logout', 'POST', server: ['REMOTE_ADDR' => $ip, 'HTTP_USER_AGENT' => $userAgent]);
}

/**
 * @param  array<string, mixed>  $attributes
 */
function logoutLogRow(User $user, array $attributes): AuthenticationLog
{
    return $user->authentications()->create([
        'ip_address' => '192.0.2.10',
        'user_agent' => 'Firefox',
        'login_at' => now()->subHour(),
        'login_successful' => true,
        ...$attributes,
    ]);
}

test('il logout chiude l accesso piu recente dello stesso dispositivo', function (): void {
    $user = User::factory()->create();
    $older = logoutLogRow($user, ['login_at' => now()->subDay()]);
    $current = logoutLogRow($user, []);
    $otherDevice = logoutLogRow($user, ['ip_address' => '192.0.2.99', 'login_at' => now()->subMinute()]);
    $failed = logoutLogRow($user, ['login_successful' => false, 'login_at' => now()->subMinute()]);

    (new LogoutListener(logoutLogRequest('192.0.2.10', 'Firefox')))->handle(new Logout('web', $user));

    Assert::assertSame(4, $user->authentications()->count());
    Assert::assertNotNull($current->refresh()->logout_at);
    Assert::assertTrue($current->login_successful);
    Assert::assertNull($older->refresh()->logout_at);
    Assert::assertNull($otherDevice->refresh()->logout_at);
    Assert::assertNull($failed->refresh()->logout_at);
});

test('senza un accesso da chiudere resta una riga di uscita che non sembra un accesso fallito', function (): void {
    $user = User::factory()->create();

    (new LogoutListener(logoutLogRequest('192.0.2.10', 'Firefox')))->handle(new Logout('web', $user));

    $row = $user->authentications()->sole();
    Assert::assertNull($row->login_at);
    Assert::assertNotNull($row->logout_at);
    Assert::assertTrue($row->login_successful);
});

test('l uscita dagli altri dispositivi chiude gli altri accessi e lascia aperto il proprio', function (): void {
    $user = User::factory()->create();
    $stranger = User::factory()->create();
    $current = logoutLogRow($user, []);
    $phone = logoutLogRow($user, ['ip_address' => '192.0.2.99', 'user_agent' => 'Safari']);
    $failed = logoutLogRow($user, ['ip_address' => '192.0.2.99', 'login_successful' => false]);
    $strangerLogin = logoutLogRow($stranger, ['ip_address' => '192.0.2.99']);

    (new OtherDeviceLogoutListener(logoutLogRequest('192.0.2.10', 'Firefox')))->handle(new OtherDeviceLogout('web', $user));

    Assert::assertNull($current->refresh()->logout_at);
    Assert::assertNotNull($phone->refresh()->logout_at);
    Assert::assertTrue($phone->cleared_by_user);
    Assert::assertNull($failed->refresh()->logout_at);
    Assert::assertNull($strangerLogin->refresh()->logout_at);
});

test('due sessioni uguali: ogni logout chiude la propria, anche se l IP e cambiato', function (): void {
    $user = User::factory()->create();
    $mine = logoutLogRow($user, ['login_at' => now()->subHours(2)]);
    $twin = logoutLogRow($user, []);
    session()->put(GetCurrentLoginLogAction::SESSION_KEY, $mine->getKey());

    (new OtherDeviceLogoutListener(logoutLogRequest('198.51.100.7', 'Firefox')))->handle(new OtherDeviceLogout('web', $user));
    Assert::assertNull($mine->refresh()->logout_at);
    Assert::assertNotNull($twin->refresh()->logout_at);

    $twin->update(['logout_at' => null]);
    (new LogoutListener(logoutLogRequest('198.51.100.7', 'Firefox')))->handle(new Logout('web', $user));
    Assert::assertNotNull($mine->refresh()->logout_at);
    Assert::assertNull($twin->refresh()->logout_at);
    Assert::assertSame(2, $user->authentications()->count());
});

test('dal login vero al logout vero resta una sola riga, chiusa', function (): void {
    $user = User::factory()->create();
    $twin = logoutLogRow($user, ['ip_address' => '127.0.0.1', 'user_agent' => 'Symfony', 'login_at' => now()->addMinute()]);

    Auth::guard('web')->login($user);
    Auth::guard('web')->logout();

    $own = $user->authentications()->whereKeyNot($twin->getKey())->sole();
    Assert::assertNotNull($own->login_at);
    Assert::assertNotNull($own->logout_at);
    Assert::assertNull($twin->refresh()->logout_at);
});
