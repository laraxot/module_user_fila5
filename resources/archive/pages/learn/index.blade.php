<?php

declare(strict_types=1);

/*
 * #1294: archivio non montato da Folio. Il contenuto XSS (README Genesis scaricato
 * dal repository a monte e stampato senza escape) e' stato rimosso. Non ripristinare fetch
 * esterni ne' output non sanitizzato.
 */
?>
{{-- pages_old: non routata. Scaffold /learn rimosso dal prodotto. --}}
