<?php

declare(strict_types=1);

namespace Modules\User\Models\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\User\Models\Permission;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Traits\HasRoles;

trait HasSpatiePermission
{
    use HasRoles {
        hasPermissionTo as private spatieHasPermissionTo;
    }

    /**
     * Controlla un permesso senza mai far saltare la richiesta con un 500.
     *
     * Il catalogo dei permessi e' un contratto dichiarato (`PermissionSeeder`, vigilato da
     * `Issue104PermissionCatalogDriftTest`), non un effetto collaterale dei controlli
     * (laraxot/module_quaeris_fila5#104). Per questo, di default, un permesso assente dal
     * catalogo **non viene creato**: l'accesso e' negato e l'assenza finisce nel log, cosi'
     * un refuso o un permesso non seminato si vede invece di diventare una riga nuova.
     *
     * Il comportamento storico (creare il permesso al primo controllo) resta disponibile solo
     * se acceso in modo esplicito: `config('permission.auto_create_missing')`, spento di default.
     * Negare un permesso che nessuno ha e' lo stesso esito che aveva la creazione, quindi
     * spegnerla non toglie ne' concede accesso a nessuno.
     */
    public function hasPermissionToOrCreate(
        string $permission,
        ?string $guardName = null,
    ): bool {
        $guardName ??= $this->getDefaultGuardName();

        if (config('permission.auto_create_missing', false) === true) {
            Permission::findOrCreate($permission, $guardName);
        }

        return $this->hasPermissionTo($permission, $guardName);
    }

    /**
     * Un permesso che non e' a catalogo vale "negato": Spatie lancia un'eccezione, e le policy che chiamano questo
     * metodo direttamente (centinaia) rispondevano 500 invece di 403, per esempio aprendo i grafici di una rilevazione
     * da gestore (#1315). L'assenza resta visibile nel log.
     *
     * @param  string|int|\Spatie\Permission\Contracts\Permission|\BackedEnum  $permission
     */
    public function hasPermissionTo($permission, ?string $guardName = null): bool
    {
        try {
            return $this->spatieHasPermissionTo($permission, $guardName);
        } catch (PermissionDoesNotExist $exception) {
            // Ability nude Filament (viewAny/update/...): Gate Spatie le prova tutte,
            // non sono permessi a catalogo: negare in silenzio, niente flood log.
            $nome = \is_string($permission) ? $permission : '';
            if (str_contains($nome, '.') && Cache::add('permission-missing:'.hash('sha256', $nome), true, 3600)) {
                Log::warning('Permesso non presente nel catalogo: accesso negato, il permesso non viene creato.', [
                    'motivo' => $exception->getMessage(),
                ]);
            }

            return false;
        }
    }
}
