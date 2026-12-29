<?php

declare(strict_types=1);

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Modules\User\Models\BaseUser;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;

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
    foreach ([\Modules\Quaeris\Models\User::class, \Modules\User\Models\User::class] as $modelClass) {
        $model = new $modelClass;

        expect($model)->toBeInstanceOf(UserContract::class)
            ->and($model)->toBeInstanceOf(BaseUser::class)
            ->and($model)->toBeInstanceOf(HasAppAuthentication::class);
    }

    expect(is_subclass_of(\Modules\Quaeris\Models\User::class, \Modules\User\Models\User::class))->toBeFalse();
});

test('azioni e colonne UserResource non tipizzano la classe concreta del modulo', function (): void {
    $files = [
        'app/Filament/Resources/UserResource/Actions/ResetTwoFactorAction.php',
        'app/Filament/Resources/UserResource/Actions/SendOtpAction.php',
        'app/Filament/Resources/UserResource/Tables/BaseUsersTable.php',
        'app/Filament/Resources/UserResource/RelationManagers/SocialiteUsersRelationManager.php',
    ];

    foreach ($files as $file) {
        $source = (string) file_get_contents(__DIR__.'/../../../'.$file);

        expect($source)->not->toContain('(User $record')
            ->and($source)->not->toContain('instanceof User)');
    }
});
