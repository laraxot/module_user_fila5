<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Carbon;
use Modules\User\Models\Traits\SsoProviderRelationsTrait;
use Modules\Xot\Contracts\ProfileContract;

use function Safe\preg_match;

/**
 * Modules\User\Models\SsoProvider.
 *
 * @property int $id
 * @property string $name
 * @property string $display_name
 * @property string $type
 * @property string|null $entity_id
 * @property string|null $client_id
 * @property string|null $client_secret
 * @property string|null $redirect_url
 * @property string|null $metadata_url
 * @property string|null $scopes
 * @property array<string, mixed>|null $settings
 * @property array<int, string>|null $domain_whitelist
 * @property array<string, string>|null $role_mapping
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property EloquentCollection<int, User> $users
 * @property int|null $users_count
 *
 * @method static Builder<static>|SsoProvider newModelQuery()
 * @method static Builder<static>|SsoProvider newQuery()
 * @method static Builder<static>|SsoProvider query()
 * @method static Builder<static>|SsoProvider whereClientId($value)
 * @method static Builder<static>|SsoProvider whereClientSecret($value)
 * @method static Builder<static>|SsoProvider whereCreatedAt($value)
 * @method static Builder<static>|SsoProvider whereCreatedBy($value)
 * @method static Builder<static>|SsoProvider whereDisplayName($value)
 * @method static Builder<static>|SsoProvider whereDomainWhitelist($value)
 * @method static Builder<static>|SsoProvider whereEntityId($value)
 * @method static Builder<static>|SsoProvider whereId($value)
 * @method static Builder<static>|SsoProvider whereIsActive($value)
 * @method static Builder<static>|SsoProvider whereMetadataUrl($value)
 * @method static Builder<static>|SsoProvider whereName($value)
 * @method static Builder<static>|SsoProvider whereRedirectUrl($value)
 * @method static Builder<static>|SsoProvider whereRoleMapping($value)
 * @method static Builder<static>|SsoProvider whereScopes($value)
 * @method static Builder<static>|SsoProvider whereSettings($value)
 * @method static Builder<static>|SsoProvider whereType($value)
 * @method static Builder<static>|SsoProvider whereUpdatedAt($value)
 * @method static Builder<static>|SsoProvider whereUpdatedBy($value)
 *
 * @property ProfileContract|null $creator
 * @property ProfileContract|null $deleter
 * @property ProfileContract|null $updater
 *
 * @method static \Modules\User\Database\Factories\SsoProviderFactory factory($count = null, $state = [])
 *
 * @mixin \Eloquent
 */
class SsoProvider extends BaseModel
{
    /**
     * Fuori da `toArray()` e quindi dallo stato Livewire delle pagine Edit/View di Filament, che lo manderebbe al browser (audit DCP-181, D-3).
     *
     * @var list<string>
     */
    protected $hidden = ['client_secret'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'display_name',
        'type',
        'entity_id',
        'client_id',
        'client_secret',
        'redirect_url',
        'metadata_url',
        'scopes',
        'settings',
        'domain_whitelist',
        'role_mapping',
        'is_active',
    ];

    /**
     * Dominio normalizzato di un'email, o null se l'email e' malformata.
     *
     * Unica normalizzazione per cancello e ruoli (#121, secondo giro): trim,
     * minuscolo, punto finale tolto. Senza, `IsUserAllowedAction` e questo
     * modello potevano decidere in modo opposto sullo stesso indirizzo, e
     * un'email senza `@` uguale a una voce di allowlist passava il cancello
     * (`afterLast('@')` restituisce l'intera stringa).
     */
    public static function emailDomain(string $email): ?string
    {
        $email = trim($email);
        $atPos = strrpos($email, '@');
        if ($atPos === false || $atPos === 0 || preg_match('/\s/', $email) === 1) {
            return null;
        }

        return self::normalizeDomain(substr($email, $atPos + 1));
    }

    /**
     * Voce di whitelist/allowlist normalizzata, o null se non e' un dominio.
     * `*` resta `*`: e' la voce esplicita «tutti i domini», non un wildcard
     * di sottodominio (`*.gestore.it` non ammette niente, confronto esatto).
     */
    public static function normalizeDomain(string $domain): ?string
    {
        $domain = mb_strtolower(trim($domain));
        $domain = ltrim($domain, '@');
        $domain = rtrim($domain, '.');
        if ($domain === '' || preg_match('/[\s@\/]/', $domain) === 1) {
            return null;
        }

        return $domain;
    }

    /**
     * Check if a given email domain is allowed for this provider.
     *
     * Whitelist vuota = nessun vincolo di dominio (contratto documentato),
     * ma un'email malformata non e' ammessa in nessun caso: fail-closed
     * sull'identita', anche quando il filtro dominio e' spento.
     */
    public function isAllowedDomain(string $email): bool
    {
        $domain = self::emailDomain($email);
        if ($domain === null) {
            return false;
        }

        if (empty($this->domain_whitelist)) {
            return true;
        }

        // Stesse due forme che legge GetDomainAllowListAction: lista di domini, oppure
        // dominio => valore come la salva il KeyValue di Filament. Prima si guardavano solo i
        // valori, e con la seconda forma nessun dominio risultava ammesso.
        foreach ($this->domain_whitelist as $key => $value) {
            foreach ([$key, $value] as $entry) {
                if (! is_string($entry) || is_numeric($entry)) {
                    continue;
                }
                $normalized = self::normalizeDomain($entry);
                if ($normalized === '*' || $normalized === $domain) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Ruoli che `role_mapping` assegna a questo indirizzo: il ruolo del suo dominio, piu' `*` e
     * `default` che valgono per tutti. Una mappa scritta come semplice elenco di ruoli vale per
     * tutti; una mappa per dominio NON si allarga: un dominio ammesso ma non mappato non riceve i
     * ruoli degli altri domini (erano anche quelli di amministratore). Lista vuota = il chiamante
     * da' il ruolo minimo (`socialite.default_role`). Le chiavi si confrontano senza distinguere le
     * maiuscole, come la whitelist (module_quaeris_fila5#121).
     *
     * @return list<string>
     */
    public function roleNamesForEmail(string $email): array
    {
        $mapping = array_change_key_case($this->role_mapping ?? [], CASE_LOWER);
        $domain = self::emailDomain($email);
        if ($domain === null || $mapping === []) {
            return [];
        }
        $names = array_filter(
            [$mapping[$domain] ?? null, $mapping['*'] ?? null, $mapping['default'] ?? null],
            static fn (mixed $name): bool => is_string($name) && $name !== ''
        );

        if ($names === [] && array_is_list($mapping)) {
            $names = array_filter($mapping, static fn (mixed $name): bool => is_string($name) && $name !== '');
        }

        return array_values(array_unique($names));
    }

    /**
     * Map SAML/OIDC roles to application roles.
     *
     * @param  array<string>  $samlRoles
     * @return list<string>
     */
    public function mapRoles(array $samlRoles): array
    {
        $mapping = $this->role_mapping ?? [];
        $roles = [];

        foreach ($samlRoles as $samlRole) {
            // Confronto esatto sul nome del gruppo IdP (mai LIKE, mai
            // sottostringhe): un gruppo simile non eredita ruoli (#84).
            $group = is_string($samlRole) ? trim($samlRole) : '';
            if ($group !== '' && isset($mapping[$group]) && is_string($mapping[$group]) && $mapping[$group] !== '') {
                $roles[] = $mapping[$group];
            }
        }

        return array_values(array_unique($roles));
    }

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Segreto OAuth/SAML cifrato a riposo: la tabella nasce il 2026-12-03, non ci sono
            // valori in chiaro da migrare (module_quaeris_fila5#121, #112).
            'client_secret' => 'encrypted',
            'settings' => 'array',
            'domain_whitelist' => 'array',
            'role_mapping' => 'array',
            'is_active' => 'boolean',
        ];
    }

    use SsoProviderRelationsTrait;
}
