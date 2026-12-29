<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Filament\Panel;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Filament\Pages\MyProfilePage;
use Modules\User\Tests\TestCase;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use Webmozart\Assert\Assert;

/*
 * Il pannello `admin` usa il profilo unico canonico `EditProfile` (/admin/profile),
 * come i pannelli modulo. Con l'MFA facoltativa del dominio (ADR Xot 0047) e' da qui
 * che ciascuno attiva o meno l'app di autenticazione. `MyProfilePage` resta solo
 * redirect dai vecchi link /admin/my-profile-page.
 *
 * @see Modules/User/docs/stories/0239-enrollment-2fa-amministratore.story.md
 */

uses(TestCase::class);

// La modalita' la decide il dominio, e quello di prova ha l'MFA spenta: qui si prova la modalita' facoltativa.
beforeEach(function (): void {
    $panel = Filament::getPanel('admin');
    Assert::isInstanceOf($panel, Panel::class);
    app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute($panel, MultiFactorAuthenticationModeEnum::Optional);
    Filament::setCurrentPanel($panel);
});

test('dal profilo l\'utente vede l\'app di autenticazione e puo\' attivarla', function (): void {
    app()->setLocale('it');
    $this->actingAs(UserFactory::new()->createOne(['email' => 'profilo-mfa.'.uniqid().'@example.com']));

    Livewire::test(EditProfile::class)
        ->assertSuccessful()
        ->assertSeeInOrder([
            (string) __('user::edit_profile.two_factor.heading'),
            (string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.label'),
            (string) __('filament-panels::auth/multi-factor/app/provider.management_schema.actions.messages.disabled'),
            (string) __('filament-panels::auth/multi-factor/app/actions/set-up.label'),
        ]);
});

test('un utente nuovo non ha l\'app di autenticazione attiva: la scelta resta sua', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'profilo-mfa.'.uniqid().'@example.com']);
    $this->actingAs($user);

    $provider = collect(Filament::getMultiFactorAuthenticationProviders())->first();
    Assert::isInstanceOf($provider, AppAuthentication::class);

    expect($provider->isEnabled($user))->toBeFalse();
});

test('il vecchio URL profilo reindirizza al profilo canonico', function (): void {
    $this->actingAs(UserFactory::new()->createOne(['email' => 'profilo-mfa.'.uniqid().'@example.com']));

    Livewire::test(MyProfilePage::class)
        ->assertRedirectContains('/admin/profile');
});
