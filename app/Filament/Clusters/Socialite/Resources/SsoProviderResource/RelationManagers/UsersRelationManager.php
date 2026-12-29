<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Filament\Concerns\HasTranslatedRelationLabels;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager;

/**
 * Chi e' entrato con questo provider: sola lettura, perche' il legame lo scrive il login e il modulo della risorsa e' quello del
 * provider, non dell'utente. I provider sono comuni a tutti i gestori: ciascuno vede solo i propri utenti.
 */
class UsersRelationManager extends XotBaseRelationManager
{
    use HasTranslatedRelationLabels;

    protected static string $relationship = 'users';

    protected static ?string $recordTitleAttribute = 'name';

    #[\Override]
    public function table(Table $table): Table
    {
        return parent::table($table)->modifyQueryUsing(
            static fn (Builder $query): Builder => app(ScopeRecordsToViewerAction::class)->execute($query, ['id']),
        );
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableHeaderActions(): array
    {
        return [];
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
     * @return array<string, BulkAction>
     */
    #[\Override]
    public function getTableBulkActions(): array
    {
        return [];
    }

    /**
     * @return array<string, Column>
     */
    #[\Override]
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->sortable()->toggleable(),
            'name' => TextColumn::make('name')->searchable(['users.name'])->sortable()->toggleable(),
            'email' => TextColumn::make('email')->searchable(['users.email'])->sortable()->toggleable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(),
        ];
    }
}
