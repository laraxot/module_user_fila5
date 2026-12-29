<?php

declare(strict_types=1);

namespace Modules\User\Exports;

use Filament\Actions\Exports\ExportColumn;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\User;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Exports\XotBaseExporter;

/**
 * Utenti scelti dall'elenco: solo l'anagrafica. Password, token e segreti a due fattori non escono (#1315).
 */
final class UserExporter extends XotBaseExporter
{
    protected static ?string $model = User::class;

    /**
     * @return array<int, ExportColumn>
     */
    #[\Override]
    public static function getColumns(): array
    {
        return self::resolveColumns(null, []);
    }

    /**
     * @param  class-string|null  $resource
     * @param  array<array-key, mixed>  $filters
     * @param  class-string|null  $transClass
     * @return array<int, ExportColumn>
     */
    #[\Override]
    protected static function resolveColumns(?string $resource, array $filters, ?string $transClass = null): array
    {
        $columns = [];
        foreach (['name', 'email', 'email_verified_at', 'created_at'] as $name) {
            $columns[] = ExportColumn::make($name)
                ->label(SafeStringCastAction::cast(trans('user::users.fields.'.$name.'.label')))
                ->state(static fn (Model $record): string => self::cell($record->getAttribute($name)));
        }

        return $columns;
    }

    private static function cell(mixed $value): string
    {
        return $value instanceof \DateTimeInterface ? $value->format('d/m/Y H:i') : SafeStringCastAction::cast($value);
    }
}
