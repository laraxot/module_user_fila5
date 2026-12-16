<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

use Illuminate\Support\Arr;
use Modules\User\Models\SsoProvider;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/get-domain-allow-list-action.md
 *
 * @contract docs/contracts/get-domain-allow-list-action.md
 */
class GetDomainAllowListAction
{
    use QueueableAction;

    public function __construct(
        private readonly Arr $arrHelper,
    ) {}

    /**
     * Domini ammessi: config `socialite.domain_allowlist` **più** la whitelist
     * del provider SSO richiesto, quando presente.
     *
     * Prima del 2026-12-02 la colonna DB non veniva mai letta (module_quaeris_fila5#121).
     * Lista vuota da entrambe le fonti = nessun vincolo, salvo
     * `socialite.require_domain_allowlist` (fail-closed opt-in, #121).
     *
     * @return array<int, string>
     */
    public function execute(?string $provider = null): array
    {
        $fromConfig = $this->normalizeList(config('socialite.domain_allowlist', []));
        $fromProviders = $this->domainsFromActiveSsoProviders($provider);

        return array_values(array_unique([...$fromConfig, ...$fromProviders]));
    }

    /**
     * @return array<int, string>
     */
    private function domainsFromActiveSsoProviders(?string $provider): array
    {
        try {
            $query = SsoProvider::query()->where('is_active', true);
            if ($provider !== null && $provider !== '') {
                // Solo `name` (module_quaeris_fila5#121): `type` e' la categoria
                // (saml/oidc/oauth), agganciare per categoria unirebbe le whitelist di
                // tutti i gestori attivi di quel tipo e autorizzerebbe domini altrui.
                $query->where('name', $provider);
            }
            $providers = $query->get(['domain_whitelist']);
        } catch (\Throwable) {
            // Tabella assente in ambienti senza migrazioni User: non bloccare il login.
            return [];
        }

        $domains = [];
        foreach ($providers as $provider) {
            $whitelist = $provider->domain_whitelist;
            if (! is_array($whitelist)) {
                continue;
            }

            foreach ($whitelist as $key => $value) {
                // KeyValue Filament può salvare domain => true oppure lista di stringhe.
                // Stessa normalizzazione del modello: maiuscole/spazi/@ iniziale
                // in tabella non devono decidere diversamente dal cancello.
                foreach ([$key, $value] as $entry) {
                    if (is_string($entry) && ! is_numeric($entry)) {
                        $normalized = SsoProvider::normalizeDomain($entry);
                        if ($normalized !== null) {
                            $domains[] = $normalized;
                        }
                    }
                }
            }
        }

        return array_values(array_unique($domains));
    }

    /**
     * @return array<int, string>
     */
    private function normalizeList(mixed $res): array
    {
        if (\is_string($res)) {
            $normalized = SsoProvider::normalizeDomain($res);

            return $normalized === null ? [] : $this->arrHelper->wrap($normalized);
        }

        if (! \is_array($res)) {
            return [];
        }

        // Normalizzate come le voci di tabella: una config `Gestore.IT` o
        // `@gestore.it` deve combaciare col dominio abbassato dell'email,
        // altrimenti il filtro e' chiuso per refuso e aperto in tabella.
        return array_values(array_unique(array_filter(array_map(
            static fn (mixed $item): ?string => \is_scalar($item) || $item instanceof \Stringable
                ? SsoProvider::normalizeDomain((string) $item)
                : null,
            $res
        ), static fn (?string $item): bool => $item !== null)));
    }
}
