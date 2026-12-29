<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\MessageBag;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Widgets\Auth\LoginWidget;
use Modules\User\Tests\TestCase;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * Il freno del login provato con utenti veri: i valori sono quelli di
 * `Quaeris/docs/gara/politiche-sessione-e-password.md` (quaeris-tv/base_quaeris_fila5#390, #1310).
 */
const PASSWORD_GIUSTA = 'Giusta-Sintetica-1!';

beforeEach(function (): void {
    $this->freezeTime();
});

/** L'errore mostrato sul campo email, stringa vuota se l'accesso riesce. */
function loginError(string $email, string $password): string
{
    $widget = Livewire::test(LoginWidget::class);
    $widget->set('data.email', $email);
    $widget->set('data.password', $password);
    $widget->call('login');

    $errors = $widget->errors();
    Assert::isInstanceOf($errors, MessageBag::class);

    return $errors->first('data.email');
}

function failLogin(string $email, int $times): void
{
    for ($attempt = 0; $attempt < $times; $attempt++) {
        expect(loginError($email, 'sbagliata'))->toBe(__('user::login.actions.login.error'));
    }
}

function loginEmail(): string
{
    return UserFactory::new()->createOne(['email_verified_at' => now(), 'password' => PASSWORD_GIUSTA])->email;
}

test('after five wrong passwords even the right one waits a minute', function (): void {
    $email = loginEmail();
    failLogin($email, 5);

    expect(loginError($email, PASSWORD_GIUSTA))->toBe(__('user::login.actions.login.throttle', ['seconds' => 60]))
        ->and(Auth::guest())->toBeTrue();

    $this->travel(61)->seconds();

    expect(loginError($email, PASSWORD_GIUSTA))->toBe('')
        ->and(Auth::check())->toBeTrue();
});

test('a successful login clears the count of that address', function (): void {
    $email = loginEmail();
    failLogin($email, 4);
    expect(loginError($email, PASSWORD_GIUSTA))->toBe('');
    Auth::logout();

    failLogin($email, 4);

    expect(loginError($email, PASSWORD_GIUSTA))->toBe('')
        ->and(Auth::check())->toBeTrue();
});

test('twenty wrong passwords on different addresses stop the whole IP', function (): void {
    $email = loginEmail();
    for ($address = 1; $address <= 20; $address++) {
        failLogin('spray.'.$address.'@example.test', 1);
    }

    expect(loginError($email, PASSWORD_GIUSTA))->toBe(__('user::login.actions.login.throttle', ['seconds' => 60]))
        ->and(Auth::guest())->toBeTrue();
});
