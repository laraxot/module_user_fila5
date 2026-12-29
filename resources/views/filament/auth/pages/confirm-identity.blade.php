<?php

declare(strict_types=1);
?>
<x-filament-panels::page>
    <div style="display: grid; gap: 1rem; max-width: 28rem">
        @if ($this->canConfirmHere())
            <form wire:submit="confirm" class="fi-sc-form">
                {{ $this->form }}

                <x-filament::actions :actions="$this->getFormActions()" />
            </form>
        @endif

        <form method="POST" action="{{ $this->logoutUrl() }}">
            @csrf
            <x-filament::button type="submit" :color="$this->canConfirmHere() ? 'gray' : 'primary'">
                {{ __('user::confirm_identity.actions.login_again') }}
            </x-filament::button>
        </form>
    </div>
</x-filament-panels::page>
