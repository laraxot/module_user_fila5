<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Illuminate\Contracts\Database\Query\Builder;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Modules\User\Actions\Socialite\Utils\EmailDomainAnalyzer;
use Modules\User\Models\Role;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\Permission\Guard;
use Spatie\QueueableAction\QueueableAction;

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

        // Do nothing if users already have some roles
        if ($userModel->roles()->count() > 0) {
            return;
        }

        $defaultRoleNames = $this->roleNamesFromLegacyConfig($provider, $domainAnalyzer);

        // Tabella sso_providers: role_mapping e dominio (module_quaeris_fila5#121).
        // La chiave services.<provider>.email_domains spesso non esiste nel progetto.
        if ($defaultRoleNames === []) {
            $defaultRoleNames = $this->roleNamesFromSsoProviderTable($provider, $oauthUser);
        }

        if ($defaultRoleNames === []) {
            // Ruolo minimo documentato invece di zero ruoli (altrimenti access panel fallisce).
            $fallback = config('user.default_sso_role', config('permission.default_sso_role', 'user'));
            if (is_string($fallback) && $fallback !== '') {
                $defaultRoleNames = [$fallback];
            }
        }

        if ($defaultRoleNames === []) {
            return;
        }

        $rolesToSet = Role::query()
            ->where(static function (Builder $query) use ($defaultRoleNames): void {
                foreach ($defaultRoleNames as $roleName) {
                    if (! is_string($roleName) || $roleName === '') {
                        continue;
                    }
                    $query->orWhere('name', 'LIKE', $roleName);
                }
            })
            ->where('guard_name', '=', $defaultUserGuard)
            ->get();

        if ($rolesToSet->isEmpty()) {
            return;
        }

        $userModel->assignRole($rolesToSet);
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
     * @return list<string>
     */
    private function roleNamesFromSsoProviderTable(string $provider, SocialiteUserContract $oauthUser): array
    {
        try {
            $sso = SsoProvider::query()
                ->where('is_active', true)
                ->where(static function (Builder $q) use ($provider): void {
                    $q->where('name', $provider)
                        ->orWhere('type', $provider);
                })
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
            return [];
        }

        $at = strrchr($email, '@');
        $domain = $at !== false ? mb_strtolower(substr($at, 1)) : '';

        $mapping = $sso->role_mapping ?? [];
        $names = [];

        // KeyValue: gruppo IdP o dominio email → nome ruolo Spatie
        if ($domain !== '' && isset($mapping[$domain]) && is_string($mapping[$domain])) {
            $names[] = $mapping[$domain];
        }
        if (isset($mapping['*']) && is_string($mapping['*'])) {
            $names[] = $mapping['*'];
        }
        if (isset($mapping['default']) && is_string($mapping['default'])) {
            $names[] = $mapping['default'];
        }

        // Una mappa scritta come semplice elenco di ruoli (["quaeris::operator"]) vale per tutti
        // gli utenti ammessi. Una mappa per dominio NON si allarga: prima, con un dominio ammesso
        // ma non mappato, l'utente riceveva tutti i ruoli della mappa, compresi quelli di
        // amministratore pensati per altri domini. In quel caso resta il ruolo minimo
        // (`user.default_sso_role`), deciso in execute() (module_quaeris_fila5#121).
        if ($names === [] && array_is_list($mapping)) {
            foreach ($mapping as $value) {
                if (is_string($value) && $value !== '') {
                    $names[] = $value;
                }
            }
        }

        return array_values(array_unique($names));
    }
}
