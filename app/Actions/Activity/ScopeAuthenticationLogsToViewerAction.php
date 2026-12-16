<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Restringe il registro degli accessi a chi lo guarda: i propri accessi e quelli dei colleghi
 * dei suoi gestori. Il super-admin continua a vedere tutto (REQ-27, module_quaeris_fila5#165).
 *
 * I due ingressi pubblici esistono perche' i chiamanti partono da due punti diversi: un widget o
 * una statistica vogliono una query nuova sul registro (`execute`), una risorsa Filament ne
 * riceve gia' una dal framework e puo' solo restringerla (`executeForResource`). La **regola**,
 * invece, e' una sola e sta in `restrict()`: fino al 2026-12-15 era scritta due volte, parola per
 * parola, nei due metodi (module_quaeris_fila5#178). Due copie di un filtro di sicurezza sono il
 * punto esatto in cui una restrizione aggiunta a una sola delle due diventa una fuga.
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
     * La regola, in un posto solo.
     *
     * Tre esiti: nessuno che guardi, o un identificativo inutilizzabile, e non si legge niente
     * (`1 = 0`, non una lista vuota: una `whereIn([])` su alcuni driver e' vera); super-admin, e
     * non si filtra; altrimenti i propri accessi e quelli dei colleghi di gestore.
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

        if (! $viewer instanceof UserContract) {
            return $query->whereRaw('1 = 0');
        }

        if ($viewer->hasRole('super-admin')) {
            return $query;
        }

        $userIds = $this->visibleUserIds($viewer);
        if ($userIds === []) {
            return $query->whereRaw('1 = 0');
        }

        return $query
            ->where('authenticatable_type', $viewer->getMorphClass())
            ->whereIn('authenticatable_id', $userIds);
    }

    /**
     * Gli identificativi che chi guarda puo' vedere: il proprio e quelli dei colleghi dei suoi
     * gestori.
     *
     * Lista vuota quando il proprio identificativo non e' ne' intero ne' stringa: in mancanza di
     * prove non si concede, e il chiamante lo traduce in «nessuna riga».
     *
     * @return list<string>
     */
    private function visibleUserIds(UserContract $viewer): array
    {
        $viewerIdentifier = $viewer->getAuthIdentifier();
        if (! is_int($viewerIdentifier) && ! is_string($viewerIdentifier)) {
            return [];
        }

        $userIds = [(string) $viewerIdentifier];

        foreach ($viewer->tenants()->with('users')->get() as $tenant) {
            $tenantUsers = $tenant->getRelationValue('users');
            if (! is_iterable($tenantUsers)) {
                continue;
            }

            foreach ($tenantUsers as $tenantUser) {
                if (! $tenantUser instanceof UserContract) {
                    continue;
                }

                $userId = $tenantUser->getAuthIdentifier();
                if (is_int($userId) || is_string($userId)) {
                    $userIds[] = (string) $userId;
                }
            }
        }

        return array_values(array_unique($userIds));
    }
}
