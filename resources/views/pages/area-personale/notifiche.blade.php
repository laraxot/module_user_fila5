<?php

declare(strict_types=1);

use Livewire\Volt\Component;
use Modules\User\Http\Middleware\EnsureVerifiedIdentity;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use function Laravel\Folio\middleware;
use function Laravel\Folio\name;

name('area-personale.notifiche');
// PTVX: Cms assente — auth standard, nessun middleware del modulo Cms.
middleware(['auth', EnsureVerifiedIdentity::class]);

new class extends Component {
    public function mount(): void
    {
        $this->redirect(LaravelLocalization::localizeURL('/notifications'));
    }
};
?>

<x-layouts.app>
    @volt('area-personale.notifiche')
        <div id="main-container" class="container py-4 py-lg-5" aria-hidden="true"></div>
    @endvolt
</x-layouts.app>
