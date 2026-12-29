<?php

declare(strict_types=1);
use Modules\User\Http\Middleware\EnsureVerifiedIdentity;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

name('notifications');
middleware(['web', 'auth', EnsureVerifiedIdentity::class]);

?>

<x-layouts.app>
    <x-slot name="title">
        {{ __('user::notifications_center.page.meta_title.label') }}
    </x-slot>

    <div id="main-container" class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ __('user::notifications_center.page.title.label') }}</h1>
        <p class="mt-2 text-gray-700">{{ __('user::notifications_center.page.description.label') }}</p>

        <div class="mt-8 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
            @livewire(\Modules\User\Filament\Widgets\Auth\NotificationsCenterWidget::class)
        </div>
    </div>
</x-layouts.app>
