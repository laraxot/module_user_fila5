<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

use Illuminate\Database\Eloquent\Builder;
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
     * Lista vuota da entrambe le fonti = nessun vincolo (comportamento precedente
     * quando config era `[]`).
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
                $query->where(static function (Builder $builder) use ($provider): void {
                    $builder->where('name', $provider)->orWhere('type', $provider);
                });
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
                if (is_string($key) && $key !== '' && ! is_numeric($key)) {
                    $domains[] = mb_strtolower($key);
                }
                if (is_string($value) && $value !== '') {
                    $domains[] = mb_strtolower($value);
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
            return $this->arrHelper->wrap($res);
        }

        if (! \is_array($res)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn (mixed $item): ?string => \is_scalar($item) || $item instanceof \Stringable ? (string) $item : null,
            $res
        ), static fn (?string $item): bool => $item !== null && $item !== ''));
    }
}
