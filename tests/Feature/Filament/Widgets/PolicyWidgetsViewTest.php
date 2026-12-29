<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Modules\Tenant\Actions\Markdown\GetLocalizedMarkdownPathAction;
use Modules\User\Filament\Widgets\PrivacyPolicyWidget;
use Modules\User\Filament\Widgets\TermsOfServiceWidget;
use Modules\User\Tests\TestCase;

use function Safe\getmypid;

uses(TestCase::class);

/*
 * #1357: le due viste usavano `prose` del plugin Typography, che i pannelli non caricano, e la privacy policy
 * affidava il testo a `v-html` di Vue, che in Livewire non stampa nulla. Ora `fi-prose` di Filament e il testo
 * arriva davvero nella pagina.
 */
test('la vista della privacy policy stampa il testo dentro fi-prose', function (): void {
    $html = view('user::filament.widgets.privacy-policy', ['terms' => '<h2>Titolare del trattamento</h2>'])->render();

    expect($html)
        ->toContain('class="fi-prose max-w-none"')
        ->toContain('<h2>Titolare del trattamento</h2>')
        ->not->toContain('v-html');
});

test('la vista dei termini di servizio usa fi-prose e tiene il testo escapato', function (): void {
    $html = view('user::filament.widgets.terms-of-service', ['terms' => 'Termini <b>validi</b>'])->render();

    expect($html)
        ->toContain('class="fi-prose max-w-none"')
        ->toContain('Termini &lt;b&gt;validi&lt;/b&gt;');
});

/*
 * Il widget leggeva `resource_path('markdown/privacy-policy.md')`, cartella che nel repo non c'e': il pannello andava
 * in errore. Ora il testo e' il policy.md del tenant (GetLocalizedMarkdownPathAction, come il vecchio Livewire), e
 * senza file il widget dice che l'informativa non e' configurata.
 */
function policyWidgetsFixtureDir(): string
{
    return storage_path('framework/testing/policy-widgets-'.getmypid());
}

/**
 * Il widget come lo monta Livewire, con il percorso del policy.md deciso dal test.
 */
function renderPrivacyPolicyWidgetWithPath(string $path): string
{
    $action = Mockery::mock(GetLocalizedMarkdownPathAction::class);
    $action->shouldReceive('execute')->once()->with('policy.md')->andReturn($path);
    app()->instance(GetLocalizedMarkdownPathAction::class, $action);

    return Livewire::test(PrivacyPolicyWidget::class)->html();
}

afterEach(function (): void {
    File::deleteDirectory(policyWidgetsFixtureDir());
});

test('il widget privacy stampa il policy.md del tenant convertito da markdown', function (): void {
    $file = policyWidgetsFixtureDir().'/policy.md';
    File::ensureDirectoryExists(dirname($file));
    File::put($file, "## Titolare del trattamento\n\nTesto di **prova** dell'informativa.\n\n<script>alert(1)</script>\n");

    $html = renderPrivacyPolicyWidgetWithPath($file);

    expect($html)
        ->toContain('<h2>Titolare del trattamento</h2>')
        ->toContain('<strong>prova</strong>')
        // L'HTML grezzo del file non arriva nella pagina: la vista stampa senza escape.
        ->not->toContain('<script>alert(1)</script>')
        ->not->toContain(e(__('user::profile.privacy_policy.not_configured')));
});

test('il widget privacy senza policy.md mostra il messaggio tradotto e non lancia eccezioni', function (string $locale, string $expected): void {
    app()->setLocale($locale);

    // '#' e' cio' che l'action restituisce quando nessun percorso del tenant esiste.
    $html = renderPrivacyPolicyWidgetWithPath('#');

    expect($html)
        ->toContain('role="status"')
        ->toContain(e($expected))
        ->not->toContain('fi-prose');
})->with([
    'it' => ['it', 'L\'informativa sulla privacy non è ancora stata configurata per questo sito.'],
    'en' => ['en', 'The privacy policy has not been configured for this site yet.'],
    'de' => ['de', 'Die Datenschutzerklärung wurde für diese Website noch nicht eingerichtet.'],
]);

test('il widget privacy tratta un policy.md vuoto o sparito come non configurato', function (): void {
    $empty = policyWidgetsFixtureDir().'/vuoto.md';
    File::ensureDirectoryExists(dirname($empty));
    File::put($empty, "  \n");

    expect(renderPrivacyPolicyWidgetWithPath($empty))->toContain(e(__('user::profile.privacy_policy.not_configured')))
        ->and(renderPrivacyPolicyWidgetWithPath(policyWidgetsFixtureDir().'/mai-creato.md'))->toContain(e(__('user::profile.privacy_policy.not_configured')));
});

test('il widget dei termini senza testo configurato mostra il messaggio tradotto', function (string $locale, string $expected): void {
    app()->setLocale($locale);
    config(['terms-of-service.text' => null]);

    expect(Livewire::test(TermsOfServiceWidget::class)->html())
        ->toContain('role="status"')
        ->toContain(e($expected))
        ->not->toContain('fi-prose');
})->with([
    'it' => ['it', 'I termini di servizio non sono ancora stati configurati per questo sito.'],
    'en' => ['en', 'The terms of service have not been configured for this site yet.'],
    'de' => ['de', 'Die Nutzungsbedingungen wurden für diese Website noch nicht eingerichtet.'],
]);

test('il widget dei termini stampa il testo della config, escapato', function (): void {
    config(['terms-of-service.text' => 'Termini <b>validi</b>']);

    expect(Livewire::test(TermsOfServiceWidget::class)->html())
        ->toContain('Termini &lt;b&gt;validi&lt;/b&gt;')
        ->not->toContain(e(__('user::terms_of_service.not_configured')));
});
