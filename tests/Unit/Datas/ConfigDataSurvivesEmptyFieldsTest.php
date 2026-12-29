<?php

declare(strict_types=1);

use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;
use Modules\User\Datas\PasswordData;
use Modules\User\Tests\TestCase;
use Modules\Xot\Actions\Data\DropNullsForRequiredPropertiesAction;
use Modules\Xot\Datas\MetatagData;

uses(TestCase::class);

it('falls back to the default policy when a password setting was saved empty', function (): void {
    $this->mock(GetTenantConfigArrayAction::class)->shouldReceive('execute')->with('password')->andReturn([
        'min' => null,
        'otp_length' => null,
        'expires_in' => 90,
        'failMessage' => null,
    ]);

    $password = PasswordData::make();

    expect($password->min)->toBe(8)
        ->and($password->otp_length)->toBe(6)
        ->and($password->expires_in)->toBe(90)
        ->and($password->failMessage)->toBeNull();
});

it('drops only the empty values the data class cannot hold', function (): void {
    $kept = app(DropNullsForRequiredPropertiesAction::class)->execute(MetatagData::class, [
        'title' => 'Quaeris',
        'logo_height' => null,
        'author' => null,
        'chiave_sconosciuta' => null,
    ]);

    expect($kept)->toBe([
        'title' => 'Quaeris',
        'author' => null,
        'chiave_sconosciuta' => null,
    ])
        ->and(MetatagData::from($kept)->logo_height)->toBe('2em');
});
