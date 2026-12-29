<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Actions\Auth;

use Illuminate\Support\Facades\Route;
use Modules\User\Actions\Auth\GetLoginUrlAction;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\parse_url;

uses(TestCase::class)->group('no-user-db');

afterEach(fn () => setPublicTheme(false));

/**
 * La pagina di accesso del sito esiste in tutti e due i casi: cambia solo se il dominio accende il tema pubblico.
 */
function loginPathWithPublicTheme(bool $enabled): string
{
    app()->setLocale('it');
    Route::get('/it/auth/login', static fn (): string => 'login')->name('login');
    Route::getRoutes()->refreshNameLookups();

    setPublicTheme($enabled);
    $path = parse_url(app(GetLoginUrlAction::class)->execute(), PHP_URL_PATH);
    Assert::assertIsString($path);

    return $path;
}

it('sends to the site login page where the public theme is on', function (): void {
    expect(loginPathWithPublicTheme(true))->toBe('/it/auth/login');
});

it('sends to the panel login where the public theme is off, even if the site page is mounted', function (): void {
    expect(loginPathWithPublicTheme(false))->toBe('/admin/login');
});
