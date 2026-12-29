<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit;

use PHPUnit\Framework\Assert;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function Safe\file_get_contents;

/*
 * Guardia corsia B BO permessi (2026-12-27, #1315): una pagina Filament che
 * scrive la configurazione del tenant (`SaveTenantConfigAction`) deve essere
 * chiusa a chi non e' super-admin, con `SuperAdminOnlyTrait` oppure con un
 * `canAccess()` proprio (pagine ritirate/local-only). Filament senza
 * `canAccess()` lascia entrare qualunque utente del pannello: la pagina
 * Password scriveva la policy delle password del tenant senza guardia.
 *
 * Niente database e niente app: scansione dei sorgenti, come le altre
 * guardie di catalogo (`GeneratedPolicyPermissionDebtTest`).
 */

it('keeps every tenant-config writing Filament page behind an access guard', function (): void {
    $modulesDir = \dirname(__DIR__, 3);
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($modulesDir, RecursiveDirectoryIterator::SKIP_DOTS),
    );

    $writers = [];
    $unguarded = [];

    /** @var SplFileInfo $file */
    foreach ($iterator as $file) {
        if (! $file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }
        $path = $file->getPathname();
        if (! str_contains($path, '/app/Filament/') || str_contains($path, '/tests/')) {
            continue;
        }

        $code = file_get_contents($path);
        if (! str_contains($code, 'SaveTenantConfigAction')) {
            continue;
        }

        $writers[] = $path;
        $guarded = str_contains($code, 'SuperAdminOnlyTrait')
            || str_contains($code, 'function canAccess');
        if (! $guarded) {
            $unguarded[] = str_replace($modulesDir.'/', '', $path);
        }
    }

    Assert::assertNotEmpty($writers, 'scansione pagine config vuota: la guardia non sta guardando niente');
    Assert::assertSame(
        [],
        $unguarded,
        'pagine Filament che scrivono config tenant senza canAccess/SuperAdminOnlyTrait (#1315 corsia B): '.
        implode(', ', $unguarded),
    );
});

it('keeps the password policy and job monitor pages super-admin only', function (): void {
    $modulesDir = \dirname(__DIR__, 3);

    foreach ([
        'User/app/Filament/Pages/Password.php',
        'Job/app/Filament/Pages/JobMonitor.php',
    ] as $relative) {
        $code = file_get_contents($modulesDir.'/'.$relative);
        Assert::assertStringContainsString(
            'use SuperAdminOnlyTrait;',
            $code,
            "{$relative} deve restare solo super-admin (#1315 corsia B)",
        );
    }

    // La scrittura Livewire gia' montata ripete il controllo, non solo l'apertura.
    $password = file_get_contents($modulesDir.'/User/app/Filament/Pages/Password.php');
    Assert::assertStringContainsString('abort_unless(static::canAccess(), 403);', $password);
});
