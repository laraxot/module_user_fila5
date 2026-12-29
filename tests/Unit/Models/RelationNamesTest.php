<?php

declare(strict_types=1);

use Modules\User\Models\Profile;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * `belongsToManyX()` non deve dare il proprio nome alla relazione: Laravel lo usa per `touches`, per la relazione inversa e
 * nei messaggi di errore.
 */
test('a many-to-many relation is named after the method of the model', function (): void {
    expect((new Role)->permissions()->getRelationName())->toBe('permissions')
        ->and((new Profile)->devices()->getRelationName())->toBe('devices')
        ->and((new User)->tenants()->getRelationName())->toBe('tenants');
});
