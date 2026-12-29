---
title: "Manuale utente — Pannello User"
document_type: guide
status: active
module: User
created: 2026-11-23
updated: 2026-12-28
qmd: "manuale utente user pannello admin utenti ruoli permessi team tenant accessi"
---

# Manuale utente — Pannello User

Questo manuale descrive il pannello del modulo **User**, su `/user/admin`. Ogni schermata è una cattura reale,
con data e rotta nella didascalia e la sua impronta in `screenshots.json`. I dati nelle immagini sono inventati.
Quando un passo è ricavato dal codice e non è stato provato, è scritto.

## Scopo

Qui si gestiscono le persone che entrano nel sistema: account, ruoli, permessi, team, tenant (i gestori) e le regole
di accesso. Si controlla anche chi è entrato e quando.

## Accesso

Pagina di accesso: `/user/admin/login`.

![Pagina di accesso al pannello User con email e password](assets/user-admin-login.webp)

*Figura: pagina di accesso — schermata reale del 28 dicembre 2026 (`/user/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Scrivi **Email** e **Password**. **Mostra password** fa vedere quello che stai scrivendo.
2. Spunta **Ricordami** solo su un dispositivo tuo.
3. Premi **Accedi**.

Se hai dimenticato la password usa **Hai smarrito la password?**. Se entri ma non vedi una voce di menu, il tuo account
non ha il permesso per quella sezione: chiedilo a chi gestisce i ruoli.

## Dashboard

Rotta: `/user/admin`.

![Dashboard del pannello User con il grafico degli accessi e gli accessi recenti](assets/user-admin-dashboard.webp)

*Figura: dashboard — schermata reale del 28 dicembre 2026 (`/user/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

- **Accessi al giorno**: quante righe sono entrate nel registro accessi, per giorno, nell'ultimo mese.
- **Accessi utenti**: gli accessi raccolti dal monitoraggio, con il periodo a scelta. Nell'istanza di prova è vuoto
  perché il monitoraggio non raccoglie dati.
- **Accessi recenti**: gli ultimi accessi riusciti, con utente, ora, indirizzo IP e browser.

Il menu a sinistra è diviso in gruppi: Sicurezza, Autenticazione, Team, Gestione accessi, Gestione utenti,
Configurazione. Il numero accanto a una voce dice quanti elementi contiene.

## Come usare gli elenchi

Gli elenchi funzionano tutti allo stesso modo:

- **Cerca** filtra mentre scrivi; **Filtra** apre i filtri; l'icona a colonne sceglie quali colonne vedere;
- all'inizio di ogni riga ci sono le icone delle azioni: passaci sopra per leggerne il nome;
- le caselle a sinistra selezionano più righe insieme;
- il pulsante verde in alto a destra crea un nuovo elemento.

Nei moduli i campi con l'asterisco sono obbligatori: se ne manca uno il salvataggio si ferma e l'errore compare sotto
il campo.

## Utenti

Rotta: `/user/admin/users`.

![Elenco degli utenti con le schede riassuntive e le icone di riga](assets/user-admin-users.webp)

*Figura: elenco degli utenti — schermata reale del 28 dicembre 2026 (`/user/admin/users`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

In alto quattro numeri: utenti totali, utenti attivi, email verificate, accessi delle ultime 24 ore. La tabella mostra
nome visualizzato, e-mail, nome, cognome, se l'utente è attivo, quando ha verificato l'e-mail e se usa l'accesso a due
fattori (**2FA**). **Esporta Excel (XLS)** scarica l'elenco (il file non è stato aperto per questo manuale).

Le icone di riga, nell'ordine: vedi, modifica, cambia password, disattiva. Su te stesso l'icona per disattivare non
compare.

### Creare un utente

Rotta: `/user/admin/users/create`.

![Modulo per creare un utente con dati personali, accesso, ruoli e stato](assets/user-admin-users-create.webp)

*Figura: creazione di un utente — schermata reale del 28 dicembre 2026 (`/user/admin/users/create`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Premi **Crea utente**.
2. Compila **Dati personali**. Il **Nome visualizzato** è facoltativo: se lo lasci vuoto viene usato l'indirizzo email.
3. In **Accesso** scrivi l'email e una password. È temporanea: l'utente dovrà cambiarla al primo accesso.
4. In **Ruoli e permessi** spunta i ruoli. Se il tuo account non può assegnare un ruolo, il salvataggio si ferma e
   dice quale.
5. Lascia acceso **Attivo**: un utente non attivo non può entrare.
6. Premi **Salva**.

Se l'email è già di un altro account il salvataggio si ferma: ogni email si usa una volta sola.

### Modificare un utente

Rotta: `/user/admin/users/{id}/edit`.

![Modulo di modifica di un utente con le schede delle relazioni in fondo](assets/user-admin-users-edit.webp)

*Figura: modifica di un utente — schermata reale del 28 dicembre 2026 (`/user/admin/users/{id}/edit`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Gli stessi campi della creazione. Lascia vuota la **Password** per non cambiarla. In fondo ci sono le schede con ciò
che è collegato all'utente: Profili, Sicurezza, Organizzazione, Utenti social.

### Disattivare un utente

![Finestra di conferma prima di disattivare un utente](assets/user-admin-users-deactivate.webp)

*Figura: conferma prima di disattivare un utente — schermata reale del 28 dicembre 2026 (`/user/admin/users`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Premi l'icona rossa a forma di cestino nella riga.
2. Leggi l'avviso e premi **Conferma**, oppure **Annulla** per non fare niente.

L'utente sparisce dall'elenco e non può più entrare; i suoi dati restano nel database. L'elenco non ha un
filtro per ritrovarlo: per riattivarlo serve chi gestisce il sistema. Per una sospensione momentanea è meglio aprire la modifica e
spegnere **Attivo**. La conferma non è stata premuta per questo manuale: l'effetto è ricavato dal codice.

## Ruoli

Rotta: `/user/admin/roles`.

![Elenco dei ruoli con nome, guard e data](assets/user-admin-roles.webp)

*Figura: elenco dei ruoli — schermata reale del 28 dicembre 2026 (`/user/admin/roles`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Un ruolo è un insieme di permessi con un nome. I ruoli che finiscono con `::admin` aprono il pannello di quel modulo
(per esempio `gdpr::admin`). Per crearne uno premi **Crea ruolo** e compila **Nome** e **Guard** (nell'istanza di
prova è sempre `web`); nome visualizzato e descrizione sono facoltativi.

## Permessi

Rotta: `/user/admin/permissions`.

![Elenco dei permessi con nome e data di creazione](assets/user-admin-permissions.webp)

*Figura: elenco dei permessi — schermata reale del 28 dicembre 2026 (`/user/admin/permissions`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Un permesso autorizza una singola azione, per esempio `translation_file.view`. Di solito li crea il sistema: prima di
eliminarne uno chiedi a chi sviluppa, perché il codice lo cerca per nome.

## Team

Rotta: `/user/admin/teams`.

![Elenco dei team con numero di utenti e proprietario](assets/user-admin-teams.webp)

*Figura: elenco dei team — schermata reale del 28 dicembre 2026 (`/user/admin/teams`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Un team raggruppa utenti. La tabella mostra nome, numero di utenti, codice, se è un team personale e chi ne è il
proprietario. Aprendo un team trovi due schede: **Inviti ai team** e **Utenti**.

### Inviti ai team

Rotta: `/user/admin/team-invitations`.

![Elenco degli inviti ai team con e-mail, team e ruolo](assets/user-admin-team-invitations.webp)

*Figura: elenco degli inviti ai team — schermata reale del 28 dicembre 2026 (`/user/admin/team-invitations`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

**Crea invito** apre una finestra che chiede team, e-mail e ruolo. L'elenco dice se l'invito è stato accettato o
rifiutato. L'invio dell'e-mail non è stato provato.

## Tenant

Rotta: `/user/admin/tenants`.

![Elenco dei tenant con contatti, slug e team](assets/user-admin-tenants.webp)

*Figura: elenco dei tenant — schermata reale del 28 dicembre 2026 (`/user/admin/tenants`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Il tenant è l'organizzazione (il gestore) per cui si lavora. Le colonne dipendono dal progetto: in Quaeris sono nome,
e-mail, cellulare, slug e team. Lo slug è il nome usato negli indirizzi: nella modifica è bloccato.

### Utenti di un tenant

Rotta: `/user/admin/tenants/{id}/users`.

![Utenti collegati a un tenant con i pulsanti per crearne o collegarne uno](assets/user-admin-tenant-users.webp)

*Figura: utenti collegati a un tenant — schermata reale del 28 dicembre 2026 (`/user/admin/tenants/{id}/users`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Apri un tenant e scegli **Utenti** in alto. **Collega** aggiunge un utente che esiste già; **Crea utente** ne crea uno
nuovo e lo collega. Queste due operazioni non sono state completate per questo manuale.

## Registro accessi

Rotta: `/user/admin/authentication-logs`.

![Registro accessi con utente, indirizzo IP ed esito](assets/user-admin-authentication-logs.webp)

*Figura: registro accessi — schermata reale del 28 dicembre 2026 (`/user/admin/authentication-logs`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Ogni riga è un tentativo di accesso: chi, da quale indirizzo IP, quando, se è riuscito e quando è uscito. Il registro
si legge soltanto. Un super-admin vede tutto, gli altri solo se stessi e i colleghi (regola ricavata dal codice).

## Passport / API

Rotta: `/user/admin/passport/passport-dashboard`.

![Pagina Passport con lo stato delle chiavi e il menu OAuth](assets/user-admin-passport.webp)

*Figura: passport / API — schermata reale del 28 dicembre 2026 (`/user/admin/passport/passport-dashboard`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Serve a chi collega altre applicazioni. Mostra se le due chiavi sono presenti; il menu interno elenca client, token e
codici. **Nuove credenziali** crea un client. Il menu **Manutenzione** contiene comandi tecnici (installazione, chiavi,
pulizia dei token): usalo solo se sai cosa fanno. Nessuno di questi comandi è stato eseguito per questo manuale.

## Il mio profilo

Rotta: `/user/admin/my-profile-page`.

![Pagina del proprio profilo con dati e cambio password](assets/user-admin-my-profile.webp)

*Figura: il mio profilo — schermata reale del 28 dicembre 2026 (`/user/admin/my-profile-page`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

- **Informazioni del profilo**: cambia nome ed email, poi premi **Aggiorna profilo**.
- **Cambia password**: scrivi la password attuale, quella nuova due volte, poi premi **Aggiorna password**. Le regole
  sono scritte sotto il campo. Se le due password nuove non coincidono il salvataggio si ferma.

## Regole delle password

Rotta: `/user/admin/password`.

![Regole delle password: lunghezza, scadenza e caratteri richiesti](assets/user-admin-password.webp)

*Figura: regole delle password — schermata reale del 28 dicembre 2026 (`/user/admin/password`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Decide lunghezza minima, scadenza in giorni, caratteri richiesti e durata delle password temporanee. **Salva** cambia le
regole per tutti: il salvataggio non è stato provato.

## Impostazioni

Rotta: `/user/admin/setting`.

![Impostazioni del modulo User con tre interruttori](assets/user-admin-setting.webp)

*Figura: impostazioni del modulo — schermata reale del 28 dicembre 2026 (`/user/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Tre interruttori, da confermare con **Salva**:

- **Crea un team personale per ogni nuovo utente**;
- **Abilita il password grant di Passport**: vale dal prossimo avvio dell'applicazione;
- **Richiedi un solo gestore per il login SSO**: se acceso, chi entra con SSO deve appartenere a un solo gestore,
  altrimenti il login è rifiutato.

## Domande frequenti

**Ho creato un utente ma non riesce a entrare.** Controlla che **Attivo** sia acceso e che abbia almeno un ruolo.

**Un utente non trova una sezione.** Gli manca il ruolo del modulo o il permesso.

**Un utente ha perso il telefono con i codici 2FA.** Vedi la sezione sulla 2FA nel
[manuale amministratore](manuale-admin.md).

## Fonti

- [UserForm.php](../../app/Filament/Resources/UserResource/Schemas/UserForm.php),
  [UsersTable.php](../../app/Filament/Resources/UserResource/Tables/UsersTable.php),
  [TenantsTable.php](../../app/Filament/Resources/TenantResource/Tables/TenantsTable.php)
- [ScopeAuthenticationLogsToViewerAction.php](../../app/Actions/Activity/ScopeAuthenticationLogsToViewerAction.php)
- [screenshots.json](screenshots.json): data, commit e impronta di ogni schermata
