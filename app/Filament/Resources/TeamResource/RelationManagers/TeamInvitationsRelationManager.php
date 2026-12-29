<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TeamResource\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\User\Filament\Concerns\HasTranslatedRelationLabels;
use Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager;

class TeamInvitationsRelationManager extends XotBaseRelationManager
{
    use HasTranslatedRelationLabels;

    protected static string $relationship = 'teamInvitations';

    protected static ?string $recordTitleAttribute = 'email';

    /**
     * @return array<string, Column>
     */
    #[\Override]
    public function getTableColumns(): array
    {
        return [
            'email' => TextColumn::make('email')->searchable(),
            'role' => TextColumn::make('role')->searchable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'expires_at' => TextColumn::make('expires_at')->dateTime()->sortable(),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableHeaderActions(): array
    {
        return [
            'create' => CreateAction::make(),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableActions(): array
    {
        return [
            'edit' => EditAction::make()->iconButton(),
            'delete' => DeleteAction::make()->iconButton(),
        ];
    }

    /**
     * @return array<string, BulkAction>
     */
    #[\Override]
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    /**
     * Senza questo metodo si apriva il modulo della squadra (nome, descrizione), che un invito non ha (#1315).
     *
     * @return array<string, Component>
     */
    #[\Override]
    public function getFormSchema(): array
    {
        return [
            'email' => TextInput::make('email')->email()->required()->maxLength(255),
            'role' => TextInput::make('role')->maxLength(255),
        ];
    }
}
