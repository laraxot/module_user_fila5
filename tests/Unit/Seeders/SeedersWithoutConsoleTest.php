<?php

declare(strict_types=1);

use Modules\User\Database\Seeders\RolesSeeder;
use Modules\User\Database\Seeders\UserMassSeeder;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

uses(TestCase::class)->group('no-user-db');

/*
 * DCP-377: `Seeder::$command` e' null fuori da `db:seed` (test, chiamate dal codice). I metodi di output dei seeder devono
 * tacere in quel caso, senza errori. PHPStan lo vede perche' `getConsoleCommand()` e' `?Command`; qui lo fissa il comportamento.
 */
test('the roles seeder delegates to the canonical seeder instead of keeping a second role list', function (): void {
    // #120: RoleSeeder e RolesSeeder creavano la stessa lista in due copie. Ora la lista vive solo in
    // RoleSeeder (che gia tace senza console: controlla `$this->command instanceof Command`) e
    // RolesSeeder resta come alias per i chiamanti che lo invocano per nome.
    $file = (new ReflectionClass(RolesSeeder::class))->getFileName();
    Assert::assertIsString($file);
    $source = file_get_contents($file);

    expect($source)->toContain('callSilent(RoleSeeder::class)')
        ->and($source)->not->toContain('moderator');
});

test('the user mass seeder stays silent when no console is attached', function (string $method): void {
    $seeder = new UserMassSeeder;
    $output = new ReflectionMethod($seeder, $method);

    expect(fn () => $output->invoke($seeder, 'messaggio'))->not->toThrow(Throwable::class);
})->with(['info', 'error']);
