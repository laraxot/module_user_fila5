<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit;

use PHPUnit\Framework\Assert;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function Safe\file_get_contents;
use function Safe\preg_match_all;
use function Safe\preg_replace;

/*
 * Guardia #1315 (backoffice): ogni permesso `*.viewAny` controllato con
 * hasPermissionTo()/checkPermissionTo()/canRead()/can() nel codice dei moduli
 * deve essere dichiarato nel catalogo di PermissionSeeder.
 *
 * Senza riga nel catalogo il permesso non viene seminato: hasPermissionTo()
 * lancia PermissionDoesNotExist (500 per chi non e' super-admin, che passa
 * dal before()) e il permesso non e' assegnabile dall'editor dei ruoli.
 * Seminarlo non concede niente a nessuno: li assegna chi amministra.
 *
 * Fuori guardia, di proposito:
 * - policy fail-closed (`viewAny(): return false`): negano a tutti tranne
 *   super-admin, nessun permesso da seminare;
 * - hasPermissionToOrCreate('*.view.any'): crea il permesso al primo
 *   controllo, convenzione diversa gia' coperta da
 *   Issue104PermissionCatalogDriftTest.
 *
 * Niente database e niente app: scansione dei sorgenti, come le altre
 * guardie di catalogo. Se questo test e' rosso, l'elenco nel messaggio
 * dice esattamente quali righe aggiungere al seeder.
 */

/**
 * Nomi `*.viewAny` dichiarati nel catalogo del seeder (chiavi dell'array).
 *
 * @return list<string>
 */
function viewAnyCatalogNames(): array
{
    $seeder = \dirname(__DIR__, 2).'/database/seeders/PermissionSeeder.php';
    $contents = file_get_contents($seeder);

    preg_match_all("/^\\s+'([^']+\\.viewAny)'\\s*=>/m", $contents, $matches);

    /** @var list<string> $names */
    $names = $matches[1];

    return $names;
}

/**
 * Permessi `*.viewAny` controllati nel codice dei moduli, con i file fonte.
 *
 * @return array<string, list<string>> nome permesso => file (relativi a Modules/)
 */
function viewAnyCheckedNames(): array
{
    $modulesDir = \dirname(__DIR__, 3);
    $checked = [];

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($modulesDir, RecursiveDirectoryIterator::SKIP_DOTS),
    );

    /** @var SplFileInfo $file */
    foreach ($iterator as $file) {
        if (! $file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }

        $path = $file->getPathname();
        $relative = str_replace($modulesDir.'/', '', $path);

        // Solo codice applicativo dei moduli: test, seeders, config e docs
        // possono citare nomi di esempio o negativi senza controllarli.
        if (! str_contains($relative, '/app/')) {
            continue;
        }

        $contents = file_get_contents($path);

        // Via i commenti: citazioni e vecchi controlli commentati nelle
        // policy generate non sono controlli veri.
        $contents = (string) preg_replace('#/\*.*?\*/#s', '', $contents);
        $contents = (string) preg_replace('#^\s*//.*$#m', '', $contents);

        // hasPermissionToOrCreate escluso (lookahead): si autocrea.
        // [^;]{0,120}? copre canRead($user, 'x.viewAny') e le chiamate
        // spezzate su piu' righe senza sconfinare nella statement dopo.
        preg_match_all(
            "/(?:hasPermissionTo(?!OrCreate)|checkPermissionTo|canRead|hasAnyPermission|hasAllPermissions|->can|Gate::allows|Gate::denies)\\s*\\([^;]{0,120}?'([^']+\\.viewAny)'/",
            $contents,
            $matches,
        );

        /** @var list<string> $names */
        $names = $matches[1];

        foreach ($names as $name) {
            $checked[$name][] = $relative;
        }
    }

    ksort($checked);

    return $checked;
}

test('ogni *.viewAny controllato dalle policy e dichiarato nel catalogo PermissionSeeder (#1315)', function (): void {
    $catalog = viewAnyCatalogNames();
    $checked = viewAnyCheckedNames();

    // Anti-vuoto: se la scansione si rompe (path spostati) il test deve
    // fallire, non passare verde senza aver guardato niente. Al censimento
    // #1315 i nomi controllati noti sono almeno 49.
    Assert::assertGreaterThanOrEqual(
        40,
        \count($checked),
        'Scansione viewAny sospetta: trovati solo '.\count($checked).' nomi controllati nei moduli.',
    );

    $missing = [];
    foreach ($checked as $name => $files) {
        if (! \in_array($name, $catalog, true)) {
            $missing[] = $name.' ('.implode(', ', array_unique($files)).')';
        }
    }

    Assert::assertSame(
        [],
        $missing,
        "Permessi *.viewAny controllati ma fuori catalogo PermissionSeeder (#1315):\n- "
            .implode("\n- ", $missing)
            ."\nAggiungere una riga per nome nel blocco viewAny del seeder: seminarli non concede niente, li assegna chi amministra.",
    );
});

test('il catalogo PermissionSeeder non dichiara chiavi duplicate (#1315)', function (): void {
    $seeder = \dirname(__DIR__, 2).'/database/seeders/PermissionSeeder.php';

    preg_match_all("/^\\s+'([^']+)'\\s*=>/m", file_get_contents($seeder), $matches);

    /** @var list<string> $keys */
    $keys = $matches[1];
    $duplicates = array_values(array_filter(
        array_unique($keys),
        static fn (string $key): bool => \count(array_keys($keys, $key, true)) > 1,
    ));

    // In un array PHP la chiave duplicata sovrascrive in silenzio: la riga
    // aggiunta per ultima nasconderebbe quella vera senza nessun errore.
    Assert::assertSame([], $duplicates, 'Chiavi duplicate in PermissionSeeder: '.implode(', ', $duplicates));
});
