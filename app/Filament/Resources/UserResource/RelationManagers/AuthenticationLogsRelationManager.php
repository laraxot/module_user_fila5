<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\RelationManagers;

use Filament\Actions\Action;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\User\Actions\Activity\AuthenticationLogQueryAction;
use Modules\User\Actions\Activity\ScopeAuthenticationLogsToViewerAction;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager;

use function Safe\json_encode;

/**
 * Log di accesso del singolo utente, in sola lettura.
 *
 * Il registro e' append-only (REQ-27, module_quaeris_fila5#165): niente
 * azioni di modifica o cancellazione, che la policy nega comunque a tutti.
 * E la scheda si apre solo per chi puo' vedere quei log: super-admin, il
 * proprietario, o chi condivide il gestore. Prima bastava il permesso
 * `authentication-log.view.any` e aprire la scheda di un utente di un altro
 * gestore mostrava i suoi IP e user agent, mentre l'elenco li filtrava.
 */
class AuthenticationLogsRelationManager extends XotBaseRelationManager
{
    protected static string $relationship = 'authentications';

    protected static ?string $recordTitleAttribute = 'ip_address';

    /**
     * @return array<string, Column>
     */
    #[\Override]
    public function getTableColumns(): array
    {
        return [
            'ip_address' => TextColumn::make('ip_address')
                ->sortable(),
            'user_agent' => TextColumn::make('user_agent')
                ->limit(50),
            'login_successful' => IconColumn::make('login_successful')
                ->boolean(),
            'login_at' => TextColumn::make('login_at')
                ->dateTime()
                ->sortable(),
            'logout_at' => TextColumn::make('logout_at')
                ->dateTime()
                ->sortable(),
            'location' => TextColumn::make('location')
                ->formatStateUsing(function (array|string|null $state): string {
                    if (is_array($state)) {
                        return collect($state)
                            ->map(
                                /** @param scalar|\Stringable|null $value Raw JSON location value. */
                                function (mixed $value, int|string $key): string {
                                    $valueString = is_scalar($value) || $value instanceof \Stringable ? (string) $value : '';

                                    return $key.': '.$valueString;
                                }
                            )
                            ->join(', ');
                    }

                    if ($state === null) {
                        return 'N/A';
                    }

                    return json_encode($state);
                }),
            'created_at' => TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableActions(): array
    {
        return [];
    }

    /**
     * I log del proprietario in tutte le forme del tipo (alias morph e
     * FQCN legacy, tredicesimo giro module_quaeris_fila5#165): la query
     * di default della tabella e' la relazione `authentications`, un
     * morphMany che vincola `authenticatable_type` alla sola forma
     * corrente, e le righe legacy restavano invisibili nella scheda
     * anche a proprietario e colleghi, che lo scope del dodicesimo
     * giro ammette nell'elenco. La restrizione a chi guarda resta:
     * super-admin tutto il registro del proprietario, gli altri solo
     * dentro il proprio scope (proprietario e colleghi), nessun
     * principale nessuna riga.
     *
     * @return Builder<AuthenticationLog>
     */
    #[\Override]
    protected function getTableQuery(): Builder
    {
        $owner = $this->getOwnerRecord();
        $viewer = Auth::user();

        if (! $viewer instanceof UserContract) {
            // Nessun principale riconosciuto: lo scope restituisce
            // nessuna riga, senza una query grezza sul registro qui.
            return app(ScopeAuthenticationLogsToViewerAction::class)->execute();
        }

        if ($viewer->hasRole('super-admin')) {
            return app(AuthenticationLogQueryAction::class)->execute($owner);
        }

        return app(ScopeAuthenticationLogsToViewerAction::class)
            ->execute($viewer)
            ->whereIn('authenticatable_type', ScopeAuthenticationLogsToViewerAction::authenticatableTypes($owner))
            ->where('authenticatable_id', $owner->getKey());
    }

    #[\Override]
    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        if (! parent::canViewForRecord($ownerRecord, $pageClass)) {
            return false;
        }

        $viewer = Auth::user();

        if (! $viewer instanceof UserContract) {
            return false;
        }

        if ($viewer->hasRole('super-admin')) {
            return true;
        }

        $viewerId = $viewer->getAuthIdentifier();
        $ownerId = $ownerRecord->getKey();

        // Proprietario solo stesso tipo morph e id utilizzabile: lo stesso
        // id numerico su un altro tipo di autenticabile, o un id vuoto/zero
        // da entrambe le parti, non apre la scheda di un altro
        // (quarto giro, module_quaeris_fila5#165).
        if (array_intersect(
            ScopeAuthenticationLogsToViewerAction::authenticatableTypes($ownerRecord),
            ScopeAuthenticationLogsToViewerAction::authenticatableTypes($viewer),
        ) !== []
            && (is_int($viewerId) || is_string($viewerId))
            && (is_int($ownerId) || is_string($ownerId))
            && trim((string) $viewerId) !== ''
            && trim((string) $viewerId) !== '0'
            && (string) $viewerId === (string) $ownerId) {
            return true;
        }

        // Collega di gestore: esistono log del proprietario dentro lo scope
        // del visualizzatore. Se non ne esistono ancora, la scheda resta
        // nascosta finche' non c'e' qualcosa che il visualizzatore puo' vedere.
        return app(ScopeAuthenticationLogsToViewerAction::class)
            ->execute($viewer)
            ->whereIn('authenticatable_type', ScopeAuthenticationLogsToViewerAction::authenticatableTypes($ownerRecord))
            ->where('authenticatable_id', $ownerId)
            ->exists();
    }
}
