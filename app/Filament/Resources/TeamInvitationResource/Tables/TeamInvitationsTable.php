<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TeamInvitationResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\User\Models\TeamInvitation;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class TeamInvitationsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<TeamInvitation>
     */
    protected static string $model = TeamInvitation::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'email' => TextColumn::make('email')->searchable()->sortable()->copyable(),
            'team.name' => TextColumn::make('team.name')->sortable()->placeholder('—'),
            'role' => TextColumn::make('role')->badge()->sortable(),
            'accepted_at' => TextColumn::make('accepted_at')->dateTime()->sortable()->placeholder('—'),
            'declined_at' => TextColumn::make('declined_at')->dateTime()->sortable()->placeholder('—'),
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
            'role' => SelectFilter::make('role')
                ->label(__('user::team_invitations.filters.role.label'))
                ->options(static fn (): array => TeamInvitation::query()->whereNotNull('role')->where('role', '!=', '')->distinct()->orderBy('role')->pluck('role', 'role')->all())
                ->multiple(),
            'accepted' => TernaryFilter::make('accepted')
                ->label(__('user::team_invitations.filters.accepted.label'))
                ->queries(
                    true: static fn (Builder $query): Builder => $query->whereNotNull('accepted_at'),
                    false: static fn (Builder $query): Builder => $query->whereNull('accepted_at'),
                ),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('user::team_invitations.table.empty_heading'))
            ->emptyStateDescription(__('user::team_invitations.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
