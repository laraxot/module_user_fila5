---
created: 2026-11-30
updated: 2026-12-29
title: "Manuale utente frontoffice — User"
type: user-manual
status: active
qmd: "manuale utente frontoffice cittadino account self-service folio registrazione login recupero password profilo verifica email dispositivi"
---

# Manuale utente frontoffice — modulo User

Per il cittadino o utente finale. Per le funzioni del pannello separato, consulta [manuale admin](./manuale-admin.md). Il layout dipende dal tema pubblico attivo; questa guida descrive i percorsi effettivamente definiti a sorgente, non il loro aspetto grafico.

## Accedi al servizio

Le pagine Folio di User sono montate da Cms con prefisso lingua. Le rotte web ordinarie sono registrate da `RouteServiceProvider` attraverso Xot, con [routes/web.php](../../routes/web.php); `web_tall.php` non è l'entrypoint caricato. La lingua effettiva dipende dalla configurazione dell'applicazione.

| Percorso | Condizione | Cosa fa |
|---|---|---|
| `/{lang}/auth/login` | ospite | Accesso account |
| `/{lang}/auth/register` | ospite, registrazione abilitata | Creazione account; consensi dove il tema li integra |
| `/{lang}/auth/password/reset` | nessun middleware specifico dichiarato dalla pagina Folio | Richiesta link di recupero |
| `/{lang}/auth/password/{token}` | nessun middleware specifico dichiarato dalla pagina Folio; token valido per il reset | Impostazione della nuova password |
| `/{lang}/auth/verify` | autenticato | Avviso verifica, reinvio soggetto a limitazione, correzione dell'indirizzo con la password attuale |
| `GET /email/verify/{id}/{hash}` | autenticato, firma valida, throttle 6/1 min | Verifica link email; senza prefisso lingua |
| `/{lang}/auth/password/confirm` | autenticato | Conferma password attuale, registra timestamp in sessione |
| `POST /logout` | autenticato, token CSRF | Esce dalla sessione; non usare un link GET |
| `/{lang}/auth/login/{provider}` | provider configurato | OAuth: Google, Microsoft, GitHub, Auth0 |
| `/{lang}/dashboard` | autenticato, identità verificata | Accesso ad area riservata, profilo e notifiche |
| `/{lang}/profile/edit` | autenticato, identità verificata | Aggiorna i propri dati, password o cancella account se autorizzato |

I nomi delle route OAuth non garantiscono la disponibilità di un provider: dipende dalla configurazione. Il vincolo lingua usa le locale configurate; non è fisso a it/en.

## Registrazione, accesso e recupero

- Apri la pagina di registrazione solo se abilitata; altrimenti richiedi l'account al responsabile del servizio. Segui i consensi effettivamente mostrati.
- Accedi con il tuo account ed eventuale MFA richiesta; verifica l'indirizzo quando il servizio lo richiede.
- Per recuperare la password, richiedi un link dalla pagina di recupero. Il link è generato sulla base dell'URL configurato, non dell'header Host. Segui il link ricevuto per impostare la nuova password. Non condividere né catturare token, indirizzi reali o email di reset.
- Se hai scritto male l'indirizzo, correggilo nella pagina di verifica con la password attuale: il link arriva al nuovo indirizzo.
- Per verificare l'email, usa il link firmato quando sei autenticato. Per una conferma password, inserisci la password attuale nella pagina dedicata: non è un semplice redirect.

## Profilo

La dashboard riservata collega profilo e notifiche. In [profilo](../../resources/views/pages/profile/edit.blade.php) puoi:

1. Aggiornare nome e cognome. Per cambiare l'indirizzo email occorre confermare la password attuale; la verifica precedente viene azzerata e, quando prevista, viene inviata una nuova richiesta di verifica.
2. Cambiare password con quella attuale e la conferma della nuova. La nuova password deve rispettare le regole del servizio.
3. Chiedere di cancellare l'account: la password e la policy sono controllate e l'azione GDPR gestisce revoca e uscita. È un'operazione effettiva, non un esempio da provare su account reali.

Il codice contiene pagine area-personale, ma non tutte rappresentano servizi completi (ad esempio impostazioni). Non presumere che pratiche o servizi siano operativi. I dispositivi e la cronologia accessi sono capacità del modulo; non è provata una pagina FO autonoma per consultarli. Le risorse del pannello dipendono dai permessi: [altre figure](./manuale-altre-figure.md).

## Se qualcosa non funziona

| Sintomo | Verifica |
|---|---|
| Registrazione non disponibile | Il servizio può averla disabilitata |
| Link firmato o reset non valido | Richiedi un nuovo link attraverso il servizio; non modificare l'URL |
| Richiesta di verifica o conferma | Completa il passaggio usando il tuo account |
| Login social assente o non disponibile | Provider configurato e autorizzato; contatta chi gestisce il servizio |
| Accesso negato al pannello | Ruoli e tenant consentiti; non tentare di aggirare il gate |

## Fonti e schermate

- [Entry point web](../../routes/web.php), [Socialite](../../routes/socialite.php), [provider](../../app/Providers/RouteServiceProvider.php).
- [Pagine Folio di autenticazione](../../resources/views/pages/auth/), [dashboard](../../resources/views/pages/dashboard/index.blade.php), [profilo](../../resources/views/pages/profile/edit.blade.php).
- [Contratti auth](../contracts/auth.md), [registro accessi](../contracts/registro-accessi.md).
- [Manifesto delle schermate](./screenshots.json): solo back office. La [pagina di accesso al pannello](./assets/user-admin-login.webp) non è la pagina pubblica descritta qui. Le schermate di accesso, recupero senza token, verifica e profilo sintetico devono ancora essere collaudate secondo la [story 4796](../../../../../docs/progetto/stories/4796-manuali-owner-evidenze-reali.story.md). Il PDF non è stato rigenerato.

— ChatGPT Quaeris manuali-owner · verifica statica su `ae4b57b352a788fce5d81c43f457942df2326407`
