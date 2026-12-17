<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * module_quaeris_fila5#165: la conservazione dei log di accesso e delle attivita' e' un solo valore. Lo legge da `LOG_RETENTION_DAYS`
 * la config dell'applicazione (default 365 giorni = 12 mesi della privacy policy) e la config del modulo User la riprende da li',
 * senza una seconda variabile. Fail-closed: un valore invalido (0, negativo, non numerico) ricade sui 365 dichiarati, non su
 * "1 giorno" come faceva `max(1, (int) ...)`: un refuso in `.env` non deve svuotare il registro al primo prune.
 */

test('the application config reads one variable and falls back to the declared retention when invalid', function (): void {
    $laravel = dirname(__DIR__, 5);

    foreach (['/config/activitylog.php', '/config/localhost/activitylog.php'] as $file) {
        $config = file_get_contents($laravel.$file);

        // toContain(a, b) cerca entrambi gli aghi: il messaggio va fuori.
        expect(str_contains($config, "filter_var(env('LOG_RETENTION_DAYS', 365), FILTER_VALIDATE_INT"))
            ->toBeTrue($file)
            // Tetto tecnico: un intero enorme produce una soglia con anno
            // negativo che il database non confronta (retention infinita in
            // silenzio), quindi ricade sui 365 come gli altri valori invalidi.
            ->and(str_contains($config, "'max_range' => 36500"))
            ->toBeTrue($file)
            ->and(str_contains($config, 'max(1, (int)'))
            ->toBeFalse($file);
    }
});

test('the access log retention is taken from the activity log value, not from a second variable', function (): void {
    $config = file_get_contents(dirname(__DIR__, 5).'/Modules/User/config/retention.php');

    // Valore grezzo validato: `config()->integer()` lancia su stringa/float
    // mentre la configurazione si carica, cioe' l'applicazione non parte.
    expect($config)->toContain("config('activitylog.delete_records_older_than_days', 365)")
        ->and($config)->not->toContain('= config()->integer(')
        ->and($config)->toContain('\\is_int($authenticationLogDays)')
        ->and($config)->toContain('$authenticationLogDays <= 36500')
        // D17: la sola env ammessa qui e' la visibilita' super-admin, non una seconda retention.
        ->and($config)->not->toContain("[\'LOG_RETENTION")
        ->and($config)->toContain('LOG_SUPER_ADMIN_SEES_ALL_LOGS');
});
