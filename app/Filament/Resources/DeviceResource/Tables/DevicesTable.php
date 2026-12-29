<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\DeviceResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Models\Device;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class DevicesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Device>
     */
    protected static string $model = Device::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'device' => TextColumn::make('device')->searchable()->sortable(),
            'platform' => TextColumn::make('platform')->searchable()->sortable(),
            'browser' => TextColumn::make('browser')->searchable()->sortable(),
            'is_desktop' => IconColumn::make('is_desktop')->boolean()->sortable(),
            'is_mobile' => IconColumn::make('is_mobile')->boolean()->sortable(),
            'is_phone' => IconColumn::make('is_phone')->boolean()->sortable(),
            'is_tablet' => IconColumn::make('is_tablet')->boolean()->sortable(),
            'is_robot' => IconColumn::make('is_robot')->boolean()->sortable(),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'uuid' => TextColumn::make('uuid')->copyable()->toggleable(isToggledHiddenByDefault: true),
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
            'platform' => SelectFilter::make('platform')
                ->label(__('user::devices.filters.platform.label'))
                ->options(static fn (): array => Device::query()->whereNotNull('platform')->where('platform', '!=', '')->distinct()->orderBy('platform')->pluck('platform', 'platform')->all())
                ->multiple(),
            'is_robot' => TernaryFilter::make('is_robot')
                ->label(__('user::devices.filters.is_robot.label')),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::devices.table.empty_heading'))
            ->emptyStateDescription(__('user::devices.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
