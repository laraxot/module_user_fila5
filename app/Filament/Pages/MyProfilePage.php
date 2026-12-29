<?php

declare(strict_types=1);

namespace Modules\User\Filament\Pages;

use Filament\Facades\Filament;
use Modules\Xot\Filament\Pages\XotBasePage;

/**
 * Compatibilita' vecchi link: /admin/my-profile-page (e /user/admin/my-profile-page,
 * dove la discovery del modulo User la registra) reindirizza al profilo unico
 * canonico del pannello corrente (/admin/profile, filament.admin.auth.profile).
 *
 * Non e' piu' una superficie profilo: nome/email/password/MFA si gestiscono solo
 * in Modules\User\Filament\Pages\Auth\EditProfile, registrata con ->profile(...)
 * da XotBasePanelProvider (pannelli modulo) e XotBaseMainPanelProvider (root).
 * Rimuovere classe e registrazione quando i log non mostrano piu' il vecchio URL.
 */
class MyProfilePage extends XotBasePage
{
    protected static bool $shouldRegisterNavigation = false;

    public function mount(): void
    {
        $profileUrl = Filament::getCurrentPanel()?->getProfileUrl();

        $this->redirect($profileUrl ?? route('filament.admin.auth.profile'));
    }
}
