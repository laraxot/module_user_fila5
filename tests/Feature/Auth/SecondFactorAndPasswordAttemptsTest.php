<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use Modules\User\Actions\Auth\ConfirmCurrentPasswordAction;
use Modules\User\Actions\Auth\GetPostLoginUrlAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Enums\AuthThrottleScope;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Filament\Widgets\PasswordExpiredWidget;
use Modules\User\Models\BaseUser;
use Modules\User\Models\OauthToken;
use Modules\User\Tests\Support\DatabaseSessionRevocationFixture;
use Modules\User\Tests\TestCase;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

uses(TestCase::class);

/*
 * #1310: due revisioni indipendenti hanno trovato pagine del front office dove bastava la password (senza il secondo
 * fattore attivo) o dove si poteva provare la password attuale senza limite. Un test per ogni difetto.
 */
const PASSWORD_ATTUALE = 'Attuale-Sintetica-1!';
const PASSWORD_NUOVA = 'Nuova-Sintetica-2!';

/** @param array<string, mixed> $attributes */
function signedInUser(array $attributes = []): BaseUser
{
    $user = UserFactory::new()->createOne([
        'email_verified_at' => now(),
        'password' => PASSWORD_ATTUALE,
        ...$attributes,
    ]);
    test()->actingAs($user);

    return $user;
}

/** In prova il dominio ha il secondo fattore spento: qui il pannello lo offre e l'utente lo ha attivato. */
function enrollSecondFactor(BaseUser $user): void
{
    app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute(Filament::getDefaultPanel(), MultiFactorAuthenticationModeEnum::Required);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
}

test('the profile does not open in a session that skipped the second factor', function (): void {
    $user = signedInUser();
    enrollSecondFactor($user);

    $response = $this->withoutVite()->get('/it/profile/edit');

    $response->assertRedirect();
    expect($response->headers->get('Location'))->toContain('login')
        ->and(auth()->check())->toBeFalse();
});

test('no profile action runs in a session that skipped the second factor', function (string $action): void {
    $user = signedInUser();
    enrollSecondFactor($user);
    EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerified($user);
    $form = Volt::test('profile.edit');
    $form->set('first_name', 'Ada');
    $form->set('last_name', 'Prova');
    $form->set('email', 'rubata-'.uniqid().'@example.test');
    $form->set('email_password', PASSWORD_ATTUALE);
    $form->set('current_password', PASSWORD_ATTUALE);
    $form->set('password', PASSWORD_NUOVA);
    $form->set('password_confirmation', PASSWORD_NUOVA);
    $form->set('delete_password', PASSWORD_ATTUALE);
    $email = $user->email;

    EnsureMultiFactorChallengePassedMiddleware::forgetSessionVerification();
    try {
        $form->call($action);
    } catch (Throwable) {
        // La risposta e' un rinvio al login, non un aggiornamento del componente: conta lo stato dell'account.
    }

    $after = $user->newQuery()->withoutGlobalScopes()->whereKey($user->getKey())->first();
    expect($after?->email)->toBe($email)
        ->and($after?->deleted_at)->toBeNull()
        ->and(Hash::check(PASSWORD_ATTUALE, (string) $after?->password))->toBeTrue()
        ->and(auth()->check())->toBeFalse();
})->with(['updateProfile', 'updatePassword', 'deleteAccount']);

test('with the second factor passed the owner changes the password', function (): void {
    $user = signedInUser();
    enrollSecondFactor($user);
    EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerified($user);

    $form = Volt::test('profile.edit');
    $form->set('current_password', PASSWORD_ATTUALE);
    $form->set('password', PASSWORD_NUOVA);
    $form->set('password_confirmation', PASSWORD_NUOVA);
    $form->call('updatePassword');

    $form->assertHasNoErrors();
    expect(Hash::check(PASSWORD_NUOVA, (string) $user->refresh()->password))->toBeTrue();
});

test('typing in the confirmation page does not tell whether the password is right', function (): void {
    signedInUser();

    Volt::test('user.auth.password.confirm')->set('password', 'errata')->assertHasNoErrors();
});

test('wrong attempts count together on every page', function (): void {
    signedInUser();
    $confirm = Volt::test('user.auth.password.confirm');
    foreach (range(1, ConfirmCurrentPasswordAction::MAX_ATTEMPTS) as $attempt) {
        $confirm->set('password', 'errata-'.$attempt)->call('confirm');
    }

    $profile = Volt::test('profile.edit');
    $profile->set('delete_password', PASSWORD_ATTUALE);
    $profile->call('deleteAccount');

    $profile->assertHasErrors('delete_password');
    expect(auth()->check())->toBeTrue();
});

test('an empty field does not use up an attempt', function (): void {
    signedInUser();
    $confirm = Volt::test('user.auth.password.confirm');
    for ($attempt = 0; $attempt <= ConfirmCurrentPasswordAction::MAX_ATTEMPTS; $attempt++) {
        $confirm->set('password', '')->call('confirm')->assertHasErrors('password');
    }

    $confirm->set('password', PASSWORD_ATTUALE)->call('confirm')->assertHasNoErrors();
});

test('the profile does not reveal which addresses have an account before the password', function (): void {
    $other = UserFactory::new()->createOne();
    signedInUser();
    $form = Volt::test('profile.edit');
    $form->set('first_name', 'Ada');
    $form->set('last_name', 'Prova');
    $form->set('email', $other->email);
    $form->set('email_password', 'errata');
    $form->call('updateProfile');

    $form->assertHasErrors('email_password');
    $form->assertHasNoErrors('email');
});

test('choosing a new password ends the temporary one', function (): void {
    $user = signedInUser(['is_otp' => true, 'otp_expires_at' => now()->subHour(), 'password_expires_at' => null]);

    event(new PasswordReset($user));

    $user->refresh();
    expect((bool) $user->is_otp)->toBeFalse()
        ->and($user->otp_expires_at)->toBeNull()
        ->and($user->password_expires_at?->getTimestamp())->toBeGreaterThan(now()->getTimestamp());
});

test('an expired password can be replaced from the front office, and other accesses are closed', function (): void {
    $user = signedInUser();
    $user->forceFill(['password_expires_at' => now()->subDay(), 'updated_at' => now()->subDay()])->saveQuietly();
    Event::fake([PasswordReset::class]);

    $form = Livewire::test(PasswordExpiredWidget::class);
    $form->set('data.current_password', PASSWORD_ATTUALE);
    $form->set('data.password', PASSWORD_NUOVA);
    $form->set('data.password_confirmation', PASSWORD_NUOVA);
    $form->call('resetPassword');

    $form->assertHasNoErrors();
    $user->refresh();
    expect(Hash::check(PASSWORD_NUOVA, (string) $user->password))->toBeTrue()
        ->and($user->password_expires_at?->getTimestamp())->toBeGreaterThan(now()->getTimestamp());
    Event::assertDispatched(PasswordReset::class);
});

test('the expired password page refuses the same password and counts the attempts', function (): void {
    $user = signedInUser();
    $form = Livewire::test(PasswordExpiredWidget::class);
    $form->set('data.current_password', PASSWORD_ATTUALE);
    $form->set('data.password', PASSWORD_ATTUALE);
    $form->set('data.password_confirmation', PASSWORD_ATTUALE);
    $form->call('resetPassword')->assertHasErrors('data.password');

    $form->set('data.password', PASSWORD_NUOVA);
    $form->set('data.password_confirmation', PASSWORD_NUOVA);
    foreach (range(1, ConfirmCurrentPasswordAction::MAX_ATTEMPTS) as $attempt) {
        $form->set('data.current_password', 'errata-'.$attempt)->call('resetPassword');
    }
    $form->set('data.current_password', PASSWORD_ATTUALE)->call('resetPassword')->assertHasErrors('data.current_password');

    expect(Hash::check(PASSWORD_ATTUALE, (string) $user->refresh()->password))->toBeTrue();
});

test('the expired password page has its title in the language of the page', function (): void {
    skipUnlessView('pub_theme::components.layouts.main');
    signedInUser();
    $title = trans('user::password_expired.title', [], 'en');

    $this->withoutVite()->get('/en/errors/password-expired')->assertOk()->assertSee('<title>'.$title, false);
});

test('the account delete address asks for the password', function (): void {
    $user = signedInUser();
    // SecurityMiddleware controlla il token CSRF anche nei test.
    $this->withSession(['_token' => 'csrf-sintetico']);
    $body = ['_token' => 'csrf-sintetico', 'confirm' => 'cancella'];

    $this->post('/it/account/delete', $body)->assertSessionHasErrors('current_password');
    $this->post('/it/account/delete', [...$body, 'current_password' => 'errata'])->assertSessionHasErrors('current_password');

    expect($user->refresh()->deleted_at)->toBeNull();

    $this->post('/it/account/delete', [...$body, 'current_password' => PASSWORD_ATTUALE])->assertRedirect('/it');

    expect($user->refresh()->deleted_at)->not->toBeNull();
});

test('the verification mail cannot be sent without a limit', function (): void {
    Notification::fake();
    $user = signedInUser(['email_verified_at' => null]);
    $page = Volt::test('user.auth.verify');
    $limit = AuthThrottleScope::VerifyEmail->maxPerEmail();
    for ($attempt = 0; $attempt <= $limit; $attempt++) {
        $page->call('resend');
    }

    $page->assertHasErrors('resend');
    Notification::assertSentToTimes($user, VerifyEmail::class, $limit);
});

test('after the confirmation of the address the user lands where the login leads', function (): void {
    $user = signedInUser(['email_verified_at' => null]);
    $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
        'id' => $user->getKey(),
        'hash' => sha1((string) $user->email),
    ]);

    $this->get($url)->assertRedirect(app(GetPostLoginUrlAction::class)->execute());
});

test('a repeated email parameter does not break the reset page', function (): void {
    $this->withoutVite()->get('/it/auth/password/un-token?email[]=1')->assertOk();
});

/**
 * Il profilo dei pannelli (`Auth\EditProfile`): `MyProfilePage` rimanda li' e non ha piu' moduli suoi.
 *
 * @return Testable<EditProfile>
 */
function panelProfile(): Testable
{
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));

    return Livewire::test(EditProfile::class);
}

test('in the panel a new address asks for the current password and must be confirmed again', function (): void {
    Notification::fake();
    $user = signedInUser();
    $email = 'pannello-'.uniqid().'@example.test';
    $page = panelProfile();
    $page->set('data.email', $email);
    $page->call('save')->assertHasErrors('data.currentPassword');
    $page->set('data.currentPassword', 'errata');
    $page->call('save')->assertHasErrors('data.currentPassword');
    expect($user->refresh()->email)->not->toBe($email);

    $page->set('data.currentPassword', PASSWORD_ATTUALE);
    $page->call('save')->assertHasNoErrors();

    $user->refresh();
    expect($user->email)->toBe($email)->and($user->email_verified_at)->toBeNull();
});

test('in the panel a new password asks for the current one', function (string $current): void {
    $user = signedInUser();
    $page = panelProfile();
    $page->set('data.password', PASSWORD_NUOVA);
    $page->set('data.passwordConfirmation', PASSWORD_NUOVA);
    $page->set('data.currentPassword', $current);
    $page->call('save')->assertHasErrors('data.currentPassword');

    expect(Hash::check(PASSWORD_ATTUALE, (string) $user->refresh()->password))->toBeTrue();
})->with(['missing' => '', 'wrong' => 'errata']);

test('in the panel a new password closes the other accesses', function (): void {
    $user = signedInUser();
    $other = UserFactory::new()->createOne();
    $tokenId = Str::random(80);
    OauthToken::query()->forceCreate([
        'id' => $tokenId,
        'user_id' => $user->getKey(),
        'client_id' => (string) Str::uuid(),
        'name' => 'test',
        'scopes' => [],
        'revoked' => false,
        'expires_at' => now()->addDay(),
    ]);
    $page = panelProfile();
    $page->set('data.password', PASSWORD_NUOVA);
    $page->set('data.passwordConfirmation', PASSWORD_NUOVA);
    $page->set('data.currentPassword', PASSWORD_ATTUALE);

    // Resta la sessione di chi ha cambiato la password, cade l'altra sua; quelle degli altri non si toccano.
    DatabaseSessionRevocationFixture::assertRemainingAfter(
        $user,
        $other,
        static function () use ($page): void {
            $page->call('save')->assertHasNoErrors();
        },
        [
            DatabaseSessionRevocationFixture::CURRENT,
            DatabaseSessionRevocationFixture::OTHER,
            DatabaseSessionRevocationFixture::ANONYMOUS,
        ],
    );

    expect(Hash::check(PASSWORD_NUOVA, (string) $user->refresh()->password))->toBeTrue()
        ->and((bool) OauthToken::query()->findOrFail($tokenId)->revoked)->toBeTrue();
});

test('attempts used up on the front office are used up in the panel too', function (): void {
    $user = signedInUser();
    $confirm = Volt::test('user.auth.password.confirm');
    foreach (range(1, ConfirmCurrentPasswordAction::MAX_ATTEMPTS) as $attempt) {
        $confirm->set('password', 'errata-'.$attempt)->call('confirm');
    }

    $page = panelProfile();
    $page->set('data.password', PASSWORD_NUOVA);
    $page->set('data.passwordConfirmation', PASSWORD_NUOVA);
    $page->set('data.currentPassword', PASSWORD_ATTUALE);
    $page->call('save')->assertHasErrors('data.currentPassword');

    expect(Hash::check(PASSWORD_ATTUALE, (string) $user->refresh()->password))->toBeTrue();
});

test('the panel profile does not reveal which addresses have an account before the password', function (): void {
    $other = UserFactory::new()->createOne();
    signedInUser();
    $page = panelProfile();
    $page->set('data.email', $other->email);
    $page->set('data.currentPassword', 'errata');
    $page->call('save');

    $page->assertHasErrors('data.currentPassword');
    $page->assertHasNoErrors('data.email');
});

test('in the panel the name changes without the password', function (): void {
    $user = signedInUser();
    panelProfile()->set('data.name', 'Ada Prova')->call('save')->assertHasNoErrors();

    expect($user->refresh()->name)->toBe('Ada Prova');
});

test('the panel counts the wrong attempts made on the other pages', function (): void {
    $user = signedInUser();
    $confirm = Volt::test('user.auth.password.confirm');
    foreach (range(1, ConfirmCurrentPasswordAction::MAX_ATTEMPTS) as $attempt) {
        $confirm->set('password', 'errata-'.$attempt)->call('confirm');
    }

    $page = Livewire::test(EditProfile::class);
    $page->set('data.email', 'pannello-'.uniqid().'@example.test');
    $page->set('data.currentPassword', PASSWORD_ATTUALE);
    $page->call('save')->assertHasErrors('data.currentPassword');

    expect($user->refresh()->email)->not->toStartWith('pannello-');
});
