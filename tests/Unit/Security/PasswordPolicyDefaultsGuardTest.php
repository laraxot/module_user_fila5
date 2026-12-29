<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

/*
 * Audit sicurezza 2026-12-25 (corsia secperf): cinque superfici di
 * registrazione/reset/cambio password validavano con il solo minimo di 8 caratteri,
 * bypassando la policy unica `Password::defaults()` (PasswordData:
 * maiuscole, numeri, simboli, controllo compromesse). `12345678` passava
 * da registrazione e reset mentre pannello e reset Filament lo rifiutavano.
 * Questo guard tiene le cinque superfici allineate alla policy unica.
 */
it('keeps every password entry point on the shared Password::defaults() policy', function (): void {
    $modules = dirname(__DIR__, 4);
    $entryPoints = [
        $modules.'/User/app/Http/Livewire/Volt/Auth/RegisterComponent.php',
        $modules.'/User/app/Http/Livewire/Volt/Auth/PasswordResetComponent.php',
        $modules.'/User/app/View/Pages/ProfileEditVoltComponent.php',
        $modules.'/Cms/app/Http/Volt/RegisterComponent.php',
        $modules.'/Cms/app/Http/Volt/Password/TokenComponent.php',
    ];

    foreach ($entryPoints as $file) {
        Assert::assertFileExists($file);
        $source = file_get_contents($file);
        Assert::assertStringContainsString('PasswordRule::defaults()', $source, $file);
        Assert::assertStringNotContainsString('min:8', $source, $file);
    }
});
