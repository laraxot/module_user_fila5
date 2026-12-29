---
title: Accesso al pannello admin e nome visualizzato
updated: 2026-12-27
issues:
  - laraxot/base_roosko_fila5#17
---

# Accesso al pannello admin e nome visualizzato

Due regole di `BaseUser` che valgono per tutti i progetti che usano il modulo User.

## Chi entra in `/admin` (`BaseUser::canAccessPanel`)

Il modulo User non conosce i ruoli dei singoli progetti. Nel pannello `admin` entrano, in quest'ordine:

1. nessuno se l'utente è cancellato (`deleted_at`) o disattivato (`is_active` falso);
2. `super-admin` e `admin`;
3. i ruoli elencati in `config('permission.panel_admin_roles')`. È vuoto per default; un progetto lo valorizza nel
   proprio `config/permission.php` quando ha ruoli applicativi senza prefisso di modulo (es. `owner`, `worker`);
4. qualunque ruolo `<modulo>::admin` (`isModuleAdmin()`).

Un ruolo `<modulo>::admin` apre soltanto il pannello: cosa l'utente vede e modifica lo decidono policy e permessi.
Per questo un progetto come Restaurant non ha bisogno di righe dedicate nel modulo condiviso: `restaurant::admin`
entra già tramite il punto 4. Il vecchio ramo `restaurant::admin` è stato tolto e
`tests/Unit/SecurityCriticalPathsTest.php` impedisce che ritorni.

I pannelli dei moduli (`<modulo>::admin`) ammettono `super-admin`, il ruolo del pannello e i ruoli
`<modulo>::operator`, `<modulo>::supervisor`, `<modulo>::reader`. Il pannello `access` richiede almeno un ruolo.

## Nome mostrato da Filament (`BaseUser::getFilamentName`)

I tre campi non sono tre pezzi dello stesso nome:

| Campo | Significato | Chi lo scrive |
|---|---|---|
| `first_name`, `last_name` | nome anagrafico | form utente, registrazione, SPID/CIE, Socialite |
| `name` | nome completo, oppure identificativo generato dall'email (`giulia-1`), oppure il solo nome di battesimo | registrazione e SPID/CIE (nome completo), accessor `getNameAttribute` (identificativo), Socialite (nome) |

Prima i tre campi si concatenavano e un utente con tutti e tre valorizzati appariva come «Giulia Rossi Giulia Rossi».
La regola, in `Actions/User/GetDisplayNameByUserNamesAction`:

1. vince il nome anagrafico (`first_name` + `last_name`);
2. `name` vince solo se contiene ogni parola del nome anagrafico (es. `name` «Giulia Rossi» con il solo
   `first_name` «Giulia»): un identificativo come `giulia-1` non vince mai;
3. senza nomi: `name`, poi l'email, poi «User».

`name` si legge grezzo: il suo accessor, se il campo è vuoto, genera e salva un identificativo, e mostrare il nome
non deve scrivere nel database. Casi coperti in `tests/Unit/Models/BaseUserFilamentNameTest.php`.
