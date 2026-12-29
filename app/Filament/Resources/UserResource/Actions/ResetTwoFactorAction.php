<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Actions;

use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Support\Facades\Gate;
use Modules\User\Actions\Auth\GetTwoFactorStatusAction;
use Modules\User\Actions\Auth\ResetAppAuthenticationAction;
use Modules\User\Enums\TwoFactorStatus;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Actions\XotBaseAction;

/**
 * Azione Filament per azzerare la 2FA di un utente che ha perso telefono e codici di recupero.
 *
 * La logica sta in {@see ResetAppAuthenticationAction} (la stessa del comando console
 * `user:reset-mfa`); qui solo conferma, riferimento della richiesta (obbligatorio come il
 * `--ticket` del comando), autorizzazione e notifica. Prima del reset
 * l'identita' va verificata con la procedura `Modules/Quaeris/docs/gara/gestione-account.md`.
 * Autorizzazione dedicata `resetTwoFactor`, non `update`: mai su se stessi, mai su un
 * super-admin da parte di un amministratore (laraxot/module_quaeris_fila5#84/#191).
 */
class ResetTwoFactorAction extends XotBaseAction
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->tooltip(trans('user::two_factor.actions.reset.tooltip'))
            ->icon('heroicon-o-shield-exclamation')
            // UserContract, mai la classe concreta del modulo: il record e' il
            // model utente canonico di progetto (config auth), fratello di
            // Modules\User\Models\User sotto BaseUser, non una sua sottoclasse.
            ->visible(static fn (UserContract $record): bool => $record instanceof HasAppAuthentication
                && Gate::allows('resetTwoFactor', $record)
                && app(GetTwoFactorStatusAction::class)->execute($record) === TwoFactorStatus::Enabled)
            ->schema([
                TextInput::make('ticket')
                    ->label(trans('user::two_factor.fields.ticket.label'))
                    ->helperText(trans('user::two_factor.fields.ticket.helper_text'))
                    ->required()
                    ->regex(ResetAppAuthenticationAction::TICKET_PATTERN)
                    ->validationMessages(['regex' => trans('user::two_factor.fields.ticket.invalid')]),
            ])
            ->action(static function (UserContract $record, array $data): void {
                Gate::authorize('resetTwoFactor', $record);

                if (! $record instanceof HasAppAuthentication || ! $record instanceof HasAppAuthenticationRecovery) {
                    throw new \RuntimeException('Il model utente non supporta il reset del secondo fattore.');
                }

                app(ResetAppAuthenticationAction::class)->execute($record, 'panel', SafeStringCastAction::cast($data['ticket'] ?? null));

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
