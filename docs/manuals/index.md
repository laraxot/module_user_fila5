---
title: "Manuale User"
type: manuals-index
status: active
module: User
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale user indice ingresso pannello ruoli menu problemi"
---

# Manuale User

User gestisce **chi entra e cosa può fare**: account, accesso, ruoli, permessi, team e tenant. Decide l'ingresso in tutti i pannelli.

## In breve

- **Dove**: pannello `/user/admin`, accesso da `/user/admin/login`; sul sito, le pagine `/{lingua}/auth/…`
- **Per chi**: tutti per il proprio account; amministratori per gli account degli altri
- **Non fa**: non gestisce i dati anagrafici degli altri moduli e non permette di impersonare un altro utente

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Accedere, registrarmi o recuperare la password dal sito | [Manuale front office](manuale-utente-frontoffice.md) |
| Cambiare password o attivare il secondo fattore | [Il tuo account, passo passo](#il-tuo-account-passo-passo) |
| Creare un utente o assegnare un ruolo | [Manuale amministratore](manuale-admin.md) |
| Configurare OAuth, accesso social o email di reset | [Manuale super-admin](manuale-super-admin.md) |
| Dare accesso a operatori, supporto o auditor | [Altre figure](manuale-altre-figure.md) |
| Vedere ogni schermata campo per campo | [Manuale completo](manuale-utente.md) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Ospite | Accede, recupera la password, si registra se la registrazione è aperta |
| Utente | Aggiorna il proprio profilo. Non può assegnarsi ruoli né vedere i dati degli altri |
| `user::admin` | Entra nel pannello e gestisce gli utenti dei propri gestori. **Non** può modificare o eliminare un super-admin, eliminare se stesso, ripristinare account eliminati né creare o modificare i collegamenti social |
| `super-admin` | Entra in ogni pannello e gestisce tutto, comprese Password, Passport / API e Impostazioni |

## Voci del pannello

Le voci dipendono dai permessi. Principali:

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Utenti, Profili | Account e profili | [UserResource](../../app/Filament/Resources/UserResource.php) |
| Ruoli, Permessi | Chi può fare cosa | [RoleResource](../../app/Filament/Resources/RoleResource.php) |
| Team, Utenti team, Permessi team, Inviti ai team | Gruppi di lavoro e inviti | [TeamResource](../../app/Filament/Resources/TeamResource.php) |
| Tenant, Utenti tenant | Organizzazioni e appartenenze | [TenantResource](../../app/Filament/Resources/TenantResource.php) |
| Registro accessi, Dispositivi, Reimpostazioni password | Controllo degli accessi. Il registro degli accessi è di sola lettura per tutti | [AuthenticationLogResource](../../app/Filament/Resources/AuthenticationLogResource.php) |
| Passport / API: client e token OAuth | Integrazioni applicative | [cluster Passport](../../app/Filament/Clusters/Passport/Resources) |
| Provider social, Provider SSO, Utenti social | Accesso con fornitori esterni | [cluster Socialite](../../app/Filament/Clusters/Socialite/Resources) |
| Impostazioni | Team personale automatico, password grant di Passport, un solo gestore per il login SSO | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

Il gruppo **Aspetto** (logo, colori, CSS…) è nel codice ma l'accesso è negato a tutti: non cercarlo nel menu. «Credenziali dei provider social» esiste solo in ambiente locale.

## Chi entra in quale pannello

La regola è una sola per tutti i moduli e sta in `canAccessPanel()`:

- un account **disattivato o cancellato** non entra da nessuna parte;
- il `super-admin` entra ovunque;
- nel pannello di un modulo (per esempio `/notify/admin`) entra chi ha uno dei ruoli `<modulo>::admin`, `<modulo>::operator`, `<modulo>::supervisor` o `<modulo>::reader`;
- nel pannello principale `/admin` entrano `super-admin`, `admin` e chi amministra almeno un modulo.

Entrare non basta per operare: cosa si vede e si modifica lo decidono i permessi. Una **password scaduta** non blocca l'ingresso, ma porta alla pagina per cambiarla.

## Il tuo account, passo passo

1. Accedi con email e password. Se il sistema chiede un codice a 6 cifre, copialo dall'app di autenticazione: dura poco, se non funziona aspetta il successivo.
2. Per cambiare password scrivi quella attuale, poi due volte la nuova. La regola di base è: almeno 8 caratteri, maiuscole e minuscole, un numero, un simbolo, e non deve comparire in fughe di dati note. Se il gestore ha requisiti più alti, vale la regola scritta sotto il campo.
3. Per attivare il secondo fattore inquadra il QR con l'app e conferma con il codice. **Conserva i codici di recupero**: servono se perdi il telefono.
4. Sui computer condivisi esci con il pulsante di uscita: chiudere la scheda non basta.

## Regole per chi amministra

- Dai a ogni ruolo solo i permessi necessari e provali con un account di prova.
- Assegna `super-admin` a pochissime persone, mai a un account condiviso.
- Azzera il secondo fattore di un utente solo dopo averne verificato l'identità.
- Non inviare password temporanee o segreti OAuth in chat o ticket. Un segreto esposto va rigenerato.

## Utenti di un gestore: chi vede cosa

Nella scheda di un gestore, la pagina **Utenti** mostra solo le persone collegate a quel gestore.

- Un amministratore utenti vede e gestisce solo le persone dei propri gestori. Non può toccare un super-admin né eliminare se stesso.
- Collegare una persona già esistente o scollegarla è riservato al super-admin.
- Eliminare una persona è diverso da scollegarla: l'eliminazione chiude il suo account, lo scollegamento toglie solo l'accesso a quel gestore. Nel dubbio, fermati e chiedi.
- Se la pagina mostra un errore o un divieto di accesso, non riprovare con account di altri e non incollare in chat o ticket password, codici o schermate con email di altre persone. Segna solo: ora, pagina, cosa stavi facendo e il tuo ruolo. Con queste quattro cose chi assiste può ritrovare l'errore nei registri senza esporre dati personali.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Password nuova rifiutata | Non rispetta la regola o compare in fughe di dati note | Leggi il testo sotto il campo e scegline un'altra |
| Codice a 6 cifre sempre sbagliato | Orologio del telefono non automatico | Attiva l'ora automatica |
| Link di reset scaduto o già usato | Vale una sola volta e per poco tempo | Richiedine uno nuovo |
| Non vedi una sezione | Manca un permesso | Chiedi all'amministratore indicando la sezione |
| Utente creato ma non entra | Manca il ruolo del pannello o l'account è disattivato | Controlla ruolo e interruttore **Attivo** |
| Un ex membro del team vede ancora dei dati | Ha ruoli assegnati direttamente | Togli anche quelli |
| Accesso social non riconosce l'account | L'email del fornitore è diversa | Accedi con le credenziali; non creare un secondo account |

## Limiti e stato delle prove

- Le 17 schermate del manuale completo sono del 28 dicembre 2026, prese da super-admin su un'istanza di prova con dati sintetici; date, rotte e impronte in [screenshots.json](screenshots.json). Si rifanno con `node bin/capture-manuals.cjs User`. Salvataggio delle regole password e comandi di Passport non provati.
- Prova per ruolo e prova di accessibilità non ancora eseguite.

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/User/app/Models/BaseUser.php`: `canAccessPanel()`: chi entra dove
- `laravel/Modules/User/app/Datas/PasswordData.php`: regola della password
- `laravel/Modules/User/app/Models/Policies/BaseUserPolicy.php`: cosa può fare un amministratore sugli altri account
- `laravel/Modules/User/routes/socialite.php`: fornitori ammessi: `google`, `microsoft`, `github`, `auth0`

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev addbc54200, sha256 fonte: a7be15bc4a78b5c451fe7b3b2629333db6f273344f7b57abe29d86987994eb4d); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `user.md`, `admin.md`, `superadmin.md`, `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 6d27d611d0:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
