<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Illuminate\Database\Eloquent\Collection;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Modules\User\Actions\Socialite\Utils\EmailDomainAnalyzer;
use Modules\User\Models\Role;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\Permission\Guard;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_split;

/**
 * @see docs/contracts/set-default-roles-by-socialite-user-action.md
 *
 * @contract docs/contracts/set-default-roles-by-socialite-user-action.md
 */
class SetDefaultRolesBySocialiteUserAction
{
    use QueueableAction;

    public function execute(string $provider, UserContract $userModel, SocialiteUserContract $oauthUser): void
    {
        $domainAnalyzer = app(EmailDomainAnalyzer::class, [
            'ssoProvider' => $provider,
        ]);
        /** @var Guard $permissionGuard */
        $permissionGuard = app(Guard::class);
        $xotData = XotData::make();

        $defaultUserGuard = $permissionGuard->getDefaultName($xotData->getUserClass());

        $domainAnalyzer->setUser($oauthUser);

        // Identita' malformata: nessun ruolo, nemmeno il minimo. Il cancello
        // (IsUserAllowedAction) la rifiuta gia', ma questa Action e' chiamata
        // anche da Register/Create: il ripiego non deve assegnare accesso a
        // un indirizzo che non e' un'email (#121).
        $email = $oauthUser->getEmail();
        if (! is_string($email) || SsoProvider::emailDomain($email) === null) {
            return;
        }

        // Fail-closed opt-in coerente col cancello: se l'host richiede una
        // allowlist e non ce n'e' nessuna (config e tabella vuote o tabella
        // irraggiungibile), nessun ruolo invece del minimo.
        if ((bool) config('socialite.require_domain_allowlist', false)
            && app(GetDomainAllowListAction::class)->execute($provider) === []) {
            return;
        }

        // Do nothing if users already have some roles
        if ($userModel->roles()->count() > 0) {
            return;
        }

        // Tabella sso_providers prima della config legacy (module_quaeris_fila5#121): la
        // configurazione per gestore sta in tabella (REQ-03), `services.<provider>.email_domains`
        // e' solo un ripiego per gli host che la popolano ancora e non deve scavalcare la mappa
        // del gestore. `null` = provider in tabella con whitelist esplicita che esclude il
        // dominio: nessun ruolo, nemmeno il minimo, altrimenti la whitelist deciderebbe chi
        // entra ma il ripiego darebbe comunque accesso ai pannelli.
        $defaultRoleNames = $this->roleNamesFromSsoProviderTable($provider, $oauthUser);
        if ($defaultRoleNames === null) {
            return;
        }

        if ($defaultRoleNames === []) {
            $defaultRoleNames = $this->roleNamesFromLegacyConfig($provider, $domainAnalyzer);
        }

        // Ruolo minimo documentato invece di zero ruoli (senza ruoli `canAccessPanel()` rifiuta).
        // La chiave e' `socialite.default_role` (config/socialite.php), dove stanno gia'
        // `registration` e `domain_allowlist` che questo stesso flusso legge. Le due chiavi
        // precedenti — `user.default_sso_role` e `permission.default_sso_role` — non potevano
        // esistere: il namespace `user.` di Xot e' `user.<file>.<chiave>`, e `permission.php`
        // e' quello di spatie. Il ripiego era la stringa nel terzo argomento, non configurabile.
        $fallback = config('socialite.default_role');
        $fallbackRoleNames = is_string($fallback) && $fallback !== '' ? [$fallback] : [];

        if ($defaultRoleNames === []) {
            $defaultRoleNames = $fallbackRoleNames;
        }

        if ($defaultRoleNames === []) {
            return;
        }

        $rolesToSet = $this->existingRoles($defaultRoleNames, $defaultUserGuard);

        if ($rolesToSet->isEmpty() && $defaultRoleNames !== $fallbackRoleNames) {
            // Nomi mappati che non sono ruoli esistenti (es. un wildcard `quaeris::op%` in
            // `role_mapping`): il confronto resta esatto, quindi nessun ruolo simile viene
            // assegnato, ma l'utente ammesso non resta con zero ruoli: vale il ruolo minimo
            // (laraxot/module_quaeris_fila5#84, #121).
            $rolesToSet = $this->existingRoles($fallbackRoleNames, $defaultUserGuard);
        }

        if ($rolesToSet->isEmpty()) {
            // Nomi mappati ma nessun ruolo esistente (es. wildcard o refuso in tabella):
            // resta il ruolo minimo, non zero ruoli. La whitelist esplicita che esclude
            // il dominio e' gia' uscita sopra, quindi qui il ripiego non scavalca niente.
            $fallback = config('socialite.default_role');
            if (! is_string($fallback) || $fallback === '' || in_array($fallback, $defaultRoleNames, true)) {
                return;
            }
            $rolesToSet = Role::query()
                ->where('name', $fallback)
                ->where('guard_name', '=', $defaultUserGuard)
                ->get();
            if ($rolesToSet->isEmpty()) {
                return;
            }
        }

        $userModel->assignRole($rolesToSet);
    }

    /**
     * Gruppi dai claim grezzi dell'IdP: `groups`/`roles` (OIDC/SAML via
     * Socialite) e varianti con namespace Auth0 (`https://host/groups`).
     * Valore lista oppure stringa separata da virgola/spazio. Claim assente
     * o di tipo inatteso = nessun gruppo, senza eccezioni nel callback.
     *
     * @return list<string>
     */
    private function groupClaims(SocialiteUserContract $oauthUser): array
    {
        if (! method_exists($oauthUser, 'getRaw')) {
            return [];
        }
        $raw = $oauthUser->getRaw();
        if (! is_array($raw)) {
            return [];
        }

        $groups = [];
        foreach ($raw as $key => $value) {
            if (! is_string($key)) {
                continue;
            }
            $claim = mb_strtolower((string) substr(strrchr('/'.$key, '/') ?: '', 1));
            if (! in_array($claim, ['groups', 'roles'], true)) {
                continue;
            }
            $items = is_array($value) ? $value : (is_string($value) ? preg_split('/[\s,]+/', $value) : []);
            foreach ($items ?: [] as $item) {
                if (is_string($item) && trim($item) !== '') {
                    $groups[] = trim($item);
                }
            }
        }

        return array_values(array_unique($groups));
    }

    /**
     * @param  list<string>  $roleNames
     * @return Collection<int, Role>
     */
    private function existingRoles(array $roleNames, string $guard): Collection
    {
        return Role::query()
            // Role names are identifiers, not LIKE patterns: configuration must not broaden access.
            ->whereIn('name', array_values(array_filter(
                $roleNames,
                static fn (mixed $roleName): bool => is_string($roleName) && $roleName !== ''
            )))
            ->where('guard_name', '=', $guard)
            ->get();
    }

    /**
     * @return list<string>
     */
    private function roleNamesFromLegacyConfig(string $provider, EmailDomainAnalyzer $domainAnalyzer): array
    {
        if ($domainAnalyzer->hasUnrecognizedDomain()) {
            return [];
        }

        $raw = $domainAnalyzer->hasFirstPartyDomain()
            ? config(sprintf('services.%s.email_domains.first_party.role_names_search', $provider))
            : config(sprintf('services.%s.email_domains.client.role_names_search', $provider));

        if (! is_array($raw)) {
            return [];
        }

        return array_values(array_filter(
            $raw,
            static fn (mixed $n): bool => is_string($n) && $n !== ''
        ));
    }

    /**
     * Ruoli dalla tabella, `[]` se nessun provider attivo porta questo nome, `null` se il
     * provider c'e' ma la sua whitelist esplicita esclude il dominio (nessun ripiego).
     *
     * Lookup per solo `name`: `type` e' la categoria (saml/oidc/oauth, vedi il form della
     * Resource), non l'identita' del gestore. Agganciare per categoria legherebbe l'utente
     * al primo provider attivo di quel tipo, con la whitelist e la mappa di un altro gestore.
     *
     * @return list<string>|null
     */
    private function roleNamesFromSsoProviderTable(string $provider, SocialiteUserContract $oauthUser): ?array
    {
        try {
            $sso = SsoProvider::query()
                ->where('is_active', true)
                ->where('name', $provider)
                ->first();
        } catch (\Throwable) {
            return [];
        }

        if (! $sso instanceof SsoProvider) {
            return [];
        }

        $email = $oauthUser->getEmail();
        if (! is_string($email) || $email === '') {
            return [];
        }

        if (! $sso->isAllowedDomain($email)) {
            return null;
        }

        // Gruppi IdP prima del dominio (#84/#121): se il claim porta gruppi
        // e la mappa li copre, vincono loro (confronto esatto in mapRoles()).
        // Gruppi assenti o non mappati ricadono sulla mappa per dominio e
        // poi sul ruolo minimo: mai zero ruoli per un utente ammesso, mai
        // ruoli di un gruppo simile. Le chiavi di role_mapping sono quindi
        // nomi di gruppo OPPURE domini/`*`/`default`: non riusare un dominio
        // come nome di gruppo.
        $groupRoles = $sso->mapRoles($this->groupClaims($oauthUser));
        if ($groupRoles !== []) {
            return $groupRoles;
        }

        // Mapping per dominio, `*`, `default` o elenco: vedi SsoProvider::roleNamesForEmail().
        // Senza ruoli mappati (o con nomi che non sono ruoli) resta il ruolo minimo
        // (`socialite.default_role`) deciso in execute().
        return $sso->roleNamesForEmail($email);
    }
}
