<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * `auth.registration_enabled` chiude la registrazione pubblica (EnsureRegistrationEnabled sulla pagina Folio
 * /auth/register): un sito che non la offre non deve raccogliere account e consensi che l'informativa non descrive.
 * Story Themes/Two 0020-conformita-legale-approfondita.
 */
test('the register page does not exist when registration is closed', function (): void {
    config(['auth.registration_enabled' => false]);

    $this->get('/it/auth/register')->assertNotFound();
});

test('the register page stays open when the switch is on or missing', function (?bool $enabled): void {
    config(['auth.registration_enabled' => $enabled]);

    $this->get('/it/auth/register')->assertOk();
})->with([
    'enabled' => [true],
    'missing' => [null],
]);

test('sottana.com keeps registration closed unless the environment opens it', function (): void {
    $auth = file_get_contents(dirname(__DIR__, 5).'/config/local/techplanner/auth.php');

    expect($auth)->toContain("'registration_enabled' => (bool) env('AUTH_REGISTRATION_ENABLED', false),");
});
