<?php

declare(strict_types=1);

use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Mockery\MockInterface;
use Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Modules\User\Models\SsoProvider;
// `Modules\User\Models\Role` e non `Spatie\Permission\Models\Role`: solo il primo
// dichiara `$connection = 'user'` (Role.php:82), ed e' quello a cui punta
// `config/permission.php:32`, quindi quello che l'Action sotto test interroga.
// Con la classe di Spatie `Role::findOrCreate()` scriveva sulla connessione di
// difetto, dove la tabella non esiste: «Table 'quaeris_data_test.roles' doesn't
// exist», e i tre casi su `role_mapping` fallivano per questo e non per il codice.
use Modules\User\Tests\TestCase;

/*
 * module_quaeris_fila5#121 (REQ-03 della gara Viveracqua): `domain_whitelist` decide chi entra e
 * `role_mapping` assegna i ruoli, per il provider con cui l'utente e' arrivato.
 */

uses(TestCase::class);

function ssoOauthUser(string $email): SocialiteUserContract
{
    return configureMock(SocialiteUserContract::class, static function (MockInterface $mock) use ($email): void {
        $mock->allows(['getEmail' => $email, 'getName' => 'Ada Rossi', 'getId' => uniqid()]);
    });
}

/**
 * @param  array<int|string, string>|null  $whitelist
 * @param  array<int|string, string>|null  $mapping
 */
function ssoProvider(?array $whitelist, ?array $mapping): SsoProvider
{
    return SsoProvider::query()->forceCreate([
        'name' => 'microsoft',
        'display_name' => 'Microsoft Entra ID',
        'type' => 'microsoft',
        'is_active' => true,
        'domain_whitelist' => $whitelist,
        'role_mapping' => $mapping,
    ]);
}

describe('SsoProvider::isAllowedDomain', function (): void {
    test('whitelist vuota: ammette tutti', function (): void {
        $sso = new SsoProvider(['domain_whitelist' => []]);

        expect($sso->isAllowedDomain('ada@qualunque.example'))->toBeTrue();
    });

    test('lista di domini, senza distinzione di maiuscole', function (): void {
        $sso = new SsoProvider(['domain_whitelist' => ['acqua-spa.example']]);

        expect($sso->isAllowedDomain('ada@Acqua-SPA.example'))->toBeTrue()
            ->and($sso->isAllowedDomain('eva@altro.example'))->toBeFalse()
            ->and($sso->isAllowedDomain('senza-chiocciola'))->toBeFalse();
    });

    test('forma dominio => valore del KeyValue di Filament', function (): void {
        $sso = new SsoProvider(['domain_whitelist' => ['acqua-spa.example' => '1']]);

        expect($sso->isAllowedDomain('ada@acqua-spa.example'))->toBeTrue()
            ->and($sso->isAllowedDomain('eva@altro.example'))->toBeFalse();
    });
});

describe('ruoli da role_mapping', function (): void {
    beforeEach(function (): void {
        SsoProvider::query()->where('name', 'microsoft')->delete();
        foreach (['quaeris::admin', 'quaeris::operator', 'user'] as $role) {
            Role::findOrCreate($role, 'web');
        }
    });

    test('dominio mappato: riceve il ruolo del suo dominio', function (): void {
        ssoProvider(['acqua-spa.example', 'altro.example'], ['acqua-spa.example' => 'quaeris::operator', 'altro.example' => 'quaeris::admin']);
        $user = UserFactory::new()->createOne(['email' => 'ada.'.uniqid().'@acqua-spa.example']);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('microsoft', $user, ssoOauthUser((string) $user->email));

        expect($user->fresh()?->hasRole('quaeris::operator'))->toBeTrue()
            ->and($user->fresh()?->hasRole('quaeris::admin'))->toBeFalse();
    });

    test('dominio ammesso ma non mappato: ruolo minimo, mai i ruoli degli altri domini', function (): void {
        ssoProvider(['acqua-spa.example', 'terzo.example'], ['acqua-spa.example' => 'quaeris::admin']);
        $user = UserFactory::new()->createOne(['email' => 'eva.'.uniqid().'@terzo.example']);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('microsoft', $user, ssoOauthUser((string) $user->email));

        expect($user->fresh()?->hasRole('quaeris::admin'))->toBeFalse()
            ->and($user->fresh()?->hasRole('user'))->toBeTrue();
    });

    test('mappa scritta come elenco di ruoli: vale per tutti gli ammessi', function (): void {
        ssoProvider(['acqua-spa.example'], ['quaeris::operator']);
        $user = UserFactory::new()->createOne(['email' => 'bruno.'.uniqid().'@acqua-spa.example']);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('microsoft', $user, ssoOauthUser((string) $user->email));

        expect($user->fresh()?->hasRole('quaeris::operator'))->toBeTrue();
    });

    test('un wildcard nel mapping non assegna ruoli simili', function (): void {
        ssoProvider(['acqua-spa.example'], ['quaeris::op%']);
        $user = UserFactory::new()->createOne(['email' => 'bruno.'.uniqid().'@acqua-spa.example']);

        app(SetDefaultRolesBySocialiteUserAction::class)->execute('microsoft', $user, ssoOauthUser((string) $user->email));

        expect($user->fresh()?->hasRole('quaeris::operator'))->toBeFalse()
            ->and($user->fresh()?->hasRole('user'))->toBeTrue();
    });
});
