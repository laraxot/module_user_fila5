<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TenantResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\AttachAction;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\User\Filament\Resources\TenantResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseManageRelatedRecords;

class ManageTenantUsers extends XotBaseManageRelatedRecords
{
    protected static string $resource = TenantResource::class;

    protected static string $relationship = 'users';

    /** Filament la indovinerebbe dal model del progetto (`customers`), che sull'utente non esiste. */
    protected static ?string $inverseRelationship = 'tenants';

    #[\Override]
    public function getBreadcrumb(): string
    {
        return (string) __('user::tenant_users.title');
    }

    /**
     * @return array<string, Component>
     */
    #[\Override]
    public function getFormSchema(): array
    {
        return [
            'name' => TextInput::make('name')->required()->maxLength(255),
            'email' => TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),
            'email_verified_at' => DateTimePicker::make('email_verified_at')->nullable(),
            'password' => TextInput::make('password')
                ->password()
                ->required(fn ($context) => $context === 'create')
                ->minLength(8)
                ->same('password_confirmation')
                ->dehydrated(filled(...))
                ->dehydrateStateUsing(bcrypt(...)),
            'password_confirmation' => TextInput::make('password_confirmation')
                ->password()
                ->required(fn ($context) => $context === 'create')
                ->minLength(8)
                ->dehydrated(false),
        ];
    }

    /**
     * @return array<string, Column>
     */
    #[\Override]
    public function getTableColumns(): array
    {
        return [
            // Tabella esplicita: utenti e legame hanno entrambi `id` e `created_at`, e l'ordinamento era ambiguo (500).
            'id' => TextColumn::make('id')->sortable(['users.id'])->toggleable(isToggledHiddenByDefault: true),
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'email' => TextColumn::make('email')->searchable()->sortable(),
            'email_verified_at' => TextColumn::make('email_verified_at')->dateTime()->sortable()->toggleable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(['users.created_at'])->toggleable(),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[\Override]
    public function getTableHeaderActions(): array
    {
        return [
            'create' => CreateAction::make()->modelLabel(mb_strtolower((string) __('user::user.label'))),
            'attach' => AttachAction::make()->preloadRecordSelect(),
        ];
    }
}
