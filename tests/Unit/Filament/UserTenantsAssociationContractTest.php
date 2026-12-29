<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Filament;

use Filament\Actions\AttachAction;
use Modules\User\Filament\Resources\UserResource\RelationManagers\TenantsRelationManager;
use Modules\User\Filament\Resources\UserResource\Schemas\UserForm;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;
use ReflectionClass;

use function Safe\file_get_contents;

uses(TestCase::class);

test('user form and tenants relation manager allow associating multiple tenants', function (): void {
    $formSource = file_get_contents((string) (new ReflectionClass(UserForm::class))->getFileName());
    Assert::assertStringContainsString("Select::make('tenants')", $formSource);
    Assert::assertStringContainsString("->relationship(\n                                    'tenants'", $formSource);
    Assert::assertStringContainsString('->multiple()', $formSource);
    Assert::assertStringContainsString('->searchable()', $formSource);
    Assert::assertStringContainsString('->preload()', $formSource);
    Assert::assertStringContainsString('tenants_not_assignable', $formSource);

    $manager = new TenantsRelationManager;
    $actions = $manager->getTableHeaderActions();
    Assert::assertArrayHasKey('attach', $actions);
    $attach = $actions['attach'];
    Assert::assertInstanceOf(AttachAction::class, $attach);
    Assert::assertTrue($attach->isMultiple());
    Assert::assertTrue($attach->isRecordSelectPreloaded());
});

test('web entrypoint raises php memory limit for filament admin panels', function (): void {
    $userIni = dirname(__DIR__, 6).'/public_html/.user.ini';
    Assert::assertFileExists($userIni);
    Assert::assertStringContainsString('memory_limit = 512M', file_get_contents($userIni));
});
