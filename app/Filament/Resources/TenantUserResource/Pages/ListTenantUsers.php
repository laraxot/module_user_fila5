<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TenantUserResource\Pages;

use Modules\User\Filament\Resources\TenantUserResource;
/**
 * Class ListTenantUsers.
 */
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListTenantUsers extends XotBaseListRecords
{
    protected static string $resource = TenantUserResource::class;
}
