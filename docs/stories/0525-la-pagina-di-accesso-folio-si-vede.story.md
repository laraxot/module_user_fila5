---
created: 2026-12-24
updated: 2026-12-24
title: "La pagina di accesso Folio si vede, e un accesso rifiutato dice perche'"
type: story
status: review
date: 2026-12-24
module: User
related:
  - ./0523-secondo-fattore-e-tentativi-password-front-office.story.md
  - ../../../Notify/docs/stories/0001-mailer-dichiarati-e-tabelle-sulla-propria-connessione.story.md
  - ../../../../../docs/progetto/stories/4798-front-office-design-excellence.story.md
qmd: "bmad story folio route has login sso google errore accesso team_user uuid media connessione test rossi"
---

# La pagina di accesso Folio si vede, e un accesso rifiutato dice perche'

Issue: [#1310](https://github.com/quaeris-tv/base_quaeris_fila5/issues/1310) · corsia `claude-wsl-verifica`.

## Context and Problem Statement

La suite di User aveva 123 test rossi. Sotto c'erano sia test vecchi sia difetti che un utente incontra: chi falliva
l'accesso con Google finiva sul login del pannello invece che su quello pubblico, e se arrivava su quello giusto non
leggeva nessun messaggio. Quali rossi sono difetti, e come si correggono all'origine?

## Decision Drivers

- `Route::has()` guarda solo le rotte di Laravel: i nomi delle pagine Folio stanno in `FolioRoutes`.
- Un test rosso si corregge nel codice se il codice sbaglia, nel test se il test descrive un comportamento tolto.
- Nessuna esclusione e nessun test cancellato.

## Considered Options

1. Sostituire `Route::has('login')` caso per caso con `try { route(...) }`.
2. Un'Action sola, `HasNamedRouteAction`, che guarda sia Laravel sia Folio.
3. Registrare le pagine Folio anche come rotte Laravel.

## Decision Outcome

Scelta: **2**. La 1 nasconde gli errori veri dietro un'eccezione. La 3 duplica ogni pagina.

### Difetti corretti

| Difetto | Effetto | Correzione |
|---|---|---|
| `Route::has()` non vede le pagine Folio | accesso Google fallito → login del pannello; link «password dimenticata» assente | `HasNamedRouteAction` in 7 punti |
| `LoginWidget` mostrava solo gli errori di campo | accesso Google rifiutato: la pagina si ricaricava muta | riquadro `role="alert"` per gli errori generali |
| `team_user.user_id` creata numerica | un UUID `6996c86a-…` diventava 6996: un team di 2 membri ne mostrava 23 | `uuid` nella migrazione che crea la tabella |
| `media_model` di Spatie | eliminando un utente si cercava `media` nel database degli utenti | `Modules\Media\Models\Media` |
| recupero password su `localhost` | errore: tabella cercata su una connessione vecchia | connessione `user`, come negli altri domini (#1293) |
| `RevokeUserAccessAction` legata a `BaseUser` | contratto aggirato in 4 punti | `UserContract&Model` |
| 13 permessi di `activity`, `snapshot`, `stored_event` | controllati nel codice, non assegnabili dai ruoli | aggiunti a `PermissionSeeder` |
| banner dei cookie inserito dopo gli script | sulle pagine con un modulo la pagina scendeva di 130-170 px dopo il primo disegno (CLS 0,15-0,19) | il layout riserva il posto prima di `livewire.min.js`, `InjectCookieBanner` lo usa |
| `OauthClientFactory` con `scopes` | la tabella non ha quella colonna: seeder in errore | campo tolto |

### Classi tornate con una sincronizzazione

Cinque classi e due viste erano gia' state tolte da questo repository ed erano tornate con una sincronizzazione dei
moduli. Nessuno le chiama. `Http/Livewire/Profile/SuperAdmin` accendeva i poteri di amministratore senza controlli.
Tolte di nuovo: `UserPermissionBasePolicy`, `PermissionsSeeder`, `Livewire/Profile/SuperAdmin`, `Livewire/Team/Change`,
`Livewire/Socialite/Buttons`. Se restano nel repository del modulo torneranno: vedi Residui.

### Consequences

- Buono: `route('login')` e il controllo «esiste?» danno la stessa risposta.
- Buono: i test di profilo fissano la modalita' MFA invece di dipendere dal dominio.
- Cattivo: la correzione di `team_user` vale per le installazioni nuove. Vedi Residui per quelle esistenti.

### Confirmation

- `Xot/tests/Unit/Actions/Route/HasNamedRouteActionTest.php`, `User/tests/Unit/Actions/Auth/GetLoginUrlActionTest.php`.
- `User/tests/Feature/Socialite/OauthLocalizedLoginFlowTest.php`: il messaggio compare una volta sola, con `role="alert"`.
- `User/tests/Feature/TeamManagement*Test.php`: conteggi dei membri.

## Esito

Prove del 2026-12-24, su MariaDB usa e getta con dati sintetici.

| Prova | Esito |
|---|---|
| Suite User intera (2.185 test in tre corsie) | 2.057 verdi, 13 rossi (prima 123), 86 saltati, 6 da scrivere, 23 senza asserzioni |
| Suite Lang | 288 verdi (prima 2 rossi: 14 voci scritte in automatico tolte dai file inglesi, un test superato da #1284) |
| Suite Gdpr | 243 verdi, 24 saltati |
| Test di accesso, SSO e MFA rilanciati dopo la revisione | 569 verdi, 0 rossi |
| PHPStan `max` sui file PHP toccati, Notify, Lang e Gdpr compresi | 0 errori |
| Browser su `manager.quaeris.it`: 15 pagine × 4 larghezze, ospite e utente | 60 viste, 0 con problemi (prima 10, tutte per lo spostamento della pagina) |

Il controllo nel browser guarda axe, chiavi di traduzione grezze, errori JavaScript, blocchi CSP, richieste a terzi e
spostamenti della pagina; e' stato fatto solo in Chrome. L'accesso Google rifiutato e' stato provato a parte, in italiano a
320 px e in inglese a 1440: si resta sulla pagina del sito, il messaggio e' nella lingua giusta e riceve il fuoco, axe pulito.

### Revisione indipendente

Un secondo agente ha riletto le modifiche senza averle scritte e ha trovato dieci punti. Corretti:

- dove il tema pubblico e' spento (`quaeris.it`) un accesso rifiutato sarebbe finito sulla pagina Folio, che li' da' 500:
  `GetLoginUrlAction` ora la usa solo se `register_pub_theme` e' acceso, altrimenti resta il pannello;
- `services.mailgun.endpoint` fisso faceva risultare Mailgun un fornitore in uso nel censimento dei sub-responsabili;
- una variabile nuova presente ma vuota nascondeva quella vecchia;
- senza mittente l'errore era generico, e alcuni ripieghi spedivano a nome di `noreply@fixcity.eu`: `GetDefaultSenderAction`;
- `notification_types` va creata anche nel database di Notify dove e' separato: la migrazione rigira;
- una notifica Filament restava in coda e usciva nel pannello dopo un accesso riuscito;
- tre test non potevano fallire;
- una modifica a `SaveTransAction`, che poteva cancellare un file di lingua durante un'altra scrittura, e' stata annullata.


## Residui

- **Installazioni esistenti**: se in produzione `team_user.user_id` e' `bigint`, i membri salvati sono sbagliati e non si
  recuperano da soli. Va guardata la colonna prima di decidere; nessuna conversione automatica e' stata aggiunta.
- `quaeris.it` non accende il tema pubblico ma Folio ne monta le pagine: li' danno 500 se manca `public_html/build`.
  Il front office acceso e' `manager.quaeris.it` (story 4798).
- Restano rossi i test che vietano le migrazioni vecchie di User (`UserMigrationSyntaxTest`, `IndexesLiveInOwner*`,
  `QueryIndexesLive*`): i file sono tornati con le sincronizzazioni e cancellarli e' una decisione.
