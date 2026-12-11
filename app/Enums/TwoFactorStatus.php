<?php

declare(strict_types=1);

namespace Modules\User\Enums;

/**
 * Stato del secondo fattore (app di autenticazione) di un utente, come lo vede l'amministrazione.
 */
enum TwoFactorStatus: string
{
    case Enabled = 'enabled';
    case Disabled = 'disabled';

    public function label(): string
    {
        return (string) __('user::two_factor.status.'.$this->value);
    }
}
