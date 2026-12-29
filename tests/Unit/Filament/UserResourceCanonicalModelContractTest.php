<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Modules\User\Models\BaseUser;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;

use function Safe\class_implements;
use function Safe\class_parents;
use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Il model utente canonico e' quello di config auth (modulo principale),
 * fratello di Modules\User\Models\User sotto BaseUser: non una sua
 * sottoclasse. Le closure delle azioni/colonne di UserResource che tipizzavano
 * la classe concreta del modulo esplodevano in TypeError sull'elenco utenti
 * (reset 2FA, colonna stato 2FA, invio OTP). Contratto UserContract, con
 * restringimento esplicito dove serve l'interfaccia MFA di Filament.
 */
test('entrambi i modelli utente implementano UserContract tramite BaseUser', function (): void {
    // Il modello lo sceglie la configurazione: si prova quello, non un nome scritto qui.
    $canonical = config()->string('auth.providers.users.model');

    foreach ([$canonical, User::class] as $modelClass) {
        expect(class_implements($modelClass))->toContain(UserContract::class, HasAppAuthentication::class)
            ->and(class_parents($modelClass))->toContain(BaseUser::class);
    }

    expect(class_parents($canonical))->not->toContain(User::class);
});

test('azioni e colonne UserResource non tipizzano la classe concreta del modulo', function (): void {
    $files = [
        'app/Filament/Resources/UserResource/Actions/ResetTwoFactorAction.php',
        'app/Filament/Resources/UserResource/Actions/SendOtpAction.php',
        'app/Filament/Resources/UserResource/Tables/BaseUsersTable.php',
        'app/Filament/Resources/UserResource/RelationManagers/SocialiteUsersRelationManager.php',
    ];

    foreach ($files as $file) {
        $source = file_get_contents(__DIR__.'/../../../'.$file);

        expect($source)->not->toContain('(User $record')
            ->and($source)->not->toContain('instanceof User)');
    }
});
