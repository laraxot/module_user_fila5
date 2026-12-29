<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Modules\User\Actions\Passport\ScopeOauthClientsToViewerAction;
use Modules\User\Models\OauthPersonalAccessClient;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Duplicato RITIRATO (#1315 lotto A, stesso prototipo di SsoProviderResource):
 * stesso modello OauthPersonalAccessClient della Resource nel cluster Passport. La UI operativa e' `Modules\User\Filament\Clusters\Passport\Resources\OauthPersonalAccessClientResource`.
 * Questa non si apre piu': canAccess() falso (pagine 403), niente voce di
 * navigazione ne' ricerca globale. La classe resta perche' superficie
 * condivisa (ADR Quaeris 0249): cancellazione in story a parte.
 *
 * @deprecated usare `Modules\User\Filament\Clusters\Passport\Resources\OauthPersonalAccessClientResource`
 */
final class OauthPersonalAccessClientResource extends XotBaseResource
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

    protected static ?string $model = OauthPersonalAccessClient::class;

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $modelLabel = 'OAuth Personal Access Client';

    protected static ?string $pluralModelLabel = 'OAuth Personal Access Clients';

    protected static \UnitEnum|string|null $navigationGroup = 'API';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-key';

    /**
     * Configure the model query.
     */
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeOauthClientsToViewerAction::class)->executeForPersonalAccessClients(parent::getEloquentQuery())->with(['client']);
    }
}
