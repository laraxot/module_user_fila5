{{--
  Verifica email — contenuto di riserva della pagina `auth/verify` del modulo User, usato quando il tema pubblico
  non ha `components/pages/auth/verify` (es. TwentyOne). Senza, la pagina andava in errore "View not found".
  Logica: `resend()` e `changeEmail()` del componente Volt della pagina. Solo HTML semplice: lo stile lo dà il layout del tema.
--}}
<section class="mx-auto max-w-md space-y-4 px-4 py-12" aria-labelledby="auth-verify-heading">
    <h1 id="auth-verify-heading" class="text-2xl font-bold">{{ __('user::auth_pages.sections.verify.title') }}</h1>
    <p>{{ __('user::auth_pages.verify.check_email.description') }}</p>

    @if (session('resent'))
        <p role="status" aria-live="polite">{{ __('user::auth_pages.verify.resent.message') }}</p>
    @endif
    @error('resend')
        <p role="alert" class="text-red-800">{{ $message }}</p>
    @enderror

    <p>
        {{ __('user::auth_pages.verify.not_received.message') }}
        <button type="button" class="underline" wire:click="resend" wire:loading.attr="disabled" wire:target="resend">
            {{ __('user::auth_pages.verify.request_another.label') }}
        </button>.
    </p>

    <section class="space-y-4 border-t border-gray-300 pt-6" aria-labelledby="auth-verify-change-email">
        <h2 id="auth-verify-change-email" class="text-lg font-semibold">{{ __('user::auth_pages.verify.change_email.title') }}</h2>
        <p class="break-words">{{ __('user::auth_pages.verify.change_email.description', ['email' => auth()->user()?->email]) }}</p>

        {{-- Regione sempre presente: un role="status" inserito gia' pieno non viene letto da tutti gli screen reader. --}}
        <div role="status">
            @if ($emailChanged)
                <p class="rounded-lg bg-green-50 p-4 text-green-900">{{ __('user::auth_pages.verify.change_email.done') }}</p>
            @elseif ($sendFailed)
                <p class="rounded-lg bg-amber-50 p-4 text-amber-900">{{ __('user::auth_pages.verify.change_email.send_failed') }}</p>
            @endif
        </div>

        <form wire:submit="changeEmail" class="space-y-4">
            <x-ui.input :label="__('user::auth_pages.verify.change_email.new_email.label')" type="email" id="new_email" name="new_email" wire:model="new_email" maxlength="255" autocomplete="email" />
            <x-ui.input :label="__('user::profile_edit.fields.current_password.label')" type="password" id="email_password" name="email_password" wire:model="email_password" autocomplete="current-password" />
            <button type="submit" wire:loading.attr="disabled" wire:target="changeEmail" class="min-h-[44px] rounded-lg bg-primary-700 px-5 py-3 font-semibold text-white hover:bg-primary-800 disabled:opacity-50">{{ __('user::auth_pages.verify.change_email.submit.label') }}</button>
        </form>
    </section>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="underline">{{ __('user::auth_pages.verify.sign_out.label') }}</button>
    </form>
</section>
