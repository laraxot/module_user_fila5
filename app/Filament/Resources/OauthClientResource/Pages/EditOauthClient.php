<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\OauthClientResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Modules\User\Actions\Passport\RevokeClientAction;
use Modules\User\Filament\Resources\OauthClientResource;
use Modules\User\Models\OauthClient;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;

/**
 * Edit OAuth Client page.
 *
 * Classe della Resource legacy ritirata (story 6242, prototipo SsoProviderResource):
 * punta alla Resource legacy, quindi l'accesso resta quello ritirato (403, niente navigazione).
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource`
 */
class EditOauthClient extends XotBaseEditRecord
{
    protected static string $resource = OauthClientResource::class;

    /**
     * Get the header actions.
     *
     * @return array<string, Action|ActionGroup>
     */
    protected function getHeaderActions(): array
    {
        $actions = parent::getHeaderActions();

        /** @var OauthClient|null $record */
        $record = $this->record;

        if ($record !== null && ! $record->revoked) {
            $actions['revoke'] = Action::make('revoke')
                ->label(__('user::actions.oauth.revoke_client.label'))
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading(__('user::actions.oauth.revoke_client.modal.heading'))
                ->modalDescription(__('user::actions.oauth.revoke_client.modal.description'))
                ->modalSubmitActionLabel(__('user::actions.oauth.revoke_client.modal.confirm'))
                ->action(function (): void {
                    /** @var OauthClient $record */
                    $record = $this->record;
                    app(RevokeClientAction::class)->execute($record, true);
                    $this->redirect(OauthClientResource::getUrl('index'));
                })
                ->successNotificationTitle(__('user::actions.oauth.revoke_client.success'));
        }

        return $actions;
    }
}
