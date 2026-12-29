<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Livewire\Volt\Component;
use Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction;
use Modules\User\Actions\Auth\GetPostLoginUrlAction;
use Modules\User\Actions\Auth\ResendEmailVerificationAction;
use Modules\User\Enums\AuthThrottleScope;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

// Niente throttle sulla pagina: chi non e' verificato ci arriva da ogni pagina protetta e alla settima vedeva un 429,
// mentre il reinvio passa da Livewire e non era limitato. Il freno sta in resend().
middleware('auth');
name('verification.notice');

new class extends Component {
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
