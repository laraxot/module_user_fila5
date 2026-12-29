<?php

declare(strict_types=1);
?>
@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'type' => 'text',
    'required' => true,
])

@php
    $wireModel = $attributes->get('wire:model');
    // #521: il messaggio d'errore e' legato al controllo (aria-describedby) e il controllo e' marcato aria-invalid.
    $errorKey = is_string($wireModel) && $wireModel !== '' ? $wireModel : (is_string($name) ? $name : '');
    $errorBase = is_string($id) && $id !== '' ? $id : $errorKey;
    $errorId = $errorBase !== '' ? $errorBase.'-error' : null;
@endphp

<div>
    @if($label)
        <label for="{{ $id ?? '' }}" class="block text-sm font-medium leading-5 text-gray-700 dark:text-gray-300">
            {{ $label  }}
        </label>
    @endif

    <div data-model="{{ $wireModel }}" class="mt-1.5 rounded-md shadow-sm">
        <input {{ $attributes->except('class') }} id="{{ $id ?? '' }}" name="{{ $name ?? '' }}" type="{{ $type ?? '' }}" @required($required) @if($errorKey !== '' && $errors->has($errorKey)) aria-invalid="true" @if($errorId) aria-describedby="{{ $errorId }}" @endif @endif class="appearance-none flex w-full min-h-[44px] px-3 py-2 text-sm bg-white dark:text-gray-300 dark:bg-white/[4%] border rounded-md border-gray-500 dark:border-white/10 ring-offset-background placeholder:text-gray-500 dark:placeholder:text-gray-400 focus:border-primary-700 dark:focus:border-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-700 dark:focus:ring-white/20 disabled:cursor-not-allowed disabled:opacity-50 @error($errorKey) border-red-700 text-red-900 @enderror" />
    </div>

    @error($errorKey)
        <p @if($errorId) id="{{ $errorId }}" @endif class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
