<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TenantResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Filament\Resources\TenantResource;
use Modules\User\Models\Tenant;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Unica tabella dei gestori, qualunque sia il modello configurato in `xra.tenant_class`: {@see Tenant} di questo modulo
 * (dominio, stato, scadenza della prova) o quello del progetto, come `Modules\Quaeris\Models\Customer` (contatti e team).
 *
 * @see TenantResource::getModel()
 */
class TenantsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Tenant>
     */
    protected static string $model = Tenant::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            ...(self::usesModuleTenant() ? [
                'slug' => TextColumn::make('slug')->searchable()->sortable(),
                'domain' => TextColumn::make('domain')->searchable()->sortable(),
                'is_active' => IconColumn::make('is_active')->boolean()->sortable(),
                'trial_ends_at' => TextColumn::make('trial_ends_at')->dateTime()->sortable()->placeholder('—'),
            ] : [
                'email' => TextColumn::make('email')->searchable()->sortable()->copyable()->placeholder('—'),
                'mobile_phone' => TextColumn::make('mobile_phone')->placeholder('—'),
                'slug' => TextColumn::make('slug')->searchable()->sortable(),
                'team.name' => TextColumn::make('team.name')->placeholder('—'),
                'user_id' => TextColumn::make('user_id')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ]),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->placeholder('—'),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::tenants.table.empty_heading'))
            ->emptyStateDescription(__('user::tenants.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'is_active' => TernaryFilter::make('is_active')
                ->label(__('user::tenants.filters.is_active.label'))
                ->visible(self::usesModuleTenant()),
        ];
    }

    private static function usesModuleTenant(): bool
    {
        return is_a(TenantResource::getModel(), Tenant::class, true);
    }
}
