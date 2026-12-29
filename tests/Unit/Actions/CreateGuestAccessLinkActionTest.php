<?php

declare(strict_types=1);

use Modules\User\Actions\CreateGuestAccessLinkAction;
use Modules\User\Actions\GetGuestAccessLinkByTokenAction;
use Modules\User\Enums\GuestAccessPurposeEnum;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

test('il link ospite conserva per intero l\'identificativo del gestore', function (): void {
    // base_quaeris_fila5#1313: con `tenant_id` intero l'UUID si riduceva alle cifre iniziali.
    $tenantId = '019a2a87-69fc-7fba-973f-39fe5bbb69d9';
    $purpose = GuestAccessPurposeEnum::cases()[0];

    $result = app(CreateGuestAccessLinkAction::class)->execute(customerId: 7, purpose: $purpose, tenantId: $tenantId);
    $found = app(GetGuestAccessLinkByTokenAction::class)->execute($result->plainToken);

    expect($found?->getKey())->toBe($result->link->getKey())
        ->and($found?->tenant_id)->toBe($tenantId)
        ->and(app(GetGuestAccessLinkByTokenAction::class)->execute('token-inesistente'))->toBeNull();
});
