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
            ->and(str_contains($config, 'max(1, (int)'))
            ->toBeFalse($file);
    }
});

test('the access log retention is taken from the activity log value, not from a second variable', function (): void {
    $config = file_get_contents(dirname(__DIR__, 5).'/Modules/User/config/retention.php');

    expect($config)->toContain("config()->integer('activitylog.delete_records_older_than_days', 365)")
        ->and($config)->toContain('$authenticationLogDays >= 1 ? $authenticationLogDays : 365')
        ->and($config)->not->toContain('env(');
});
