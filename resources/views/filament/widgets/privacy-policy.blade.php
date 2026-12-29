<?php

declare(strict_types=1);
?>
<x-filament::section>
    <x-slot name="heading">
        {{ __('user::profile.privacy_policy.title') }}
    </x-slot>

    <x-slot name="description">
        {{ __('user::profile.privacy_policy.description') }}
    </x-slot>

    @if (filled($terms ?? null))
        {{-- `v-html` era di Vue e in Livewire non stampava nulla. `$terms` e' l'HTML che PrivacyPolicyWidget ricava con Str::markdown() dal policy.md del tenant, senza HTML grezzo, non input utente (#1357). --}}
        <div class="fi-prose max-w-none">
            {!! str($terms)->sanitizeHtml() !!}
        </div>
    @else
        {{-- Nessun policy.md nel tenant: si dice che manca, senza inventare un testo legale. --}}
        <p role="status" class="text-sm text-gray-600 dark:text-gray-400">
            {{ __('user::profile.privacy_policy.not_configured') }}
        </p>
    @endif
</x-filament::section>
