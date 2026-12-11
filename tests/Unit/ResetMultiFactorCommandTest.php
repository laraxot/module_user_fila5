<?php

declare(strict_types=1);

use Illuminate\Testing\PendingCommand;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;
use Webmozart\Assert\Assert;

/*
 * Dispositivo perso senza codici di recupero (module_quaeris_fila5#118): il fornitore azzera il
 * secondo fattore e al login successivo l'utente lo configura di nuovo.
 */

uses(TestCase::class);

test('user:reset-mfa azzera app di autenticazione e codici di recupero', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'mfa.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
    $user->saveAppAuthenticationRecoveryCodes(['codice-uno', 'codice-due']);
    expect($user->refresh()->getAppAuthenticationSecret())->not->toBeNull();

    $command = $this->artisan('user:reset-mfa', ['--email' => mb_strtoupper((string) $user->email)]);
    Assert::isInstanceOf($command, PendingCommand::class);
    // run() subito: un PendingCommand tenuto in variabile parte solo quando viene distrutto,
    // cioe' dopo le asserzioni qui sotto.
    $command->assertSuccessful()->run();

    $user->refresh();
    expect($user->getAppAuthenticationSecret())->toBeNull()
        ->and($user->getAppAuthenticationRecoveryCodes())->toBeNull();
});

test('user:reset-mfa rifiuta un\'email sconosciuta o non valida', function (string $email): void {
    $command = $this->artisan('user:reset-mfa', ['--email' => $email]);
    Assert::isInstanceOf($command, PendingCommand::class);
    $command->assertFailed();
})->with(['nessuno@example.com', 'non-una-email']);
