<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Socialite\Resources;

use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Filament\Clusters\Socialite;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource\Pages\CreateSocialProvider;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource\Pages\EditSocialProvider;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource\Pages\ListSocialProviders;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource\Pages\ViewSocialProvider;
use Modules\User\Models\SocialProvider;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Xot\Filament\Traits\ReadOnlyResourceTrait;

/**
 * @property SocialProvider $record
 *                                  -------
 */
class SocialProviderResource extends XotBaseResource
{
    use ReadOnlyResourceTrait;

    protected static ?string $cluster = Socialite::class;

    protected static ?string $model = SocialProvider::class;

    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListSocialProviders::route('/'),
            'create' => CreateSocialProvider::route('/create'),
            'view' => ViewSocialProvider::route('/{record}'),
            'edit' => EditSocialProvider::route('/{record}/edit'),
        ];
    }

    /** Le righe vengono dalla configurazione: "Elimina" rispondeva "fatto" e alla lettura dopo la riga era ancora li'. */
    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return Response::deny();
    }

    public static function getDeleteAnyAuthorizationResponse(): Response
    {
        return Response::deny();
    }
}
