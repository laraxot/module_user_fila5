<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit;

use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Audit del 26/12 (#1315, story 6215): scansione di tutte le pagine del back office in
 * italiano e inglese. Restavano quattro chiavi grezze: l'aria-label del selettore team,
 * letto dai lettori di schermo su ogni pagina, e i tre filtri dei codici dispositivo.
 */

it('traduce l\'etichetta del selettore team in italiano, inglese e tedesco', function (string $locale, string $expected): void {
    Assert::assertSame($expected, __('user::team_change_widget.trigger.label', [], $locale));
})->with([
    ['it', 'Cambia team'],
    ['en', 'Switch team'],
    ['de', 'Team wechseln'],
]);

it('traduce i filtri dei codici dispositivo', function (string $filter): void {
    $label = __('user::oauth_device_code.filters.'.$filter, [], 'it');

    Assert::assertIsString($label);
    Assert::assertStringNotContainsString('::', $label);
})->with(['revoked', 'expired', 'valid']);

it('il selettore team non usa piu\' una chiave inesistente di Filament', function (string $view): void {
    $blade = file_get_contents(module_path('User', 'resources/views/filament/widgets/team/'.$view));

    Assert::assertStringNotContainsString('filament::layout.buttons.user_menu.label', $blade);
    Assert::assertStringContainsString('user::team_change_widget.trigger.label', $blade);
})->with(['change.blade.php', 'team-change.blade.php']);
