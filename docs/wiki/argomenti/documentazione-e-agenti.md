---
title: "User · Documentazione, wiki e strumenti per agenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, documentazione-e-agenti]
qmd: "User Documentazione, wiki e strumenti per agenti"
---

# User · Documentazione, wiki e strumenti per agenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Audit BMAD — User](#audit-47e20ca7c9) · `bmad/audit.md` · stato review
- [ECC — modulo User](#00-index-f2ea291f2e) · `ecc/00-index.md` · stato in-progress
- [ECC audit operativo — User](#user-ecc-audit-0654a79e2b) · `ecc/user-ecc-audit.md` · stato review
- [Note di codice](#readme-f26c9aebfa) · `note-codice/README.md` · stato active
- [links](#links-908e344939) · `note-codice/View/Components/links.md`
- [Pandoc Documentation Generation](#pandoc-guide-e790021656) · `PANDOC-GUIDE.md`
- [Ciclo di vita della credenziale](#ciclo-di-vita-della-credenziale-006af6e9b9) · `wiki/ciclo-di-vita-della-credenziale.md`
- [Memories Index](#index-fbc3a1e748) · `wiki/memories/INDEX.md`
- [readme](#readme-07203d48e8) · `wiki/readme.md`
- [Rules Index](#index-5929c4b2d5) · `wiki/rules/INDEX.md`

<a id="audit-47e20ca7c9"></a>

## Audit BMAD — User

Fonte `bmad/audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-01
title: "Audit BMAD — User"
type: audit
status: review
updated: 2026-11-16
module: User
qmd: "audit BMAD User sintesi finding P0 P1 PHPStan Pest"
~~~

</details>

SSoT dettagliata: [audits/user-audit.md](../../bmad/audits/user-audit.md) · scopo: [purpose.md](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4)

**In una frase:** chi è chi e cosa può fare: utenti, ruoli, permessi, team, OAuth, accesso ai pannelli.

**Lo scopo:** User risponde a tre domande e non ad altre: chi sei, cosa puoi fare, per conto di chi. Tutto il resto che si sa di una persona appartiene al dominio, non a User.

#### Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 713 |
| Test PHP | 233 |
| Models | 123 |
| Policy | 39 |
| Resource | 37 (35 file `*Resource.php` ricontati il 2026-11-19) |
| Widget | 31 |
| Actions | 90 (di cui 83 in `app/Actions`, il resto in `app/Filament/**/Actions`) |
| Services | 0 |
| Migration | 83 |
| Lang IT | 264 |
| `->label('..')` letterali | 24 |
| `@phpstan-ignore` | 1 |
| Policy con `return true` | 8 (2026-11-16; ricontati il 2026-11-19: 4 file policy con `return true`) |
| Marker di conflitto | 0 |

#### Top finding

- **P0-U1** `user::admin` scavalca `RolePolicy/PermissionPolicy/TeamPolicy` (before → true, verificato a runtime): escalation — `Xot/app/Models/Policies/XotBasePolicy.php:21; User/app/Models/Policies/RolePolicy.php`
- **P0-U2** `PermissionPolicy` view/create/update/delete = true (solo `viewAny` false) — `User/app/Models/Policies/PermissionPolicy.php:25,33,41,50`
- **P1-U3** 18 policy scrivono su DB durante l'autorizzazione (`hasPermissionToOrCreate`) — `User/app/Models/Traits/HasSpatiePermission.php:14`
- **P1-U4** `restaurant::admin` cablato nel core HR (`canAccessPanel`, `ADMIN_ROLES`) — `User/app/Models/BaseUser.php:~298,~318`; `ADMIN_ROLES` in `User/app/Models/Policies/BaseUserPolicy.php:27`

#### Gate

- PHPStan `Modules/User`: **0 errori** (17:08).
- Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri).
- Security/runtime: story figlie su finding P0/P1 dell'audit dettagliato.

#### Seguito

[epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) · [decision-log.md](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) · [story](storie-aperte-0001-0275.md#0247-module-bmad-audit-53cbdc2d8a) · [piano](../../bmad/piano-miglioramento.md) · [ECC](#user-ecc-audit-0654a79e2b)


<a id="00-index-f2ea291f2e"></a>

## ECC — modulo User

Fonte `ecc/00-index.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC — indice operativo User"
type: index
status: in-progress
updated: 2026-11-16
module: User
qmd: "ECC indice User verification gates esito"
~~~

</details>

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato (2026-11-16) | [audit](../../bmad/audits/user-audit.md) |
| PHPStan `Modules/User` | 0 errori; 0 anche sul tree `Modules` (2026-11-16) | `phpstan analyse Modules/User` (17:08) |
| Pest | skip documentato | DB test `10.100.200.53` irraggiungibile + `TestDatabaseGuard` |
| Security review | P0 aperti | P0-U1/P0-U2 verificati a runtime (script mock): escalation `user::admin` |
| Docs pack | aggiornato | audit, epics, decision-log, brainstorming, story |

Dettaglio: [user-ecc-audit.md](#user-ecc-audit-0654a79e2b)


<a id="user-ecc-audit-0654a79e2b"></a>

## ECC audit operativo — User

Fonte `ecc/user-ecc-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC audit operativo — User"
type: ecc-audit
status: review
updated: 2026-11-19
module: User
qmd: "ECC audit User security-review clean-code laravel-verification verification-loop tdd-workflow"
~~~

</details>

#### Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD: ogni finding diventa story in [epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987), con lock,
fix alla causa, PHPStan + Pest, aggiornamento docs/QMD. Le abilità ECC sono scelte on-demand
(`ecc-ptvx-workflow`); qui è registrato **l'esito**, non la checklist vuota.

#### Esito per skill (2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` (DRY/KISS, Actions-over-Services) | parziale | classe morta `UserPermissionBasePolicy`; 24 label letterali; 2 `extends` Filament diretti |
| `security-review` (policy, accesso pannello, dati) | P0 aperti | P0-U1/P0-U2 verificati a runtime (script mock): escalation `user::admin` |
| `laravel-verification` (route, policy, migration additive) | parziale | `canAccessPanel` testato (`SecurityCriticalPathsTest`, `AdminPanelAuthenticationTest`); `PermissionPolicy` non testata |
| `verification-loop` (PHPStan max + Pest) | PHPStan ok, Pest skip | PHPStan 0 errori; Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri). |
| `tdd-workflow` (regressione sui P0) | aperto | scrivere prima il Pest rosso su `user::admin` → `RolePolicy::before` (null atteso) |
| `documentation-sync` | fatto | pack aggiornato: [audit](../../bmad/audits/user-audit.md), [epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987), [decision-log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) |
| `context-engineering` | fatto | source-first; il perché in [purpose](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4) |

#### Input misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 713 |
| Test PHP | 233 |
| Models | 123 |
| Policy | 39 |
| Resource | 37 (35 file `*Resource.php` ricontati il 2026-11-19) |
| Widget | 31 |
| Actions | 90 (di cui 83 in `app/Actions`, il resto in `app/Filament/**/Actions`) |
| Services | 0 |
| Migration | 83 |
| Lang IT | 264 |
| `->label('..')` letterali | 24 |
| `@phpstan-ignore` | 1 |

#### Finding da trasformare in story

- **P0-U1** `user::admin` scavalca `RolePolicy/PermissionPolicy/TeamPolicy` (before → true, verificato a runtime): escalation — `Xot/app/Models/Policies/XotBasePolicy.php:21; User/app/Models/Policies/RolePolicy.php`
- **P0-U2** `PermissionPolicy` view/create/update/delete = true (solo `viewAny` false) — `User/app/Models/Policies/PermissionPolicy.php:25,33,41,50`
- **P1-U3** 18 policy scrivono su DB durante l'autorizzazione (`hasPermissionToOrCreate`) — `User/app/Models/Traits/HasSpatiePermission.php:14`
- **P1-U4** `restaurant::admin` cablato nel core HR (`canAccessPanel`, `ADMIN_ROLES`) — `User/app/Models/BaseUser.php:~298,~318`

#### Anti-pattern vietati

- baseline o `@phpstan-ignore` senza motivazione; test svuotati per silenziare errori;
- `migrate:fresh`, `RefreshDatabase`, `--force` su migrate; `laravel/public` al posto di `public_html`;
- nascondere la navigazione al posto di un controllo di accesso (`canAccess`/policy);
- comportamento, schermate o numeri inventati;
- docs con date nel nome file.

#### Riferimenti

- [00-index](#00-index-f2ea291f2e) · [BMAD audit](#audit-47e20ca7c9) · [audit dettagliato](../../bmad/audits/user-audit.md)


<a id="readme-f26c9aebfa"></a>

## Note di codice

Fonte `note-codice/README.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Note di codice — User"
document_type: index
category: documentation
module: User
status: active
updated_at: '2026-12-01'
~~~

</details>

File `.md` spostati qui da `app/` il 2026-12-01
([base_quaeris_fila5#286](https://github.com/laraxot/base_quaeris_fila5/issues/286)),
conservando il percorso d'origine. Sono appunti, non documentazione: non hanno titolo,
non hanno un lettore previsto, e stavano accanto al codice di cui parlano.

#### Perche' non stavano in `app/`

In `app/` sta solo codice che gira. Un `.md` la' dentro non viene letto da nessuno — non e'
nell'indice della documentazione e non lo si incontra sfogliando `docs/` — quindi invecchia
senza che si veda.

#### Cosa c'e'

- `Filament/Widgets/Auth/links.md` e `View/Components/links.md` — elenchi di collegamenti
  lasciati accanto al codice. Chi li riconosce li porti nella documentazione vera del
  modulo o li cancelli scrivendolo qui.


<a id="links-908e344939"></a>

## links

Fonte `note-codice/View/Components/links.md`


<a id="pandoc-guide-e790021656"></a>

## Pandoc Documentation Generation

Fonte `PANDOC-GUIDE.md`

This guide explains how to generate distributable documentation for this module using Pandoc.

#### Installation

Pandoc is installed at `~/.local/bin/pandoc`. Verify:

```bash
pandoc --version
# pandoc 3.10.1
# Features: +server +lua
```

#### Generate HTML

Convert markdown files to standalone HTML:

```bash
# Single file
pandoc -s -t html docs/README.md -o docs/README.html

# With table of contents
pandoc -s --toc -N -t html docs/README.md -o docs/README.html
```

#### Generate PDF

Convert to PDF (requires LaTeX):

```bash
# Basic PDF
pandoc docs/README.md -o docs/README.pdf

# PDF with TOC and numbered sections
pandoc -N --toc docs/README.md -o docs/README.pdf
```

#### Batch Generate

Convert all markdown files in this directory:

```bash
#!/bin/bash
for file in *.md; do
  base=$(basename "$file" .md)
  pandoc -s --toc -N "$file" -o "${base}.html"
  pandoc -N --toc "$file" -o "${base}.pdf"
  echo "Generated: ${base}.html ${base}.pdf"
done
```

#### Options

| Option | Effect |
|--------|--------|
| `-s` | Standalone output |
| `--toc` | Table of contents |
| `-N` | Number sections |
| `--pdf-engine=pdflatex` | LaTeX engine |

#### References

- Installation: docs/wiki/tools/pandoc-installation.md
- Usage guide: docs/wiki/tools/pandoc-usage.md
- Official: https://pandoc.org


<a id="ciclo-di-vita-della-credenziale-006af6e9b9"></a>

## Ciclo di vita della credenziale

Fonte `wiki/ciclo-di-vita-della-credenziale.md`

Tre colonne di `users`, tre significati. Non si mescolano.

| Colonna | Significato | Chi la scrive |
|---|---|---|
| `password_expires_at` | Scadenza della password: dopo, si deve cambiarla | `HasPasswordExpiry` su `BaseUser` (creazione e cambio password), la pagina `PasswordExpired`, `user:change-password` |
| `otp_expires_at` | Scadenza del codice temporaneo mandato per email | `SendOtpByUserAction` |
| `is_otp` | La password attuale e' un codice temporaneo da sostituire | `SendOtpByUserAction`, `CreateUser` (password provvisoria dell'admin); torna `false` al cambio |

La durata della password e' `PasswordData::$expires_in` (60 giorni, `config/password.php`),
quella dell'OTP `PasswordData::$otp_expiration_minutes` (5 minuti).

#### Cosa succede all'utente

- **Password scaduta o OTP da sostituire**: entra nel pannello e ogni pagina lo porta a
  `PasswordExpired` (`PasswordExpiryMiddleware`, registrato con la pagina da
  `XotBasePanelProvider`). Logout e sfida MFA restano raggiungibili.
- **OTP scaduto**: sulla pagina di cambio il codice non e' piu' accettato
  (`CheckOtpExpiredRule`); si chiede un nuovo codice o il reset della password.
- **Account disattivato** (`is_active = false`) o cancellato: non entra in nessun pannello
  (`BaseUser::canAccessPanel()`). E' l'unico caso di rifiuto.

#### Trappola storica

Fino a module_quaeris_fila5#119 l'OTP scriveva la propria scadenza in
`password_expires_at`, e `canAccessPanel()` rifiutava l'accesso quando quella data era
passata: cinque minuti dopo un OTP l'utente era fuori da tutto, senza pagina dove cambiare la
password. Chi aggiunge un'altra scadenza le dia una colonna sua.


<a id="index-fbc3a1e748"></a>

## Memories Index

Fonte `wiki/memories/INDEX.md`

Le Memories progettuali vivono qui, nel wiki del Module **User**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

#### Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Memories wiki pertinente

#### Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Memories specifica | `Read ../memories/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

#### Note

- La sorgente di verita' per le Memories e' sempre il wiki locale
- Non embeddare Memories nei prompt di avvio
- Per Memories globali, consulta il [wiki root](../../raw/docs/wiki/memories/index.md)

- Per Memories globali, consulta il [wiki root](../../raw/docs/wiki/memories/index.md)

#### Aggiungere una Nuova MEMORIES

1. Crea `../memories/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Memories e' ricorrente
4. Committa: `docs: add memories <nome>`


<a id="readme-07203d48e8"></a>

## readme

Fonte `wiki/readme.md`

See canonical documentation: ../../../../Themes/docs/shared-components/README-Modules.md


<a id="index-5929c4b2d5"></a>

## Rules Index

Fonte `wiki/rules/INDEX.md`

Le Rules progettuali vivono qui, nel wiki del Module **User**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

#### Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Rules wiki pertinente

#### Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Rules specifica | `Read ../rules/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

#### Note

- La sorgente di verita' per le Rules e' sempre il wiki locale
- Non embeddare Rules nei prompt di avvio
- Per Rules globali, consulta il [wiki root](../../raw/docs/wiki/rules/index.md)

- Per Rules globali, consulta il [wiki root](../../raw/docs/wiki/rules/index.md)

#### Rules ricorrenti

| Rule | Scopo |
|------|-------|
| [module-commit-push-after-change](../reference/raccolta-conoscenza.md#module-commit-push-after-change-a7b5931953) | Commit e push dal repo modulo dopo ogni modifica |

#### Aggiungere una Nuova RULES

1. Crea `../rules/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Rules e' ricorrente
4. Committa: `docs: add rules <nome>`
