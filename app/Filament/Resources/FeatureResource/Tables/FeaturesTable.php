<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\FeatureResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Models\Feature;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class FeaturesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Feature>
     */
    protected static string $model = Feature::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'scope' => TextColumn::make('scope')->searchable()->sortable(),
            'value' => TextColumn::make('value')->limit(60)->wrap(),
            'id' => IDColumn::make('id')->sortable()->copyable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->placeholder('—'),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            'deleted_at' => TextColumn::make('deleted_at')->dateTime()->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'scope' => SelectFilter::make('scope')
                ->label(__('user::features.filters.scope.label'))
                ->options(static fn (): array => Feature::query()->whereNotNull('scope')->where('scope', '!=', '')->distinct()->orderBy('scope')->pluck('scope', 'scope')->all())
                ->multiple(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::features.table.empty_heading'))
            ->emptyStateDescription(__('user::features.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
