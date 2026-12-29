<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Laravel\Folio\FolioManager;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Matrice di accesso del front office (#1295): per ogni pagina dei moduli dice chi entra.
 * Le pagine personali chiedono un'identità verificata (email confermata oppure SPID/CIE), non il solo login:
 * prima dashboard e profilo respingevano per sempre chi entra con SPID/CIE, mentre area personale e notifiche
 * lasciavano passare chi non ha mai confermato l'email.
 */
const FRONT_OFFICE_VERIFIED_PAGES = [
    'area-personale/impostazioni',
    'area-personale/notifiche',
    'area-personale/pratiche',
    'area-personale/servizi',
    'dashboard',
    'notifications',
    'profile/edit',
];

/** Accessibili senza login, per ospiti, o con un controllo proprio dentro la pagina. */
const FRONT_OFFICE_OTHER_PAGES = [
    'api/log-download' => 'controllo proprio: 403 senza permesso sui log',
    'auth/login' => 'solo ospiti',
    'auth/password/[token]' => 'pubblica: link di reimpostazione',
    'auth/password/confirm' => 'pubblica',
    'auth/password/reset' => 'pubblica',
    'auth/register' => 'solo ospiti, se la registrazione e\' aperta',
    'auth/verify' => 'login senza verifica: e\' la pagina che la chiede',
    'cookie-policy' => 'pubblica: informativa',
    'errors/password-expired' => 'login senza verifica',
    'index' => 'pubblica',
    'privacy' => 'pubblica',
    'terms' => 'pubblica',
];

beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
    app()->setLocale('it');
});

test('every module page of the front office declares its expected access', function (): void {
    $pages = [];
    foreach (app(FolioManager::class)->mountPaths() as $mountPath) {
        if ($mountPath->baseUri !== '/it' || ! str_contains($mountPath->path, '/Modules/')) {
            continue;
        }
        foreach (File::allFiles($mountPath->path) as $file) {
            $page = str_replace('.blade.php', '', $file->getRelativePathname());
            $pages[] = str_ends_with($page, '/index') ? substr($page, 0, -strlen('/index')) : $page;
        }
    }
    sort($pages);
    $declared = [...FRONT_OFFICE_VERIFIED_PAGES, ...array_keys(FRONT_OFFICE_OTHER_PAGES)];
    sort($declared);

    expect($pages)->toBe($declared);
});

test('a guest is sent to the login', function (string $page): void {
    $response = $this->get('/it/'.$page);

    $response->assertRedirect();
    expect((string) $response->headers->get('Location'))->toContain('login');
})->with(FRONT_OFFICE_VERIFIED_PAGES);

test('a user with an unverified email is sent to the verification notice', function (string $page): void {
    $this->actingAs(UserFactory::new()->unverified()->createOne());

    $this->get('/it/'.$page)->assertRedirect(route('verification.notice'));
})->with(FRONT_OFFICE_VERIFIED_PAGES);

test('verified email and SPID/CIE identities are both let in', function (string $page, ?string $verifiedAt, ?string $authMethod): void {
    $this->actingAs(UserFactory::new()->createOne(['email_verified_at' => $verifiedAt, 'auth_method' => $authMethod]));

    $response = $this->get('/it/'.$page);

    // notifiche e' un rimando verso /notifications: basta che non torni a login o verifica
    expect($response->getStatusCode())->toBeIn([200, 302])
        ->and((string) $response->headers->get('Location'))->not->toContain('/auth/');
})->with(FRONT_OFFICE_VERIFIED_PAGES)->with([
    'email' => ['2026-01-01 00:00:00', null],
    'spid' => [null, 'spid'],
    'cie' => [null, 'cie'],
]);

test('the dashboard shows real links and no scaffold content', function (): void {
    $this->actingAs(UserFactory::new()->createOne(['email_verified_at' => now()]));

    $this->get('/it/dashboard')
        ->assertOk()
        ->assertSee(route('profile.edit'), false)
        ->assertSee(route('notifications'), false)
        ->assertDontSee('Genesis')
        ->assertDontSee('lemonsqueezy', false);
});
