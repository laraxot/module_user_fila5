<?php

declare(strict_types=1);

namespace Modules\User\Tests\Feature\FrontOffice;

use Modules\User\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Guardia statica Lane B UI/UX (2026-12-26): la dashboard cittadino spiega
 * come si raggiunge il questionario (link personale/QR, nessun pulsante
 * finto) e la home guest mantiene target 44px, focus visibile e token
 * primary. Conta in Verificato solo quando gira sul canonico allineato.
 */

test('dashboard cittadino spiega il questionario senza CTA finte', function (): void {
    $dashboard = file_get_contents(base_path('Modules/User/resources/views/pages/dashboard/index.blade.php'));

    expect($dashboard)
        ->toContain('user::dashboard.intro.description')
        ->toContain('user::dashboard.questionnaire.title')
        ->toContain('user::dashboard.questionnaire.description')
        ->toContain('aria-labelledby="dashboard-questionnaire-title"')
        ->not->toContain('quaeris.open-link')
        ->not->toContain('quaeris.casi');
});

test('chiavi dashboard intro e questionario presenti in it e en', function (): void {
    foreach (['it', 'en'] as $locale) {
        $lang = require base_path('Modules/User/lang/'.$locale.'/dashboard.php');
        assert(is_array($lang));
        assert(is_array($lang['intro']));
        assert(is_array($lang['questionnaire']));

        expect($lang['intro']['description'] ?? '')->not->toBe('')
            ->and($lang['questionnaire']['title'] ?? '')->not->toBe('')
            ->and($lang['questionnaire']['description'] ?? '')->not->toBe('');
    }
});

test('home guest target 44 focus visibile e token primary', function (): void {
    $home = file_get_contents(base_path('Themes/Zero/resources/views/pages/home.blade.php'));

    expect($home)
        ->toContain('min-h-[44px]')
        ->toContain('focus-visible:ring-primary-700')
        ->toContain('bg-primary-700')
        ->toContain('motion-reduce:transition-none')
        ->not->toContain('bg-blue-600')
        ->not->toContain('focus:ring-blue-500');
});
