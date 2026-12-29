<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TeamUserResource\Pages;

use Modules\User\Filament\Resources\TeamUserResource;
/**
 * Class ListTeamUsers.
 */
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListTeamUsers extends XotBaseListRecords
{
    protected static string $resource = TeamUserResource::class;
}
