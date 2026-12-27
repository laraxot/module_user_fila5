<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Enums\UserNavigationGroup;
use Modules\User\Models\Device;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

class DeviceResource extends XotBaseResource
{
    /**
     * @see Modules/User/docs/admin-panel-navigation.md
     */
    public static function getNavigationGroup(): UserNavigationGroup
    {
        return UserNavigationGroup::Access;
    }

    protected static ?string $model = Device::class;

    /**
     * Il pannello del modulo non ha tenancy e il ruolo admin bypassa le
     * policy: senza questa restrizione la lista mostrava le righe di ogni
     * gestore (laraxot/module_quaeris_fila5#163, #72, REQ-17).
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery(), relatedOwner: ['foreign_key' => 'id', 'table' => 'device_user', 'key' => 'device_id', 'owner_column' => 'user_id', 'owner' => 'user']);
    }
}
