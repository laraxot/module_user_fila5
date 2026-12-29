<?php

declare(strict_types=1);

namespace Modules\User\Filament\Widgets;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Modules\User\Actions\Activity\ScopeAuthenticationLogsToViewerAction;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Filament\Widgets\XotBaseTableWidget;

final class RecentLoginsWidget extends XotBaseTableWidget
{
    /** Registro accessi gia ristretto allo scope del viewer (propri/colleghi gestore): mai ospite (#1315). */
    public static function canView(): bool
    {
        return Auth::check();
    }

    protected int|string|array $columnSpan = 'full';

    /**
     * Convenzione documentata in
     * Modules/Xot/docs/wiki/concepts/has-relationship-model-class.md:
     * per i widget, HasXotTable::getModelClass() risolve il model tramite
     * getModel(): string — senza questo metodo lancia "No model found",
     * riprodotto dal vivo aprendo la dashboard del modulo User.
     */
    public function getModel(): string
    {
        return AuthenticationLog::class;
    }

    protected function getTableHeading(): string
    {
        return __('user::widgets.recent_logins.heading');
    }

    /**
     * Define the columns to display in the table.
     */
    public function getTableColumns(): array
    {
        return [
            // `user` non e' una colonna del registro: la cella era sempre vuota e cercare o ordinare dava errore SQL.
            'user' => TextColumn::make('authenticatable.name')
                ->label(__('user::widgets.recent_logins.columns.user'))
                ->placeholder('—'),
            'login_at' => TextColumn::make('login_at')
                ->label(__('user::widgets.recent_logins.columns.login_at'))
                ->dateTime()
                ->sortable(),
            'ip_address' => TextColumn::make('ip_address')
                ->label(__('user::widgets.recent_logins.columns.ip_address'))
                ->searchable()
                ->sortable(),
            'user_agent' => TextColumn::make('user_agent')
                ->label(__('user::widgets.recent_logins.columns.user_agent'))
                ->limit(50)
                ->tooltip(static function (AuthenticationLog $record): string {
                    $userAgent = $record->getAttribute('user_agent');

                    return is_string($userAgent) ? $userAgent : '';
                }),
        ];
    }

    /**
     * Optionally configure additional table settings.
     *
     * @return array<string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [];
    }

    /**
     * Il registro lo scrive l'accesso: nessun «Crea».
     *
     * @return array<string, Action|ActionGroup>
     */
    public function getTableHeaderActions(): array
    {
        return [];
    }

    /**
     * Define the query to fetch recent logins.
     *
     * @return Builder<AuthenticationLog>
     */
    protected function getTableQuery(): Builder
    {
        return app(ScopeAuthenticationLogsToViewerAction::class)
            ->execute()
            ->where('login_successful', true)
            // Un'uscita senza il suo accesso non e' un accesso recente.
            ->whereNotNull('login_at')
            ->orderBy('login_at', 'desc')
            ->limit(10);
    }
}
