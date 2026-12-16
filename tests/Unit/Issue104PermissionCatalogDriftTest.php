<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\preg_match;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Drift tra permessi controllati e catalogo dichiarato (#104, REQ-18/20).
 *
 * Estrae staticamente i nomi letterali passati a `hasPermissionToOrCreate()` nel codice
 * `app/` di tutti i moduli e li confronta con i nomi dichiarati in `PermissionSeeder`.
 * Le chiamate su piu' righe sono gestite da `\s*` dopo la parentesi.
 *
 * Guardie in piu', perche' il confronto da solo si lascia aggirare:
 * - ogni chiamata deve avere un nome **letterale**: un nome costruito (`$prefix.'.view'`)
 *   non verrebbe mai estratto e il catalogo smetterebbe di essere un contratto;
 * - nessun codice, fuori dall'elenco qui sotto, crea permessi: una seconda via di creazione
 *   (`UserPermissionBasePolicy`, tolta il 2026-12-15) rende inutile l'interruttore
 *   `permission.auto_create_missing` (ADR User 0008);
 * - lo stesso vale per i seeder: il catalogo lo dichiarano solo `PermissionSeeder` e la
 *   matrice Quaeris (`RoleMatrixSeeder`). `UserSeeder`/`UserMassSeeder` creavano cataloghi
 *   duplicati con concessioni (system-admin, data-analyst, ...) fuori da ogni matrice, e
 *   `PermissionsSeeder` (plurale) ricreava `*_doctors` + `moderator`: tolti il 2026-12-16;
 * - i controlli con `hasPermissionTo()` semplice fuori dalle policy generate devono stare
 *   nel catalogo: un nome assente li' non nega, lancia `PermissionDoesNotExist` (500 per chi
 *   non e' super-admin) e non e' assegnabile dall'editor dei ruoli. Le policy generate dei
 *   moduli condivisi restano debito misurato (668 nomi non seminati il 2026-12-16, quasi
 *   tutti `Models/Policies/`): seminarli in blocco dichiarerebbe un catalogo mai deciso.
 */
/** @return list<string> */
function issue104AppPhpFiles(): array
{
    $paths = [];

    foreach (new DirectoryIterator(base_path('Modules')) as $module) {
        $appDir = $module->getPathname().'/app';
        if ($module->isDot() || ! $module->isDir() || ! is_dir($appDir)) {
            continue;
        }

        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($appDir)) as $file) {
            /** @var SplFileInfo $file */
            if ($file->isFile() && $file->getExtension() === 'php') {
                $paths[] = $file->getPathname();
            }
        }
    }

    return $paths;
}

/** @return array<string, string> costanti stringa di classe dichiarate nel file */
function issue104ClassStringConstants(string $content): array
{
    $constants = [];
    if (preg_match_all("/const\\s+(?:string\\s+)?([A-Z_][A-Z0-9_]*)\\s*=\\s*'([^']+)'/", $content, $matches, PREG_SET_ORDER) > 0) {
        foreach ($matches as $match) {
            $constants[$match[1]] = $match[2];
        }
    }

    return $constants;
}

/** @return list<string> */
function issue104CheckedPermissions(): array
{
    /** @var array<string, true> $names */
    $names = [];

    foreach (issue104AppPhpFiles() as $path) {
        $content = file_get_contents($path);
        if (preg_match_all("/hasPermissionToOrCreate\\(\\s*'([^']+)'/", $content, $matches) > 0) {
            foreach ($matches[1] as $name) {
                $names[$name] = true;
            }
        }
        // Nome in costante della stessa classe (`self::EXPORT_DATA_PERMISSION` in
        // CustomerPolicy, #164): deterministico come un letterale, ma va risolto o il
        // catalogo non lo vede e il permesso resta non assegnabile.
        if (preg_match_all('/->hasPermissionToOrCreate\\(\\s*self::([A-Z_][A-Z0-9_]*)/', $content, $constCalls) > 0) {
            $constants = issue104ClassStringConstants($content);
            foreach ($constCalls[1] as $constName) {
                if (isset($constants[$constName])) {
                    $names[$constants[$constName]] = true;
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

    preg_match_all("/^\\s+'([A-Za-z0-9_. -]+)'\\s*=>/m", $seeder, $matches);

    $sorted = $matches[1];
    sort($sorted);

    return $sorted;
}

/** Codice senza commenti: un nome citato in un docblock non e' un controllo. */
function issue104CodeWithoutComments(string $path): string
{
    $code = '';
    foreach (token_get_all(file_get_contents($path)) as $token) {
        if (\is_array($token) && \in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
            continue;
        }
        $code .= \is_array($token) ? $token[1] : $token;
    }

    return $code;
}

/** @return list<string> nomi letterali di `hasPermissionTo()` fuori da `Models/Policies/` */
function issue104PlainCheckedPermissions(): array
{
    /** @var array<string, true> $names */
    $names = [];

    foreach (issue104AppPhpFiles() as $path) {
        if (str_contains($path, '/Models/Policies/')) {
            continue;
        }
        if (preg_match_all("/->hasPermissionTo\\(\\s*'([^']+)'/", issue104CodeWithoutComments($path), $matches) > 0) {
            foreach ($matches[1] as $name) {
                $names[$name] = true;
            }
        }
    }

    $sorted = array_keys($names);
    sort($sorted);

    return $sorted;
}

/** @return list<string> percorsi relativi a `Modules/` dei seeder di ogni modulo */
function issue104SeederPhpFiles(): array
{
    $paths = [];

    foreach (new DirectoryIterator(base_path('Modules')) as $module) {
        $seederDir = $module->getPathname().'/database/seeders';
        if ($module->isDot() || ! $module->isDir() || ! is_dir($seederDir)) {
            continue;
        }
        foreach (new DirectoryIterator($seederDir) as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $paths[] = $module->getFilename().'/database/seeders/'.$file->getFilename();
            }
        }
    }

    sort($paths);

    return $paths;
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

it('uses only literal permission names, so the catalog scan cannot be bypassed', function (): void {
    $calls = 0;
    $literals = 0;

    foreach (issue104AppPhpFiles() as $path) {
        $content = file_get_contents($path);
        // Si salta la definizione del metodo: `hasPermissionToOrCreate(string $permission`.
        $calls += preg_match_all('/->hasPermissionToOrCreate\(/', $content);
        $literals += preg_match_all("/->hasPermissionToOrCreate\\(\\s*'[^']+'/", $content);
        if (preg_match_all('/->hasPermissionToOrCreate\\(\\s*self::([A-Z_][A-Z0-9_]*)/', $content, $constCalls) > 0) {
            $constants = issue104ClassStringConstants($content);
            foreach ($constCalls[1] as $constName) {
                $literals += isset($constants[$constName]) ? 1 : 0;
            }
        }
    }

    expect($calls)->toBeGreaterThan(0)
        ->and($literals)->toBe($calls, 'hasPermissionToOrCreate() con un nome non letterale ne in costante risolvibile: il drift test non lo vede');
});

it('creates permissions only from the allowed places', function (): void {
    // Solo il trait, e solo con auto_create_missing acceso: le pagine ruolo creavano
    // permessi da chiavi form inventate e azzeravano quelli del ruolo a ogni salvataggio
    // (RoleForm non ha campi permesso), tolte nel secondo giro #104.
    $allowed = [
        'User/app/Models/Traits/HasSpatiePermission.php',
    ];
    $found = [];

    foreach (issue104AppPhpFiles() as $path) {
        $content = file_get_contents($path);
        if (preg_match('/(?:Permission|getPermissionModel\(\)|GetPermissionModelAction::class\)->execute\(\))::(?:findOrCreate|firstOrCreate|updateOrCreate|create)\(/', $content) === 1) {
            $found[] = str_replace(base_path('Modules').'/', '', $path);
        }
    }

    sort($found);

    expect($found)->not->toBeEmpty()
        ->and(array_values(array_diff($found, $allowed)))->toBeEmpty(
            'Permessi creati fuori dall\'elenco ammesso (#104, ADR User 0008): '.implode(', ', array_diff($found, $allowed))
        );
});

it('declares every plain hasPermissionTo check outside generated policies', function (): void {
    $checked = issue104PlainCheckedPermissions();
    $missing = array_values(array_diff($checked, issue104SeededPermissions()));

    expect($checked)->not->toBeEmpty()
        ->and($missing)->toBeEmpty(
            'hasPermissionTo() semplice fuori dalle policy generate, nome assente dal catalogo (#104): '.implode(', ', $missing)
        );
});

it('creates permissions from seeders only in the declared catalogs', function (): void {
    $allowed = [
        'Quaeris/database/seeders/RoleMatrixSeeder.php',
        'User/database/seeders/PermissionSeeder.php',
    ];
    $found = [];

    foreach (issue104SeederPhpFiles() as $relative) {
        $content = issue104CodeWithoutComments(base_path('Modules').'/'.$relative);
        if (preg_match('/(?:Permission|getPermissionModel\(\)|GetPermissionModelAction::class\)->execute\(\))::(?:findOrCreate|firstOrCreate|updateOrCreate|create)\(/', $content) === 1) {
            $found[] = $relative;
        }
    }

    sort($found);

    expect($found)->not->toBeEmpty()
        ->and(array_values(array_diff($found, $allowed)))->toBeEmpty(
            'Seeder che crea permessi fuori dal catalogo dichiarato (#104): '.implode(', ', array_diff($found, $allowed))
        );
});
