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
// Valore grezzo validato, non `config()->integer()`: se a monte arriva una
// stringa o un float (cache config vecchia, override), integer() lancia
// mentre la configurazione si carica e l'applicazione non parte. Qui un
// valore non intero, non positivo o sopra il tetto tecnico di 36500 giorni
// (100 anni, lo stesso di AuthenticationLog::prunable()) ricade sui 365
// dichiarati: mai 1 giorno, mai un errore di boot.
$authenticationLogDays = config('activitylog.delete_records_older_than_days', 365);

$superAdminSeesAllRaw = $_ENV['LOG_SUPER_ADMIN_SEES_ALL_LOGS'] ?? $_SERVER['LOG_SUPER_ADMIN_SEES_ALL_LOGS'] ?? null;

// D88 (#165): dichiarazione in forma equivalente (fullwidth `ｔｒｕｅ`,
// virgolette tipografiche, bordi NBSP, invisibili, accento in `sì`) e'
// la stessa dichiarazione nominativa: col confronto esatto valeva
// minimo privilegio in silenzio contro l'intenzione dell'operatore.
// Malformato o segnaposto resta lato stretto, come prima.
$superAdminSeesAllCanonical = null;
if (\is_string($superAdminSeesAllRaw) && mb_check_encoding($superAdminSeesAllRaw, 'UTF-8')) {
    $canonical = $superAdminSeesAllRaw;
    if (class_exists(Normalizer::class)) {
        $normalized = Normalizer::normalize($canonical, Normalizer::FORM_KD);
        $canonical = \is_string($normalized) ? $normalized : $canonical;
    }
    $canonical = preg_replace('/[\p{Cf}\p{Mn}\p{Me}]+/u', '', $canonical);
    $canonical = preg_replace('/^[\p{Z}\s._,:;!?\'\"()\[\]{}<>|«»‹›“”‘’‚„`´]+|[\p{Z}\s._,:;!?\'\"()\[\]{}<>|«»‹›“”‘’‚„`´]+$/u', '', (string) $canonical);
    $superAdminSeesAllCanonical = strtolower((string) $canonical);
}

return [
    // D17 (#165): il super-admin nominativo vede tutti i log di default;
    // false/0/off/no espliciti = minimo privilegio (propri + colleghi).
    // Valore malformato: lato stretto, mai tutti i log per un refuso.
    // D40 (#165): un host che imposta $_ENV tipizzato (true/1) dichiara
    // la stessa cosa della stringa; prima valeva minimo privilegio in
    // silenzio. false/0/malformato restano lato stretto.
    'super_admin_sees_all_logs' => $superAdminSeesAllRaw === null
        || $superAdminSeesAllRaw === true
        || $superAdminSeesAllRaw === 1
        || (\is_string($superAdminSeesAllCanonical) && \in_array($superAdminSeesAllCanonical, ['1', 'true', '(true)', 'yes', 'on', 'vero', 'si'], true)),
    'authentication_log_days' => \is_int($authenticationLogDays) && $authenticationLogDays >= 1 && $authenticationLogDays <= 36500
        ? $authenticationLogDays
        : 365,
];
