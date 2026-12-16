<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

test('authentication log scope action preserves the tenant boundary contract', function (): void {
    $source = file_get_contents(
        dirname(__DIR__, 4).'/app/Actions/Activity/ScopeAuthenticationLogsToViewerAction.php'
    );

    expect($source)
        ->toContain('Auth::user()')
        ->toContain("hasRole('super-admin')")
        ->toContain("tenants()->with('users')->get()")
        ->toContain('where(\'authenticatable_type\', $viewer->getMorphClass())')
        ->toContain("whereIn('authenticatable_id'")
        ->toContain("whereRaw('1 = 0')");
})->group('USER-AUTHLOG-SCOPE-1');

test('authentication log resource and recent logins widget share the same scope action', function (): void {
    $resource = file_get_contents(
        dirname(__DIR__, 4).'/app/Filament/Resources/AuthenticationLogResource.php'
    );
    $widget = file_get_contents(
        dirname(__DIR__, 4).'/app/Filament/Widgets/RecentLoginsWidget.php'
    );

    // I due ingressi pubblici sono diversi di proposito: il widget chiede una query nuova
    // (`execute()`), la risorsa ne riceve una da Filament e puo' solo restringerla
    // (`executeForResource()`). Cercare `->execute(` in entrambi falliva sulla risorsa, perche'
    // `->executeForResource(` non lo contiene: l'invariante e' che passino dalla stessa Action.
    expect($resource)
        ->toContain('ScopeAuthenticationLogsToViewerAction::class')
        ->toContain('->executeForResource(');

    expect($widget)
        ->toContain('ScopeAuthenticationLogsToViewerAction::class')
        ->toContain('->execute(');
})->group('USER-AUTHLOG-SCOPE-2');

test('recent logins still keeps its successful and bounded query constraints', function (): void {
    $source = file_get_contents(
        dirname(__DIR__, 4).'/app/Filament/Widgets/RecentLoginsWidget.php'
    );

    expect($source)
        ->toContain("where('login_successful', true)")
        ->toContain('->limit(10)');
})->group('USER-AUTHLOG-SCOPE-3');

test('direct log viewing reuses the same tenant scope', function (): void {
    $policy = file_get_contents(
        dirname(__DIR__, 4).'/app/Models/Policies/AuthenticationLogPolicy.php'
    );

    expect($policy)
        ->toContain('ScopeAuthenticationLogsToViewerAction::class')
        ->toContain('->whereKey($authenticationLog)')
        ->toContain("hasPermissionToOrCreate('authentication-log.view')");
})->group('USER-AUTHLOG-SCOPE-4');
