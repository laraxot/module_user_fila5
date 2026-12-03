<?php

declare(strict_types=1);

namespace Modules\User\Filament\Pages\Auth;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Modules\User\Datas\PasswordData;
use Modules\Xot\Filament\Pages\Auth\XotBaseEditProfile;

/**
 * Pagina profilo di tutti i pannelli (`XotBasePanelProvider::panel()`, `->profile(...)`).
 *
 * E' il posto dove l'utente gestisce il secondo fattore: Filament ci aggiunge da se' la sezione
 * MFA (attivare l'app di autenticazione, rigenerare i codici di recupero, cambiare telefono).
 * Senza questa pagina l'MFA obbligatoria non aveva una superficie di gestione
 * (module_quaeris_fila5#118, REQ-02 della gara Viveracqua).
 *
 * Prima la classe sovrascriveva `getFormSchema()`, che in Filament 5 nessuno chiama: la regola
 * delle password del progetto non si applicava. Ora passa da `getPasswordFormComponent()`, che
 * `form()` usa davvero.
 */
class EditProfile extends XotBaseEditProfile
{
    protected function getPasswordFormComponent(): Component
    {
        $component = parent::getPasswordFormComponent();

        if ($component instanceof TextInput) {
            $passwordData = PasswordData::make();
            $component
                ->rule($passwordData->getPasswordRule())
                ->helperText($passwordData->getHelperText());
        }

        return $component;
    }

    /**
     * Una password scelta qui e' una credenziale nuova: chiude anche l'OTP, altrimenti
     * `PasswordExpiryMiddleware` continuerebbe a chiederne il cambio (module_quaeris_fila5#119).
     * La nuova scadenza la calcola `HasPasswordExpiry` sul modello.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(#[\SensitiveParameter] array $data): array
    {
        $data = parent::mutateFormDataBeforeSave($data);

        if (filled($data['password'] ?? null)) {
            $data['is_otp'] = false;
            $data['otp_expires_at'] = null;
        }

        return $data;
    }
}
