<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Modules\User\Models\AuthenticationLog;
use Modules\User\Models\BaseUser;
use Modules\User\Models\User;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Restringe il registro degli accessi a chi lo guarda: i propri accessi e quelli dei colleghi
 * dei suoi gestori. Il super-admin continua a vedere tutto (REQ-27, module_quaeris_fila5#165).
 *
 * I due ingressi pubblici esistono perche' i chiamanti partono da due punti diversi: un widget o
 * una statistica vogliono una query nuova sul registro (`execute`), una risorsa Filament ne
 * riceve gia' una dal framework e puo' solo restringerla (`executeForResource`). La **regola**
 * su chi vede chi e' una sola e sta in `GetUserIdsVisibleToViewerAction`, condivisa col
 * pannello Gdpr e coi widget Trend: due copie di un filtro di sicurezza sono il punto esatto
 * in cui una restrizione aggiunta a una sola delle due diventa una fuga.
 */
final class ScopeAuthenticationLogsToViewerAction
{
    use QueueableAction;

    /**
     * Una query nuova sul registro, gia' ristretta a chi guarda.
     *
     * @phpstan-return Builder<AuthenticationLog>
     */
    public function execute(?UserContract $viewer = null): Builder
    {
        return $this->restrict(AuthenticationLog::query(), $viewer);
    }

    /**
     * Restringe una query che arriva da fuori.
     *
     * Il tipo del modello resta volutamente largo: e' la firma che il contratto della risorsa
     * base di Filament impone a `getEloquentQuery()`.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public function executeForResource(?UserContract $viewer, Builder $query): Builder
    {
        return $this->restrict($query, $viewer);
    }

    /**
     * Le forme con cui lo stesso autenticabile puo' stare nel registro
     * (dodicesimo giro, module_quaeris_fila5#165): alias morph corrente,
     * FQCN della classe e degli alias che la puntano. Per un utente le
     * forme sono di piu': la mappa morph dell'host lega `user` a una
     * sottoclasse di `BaseUser` di un altro modulo, mentre il modello di
     * autenticazione ne e' un'altra, e le righe scritte sotto una forma
     * erano invisibili a proprietario e colleghi che guardavano con
     * l'altra (solo il super-admin le vedeva). Un tipo alieno con lo
     * stesso id resta fuori: entrano solo alias il cui bersaglio e'
     * parente della classe, o un altro utente sulla stessa tabella.
     *
     * @return list<string>
     */
    public static function authenticatableTypes(Model|UserContract $model): array
    {
        // Anche la FQCN con backslash iniziale (quattordicesimo giro
        // #165): forma scritta a mano o da un import, come per le
        // schede legacy #69. Senza, quelle righe erano invisibili a
        // proprietario e colleghi e le vedeva solo il super-admin.
        $types = [$model->getMorphClass(), $model::class, '\\'.$model::class];

        foreach (Relation::morphMap() ?? [] as $alias => $target) {
            if (! \is_string($target)) {
                continue;
            }
            if ($target === $model::class
                || is_subclass_of($target, $model::class)
                || is_subclass_of($model::class, $target)
                || ($model instanceof BaseUser && is_subclass_of($target, BaseUser::class))) {
                $types[] = $alias;
                $types[] = $target;
                $types[] = '\\'.$target;
            }
        }

        if ($model instanceof BaseUser) {
            $types[] = 'user';
            $types[] = User::class;
            $types[] = '\\'.User::class;
            $types[] = BaseUser::class;
            $types[] = '\\'.BaseUser::class;
        }

        return array_values(array_unique($types));
    }

    /**
     * La regola su chi vede chi sta in `GetUserIdsVisibleToViewerAction`, condivisa
     * col pannello Gdpr e coi widget Trend (module_quaeris_fila5#163, #72): qui si
     * traduce solo sulle colonne del registro. Tre esiti: `[]` nessuna riga
     * (`1 = 0`, non una lista vuota: una `whereIn([])` su alcuni driver e' vera),
     * `null` super-admin senza filtro, altrimenti i propri accessi e quelli dei
     * colleghi di gestore.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    private function restrict(Builder $query, ?UserContract $viewer): Builder
    {
        if (! $viewer instanceof UserContract) {
            $current = Auth::user();
            $viewer = $current instanceof UserContract ? $current : null;
        }

        // D17 (#165): super-admin nominativo vede tutto di default
        // (`user.retention.super_admin_sees_all_logs`, env
        // LOG_SUPER_ADMIN_SEES_ALL_LOGS); solo il true booleano lo concede,
        // un valore malformato vale minimo privilegio.
        $superAdminSeesAll = config('user.retention.super_admin_sees_all_logs', true) === true;
        $userIds = app(GetUserIdsVisibleToViewerAction::class)->execute($viewer, $superAdminSeesAll);

        if ($userIds === null) {
            return $query;
        }

        if ($userIds === [] || ! $viewer instanceof UserContract) {
            return $query->whereRaw('1 = 0');
        }

        // D88 (#165): stessa forma equivalente della policy e delle
        // schede legacy #69. `whereIn` esatto rendeva invisibili a
        // proprietario e colleghi le righe con tipo maiuscolo, bordi
        // tab/NBSP, invisibili interni, FQCN minuscola o doppio
        // backslash: le vedeva solo il super-admin. Forma canonica con
        // REPLACE legati a parametri (portabile MySQL/SQLite),
        // confrontata solo con le forme dichiarate: un tipo alieno con
        // lo stesso id resta fuori.
        $strip = ["\t", "\n", "\r", "\u{00A0}", "\u{200B}", "\u{200C}", "\u{200D}", "\u{FEFF}", '_', '-', '.', ' '];
        $canonicalType = static function (string $type) use ($strip): string {
            return strtolower(str_replace('\\\\', '\\', str_replace($strip, '', $type)));
        };
        $types = array_values(array_unique(array_map($canonicalType, self::authenticatableTypes($viewer))));
        $expression = 'authenticatable_type';
        $bindings = [];
        foreach ($strip as $char) {
            $expression = "REPLACE({$expression}, ?, '')";
            $bindings[] = $char;
        }
        $expression = "LOWER(TRIM(REPLACE({$expression}, ?, ?)))";
        $bindings[] = '\\\\';
        $bindings[] = '\\';
        $placeholders = implode(',', array_fill(0, count($types), '?'));

        return $query
            ->whereRaw("{$expression} IN ({$placeholders})", [...$bindings, ...$types])
            ->whereIn('authenticatable_id', $userIds);
    }
}
