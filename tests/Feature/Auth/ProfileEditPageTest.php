<?php

declare(strict_types=1);

use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use Livewire\Volt\Volt;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Enums\AuthThrottleScope;
use Modules\User\Models\BaseUser;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Il profilo rispondeva con testi tecnici in inglese e l'eliminazione usava il percorso fisico, non quello GDPR (#1293).
 */
function profileUser(): BaseUser
{
    $user = UserFactory::new()->createOne(['email_verified_at' => now(), 'password' => 'Attuale-Sintetica-1!']);
    test()->actingAs($user);

    return $user;
}

test('the owner updates the profile and a new address must be confirmed again', function (): void {
    $user = profileUser();
    $email = 'cambiata-'.uniqid().'@example.test';
    $form = Volt::test('profile.edit');
    $form->set('first_name', 'Ada');
    $form->set('last_name', 'Prova');
    $form->set('email', $email);
    $form->call('updateProfile');
    $form->assertHasErrors('email_password');

    $form->set('email_password', 'Attuale-Sintetica-1!');
    $form->call('updateProfile');
    $form->assertHasNoErrors();

    $user->refresh();
    expect($user->first_name)->toBe('Ada')
        ->and($user->email)->toBe($email)
        ->and($user->email_verified_at)->toBeNull();
});

test('an address that differs only by capital letters stays confirmed', function (): void {
    $user = profileUser();
    $user->forceFill(['email' => 'Ada.'.uniqid().'@Example.test'])->save();
    $form = Volt::test('profile.edit');
    $form->set('first_name', 'Ada');
    $form->set('last_name', 'Prova');
    $form->call('updateProfile');
    $form->assertHasNoErrors();

    $user->refresh();
    expect($user->email_verified_at)->not->toBeNull();
});

test('the address of another account is refused', function (): void {
    $other = UserFactory::new()->createOne();
    profileUser();
    $form = Volt::test('profile.edit');
    $form->set('first_name', 'Ada');
    $form->set('last_name', 'Prova');
    $form->set('email', $other->email);
    $form->set('email_password', 'Attuale-Sintetica-1!');
    $form->call('updateProfile');

    $form->assertHasErrors('email');
});

test('trying addresses of other accounts is limited, so the profile cannot list who has one', function (): void {
    Notification::fake();
    profileUser();
    $form = Volt::test('profile.edit');
    $form->set('first_name', 'Ada');
    $form->set('last_name', 'Prova');
    foreach (range(1, AuthThrottleScope::ChangeEmail->maxPerEmail()) as $attempt) {
        $form->set('email', UserFactory::new()->createOne(['email' => 'presa-'.$attempt.'-'.uniqid().'@example.test'])->email);
        $form->set('email_password', 'Attuale-Sintetica-1!');
        $form->call('updateProfile');
        $form->assertHasErrors(['email' => 'unique']);
    }
    // Un indirizzo libero ora non passa: i tentativi su quelli presi hanno consumato il freno.
    $form->set('email', 'libera-'.uniqid().'@example.test');
    $form->set('email_password', 'Attuale-Sintetica-1!');
    $form->call('updateProfile');

    $form->assertHasErrors('email');
    Notification::assertNothingSent();
});

test('when the confirmation mail fails the profile says the address is saved', function (): void {
    Exceptions::fake();
    $user = profileUser();
    $email = 'cambiata-'.uniqid().'@example.test';
    $this->mock(Dispatcher::class)->shouldReceive('send')->andThrow(new RuntimeException('smtp'));
    $form = Volt::test('profile.edit');
    $form->set('first_name', 'Ada');
    $form->set('last_name', 'Prova');
    $form->set('email', $email);
    $form->set('email_password', 'Attuale-Sintetica-1!');
    $form->call('updateProfile');

    $form->assertHasNoErrors();
    $form->assertSee(__('user::profile_edit.outcomes.email_changed_send_failed'));
    expect($user->refresh()->email)->toBe($email)->and($user->first_name)->toBe('Ada');
    Exceptions::assertReported(RuntimeException::class);
});

test('moving the account back and forth cannot flood somebody else with confirmation emails', function (): void {
    $user = profileUser();
    $victim = 'altrui-'.uniqid().'@example.test';
    $own = (string) $user->email;
    $form = Volt::test('profile.edit');
    $form->set('first_name', 'Ada');
    $form->set('last_name', 'Prova');
    foreach ([$victim, $own, $victim, $own] as $email) {
        $form->set('email', $email)->set('email_password', 'Attuale-Sintetica-1!')->call('updateProfile')->assertHasNoErrors();
    }
    // Il quinto cambio e' l'ultimo consentito nella finestra.
    $form->set('email', $own.'.it')->set('email_password', 'Attuale-Sintetica-1!')->call('updateProfile')->assertHasNoErrors();
    $form->set('email', $victim)->set('email_password', 'Attuale-Sintetica-1!')->call('updateProfile')->assertHasErrors('email');

    expect($user->refresh()->email)->toBe($own.'.it');
});

test('a wrong password neither changes the password nor deletes the account', function (): void {
    $user = profileUser();
    $before = $user->password;
    $form = Volt::test('profile.edit');
    $form->set('current_password', 'errata');
    $form->set('password', 'Nuova-Sintetica-2!');
    $form->set('password_confirmation', 'Nuova-Sintetica-2!');
    $form->call('updatePassword');
    $form->assertHasErrors('current_password');

    $form->set('delete_password', 'errata');
    $form->call('deleteAccount');
    $form->assertHasErrors('delete_password');

    $user->refresh();
    expect($user->password)->toBe($before)->and($user->deleted_at)->toBeNull();
});

test('deleting the account closes it and signs the owner out', function (): void {
    $user = profileUser();
    $form = Volt::test('profile.edit');
    $form->set('delete_password', 'Attuale-Sintetica-1!');
    $form->call('deleteAccount');
    $form->assertHasNoErrors();

    $user->refresh();
    expect($user->deleted_at)->not->toBeNull()->and(auth()->check())->toBeFalse();
});
