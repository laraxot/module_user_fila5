<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit;

use PHPUnit\Framework\Assert;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

/*
 * Guardia #1315 lotto I (backoffice, permessi/ruoli): debito misurato delle
 * policy generate dei moduli condivisi.
 *
 * Le policy in `Models/Policies/` controllano nomi con `hasPermissionTo()`
 * semplice che `PermissionSeeder` non semina: il nome non e' assegnabile
 * dall'editor dei ruoli. Non e' piu' un 500 (il trait `HasSpatiePermission`
 * nega e scrive nel log), e seminarli in blocco dichiarerebbe un catalogo
 * mai deciso (decisione #104, lotto B audit BO): la riduzione va fatta
 * modulo per modulo dai proprietari.
 *
 * Questa guardia fissa il tetto misurato il 2026-12-26 su `origin/dev`
 * (582 nomi unici fuori catalogo su 634 controllati, 235 seminati;
 * retry 2026-12-27: seminati 51 *.viewAny mancanti, debito 531 su 632
 * controllati, 286 seminati; corsia B 2026-12-27: seminati i 109 CRUD
 * dei soli modelli con Resource Filament esposta, debito 422 su 632
 * controllati, 395 seminati; corsia BO widget 2026-12-27: seminati i 6
 * CRUD task esposti da ScheduleCrudWidget, debito 416, 401 seminati) cosi'
 * il debito puo' solo scendere: un nome nuovo fuori catalogo, o un modulo
 * che cresce, fa rosso. Quaeris e User sono a zero e devono restarci.
 * Quando un modulo scende, abbassare il suo tetto qui nella stessa modifica.
 *
 * Niente database e niente app: scansione dei sorgenti con tokenizer
 * (i nomi citati nei docblock non sono controlli), come le altre guardie
 * di catalogo (`Issue104PermissionCatalogDriftTest`,
 * `ViewAnyPermissionCatalogTest`).
 */

/** @return array<string, true> nomi dichiarati in PermissionSeeder */
function generatedPolicySeededNames(): array
{
    $seeder = \dirname(__DIR__, 2).'/database/seeders/PermissionSeeder.php';
    preg_match_all("/^\\s+'([A-Za-z0-9_. -]+)'\\s*=>/m", file_get_contents($seeder), $matches);

    $names = [];
    foreach ($matches[1] as $name) {
        $names[$name] = true;
    }

    return $names;
}

/**
 * Nomi `hasPermissionTo()` letterali fuori catalogo, per modulo.
 *
 * @return array<string, array<string, true>> modulo => insieme dei nomi
 */
function generatedPolicyMissingNamesByModule(): array
{
    $seeded = generatedPolicySeededNames();
    $modulesDir = \dirname(__DIR__, 3);
    $byModule = [];

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($modulesDir, RecursiveDirectoryIterator::SKIP_DOTS),
    );

    /** @var SplFileInfo $file */
    foreach ($iterator as $file) {
        if (! $file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }
        $path = $file->getPathname();
        if (! str_contains($path, '/app/Models/Policies/')) {
            continue;
        }

        $code = '';
        foreach (token_get_all(file_get_contents($path)) as $token) {
            if (\is_array($token) && \in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $code .= \is_array($token) ? $token[1] : $token;
        }

        preg_match_all("/->hasPermissionTo\\(\\s*'([^']+)'/", $code, $matches);
        $module = explode('/', str_replace($modulesDir.'/', '', $path))[0];
        foreach ($matches[1] as $name) {
            if (! isset($seeded[$name])) {
                $byModule[$module][$name] = true;
            }
        }
    }

    return $byModule;
}

it('keeps the generated-policy permission debt at or below the measured ceiling', function (): void {
    // Tetti misurati 2026-12-26 (#1315 lotto I), abbassati 2026-12-27 dopo
    // semina dei 51 *.viewAny (retry A) e dei 109 CRUD resource-backed
    // (corsia B): nomi unici per modulo. Chart/Media/Tenant a zero.
    $ceilings = [
        'Chart' => 0,
        'Cms' => 6,
        'Geo' => 42,
        'Job' => 12,
        'Lang' => 12,
        'Limesurvey' => 302,
        'Media' => 0,
        'Setting' => 6,
        'Tenant' => 0,
        'Xot' => 36,
    ];

    $byModule = generatedPolicyMissingNamesByModule();
    Assert::assertNotEmpty($byModule, 'scansione policy vuota: la guardia non sta guardando niente');

    $total = [];
    foreach ($byModule as $module => $names) {
        foreach ($names as $name => $present) {
            $total[$name] = $present;
        }
        Assert::assertArrayHasKey(
            $module,
            $ceilings,
            "modulo {$module} con permessi policy fuori catalogo non dichiarato nella guardia (#1315): ".
            implode(', ', array_keys($names)),
        );
        Assert::assertLessThanOrEqual(
            $ceilings[$module],
            \count($names),
            "debito permessi {$module} cresciuto oltre il tetto misurato (#1315 lotto I)",
        );
    }

    Assert::assertLessThanOrEqual(416, \count($total), 'debito totale permessi policy cresciuto oltre 416 (#1315 corsia BO widget)');
});

it('keeps Quaeris and User policies fully inside the seeded catalog', function (): void {
    $byModule = generatedPolicyMissingNamesByModule();

    foreach (['Quaeris', 'User'] as $module) {
        Assert::assertSame(
            [],
            array_keys($byModule[$module] ?? []),
            "policy {$module} con permessi fuori catalogo (#1315 lotto I): il modulo core resta a zero",
        );
    }
});
