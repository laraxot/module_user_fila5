<?php

declare(strict_types=1);

namespace Modules\User\Filament\Widgets\Auth\Schemas;

use Modules\User\Filament\Resources\UserResource\Schemas\UserForm as ResourceUserForm;

/**
 * Nome di un tempo, tenuto per gli altri progetti che usano il modulo (ADR Quaeris 0249): i campi stanno in un posto solo.
 *
 * Prima era una copia con regole piu' deboli: password di 8 caratteri senza criteri e doppia cifratura al reset.
 *
 * @deprecated usare ResourceUserForm
 * @see ResourceUserForm
 */
class UserForm extends ResourceUserForm
{
    // ...
}
