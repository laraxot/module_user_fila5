<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * I pannelli in cui l'utente puo' entrare, come indirizzo => nome.
 *
 * Serve alla pagina d'arrivo dopo l'accesso dal sito, che offriva solo profilo e notifiche: operatori, supervisori e
 * lettori non avevano nessun collegamento al loro lavoro (#1315). Decide `canAccessPanel()`, la stessa regola della porta.
 */
final class GetUserWorkAreasAction
{
    use QueueableAction;

    /** @return array<string, string> */
    public function execute(FilamentUser $user): array
    {
        $areas = [];
        foreach (Filament::getPanels() as $panel) {
            if (! Str::endsWith($panel->getId(), 'admin') || ! $user->canAccessPanel($panel)) {
                continue;
            }
            // Dal pannello principale si raggiungono gli altri: un collegamento basta.
            if ($panel->getId() === 'admin') {
                return [$this->urlOf($panel) => __('user::dashboard.actions.work_area.label')];
            }
            $areas[$this->urlOf($panel)] = __('user::dashboard.actions.work_area.label').' '.Str::studly(Str::before($panel->getId(), '::'));
        }

        return $areas;
    }

    private function urlOf(Panel $panel): string
    {
        return url($panel->getPath());
    }
}
