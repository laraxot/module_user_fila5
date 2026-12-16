<?php

declare(strict_types=1);

/*
 * Conservazione dei log di accesso (REQ-27, module_quaeris_fila5#165). Un solo valore per i log di accesso e per le attivita':
 * si legge da `activitylog.delete_records_older_than_days` (config dell'applicazione, che legge `LOG_RETENTION_DAYS`, default 365
 * giorni = i 12 mesi della privacy policy). Se i due valori divergessero, un registro durerebbe piu' dell'altro senza che nessuno
 * l'abbia deciso. La cancellazione non si annulla: cambiarlo e' una decisione presa con il titolare dei dati, non un ritocco
 * (ADR Quaeris `log-accessi-conservazione-e-visibilita`). Fail-closed: un valore non positivo a monte non e' una decisione e
 * non diventa "1 giorno" (la retention piu' distruttiva possibile): si ricade sui 365 dichiarati.
 */
$authenticationLogDays = config()->integer('activitylog.delete_records_older_than_days', 365);

return [
    'authentication_log_days' => $authenticationLogDays >= 1 ? $authenticationLogDays : 365,
];
