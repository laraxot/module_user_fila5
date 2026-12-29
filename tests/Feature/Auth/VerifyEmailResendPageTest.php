<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Volt\Volt;
use Modules\User\Actions\Auth\ConfirmCurrentPasswordAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Enums\AuthThrottleScope;
use Modules\User\Models\BaseUser;
use Modules\User\Tests\TestCase;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;

uses(TestCase::class);

/*
 * DCP-285 (D-04): `resend()` della pagina `pages/auth/verify.blade.php` (Folio, raggiungibile da un utente autenticato) aveva due difetti.
 * `redirect('/')` senza `return`: per un indirizzo gia' verificato l'esecuzione proseguiva e rimandava comunque la notifica.
 * `event(new Verified)` dopo un semplice reinvio: l'evento dice che l'indirizzo e' stato verificato, e qui non lo e'.
 * Nessuna nuova rotta: la rotta `verification.verify` e il flusso di verifica sono DEC-11 del titolare.
 */

it('only redirects an already verified user and sends nothing', function (): void {
    Notification::fake();
    Event::fake([Verified::class]);
    $user = UserFactory::new()->createOne(['email_verified_at' => now()]);

    // dove si torna (home o home della lingua) lo decide il tema
    Volt::actingAs($user)->test('user.auth.verify')->call('resend')->assertRedirect();

    Notification::assertNothingSent();
    Event::assertNotDispatched(Verified::class);
});

it('sends one verification notification to an unverified user without announcing a verification', function (): void {
    Notification::fake();
    Event::fake([Verified::class]);
    $user = UserFactory::new()->createOne(['email_verified_at' => null]);

    Volt::actingAs($user)->test('user.auth.verify')->call('resend')->assertDispatched('resent');

    Notification::assertSentToTimes($user, VerifyEmail::class, 1);
    Event::assertNotDispatched(Verified::class);
});

it('opens the page as often as needed but stops the fourth email in a row', function (): void {
    Notification::fake();
    $user = UserFactory::new()->createOne(['email_verified_at' => null]);

    $page = Volt::actingAs($user)->test('user.auth.verify');
    $page->call('resend')->call('resend')->call('resend')->assertHasNoErrors();
    $page->call('resend')->assertHasErrors('resend');

    Notification::assertSentToTimes($user, VerifyEmail::class, 3);
    $source = Safe\file_get_contents(module_path('User', 'resources/views/pages/auth/verify.blade.php'));
    expect($source)->not->toContain("'throttle:");
});

/*
 * #1310: chi ha scritto male l'indirizzo non riceve la mail e non puo' aprire il profilo, che chiede un indirizzo
 * verificato. Lo corregge da questa pagina, con la password attuale.
 */
const VERIFY_PAGE_PASSWORD = 'Attuale-Sintetica-1!';

function unverifiedUser(): BaseUser
{
    return UserFactory::new()->createOne(['email_verified_at' => null, 'password' => VERIFY_PAGE_PASSWORD]);
}

/** @return Testable<Component> */
function correctAddress(BaseUser $user, string $email, string $password = VERIFY_PAGE_PASSWORD): Testable
{
    $page = Volt::actingAs($user)->test('user.auth.verify');
    $page->set('new_email', $email);
    $page->set('email_password', $password);

    return $page->call('changeEmail');
}

it('corrects a mistyped address and sends the verification there', function (): void {
    Notification::fake();
    $user = unverifiedUser();
    $email = 'corretto-'.uniqid().'@example.test';

    $page = correctAddress($user, ' '.strtoupper($email).' ');
    $page->assertHasNoErrors();
    $page->assertSet('email_password', '');
    $page->assertSee(__('user::auth_pages.verify.change_email.done'));
    $page->assertSee($email);

    expect($user->refresh()->email)->toBe($email)->and($user->hasVerifiedEmail())->toBeFalse();
    Notification::assertSentToTimes($user, VerifyEmail::class, 1);
});

it('does not change the address without the current password', function (string $password): void {
    Notification::fake();
    $user = unverifiedUser();
    $before = $user->email;

    correctAddress($user, 'altro-'.uniqid().'@example.test', $password)->assertHasErrors('email_password');

    expect($user->refresh()->email)->toBe($before);
    Notification::assertNothingSent();
})->with(['missing' => '', 'wrong' => 'errata']);

it('says that an address is taken only after the right password', function (): void {
    Notification::fake();
    $taken = (string) UserFactory::new()->createOne()->email;
    $user = unverifiedUser();

    $page = correctAddress($user, $taken, 'errata');
    $page->assertHasErrors('email_password');
    $page->assertHasNoErrors('new_email');
    correctAddress($user, $taken)->assertHasErrors('new_email');

    Notification::assertNothingSent();
});

it('counts wrong passwords and mails to new addresses', function (): void {
    Notification::fake();
    $user = unverifiedUser();
    foreach (range(1, ConfirmCurrentPasswordAction::MAX_ATTEMPTS) as $attempt) {
        correctAddress($user, 'altro@example.test', 'errata-'.$attempt);
    }
    correctAddress($user, 'altro@example.test')->assertHasErrors('email_password');

    // Indirizzi sempre diversi: ogni utente si ferma sul suo limite, il terzo su quello dell'IP comune.
    $perUser = AuthThrottleScope::ChangeEmail->maxPerEmail();
    foreach ([unverifiedUser(), unverifiedUser()] as $other) {
        foreach (range(1, $perUser) as $attempt) {
            correctAddress($other, 'casella-'.$attempt.'-'.uniqid().'@example.test')->assertHasNoErrors();
        }
        correctAddress($other, 'casella-'.uniqid().'@example.test')->assertHasErrors('new_email');
        Notification::assertSentToTimes($other, VerifyEmail::class, $perUser);
    }
    expect(2 * $perUser)->toBe(AuthThrottleScope::MAX_PER_IP);
    correctAddress(unverifiedUser(), 'casella-'.uniqid().'@example.test')->assertHasErrors('new_email');
});

it('does not let somebody else block the resend by typing the owner address', function (): void {
    Notification::fake();
    $owner = unverifiedUser();
    $stranger = unverifiedUser();
    for ($attempt = 0; $attempt < AuthThrottleScope::VerifyEmail->maxPerEmail(); $attempt++) {
        correctAddress($stranger, (string) $owner->email)->assertHasErrors(['new_email' => 'unique']);
    }

    Volt::actingAs($owner)->test('user.auth.verify')->call('resend')->assertHasNoErrors();

    Notification::assertSentToTimes($owner, VerifyEmail::class, 1);
});

it('does not move a verification that arrived in the meantime onto the new address', function (): void {
    Notification::fake();
    $user = unverifiedUser();
    $before = (string) $user->email;
    // Un'altra richiesta apre il link del vecchio indirizzo: il modello in sessione resta con `email_verified_at` nullo.
    $user->newModelQuery()->whereKey($user->getKey())->update(['email_verified_at' => now()]);

    correctAddress($user, 'altro-'.uniqid().'@example.test')->assertHasErrors('new_email');

    $stored = $user->newModelQuery()->whereKey($user->getKey())->firstOrFail();
    expect($stored->getAttribute('email'))->toBe($before)->and($stored->getAttribute('email_verified_at'))->not->toBeNull();
    Notification::assertNothingSent();
});

it('says that the address is corrected when the mail cannot be sent', function (): void {
    Exceptions::fake();
    $user = unverifiedUser();
    $email = 'corretto-'.uniqid().'@example.test';
    $this->mock(Dispatcher::class)->shouldReceive('send')->andThrow(new RuntimeException('smtp'));

    $page = correctAddress($user, $email);
    $page->assertHasNoErrors();
    $page->assertSee(__('user::auth_pages.verify.change_email.send_failed'));
    $page->assertDontSee(__('user::auth_pages.verify.change_email.done'));

    expect($user->refresh()->email)->toBe($email)->and($user->hasVerifiedEmail())->toBeFalse();
    Exceptions::assertReported(RuntimeException::class);
});

it('refuses the same address and a text that is not an address', function (string $email): void {
    Notification::fake();
    $user = unverifiedUser();

    correctAddress($user, $email === 'same' ? (string) $user->email : $email)->assertHasErrors('new_email');

    Notification::assertNothingSent();
})->with(['same', 'non-un-indirizzo', '']);

it('does not change the address of a verified user', function (): void {
    $user = UserFactory::new()->createOne(['email_verified_at' => now(), 'password' => VERIFY_PAGE_PASSWORD]);
    $before = $user->email;

    correctAddress($user, 'altro-'.uniqid().'@example.test')->assertRedirect();

    expect($user->refresh()->email)->toBe($before);
});

it('does not open in a session that skipped the second factor', function (): void {
    $user = unverifiedUser();
    app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute(Filament::getDefaultPanel(), MultiFactorAuthenticationModeEnum::Required);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $response = $this->withoutVite()->actingAs($user)->get('/it/auth/verify');

    $response->assertRedirect();
    expect($response->headers->get('Location'))->toContain('login')->and(auth()->check())->toBeFalse();
});

it('shows the correction with labels and an outcome region', function (): void {
    app()->setLocale('it');
    $html = Volt::actingAs(unverifiedUser())->test('user.auth.verify')->html();

    expect($html)->toContain('<label for="new_email"')
        ->toContain('<label for="email_password"')
        ->toContain('role="status"')
        ->toContain('autocomplete="current-password"')
        ->not->toContain('user::auth_pages');
});
