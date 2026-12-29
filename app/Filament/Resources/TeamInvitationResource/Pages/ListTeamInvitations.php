<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TeamInvitationResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Modules\User\Filament\Resources\TeamInvitationResource;
/**
 * Class ListTeamInvitations.
 */
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListTeamInvitations extends XotBaseListRecords
{
    protected static string $resource = TeamInvitationResource::class;

    /**
     * @return array<string, Action>
     */
    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            // Senza pagina di creazione l'invito si crea in una finestra: la base mostra il pulsante solo se la pagina esiste.
            'create' => CreateAction::make()
                ->label(__('user::team_invitation.actions.create.label'))
                ->icon('heroicon-o-plus'),
        ];
    }
}
