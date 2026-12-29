<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Filament\Resources\Pages\PageRegistration;
use Illuminate\Database\Eloquent\Builder;
use Modules\User\Filament\Resources\SocialiteUserResource\Pages\EditSocialiteUser;
use Modules\User\Filament\Resources\SocialiteUserResource\Pages\ListSocialiteUsers;
use Modules\User\Models\SocialiteUser;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Duplicato RITIRATO (#1315 lotto A, stesso prototipo di SsoProviderResource):
 * stesso modello SocialiteUser della Resource nel cluster Socialite. La UI operativa e' `Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource`.
 * Questa non si apre piu': canAccess() falso (pagine 403), niente voce di
 * navigazione ne' ricerca globale. La classe resta perche' superficie
 * condivisa (ADR Quaeris 0249): cancellazione in story a parte.
 *
 * @deprecated usare `Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource`
 */
class SocialiteUserResource extends XotBaseResource
{
    protected static bool $shouldRegisterNavigation = false;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    #[\Override]
    public static function canAccess(): bool
    {
        return false;
    }

    protected static ?string $model = SocialiteUser::class;

    /**
     * Get the pages available for the resource.
     *
     * @return array<string, PageRegistration>
     */
    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListSocialiteUsers::route('/'),
            'edit' => EditSocialiteUser::route('/{record}/edit'),
        ];
    }

    /**
     * Modify the Eloquent query used to retrieve the records.
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery(), userIdColumns: ['user_id'])->with(['user']);
    }
}
