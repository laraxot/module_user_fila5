<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Volt\Component;
use Modules\Gdpr\Actions\Account\DeleteAccountAction;
use Modules\User\Actions\Auth\ChangeOwnPasswordAction;
use Modules\User\Actions\Auth\ConfirmCurrentPasswordAction;
use Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction;
use Modules\User\Enums\AuthThrottleScope;
use Modules\User\Http\Livewire\Concerns\RequiresMultiFactorChallenge;
use Modules\User\Http\Middleware\EnsureVerifiedIdentity;
use Modules\User\Models\BaseUser;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

name('profile.edit');
middleware(['auth', EnsureVerifiedIdentity::class]);

/*
 * Ogni azione lavora sull'utente in sessione: il browser non invia mai un identificativo da fidarsi.
 * Gli errori di validazione arrivano ai campi; quelli imprevisti alla pagina di errore, non a un testo tecnico (#1293).
 */
new class extends Component {
    use RequiresMultiFactorChallenge;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    /** Password attuale, richiesta solo se cambia l'indirizzo. */
    public string $email_password = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $delete_password = '';

    /** Esito annunciato in `role="status"`. */
    public string $outcome = '';

    public function mount(): void
    {
        $user = $this->user();
        // Nome e cognome possono mancare (es. account creato da un amministratore): si completano qui.
        $this->first_name = (string) $user->first_name;
        $this->last_name = (string) $user->last_name;
        $this->email = (string) $user->email;
    }

    public function updateProfile(): void
    {
        $this->outcome = '';
        $this->email = Str::lower(trim($this->email));
        $user = $this->user();
        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        // Senza distinguere le maiuscole: gli indirizzi gia' salvati possono averne e non sono un indirizzo nuovo.
        $emailChanged = Str::lower((string) $user->email) !== $validated['email'];
        if ($emailChanged) {
            // Chi cambia l'indirizzo puo' poi reimpostare la password: da una sessione lasciata aperta sarebbe un furto dell'account.
            app(ConfirmCurrentPasswordAction::class)->execute($user, $this->email_password, 'email_password');
            // Solo dopo la password: altrimenti il profilo direbbe a chiunque quali indirizzi hanno un account (#1310).
            // La classe, non la tabella: gli utenti stanno su una connessione propria.
            $this->validate(['email' => [Rule::unique($user::class)->ignore($user->getKey())]]);
            // Lo stesso freno del reinvio: alternando due indirizzi si manderebbero mail a caselle altrui senza limite.
            $secondsToWait = app(ConsumeAuthSubmissionSlotAction::class)->execute(AuthThrottleScope::VerifyEmail, $validated['email'], request()->ip());
            if ($secondsToWait > 0) {
                $this->addError('email', __('user::throttle.auth_form.retry.message', ['seconds' => $secondsToWait]));

                return;
            }
        }

        $user->fill($validated);
        if ($emailChanged) {
            $user->email_verified_at = null;
        }
        $user->save();

        if ($emailChanged && $user instanceof MustVerifyEmail) {
            $user->sendEmailVerificationNotification();
        }

        $this->reset('email_password');
        $this->outcome = __('user::profile_edit.outcomes.'.($emailChanged ? 'email_changed' : 'profile_updated'));
    }

    public function updatePassword(): void
    {
        $this->outcome = '';
        $user = $this->user();
        app(ConfirmCurrentPasswordAction::class)->execute($user, $this->current_password, 'current_password');
        $this->validate(['password' => ['required', 'confirmed', 'different:current_password', Password::default()]]);
        app(ChangeOwnPasswordAction::class)->execute($user, $this->password);

        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->outcome = __('user::profile_edit.outcomes.password_updated');
    }

    public function deleteAccount(): void
    {
        $this->outcome = '';
        $user = $this->user();
        app(ConfirmCurrentPasswordAction::class)->execute($user, $this->delete_password, 'delete_password');
        Gate::authorize('deleteOwnAccount', $user);
        // Percorso GDPR del front office: chiude l'account, revoca consensi e token ed esce dalla sessione.
        app(DeleteAccountAction::class)->execute($user);

        $this->redirect(url('/'.app()->getLocale()));
    }

    private function user(): BaseUser
    {
        $user = Auth::user();
        abort_unless($user instanceof BaseUser, 403);

        return $user;
    }
};

?>

<x-layouts.app :title="__('user::common.nav.profile.label')">
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('user::common.nav.profile.label') }}</h1>
    </x-slot>

    @volt('profile.edit')
        <div class="mx-auto max-w-3xl space-y-6 px-4 py-8 sm:px-6">
            {{-- Regione sempre presente: un role="status" inserito gia' pieno non viene letto da tutti gli screen reader. --}}
            <div role="status">
                @if ($outcome !== '')
                    <p class="rounded-lg bg-green-50 p-4 text-green-900">{{ $outcome }}</p>
                @endif
            </div>

            <section aria-labelledby="profile-information" class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
                <h2 id="profile-information" class="text-lg font-semibold text-gray-900">{{ __('user::profile_edit.sections.profile_information.title') }}</h2>
                <p class="mt-1 text-sm text-gray-700">{{ __('user::profile_edit.sections.profile_information.description') }}</p>

                <form wire:submit="updateProfile" class="mt-6 space-y-6">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <x-ui.input :label="__('user::profile_edit.fields.first_name.label')" id="first_name" name="first_name" wire:model="first_name" maxlength="100" autocomplete="given-name" />
                        <x-ui.input :label="__('user::profile_edit.fields.last_name.label')" id="last_name" name="last_name" wire:model="last_name" maxlength="100" autocomplete="family-name" />
                    </div>
                    <x-ui.input :label="__('user::user_form.fields.email.label')" type="email" id="email" name="email" wire:model="email" maxlength="255" autocomplete="email" />
                    <x-ui.input :label="__('user::profile_edit.fields.email_password.label')" :required="false" type="password" id="email_password" name="email_password" wire:model="email_password" autocomplete="current-password" />
                    <button type="submit" wire:loading.attr="disabled" class="min-h-[44px] rounded-lg bg-primary-700 px-5 py-3 font-semibold text-white hover:bg-primary-800 disabled:opacity-50">{{ __('user::profile_edit.actions.update_profile.label') }}</button>
                </form>
            </section>

            <section aria-labelledby="profile-password" class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
                <h2 id="profile-password" class="text-lg font-semibold text-gray-900">{{ __('user::profile_edit.actions.update_password.label') }}</h2>
                <p class="mt-1 text-sm text-gray-700">{{ __('user::profile_edit.sections.update_password.description') }}</p>

                <form wire:submit="updatePassword" class="mt-6 space-y-6">
                    <x-ui.input :label="__('user::profile_edit.fields.current_password.label')" type="password" id="current_password" name="current_password" wire:model="current_password" autocomplete="current-password" />
                    <x-ui.input :label="__('user::profile_edit.fields.new_password.label')" type="password" id="password" name="password" wire:model="password" autocomplete="new-password" />
                    <x-ui.input :label="__('user::profile_edit.fields.confirm_new_password.label')" type="password" id="password_confirmation" name="password_confirmation" wire:model="password_confirmation" autocomplete="new-password" />
                    <button type="submit" wire:loading.attr="disabled" class="min-h-[44px] rounded-lg bg-primary-700 px-5 py-3 font-semibold text-white hover:bg-primary-800 disabled:opacity-50">{{ __('user::profile_edit.actions.update_password.label') }}</button>
                </form>
            </section>

            <section aria-labelledby="profile-delete" class="rounded-lg border border-red-300 bg-white p-4 shadow-sm sm:p-8">
                <h2 id="profile-delete" class="text-lg font-semibold text-gray-900">{{ __('user::profile_edit.actions.delete_account.label') }}</h2>
                <p class="mt-1 text-sm text-gray-700">{{ __('user::profile_edit.sections.delete_account.description') }}</p>

                <form wire:submit="deleteAccount" wire:confirm="{{ __('user::profile_edit.modal.delete_confirmation.title') }}" class="mt-6 space-y-6">
                    <x-ui.input :label="__('user::profile_edit.modal.delete_confirmation.placeholder')" type="password" id="delete_password" name="delete_password" wire:model="delete_password" autocomplete="current-password" />
                    <button type="submit" wire:loading.attr="disabled" class="min-h-[44px] rounded-lg bg-red-700 px-5 py-3 font-semibold text-white hover:bg-red-800 disabled:opacity-50">{{ __('user::profile_edit.actions.delete_account.label') }}</button>
                </form>
            </section>
        </div>
    @endvolt
</x-layouts.app>
