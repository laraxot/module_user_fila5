<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Livewire\Livewire;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Datas\PasswordData;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Tests\TestCase;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;

/*
 * Story User 0179: la pagina profilo separa i dati di accesso dalla verifica in due passaggi,
 * dice che e' facoltativa, e l'aiuto della password e' tradotto.
 */

uses(TestCase::class);

// La modalita' la decide il dominio, e quello di prova ha l'MFA spenta: qui si prova la modalita' facoltativa.
beforeEach(function (): void {
    app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute(userAdminPanel(), MultiFactorAuthenticationModeEnum::Optional);
});

test('l\'aiuto della password e\' in italiano e non ripete le regole', function (): void {
    app()->setLocale('it');

    expect((new PasswordData(min: 12))->getHelperText())
        ->toBe('Almeno 12 caratteri, con una lettera maiuscola e una minuscola, un numero, un carattere speciale. Non deve risultare compromessa in fughe di dati note.')
        ->and((new PasswordData(mixedCase: false, numbers: false, symbols: false, uncompromised: false))->getHelperText())
        ->toBe('Almeno 8 caratteri, con una lettera.')
        ->and((new PasswordData(mixedCase: false, letters: false, numbers: false, symbols: false, uncompromised: false))->getHelperText())
        ->toBe('Almeno 8 caratteri.');
});

test('il profilo ha la scheda account e la scheda della verifica in due passaggi', function (): void {
    app()->setLocale('it');
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
    $this->actingAs(UserFactory::new()->createOne(['email' => 'profilo.'.uniqid().'@example.com']));

    // Una chiave non tradotta tornerebbe uguale da tutte e due le parti: il confronto sarebbe sempre vero.
    $labels = [];
    foreach ([
        'filament-panels::auth/multi-factor/app/provider.management_schema.actions.label',
        'filament-panels::auth/multi-factor/app/provider.management_schema.actions.messages.disabled',
        'filament-panels::auth/multi-factor/app/actions/set-up.label',
    ] as $key) {
        $label = __($key);
        expect($label)->toBeString()->not->toBe($key);
        $labels[] = $label;
    }

    Livewire::test(EditProfile::class)
        ->assertSeeInOrder([
            'Account',
            'Nome, email e password con cui entri.',
            'Verifica in due passaggi',
            ...$labels,
        ]);
});
