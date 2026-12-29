<?php

declare(strict_types=1);

namespace Modules\User\Filament\Concerns;

use Illuminate\Support\Facades\Auth;
use Modules\User\Actions\Auth\EnsureRecentIdentityConfirmationAction;
use Modules\User\Models\Role;

/** Pagine da cui si cambiano i ruoli: nuova autenticazione all'apertura e al salvataggio (discussione 605). */
trait ConfirmsIdentityOnRolePages
{
    /** Livewire lo chiama da solo dopo `mount()`. */
    public function mountConfirmsIdentityOnRolePages(): void
    {
        $this->confirmIdentityForRoles();
    }

    protected function beforeValidate(): void
    {
        $this->confirmIdentityForRoles();
    }

    private function confirmIdentityForRoles(): void
    {
        if (Role::mayManageRoles(Auth::user())) {
            app(EnsureRecentIdentityConfirmationAction::class)->execute();
        }
    }
}
