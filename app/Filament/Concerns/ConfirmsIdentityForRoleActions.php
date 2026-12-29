<?php

declare(strict_types=1);

namespace Modules\User\Filament\Concerns;

use Filament\Actions\Action;
use Modules\User\Actions\Auth\EnsureRecentIdentityConfirmationAction;

/**
 * Azioni che assegnano o tolgono ruoli: chi le usa si autentica di nuovo (discussione 605). All'apertura, per non far
 * perdere quanto scritto nella finestra, e di nuovo prima di eseguire.
 */
trait ConfirmsIdentityForRoleActions
{
    /**
     * @template TAction of Action
     *
     * @param  array<string, TAction>  $actions
     * @return array<string, TAction>
     */
    protected function confirmingIdentity(array $actions): array
    {
        $confirm = static function (): void {
            app(EnsureRecentIdentityConfirmationAction::class)->execute();
        };
        foreach ($actions as $action) {
            $action->beforeFormFilled($confirm)->before($confirm);
        }

        return $actions;
    }
}
