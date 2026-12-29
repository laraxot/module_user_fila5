<?php

declare(strict_types=1);

use Livewire\Volt\Component;
use Modules\User\Actions\Auth\ConfirmCurrentPasswordAction;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

// Si conferma la password dell'utente in sessione: un ospite non ne ha una.
middleware(['auth']);
name('password.confirm');

new class extends Component {
    /** Nessun `#[Validate]`: valida a ogni aggiornamento e direbbe se la password e' giusta senza contare i tentativi (#1310). */
    public string $password = '';

    public function confirm(): void
    {
        $user = auth()->user();
        abort_if($user === null, 403);
        // Senza, l'errore del tentativo precedente resta a schermo anche con la password giusta.
        $this->resetErrorBag();
        app(ConfirmCurrentPasswordAction::class)->execute($user, $this->password, 'password');

        session()->put('auth.password_confirmed_at', time());
        redirect()->intended(route('home'));
    }
};
?>

{{--
  Conferma password: stesso guscio delle altre pagine di accesso (x-auth.shell via partial, DCP-290).
  Prima era <x-layouts.main> legacy — niente header/footer CMS, card grigia.
  Logica invariata: `auth.password_confirmed_at` + redirect()->intended.
  @volt deve stare direttamente in x-layouts.app: il markup va nel partial del tema attivo.
--}}
<x-layouts.app
    :title="__('user::auth_pages.sections.password_confirm.title')"
    :meta-description="__('user::auth_pages.sections.password_confirm.description')"
>
    @volt('user.auth.password.confirm')
        <div class="page-content content" data-dc data-slug="auth.password.confirm" data-side="content">
            @includeFirst(['pub_theme::components.pages.auth.password-confirm', 'user::partials.auth.password-confirm'])
        </div>
    @endvolt
</x-layouts.app>
