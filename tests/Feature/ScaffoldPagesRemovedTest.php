<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;

use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * #1294: scaffold Genesis e /learn non devono essere esposti.
 * Folio monta solo resources/views/pages; resources/archive/pages e' archivio e non deve
 * contenere fetch esterni non sanitizzati (difesa in profondita').
 */
beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
    app()->setLocale('it');
    Http::fake();
});

test('guest receives 404 for removed genesis and learn routes', function (string $path): void {
    $this->get('/it/'.$path)->assertNotFound();
})->with([
    'genesis/about',
    'genesis/power-ups',
    'learn',
]);

test('verified user receives 404 for removed genesis and learn routes', function (string $path): void {
    $this->actingAs(UserFactory::new()->createOne(['email_verified_at' => now()]));

    $this->get('/it/'.$path)->assertNotFound();
})->with([
    'genesis/about',
    'genesis/power-ups',
    'learn',
]);

test('live folio pages tree does not contain genesis or learn', function (): void {
    $pagesRoot = module_path('User', 'resources/views/pages');

    expect(File::isDirectory($pagesRoot.'/genesis'))->toBeFalse()
        ->and(File::isDirectory($pagesRoot.'/learn'))->toBeFalse()
        ->and(File::exists($pagesRoot.'/genesis/about.blade.php'))->toBeFalse()
        ->and(File::exists($pagesRoot.'/learn/index.blade.php'))->toBeFalse();
});

test('archived learn page does not fetch external markdown or render unescaped upstream', function (): void {
    $archive = module_path('User', 'resources/archive/pages/learn/index.blade.php');

    if (! File::exists($archive)) {
        $this->markTestSkipped('archive/pages/learn assente: gia rimossa');
    }

    $source = File::get($archive);

    expect($source)->not->toContain('Http::get')
        ->and($source)->not->toContain('raw.githubusercontent.com/thedevdojo/genesis')
        ->and($source)->not->toContain('{!! Str::markdown')
        ->and($source)->not->toContain('{!! $readme !!}');
});

test('no archived page is compiled together with the live ones', function (): void {
    // `Volt::test()` e `view:cache` compilano tutto resources/views: con due `@volt` omonimi vince l'ultimo trovato, e i
    // test di profilo, verifica email e conferma password provavano l'archivio invece della pagina vera (#1310).
    $names = [];
    foreach (File::allFiles(module_path('User', 'resources/views')) as $file) {
        if (preg_match_all("/@volt\\(\\s*['\"]([^'\"]+)/", $file->getContents(), $matches) > 0) {
            array_push($names, ...$matches[1]);
        }
    }

    expect($names)->not->toBeEmpty()->and(array_values(array_diff_assoc($names, array_unique($names))))->toBe([]);
});

test('hitting removed routes does not trigger outbound http', function (): void {
    $this->get('/it/learn')->assertNotFound();
    $this->get('/it/genesis/about')->assertNotFound();

    Http::assertNothingSent();
});
