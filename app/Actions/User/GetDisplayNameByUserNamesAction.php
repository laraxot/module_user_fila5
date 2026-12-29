<?php

declare(strict_types=1);

namespace Modules\User\Actions\User;

use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Nome da mostrare per un utente (menu utente Filament, avatar, storici).
 *
 * I tre campi non sono tre pezzi dello stesso nome: `first_name` e `last_name` sono il nome
 * anagrafico; `name` e' il nome completo (registrazione, SPID/CIE) oppure un identificativo generato
 * dall'email (`giulia-1`, vedi BaseUserMutators::getName()) o il solo nome di battesimo (Socialite).
 * Concatenarli ripeteva il nome («Giulia Rossi Giulia Rossi», laraxot/base_roosko_fila5#17).
 *
 * Regola: vince il nome anagrafico; `name` vince solo se ne contiene ogni parola (es. `name`
 * «Giulia Rossi» con il solo `first_name` «Giulia»). Senza nomi: l'email, poi «User».
 */
class GetDisplayNameByUserNamesAction
{
    use QueueableAction;

    public function execute(?string $name, ?string $firstName, ?string $lastName, ?string $email): string
    {
        $name = Str::squish($name ?? '');
        $personName = Str::squish($firstName.' '.$lastName);

        if ($personName === '') {
            return $name !== '' ? $name : $this->emailOrDefault($email);
        }

        return $name !== '' && $this->containsAllWords($name, $personName) ? $name : $personName;
    }

    private function emailOrDefault(?string $email): string
    {
        $email = trim($email ?? '');

        return $email !== '' ? $email : 'User';
    }

    private function containsAllWords(string $haystack, string $needle): bool
    {
        return array_diff(
            explode(' ', mb_strtolower($needle)),
            explode(' ', mb_strtolower($haystack)),
        ) === [];
    }
}
