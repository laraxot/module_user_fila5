<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match;

/*
 * GDPR art. 5.1.c (#1344): i log di User finivano su disco con email e IP in chiaro, per 14 giorni.
 * Nei log va l'id dell'utente. Il guard legge i sorgenti con il tokenizer di PHP, quindi vede anche le chiamate
 * su piu' righe e le stringhe interpolate: dentro `Log::...(...)` e `logger(...)` non devono comparire `->email`,
 * `->ip()`, `getClientIp` ne' le chiavi `email`, `old_email`, `new_email`, `ip`, `ip_address`.
 * Se fallisce: loggare `user_id` al posto dell'email e togliere l'IP.
 * Limite noto: un contesto preparato in una variabile e passato dopo non si vede; per questo i log di User
 * scrivono il contesto direttamente nella chiamata.
 */

/**
 * Restituisce, per ogni chiamata di log del sorgente, i dati personali che contiene.
 *
 * @return array{calls: int, offenders: list<string>}
 */
function userLogPersonalDataIn(string $source): array
{
    $tokens = token_get_all($source);
    $count = count($tokens);
    $calls = 0;
    $offenders = [];

    for ($i = 0; $i < $count; $i++) {
        if (! is_array($tokens[$i]) || ! userLogStartsCall($tokens, $i)) {
            continue;
        }
        $calls++;
        $line = $tokens[$i][2];
        $depth = 0;
        // La chiamata finisce al `;` fuori dalle parentesi: copre anche `Log::channel('x')->info(...)`.
        for ($j = $i; $j < $count && ! ($depth === 0 && $tokens[$j] === ';'); $j++) {
            $token = $tokens[$j];
            if (in_array($token, ['(', '['], true)) {
                $depth++;
            } elseif (in_array($token, [')', ']'], true)) {
                $depth--;
            }
            if (! is_array($token)) {
                continue;
            }
            $previous = $tokens[$j - 1] ?? null;
            $afterArrow = is_array($previous) && in_array($previous[0], [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR], true);
            $isPersonal = ($token[0] === T_STRING && $afterArrow && in_array(strtolower($token[1]), ['email', 'ip'], true))
                || ($token[0] === T_STRING && strtolower($token[1]) === 'getclientip')
                || ($token[0] === T_CONSTANT_ENCAPSED_STRING && preg_match('/^[\'"]((old|new)_)?(email|ip|ip_address)[\'"]$/i', $token[1]) === 1);
            if ($isPersonal) {
                $offenders[] = 'riga '.$line.': '.$token[1];
            }
        }
        $i = $j;
    }

    return ['calls' => $calls, 'offenders' => $offenders];
}

/**
 * @param  array<int, array{0: int, 1: string, 2: int}|string>  $tokens
 */
function userLogStartsCall(array $tokens, int $i): bool
{
    $token = $tokens[$i];
    if (! is_array($token)) {
        return false;
    }
    $name = strtolower(ltrim($token[1], '\\'));
    $next = $tokens[$i + 1] ?? null;
    $previous = $tokens[$i - 1] ?? null;
    $isMember = is_array($previous) && in_array($previous[0], [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON], true);

    if (in_array($name, ['log', 'illuminate\support\facades\log'], true)) {
        return is_array($next) && $next[0] === T_DOUBLE_COLON;
    }

    return $name === 'logger' && $next === '(' && ! $isMember;
}

test('il rilevatore vede email e IP anche su piu righe e interpolati', function (): void {
    $bad = <<<'PHP'
        <?php
        Log::info('Invio email di benvenuto a '.$user->email);
        Log::debug('x', [
            'user_id' => $user->id,
            'ip_address' => request()->ip(),
        ]);
        \Illuminate\Support\Facades\Log::channel('daily')->warning("utente {$this->email}");
        logger()->info('x', ['new_email' => $email]);
        PHP;
    $good = <<<'PHP'
        <?php
        Log::info("Invio email di benvenuto all'utente {$user->id}", ['email_changed' => true]);
        $rules = ['email' => 'required|email'];
        PHP;

    expect(userLogPersonalDataIn($bad))->toBe([
        'calls' => 4,
        'offenders' => ['riga 2: email', "riga 3: 'ip_address'", 'riga 3: ip', 'riga 7: email', "riga 8: 'new_email'"],
    ])->and(userLogPersonalDataIn($good))->toBe(['calls' => 1, 'offenders' => []]);
});

test('i log del modulo User non contengono email ne IP', function (): void {
    $calls = 0;
    $offenders = [];

    foreach (Finder::create()->files()->in(dirname(__DIR__, 3).'/app')->name('*.php') as $file) {
        $found = userLogPersonalDataIn(file_get_contents($file->getPathname()));
        $calls += $found['calls'];
        foreach ($found['offenders'] as $offender) {
            $offenders[] = $file->getRelativePathname().' '.$offender;
        }
    }

    // Se il conteggio scende a zero il rilevatore ha smesso di riconoscere le chiamate, non sono spariti i log.
    expect($calls)->toBeGreaterThan(20)
        ->and($offenders)->toBe([]);
});
