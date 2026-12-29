<?php

declare(strict_types=1);
use Filament\Models\Contracts\FilamentUser;
use Modules\User\Actions\Auth\GetUserWorkAreasAction;
use Modules\User\Http\Middleware\EnsureVerifiedIdentity;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

name('dashboard');
middleware(['auth', EnsureVerifiedIdentity::class]);
?>

<x-layouts.app :title="__('user::dashboard.title')">
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
            {{ __('user::dashboard.title') }}
        </h1>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <p class="max-w-3xl text-base text-gray-700 dark:text-gray-300">{{ __('user::dashboard.intro.description') }}</p>

        {{-- Il questionario non ha un indirizzo generico: si apre dal link
             personale ricevuto (CAWI) o dal QR in sede (CASI), entrambi con
             token monouso. Qui si spiega come arrivarci, senza un pulsante
             finto verso una rotta che risponderebbe 404. --}}
        <section aria-labelledby="dashboard-questionnaire-title" class="mt-6 rounded-lg border border-blue-200 bg-blue-50 p-6 dark:border-blue-900 dark:bg-blue-950">
            <h2 id="dashboard-questionnaire-title" class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('user::dashboard.questionnaire.title') }}</h2>
            <p class="mt-2 max-w-3xl text-sm text-gray-700 dark:text-gray-300">{{ __('user::dashboard.questionnaire.description') }}</p>
        </section>

        <ul class="mt-6 grid gap-4 sm:grid-cols-2">
            @foreach ([
                ...(auth()->user() instanceof FilamentUser ? app(GetUserWorkAreasAction::class)->execute(auth()->user()) : []),
                route('profile.edit') => __('user::dashboard.actions.profile.label'),
                route('notifications') => __('user::notifications_center.page.title.label'),
            ] as $url => $label)
                <li>
                    <a href="{{ $url }}" class="flex min-h-11 items-center justify-between gap-4 rounded-lg border border-gray-200 bg-white p-6 font-medium text-gray-900 hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-700 focus-visible:ring-offset-2 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:hover:bg-gray-800">
                        <span>{{ $label }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</x-layouts.app>
