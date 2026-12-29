<?php

declare(strict_types=1);

namespace Modules\User\Filament\Concerns;

use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Actions\GetTransKeyAction;

/**
 * Titolo della scheda e nome del record di un RelationManager presi dalle traduzioni del modulo.
 *
 * Senza, Filament li ricava dal nome della relazione e in pagina si legge "Authentications" o "Nuovo team user".
 * Chiavi lette: `plural_label` (scheda e intestazione) e `label` (record), nel gruppo del RelationManager:
 * `AuthenticationLogsRelationManager` -> `user::authentication_log`. Se la chiave manca resta il testo di Filament.
 *
 * @phpstan-require-extends RelationManager
 */
trait HasTranslatedRelationLabels
{
    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return static::relationLabel('plural_label') ?? parent::getTitle($ownerRecord, $pageClass);
    }

    protected static function getModelLabel(): ?string
    {
        $label = static::relationLabel('label');

        return $label === null ? parent::getModelLabel() : mb_strtolower(mb_substr($label, 0, 1)).mb_substr($label, 1);
    }

    protected static function getPluralModelLabel(): ?string
    {
        return static::relationLabel('plural_label') ?? parent::getPluralModelLabel();
    }

    protected static function relationLabel(string $name): ?string
    {
        $key = app(GetTransKeyAction::class)->execute(static::class).'.'.$name;
        $label = trans($key);

        return is_string($label) && $label !== '' && $label !== $key ? $label : null;
    }
}
