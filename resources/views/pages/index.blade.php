<?php

declare(strict_types=1);
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Livewire\Notifications;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\VerticalAlignment;

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

/** @var array */
//$middleware=TenantService::config('middleware');
//$base_middleware=Arr::get($middleware,'base',[]);
$base_middleware = [];

name('home');
middleware($base_middleware);


// Niente componente Volt vuoto: pagina Folio Blade (come Themes/Zero pages/index),
// cosi' il ramo vetrina puo' rendere il layout completo del tema.

?>

@php
    // Vetrina D1 (#1298 round5): `/{lingua}` e' la home pubblica. Se il contenuto CMS
    // `home` e' vuoto (installazione senza contenuti seedati) la pagina rendeva solo
    // header/nav: nessun h1, nessun footer, axe page-has-heading-one. In quel caso si
    // mostra la vetrina del tema (stessa di `/{lingua}/home`, canonical su `/{lingua}`);
    // con contenuto CMS presente il layout marketing resta invariato.
    $homeContent = app(\Modules\Cms\View\Composers\ThemeComposer::class)->showPageContent('home')->render();
    $homeHasContent = trim(strip_tags($homeContent)) !== ''
        || preg_match('/<(img|video|iframe|svg)\b/i', $homeContent) === 1;
    // Il namespace `pub_theme` non e' registrato su ogni tenant (localhost): la
    // vetrina si risolve dal path del tema pubblico, come fa Folio per /{lingua}/home.
    $themeHome = \Modules\Xot\Datas\XotData::make()->getPubThemeViewPath('pages').'/home.blade.php';
@endphp

@if (! $homeHasContent && is_file($themeHome))
    {!! view()->file($themeHome)->render() !!}
@else
    <x-layouts.marketing>
        <div>
            @if (! $homeHasContent)
                <h1>{{ config('app.name') }}</h1>
            @endif
            {!! $homeContent !!}
        </div>
    </x-layouts.marketing>
@endif
