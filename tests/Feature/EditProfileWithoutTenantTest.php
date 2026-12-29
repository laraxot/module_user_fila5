<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * #1309: nel pannello Quaeris il profilo, dove si attiva il secondo fattore, rispondeva 500. L'indirizzo non ha il
 * gestore, e il menu del pannello non puo' costruire i suoi collegamenti senza.
 */
test('il profilo senza gestore non mostra il menu del pannello, altrove si\'', function (string $panel, bool $simple): void {
    Filament::setCurrentPanel(Filament::getPanel($panel));

    expect(EditProfile::isSimple())->toBe($simple);
})->with([['quaeris::admin', true], ['user::admin', false]]);
