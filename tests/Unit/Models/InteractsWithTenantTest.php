<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Models;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;

uses(TestCase::class)->group('no-user-db');

function interactsWithTenantModel(): InteractsWithTenantFixtureModel
{
    return new InteractsWithTenantFixtureModel;
}

function interactsWithTenantTenant(int|string $id): Model
{
    $tenantClass = XotData::make()->getTenantClass();
    $tenant = new $tenantClass;
    $tenant->forceFill(['id' => $id]);

    return $tenant;
}

afterEach(function (): void {
    Filament::setTenant(null, isQuiet: true);
});

describe('InteractsWithTenant', function (): void {
    test('without a current tenant the scope does not filter (management panels see everything)', function (): void {
        Filament::setTenant(null, isQuiet: true);

        expect(interactsWithTenantModel()->newQuery()->toSql())->not->toContain('tenant_id');
    });

    test('with a current tenant the scope filters on the qualified column', function (): void {
        // La chiave la decide la classe tenant del dominio: UUID per `Tenant`, numerica per `Customer`.
        $tenant = interactsWithTenantTenant('42');
        Filament::setTenant($tenant, isQuiet: true);

        $query = interactsWithTenantModel()->newQuery();

        expect(str_replace(['"', '`'], '', $query->toSql()))->toContain('worksites.tenant_id')
            ->and($query->getBindings())->toBe([$tenant->getKey()]);
    });

    test('creating assigns the key of the current tenant', function (): void {
        $tenant = interactsWithTenantTenant('42');
        Filament::setTenant($tenant, isQuiet: true);
        $model = interactsWithTenantModel();

        Model::getEventDispatcher()?->until('eloquent.creating: '.$model::class, $model);

        expect($model->getAttribute('tenant_id'))->toBe($tenant->getKey());
    });

    test('creating keeps an explicit tenant_id', function (): void {
        Filament::setTenant(interactsWithTenantTenant('current-tenant'), isQuiet: true);
        $model = interactsWithTenantModel();
        $model->setAttribute('tenant_id', 'explicit-tenant');

        Model::getEventDispatcher()?->until('eloquent.creating: '.$model::class, $model);

        expect($model->getAttribute('tenant_id'))->toBe('explicit-tenant');
    });

    test('tenant relation points to the configured tenant class', function (): void {
        expect(interactsWithTenantModel()->tenant()->getRelated()::class)
            ->toBe(XotData::make()->getTenantClass());
    });
});
