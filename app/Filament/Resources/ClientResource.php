<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Laravel\Passport\Client;
use Laravel\Passport\Passport;
use Modules\User\Actions\Passport\ScopeOauthClientsToViewerAction;
use Modules\User\Filament\Resources\ClientResource\Pages\CreateClient;
use Modules\User\Filament\Resources\ClientResource\Pages\EditClient;
use Modules\User\Filament\Resources\ClientResource\Pages\ListClients;
use Modules\User\Filament\Resources\ClientResource\Pages\ViewClient;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Webmozart\Assert\Assert;

/**
 * Duplicato RITIRATO (#1315 lotto A, stesso prototipo di SsoProviderResource):
 * stesso modello client Passport (Passport::clientModel()) della OauthClientResource nel cluster Passport. La UI operativa e' `Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource`.
 * Questa non si apre piu': canAccess() falso (pagine 403), niente voce di
 * navigazione ne' ricerca globale. La classe resta perche' superficie
 * condivisa (ADR Quaeris 0249): cancellazione in story a parte.
 *
 * @deprecated usare `Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource`
 */
class ClientResource extends XotBaseResource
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

    protected static string $resource = ClientResource::class;
    // use HasResourceFormComponents;

    /**
     * Get the model class for the resource from Passport.
     *
     * @return class-string<Model>
     */
    /**
     * @return class-string<Model>
     */
    public static function getModel(): string
    {
        $model = Passport::clientModel();
        if (! class_exists($model)) {
            return Client::class;
        }

        Assert::subclassOf($model, Model::class);

        /* @var class-string<Model> $model */
        return $model;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClients::route('/'),
            // 'create' prima di '/{record}': altrimenti /create viene letto come id di un record (404).
            'create' => CreateClient::route('/create'),
            'view' => ViewClient::route('/{record}'),
            'edit' => EditClient::route('/{record}/edit'),
        ];
    }

    /**
     * Check if resource form components are enabled.
     */
    protected static function isResourceFormComponentsEnabled(): bool
    {
        return false;
    }

    /**
     * Get resource form components.
     *
     * @return array<int, never>
     */
    protected static function getResourceFormComponents(): array
    {
        return [];
    }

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
        return app(ScopeOauthClientsToViewerAction::class)->execute(parent::getEloquentQuery());
    }
}
