<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ExportBulkAction;
use Illuminate\Support\Facades\Gate;
use Modules\User\Exports\UserExporter;
use Modules\User\Filament\Actions\ChangePasswordAction;
use Modules\User\Filament\Resources\UserResource;
use Modules\User\Filament\Resources\UserResource\Actions\ResetTwoFactorAction;
use Modules\Xot\Contracts\UserContract;

class UsersTable extends BaseUsersTable
{
    protected static ?string $resource = UserResource::class;

    /**
     * Azioni condivise: la verifica email viene dalla base, quelle di gestione
     * password/2FA/disattivazione appartengono alla tabella utenti concreta.
     * Sulla riga resta la matita; vedi, verifica email, password, azzeramento 2FA e disattiva vanno nel menu "⋮" (prima
     * erano fino a sei icone, con "Disattiva" come pulsante rosso pieno con l'icona del cestino).
     *
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/User/docs/admin-panel-navigation.md
     */
    public function getTableActions(): array
    {
        // «Elimina» della base e «Disattiva» fanno la stessa cosa (soft delete, stessa policy): resta una sola icona rossa.
        $shared = parent::getTableActions();
        unset($shared['delete']);

        return self::groupSecondaryRecordActions([
            ...$shared,
            'change_password' => ChangePasswordAction::make()
                ->iconButton(),
            'reset_two_factor' => ResetTwoFactorAction::make()
                ->iconButton(),
            'deactivate' => Action::make('deactivate')
                ->iconButton()
                ->tooltip(static fn (): string => (string) __('user::users.actions.deactivate.tooltip'))
                ->modalHeading(static fn (): string => (string) __('user::users.actions.deactivate.modal_heading'))
                ->modalDescription(static fn (): string => (string) __('user::users.actions.deactivate.modal_description'))
                ->color('danger')
                ->icon('heroicon-o-no-symbol')
                ->authorize('delete')
                ->requiresConfirmation()
                ->action(static function (UserContract $record): void {
                    // Cancella (soft delete), non disattiva: BaseUserPolicy::delete vieta se stessi e i super-admin.
                    Gate::authorize('delete', $record);

                    $record->delete();
                }),
        ]);
    }

    /**
     * @return array<string, BulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
            'export' => ExportBulkAction::make()->exporter(UserExporter::class),
        ];
    }
}
