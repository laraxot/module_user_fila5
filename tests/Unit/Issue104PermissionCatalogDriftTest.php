<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Drift tra permessi controllati e catalogo dichiarato (#104, REQ-18/20).
 *
 * Estrae staticamente i nomi letterali passati a `hasPermissionToOrCreate()` nel codice
 * `app/` di tutti i moduli e li confronta con i nomi dichiarati in `PermissionSeeder`.
 * Le chiamate su piu' righe sono gestite da `\s*` dopo la parentesi.
 *
 * STATO ATTESO: rosso finche' la Fase 1 del piano (dichiarare i 145 nomi mancanti nel
 * seeder, vedi `docs/permessi-catalogo-dichiarato.md`) non e' approvata e mergiata.
 * Questo test e' il criterio di accettazione della Fase 1: va mantenuto verde da li' in poi.
 */
/** @return list<string> */
function issue104CheckedPermissions(): array
{
    /** @var array<string, true> $names */
    $names = [];
    $modules = new DirectoryIterator(base_path('Modules'));

    foreach ($modules as $module) {
        if (! $module->isDir() || $module->isDot()) {
            continue;
        }

        $appDir = $module->getPathname().'/app';
        if (! is_dir($appDir)) {
            continue;
        }

        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($appDir));
        foreach ($files as $file) {
            /** @var SplFileInfo $file */
            if (! $file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $content = file_get_contents($file->getPathname());
            if (preg_match_all("/hasPermissionToOrCreate\\(\\s*'([^']+)'/", $content, $matches) > 0) {
                foreach ($matches[1] as $name) {
                    if (is_string($name)) {
                        $names[$name] = true;
                    }
                }
            }
        }
    }

    $sorted = array_keys($names);
    sort($sorted);

    return $sorted;
}

/** @return list<string> */
function issue104SeededPermissions(): array
{
    $seeder = file_get_contents(module_path('User', 'database/seeders/PermissionSeeder.php'));

    preg_match_all("/^\\s+'([A-Za-z0-9_.-]+)'\\s*=>/m", $seeder, $matches);

    $sorted = $matches[1];
    sort($sorted);

    return $sorted;
}

it('extracts a non-empty controlled and seeded permission set', function (): void {
    // Senza questi assert il confronto passerebbe in silenzio con scansioni vuote.
    expect(issue104CheckedPermissions())->not->toBeEmpty()
        ->and(issue104SeededPermissions())->not->toBeEmpty();
});

it('declares every controlled permission in the seeder catalog', function (): void {
    $missing = array_values(array_diff(issue104CheckedPermissions(), issue104SeededPermissions()));

    expect($missing)->toBeEmpty(
        'Permissions checked in code but not declared in PermissionSeeder (Fase 1, #104): '.implode(', ', $missing)
    );
});
