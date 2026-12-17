<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Actions\Activity\ScopeAuthenticationLogsToViewerAction;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Contracts\UserContract;

/**
 * Il registro degli accessi si consulta, non si modifica (REQ-27 della gara Viveracqua).
 *
 * Il pacchetto lo scrive con l'Eloquent diretto, senza passare dal Gate: negare qui le
 * abilità di scrittura ferma l'interfaccia, non la registrazione degli accessi.
 *
 * `XotBasePolicy::before()` darebbe `true` a super-admin e `user::admin` su qualsiasi
 * abilità, quindi per il registro lo si sovrascrive. I cinque metodi restano dichiarati
 * (e restituiscono `false`) perché Filament, se la policy non ha il metodo, considera
 * l'abilità consentita senza interrogare `before()`.
 *
 * @see docs/stories/0236-gara-registro-accessi-append-only-e-matrice-permessi.story.md
 */
class AuthenticationLogPolicy extends UserBasePolicy
{
    /**
     * Abilita' di sola lettura in forma canonica (D74, #165): le sole che
     * `before()` puo' concedere al bypass super-admin/user::admin. Tutto il
     * resto - mutazioni, abilita' di relazione (attach/detach/...), abilita'
     * ignote - e' negato a tutti: il registro e' append-only e un'abilita'
     * nuova non nasce concessa perche' nessuno l'ha dichiarata.
     *
     * @var list<string>
     */
    private const array READ_ABILITIES = ['view', 'viewany', 'xlsexport', 'graduatoriapdf'];

    public function before(UserContract $user, string $ability): ?bool
    {
        // D74 (#165): la forma equivalente non scavalca. PHP risolve i
        // metodi policy senza distinguere le maiuscole, quindi `View` e
        // `Delete` arrivano qui: col confronto esatto di D57 il bypass
        // concedeva la lettura a minimo privilegio e persino la mutazione.
        // Anche `view_any`/`view-any` e le abilita' di relazione/export
        // passavano dal bypass. Si confronta la forma canonica.
        $canonical = self::canonicalAbility($ability);
        if (! \in_array($canonical, self::READ_ABILITIES, true)) {
            return false;
        }

        // D57 (#165): a minimo privilegio dichiarato
        // (`user.retention.super_admin_sees_all_logs` non true) il bypass
        // di XotBasePolicy non concede view/viewAny a super-admin e
        // user::admin: lo scope restringeva le liste, ma il record
        // singolo restava leggibile per URL diretto. Si ricade sui
        // metodi view/viewAny (permesso + scope per gestore); l'export
        // ricade sul suo metodo, che nega. Col difetto nominativo (true)
        // il comportamento non cambia.
        if (! self::superAdminSeesAllLogs()
            && ($user->hasRole('super-admin') || $user->hasRole('user::admin'))) {
            return null;
        }

        return parent::before($user, $ability);
    }

    /** Forma canonica di un'abilita': minuscole, senza separatori/invisibili, fullwidth ricondotto (NFKC). */
    private static function canonicalAbility(string $ability): string
    {
        if (! mb_check_encoding($ability, 'UTF-8')) {
            return strtolower(trim($ability));
        }
        $canonical = $ability;
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($canonical, \Normalizer::FORM_KC);
            $canonical = \is_string($normalized) ? $normalized : $canonical;
        }
        $canonical = preg_replace('/[\p{Cf}\p{Z}\s._\/-]+/u', '', $canonical);

        return strtolower((string) $canonical);
    }

    /** Solo il true booleano concede la lettura globale, come nello scope. */
    private static function superAdminSeesAllLogs(): bool
    {
        return config('user.retention.super_admin_sees_all_logs', true) === true;
    }

    public function viewAny(UserContract $user): bool
    {
        return $user->hasPermissionToOrCreate(
            'authentication-log.view.any'
        );
    }

    public function view(UserContract $user, AuthenticationLog $authenticationLog): bool
    {
        // «Proprio» solo con un identificativo utilizzabile, come nello
        // scope per gestore: id vuoto/zero non e' nessuno e le righe
        // orfane non sono di chiunque abbia id 0 (quarto giro,
        // module_quaeris_fila5#165). Il confronto e' sulla forma stringa:
        // gli id sono UUID, ma un intero letto come stringa dal driver
        // non deve negare il proprio registro al proprietario.
        $userIdentifier = self::usableIdentifier($user->getAuthIdentifier());
        $logIdentifier = self::usableIdentifier($authenticationLog->getAttribute('authenticatable_id'));
        // D88 (#165): tipo in forma equivalente (maiuscole, bordi
        // tab/NBSP, invisibili interni, fullwidth, FQCN minuscola o con
        // doppio backslash da import) e' lo stesso autenticabile: col
        // confronto esatto il proprio registro era invisibile al
        // proprietario e lo vedeva solo il super-admin, come le righe
        // legacy #69 prima di D74. Un tipo alieno resta fuori: si
        // confronta solo la forma canonica delle forme dichiarate.
        $isOwnLog = \in_array(
            self::canonicalType($authenticationLog->authenticatable_type),
            array_map(self::canonicalType(...), ScopeAuthenticationLogsToViewerAction::authenticatableTypes($user)),
            true,
        )
            && $userIdentifier !== null
            && $userIdentifier === $logIdentifier;

        if (($user->hasRole('super-admin') && self::superAdminSeesAllLogs()) || $isOwnLog) {
            return true;
        }

        return $user->hasPermissionToOrCreate('authentication-log.view')
            && app(ScopeAuthenticationLogsToViewerAction::class)
                ->execute($user)
                ->whereKey($authenticationLog)
                ->exists();
    }

    /** Forma canonica di un tipo morph: NFKC, invisibili/separatori rimossi, backslash ricondotti, minuscole. */
    private static function canonicalType(mixed $type): string
    {
        if (! is_string($type) || ! mb_check_encoding($type, 'UTF-8')) {
            return '';
        }
        $canonical = $type;
        if (class_exists(\Normalizer::class)) {
            $normalized = \Normalizer::normalize($canonical, \Normalizer::FORM_KC);
            $canonical = \is_string($normalized) ? $normalized : $canonical;
        }
        $canonical = preg_replace('/[\p{Cf}\p{Z}\s._\/-]+/u', '', $canonical);

        return strtolower(str_replace('\\\\', '\\', trim((string) $canonical, '\\')));
    }

    private static function usableIdentifier(mixed $identifier): ?string
    {
        if (is_int($identifier)) {
            return $identifier > 0 ? (string) $identifier : null;
        }

        if (! is_string($identifier)) {
            return null;
        }

        $identifier = trim($identifier);
        // D88 (#165): id numerico in forma equivalente (`007`, `+7`,
        // `7.0` da un driver o import) e UUID maiuscolo/con graffe sono
        // lo stesso proprietario, non un altro utente.
        if (preg_match('/^\+?0*(\d+)(?:\.0+)?$/', $identifier, $m) === 1) {
            return $m[1] === '0' ? null : $m[1];
        }
        if (preg_match('/^\{?([0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12})\}?$/', $identifier, $m) === 1) {
            return strtolower($m[1]);
        }

        return $identifier === '' || $identifier === '0'
            || (is_numeric($identifier) && (int) $identifier <= 0)
            ? null
            : $identifier;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function delete(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function restore(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, AuthenticationLog $_authenticationLog): bool
    {
        return false;
    }
}
