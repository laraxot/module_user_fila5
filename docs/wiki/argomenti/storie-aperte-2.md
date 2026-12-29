---
title: "User · Story aperte, parte 2"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, storie-aperte-2]
qmd: "User Story aperte, parte 2"
---

# User · Story aperte, parte 2

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit](#0276-user-test-igiene-phpunit-testcase-e-svuotati-4707505af3) · `stories/0276-user-test-igiene-phpunit-testcase-e-svuotati.story.md` · stato ready-for-dev
- [Test User senza RefreshDatabase](#0277-user-test-senza-refresh-database-b577a05d60) · `stories/0277-user-test-senza-refresh-database.story.md` · stato ready-for-dev
- [Story 0177 — Enrollment 2FA amministratore lato server](#0279-enrollment-2fa-amministratore-84afc02e78) · `stories/0279-enrollment-2fa-amministratore.story.md` · stato in-progress
- [Catalogo permessi: survey-pdf.activate dichiarato, una sola via di creazione, nomi sempre letterali](#0300-issue-104-catalogo-permessi-guardie-e-creatori-eca6ca2f64) · `stories/0300-issue-104-catalogo-permessi-guardie-e-creatori.story.md` · stato review
- [SSO: SAML deciso e callback che non salta il secondo fattore](#0301-issue-84-saml-su-richiesta-e-callback-senza-bypass-mfa-a36138b469) · `stories/0301-issue-84-saml-su-richiesta-e-callback-senza-bypass-mfa.story.md` · stato review
- [Docs md filename date debt — User](#0302-docs-md-filename-date-debt-e069db0911) · `stories/0302-docs-md-filename-date-debt.story.md` · stato in_progress
- [PHPStan L10 User Module — Phase 2](#0304-phpstan-l10-user-phase2-c1c58a2439) · `stories/0304-phpstan-l10-user-phase2.story.md` · stato in_progress
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0309-oauth-access-token-permission-self-heal-f8d62c9a23) · `stories/0309-oauth-access-token-permission-self-heal.story.md`
- [User: PHP merge-marker bootstrap](#0310-phpstan-merge-bootstrap-8926cbcce9) · `stories/0310-phpstan-merge-bootstrap.story.md` · stato in_progress
- [Audit dati sacri delle migrazioni pendenti](#0313-audit-dati-migrazioni-pendenti-batch-45-68e9dcdcfb) · `stories/0313-audit-dati-migrazioni-pendenti-batch-45.story.md` · stato review
- [Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano](#0314-merge-laraxot-dev-tenant-scope-policy-c7826f9b3c) · `stories/0314-merge-laraxot-dev-tenant-scope-policy.story.md` · stato in-progress
- [Registro accessi non modificabile e matrice ruolo-permesso](#0315-gara-registro-accessi-append-only-e-matrice-permessi-db7b78bfd5) · `stories/0315-gara-registro-accessi-append-only-e-matrice-permessi.story.md` · stato review
- [Docs md filename date debt — User](#0316-docs-md-filename-date-debt-3691fb3151) · `stories/0316-docs-md-filename-date-debt.story.md` · stato in_progress
- [Story: audit BMAD ed ECC del modulo User](#0317-module-bmad-audit-445e67cc41) · `stories/0317-module-bmad-audit.story.md` · stato review
- [PHPStan L10 User Module — Phase 2](#0321-phpstan-l10-user-phase2-de50cd896d) · `stories/0321-phpstan-l10-user-phase2.story.md` · stato in_progress
- [PHPStan L10 User Module — Phase 2](#0322-phpstan-l10-user-phase2-2cc7dbf38b) · `stories/0322-phpstan-l10-user-phase2.story.md` · stato in_progress
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0327-oauth-access-token-permission-self-heal-d767fa8521) · `stories/0327-oauth-access-token-permission-self-heal.story.md`
- [User: PHP merge-marker bootstrap](#0328-phpstan-merge-bootstrap-46218ace68) · `stories/0328-phpstan-merge-bootstrap.story.md` · stato in_progress
- [Indici User nelle migrazioni owner e migrate in produzione](#0329-user-indici-nelle-migrazioni-owner-4ce744e4c9) · `stories/0329-user-indici-nelle-migrazioni-owner.story.md` · stato review
- [Pagine Appearance di User: implementare il salvataggio o nasconderle](#0330-user-pagine-appearance-salvataggio-o-nascondi-432c4d3dea) · `stories/0330-user-pagine-appearance-salvataggio-o-nascondi.story.md` · stato ready-for-dev
- [SSO: wildcard in role_mapping e login senza bypass MFA, provati eseguendo](#0332-issue-84-wildcard-role-mapping-ruolo-minimo-e-login-sso-mfa-runtime-078564c2d1) · `stories/0332-issue-84-wildcard-role-mapping-ruolo-minimo-e-login-sso-mfa-runtime.story.md` · stato review
- [Story — #165, giro 2026-12-16](#0333-issue-165-registro-accessi-letture-residue-fea53dfe17) · `stories/0333-issue-165-registro-accessi-letture-residue.story.md` · stato implemented-pending-review
- [Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato](#0334-un-solo-impianto-2fa-filament-nativo-fd2ad67aeb) · `stories/0334-un-solo-impianto-2fa-filament-nativo.story.md` · stato review
- [Issue #165 — registro accessi, QA avversaria quarto giro](#0336-issue-165-registro-accessi-qa-avversaria-quarto-giro-ff1684e391) · `stories/0336-issue-165-registro-accessi-qa-avversaria-quarto-giro.story.md` · stato review
- [Solo un super-admin assegna il super-admin](#0520-solo-un-super-admin-assegna-il-super-admin-81ca1c4369) · `stories/0520-solo-un-super-admin-assegna-il-super-admin.story.md` · stato review
- [Dal login SSO non si diventa super-admin](#0521-dal-login-sso-non-si-diventa-super-admin-a360d68f34) · `stories/0521-dal-login-sso-non-si-diventa-super-admin.story.md` · stato review
- [Togliere i contratti resolve duplicati delle Action Get](#0522-contratti-resolve-duplicati-e832a71caf) · `stories/0522-contratti-resolve-duplicati.story.md` · stato review
- [STORY PHPStan cleanup modulo User](#06-phpstan-cleanup-user-48640254b5) · `stories/06-phpstan-cleanup-user.story.md` · stato done-with-blocker
- [Sei accessor nei moduli condivisi scrivono a database quando vengono letti](#10-scritture-dentro-accessor-nei-moduli-condivisi-c90e6f64eb) · `stories/10-scritture-dentro-accessor-nei-moduli-condivisi.story.md` · stato ready-for-dev
- [Story 2.1: User/Profile Contract Migration — User Module](#2.1.profile-contract-migration-45f057f617) · `stories/2.1.profile-contract-migration.story.md`
- [Registro accessi: la stessa query esisteva in quattro copie](#200-registro-accessi-la-stessa-query-in-quattro-copie-567171fcf7) · `stories/200-registro-accessi-la-stessa-query-in-quattro-copie.story.md` · stato review
- [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#assert-isinstanceof-usercontract-audit-21-2f985c41b9) · `stories/assert-isinstanceof-usercontract-audit-21.story.md` · stato review
- [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#assert-isinstanceof-usercontract-audit-c9e9c664a4) · `stories/assert-isinstanceof-usercontract-audit.story.md` · stato review
- [Story: audit qualita' del modulo User](#audit-qualita-44f15ee50e) · `stories/audit-qualita.story.md` · stato review
- [Pagine auth e segnalazioni in tutte le lingue (it, en, de, es)](#auth-i18n-all-locales-07-06978499ea) · `stories/auth-i18n-all-locales-07.story.md`
- [Login e registrazione in inglese, tedesco e spagnolo](#auth-pages-i18n-en-de-es-98d40ca591) · `stories/auth-pages-i18n-en-de-es-.story.md` · stato active
- [Login e registrazione in inglese, tedesco e spagnolo](#auth-pages-i18n-en-de-es-07-317d723db5) · `stories/auth-pages-i18n-en-de-es-07.story.md`
- [Login e registrazione in inglese, tedesco e spagnolo](#auth-pages-i18n-en-de-es-174bea88e8) · `stories/auth-pages-i18n-en-de-es.story.md`
- [STORY ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste](#auth-password-widgets-view-not-found-8d47eb0935) · `stories/auth-password-widgets-view-not-found.story.md` · stato review
- [User Module — Continuation Task](#continuation-11-4dd870f819) · `stories/continuation-11.story.md`
- [Issue #104 — Catalogo dei permessi dichiarato e matrice ruolo-permesso](#issue-104-catalogo-permessi-dichiarato-d9305b0279) · `stories/issue-104-catalogo-permessi-dichiarato.story.md` · stato blocked
- [#104 — Minimo privilegio: catalogo permessi deterministico (2026-12-16)](#issue-104-vie-di-creazione-permessi-chiuse-4eb25eae9b) · `stories/issue-104-vie-di-creazione-permessi-chiuse.story.md` · stato in-progress
- [Issue #110 — enforcement accesso account](#issue-110-account-access-enforcement-1db8f816cb) · `stories/issue-110-account-access-enforcement.story.md` · stato review
- [Issue #117 — Un solo impianto 2FA: Filament nativo, contratti morti rimossi](#issue-117-impianto-2fa-unico-93bf5a024f) · `stories/issue-117-impianto-2fa-unico.story.md` · stato review
- [Story — Un solo punto che legge sso_providers (REQ-03)](#issue-121-sso-provider-table-b458639dbd) · `stories/issue-121-sso-provider-table.story.md` · stato in-progress
- [Story — Ritorno da SSO nel tema attivo (REQ-03)](#issue-122-sso-callback-tema-attivo-7aeab9d79e) · `stories/issue-122-sso-callback-tema-attivo.story.md` · stato in-progress
- [Issue #165 — registro accessi, QA avversaria terzo giro](#issue-165-registro-accessi-qa-avversaria-terzo-giro-47cd3f4cb0) · `stories/issue-165-registro-accessi-qa-avversaria-terzo-giro.story.md`
- [Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)](#issue-84-sso-role-mapping-domain-6b90c582c0) · `stories/issue-84-sso-role-mapping-domain.story.md` · stato decision-needed
- [Login FO /it/auth/login: traduzioni mancanti e copy errato](#login-page-it-translations-fix-07-32dd03c966) · `stories/login-page-it-translations-fix-07.story.md`
- [Login FO: Unknown database 'fixcity_user'](#login-unknown-database-fixcity-user-07-02cb17ba6b) · `stories/login-unknown-database-fixcity-user-07.story.md`
- [Logout: POST /{lang}/auth/logout rispondeva 405](#logout-post-localized-route-07-caa7d53107) · `stories/logout-post-localized-route-07.story.md`
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#oauth-access-token-permission-self-heal-21-b99b6414a4) · `stories/oauth-access-token-permission-self-heal-21.story.md`
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-6007e8c687) · `stories/oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre.story.md`
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#oauth-access-token-permission-self-heal-81fc2f0380) · `stories/oauth-access-token-permission-self-heal.story.md`
- [User: PHP merge-marker bootstrap](#phpstan-merge-bootstrap-687b72558e) · `stories/phpstan-merge-bootstrap.story.md` · stato in_progress
- [Story: PHPStan zero errori: modulo User](#phpstan-zero-errors-user-bd4c64f7a4) · `stories/phpstan-zero-errors-user.story.md` · stato in-progress
- [Registrazione, logout e verifica email (FO)](#register-logout-verify-email-07-6ed5c1329e) · `stories/register-logout-verify-email-07.story.md`
- [Registrazione FO /it/auth/register: traduzioni, struttura card, mobile](#register-page-ui-ux-07-bcb93a6954) · `stories/register-page-ui-ux-07.story.md`
- [Story: il team scoping dei ruoli e' disattivato da un override di roles()](#roles-teams-scoping-disabled-by-override-9ba43c4006) · `stories/roles-teams-scoping-disabled-by-override.md` · stato ready-for-dev
- [Sei accessor nei moduli condivisi scrivono a database quando vengono letti](#scritture-dentro-accessor-nei-moduli-condivisi-034b2ee2ee) · `stories/scritture-dentro-accessor-nei-moduli-condivisi.story.md` · stato ready-for-dev
- [SuperAdminWidget: icona "negato" ambigua, ripristinata a simbolo di divieto standard](#superadmin-widget-negate-icon-fix-21-c8b3cd3704) · `stories/superadmin-widget-negate-icon-fix-21.story.md`
- [User: chiave stringa del tenant coerente fra tenants e tenant_user](#tenant-key-string-9da6834e82) · `stories/tenant-key-string.story.md` · stato in-progress
- [Password hashate solo in un'Action](#user-hash-password-solo-nelle-actions-584b937294) · `stories/user-hash-password-solo-nelle-actions.story.md` · stato ready-for-dev
- [Pagine Appearance di User: implementare il salvataggio o nasconderle](#user-pagine-appearance-salvataggio-o-nascondi-068794e7d8) · `stories/user-pagine-appearance-salvataggio-o-nascondi.story.md` · stato ready-for-dev
- [STORY — Pulsante "Nuovo cliente OAuth" nella Passport Dashboard](#user-passport-create-client-credentials-button-6caf3d95d2) · `stories/user-passport-create-client-credentials-button.md` · stato review
- [STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata](#user-profile-volt-instanceof-wrong-user-class-bd0cbde3f2) · `stories/user-profile-volt-instanceof-wrong-user-class.md` · stato review
- [Story: Quality-gate closure — Modules/User (2026-09-04)](#user-quality-gate-04-880f952735) · `stories/user-quality-gate-04.story.md`
- [Story: Quality-gate closure — Modules/User (2026-09-04)](#user-quality-gate-fefa0f4744) · `stories/user-quality-gate.story.md`
- [Stringhe UI del Filament User tradotte](#user-stringhe-ui-tradotte-d344bd7dbf) · `stories/user-stringhe-ui-tradotte.story.md` · stato ready-for-dev
- [Tenant User: fillable, cast e colonne allineati alla migration](#user-tenant-fillable-cast-e-colonne-ee386c7927) · `stories/user-tenant-fillable-cast-e-colonne.story.md` · stato ready-for-dev
- [Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit](#user-test-igiene-phpunit-testcase-e-svuotati-1c81f4af46) · `stories/user-test-igiene-phpunit-testcase-e-svuotati.story.md` · stato ready-for-dev

<a id="0276-user-test-igiene-phpunit-testcase-e-svuotati-4707505af3"></a>

## Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit

Fonte `stories/0276-user-test-igiene-phpunit-testcase-e-svuotati.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["guardia DB dentro", "verdetto Pest P0 dell'utente", "./user-test-senza-refresh-database.story.md", "run completo PHPStan finito"]
related: [./user-test-senza-refresh-database.story.md, ./7.3.test-mai-eseguiti-suffisso-mancante.story.md, ./7.2.phpstan-test-harness-contracts.story.md, ./phpstan-test-wave-user-b.story.md, ./8.2.phpstan-pest-void-chain-false-positives.story.md, ./user-livewire-auth-ritiro-con-widget-gemelli.story.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, test, pest, phpunit, tautologie, igiene]
~~~

</details>

Testo uguale o quasi a [Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit](storie-aperte-0001-0275.md#0194-user-test-igiene-phpunit-testcase-e-svuotati-efdc8f435a). Originale: `git cat-file -p 57e350f474b80acfb79f1db3142c72554b7c0eae`.


<a id="0277-user-test-senza-refresh-database-b577a05d60"></a>

## Test User senza RefreshDatabase

Fonte `stories/0277-user-test-senza-refresh-database.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Test User senza RefreshDatabase"
type: story
status: ready-for-dev
priority: P0
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["../../../Xot/docs/stories/test-database-guard.story.md (codice scritto, boot reale non verificato)", "verdetto Pest P0 dell'utente", "conferma dell'utente che i DB *_test sono usa-e-getta"]
related: ["../../../Xot/docs/stories/dcp-45-isolamento-db-test-pest-scratch.story.md", "phpstan-test-wave-user-b.story.md", "7.2.phpstan-test-harness-contracts.story.md"]
tags: [bmad, test, database, sicurezza, refresh-database]
~~~

</details>

Testo uguale o quasi a [Test User senza RefreshDatabase](storie-aperte-0001-0275.md#0195-user-test-senza-refresh-database-19c359c0d4). Originale: `git cat-file -p e9cd245881079a4c5e55b19d6892642c9427a7a8`.

Righe presenti solo qui:


**Lavoro**

6. `Unit/Models/TenantTest.php` (7 / 15, 20 test): 3 test `method_exists` senza riga. Attenzione: asserisce `$tenant->settings` come array (riga 53) mentre `test_can_find_tenants_by_settings_value` (riga 237) scrive il JSON a mano perche' il model non ha il cast. Prima la story `user-tenant-fillable-cast-e-colonne.story.md`, poi questo file.

**Come ripartire**

2. Applicare i passi 1-8 nell'ordine, con `php -l` dopo ogni file; saltare `TenantTest.php` finche' la story `user-tenant-fillable-cast-e-colonne.story.md` non e' chiusa.


<a id="0279-enrollment-2fa-amministratore-84afc02e78"></a>

## Story 0177 — Enrollment 2FA amministratore lato server

Fonte `stories/0279-enrollment-2fa-amministratore.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Enrollment 2FA dell'amministratore: segreto generato lato server, pagina set-up abilitata"
status: in-progress
date: 2026-12-08
module: User
epic: auth/mfa
related:
  - ./0238-2fa-gestione-user-e-required-trade.story.md
  - ../../Xot/docs/adr/0047-mfa-mode-per-domain.md
qmd: "2FA enrollment segreto TOTP app_authentication_secret recovery codes set-up disabilitata EnableAppAuthenticationAction amministratore"
~~~

</details>

#### Context and Problem Statement

Dopo la story 0176 (dominio trade a `required`), la pagina
`/trade/admin/multi-factor-authentication/set-up` mostra "App di
autenticazione: disabilitata" perche' nessun utente ha il segreto impostato:
`app_authentication_secret` e' null su 3/3 utenti (verificato via
`getAppAuthenticationSecret()`, non la colonna legacy `two_factor_secret`).
Il pacchetto e' gia' installato (`pragmarx/google2fa` v9.1.0) e il provider
Filament e' cablato (`AppAuthentication::make()->recoverable()`, cablato
da `ApplyMultiFactorAuthenticationToPanelAction`): manca solo l'enrollment.

L'utente proprietario chiede che l'abilitazione sia eseguita e che gli siano
forniti segreto e codici per aggiungerli al suo authenticator, invece di
lasciargli il solo flusso QR nel browser.

#### Decision Drivers

- Riusare il provider Filament: `generateSecret()`, `generateRecoveryCodes()`,
  `saveRecoveryCodes()` (hash dei codici), trait di salvataggio sul modello.
  Nessuna generazione manuale di TOTP.
- Enrollment solo per l'utente amministratore proprietario
  (`marco.sottana@gmail.com`); gli utenti demo restano senza 2FA.
- L'azione si rifiuta se il segreto esiste gia': nessuna rotazione silenziosa
  che invalidi un authenticator gia' configurato.
- Il segreto in chiaro e i codici in chiaro esistono solo nel valore di
  ritorno dell'azione (consegnati una volta al proprietario); a riposo il
  segreto e' cifrato (cast `encrypted`) e i codici sono hash cifrati.

#### Considered Options

- A: lasciare il flusso QR nel browser. Gia' disponibile dopo la 0176, ma e'
  esattamente cio' che l'utente sta segnalando come non fatto.
- B: **azione `EnableAppAuthenticationAction` + enrollment admin, segreto e
  codici consegnati al proprietario** (scelta).
- C: generare il segreto a mano con Google2FA fuori dal provider Filament.
  Duplica la logica del framework. Scartata.

#### Acceptance criteria

- Given l'admin proprietario senza segreto, when viene eseguita l'enrollment,
  then `getAppAuthenticationSecret()` e' valorizzato e lo stato
  (`GetTwoFactorStatusAction`) e' Enabled.
- Given l'enrollment, when si leggono i codici di recupero salvati, then ci
  sono 8 codici validi (hash) e i codici in chiaro sono quelli consegnati.
- Given un utente gia' enrolled, when l'enrollment viene ripetuta, then
  l'azione si rifiuta senza toccare il segreto.
- Given la pagina set-up, when l'utente enrolled vi accede, then l'app di
  autenticazione risulta abilitata (niente piu' "disabilitata").

#### Verifica

```bash
./vendor/bin/pint Modules/User/app/Actions/Auth/EnableAppAuthenticationAction.php Modules/User/tests/Unit/EnableAppAuthenticationActionTest.php
$S ./vendor/bin/phpstan analyse Modules/User/app/Actions/Auth/EnableAppAuthenticationAction.php Modules/User/tests/Unit/EnableAppAuthenticationActionTest.php --no-progress --memory-limit=-1
HEAVY_SLOTS=1 HEAVY_SLOT_DIR=/tmp/heavy-slots-pest $S ./vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/EnableAppAuthenticationActionTest.php --no-coverage
```

#### Claim (2026-12-08)

Agente kilo. File: nuova `EnableAppAuthenticationAction` + test, nota nel
`manuale-admin.md`, questa story. Enrollment eseguita una sola volta per
`marco.sottana@gmail.com` con consegna di segreto e codici al proprietario.

#### STOP (claude, 2026-12-08 20:43 UTC)

Istruzione del proprietario, ricevuta da questa sessione: «in questo progetto è a discrezione dell'utente se vuole
abilitarsi o meno la auth a 2 fattori; deve esserci abilitabile la app di autenticazione».

- `config/local/trade/xra.php` è stato rimesso a **`optional`**: non riportarlo a `required` (supera la scelta della 0176).
- **Non eseguire l'enrollment sull'account del proprietario** (0177): il secondo fattore lo configura lui dal profilo,
  con il QR. Un segreto generato lato server che non è nel suo telefono lo chiude fuori, e consegnarlo in chat o in un
  file annulla la protezione. Se è già stato fatto: `ResetAppAuthenticationAction` sul suo utente.
- Il flusso del profilo è stato provato in un browser vero con l'operatore dimostrativo (vedi resoconto di claude).


<a id="0300-issue-104-catalogo-permessi-guardie-e-creatori-eca6ca2f64"></a>

## Catalogo permessi: survey-pdf.activate dichiarato, una sola via di creazione, nomi sempre letterali

Fonte `stories/0300-issue-104-catalogo-permessi-guardie-e-creatori.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Catalogo permessi: survey-pdf.activate dichiarato, una sola via di creazione, nomi sempre letterali"
status: review
date: 2026-12-15
module: User
related:
  - ../adr/0008-catalogo-permessi-dichiarato-non-autocreato.md
  - ./0248-permessi-catalogo-dichiarato-non-autocreato.story.md
  - ../../database/seeders/PermissionSeeder.php
  - ../../tests/Unit/Issue104PermissionCatalogDriftTest.php
issues: [104]
qmd: "bmad story MADR hasPermissionToOrCreate catalogo permessi seeder survey-pdf.activate UserPermissionBasePolicy firstOrCreate guardia drift"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#104](https://github.com/laraxot/module_quaeris_fila5/issues/104) (minimo privilegio, REQ-18/20).

Fase BMAD: Implementation, giro 4 corsia D. Delta sopra l'ADR User 0008 e la story 0190, gia' su `dev`.

#### Context and Problem Statement

L'ADR 0008 ha spento la creazione dei permessi nel metodo `hasPermissionToOrCreate()` e ha dichiarato il catalogo nel
`PermissionSeeder`. Rimisurato il 2026-12-15 sera su `origin/dev` (`8b8692ce2f`) restano tre buchi che rendono il catalogo
di nuovo un'ipotesi:

1. `survey-pdf.activate` e' controllato da `SurveyPdfPolicy::activateSurveys()` (#158, arrivato dopo la guardia) e **non e'
   nel seeder**: il test di drift e' rosso su `dev`, e il permesso non compare nell'editor dei ruoli, quindi nessun gestore
   non super-admin puo' attivare rilevazioni via API.
2. `UserPermissionBasePolicy::before()` fa `Permission::firstOrCreate()` senza passare dall'interruttore
   `permission.auto_create_missing`: una seconda via di creazione, incondizionata. Nessuna classe la estende (`rg` su
   `Modules/`, `Themes/`, `app/`: solo documentazione).
3. Il test di drift estrae solo i nomi **letterali**: un nome costruito (`$prefix.'.view'`) non verrebbe mai visto e la
   guardia passerebbe in silenzio.

Come si impedisce al 202esimo punto di chiamata di riaprire il problema, senza un `sed` su un bersaglio che si muove?

#### Decision Drivers

- Il catalogo e' un contratto verificabile, non una convenzione.
- Un controllo in lettura non deve poter scrivere in `permissions`, da nessun percorso.
- Niente codice nuovo se basta togliere codice morto e stringere un test che esiste gia'.
- I test non si eseguono in questo giro (nessun Pest, database reale di sviluppo): la logica e' verificata fuori da Pest.

#### Considered Options

- Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` nei 201 punti: scartata dall'ADR 0008 (ogni permesso non seminato
  diventa un 500 finche' il seeder non gira in produzione).
- Lasciare `UserPermissionBasePolicy` com'e': non ha chiamanti, ma e' una trappola per la prossima policy che la estende.
- Aggiungere una regola nel linter statico di #181: scartata, e' di un'altra corsia e il test di drift esiste gia'.

#### Decision Outcome

Chosen option: "dichiarare, togliere, stringere", because chiude i tre buchi con una riga di seeder, un file cancellato e due
asserzioni nel test che il catalogo gia' ha.

- `PermissionSeeder`: aggiunto `survey-pdf.activate`.
- Cancellato `UserPermissionBasePolicy` (astratta, nessuna sottoclasse).
- `Issue104PermissionCatalogDriftTest`: due asserzioni nuove (ogni `->hasPermissionToOrCreate(` ha un nome letterale;
  `findOrCreate|firstOrCreate|updateOrCreate|create` su `Permission` solo in `HasSpatiePermission` e nell'editor dei ruoli) e la
  scansione dei file condivisa in una funzione sola.

##### Consequences

- Good, because il permesso di #158 puo' essere assegnato dopo `db:seed --class=PermissionSeeder` (da eseguire in produzione).
- Good, because un nome costruito o una nuova via di creazione fanno fallire il test invece di passare in silenzio.
- Bad, because il seeder non assegna il permesso a nessun ruolo: l'attivazione via API resta negata finche' un amministratore
  non lo concede (voluto, fail-closed).
- Neutral, because i nomi usati con `hasPermissionTo('...')` semplice nelle policy generate di altri moduli non sono coperti
  (vedi Confirmation): non e' una regressione, e' un perimetro che questa story non allarga.

##### Confirmation

Eseguito (fuori da Pest, con uno script PHP locale non versionato che riproduce le asserzioni): 167 nomi controllati,
169 voci nel seeder (due sono `name` e `guard_name` catturati dalla regex), 0 mancanti; 174 chiamate, 174 con nome letterale;
creatori di permessi: `HasSpatiePermission`, `EditRole`, `CreateRole` (commento) e nessun altro. Sul seeder di `origin/dev`
`survey-pdf.activate` e' assente (0 occorrenze): il test sarebbe stato rosso.
Non eseguito: Pest. Non misurato: il database di produzione.

Perimetro NON coperto, misurato: nelle policy generate di Limesurvey (363), Xot (84), Geo (77), Cms (42), Job, Activity,
Media, Lang, Chart, Setting, Tenant si usa `hasPermissionTo('nome')` semplice con circa 680 nomi distinti non dichiarati nel
seeder. Spatie lancia `PermissionDoesNotExist` se la riga manca: il rischio e' un 500 per un utente non admin, non un accesso
indebito. Quaeris e User non hanno chiamate semplici con nomi letterali. Decisione da prendere con i dati di produzione:
`user:permission-matrix` (orphans) e un confronto con `permissions.name`.


<a id="0301-issue-84-saml-su-richiesta-e-callback-senza-bypass-mfa-a36138b469"></a>

## SSO: SAML deciso e callback che non salta il secondo fattore

Fonte `stories/0301-issue-84-saml-su-richiesta-e-callback-senza-bypass-mfa.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "SSO: SAML deciso (su richiesta, pacchetto scelto, fail-closed) e callback che non salta il secondo fattore"
status: review
date: 2026-12-15
module: User
related:
  - ../adr/0020-saml-su-richiesta-con-socialiteproviders-saml2-spento-finche-non-serve.md
  - ../sso/decision-84-sso.md
  - ../../tests/Unit/Socialite/SsoCallbackNeverSkipsLocalMfaTest.php
  - ./0249-issue-122-sso-preflight-e-test-lingue.story.md
issues: [84, 122]
qmd: "bmad story MADR SSO SAML REQ-03 callback secondo fattore markSessionAsVerified socialiteproviders/saml2 adeguabilita"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#84](https://github.com/laraxot/module_quaeris_fila5/issues/84) (REQ-03), con [#122](https://github.com/laraxot/module_quaeris_fila5/issues/122).

Fase BMAD: Solutioning + Implementation, giro 4 corsia D. Delta sopra `c507c67f43` (vincolo singolo gestore), `894d273243` (pre-controllo SSO) e la pagina di ritorno Folio.

#### Context and Problem Statement

Rimisurato il 2026-12-15 su `origin/dev`: del REQ-03 c'e' tutto il percorso OAuth/OIDC (rotta di partenza, pagina di ritorno nel tema,
allowlist dei domini, mappa dei ruoli, vincolo singolo gestore spento di default, pre-controllo `user:sso-preflight`). Restano tre cose che
il repo puo' chiudere senza un IdP: (1) SAML era «su richiesta» senza dire con quale pacchetto, a quali condizioni e come si spegne;
(2) la composizione SSO e secondo fattore era misurata a mano nel commento del 2026-12-15 ma nessun test impediva a un callback di
segnare la sessione come gia' verificata; (3) tre righe di contratto e matrice affermavano che `role_mapping`/`domain_whitelist`/`isAllowedDomain()`
non avevano chiamanti, falso da `SetDefaultRolesBySocialiteUserAction` (righe 134 e 140).

#### Decision Drivers

- REQ-03 e' condizionato: serve la capacita', non un SAML attivo; codice che nessuno usa e' superficie d'attacco.
- Il secondo fattore locale vale da qualunque login (ADR Xot 0049): il callback non deve poterlo aggirare.
- Nessun fatto esterno inventato: nessun IdP, nessun tenant di prova, nessun gestore che abbia chiesto SAML.

#### Considered Options

- Installare subito `socialiteproviders/saml2`, spento: scartata (superficie senza uso, PHP di produzione ignoto).
- Lasciare «su richiesta» senza decisione: scartata (la prima richiesta diventerebbe una scelta di fretta).
- ADR con pacchetto, condizioni e comportamento fail-closed, piu' una guardia sul callback: scelta.

#### Decision Outcome

Chosen option: «ADR 0020 piu' guardia sul callback», because decide adesso cio' che si puo' decidere e lascia al gestore solo il dato che
possiede.

- ADR User 0020 (nuovo, in indice): `socialiteproviders/saml2`, installato solo su richiesta scritta con metadati dell'IdP, dopo aver letto
  il PHP di produzione (`^4.13` con PHP 8.4, `~4.10.0` con 8.3); prima si valuta un broker (Auth0 e' gia' un driver); `GetMissingProviderSettingsAction`
  oggi rende `saml2` non configurato per costruzione (pretende `client_id`/`client_secret`/`redirect`), quindi il fail-closed c'e' gia'.
- `SsoCallbackNeverSkipsLocalMfaTest` (nuovo): `Actions/Socialite`, `Http/Controllers/Socialite` e le pagine di ritorno dei temi non
  contengono `markSessionAsVerified` ne' la chiave di sessione; il pannello tiene `EnsureMultiFactorChallengePassedMiddleware` e solo
  `XotBaseLogin` segna la sessione verificata.
- Corrette le tre righe false in `docs/architettura/contracts/001-requisiti-gara.md` (due) e `002-matrice-requisiti-gara.md` (una): nessuno stato di REQ cambia.

##### Consequences

- Good, because la prima richiesta SAML ha gia' una risposta e un perimetro; un bypass del secondo fattore nel callback fa fallire un test.
- Bad, because la prova vera (IdP reale, firma non valida rifiutata, callback POST) resta da fare con un IdP di prova, e il pacchetto non e' mai stato installato.
- Neutral, because la matrice non cambia stato: REQ-03 resta adeguabilita' parziale.

##### Confirmation

Eseguito fuori da Pest (script PHP locale non versionato): 29 file di callback scansionati, 0 con `markSessionAsVerified`; il pannello ha il
middleware; `XotBaseLogin` lo chiama (controllo positivo). Verificato su Packagist e GitHub (sola lettura, 2026-12-15) versioni e requisiti dei tre
pacchetti SAML. PHPStan livello 10 e Pint sul test: verdi.
Non eseguito: Pest, installazione del pacchetto. Non verificato: PHP di produzione, qualunque IdP, la catena callback -> rotta del pannello ->
pagina di registrazione del fattore (misurata solo leggendo le rotte di Filament, vedi commento del 2026-12-15 su #84).


<a id="0302-docs-md-filename-date-debt-e069db0911"></a>

## Docs md filename date debt — User

Fonte `stories/0302-docs-md-filename-date-debt.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-16
document_type: story
updated: 2026-12-16
title: "Docs md filename date debt — User module wave"
status: in_progress
epic: documentation
module: User
qmd: "user docs markdown filename date timestamp debt rename git mv kebab historical superseded"
related:
  - ../../../Xot/docs/stories/0365-docs-md-filename-date-debt.story.md
acceptance_criteria:
  - "Wave User: 8-12 git mv kebab senza date; link interni aggiornati"
  - "Duplicati → status superseded + superseded_by; nessun delete"
  - "Frontmatter YAML + qmd sui file toccati"
~~~

</details>

Testo uguale o quasi a [Docs md filename date debt — User](storie-aperte-0001-0275.md#0245-docs-md-filename-date-debt-af99e09fb6), [Docs md filename date debt — User](storie-aperte-0001-0275.md#0252-docs-md-filename-date-debt-a91cd312c6). Originale: `git cat-file -p 5a75f2059a5713c06110eaf4814faf7073d5af04`.


<a id="0304-phpstan-l10-user-phase2-c1c58a2439"></a>

## PHPStan L10 User Module — Phase 2

Fonte `stories/0304-phpstan-l10-user-phase2.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "PHPStan L10 User Module — Phase 2 (Resource constraints)"
status: in_progress
epic: code-quality
parent_story: "0241-phpstan-l10-user-lang-fix.story.md"
created: 2026-10-06T14:30Z
updated: 2026-12-16
acceptance_criteria:
  - Identify 3–5 fixable PHPStan L10 errors in User module
  - Apply type-narrowing and minimal fixes (no logic changes)
  - Verify with php -l for each file
  - Update BMAD story with findings
  - One commit per fix with clear message
~~~

</details>

Testo uguale o quasi a [PHPStan L10 User Module — Phase 2](storie-aperte-0001-0275.md#0244-phpstan-l10-user-phase2-0ae2c2c11a), [PHPStan L10 User Module — Phase 2](storie-aperte-0001-0275.md#0257-phpstan-l10-user-phase2-d02dd2214f). Originale: `git cat-file -p 42f40f9cd50d0ce69dcb4e9232187b2964e4c373`.


<a id="0309-oauth-access-token-permission-self-heal-f8d62c9a23"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/0309-oauth-access-token-permission-self-heal.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d), [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0218-oauth-access-token-permission-self-heal-21-19127b161f). Originale: `git cat-file -p d94ffc3b948e5d25eb438e88ed8cc7a44d221d4b`.

Righe presenti solo qui:


**Follow-up non risolti in questo task (fuori scope, flaggati)**

   `Modules/User/docs/stories/0307-cache-store-env-var-test-infra.story.md`.


<a id="0310-phpstan-merge-bootstrap-8926cbcce9"></a>

## User: PHP merge-marker bootstrap

Fonte `stories/0310-phpstan-merge-bootstrap.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "User: PHP merge-marker bootstrap (app/tests/lang/migrations)"
type: story
module: User
slug: phpstan-merge-bootstrap
status: in_progress
priority: high
repository: "git@github.com:provtv/module_user_fila5.git"
owned_scope:
  - "laravel/Modules/User/**/*.php"
supersedes:
  - "./resolve-conflict-markers-user-app-tests.story.md"
  - "./resolve-conflict-markers-user-lang.story.md"
related:
  - "./0308-docs-merge-conflict-markers-cleanup.story.md"
  - "./0203-user-nested-conflict-marker-cleanup.story.md"
  - "./0271-phpstan-zero-errors-user.story.md"
~~~

</details>

Testo uguale o quasi a [User: PHP merge-marker bootstrap](storie-aperte-0001-0275.md#0235-phpstan-merge-bootstrap-80ee5a4ea1), [User: PHP merge-marker bootstrap](storie-aperte-0001-0275.md#0270-phpstan-merge-bootstrap-b251237e8e). Originale: `git cat-file -p 95a5cb985f4e93417780866f9f9e33c2d0657865`.

Righe presenti solo qui:


**GateGuard (first touch)**

4. **Istruzione utente (verbatim):** «Story (no date in name): laravel/Modules/User/docs/stories/0310-phpstan-merge-bootstrap.story.md with claim table and progress.»


<a id="0313-audit-dati-migrazioni-pendenti-batch-45-68e9dcdcfb"></a>

## Audit dati sacri delle migrazioni pendenti

Fonte `stories/0313-audit-dati-migrazioni-pendenti-batch-45.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Audit dati sacri delle 24 migrazioni pendenti (batch 45-46): nessuna perdita, un rischio latente su users.id"
type: story
status: review
date: 2026-12-16
module: User
decision-makers:
  - Marco
related:
  - ../../../Xot/docs/stories/0413-migrazioni-solo-create-owner-gate.story.md
  - ../adr/0009-query-indexes-in-owner-create-migration.md
qmd: "story User 0313 audit migrazioni pendenti dati sacri change() dropPrimary users id uuid notification_logs posts translations user_id bigint uuid failed_jobs char(36) rename add_query_supporting_indexes batch 45 46"
~~~

</details>

#### Context and Problem Statement

Marco: «esegui `php artisan migrate` e sistema tutte le segnalazioni; i dati sono sacri»; la migrazione
`2026_11_04_220000_add_query_supporting_indexes.php` viola la convenzione 1 modello = 1 migrazione. Prima di eseguire,
audit in sola lettura delle 24 pendenti su `ptv_lara` (10.100.200.53): quali `->change()`/`rename`/`drop` toccano dati.
Nel frattempo la sessione Xot 0413 ha eseguito `migrate` (batch 45) e spostato gli indici nelle create owner (batch 46).

#### Decision Drivers

* Nessuna perdita di dati; nessun `--force`, `fresh`, `refresh`.
* Non duplicare il lavoro di 0413 (ADR Xot 0075, ADR User 0009).

#### Considered Options

* Rifare la correzione degli indici in parallelo a 0413. Scartata.
* Audit dati + verifica a posteriori, rischio residuo segnalato. **Scelta.**

#### Decision Outcome

Audit (stato DB letto prima del batch 45):

| Migrazione | Operazione | Stato reale | Esito |
|---|---|---|---|
| Lang `update_user_id_uuid_on_posts/translations` | `user_id` bigint → uuid | tabelle vuote (0 righe) | sicura |
| User `fix_access_token_id_on_oauth_refresh_tokens` | int → varchar(100) | già varchar, 0 righe | no-op |
| User `create_socialite_users` | `token` varchar → text | già mediumtext, 0 righe | no-op |
| Job `fix_failed_jobs_uuid_column` | rename `char(36)` → `uuid` | `uuid` esiste già (12 righe) | no-op |
| Notify `update_notification_logs` | 6 `change()` | 0 righe | sicura |
| User `create_users` | first/last_name, password varchar(191) → string(255) nullable | 65 utenti | allargamento, sicura |
| User `create_users` | `dropPrimary(['id'])` + `string('id', 36)->nullable()` se tipo `uuid` | `id` varchar(50): blocco saltato | **rischio latente** |

Verifica dopo i batch 45-46: 65 utenti, 12 failed_jobs; indici presenti: `authentication_logs_login_at_successful_index`,
`authentication_logs_created_at_index`, `socialite_users_provider_index`, `socialite_users_user_id_index`,
`role_has_permission_role_permission_index`, `role_has_permission_permission_role_index`.

##### Consequences

* Rischio latente per 0413/Marco: su un DB dove `users.id` è tipo `uuid` (PostgreSQL) il blocco toglie la PK e rende
  `id` nullable con FK disattivate. Da rimuovere o limitare a solo rendere `id` varchar senza `nullable()`.

##### Confirmation

- Query read-only (tinker, `Schema::getColumns/getIndexes`, `count()`), `migrate:status`: 0 pendenti.
- Nessun Pest: solo lettura di schema/dati, nessun codice modificato in questa story.


<a id="0314-merge-laraxot-dev-tenant-scope-policy-c7826f9b3c"></a>

## Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano

Fonte `stories/0314-merge-laraxot-dev-tenant-scope-policy.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano"
status: in-progress
date: 2026-12-02
module: User
epic: quality/git-merge
related:
  - ../../../Xot/docs/stories/0091-merge-conflict-markers-committed-bonifica.story.md
  - ../../../../../bashscripts/ai/wiki/rules/git-conflicts-merge.md
qmd: "merge laraxot dev user policy tenant scope inSameTenantScope tenantKeys migrazione app_authentication static closure mfa test conflitti"
~~~

</details>

Testo uguale o quasi a [Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano](storie-aperte-0001-0275.md#0001-merge-laraxot-dev-tenant-scope-policy-71b66d9f91). Originale: `git cat-file -p 8272e850d9938a59d5373f57f7e7cdae884d04c6`.


<a id="0315-gara-registro-accessi-append-only-e-matrice-permessi-db7b78bfd5"></a>

## Registro accessi non modificabile e matrice ruolo-permesso

Fonte `stories/0315-gara-registro-accessi-append-only-e-matrice-permessi.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Registro accessi non modificabile e matrice ruolo-permesso (gara Viveracqua)
type: story
status: review
module: User
epic: gara-viveracqua
story_id: "0174"
slug: gara-registro-accessi-append-only-e-matrice-permessi
requirements: [REQ-18, REQ-27, REQ-33]
github_issue: ['https://github.com/laraxot/module_quaeris_fila5/issues/76', 'https://github.com/laraxot/module_quaeris_fila5/issues/104']
related: ['../../../Quaeris/docs/stories/quaeris-admin-log-viewer-no-ssh.md']
created: 2026-12-01
updated: 2026-12-01
repository: laraxot/module_user_fila5
~~~

</details>

Fase BMAD: dev-story. Owner: modulo `User`. Epic: `docs/progetto/planning-artifacts/epics/gara-viveracqua-conformita-piattaforma.md` (G.4 e G.7). Non sostituisce nessuna story: nessuna esistente copre questi due punti. La story `quaeris-admin-log-viewer-no-ssh.md` (#49) riguarda la consultazione dei log applicativi, non questa policy.

#### Context and Problem Statement

Il capitolato chiede la tracciabilità degli accessi (REQ-27) e autorizzazioni a minimo privilegio (REQ-18; l'issue #104 lo chiama REQ-20 con la numerazione della mappa dell'altra sessione, il riferimento stabile è quello di `docs/architettura/contracts/001-requisiti-gara.md`). In offerta non basta dire che c'è un registro e che c'è `spatie/laravel-permission`: serve un registro che nessuno possa alterare, e una matrice ruolo → permesso da allegare.

##### Fatti verificati sul codice (2026-12-01)

1. `AuthenticationLogPolicy` concedeva `update`, `delete`, `restore`, `forceDelete`, `create` a chi ha il permesso **o è super-admin**. Il registro era modificabile dall'interfaccia.
2. Per i super-admin e per chi ha `user::admin`, `XotBasePolicy::before()` risponde `true` a **qualsiasi** abilità: far ritornare `false` ai metodi non basta, va sovrascritto `before()`.
3. Il registro lo scrive il pacchetto con l'Eloquent diretto, non passa dal Gate: negare le abilità non ferma la scrittura degli accessi.
4. Throttle sul login: **c'è già**. Pannello Filament `rateLimit(5)` (`vendor/filament/filament/src/Auth/Pages/Login.php:85`), richiesta e reset password `rateLimit(2)`, `LoginWidget` del front office per email+IP e per IP. L'issue #76 diceva il contrario: era sbagliata.
5. `Modules/User/config/password.php` dice `min` 6 e tutto spento, ma **nessuno lo legge**: `PasswordData::make()` legge `config/<tenant>/password.php` tramite `GetTenantConfigArrayAction`, che non esiste nel repo, e ricade sui default del costruttore (min 8, maiuscole e minuscole, numeri, simboli, password non compromesse). Il file morto inganna chi lo legge. **Provato per esecuzione** il 2026-12-01 con `PasswordData::make()`: `min` 8, `mixedCase`, `letters`, `numbers`, `symbols`, `uncompromised` tutti veri, scadenza 60 giorni. Vale per l'ambiente dove l'ho eseguito: se in produzione esiste `config/<tenant>/password.php`, vince quello.
6. `hasPermissionToOrCreate` ha 183 chiamate in 32 file di `Modules/*/app`; `hasPermissionTo` lancia `PermissionDoesNotExist` se il permesso manca.

Come rendiamo il registro accessi non alterabile da nessuno e la matrice ruolo → permesso allegabile all'offerta, senza toccare i dati esistenti?

#### Decision Drivers

- Il capitolato chiede tracciabilità degli accessi (REQ-27) e minimo privilegio (REQ-18).
- `XotBasePolicy::before()` risponde `true` a super-admin e `{modulo}::admin` su qualsiasi abilità; Filament considera consentita un'abilità se il metodo manca.
- I dati sono sacri: nessuna scrittura sui permessi esistenti, nessun `migrate`.
- La matrice vera esiste solo in produzione (le tabelle di sviluppo sono vuote).

#### Considered Options

- Far ritornare `false` ai soli metodi della policy: **non basta**, `before()` risponde prima.
- Togliere solo i permessi dal seeder: non cambia chi ha già il permesso né il super-admin.
- **`before()` che nega le dieci abilità che modificano**, anche al super-admin (scelta).
- Matrice come file statico in `docs/`: invecchia da sola. **Comando di sola lettura che legge il database** (scelta).

#### Decision Outcome

Scelta: **`AuthenticationLogPolicy::before()` nega le abilità che modificano il registro e `user:permission-matrix` produce la matrice dal database**, perché sono i due punti che il capitolato verifica e nessuno dei due scrive dati.

- [x] `AuthenticationLogPolicy`: `before()` nega a tutti, super-admin compreso, le abilità che modificano il registro (`create`, `update`, `delete`, `deleteAny`, `restore`, `restoreAny`, `forceDelete`, `forceDeleteAny`, `replicate`, `reorder`). Restano `viewAny` e `view`.
- [x] `Modules/User/config/password.php` allineato alla policy che gira davvero, con un commento che dice chi lo legge e chi no.
- [x] Comando `user:permission-matrix`: sola lettura, scrive la matrice ruolo → permesso, in tabella o `--csv`, con riepilogo su stderr (ruoli, permessi, permessi senza ruolo, utenti per ruolo che salta la matrice: solo conteggi, nessuna identità). Registrato in `_components.json`.
- [x] `PermissionSeeder`: via i permessi `*_doctors` e il ruolo `moderator` di un altro progetto; via i permessi `authentication-log.create|update|delete|restore|force-delete`, che ora nessuno può esercitare. Le righe già nel database non si toccano: pulirle è una decisione dell'utente.

##### Consequences

- Buono: il registro è append-only per qualsiasi utente dell'interfaccia; il registro lo scrive il pacchetto direttamente, quindi la registrazione degli accessi non cambia.
- Buono: la matrice si rigenera quando serve e dice quanti utenti hanno i ruoli che saltano la matrice (conteggi, nessuna identità).
- Cattivo: la prova sul vero si fa solo in produzione, dove le tabelle hanno dati.

###### Due fatti emersi lavorando

1. **I modelli di `User` stanno sulla connessione `user`** (database `quaeris_user`), non su quella di default (`quaeris_data`): una query con `DB::table()` guarda il database sbagliato. Il comando usa la connessione del modello.
2. **Nel database di sviluppo `roles`, `permissions`, `model_has_role`, `role_has_permission` hanno 0 righe.** La matrice vera esiste solo in produzione, dove i permessi nascono al primo controllo. La prova sul vero si fa lì, in sola lettura: `php artisan user:permission-matrix --csv > matrice.csv` (il CSV contiene solo nomi di ruoli e permessi). Le tabelle hanno nomi al singolare per configurazione (`model_has_role`, `role_has_permission`).

###### Da decidere (utente)

- `PermissionsSeeder.php` e `RolesSeeder.php` (plurali) non sono chiamati da nessuno e ripetono `*_doctors` e `moderator`: `UserDatabaseSeeder` usa i singolari. Sono candidati alla cancellazione; non li ho toccati.
- Le righe `authentication-log.create|update|delete|restore|force-delete` e `*_doctors` che fossero già nel database di produzione restano: pulirle è una decisione.

###### Fuori da questa story, e perché

| Cosa | Perché no |
|---|---|
| Registrare `SecurityMiddleware` | `Xot/docs/parcheggio/README.md` chiede un giro di prova nel browser e test verdi; l'app non parte (errore fatale di `QuestionChartItemWidget`, fix su `laraxot/dev` ma bloccato da modifiche non committate di un'altra sessione) e `Cross-Origin-Embedder-Policy: require-corp` rompe font e script di altre origini. |
| Prune dei log di accesso | Il capitolato non fissa la retention: va concordata. Cancellare automaticamente non è reversibile. |
| Cookie di sessione sicuri | Dipendono dalla configurazione dell'ambiente di produzione, non dal repo. |
| Il gestore vede solo i log dei suoi utenti | È segregazione (#72): `AuthenticationLogResource` non ha scope per gestore. Oggi chi ha `authentication-log.view.any` vede tutti i log. Serve la scelta del modello di isolamento (discussione #107). |
| Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` (183 punti) | Senza un seeder già eseguito in produzione ogni controllo diventa un 500. Il seeder lo esegue l'utente. |

##### Confirmation

| Cosa | Esito |
|---|---|
| `php -l`, Pint, PHPStan livello `max` | puliti su `AuthenticationLogPolicy`, `config/password.php`, `PermissionMatrixCommand`, `PermissionSeeder` (con `--debug` il file risulta analizzato) |
| Policy, script fuori dall'albero con utente finto | 28 controlli su 28: super-admin e utente senza ruoli ricevono `false` su tutte le dieci abilità che modificano; il super-admin passa ancora su `viewAny`/`view`; i cinque metodi esistono e negano |
| Config password == default di `PasswordData` | 10 chiavi su 10 identiche (esecuzione) |
| `PermissionMatrixCommand::buildMatrix()` con modelli in memoria | 8 controlli su 8, casi limite compresi (senza ruoli, senza permessi, permesso orfano) |
| `artisan user:permission-matrix --help` e run vero | registrato, uscita 0 |
| Pest | **non lanciato**: serve il via libera (regola del progetto) |

- `php -l` e PHPStan livello 10 sui file toccati, in coda (`flock`), un solo run.
- Pint sui file toccati.
- Controllo della policy con uno script fuori dall'albero, senza Pest e senza database.
- Pest non lanciato: serve il via libera dell'utente (regola del progetto sui database di test).
- Il comando della matrice si prova solo quando l'app parte, in sola lettura.

#### Esito

Issue #76: spuntare i due punti fatti e correggere la lista (throttle già presente). Issue #104: spuntare il primo passo, il secondo resta aperto. Contratto `docs/architettura/contracts/001-requisiti-gara.md`: REQ-18 e REQ-27.


<a id="0316-docs-md-filename-date-debt-3691fb3151"></a>

## Docs md filename date debt — User

Fonte `stories/0316-docs-md-filename-date-debt.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-16
document_type: story
updated: 2026-12-16
title: "Docs md filename date debt — User module wave"
status: in_progress
epic: documentation
module: User
qmd: "user docs markdown filename date timestamp debt rename git mv kebab historical superseded"
related:
  - ../../../Xot/docs/stories/0431-docs-md-filename-date-debt.story.md
acceptance_criteria:
  - "Wave User: 8-12 git mv kebab senza date; link interni aggiornati"
  - "Duplicati → status superseded + superseded_by; nessun delete"
  - "Frontmatter YAML + qmd sui file toccati"
~~~

</details>

Testo uguale o quasi a [Docs md filename date debt — User](storie-aperte-0001-0275.md#0245-docs-md-filename-date-debt-af99e09fb6). Originale: `git cat-file -p b17b39cc401a6647b39b737b51ba06f41b9f92ee`.

Righe presenti solo qui:


**GateGuard facts (first touch)**

1. **Does not supersede an existing User doc**: nessun `docs-md-filename-date-debt*.md` sotto `User/docs` (Glob 0). Companion diary della story Xot canonica `Modules/Xot/docs/stories/0431-docs-md-filename-date-debt.story.md`, non duplicato di contenuto business.


<a id="0317-module-bmad-audit-445e67cc41"></a>

## Story: audit BMAD ed ECC del modulo User

Fonte `stories/0317-module-bmad-audit.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Module BMAD audit — User"
type: story
status: review
updated: 2026-11-16
module: User
bmad: true
qmd: "story BMAD audit modulo User inventario gate finding P0 P1"
~~~

</details>

Testo uguale o quasi a [Story: audit BMAD ed ECC del modulo User](storie-aperte-0001-0275.md#0247-module-bmad-audit-53cbdc2d8a). Originale: `git cat-file -p d6e024489b1c3faec21fd69481ffa88d71e9ae3d`.


<a id="0321-phpstan-l10-user-phase2-de50cd896d"></a>

## PHPStan L10 User Module — Phase 2

Fonte `stories/0321-phpstan-l10-user-phase2.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "PHPStan L10 User Module — Phase 2 (Resource constraints)"
status: in_progress
epic: code-quality
parent_story: "0241-phpstan-l10-user-lang-fix.story.md"
created: 2026-10-06T14:30Z
updated: 2026-12-16
acceptance_criteria:
  - Identify 3–5 fixable PHPStan L10 errors in User module
  - Apply type-narrowing and minimal fixes (no logic changes)
  - Verify with php -l for each file
  - Update BMAD story with findings
  - One commit per fix with clear message
~~~

</details>

Testo uguale o quasi a [PHPStan L10 User Module — Phase 2](storie-aperte-0001-0275.md#0244-phpstan-l10-user-phase2-0ae2c2c11a), [PHPStan L10 User Module — Phase 2](#0322-phpstan-l10-user-phase2-2cc7dbf38b). Originale: `git cat-file -p a2f8f73ba091b1e635fdf21ff2769b1443c255d4`.


<a id="0322-phpstan-l10-user-phase2-2cc7dbf38b"></a>

## PHPStan L10 User Module — Phase 2

Fonte `stories/0322-phpstan-l10-user-phase2.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "PHPStan L10 User Module — Phase 2 (Resource constraints)"
status: in_progress
epic: code-quality
parent_story: "0241-phpstan-l10-user-lang-fix.story.md"
created: 2026-10-06T14:30Z
updated: 2026-12-16
acceptance_criteria:
  - Identify 3–5 fixable PHPStan L10 errors in User module
  - Apply type-narrowing and minimal fixes (no logic changes)
  - Verify with php -l for each file
  - Update BMAD story with findings
  - One commit per fix with clear message
~~~

</details>

Testo uguale o quasi a [PHPStan L10 User Module — Phase 2](storie-aperte-0001-0275.md#0244-phpstan-l10-user-phase2-0ae2c2c11a). Originale: `git cat-file -p 91909b3e9cfc754957a81d1477b8f552aa81cad3`.

Righe presenti solo qui:


**Files**

- Story: `laravel/Modules/User/docs/stories/0322-phpstan-l10-user-phase2.story.md`


<a id="0327-oauth-access-token-permission-self-heal-d767fa8521"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/0327-oauth-access-token-permission-self-heal.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d), [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0218-oauth-access-token-permission-self-heal-21-19127b161f). Originale: `git cat-file -p 9a892063a8915d837c89d75115686dd791405cd0`.

Righe presenti solo qui:


**Follow-up non risolti in questo task (fuori scope, flaggati)**

   `Modules/User/docs/stories/0325-cache-store-env-var-test-infra.story.md`.


<a id="0328-phpstan-merge-bootstrap-46218ace68"></a>

## User: PHP merge-marker bootstrap

Fonte `stories/0328-phpstan-merge-bootstrap.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "User: PHP merge-marker bootstrap (app/tests/lang/migrations)"
type: story
module: User
slug: phpstan-merge-bootstrap
status: in_progress
priority: high
repository: "git@github.com:provtv/module_user_fila5.git"
owned_scope:
  - "laravel/Modules/User/**/*.php"
supersedes:
  - "./resolve-conflict-markers-user-app-tests.story.md"
  - "./resolve-conflict-markers-user-lang.story.md"
related:
  - "./docs-merge-conflict-markers-cleanup.story.md"
  - "./user-nested-conflict-marker-cleanup.story.md"
  - "./phpstan-zero-errors-user.story.md"
~~~

</details>

Testo uguale o quasi a [User: PHP merge-marker bootstrap](storie-aperte-0001-0275.md#0235-phpstan-merge-bootstrap-80ee5a4ea1), [User: PHP merge-marker bootstrap](storie-aperte-0001-0275.md#0270-phpstan-merge-bootstrap-b251237e8e). Originale: `git cat-file -p f9ebd7591fb0d58b46efc87bd01c98e139751c02`.

Righe presenti solo qui:


**GateGuard (first touch)**

4. **Istruzione utente (verbatim):** «Story (no date in name): laravel/Modules/User/docs/stories/0328-phpstan-merge-bootstrap.story.md with claim table and progress.»


<a id="0329-user-indici-nelle-migrazioni-owner-4ce744e4c9"></a>

## Indici User nelle migrazioni owner e migrate in produzione

Fonte `stories/0329-user-indici-nelle-migrazioni-owner.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Indici User nelle migrazioni owner e migrate in produzione"
type: story
status: review
priority: P1
created: 2026-12-16
updated: 2026-12-16
module: User
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: null
github_discussion: null
epic: ../../../Xot/docs/adr/0004-one-model-one-migration.md
related:
  - ../../../../../docs/stories/0154-produzione-500-merge-dev-master-vendor.story.md
  - ../../../Xot/docs/adr/0004-one-model-one-migration.md
  - ../../../Xot/docs/adr/0013-dati-sacri-migrazioni-e-test.md
tags: [bmad, migrazioni, indici, produzione, dati-sacri]
qmd: "user indici migrazione owner add_query_supporting_indexes ensureIndexes myisam 1071 migrate produzione"
~~~

</details>

Fase BMAD: Dev, poi Review. Host 10.100.200.15 (produzione): Pest non eseguito, vedi "Verifica".

#### Richiesta

L'utente ha chiesto di lanciare `php artisan migrate` in produzione, correggere ogni errore senza perdere
dati (mai `migrate:fresh`, mai `--force`, mai `RefreshDatabase`) e correggere
`Modules/User/database/migrations/2026_11_04_220000_add_query_supporting_indexes.php`, che non rispetta le
convenzioni.

#### Cosa non andava nella migrazione

- Nome fuori regola: non `create_{modello}_table`, quindi `XotBaseMigration` non ricava il modello e
  serviva `$model_class` come pezza (`AuthenticationLog`, anche se la migrazione toccava altre due tabelle).
- Un file per tre modelli (`authentication_logs`, `socialite_users`, `role_has_permission`): vietato da
  ADR Xot 0004 e dalla regola "un modello = una migrazione".
- Si rompeva in produzione: alle 13:02:30 del 2026-12-16 ha creato gli indici di `authentication_logs` e poi
  e' fallita con `1071 Specified key was too long; max key length is 1000 bytes` su
  `socialite_users (provider, provider_id)`. Schema a meta', non descritto da nessun file.
- I tre modelli avevano anche migrazioni `create_*` duplicate.

#### Cosa e' stato fatto

1. Lette tutte le 27 migrazioni pendenti e lo stato reale del DB (solo `information_schema` e `count`).
   Ogni `->change()` cadeva su tabelle vuote (`posts`, `translations`, `notification_logs`) o su tipi
   identici (`users.first_name/last_name` gia' `varchar(191)`, lunghezza massima 10). Il ramo
   `dropPrimary` di `create_users_table` non scatta: `users.id` e' `varchar(50)`, non `uuid`.
   `migrate --pretend` non serve con `XotBaseMigration`: simula anche `hasTable()` e mostra solo `create`.
2. Backup prima del migrate, con `mysqldump --single-transaction` delle tabelle alterate:
   `laravel/storage/app/db-backup-before-migrate-0155/` (permessi 700/600).
3. Indici spostati nelle migrazioni owner, con `$this->ensureIndexes([$this->getTable() => ...])`:
   - `2026_12_16_130000_create_authentication_logs_table.php`: sostituisce i duplicati
     `2024_01_01_000001/000002_create_authentication_log_table.php`. Indice morph `k_authenticatable`,
     quello presente nei DB reali.
   - `2026_11_12_120002_create_socialite_users_table.php` (ancora pendente, modificato senza rinominarlo):
     tolto `$model_class`, sostituisce `2023_01_01_000003_create_socialite_user_table.php`.
     Indice solo su `provider_id`, perche' l'indice composto non entra nei 1000 byte di MyISAM utf8mb4.
   - `2026_12_16_130001_create_role_has_permission_table.php`: rinominata in avanti da
     `2026_07_27_161002_...`, sostituisce `2023_01_01_000010_create_role_has_permissions_table.php`.
   - Eliminato `2026_11_04_220000_add_query_supporting_indexes.php`. I file tolti restano nella storia git
     del root (commit `9d8b6a8c78`). Il ledger `migrations` conserva le righe di quelli gia' eseguiti.
4. `php artisan migrate --no-interaction`, senza `--force` (`APP_ENV=local` su questo host, quindi nessuna
   richiesta di conferma). Batch 44: 14 migrazioni ok, poi errore 1071 sull'indice socialite. Corretto,
   batch 45: 14 migrazioni ok. `migrate:status`: nessuna pendente.

#### Esito sui dati

Confronto prima/dopo (`/tmp/migcheck/state-before.txt`, `state-after.txt`): righe invariate su tutte le
tabelle controllate (`users` 65, `authentication_logs` 627, `mail_templates` 11, `failed_jobs` 12,
`team_invitations` 1, `role_has_permission` 1). Cambiano solo colonne nullable aggiunte, tipi resi
nullable su tabelle vuote e indici nuovi. Su `progressione_new`: `ratings` 3 righe, `rating_morph` 0,
`peso_rating` creata vuota. `ratings.parent_id` ora esiste: risolve
`Unknown column 'ratings.parent_id'` delle 13:01:51.

Limite del backup: `ratings` e `rating_morph` sono stati salvati dal DB `ptv_lara` (connection
`progressioni`), ma il modello usa `progressione` (`progressione_new`). Per quelle due tabelle non c'e' un
dump di prima; `RatingData::updateColumns` contiene solo aggiunte (nessun drop, rename o change).

#### Verifica

- PHPStan sui tre file di migrazione: 0 errori. Pint: ok.
- Guardia Pest scritta: `Modules/User/tests/Unit/Database/IndexesLiveInOwnerMigrationTest.php` (una sola
  `create_*` per i tre modelli, nessun file trasversale, ogni `$this->ensureIndexes()` sulla propria
  tabella). **Non eseguita**: host 10.100.200.15, Pest vietato. Logica controllata con uno script PHP che
  legge solo file: verde. Da eseguire in sviluppo.
- HTTP: `/admin/login` 200, `/` 302.
- Segnalazione utente `GET /progressioni/admin/schedas/11074/compila1` con
  `Unknown column 'ratings.parent_id'` (13:01:51, prima del migrate): la stessa query
  `select * from ratings where parent_id in (1, 2, 3)` ora gira (colonna aggiunta da
  `2026_12_09_100001_create_ratings_table`, batch 45). Pagina autenticata non riaperta da qui: niente
  richieste che possono scrivere in produzione. Nessun errore nel log dopo le 13:10.

#### Seguito del 2026-12-16 pomeriggio

- **Lavoro doppio.** Un altro agente ha fatto lo stesso spostamento su `laraxot/dev`
  (story `0312-fold-query-indexes-into-owner-migrations`, commit `80a954b9a4`, `afa4667e93`), con gli stessi
  timestamp. Il merge `8477120ae8` ha committato marker di conflitto in
  `create_authentication_logs_table` e `create_socialite_users_table` e ha aggiunto un secondo
  `2026_12_16_130001_create_role_has_permissions_table.php` (plurale, pendente). Risolto tenendo la versione gia'
  applicata in produzione: la versione dev usava l'indice composto `(provider, provider_id)` (errore 1071 su
  MyISAM) e il nome morph `k_auth_log_morph`, diverso da quello reale. Il plurale e' stato eliminato; lo
  singolare e' nel ledger (batch 45). Nessun altro marker nel codice runtime.
- **500 su `compila1`: `file_put_contents(.../Modules/Progressioni/lang/it/scheda.php): Permission denied`.**
  AutoLabel scrive le chiavi lang mancanti durante il render. I file ripristinati con `git archive`
  (story 0154) erano `msottana:msottana 664`, mentre PHP-FPM gira come www-data: 3075 file lang su 3079 non
  scrivibili. Corretto con `chmod o+w` su file e cartelle `lang` di Modules e Themes (le cartelle erano gia'
  777). Senza root non si puo' fare `chown www-data`.
- **Terzo migrate (batch 46).** Eseguite `2026_12_16_140400_create_users_table`, `140401_create_profiles_table`,
  `140402_create_team_invitations_table`, `140403_create_oauth_refresh_tokens_table`, scritte dall'altro agente
  (rinomine in avanti). Errore di processo: lette dopo l'esecuzione, perche' `migrate:status --pending | tail -2`
  mostrava solo l'ultima. Verifica a posteriori: `dropPrimary` di profiles e' commentato, `ensureAutoIncrementId`
  agisce solo su id stringa e tabella vuota; `users` 65, `profiles` 216 (id max 216, PK intatta),
  `team_invitations` 1, `oauth_refresh_tokens` 0. Nessun dato perso. Lezione: elencare SEMPRE tutte le pendenti
  subito prima del migrate, mai con `tail`.

#### Aperto

- I moduli non hanno un proprio `.git` (story 0154), ma il root su `master` traccia di nuovo
  `laravel/Modules` (21680 file): le modifiche sono committate nel root. Da riportare anche in
  `module_user_fila5` e `module_xot_fila5` quando i cloni ADR 0009 saranno al loro posto.
- Altre migrazioni pendenti appena eseguite violano la stessa regola e restano da consolidare nelle owner:
  Lang `update_posts_table`, `update_user_id_uuid_on_posts_table`, `update_translations_table`,
  `update_user_id_uuid_on_translations_table` (piu' due `create_*` con lo stesso timestamp); Notify
  `update_notification_logs_table` (passa a `ensureIndexes` il nome tabella letterale),
  `update_mail_templates_table`, `update_notification_types_table`; User `add_user_id_to_team_invitations_table`,
  `fix_access_token_id_on_oauth_refresh_tokens_table`, `add_filament_app_authentication_to_users_table`
  (gia' rimosso due volte, #297 e #305), `add_otp_expires_at_to_users_table`,
  `add_app_authentication_columns_to_users_table`; Job `fix_failed_jobs_uuid_column`. Debito piu' ampio:
  10 file `create_users_table`, 7 `create_mail_templates_table`.
- `update_user_id_uuid_on_posts_table` e `..._on_translations_table` fanno `bigint -> uuid` senza la guardia
  di `convertUserIdToUuidIfLegacyBigint()`: oggi innocue (tabelle vuote, gia' eseguite), ma da non copiare.
- Le tabelle della connection `user` sono MyISAM (niente transazioni, niente FK). Passare a InnoDB e' una
  decisione dell'utente.


<a id="0330-user-pagine-appearance-salvataggio-o-nascondi-432c4d3dea"></a>

## Pagine Appearance di User: implementare il salvataggio o nasconderle

Fonte `stories/0330-user-pagine-appearance-salvataggio-o-nascondi.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Pagine Appearance di User: implementare il salvataggio o nasconderle"
type: story
status: ready-for-dev
priority: P1
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente tra opzione A e B (vedi Decisioni aperte)"]
related: [./debug-calls-removal-user.story.md, ./12.3.remove-dddx-debug.story.md, ../navigation-groups.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, appearance, filament, cluster, navigazione, tenant-config]
~~~

</details>

Fase BMAD: Analisi chiusa, in attesa della decisione dell'utente; poi Dev.

#### Richiesta
Come maintainer del pannello `user::admin` voglio che ogni voce di menu faccia qualcosa di vero, cosi' che chi preme "Salva" non trovi un errore.
Oggi sei pagine del cluster Appearance sono nel menu e "Salva" lancia `LogicException`: il salvataggio non e' mai stato scritto e nessun codice legge quei valori.

#### Scopo
Le sei pagine (Logo, Colors, Background, Alignment, Favicon, CustomCss) erano il pannello "aspetto" copiato da uno scaffold di terze parti (ipotesi, non verificabile: nessun pacchetto in `vendor`; i campi sono quelli tipici di un pannello auth: logo chiaro/scuro, 5 colori, sfondo con overlay, allineamento, favicon, CSS). Dovevano far scegliere a un amministratore come appare il sito. Il file piu' vecchio (`Logo.php`, commit `c8804d010` del 2026-01-20) gia' conteneva `dddx($data)` al posto del salvataggio e `// $this->handleRecordUpdate($this->getUser(), $data)` commentato: la logica non e' mai esistita. Il tema del pannello esiste gia' altrove: `Xot\Filament\Pages\MetatagPage` salva logo, altezza logo e colori nel config tenant `metatag`, che `ApplyMetatagToPanelAction` applica a ogni pannello all'avvio.

#### Stato misurato
Misure del 2026-10-20 tra 13:41 e 13:50 UTC, da `laravel/Modules/User`.
- 6 pagine, 601 righe: `wc -l app/Filament/Clusters/Appearance/Pages/*.php`. Corpo di `updateData()` / `updateLogo()` = `throw new \LogicException('<Classe>::<metodo>() non implementato')` (Logo.php:64, Favicon.php:66, Colors.php:70, Background.php:74, CustomCss.php:66, Alignment.php:81). La modifica e' nel working tree, non committata: `git status --short app/Filament/Clusters/Appearance` mostra 6 `M`.
- Il brief diceva che solo Favicon e CustomCss copiano i campi di Background: sono TRE. Alignment.php:61-64, Favicon.php:46-49, CustomCss.php:46-49 hanno `background_color`, `background`, `overlay_color`, `overlay_opacity`, identici a Background.php:54-57. Alignment ha una vista Alpine con `data.heading` / `data.container` (alignment.blade.php) che il form non contiene, e stringhe inglesi fisse ("Heading Alignment", "Preview").
- Lettori delle chiavi: `rg -P -n -e '\b(button_color|button_text_color|input_text_color|input_border_color|logo_dark|custom_css)\b' Modules Themes config app resources -g '!**/docs/**' -g '!Modules/User/app/Filament/Clusters/Appearance/**'` = 0 righe; `git grep -n -w` sugli stessi path = 0 nel codice (2 hit solo in docs). Controprova: `rg -c '\bbutton_color\b' app/Filament/Clusters/Appearance/Pages/Colors.php` = 1. `text_color`, `background_color`, `overlay_*` esistono solo come campi dei blocchi Cms e in `config/localhost/appearance.php` (chiavi `footer`/`headernav`, non nostre).
- La palette del pannello non e' per-tenant: `Xot/app/Support/PaDesignColors.php:22` ritorna colori fissi; `MetatagData::getThemeColors()` e `getAllColors()` non hanno chiamanti (`rg -P '(getAllColors|getThemeColors)\(' Modules Themes`: solo le definizioni).
- Logo: editor e lettore gia' esistono. `MetatagPage::schema()` ha `logo_header`, `logo_header_dark`, `logo_height` (campi di testo con percorso) e `ApplyMetatagToPanelAction::execute()` applica `brandLogo`, `brandLogoHeight`, `favicon` a ogni pannello (chiamata da `XotBasePanelProvider.php:76`). Favicon: il lettore c'e' (`MetatagData::getFavicon()`, default `/favicon.ico`) ma `MetatagPage` NON ha il campo `favicon` (`rg -n favicon app/Filament/Pages/MetatagPage.php` in Xot = 0; controprova: `rg -c logo_header` = 2): e' l'unico gruppo con un lettore e senza editor.
- Menu: il cluster `Appearance` (`Modules/User/app/Filament/Clusters/Appearance.php`, 17 righe) non ha `shouldRegisterNavigation`. In Filament `Cluster::shouldRegisterNavigation()` = `parent && canAccessClusteredComponents()` e quest'ultima guarda `canAccess()`, non `shouldRegisterNavigation()` delle pagine (`vendor/filament/filament/src/Clusters/Cluster.php`). Quindi `shouldRegisterNavigation(): false` sulle sei pagine nasconde solo il sotto-menu: la voce del cluster resta.
- Accesso: `rg -c 'canAccess|shouldRegisterNavigation' app/Filament/Clusters/Appearance.php app/Filament/Clusters/Appearance/Pages/` = nessuna corrispondenza (rc=1; controprova: `MyProfilePage.php:43` ha `protected static bool $shouldRegisterNavigation = false;`). Il pannello `user::admin` richiede il ruolo `user::admin` (`BaseUser::canAccessPanel`, righe 320-338).
- Esiste un secondo cluster `Appearance` nel modulo Cms (Footer, Headernav, Breadcrumb) che salva davvero: `SaveTenantConfigAction::execute('appearance', ...)`, pannello `cms::admin`, slug diverso nell'URL del pannello. Non c'e' collisione.
- Test attuale: `tests/Feature/Filament/Clusters/AppearanceClusterTest.php`, 7 test, l'ultimo ("unimplemented save handlers fail loudly...") pretende `LogicException` da tutti e sei i metodi.

#### Lavoro
Opzione B (raccomandata), in ordine:
1. `app/Filament/Clusters/Appearance.php`: aggiungere `protected static bool $shouldRegisterNavigation = false;` (stesso modello di `MyProfilePage.php:43`). Nasconde la voce di menu; le pagine restano raggiungibili da URL e "Salva" continua a dare l'errore esplicito. Rischio: nullo, una riga.
2. Se si vuole chiudere anche l'URL: `public static function canAccess(): bool { return false; }` nelle sei pagine (sei righe, ripetute: `XotBasePage` non ha `canAccess`). Con `canAccess` falso su tutte, anche il cluster sparisce da solo. Scegliere 1 oppure 1+2.
3. `AppearanceClusterTest.php`: aggiungere un test per riflessione (come i test gia' presenti) che il valore di default di `shouldRegisterNavigation` sul cluster e' `false`. Il test dei `LogicException` resta valido.
Costo B: 1 file di app, 1 file di test.

Opzione A (solo se serve davvero un aspetto per tenant):
1. Una Action `Modules\User\Actions\Appearance\SaveAppearanceAction` (QueueableAction, `execute(string $group, array $data)`) che chiama `SaveTenantConfigAction::execute('appearance', [$group => $data])`; lettura con `ResolveTenantConfigValueAction`. Niente Service.
2. Riscrivere i form: Favicon (solo `favicon`), CustomCss (solo `custom_css`, area di testo), Alignment (`heading`, `container`) e Background (`background_color`, `background`, `overlay_color`, `overlay_opacity`); togliere i campi duplicati.
3. Sostituire in ogni pagina il `LogicException` con `getState()` + Action + `Notification` (modello: `Pages\Password`), chiavi in `lang/{it,en,de}`, togliere le stringhe fisse di alignment.blade.php.
4. Un lettore per ogni gruppo, altrimenti il salvataggio non cambia nulla: favicon in `metatag.favicon` (`SaveTenantConfigAction::execute('metatag', ['favicon' => ...])`, lettore gia' attivo: il gruppo piu' economico); logo in `metatag` duplicherebbe `MetatagPage` (meglio non costruirlo); colori in `PaDesignColors` (modulo Xot, oggi fissi); sfondo/allineamento/CSS in un render hook del login (Xot o tema).
5. Il CSS personalizzato e' HTML iniettato nelle pagine: solo super-admin, validazione, review di sicurezza.
Costo A: 1 Action, 6 pagine, 6 viste, 18 file lang, 6 test, piu' 2-3 file in Xot/tema per i lettori. Rischio: alto per CSS e per l'ambiguita' di sorgente (due editor per lo stesso valore).

#### Acceptance criteria
- [ ] L'utente ha scelto A o B per iscritto in questa story.
- [ ] B: `rg -n 'shouldRegisterNavigation = false' app/Filament/Clusters/Appearance.php` ritorna 1 riga.
- [ ] B: nessun `throw new \LogicException` e' raggiungibile da una voce di menu (verifica per riflessione nel test).
- [ ] A: ogni pagina salva e rilegge lo stesso valore; per ogni chiave esiste un lettore (`rg -P` > 0 fuori da `Clusters/Appearance`).
- [ ] `php -l` sui file toccati senza errori; PHPStan gated sui file toccati a zero.
- [ ] `AppearanceClusterTest` aggiornato; eseguito solo a guardia DB dentro.

#### Verifica
- `cd laravel/Modules/User && rg -n "LogicException" app/Filament/Clusters/Appearance/Pages | wc -l` atteso 6 (B lo lascia a 6, A lo porta a 0). Controprova: `rg -c 'non implementato' tests/Feature/Filament/Clusters/AppearanceClusterTest.php` = 1.
- `cd laravel && php -l Modules/User/app/Filament/Clusters/Appearance.php` atteso "No syntax errors".
- Menu reale (solo a guardia dentro): `Appearance::shouldRegisterNavigation()` falso; non eseguire `artisan`.

#### Vincoli
- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: non toccare il cluster Cms `Appearance`; non duplicare `MetatagPage`; le 6 pagine non si cancellano (storia), si nascondono o si completano.

#### Decisioni aperte
1. A o B. Raccomando B ora: nessun tenant ha chiesto aspetto personalizzato, i lettori mancano e Logo/Favicon/Colors sono gia' coperti o da progettare in Xot. Per decidere serve sapere: (a) un amministratore deve cambiare sfondo/allineamento/CSS del login? (b) quei valori vanno nel tenant (`config/<tenant>/appearance.php`) o nel tema?
2. B1 (solo menu) o B1+B2 (anche URL chiuso). Raccomando B1+B2: un "Salva" che da errore non deve essere raggiungibile.
3. Se si sceglie A: il CSS personalizzato e' ammesso? Raccomando no, finche' non c'e' una revisione di sicurezza.

#### Come ripartire
1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel/Modules/User && rg -n "LogicException" app/Filament/Clusters/Appearance/Pages` e rileggere "Stato misurato": i numeri vanno rimisurati.
2. Con B deciso: `bashscripts/lock/check.sh laravel/Modules/User/app/Filament/Clusters/Appearance.php`, poi aggiungere la proprieta' e il test per riflessione in `AppearanceClusterTest.php`.
3. `php -l` sui due file, PHPStan gated su `Modules/User/app/Filament/Clusters/Appearance.php` e sul test, poi annotare l'esito in questa story e aggiornare `status`.


<a id="0332-issue-84-wildcard-role-mapping-ruolo-minimo-e-login-sso-mfa-runtime-078564c2d1"></a>

## SSO: wildcard in role_mapping e login senza bypass MFA, provati eseguendo

Fonte `stories/0332-issue-84-wildcard-role-mapping-ruolo-minimo-e-login-sso-mfa-runtime.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "SSO: un wildcard in role_mapping non lascia l'utente senza ruoli; login SSO e MFA provati a runtime"
status: review
date: 2026-12-16
module: User
github:
  issue: https://github.com/laraxot/module_quaeris_fila5/issues/84
related:
  - ../sso/decision-84-sso.md
  - ../adr/0020-saml-su-richiesta-con-socialiteproviders-saml2-spento-finche-non-serve.md
  - ../../tests/Feature/Socialite/SsoProviderDomainAndRolesTest.php
  - ../../tests/Feature/Socialite/SsoLoginDoesNotMarkMfaVerifiedTest.php
  - ./0301-issue-84-saml-su-richiesta-e-callback-senza-bypass-mfa.story.md
issues: [84, 121]
qmd: "bmad story SSO REQ-03 role_mapping wildcard ruolo minimo socialite.default_role login MFA runtime markSessionAsVerified"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#84](https://github.com/laraxot/module_quaeris_fila5/issues/84) (REQ-03), residuo di [#121](https://github.com/laraxot/module_quaeris_fila5/issues/121).

Fase BMAD: Implementation + QA, swarm 2026-12-16, delta sopra `530cdf3212` (`laraxot/dev`).

#### Context and Problem Statement

Rimisurato eseguendo i test mirati su `dev`, non leggendo: `SsoProviderDomainAndRolesTest` era rosso in un caso.
Con `role_mapping = ['quaeris::op%']` (forma elenco) `roleNamesForEmail()` restituiva un nome non vuoto, quindi il
ruolo minimo `socialite.default_role` non scattava; il confronto esatto in `whereIn` (giusto: i nomi di ruolo non
sono pattern LIKE) non trovava nessun ruolo e l'utente ammesso dalla whitelist restava con **zero ruoli**, contro la
regola documentata «ruolo minimo invece di zero ruoli» (senza ruoli `canAccessPanel()` rifiuta).

Secondo residuo dei commenti su #84: la composizione SSO+MFA era provata solo leggendo i sorgenti
(`SsoCallbackNeverSkipsLocalMfaTest`); mancava la prova a runtime che il login dal callback non segna la sessione
come verificata.

#### Decision Outcome

- `SetDefaultRolesBySocialiteUserAction`: se i nomi mappati (o legacy) non risolvono a nessun ruolo esistente del
  guard, si assegna il ruolo minimo `socialite.default_role`. Il confronto resta esatto: un wildcard non assegna
  ruoli simili, e nessun ruolo elevato arriva da una configurazione sbagliata (fail to minimum, mai fail open,
  mai zero ruoli per un utente ammesso). Corretto anche il commento stale che citava `user.default_sso_role`.
- `SsoLoginDoesNotMarkMfaVerifiedTest` (nuovo, Feature): esegue davvero `LoginUserAction` con un utente Socialite
  in memoria legato a un utente del DB di test; asserisce autenticazione avvenuta e assenza in sessione della
  chiave `EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY`, che solo `XotBaseLogin` scrive dopo il codice.
  Quindi il middleware del pannello chiede il secondo fattore anche a chi arriva da SSO (ADR Xot 0049).

##### Consequences

- Good, because il caso rosso su `dev` torna verde senza indebolire il confronto esatto; la catena callback -> login
  -> sessione non verificata e' provata eseguendo, non solo per grep.
- Bad, because resta non percorsa la catena completa con un IdP reale: tenant Entra ID di prova, protocollo per
  gestore (#106) e accensione di `sso_require_single_tenant` in produzione Quaeris sono decisioni/dati esterni.
  SAML resta su richiesta scritta (ADR 0020), nessun pacchetto installato.
- Neutral, because la matrice REQ-03 non cambia stato: adeguabilita' parziale finche' un gestore non prova il login.

##### Confirmation

Eseguito nel worktree swarm-84 (PHP 8.4.28): `php -l` sui due file PHP toccati; Pest mirato
`SsoProviderDomainAndRolesTest`, `SsoLoginDoesNotMarkMfaVerifiedTest`, `SsoCallbackNeverSkipsLocalMfaTest`,
`LoginUserSingleTenantTest`, `Issue84SsoProviderTest`, `SsoDefaultRoleConfigTest`: **30 passed (65 assertions)**,
incluso il caso wildcard prima rosso (1 failed, 25 passed nella baseline). PHPStan livello 10 e Pint sui file
toccati: vedi commit. Non eseguito: login con IdP reale, rotta del pannello con MFA `required` del dominio di
produzione (nel tenant di test locale la modalita' e' `disabled`, quindi `MyProfilePageMfaTest` e' rosso a monte,
fuori da questo delta).

#### Secondo giro 2026-12-16 sera: MFA vincolo obbligatorio, SSO condizionale

Criterio corretto dalle Norme Tecniche art. 6/8.1: il vincolo obbligatorio e' la MFA per gli
account privilegiati; SSO solo ove previsto/concordato col gestore. Integrato con #191
(sicurezza operativa: enrollment/recovery MFA privilegiati fail-closed). Verifica avversaria
su `dev` (`231ce58821`), gap chiusi in questo delta:

- **Rotte dati fuori dal pannello senza MFA**: export, archivio gestore e PDF snapshot di
  Quaeris (`Modules/Quaeris/routes/web.php`) erano `web`+`auth` (+`signed`): una sessione con
  la sola password o solo SSO scaricava dati saltando il secondo fattore. Ora stanno sotto
  `EnsureMultiFactorChallengePassedMiddleware` come i pannelli.
- **Segno di verifica prima della prova**: con MFA `required`, chi non aveva un fattore veniva
  segnato verificato dal middleware (e dal login del pannello) prima dell'enrollment. Ora il
  segno arriva solo dopo una prova: codice al login (`markSessionAsVerifiedAfterLogin`, solo
  con fattore attivo) o codice di enrollment al set-up (`XotSetUpRequiredMultiFactorAuthentication`,
  «continua» visibile solo a fattore attivo; Filament verifica il codice prima di salvare il
  segreto). Fuori dal pannello, chi deve ancora registrarsi viene rimandato al set-up e non
  riceve dati, anche con un segno pregresso in sessione.
- **Login nuovo eredita la verifica**: l'evento `Login` (password, SSO, registrazione, reset)
  e `Logout` cancellano il segno (`LoginListener`/`LogoutListener`); il login del pannello lo
  rimette dopo, a challenge superata. Provato a runtime nel test SSO con segno pregresso.
- **Recovery privilegiati**: il reset MFA da tabella utenti usava `Gate::authorize('update')`,
  che vale anche per se stessi: auto-reset senza codice da una sessione rubata. Ora abilita'
  dedicata `resetTwoFactor` (`BaseUserPolicy`): amministratore utenti, stesso ambito gestore,
  mai se stessi (nemmeno super-admin), mai un super-admin da parte di un amministratore.
  Self-service resta la disattivazione da profilo con password+codice (Filament, rate-limit);
  break-glass resta il comando console.
- **Verificato senza modifiche**: enrollment Filament verifica il codice prima di salvare
  segreto e recovery (hash, consumo singolo provato da `MfaRecoveryCodeTest`); disable da
  profilo richiede password+codice/recovery con rate-limit; default dominio `required`
  (fail-closed), Quaeris produzione `required` in `config/it/quaeris/xra.php`; tutti i pannelli
  registrati applicano MFA e middleware (il `FrontPanelProvider` Cms senza MFA non e'
  registrato); secret/recovery cifrati e `hidden` dai trait Filament, quindi `GET /v2/user`
  non li espone; callback SSO non segna mai la sessione.

Residui esterni/decisioni, non codice: IdP reale del gestore e protocollo concordato (#106),
accensione `sso_require_single_tenant` in produzione dopo conteggio multi-gestore, SAML solo
su richiesta scritta con metadati IdP, enrollment/recovery drill su account privilegiati reali
e prove VA/pen test (#191), catena callback-pannello in produzione non percorsa. Da decidere:
password grant Passport acceso di default nel modulo User condiviso
(`UserConfigData::$passport_enable_password_grant`): oggi il token utente raggiunge solo il
proprio profilo, ma per Quaeris va spento da SettingPage/config tenant dopo aver verificato
che nessun client lo usi, perche' e' un ingresso con la sola password senza secondo fattore.

Verifiche eseguite (worktree swarm-84b, PHP 8.4.28, Pest `--no-coverage`): middleware MFA
8 passed (baseline: 3 failed preesistenti, test rotto da mass-assignment), SSO+policy reset+
rotte Quaeris 9 passed, policy matrix 25 passed, blocco MFA/#191/Apply 31 passed.
Preesistenti non toccati: Socialite 5 failed (link Google/lingua), CanonicalMfa 2 +
MainPanel TechPlanner 1, tenant-scope policy 10. PHPStan livello 10 e Pint puliti sui file
toccati; `php -l` pulito.


<a id="0333-issue-165-registro-accessi-letture-residue-fea53dfe17"></a>

## Story — #165, giro 2026-12-16

Fonte `stories/0333-issue-165-registro-accessi-letture-residue.story.md` · stato implemented-pending-review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Registro accessi: letture residue sulla dashboard e scheda utente, prune provato, lettura globale tracciata"
type: story
module: User
issue: "laraxot/module_quaeris_fila5#165"
req: "REQ-27"
status: implemented-pending-review
updated: 2026-12-16
~~~

</details>

#### Analyst / PM

Stato misurato sulla issue: prune schedulato (`routes/console.php`, 04:00
`model:prune`, 04:15 `activitylog:clean --force`), retention unica
`LOG_RETENTION_DAYS` default 365, scope per gestore su risorsa, elenco
recente, grafico e statistiche utente, append-only in policy. Restano due
decisioni non tecniche: retention concordata con Viveracqua e dichiarazione
in offerta su cosa vede l'amministratore di sistema. Questo giro chiude le
letture residue trovate auditando **tutti** i lettori di `AuthenticationLog`,
non solo i quattro nominati, e implementa l'opzione B dell'ultimo commento
in issue (traccia delle letture globali), reversibile se l'offerta sceglie A.

Criteri di accettazione:

1. Chi vede cosa: ogni lettura del registro (elenchi, conteggi, grafici,
   scheda singolo utente) è ristretta al gestore del visualizzatore;
   super-admin globale; anonimo niente. Aggregati senza dimensione gestore
   (Pulse) solo super-admin.
2. Retention/prune: cancellazione solo oltre la retention dichiarata,
   provata da test; nessuna modifica a schedule o valore (decisione esterna).
3. Audit: la lettura globale del super-admin lascia una riga in
   `activity_log` senza contenuti del registro.
4. Nessun indebolimento: policy append-only intatta, permessi invariati.

#### Architect (Laraxot / Filament 5, second brain)

- La restrizione vive in un solo posto, `ScopeAuthenticationLogsToViewerAction`.
  Statistics/history la ereditano dal trait condiviso `GetLoginLogQuery`
  (query nasce ristretta, fail-closed senza utente), non da filtri copiati
  nei widget: la stessa query in quattro copie era già il difetto della
  story 200.
- Pulse non ha dimensione gestore: per i non super-admin gli intervalli
  1h/6h/24h/7d si calcolano dal registro filtrato (nuova granularità
  `hour` in `GetLoginHistoryAction`), non si nasconde il widget.
- RelationManager scheda utente: `canViewForRecord` = gate esistente
  (`viewAny`) **e** (super-admin | proprietario | log dentro lo scope);
  azioni edit/delete rimosse (append-only anche nell'interfaccia).
- Audit in `LogAuthenticationLogAccessAction`, chiamato da mount di
  lista/dettaglio risorsa; solo super-admin, causer + contesto, niente PII.

#### Dev — file

- `Actions/Login/Concerns/GetLoginLogQuery.php`, `GetLoginStatsAction.php`,
  `GetLoginHistoryAction.php` (viewer + granularità hour)
- `Filament/Widgets/Pulse/LoginWidget.php` (Pulse solo super-admin)
- `Filament/Resources/UserResource/RelationManagers/AuthenticationLogsRelationManager.php`
- `Actions/Activity/LogAuthenticationLogAccessAction.php` (nuova) +
  mount in `ListAuthenticationLogs` / `ViewAuthenticationLog`
- Test: guardia lettori estesa, `GetLoginHistoryActionTest` con viewer
  super-admin, nuovo `Issue165AuthenticationLogStatsPruneAuditTest`

#### QA avversaria

- Gestore A apre scheda utente B: tab nascosta (scope vuoto per B).
- Anonimo/console: statistics total 0, history vuota — fail-closed, nessun
  chiamante console esiste (solo widget dashboard/Pulse).
- Prune: riga 400 giorni cancellata, riga 10 giorni resta, retention 365.
- Audit: super-admin +1 riga, non super-admin e anonimo +0; proprietà solo
  `context`/`scope`.
- Residui noti: retention da concordare (esterna), dichiarazione in offerta,
  prova in produzione (volume registro, giro prune osservato), censimento
  super-admin (#72). Tab collega senza log ancora nascosta finché non esiste
  un log visibile: scelta dichiarata nel codice.

#### Secondo giro (2026-12-16 sera, swarm 165b): retention fail-closed

QA avversaria sulla retention, non sulle letture (gia' chiuse e provate nel
giro precedente). Il buco: `max(1, (int) env('LOG_RETENTION_DAYS', 365))`
trasformava un valore invalido — `0`, negativo, non numerico, vuoto — in
**1 giorno**, la retention piu' distruttiva possibile: un refuso in `.env`
avrebbe fatto cancellare quasi tutto il registro degli accessi e
dell'attivita' al primo giro schedulato (04:00/04:15), in silenzio e senza
annullamento. Stesso difetto in `Modules/User/config/retention.php`
(`max(1, ...)`), e `AuthenticationLog::prunable()` senza difesa: con config
a runtime `<= 0` (cache vecchia, override) la soglia cadeva oggi o nel
futuro e il prune selezionava tutto.

Correzioni, in tre strati:

1. `laravel/config/activitylog.php` e `config/localhost/activitylog.php`:
   `filter_var(..., FILTER_VALIDATE_INT, min_range 1)`; invalido ricade sui
   365 giorni dichiarati, l'unico valore concordato finora. Un valore valido
   (es. 30) resta rispettato: la decisione del titolare non si tocca.
2. `Modules/User/config/retention.php`: valore non positivo a monte ricade
   su 365 invece di diventare 1.
3. `AuthenticationLog::prunable()`: retention `< 1` a runtime seleziona
   zero righe (`1 = 0`). Tenere le righe un giro in piu' e' reversibile,
   cancellarle no.

Prove: nuovo caso in `Issue165AuthenticationLogStatsPruneAuditTest`
(retention 0 e -30: prune seleziona 0 righe, la riga di 400 giorni resta),
guardia `LogRetentionKnobTest` aggiornata alla forma fail-closed, parsing
env verificato su `0/-5/abc/30/365.0/vuoto`. Pest mirati verdi (registro,
visibilita' per gestore, knob, schedule, lettori, scope). PII: nessuna
nuova scrittura di log in questo giro; la traccia di lettura globale resta
senza contenuti del registro (contesto e scope soltanto).

#### Conteggio onesto: 90% (da 85%)

Il codice e le prove in repo sono completi: visibilita' per gestore su ogni
lettore, append-only, prune schedulato e provato, retention fail-closed,
lettura globale tracciata, censimento super-admin disponibile come comando
(`quaeris:censimento-bypass`, #72). Residui, tutti esterni a questo repo:

- retention da concordare con Viveracqua (il default 365 resta finche' non
  decidono; cambiarlo e' una riga di `.env`, ora senza rischio di refuso
  distruttivo);
- dichiarazione in offerta su cosa vede l'amministratore di sistema
  (opzione B implementata e reversibile se l'offerta sceglie A);
- prova in produzione: volume reale del registro, un giro di prune
  osservato, censimento super-admin eseguito sull'ambiente vero.


<a id="0334-un-solo-impianto-2fa-filament-nativo-fd2ad67aeb"></a>

## Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato

Fonte `stories/0334-un-solo-impianto-2fa-filament-nativo.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato"
status: review
date: 2026-12-11
module: User
epic: docs/progetto/planning-artifacts/epics/epic-module-quaeris-open-issues.md
related:
  - ../../../Xot/docs/adr/0047-mfa-mode-per-domain.md
  - ../../../Xot/docs/adr/0080-mfa-challenge-on-every-panel-entry.md
  - ../../../Quaeris/docs/gara/gestione-account.md
  - ../../../../../docs/planning-artifacts/triage-issue-module-quaeris/verifica-auth.md
issues: [117]
qmd: "bmad story MADR 2FA MFA Filament AppAuthentication TwoFactorAuthenticatableContract deprecated two_factor_secret colonne compatibilita impianto"
~~~

</details>

Testo uguale o quasi a [Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato](storie-aperte-0001-0275.md#0251-183-un-solo-impianto-2fa-filament-nativo-f1e8208b73). Originale: `git cat-file -p 84679d59471b319977c7bcd703d351f0a594973f`.


<a id="0336-issue-165-registro-accessi-qa-avversaria-quarto-giro-ff1684e391"></a>

## Issue #165 — registro accessi, QA avversaria quarto giro

Fonte `stories/0336-issue-165-registro-accessi-qa-avversaria-quarto-giro.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #165 — registro accessi, QA avversaria quarto giro"
document_type: story
status: review
updated: 2026-12-17
module: User
issue: https://github.com/laraxot/module_quaeris_fila5/issues/165
~~~

</details>

REQ-27 (laraxot/module_quaeris_fila5#165). Stato di partenza 92%:
retention fail-closed, prune schedulato, letture per gestore, lettura
globale tracciata. Residui esterni invariati: retention da concordare
con Viveracqua (oggi 365 giorni dichiarati), dichiarazione in offerta
sulla visibilita' del super-admin, prova del prune in produzione,
censimento super-admin. Nessun pruning reale in questo giro. Story
gemella del cluster in Quaeris:
`0631-sollecito-e-registro-accessi-qa-avversaria-quarto-giro-19-165`.

#### Buchi trovati sul codice (test negativi prima del fix, rosso -> verde)

- **Fuso di lettura**: le righe sono scritte con `now()`, naive nel fuso
  applicativo, ma `GetLoginStatsAction` assumeva UTC e convertiva i
  confini in UTC, e `GetLoginHistoryAction` calcolava fine e bucket in
  UTC: fra mezzanotte e l'una locali «oggi» risultava zero e la storia
  oraria tagliava le prime ore del giorno (il test esistente sulle
  statistiche era rosso a quell'ora). Ora
  `GetLoginLogQuery::loginMonitoringTimezone()` ricade sul fuso
  applicativo validato, i confini si confrontano nella scala naive
  della colonna, la storia converte `since` nella stessa scala e
  `BackfillLoginPulseCommand` non assume piu' `login_at` in UTC.
- **Login nel futuro lontano**: `AuthenticationLog::prunable()`
  misurava `COALESCE(login_at, created_at)`; una riga con `login_at`
  anni nel futuro e `created_at` vecchio oltre la retention non
  raggiungeva mai la soglia e restava per sempre, IP e user agent
  compresi. Ora un accesso piu' di un giorno nel futuro su una riga
  vecchia oltre la retention vale per l'eta' della riga; una riga
  recente con login nel futuro resta, perche' puo' essere sfasamento
  di orologio e la cancellazione non si annulla.
- **Id zero e morph**: `AuthenticationLogPolicy::view()` dava per
  proprio un log con `authenticatable_id` 0 a un visualizzatore con id
  0, senza permesso: le righe orfane erano di chiunque avesse id
  inutilizzabile. Stessa forma nel RelationManager della scheda utente,
  che confrontava solo l'id senza il tipo morph. Ora id
  vuoto/zero/negativo non e' nessuno, come nello scope per gestore, e
  il proprietario richiede stesso morph; il confronto e' sulla forma
  stringa, cosi' un intero letto come stringa dal driver non nega il
  proprio registro al proprietario.

#### Verifiche

Pest mirati eseguiti nel worktree: feature #165 (visibilita',
statistiche/prune/audit con i 3 nuovi casi), guardie lettori e scope
User, storia accessi User (caso day con ora congelata a mezzogiorno:
prima dipendeva dall'orologio nelle prime tre ore del giorno).
php -l, Pint e PHPStan sui file toccati.

#### Percentuale proposta

92% -> 93%: lato codice i criteri sono soddisfatti e i buchi avversari
sopra sono chiusi con test; il resto non e' codice (retention
concordata, dichiarazione offerta, prova produzione). Non chiudibile
da qui.


<a id="0520-solo-un-super-admin-assegna-il-super-admin-81ca1c4369"></a>

## Solo un super-admin assegna il super-admin

Fonte `stories/0520-solo-un-super-admin-assegna-il-super-admin.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Solo un super-admin assegna, crea o rinomina il ruolo super-admin"
type: story
status: review
date: 2026-12-16
module: User
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
related:
  - issue-104-vie-di-creazione-permessi-chiuse.story.md
qmd: "escalation super-admin ruoli caselle UserForm negate-super-admin"
~~~

</details>

#### Context and Problem Statement

La regola esiste (`Role::mayAssignSuperAdmin`) ed era applicata ad `AttachRoleAction` e `SingleRoleSelect`,
non alle caselle "roles" di `UserForm`: `admin` e `user::admin` potevano spuntare `super-admin` su chiunque,
se stessi compresi. `user::admin` poteva anche rinominare un ruolo in `super-admin` (bypass di modulo su
`RolePolicy`). `negate-super-admin`, assegnabile da tutti, si trasforma in `super-admin` con
`toggleSuperAdmin()`. Come si chiudono tutte le vie senza togliere agli amministratori utenti la gestione
degli altri ruoli?

#### Decision Drivers

- Privilegio minimo (gara art. 6 e 8.1).
- Una regola in un punto, non una per schermata.
- Seeder, console e `toggleSuperAdmin()` devono continuare a funzionare.

#### Considered Options

- Togliere a `user::admin` il bypass su `RolePolicy`: toglie anche assegnazione e modifica dei ruoli ordinari.
- Listener sul model: quello di spatie su `deleting` stacca utenti e permessi prima.
- Guardia in `Role::save()`/`delete()` e filtro comune sulle caselle.

#### Decision Outcome

Chosen option: "guardia in `Role::save()`/`delete()` e filtro comune", because vale per ogni schermata e non
cambia nulla sugli altri ruoli.

- `Role::SUPER_ADMIN_NAMES`: `super-admin` e `negate-super-admin` valgono uguale.
- `UserForm`: caselle ruoli filtrate con `Role::restrictAssignableBy` (opzioni, validazione, distacco).
- `BaseUserPolicy`: un amministratore non modifica ne' cancella chi ha il super-admin spento.
- `RolePolicy` e `RolesRelationManager`: `user::admin` non apre, modifica, cancella o stacca il ruolo super-admin,
  nemmeno col distacco di gruppo, che in Filament non interroga la policy senza controllo per record.

##### Consequences

- Good, because le tre vie di autopromozione sono chiuse.
- Bad, because `negate-super-admin` non e' piu' assegnabile da `admin`/`user::admin`.
- Neutral, because chi oggi ha `super-admin` o `negate-super-admin` li conserva: vanno censiti.
  `php artisan quaeris:censimento-bypass` elenca `super-admin` e i `{modulo}::admin`, non
  `negate-super-admin`, che va cercato a parte.

##### Confirmation

Prova senza database (caselle ruoli, salvataggio, cancellazione, distacco, policy utente): 20 controlli verdi,
rossi prima del fix quelli sulle vie di autopromozione. PHPStan livello 10 e Pint sui file toccati. Pest (`RoleAssignableByTest`) aggiornato e non
eseguito: l'ambiente di test punta a database veri.

#### Acceptance Criteria

- [x] `admin` e `user::admin` non assegnano `super-admin` ne' `negate-super-admin` dalle caselle.
- [x] Nessun non super-admin crea, rinomina o cancella quei due ruoli.
- [x] `user::admin` non stacca quei ruoli da un utente.
- [ ] Censimento in produzione di chi li ha.


<a id="0521-dal-login-sso-non-si-diventa-super-admin-a360d68f34"></a>

## Dal login SSO non si diventa super-admin

Fonte `stories/0521-dal-login-sso-non-si-diventa-super-admin.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-17
title: "Dal login SSO non si diventa super-admin"
type: story
status: review
date: 2026-12-16
module: User
issue: https://github.com/laraxot/module_quaeris_fila5/issues/84
related:
  - 0520-solo-un-super-admin-assegna-il-super-admin.story.md
  - issue-104-vie-di-creazione-permessi-chiuse.story.md
qmd: "SSO role_mapping super-admin SocialiteUser legame identita user::admin escalation"
~~~

</details>

#### Context and Problem Statement

Le policy di `SsoProvider` e `SocialiteUser` lasciano passare `user::admin` (#104). Restavano due vie per
diventare super-admin: scrivere `super-admin` in `role_mapping`, che il login assegnava senza filtri, e riscrivere
`user_id` di un legame identita'-account per entrare come un super-admin. Come chiuderle senza togliere a
`user::admin` la configurazione dei provider?

#### Decision Drivers

- Il super-admin lo assegna solo un super-admin (#104).
- La gestione dei provider a `user::admin` e' una scelta gia' presa, con un test che la fissa.
- Il confronto dei nomi ruolo lo fa il database, senza distinguere maiuscole e accenti.

#### Considered Options

- Riservare i provider al super-admin: ribalta la scelta sulla gestione dei provider.
- Guardia al salvataggio di `role_mapping`: va rifatta la normalizzazione dei nomi, e non copre righe gia' scritte.
- Filtro nel punto in cui il login legge i ruoli da assegnare.

#### Decision Outcome

Chosen option: "filtro al login", because e' un punto solo, vale per le righe gia' presenti e usa la stessa
query del confronto sui nomi.

- `SetDefaultRolesBySocialiteUserAction::existingRoles()`: passa da `Role::restrictAssignableBy(..., null)`, e
  anche l'ultimo ripiego usa quella porta. `super-admin` e `negate-super-admin` non escono mai dal login.
- `SocialiteUserPolicy::before()`: `create` e `update` del solo super-admin; vedere e scollegare restano.

##### Consequences

- Good, because la mappa dei ruoli e il claim dell'IdP non possono piu' creare un super-admin.
- Bad, because un super-admin non puo' piu' provvedere super-admin dalla mappa: li assegna a mano.
- Neutral, because chi ha gia' il ruolo lo conserva, e le righe di `sso_providers` e `socialite_users` vanno
  controllate in produzione.

##### Confirmation

Prova senza database: SQL di `existingRoles` con l'esclusione dei due nomi; `create` e `update` del legame negati
a `user::admin`, consentiti al super-admin. PHPStan livello 10 e Pint. Pest `SsoProviderPolicyTest` scritto e non
eseguito.

#### Acceptance Criteria

- [x] Nessuna mappa o claim SSO assegna `super-admin` o `negate-super-admin`.
- [x] `user::admin` non crea ne' riscrive un legame identita'-account.
- [ ] Controllo in produzione delle righe di `sso_providers` e `socialite_users` esistenti.


<a id="0522-contratti-resolve-duplicati-e832a71caf"></a>

## Togliere i contratti resolve duplicati delle Action Get

Fonte `stories/0522-contratti-resolve-duplicati.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Togliere i contratti resolve duplicati delle Action Get"
type: story
status: review
date: 2026-12-22
module: User
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../contracts/get-notifiable-email-action.md
qmd: "bmad story user contratti resolve duplicati GetNotifiableEmailAction shield"
~~~

</details>

#### Context and Problem Statement

Otto file `docs/architettura/contracts/resolve-*-action.md` descrivono classi già chiamate `Get*`. I docblock delle Action citano il contratto `get-*.md`. Il README dice ancora che il nome `resolve-*` è quello citato dal docblock. Quale file resta?

#### Decision Drivers

- Un contratto, un file, lo stesso nome della classe.
- Nessun PHP di User cita più `contracts/resolve-`.

#### Considered Options

- Lasciare i file storici.
- Cancellare i duplicati e correggere il README.

#### Decision Outcome

Chosen option: "cancellare i duplicati", because il docblock e la classe usano già `get-*`.

##### Consequences

- Good, because la ricerca del contratto trova un solo file.
- Neutral, because il testo del contratto vivo non cambia.

##### Confirmation

- `find laravel/Modules/User/docs/contracts -name 'resolve-*.md'` vuoto

#### Acceptance Criteria

- [x] Assenti gli otto contratti `resolve-*-action.md`
- [x] README contratti non presenta più quei file come nome citato dal docblock
- [x] Glossario User compilato
- [x] Sprint key aggiornata

#### Esito

- Rimossi gli otto contratti `resolve-*-action.md`. README contratti aggiornato.
- Glossario User compilato. I docblock delle Action citavano già `get-*-action.md`.


<a id="06-phpstan-cleanup-user-48640254b5"></a>

## [STORY] PHPStan cleanup modulo User

Fonte `stories/06-phpstan-cleanup-user.story.md` · stato done-with-blocker

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan cleanup modulo User (scopo prima dell'errore)"
type: story
status: done-with-blocker
priority: medium
created: 2026-10-06
module: User
~~~

</details>

Testo uguale o quasi a [STORY PHPStan cleanup modulo User](storie-aperte-0001-0275.md#0188-phpstan-cleanup-user-fc092db639). Originale: `git cat-file -p 006c3eba57bcf06702560157c14a8fe37cb3f129`.


<a id="10-scritture-dentro-accessor-nei-moduli-condivisi-c90e6f64eb"></a>

## Sei accessor nei moduli condivisi scrivono a database quando vengono letti

Fonte `stories/10-scritture-dentro-accessor-nei-moduli-condivisi.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sei accessor nei moduli condivisi scrivono a database quando vengono letti"
type: story
status: ready-for-dev
priority: P2
created: 2026-11-10
module: User
related:
  - "../../../Quaeris/docs/stories/4667-token-failure-silently-breaks-invite-chain.story.md"
tags: [bmad, eloquent, performance, moduli-condivisi]
~~~

</details>

Testo uguale o quasi a [Sei accessor nei moduli condivisi scrivono a database quando vengono letti](storie-aperte-0001-0275.md#0206-scritture-dentro-accessor-nei-moduli-condivisi-8680e59e0d). Originale: `git cat-file -p 0905cc48f216377614612132ba8d954b2dca767f`.


<a id="2.1.profile-contract-migration-45f057f617"></a>

## Story 2.1: User/Profile Contract Migration — User Module

Fonte `stories/2.1.profile-contract-migration.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Story 2.1: User/Profile Contract Migration — User Module](storie-aperte-0001-0275.md#0177-profile-contract-migration-c47ea1b799). Originale: `git cat-file -p 0a1ffca6505d71dbb4686ae3569643111cccd376`.


<a id="200-registro-accessi-la-stessa-query-in-quattro-copie-567171fcf7"></a>

## Registro accessi: la stessa query esisteva in quattro copie

Fonte `stories/200-registro-accessi-la-stessa-query-in-quattro-copie.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Registro accessi: la stessa query esisteva in quattro copie"
type: story
module: User
status: review
scope: module:User
created: 2026-12-15
updated: 2026-12-15
issue: https://github.com/laraxot/module_quaeris_fila5/issues/178
issues: [178, 165, 76]
requirements: [REQ-27]
related:
  - ../../../app/Actions/Activity/AuthenticationLogQueryAction.php
  - ../../../app/Actions/Activity/ScopeAuthenticationLogsToViewerAction.php
  - ../../../app/Listeners/LogoutListener.php
  - ../../../app/Listeners/OtherDeviceLogoutListener.php
  - ../../../tests/Unit/Filament/AuthenticationLogReadersAreScopedTest.php
  - ../../contracts/authentication-log-query-action.md
qmd: "AuthenticationLog registro accessi duplicazione Action namespace Activity Auth Authentication DRY guardia statica issue 178"
~~~

</details>

Issue: [#178](https://github.com/laraxot/module_quaeris_fila5/issues/178).

#### Context and Problem Statement

Il registro degli accessi e' il luogo dove, per REQ-27, deve valere la tracciabilita': chi entra
si registra, e chi legge il registro vede solo quello a cui ha diritto. Il lavoro di
[#165](https://github.com/laraxot/module_quaeris_fila5/issues/165) ha messo quella seconda meta'
in `ScopeAuthenticationLogsToViewerAction`.

Il difetto qui non e' una fuga di dati **oggi**: tutte le copie filtravano su un singolo
autenticabile, e nessuna leggeva piu' del dovuto. Il difetto e' che la regola aveva quattro
corpi. La prossima restrizione ne tocca uno, gli altri tre restano indietro, e nessuno lo
segnala. E' esattamente come e' nato
`Modules/Quaeris/app/Models/Policies/Concerns/ScopesToSurveyTenant.php`: la stessa catena di
appartenenza scritta tre volte aveva cominciato a divergere — una copia leggeva dalla relazione,
una dalla chiave.

#### Fatti verificati sul codice (2026-12-15)

Misure prese su `dev`, prima della correzione.

1. **Tre Action con lo stesso corpo**, stessa firma `execute(Model $authenticatable): Builder`,
   stesso `use QueueableAction`, differenti solo per nome, namespace e `@contract`:

   | file | chiamanti in `Modules/` |
   |---|---|
   | `app/Actions/Activity/AuthenticationLogQueryAction.php:26` | **nessuno** |
   | `app/Actions/Auth/GetAuthenticationLogQueryAction.php:28` | **nessuno** |
   | `app/Actions/Authentication/GetAuthenticationLogQueryForAuthenticatableAction.php:26` | `LogoutListener.php:107`, `OtherDeviceLogoutListener.php:38,82` |

   Cioe': l'unica delle tre in uso era quella col nome piu' lungo e nel namespace piu' isolato,
   e le due «naturali» erano codice morto che un contratto in `docs/contracts/` teneva in vita.

2. **La quarta copia stava dentro una sola classe.** In
   `ScopeAuthenticationLogsToViewerAction`, i metodi `execute()` (righe 27-66) e
   `executeForResource()` (righe 75-114) ripetevano la stessa regola parola per parola: lo
   stesso controllo su `super-admin`, lo stesso ciclo su `tenants()->with('users')->get()`, lo
   stesso `whereRaw('1 = 0')`. Qui la duplicazione **e'** di sicurezza: e' il filtro per gestore
   del registro, e restringerne uno solo dei due lascia aperta la risorsa Filament o i widget, a
   seconda di quale si dimentica.

#### Decisione

Resta `Actions/Activity/AuthenticationLogQueryAction`, come proponeva la issue: sta accanto a
`ScopeAuthenticationLogsToViewerAction`, l'altra Action che interroga lo stesso registro, e il
namespace `Activity` e' quello del registro.

**Non** si unificano con una classe base astratta: non sono tre varianti di una cosa, sono tre
copie della stessa cosa. Ne resta una.

I due ingressi pubblici di `ScopeAuthenticationLogsToViewerAction` restano due, perche' i
chiamanti partono da due punti diversi — un widget vuole una query nuova, una risorsa Filament ne
riceve una dal framework e puo' solo restringerla — ma la **regola** passa in un metodo privato
solo, `restrict()`.

#### Cosa e' stato fatto

- `LogoutListener.php:14,107` e `OtherDeviceLogoutListener.php:12,38,82` chiamano
  `AuthenticationLogQueryAction`.
- Cancellate `Actions/Auth/GetAuthenticationLogQueryAction.php`,
  `Actions/Authentication/GetAuthenticationLogQueryForAuthenticatableAction.php` e la cartella
  `Actions/Authentication/`, rimasta vuota.
- Cancellati i due contratti `docs/contracts/get-authentication-log-query-action.md` e
  `get-authentication-log-query-for-authenticatable-action.md`, e le loro righe in
  `docs/contracts/README.md` e `docs/contracts/index.md` (con la sezione «Registro accessi»,
  rimasta una intestazione di tabella senza righe). Un contratto che descrive una classe che non
  c'e' piu' e' la prossima cosa che qualcuno rimette in piedi.
- Aggiornati i due manuali che le nominavano (`manuals/manuale-admin.md:104`,
  `manuals/manuale-utente-frontoffice.md:122`) e la voce di
  `stories/audit-qualita.story.md:61` che le elencava fra il codice non referenziato.
- `ScopeAuthenticationLogsToViewerAction`: la regola in `restrict()`, gli identificativi
  visibili in `visibleUserIds()`. Comportamento invariato, compreso il caso «identificativo non
  utilizzabile» che continua a negare tutto.

#### Come si e' verificato

`Modules/User/tests/Unit/Filament/AuthenticationLogReadersAreScopedTest.php`, quattro casi:

- chi legge il registro passa dallo scope del visualizzatore;
- nessun lettore interroga il modello nudo;
- **nuovo**: `AuthenticationLog::query()` compare in `app/` solo nei due file che la possiedono;
- **nuovo**: quei due file esistono — senza questo caso la guardia qui sopra passerebbe anche
  cancellando l'unica Action rimasta.

Provato nei due sensi: con una quarta copia rimessa in `app/Actions/Auth/`, il terzo caso
fallisce nominando il file; tolta, tornano 4 passati.

#### Due trappole incontrate, scritte perche' non ricapitino

1. **`toContain()` prende piu' aghi, non un messaggio.** La guardia scritta per #165 diceva
   `expect($source)->toContain('ScopeAuthenticationLogsToViewerAction', $path.' non usa lo scope
   del visualizzatore')`: Pest cercava **anche** la spiegazione dentro il sorgente, e il test
   falliva per il motivo sbagliato. Per un messaggio si usa `expect($offenders)->toBe([], '...')`.
   E `->not->toContain('a','b')` nega che ci siano **entrambe**: passa con una sola presente, una
   asserzione per voce.
2. **Un controllo troppo letterale rompe quando il codice migliora.** In
   `tests/Unit/Actions/Activity/ScopeAuthenticationLogsToViewerActionTest.php:36`, il caso
   `USER-AUTHLOG-SCOPE-2` cercava `->execute(` in entrambi i chiamanti, ma la risorsa chiama
   `->executeForResource(`, che non contiene quella stringa. L'invariante vera e' «passano dalla
   stessa Action», non «chiamano lo stesso metodo».

#### Non fatto, e perche'

Le occorrenze in `docs/wiki/digests/overflow-history.md` e `docs/bmad/perfection-brainstorming.md`
restano: sono registri storici: dicono cosa c'era in un certo momento, e riscriverli
cancellerebbe proprio l'informazione per cui esistono.


<a id="assert-isinstanceof-usercontract-audit-21-2f985c41b9"></a>

## STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide

Fonte `stories/assert-isinstanceof-usercontract-audit-21.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-assert-isinstanceof-usercontract-audit-2026-09-21
slug: assert-isinstanceof-usercontract-audit-2026-09-21
title: "STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide"
description: "Modules\\User\\Models\\User e Modules\\Quaeris\\Models\\User sono sorelle (entrambe figlie di BaseUser), non genitore/figlio: instanceof/Assert contro il model concreto sbagliato e' sempre falso a runtime per l'auth model reale. Pattern ricorrente, gia' documentato in user-profile-volt-instanceof-wrong-user-class.md; oggi trovate altre occorrenze, una gia' corretta da sessione concorrente."
document_type: story
category: bmad
scope: module:User
status: review
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
created_at: '2026-09-21'
updated_at: '2026-09-21'
tags: [bmad, story, user, auth, contract, phpstan, cross-module, production-bug]
related:
  - ../../../laravel/Modules/User/app/Models/Traits/IsProfileTrait.php
  - ../../../laravel/Modules/User/app/Filament/Resources/UserResource/Pages/BaseEditUser.php
  - ../../../laravel/Modules/User/app/Filament/Resources/UserResource/Pages/EditUser.php
  - ../../../laravel/Modules/Cms/app/Http/Volt/VerifyComponent.php
  - ../../../laravel/Modules/Tenant/tests/Unit/TenantModelsTest.php
  - ../../../laravel/Modules/Xot/app/Contracts/UserContract.php
  - user-profile-volt-instanceof-wrong-user-class.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
~~~

</details>

Testo uguale o quasi a [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](storie-aperte-0001-0275.md#0197-assert-isinstanceof-usercontract-audit-1db6557047), [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](storie-aperte-0001-0275.md#0259-assert-isinstanceof-usercontract-audit-21-08762278cc). Originale: `git cat-file -p 1e1d8f6714cf6f6ac4e5ff1c13f2edf295de6458`.


<a id="assert-isinstanceof-usercontract-audit-c9e9c664a4"></a>

## STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide

Fonte `stories/assert-isinstanceof-usercontract-audit.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-assert-isinstanceof-usercontract-audit-2026-09-21
slug: assert-isinstanceof-usercontract-audit-2026-09-21
title: "STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide"
description: "Modules\\User\\Models\\User e Modules\\Quaeris\\Models\\User sono sorelle (entrambe figlie di BaseUser), non genitore/figlio: instanceof/Assert contro il model concreto sbagliato e' sempre falso a runtime per l'auth model reale. Pattern ricorrente, gia' documentato in user-profile-volt-instanceof-wrong-user-class.md; oggi trovate altre occorrenze, una gia' corretta da sessione concorrente."
document_type: story
category: bmad
scope: module:User
status: review
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
created_at: '2026-09-21'
updated_at: '2026-09-21'
tags: [bmad, story, user, auth, contract, phpstan, cross-module, production-bug]
related:
  - ../../../laravel/Modules/User/app/Models/Traits/IsProfileTrait.php
  - ../../../laravel/Modules/User/app/Filament/Resources/UserResource/Pages/BaseEditUser.php
  - ../../../laravel/Modules/User/app/Filament/Resources/UserResource/Pages/EditUser.php
  - ../../../laravel/Modules/Cms/app/Http/Volt/VerifyComponent.php
  - ../../../laravel/Modules/Tenant/tests/Unit/TenantModelsTest.php
  - ../../../laravel/Modules/Xot/app/Contracts/UserContract.php
  - user-profile-volt-instanceof-wrong-user-class.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
~~~

</details>

Testo uguale o quasi a [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](storie-aperte-0001-0275.md#0197-assert-isinstanceof-usercontract-audit-1db6557047), [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](storie-aperte-0001-0275.md#0259-assert-isinstanceof-usercontract-audit-21-08762278cc). Originale: `git cat-file -p 1e1d8f6714cf6f6ac4e5ff1c13f2edf295de6458`.


<a id="audit-qualita-44f15ee50e"></a>

## Story: audit qualita' del modulo User

Fonte `stories/audit-qualita.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit qualita' — modulo User"
type: story
module: User
status: review
created: 2026-11-19
updated: 2026-11-19
issues: ["https://github.com/laraxot/base_techplanner_fila5/issues/64"]
~~~

</details>

Testo uguale o quasi a [Story: audit qualita' del modulo User](storie-aperte-0001-0275.md#0228-audit-qualita-27045d6c32). Originale: `git cat-file -p 04fbdc1f3d3abcffd790f3e50cef607f38542dda`.

Righe presenti solo qui:


**Rimasto da fare (proposte)**

      `Actions/Shield/Resolve*ConfigurationAction`, `Datas/{UserContextData,CreateUserData,UpdateUserData}`,


<a id="auth-i18n-all-locales-07-06978499ea"></a>

## Pagine auth e segnalazioni in tutte le lingue (it, en, de, es)

Fonte `stories/auth-i18n-all-locales-07.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Pagine auth e segnalazioni in tutte le lingue (it, en, de, es)](storie-aperte-0001-0275.md#0209-auth-i18n-all-locales-07-98fac33c33). Originale: `git cat-file -p d7058e5ff0c01aa1811b515545292fff4f2799c3`.


<a id="auth-pages-i18n-en-de-es-98d40ca591"></a>

## Login e registrazione in inglese, tedesco e spagnolo

Fonte `stories/auth-pages-i18n-en-de-es-.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Auth Pages I18N En De Es .Story"
module: User
type: note
status: active
updated: '2026-11-23'
~~~

</details>

Testo uguale o quasi a [Login e registrazione in inglese, tedesco e spagnolo](storie-aperte-0001-0275.md#0210-auth-pages-i18n-en-de-es-75d9bb48d1). Originale: `git cat-file -p 7894e2deb56ac5443fa902ceb9d524508adf8c16`.


<a id="auth-pages-i18n-en-de-es-07-317d723db5"></a>

## Login e registrazione in inglese, tedesco e spagnolo

Fonte `stories/auth-pages-i18n-en-de-es-07.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Login e registrazione in inglese, tedesco e spagnolo](storie-aperte-0001-0275.md#0210-auth-pages-i18n-en-de-es-75d9bb48d1). Originale: `git cat-file -p b97e16ba967ba0caff02e64b10c5d26fae55b5d3`.


<a id="auth-pages-i18n-en-de-es-174bea88e8"></a>

## Login e registrazione in inglese, tedesco e spagnolo

Fonte `stories/auth-pages-i18n-en-de-es.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Login e registrazione in inglese, tedesco e spagnolo](storie-aperte-0001-0275.md#0210-auth-pages-i18n-en-de-es-75d9bb48d1). Originale: `git cat-file -p 1e69b243d8b94ed921d9606145bd332833491804`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/User/docs/wiki/argomenti/storie-aperte-2.md`.


<a id="auth-password-widgets-view-not-found-8d47eb0935"></a>

## [STORY] ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste

Fonte `stories/auth-password-widgets-view-not-found.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-2026-10-13-auth-password-widgets-view-not-found
slug: 2026-10-13-auth-password-widgets-view-not-found
title: "[STORY] ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste"
description: "PHPStan segnalava property.defaultValue su $view (view-string) nei due widget. Non era un falso positivo: la vista non esisteva e i widget sollevavano View not found. Tolto $view, blade portati al percorso convenzionale e corretti dove usavano una variabile inesistente."
type: story
document_type: story
category: bmad
status: review
priority: high
module: User
scope: module:User
created: '2026-10-13'
updated: '2026-10-13'
tags: [user, auth, widget, view, phpstan, view-string, pub_theme]
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues/18
  issue_status: "chiusa il 2026-05-27, stesso errore su LoginWidget"
related:
  - ./13.4.login-logout-widget-duplication.story.md
  - ./10.3.retire-auth-livewire-twins.story.md
  - ../auth-widgets-view-namespaces-widget-autenticazione-namespace.md
  - ../wiki/log.md
  - ../../../../../bashscripts/ai/wiki/rules/filament-template-as-dress.md
  - ../../../../../bashscripts/ai/wiki/rules/filament-auth-widgets-rule.md
  - ../../../../../bashscripts/ai/wiki/memories/feedback_no_protected_view_xot_basewizard.md
  - ../../../../../bashscripts/ai/wiki/rules/post-edit-quality-gate.md
  - ../../../../../docs/chat/user-auth-widgets-view-convention.md
~~~

</details>

Testo uguale o quasi a [STORY ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste](storie-aperte-0001-0275.md#0199-auth-password-widgets-view-not-found-b26831ebb7). Originale: `git cat-file -p e39e74a50f872c64b8fd38566ef464c469c34a4a`.


<a id="continuation-11-4dd870f819"></a>

## User Module — Continuation Task

Fonte `stories/continuation-11.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-continuation-user-module
title: "User Module — Table Audit and $model Property"
type: continuation
scope: module:User
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
~~~

</details>

#### Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

#### Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

#### Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`


<a id="issue-104-catalogo-permessi-dichiarato-d9305b0279"></a>

## Issue #104 — Catalogo dei permessi dichiarato e matrice ruolo-permesso

Fonte `stories/issue-104-catalogo-permessi-dichiarato.story.md` · stato blocked

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Catalogo dei permessi dichiarato e matrice ruolo-permesso"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
status: blocked
date: 2026-12-11
module: User
related:
  - https://github.com/laraxot/module_quaeris_fila5/issues/72
  - https://github.com/laraxot/module_quaeris_fila5/issues/120
~~~

</details>

Testo uguale o quasi a [Issue #104 — Catalogo dei permessi dichiarato e matrice ruolo-permesso](storie-aperte-0001-0275.md#0229-issue-104-catalogo-permessi-dichiarato-2803d03c89). Originale: `git cat-file -p 0f993416ebaeae074076a2e606282c83c9cf8686`.


<a id="issue-104-vie-di-creazione-permessi-chiuse-4eb25eae9b"></a>

## #104 — Minimo privilegio: catalogo permessi deterministico (2026-12-16)

Fonte `stories/issue-104-vie-di-creazione-permessi-chiuse.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-17
title: "Issue 104: vie di creazione dei permessi chiuse, catalogo deterministico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
status: in-progress
date: 2026-12-16
module: User
completion: 93%
~~~

</details>

Base: `laraxot/dev` 75ec814080, worktree swarm-104. Criteri gara art.6/8.1:
minimo privilegio e segregazione totale anche admin/API/export (segregazione
cross-gestore resta #72/#163; qui nessuna concessione nuova, quindi nessun
allargamento di accesso).

#### Analyst — stato misurato su dev

- Autocreazione gia' spenta di default: `HasSpatiePermission` nega e logga,
  creazione solo con `permission.auto_create_missing=true` (ADR User 0008).
- Catalogo dichiarato in `PermissionSeeder`, guardia drift verde sui nomi
  `hasPermissionToOrCreate` letterali.
- Buchi trovati misurando, non noti all'issue:
  1. `PermissionsSeeder` (plurale, non chiamato dall'orchestratore) ricreava
     `*_doctors` e il ruolo `moderator` con concessioni.
  2. `UserSeeder` creava un secondo catalogo (30 permessi tipo `manage users`,
     `impersonate users`) e ruoli `system-admin`/`moderator`/`user` con
     concessioni, fuori da ogni matrice.
  3. `UserMassSeeder` creava 14 permessi e ruoli `system-architect`,
     `data-analyst` (con `view-financial-data`), `billing-manager`,
     `integration-specialist` con concessioni.
  4. Controlli `hasPermissionTo()` semplici fuori dalle policy generate non
     erano nel catalogo: `create team` (HasTeams), `log.viewAny`
     (AuthorizeLogAccessAction), `log.view` (Xot LogPolicy). Senza riga nel
     catalogo: `PermissionDoesNotExist` per i non super-admin e permesso non
     assegnabile dall'editor dei ruoli.
  5. `customer.export-data` (#164) controllato via costante
     `CustomerPolicy::EXPORT_DATA_PERMISSION`: la guardia letterale era rossa
     su dev (174/175) e il nome non era nel catalogo, quindi non assegnabile.
  6. Debito misurato e non toccato: 674 nomi distinti con `hasPermissionTo()`
     semplice in `Modules/*/app`, 668 assenti dal seeder, quasi tutti policy
     generate dei moduli condivisi (Limesurvey 357, Xot 73, Geo 77, ...).
     Seminarli in blocco dichiarerebbe un catalogo mai deciso: resta decisione.

#### Dev — implementato

- Cancellato `PermissionsSeeder.php`.
- `UserSeeder`: rimossa `seedSystemRolesAndPermissions()` (restano i team).
- `UserMassSeeder`: rimossa `createAdvancedRolesAndPermissions()` (resta la
  massa dati). Nessuno dei due e' chiamato da `UserDatabaseSeeder`.
- `PermissionSeeder`: dichiarati `create team`, `log.view`, `log.viewAny`,
  `customer.export-data`. Seminarli non concede niente a nessuno.
- Guardia `Issue104PermissionCatalogDriftTest` estesa (6 casi):
  - risolve `self::COSTANTE` nella stessa classe come nome deterministico;
  - `hasPermissionTo()` semplice fuori da `Models/Policies/` deve stare nel
    catalogo (commenti rimossi via tokenizer: un docblock non e' un controllo);
  - i seeder creano permessi solo da `PermissionSeeder` e `RoleMatrixSeeder`
    (matrice Quaeris #120).

#### QA — verifiche eseguite davvero

- Pest drift: **6 passed** (11 assertions). Rosso provato: seeder temporaneo
  creatore di permessi fa fallire la guardia (poi rimosso).
- Pest collegati: RolesSeederTest 2 passed; SeedersWithoutConsoleTest 1 rosso
  **preesistente su dev** (il commento in `RolesSeeder.php` contiene la parola
  `moderator`, file non toccato qui, corsia #120).
- `php -l` sui 4 file toccati: OK. Pint: PASS 4 file. PHPStan (config repo,
  nessun `--level`): nessun errore sui 4 file.
- Non eseguiti: Pest pannello/DB, lancio seeder in produzione, matrice in
  produzione. Vendor via `cp -al`, `.env.testing` locale gitignored, scaffold
  `laravel/tests/Pest.php` locale rimosso prima del commit.

#### PM — completamento 70% (7/10)

Fatti: catalogo dichiarato; guardia drift (letterali+costanti+plain+seeder);
autocreazione spenta fail-closed; comando matrice sola lettura; `*_doctors`
rimossi ovunque; cataloghi duplicati con concessioni rimossi; controlli
plain/costante assegnabili.

Residui, con proprietario:
1. **Decisione ruoli capitolato** (responsabile offerta): gestore=
   `quaeris::admin`, rilevatore=`quaeris::operator` da confermare; lettore
   (solo viewAny/view/dashboard/xlsExport) da aggiungere a `role-matrix.php`;
   supervisore da definire (tocca benchmarking #80). Collegata a #120 (70%).
2. **Produzione** (chi ha accesso): `db:seed --class=PermissionSeeder`, poi
   `user:permission-matrix --csv` per allegato offerta e censimento bypass
   (`super-admin`, `{modulo}::admin` nominativi e ristretti).
3. **Catalogo policy generate**: decidere i 668 nomi o sostituire a ondate
   `hasPermissionToOrCreate` (207 occorrenze grep inclusi test) ora che il
   trait e' fail-closed e il catalogo esiste.

— Rat-Man 🐀

#### Secondo giro swarm 2026-12-16 (104b) — QA avversaria escalation

Base `laraxot/dev` 6703d4ca93, worktree swarm-104b. Buchi trovati attaccando le
vie di concessione rimaste, tutti provati rossi prima del fix:

1. **`PermissionPolicy` concedeva create/update/delete a ogni autenticato**
   (a differenza di `RolePolicy`, gia' chiusa): creare/rinominare/cancellare voci
   del catalogo fuori matrice, concedendo o togliendo accessi. Ora mutazioni
   negate; super-admin e `user::admin` passano da `XotBasePolicy::before()`.
2. **`EditRole::afterSave()` azzerava i permessi del ruolo a ogni salvataggio**
   (il `RoleForm` non ha campi permesso, sincronizzava l'insieme vuoto) e le
   chiavi form con `_` diventavano permessi creati con `firstOrCreate` fuori
   catalogo. Tolti creazione/sync da `EditRole`/`CreateRole`: i ruoli nascono
   senza permessi, le concessioni stanno in matrice/relazioni. Guardia drift
   stretta: in `app/` crea permessi solo `HasSpatiePermission` (con
   `auto_create_missing` acceso).
3. **`TeamPermissionPolicy` vuota**: metodi mancanti = Filament consente.
   Assegnazioni permessi di team ora negate fuori da super-admin/`user::admin`.
   Restano altre 11 policy vuote in User (profilo, tenant-user, oauth-client,
   ...): pannelli di modulo riservati a `{modulo}::admin`/super-admin, ma la
   chiusura sistematica e' decisione/matrice, non questo giro.

Verifica: Pest mirati 22 passati (79 asserzioni) + PoliciesTest/UserPolicyBehavior
21 passati; rosso provato su PermissionPolicy, TeamPermissionPolicy e guardia
drift. `php -l`, Pint e PHPStan puliti sui 10 file PHP toccati. Non rieseguiti i
test DB su MySQL condiviso (`PermissionTest`: duplicati da DB di test condiviso
tra swarm, non toccato da questo diff).

Completamento **78%**: vie di creazione/concessione fuori matrice chiuse anche
in UI/policy. Residui invariati: decisione ruoli capitolato (#120, matrice
15/16), produzione (seed + matrice CSV + censimento bypass), catalogo delle
~668 policy generate da decidere.

#### Terzo giro (2026-12-16, worktree swarm-120c, base `laraxot/dev` ff7f3022b6)

Chiusura sistematica delle policy vuote e della via di auto-assegnazione
ruoli, rossi provati prima del fix (`EmptyPoliciesFailClosedTest` 4 test,
guardie Job/Notify 2 test):

1. **11 policy vuote User chiuse** (`Authentication`, `Device`,
   `Notification`, `OauthClient`, `PasswordReset`, `Profile`,
   `ProfileTeam`, `SocialiteUser`, `TeamInvitation`, `TeamUser`,
   `TenantUser`): CRUD negati espliciti, passano solo super-admin e
   `user::admin` via `before()`. `RolePolicy`/`TeamPolicy` completate con
   `restore`/`forceDelete` negati. Guardia sulla forma: ogni policy
   concreta User dichiara le abilita' che Filament interroga.
2. **Stesso buco chiuso in Job e Notify**: 8 policy vuote Job, 10 Notify,
   `JobBasePolicy` con deny di massa/export, `restore`/`forceDelete` sulle
   policy Job non vuote. Ora nessuna policy concreta del monorepo manca di
   un metodo CRUD (misurato per riflessione su `Modules/*/app/Models/Policies`).
3. **Auto-assegnazione ruoli dal form utente**: il `CheckboxList roles` di
   `UserForm` non aveva guardia; un `quaeris::admin` che modifica se stesso
   (`update` su se stesso e' concesso, pannello admin aperto agli admin di
   modulo) poteva assegnarsi `super-admin`, aggirando
   `Role::mayAssignSuperAdmin` gia' applicata ad `AttachRoleAction`.
   Ora sezione ruoli visibile solo a chi amministra gli utenti
   (`Role::mayManageRoles`: `admin`/`user::admin`/super-admin), opzioni
   filtrate con `Role::restrictAssignableBy` e id rivalidati sul server.
4. Verificati senza buchi nuovi: wildcard permessi spenti
   (`enable_wildcard_permission=false`), assegnazioni ruolo in codice
   gia' guardate (toggle super-admin, Socialite, creazione utente gestore
   con whitelist), cache permessi Spatie con flush sulle vie di
   assegnazione del package.

Verifica: Pest mirati User 48 passati + 1 rosso preesistente non toccato
(`UserActionsAuthorizationTest` pretende `throw new AuthorizationException()`
nel sorgente, che ha `throw new AuthorizationException;`); guardie
Job/Notify verdi; Pint e PHPStan puliti sui file toccati.

Completamento **88%** (da 78%). Residui: produzione (seed catalogo,
matrice CSV, censimento bypass e permessi reali), decisione ruoli
capitolato con #120, e le abilita' di massa/export mancanti nelle policy
generate di 9 moduli (946 metodi mancanti misurati: Limesurvey 594, Geo
121, Cms 66, Gdpr 44, Lang/Media 33, Chart/Setting 22, Tenant 11) — li'
`deleteAny` e simili restano consentite da Filament a chi ha `viewAny`;
chiuderle richiede la decisione sul catalogo generato, non un altro deny
meccanico. Issue non chiudibile finche' produzione e catalogo generato
non sono decisi/verificati.

#### Quarto giro (2026-12-17, worktree swarm-120d, base `laraxot/dev` 77b1bfbf3f)

Chiusi i due residui codice dichiarati nel terzo giro, rossi provati prima
del fix (`PoliciesFailClosedGuardTest`, 3 test):

1. **Abilita' di massa/export delle policy generate**: misurate su dev
   86 policy concrete in nove moduli (Chart, Cms, Gdpr, Geo, Lang,
   Limesurvey, Media, Setting, Tenant) senza i 13 metodi che Filament
   interroga (946 di massa/relazioni + 172 di export): chi aveva `viewAny`
   poteva eliminare in blocco, collegare relazioni ed esportare senza
   guardia. Le nove policy base ora usano
   `DeniesUndeclaredFilamentAbilities` e negano `xlsExport`/`graduatoriaPdf`
   come `XotBasePolicy`/`QuaerisBasePolicy`/`JobBasePolicy`. Nessun accesso
   nuovo: il bypass `before()` esistente (super-admin ovunque, admin del
   modulo dove gia' dichiarato) resta; dove l'admin del modulo non aveva
   bypass dichiarato (Chart, Limesurvey, Setting) le abilita' mai dichiarate
   ora sono negate anche a lui — minimo privilegio, non una concessione da
   decidere. Guardia sulla forma estesa a **ogni policy concreta del
   monorepo**, cosi' una policy nuova incompleta fa fallire il test.
2. **Escalation indiretta via `negate-super-admin`**:
   `Role::restrictAssignableBy()` escludeva solo `super-admin`, ma chi
   amministra gli utenti (`admin`/`user::admin`) poteva assegnarsi
   `negate-super-admin` dal form utente o da AttachRole e invertirlo in
   `super-admin` con `toggleSuperAdmin()`, aggirando `mayAssignSuperAdmin()`.
   Ora entrambi i ruoli sono fuori dalle opzioni e dalla rivalidazione
   server per chi non e' super-admin (`Role::NEGATE_SUPER_ADMIN`).

Verifica: Pest Authorization Quaeris + Policies User + drift #104 + Job
93 passati, 0 rossi; Pint e PHPStan puliti sui file toccati. Nessuna leva
di produzione accesa, nessun seed eseguito.

Completamento **93%** (da 88%). Residui: produzione (seed catalogo,
matrice CSV, censimento bypass e permessi reali), decisione ruoli
capitolato con #120, e decisione sul catalogo dei permessi controllati
dalle policy generate (nomi `hasPermissionTo` fuori catalogo: negano
fail-closed, seminarli in blocco resta una decisione). Issue non
chiudibile finche' produzione e catalogo generato non sono
decisi/verificati.


<a id="issue-110-account-access-enforcement-1db8f816cb"></a>

## Issue #110 — enforcement accesso account

Fonte `stories/issue-110-account-access-enforcement.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
title: "Issue #110 — enforcement accesso account"
type: story
bmad_phase: build
status: review
issue: https://github.com/laraxot/module_quaeris_fila5/issues/110
~~~

</details>

Testo uguale o quasi a [Issue #110 — enforcement accesso account](storie-aperte-0001-0275.md#0268-issue-110-account-access-enforcement-c9b7d37040). Originale: `git cat-file -p 3039eabc05bda012d114daef09423204b862e503`.


<a id="issue-117-impianto-2fa-unico-93bf5a024f"></a>

## Issue #117 — Un solo impianto 2FA: Filament nativo, contratti morti rimossi

Fonte `stories/issue-117-impianto-2fa-unico.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Un solo impianto 2FA: Filament nativo, contratti morti rimossi"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/117
status: review
date: 2026-12-11
module: User
related:
  - https://github.com/laraxot/module_quaeris_fila5/issues/71
  - https://github.com/laraxot/module_quaeris_fila5/issues/118
~~~

</details>

Testo uguale o quasi a [Issue #117 — Un solo impianto 2FA: Filament nativo, contratti morti rimossi](storie-aperte-0001-0275.md#0231-issue-117-impianto-2fa-unico-2f4677f513). Originale: `git cat-file -p d2277b7894a1ec8de1fd7918209a978a2c099102`.


<a id="issue-121-sso-provider-table-b458639dbd"></a>

## Story — Un solo punto che legge `sso_providers` (REQ-03)

Fonte `stories/issue-121-sso-provider-table.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
title: "Issue #121 — sso_providers letto nel flusso di accesso: precedenza tabella, semantica provider e migrazioni duplicate"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/121
status: in-progress
updated: 2026-12-16
date: 2026-12-11
owner: User
~~~

</details>

#### Contesto

REQ-03: SSO con domini e mappa gruppi→ruoli configurabili per gestore. Stato verificato il
2026-12-11 nel modulo User:

- `GetDomainAllowListAction` unisce `config('socialite.domain_allowlist')` e le
  `domain_whitelist` dei provider attivi in tabella (lookup per `name` **o** `type`).
  `IsUserAllowedAction` ammette tutti quando la lista risultante è vuota.
- `SetDefaultRolesBySocialiteUserAction` prova prima la configurazione legacy
  `services.<provider>.email_domains.*` (chiave assente nel progetto: sempre vuota), poi la
  tabella (`role_mapping` per dominio email, chiavi `*`/`default`, oppure elenco semplice),
  infine il ruolo minimo documentato `user` (`user.default_sso_role`, chiave assente →
  default nel codice). Confronto esatto sui nomi ruolo, mai `LIKE`.
- `SsoProvider::mapRoles()` (gruppi SAML/OIDC → ruoli) esiste ma **non ha chiamanti**:
  i claim `groups`/`roles` dell'IdP non vengono ancora consumati.
- Esistono **due** migrazioni `create_sso_providers_table`
  (`2025_10_15_153835` e `2026_12_03_000001`) e due Resource Filament duplicate per lo
  stesso modello (`SsoProviderResource` in `Resources/` e in
  `Clusters/Socialite/Resources/`).

#### Decisione

Proposta da approvare (nessun comportamento modificato in questa ondata):

1. **Tabella prima, config dopo**: invertire le due prove in
   `SetDefaultRolesBySocialiteUserAction`; la chiave `email_domains` resta fallback legacy
   finché non si decide di rimuoverla (richiede SiteReliability: verificare che nessun
   ambiente la popoli davvero).
2. **Lookup per `name` soltanto**: `type` (`oauth|oidc|saml`) è una categoria, non
   un'identità; agganciare un provider per categoria può legare l'utente al provider
   sbagliato. Il provider con cui l'utente è arrivato deve essere risolto per nome.
3. **Claim**: cablare `mapRoles()` leggendo i gruppi dal claim standard del provider
   (`groups` OIDC / `roles` SAML) prima della mappa per dominio; semantica per tipo da
   confermare con un IdP reale (runtime non verificabile in repo).
4. **Model:** se la `domain_whitelist` è presente e il dominio non è ammesso, nessun ruolo
   (nemmeno il minimo): il rifiuto deve avvenire in `IsUserAllowedAction`, e il fallback
   `user` non deve scavallare una whitelist esplicita.

Risoluzione duplicati (passo git, centrale): tenere
`2025_10_15_153835_create_sso_providers_table.php`, rimuovere la
`2026_12_03_000001` solo dopo aver verificato quale delle due è effettivamente migrata
negli ambienti; eliminare una delle due `SsoProviderResource` dopo verifica di quale
albero è registrato nel pannello.

#### Implementazione

- Nessuna modifica applicativa in questa ondata (precedenza e claim sono decisioni).
- Test aggiunti:
  `laravel/Modules/User/tests/Feature/Actions/Socialite/Issue121SsoProviderTableTest.php`
  — allowlist = config ∪ whitelist di tabella del provider; dominio fuori whitelist
  respinto; dominio dentro ammesso; ruolo da `role_mapping` per dominio email; ruolo
  minimo `user` quando la mappa non copre il gruppo.
- Il cambio di precedenza esatto da applicare in centrale è riportato in
  «Verifica», passo 2.

#### Verifica (integrazione centrale)

1. Eseguire il test nuovo e quello esistente con DB di test usa-e-getta (da `laravel/`):
   `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Feature/Actions/Socialite/`
2. Applicare l'inversione di precedenza (tabella prima della config legacy) in
   `SetDefaultRolesBySocialiteUserAction::execute()` e restringere il lookup al solo
   `name`; rigirare i test al passo 1.
3. Verificare in git quale migrazione `sso_providers` è migrata negli ambienti reali;
   rimuovere l'altra e una delle due `SsoProviderResource` duplicate.
4. Prova runtime con un IdP di prova (OAuth/OIDC): gruppo mappato → ruolo atteso;
   gruppo non mappato → ruolo minimo; dominio fuori whitelist → login rifiutato.
   Senza questa prova l'issue resta parziale.

#### Esito swarm 2026-12-16 (worktree swarm-121, base `laraxot/dev`)

Applicati i passi 1, 2 e 4 della Decisione, che erano descritti e mai eseguiti:

- **Tabella prima, legacy dopo** in `SetDefaultRolesBySocialiteUserAction`: la mappa del
  gestore vince su `services.<provider>.email_domains.*`, che resta solo ripiego per gli
  host che la popolano (rimuovere le classi pubbliche resta decisione del proprietario,
  story 180).
- **Lookup per solo `name`** in `SetDefaultRolesBySocialiteUserAction` e
  `GetDomainAllowListAction`: `type` (saml/oidc/oauth) non aggancia piu' il provider di
  un altro gestore. Il form della Resource dice ora che `name` deve essere la chiave del
  provider Socialite.
- **Whitelist esplicita che esclude il dominio = nessun ruolo**, nemmeno il minimo
  `socialite.default_role` e nemmeno dal legacy.
- Test nuovi `ISSUE-121-SSO-TABLE-6/7/8` in `Issue121SsoProviderTableTest`.

Non fatto, con motivo: cancellazione della `SsoProviderResource` in radice (ritirata con
`canAccess()` falso; cancellazione dopo grazia, ADR superficie condivisa); rimozione di
`email_domains` e delle sue classi (decisione proprietario modulo User); migrazioni
duplicate `sso_providers` (serve sapere quale e' migrata negli ambienti); claim
gruppi IdP `mapRoles()` e prova runtime con IdP reale (#84, esterno).

#### Esito secondo giro swarm 2026-12-16 (worktree swarm-121b, base `laraxot/dev`)

Gap chiudibili senza IdP reale e senza rompere contratti documentati:

- **Email malformata fail-closed ovunque**: un'email senza `@` uguale a una
  voce di allowlist passava `IsUserAllowedAction` (`afterLast('@')` la
  restituiva intera) e `SsoProvider::isAllowedDomain()` con whitelist vuota
  ammetteva qualsiasi stringa. Ora `SsoProvider::emailDomain()` e' l'unica
  normalizzazione (trim, minuscolo, punto finale, `@` iniziale nelle voci):
  cancello, whitelist di tabella e config decidono uguale; malformata =
  rifiuto e nessun ruolo, nemmeno il minimo.
- **Allowlist vuota fail-closed opt-in**: il contratto storico del modulo
  condiviso (vuota = filtro spento) resta il default; con
  `socialite.require_domain_allowlist` (env
  `SOCIALITE_REQUIRE_DOMAIN_ALLOWLIST` nel progetto) la lista vuota rifiuta
  login e ruoli, anche se la tabella e' irraggiungibile. Da accendere quando
  il gestore ha concordato i domini e la riga `sso_providers` e' valorizzata:
  accenderlo di default chiuderebbe un SSO in uso senza whitelist.
- **Claim gruppi IdP cablati**: `SetDefaultRolesBySocialiteUserAction` legge
  `groups`/`roles` dai claim grezzi (anche namespace Auth0
  `https://host/groups`) e applica `SsoProvider::mapRoles()` con confronto
  esatto prima della mappa per dominio; gruppi assenti/non mappati ricadono
  su dominio e poi ruolo minimo (#84 fail-to-minimum). Chiavi di
  `role_mapping`: nomi di gruppo oppure domini/`*`/`default`, mai un dominio
  riusato come nome di gruppo. Resta la prova con IdP reale (#84).
- **Migrazioni duplicate armonizzate, non cancellate**: nuova migrazione
  additiva `2026_12_16_000001_harmonize_sso_providers_table` allarga a `text`
  `client_secret`/`metadata_url`/`scopes` se creati `string` dalla
  2025_10_15 (il segreto cifrato supera 255) e aggiunge colonne mancanti.
  Nel DB di test entrambe le create risultano `Ran` e le colonne sono `text`
  dopo l'armonizzazione. Cancellare una create resta vietato finche' non si
  sa quale e' migrata in produzione.
- **Form canonico**: `name` con validazione `unique` (e' unico globale,
  nessun `tenant_id`: due gestori sullo stesso provider Socialite condividono
  una riga e whitelist/mappa devono coprirli entrambi) e `client_secret`
  `maxLength(4096)` invece di 255.
- **Whitelist `*` esplicita** = tutti i domini, in cancello e modello;
  nessun wildcard di sottodominio.

Non fatto, con motivo: rimozione `services.<provider>.email_domains` e delle
classi legacy (superficie pubblica del modulo condiviso, decisione
proprietario, story 180; nel progetto la chiave e' assente e il ramo e' solo
ripiego dopo la tabella); cancellazione Resource duplicata in radice
(ritirata `canAccess()` falso, grazia ADR superficie condivisa); `tenant_id`
sul provider (il callback non ha contesto tenant da cui scopare il lookup:
aggiungere la colonna senza semantica sarebbe schema morto, la collisione
resta mitigata da unique globale + validazione form); accensione
`require_domain_allowlist` in produzione e prova IdP reale (esterni, #84).


<a id="issue-122-sso-callback-tema-attivo-7aeab9d79e"></a>

## Story — Ritorno da SSO nel tema attivo (REQ-03)

Fonte `stories/issue-122-sso-callback-tema-attivo.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Issue #122 — Ritorno da SSO: pagina Folio nel tema attivo"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/122"
status: "in-progress"
date: 2026-12-11
~~~

</details>

#### Contesto

REQ-03 chiede la capacità SSO concordata col gestore, dimostrabile almeno su un tenant di
prova. Misurato il 2026-12-02: partenza presente (`oauth.redirect`), ritorno assente —
nessuna pagina callback nel tema attivo (`Zero`), `ProcessCallbackAction` senza porta
d'ingresso, controller sostituito rientrato nel repo, provider `auth0` offerto in config
ma non ammesso dalla rotta.

#### Decisione

- Il ritorno è una **pagina Folio+Volt** del tema attivo
  (`pages/auth/login/[provider]/callback.blade.php`), non una rotta a controller: la
  policy e la logica restano nel modulo User (`ProcessCallbackAction`), il tema fornisce
  solo l'ingresso HTTP (DCP-360; nessun `ProcessCallbackController`).
- Provider ammessi: `google|microsoft|github|auth0`, allineati in rotta, config
  socialite e whitelist della pagina (auth0 lasciato in offerta perché il driver
  `socialiteproviders/auth0` è nel `composer.json` del modulo).
- **SAML: nessuna integrazione** (nessun pacchetto nel lock). Resta adeguabilità su
  richiesta del gestore, dichiarato così in offerta — non raccontato come presente.

#### Implementazione

Verifica puntuale 2026-12-11:

- La pagina esiste: `laravel/Themes/Zero/resources/views/pages/auth/login/[provider]/callback.blade.php`
  (componente Volt anonimo, `name('oauth.callback')`, whitelist provider con auth0,
  `mount()` → `ProcessCallbackAction()->execute($lang, $provider)` → redirect).
  `php -l` OK.
- `Modules/User/app/Http/Controllers/Socialite/` contiene solo
  `RedirectToProviderController.php`: nessun controller di callback.
- Rotta partenza: `Modules/User/routes/socialite.php` vincola `{provider}` a
  `google|microsoft|github|auth0`; config `Modules/User/config/socialite.php:31` elenca
  `auth0`. Provider allineati su tre punti.
- Prove esistenti (da confermare in centrale, non eseguite qui):
  `OauthCallbackFolioPageTest` (pagina Folio non controller; `route('oauth.callback')`
  risolve in it/en/de/es; redirect 302 reale; lingua consumata dall'Action),
  `OauthLocalizedLoginFlowTest`, `OauthProviderNotConfiguredTest`.
- Runbook di prova end-to-end (tenant Microsoft Entra ID) e decisione SAML:
  `Modules/User/docs/sso-callback-evidenza.md` (deliverable di questo batch).

#### Verifica

- `php -l` sulla pagina callback (OK, eseguito).
- Integrazione centrale: lanciare i test Socialite del modulo User e registrare la prova
  end-to-end con un tenant Entra ID di prova secondo il runbook nel deliverable.
  Fino a quella prova l'issue non è chiudibile: REQ-03 resta «parziale, adeguabilità»,
  con base solida (partenza + ritorno + logica) ma senza dimostrazione su IdP reale.

#### Aggiornamento 2026-12-16 — ritorno fail-safe, senza esporre dati

Rimisurato su `dev` (`fc1e1aee6a`): la pagina Folio nel tema attivo `Zero` c'e',
ma la baseline era rossa (1 failed, 3 passed in `OauthCallbackFolioPageTest`):
`ProcessCallbackController` era rientrato nel repo, duplicando la logica del
callback in una versione piu' debole — in particolare chiamava
`IsUserAllowedAction` **senza provider**, cioe' con l'unione delle whitelist di
tutti i provider, aggirando il vincolo per-provider di #121. Inoltre il ritorno
non era fail-safe: `RetrieveOauthUserAction` assorbiva solo
`InvalidStateException`, quindi consenso negato con stato valido, `code`
scaduto o token endpoint che rifiuta diventavano un 500; un'email assente
faceva scattare un `Assert` (altro 500); in fondo a `RetrieveOauthUserAction`
c'era un dump di esempio con email, `sub` e frammenti di token reali.

Fatto in questo giro:

- Controller legacy rimosso: una sola porta, la pagina Folio del tema attivo,
  una sola logica (`ProcessCallbackAction`, con provider: #121 rispettato).
- `RetrieveOauthUserAction`: ogni fallimento dello scambio OAuth torna `null`
  (login generico `auth.login-failed`); nei log solo provider e classe
  dell'eccezione, mai messaggio/`error_description`/`code`/token. Dump con
  dati reali rimosso dal file.
- `ProcessCallbackAction`: email assente, o `email_verified` esplicitamente
  `false` dal provider, = stesso esito generico (niente enumerazione, niente
  aggancio all'account locale per email non verificata). Claim assente non
  blocca: con Entra ID la fiducia e' nel tenant concordato (#84).
- `IsUserAllowedAction`: email assente = `false` (fail-closed), confronto
  domini stretto.
- Pagina callback del tema `Zero`: un guasto inatteso a valle torna al login
  generico invece di un 500 con dettagli; `ProviderNotConfigured` mantiene la
  sua resa (guida in debug, gentile in produzione). Nessuna sessione
  autenticata a meta'; il login SSO riuscito continua a non marcare la
  sessione MFA-verificata (#84).
- Test nuovi `OauthCallbackFailSafeTest` (6): dettaglio IdP mai riflesso,
  scambio token fallito senza leak in pagina/sessione/log, guasto a valle
  senza 500, email assente, email dichiarata non verificata, `null` + log
  pulito su fallimento provider.

Verifiche eseguite davvero su PC zorin (vendor `cp -al`, `.env` gitignored):
`php -l` pulito sui 5 file PHP/blade toccati; Pest mirato **34 passed (89
assertions)** — fail-safe nuovi, pagina callback, MFA #84
(`SsoLoginDoesNotMarkMfaVerifiedTest`), tabella provider #121 e domini/ruoli;
cartella Socialite allargata 114 passed, 5 failed **preesistenti** (stessi 5
su baseline pulita via stash: `OauthLocalizedLoginFlowTest`, pulsante Google
in pagina login e callback de/es non montate), 8 skipped, 3 risky, 1 todo;
PHPStan `[OK] No errors` sui 4 file PHP; Pint PASS sui 5 file.
Resta esterno: prova end-to-end con tenant Microsoft Entra ID reale
(credenziali/tenant fuori repo) e decisione SAML (adeguabilita' su richiesta
scritta del gestore, come da #84). Completamento stimato: **85%** (codice del
ritorno completo e provato con IdP simulato; manca la prova su IdP reale).

#### Aggiornamento 2026-12-16 sera — QA avversaria e verifica proposta 100%

Verifica della proposta di chiusura al 100% (giro 5): pagina Folio nel tema
`Zero`, nessun controller, provider allineati e fail-safe confermati sul
codice. Il criterio che mancava — eseguire `OauthCallbackFolioPageTest`
(risoluzione `route('oauth.callback')` nelle lingue del tenant e 302 senza
`code`) — e' stato eseguito davvero: verde. La decisione SAML su richiesta
scritta e' nell'ADR 0020 del modulo User. La prova end-to-end con tenant
Entra reale resta fuori dal codice: la proposta la diceva tracciata su #106,
ma nel repo modulo #106 non esiste; il tracciamento reale e' #84 (aperto,
"provarlo con un tenant di prova"). Quindi: criteri di pagina/codice di
questa issue al 100%, issue nel complesso **90%** finche' la prova su IdP
reale non e' evidenza; chiudibile solo se il coordinatore accetta che quel
residuo viva su #84.

QA avversaria (open redirect / session fixation), rosso poi verde:

- `LoginUserAction` seguiva `url.intended` di sessione senza validarlo al
  consumo: un valore avvelenato (`https://evil.example`, `//evil.example`,
  `/\evil.example`, userinfo, tab) diventava open redirect dopo il login
  SSO. Ora vale solo percorso interno o stesso host http(s) senza userinfo,
  backslash o controlli; il resto torna a `/`.
- Id di sessione rigenerato esplicitamente al login SSO (fixation): test
  che lo blocca, anche se il guard gia' migrava la sessione.
- Test nuovi `OauthCallbackAdversarialTest` (7): 5 intended avvelenati
  rifiutati, intended interno ancora seguito, id sessione cambiato.
  Rosso iniziale del giro (con #193): 10 failed, 2 passed. Verde mirato
  complessivo 33 passed; PHPStan e Pint puliti sui file toccati. Cartella
  Socialite + AuthFlowRedirects: 79 passed, 7 failed identici in baseline
  pulita via stash (de/es e alert login preesistenti, 4 AuthFlow da DB di
  test locale incompleto), 8 skipped.


<a id="issue-165-registro-accessi-qa-avversaria-terzo-giro-47cd3f4cb0"></a>

## Issue #165 — registro accessi, QA avversaria terzo giro

Fonte `stories/issue-165-registro-accessi-qa-avversaria-terzo-giro.story.md`

REQ-27 (laraxot/module_quaeris_fila5#165). Stato di partenza 90%: retention
invalida non diventa un giorno, prune schedulato, letture per gestore.
Residui esterni invariati: retention da concordare con Viveracqua (oggi 365
giorni dichiarati), dichiarazione in offerta sulla visibilita' del
super-admin, prova del prune in produzione, censimento super-admin.

#### Buchi trovati sul codice (test negativi prima del fix, rosso → verde)

- **Retention stringa/float/bool**: `AuthenticationLog::prunable()` leggeva
  con `config()->integer()`, che lancia su tipi non interi: da una cache
  config vecchia o da un override il prune schedulato crashava invece di
  non cancellare, e `config/retention.php` con lo stesso pattern impediva
  il boot. Ora valore grezzo validato: solo intero in [1, 36500] cancella,
  altrimenti `prunable()` seleziona zero righe e la config ricade sui 365.
  Il tetto tecnico (100 anni) vale anche per `LOG_RETENTION_DAYS`: un intero
  enorme produceva una soglia con anno negativo che il database non
  confronta, cioe' retention infinita in silenzio.
- **Data misurata**: il prune guardava `created_at`. Una riga con accesso
  vecchio ma scritta/importata oggi, o con `created_at` nullo, restava per
  sempre oltre la retention dichiarata. Ora `COALESCE(login_at, created_at)`:
  il logout senza `login_at` usa `created_at`; senza nessuna data la riga
  resta (eta' ignota, la cancellazione non si annulla).
- **Identificativo inutilizzabile**: un visualizzatore con id vuoto/zero
  finiva in `whereIn([''])` e su MySQL la stringa vuota si confronta come 0,
  leggendo le righe orfane `authenticatable_id = 0`. Stessa forma in
  `AuthenticationLogQueryAction`: chiave nulla diventava `whereNull(...)`.
  Ora id vuoto/zero/negativo/soli spazi = nessuna riga, in entrambe.
- **PII nei log applicativi**: `LogoutListener` loggava
  `$e->getMessage()` e il trace; il messaggio di una QueryException contiene
  i bindings interpolati (IP, user agent), copiandoli fuori dal registro
  ristretto per gestore e fuori dalla sua retention, vanificando il
  mascheramento #49 a valle. Ora nei log va solo la classe dell'eccezione,
  con guardia statica sui listener del registro.

IP e user agent restano colonne del registro (e' la tracciabilita' REQ-27),
leggibili solo nello scope per gestore e cancellati dalla retention: non
vengono scritti in chiaro in nessun log applicativo.

#### Verifiche

Pest mirati eseguiti nel worktree: feature #165 (statistiche/prune/audit +
visibilita' per gestore), guardia lettori, knob retention, contratto scope.
php -l sui file toccati.

#### Percentuale proposta

90% → 92%: lato codice i criteri sono soddisfatti e i buchi avversari sopra
sono chiusi con test; il resto non e' codice (retention concordata,
dichiarazione offerta, prova produzione). Non chiudibile da qui.


<a id="issue-84-sso-role-mapping-domain-6b90c582c0"></a>

## Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)

Fonte `stories/issue-84-sso-role-mapping-domain.story.md` · stato decision-needed

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-15
title: "Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/84
status: decision-needed
date: 2026-12-11
owner_module: User
classification: decision-needed
~~~

</details>

#### Contesto

REQ-03: SSO «ove tecnicamente previsto» dai sistemi del gestore — clausola condizionata,
serve la capacita'. Lo stato in issue diceva `role_mapping`/`domain_whitelist` mai letti;
oggi (verificato 2026-12-11) **sono consumati** in `SetDefaultRolesBySocialiteUserAction`
(#121), con confronto esatto e ruolo minimo di ripiego.

#### Decisione

Nessun nuovo pacchetto SAML e nessuna lettura di claim IdP inventata: nome claim gruppi,
issuer/audience e composizione con MFA sono decisioni col gestore (discussione #106).
Si fissa con test il contratto puro del modello e si documenta il perimetro aperto.

#### Implementazione

- `Modules/User/tests/Unit/Models/Issue84SsoProviderTest.php` (nuovo): whitelist lista/
  KeyValue/vuota, email senza `@`, mapRoles esatta — puri, senza DB.
- `Modules/User/docs/dominio/sso/decision-84-sso.md` (nuovo): stato verificato, cinque punti
  aperti (claim gruppi, protocollo per gestore, iss/aud, binding singolo gestore, MFA),
  condizione di completamento per-gestore.

#### Verifica (integrazione centrale)

1. `php -l` sul test (gia' fatto in sessione swarm).
2. `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/Models/Issue84SsoProviderTest.php`
3. Suite Socialite esistente senza regressioni.
4. Runtime IdP: solo con tenant di prova di un gestore (esterno).

#### Aggiornamento 2026-12-15 (riapertura post audit chiusure 2026-12-14)

Il commento di riapertura diceva: il codice dei rami `claude/quaeris-*` non era su `dev`.
Verificato: il commit `721587b3f9` (`claude/quaeris-issues-random`, «whitelist SSO per
provider e vincolo di un solo gestore a richiesta, SAML bloccato») esiste nel repo locale
ma non e' mergiato. Portato su `dev` il minimo di quel design, adattato allo stato HEAD:

- **Whitelist per provider**: gia' presente su `dev` in forma equivalente (#121:
  `GetDomainAllowListAction::execute($provider)` filtra per `name`/`type` e
  `ProcessCallbackAction` passa il provider). Non riportata la variante del ramo
  (`soleProviderWithWhitelist`): sul suo base l'elenco era l'unione di tutti i provider,
  su `dev` no. Resta l'ambiguità di due provider attivi con lo stesso `type` (unione),
  gia' nota in story 180.
- **Vincolo singolo gestore**: `LoginUserAction::violatesSingleTenant()` dietro
  `UserConfigData::$sso_require_single_tenant` (default `false`, Toggle in SettingPage,
  `super-admin` esente). Test: `LoginUserSingleTenantTest` (puro, senza DB) +
  asserzioni aggiunte in `UserConfigDataTest`.
- **SAML**: nessun pacchetto aggiunto (nessuna nuova dipendenza; clausola REQ-03
  condizionata, nessun gestore lo ha richiesto). Resta bloccato-esterno.
- **SSO + MFA**: verificato su `dev` che nessuna esenzione esiste
  (`EnsureMultiFactorChallengePassedMiddleware`, Xot ADR 0049, chiede il codice locale
  anche dopo login SSO): oggi doppia sfida. La composizione definitiva resta la
  discussione #106.

Residuo invariato: prova con tenant reale di un gestore, accensione della chiave per
quel gestore, decisione #106 (protocollo, claim gruppi, iss/aud, MFA).


<a id="login-page-it-translations-fix-07-32dd03c966"></a>

## Login FO /it/auth/login: traduzioni mancanti e copy errato

Fonte `stories/login-page-it-translations-fix-07.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Login FO /it/auth/login: traduzioni mancanti e copy errato](storie-aperte-0001-0275.md#0215-login-page-it-translations-fix-07-a6ab1aaeb2). Originale: `git cat-file -p 48502094c8b331d2beee6ec34e7a009699e05692`.


<a id="login-unknown-database-fixcity-user-07-02cb17ba6b"></a>

## Login FO: Unknown database 'fixcity_user'

Fonte `stories/login-unknown-database-fixcity-user-07.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Login FO: Unknown database 'fixcity_user'](storie-aperte-0001-0275.md#0216-login-unknown-database-fixcity-user-07-f24b36dd81). Originale: `git cat-file -p db850e401cebea5287bb1b2568b2967788d84cbf`.


<a id="logout-post-localized-route-07-caa7d53107"></a>

## Logout: POST /{lang}/auth/logout rispondeva 405

Fonte `stories/logout-post-localized-route-07.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Logout: POST /{lang}/auth/logout rispondeva 405](storie-aperte-0001-0275.md#0217-logout-post-localized-route-07-44f61f3a6c). Originale: `git cat-file -p 64e255f3f4164e74e9aa08a81a2fa7b2f6ba7f55`.


<a id="oauth-access-token-permission-self-heal-21-b99b6414a4"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/oauth-access-token-permission-self-heal-21.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d), [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0218-oauth-access-token-permission-self-heal-21-19127b161f). Originale: `git cat-file -p 600d6ef63864e78346c66464d00d83666325df9e`.


<a id="oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-6007e8c687"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d). Originale: `git cat-file -p 7bb625a0473f3797293b2a499f5ae08a83493eaa`.


<a id="oauth-access-token-permission-self-heal-81fc2f0380"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/oauth-access-token-permission-self-heal.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d), [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](storie-aperte-0001-0275.md#0218-oauth-access-token-permission-self-heal-21-19127b161f). Originale: `git cat-file -p d699d72078b85b5d486d9f4b6119fae8129f670e`.

Righe presenti solo qui:


**Follow-up non risolti in questo task (fuori scope, flaggati)**

   `Modules/User/docs/stories/cache-store-env-var-test-infra.story.md`.


<a id="phpstan-merge-bootstrap-687b72558e"></a>

## User: PHP merge-marker bootstrap

Fonte `stories/phpstan-merge-bootstrap.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "User: PHP merge-marker bootstrap (app/tests/lang/migrations)"
type: story
module: User
slug: phpstan-merge-bootstrap
status: in_progress
priority: high
repository: "git@github.com:provtv/module_user_fila5.git"
owned_scope:
  - "laravel/Modules/User/**/*.php"
supersedes:
  - "./resolve-conflict-markers-user-app-tests.story.md"
  - "./resolve-conflict-markers-user-lang.story.md"
related:
  - "./docs-merge-conflict-markers-cleanup.story.md"
  - "./user-nested-conflict-marker-cleanup.story.md"
  - "./phpstan-zero-errors-user.story.md"
~~~

</details>

Testo uguale o quasi a [User: PHP merge-marker bootstrap](storie-aperte-0001-0275.md#0235-phpstan-merge-bootstrap-80ee5a4ea1), [User: PHP merge-marker bootstrap](storie-aperte-0001-0275.md#0270-phpstan-merge-bootstrap-b251237e8e). Originale: `git cat-file -p b50a9e0c65e46e57712e3a9ceb7f4ee81a37c08c`.

Righe presenti solo qui:


**GateGuard (first touch)**

4. **Istruzione utente (verbatim):** «Story (no date in name): laravel/Modules/User/docs/stories/phpstan-merge-bootstrap.story.md with claim table and progress.»


<a id="phpstan-zero-errors-user-bd4c64f7a4"></a>

## Story: PHPStan zero errori: modulo User

Fonte `stories/phpstan-zero-errors-user.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan zero errori: modulo User"
type: story
status: in-progress
priority: high
created: 2026-10-28
updated: 2026-11-17
tags: [phpstan, user, typecoverage, seeder, pest, bmad, swarm]
related:
  - "./7.4.phpstan-paramtype-coverage.story.md"
  - "./phpstan-zero-errors-user.dev.md"
  - "../../../../../docs/stories/all-modules-phpstan-zero-errors.story.md"
  - "../phpstan-fixes.md"
~~~

</details>

Testo uguale o quasi a [Story: PHPStan zero errori: modulo User](storie-aperte-0001-0275.md#0196-phpstan-zero-errors-user-bb91ddd0cf). Originale: `git cat-file -p 9a8bdfab83c1a256589d78ec3dd15f5e6bfb11b7`.


<a id="register-logout-verify-email-07-6ed5c1329e"></a>

## Registrazione, logout e verifica email (FO)

Fonte `stories/register-logout-verify-email-07.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Registrazione, logout e verifica email (FO)](storie-aperte-0001-0275.md#0219-register-logout-verify-email-07-fe535968fc). Originale: `git cat-file -p c45b938447b547d2905b8f40516f13dbaedc7b2c`.


<a id="register-page-ui-ux-07-bcb93a6954"></a>

## Registrazione FO /it/auth/register: traduzioni, struttura card, mobile

Fonte `stories/register-page-ui-ux-07.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Registrazione FO /it/auth/register: traduzioni, struttura card, mobile](storie-aperte-0001-0275.md#0220-register-page-ui-ux-07-179a616f41). Originale: `git cat-file -p 8336753cd9ec5700b2bdc4385a0041c3ba637745`.


<a id="roles-teams-scoping-disabled-by-override-9ba43c4006"></a>

## Story: il team scoping dei ruoli e' disattivato da un override di `roles()`

Fonte `stories/roles-teams-scoping-disabled-by-override.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-user-roles-teams-scoping-disabled-by-override
slug: roles-teams-scoping-disabled-by-override
title: "Story: il team scoping dei ruoli e' disattivato da un override di roles()"
description: "config/permission.php dichiara 'teams' => true, ma Modules/User/app/Models/Traits/HasRoles.php sovrascrive roles() senza il vincolo sul team. Un ruolo assegnato per un team vale in tutti i tenant, e nessun punto del codice chiama setPermissionsTeamId()."
document_type: story
category: bmad
scope: module:User
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
epic: security
epic_title: "Autorizzazioni e isolamento fra tenant"
created_at: '2026-08-07'
updated_at: '2026-08-07'
tags: [bmad, story, user, spatie-permission, teams, multi-tenant, security]
related:
  - ../../../../config/permission.php
  - ../../app/Models/Traits/HasRoles.php
  - ../../../Quaeris/docs/stories/19-15-retire-legacy-top-level-question-chart-resource.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
  discussions: https://github.com/laraxot/module_user_fila5/discussions
~~~

</details>

Testo uguale o quasi a [Story: il team scoping dei ruoli e' disattivato da un override di roles()](storie-aperte-0001-0275.md#0174-roles-teams-scoping-disabled-by-override-dc4a90f4f9). Originale: `git cat-file -p 04fd36a862b660230c38b07edfd6d23adf4d7a45`.


<a id="scritture-dentro-accessor-nei-moduli-condivisi-034b2ee2ee"></a>

## Sei accessor nei moduli condivisi scrivono a database quando vengono letti

Fonte `stories/scritture-dentro-accessor-nei-moduli-condivisi.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sei accessor nei moduli condivisi scrivono a database quando vengono letti"
type: story
status: ready-for-dev
priority: P2
created: 2026-11-10
module: User
related:
  - "../../../Quaeris/docs/stories/4667-token-failure-silently-breaks-invite-chain.story.md"
tags: [bmad, eloquent, performance, moduli-condivisi]
~~~

</details>

Testo uguale o quasi a [Sei accessor nei moduli condivisi scrivono a database quando vengono letti](storie-aperte-0001-0275.md#0206-scritture-dentro-accessor-nei-moduli-condivisi-8680e59e0d). Originale: `git cat-file -p 0905cc48f216377614612132ba8d954b2dca767f`.


<a id="superadmin-widget-negate-icon-fix-21-c8b3cd3704"></a>

## SuperAdminWidget: icona "negato" ambigua, ripristinata a simbolo di divieto standard

Fonte `stories/superadmin-widget-negate-icon-fix-21.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [SuperAdminWidget: icona "negato" ambigua, ripristinata a simbolo di divieto standard](storie-aperte-0001-0275.md#0223-superadmin-widget-negate-icon-fix-21-ee360bd72f). Originale: `git cat-file -p 7b30c6fa692cdc85baa1fde05602e0dd321c5ef8`.


<a id="tenant-key-string-9da6834e82"></a>

## User: chiave stringa del tenant coerente fra tenants e tenant_user

Fonte `stories/tenant-key-string.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "User: chiave stringa del tenant coerente fra tenants e tenant_user"
type: story
status: in-progress
priority: P1
created: 2026-11-05
updated: 2026-11-05
module: User
depends_on: []
related:
  - tenancy-pannelli
  - area-cliente-cantieri
  - tenancy-chiave-stringa-scope-qualificato.story.md
owned_scope: [app/Models/BaseTenant.php, database/migrations/2023_01_01_000003_create_tenant_user_table.php, database/migrations/2026_01_01_000002_create_tenant_user_table.php]
tags: [tenancy, tenant, migration, uuid]
qmd: "user tenant tenant_user tenant_id stringa uuid HasUuids HasSlug resolveRouteBindingQuery BaseTenant"
~~~

</details>

Testo uguale o quasi a [User: chiave stringa del tenant coerente fra tenants e tenant_user](storie-aperte-0001-0275.md#0148-tenant-key-string-006d0197d6). Originale: `git cat-file -p 1d7dc51af48cc729e2271d08ff6dceb57e3981aa`.


<a id="user-hash-password-solo-nelle-actions-584b937294"></a>

## Password hashate solo in un'Action

Fonte `stories/user-hash-password-solo-nelle-actions.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Password hashate solo in un'Action"
type: story
status: ready-for-dev
priority: P0
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente sul mutator di BaseUser (punto 1 delle decisioni, candidato P0)"]
related: ["10.3.retire-auth-livewire-twins.story.md", "11.5-guard-privileged-fields-createuserdata.story.md", "11.1-fix-userpolicy-authorization-bypass.story.md", "user-test-senza-refresh-database.story.md"]
tags: [bmad, sicurezza, password, actions, filament]
~~~

</details>

Testo uguale o quasi a [Password hashate solo in un'Action](storie-aperte-0001-0275.md#0190-user-hash-password-solo-nelle-actions-638e0b48f0). Originale: `git cat-file -p 66b58c6371d7c3aa4bc0b6301d439b40659096d3`.


<a id="user-pagine-appearance-salvataggio-o-nascondi-068794e7d8"></a>

## Pagine Appearance di User: implementare il salvataggio o nasconderle

Fonte `stories/user-pagine-appearance-salvataggio-o-nascondi.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Pagine Appearance di User: implementare il salvataggio o nasconderle"
type: story
status: ready-for-dev
priority: P1
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente tra opzione A e B (vedi Decisioni aperte)"]
related: [./debug-calls-removal-user.story.md, ./12.3.remove-dddx-debug.story.md, ../navigation-groups.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, appearance, filament, cluster, navigazione, tenant-config]
~~~

</details>

Testo uguale o quasi a [Pagine Appearance di User: implementare il salvataggio o nasconderle](#0330-user-pagine-appearance-salvataggio-o-nascondi-432c4d3dea), [Pagine Appearance di User: implementare il salvataggio o nasconderle](storie-aperte-0001-0275.md#0191-user-pagine-appearance-salvataggio-o-nascondi-6ad53fcdd9). Originale: `git cat-file -p 60f727fb1173fd9f2637348314214074eae82e2f`.


<a id="user-passport-create-client-credentials-button-6caf3d95d2"></a>

## STORY — Pulsante "Nuovo cliente OAuth" nella Passport Dashboard

Fonte `stories/user-passport-create-client-credentials-button.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-user-passport-create-client-credentials-button
slug: story-user-passport-create-client-credentials-button
title: "STORY — Pulsante 'Nuovo cliente OAuth' nella Passport Dashboard, senza SSH"
description: "Oggi creare un client OAuth con credenziali funzionanti (client_id + client_secret) richiede php artisan passport:client --client via SSH. L'amministratore di questo server non ha accesso SSH. La pagina Create esistente (OauthClientResource) crea il record ma senza secret — non produce credenziali utilizzabili. Aggiungere un pulsante alla Passport Dashboard che generi un client credentials grant client funzionante direttamente dall'admin panel."
document_type: story
category: bmad
scope: module:User
github_id: module_user_fila5#85
status: review
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
created_at: '2026-09-03'
updated_at: '2026-09-03'
tags: [bmad, story, user, passport, oauth, admin, super-admin, invii]
related:
  - ../../laravel/Modules/User/app/Filament/Clusters/Passport/Pages/PassportDashboard.php
  - ../../laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource.php
  - ../../laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource/Pages/CreateOauthClient.php
  - ../../laravel/Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php
  - ../../laravel/Modules/Quaeris/app/Console/Commands/AssociatePassportClientToUser.php
  - ../../laravel/Modules/Quaeris/docs/stories/quaeris-bulk-invite-job-resilience.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
  discussions: https://github.com/laraxot/module_user_fila5/discussions
~~~

</details>

Testo uguale o quasi a [STORY — Pulsante "Nuovo cliente OAuth" nella Passport Dashboard](storie-aperte-0001-0275.md#0178-user-passport-create-client-credentials-button-a73681e654). Originale: `git cat-file -p 3b4d7cb8d556d8d2dc06a7420ac562e7c4e2d485`.


<a id="user-profile-volt-instanceof-wrong-user-class-bd0cbde3f2"></a>

## STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata

Fonte `stories/user-profile-volt-instanceof-wrong-user-class.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-user-profile-volt-instanceof-wrong-user-class
slug: story-user-profile-volt-instanceof-wrong-user-class
title: "STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata"
description: "config/auth.php configura Modules\\Quaeris\\Models\\User come auth model reale, non Modules\\User\\Models\\User (commentato sopra). Le due classi sono sorelle, entrambe figlie di Modules\\User\\Models\\BaseUser, non genitore/figlio. ProfileEditVoltComponent.php controllava instanceof Modules\\User\\Models\\User in tutti e 4 i metodi: sempre falso a runtime per l'utente autenticato reale."
document_type: story
category: bmad
scope: module:User
status: review
version: 1.1.0
language: it-IT
ecosystem: Laraxot
priority: high
created_at: '2026-09-03'
updated_at: '2026-09-04'
tags: [bmad, story, user, phpstan, auth, volt, livewire, production-bug]
related:
  - ../../laravel/Modules/User/app/View/Pages/ProfileEditVoltComponent.php
  - ../../laravel/Modules/User/app/Models/BaseUser.php
  - ../../laravel/Modules/User/app/Models/User.php
  - ../../laravel/Modules/Quaeris/app/Models/User.php
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
~~~

</details>

Testo uguale o quasi a [STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata](storie-aperte-0001-0275.md#0179-user-profile-volt-instanceof-wrong-user-class-5fd5ec800f). Originale: `git cat-file -p 3e2742b7438ff631b86ba2d9b24821b07d272956`.


<a id="user-quality-gate-04-880f952735"></a>

## Story: Quality-gate closure — Modules/User (2026-09-04)

Fonte `stories/user-quality-gate-04.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Story: Quality-gate closure — Modules/User (2026-09-04)](storie-aperte-0001-0275.md#0204-user-quality-gate-c950bc92e7). Originale: `git cat-file -p 266d9fd85e7e3b6a9b0205c9db8bce22f51cccec`.


<a id="user-quality-gate-fefa0f4744"></a>

## Story: Quality-gate closure — Modules/User (2026-09-04)

Fonte `stories/user-quality-gate.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Story: Quality-gate closure — Modules/User (2026-09-04)](storie-aperte-0001-0275.md#0204-user-quality-gate-c950bc92e7). Originale: `git cat-file -p 0cda15a644fb74d006121e86b9fcfcd55a6932e0`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/User/docs/wiki/argomenti/storie-aperte-2.md`.


<a id="user-stringhe-ui-tradotte-d344bd7dbf"></a>

## Stringhe UI del Filament User tradotte

Fonte `stories/user-stringhe-ui-tradotte.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Stringhe UI del Filament User tradotte"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: []
related: ["12.2.hardcoded-labels-translation.story.md (questa la continua, non la sostituisce)", "lang-files-empty-stub-corruption.story.md", "14.7.lang-stub-corruption-audit-scope.story.md", "auth-i18n-all-locales.story.md", "5.1.user-lang-phpstan-debt.story.md", "user-pagine-appearance-salvataggio-o-nascondi.story.md (porta le 6 righe di Clusters/Appearance/Pages)"]
tags: [bmad, i18n, lang, filament, ui]
~~~

</details>

Testo uguale o quasi a [Stringhe UI del Filament User tradotte](storie-aperte-0001-0275.md#0192-user-stringhe-ui-tradotte-efd17cd8b5). Originale: `git cat-file -p 8e1f2755c76b558bfe9e72e4cfd37280d0ae1198`.


<a id="user-tenant-fillable-cast-e-colonne-ee386c7927"></a>

## Tenant User: fillable, cast e colonne allineati alla migration

Fonte `stories/user-tenant-fillable-cast-e-colonne.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Tenant User: fillable, cast e colonne allineati alla migration"
type: story
status: ready-for-dev
priority: P1
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: []
related: ["../../../Tenant/docs/stories/tenant-modello-cast-e-colonne-inesistenti.story.md (scritta da un'altra sessione, assente al 2026-10-20 13:50 UTC)", "14.2.team-vs-tenant-boundary-doc.story.md", "xotbaseresourcetable-model-audit-user-module-batch.story.md", "11.5-guard-privileged-fields-createuserdata.story.md", "user-test-senza-refresh-database.story.md"]
tags: [bmad, tenant, model, cast, fillable, migration]
~~~

</details>

Testo uguale o quasi a [Tenant User: fillable, cast e colonne allineati alla migration](storie-aperte-0001-0275.md#0193-user-tenant-fillable-cast-e-colonne-e942837f27), [Tenant User: fillable, cast e colonne allineati alla migration](storie-aperte-0001-0275.md#0275-user-tenant-fillable-cast-e-colonne-cd00f772ce). Originale: `git cat-file -p 2a5a640fd53f898a4609a8eda347fd1389907449`.


<a id="user-test-igiene-phpunit-testcase-e-svuotati-1c81f4af46"></a>

## Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit

Fonte `stories/user-test-igiene-phpunit-testcase-e-svuotati.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: User
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["guardia DB dentro", "verdetto Pest P0 dell'utente", "./user-test-senza-refresh-database.story.md", "run completo PHPStan finito"]
related: [./user-test-senza-refresh-database.story.md, ./7.3.test-mai-eseguiti-suffisso-mancante.story.md, ./7.2.phpstan-test-harness-contracts.story.md, ./phpstan-test-wave-user-b.story.md, ./8.2.phpstan-pest-void-chain-false-positives.story.md, ./user-livewire-auth-ritiro-con-widget-gemelli.story.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, test, pest, phpunit, tautologie, igiene]
~~~

</details>

Testo uguale o quasi a [Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit](storie-aperte-0001-0275.md#0194-user-test-igiene-phpunit-testcase-e-svuotati-efdc8f435a). Originale: `git cat-file -p 57e350f474b80acfb79f1db3142c72554b7c0eae`.
