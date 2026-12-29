<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Modules\Quaeris\Models\Customer;
use Modules\User\Filament\Resources\TenantResource;
use Modules\User\Filament\Resources\TenantResource\Tables\TenantsTable;
use Modules\User\Filament\Resources\UserResource\RelationManagers\AuthenticationLogsRelationManager;
use Modules\User\Filament\Resources\UserResource\Tables\UsersTable;
use Modules\User\Filament\Widgets\RecentLoginsWidget;
use Modules\User\Models\Tenant;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

it('mostra una sola azione per togliere un utente, a icona e con conferma', function (): void {
    $actions = app(UsersTable::class)->getTableActions();

    expect($actions)->toHaveKey('deactivate')->not->toHaveKey('delete');

    $deactivate = $actions['deactivate'];
    Assert::assertInstanceOf(Action::class, $deactivate);
    expect($deactivate->isIconButton())->toBeTrue()
        ->and($deactivate->getTooltip())->toBe(trans('user::users.actions.deactivate.tooltip'))
        ->and($deactivate->isConfirmationRequired())->toBeTrue();
});

it('usa la stessa tabella per il tenant del modulo e per quello del progetto', function (string $model, string $present, string $absent): void {
    config()->set('xra.tenant_class', $model);
    XotData::make()->tenant_class = $model;

    expect(TenantResource::getTableClass())->toBe(TenantsTable::class)
        ->and(TenantResource::getModel())->toBe($model)
        ->and(app(TenantsTable::class)->getTableColumns())->toHaveKey($present)->not->toHaveKey($absent);
})->with([
    'modulo' => [Tenant::class, 'domain', 'mobile_phone'],
    'progetto' => [Customer::class, 'mobile_phone', 'domain'],
]);

it('legge il nome dell\'utente dalla relazione e non offre di creare un accesso', function (): void {
    $widget = app(RecentLoginsWidget::class);
    $user = $widget->getTableColumns()['user'];
    Assert::assertInstanceOf(TextColumn::class, $user);

    expect($user->getName())->toBe('authenticatable.name')
        ->and($widget->getTableHeaderActions())->toBe([]);
});

it('intitola la scheda della relazione con la traduzione del modulo', function (): void {
    app()->setLocale('it');
    $userClass = XotData::make()->getUserClass();

    expect(AuthenticationLogsRelationManager::getTitle(new ($userClass), 'x'))->toBe('Registro accessi');
});
