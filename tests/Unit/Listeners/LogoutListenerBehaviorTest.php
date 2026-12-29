<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Mockery\MockInterface;
use Modules\User\Listeners\LogoutListener;
use Modules\User\Tests\TestCase;

uses(TestCase::class)->group('no-user-db');

afterEach(function (): void {
    \Mockery::close();
});

/**
 * Logout con user tipizzato; null via reflection perché il PHPDoc del costruttore
 * non ammette null anche se handle() lo gestisce a runtime.
 */
function logoutEvent(?Authenticatable $user): Logout
{
    /** @var Authenticatable&MockInterface $placeholder */
    $placeholder = \Mockery::mock(Authenticatable::class);
    $event = new Logout('web', $placeholder);
    if ($user === null) {
        $prop = (new \ReflectionClass($event))->getProperty('user');
        $prop->setAccessible(true);
        $prop->setValue($event, null);
    } else {
        $event->user = $user;
    }

    return $event;
}

describe('LogoutListener behavior', function (): void {
    test('handle returns early when user is null', function (): void {
        Log::shouldReceive('warning')->once()->with('Tentativo di logout per un utente non autenticato');

        $listener = new LogoutListener(Request::create('/logout', 'POST'));
        $listener->handle(logoutEvent(null));
    });
});
