<?php

declare(strict_types=1);
?>
{{-- Classi Tailwind del tema: prima erano Bootstrap e il front office Zero non le ha (#1293). --}}
<div>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p role="status" class="text-gray-700">
            {{ trans_choice('user::notifications_center.summary.unread.text', $unreadCount, ['count' => $unreadCount]) }}
        </p>
        @if ($unreadCount > 0)
            <button type="button" wire:click="markAllAsRead" class="min-h-[44px] rounded-lg border border-gray-500 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-50">
                {{ __('user::notifications_center.actions.mark_all_read.label') }}
            </button>
        @endif
    </div>

    @if ($notifications->isEmpty())
        <p class="py-8 text-center text-gray-700">{{ __('user::notifications_center.empty.text.label') }}</p>
    @else
        <ul class="mt-6 divide-y divide-gray-200">
            @foreach ($notifications as $notification)
                @php
                    $payload = is_array($notification->data) ? $notification->data : [];
                    $title = (string) ($payload['title'] ?? $payload['subject'] ?? class_basename((string) $notification->type));
                    $body = (string) ($payload['body'] ?? $payload['message'] ?? '');
                    $actionUrl = $payload['action_url'] ?? $payload['url'] ?? null;
                    // Solo collegamenti web o interni: niente `javascript:` da un payload.
                    $actionUrl = is_string($actionUrl) && preg_match('#^(https?://|/(?!/))#i', $actionUrl) === 1 ? $actionUrl : null;
                @endphp
                <li wire:key="notification-{{ $notification->id }}" class="flex flex-wrap items-start justify-between gap-3 py-4">
                    <div class="min-w-0 flex-1 basis-60">
                        <h2 class="break-words font-semibold text-gray-900">
                            {{ $title }}
                            @if ($notification->read_at === null)
                                <span class="ml-2 inline-block rounded-full bg-primary-100 px-2 py-0.5 text-xs font-medium text-primary-900">{{ __('user::notifications_center.badge.unread.label') }}</span>
                            @endif
                        </h2>
                        @if ($body !== '')
                            <p class="mt-1 break-words text-gray-700">{{ $body }}</p>
                        @endif
                        <p class="mt-1 text-sm text-gray-600">{{ $notification->created_at?->diffForHumans() }}</p>
                        @if ($actionUrl !== null)
                            <a href="{{ $actionUrl }}" class="inline-flex min-h-[44px] items-center font-medium text-primary-800 underline underline-offset-4">{{ __('user::notifications_center.actions.open_link.label') }}<span class="sr-only">: {{ $title }}</span></a>
                        @endif
                    </div>
                    @if ($notification->read_at === null)
                        <button type="button" wire:click="markAsRead('{{ $notification->id }}')" class="min-h-[44px] rounded-lg border border-gray-500 px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-50">{{ __('user::notifications_center.actions.mark_read.label') }}<span class="sr-only">: {{ $title }}</span></button>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</div>
