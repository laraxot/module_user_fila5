<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\PermissionResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Filament\Concerns\ConfirmsIdentityForRoleActions;
use Modules\User\Models\Permission;
use Modules\User\Models\Role;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;
use Webmozart\Assert\Assert;

class PermissionsTable extends XotBaseResourceTable
{
    use ConfirmsIdentityForRoleActions;

    /**
     * @var class-string<Permission>
     */
    protected static string $model = Permission::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->placeholder('—'),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'guard_name' => SelectFilter::make('guard_name')
                ->label(__('user::permissions.filters.guard_name.label'))
                ->options([
                    'web' => 'Web',
                    'api' => 'API',
                    'sanctum' => 'Sanctum',
                ])
                ->multiple(),
        ];
    }

    /**
     * @return array<string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make()->iconButton(),
            'edit' => EditAction::make()->iconButton(),
            'delete' => DeleteAction::make()->iconButton(),
        ];
    }

    /**
     * @return array<string, BulkAction>
     */
    public function getTableBulkActions(): array
    {
        Assert::classExists($roleModel = config('permission.models.role'));

        return [
            'delete' => DeleteBulkAction::make(),
            ...$this->confirmingIdentity(['attach_role' => BulkAction::make('Attach Role')
                ->action(static function (EloquentCollection $collection, array $data): void {
                    foreach ($collection as $record) {
                        if (method_exists($record, 'roles')) {
                            /** @var BelongsToMany<Role, Permission> $rolesRelation */
                            $rolesRelation = $record->roles();
                            $roleData = $data['role'] ?? null;
                            if (is_array($roleData) || is_int($roleData) || is_string($roleData)) {
                                $syncData = is_array($roleData) ? $roleData : [$roleData];
                                $rolesRelation->sync($syncData);
                                $record->save();
                            }
                        }
                    }
                })
                ->schema([
                    Select::make('role')
                        ->options(function () use ($roleModel): array {
                            /** @var Builder<Role> $query */
                            $query = $roleModel::query();

                            return $query->pluck('name', 'id')
                                ->mapWithKeys(static fn (mixed $name, int|string $id): array => is_string($name) || is_int($name) ? [(string) $id => (string) $name] : [])
                                ->all();
                        })
                        ->required(),
                ])
                ->deselectRecordsAfterCompletion()]),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::permissions.table.empty_heading'))
            ->emptyStateDescription(__('user::permissions.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
