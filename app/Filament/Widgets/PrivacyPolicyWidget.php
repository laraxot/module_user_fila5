<?php

declare(strict_types=1);

namespace Modules\User\Filament\Widgets;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Modules\Tenant\Actions\Markdown\GetLocalizedMarkdownPathAction;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

use function Safe\file_get_contents;

/**
 * PrivacyPolicyWidget: widget per visualizzare la privacy policy nel panel.
 *
 * Sostituisce il vecchio Livewire `Modules\User\Http\Livewire\PrivacyPolicy` e ne riprende il meccanismo:
 * il testo e' un file markdown del tenant, cercato da `GetLocalizedMarkdownPathAction` in quest'ordine:
 *
 *     laravel/config/{tenant}/lang/{locale}/policy.md   (es. config/localhost/lang/it/policy.md)
 *     laravel/config/{tenant}/policy.md                 (ripiego valido per tutte le lingue)
 *
 * E' la stessa cartella dove i tenant tengono gia' `terms.md`. Prima il widget leggeva
 * `resource_path('markdown/privacy-policy.md')`, una cartella che nel repo non esiste: il pannello andava in errore.
 *
 * Il testo dell'informativa e' un atto del titolare del trattamento (titolare, DPO, legale) e nessun tenant
 * oggi ha un `policy.md`: finche' il file non c'e' il widget mostra «informativa non configurata», tradotto,
 * invece di inventare un testo o lanciare un'eccezione. Stessa scelta della pagina pubblica
 * `Modules/Gdpr/resources/views/pages/privacy.blade.php`.
 */
final class PrivacyPolicyWidget extends XotBaseWidget
{
    public function render(): View
    {
        /** @var view-string $viewName */
        $viewName = 'user::filament.widgets.privacy-policy';

        return view($viewName, [
            'terms' => $this->policyHtml(),
        ]);
    }

    /**
     * HTML della policy, oppure null se il tenant non ha ancora il file.
     */
    private function policyHtml(): ?string
    {
        // L'action restituisce '#' quando nessuno dei due percorsi esiste.
        $policyFile = app(GetLocalizedMarkdownPathAction::class)->execute('policy.md');
        if (! is_file($policyFile) || ! is_readable($policyFile)) {
            return null;
        }

        $markdown = trim(file_get_contents($policyFile));
        if ($markdown === '') {
            return null;
        }

        // La vista stampa l'HTML senza escape: l'HTML grezzo scritto nel file viene tolto e i link
        // `javascript:` non passano, cosi' il markdown resta l'unica forma ammessa.
        return Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
