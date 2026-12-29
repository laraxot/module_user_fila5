<?php

declare(strict_types=1);

namespace Modules\User\Models\Traits\Mutators;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Webmozart\Assert\Assert;

trait OauthClientMutators
{
    /**
     * Un testo vuoto vale come «non indicato», e i tipi si ricavano dalle vecchie colonne come fa Passport con null.
     *
     * La colonna è arrivata dopo ed è obbligatoria: i client che c'erano già hanno '', e senza questo passaggio l'elenco
     * e la richiesta di un token danno errore 500.
     *
     * @return Attribute<list<string>, never>
     */
    protected function grantTypes(): Attribute
    {
        $passport = parent::grantTypes()->get;
        Assert::isCallable($passport);

        return Attribute::make(
            get: static function (mixed $value, array $attributes) use ($passport): array {
                $types = $passport($value === '' ? null : $value, $attributes);
                Assert::isArray($types);
                Assert::allString($types);

                return array_values($types);
            },
        );
    }
}
