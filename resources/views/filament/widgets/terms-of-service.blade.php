<?php

declare(strict_types=1);
?>
<div>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('user::terms_of_service.title') }}
        </x-slot>

        <x-slot name="description">
            {{ __('user::terms_of_service.description') }}
        </x-slot>

        @if (filled($terms ?? null))
            <div class="fi-prose max-w-none">
                {{ $terms }}
            </div>
        @else
            {{-- Come la privacy policy: senza testo configurato lo si dice, invece di un riquadro vuoto. --}}
            <p role="status" class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('user::terms_of_service.not_configured') }}
            </p>
        @endif
    </x-filament::section>
</div>
