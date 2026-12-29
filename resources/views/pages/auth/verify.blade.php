<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Livewire\Volt\Component;
use Modules\User\Actions\Auth\ChangeOwnEmailAction;
use Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction;
use Modules\User\Actions\Auth\GetPostLoginUrlAction;
use Modules\User\Actions\Auth\ResendEmailVerificationAction;
use Modules\User\Enums\AuthThrottleScope;
use Modules\User\Http\Livewire\Concerns\RequiresMultiFactorChallenge;
use Modules\Xot\Contracts\UserContract;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

// Niente throttle sulla pagina: chi non e' verificato ci arriva da ogni pagina protetta e alla settima vedeva un 429,
// mentre il reinvio passa da Livewire e non era limitato. Il freno sta in resend().
middleware('auth');
name('verification.notice');

new class extends Component {
    // Da qui si cambia l'indirizzo, quindi vale la regola del profilo: niente con la sola password se c'e' un secondo fattore.
    use RequiresMultiFactorChallenge;

    public string $new_email = '';

    public string $email_password = '';

    /** Vero dopo un cambio riuscito: la vista lo annuncia in `role="status"`. */
    public bool $emailChanged = false;

    /** Vero se l'indirizzo e' cambiato ma la mail non e' partita. */
    public bool $sendFailed = false;

    /** Chi ha scritto male l'indirizzo non riceve la mail e non puo' aprire il profilo: lo corregge qui (#1310). */
    public function changeEmail(): ?RedirectResponse
    {
        $this->reset(['emailChanged', 'sendFailed']);
        $user = auth()->user();
        abort_unless($user instanceof UserContract && $user instanceof Model, 403);

        if ($user->hasVerifiedEmail()) {
            return redirect(app(GetPostLoginUrlAction::class)->execute());
        }

        // Senza, l'errore del tentativo precedente resta a schermo anche dopo la correzione.
        $this->resetErrorBag();
        $sent = app(ChangeOwnEmailAction::class)->execute($user, $this->new_email, $this->email_password, 'new_email', 'email_password', request()->ip());

        $this->reset(['new_email', 'email_password']);
        $this->emailChanged = $sent;
        $this->sendFailed = ! $sent;

        return null;
    }

    public function resend(): ?RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user instanceof MustVerifyEmail, 403);

        if (! $user->hasVerifiedEmail()) {
            $secondsToWait = app(ConsumeAuthSubmissionSlotAction::class)
                ->execute(AuthThrottleScope::VerifyEmail, $user->getEmailForVerification(), request()->ip());
            if ($secondsToWait > 0) {
                $this->addError('resend', __('user::throttle.auth_form.retry.message', ['seconds' => $secondsToWait]));

                return null;
            }
        }

        if (! app(ResendEmailVerificationAction::class)->execute($user)) {
            return redirect(app(GetPostLoginUrlAction::class)->execute());
        }

        $this->dispatch('resent');
        session()->flash('resent');

        return null;
    }
};
?>

{{--
  Verifica email: stesso guscio delle altre pagine di accesso (x-auth.shell via partial, DCP-290).
  Prima era <x-layouts.main> legacy — niente header/footer CMS, card grigia.
  Logica: ResendEmailVerificationAction, con il freno di ConsumeAuthSubmissionSlotAction.
  @volt deve stare direttamente in x-layouts.app: il markup va nel partial del tema attivo.
--}}
<x-layouts.app
    :title="__('user::auth_pages.sections.verify.title')"
    :meta-description="__('user::auth_pages.verify.check_email.description')"
>
    @volt('user.auth.verify')
        <div class="page-content content" data-dc data-slug="auth.verify" data-side="content">
            {{-- il tema può dare il suo contenuto; altrimenti quello di riserva del modulo --}}
            @includeFirst(['pub_theme::components.pages.auth.verify', 'user::partials.auth.verify'])
        </div>
    @endvolt
</x-layouts.app>
