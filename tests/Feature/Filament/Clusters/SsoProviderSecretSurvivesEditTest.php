<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource\Pages\EditSsoProvider;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Il segreto non arriva al browser, quindi in modifica il campo e' vuoto. Salvare cosi' lo cancellava: bastava cambiare il nome
 * visualizzato per rompere l'accesso SSO di tutti.
 */
beforeEach(function (): void {
    Gate::before(static fn (): bool => true);
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
    $this->actingAs(UserFactory::new()->createOne());
});

it('salvando altri campi il segreto resta quello di prima', function (): void {
    $provider = SsoProviderFactory::new()->createOne([
        'type' => 'oidc',
        'client_secret' => 'segreto-salvato',
    ]);

    Livewire::test(EditSsoProvider::class, ['record' => $provider->getKey()])
        ->assertDontSee('segreto-salvato')
        ->fillForm(['display_name' => 'Nome nuovo'])
        ->call('save')
        ->assertHasNoFormErrors();

    $provider->refresh();

    expect($provider->display_name)->toBe('Nome nuovo')
        ->and($provider->client_secret)->toBe('segreto-salvato');
});

it('un segreto scritto nel campo sostituisce quello di prima', function (): void {
    $provider = SsoProviderFactory::new()->createOne([
        'type' => 'oidc',
        'client_secret' => 'segreto-salvato',
    ]);

    Livewire::test(EditSsoProvider::class, ['record' => $provider->getKey()])
        ->fillForm(['client_secret' => 'segreto-nuovo'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($provider->refresh()->client_secret)->toBe('segreto-nuovo');
});
