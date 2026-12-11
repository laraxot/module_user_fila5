<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Actions;

use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Support\Facades\Gate;
use Modules\User\Actions\Auth\GetTwoFactorStatusAction;
use Modules\User\Actions\Auth\ResetAppAuthenticationAction;
use Modules\User\Enums\TwoFactorStatus;
use Modules\User\Models\User;
use Modules\Xot\Filament\Actions\XotBaseAction;

/**
 * Azione Filament per azzerare la 2FA di un utente che ha perso telefono e codici di recupero.
 *
 * La logica sta in {@see ResetAppAuthenticationAction} (la stessa del comando console
 * `user:reset-multi-factor`); qui solo conferma, autorizzazione e notifica. Prima del reset
 * l'identita' va verificata con la procedura `Modules/Quaeris/docs/gara/gestione-account.md`.
 */
class ResetTwoFactorAction extends XotBaseAction
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->tooltip(trans('user::two_factor.actions.reset.tooltip'))
            ->icon('heroicon-o-shield-exclamation')
            ->visible(static fn (User $record): bool => app(GetTwoFactorStatusAction::class)->execute($record) === TwoFactorStatus::Enabled)
            ->action(static function (User $record): void {
                Gate::authorize('update', $record);

                app(ResetAppAuthenticationAction::class)->execute($record);

                FilamentNotification::make()
                    ->title((string) trans('user::two_factor.actions.reset.success'))
                    ->success()
                    ->send();
            })
            ->requiresConfirmation()
            ->modalHeading(trans('user::two_factor.actions.reset.modal_heading'))
            ->modalDescription(trans('user::two_factor.actions.reset.modal_description'))
            ->modalSubmitActionLabel(trans('user::two_factor.actions.reset.submit_label'));
    }

    /**
     * Ottieni il nome predefinito dell'azione.
     */
    public static function getDefaultName(): ?string
    {
        return 'reset_two_factor';
    }
}
