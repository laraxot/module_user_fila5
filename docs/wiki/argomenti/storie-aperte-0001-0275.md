---
title: "User · Story aperte 0001-0275"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, storie-aperte-0001-0275]
qmd: "User Story aperte 0001-0275"
---

# User · Story aperte 0001-0275

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano](#0001-merge-laraxot-dev-tenant-scope-policy-71b66d9f91) · `stories/0001-merge-laraxot-dev-tenant-scope-policy.story.md` · stato in-progress
- [User: chiave stringa del tenant coerente fra tenants e tenant_user](#0148-tenant-key-string-006d0197d6) · `stories/0148-tenant-key-string.story.md` · stato in-progress
- [Suite Pest del modulo User verde in CI](#0166-user-test-suite-green-070530ac6b) · `stories/0166-user-test-suite-green.story.md` · stato review
- [Story: il team scoping dei ruoli e' disattivato da un override di roles()](#0174-roles-teams-scoping-disabled-by-override-dc4a90f4f9) · `stories/0174-roles-teams-scoping-disabled-by-override.md` · stato ready-for-dev
- [Story 2.1: User/Profile Contract Migration — User Module](#0177-profile-contract-migration-c47ea1b799) · `stories/0177-profile-contract-migration.story.md`
- [STORY — Pulsante "Nuovo cliente OAuth" nella Passport Dashboard](#0178-user-passport-create-client-credentials-button-a73681e654) · `stories/0178-user-passport-create-client-credentials-button.md` · stato review
- [STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata](#0179-user-profile-volt-instanceof-wrong-user-class-5fd5ec800f) · `stories/0179-user-profile-volt-instanceof-wrong-user-class.md` · stato review
- [STORY PHPStan cleanup modulo User](#0188-phpstan-cleanup-user-fc092db639) · `stories/0188-phpstan-cleanup-user.story.md` · stato done-with-blocker
- [Password hashate solo in un'Action](#0190-user-hash-password-solo-nelle-actions-638e0b48f0) · `stories/0190-user-hash-password-solo-nelle-actions.story.md` · stato ready-for-dev
- [Pagine Appearance di User: implementare il salvataggio o nasconderle](#0191-user-pagine-appearance-salvataggio-o-nascondi-6ad53fcdd9) · `stories/0191-user-pagine-appearance-salvataggio-o-nascondi.story.md` · stato ready-for-dev
- [Stringhe UI del Filament User tradotte](#0192-user-stringhe-ui-tradotte-efd17cd8b5) · `stories/0192-user-stringhe-ui-tradotte.story.md` · stato ready-for-dev
- [Tenant User: fillable, cast e colonne allineati alla migration](#0193-user-tenant-fillable-cast-e-colonne-e942837f27) · `stories/0193-user-tenant-fillable-cast-e-colonne.story.md` · stato ready-for-dev
- [Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit](#0194-user-test-igiene-phpunit-testcase-e-svuotati-efdc8f435a) · `stories/0194-user-test-igiene-phpunit-testcase-e-svuotati.story.md` · stato ready-for-dev
- [Test User senza RefreshDatabase](#0195-user-test-senza-refresh-database-19c359c0d4) · `stories/0195-user-test-senza-refresh-database.story.md` · stato ready-for-dev
- [Story: PHPStan zero errori: modulo User](#0196-phpstan-zero-errors-user-bb91ddd0cf) · `stories/0196-phpstan-zero-errors-user.story.md` · stato in-progress
- [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#0197-assert-isinstanceof-usercontract-audit-1db6557047) · `stories/0197-assert-isinstanceof-usercontract-audit.story.md` · stato review
- [Login e registrazione in inglese, tedesco e spagnolo](#0198-auth-pages-i18n-en-de-es-8f1b3e49ec) · `stories/0198-auth-pages-i18n-en-de-es.story.md`
- [STORY ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste](#0199-auth-password-widgets-view-not-found-b26831ebb7) · `stories/0199-auth-password-widgets-view-not-found.story.md` · stato review
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d) · `stories/0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre.story.md`
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0202-oauth-access-token-permission-self-heal-5c2fe3a537) · `stories/0202-oauth-access-token-permission-self-heal.story.md`
- [Story: Quality-gate closure — Modules/User (2026-09-04)](#0204-user-quality-gate-c950bc92e7) · `stories/0204-user-quality-gate.story.md`
- [User: chiave stringa del tenant coerente fra tenants e tenant_user](#0205-tenant-key-string-a3f713d79e) · `stories/0205-tenant-key-string.story.md` · stato in-progress
- [Sei accessor nei moduli condivisi scrivono a database quando vengono letti](#0206-scritture-dentro-accessor-nei-moduli-condivisi-8680e59e0d) · `stories/0206-scritture-dentro-accessor-nei-moduli-condivisi.story.md` · stato ready-for-dev
- [Sei accessor nei moduli condivisi scrivono a database quando vengono letti](#0207-scritture-dentro-accessor-nei-moduli-condivisi-8c52426629) · `stories/0207-scritture-dentro-accessor-nei-moduli-condivisi.story.md` · stato ready-for-dev
- [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#0208-assert-isinstanceof-usercontract-audit-21-cd1b8af3cc) · `stories/0208-assert-isinstanceof-usercontract-audit-21.story.md` · stato review
- [Pagine auth e segnalazioni in tutte le lingue (it, en, de, es)](#0209-auth-i18n-all-locales-07-98fac33c33) · `stories/0209-auth-i18n-all-locales-07.story.md`
- [Login e registrazione in inglese, tedesco e spagnolo](#0210-auth-pages-i18n-en-de-es-75d9bb48d1) · `stories/0210-auth-pages-i18n-en-de-es.story.md` · stato active
- [Login e registrazione in inglese, tedesco e spagnolo](#0211-auth-pages-i18n-en-de-es-07-9b90a4a8b8) · `stories/0211-auth-pages-i18n-en-de-es-07.story.md`
- [User Module — Continuation Task](#0213-continuation-11-c9fd968ea6) · `stories/0213-continuation-11.story.md` · stato active
- [Login FO /it/auth/login: traduzioni mancanti e copy errato](#0215-login-page-it-translations-fix-07-a6ab1aaeb2) · `stories/0215-login-page-it-translations-fix-07.story.md`
- [Login FO: Unknown database 'fixcity_user'](#0216-login-unknown-database-fixcity-user-07-f24b36dd81) · `stories/0216-login-unknown-database-fixcity-user-07.story.md`
- [Logout: POST /{lang}/auth/logout rispondeva 405](#0217-logout-post-localized-route-07-44f61f3a6c) · `stories/0217-logout-post-localized-route-07.story.md`
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0218-oauth-access-token-permission-self-heal-21-19127b161f) · `stories/0218-oauth-access-token-permission-self-heal-21.story.md`
- [Registrazione, logout e verifica email (FO)](#0219-register-logout-verify-email-07-fe535968fc) · `stories/0219-register-logout-verify-email-07.story.md`
- [Registrazione FO /it/auth/register: traduzioni, struttura card, mobile](#0220-register-page-ui-ux-07-179a616f41) · `stories/0220-register-page-ui-ux-07.story.md`
- [SuperAdminWidget: icona "negato" ambigua, ripristinata a simbolo di divieto standard](#0223-superadmin-widget-negate-icon-fix-21-ee360bd72f) · `stories/0223-superadmin-widget-negate-icon-fix-21.story.md`
- [Story: Quality-gate closure — Modules/User (2026-09-04)](#0227-user-quality-gate-04-70b35615f7) · `stories/0227-user-quality-gate-04.story.md`
- [Story: audit qualita' del modulo User](#0228-audit-qualita-27045d6c32) · `stories/0228-audit-qualita.story.md` · stato review
- [Issue #104 — Catalogo dei permessi dichiarato e matrice ruolo-permesso](#0229-issue-104-catalogo-permessi-dichiarato-2803d03c89) · `stories/0229-issue-104-catalogo-permessi-dichiarato.story.md` · stato blocked
- [Issue #117 — Un solo impianto 2FA: Filament nativo, contratti morti rimossi](#0231-issue-117-impianto-2fa-unico-2f4677f513) · `stories/0231-issue-117-impianto-2fa-unico.story.md` · stato review
- [Story — Un solo punto che legge sso_providers (REQ-03)](#0232-issue-121-sso-provider-table-62d60b4ab8) · `stories/0232-issue-121-sso-provider-table.story.md` · stato in-progress
- [Story — Ritorno da SSO nel tema attivo (REQ-03)](#0233-issue-122-sso-callback-tema-attivo-dd170d73f5) · `stories/0233-issue-122-sso-callback-tema-attivo.story.md` · stato in-progress
- [Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)](#0234-issue-84-sso-role-mapping-domain-accb94b80c) · `stories/0234-issue-84-sso-role-mapping-domain.story.md` · stato decision-needed
- [User: PHP merge-marker bootstrap](#0235-phpstan-merge-bootstrap-80ee5a4ea1) · `stories/0235-phpstan-merge-bootstrap.story.md` · stato in_progress
- [Story 0176 — 2FA abilitata su trade, gestione nel modulo User](#0238-2fa-gestione-user-e-required-trade-a990fd9f93) · `stories/0238-2fa-gestione-user-e-required-trade.story.md` · stato done
- [PHPStan L10 User Module — Phase 2](#0243-phpstan-l10-user-phase2-f171dd4499) · `stories/0243-phpstan-l10-user-phase2.story.md` · stato in_progress
- [PHPStan L10 User Module — Phase 2](#0244-phpstan-l10-user-phase2-0ae2c2c11a) · `stories/0244-phpstan-l10-user-phase2.story.md` · stato in_progress
- [Docs md filename date debt — User](#0245-docs-md-filename-date-debt-af99e09fb6) · `stories/0245-docs-md-filename-date-debt.story.md` · stato in_progress
- [Story: audit BMAD ed ECC del modulo User](#0247-module-bmad-audit-53cbdc2d8a) · `stories/0247-module-bmad-audit.story.md` · stato review
- [Il controllo di un permesso non crea piu' il permesso: catalogo dichiarato, assenza negata e registrata](#0248-permessi-catalogo-dichiarato-non-autocreato-d77564aaea) · `stories/0248-permessi-catalogo-dichiarato-non-autocreato.story.md` · stato review
- [SSO: pre-controllo in sola lettura prima della prova con Entra ID](#0249-issue-122-sso-preflight-e-test-lingue-6fbae78dff) · `stories/0249-issue-122-sso-preflight-e-test-lingue.story.md` · stato review
- [SSO: mapping dei ruoli per dominio provato in memoria e Resource duplicata ritirata](#0250-180-sso-mapping-per-dominio-e-resource-duplicata-fa05b747d9) · `stories/0250-180-sso-mapping-per-dominio-e-resource-duplicata.story.md` · stato review
- [Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato](#0251-183-un-solo-impianto-2fa-filament-nativo-f1e8208b73) · `stories/0251-183-un-solo-impianto-2fa-filament-nativo.story.md` · stato review
- [Docs md filename date debt — User](#0252-docs-md-filename-date-debt-a91cd312c6) · `stories/0252-docs-md-filename-date-debt.story.md` · stato in_progress
- [PHPStan L10 User Module — Phase 2](#0256-phpstan-l10-user-phase2-f80c8d3fcc) · `stories/0256-phpstan-l10-user-phase2.story.md` · stato in_progress
- [PHPStan L10 User Module — Phase 2](#0257-phpstan-l10-user-phase2-d02dd2214f) · `stories/0257-phpstan-l10-user-phase2.story.md` · stato in_progress
- [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#0259-assert-isinstanceof-usercontract-audit-21-08762278cc) · `stories/0259-assert-isinstanceof-usercontract-audit-21.story.md` · stato review
- [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#0260-assert-isinstanceof-usercontract-audit-e80b219444) · `stories/0260-assert-isinstanceof-usercontract-audit.story.md` · stato review
- [Login e registrazione in inglese, tedesco e spagnolo](#0261-auth-pages-i18n-en-de-es-f5c93306e4) · `stories/0261-auth-pages-i18n-en-de-es.story.md`
- [STORY ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste](#0262-auth-password-widgets-view-not-found-5a8bd5fa59) · `stories/0262-auth-password-widgets-view-not-found.story.md` · stato review
- [Issue #110 — enforcement accesso account](#0268-issue-110-account-access-enforcement-c9b7d37040) · `stories/0268-issue-110-account-access-enforcement.story.md` · stato review
- [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0269-oauth-access-token-permission-self-heal-acd270e2c2) · `stories/0269-oauth-access-token-permission-self-heal.story.md`
- [User: PHP merge-marker bootstrap](#0270-phpstan-merge-bootstrap-b251237e8e) · `stories/0270-phpstan-merge-bootstrap.story.md` · stato in_progress
- [Story: PHPStan zero errori: modulo User](#0271-phpstan-zero-errors-user-d3afb44dfa) · `stories/0271-phpstan-zero-errors-user.story.md` · stato in-progress
- [Password hashate solo in un'Action](#0272-user-hash-password-solo-nelle-actions-761e420b93) · `stories/0272-user-hash-password-solo-nelle-actions.story.md` · stato ready-for-dev
- [Story: Quality-gate closure — Modules/User (2026-09-04)](#0273-user-quality-gate-dd42e6bdeb) · `stories/0273-user-quality-gate.story.md`
- [Stringhe UI del Filament User tradotte](#0274-user-stringhe-ui-tradotte-a880ff05c6) · `stories/0274-user-stringhe-ui-tradotte.story.md` · stato ready-for-dev
- [Tenant User: fillable, cast e colonne allineati alla migration](#0275-user-tenant-fillable-cast-e-colonne-cd00f772ce) · `stories/0275-user-tenant-fillable-cast-e-colonne.story.md` · stato ready-for-dev

<a id="0001-merge-laraxot-dev-tenant-scope-policy-71b66d9f91"></a>

## Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano

Fonte `stories/0001-merge-laraxot-dev-tenant-scope-policy.story.md` · stato in-progress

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

#### Context and Problem Statement

Il sync `merge_remote_repo_2.sh laraxot` del 2026-12-02 ha lasciato aperto il merge
`laraxot/dev` (ee894c3e9) su `dev` (2c393d305) nel repo User: 7 file in conflitto.
Entrambi i lati avevano implementato **la stessa correzione di sicurezza**
(module_quaeris_fila5#110: un admin legato a un gestore agisce solo sugli utenti dei propri
gestori) in modo indipendente, con nomi e query diversi. Quale versione e' corretta, e cosa
di ciascun lato va conservato?

#### Decision Drivers

- Sicurezza: la policy deve dare la stessa risposta in ogni pannello e non deve fallire in SQL.
- Nessuna regressione di boot/migrazione (dati sacri: solo migrazioni additive e idempotenti).
- Gate: PHPStan livello max senza ignore/cast, Pest verde.
- Forward-only: niente `--ours/--theirs`, decisione per file motivata.

#### Considered Options

- Tenere in blocco un lato (vietato: ogni lato ha un difetto reale).
- Unione semantica file per file (scelta).

#### Decision Outcome

Chosen: **unione semantica file per file**:

| File | Decisione | Motivo verificato |
|---|---|---|
| `app/Models/Policies/BaseUserPolicy.php` | implementazione upstream (`inSameTenantScope`, `tenantKeys` con `getQualifiedKeyName()` + `withoutGlobalScopes()`) + `@see` a questa story | il lato locale usava `getKeyName()` non qualificato: nel `pluck` su BelongsToMany con pivot dotata di `id` la colonna e' ambigua; senza `withoutGlobalScopes()` la risposta dipende dal tenant del pannello corrente. Nessun chiamante esterno di `inTenantScope` (rg). |
| `tests/Unit/Policies/UserPolicyTenantScopeTest.php` | intestazione/issue upstream + chiave mappa con `SafeStringCastAction` (locale) | `(int)` su `mixed` di `getAuthIdentifier()` e' un cast a vuoto; docblock `hasRole` allineato a `UserContract::hasRole`. |
| `database/migrations/2026_12_01_000001_add_filament_app_authentication_to_users_table.php` | lato locale | upstream usa `static function` ma chiama `$this->hasColumn()` → fatal "Using $this when not in object context"; senza `$model_class` esplicito `XotBaseMigration::getModelClass()` non deriva il modello da un nome `add_..._to_users_table`. |
| `tests/Unit/MultiFactorAuthenticationContractTest.php` | lato locale | usa `app(Panel::class)`: serve `uses(TestCase::class)` (`tests/Pest.php` non lega TestCase); docblock `hasRole` piu' preciso. |
| `.gitignore`, `docs/README.md`, `docs/wiki/digests/overflow-history.md` | vedi sezione Esito | documentazione/config, dopo il codice. |

##### Consequences

- Good, because la policy resta corretta in multi-pannello e la migrazione gira.
- Bad, because il metodo protetto locale `inTenantScope` sparisce: eventuali override futuri usano `inSameTenantScope`.

##### Confirmation

`php -l`, PHPStan `Modules/User`, Pest `Modules/User/tests` (host di sviluppo, non 10.100.200.15).

#### Acceptance Criteria

- [ ] Nessun marker nei file User; `git diff --name-only --diff-filter=U` vuoto.
- [ ] PHPStan `Modules/User` 0 errori.
- [ ] Pest `tests/Unit/Policies/UserPolicyTenantScopeTest.php` e `MultiFactorAuthenticationContractTest.php` verdi.
- [ ] Sprint key `User/merge-laraxot-dev-tenant-scope-policy` aggiornata in `docs/sprint-status.yaml`

#### Esito

PHPStan `Modules/Notify Modules/User Modules/Xot`: **0 errori** (2026-12-02). Pest: `UserPolicyTenantScopeTest` 7 passed; `MultiFactorAuthenticationContractTest` non eseguibile qui (TestDatabaseGuard rifiuta `.env.testing` → 10.100.200.53). Trovato e corretto anche `app/Models/BaseUser.php`: merge "pulito" con `use` MFA duplicati → fatal al boot. Merge User: 0 unmerged, **non ancora committato**.


<a id="0148-tenant-key-string-006d0197d6"></a>

## User: chiave stringa del tenant coerente fra tenants e tenant_user

Fonte `stories/0148-tenant-key-string.story.md` · stato in-progress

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
  - ./tenancy-chiave-stringa-scope-qualificato.story.md
owned_scope: [app/Models/BaseTenant.php, database/migrations/2023_01_01_000003_create_tenant_user_table.php, database/migrations/2026_01_01_000002_create_tenant_user_table.php]
tags: [tenancy, tenant, migration, uuid]
qmd: "user tenant tenant_user tenant_id stringa uuid HasUuids HasSlug resolveRouteBindingQuery BaseTenant"
~~~

</details>

#### Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

#### Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

#### Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

#### Decision Outcome

Scelta: **implementare**, perché i driver sopra.

#### Story

Come **sviluppatore che usa la tenancy di Filament con `Modules\User\Models\Tenant`**
voglio **che un tenant creato senza id abbia una chiave valida e che la tabella ponte la possa contenere**
così da **poter associare gli utenti ai tenant (`$user->tenants()`) e far funzionare `getTenants()` e `canAccessTenant()`**.

#### Perché

- `tenants.id` è `string` (`BaseTenant`: `$incrementing = false`, `$keyType = 'string'`), ma nessuno la generava: senza un id esplicito l'insert falliva.
- `tenant_user.tenant_id` era `foreignId` (intero): un id stringa non ci stava, quindi l'appartenenza utente-tenant non si poteva salvare.

#### Acceptance criteria

1. `BaseTenant` usa `HasUuids`: un tenant creato senza id riceve un UUID; un id esplicito resta com'è.
2. `tenant_user.tenant_id` è `string(36)` con indice nelle nuove installazioni.
3. Sulle installazioni esistenti con `tenant_id` intero la migrazione lo converte in `string(36)`.
4. `BaseTenant` si carica senza conflitti tra `HasUuids` e `HasSlug`; la risoluzione
   mantiene la validazione dell'UUID per chiavi univoche e il comportamento slug.
5. I test verificano il caricamento del model e i contratti di key/slug pertinenti.

#### Dev agent record

- 2026-11-05 — Claude: `HasUuids` in `BaseTenant`; `tenant_id` stringa in entrambe le migrazioni di `tenant_user` con conversione in `tableUpdate` quando il tipo è intero. `php -l` ok; Pest/PHPStan da eseguire con vendor.
- 2026-11-05 — Il Pest del trait tenancy ha rilevato un fatal in fase di autoload:
  `HasSlug` e `HasUuids` dichiarano entrambi `resolveRouteBindingQuery`. La correzione
  deve mantenere la generazione slug, la validazione UUID e il route binding Filament
  configurato con `slugAttribute: 'slug'`; implementazione in corso, il file model è
  temporaneamente lockato dalla story `user-model-relationships-to-traits`.

#### Effetto collaterale su un figlio con chiave intera (trovato il 2026-11-10)

`HasUuids` in `BaseTenant` vale anche per `Modules\<nome progetto>\Models\Customer`, l'unico altro figlio, che
dichiara `$keyType = 'int'` e `$incrementing = true` su `customers.id` `int unsigned auto_increment`.
`HasUniqueStringIds` scavalca quelle proprieta': `uniqueIds() = ["id"]`, `getKeyType() = 'string'`,
`getIncrementing() = false` (verificato con tinker). Conseguenze:

- in inserimento Laravel (`Model::performInsert`, `setUniqueIds()`) scrive un UUID in `customers.id` e non
  legge l'id generato dal DB: "Nuovo cliente" fallisce in strict mode o, senza strict, tronca l'UUID in un
  intero (collisioni possibili);
- `whereKey($customer)` lega la chiave come stringa (`` `customers`.`id` = '10' ``): lo ha rilevato
  `<nome progetto>/tests/Feature/Filament/TenantSwitcherListsAllUserCustomersTest.php:52`.

Correzione proposta, in attesa di decisione: dettagli in
`laravel/Modules/<nome progetto>/docs/stories/<nome progetto>-tenant-switcher-lists-all-user-customers.story.md`,
sezione "Seguito 2026-11-10".

Risolto lato <nome progetto> il 2026-11-10: `Customer::uniqueIds()` restituisce `[]` (estensione prevista da Laravel
per `HasUuids`), `BaseTenant` non toccata. Chi aggiunge un altro figlio di `BaseTenant` con chiave intera deve
fare lo stesso. Test: `laravel/Modules/<nome progetto>/tests/Unit/Models/CustomerIntegerKeyTest.php`.

##### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

##### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


<a id="0166-user-test-suite-green-070530ac6b"></a>

## Suite Pest del modulo User verde in CI

Fonte `stories/0166-user-test-suite-green.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Suite Pest del modulo User verde in CI"
type: story
bmad: true
status: review
created: 2026-11-10
owner: module:User
module: User
related: [QA-01, SEC-05, dcp-285, issue-97]
tags: [tests, ci, pest, mariadb, policy, security]
qmd: "user test suite green story pest"
~~~

</details>

#### Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

#### Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

#### Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

#### Decision Outcome

Scelta: **implementare**, perché i driver sopra.

#### Contesto

CI `Pest (User)` del 2026-11-10: **149 failed**, 57 skipped, 1292 passed. Job con `DB_CONNECTION=mariadb`,
connessione `user` su un database di test dell'applicazione host, `QUEUE_CONNECTION=sync`, `CACHE_STORE=array`.
`xot:build-test-sqlite` costruisce solo lo SQLite condiviso: il database MariaDB del test host
nasce vuoto e veniva migrato solo dal primo test che estende `Tests\TestCase` (root).

I due commit "mirror al root" (`becb0d58bd`, `9fd38b4912`) hanno riportato indietro alcune correzioni
nei file del modulo: per un test rosso su qualcosa gia' sistemato si confronta con la versione pre-mirror.

Nessun test e' stato cancellato. I test non girano in locale (PHP 8.3, niente `vendor/`): ogni file toccato
e' passato da `php -l`; la verifica e' la prossima CI.

#### Cause, file, correzione

| Causa | File | Correzione | Test (stima) |
|---|---|---|---|
| Schema MariaDB del test host assente finche' non gira un `Tests\TestCase` | `tests/TestCase.php` | `beginDatabaseTransaction()` lancia `migrate --force` una volta per processo prima delle transazioni (non su sqlite); `connectionsToTransact` sulle connessioni effettive | 11 |
| `assertDatabaseHas` sulla connessione di default (`mariadb`) per modelli della connessione `user` | `tests/Unit/Models/{Device,Permission,Profile,Team,Tenant}Test.php` | terzo argomento `'user'` | 21 |
| `teams()` su BaseUser e' la relazione Spatie (MorphToMany su `model_has_role`, "Unknown column 'role'"); l'appartenenza e' `membershipTeams()` | `tests/Unit/HasTeamsTraitTest.php`, `tests/Unit/Models/Traits/HasTeamsTest.php`, `tests/Unit/HasTeamsTraitPestTest.php`, `tests/Feature/UserBusinessLogicTest.php` | test su `membershipTeams()`; `allTeams()` = posseduti + membri (2) | 20 |
| Proprietario senza `['*']` in `teamPermissions()` (Jetstream) | `app/Models/Traits/HasTeams.php` | owner -> `['*']`, coerente con `hasTeamPermission()` | 1 |
| `ownsTeam(null)` restituisce `false`, non lancia | `tests/Unit/HasTeamsTraitTest.php` | asserzione aggiornata | 1 |
| Scope Spatie dichiarati come `scopeRole()`: `method_exists($m, 'role')` e' falso | `tests/Unit/Models/{Permission,Profile}Test.php` | `hasNamedScope()` | 6 |
| `created_by`/`updated_by` sono UUID (foreignIdFor User): `'user123'` scartato da MariaDB | `tests/Unit/Models/PermissionTest.php` | costanti UUID valide | 3 |
| `personal_team` castato a boolean | `tests/Unit/Models/TeamTest.php` | `assertTrue/False` | 2 |
| **Bug**: `tenants.settings` JSON senza cast ("Array to string conversion") | `app/Models/BaseTenant.php`, `app/Models/Tenant.php` | cast `settings => array`, `trial_ends_at => datetime` | 1 |
| **Bug**: TenantFactory calcolava lo slug dal nome casuale anche quando il test passa `name` | `database/factories/TenantFactory.php` | slug lasciato a HasSlug | 3 |
| `toHaveMethod()` di Pest falliva (`str_contains` su `false`); connessione `user` non `default` | `tests/Unit/TenantTest.php` | `method_exists()`; `'user'` | 5 |
| UserType/LanguageEnum restituiscono il valore tradotto, non la chiave | `tests/Unit/Enums/EnumClassesTest.php`, `tests/Unit/UserTypeTest.php`, `tests/Unit/Datas/UserDatasAndEnumsCoverageTest.php` | confronto con `trans()`; "Inglese" in locale it | 8 |
| `SystemRole::SuperAdmin` vale `'%'` (enum non usato altrove) | `tests/Unit/Enums/EnumClassesTest.php` | asserzione aggiornata | 1 |
| LoginWidget delega lo schema a `UserForm::getLoginFormSchema()` (Checkbox `remember`), vista `user::filament.widgets.login` | `tests/Unit/Filament/Widgets/LoginWidgetTest.php` | test riscritti sul comportamento attuale | 4 |
| `type` e' la colonna figlio di Parental (stringa); media model del progetto; label "Password" | `tests/Unit/UserTest.php`, `tests/Feature/UserModelTest.php`, `tests/Feature/PasswordDataLabelsTest.php` | asserzioni aggiornate | 3 |
| **Bug sicurezza**: il mutator salvava in chiaro le password lunghe >= 32 caratteri | `app/Models/Traits/BaseUserMutators.php` | si conserva solo un valore gia' hashato (`password_get_info`), il resto si hasha | 2 |
| **Bug**: `lastLoginIp()`/`previousLoginIp()` senza ordinamento | `app/Models/Traits/HasAuthenticationLogTrait.php` | `latest('login_at')` nei metodi (non sulla relazione, per non bloccare l'ordinamento delle tabelle) | 3 |
| **Bug**: Socialite `LoginUserAction` ignorava la relazione caricata, `getAttribute('deleted_at')` con `preventAccessingMissingAttributes` | `app/Actions/Socialite/LoginUserAction.php` | relazione caricata o query; null -> InvalidArgumentException; non Authenticatable -> LogicException; `deleted_at` dagli attributi grezzi | 10 |
| Chiave config `socialite.domain_allowlist` (non `filament-socialite.*`) | `tests/Feature/Actions/IsUserAllowedActionTest.php`, `tests/Unit/Actions/IsUserAllowedActionTest.php` | chiave aggiornata | 1 |
| **Bug**: `socialite.registration = null` disattivava la registrazione | `app/Actions/Socialite/IsRegistrationEnabledAction.php` | null -> default `true` | 1 |
| Componente `auth-header` nel namespace del modulo | `tests/Feature/AuthComponentsTest.php` | `user::components.auth-header` | 2 |
| **Bug** issue #97: associa client OAuth solo con `user_id`; `DetachAction` su MorphMany | `app/Filament/Resources/UserResource/RelationManagers/ClientsRelationManager.php` | `owner()->associate()`; azione `dissociateClient` che azzera owner e `user_id` | 2 |
| `XotBaseResource::getFormSchema()` e' final e vuoto: schema in `Schemas\*Form` | `tests/Feature/Filament/Resources/UserResourceTest.php`, `tests/Unit/UserExecuteCoverage50Test.php` | schema letto da `getFormClass()` | 10 |
| Asserzioni su metodi mai esistiti (`dehydrateSecret`, `providerClientId`, `tokenLifetime`; verificato con `git log -S`) | `tests/Unit/UserExecuteCoverage50Test.php` | asserzioni tolte, resto del test invariato | 2 |
| Vista `livewire/team/change.blade.php` del componente ritirato ancora presente (nessun riferimento) | `resources/views/livewire/team/change.blade.php` | rimossa | 1 |
| Vista TeamChange: `current_team_id` con `preventAccessingMissingAttributes`; test leggeva `getData()['view']` | `resources/views/filament/widgets/team/change.blade.php`, `tests/Feature/Filament/Widgets/Team/TeamChangeWidgetTest.php` | attributi grezzi; `$view->name()` | 3 |
| Pannello `admin` riservato ad admin/super-admin | `tests/Feature/Models/UserModelTest.php` | atteso `false` per un utente senza ruoli | 1 |
| **Bug schema**: `team_invitations.user_id` dichiarato dal model ma mai creato | `database/migrations/2026_11_10_000000_add_user_id_to_team_invitations_table.php` (nuova, additiva) | colonna `uuid` nullable indicizzata | 5 |
| Relazione inviti si chiama `teamInvitations()` | `tests/Feature/TeamManagementBusinessLogicInvitationsTest.php` | asserzione su HasMany | 1 |
| `joined_at` non e' fra i `withPivot` di `Team::users()` | `tests/Feature/TeamManagementTest.php` | letto dalla riga `team_user` | 1 |
| **Bug**: `GetUserTeamsOptionAction` invertiva nome/id e non aveva il placeholder | `app/Actions/Team/GetUserTeamsOptionAction.php` | `['' => '--- Select ---', id => nome]` | 4 |
| **Bug sicurezza** DCP-285: `before()` di XotBasePolicy lascia passare `user::admin` su tutto (ripristino, modifica di un super-admin) | `app/Models/Policies/BaseUserPolicy.php` | `before()` concede a priori solo al super-admin; `user::admin` segue le regole di ADMIN_ROLES | 5 |
| RolePolicy riserva la gestione dei ruoli al super-admin | `tests/Unit/UserPolicyBehaviorTest.php` | attese `false` | 1 |
| `$user->profile` usa la classe Profile risolta dall'applicazione host | `tests/Unit/UserModelsTest.php` | profilo creato con `XotData::getProfileClass()` | 1 |
| Confine contrattuale: `instanceof BaseUser` in runtime | `app/Actions/Auth/BuildActiveUserProviderAction.php` | `instanceof UserContract` | 1 |
| Fixture con hash fittizio di 30 caratteri | `tests/Unit/AuthenticationBusinessLogicTest.php` | hash bcrypt reale | 1 |
| Mirror `becb0d58bd` aveva riportato i messaggi `uploaded` con `:attribute` (test di integrazione del progetto host) | `lang/de/validation.php`, `lang/es/validation.php` | ripristinata la versione pre-mirror (anche `file` in de) | integrazione host |

Totale stimato: circa 135 dei 149.

#### Rimasti aperti

| Test | Motivo |
|---|---|
| `SuperAdminWidgetTest` (4) | Il profilo viene da `XotData::getProfileModel()` e il ruolo e' assegnato al `Modules\User\Models\User`: da verificare in CI se `hasRole` vede il ruolo (morph class / team id Spatie). Non correggibile alla cieca. |
| `LoginTranslationParityTest` (1) | La pagina di login usa una chiave di traduzione del tema o modulo host, fuori scope. |
| `NotificationsCenterWidgetTest` redirect guest (1) | `/it/area-personale/notifications` da 404: la rotta/pagina sta nel tema o nel JSON CMS (fuori scope, regola pagine del tema). |
| `ClientCredentialsTest` (1) | `Invalid key supplied`: in CI mancano le chiavi Passport (`passport:keys` o `PASSPORT_PRIVATE_KEY`/`PUBLIC_KEY` nel workflow). |
| `DeletedAccountAccessTest` refresh token (1) | Gia' corretto a monte (subquery in RevokeUserAccessAction): verificare alla prossima CI. |
| `EmailVerificationFlowTest` (1) | Gia' corretto a monte (HasVerifiedIdentityAction legge gli attributi grezzi). |

#### Fuori dal modulo User (da fare altrove)

- `.github/workflows/ci.yml`: generare le chiavi Passport per il job Pest (`php artisan passport:keys --force`).
- `Modules/Xot/app/Models/Policies/XotBasePolicy.php`: il bypass `{modulo}::admin` vale per ogni policy; le policy che proteggono
  privilegi (utenti, ruoli) devono sovrascrivere `before()` come fa ora `BaseUserPolicy`. Valutare un elenco di eccezioni nella base.
- `Modules/Xot/tests/XotModuleSchema.php` usa `Schema::hasTable()` sulla connessione di default anche per migration di altre connessioni.

#### Secondo giro (CI run 42910837863)

CI `Pest (User)` sul commit `6b2a90c9bd`: **26 failed, 74 risky**, 6 todos, 52 skipped, 1419 passed (stessi 26 nel run 42912501538).

| Causa | File | Correzione | Test |
|---|---|---|---|
| Il mutator ora conserva solo hash veri: il finto hasher restituiva 60 `a`, riasate dal model | `tests/Unit/Actions/Otp/SendOtpByUserActionTest.php` | il mock restituisce un hash bcrypt reale | 1 |
| Fixture del token non implementa `ScopeAuthorizable` (tipo di ritorno di `UserContract::token()`, Passport 13) | `tests/Unit/Actions/Socialite/Fixtures/DeletableAccessTokenFixture.php` | `implements ScopeAuthorizable` (`can`/`cant`) | 1 |
| **Bug** (merge `d76139ee13`): `GetNewPasswordAction` generava la password ma non la salvava piu' | `app/Actions/User/GetNewPasswordAction.php` | salva `Hash::make()` con `forceFill()->save()`, restituisce il chiaro; senza `once()` (rigenerazioni successive diverse) | 2 |
| **Bug**: `belongsToTeam()` leggeva la relazione `membershipTeams` in cache, cieca dopo un `attach()` | `app/Models/Traits/HasTeams.php` | query su `team_user` (`teamUsers()->where('team_id')->exists()`) | 1 |
| Pivot `TeamUser` casta `permissions` ad array: il test passava JSON, codificato due volte | `tests/Unit/HasTeamsTraitTest.php` | array al posto di `json_encode` | 1 |
| `Profile::extra` e' `SchemalessAttributes`, non array | `tests/Unit/Models/ProfileTest.php` | `->extra->all()` | 1 |
| `tenants.settings` castato ad array (giro 1): JSON passato a mano codificato due volte; slug sempre generato da HasSlug | `tests/Unit/Models/TenantTest.php` | array; slug atteso `test-tenant` | 2 |
| **Bug**: `getFilamentAvatarUrl()` restituiva `''` senza media (img vuota) | `app/Models/BaseTenant.php` | `null` quando non c'e' l'avatar | 1 |
| **Bug schema**: `oauth_refresh_tokens.access_token_id` creata con `foreignIdFor(OauthAccessToken)`: chiave stringa -> colonna uuid(36), id Passport (80) troncato su connessioni non strict; revoca e rotazione dei refresh token non trovavano nulla | `database/migrations/2020_01_01_000003_create_oauth_refresh_tokens_table.php`, `database/migrations/2026_11_10_000001_fix_access_token_id_on_oauth_refresh_tokens_table.php` (nuova, additiva, idempotente) | `string('access_token_id', 100)`; la nuova porta a varchar le tabelle esistenti | 1 |
| Risposta API logout: messaggio con refuso e intera sessione nel JSON | `app/Http/Controllers/Api/LogoutController.php` | `Successfully logged out.` e `data.user_id` (non piu' `session()->all()`) | 1 |
| Filament 5: `Section::getChildComponents()` costruisce lo schema figlio e vuole il container Livewire; `created_at` e' un `TextEntry`, non un `Field` | `tests/TestCase.php`, `tests/Support/helpers.php`, `tests/Support/helpers-extended.php` | componenti letti da `getDefaultChildComponents()`; ricerca per nome anche su `Entry` | 7 |
| URL della pagina CMS e' `area-personale/notifiche` | `tests/Feature/Filament/Widgets/NotificationsCenterWidgetTest.php` | URL aggiornato | 1 |
| Ruoli assegnati a `Modules\User\Models\User`, il profilo guarda l'utente del progetto (morph class diversa) | `tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php` | ruolo assegnato all'utente di `XotData::getUserClass()` e test su quello | 4 |
| La pagina di login e' del tema con le frasi del progetto | `tests/Feature/LoginTranslationParityTest.php` | verifica CTA inglesi e assenza di chiavi grezze | 1 |
| Chiave `user::password.fields.password_confirmation.label` assente (in it il merge aveva tolto `fields`): label di ripiego dagli attributi di validazione del progetto host (`conferma password`) | `lang/it/password.php`, `lang/en/password.php`, `lang/de/password.php` | sezione `fields` con `password` e `password_confirmation` | 1 |

Rischiosi (74): 49 erano test "can be instantiated" senza asserzioni; ora usano `expect(...)->toBeInstanceOf()`
(`tests/Unit/Models/AdditionalModelsTest.php` 21, `tests/Unit/Datas/DataClassesTest.php` 12,
`tests/Unit/Datas/AdditionalDatasTest.php` 11, `tests/Unit/Console/ConsoleCommandsTest.php` 5). I ~25 restanti sono sparsi
(un test o due per file) e restano da sistemare uno per uno.

##### Rimasti aperti

- `app/Models/Traits/HasTeams.php:211` usa gia' `new Collection($items)->unique()` (sintassi PHP 8.4, preesistente): `php -l` 8.3 locale fallisce, la CI (8.4) no.
- Da verificare alla prossima CI: refresh token (dipende dalla nuova migration), SuperAdminWidget (morph class utente del progetto).

##### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

##### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


<a id="0174-roles-teams-scoping-disabled-by-override-dc4a90f4f9"></a>

## Story: il team scoping dei ruoli e' disattivato da un override di `roles()`

Fonte `stories/0174-roles-teams-scoping-disabled-by-override.md` · stato ready-for-dev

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

#### GitHub (tracciamento)

Repository letto con `cd laravel/Modules/User && git remote -v`:
**`laraxot/module_user_fila5`**.

| Risorsa | Stato | URL |
|---|---|---|
| Issue | DA CREARE | https://github.com/laraxot/module_user_fila5/issues |
| Discussion | DA CREARE | https://github.com/laraxot/module_user_fila5/discussions |

`gh` non e' autenticato in questa sessione e i repository sono privati.

#### Story

Come **responsabile della sicurezza di una piattaforma multi-tenant**, voglio
**che un ruolo assegnato a un utente dentro un tenant valga solo dentro quel
tenant**, cosi' che **l'isolamento fra clienti non dipenda da quale schermata si
sta guardando**.

#### Problema

`config/permission.php:136` dichiara:

```php
'teams' => true,
```

Con `teams` attivo, Spatie applica al `roles()` di ogni modello il vincolo sul
team corrente:

```php
->wherePivot($teamsKey, getPermissionsTeamId())
->where(fn ($q) => $q->whereNull($teamField)->orWhere($teamField, getPermissionsTeamId()))
```

`Modules/User/app/Models/Traits/HasRoles.php:23-30` sovrascrive `roles()` e **quel
vincolo sparisce**:

```php
return $this->belongsToManyX(Role::class, $pivotTable, 'model_id', 'role_id')
    ->where('model_type', self::class);
```

Restano solo `model_id` e `model_type`. Nessun filtro sul team.

Secondo elemento: **nessun punto del codice chiama `setPermissionsTeamId()`**
(unica occorrenza in tutto il repo: un test che legge soltanto il registrar).
Il pannello Filament configura la tenancy (`AdminPanelProvider.php:31`,
`->tenant($tenant_class, slugAttribute: 'slug')`) senza toccare il team id di Spatie.

Le due cose insieme producono lo stato osservato:

| team id corrente | `hasRole('super-admin')` |
|---|---|
| `null` (stato di oggi) | `true` |
| `1` | `false` |
| `10` (tenant `ats`) | `false` |

Tutte le righe di `roles.team_id` valgono `1`.

Quindi oggi il sistema **non nega nulla per errore**, ma per la ragione sbagliata:
il team id non viene mai impostato. La configurazione dice "isolamento per team",
il codice dice "nessun isolamento", e i due sono d'accordo solo per caso.

Due conseguenze, opposte fra loro:

1. **Sicurezza, adesso**: un ruolo assegnato per il team 1 vale in *tutti* i tenant.
   Chi assegna un ruolo dentro un cliente lo sta assegnando ovunque.
2. **Fragilita', domani**: il giorno in cui qualcuno allinea il team id al tenant —
   che e' la cosa corretta con `teams => true` — tutti i controlli di ruolo
   iniziano a rispondere `false` senza sollevare errori. Le funzioni protette da
   `hasRole()` spariscono dalla UI in silenzio. Il primo sintomo osservato sara'
   un pulsante che non c'e' piu', non un messaggio di errore.

#### Utenti e permessi

- **Super-admin**: oggi `hasRole('super-admin')` risponde `true` in ogni tenant.
  E' il comportamento atteso per questo ruolo, ma lo si ottiene per assenza di
  scoping, non per una regola dichiarata.
- **Ruoli di tenant** (tutti gli altri): assegnati dentro un cliente, valgono in
  tutti. E' il difetto vero.
- La story non concede permessi: li restringe. Va pianificata con una misura di
  chi perde cosa, prima di attivarla.

#### Solution Overview

1. **Decidere la semantica**, e scriverla: i ruoli sono per team (tenant) o globali?
   Non e' una scelta tecnica, e oggi non e' dichiarata da nessuna parte.
2. Se sono **per team**: rimuovere l'override di `roles()` (o riscriverlo
   includendo il vincolo sul team, se `belongsToManyX` serve per altro), e
   impostare `setPermissionsTeamId()` nel punto in cui il tenant viene risolto —
   middleware del panel o listener sull'evento di cambio tenant.
3. Prevedere il **ruolo trasversale**: `super-admin` deve valere ovunque. Con Spatie
   si ottiene con `team_id = null` sulla riga del pivot, che il vincolo
   `whereNull($teamField)` ammette esplicitamente. Va migrato il dato esistente:
   oggi tutte le righe hanno `team_id = 1`.
4. Se sono **globali**: portare `'teams' => false` in configurazione e cancellare
   la colonna dal modello mentale. Una configurazione che dichiara una feature non
   usata e' una trappola per il prossimo che la legge e si fida.
5. **Test di regressione prima del cambio**: elencare tutti i punti che chiamano
   `hasRole`, `can`, `hasPermissionTo`, e per ciascuno il comportamento atteso
   dentro e fuori dal tenant.

#### Dev Notes

- L'override e' motivato (`belongsToManyX` e' il pattern del modulo) ma incompleto:
  la story non chiede di abbandonare `belongsToManyX`, chiede di non perdere il
  vincolo che Spatie aggiungeva.
- `self::class` dentro un trait risolve alla classe che lo usa, quindi il filtro
  `model_type` e' corretto: non e' quello il difetto.
- Il difetto e' emerso durante la verifica di un guard `hasRole('super-admin')` su
  un widget Filament del modulo Quaeris (vedi story correlata): il guard funziona
  oggi e smetterebbe di funzionare al primo allineamento del team id.
- Migrazione dati: `roles.team_id` e la colonna team sul pivot `model_has_roles`
  vanno guardate insieme. Il DB non e' in sola lettura qui, a differenza di
  LimeSurvey, ma resta un dato di produzione: nessuna operazione distruttiva.

#### Acceptance Criteria

- [ ] La semantica dei ruoli (per team o globale) e' scritta in un documento del
      modulo, non dedotta dal codice
- [ ] `config/permission.php` e il comportamento reale di `roles()` concordano
- [ ] Se i ruoli sono per team: un utente con ruolo nel tenant A non ha quel ruolo
      nel tenant B, verificato con un test
- [ ] `super-admin` continua a valere in ogni tenant, verificato con un test
- [ ] Nessuna funzione oggi accessibile diventa inaccessibile senza che il
      cambiamento sia elencato nella story
- [ ] `setPermissionsTeamId()` viene chiamato in un solo punto, dichiarato

#### Testing

- Test Pest sui tre casi: ruolo nel tenant corrente, ruolo in un altro tenant,
  ruolo globale (`team_id = null`).
- Prova manuale: stesso utente su due tenant del pannello, verifica della presenza
  o assenza delle azioni protette.
- Prima del merge: censimento dei chiamanti di `hasRole`/`can` con il comportamento
  atteso, allegato alla issue.

#### Blocker

- Il punto 1 e' una decisione di prodotto, non tecnica: senza quella, ogni
  implementazione e' una scommessa.
- Serve una finestra di verifica su dati reali: il cambio tocca l'autorizzazione
  di tutti i moduli, non solo di User.
- `gh` non autenticato: issue e discussion non creabili da questa sessione.

#### Note

- Trovato il 2026-08-07 durante la verifica adversarial di un fix su
  `Modules/Quaeris`. Non e' un difetto di Quaeris: e' del layer di autorizzazione,
  e per questo la story vive in `module:User`.
- Il difetto e' del tipo peggiore: oggi non produce sintomi. Si manifesta solo
  quando qualcuno fa la cosa giusta.


<a id="0177-profile-contract-migration-c47ea1b799"></a>

## Story 2.1: User/Profile Contract Migration — User Module

Fonte `stories/0177-profile-contract-migration.story.md`

**Status**: awaiting-analysis  
**Module**: User (core, used by Lang + others)  
**Pattern**: Replace Quaeris\Profile with Xot\Contracts\ProfileContract  
**Effort**: TBD (depends on scope)  
**Owned by**: TBD (high priority)

#### Rationale

User module contains ProfileContract. Earlier session (Lang fix 2026-09-06) replaced Quaeris\Profile with XotContract globally. Need to verify User module itself exports the correct contract and that all references are updated.

#### Discovery

- Lang module: Replaced Quaeris\Profile with Xot\Contracts\ProfileContract FQCN
- User module: Need to scan for:
  - Old Quaeris\Profile references
  - ProfileContract interface definition
  - FQCN consistency across module

#### Workflow

1. **Scan for Quaeris\Profile**:
   ```bash
   grep -r "Quaeris\\Profile" Modules/User --include="*.php"
   ```

2. **Catalog findings**:
   - Count occurrences
   - Identify files needing update
   - Check if ProfileContract exists + is correct

3. **Create sub-stories if scope > 5 files**:
   - Split by directory (Models, Contracts, Actions, etc.)

4. **Fix**:
   - Replace all `Quaeris\Profile` with `Xot\Contracts\ProfileContract` (or proper FQCN)
   - Update imports
   - Verify type hints

5. **Verify**:
   ```bash
   phpstan analyse Modules/User --no-progress
   pest Modules/User/tests -c Modules/User/phpunit.xml --no-coverage
   ```

#### Success Criteria

- Zero Quaeris\Profile references (grep returns 0 hits)
- PHPStan: 0 errors (post-Cms unblock)
- ProfileContract properly exported
- All consumers (Lang, etc.) still work

#### Notes

- This may be already complete (prior session fixed Lang)
- If complete, mark as "verified clean" and close
- Otherwise, scope the real work needed

#### Related Stories

- **Lang fix (done)**: `Lang/docs/stories/4.1.profile-contract.md` (reference if exists)


<a id="0178-user-passport-create-client-credentials-button-a73681e654"></a>

## STORY — Pulsante "Nuovo cliente OAuth" nella Passport Dashboard

Fonte `stories/0178-user-passport-create-client-credentials-button.md` · stato review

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

#### Contesto

Emerso durante il ripristino del servizio invii automatici dopo il trasloco
server (vedi
[quaeris-bulk-invite-job-resilience.md](../../../laravel/Modules/Quaeris/docs/stories/quaeris-bulk-invite-job-resilience.md)):
l'amministratore di questo server **non ha accesso SSH**. Onboardare un
nuovo cliente (es. un quinto cliente oltre ad ATS/Clara/Smat/Vivaservizi)
richiede oggi 3 passi, di cui uno bloccato:

1. Creare l'account utente — già possibile via UI, nessun problema
2. **Creare le credenziali OAuth con `php artisan passport:client --client`
   — BLOCCATO, richiede SSH**
3. Associare il client all'utente (`user_id`) — già possibile via UI,
   il form di modifica del client OAuth ha già questo campo

#### Problema

##### Perché la pagina "Crea" esistente non basta

`OauthClientResource` ha già una pagina di creazione
(`CreateOauthClient`), ma usa il form generico
(`XotBaseCreateRecord`/`getFormSchemaOld()`): `name`, `user_id`,
`redirect`, `provider` — **nessun campo secret, nessuna logica che lo
generi**. Un client creato da lì avrebbe `secret = null` e non
funzionerebbe mai per autenticarsi. Verificato nel codice: in tutto il
progetto, `Laravel\Passport\ClientRepository` (la classe che genera e
hasha correttamente il secret) è referenziata solo nei file di test,
mai nel codice applicativo.

##### Perché `ExecuteArtisanCommandAction` non è la soluzione giusta

Esiste già un meccanismo per eseguire comandi artisan da UI
(`Modules\Xot\Actions\ExecuteArtisanCommandAction`, usato dalla stessa
Passport Dashboard per `passport:keys`/`install`/`purge`/`hash`), ma:

- Confronta il comando con una whitelist a **stringa esatta**
  (`in_array($command, $this->allowedCommands, true)`). `passport:client
  --client --name="X"` cambia ad ogni cliente (il nome varia), non è
  compatibile con un confronto a stringa fissa senza aprire un problema
  di sicurezza (interpolare un nome arbitrario dentro una stringa di
  comando shell è un rischio di injection reale, verificato:
  `Process::command("php artisan {$command}")` costruisce il comando
  come stringa).
- Anche risolvendo la whitelist, resterebbe comunque un giro non
  necessario: chiamare `ClientRepository::createClientCredentialsGrantClient()`
  direttamente in PHP è più semplice, più sicuro (nessuna
  interpolazione di stringhe in un comando shell) ed è la stessa identica
  logica che il comando artisan invoca internamente (verificato nel
  sorgente vendor di Passport, `ClientCommand::createClientCredentialsClient()`).

#### Solution Overview

Nuovo pulsante "Nuove credenziali" nella Passport Dashboard esistente
(`PassportDashboard.php`, accanto a Passport Keys/Install/Purge/Hash),
gestito da un form Filament che chiede solo il nome del cliente, poi
chiama direttamente:

```php
app(\Laravel\Passport\ClientRepository::class)
    ->createClientCredentialsGrantClient($name);
```

Nessun comando shell, nessuna whitelist da estendere, nessun rischio di
injection. Il `client_id` e il `client_secret` (visibile solo una volta,
Passport v13 salva il secret hashato — stesso comportamento del comando
da terminale) compaiono in una notifica/modale Filament, da copiare
subito.

#### Acceptance Criteria

- AC1: sulla Passport Dashboard compare un'azione "Nuove credenziali" che
  apre un form con un solo campo obbligatorio, il nome del cliente.
- AC2: al submit, viene creato un client OAuth reale con grant
  `client_credentials` (`Laravel\Passport\ClientRepository::
  createClientCredentialsGrantClient()`), verificabile: il record compare
  in `oauth_clients` con un `secret` valorizzato (hashato).
- AC3: `client_id` e `client_secret` in chiaro vengono mostrati **una
  sola volta**, in una notifica o modale Filament — non salvati in
  nessun log, non recuperabili una seconda volta dalla UI (coerente con
  l'hashing di Passport v13).
- AC4: l'azione è visibile ed eseguibile **solo da utenti con ruolo
  `super-admin`** (pattern esistente nel progetto,
  `hasRole('super-admin')` — vedi `SurveyPdfPolicy.php`,
  `RegenImg2.php`, e la story
  `quaeris-question-chart-edit-button.md`).
- AC5: nessun comando shell eseguito — verificabile leggendo il codice
  dell'azione, nessuna chiamata a `Process::`/`Artisan::call` con un
  nome interpolato.
- AC6: il client creato è immediatamente utilizzabile: un test end-to-end
  (anche solo manuale) con quel client_id/secret contro `/oauth/token`
  restituisce un access token valido.
- AC7: Pest: (a) il client creato ha `client_credentials` grant e un
  secret hashato non nullo; (b) l'azione è nascosta/non eseguibile per un
  utente non super-admin; (c) il nome è obbligatorio (validazione form).
- AC8: PHPStan pulito sui file toccati.

#### Tasks/Subtasks

- [x] Task 1: aggiunta l'azione "Nuove credenziali" a `PassportDashboard.php`
      con form (campo nome) e chiamata diretta a
      `ClientRepository::createClientCredentialsGrantClient()`
- [x] Task 2: client_id/client_secret mostrati in una notifica Filament
      persistente (`->persistent()`) dopo la creazione, una tantum
- [x] Task 3: gating `hasRole('super-admin')` sull'azione — sia in
      visibilità (`->visible()`) sia in esecuzione (`Assert::true(...)`
      dentro l'`->action()`, difesa in profondità)
- [x] Task 4: test Pest — AC7(a) coperto ed eseguito (verde); AC7(b)/(c)
      (visibilità dell'azione per super-admin/non-super-admin) scritti ma
      **bloccati da un problema preesistente del DB di test**, non
      causato da questa story: vedi Dev Notes
- [x] Task 5 (parziale): verificato dal vivo dall'utente in locale —
      il pulsante crea davvero un client `client_credentials` (screenshot,
      notifica con client_id/secret coerente), l'abbinamento tramite il
      campo `user_id` sull'edit del client OAuth funziona ed è stato
      confermato anche via query diretta sul database (`user_id`
      valorizzato correttamente sull'utente scelto). **Non ancora
      verificato**: una vera richiesta a `/oauth/token` con quelle
      credenziali — bloccato dall'assenza delle chiavi Passport in locale
      (story `quaeris-bulk-invite-job-resilience.md`, stesso problema
      noto). Da chiudere quando le chiavi saranno disponibili (locale o
      produzione).

#### Dev Notes

- **Blocco test preesistente, scoperto durante Task 4**: la tabella
  `profiles` nel DB di test (`geek_quaeris_backup_server_23_10_2025_test`,
  uno snapshot di ottobre 2025) non ha la colonna `uuid`, aggiunta da
  migration successive (2026-04-28 modulo User, 2026-08-06 modulo
  Quaeris) mai applicate a quel DB. Il mount di una pagina Filament crea
  un `Profile` per l'utente autenticato e fallisce con `Unknown column
  'uuid' in field list`. Verificato che le migration dichiarano
  davvero la colonna — il DB di test è semplicemente indietro, non un
  problema del codice di questa story. Fix (una `migrate` sul DB di
  test condiviso) fuori scope: non isolato a questa story, potenziale
  impatto su altri test in corso. I 2 test AC7(b)/(c) sono scritti,
  con il corpo reale commentato (non cancellato) e uno
  `Assert::markTestSkipped()` che spiega il blocco — riattivabili non
  appena il DB di test viene risincronizzato.
- **Non in scope**: rivedere l'accesso all'intera Passport Dashboard
  (oggi nessun controllo di ruolo esplicito trovato sulla pagina — anche
  `passport:keys`/`install`/`purge`/`hash` sono apparentemente
  raggiungibili da qualunque utente autenticato sul pannello). Gap
  preesistente, più ampio di questa story — da valutare a parte se
  serve.
- Lock prima di ogni edit: `bash bashscripts/lock/lock.sh <path> <task-id> <agent-id>`.

##### References

- [Source: laravel/Modules/User/app/Filament/Clusters/Passport/Pages/PassportDashboard.php#L146-L151]
  pattern esistente per le azioni Passport (passport_keys), da seguire
  per coerenza
- [Source: laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource.php#L39-L51]
  form generico esistente, senza generazione secret — perché non basta
- [Source: laravel/vendor/laravel/passport/src/Console/ClientCommand.php]
  logica originale del comando artisan, `--client` non richiede altre
  domande interattive oltre al nome se passato come opzione
- [Source: laravel/vendor/laravel/passport/src/ClientRepository.php#L141]
  `createClientCredentialsGrantClient(string $name): Client`
- [Source: laravel/Modules/Xot/app/Actions/ExecuteArtisanCommandAction.php]
  whitelist esistente, perché non è la via giusta per questo caso
- [Source: laravel/Modules/Quaeris/app/Console/Commands/AssociatePassportClientToUser.php]
  passo 3 (associazione utente), già possibile via UI oggi

#### Dev Agent Record

##### Agent Model Used

Claude Sonnet 5

##### Completion Notes List

- Story creata 2026-09-03, nata durante il ripristino del servizio invii
  automatici (vedi story collegata) — l'utente non ha accesso SSH al
  server nuovo e ha bisogno di poter onboardare futuri clienti dalla UI.
  Verificato nel codice che la via "whitelist di comandi shell" non è
  adatta (nome cliente dinamico, rischio injection) — la via corretta è
  chiamare `ClientRepository` direttamente in PHP.
- **Decisione 2026-09-03**: azione rinominata da "Nuovo cliente" a "Nuove
  credenziali" — coerente con la terminologia già usata dall'utente in
  `extras/passport_tutorial_txt`. Confermato di NON unire questo passo
  con l'associazione all'account (passo 3): tenerli separati permette in
  futuro di revocare l'abbinamento credenziali↔account senza toccare le
  credenziali stesse, e riduce il rischio di perdere il secret (mostrato
  una tantum) distraendosi con la scelta dell'utente nello stesso form.
- **Implementazione 2026-09-03**: Task 1-4 completati. PHPStan pulito su
  produzione e test. Scoperto durante il Task 4 (non un difetto di
  questa story) che il DB di test è uno snapshot di ottobre 2025, indietro
  di alcune migration reali — vedi Dev Notes. Task 5 (verifica manuale
  end-to-end) resta da fare, richiede l'accesso al pannello reale.
- **Verifica manuale 2026-09-03 (locale)**: l'utente ha usato il pulsante
  dal vivo, creazione riuscita (screenshot), abbinamento tramite `user_id`
  confermato anche via query diretta sul DB. Durante la prova sono emerse
  due scoperte **indipendenti da questa story**, non ancora tracciate in
  una story/issue propria — segnalate all'utente, decisione in sospeso:
  1. `UserResource\RelationManagers\ClientsRelationManager.php` mostra i
     client di un utente tramite la relazione `clients()` (`owner_id`/
     `owner_type`, polimorfica), ma la sua stessa azione
     "associateExistingClient" scrive su `user_id` — le due colonne non
     sono sincronizzate, quella tab mostra sempre una lista
     vuota/incompleta indipendentemente da abbinamenti reali fatti altrove
     (verificato: nessun punto della logica applicativa reale legge
     `owner_id`/`owner_type` su `OauthClient`, solo quella tab — bug
     cosmetico, non funzionale).
  2. Sul server di produzione, la lista completa "Client OAuth" mostra
     solo i 4 client di default creati da `passport:install` (Personal
     Access Client, Password Grant Client) — **nessuno dei client_id
     storici usati dai clienti reali (ATS/Clara/Smat/Vivaservizi, con
     credenziali negli script `extras/`) risulta presente**. Ipotesi in
     discussione con l'utente: il database sulla connessione `user`
     (dove vive `oauth_clients`, separata dal DB applicativo principale)
     potrebbe non essere stato ripristinato da un backup reale durante il
     trasloco server, a differenza del DB principale.

##### File List

- `laravel/Modules/User/app/Filament/Clusters/Passport/Pages/PassportDashboard.php` (modificato — nuova azione `new_credentials`)
- `laravel/Modules/User/lang/it/passport_dashboard.php` (modificato — nuove chiavi `actions.new_credentials`, `fields.client_name`, `messages.credentials_created`)
- `laravel/Modules/User/lang/en/passport_dashboard.php` (modificato — stesse chiavi, EN)
- `laravel/Modules/User/tests/Feature/Filament/Clusters/Passport/Pages/PassportDashboardNewCredentialsTest.php` (nuovo — AC7a verde, AC7b/c skip per blocco DB di test)

#### GitHub (tracciamento)

Repository del modulo, letto con `cd laravel/Modules/User && git remote -v`:
**`laraxot/module_user_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue (modulo) | aperta | https://github.com/laraxot/module_user_fila5/issues/85 |
| Issue (root, mirror) | aperta | https://github.com/laraxot/base_quaeris_fila5/issues/181 |
| Issue correlata (gestione manuale associazione client↔utente, 2026-09-15) | aperta | https://github.com/laraxot/module_user_fila5/issues/97 |
| Issue correlata (bottone "Nuove credenziali" scomparso, cancellato da commit 9d2362d94, 2026-09-15) | aperta | https://github.com/laraxot/module_user_fila5/issues/98 |


<a id="0179-user-profile-volt-instanceof-wrong-user-class-5fd5ec800f"></a>

## STORY — ProfileEditVoltComponent controllava instanceof contro la classe User sbagliata

Fonte `stories/0179-user-profile-volt-instanceof-wrong-user-class.md` · stato review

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

#### Contesto

Emersa due volte, in modo indipendente, in due sessioni concorrenti lo stesso
giorno (2026-09-03/04): un `phpstan analyse Modules` di routine segnalava 4
errori `cast.string` / `argument.type` / `method.nonObject` su
`ProfileEditVoltComponent.php` (mount/updateProfile/updatePassword/deleteAccount).

#### Problema

`config/auth.php`:

```php
//'model' => env('AUTH_MODEL', Modules\User\Models\User::class),
'model' => Modules\Quaeris\Models\User::class,
```

Il model di auth reale e' `Modules\Quaeris\Models\User`, non
`Modules\User\Models\User`. Le due classi sono **sorelle**, entrambe
`extends Modules\User\Models\BaseUser` — non genitore/figlio.

`ProfileEditVoltComponent.php` faceva `Assert::isInstanceOf($user,
\Modules\User\Models\User::class, ...)` in tutti e 4 i metodi — **sempre
falso** per l'utente autenticato reale. In 3 metodi su 4 l'errore era
mascherato da un `/** @var User $user */` inline (pattern che le istruzioni
stesse di PHPStan vietano esplicitamente: "Do not use assert() or inline @var
PHPDoc tag to override PHPStan's inferred type") — l'assert falliva comunque
a runtime, l'override serviva solo a zittire l'analizzatore. Il quarto metodo
(`deleteAccount`) non aveva l'override ed e' quello che ha fatto emergere i
4 errori PHPStan che hanno acceso l'indagine.

**Effetto a runtime**: ogni tentativo reale di aggiornare il profilo,
cambiare password o cancellare l'account finiva nel blocco `catch`
generico — verosimilmente non funzionante per nessun utente autenticato in
produzione.

#### Come e' stata risolta (due volte, riconciliata)

Una sessione ha corretto il file nella sua working tree e committato
(`module_user_fila5@d4647f7e`, versione piu' snella del file, senza i blocchi
`Log::error` estesi). Una seconda sessione (questa), partita da una working
tree che aveva gia' una riscrittura del file piu' ricca (con logging
strutturato) non derivata da quel commit, ha trovato lo stesso bug
indipendentemente (misurando `config/auth.php` da zero) e applicato lo stesso
principio di fix alla propria versione del file, preservando il logging gia'
presente:

- Narrowing contro `BaseUser` (l'antenato comune reale), non `User`, in tutti
  e 4 i metodi — con `if (! $user instanceof BaseUser) { throw new
  RuntimeException(...); }`: `instanceof` nativo narrowa per PHPStan senza
  bisogno di `@var`, a differenza di `Assert::isInstanceOf()` (nessun bridge
  `phpstan-webmozart-assert` installato in questo progetto).
- Rimossi tutti gli override `@var User $user` (compresi 2 aggiunti per
  errore da questa sessione stessa nel primo giro, prima di scoprire il fix
  gia' committato altrove — vedi Dev Agent Record).
- Query di unicita' email: da `User::where(...)` (classe concreta
  hardcoded) a `$user::where(...)` (late static binding sull'istanza gia'
  narrowata).
- `BaseUser.php`: aggiunta `@property string $id` (mancante, presente solo
  sulla sottoclasse `User`); 5 `@property \DateTime|null` corrette in
  `Carbon|null` (Eloquent castta davvero a Carbon, il docblock mentiva).
- `$user->password` e' `string|null` su `BaseUser` (giustamente, non tutti
  gli utenti hanno una password hash — es. social login): aggiunto un vero
  controllo `null === $currentHash` prima di `Hash::check()` invece di un
  altro `@var`/assert non narrowante.

#### Acceptance Criteria

- AC1: nessun controllo `instanceof`/`Assert::isInstanceOf` contro
  `Modules\User\Models\User` in `ProfileEditVoltComponent.php` — solo contro
  `BaseUser` (l'antenato comune reale).
- AC2: nessun `@var User $user` (o annotazione equivalente) usato per
  aggirare il narrowing di PHPStan su questo file.
- AC3: `phpstan analyse Modules/User` pulito.
- AC4: `BaseUser.php` dichiara `@property string $id` e usa `Carbon|null`
  (non `\DateTime|null`) per i campi data.
- AC5 (non verificato in questa sessione — DB di test con nota separata,
  vedi [[env-sqlite-manca-suite-non-eseguibile]]): un test Pest end-to-end
  che autentica un utente reale (`Modules\Quaeris\Models\User`) e chiama
  `updateProfile()`/`updatePassword()`/`deleteAccount()` deve passare senza
  finire nel catch generico.

#### Tasks/Subtasks

- [x] Task 1: narrowing `BaseUser` nei 4 metodi, rimosso `@var User`
- [x] Task 2: `$user::where()` al posto di `User::where()` hardcoded
- [x] Task 3: `BaseUser.php` — `@property string $id` + 5x `Carbon|null`
- [x] Task 4: null-check reale su `$user->password` prima di `Hash::check()`
- [x] Task 5: PHPStan pulito su `Modules/User` (verificato, 0 errori)
- [ ] Task 6: AC5, test Pest end-to-end — bloccato, vedi Dev Notes

#### Dev Notes

- **Suite Pest non affidabile su questo modulo in questa sessione**: con
  `.env.testing` presente e DB `_test` raggiungibile, 417/813 test passano
  ma 396 falliscono con `A facade root has not been set.` /
  `Target class [config] does not exist.` **anche su file mai toccati e in
  isolamento** (verificato: `SendNotificationActionTest.php` nel modulo
  Notify, zero relazione con questo fix, stesso identico fallimento). Non
  diagnosticato in questa sessione — vedi memoria second-brain
  `env-sqlite-manca-suite-non-eseguibile.md` (aggiornata 2026-09-04). AC5
  resta aperto per questo motivo, non per un difetto del fix.
- **Collisione multi-sessione reale su questo file**: vedi commit
  `module_user_fila5@d4647f7e` (altra sessione, versione piu' snella del
  file) e questo stesso fix (versione con logging esteso). Le due versioni
  del file **non sono state riconciliate a livello di riga**: restano due
  varianti dello stesso principio di fix, applicate a due basi di codice
  locali diverse. Chi tocca ancora questo file deve rileggerlo prima di
  editare, non assumere quale delle due versioni sia "quella buona" —
  entrambe lo sono, per il proprio insieme di feature circostanti.
- Root cause reale del bug, non solo sintomo PHPStan: `config/auth.php`
  verificato riga per riga, non per sentito dire.

##### References

- [Source: laravel/config/auth.php#L71-L72] — model di auth reale
- [Source: laravel/Modules/Quaeris/app/Models/User.php] — `class User
  extends BaseUser` (sorella, non figlia, di `Modules\User\Models\User`)
- [Source: module_user_fila5@d4647f7e] — fix indipendente della stessa
  sessione gemella, stessa diagnosi, versione del file piu' snella

#### Dev Agent Record

##### Agent Model Used

Claude Sonnet 5

##### Completion Notes List

- **Errore proprio, corretto nella stessa sessione**: il primo giro di
  lavoro (partito solo da `phpstan analyse Modules`, senza controllare
  `git log`/`docs/chat` prima di editare) ha aggiunto 2 `@var User $user`
  per zittire i 4 errori PHPStan — esattamente l'anti-pattern che questa
  story esiste per rimuovere. Scoperto rileggendo `docs/implementation-
  artifacts/sprint-status.yaml` (entry gia' presente da un'altra sessione)
  e verificando `git diff HEAD` sul repo del modulo User, che ha git proprio
  (non submodule): la working tree era gia' indietro rispetto a un fix
  reale committato altrove. Rimossi i 2 `@var` propri e applicato il fix
  corretto (BaseUser, non un cast cosmetico) alla versione locale del file.
- Verificato indipendentemente `config/auth.php` da zero (non fidandosi
  della sola diagnosi altrui) prima di procedere — confermato: stessa
  conclusione.

##### File List

- `laravel/Modules/User/app/View/Pages/ProfileEditVoltComponent.php` (fix)
- `laravel/Modules/User/app/Models/BaseUser.php` (fix docblock: `$id` +
  `Carbon|null`)

#### Aggiornamento 2026-09-10 (subagent-quaeris-user, terza occorrenza indipendente)

Task assegnato come "4 errori PHPStan cast.string/argument.type/method.nonObject
su `ProfileEditVoltComponent.php`" (righe 142/348/353/362), senza riferimento a
questa story. Prima di editare, cercata story esistente sul tema (procedura
BMAD obbligatoria) — trovata questa. La working tree di **questa** sessione
aveva ancora il bug originale (`Assert::isInstanceOf($user,
\Modules\User\Models\User::class, ...)` sempre falso a runtime, mascherato da
`/** @var User $user */` in 3 metodi su 4, `deleteAccount()` senza override e
quindi quello che emergeva su PHPStan) — conferma che il fix descritto sopra
non era ancora arrivato in questa copia del modulo (git repo proprio per
modulo, non submodule; vedi nota "Collisione multi-sessione reale" sopra).

**Primo errore proprio**: nel primissimo giro, senza aver ancora letto questa
story, ho aggiunto `/** @var User $user */` a `updateProfile()` e
`deleteAccount()` per zittire PHPStan — esattamente l'anti-pattern che AC2 di
questa story vieta. Trovata la story cercando `phpstan` in
`Modules/User/docs/stories/` come da procedura, riletta, rimossi i 2 `@var`
propri e applicato il fix corretto.

Fix applicato (stesso principio della sezione sopra, adattato a questa
versione del file con logging esteso):

- Tutti e 4 i metodi (`mount`, `updateProfile`, `updatePassword`,
  `deleteAccount`): `Assert::isInstanceOf($user, User::class, ...)` →
  `if (! $user instanceof BaseUser) { throw new InvalidArgumentException(...); }`
  (narrowing nativo, nessun `@var` residuo). Import `Modules\User\Models\User`
  sostituito con `Modules\User\Models\BaseUser`.
- `updateProfile()`: `User::where('email', ...)` (classe hardcoded) →
  `$user::where('email', ...)` (late static binding sull'istanza narrowata).
- `updatePassword()` e `deleteAccount()`: `$user->password` su `BaseUser` è
  `string|null` (non tutti gli utenti hanno hash — social login). Aggiunto
  `$currentPasswordHash = $user->password; if (null === $currentPasswordHash) {
  throw new InvalidArgumentException(...); }` prima di ogni `Hash::check()`,
  al posto del cast/assert non narrowante.
- **Non è stato necessario** toccare `BaseUser.php`: a differenza di quanto
  registrato sopra (Task 3, "`@property string $id` mancante"), in questa
  copia del modulo `$id` risolve già a un tipo utilizzabile per PHPStan senza
  docblock aggiuntivo — verificato empiricamente (0 errori senza modificare
  `BaseUser.php`), non per assunzione.

Verifica: `cd laravel && ./vendor/bin/phpstan analyse
Modules/User/app/View/Pages/ProfileEditVoltComponent.php --no-progress
--memory-limit=-1` → `[OK] No errors` (da 4 errori). `php -l` pulito.

File toccati in questo aggiornamento: solo
`laravel/Modules/User/app/View/Pages/ProfileEditVoltComponent.php`.


<a id="0188-phpstan-cleanup-user-fc092db639"></a>

## [STORY] PHPStan cleanup modulo User

Fonte `stories/0188-phpstan-cleanup-user.story.md` · stato done-with-blocker

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan cleanup modulo User (scopo prima dell'errore)"
type: story
status: done-with-blocker
priority: medium
created: 2026-10-06
updated: 2026-12-16
module: User
~~~

</details>

#### User Request

> «sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalita', non sull'errore;
> aumenta la qualita' del codice; usa enum al posto delle costanti».

Gruppo: `User` — 108 errori in 43 file (`laravel/Modules/User/**`), livello `max`.

#### Analysis

Ogni segnalazione e' stata letta come sintomo dello *scopo* del codice, non come riga da zittire.

| Area | Scopo del codice | Cosa diceva l'errore davvero |
|------|------------------|------------------------------|
| Migrazione `2026_10_05_174817_create_permission_tables` (+ 2 copie legacy) | Creare le tabelle Spatie **con i nomi di `config/permission.php`** (immutabili: `model_has_permission`, ...) | `config()` e' `mixed`: i `@var` inline erano finti e PHPStan (`treatPhpDocTypesAsCertain: false`) non li accetta. Serve restringere il tipo a runtime |
| `FetchUserApiTokenCommand` | Emettere un token di debug; utente assente => messaggio + exit code 2 | `$user_class` inutilizzato rivelava che `getUserByEmail()` (lancia eccezione) aveva reso **morto** il ramo "User not found" |
| `OauthAccessTokenResource` (bulk revoke) | Dire all'admin *quanti* token ha revocato | `$count` calcolato e mai mostrato: la lang `it` ha gia' `:count token revocati`, mancava il parametro |
| `ChangeTypeCommand` | Messaggio "User type changed to '<label>'" | `$labelString` assegnato 2 volte; label `null` produceva stringa vuota |
| `InteractsWithTenant::tenant()` | Relazione `belongsTo` | Caricava il tenant di sessione per poi scartarlo: side effect inutile in una relazione (che non dipende dalla sessione) |
| `Login/FailedLoginListener` | Registrare l'accesso in `authentications` | `$log` serviva solo alle notifiche, disattivate (commento aggiornato) |
| `ProcessCallbackController`, `UpgradeController`, `Assign{Role,Tenant}Command` | - | Variabili/query morte (`UpgradeController` caricava TUTTI gli utenti per niente; la route e' commentata) |
| `UserSeeder::seedSystemTeams` | Creare 5 team di sistema | 5 variabili mai lette: ora il conteggio loggato deriva dai team davvero creati |
| `Confirm` (Livewire) | `->extends('pub_theme::layouts.auth')` | Un `@var View` (contratto) mentiva sul tipo: `view()` ritorna `Illuminate\View\View`, che ha la macro Livewire |
| Test "has X" senza assert | Verificare l'esistenza di metodi/proprieta'/relazioni/hash password | Il nome prometteva un assert, il corpo no (test vuoti = falsi verdi). Ora asseriscono davvero |
| Helper test `enableTwoFactorForUser` | Abilitare 2FA con eventuali override | `$attributes` ignorato: ora e' applicato con `forceFill` |
| Costanti di classe | Tipizzate (`typeCoverage.constantTypeCoverage`) o enum se sono un insieme di valori | Vedi AC enum |

##### Decisioni enum

- `NameSearchEnum` (`before`/`after`): erano i nomi dei metodi `Stringable` chiamati dinamicamente (`->$searchMethod()`) + `validateSearchMethod()` duplicato in 3 classi. Con l'enum lo stato non valido non e' rappresentabile.
- `DefaultRoleId` (1/2/3): sostituisce `Role::ROLE_ADMINISTRATOR|OWNER|USER` (consumatore unico: `RoleTest`; il resto e' codice commentato).
- `FetchUserApiTokenExitCode` (1/2): exit code del comando.
- `UserType::API|WEB`: erano nomi di guard (`config/auth.php`), usati una volta ciascuno nel `match`: **eliminati** (inline `'web'`/`'api'`), non sono un dominio dell'enum.
- `FREE_STARTING_CREDITS` (500) e `DEFAULT_NAME` (colonne Filament): parametri di configurazione, restano costanti **tipizzate** (stesso pattern del modulo UI).

#### Acceptance Criteria

- [x] Tutte le 108 segnalazioni analizzate partendo dallo scopo del codice (chiamanti + doc + history)
- [x] Nessun `@phpstan-ignore*`, nessun `@var` bugiardo, nessun cast/assert finto, `phpstan.neon` intatto
- [x] Nomi tabelle permission sempre da `config('permission.table_names.*')` (config non toccata)
- [x] Costanti che sono insiemi di valori => backed enum (3 nuovi enum), aggiornati tutti i consumatori
- [x] Nessun file cancellato/spostato/rinominato; duplicati segnalati, non toccati
- [x] Test "vuoti" ora con assert reali
- [x] `php -l` OK su tutti i file toccati
- [ ] `phpstan analyse Modules/User` a 0: **restano 4** `classConstant.nativeTypeNotSupported` (vedi sotto), bloccati da una decisione fuori scope

#### Blocker (decisione umana)

`laravel/composer.json` dichiara `"php": "^8.2"` => PHPStan deduce PHP minimo 8.2 e segnala come errore ogni costante con tipo nativo
(`classConstant.nativeTypeNotSupported`), mentre senza tipo scatta `typeCoverage.constantTypeCoverage`. Le due regole sono in conflitto finche' il vincolo e' `^8.2`.
Il runtime e' 8.4: serve alzare a `^8.3`/`^8.4` (file fuori scope User, tocca tutti i moduli). Errori residui in User:
`Listeners/AssignFreeCreditsListener.php:21`, `app/Listeners/AssignFreeCreditsListener.php:21`, `UserColumn.php:27`, `SingleRoleSelectColumn.php:25`.

#### GitHub (tracciamento)

- Issue: https://github.com/laraxot/base_techplanner_fila5/issues/34 (tracking «PHPStan level max: percorso verso zero errori su Modules/»; ogni commit di questo lavoro cita il link)
- Discussion: TODO

#### Ripresa 2026-11-17 — baseline 8 errori, 4 in User

`phpstan analyse Modules` (cache pulita, via `heavy-slot.sh`): 8 errori in 5 file. Quattro in User, quattro nel trait `Rating/HasRating` (vedi sotto).

| File | Scopo del codice | Cosa diceva l'errore davvero | Esito |
|------|------------------|------------------------------|-------|
| `Http/Livewire/Team/Change.php:45` | Componente legacy del selettore team (sostituito da `TeamChangeWidget`, nessun importatore): popola `$teams` per la view | `$teams` e' `list<...>` perche' Livewire deve serializzare un array JSON, non un oggetto; `->values()->all()` e' una lista solo a runtime, PHPStan non la vede | `array_values(...)`: la normalizzazione esiste davvero e il tipo dichiarato resta stretto |
| `tests/Feature/Filament/Pages/CreateUserTest.php` etichetta/titolo | Garantire che la pagina di creazione abbia un'etichetta e un titolo | `assertNotNull` su `string\|Htmlable` e' sempre vero: il test non provava nulla | Verifica testo non vuoto (Htmlable → `toHtml()`) |
| idem, "basic form functionality" | Garantire che la pagina abbia un form che funziona | `method_exists($page,'form')` e' vero per ereditarieta': nessuna protezione dal rischio reale (Form vuoto = pagina vuota senza errori) | `UserResource::getFormClass()` e' un `XotBaseResourceForm` con `getFormSchema()` non vuoto |

Verifica: `php -l` OK; PHPStan sui 2 file `[OK]`; a cache pulita **0 errori in User**; Pest (scratch DB): 18 passati incl. i 3 test riscritti.
Pint (preset `laravel`) riscriveva stile Yoda e `new X;` fuori dal perimetro del fix: ripristinato a mano. **Non lanciare `pint` sui file senza controllare il diff**: il codebase usa Yoda.

##### Difetti trovati (non erano segnalazioni PHPStan)

1. **`tests/TestCase.php::connectionsToTransact()`**: `'fixcity'` nella lista condivisa tra i progetti del monorepo; dove il modulo Fixcity non e' attivo `connection('fixcity')` lanciava *not configured* e **nessun test User partiva** (198 file). Stesso bug gia' risolto in `Notify/tests/TestCase.php` togliendo il nome; qui si saltano i nomi senza configurazione (resta valido dove `fixcity` esiste). Zero effetto sulle connessioni configurate.
2. **`bashscripts/tools/pest-scratch-db.sh`** non esporta `DB_USERNAME_USER`/`DB_PASSWORD_USER` (vuoti in `.env`, letti senza fallback da `config/database.php:97`): la connessione `user` fallisce con `Access denied for user ''`. Workaround usato: esportarli da `DB_USERNAME`/`DB_PASSWORD` per quella sola esecuzione. Da sistemare nel tool.
3. Il `migrate --force` nel `setUp` di `TestCase` (solo su DB scratch) inciampa in `Class "CreatePostViewsTable" not found`: una migrazione con classe nominata non risolvibile; il primo test di ogni processo ne paga il costo. Da trovare (modulo owner probabile: Blog/Cms).
4. **`Feature/Filament/Resources/UserResourceTest.php`**: 8 test leggono `section01`/`section02`, ma `UserForm` ora e' `main → Grid → UserSection`. Test rimasti indietro rispetto al refactor del form: vanno riscritti sullo schema vero, non adattati alla cieca.

##### Rating / Xot: pivot tipizzato di `morphToManyX` (chiuso a fine sessione)

Un altro agente (sessione concorrente, nessun lock) aveva iniziato a tipizzare `Xot/RelationX::morphToManyX()` con `@template TPivot` + parametro `pivotClass:` e a passare `RatingMorph::class` da `Rating/HasRating`. Si e' fermato a meta' (file immobili da 10+ minuti): la modifica spostava gli errori (6 `return.type` a `RelationX.php:120` + 1 `method.childReturnType` su `Blog\Article::ratings()`). Completata da questa sessione, senza riscrivere il suo lavoro:

| Punto | Scopo | Causa dell'errore | Correzione |
|-------|-------|-------------------|------------|
| `RelationX::morphToManyX()` `@return` | Relazione morph N:M col pivot **dedotto** per convenzione, oppure **esplicito** (`RatingMorph` ha `user_id`/`points`) | Nel ramo `pivotClass === null` il pivot e' `MorphPivot`, non `TPivot`: PHPStan non puo' unificarli | `($pivotClass is null ? MorphPivot : TPivot)`: provato prima in un file di prova fuori dal repo, poi applicato (solo docblock) |
| `HasRatingContract::ratings()` | Contratto degli host con rating | `$this` non e' ammesso come `TDeclaringModel` in un'interfaccia e `Model` e' invariante: l'implementazione `$this` risultava incompatibile | `covariant Model` (stesso schema di `UserNotificationsContract`) |

Chiamanti di `morphToManyX`: `HasRating` (esplicito) e `XotRelationManageStatesCoverageTest` (dedotto), entrambi coperti.
Nuovo test `Rating/tests/Unit/HasRatingPivotTest.php`: `ratings()` usa `RatingMorph` come pivot (1 passato, senza DB). Nota: una versione in stile funzionale con `uses(TestCase::class)` era rossa/ridondante perche' `Modules/Rating/tests/Pest.php` non viene caricato quando Pest parte da `laravel/` mentre la regola PHPStan lo da' per applicato: i test del modulo restano a classe, come i fratelli.

**Esito:** `phpstan analyse Modules` a cache pulita = **0 errori** (8 → 0).

##### Strumenti condivisi: la radice puntava a un altro progetto

`bashscripts` e' un symlink a `../base_ptvx_fila5/bashscripts/`; `md-filenames.py` e `claims-open.py` calcolavano la radice con `Path(__file__).resolve()` (segue il symlink): da techplanner elencavano 1674 `.md` e lock/claim **di ptvx**, e un `apply` avrebbe rinominato file di un altro progetto. Ora la radice e' il git toplevel del cwd (`MD_FILENAMES_ROOT` per forzarla). Misurato: techplanner 2127 violazioni di nome `.md` (User 772, Notify 410, Themes/docs 283, UI 147, Lang 119, Cms 93, Geo 61…), ptvx invariato a 1674. Altri 4 script Python (`docs-organizer.py`, `fix-module-root-hygiene.py`, `release/go-live-gate.py`, `worklog/worklog.py`) usano lo stesso schema: da verificare prima di usarli qui.

##### Aperto (non eseguito di proposito)

- Rinomina di massa dei `.md` e miglioramento dei prompt in `bashscripts/docs/prompts`: altri agenti li stavano gia' modificando in massa (126 file prompt toccati in 30 minuti; commit Activity di 1189 file; 783 modifiche non committate): un `apply` ora collide e salterebbe quasi tutto come «sporco». Da fare quando il repo e' quieto: `python3 -I bashscripts/tools/docs/md-filenames.py plan` poi `apply --only <modulo>` un modulo alla volta.
- 9 lock di sessioni vecchie (~11 giorni) in `Themes/Two`, `config`, `Seo`: stantii, non rimossi (decide l'utente).
- Difetti 2, 3, 4 sopra (tool scratch, migrazione `CreatePostViewsTable`, `UserResourceTest`).

##### Chiusura 2026-11-17 (sera): detriti di merge e risultato a freddo

Issue: https://github.com/laraxot/base_techplanner_fila5/issues/34

**Risultato:** `phpstan analyse Modules` a cache pulita = **0 errori, exit 0** (16:49), dopo aver riparato i residui del merge. I tre agenti di sessione hanno tolto le annotazioni `@phpstan-ignore` dove nascondevano un difetto reale: UI (48 tolte, test dei modelli opzionali Asset/Theme/Component, mai esistiti in UI), Geo (8 su 10, `GeographicalScopes` con binding al posto dell'interpolazione SQL), Xot (2: generics di `CheckAccessorTwinsCommand` e `method.staticCall` in `FilamentSchemaCoverage`, il ramo «form» ora esegue davvero gli schemi).

**Causa dei detriti:** `bashscripts/git/subtrees/merge_remote_repo_2.sh laraxot` (deprecato, 7 istanze) esegue `commit -am "."` + merge `--allow-unrelated-histories` + push in ogni repo di modulo: committa e spinge marker di conflitto e lascia `MERGE_HEAD` stantio (User 367 conflitti, Geo 1181, UI 30, Xot 8). Un secondo attore toglie i marker lasciando i due lati concatenati.

**Come ho risolto (a mano, hunk per hunk, regola `laraxot-git-conflicts`):**

| Cosa | Scelta | Perche' |
|------|--------|---------|
| Notify: 7 file PHP + 3 test/lang | lato con `Assert::string` in `TestMailtrap`; costanti in `CheckMailDnsAction` (usate nel corpo); lang in forma espansa | il lato scartato era codice morto o piu' debole |
| Rating: `HasRating`, `HasRatingContract` | `pivotClass: RatingMorph::class` e `covariant Model` | evita `generics.notSubtype`; il contratto e' tornato alla forma `$this` due volte dopo i merge |
| Employee: `EmployeeTest` | riscritto in avanti dal commit pre-merge `81b7d24` (18 test) | la versione unita aveva `toBeTrue()` e `toBeFalse()` sullo stesso oggetto e subordinati mai creati |
| User: 33 lang `it` con chiavi duplicate | ricostruiti dagli stage dell'indice (`:2` locale, `:3` upstream), priorita' al locale + chiavi solo-upstream | 28 su 33 identici a cio' che l'app valutava gia' |
| User: `CreateUserTest`, `PermissionTest`, `UserTest`, `TenantTest`, `BaseTenantKeyTest`, `passport_stats` | `use` deduplicati, import ripristinati, `new Tenant;` (forma prevalente nel codebase: 141 contro 52), `return []` morto tolto | detriti dell'unione |

**Decisioni per l'utente (non prese da me):**
1. `lang/it/users.php`: 12 etichette in conflitto, tenuto il locale (`Nome` / `Nome e cognome`, `E-mail` / `Email`, `Team attuale` / `Team corrente`...). Se prevale l'upstream va ribaltato.
2. Fermare o no lo script di merge: l'utente ha risposto «FA ALTRO», quindi non l'ho toccato. Finche' gira i marker tornano e i remoti `laraxot/module_*` ricevono commit con marker.
3. Repo a meta' merge (User, Geo, UI, Xot): abortire o chiudere il merge; da li' non si puo' committare in parziale. Le mie modifiche in quei moduli vivono solo nel repo radice.
4. `Change.php` (e `Profile/SuperAdmin.php`, `Socialite/Buttons.php`): non tracciati, ma `RetiredChromeLivewireTest` pretende che non esistano.
5. Le 5 `@phpstan-ignore trait.unused` residue (Geo `EnsuresGeoDatabaseSchema`, 7 trait Xot) e i 3 test UI sempre `skipped`.
6. `Support/AuthenticatedTenantKey.php`: un altro attore ha tolto dal merge il blocco upstream (risolve la chiave con `Context::remember`, una query in meno per richiesta) e tenuto la versione locale, semplice. Se serve la memoizzazione va reintrodotta a mano.
7. Test che non girano o sono rossi per l'ambiente, non per il codice: `Employee/tests/Unit/Models/EmployeeTest.php` non dichiara `uses(TestCase::class)` (mai dichiarato, nemmeno prima del merge: `Target class [config] does not exist`); `Notify/.../MailtrapBridgeConfigurationTest` pretende `mail.mailers.mailtrap-sdk`, definito da nessun file di config; `Notify/.../InboundMailWebhookTest` e `Rating` non trovano le tabelle nel DB scratch; `User/.../UserTest` cade su `CreatePostViewsTable`; i test strutturali di Xot (`EveryModuleHasSettingPageTest` ecc.) segnalano moduli senza `SettingPage` (DbForge, AI, Blog).


<a id="0190-user-hash-password-solo-nelle-actions-638e0b48f0"></a>

## Password hashate solo in un'Action

Fonte `stories/0190-user-hash-password-solo-nelle-actions.story.md` · stato ready-for-dev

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
related: ["0184-retire-auth-livewire-twins.story.md", "11.5-guard-privileged-fields-createuserdata.story.md", "11.1-fix-userpolicy-authorization-bypass.story.md", "0195-user-test-senza-refresh-database.story.md"]
tags: [bmad, sicurezza, password, actions, filament]
~~~

</details>

Fase BMAD: Dev (analisi chiusa, pronta per l'implementazione senza DB).

#### Richiesta

Come maintainer del modulo User voglio che l'hash della password si calcoli in un solo posto (una Action piu' il mutator del model come rete di sicurezza), cosi' che widget, pagine e form Filament non decidano da soli come si cambia una password.

Il brief temeva un doppio hash per un cast `'password' => 'hashed'`. Quel cast non e' attivo. Il rischio vero e' un altro, ed e' piu' grave: vedi "Stato misurato".

#### Scopo

Cambiare, reimpostare o creare una password deve sempre: hashare una volta sola, rinnovare la scadenza (`password_expires_at`), azzerare `is_otp`, ruotare il `remember_token` e lanciare `NewPasswordSet`. Oggi ogni sito lo fa a modo suo (alcuni dimenticano la scadenza e l'evento). Per chi: utenti che cambiano o recuperano la password, amministratori che la reimpostano, comando CLI.

#### Stato misurato

Misure del 2026-10-20 13:47-13:55 UTC, dalla cartella `laravel`.

- `Hash::make(` in `Modules/User/app`: 22 righe in 18 file con `rg -c -P -e 'Hash::make\(' Modules/User/app --glob '*.php'`. Secondo metodo `git grep -c -F 'Hash::make(' -- Modules/User/app`: 23 in 19 file, la differenza e' `app/Livewire/RegistrationForm.to_widget` (non PHP). Una riga e' un commento (`MyProfilePage.php:100`): codice reale 21, con `rg -n -P -e '^(?!\s*(//|\*|/\*)).*Hash::make\(' Modules/User/app --glob '*.php' | wc -l`. In `app/Filament`: 16 righe in 12 file. Altre forme: `bcrypt(...)` in `TenantResource/RelationManagers/{Profiles,Users}RelationManager.php:40` e hasher iniettato in `Actions/User/UpdateUserAction.php:105` e `Actions/Otp/SendOtpByUserAction.php:76`.
- Cast `hashed`: NON attivo. Esiste solo commentato, `Models/BaseUser.php:515` e `Models/TenantUser.php:82` (nota "Call to undefined cast [hashed]"). Anche attivo non servirebbe: `setAttribute` consulta il mutator prima del cast (`vendor/.../HasAttributes.php:1093` contro `:1133`), e il cast di Laravel non rihasha un valore gia' hashato (`:1495-1519`, `Hash::isHashed`).
- Meccanismo reale: `Models/BaseUser.php:468-481` `setPasswordAttribute()`: se il valore ha meno di 32 caratteri lo hasha, altrimenti lo salva COSI' COM'E'. Un hash bcrypt e' lungo 60 e argon2id 97 (misurato con `php -r`), quindi `Hash::make` davanti al mutator non crea doppio hash. Ma una password in chiaro di 32 o piu' caratteri (frasi lunghe, gestori di password) viene salvata in chiaro. Percorso concreto senza `Hash::make`: `Actions/User/CreateUserAction.php:22` (`create($data)`), usato da `Datas/CreateUserData.php`.
- Doppio hash possibile altrove: `Actions/User/UpdateUserAction.php:105` hasha sempre; se riceve un valore gia' hashato da un `dehydrateStateUsing(Hash::make)` produce l'hash di un hash. La via dinamica di `Filament/Widgets/EditUserWidget.php:62-64` costruisce `Modules\User\Actions\UpdateUserAction`, classe che non esiste (esiste solo `Actions/User/UpdateUserAction.php`): oggi percorso morto.
- Effetti collaterali incoerenti: `ChangePasswordCommand.php:48-59` e `Pages/Auth/PasswordExpired.php:118-129` rinnovano la scadenza, azzerano `is_otp` e lanciano `NewPasswordSet`; `PasswordExpiredWidget.php:117` no, quindi dopo il cambio `password_expires_at` resta nel passato e `Http/Middleware/PasswordExpiryMiddleware.php:69` continua a reindirizzare. Il trait `HasPasswordExpiry` (che lo farebbe) non e' usato da nessuno e porta un `@phpstan-ignore`.
- Controlli della password corrente gia' presenti nelle superfici self-service: `MyProfilePage.php` (`->currentPassword()`, riga 85), `View/Pages/ProfileEditVoltComponent.php:279-283`, `Pages/Auth/PasswordExpired.php:73`, `PasswordExpiredWidget.php:111`.
- Codice morto: `Resources/UserResource/Pages/BaseEditUser.php` (riga 49) non ha sottoclassi ne' usi (`rg -n -P 'extends BaseEditUser\b|BaseEditUser::class' Modules app --glob '*.php'` e `git grep -n -F BaseEditUser -- '*.php'`: solo la sua definizione). `Filament/Actions/Profile/ChangeProfilePasswordAction.php` non ha chiamanti (stessi due metodi).

I 18 file (riga): Actions: `CreateUserAction.php:51` (root, `handle()`, nessun chiamante, doppione di `Actions/User/CreateUserAction.php`). Model: `BaseUser.php:476`. Comandi: `ChangePasswordCommand.php:56`. Filament Actions UI: `ChangePasswordAction.php:33`, `Header/ChangePasswordHeaderAction.php:38`, `Profile/ChangeProfilePasswordAction.php:55`. Pagine: `MyProfilePage.php:91`, `Auth/PasswordExpired.php:121`, `UserResource/Pages/BaseEditUser.php:49`, `UserResource/Pages/EditUser.php:48`. Schemi: `UserResource/Schemas/UserForm.php:45,146`, `Widgets/Auth/Schemas/UserForm.php:148,229,269`. Widget: `PasswordExpiredWidget.php:117`, `Auth/ResetPasswordWidget.php:59`, `Auth/PasswordResetConfirmWidget.php:84`. Livewire e Volt: `Http/Livewire/Auth/Passwords/Reset.php:64`, `Http/Livewire/Auth/Register.php:89`, `View/Pages/ProfileEditVoltComponent.php:289`.

#### Lavoro

1. `Models/BaseUser.php:468-481`: sostituire il controllo `\strlen($value) < 32` con `Hash::isHashed($value)` (`HashManager.php:97`, gia' esposto dalla facade). Una riga, copre tutti i 21 siti. Rischio: nessuno sugli hash validi; una password che sembra un hash viene salvata com'e' (non e' un bypass: `Hash::check(hash, hash)` fallisce). Stesso guardiano in `UpdateUserAction.php:105`.
2. Una sola Action nuova, `Modules\User\Actions\User\SetUserPasswordAction` (cartella con `CreateUserAction`, `UpdateUserAction`, `GetNewPasswordAction`; nome non in conflitto con le classi UI `Filament/Actions/ChangePasswordAction`). `execute(UserContract&Model $user, string $plain): void`: `Hash::make`, `password_expires_at` da `PasswordData::make()->expires_in`, `is_otp=false`, `remember_token`, `event(new NewPasswordSet($user))`. Nessun duplicato esiste: `find` su `*Password*Action*.php` trova solo UI e `GetPronounceablePasswordAction` (Xot, genera, non salva). Non riusare `Actions/CreateUserAction.php` (nessun chiamante, `handle()` invece di `execute()`).
3. Sostituire i siti in questo ordine (dal piu' sicuro): `ChangePasswordCommand.php:56`; `PasswordExpired.php:121`; `PasswordExpiredWidget.php:117` (cambia comportamento: ora rinnova la scadenza, va detto nel commit); `ResetPasswordWidget.php:59` e `PasswordResetConfirmWidget.php:84` (dentro il callback del broker); `EditUser.php:48`; `MyProfilePage.php:91` piu' `updatePassword()` riga 186; `ProfileEditVoltComponent.php:289` (tenere i controlli alle righe 279-283).
4. Togliere `dehydrateStateUsing(...Hash::make)` dai 5 siti di schema (`UserForm.php:45,146` e `Widgets/Auth/Schemas/UserForm.php:148,229,269`): con il mutator corretto il form passa il chiaro e il model hasha una volta.
5. `ChangePasswordAction.php:33` e `Header/ChangePasswordHeaderAction.php:38` restano classi UI ma delegano all'Action. Attenzione: l'header action cambia `Auth::user()`, non il record in modifica, e non chiede la password corrente; e' collegata solo in `BaseEditUser`. `ChangeProfilePasswordAction` non chiede la password corrente (verificato: lo schema ha solo `new_password` e conferma) e scrive `password` su un Profile le cui 7 migration non hanno quella colonna.
6. Fuori da questa story: `Http/Livewire/Auth/{Passwords/Reset,Register}.php` (story Livewire Auth dell'altra sessione e `10.3`); le due `bcrypt(...)` dei RelationManager Tenant.

#### Acceptance criteria

- [ ] `rg -n -P -e '\\strlen\(\$value\) < 32' Modules/User/app/Models/BaseUser.php` non stampa nulla (oggi riga 475).
- [ ] `rg -l -P -e 'Hash::make\(' Modules/User/app --glob '*.php' | rg -v '^Modules/User/app/(Actions/|Models/BaseUser\.php)'` non stampa nulla (oggi 16 file). Controprova: lo stesso comando prima della modifica ne stampa 16.
- [ ] `rg -n -P -e 'dehydrateStateUsing.*Hash::make' Modules/User/app --glob '*.php'` non stampa nulla.
- [ ] `rg -l -P -e 'event\(new NewPasswordSet' Modules/User/app --glob '*.php'` stampa solo `SetUserPasswordAction.php`.
- [ ] Le superfici self-service mantengono il controllo: `rg -l -P -e 'currentPassword\(\)|Hash::check\(' Modules/User/app --glob '*.php'` include `MyProfilePage`, `ProfileEditVoltComponent`, `PasswordExpired`, `PasswordExpiredWidget`.
- [ ] Un test senza DB (in `Unit/Models/BaseUserTest.php`, sottoclasse anonima) assegna 40 caratteri a `password` e verifica `Hash::check` vero e valore diverso dal chiaro.
- [ ] PHPStan (gate condiviso) a gruppi di max 8 file sui file toccati, exit 0.

#### Verifica

1. Statica: i comandi AC; `php -l` su ogni file toccato.
2. Dopo guardia e verdetto utente: `bash bashscripts/tools/pest-scratch-db.sh Modules/User/tests/Unit/Models/BaseUserTest.php`, poi i test che toccano la password (`Feature/UserManagementBusinessLogicTest.php`, `Feature/Filament/Actions/ChangePasswordActionTest.php`). Controprova: con il vecchio `strlen < 32` il test dei 40 caratteri deve fallire.
3. Letture di verifica (nessun accesso al DB per un agente): vedi decisione 1.

#### Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: mai stampare o loggare una password o un hash; nessuna migration; non creare un secondo `CreateUserAction`; non riattivare il cast `hashed` (il mutator lo preverrebbe).

#### Decisioni aperte

1. Correggere subito il mutator (passo 1), alzando a P0 quella sola parte. Raccomandato: si. E far verificare all'utente, in sola lettura sul DB reale, se esistono gia' password non hashate, senza stamparle: conteggio delle righe di `users` con `password` valorizzata che non inizia con `$2y$` ne' `$argon`. Un agente non ha accesso al DB.
2. `ChangeProfilePasswordAction`: cancellare (nessun chiamante, colonna inesistente) o riparare. Raccomandato: cancellare dopo il passo 3. Se tornasse come azione self-service dovra' chiedere la password corrente (`->currentPassword()`); come azione amministrativa no, ma con autorizzazione da policy (story 11.1).
3. `BaseEditUser.php` senza sottoclassi: cancellare o tenere. Raccomandato: cancellare, porta con se' l'header action che cambia la password di chi e' loggato.
4. Nome dell'Action (`SetUserPasswordAction` proposto) e conferma che `PasswordExpiredWidget` rinnovi la scadenza.

#### Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel && sed -n 466,482p Modules/User/app/Models/BaseUser.php`: confermare il `< 32` e chiedere all'utente la decisione 1.
2. Eseguire il passo 1 e il test dei 40 caratteri (solo statico fino al via libera), poi creare `SetUserPasswordAction` con una `execute()` sola.
3. Sostituire i siti nell'ordine del passo 3 uno per volta con `php -l` e, a gruppi, PHPStan; chiudere con gli AC e riportare le cifre finali nello "Stato misurato".


<a id="0191-user-pagine-appearance-salvataggio-o-nascondi-6ad53fcdd9"></a>

## Pagine Appearance di User: implementare il salvataggio o nasconderle

Fonte `stories/0191-user-pagine-appearance-salvataggio-o-nascondi.story.md` · stato ready-for-dev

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

Testo uguale o quasi a [Pagine Appearance di User: implementare il salvataggio o nasconderle](storie-aperte-2.md#0330-user-pagine-appearance-salvataggio-o-nascondi-432c4d3dea). Originale: `git cat-file -p 60f727fb1173fd9f2637348314214074eae82e2f`.

Righe presenti solo qui:


**Lavoro**

1. Una Action `Modules\User\Actions\Appearance\SaveAppearanceAction` (QueueableAction, `execute(string $group, array $data)`) che chiama `SaveTenantConfigAction::execute('appearance', [$group => $data])`; lettura con `GetTenantConfigValueAction`. Niente Service.


<a id="0192-user-stringhe-ui-tradotte-efd17cd8b5"></a>

## Stringhe UI del Filament User tradotte

Fonte `stories/0192-user-stringhe-ui-tradotte.story.md` · stato ready-for-dev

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
related: ["12.2.hardcoded-labels-translation.story.md (questa la continua, non la sostituisce)", "lang-files-empty-stub-corruption.story.md", "14.7.lang-stub-corruption-audit-scope.story.md", "auth-i18n-all-locales.story.md", "5.1.user-lang-phpstan-debt.story.md", "0191-user-pagine-appearance-salvataggio-o-nascondi.story.md (porta le 6 righe di Clusters/Appearance/Pages)"]
tags: [bmad, i18n, lang, filament, ui]
~~~

</details>

Fase BMAD: Dev (inventario completo, lavoro diviso in 5 tranche con PHPStan).

#### Richiesta

Come utente o amministratore che usa il pannello in italiano, inglese o tedesco voglio che ogni etichetta, segnaposto, suggerimento e titolo di notifica del modulo User venga da `lang/`, cosi' che non compaiano testi in una lingua sola o inglese dentro un'interfaccia italiana.

La story 12.2 ha fatto l'inventario di 23 etichette in 8 file ed e' ancora in backlog. Questa ne misura l'intero perimetro (83 righe, 19 file) e lo spezza in tranche eseguibili.

#### Scopo

Le stringhe scritte nel codice (`->label('Nome')`) scavalcano il sistema di chiavi di Xot: la chiave attesa e' `user::<classe_in_snake>.fields.<campo>.label` (regola in `Modules/Xot/app/Actions/GetTransKeyAction.php`, usata da `AutoLabelAction`). Chi cambia lingua vede comunque il testo fisso, e i file lang restano segnaposto.

#### Stato misurato

Misure del 2026-10-20 alle 13:48 UTC (conteggi) e alle 13:59 UTC (lang), dalla cartella `laravel/Modules/User`. Pattern A (stringa che inizia con una lettera):

```
PA="->(label|title|heading|subheading|placeholder|helperText|hint|tooltip|description|body|modalHeading|modalDescription|modalSubmitActionLabel|emptyStateHeading|emptyStateDescription)\(\s*['\"][A-Za-z]"
rg -c -P -e "$PA" app/Filament --glob '*.php'
```

- Pattern A: 83 righe in 19 file (con `awk -F: '{s+=$2;n++}'` sull'output). Solo `->label(` letterale: 23 righe in 7 file, lo stesso 23 della 12.2 del 2026-09-22: nessuna riga e' stata sistemata da allora.
- Riconciliazione con le 154 riportate dall'altra sessione: non riproducibile. Varianti provate: A in multilinea (`rg -U -o`) 87; qualunque apice dopo la parentesi (`\(\s*['\"]`, include `''`, simboli e numeri) 160 righe in 52 file; con altri metodi (`navigationLabel`, `prefix`, `suffix`, `legend`, notifiche) 90. Il 160 e' il piu' vicino; il 154 resta non classificato.
- Fuori misura (pattern A non li vede): `::make('Titolo con spazi')` 15, proprieta' statiche `$navigationLabel`/`$title`/`$navigationGroup` 28, getter che restituiscono una stringa 12. Conteggi indicativi, non rimisurati con un secondo metodo.
- Delta rispetto alla 12.2: 43 righe sono nei suoi file, 40 no: `TenantForm` 14, `CustomerForm` 14, `MyProfilePage` 3, `PassportDashboard` 3 e le 6 pagine `Clusters/Appearance/Pages/*` (1 ciascuna, assegnate all'altra sessione).
- `TenantForm.php` e `CustomerForm.php` sono identici salvo il nome della classe (`diff` di `sed -n 12,200p` sui due file: una sola riga).

Top 10 file (righe, file lang attesi con la regola di `GetTransKeyAction`, chiavi e valori segnaposto misurati con lo script di sola lettura sotto):

| # | File sotto `app/Filament` | Righe | Lang | it (chiavi / segnaposto) | en | de |
|---|---|---|---|---|---|---|
| 1 | `Resources/TenantResource/Schemas/TenantForm.php` | 14 | `tenant_form` | 38 / 38 | assente | assente |
| 2 | `Resources/TenantResource/Schemas/CustomerForm.php` | 14 | `customer_form` | 38 / 38 | assente | assente |
| 3 | `Pages/SocialiteProviderSettingsPage.php` | 10 | `socialite_provider_settings` | 67 / 66 | 7 / 0 | 7 / 0 |
| 4 | `Resources/UserResource/RelationManagers/ClientsRelationManager.php` | 9 | `client` | 133 / 71 | 8 / 0 | 9 / 1 |
| 5 | `Clusters/Passport/Resources/OauthClientResource/RelationManagers/TokensRelationManager.php` | 6 | `token` | 35 / 8 | 33 / 6 | 1 / 0 |
| 6 | `Clusters/Passport/Resources/OauthPersonalAccessClientResource.php` | 5 | `oauth_personal_access_client` | 51 / 0 | assente | assente |
| 7 | `Resources/TenantUserResource/Schemas/TenantUserForm.php` | 4 | `tenant_user_form` | 14 / 14 | assente | assente |
| 8 | `Resources/TeamUserResource/Schemas/TeamUserForm.php` | 4 | `team_user_form` | 14 / 14 | assente | assente |
| 9 | `Pages/MyProfilePage.php` | 3 | `my_profile` | 9 / 0 | assente | assente |
| 10 | `Clusters/Passport/Pages/PassportDashboard.php` | 3 | `passport_dashboard` | 77 / 34 | 37 / 0 | assente |

I 10 file valgono 72 delle 83 righe. Restano 11: i due `OauthPersonalAccessClientForm` (2 + 2), `SingleRoleSelect` (1), le 6 di Appearance. Cio' che dice il valore segnaposto: un file come `it/tenant_form.php` contiene `'name' => ['label' => 'name', ...]`, cioe' la chiave stessa al posto del testo; per questo qualcuno ha scritto la stringa nel codice.

Script di sola lettura (non scrive nulla; esegue solo l'`include` del file lang), da `laravel`:

```
php -r '$n=$argv[1];$f=function($a,$p="")use(&$f){$o=[];foreach($a as $k=>$v)is_array($v)?$o+=$f($v,"$p$k."):$o["$p$k"]=$v;return $o;};foreach(["it","en","de"] as $l){$x="Modules/User/lang/$l/$n.php";if(!is_file($x)){echo "$l: assente\n";continue;}$a=$f(require $x);$s=0;foreach($a as $p=>$v){$q=explode(".",$p);array_pop($q);if($v===end($q)||$v===implode(".",array_slice($q,1))||$v===implode(".",$q))$s++;}echo "$l: chiavi=".count($a)." stub=$s\n";}' tenant_form
```

#### Lavoro

Convenzione chiavi (verificata sul codice esistente, es. `user::password.actions.change_password.modal.heading` e `user::notifications.password_changed_successfully.title`): `fields.<campo>.{label,placeholder,helper_text,description}`, `sections.<nome>.{label,heading}`, `actions.<nome>.{label,tooltip,modal.heading,modal.description}`, `notifications.<nome>.{title,message}`. Nel codice: `__('user::<file>.<chiave>')`, esplicito e cercabile (la `AutoLabelAction` porta l'intestazione `-WIP`, non ci si affida). I segnaposto tecnici (`xxx.apps.googleusercontent.com`, `GOCSPX-xxx`, `openid, email, profile`) vanno in lang con lo stesso valore nelle tre lingue: cosi' il conteggio finale e' 0 senza eccezioni. Testi inglesi esistenti (`Select a role`, `Profile updated!`) diventano italiani in `it` e restano inglesi in `en`.

Tranche (ognuna: edit del PHP, tre file lang, `php -l`, PHPStan con il gate a gruppi di max 8 file):

1. T1, 28 righe: `TenantForm` e `CustomerForm` (8 file toccati). Prima decidere se `CustomerForm` diventa un'estensione di `TenantForm` (decisione 2). Atteso dopo: 55 righe.
2. T2, 13 righe: `SocialiteProviderSettingsPage` e `PassportDashboard` (8 file, il tedesco di `passport_dashboard` va creato). Atteso: 42.
3. T3, 15 righe: `ClientsRelationManager` e `TokensRelationManager` (8 file). Il `client` it ha 133 chiavi: aggiungere solo quelle usate. Atteso: 27.
4. T4, 9 righe: `OauthPersonalAccessClientResource` e i due `OauthPersonalAccessClientForm` (due invocazioni PHPStan). Atteso: 18.
5. T5, 12 righe: `TenantUserForm`, `TeamUserForm`, `MyProfilePage`, `SingleRoleSelect`. Atteso: 6 (le 6 di Appearance sono dell'altra sessione).

Rischio: i test che asseriscono le stringhe inglesi vanno aggiornati (lo dice gia' la 12.2); cercarli prima con `rg -n "Select a role|Profile updated" Modules/User/tests`. Rischio lang: un file lang vuotato da un'operazione precedente (story `lang-files-empty-stub-corruption`): prima di scrivere un lang, `git -C Modules/User log -1 --format=%h -- lang/it/<file>.php` e controllare che il file non sia stato troncato.

#### Acceptance criteria

- [ ] A fine tranche il conteggio del pattern A scende al valore atteso della tranche (83, 55, 42, 27, 18, 6); a fine lavoro piu' Appearance: `rg -c -P -e "$PA" app/Filament --glob '*.php'` non stampa nulla. Controprova: prima della tranche T1 stampa 19 file.
- [ ] Per ogni file lang toccato lo script mostra `stub=0` e lo stesso numero di `chiavi` in it, en e de.
- [ ] Nessun PHP toccato usa piu' un letterale: `rg -n -P -e "$PA" <file toccati>` vuoto.
- [ ] `php -l` pulito e PHPStan (gate condiviso) exit 0 su ogni gruppo di file.
- [ ] La 12.2 viene aggiornata dal coordinatore con un rinvio a questa story (non da questa).

#### Verifica

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel/Modules/User && rg -c -P -e "$PA" app/Filament --glob '*.php' | awk -F: '{s+=$2;n++} END{print n" file, "s" righe"}'` dopo ogni tranche.
2. Lo script lang sui file della tranche, nelle tre lingue.
3. Test del pannello solo dopo guardia e verdetto utente; fino ad allora nessuno (Pest fermo).

#### Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: solo `it`, `en`, `de` (le altre cartelle locale sono fuori perimetro); additivo, nessuna rinomina di chiavi gia' usate altrove; nessun testo scritto in lang con valore uguale alla chiave.

#### Decisioni aperte

1. Chi rivede il tedesco: le stringhe `de` le scrive un agente e restano "da rivedere". Raccomandato: si, con una nota nella tranche; revisione madrelingua prima di una release.
2. `CustomerForm` e `TenantForm` sono copie: unificarle (una estende l'altra) prima di tradurre, cosi' si traduce una volta. Raccomandato: si, ma e' un cambio di struttura; in alternativa tradurre entrambe con le stesse chiavi.
3. Estendere il ratchet ai 55 casi fuori misura (`Section::make('...')`, proprieta' statiche, getter) in una story successiva. Raccomandato: si, dopo il zero sul pattern A.

#### Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel/Modules/User && rg -c -P -e "$PA" app/Filament --glob '*.php'` (definire `$PA` come sopra): confermare 83 righe e 19 file.
2. `sed -n 15,80p app/Filament/Resources/TenantResource/Schemas/TenantForm.php` e `sed -n 1,60p lang/it/tenant_form.php`: partire dalla tranche T1 (decisione 2 prima).
3. Scrivere le chiavi in `lang/{it,en,de}/tenant_form.php`, sostituire le 14 stringhe con `__('user::tenant_form.fields.<campo>.<tipo>')`, poi `php -l`, lo script lang e PHPStan.


<a id="0193-user-tenant-fillable-cast-e-colonne-e942837f27"></a>

## Tenant User: fillable, cast e colonne allineati alla migration

Fonte `stories/0193-user-tenant-fillable-cast-e-colonne.story.md` · stato ready-for-dev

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
related: ["../../../Tenant/docs/stories/tenant-modello-cast-e-colonne-inesistenti.story.md (scritta da un'altra sessione, assente al 2026-10-20 13:50 UTC)", "14.2.team-vs-tenant-boundary-doc.story.md", "0182-xotbaseresourcetable-model-audit-user-module-batch.story.md", "11.5-guard-privileged-fields-createuserdata.story.md", "0195-user-test-senza-refresh-database.story.md"]
tags: [bmad, tenant, model, cast, fillable, migration]
~~~

</details>

Fase BMAD: Dev (verifica dei fatti fatta, pronta per l'implementazione senza DB).

#### Richiesta

Come maintainer del modulo User voglio che `Modules\User\Models\Tenant` dichiari `$fillable`, `casts()` e `@property` coerenti con le colonne che la migration crea davvero, cosi' che form, tabelle e test leggano e scrivano `domain`, `is_active`, `trial_ends_at` e `settings` con il tipo giusto.

Oggi il model non casta nulla: `is_active` torna come intero, `trial_ends_at` come stringa e `settings` come JSON grezzo. I test lo aggirano a mano.

#### Scopo

La tabella `tenants` (connessione `user`) descrive i clienti multi-tenant: nome, slug, dominio, database dedicato, attivo si/no, fine prova e impostazioni. Chi la usa sono la `TenantResource` di Filament e chi legge le impostazioni del tenant. Il model deve essere l'unico posto dove il tipo di ogni colonna e' dichiarato.

#### Stato misurato

Misure del 2026-10-20 tra le 13:44 e le 13:48 UTC, dalla cartella `laravel`.

- Fonte di verita' delle colonne: tre migration dichiarano la stessa tabella con helper idempotenti (`tableCreate` crea solo se manca, `tableUpdate` aggiunge solo cio' che manca). `2023_01_01_000008_create_tenants_table.php` crea id, name, slug, domain, database, is_active e (in `Schema::hasColumn`) email_address, phone, mobile, address, primary_color, secondary_color. `2026_01_01_000001_create_tenants_table.php` aggiunge `trial_ends_at` (dateTime) e `settings` (json) e le colonne di soft delete. `2026_09_01_150110_create_tenants_table.php` e' il consolidamento e contiene l'unione di tutto. Lo schema reale e' quindi l'unione. Schema vivo del DB: non verificato (nessun accesso al DB).
- `BaseTenant.php:46-56`: `$fillable` = id, name, slug, email_address, phone, mobile, address, primary_color, secondary_color. Nessun `casts()` (`rg -n -P -e 'function casts' Modules/User/app/Models/BaseTenant.php` non stampa nulla; controprova: lo stesso comando su `BaseModel.php` stampa la riga 18).
- `Tenant.php:82` e' `class Tenant extends BaseTenant {}`; docblock: `@property int $is_active` (riga 37), `@property string|null $settings` (62), `@property string|null $trial_ends_at` (76).
- Colonne senza `$fillable`: domain, database, is_active, trial_ends_at, settings. Il solo scrittore reale e' `TenantResource/Schemas/TenantForm.php:48` (`TextInput::make('domain')`, obbligatorio in creazione): per Eloquent verrebbe scartato in silenzio. Atteso dal codice, non provato (nessun test lanciato).
- Lettori: `TenantsTable.php:28-30` (`domain`, `is_active` come `IconColumn->boolean()`, `trial_ends_at` come `dateTime()`) e `TenantInfolist.php:32-35`. Nessun altro codice legge `$tenant->settings|is_active|trial_ends_at|domain|database`: `rg -n -P -e '(?i)tenant\w*(?:\(\))?->(settings|is_active|trial_ends_at|domain|database)\b' Modules/*/app app --glob '*.php'` e `git grep -n -i -E 'tenant[a-z_]*(\(\))?->(settings|is_active|trial_ends_at|domain|database)\b' -- 'Modules/*/app/*' app` danno 0 entrambi; controprova: lo stesso pattern con `(name|slug|id)` trova 1 file.
- Modello efficace nei siti: `config/**/xra.php` imposta `tenant_class => Customer::class` in 7 file; il default del codice e' `Modules\User\Models\Tenant` (`XotData.php:71`). `TenantResource::getModel()` (righe 27-31) restituisce `XotData::getTenantClass()`: sui siti configurati la Resource lavora su `Modules\<nome progetto>\Models\Customer` (tabella `customers`). `Customer extends BaseTenant` (`Customer.php:66`) ma ridefinisce `$fillable` (riga 78: id, email, mobile_phone, name, slug) e `casts()` (riga 119) senza chiamare il parent: modifiche a `BaseTenant` non lo raggiungono.
- Tenant del modulo Tenant: `last_activity_at` compare in `Modules/Tenant/app/Models/Tenant.php` righe 27 (docblock), 71 (`$fillable`), 157 (cast). Nelle migration: 0 con `rg -n -P -e 'last_activity_at' Modules/*/database/migrations database/migrations --glob '*.php'` e 0 con `git grep -n -w last_activity_at -- 'Modules/*/database/*' 'database/*'` (attenzione: senza il `/*` finale il pathspec non entra nelle cartelle e da' uno zero falso); controprova: `trial_ends_at` con gli stessi due comandi trova 4 righe. Il modulo Tenant ha solo le migration `tenant_settings`, `tenant_subscriptions`, `database_configs`: nessuna crea `tenants`. Chiamanti di `Modules\Tenant\Models\Tenant` in `Modules/*/app`, `app`, `config`, `routes`: 0 con `rg -P -e 'Modules\\Tenant\\Models\\Tenant\b'` e 0 con `git grep -n -F 'Modules\Tenant\Models\Tenant' -- 'Modules/*/app/*' 'app/*' 'config/*' 'routes/*'` (controprova: lo stesso `git grep` per `Modules\User\Models\Tenant` trova 19 righe); compaiono in 17 file tra test, factory e seeder. Usi dinamici (`ResolveTenantModelClassAction`, morph map) non esclusi. Il test `Tenant/tests/Feature/TenantBusinessLogicTest.php:414-428` scrive `last_activity_at` ma cattura `QueryException` e fa `markTestSkipped`, cioe' nasconde l'assenza.
- Test con ipotesi opposte: `tests/Unit/Models/TenantTest.php:36` passa `settings` come array e la riga 53 lo asserisce array (serve il cast), mentre le righe 237-253 scrivono `json_encode(...)` a mano perche' "il model non ha il cast" (serve l'assenza del cast).

#### Lavoro

1. `Modules/User/app/Models/Tenant.php` (classe vuota alla riga 82): aggiungere `casts()` che estende il parent e dichiara `is_active => boolean`, `trial_ends_at => datetime`, `settings => array`; usare `array_merge(parent::casts(), [...])` perche' `BaseModel::casts()` (riga 18) porta uuid e le date. Perche' qui e non in `BaseTenant`: `Customer` condivide la base ma non ha queste colonne.
2. Stesso file: `$fillable` esplicito. Aggiungere `domain` (serve a `TenantForm.php:48`). `is_active` solo se la form espone un toggle. NON aggiungere `database` e meglio non `settings`/`trial_ends_at`: sono campi privilegiati (il nome del DB del tenant decide a quale database si connette) e vanno scritti da una Action con `forceFill`, come nella story 11.5.
3. Stesso file, docblock: `@property bool $is_active`, `@property array<array-key, mixed>|null $settings`, `@property Carbon|null $trial_ends_at` (`Carbon` e' gia' importato alla riga 10).
4. `tests/Unit/Models/TenantTest.php:237-253`: passare array a `settings` (nessun `json_encode`), togliere il commento obsoleto alle righe 239-240 e l'import `Safe\json_encode` (riga 13). Rischio: aggiungere il cast senza questa modifica fa codificare due volte la stringa e `whereJsonContains('settings->theme', ...)` non trova nulla. Il file e' anche nella story `0195-user-test-senza-refresh-database.story.md`: questa viene prima.
5. Non toccare `last_activity_at`, `Customer.php`, `BaseTenant.php` ne' le tre migration (regola forward-only, il consolidamento e' un'altra story).

#### Acceptance criteria

- [ ] `rg -n -P -e "'(is_active|trial_ends_at|settings)'\s*=>" Modules/User/app/Models/Tenant.php` stampa 3 righe (oggi 0).
- [ ] `rg -n -P -e "'domain'" Modules/User/app/Models/Tenant.php` trova la voce in `$fillable`; `rg -n -P -e "'database'" Modules/User/app/Models/Tenant.php` non stampa righe di `$fillable`.
- [ ] `rg -n -P -e '@property (bool \$is_active|Carbon\|null \$trial_ends_at)' Modules/User/app/Models/Tenant.php` stampa 2 righe.
- [ ] `rg -n json_encode Modules/User/tests/Unit/Models/TenantTest.php` non stampa nulla (oggi righe 13, 242, 246).
- [ ] `git -C Modules/User diff --stat -- app/Models/BaseTenant.php` e `git -C Modules/<nome progetto> diff --stat -- app/Models/Customer.php` vuoti (queste due prove non devono dipendere da altre sessioni: se non sono vuoti per cause altrui, annotarlo).
- [ ] `rg -c -P -e 'last_activity_at' Modules/*/database/migrations --glob '*.php'` resta senza risultati.
- [ ] PHPStan (gate condiviso) su `Tenant.php`, `TenantsTable.php`, `TenantInfolist.php`, `TenantForm.php`: exit 0.

#### Verifica

1. Statica: i comandi AC sopra, piu' `php -l Modules/User/app/Models/Tenant.php` e `php -l Modules/User/tests/Unit/Models/TenantTest.php`.
2. Dinamica, solo dopo guardia e verdetto utente (vedi vincoli): `bash bashscripts/tools/pest-scratch-db.sh Modules/User/tests/Unit/Models/TenantTest.php`. Atteso: nessun errore su `settings`, `is_active` e `trial_ends_at` con `assertSame` su tipi (array, bool, `Carbon`). Controprova: ripristinando temporaneamente `json_encode` alla riga 242 il test sulle impostazioni deve fallire.
3. Schema vivo: leggere le colonne di `tenants` sulla connessione `user` dello scratch (l'unione attesa e' quella sopra) e annotare qui il risultato.

#### Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: nessuna nuova migration (forward-only, si modifica l'esistente in modo idempotente); nessuna colonna nuova senza chiedere (regola schema del progetto); `database` e `is_active` mai mass-assignable da input di form non validato.

#### Decisioni aperte

1. Quali campi in `$fillable`. Raccomandato: solo `domain` ora; `database`, `settings`, `trial_ends_at` e `is_active` via Action con `forceFill`.
2. Tenere `Modules\User\Models\Tenant` come default o ritirarlo, visto che tutti i 7 `xra.php` puntano a `Customer`. Raccomandato: tenerlo, tracciare la domanda nella story 14.2.
3. Chi consolida le tre migration `create_tenants_table` e il file `2023_01_01_000008_create_tenants_table.php.LARAXOT_CORRECT`. Raccomandato: story a parte, non toccare ora.
4. `last_activity_at`: aggiungere la colonna o togliere il campo dal model Tenant. Spetta alla story lato Tenant; qui nessuna azione.

#### Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel && sed -n 1,20p Modules/User/app/Models/BaseModel.php && sed -n 76,82p Modules/User/app/Models/Tenant.php`: confermare che `casts()` e la classe vuota siano ancora quelle.
2. Applicare i passi 1-4 di "Lavoro" (lock sui due file prima di scrivere), poi `php -l` e PHPStan sui 4 file.
3. Eseguire gli AC statici e scrivere nella sezione "Stato misurato" i nuovi conteggi; lasciare la verifica dinamica segnata "in attesa della guardia".


<a id="0194-user-test-igiene-phpunit-testcase-e-svuotati-efdc8f435a"></a>

## Igiene dei test User: file non eseguiti, tautologie, stile PHPUnit

Fonte `stories/0194-user-test-igiene-phpunit-testcase-e-svuotati.story.md` · stato ready-for-dev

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
depends_on: ["guardia DB dentro", "verdetto Pest P0 dell'utente", "./0195-user-test-senza-refresh-database.story.md", "run completo PHPStan finito"]
related: [./0195-user-test-senza-refresh-database.story.md, ./7.3.test-mai-eseguiti-suffisso-mancante.story.md, ./0035-phpstan-test-harness-contracts.story.md, ./phpstan-test-wave-user-b.story.md, ./8.2.phpstan-pest-void-chain-false-positives.story.md, ./user-livewire-auth-ritiro-con-widget-gemelli.story.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, test, pest, phpunit, tautologie, igiene]
~~~

</details>

Fase BMAD: Dev (story pronta; i test non si lanciano finche' la guardia DB non e' dentro).

#### Richiesta
Come maintainer del modulo User voglio che ogni test scritto giri davvero e possa fallire, cosi' che il verde significhi qualcosa.
Oggi due file con test veri non sono mai caricati, 26 test non possono fallire e 7 classi sono in stile PHPUnit mentre il progetto usa Pest.

#### Scopo
I test servono a proteggere il comportamento di User (auth, team, ruoli, OAuth). Un test dentro un `try` con `catch` vuoto, o in un file che `phpunit.xml` non vede, da' copertura apparente: la regola e' "riscritti o rimossi alla fonte" (`7.2.phpstan-test-harness-contracts.story.md`, criterio 3). Il lavoro sul database (`RefreshDatabase`, `Tests\TestCase` radice) e' della story gemella `user-test-senza-refresh-database`: qui non si ripete, si coordina.

#### Stato misurato
Misure del 2026-10-20 alle 14:00 UTC, da `laravel/`, con `rg -P` e controprova `git grep -P` (stesso numero).
- File PHP sotto `Modules/User/tests`: 191 (`/usr/bin/find Modules/User/tests -name '*.php' | wc -l`); 159 finiscono in `Test.php`, 32 no (helper, fixture, `TestCase.php`, `Pest.php`).
- `phpunit.xml` righe 11-12: `<directory suffix="Test.php">tests</directory>` e `Modules/*/tests`; `Modules/User/phpunit.xml.dist` punta a `./Tests/Unit` con la T maiuscola (la cartella `Modules/User/Tests` non esiste: `ls` esce con errore) e a sqlite `:memory:`, contro la regola "solo MySQL": file non usato dal gate, da decidere.
- File con test veri che il runner non vede: **2**, il comando del brief non li trovava perche' filtrava solo `*test.php`. `/usr/bin/find Modules/User/tests -name '*.php' ! -name '*Test.php' -print0 | xargs -0 rg -P -l '^\s*(test|it|describe)\s*\('` stampa `Feature/Passport/ClientCredentials.php` (2 test) e `Feature/user-management-business-logic.php` (27 test). Controprova: la stessa `rg` su `Feature/Passport/ClientCredentialsTest.php` stampa il file.
- La story `7.3.test-mai-eseguiti-suffisso-mancante` e' `done` (2026-08-27) e dice che i due file erano stati rimossi/rinominati. In HEAD ci sono di nuovo, aggiunti da `35fe9567b` (2026-09-24, 4367 file). Il gate che 7.3 prometteva non c'e': `grep -c -i -e 'Test.php' -e 'mai eseguit' -e tests bashscripts/quality-gates/audit-module-theme-root-files.sh` = 0 (controprova sugli altri controlli, `-e MAIUSC -e code-workspace` = 5); lo script non e' in `git ls-files` del repo radice.
- `ClientCredentials.php` ha gli stessi 2 nomi di test di `ClientCredentialsTest.php` (66 contro 74 righe, differenza di 12 righe: cast con `SafeStringCastAction` contro controllo `Assert::fail`). `user-management-business-logic.php` (408 righe) e' la riscrittura Pest di `UserManagementBusinessLogicTest.php` (572 righe, PHPUnit con `RefreshDatabase`): 26 nomi in comune, 1 solo Pest ("can handle user info"), 7 solo PHPUnit (`is admin`, `is doctor`, `is patient`, `last login`, `password reset`, `preferences`, `password strength`).
- Classi PHPUnit: **7** (brief: 7). `rg -P -l '^\s*(final\s+|abstract\s+)?class\s+\w+\s+extends\s+[\w\\]*TestCase\b' Modules/User/tests | rg -v 'tests/TestCase.php'`: UserManagementBusinessLogicTest (33 metodi, 572 righe), GetCurrentDeviceActionTest (12, 431), DeviceTest (24, 350), PermissionTest (21, 244), ProfileTest (26, 324), TeamTest (14, 236), TenantTest (20, 254): 150 metodi, 2411 righe. Tutte con `use Tests\TestCase;` e `use RefreshDatabase;`.
- File con `use Tests\TestCase;` radice: **19**, non 22 (`rg -P -l '^use Tests\\TestCase;' Modules/User/tests`). Le 3 righe in piu' del brief sono commenti: `Unit/Models/RoleTest.php:10`, `Feature/TeamManagementBusinessLogicTest.php:10`, `Unit/Models/UserTest.php:10`. I 19 sono 7 classi PHPUnit piu' 12 file Pest con `uses(TestCase::class)`.
- Tautologie: **26** righe `assertTrue(true) removed` in 5 file (`rg -P -c 'assertTrue\(true\) removed' Modules/User/tests`): `Unit/Datas/AdditionalDatasTest.php` 11, `Unit/Actions/AdditionalActionsTest.php` 7, `Unit/Console/ConsoleCommandsTest.php` 5, `Unit/Rules/RulesTest.php` 2, `Unit/Facades/FacadesTest.php` 1. 25 sono un `catch (Exception $e)` con solo un commento (la tautologia fu tolta lasciando il blocco vuoto), 1 un `if` vuoto: il test non puo' fallire.
- `catch` con corpo vuoto o solo commento: **35 in 7 file** (`rg -U -P -c 'catch\s*\([^)]*\)\s*\{(?:\s|//[^\n]*)*\}' Modules/User/tests --glob '*Test.php'`; controprova: la stessa `rg` su un `catch` con commento stampa 1, su un `catch { log(1); }` esce con rc=1). Sono 25 nelle tautologie, 8 in `Unit/UserGapAttackCoverageTest.php`, 1 in `Feature/Filament/Widgets/SuperAdminWidgetTest.php:222` (legittimo: asserisce dopo) e 1 in `Unit/UserModelTest.php:51` (dentro `beforeAll`, non e' un test). In piu' `Unit/UserExecuteCoverage50Test.php` ha `catch` con solo `continue`/`return`.
- I due file "coverage boost" (`UserGapAttackCoverageTest`: 5 test; `UserExecuteCoverage50Test`: 2 test su 26) sono nel gruppo `no-user-db` e invocano per riflessione ogni metodo pubblico o protetto di widget, pagine e listener con argomenti finti (`UserGapAttackCoverageTest.php:115-137`, `:139-173`). Non verificato: possono eseguire metodi con effetti (per esempio logout o salvataggi dei widget).
- Placeholder con `->skip(` : 20 righe in 8 file (`rg -n -F -e '->skip(' Modules/User/tests`), per esempio `Unit/Models/RoleTest.php`; sono scelte di `phpstan-test-wave-user-b`, non rientrano qui.

#### Lavoro
Ordine, dal meno rischioso. Nessun Pest: la verifica e' `php -l` + PHPStan sui file toccati.
1. `Feature/Passport/ClientCredentials.php`: duplicato a nomi uguali di `ClientCredentialsTest.php`. Rimuovere il file senza suffisso (policy di 7.3: duplicato senza righe proprie). Verifica prima `diff <(rg -o -P "^test\('[^']+'" ClientCredentials.php) <(rg -o -P "^test\('[^']+'" ClientCredentialsTest.php)` vuoto.
2. `Feature/user-management-business-logic.php`: va coordinato con il passo 8 della gemella. Raccomando di far sopravvivere la versione Pest: aggiungere ad essa i test PHPUnit rimasti (se ancora validi: `is doctor` e `is patient` sono di un dominio che User non ha), rinominarla `UserManagementBusinessLogicTest.php` e togliere la classe PHPUnit. Evita di sistemare due volte lo stesso file (572 righe PHPUnit).
3. Le 26 tautologie: ogni file diventa un test con dataset. Esempio per i Data: `test('is instantiable', fn (string $class) => expect($class::from([]))->toBeInstanceOf($class))->with([PermissionData::class, ...]);`; per i comandi `new $class`; per le Actions `app($class)`. Rischio: se un `from([])` oggi lancia, il test diventa rosso. E' l'informazione che mancava: si decide classe per classe (`toThrow(<eccezione>)` o fix). -300 righe circa.
4. `UserGapAttackCoverageTest` e `UserExecuteCoverage50Test`: non riscriverli alla cieca. Prima decisione (vedi sotto); fino ad allora escluderli dal primo run (un file per volta, mai l'intera suite).
5. 7 classi PHPUnit in stile Pest: solo dopo la gemella (che le porta su `Modules\User\Tests\TestCase` senza `RefreshDatabase`). Sono 2411 righe e 150 test che Pest esegue gia' cosi' come sono: il valore e' stilistico.
6. Gate: ripristinare il controllo di 7.3 (il comando del brief, filtrato su tutti i moduli) in `audit-module-theme-root-files.sh` o in un test di architettura.

#### Acceptance criteria
- [ ] `/usr/bin/find Modules/User/tests -name '*.php' ! -name '*Test.php' -print0 | xargs -0 rg -P -l '^\s*(test|it|describe)\s*\('` non stampa nulla (oggi 2 file).
- [ ] `rg -P -c 'assertTrue\(true\) removed' Modules/User/tests` non stampa nulla (oggi 26).
- [ ] Nessun `catch` vuoto nei test eccetto i 2 giustificati: `rg -U -P -c 'catch\s*\([^)]*\)\s*\{(?:\s|//[^\n]*)*\}' Modules/User/tests --glob '*Test.php'` stampa solo `SuperAdminWidgetTest.php:1` e `UserModelTest.php:1` (oggi 35 in 7 file).
- [ ] Passo 5 (se approvato): `rg -P -l '^\s*class\s+\w+\s+extends\s+[\w\\]*TestCase' Modules/User/tests | rg -v 'tests/TestCase.php'` non stampa nulla.
- [ ] `php -l` pulito e PHPStan gated a zero sui file toccati.

#### Verifica
- Prima e dopo: i quattro comandi di "Stato misurato"; ogni "0" ha la controprova (`rg` sul file `ClientCredentialsTest.php`, `git grep -P` per le tautologie).
- Dopo il via libera: `bash bashscripts/tools/pest-scratch-db.sh <file>` un file per volta (lo cita la gemella); atteso verde o skip esplicito, mai `migrate`.

#### Vincoli
- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: non toccare i file della gemella (stesse 7 classi) senza coordinarsi; mai ripristinare `RefreshDatabase`; test solo su MySQL.

#### Decisioni aperte
1. Sopravvive il file Pest o la classe PHPUnit di `UserManagementBusinessLogic`? Raccomando il Pest (vedi passo 2); serve dirlo anche alla gemella.
2. I due file "coverage boost" si cancellano o si riscrivono? Raccomando cancellarli dopo aver verificato che nessun altro test copra quei rami: eseguono metodi a caso con argomenti finti e non verificano nulla.
3. Convertire le 7 classi a Pest o lasciarle in stile PHPUnit? Raccomando lasciarle: il costo e' 2411 righe e il beneficio solo di stile.
4. `Modules/User/phpunit.xml.dist` stantio (`./Tests`, sqlite): correggerlo o toglierlo? Raccomando toglierlo in una story a parte.

#### Come ripartire
1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel && /usr/bin/find Modules/User/tests -name '*.php' ! -name '*Test.php' -print0 | xargs -0 rg -P -l '^\s*(test|it|describe)\s*\('` e `rg -P -c 'assertTrue\(true\) removed' Modules/User/tests`: rimisurare 2 e 26.
2. Passo 1 (duplicato `ClientCredentials.php`) e passo 3 sul file piu' piccolo, `Unit/Facades/FacadesTest.php`, poi `php -l`.
3. Annotare qui le cifre finali e che Pest non e' stato eseguito.


<a id="0195-user-test-senza-refresh-database-19c359c0d4"></a>

## Test User senza RefreshDatabase

Fonte `stories/0195-user-test-senza-refresh-database.story.md` · stato ready-for-dev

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

Fase BMAD: Dev (story pronta, esecuzione dei test bloccata fino alla guardia e al verdetto utente).

#### Richiesta

Come maintainer del modulo User voglio che nessun test del modulo possa lanciare `migrate:fresh`, cosi' che un agente o un CI che esegue Pest non possa mai cancellare lo schema di un database.

Il 2026-10-20 un agente ha eseguito Pest su file User con `RefreshDatabase`. La regola di progetto lo vieta (`bashscripts/ai/wiki/rules/data-sacred-no-destructive-db.md`, sezione "Cosa fare invece / Test"): l'isolamento si ottiene con `DatabaseTransactions` nel `TestCase` del modulo.

#### Scopo

I test dei model User (Device, Permission, Profile, Team, Tenant, BaseUser), dell'action `GetCurrentDeviceAction` e della logica utente/ruoli/permessi devono verificare il comportamento senza toccare lo schema. `RefreshDatabase` fa `migrate:fresh` sulla connessione di default (`<nome progetto>_data_test` secondo `.env.testing`) e poi migra anche le altre connessioni (`user` su `<nome progetto>_user_test`, `limesurvey` su `<nome progetto>_survey_test`, `activity` su `<nome progetto>_data_test`).

Errore osservato il 2026-10-20 tra le 12:26 e le 12:28 UTC in `Modules/User/tests/Unit/Models/BaseUserTest.php` (riga 12, `uses(TestCase::class, RefreshDatabase::class)`): `SQLSTATE[42000] 1061 Duplicate key name 'extras_model_id_index' (Connection: limesurvey, Database: <nome progetto>_survey_test)`. Meccanismo probabile, non verificato (nessun accesso al database in questa story): `migrate:fresh` svuota solo il DB di default, dove sta anche il registro `migrations`, quindi le migration ripartono su `limesurvey` e `user` dove le tabelle esistono gia'.

#### Stato misurato

Misure del 2026-10-20 13:43 UTC, dalla cartella `laravel`. Pattern dei casi reali (esclude commenti e stringhe di skip):

```
P='^\s*(use\s+(?:Illuminate\\Foundation\\Testing\\)?(?:RefreshDatabase|DatabaseMigrations|LazilyRefreshDatabase|DatabaseTruncation)\s*[;,]|.*uses\(.*(?:RefreshDatabase|DatabaseMigrations|LazilyRefreshDatabase)|.*(?:artisan|Artisan::call)\(\s*[\x27"]migrate)'
```

Valori (comandi nel blocco sotto):

- File User con uso reale: 8 (16 righe, import piu' uso) con `rg -l` e `rg -n`.
- Stessi file con il secondo metodo (`git grep -w`): 8, dopo aver scartato le due righe di `RoleTest.php` e `UserTest.php`, che nominano il termine solo dentro `->skip('...')`.
- File che nominano il termine anche solo in commenti o stringhe: 13.
- File User su `Tests\TestCase` radice (senza transazioni): 19.

```
rg -l -P -e "$P" Modules/User/tests --glob '*.php'
rg -n -P -e "$P" Modules/User/tests --glob '*.php' | wc -l
git -C Modules/User grep -n -w -E 'RefreshDatabase|DatabaseMigrations|LazilyRefreshDatabase|DatabaseTruncation' -- tests
rg -l -P -e "RefreshDatabase|DatabaseMigrations|migrate:fresh|artisan\('migrate" Modules/User/tests --glob '*.php'
rg -l -P -e '^use Tests\\TestCase;' Modules/User/tests
```

Riconciliazione dei conteggi: il coordinatore aveva 11 file, l'altra sessione 8. Il 8 e' il numero giusto. I 3 file in piu' sono falsi positivi: `Feature/MigrateDbTest.php` (solo `skipTest` con la stringa "migrate:fresh"), `Unit/Models/RoleTest.php` e `Unit/Models/UserTest.php` (un solo `it(...)->skip(...)` con la parola nel commento). Altri 2 file citano il termine solo nel commento: `Feature/TeamManagementBusinessLogicTest.php` e `Feature/Api/UserApiTest.php`. Per questo il pattern dell'AC non e' la ricerca banale della parola.

Controprova del pattern: `printf 'uses(TestCase::class, RefreshDatabase::class);\n' \| rg -c -P -e "$P"` stampa 1; `printf ' * RefreshDatabase vietato\n' \| rg -c -P -e "$P"` non stampa nulla (exit 1).

#### Lavoro

Premessa che cambia il piano: i 7 file su `Tests\TestCase` radice (`laravel/tests/TestCase.php`, che ora ha solo la guardia in `createApplication()`) NON hanno `DatabaseTransactions`. Togliere il trait e basta farebbe passare da "cancella lo schema" a "lascia righe vere in `<nome progetto>_user_test`" (le factory fanno commit). Tutti vanno spostati su `Modules\User\Tests\TestCase` (`tests/TestCase.php:65-67`, `use DatabaseTransactions`, `$connectionsToTransact = ['mysql', 'user']` a riga 124).

Seconda premessa: `assertDatabaseHas('devices', ...)` con una stringa legge la connessione di DEFAULT, non `user` (`vendor/laravel/framework/src/Illuminate/Foundation/Testing/Concerns/InteractsWithDatabase.php:339-346` e `:396-399`: `newModelFor` restituisce null per una stringa). Sono 30 chiamate (UserManagement 9, Team 5, Device 4, Permission 4, Profile 4, Tenant 4). Si passa la classe: `assertDatabaseHas(Device::class, [...])`, che usa la connessione del model.

Ordine di esecuzione (dal meno al piu' invasivo sul DB). Righe = import / uso del trait.

1. `Unit/Models/BaseUserTest.php` (righe 7 e 12, 2 test). Non tocca il DB: una sottoclasse anonima di `BaseUser` e due asserzioni su `getTable()` e `class_uses_recursive`. Fix: `uses(TestCase::class)->group('no-user-db');` (convenzione gia' presente in `Unit/Models/BaseTeamBehaviorTest.php:18`), rimuovere l'import. Rischio: nessuno.
2. `Unit/Actions/GetCurrentDeviceActionTest.php` (8 / 18, 12 test). Verifica il mapping Agent -> attributi del Device e l'eccezione per `mobile_id` vuoto. Il DB serve (l'action fa `firstOrCreate` e `update`, `app/Actions/GetCurrentDeviceAction.php:36,40,45,49`). Fix: `extends Modules\User\Tests\TestCase`, nessun trait. Alternativa senza DB (se si vuole): sottoclasse di `Device` che sovrascrive `firstOrCreate` e `update`. Raccomandato il primo: meno codice.
3. `Unit/Models/PermissionTest.php` (7 / 13, 21 test) e 4. `Unit/Models/DeviceTest.php` (7 / 13, 24 test). Sei test di Permission e due di Device sono gia' senza DB. 5 test di Permission e 1 di Device creano una riga solo per `method_exists`: usare `new Permission()` / `new Device()`. Il resto usa le factory: base module, `assertDatabaseHas(Model::class, ...)`.
5. `Unit/Models/ProfileTest.php` (7 / 13, 26 test): 8 test creano una riga solo per `method_exists`, usare `new Profile()`. Due test sono gia' senza DB.
6. `Unit/Models/TenantTest.php` (7 / 15, 20 test): 3 test `method_exists` senza riga. Attenzione: asserisce `$tenant->settings` come array (riga 53) mentre `test_can_find_tenants_by_settings_value` (riga 237) scrive il JSON a mano perche' il model non ha il cast. Prima la story `0193-user-tenant-fillable-cast-e-colonne.story.md`, poi questo file.
7. `Unit/Models/TeamTest.php` (7 / 14, 14 test): tutto DB (Team + `User::factory()`), solo base module e 5 asserzioni sulla classe.
8. `Feature/UserManagementBusinessLogicTest.php` (10 / 20, 33 test, 6 skip): ruoli, permessi, soft delete, `forceDelete` (riga 354) e un `post('/register')` (riga 497). Tutto DB: base module e 9 asserzioni sulla classe.

Fuori ordine, nessuna modifica obbligatoria: `Feature/MigrateDbTest.php` (16 righe, solo skip, il titolo invita a implementare il vietato), `RoleTest.php`, `UserTest.php`: vedi decisioni.

#### Acceptance criteria

- [ ] `rg -n -P -e "$P" Modules/User/tests --glob '*.php'` non stampa nulla (oggi 16 righe in 8 file). Controprova: la `printf` della sezione "Stato misurato" stampa 1.
- [ ] Nessuno dei 7 file di classe estende `Tests\TestCase`: `rg -l -P -e '^use Tests\\TestCase;' Modules/User/tests/Unit/Models/{Device,Permission,Profile,Team,Tenant}Test.php Modules/User/tests/Unit/Actions/GetCurrentDeviceActionTest.php Modules/User/tests/Feature/UserManagementBusinessLogicTest.php` non stampa nulla.
- [ ] Nessun `assertDatabase(Has|Missing|Count)('<stringa>'` nei 6 file con asserzioni: `rg -c -P -e "assertDatabase(Has|Missing|Count)\('" <6 file>` non stampa nulla (oggi 30).
- [ ] `php -l` pulito sugli 8 file; PHPStan (gate condiviso) sugli 8 file, exit 0.
- [ ] Prima esecuzione reale solo dopo le due condizioni (guardia + conferma utente) e solo con `bash bashscripts/tools/pest-scratch-db.sh <un file>`, un file alla volta nell'ordine sopra.

#### Verifica

1. Prima di ogni edit: `bashscripts/lock/check.sh <file>`; a fine edit i comandi AC sopra.
2. `git -C Modules/User diff --stat -- tests` deve toccare solo gli 8 file (piu' `TenantTest` solo dopo la story Tenant).
3. Dopo il via libera: output atteso di `pest-scratch-db.sh` sul primo file = test verdi o skip, mai `migrate`/`1061` nel log; l'ultima riga dello script e' `scratch eliminato: 0 rimasti`. Controprova: se lo script esce prima (exit 3) nessun test e' partito e nessun DB va ripulito.

#### Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-<nome progetto>-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `<nome progetto>_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: test solo su MySQL, mai sqlite (memoria `tests-mysql-never-sqlite`); `.env.testing` e' tracciato in git con credenziali reali, non stamparlo mai (leggere solo i nomi `DB_DATABASE*`); non ripristinare `RefreshDatabase` nemmeno "solo per questo file".

#### Decisioni aperte

1. Via libera a lanciare Pest solo tramite `pest-scratch-db.sh` (DB creato e eliminato a ogni run, prefisso `claude_scratch_pest_` accettato dalla guardia). Raccomandato: si. Il 2026-10-08 la memoria diceva che i `*_test` non esistevano; l'errore 1061 del 2026-10-20 prova che almeno `<nome progetto>_survey_test` esiste. Stato dei tre `*_test` dopo l'incidente: non verificato (nessun accesso al DB).
2. Cancellare `Feature/MigrateDbTest.php` (solo skip, nome ingannevole). Raccomandato: si, dopo il primo run verde.
3. Il ramo sqlite di `tests/TestCase.php` (righe 74-78, `prepareSharedSqliteForTesting`) contraddice la regola "solo MySQL": rimuoverlo in una story a parte. Raccomandato: si, non in questa.
4. Le 12 classi restanti su `Tests\TestCase` radice (`Unit/{Permission,HasTeamsTrait,Tenant,AuthenticationBusinessLogic,User,UserModel}Test`, `Unit/Datas/PasswordDataTest`, `Feature/ChangeProfilePasswordTest`, `Feature/Filament/{Actions/ChangePasswordActionTest,Pages/CreateUserTest,Pages/ListUsersTest,Widgets/LoginWidgetTest}`) scrivono senza transazione se toccano il DB: spetta alla story di igiene test dell'altra sessione.

#### Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_<nome progetto>_fila5/laravel && rg -n -P -e "$P" Modules/User/tests --glob '*.php'` (definire `$P` come sopra): confermare le 16 righe e partire da `BaseUserTest.php`.
2. Applicare i passi 1-8 nell'ordine, con `php -l` dopo ogni file; saltare `TenantTest.php` finche' la story `0193-user-tenant-fillable-cast-e-colonne.story.md` non e' chiusa.
3. Chiudere con gli AC statici (nessun test lanciato); aggiornare questo file con le cifre finali e scrivere nel report "Pest non eseguito, in attesa della guardia e del verdetto utente".


<a id="0196-phpstan-zero-errors-user-bb91ddd0cf"></a>

## Story: PHPStan zero errori: modulo User

Fonte `stories/0196-phpstan-zero-errors-user.story.md` · stato in-progress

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
  - "../../../../../docs/stories/0001-all-modules-phpstan-zero-errors.story.md"
  - "../phpstan-fixes.md"
~~~

</details>

#### User Request

Swarm PHPStan (2026-10-28): zero errori nel modulo `User` (31 errori di baseline), risolvendo la causa e non l'errore; codice migliore, DRY/KISS.

#### Analysis

31 errori = 4 cause, non 31 problemi.

| Causa radice | Errori | Scopo del codice | Soluzione |
|---|---|---|---|
| `typeCoverage.paramTypeCoverage` (soglia 99 % **di progetto**, vedi story 7.4) | 28 | closure Filament e callback dei test con parametri senza tipo | tipo nativo sul parametro, scelto leggendo cosa Filament/Laravel inietta davvero |
| `return.unusedType` su `getConsoleCommand(): ?Command` | 2 | `RolesSeeder` e `UserMassSeeder` scrivono sull'output dell'artisan command solo se esiste | helper privato inutile eliminato: `$this->command?->info()` diretto (come Activity, Geo) |
| `method.notFound` `PasswordBroker::createToken()` | 1 | `AuthFlowRedirectsTest` genera il token di reset per montare `ResetPasswordWidget` | `Password::createToken($user)`: la facade lo documenta e lo inoltra al broker di default |

Scelte sui tipi (nessun `mixed` di comodo):

- `$context` Filament (`required()`, `disabled()`, `visible()`) → `string` (e' `getOperation(): string`).
- `$livewire` → `Livewire\Component`; `$record` nel `state()` di `UserForm` → `?Model` (nullo in creazione, il corpo gia' lo gestiva); `$record` nel `getStateUsing` di `DomainsRelationManager` → `Model` (relation manager = sempre Eloquent), tolto il `is_object` ridondante.
- `$state` di un `TextInput` → `?string` (nome tenant, password). `mixed` solo in `OauthTokensRelationManager` (`expires_at`): il tipo dello stato dipende dal cast del modello e il corpo lo verifica gia' con `instanceof Carbon`.
- `CreateRole`/`EditRole`: il filtro usava solo la chiave, il valore `$_permission` era inutile → `collect($data)->keys()->filter(fn (string $key))->values()`; stessa semantica, un parametro in meno.
- Test: `ReflectionProperty`, `ReflectionParameter`, `stdClass`, `Permission`, `Filament\Tables\Columns\Column`.

#### Result (verificato 2026-10-28)

- Modulo: `phpstan analyse Modules/User Modules/Gdpr Modules/UI` → **31 → 0** errori in User.
- Full-tree (`phpstan analyse`, perimetro `Modules/`): 0 errori in User e **0 `paramTypeCoverage` nell'intero albero** (soglia 99 % raggiunta con il contributo degli altri moduli). Il controllo di modulo da solo non lo vede: `tomasvotruba/type-coverage` salta il calcolo se non sono analizzati tutti i path.
- `php -l` pulito su tutti i file toccati (17).
- **Pest non eseguito**: `.env.testing` punta a MySQL. I test toccati cambiano solo i tipi dei callback e la chiamata `Password::createToken`.

#### Acceptance Criteria

- [x] 0 errori PHPStan in `Modules/User` (modulo e full-tree)
- [x] Nessun `@phpstan-ignore`, baseline o modifica a `phpstan.neon`
- [x] Nessun file cancellato o spostato
- [ ] Pest in sqlite sui test toccati (`AuthFlowRedirectsTest`, `PermissionTest`, `PasswordDataTest`, `OauthLocaleBindingContractTest`, `AuthenticationBusinessLogicTest`)
- [ ] Commit nel `.git` del modulo (non richiesto dall'utente)

#### Decisioni aperte

- `TenantResource/Schemas/CustomerForm.php` e' identico a `TenantForm.php` (cambia solo il nome della classe) e nessuno lo referenzia: duplicato da eliminare o da collegare a una risorsa Customer, decisione dell'utente.
- `CreateRole`/`EditRole` duplicano lo stesso filtro dei permessi dal form: candidato per una Action condivisa.
- Listener duplicato segnalato il 2026-10-06: lasciato intatto, come richiesto.

#### GitHub (tracciamento)

##### Issues
- TODO (`gh` non installato su questa macchina)
##### Discussions
- TODO

#### Ripresa 2026-11-17

Riaperta: residuali da baseline593 (lang duplicate keys, Livewire tipizzazione, CreateUserTest mistyped `$page`, Reset `@phpstan-ignore`). Fix purpose-first applicati; rimisurare `Modules/User` quando host `pgrep phpstan` ≤6. Docs: canonico [phpstan-fixes.md](../reference/raccolta-verifiche.md#phpstan-fixes-90094e7873) — non aggiungere altri file phpstan*.


<a id="0197-assert-isinstanceof-usercontract-audit-1db6557047"></a>

## STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide

Fonte `stories/0197-assert-isinstanceof-usercontract-audit.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-assert-isinstanceof-usercontract-audit-2026-09-21
slug: assert-isinstanceof-usercontract-audit-2026-09-21
title: "STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide"
description: "Modules\\User\\Models\\User e Modules\\Quaeris\\Models\\User sono sorelle (entrambe figlie di BaseUser), non genitore/figlio: instanceof/Assert contro il model concreto sbagliato e' sempre falso a runtime per l'auth model reale. Pattern ricorrente, gia' documentato in 0179-user-profile-volt-instanceof-wrong-user-class.md; oggi trovate altre occorrenze, una gia' corretta da sessione concorrente."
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
  - 0179-user-profile-volt-instanceof-wrong-user-class.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
~~~

</details>

#### Contesto

Utente, mid-turn su un altro task: "fare Assert::isInstanceOf($user,
User::class); e' sbagliato meglio confrontare con UserContract!" — stesso
principio architetturale gia' documentato in
`0179-user-profile-volt-instanceof-wrong-user-class.md` (2026-09-03/04):
`config/auth.php` usa `Modules\Quaeris\Models\User` come auth model reale,
`Modules\User\Models\User` e' una classe **sorella** (entrambe estendono
`Modules\User\Models\BaseUser`), non genitore/figlio. `instanceof`/`Assert`
contro il model concreto sbagliato fallisce sempre a runtime per l'utente
autenticato reale.

#### Trovato durante l'audit

`Modules/User/app/Models/Traits/IsProfileTrait.php` aveva 5 occorrenze:
```php
Assert::isInstanceOf($user, User::class);
```
in `getFullNameAttribute`, `getFirstNameAttribute`, `getLastNameAttribute`,
`toggleSuperAdmin`, `userName()`.

**Gia' corretto** quando ho verificato (`git diff` mostrava
`UserContract::class` ovunque, import `use Modules\User\Models\User;`
rimosso): una sessione concorrente sulla stessa working tree condivisa aveva
appena applicato esattamente questo fix, in parallelo alla segnalazione
dell'utente. Nessuna mia azione necessaria su questo file — verificato solo
lo stato finale (`git diff` completo salvato in memoria
`profile-contract-over-model.md`).

#### Non ancora corretto (stesso pattern, trovati ma fuori scope immediato)

Grep `isInstanceOf.*User::class` sul repo (esclude `vendor`) ha trovato altri
4 file con lo stesso `User::class` concreto, non toccati in questa sessione:

| File | Riga |
|---|---|
| `Modules/User/app/Filament/Resources/UserResource/Pages/BaseEditUser.php` | 36 |
| `Modules/User/app/Filament/Resources/UserResource/Pages/EditUser.php` | 35 |
| `Modules/Cms/app/Http/Volt/VerifyComponent.php` | 21 |
| `Modules/Tenant/tests/Unit/TenantModelsTest.php` | 72 |

`LoginController.php` e `AssignTeamCommand.php` usano gia' `BaseUser::class`
(il genitore comune concreto, non `UserContract`) — pattern diverso,
probabilmente accettabile (`BaseUser` e' comune a entrambe le sorelle), non
toccato, non auditato a fondo in questa story.

#### Decisione

Fix da confermare con l'utente prima di procedere sui 4 file residui: stesso
tipo di modifica (swap `User::class` → `UserContract::class`, rimuovere
import inutilizzato se non serve altrove nel file), rischio basso ma tocca
4 file in 3 moduli diversi (User, Cms, Tenant) — fuori dall'Owned
File/Module Scope implicito di questa segnalazione puntuale.

#### Second brain aggiornato

`profile-contract-over-model.md` esteso con la regola esplicita per
`Assert::isInstanceOf` + l'elenco dei 4 file residui.

#### Status

`review` — fix confermato per `IsProfileTrait.php` (gia' fatto da altri),
audit completato per il resto del repo, correzione dei 4 file residui in
attesa di conferma esplicita dell'utente.


<a id="0198-auth-pages-i18n-en-de-es-8f1b3e49ec"></a>

## Login e registrazione in inglese, tedesco e spagnolo

Fonte `stories/0198-auth-pages-i18n-en-de-es.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Login e registrazione in inglese, tedesco e spagnolo](#0210-auth-pages-i18n-en-de-es-75d9bb48d1). Originale: `git cat-file -p 3723707d60596b723b5bbe972b8fdd0196b264f9`.

Righe presenti solo qui:


**Aperto**

  [map-controls-i18n-it-en-de-es.story.md](../../../../Geo/docs/bmad/stories/0026-map-controls-i18n-it-en-de-es.story.md)).


<a id="0199-auth-password-widgets-view-not-found-b26831ebb7"></a>

## [STORY] ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste

Fonte `stories/0199-auth-password-widgets-view-not-found.story.md` · stato review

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
  - ./0184-retire-auth-livewire-twins.story.md
  - ../auth-widgets-view-namespaces-widget-autenticazione-namespace.md
  - ../wiki/log.md
  - ../../../../../bashscripts/ai/wiki/rules/filament-template-as-dress.md
  - ../../../../../bashscripts/ai/wiki/rules/filament-auth-widgets-rule.md
  - ../../../../../bashscripts/ai/wiki/memories/feedback_no_protected_view_xot_basewizard.md
  - ../../../../../bashscripts/ai/wiki/rules/post-edit-quality-gate.md
  - ../../../../../docs/chat/user-auth-widgets-view-convention.md
~~~

</details>

Fase BMAD: implementazione chiusa, in attesa di revisione. Story scritta prima del codice e aggiornata con l'esito.

#### In breve

- **Sintomo.** `./vendor/bin/phpstan analyse Modules` chiudeva con 2 errori `property.defaultValue`, uno per widget.
- **Causa.** I due widget dichiaravano `$view = 'pub_theme::filament.widgets.auth.*-widget'`, una vista che non esiste in nessun tema ne' nel modulo.
- **Portata reale.** Non era un problema di tipi: istanziare uno dei due widget sollevava `View not found`.
- **Secondo difetto, trovato dal test.** I due blade usavano `$getForm()`, variabile che nelle viste dei widget non esiste: anche con il nome giusto non si sarebbero renderizzati.
- **Correzione.** Tolto `$view`, blade portati al percorso convenzionale, `$getForm()` sostituito con `{{ $this->form }}`.
- **Esito.** `phpstan analyse Modules` senza errori. I due widget risolvono la vista e si renderizzano.

#### Richiesta

L'utente ha rilanciato PHPStan dopo il fix dei fatal in Quaeris e ha chiesto di risolvere i 2 errori rimasti seguendo prima linee guida, documentazione, story, issue e discussion. Davanti a due strade ha risposto: seguire sempre cio' che dice la convenzione.

```text
User/app/Filament/Widgets/Auth/ForgotPasswordWidget.php:21
  Property ...ForgotPasswordWidget::$view (view-string) does not accept default value of type string.
User/app/Filament/Widgets/Auth/ResetPasswordWidget.php:27
  Property ...ResetPasswordWidget::$view (view-string) does not accept default value of type string.
```

#### Che cosa dice la documentazione

| Fonte | Che cosa stabilisce |
|---|---|
| `bashscripts/ai/wiki/rules/filament-template-as-dress.md` (trigger map, riga "Filament Widget + template Blade") | Un widget che estende `XotBaseWidget` non dichiara `protected string $view` se segue la convenzione. La vista la risolve `XotBaseWidget::resolveView()` con `GetViewByClassAction`: prima `pub_theme::...`, poi `modulo::...`. Il blade mostra il form con `{{ $this->form }}`. |
| `bashscripts/ai/wiki/memories/feedback_no_protected_view_xot_basewizard.md` | Un `$view` scritto a mano non e' innocuo: scavalca la risoluzione automatica e puo' bloccare l'override del tema. |
| Trigger map, riga "XotBaseWidget: no `$view` sul dominio (`GetViewByClassAction`)" | Stessa regola. La pagina di concetto che cita non esiste in questo repository. |
| `laravel/Modules/User/docs/auth-widgets-view-namespaces-widget-autenticazione-namespace.md` | Le viste dei widget di autenticazione devono poter essere personalizzate dal tema (`pub_theme::`). |
| `bashscripts/ai/wiki/rules/filament-auth-widgets-rule.md` | I form di autenticazione sono widget Filament del modulo User, non Blade o Volt scritti a mano. |
| Issue [module_user_fila5#18](https://github.com/laraxot/module_user_fila5/issues/18), chiusa | Stesso errore su `LoginWidget`. Avverte: se il file blade non esiste, il valore e' sbagliato a prescindere da PHPStan. |
| Issue [module_user_fila5#25](https://github.com/laraxot/module_user_fila5/issues/25) e discussion [#26](https://github.com/laraxot/module_user_fila5/discussions/26), aperte | Migrazione dei 6 widget auth a `formClass()` e `schemaMethod()`. Non trattano le viste. |
| `bashscripts/ai/wiki/rules/post-edit-quality-gate.md` e istruzioni di PHPStan | Vietati `@phpstan-ignore`, `@var` inline e cast messi solo per zittire l'errore. |

Prima di iniziare: nessun lock sui file, nessun claim in `docs/chat/`, repository `module_user_fila5` e `theme_zero_fila5` allineati ai remoti.

#### Analisi

##### Quando e' nato l'errore

Commit `c79b3e996` del modulo User, 2026-10-11:

```diff
-    protected string $view = 'user::widgets.auth.forgot-password-widget';
+    protected string $view = 'pub_theme::filament.widgets.auth.forgot-password-widget';
-    protected string $view = 'user::widgets.auth.reset-password-widget';
+    protected string $view = 'pub_theme::filament.widgets.auth.reset-password-widget';
```

L'intento coincide con la documentazione: viste sotto `filament/widgets/auth`, sovrascrivibili dal tema. I file blade pero' non erano stati creati.

##### Che cosa esisteva

```text
$ find Themes Modules -name '*forgot-password*.blade.php' -o -name '*reset-password*.blade.php'
Modules/User/resources/views/widgets/auth/forgot-password-widget.blade.php
Modules/User/resources/views/widgets/auth/reset-password-widget.blade.php

$ php artisan tinker
pub_theme::filament.widgets.auth.forgot-password-widget => NON esiste
pub_theme::filament.widgets.auth.reset-password-widget  => NON esiste
user::widgets.auth.forgot-password-widget               => esiste
user::widgets.auth.reset-password-widget                => esiste
```

Vista con cui ogni widget si ritrovava dopo il costruttore, prima della correzione:

```text
LoginWidget          => pub_theme::filament.widgets.auth.login
RegisterWidget       => xot::filament.widgets.base
ForgotPasswordWidget => ECCEZIONE: View not found: pub_theme::filament.widgets.auth.forgot-password, user::filament.widgets.auth.forgot-password
ResetPasswordWidget  => ECCEZIONE: View not found: pub_theme::filament.widgets.auth.reset-password, user::filament.widgets.auth.reset-password
```

`LoginWidget` e' il modello che funziona: nessun `$view`, blade a `filament/widgets/auth/login.blade.php`.

##### Perche' PHPStan aveva ragione

Larastan accetta una stringa come `view-string` solo se la vista esiste. Aggiungere `/** @var view-string */`, come proponeva l'opzione A della issue 18, avrebbe fatto sparire l'errore e lasciato il difetto.

##### Il secondo difetto

Con la vista finalmente trovata, il test di rendering ha fallito cosi':

```text
ViewException
Undefined variable $getForm (View: .../Modules/User/resources/views/filament/widgets/auth/forgot-password.blade.php)
```

I due blade cominciavano con `$form = $getForm();`. `$getForm` e' una variabile delle viste dei campi Filament, non di un widget Livewire. Nessun altro blade del progetto la usa. Quei due file non potevano renderizzarsi nemmeno prima dell'11 ottobre.

#### Modifiche

Codice:

- `app/Filament/Widgets/Auth/ForgotPasswordWidget.php` e `ResetPasswordWidget.php`: tolta la riga `protected string $view`. Nient'altro.
- Blade spostati al percorso che `GetViewByClassAction` calcola:

| Da | A | Nome della vista |
|---|---|---|
| `resources/views/widgets/auth/forgot-password-widget.blade.php` | `resources/views/filament/widgets/auth/forgot-password.blade.php` | `user::filament.widgets.auth.forgot-password` |
| `resources/views/widgets/auth/reset-password-widget.blade.php` | `resources/views/filament/widgets/auth/reset-password.blade.php` | `user::filament.widgets.auth.reset-password` |

- Nei due blade: tolto il blocco `@php $form = $getForm(); @endphp` e sostituito `{{ $form }}` con `{{ $this->form }}`. Il resto e' identico.

Test:

- `tests/Unit/Filament/Widgets/Auth/AuthWidgetsResolveConventionalViewTest.php` (nuovo).

File di traduzione: `lang/it/user_form.php` ha due chiavi in piu', `fields.token.label` e `fields.token.placeholder`. Le ha scritte il meccanismo di etichette del progetto quando il test ha renderizzato il form di reset. Nessuna chiave tolta o cambiata.

Il tema puo' ora sovrascrivere le due viste creando `filament/widgets/auth/forgot-password.blade.php` e `reset-password.blade.php`, senza toccare il PHP.

#### RegisterWidget: non toccato, e perche'

In fase di analisi avevo scritto che `RegisterWidget` aveva lo stesso difetto e si correggeva spostando il suo blade. Era sbagliato, e l'ho visto solo aprendo il file:

- `resources/views/widgets/auth/register-widget.blade.php` contiene soltanto un `</div>`. Non e' una vista, e' un resto.
- La vista su cui `RegisterWidget` ripiega oggi, `xot::filament.widgets.base`, e' un segnaposto con un avviso, non un form.

Il blade era gia' stato spostato: l'ho rimesso al suo posto prima di qualunque verifica. `RegisterWidget` resta com'era. Gli serve una vista vera, che va scritta: e' un lavoro a parte.

#### Verifica

Test scritto prima della correzione. Rosso, 8 falliti su 9:

```text
$ ./vendor/bin/pest --no-coverage Modules/User/tests/Unit/Filament/Widgets/Auth/AuthWidgetsResolveConventionalViewTest.php
  Manca la vista user::filament.widgets.auth.forgot-password per Modules\User\Filament\Widgets\Auth\ForgotPasswordWidget
  Exception  View not found: pub_theme::filament.widgets.auth.forgot-password, user::filament.widgets.auth.forgot-password
exit=2
```

Dopo la correzione (2026-10-13, 12:33 CEST):

```text
$ bash ../bashscripts/quality-gates/class-load-fatals/find-class-load-fatals.sh
files=3453 problems=0

$ ./vendor/bin/phpstan analyse --no-progress --memory-limit=-1 <i 2 widget e il test>
 [OK] No errors

$ ./vendor/bin/pint --test <gli stessi 3 file>
{"tool":"pint","result":"passed"}

$ ./vendor/bin/pest --no-coverage Modules/User/tests/Unit/Filament/Widgets/Auth/AuthWidgetsResolveConventionalViewTest.php
  ✓ il widget auth non dichiara $view                                  (forgot password, reset password)
  ✓ il modulo fornisce la vista convenzionale del widget auth          (forgot password, reset password)
  ✓ il widget auth risolve la vista convenzionale                      (forgot password, reset password)
  ✓ il widget auth si renderizza con il form della sua vista           (forgot password, reset password)
  Tests:    8 passed (18 assertions)
```

L'ultimo test monta il widget con Livewire e controlla che nell'HTML ci sia `wire:submit="sendResetLink"` o `wire:submit="resetPassword"`.

PHPStan su tutto `Modules`, lo stesso comando dell'utente, finito alle 12:34 CEST: `exit=0`, nessun errore.

PHPMD: il modulo User non ha un ruleset. Con quello di Quaeris escono due note, entrambe in metodi non toccati e gia' presenti in `HEAD`:

```text
ForgotPasswordWidget.php  ElseExpression         The method sendResetLink uses an else expression.
ResetPasswordWidget.php   CamelCaseVariableName  The variable $reset_data is not named in camelCase.
```

PHP Insights sui due widget: `exit=0`, code 100, complexity 100, architecture 88.2, style 98.7, nessun problema di sicurezza.

Non verificato a schermo: nessuna prova nel browser. Non provato l'invio reale del link ne' il reset con un token vero.

#### Criteri di accettazione

- [x] Nessuno dei due widget dichiara `$view`.
- [x] Istanziare ciascun widget non solleva eccezioni e la vista risolta esiste.
- [x] Senza override del tema la vista risolta e' `user::filament.widgets.auth.forgot-password` e `user::filament.widgets.auth.reset-password`.
- [x] I due widget si renderizzano con il form della loro vista.
- [x] `phpstan analyse Modules` senza errori.
- [x] Test Pest scritto prima della correzione e verde dopo.
- [x] PHPMD e PHP Insights senza nuove segnalazioni sui file toccati.

#### Fuori perimetro, segnalato

- **`RegisterWidget`**: vedi sopra. Oggi mostra un segnaposto invece del form di registrazione.
- **`resources/views/widgets/auth/login-widget.blade.php`**: non usato, `LoginWidget` risolve `filament.widgets.auth.login`.
- **`resources/views/pages/auth/password/reset.blade.php`**: usa `@volt('auth.password.reset')`, che la regola sui widget di autenticazione vieta.
- **`NotificationsCenterWidget`, `LogoutWidget`, `SocialLoginWidget`**: dichiarano `$view` verso viste che esistono. PHPStan non li segnala, ma sono fuori convenzione.
- **Test vicini con fallimenti che non citano i file toccati:** `LoginWidgetTest` (3 su 5, identico prima e dopo), `RegisterWidgetTest` (4 su 5), `UserGapAttackCoverageTest` (1 su 5, `mockeryExpect()` non definita). Per gli ultimi due non ho una misura di prima.

#### Procedura seguita

`check.sh` e `lock.sh` su tutti i file prima del primo edit, claim in `docs/chat/` prima di iniziare, test rosso, correzione, gate, `unlock.sh` a gate verdi. Nessun comando git che riscrive il working tree: i file sono stati spostati con `mv`.

#### Aperto

- Prova a schermo delle due pagine e dell'invio reale del link.
- Scrivere la vista di `RegisterWidget`.
- Decidere se riallineare alla convenzione anche gli altri tre widget che dichiarano `$view`.

#### Lezioni

- Un `property.defaultValue` su `$view (view-string)` vuol dire quasi sempre che la vista non esiste. Il primo controllo e' `view()->exists()`, non il docblock.
- Trovare la vista non basta: va renderizzata. Il test con `Livewire::test()` ha trovato un difetto che l'analisi statica e il controllo sull'esistenza non potevano vedere.
- Prima di spostare un file va aperto. Il blade di `RegisterWidget` era un resto di sei righe, e per pochi minuti lo avevo messo in un punto dove sarebbe stato usato.


<a id="0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre.story.md`

Status: done
Data: 2026-09-21
Modulo owner: User

#### Bug

`GET /user/admin/users` -> 500. `Spatie\Permission\Exceptions\PermissionDoesNotExist`: "There is no permission
named `oauth-access-token.view.any` for guard `web`." Origine: `OauthAccessTokenPolicy::viewAny()` ->
`$user->hasPermissionTo('oauth-access-token.view.any')`. Ambiente: 192.168.1.35:8000, PHP 8.4.25, Laravel 13.26.1.

#### Analisi BMAD

**B (business)**: un permesso mancante in DB non deve mai rompere una pagina Filament con 500; deve negare
l'accesso (comportamento sicuro di default) e potersi auto-riparare dove esplicitamente richiesto.

**M (model/architettura)**: ~230+ Policy nel repo chiamano `hasPermissionTo('<risorsa>.<abilita>')` con stringa
letterale (convenzione kebab-case + dot, es. `oauth-access-token.view.any`). Ogni User model passa da
`Modules\User\Models\BaseUser` -> trait `HasSpatiePermission`.

**A (alternative valutate, in ordine cronologico reale: l'implementazione e' cambiata piu' volte nel corso del
task, sessioni concorrenti sullo stesso repo)**:

1. Solo seeding (`PermissionSeeder::run()`): risolve solo il permesso mancante oggi, non previene la prossima
   dimenticanza. Scartata come unica soluzione.
2. Self-heal via derivazione nome permesso da classe Policy + ability (pattern gia' tentato in
   `UserPermissionBasePolicy::before()`, vedi Ridondanza): fragile, la derivazione automatica produce nomi
   diversi dalle stringhe letterali realmente usate. Scartata.
3. Override silenzioso di `hasPermissionTo()`: intercetta `PermissionDoesNotExist` su QUALUNQUE chiamata,
   ovunque nell'app, e auto-crea. Blast radius incontrollato (un typo in qualsiasi punto del codice crea
   permessi spazzatura in silenzio). Committata (`4362e42d5`), poi sostituita.
4. Metodo esplicito `hasPermissionToOrCreate()` che delega a un `ensurePermissionExists()` separato, che a sua
   volta passava per una Queueable Action (`EnsurePermissionExistsAction`) per rispettare il binding config
   `permission.models.permission`. Implementata, poi semplificata: l'indirezione via Action non aggiungeva
   nulla (il progetto estende gia' i modelli Spatie direttamente, vedi `.claude/CLAUDE.md`).
5. **Scelta finale**: un solo metodo pubblico in `HasSpatiePermission`, nessun override di `hasPermissionTo()`:
   ```php
   public function hasPermissionToOrCreate(string $permission, ?string $guardName = null): bool
   {
       $guardName ??= $this->getDefaultGuardName();
       Permission::findOrCreate($permission, $guardName);
       return $this->hasPermissionTo($permission, $guardName);
   }
   ```
   `Permission::findOrCreate()` chiamato diretto su `Modules\User\Models\Permission` (classe concreta del
   modulo, gia' `extends SpatiePermission`). Ogni Policy che vuole l'auto-create lo dichiara esplicitamente
   chiamando `hasPermissionToOrCreate()` invece di `hasPermissionTo()`. Blast radius contenuto al solo call
   site che lo richiede di proposito. Applicato a tutte le 6 abilita' di `OauthAccessTokenPolicy` (viewAny,
   view, create, update, delete, restore, forceDelete).

**D (dettagli implementazione finale)**:
- `Modules/User/app/Models/Traits/HasSpatiePermission.php`: `use HasRoles;` invariato (nessun alias/override),
  un solo metodo pubblico aggiuntivo come sopra. Permesso creato senza ruoli -> `hasPermissionTo()` ritorna
  `false` dopo la creazione: nega accesso, comportamento corretto (mai grant implicito).
- `Modules/User/app/Models/Policies/OauthAccessTokenPolicy.php`: tutte le abilita' convertite da
  `hasPermissionTo(...)` a `hasPermissionToOrCreate(...)`.
- Nessuna Action Queueable dedicata: chiamata diretta a `Permission::findOrCreate()`, coerente con la
  convenzione del repo "estendi il modello Spatie direttamente, usalo direttamente".

#### Ridondanza trovata e rimossa (due occorrenze)

1. `Modules/User/app/Models/Policies/UserPermissionBasePolicy.php` (abstract, commento "EX XotBasePolicy"):
   stesso intento (self-heal permesso mancante) ma derivazione nome rotta (non rispetta la convenzione
   kebab-case + dot usata ovunque) e **zero classi la estendono** in tutto il repo (grep repo-wide prima
   della rimozione). Dead code mai attivo. Rimosso.
2. `Modules/User/app/Actions/Permission/EnsurePermissionExistsAction.php`: Queueable Action creata
   nell'alternativa 4 sopra, passata attraverso `GetPermissionModelAction` per rispettare il binding config.
   Resa orfana dal passaggio all'alternativa 5 (chiamata diretta inline). Verificato zero chiamanti residui
   (grep repo-wide, ripetuto due volte in momenti diversi, sempre zero risultati). Rimossa, cartella
   `Actions/Permission/` vuota rimossa con essa. `GetPermissionModelAction.php` resta: ha altri chiamanti
   (`RoleResource/Pages/EditRole.php`), non toccato.

#### Verifica

Test: `Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` (5 casi):
1. Permesso esistente: comportamento identico a Spatie standard.
2. Permesso mancante via `hasPermissionToOrCreate()`: non esplode, viene creato, accesso negato.
3. `hasPermissionTo()` standard (senza opt-in): continua a esplodere su permesso mancante: conferma che il
   blast radius resta contenuto al solo `hasPermissionToOrCreate()`.
4. Permesso auto-creato: assegnabile via ruolo dopo, funziona normalmente.
5. `OauthAccessTokenPolicy::viewAny()` end-to-end: non esplode piu' su permesso mancante.

Esecuzione:
```
APP_ENV=testing CACHE_STORE=array vendor/bin/pest Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php --no-coverage
Tests:    5 passed (9 assertions)
```

PHPStan sui file finali (`HasSpatiePermission.php`, `OauthAccessTokenPolicy.php`, il test): `[OK] No errors`.

Nota di processo: piu' sessioni concorrenti hanno lavorato sullo stesso file `HasSpatiePermission.php` durante
questo task, riscrivendone l'architettura piu' volte (override silenzioso -> metodo esplicito con Action
separata -> metodo esplicito inline) senza coordinamento diretto. Una corsa di test intermedia ha mostrato 3
falliti su 5, non un bug del fix ma uno snapshot letto a meta' di una riscrittura concorrente. Rimisurato piu'
volte, stato finale stabile e confermato per iscritto qui.

#### Follow-up non risolti in questo task (fuori scope, flaggati)

1. `.env.testing` usa `CACHE_DRIVER=array` (chiave Laravel <11, ignorata da `config/cache.php` che legge
   `CACHE_STORE`, default `database`). Causa fallimento silenzioso di QUALSIASI test che tocchi permission-cache
   Spatie (tabella `cache` assente su `<nome progetto>_data_test`), non solo questo. File dichiarato generato da
   `bashscripts/tools/sync-env-testing.sh` -> non editato a mano in questo task, utente non ha ancora risposto
   se vuole che venga sistemato.

   **RISOLTO 2026-09-21** (stessa giornata, follow-up separato): fix applicato in `phpunit.xml`
   (`<env name="CACHE_STORE" value="array" />` aggiunta, `.env.testing` NON toccato: evita il
   problema del file generato). `<env>` di phpunit.xml vince su `.env.testing` a boot time. Verificato
   `.env.sqlite` (cercato per primo da `app/Application.php::environmentFile()`) non esiste su disco
   in questo repo, quindi si cade sempre su `.env.testing`. Test rieseguiti senza override CLI:
   5 passed (9 assertions). Dettagli:
   `Modules/User/docs/stories/cache-store-env-var-test-infra-phpunit-xml-usava-driver.story.md`.
2. `Modules/Lang/tests/Unit/Models/BaseModelTest.php` vs `Modules/Lang/tests/unit/models/BaseModelTest.php`
   (case-variant duplicate): rompe qualunque `--filter` che carichi l'intera suite configurata. Pre-esistente,
   non correlato a questo fix.
3. Permessi `oauth-access-token.*` non assegnati a nessun ruolo sull'ambiente 192.168.1.35:8000 (solo creati
   vuoti dal self-heal al primo accesso): accesso resta negato finche' un admin non li assegna esplicitamente
   a un ruolo. Decisione di business, non presa qui.
4. Le altre ~230 Policy del repo NON sono state convertite a `hasPermissionToOrCreate()`: solo
   `OauthAccessTokenPolicy` (quella del bug report). Ogni altra Policy che incontri lo stesso 500 va convertita
   caso per caso, di proposito (e' il compromesso scelto: blast radius contenuto invece di copertura totale
   automatica).

#### File

- `Modules/User/app/Models/Traits/HasSpatiePermission.php` (modificato: `hasPermissionToOrCreate()` unico
  metodo aggiunto, nessun override di `hasPermissionTo()`)
- `Modules/User/app/Models/Policies/OauthAccessTokenPolicy.php` (modificato: 6 abilita' su
  `hasPermissionToOrCreate()`)
- `Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` (nuovo, 5 test)
- `Modules/User/app/Models/Policies/UserPermissionBasePolicy.php` (rimosso, dead code ridondante)
- `Modules/User/app/Actions/Permission/EnsurePermissionExistsAction.php` (rimosso, reso orfano dal refactor
  verso la chiamata diretta inline)


<a id="0202-oauth-access-token-permission-self-heal-5c2fe3a537"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/0202-oauth-access-token-permission-self-heal.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d), [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0218-oauth-access-token-permission-self-heal-21-19127b161f). Originale: `git cat-file -p f16b754b57a1b18a982b8057929315f67804dc2a`.

Righe presenti solo qui:


**Follow-up non risolti in questo task (fuori scope, flaggati)**

   `Modules/User/docs/stories/0200-cache-store-env-var-test-infra.story.md`.


<a id="0204-user-quality-gate-c950bc92e7"></a>

## Story: Quality-gate closure — Modules/User (2026-09-04)

Fonte `stories/0204-user-quality-gate.story.md`

#### BMAD phase
Build + Measure (standing order pillar 5 — chiusura gate qualità di modulo).

#### Contesto
PHPStan era già stato misurato a 0 errori su `Modules/User` in una sessione precedente della stessa
giornata (2026-09-04), con e senza path arg, dopo un refresh `ide-helper:generate/meta/models`. Questa
story copre il resto del gate: phpmd, phpinsights (verificato non disponibile), pest, coverage, git.

#### Coordinamento
- Docs marker (2026-11-23): ripuliti 154 file in `docs/` con conflitti annidati;
  canone in [0186-docs-merge-conflict-markers-cleanup.story.md](storie-concluse-0173-0331.md#0186-docs-merge-conflict-markers-cleanup-0ce954fb44)
  § Coordinamento. Non tocca il gate PHP di questa story.
- Letti `docs/chat/*.md` per note/collisioni su User prima di editare. Rilevanti:
  `swarm-sync-user-cloudstorage-ownership.md` (fix `dddx()` hot-path pregressi, non in conflitto),
  `user-profile-instanceof-two-independent-fixes.md` (`ProfileEditVoltComponent.php` — due varianti dello
  stesso fix di sicurezza già committate da un'altra sessione, file NON riaperto in questa sessione),
  `xot-blade-component-bootstrap-crash-wip.md` (bug di bootstrap condiviso, causa esterna a User, vedi
  sotto), `phpstan-quality-gate-lanes.md` (nessun `MERGE_HEAD` residuo su User al momento di questa
  sessione — verificato, già risolto).
- Lock preso su `laravel/Modules/User` (`quality-gate-2026-09-04`, agente `agent-User`) prima di ogni
  edit, rilasciato a fine sessione con `bashscripts/lock/unlock.sh`.
- All'apertura sessione, `git status` nel repo del modulo mostrava **1209 file modificati** non
  committati — drift massiccio di sessioni concorrenti, non di questa sessione (confermato non-whitespace
  con `git diff --ignore-all-space --stat`: 1131 file cambiano comunque). Nessuno di questi file toccato;
  solo i file intenzionalmente modificati da questa sessione sono stati aggiunti a `git add`.
- Durante il lavoro, `phpstan analyse Modules/User` è fallito due volte con `Application bootstrap
  failed` per colpa di `Modules/Xot/app/View/Components/_components.json` (poi anche un `_components.json`
  di `Modules/Activity`) modificati in quel momento da sessioni concorrenti con lo schema vecchio di
  `ComponentFileData` — stesso bug già diagnosticato per `Modules/Cms` in
  `docs/rendicontazione/chat/xot-blade-component-bootstrap-crash-wip.md`. Non toccato (fuori scope, modulo/lock altrui);
  i run successivi, dopo che l'altra sessione ha corretto il proprio file, sono tornati puliti.

#### Cosa è stato trovato
- `php -l` su tutti i file `.php` di `Modules/User`: nessun errore di sintassi.
- PHPStan baseline (cache pulita, con path arg): **0 errori**, 1664 file — confermato stabile dopo la
  risoluzione del race descritto sopra.
- PHPMD (`./tools/phpmd.sh Modules/User/app text ../docs/phpmd.ruleset.xml`): **524** finding.
- PHPInsights: **non installato** (`vendor/bin/phpinsights` assente) — coerente con la memoria
  second-brain "Pest 5 e phpinsights non coesistono". Passo saltato, documentato, non simulato.
- Pest (`./vendor/bin/pest -c Modules/User/phpunit.xml --no-coverage`): 840 passed / 242 failed / 26
  risky / 7 todos / 27 skipped (8981 assertions, 772.23s). Tutti i fallimenti riconducibili a cause
  preesistenti non correlate a questa sessione (vedi `docs/coverage.md` per il dettaglio verificato per
  categoria e isolato con un test mai toccato).
- Coverage: **non misurabile in modo affidabile oggi** — difetto di ambiente (`XDEBUG_MODE=coverage` non
  onorato dal processo `php` invocato da `vendor/bin/pest` in questo ambiente condiviso; solo `-d
  xdebug.mode=coverage` esplicito funziona, ma non raggiunge il processo reale che esegue i test).
  Dettaglio diagnostico completo in `docs/coverage.md`.

#### Cosa è stato fatto
Fix reali applicati (nessuna soppressione via `@phpstan-ignore` o annotazioni phpmd):

1. **Codice morto — 4 `UnusedLocalVariable` rimosse** (solo su file già puliti nel working tree, per non
   sovrascrivere lavoro concorrente):
   - `app/Console/Commands/AssignRoleCommand.php`
   - `app/Http/Controllers/UpgradeController.php`
   - `app/Listeners/FailedLoginListener.php`
   - `app/Listeners/LoginListener.php`

2. **Complessità — extract-method su `app/Actions/Socialite/RetrieveSocialiteUserAction.php`:**
   `execute()` (CC 15, NPath 240) diviso estraendo la logica di estrazione del token via Reflection in un
   metodo privato `extractToken()`. Nessun cambio di comportamento. Risultato: `execute()` non più
   segnalato, `extractToken()` CC 11 (marginalmente sopra soglia, non ulteriormente scomponibile senza
   frammentare artificialmente una catena di fallback coesa). Sistemati anche i 3 `MissingImport` dello
   stesso file.

Totale: 524 → 514 finding PHPMD (vedi `docs/coverage.md` per la nota metodologica sulla verifica
per-file, necessaria per via di un'incoerenza della scansione a livello di directory durante un edit
concorrente).

Lasciati e documentati per categoria in `docs/coverage.md` (non per singolo finding): `UnusedFormalParameter`
/ `CamelCaseParameterName` (convenzione progetto `_param` nelle classi Policy), `MissingImport` residui
(file già dirty per lavoro concorrente), `NumberOfChildren` su `UserBasePolicy` (architetturale, pattern
Spatie Permission), `CouplingBetweenObjects` su `UserServiceProvider`/`ProfileEditVoltComponent`
(intrinseco al ruolo, quest'ultimo già oggetto di un fix di sicurezza lo stesso giorno — non riaperto),
`CyclomaticComplexity`/`ElseExpression` residui, `CamelCaseVariableName`/`CamelCasePropertyName` (nomi che
rispecchiano colonne DB snake_case), `ExcessiveParameterList` su DTO Spatie Laravel Data.

#### Come è stato verificato
- `php -l` su tutti i file toccati: nessun errore.
- `./vendor/bin/phpstan clear-result-cache` + `analyse Modules/User` dopo ogni edit (hook automatico) e
  di nuovo a fine sessione: **0 errori**, invariato rispetto alla baseline.
- `./tools/phpmd.sh` sui singoli file toccati e sull'intero modulo: numeri riportati sopra, verificati con
  doppio controllo (scansione directory + scansione singolo file) per la discrepanza descritta.
- Pest: risultati numerici reali riportati sopra e in `docs/coverage.md`; verificato con grep mirato che
  nessuno dei 242 fallimenti riguardi i 5 file toccati da questa sessione; isolato un test **mai toccato**
  (`UserTypeTest.php`) per confermare che i fallimenti sono preesistenti e non del diff di oggi; verificato
  con test dedicato (`UserGapAttackCoverageTest.php`) che `RetrieveSocialiteUserAction` resta
  instanziabile/funzionante dopo il refactor.
- Coverage: diagnosi riproducibile (3 comandi, vedi `docs/coverage.md`) che isola la causa a livello di
  ambiente PHP/xdebug, non di codice applicativo.

#### File toccati (committati da questa sessione)
- `app/Console/Commands/AssignRoleCommand.php`
- `app/Http/Controllers/UpgradeController.php`
- `app/Listeners/FailedLoginListener.php`
- `app/Listeners/LoginListener.php`
- `app/Actions/Socialite/RetrieveSocialiteUserAction.php`
- `docs/coverage.md`
- `docs/stories/user-quality-gate-2026-09-04.story.md` (questo file)


<a id="0205-tenant-key-string-a3f713d79e"></a>

## User: chiave stringa del tenant coerente fra tenants e tenant_user

Fonte `stories/0205-tenant-key-string.story.md` · stato in-progress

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

Testo uguale o quasi a [User: chiave stringa del tenant coerente fra tenants e tenant_user](#0148-tenant-key-string-006d0197d6). Originale: `git cat-file -p 1d7dc51af48cc729e2271d08ff6dceb57e3981aa`.


<a id="0206-scritture-dentro-accessor-nei-moduli-condivisi-8680e59e0d"></a>

## Sei accessor nei moduli condivisi scrivono a database quando vengono letti

Fonte `stories/0206-scritture-dentro-accessor-nei-moduli-condivisi.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sei accessor nei moduli condivisi scrivono a database quando vengono letti"
type: story
status: ready-for-dev
priority: P2
created: 2026-11-10
updated: 2026-12-16
module: User
related:
  - "../../../Quaeris/docs/stories/4667-token-failure-silently-breaks-invite-chain.story.md"
tags: [bmad, eloquent, performance, moduli-condivisi]
~~~

</details>

Fase BMAD: Analisi fatta, sviluppo **non** iniziato di proposito. Vedi "Perche'
non e' stato corretto subito".

#### Scopo

Un accessor Eloquent (`get...Attribute`) e' una lettura. Quando dentro ci sta
una `update()`, leggere una proprieta' scrive a database: una query in piu' per
ogni riga disegnata in una tabella, per ogni elemento di una collection, per
ogni contatto dentro un job.

Il difetto e' gia' stato trovato e corretto due volte nel modulo Quaeris:

- `Contact::getSurveyIdAttribute()`, il 2026-11-05 — scattava dentro il job del
  token, una UPDATE per contatto;
- `Contact::getDuplicateCountAttribute()`, il 2026-11-10 — scattava dentro
  `SendInviteAction` e su ogni riga di `ContactsTable`, una COUNT piu' una
  UPDATE per contatto.

Lo stesso difetto e' presente in sei punti dei moduli condivisi, trovati dal
controllo automatico `.github/check-convenzioni.php` (regola
`scrittura-in-accessor`).

#### Stato misurato

```bash
php .github/check-convenzioni.php --solo=eloquent
```

| File | Riga | Cosa scrive |
|---|---|---|
| `Modules/Lang/app/Models/Traits/Mutators/PostMutators.php` | 32 | `title` |
| `Modules/Lang/app/Models/Traits/Mutators/PostMutators.php` | 48 | idem, secondo accessor |
| `Modules/User/app/Models/Traits/BaseUserMutators.php` | 47 | `name` |
| `Modules/User/app/Models/Traits/BaseUserUniqueNameAttribute.php` | 30 | `name` |
| `Modules/User/app/Models/Traits/IsProfileTrait.php` | 114 | `first_name` |
| `Modules/User/app/Models/Traits/IsProfileTrait.php` | 151 | `last_name` |

Due dettagli che rendono i casi `name` piu' insidiosi degli altri: la `update()`
sta dentro un `try { } catch (\Throwable) { }`, quindi se la scrittura fallisce
non lo sa nessuno; e il valore viene **anche** assegnato a
`$this->attributes['name']` nel ramo precedente, percio' esistono due percorsi
che fanno cose diverse a seconda che il model sia gia' salvato.

#### Perche' non e' stato corretto subito

`User` e `Lang` sono moduli base della piattaforma Laraxot, usati da altri
progetti oltre a Quaeris. Un accessor che persiste puo' essere load-bearing
altrove: `getUniqueNameAttribute` genera un nome univoco, e se qualcuno conta
sul fatto che dopo la prima lettura quel nome sia scritto a database, togliere
la scrittura cambia il comportamento senza che nessun test di questo repository
se ne accorga — la suite e' ferma (vedi `docs/qualita/audit/RISK_REGISTER.md`, TEST-01).

Correggere alla cieca sei accessor in moduli condivisi, senza test che girano e
senza sapere chi altro li usa, e' piu' rischioso del difetto. Per questo la
story e' aperta e il lavoro va coordinato, non fatto di nascosto.

#### Lavoro da fare

Per ciascuno dei sei, nell'ordine:

1. Cercare chi legge quella proprieta' (`rg "->name\b"`, `->title`,
   `->first_name`, `->last_name`) e stabilire se qualcuno conta sulla
   persistenza.
2. Se nessuno ci conta: accessor di sola lettura, come fatto in
   `Contact::getDuplicateCountAttribute()`.
3. Se qualcuno ci conta: spostare la scrittura dove il dato nasce (un observer
   `creating`/`saving`, o l'azione che crea il record), non nel getter.
4. Nei due casi `name`: togliere il `catch (\Throwable) {}` muto. Se la
   scrittura puo' fallire, il fallimento va almeno registrato.
5. Un test per ciascuno, che legga la proprieta' e verifichi che **non** parta
   nessuna query di scrittura (`DB::listen` oppure `expectsDatabaseQueryCount`).

#### Acceptance criteria

- [ ] `php .github/check-convenzioni.php --solo=eloquent` restituisce 0
      violazioni bloccanti.
- [ ] Per ogni accessor toccato esiste un test che dimostra che la lettura non
      scrive.
- [ ] Nessun `catch (\Throwable) {}` muto resta nei due accessor `name`.

#### Prerequisiti

Suite Pest sbloccata (TEST-01). Senza test che girano, questa story non e'
verificabile e non va iniziata.

#### Nota per gli altri agenti

Su questo repository lavorano piu' agenti in parallelo. Se prendi in carico
questa story, dichiaralo qui cambiando `status` e lavora un modulo alla volta:
`Lang` e `User` sono indipendenti fra loro e si possono dividere.


<a id="0207-scritture-dentro-accessor-nei-moduli-condivisi-8c52426629"></a>

## Sei accessor nei moduli condivisi scrivono a database quando vengono letti

Fonte `stories/0207-scritture-dentro-accessor-nei-moduli-condivisi.story.md` · stato ready-for-dev

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sei accessor nei moduli condivisi scrivono a database quando vengono letti"
type: story
status: ready-for-dev
priority: P2
created: 2026-11-10
updated: 2026-12-16
module: User
related:
  - "../../../Quaeris/docs/stories/4667-token-failure-silently-breaks-invite-chain.story.md"
tags: [bmad, eloquent, performance, moduli-condivisi]
~~~

</details>

Testo uguale o quasi a [Sei accessor nei moduli condivisi scrivono a database quando vengono letti](#0206-scritture-dentro-accessor-nei-moduli-condivisi-8680e59e0d). Originale: `git cat-file -p 2727cc4b27e871a5b97cb71e23421d3580b3332d`.


<a id="0208-assert-isinstanceof-usercontract-audit-21-cd1b8af3cc"></a>

## STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide

Fonte `stories/0208-assert-isinstanceof-usercontract-audit-21.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-assert-isinstanceof-usercontract-audit-2026-09-21
slug: assert-isinstanceof-usercontract-audit-2026-09-21
title: "STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide"
description: "Modules\\User\\Models\\User e Modules\\Quaeris\\Models\\User sono sorelle (entrambe figlie di BaseUser), non genitore/figlio: instanceof/Assert contro il model concreto sbagliato e' sempre falso a runtime per l'auth model reale. Pattern ricorrente, gia' documentato in 0179-user-profile-volt-instanceof-wrong-user-class.md; oggi trovate altre occorrenze, una gia' corretta da sessione concorrente."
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
  - 0179-user-profile-volt-instanceof-wrong-user-class.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
~~~

</details>

Testo uguale o quasi a [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#0197-assert-isinstanceof-usercontract-audit-1db6557047). Originale: `git cat-file -p b30a3a56563daffca77a1cd8e57a6295f78e305a`.


<a id="0209-auth-i18n-all-locales-07-98fac33c33"></a>

## Pagine auth e segnalazioni in tutte le lingue (it, en, de, es)

Fonte `stories/0209-auth-i18n-all-locales-07.story.md`

- Stato: done (2026-10-07)
- Fase BMAD: Quick Flow (audit sistematico, fix, test di regressione)
- Owner: Modules/User (lang auth), Modules/Fixcity (lang ticket/global), tema Sixteen (lang navigation, view logout)

#### Problema

`/en/auth/login` era in italiano. Causa strutturale: `fallback_locale = it`, quindi una chiave mancante in en/de/es mostra l'italiano
senza errori. Il difetto riguardava tutte le lingue e piu' pagine.

#### Metodo

`bashscripts/tools/i18n/audit-locales.py` (vedi `bashscripts/docs/i18n-locale-audit.md`): per ogni pagina e lingua confronta le righe
visibili con la stessa pagina in italiano (identiche = non tradotte) e cerca chiavi grezze `ns::gruppo.chiave`.

#### Trovato e corretto

- `/auth/password/reset`: chiavi grezze `user::login.password_reset_page.*` in TUTTE le lingue, italiano incluso. Aggiunte in 4 lingue.
- de: `login.php` e `user_form.php` erano segnaposto (etichette = nome del campo). Riscritti. es: `user_form.php` assente, creato.
- Pagina logout: testo italiano cablato, e **bug latente**: componente Volt anonimo in pagina Folio senza `@volt` funzionava solo
  grazie alla vista compilata in cache; `view:clear` (eseguito dalla build del tema) lo faceva diventare 500. Aggiunto `@volt('auth.logout')`.
- Regola password: la validazione richiede anche una minuscola (`regex:/[a-z]/`) ma l'aiuto sotto il campo non la citava. Corretto in tutte le lingue.
- Pagina segnalazioni de/es: 15 chiavi `fixcity::ticket.*` (titoli, filtri, contatti, CTA).
- Footer e finestra di ricerca de/es: `pub_theme::navigation.homepage.*` (35 chiavi), `fixcity::global.related_title`,
  `fixcity::global.breadcrumb` (aria-label cablato in 8 template).
- Refuso it: "Valuta 1 stelle su 5" -> "1 stella".

#### Verifica

- `LoginPageTranslationsTest.php`: 31 chiavi x 4 lingue = 124 test, senza DB.
- Audit a pagina intera pulito su `/auth/login`, `/auth/register`, `/auth/password/reset`, `/auth/logout`, `/tickets`, home.

#### Aperto

- Il resto del modulo Fixcity (wizard di segnalazione, notifiche, enum) ha ancora poche chiavi in de/es: lanciare l'audit sulle altre pagine.
- Il logout dagli header faceva POST su una rotta Folio solo GET (405): rotta POST aggiunta da un'altra sessione in `Modules/User/routes/web.php`;
  senza CSRF risponde 419 (atteso). Prova end-to-end con utente di test ancora da fare.


<a id="0210-auth-pages-i18n-en-de-es-75d9bb48d1"></a>

## Login e registrazione in inglese, tedesco e spagnolo

Fonte `stories/0210-auth-pages-i18n-en-de-es.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Auth Pages I18N En De Es .Story"
module: User
type: note
status: active
updated: '2026-11-23'
~~~

</details>

- Stato: done (2026-10-07), con aperti elencati sotto
- Fase BMAD: Quick Flow (analisi, fix, verifica a browser e test)
- Owner: Modules/User (lang), Themes/Sixteen (view)
- Collegata a: [login-page-it-translations-fix-2026-10-07.story.md](../../bmad/stories/login-page-it-translations-fix-2026-10-07.story.md)
  (la sua voce "Aperto" sui locali non italiani e' chiusa qui)

#### Problema

`/en/auth/login` mostrava titolo e tutti i testi in italiano, e le etichette dei campi come chiavi
grezze minuscole (`email*`, `password*`, `remember` due volte). `de` e `es` avevano lo stesso difetto.

#### Cause radice

1. `login_page.*` mancava in en/de/es e `register_page.*` in de/es: Laravel ricade sul locale
   di fallback (`it`).
2. Le 4 chiavi `login.no_account`, `register_now`, `forgot_password_text`, `reset_it` e
   `registration.already_registered` mancavano in en/de; `login.actions.login.*` in de.
3. **Le etichette del form non vengono da `login_widget.php`** (come dice il docblock di `LoginWidget`)
   ma da `user_form.php`, perche' lo schema e' `UserForm`. In `en/user_form.php` e `de/user_form.php`
   l'auto-writer aveva scritto il nome del campo come valore (`'label' => 'email'`). `es/user_form.php`
   non esisteva.

#### Modifiche

- `lang/{en,de,es}/auth.php`: blocchi `login_page` (e `register_page` per de/es), inseriti in coda
  al file senza riformattare.
- `lang/{en,de}/login.php`, `lang/{en,de}/registration.php`: chiavi mancanti.
- `lang/{en,de,es}/user_form.php`: email, password, remember, first_name, last_name,
  password_confirmation (label, placeholder, helper_text, description). `es` creato.
- Strategia: si imposta una chiave solo se manca o se vale il nome del campo; nessun testo
  esistente e' sovrascritto. Un'altra sessione stava traducendo gli stessi file: l'operazione
  e' idempotente e non ha sovrascritto nulla.
- Test nuovo: `tests/Feature/AuthPagesLocalesTest.php` (87 casi su en/de/es).

#### Verifica

- Chiavi usate dalle pagine mancanti: en 15/26 -> 0, de 24/26 -> 2, es 17/26 -> 2, it 2.
  Le 2 residue sono `login_page.register_cta_text/link`: la route `register` non esiste, quindi
  non vengono mai renderizzate.
- Render in Chromium: `/en/auth/login`, `/en/auth/register`, `/de/auth/login`, `/es/auth/login`
  senza testo italiano ne' chiavi grezze in main, header e footer. `/it/auth/login` e' il controllo:
  il rilevatore lo segnala come italiano, come atteso.
- Pest: 87 passed (408 asserzioni). Prova di rosso: con `'label' => 'email'` in `en/user_form.php`
  il test fallisce con "e' il nome del campo", poi ripristinato.

#### Aperto

- Sweep delle pagine pubbliche (`/en`, `/de`, `/es`, `/{lang}/tickets`, `/en/auth/password/reset`): chiusi i residui
  "Contatta il comune"/"Richiedi assistenza" (blocco contatti), `breadcrumb` e `Cerca` (controlli mappa, vedi
  [map-controls-i18n-it-en-de-es-2026-10-07.story.md](../../../../Geo/docs/bmad/stories/map-controls-i18n-it-en-de-es-2026-10-07.story.md)).
- Pulsante di login in inglese: "Login", mentre il titolo dice "Sign in".
- Docblock di `LoginWidget` da correggere: le etichette vengono da `user_form`.
- Le chiavi morte `register_cta_*` vanno rimosse dalla view o create in tutte le lingue.
- Altre lingue sul repo (pt, ru, hi, zh) non sono supportate dal selettore lingua: non toccate.


<a id="0211-auth-pages-i18n-en-de-es-07-9b90a4a8b8"></a>

## Login e registrazione in inglese, tedesco e spagnolo

Fonte `stories/0211-auth-pages-i18n-en-de-es-07.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Login e registrazione in inglese, tedesco e spagnolo](#0210-auth-pages-i18n-en-de-es-75d9bb48d1). Originale: `git cat-file -p b97e16ba967ba0caff02e64b10c5d26fae55b5d3`.


<a id="0213-continuation-11-c9fd968ea6"></a>

## User Module — Continuation Task

Fonte `stories/0213-continuation-11.story.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
updated: 2026-12-16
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


<a id="0215-login-page-it-translations-fix-07-a6ab1aaeb2"></a>

## Login FO /it/auth/login: traduzioni mancanti e copy errato

Fonte `stories/0215-login-page-it-translations-fix-07.story.md`

- Stato: done (2026-10-07)
- Fase BMAD: Quick Flow (analisi, fix, verifica)
- Owner: Modules/User (lang, UserForm), tema Sixteen (view widget)

#### Problema

La pagina mostrava 12 chiavi grezze (`user::login.no_account`, `user::auth.login_page.*`),
il bottone in inglese ("Login"), "Parola d'ordine" al posto di "Password" e la regola
di registrazione ("Minimo 12 caratteri...") sotto la password del login.

#### Cause radice

1. `lang/it/login.php` svuotato nel commit 6c1a42617: persi `no_account`, `register_now`,
   `forgot_password_text`, `reset_it`.
2. `user::auth.login_page.*` non esisteva in nessun lang file.
3. `Modules/Fixcity/lang/it.json`: `"Password": "Parola d'ordine"` (override globale).
4. `UserForm` e' condiviso da login e register, quindi il login ereditava helper e
   placeholder di `user_form.php`.
5. Bottone con testo hardcoded.

#### Modifiche

- `Modules/User/lang/it/login.php`: 4 chiavi ripristinate.
- `Modules/User/lang/it/auth.php`: nuovo blocco `login_page`.
- `Modules/Fixcity/lang/it.json`: `Password` -> `Password`.
- `UserForm::getLoginFormSchema()`: `helperText(null)` e `placeholder(null)` sulla password.
- `Themes/Sixteen/.../filament/widgets/auth/login.blade.php`: label da `user::login.actions.login.label`.
- `Modules/User/lang/it/login_widget.php`: file valido con `fields.remember.label`
  (l'auto-writer lo aveva corrotto, vedi memoria).
- Test: `Modules/User/tests/Feature/LoginPageTranslationsTest.php` (13 chiavi, senza DB).

#### Verifica

- Render: 0 chiavi `user::` grezze, HTTP 200, titolo "Accedi | FixCity".
- Pest: 13 passed; rosso con il vecchio `login.php`.
- Screenshot desktop 1280 e mobile 390 controllati.

#### Aperto

- Locale en/de/es: `login_page` e le 4 chiavi mancano (solo `es/login.php` le ha).
- Bottone CTA verde chiaro con testo scuro: contrasto basso, e' un token tema (vedi regola
  `pa-design-colors-no-hex-overrides`), non toccato.
- `Modules/User/tests/TestCase.php` richiede il DB `fixcity_user_test`, assente in questo ambiente.


<a id="0216-login-unknown-database-fixcity-user-07-f24b36dd81"></a>

## Login FO: Unknown database 'fixcity_user'

Fonte `stories/0216-login-unknown-database-fixcity-user-07.story.md`

- Stato: parziale (2026-10-07)
- Fase BMAD: Quick Flow (investigate, fix, verifica)
- Owner: Modules/User (connessione `user`), toccati Media, Rating, Fixcity (migrazioni)

#### Problema

`POST /livewire/update` da `/it/auth/login`: `SQLSTATE[1049] Unknown database 'fixcity_user'`
in `LoginWidget::login()` (`Auth::attempt`).

#### Causa radice

I database `fixcity_user` e `fixcity_data` non esistevano su MariaDB locale (solo `fixcity_data_test`).
Non e' un bug di codice. Lo script citato dalla wiki (`provision-local-mysql.sh`) non esiste piu'.

#### Azioni

- `CREATE DATABASE IF NOT EXISTS` per `fixcity_user` e `fixcity_data` (utf8mb4_unicode_ci, come `trade_*`).
- `php artisan migrate --database=user`: su DB fresco falliva per migrazioni raw (`Schema::table`)
  che colpiscono la connessione sbagliata e duplicano migrazioni XotBase gia' corrette.
  Rimosse 4 migrazioni morte:
  - `Media/2026_01_18_152545_add_columns_to_temporary_uploads_table` (colonne gia' nel create 2023)
  - `Rating/2026_03_27_000001_add_percentage_to_rating_morph_table`
  - `Rating/2026_03_27_000002_add_percentage_to_rating_morph_table_on_rating_connection`
    (rating_morph e' creata a luglio, con `percentage` inclusa)
  - `Fixcity/2026_05_29_100000_create_exports_table` (duplicato di `Job/2024_03_12_082158`,
    creava `exports` su `user` con FK `bigint` verso `users.id` uuid)
- Droppata la tabella orfana `fixcity_user.exports` creata dal tentativo fallito.

#### Verifica

- Query `User::where('email', ...)->first()` su connessione `user`: nessuna eccezione, risultato null.
- `fixcity_user`: 34 tabelle, `users` presente e vuota.

#### Aperto

- `Fixcity/2026_09_27_120000_align_ticket_relation_foreign_keys`: `->change()` di `ticket_comments.user_id`
  da bigint a uuid, MariaDB risponde 4078 (cast non consentito). Bloccante per le 6 migrazioni
  successive (`align_ticket_subscribers_and_coordinates`, `profiles`, `permission_tables`, `create_mobile_tables`).
  Serve correggere i `create` dei ticket per usare uuid fin dall'inizio.
- Nessun utente FO in `users`: serve crearne uno con password nota.


<a id="0217-logout-post-localized-route-07-44f61f3a6c"></a>

## Logout: POST /{lang}/auth/logout rispondeva 405

Fonte `stories/0217-logout-post-localized-route-07.story.md`

- Stato: done (2026-10-07)
- Fase BMAD: Quick Flow (errore da trace, causa, fix, verifica HTTP)
- Owner: Modules/User (`LogoutAction`), route dell'app (`laravel/routes/web.php`)

#### Problema

`MethodNotAllowedHttpException`: "The POST method is not supported for route it/auth/logout.
Supported methods: GET, HEAD." Gli header del tema inviano un form POST con CSRF a `route('logout')`.

#### Cause radice

1. `route('logout')` e' la pagina Folio `auth/logout`, che accetta solo GET/HEAD.
2. L'handler POST esisteva ma in `Modules/User/routes/web.php`, che **non viene mai caricato**:
   `XotBaseRouteServiceProvider::map()` e' disabilitato di proposito ("Folio + Volt").
3. `LogoutAction` faceva `redirect()->route('home')`, route inesistente: avrebbe dato 500 subito dopo.
4. Il vincolo iniziale `->whereIn('lang', ['it','en'])` lasciava de/es con 405.

#### Modifiche

- `laravel/routes/web.php`: `Route::post('/{lang}/auth/logout', LogoutAction::class)` con
  `where('lang','[a-z]{2}')`, middleware `auth`, nome `logout.post` (diverso da `logout` per non
  collidere con la pagina Folio).
- `LogoutAction`: accetta `?string $lang` e reindirizza a `/{lang}` (o al locale corrente).
- Nessun form di header modificato: stesso URL, ora anche POST.

#### Verifica

POST con cookie e token CSRF reali contro `https://192.168.1.40:8080`:
it, en, de, es -> 302 verso `/{lang}/auth/login` (redirect dei guest del middleware `auth`);
GET `/de/auth/logout` -> 200 (pagina Folio intatta); POST senza CSRF -> 419.

#### Aperto

- Il corpo di `LogoutAction` non e' stato esercitato con un utente loggato (nessun utente di test).
- `Modules/User/routes/web.php` contiene ancora la vecchia `Route::post('logout')`, mai raggiungibile.
- Regola da ricordare: le route nei file `Modules/*/routes/*.php` non sono caricate.


<a id="0218-oauth-access-token-permission-self-heal-21-19127b161f"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/0218-oauth-access-token-permission-self-heal-21.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d). Originale: `git cat-file -p 600d6ef63864e78346c66464d00d83666325df9e`.

Righe presenti solo qui:


**Follow-up non risolti in questo task (fuori scope, flaggati)**

   Spatie (tabella `cache` assente su `quaeris_data_test`), non solo questo. File dichiarato generato da
   `Modules/User/docs/stories/cache-store-env-var-test-infra-2026-09-21.story.md`.


<a id="0219-register-logout-verify-email-07-fe535968fc"></a>

## Registrazione, logout e verifica email (FO)

Fonte `stories/0219-register-logout-verify-email-07.story.md`

- Stato: done (2026-10-07)
- Fase BMAD: Quick Flow (investigate, fix, verifica nel browser reale)
- Owner: Modules/User; toccati Notify (mail), Themes/Sixteen (Folio, header)

#### Problemi trovati

1. Logout: gli header POSTano a `route('logout')`, che e la pagina Folio `auth/logout` (solo GET): `405 Method Not Allowed`.
   `LogoutAction` esisteva ma non era collegata a nessuna route e rimandava a `route('home')`, inesistente.
2. Da `/en` il form di logout puntava a `/it/auth/logout` (la route Folio risolve sempre il locale di default).
3. Registrazione: utente creato ma risposta 500, nessuna mail: `verification.verify` non definita; poi layout mail rotto
   (`html_layout_path` NULL, sintassi Handlebars in un motore Mustache), poi template di verifica senza link e con `[verify-email]`.
4. `.env`: riga `MAIL_*` corrotta con `\n` letterali.
5. Lang: `login_page`, `register_page`, `password_reset_page`, `login.*`, `registration.*` mancanti in `en` (e reset password anche in `it`).

#### Modifiche

- `routes/web.php` (app): `POST /{lang}/auth/logout` -> `LogoutAction` (`auth`, nome `logout.post`); redirect a `/{lang}`.
- Viste del tema: `route('logout')` -> `url('/'.app()->getLocale().'/auth/logout')` (15 file).
- Folio `pages/auth/verify/[id]/[hash].blade.php` (`verification.verify`).
- `SpatieEmail`: layout di default e template `verify-email` con link; `lang/{it,en}/verification_email.php`.
- Lang it/en: chiavi mancanti di login, registrazione, reset password, `login.email_verified`.
- `bootstrap/app.php`: `trustProxies(at: '127.0.0.1')` per il proxy HTTPS di sviluppo.

#### Verifica (Chrome headless, posta vera su Postfix)

- Login + logout `/it` e `/en`: `POST ... -> 302` verso la home del locale, sessione chiusa.
- Registrazione: redirect, mail consegnata in `/var/mail/zorin` con link `https://192.168.1.40:8080/it/auth/verify/...`.
- Link da ospite: pagina di login; da loggato: `email_verified_at` valorizzato, redirect `/it/tickets`; firma manomessa: 403.

#### Aperto

- Consegna a caselle esterne: serve un relay SMTP autenticato (vedi `Notify/docs/wiki/how-to/mail-postfix-locale.md`).
- 6 migrazioni ancora bloccate su `ticket_comments.user_id` bigint -> uuid (vedi story login-unknown-database).


<a id="0220-register-page-ui-ux-07-179a616f41"></a>

## Registrazione FO /it/auth/register: traduzioni, struttura card, mobile

Fonte `stories/0220-register-page-ui-ux-07.story.md`

- Stato: done (2026-10-07). Parte posta: vedi `../auth-register-email.md`
- Fase BMAD: Quick Flow (analisi, fix, verifica nel browser)
- Owner: Modules/User (lang, widget), tema Sixteen (view e CSS)

#### Problema

9 chiavi `user::...` grezze (titolo, sottotitolo, sidebar, pulsante, "hai gia' un account"), quattro riquadri annidati,
contenuto tagliato su mobile, campo password senza larghezza per colpa del pulsante "Mostra password",
CTA come contorno bianco mentre il login ha il CTA pieno.

#### Cause radice

1. Chiavi mai definite in `lang/it` (`auth.register_page.*` e `registration.actions.register.*`, `registration.already_registered`).
2. `register.blade.php` del widget annidava `x-filament::section` e padding dentro la card della pagina.
3. La regola CSS `body:not([data-page='auth-login']) button[type=submit].fi-btn` colpiva anche `auth-register`.

#### Modifiche

- `lang/it/auth.php`: `register_page` (kicker "Area personale" come il login). `lang/it/registration.php`: `actions.register.{label,error}`, `already_registered`.
- `Themes/Sixteen/.../pages/auth/register.blade.php`: padding nella pagina, card `-mx-4 sm:mx-0` su mobile.
- `Themes/Sixteen/.../filament/widgets/auth/register.blade.php`: un solo `div`, shell del form senza riquadro su mobile, link "Accedi".
- CSS (altra sessione, commit 2b37f9c): regola CTA estesa a `auth-*`.
- Test: 23 chiavi in `LoginPageTranslationsTest.php`, senza DB.

#### Verifica

- Render https: 0 chiavi grezze, HTTP 200. Screenshot 1280 e 390 controllati. CTA computato: bg `rgb(0,122,82)`, testo bianco, come il login.
- Pest: 23 passed.

#### Aperto

- Il login mantiene il riquadro interno del form su desktop, la registrazione no: allineare in una story separata.
- Su mobile il placeholder della password ("Inserisci una password sicura") viene troncato dal pulsante "Mostra password".
- Registrazione end-to-end (submit reale + email di verifica) non provata in questa sessione: crea un utente nel DB di sviluppo.
- Lingue en/de/es: `register_page` e `registration.*` mancano.


<a id="0223-superadmin-widget-negate-icon-fix-21-ee360bd72f"></a>

## SuperAdminWidget: icona "negato" ambigua, ripristinata a simbolo di divieto standard

Fonte `stories/0223-superadmin-widget-negate-icon-fix-21.story.md`

Status: done
Data: 2026-09-21
Modulo owner: User

#### Richiesta

"sul filament widget superuser devi migliorare le 2 icone .. magari qualcosa di piu' adeguato".

#### Analisi BMAD

**B (business)**: il widget `SuperAdminWidget` mostra un solo toggle icona, stato attivo (corona,
`color="warning"`) o negato (corona sbarrata, `color="danger"`). L'icona negata deve comunicare
"accesso vietato" a colpo d'occhio, non un'astrazione ambigua.

**M (model)**: icone risolte via `blade-ui-kit/blade-icons`, set `user` (prefix `user`, path
`Modules/User/resources/svg/`) — vedi `config/blade-icons.php` (sets vuoto in config, il set
`user` e' registrato altrove nel bootstrap Filament del modulo, confermato via
`app(\BladeUI\Icons\Factory::class)` in tinker). `icon="user-superadmin"` ->
`Modules/User/resources/svg/superadmin.svg`; `icon="user-negate-superadmin"` ->
`Modules/User/resources/svg/negate-superadmin.svg`.

**A (stato trovato, non quello atteso)**: `git status` su `negate-superadmin.svg` mostrava una
modifica non committata. `git diff` confermava che una sessione concorrente aveva appena
sostituito il markup di divieto:
- **HEAD** (prima): corona + due arc path duplicati (stesso raggio 9, sweep-flag opposti, tecnica
  per disegnare un cerchio completo con due semicerchi) + una terza path diagonale ridondante — 3
  path per un solo "cerchio-slash", violazione DRY/KISS ma semanticamente un simbolo di divieto
  riconoscibile.
- **working tree** (trovato, non mio): le 3 path del cerchio ridotte a **una sola diagonale**,
  cerchio rimosso del tutto — corona con un graffio in diagonale, non piu' leggibile come "vietato"
  (nessun cerchio = nessun "no-entry sign").

Confermato **non solo estetico ma un regresso reale**: renderizzato a PNG (`convert`, ImageMagick)
per verifica visiva diretta, non solo lettura del path SVG.

**D (fix)**: sostituita la diagonale isolata con `<circle cx="12" cy="12" r="9">` (un solo
elemento, non due arc path duplicati) + una sola `<path>` diagonale — il simbolo "no-entry"
standard (stesso linguaggio di Heroicons `no-symbol` / Lucide `ban`), sovrapposto alla corona
esistente. Stile stroke invariato (`stroke-width="1.75"`, `currentColor`), coerente con
`superadmin.svg` (corona attiva, non toccata: gia' pulita, stile Lucide `crown`, nessuna modifica
necessaria).

#### File

- `Modules/User/resources/svg/negate-superadmin.svg` (modificato: cerchio-slash pulito, 1 circle +
  1 path invece di 1 diagonale isolata o 3 path duplicati)
- `Modules/User/resources/svg/superadmin.svg` (invariato, gia' adeguato)

#### Verifica

- `svg('user-negate-superadmin')->toHtml()` via tinker: risolve, nessuna eccezione.
- Render a PNG (`convert` ImageMagick, sfondo scuro, colore reale al posto di `currentColor`):
  confermato visivamente cerchio-slash + corona, simbolo di divieto standard riconoscibile.
- Test esistenti (nessuno tocca il markup icona, solo visibilita'/toggle):
  `Modules/User/tests/Feature/Filament/Widgets/SuperAdminWidgetTest.php` +
  `Modules/User/tests/Unit/Filament/Widgets/SuperAdminWidgetTest.php`: 12/12 pass (31 assertions).

#### Follow-up

Nessuno. Corona attiva gia' adeguata, non toccata (evitato scope creep su qualcosa che non era
rotto).

**SUPERSEDED 2026-09-21**: design/stato descritto qui non e' quello finito a HEAD. Stato finale reale + regressione trovata e corretta: `9.7.super-admin-widget-icons-final.story.md`.


<a id="0227-user-quality-gate-04-70b35615f7"></a>

## Story: Quality-gate closure — Modules/User (2026-09-04)

Fonte `stories/0227-user-quality-gate-04.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Story: Quality-gate closure — Modules/User (2026-09-04)](#0204-user-quality-gate-c950bc92e7). Originale: `git cat-file -p 266d9fd85e7e3b6a9b0205c9db8bce22f51cccec`.


<a id="0228-audit-qualita-27045d6c32"></a>

## Story: audit qualita' del modulo User

Fonte `stories/0228-audit-qualita.story.md` · stato review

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

#### Contesto

Audit parallelo (7 agenti, issue #64). Scope: solo `Modules/User` (e `Modules/Tenant`, story separata).
Da non toccare: `BaseUser::canAccessPanel` (ruoli `<module>::operator`), flusso Socialite/OAuth.

#### Fatto

##### Test
- [x] La suite non partiva: `Pest\Exceptions\TestCaseAlreadyInUse` perche' tre file dichiaravano due volte
      `uses(TestCase::class)` (una con FQCN, una con alias): `Unit/Contracts/UserContractBoundaryTest`,
      `Unit/Models/RoleAssignableByTest`, `Unit/Policies/UserActionsPolicyVerdictTest`. Lasciata una sola riga.
- [x] Nuovo test `Unit/Actions/Filament/NormalizeFormSchemaActionTest` (3 casi).
- Nota: un test della suite chiede input da terminale; lanciare Pest con `< /dev/null` per non bloccarsi.

##### Documentazione
- [x] Rimossi i duplicati esatti (tenuta la copia col nome piu' pulito, fuori da `legacy/`/`archive/`/`raw/`),
      link interni riscritti.
- [x] Nessuna data nei nomi dei `.md` (date, `YYYYMMDD`, timestamp unix, "gennaio-2025", residui tipo `nome-28.md`):
      file rinominati in kebab-case, data completa spostata in `created:`; collisioni unite nel file senza data.
- [x] Un solo indice: `docs/README.md` (rimossi `index.md`, `INDEX.md`, `00-index.md`, `00-index-1.md`, liste
      generate) e `readme.md` (variante di maiuscole, gia' assorbita nel README). Il README conteneva due volte la stessa meta' ("Contenuto assorbito da readme.md"): rimossa la copia.
- [x] README: versioni corrette (Laravel 13, Filament 5) rispetto a `composer.lock`.

##### Codice (`app/`, comportamento invariato)
- [x] DRY: `normalizeFormSchema()` era copiato identico in `EditUserWidget` e `RegistrationWidget` →
      `Actions/Filament/NormalizeFormSchemaAction`.
- [x] `PasswordExpiredWidget`: tolta variabile ridondante con commento obsoleto ("cast di mixed").
- [x] `ChangeTypeCommand`: tolto `@var string|Htmlable|mixed` senza variabile (non aveva effetto).
- [x] Rimosso `Contracts/UserContract.php.to_xot` (file non PHP dentro `app/`, mai caricato).
- `mixed` in `app/`: 192 → 186. I restanti sono confini reali: valori di `config()`, stato di form Filament,
  firme vendor (`ValidationRule::validate`, `Gate::before`, `toMailUsing`), Collection non tipizzate di laravel-trend.

#### Verifiche
- PHPStan `Modules/User`: 0 errori prima e dopo.
- Pest: prima la suite non veniva raccolta (errore di bootstrap, 0 test eseguiti); dopo 1485 passati, 67 falliti,
  50 skipped, 25 risky, 6 todo (396 s).
  Alcuni fallimenti sono ambientali (progetto Fixcity, locale de/es mancanti) e non sono stati inseguiti.

- [x] Link verso documenti Xot rinominati senza data (`redundancy-audit`, `stato-qualita-progetto`) aggiornati.

#### Rimasto da fare (proposte)
- [ ] Link rotti preesistenti verso Xot: `phpstan-patterns-dec-2025.md`, `phpstan-level-10-dry-kiss-analysis-2025-10-17.md`,
      `dry-kiss-model-refactoring-2025-10-15.md` non esistono in `Modules/Xot/docs` con nessun nome.
- [ ] 67 test falliti: in parte ambientali (Fixcity, locale de/es), in parte seeder/vincoli unique; da analizzare in una story dedicata.
- [ ] Codice non referenziato in questo progetto, da verificare negli altri progetti che usano il modulo
      condiviso `laraxot/module_user_fila5` prima di rimuoverlo: `Actions/Auth/StoreIntendedUrlAction`
      (sostituita da `RememberLoginReturnUrlAction`; un commento in `Themes/Sixteen/.../design-comuni.blade.php`
      la cita ancora), `Application/UseCases/Owners/*Contract` (interfacce senza implementazioni),
      `Actions/Shield/Resolve*ConfigurationAction`, `Actions/Activity/AuthenticationLogQueryAction`,
      `Actions/Auth/GetAuthenticationLogQueryAction`, `Datas/{UserContextData,CreateUserData,UpdateUserData}`,
      contratti stile Jetstream in `Contracts/` (`CreatesTeams`, `DeletesUsers`, ...).
- [ ] `docs/` ha ancora ~1000 file in radice con nomi quasi uguali (`actions-structure-1.md`, `-2.md`, ...):
      non sono duplicati esatti, vanno uniti leggendo il contenuto.


<a id="0229-issue-104-catalogo-permessi-dichiarato-2803d03c89"></a>

## Issue #104 — Catalogo dei permessi dichiarato e matrice ruolo-permesso

Fonte `stories/0229-issue-104-catalogo-permessi-dichiarato.story.md` · stato blocked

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

#### Contesto

REQ-20 (numerazione mappa gara: REQ-18) chiede minimo privilegio e need-to-know. La
risposta in gara è la **matrice ruolo → permesso**, non il nome del pacchetto. Oggi la
matrice non è producibile come contratto: `HasSpatiePermission::hasPermissionToOrCreate()`
(`Modules/User/app/Models/Traits/HasSpatiePermission.php:14`) crea il permesso al primo
controllo. Non è un buco di sicurezza — creare non concede — ma il catalogo è un effetto
collaterale: un refuso crea un nome nuovo che nessuno ha e il controllo fallisce in
silenzio. Già fatto in precedenza e ricontrollato qui: comando di sola lettura
`user:permission-matrix` (con `--csv`), rimozione dei `*_doctors` dal seeder canonico.

Misure di questo batch (2026-12-11): 189 chiamate fuori dal trait; 168 nomi letterali
distintivi in 38 file (tutte le chiamate usano letterali, multilinea incluse); il seeder
canonico ne dichiara 23; **divario 145**.

#### Decisione

Decision doc: `Modules/User/docs/permessi-catalogo-dichiarato.md`. Piano in due fasi
(quello dell'issue): (1) dichiarare il catalogo completo nel seeder — Appendice A del
decision doc elenca i 145 nomi mancanti; (2) sostituire `hasPermissionToOrCreate` con
`hasPermissionTo` a ondate per modulo, così un nome assente è eccezione visibile e non
riga nuova. Ruoli capitolato proposti: gestore, rilevatore, supervisore, lettore, con
bypass `super-admin`/`{modulo}::admin` (`XotBasePolicy::before()`) dichiarato a parte.
Serve approvazione della matrice **prima** di seminare (riconciliazione epic): per
questo la Fase 1 non è stata eseguita in questo batch.

#### Implementazione (in questo batch)

- `laravel/Modules/User/docs/permessi-catalogo-dichiarato.md` — decision doc con stato
  misurato, piano Fase 1/Fase 2, ruoli proposti, Appendice A generata (145 nomi).
- `laravel/Modules/User/tests/Unit/Issue104PermissionCatalogDriftTest.php` — test di
  drift statico (codice `app/` di tutti i moduli vs `PermissionSeeder.php`).
  **Rosso atteso** finché la Fase 1 non è mergiata: è il suo criterio di accettazione.
- Story presente.

Non eseguito (decisione gate): aggiunta dei 145 nomi al seeder, sostituzione dei 189
siti, cancellazione di `PermissionsSeeder`/`RolesSeeder` plurali. Nessuna modifica al
trait o alle policy.

#### Verifica (integrazione centrale)

1. `php -l` sul test — già eseguito: OK.
2. Dopo l'approvazione e la Fase 1: Pest sul DB usa-e-getta atteso verde;
   prima della Fase 1 il secondo caso deve fallire elencando i 145 nomi (prova che
   il test misura davvero).
3. PHPStan senza `--level` e Pint sui file toccati.
4. `php artisan user:permission-matrix` in produzione per allegare la matrice all'offerta.

#### Residuo

Approvazione committente della matrice → Fase 1 → Fase 2 a ondate. Issue non chiudibile
in questo batch per gate decisionale esplicito dell'epic.


<a id="0231-issue-117-impianto-2fa-unico-2f4677f513"></a>

## Issue #117 — Un solo impianto 2FA: Filament nativo, contratti morti rimossi

Fonte `stories/0231-issue-117-impianto-2fa-unico.story.md` · stato review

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

#### Contesto

REQ-02: accesso protetto da MFA, senza condizioni. Nel modulo User convivevano due
impianti incompleti: colonne e interfacce `two_factor_*` di un residuo
Jetstream/Fortify (Fortify non è installato né in `composer.json` né in
`composer.lock`; nessuna classe implementava le due interfacce) e l'MFA nativo di
Filament 5. Ricontrollato il 2026-12-11: l'impianto Filament è attivo — `BaseUser`
(:140) implementa `HasAppAuthentication` e `HasAppAuthenticationRecovery`, la
migrazione additiva `2026_12_03_200000_add_app_authentication_columns_to_users_table`
aggiunge le colonne con guardie `hasColumn`, e il pannello Quaeris richiede il
secondo fattore (`AdminPanelProvider.php:29`, `isRequired: true`, codici di
recupero attivi). Test esistente: `AdminPanelAuthTest` in Quaeris.

#### Decisione

1. **Impianto unico: MFA nativo di Filament 5** sugli altri pannelli tramite
   `ApplyMultiFactorAuthenticationToPanelAction` (Xot), già esistente. Nessun terzo
   impianto.
2. **Contratti morti rimossi**: `TwoFactorAuthenticatableContract` e
   `TwoFactorAuthenticationProvider` cancellati — zero implementazioni e zero
   riferimenti verificati con grep sull'intero `Modules/` prima della rimozione.
3. **Colonne `two_factor_*`: restano come colonne di compatibilità.** Sono definite
   in più copie della migrazione `create_users_table` (nove in `Modules/User` più
   legacy): rimuoverle richiede decidere quale migrazione gira davvero e toccare
   schemi già applicati. Restano inerti (solo `$hidden`/PHPDoc), documentate qui
   come residuo storico, non «in caso serva».

#### Implementazione (in questo batch)

- Rimossi `Modules/User/app/Contracts/TwoFactorAuthenticatableContract.php` e
  `Modules/User/app/Contracts/TwoFactorAuthenticationProvider.php`.
- `Modules/User/tests/Unit/Issue117SingleTwoFactorImplementationTest.php` — regressione:
  `User` implementa i contratti Filament; i contratti morti non risorgono.
- Ricontrollati senza modifiche: `BaseUser.php:140`, migrazione
  `2026_12_03_200000_*` (idempotente), `AdminPanelProvider.php:29` (obbligatorio).

#### Verifica (integrazione centrale)

1. `php -l` sul test — già eseguito: OK.
2. Pest mirato su DB usa-e-getta:
   `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/Issue117SingleTwoFactorImplementationTest.php`
   più `AdminPanelAuthTest` in Quaeris.
3. PHPStan senza `--level` e Pint sui file toccati.
4. Collaudo runtime (browser/DB): accesso senza secondo fattore bloccato; accesso
   con codice di recupero riuscito — non eseguibile in questo batch.

#### Residuo

Solo il collaudo runtime end-to-end (punto 4). La decisione sulle colonne
`two_factor_*` è chiusa come «compatibilità inerte» finché una pulizia schemi
dedicata non decide quale migrazione è quella viva.


<a id="0232-issue-121-sso-provider-table-62d60b4ab8"></a>

## Story — Un solo punto che legge `sso_providers` (REQ-03)

Fonte `stories/0232-issue-121-sso-provider-table.story.md` · stato in-progress

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #121 — sso_providers letto nel flusso di accesso: precedenza tabella, semantica provider e migrazioni duplicate"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/121
status: in-progress
date: 2026-12-11
owner: User
updated: 2026-12-16
~~~

</details>

Testo uguale o quasi a [Story — Un solo punto che legge sso_providers (REQ-03)](storie-aperte-2.md#issue-121-sso-provider-table-b458639dbd). Originale: `git cat-file -p ef4e92beee1b0e19634f3e32a9cacec5d1d180a3`.


<a id="0233-issue-122-sso-callback-tema-attivo-dd170d73f5"></a>

## Story — Ritorno da SSO nel tema attivo (REQ-03)

Fonte `stories/0233-issue-122-sso-callback-tema-attivo.story.md` · stato in-progress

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

Testo uguale o quasi a [Story — Ritorno da SSO nel tema attivo (REQ-03)](storie-aperte-2.md#issue-122-sso-callback-tema-attivo-7aeab9d79e). Originale: `git cat-file -p a646c4236aef79582bbb22903217f2ca5ede2a23`.


<a id="0234-issue-84-sso-role-mapping-domain-accb94b80c"></a>

## Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)

Fonte `stories/0234-issue-84-sso-role-mapping-domain.story.md` · stato decision-needed

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/84
status: decision-needed
date: 2026-12-11
owner_module: User
classification: decision-needed
~~~

</details>

Testo uguale o quasi a [Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)](storie-aperte-2.md#issue-84-sso-role-mapping-domain-6b90c582c0). Originale: `git cat-file -p 5ce31e6798bb93abeeb693dfabc3c193bc498fcd`.


<a id="0235-phpstan-merge-bootstrap-80ee5a4ea1"></a>

## User: PHP merge-marker bootstrap

Fonte `stories/0235-phpstan-merge-bootstrap.story.md` · stato in_progress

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
  - "./0186-docs-merge-conflict-markers-cleanup.story.md"
  - "./0203-user-nested-conflict-marker-cleanup.story.md"
  - "./0196-phpstan-zero-errors-user.story.md"
~~~

</details>

#### GateGuard (first touch)

1. **Existing related docs (not duplicates of this scope):**
   - `0186-docs-merge-conflict-markers-cleanup.story.md` — solo `docs/`, già done
   - `resolve-conflict-markers-user-app-tests.story.md` — 10 file storici, status blocked-verification; inventory attuale è 150 PHP
   - `resolve-conflict-markers-user-lang.story.md` — 6 file lang storici
   - `0203-user-nested-conflict-marker-cleanup.story.md` — cleanup nested docs/markers legacy
2. **Linked from:** claim table di questa lane swarm; riferimenti crociati nelle story `supersedes`/`related` sopra; write-back progress in questa story.
3. **Perché nuovo file:** nome canonico richiesto dal task multi-agente (`0235-phpstan-merge-bootstrap.story.md`) con claim table su **tutti** i PHP User attuali (~150); le story precedenti coprono sottoinsiemi chiusi/storici e non fungono da lock di questa lane.
4. **Istruzione utente (verbatim):** «Story (no date in name): laravel/Modules/User/docs/stories/0235-phpstan-merge-bootstrap.story.md with claim table and progress.»

#### Scopo

Rimuovere tutti i marker `<<<<<<<` / `=======` / `>>>>>>>` dai file PHP del modulo User (~150), preservando la business logic di auth, teams, permissions e il confine `UserContract` (non `User` concreto). Preferire pattern XotBase / Filament moderni e `strict_types`.

#### Perché

I marker residuali bloccano il bootstrap PHPStan (`unexpected token "<<"`) e spezzano login, SoftDelete SEC-05, migrazioni profiles/users.

#### Claim table

| Path / area | Agent | Status | Note |
|---|---|---|---|
| `app/Actions/Auth/*` | user-php-merge | claimed | SEC-05, post-login, digital identity |
| `app/Models/*` | user-php-merge | claimed | BaseUser, relations traits, mutators |
| `app/Http/*` | user-php-merge | claimed | Socialite callback, Livewire auth |
| `database/migrations/*.php` | user-php-merge | claimed | users/profiles/auth log/socialite |
| `tests/**/*.php` | user-php-merge | claimed | Unit + Feature |
| `lang/**/*.php` | user-php-merge | claimed | prefer content over `return []` |
| Seo locks | skip | n/a | no overlap |

#### Decisioni campione (business)

| File | Scelta | Perché |
|---|---|---|
| `GetPostLoginUrlAction` | `xra.post_login_path` + fallback `/area-personale` | allineato a docblock + `AuthFlowRedirectsTest` |
| `BuildActiveUserProviderAction` | `UserContract` + `ModelHasColumnAction` su `deleted_at` | SEC-05 senza assumere colonna su ogni modello |
| `BaseUser::findForPassport` | filtro `deleted_at` via `ModelHasColumnAction` | stesso confine soft-delete / Passport |
| `BaseUserMutators::setPasswordAttribute` | `Hash::info` (non lunghezza) | evita password lunghe in chiaro |
| `ProcessCallbackController` | `execute($provider, $user, $oauth)` | firma Action corrente |
| `create_users_table` | `name` nullable + colonne lang/type/state/otp | SSO + profilo utente; no `$connection` hardcode |
| `fix_profiles_id_autoincrement` | `connectionName()` dinamico, un solo check driver | migrazione idempotente MySQL-only |
| lang `*` | tenere array traduzioni, scartare `return []` | LangServiceProvider / Filament labels |

#### Progress

| Fase | Totale | Fatti | Residui |
|---|---|---|---|
| Inventory `rg -l '^<<<<<<<' …/*.php` | 150 | 0 | 150 |
| app/ | 22 | 0 | 22 |
| database/ | 4 | 0 | 4 |
| tests/ | 15 | 0 | 15 |
| lang/ | 109 | 0 | 109 |

#### Gate

1. `rg -l '^<<<<<<<' laravel/Modules/User --glob '*.php'` → 0
2. `php -l` su tutti i PHP toccati → 0 fail
3. Forward-only (no checkout/restore/reset)


<a id="0238-2fa-gestione-user-e-required-trade-a990fd9f93"></a>

## Story 0176 — 2FA abilitata su trade, gestione nel modulo User

Fonte `stories/0238-2fa-gestione-user-e-required-trade.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
type: story
created: 2026-12-08
updated: 2026-12-24
title: "2FA (app di autenticazione) abilitata sul dominio trade e gestione nel modulo User"
status: done
date: 2026-12-08
module: User
issues: [1308]
discussions: []
epic: auth/mfa
related:
  - ../../Xot/docs/bmad/stories/0182-mfa-configurabile-per-dominio.story.md
  - ../../Xot/docs/bmad/stories/0183-mfa-facoltativa-personale2022.story.md
  - ../../Xot/docs/adr/0047-mfa-mode-per-domain.md
qmd: "2FA two factor autenticazione app autenticazione UserResource reset amministratore Recoverable required trade xra.php manuale admin utente"
~~~

</details>

#### Context and Problem Statement

Su `http://192.168.1.40:8001/trade/admin/profile` la sezione "Autenticazione a due fattori (2FA) /
App di autenticazione" risulta **disabilitata** per l'utente amministratore e per tutti gli utenti:
`two_factor_secret` e' null su 3/3 utenti. Il dominio trade dichiara `multi_factor_authentication =>
optional` in `config/local/trade/xra.php`, quindi il provider Filament (`AppAuthentication::make()
->recoverable()`, cablato da `ApplyMultiFactorAuthenticationToPanelAction`) e' registrato ma nessuno
l'ha attivato dal profilo (`MyProfilePage::multiFactorAuthenticationForm`, modulo User).

Inoltre nel modulo User non esiste gestione amministrativa della 2FA: nessun stato nella tabella
utenti, nessun filtro, nessuna azione di reset dalla UI. L'unico reset disponibile e' il comando
console `ResetMultiFactorCommand` (che chiama `ResetAppAuthenticationAction`).

Il commento in `config/local/trade/xra.php` prevede gia' il passaggio: "Con ordini veri o accesso
fuori dalla rete di casa, passare a required." Il dominio trade esegue ordini live (config
`TRADE_LIVE_ENABLED=true`): la condizione e' verificata.

#### Decision Drivers

- Logica nelle Actions (`app/Actions/**`, contratti), mai in Services; la UI chiama l'azione esistente.
- `ResetAppAuthenticationAction` esiste gia' e azzera segreto e codici di recupero: riusarla, non duplicare.
- Stato derivato dal segreto come Filament (`AppAuthentication::isEnabled` = secret valorizzato):
  niente stati inventati; `two_factor_confirmed_at` e' colonna legacy non scritta da Filament.
- Enrollment personale: l'agente non puo' completare il TOTP per l'utente (serve il suo authenticator).
  "Abilitarla" lato sistema = dominio `required`; l'utente conferma QR+codice al prossimo login.

#### Considered Options

- A: solo `optional -> required` nel config trade. Minimo, ma nessuna gestione: resta il buco admin.
- B: **required + gestione User (stato, filtro, reset admin) + test + manuali** (scelta).
- C: abilitare il singolo utente via tinker generando un segreto: enrollment senza authenticator
  dell'utente = lock-out garantito. Scartata.

#### Decision Outcome

Chosen: **opzione B**.

##### Consequences

- Good: al prossimo login ogni utente dei pannelli trade deve configurare la 2FA (set-up Filament);
  l'admin vede lo stato di tutti e resetta chi perde telefono/codici dalla tabella utenti.
- Bad: passaggio a `required` e' immediato per i domini che leggono `config/local/trade/xra.php`;
  utenti senza codes di recupero devono passare dal reset admin (documentato nei manuali).

#### Acceptance criteria

- Given il dominio trade, when un utente senza 2FA accede a un pannello, then Filament lo manda
  allo set-up obbligatorio (`route:list --path=multi-factor` mostra le route set-up con
  `SERVER_NAME` del tenant trade).
- Given la tabella utenti (UserResource), when l'admin la apre, then vede la colonna 2FA
  (Abilitata/Disabilitata) e puo' filtrare per stato.
- Given un utente con 2FA abilitata, when l'admin esegue "Reset 2FA" con conferma, then segreto e
  codici di recupero sono azzerati (riusa `ResetAppAuthenticationAction`) e lo stato torna Disabilitata.
- Given un utente senza 2FA, when l'admin guarda la riga, then l'azione reset non e' disponibile.
- Given i manuali User, when l'admin/utente cerca 2FA, then trova attivazione, codici di recupero
  e procedura di reset.

#### Verifica

```bash
./vendor/bin/pint --dirty
$S ./vendor/bin/phpstan analyse Modules/User/app/Actions/Auth Modules/User/app/Enums/TwoFactorStatus.php Modules/User/app/Filament/Resources/UserResource --no-progress --memory-limit=-1
HEAVY_SLOTS=1 HEAVY_SLOT_DIR=/tmp/heavy-slots-pest $S ./vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/GetTwoFactorStatusActionTest.php --no-coverage
php artisan route:list --path=multi-factor
```

#### Claim (2026-12-08)

Agente kilo. File da toccare: `config/local/trade/xra.php` (required),
`Modules/User/app/Actions/Auth/GetTwoFactorStatusAction.php` + `Enums/TwoFactorStatus.php` (nuovi),
`BaseUsersTable.php` (colonna+filtro), `UsersTable.php` + `Actions/ResetTwoFactorAction.php`
(azione admin), `Modules/User/lang/{it,en}/two_factor.php` (nuovi), test, manuali e questa story.

#### Resoconto (2026-12-08)

- **Dominio trade a `required`**: `config/local/trade/xra.php` `optional -> required` (commento
  aggiornato). Verificato: pannello `trade::admin` `hasMultiFactorAuthentication=1`,
  `isMultiFactorAuthenticationRequired=1`; route `*/multi-factor-authentication/set-up` presenti.
  L'enrollment resta personale: Marco conferma QR+codice dal suo authenticator al prossimo login
  (l'agente non puo' completarla per lui).
- **Gestione nel modulo User**: enum `TwoFactorStatus` + `GetTwoFactorStatusAction` (delega a
  `AppAuthentication::isEnabled`); colonna 2FA e filtro `two_factor_secret` in `BaseUsersTable`;
  azione `ResetTwoFactorAction` (conferma + `Gate::authorize('update')`, visibile solo se abilitata)
  registrata in `UsersTable`, riusa `ResetAppAuthenticationAction`; lang `two_factor.php` it/en.
- **Manuali**: `manuale-admin.md` (sezione 2FA in Gestione utenti) e `manuale-utente.md`
  (attivazione dal profilo, codici di recupero, reset).
- **Verifiche**: `php -l` pulito; Pint passed; PHPStan level max sui file toccati `[OK] No errors`
  (fix: intersezione `HasAppAuthentication&Authenticatable`, ritorno `array<string, BaseFilter>`);
  Pest nuovo `GetTwoFactorStatusActionTest` 2 passed; `ResetMultiFactorCommandTest` +
  `MultiFactorAuthenticationContractTest` passed. `ProfilePageTest`: 4 fallimenti **preesistenti**
  (pannello `quaeris::admin` nullo anche fuori dai test: questo repo ha solo il tenant trade),
  non causati da questo cambio.
- Non verificato nel browser: il flusso completo QR+codice (richiede l'authenticator dell'utente).

#### STOP (claude, 2026-12-08 20:43 UTC)

Istruzione del proprietario, ricevuta da questa sessione: «in questo progetto è a discrezione dell'utente se vuole
abilitarsi o meno la auth a 2 fattori; deve esserci abilitabile la app di autenticazione».

- `config/local/trade/xra.php` è stato rimesso a **`optional`**: non riportarlo a `required` (supera la scelta della 0176).
- **Non eseguire l'enrollment sull'account del proprietario** (0177): il secondo fattore lo configura lui dal profilo,
  con il QR. Un segreto generato lato server che non è nel suo telefono lo chiude fuori, e consegnarlo in chat o in un
  file annulla la protezione. Se è già stato fatto: `ResetAppAuthenticationAction` sul suo utente.
- Il flusso del profilo è stato provato in un browser vero con l'operatore dimostrativo (vedi resoconto di claude).

#### Lotto BMAD 24/12/2026 — regressione ListUsersTest (#1308)

##### Obiettivo

Ripristinare la copertura del filtro 2FA amministrativo senza alterare la semantica dell'MFA, i permessi o la politica per dominio.

##### Contesto e vincoli

Nel [commento di #1308](https://github.com/quaeris-tv/base_quaeris_fila5/issues/1308#issuecomment-8031764032), Claude-Davide segnala `ListUsersTest` rosso preesistente. Su `dev` al commit `b5c454a9f1e31e06b2394e16774cd5c0dc9ebd01` il test pretende `[]`, ma `UsersTable` eredita `BaseUsersTable::getTableFilters()`: chiave PHP `two_factor`, nome/stato Filament `app_authentication_secret`. Il resoconto storico di questa story nominava la colonna legacy `two_factor_secret`; la wiki e il codice attuale confermano il campo nativo, non modificare l'impianto. Revisione indipendente del tag Filament v5.12.6 e Laravel v13.48.0: `'0'` non è blank; `null` e la stringa vuota sono neutri.

##### Decisioni ed esiti

L'aspettativa vuota è obsoleta, non è un difetto del filtro. Il test esige il filtro ternario sul nome nativo e le tre traduzioni di etichetta, e prova entrambe le selezioni più i due stati neutri senza aggirare o cancellare la regressione. Nessun altro filtro viene vietato artificialmente; nessuna modifica al codice applicativo.

##### Dati e codice chiave

`tests/Feature/Filament/Pages/ListUsersTest.php`: `TernaryFilter::apply()` confronta SQL e bindings della query del modello risolto da `UserResource::getModel()` (XotData), partendo da un vincolo ID sintetico; `'1'` → `whereNotNull(app_authentication_secret)`, `'0'` → `whereNull(app_authentication_secret)`, `null`/`''` → nessuna restrizione aggiuntiva. Nessuna SELECT o scrittura nei nuovi casi. [Second Brain 2FA](../reference/raccolta-strumenti.md#twofactorauthentication-25ed534bff) aggiornato.

##### Prossimo passo e blocchi

- [x] Confermata incongruenza sorgente e verificata l'API di Filament con revisione indipendente.
- [x] Allineate aspettative e aggiunti quattro casi di regressione con vincolo iniziale, senza cambiare la sicurezza.
- [ ] Esecuzione mirata da `laravel/`: `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Feature/Filament/Pages/ListUsersTest.php`, Pint e PHPStan sul file; il TestCase del modulo apre transazioni, richiede tutte le connessioni effettive isolate `*_test` con dati sintetici. PHP/Composer non disponibili nel cloud. CI e prova browser di #1308 restano da verificare; le percentuali storiche dell'issue non vengono alzate.

#### Checkpoint BMAD/ECC — revoca sessioni su connessione dedicata (#1308)

##### Obiettivo e dominio

Chi recupera l'account deve revocare gli accessi preesistenti. Il reset MFA elimina tutte le sessioni database dell'utente; il reset password conserva la sessione corrente. Nessun cambio a policy MFA/ruoli, altri driver, sessioni altrui o configurazione di produzione.

##### Causa e decisione

Audit Swarm di `dev` su `43bb7155b940cb1c86fc953a3bc9a9285337a851`: entrambe le procedure controllavano `Schema::hasTable/hasColumn` sulla connessione predefinita, poi il DELETE su `session.connection`. Se la tabella era solo sullo storage dedicato, il controllo causava un falso negativo e non revocava le sessioni. L'Action esistente concentra il comportamento con un enum di modalità opzionale; la connessione risolta è unica per schema/query. Token, refresh, remember e comportamento dei caller preesistenti rimangono invariati. Nessun nuovo Service o documento owner. L'aggregato storico `contracts/oauth-client-e-token.md` duplica il contratto: resta alla corsia #1290 (deduplica docs), il contratto canonico aggiornato è `contracts/revoke-user-access-action.md`.

##### Evidenze e review

- Due regressioni nei test esistenti dei flussi MFA/password: fixture SQLite in-memory nominata, tabella esplicitamente assente sul default, quattro righe sintetiche (corrente, precedente, altro utente, anonima). Atteso MFA 2/4 rimanenti, password 3/4; config e ID sessione ripristinati, purge limitato alla fixture.
- Revisione indipendente del disegno (connessione Laravel, chiavi user stringa, conservazione del caller predefinito). 16/16 controlli sorgente deterministici (tra cui token/remember identici, stessa connessione, scope, esiti attesi, restore e group Pest); sorgente e contratto verificati staticamente; nessun esito runtime attribuito ai nuovi test.
- Il comando richiesto `cd laravel && ./vendor/bin/phpstan analyse Modules` si è fermato al cd nella sandbox priva del checkout; PHP/Composer assenti. Non si sono toccati runner, toolchain, database reali o branch diversi da dev.

##### Gate e prossimo passo

- [x] Causa e implementazione sorgente; contratto/Second Brain aggiornati.
- [x] Regressioni sorgente e revisione indipendente del disegno.
- [ ] Eseguire i due test (group `USER-REVOKE-INV-5`) con PDO SQLite e tutte le connessioni applicative di test effettivamente isolate; poi PHPStan Modules, Pint e prova browser MFA/password sul checkout autorizzato.
- Stato del sottolotto: sviluppo sorgente 100%; verificato a runtime 0%. Non modifica i 14/14 e 2/3 storici di #1308, non equivale a production-ready.


<a id="0243-phpstan-l10-user-phase2-f171dd4499"></a>

## PHPStan L10 User Module — Phase 2

Fonte `stories/0243-phpstan-l10-user-phase2.story.md` · stato in_progress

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

Testo uguale o quasi a [PHPStan L10 User Module — Phase 2](#0244-phpstan-l10-user-phase2-0ae2c2c11a). Originale: `git cat-file -p 2f1ba2a6aab745756e5b6bec2ef746e15d800988`.


<a id="0244-phpstan-l10-user-phase2-0ae2c2c11a"></a>

## PHPStan L10 User Module — Phase 2

Fonte `stories/0244-phpstan-l10-user-phase2.story.md` · stato in_progress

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

**Status: IN PROGRESS** — Resource constraints (WSL2 memory) prevent full-module analysis; using targeted file-by-file review.

#### Findings (Session 2026-10-06)

##### Fix 1: HasModules trait — Malformed PHPDoc (READY)

**File**: `Modules/User/app/Models/Traits/HasModules.php`
**Line**: 39
**Issue**: `/* @var ... */` (single-asterisk comment) should be `/** @var ... */` (double-asterisk PHPDoc)
**Impact**: PHPStan L10 may not recognize the type hint
**Fix**: Change line 39

```php
// BEFORE
/* @var array<string, Module> $result */

// AFTER
/** @var array<string, Module> $result */
```

**Status**: ✅ READY FOR COMMIT

##### Phase 2 Pipeline

1. Apply Fix 1 (HasModules)
2. Run php -l verification
3. Commit
4. Continue targeted scan: SocialiteServiceProvider, Login component, others
5. Document remaining (deferred to Phase 3 if resource-bound)

#### Quality Gates

- ✅ php -l: Syntax check per file
- ✅ No @phpstan-ignore suppressions added
- ✅ Minimal: Only type hints, no logic rewrite
- ⏳ Full PHPStan: Pending system resource availability (WSL2 memory)

#### Files

- Story: `laravel/Modules/User/docs/stories/0244-phpstan-l10-user-phase2.story.md`
- Code: TBD (fixes staged per-commit)

#### References

- Story 8.1 (Phase 1): 77 migration errors fixed
- Story phpstan-l10-user-lang-fix (parallel Lang fixes)
- Constraint: WSL2 memory timeout on monorepo (>10m); per-module analysis required

#### Swarm-misc 2026-10-06 (run 4): EditUserWidget

- Claim: `swarm-misc`, lock su `Filament/Widgets/EditUserWidget.php` rilasciato a fine lavoro.
- Scopo funzionale: `EditUserWidget` mostra e salva il form di modifica dati dell'utente; `getFormSchema()` prende lo
  schema dalla resource (`getFormSchemaWidget()`) e lo normalizza in `array<int|string, Component>` per il form.
- Errore: `varTag.variableNotFound` alla riga 128, `@var ... $result` davanti a un `return` diretto. Il commento si
  riferiva a una variabile `$result` rimossa in un refactor: il valore restituito e' il risultato di `normalizeFormSchema()`.
- Fix: rimosso il `@var` orfano. Il tipo e' gia' garantito dal `@return array<int|string, Component>` di
  `normalizeFormSchema()` e dal ritorno del metodo; nessun cambio di comportamento.
- Verifica: `php -l` ok, `class_exists` true, PHPStan mirato sul file: 0 errori.
- Lezione: un `@var` senza variabile e' un residuo di refactor, non un'informazione: toglierlo, non inventare una variabile.

#### Campagna `Modules` 2026-12-01: `typeCoverage.paramTypeCoverage` (issue base_trade_fila5#6)

Con `Modules` intero PHPStan misura la copertura dei tipi dei parametri (soglia 99%); ogni parametro senza tipo nativo e'
una segnalazione, visibile solo in quel run. Nove segnalazioni in User, quattro file:

| File | Scopo | Fix |
|---|---|---|
| `Console/Commands/BackfillLoginPulseCommand.php` | Ricostruisce la metrica Pulse `user_login` leggendo `authentication_logs` a blocchi | `chunkById` su `Query\Builder` passa una `Illuminate\Support\Collection<int, \stdClass>` (firma in `vendor/`): closure tipizzata, generics nel docblock |
| `Filament/Resources/UserResource/Schemas/UserForm.php` | Testo di aiuto della password: diverso in creazione e modifica | `LivewireComponent $livewire`, lo stesso tipo che la closure `required()` due righe sotto usava gia' |
| `Http/Livewire/Auth/Login.php` | Valida l'email appena cambia | Il parametro `$_state` non veniva letto (Filament inietta `$state` per nome, quindi non corrispondeva): tolto |
| `tests/Unit/Models/TenantTest.php` | Prova `resolveRouteBindingQuery` per slug, id e uuid | Tre copie identiche della closure del mock (6 parametri senza tipo) portate in un helper `recordingWhereQuery()` con `string $field, string\|int $value` |

Verifica: `php -l` e Pint puliti, PHPStan mirato `[OK] No errors`, `TenantTest` 21 test verdi (2 saltati gia' prima).
Gap dichiarato: nessun test copre `Login` e `BackfillLoginPulseCommand` direttamente. Test gia' rosso prima di questi edit
e non toccato: `UserExecuteCoverage50Test` "resource user form deidrata password" chiede la chiave `section01` che
`UserForm::getFormSchema()` non ha nel commit `HEAD` (la chiave esiste solo in `TeamPermissionForm`).


<a id="0245-docs-md-filename-date-debt-af99e09fb6"></a>

## Docs md filename date debt — User

Fonte `stories/0245-docs-md-filename-date-debt.story.md` · stato in_progress

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-12-01
document_type: story
updated: 2026-12-16
title: "Docs md filename date debt — User module wave"
status: in_progress
epic: documentation
module: User
qmd: "user docs markdown filename date timestamp debt rename git mv kebab historical superseded"
related:
  - ../../../Xot/docs/stories/0252-docs-md-filename-date-debt.story.md
acceptance_criteria:
  - "Wave User: 8-12 git mv kebab senza date; link interni aggiornati"
  - "Duplicati → status superseded + superseded_by; nessun delete"
  - "Frontmatter YAML + qmd sui file toccati"
~~~

</details>

#### GateGuard facts (first touch)

1. **Does not supersede an existing User doc**: nessun `docs-md-filename-date-debt*.md` sotto `User/docs` (Glob 0). Companion diary della story Xot canonica `Modules/Xot/docs/stories/0252-docs-md-filename-date-debt.story.md`, non duplicato di contenuto business.
2. **Linked from**: story Xot (diario wave User) + istruzione parent swarm docs-guardian.
3. **Why new file**: l'utente richiede esplicitamente diary/story sotto `User/docs/bmad/stories/` (cartella già esistente); non esiste ancora file omonimo da editare.
4. **User instruction (verbatim excerpt)**: «Also write/append diary in laravel/Modules/User/docs/bmad/stories/ if docs/bmad/stories exists, else create 0245-docs-md-filename-date-debt.story.md under User docs/bmad/stories (only if docs/ already exists — never create docs/ folder).»

#### Scopo

Allineare `laravel/Modules/User/docs/**/*.md` alla regola nomi kebab senza date/timestamp.
I duplicati di un canonico restano come alias `superseded`.

#### Diario

- 2026-11-17 (docs-guardian): inventario iniziale User docs = **33** `.md` con anno/data nel nome (esclusi `.bak`).
- Wave 1 — **12** `git -C laravel/Modules/User mv` (root + stories):

| old | new | note |
|-----|-----|------|
| `docs/bugfix-phpmd-cleanup-2026.md` | `docs/bugfix-phpmd-cleanup-historical.md` | superseded → `bugfix-phpmd-cleanup.md` |
| `docs/login-widget-translation-audit-2025.md` | `docs/login-widget-translation-audit-historical.md` | superseded → `login-widget-translation-audit.md` |
| `docs/navigation-translations-fixes-january-2026.md` | `docs/navigation-translations-fixes-january-historical.md` | superseded → `navigation-translations-fixes-january.md` |
| `docs/password-translation-completion-2025.md` | `docs/password-translation-completion-historical.md` | superseded → `password-translation-completion.md` |
| `docs/password-translation-completion-2025-1.md` | `docs/password-translation-completion-historical-1.md` | superseded → `password-translation-completion.md` |
| `docs/password_translation_completion_2025.md` | `docs/password-translation-completion-snake-historical.md` | superseded → `password-translation-completion.md` |
| `docs/phpstan-fixes-2025.md` | `docs/phpstan-fixes-historical.md` | superseded → `phpstan-fixes.md` |
| `docs/phpstan-fixes-2025-1.md` | `docs/phpstan-fixes-historical-1.md` | superseded → `phpstan-fixes.md` |
| `docs/password-translation-completion-2025-1.md` | `docs/password-translation-completion-historical.md` | superseded → `password-translation-completion.md` |
| `docs/password_translation_completion_2025.md` | `docs/password-translation-completion-snake-historical.md` | superseded → `password-translation-completion.md` |
| `docs/phpstan-fixes-2025.md` | `docs/phpstan-fixes-historical.md` | superseded → `phpstan-fixes.md` |
| `docs/phpstan-fixes-2025-1.md` | `docs/phpstan-fixes-historical-alias.md` | superseded → `phpstan-fixes.md` |
| `docs/quality-status-2025.md` | `docs/quality-status-historical.md` | superseded → `quality-status.md` |
| `docs/updates-2025.md` | `docs/updates-historical.md` | superseded → `updates.md` |
| `docs/redundancy-fixes-january-2026.md` | `docs/redundancy-fixes-january-historical.md` | superseded → `redundancy-fixes-january.md` |
| `docs/stories/user-gap-analysis-2026.story.md` | `docs/stories/user-gap-analysis.story.md` | nuovo nome stabile (non superseded) |

- Link aggiornati (solo path root / riferimenti espliciti): `docs/index.md`, `docs/INDEX.md`, `docs/wiki/concepts/ridondanze-docs-legacy-cluster.md`, `docs/wiki/integrations/ottimizzazioni-consolidated.md`, `docs/ottimizzazioniry-kiss.md`, `docs/stories/0225-user-nested-conflict-marker-cleanup.story.md`. Link verso `archive/` / `legacy/` lasciati intatti (file ancora dated lì).
- Residui User docs con date nel nome dopo wave 1 (scan completo `docs/**/*.md`, esclusi `.bak`): **~107** — di cui root ~35, `docs/stories/` ~25, `docs/bmad/stories/` 8, `docs/roadmap/roadmap.md`, resto in `archive/`/`_archive`/`wiki`/`fixes`.
- Vietato in questa wave: delete, altri moduli, phpstan/pest, commit.
- 2026-11-19 (Claude, issue laraxot/base_trade_fila5#6): ultimi 14 `.md` con data nel nome erano copie o stub di
  canonici gia' senza data e sono stati fusi (rimossi, riferimenti riallineati): `phpstan-fixes-2025.md` (root,
  `archive/historical/`, `archive/old_tasks/`) → `phpstan-fixes.md`; `roadmap-2025.md` (root, `archive/historical/`)
  → `roadmap-archive.md`; `phpstan-fixes-gennaio-2025.md` (root, `archive/historical/`) → `phpstan-fixes-gennaio.md`;
  `phpstan-fixes-gennaio-2025-complete.md` → `phpstan-fixes-gennaio-complete.md`; `translation-syntax-fixes-2025.md`
  (root, `archive/historical/`) → `translation-syntax-fixes.md`; `password-translation-completion-2025.md`
  (`_archive/`, `archive/historical/`) → `password-translation-completion-historical.md`;
  `archive/historical/login-widget-translation-audit-2025.md` → `login-widget-translation-audit-historical.md`;
  `git-conflicts-resolution-2025-01-27.md` → `git-conflicts-resolution-.md`. Residui fuori perimetro `.md`:
  `password_translation_completion_2025.md.bak`, `roadmap/2025-q4-roadmap.md.bak`, `parcheggio/2024_03_27_*.wip`.
- 2026-12-02 (Claude): gruppo conflitti git (13 doppioni `git-conflicts-resolution*`, `conflict*resolution*passwordresetwidget*`,
  `conflict*resolution*report*`) rimosso con `git rm` invece che marcato superseded: per i `.md` di cronaca prevale
  "git è lo storico"; il divieto di delete resta per le `.story.md`. Dettagli: `0237-docs-conflicts-consolidation.story.md`.


<a id="0247-module-bmad-audit-53cbdc2d8a"></a>

## Story: audit BMAD ed ECC del modulo User

Fonte `stories/0247-module-bmad-audit.story.md` · stato review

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

#### Perché

Rendere verificabile lo stato di User: chi è chi e cosa può fare: utenti, ruoli, permessi, team, OAuth, accesso ai pannelli. Senza baseline misurata ogni fix successivo è ad hoc.

#### Acceptance

- [x] Inventario source-first misurato (2026-11-16).
- [x] Audit approfondito con finding P0/P1/P2 e path: [audits/user-audit.md](../../audits/user-audit.md).
- [x] Pack: [audit](documentazione-e-agenti.md#audit-47e20ca7c9), [decision-log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a), [epics](../../epics.md), [brainstorming](../../brainstorming.md), [ECC](documentazione-e-agenti.md#user-ecc-audit-0654a79e2b).
- [x] PHPStan `Modules/User`: 0 errori.
- [ ] Pest modulo eseguito su DB `*_test` raggiungibile (oggi: skip documentato).
- [ ] Finding P0-U1, P0-U2 chiusi con regressione Pest.
- [x] Finding P1 «Cms phantom imports User FO pages» chiuso (2026-11-16): niente `Modules\Cms` nelle Folio pages; rimossa `pages/pages/`; Pest `NoCmsPhantomFolioImportsTest`. Vedi [decision-log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a).

#### Riferimenti

- [audit](documentazione-e-agenti.md#audit-47e20ca7c9)
- [piano](../../piano-miglioramento.md)
- [ECC](documentazione-e-agenti.md#user-ecc-audit-0654a79e2b)

#### Story figlie (da creare, vedi [epics](../../epics.md))

- `user-policy-role-permission-super-admin-only`
- `user-permissionpolicy-deny-all`
- `user-seed-permissions-no-runtime-create`
- `user-admin-roles-config`
- `user-remove-dead-policy-and-labels`

#### Esito (2026-11-16)

Baseline aggiornata, nessun codice applicativo modificato. Fix e Pest restano aperti (gate DB test).


<a id="0248-permessi-catalogo-dichiarato-non-autocreato-d77564aaea"></a>

## Il controllo di un permesso non crea piu' il permesso: catalogo dichiarato, assenza negata e registrata

Fonte `stories/0248-permessi-catalogo-dichiarato-non-autocreato.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Il controllo di un permesso non crea piu' il permesso: catalogo dichiarato, assenza negata e registrata"
status: review
date: 2026-12-15
module: User
epic: docs/progetto/planning-artifacts/epics/epic-module-quaeris-open-issues.md
related:
  - ../permessi-catalogo-dichiarato.md
  - ../../database/seeders/PermissionSeeder.php
  - ../../tests/Unit/Issue104PermissionCatalogDriftTest.php
issues: [104]
qmd: "bmad story MADR minimo privilegio hasPermissionToOrCreate findOrCreate catalogo permessi PermissionDoesNotExist fail-closed matrice ruolo permesso"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#104](https://github.com/laraxot/module_quaeris_fila5/issues/104) (minimo privilegio, REQ-18).

Fase BMAD: Implementation (la decisione sui ruoli del capitolato resta aperta, vedi sotto).

#### Context and Problem Statement

`HasSpatiePermission::hasPermissionToOrCreate()` chiamava `Permission::findOrCreate()` prima di verificare: la tabella
`permissions` si popolava con qualunque stringa una policy controllasse, in produzione, al primo controllo. Il catalogo era un
effetto collaterale e non un contratto. Dal 2026-12-11 il catalogo e' pero' **dichiarato**: `PermissionSeeder` contiene tutti i
nomi letterali controllati dalle policy e `Issue104PermissionCatalogDriftTest` fallisce se ne manca uno. Restava la creazione
automatica, che nasconde un refuso (`contact.viewAny` al posto di `contact.view-any` crea una riga nuova che nessuno ha).
Non e' un buco di accesso: un permesso appena creato non e' assegnato a nessuno.

Domanda: come si smette di creare permessi al controllo senza reintrodurre i 500 `PermissionDoesNotExist` che la creazione
aveva eliminato (commit `4362e42d5c`)?

#### Decision Drivers

- `hasPermissionTo()` lancia `PermissionDoesNotExist` se la riga manca: sostituire in blocco i 170 punti di chiamata
  trasformerebbe ogni permesso non ancora seminato in un 500 (nota dell'utente nell'issue, 2026-12-01).
- Il modulo User e' condiviso con altri progetti che possono non avere seminato il catalogo.
- Negare un permesso che nessuno possiede ha lo stesso esito della vecchia creazione: nessun accesso concesso o tolto.
- La matrice ruolo → permesso del capitolato (gestore, rilevatore, supervisore, lettore) e' una decisione dell'utente: qui non
  si inventa.

#### Considered Options

- Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` nei 170 punti.
- Lasciare il metodo e non creare piu' il permesso: nega, non esplode, scrive un avviso; la creazione resta come interruttore.
- Non fare niente fino all'approvazione della matrice.

#### Decision Outcome

Chosen option: "lasciare il metodo e non creare piu' il permesso, con interruttore per il comportamento storico", because
chiude il difetto dell'issue (nessuna riga nata al controllo, assenza visibile) senza i 500 e senza toccare le 170 chiamate.

Fatto:

- `HasSpatiePermission::hasPermissionToOrCreate()`: se `config('permission.auto_create_missing')` e' `false` (**default**)
  non chiama `findOrCreate()`; se il permesso manca cattura `PermissionDoesNotExist`, scrive **un** `Log::warning` per
  guard+permesso e processo (nome del permesso e guard, nessun dato personale) e restituisce `false`.
- `config/permission.php`: chiave `auto_create_missing` = `env('PERMISSION_AUTO_CREATE_MISSING', false)`. Acceso (`true`) =
  comportamento storico, per un progetto condiviso che non ha seminato il catalogo.
- `HasSpatiePermissionAutoCreateTest`: i casi di creazione ora accendono la chiave; nuovi casi sul default (non crea, nega,
  una sola riga di log, il permesso dichiarato e assegnato concede ancora).

##### Consequences

- Good, because la tabella `permissions` smette di crescere per refusi e il catalogo coincide con quello dichiarato nel seeder.
- Good, because un permesso non dichiarato si vede nel log invece di sparire in silenzio.
- Bad, because un permesso nuovo, non ancora seminato, non compare piu' nell'editor dei ruoli finche' non si esegue il
  seeder (o si accende l'interruttore): l'accesso resta negato, e' un costo operativo, non di sicurezza.
- Bad, because il default cambia anche per gli altri progetti che condividono il modulo: possono ripristinare con
  `PERMISSION_AUTO_CREATE_MISSING=true`.
- Neutral, because il nome del metodo (`...OrCreate`) resta per non toccare 170 chiamate e `UserContract`.

##### Confirmation

- Test scritti, **non eseguiti** (regola del giro: nessun Pest sul database di sviluppo): `HasSpatiePermissionAutoCreateTest`.
- `php -l`, Pint e PHPStan sui file toccati (comandi nel report della corsia r3-c).

#### Cosa resta aperto, e chi decide

- Matrice ruolo → permesso del capitolato e ruoli (gestore, rilevatore, supervisore, lettore): **decide l'utente**.
  I ruoli seminati `admin/survey_manager/respondent` non coincidono con quelli del flusso reale `quaeris::admin/quaeris::operator`.
- Sostituire i 170 punti con `hasPermissionTo` e cancellare `PermissionsSeeder`/`RolesSeeder` (plurali): dopo la matrice,
  decisione dell'utente.
- Righe gia' presenti in produzione nate dall'autocreazione: pulirle e' una decisione dell'utente
  (`php artisan user:permission-matrix --csv` in produzione mostra i permessi senza ruolo).

#### Acceptance Criteria

- [x] Con la chiave spenta il controllo di un permesso assente non scrive in `permissions` (test scritto).
- [x] Con la chiave spenta il controllo non lancia e nega (test scritto).
- [x] Il permesso assente e' nel log, una volta (test scritto).
- [ ] Matrice dei ruoli del capitolato approvata dall'utente.

#### Esito

Pest non lanciato: i test sono scritti, da eseguire su un database di sviluppo dedicato.


<a id="0249-issue-122-sso-preflight-e-test-lingue-6fbae78dff"></a>

## SSO: pre-controllo in sola lettura prima della prova con Entra ID

Fonte `stories/0249-issue-122-sso-preflight-e-test-lingue.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "SSO: pre-controllo in sola lettura prima della prova con Entra ID, test delle lingue letto dal tenant"
status: review
date: 2026-12-15
module: User
epic: gara-viveracqua-conformita
related:
  - ../sso-callback-evidenza.md
  - 0233-issue-122-sso-callback-tema-attivo.story.md
  - ../sso/decision-84-sso.md
qmd: "User sso preflight callback Folio oauth.callback Entra ID REQ-03 issue 122 supportedLocales"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#122](https://github.com/laraxot/module_quaeris_fila5/issues/122).

#### Context and Problem Statement

Su `dev` il ritorno dall'SSO c'e' (pagina Folio+Volt nel tema `Zero`, nessun controller, provider
allineati). Quello che l'audit del 14/12 dice mancare e' la prova end-to-end con un tenant Microsoft Entra
ID, che e' un fatto esterno: servono credenziali e un tenant che un agente non ha. Misurato il 15/12:
`folio:list` monta `oauth.callback` solo per `it` e `en` (le lingue del tenant), mentre
`OauthCallbackFolioPageTest` pretendeva anche `de` e `es`; e i provider ammessi stanno in due punti che nessun
test confronta. Cosa puo' chiudere il repo prima che qualcuno faccia la prova vera?

#### Decision Drivers

- la prova con l'IdP la fa chi ha il tenant: deve poterla iniziare senza scoprire a meta' che manca una variabile
- un difetto gia' occorso (pagina di ritorno assente dal tema attivo) deve essere visibile con un comando, non con un login fallito
- nessun elenco di provider copiato una terza volta
- sola lettura: niente login, niente scritture, nessuna credenziale in output

#### Considered Options

- lasciare solo il runbook in `sso-callback-evidenza.md`
- un comando `user:sso-preflight {provider}` che riusa `GetMissingProviderSettingsAction` e `GetProviderRedirectUriAction`
- spostare l'elenco dei provider in config e farlo leggere a rotta e pagine

#### Decision Outcome

Chosen option: "comando `user:sso-preflight` piu' una guardia sui due elenchi", because riusa le Action gia'
esistenti, non tocca il comportamento del login e trasforma i due difetti noti in un'uscita non zero.

- Il comando legge i provider ammessi dal vincolo della rotta `oauth.redirect` (una fonte), segnala le variabili
  mancanti per nome, stampa l'URI di callback da registrare e dice se `oauth.callback` non esiste nel tema
  attivo. Stampa la riga da incollare nella tabella di `sso-callback-evidenza.md`.
- `OauthProviderSetAlignmentTest` confronta il vincolo della rotta con la whitelist di ogni pagina di ritorno
  sotto `Themes/*`.
- `OauthCallbackFolioPageTest` legge le lingue da `laravellocalization.supportedLocales`.
- SAML: invariato, adeguabilita' su richiesta del gestore (decisione dell'11/12, `sso-callback-evidenza.md`).

##### Consequences

- Good, because chi opera il tenant di prova sa in un comando cosa registrare presso l'IdP e cosa manca.
- Good, because una pagina di ritorno rimossa dal tema o un provider aggiunto a meta' fanno fallire un test e il comando.
- Bad, because la prova con Entra ID resta da eseguire: REQ-03 resta «parziale, adeguabilita'» finche' la riga della tabella non e' compilata.
- Neutral, because l'elenco dei provider resta in due punti (rotta e pagine); la guardia li tiene allineati senza un refactor.

##### Confirmation

- `php artisan user:sso-preflight microsoft` (eseguito il 15/12 su sviluppo locale: pagina di callback presente, tre
  variabili mancanti, uscita 1) e `... facebook` (rifiutato, elenca i quattro ammessi).
- Pest scritti e non lanciati (il database di sviluppo non si svuota): `tests/Unit/Console/SsoPreflightCommandTest.php`,
  `tests/Unit/Socialite/OauthProviderSetAlignmentTest.php`, `tests/Feature/Socialite/OauthCallbackFolioPageTest.php`.
  Le due espressioni regolari della guardia sono state eseguite a parte sui file veri.
- Dato esterno mancante: tenant Microsoft Entra ID di prova, con credenziali, posseduto da chi opera il servizio.

#### Acceptance Criteria

- [x] pagina di ritorno nel tema attivo, nessun controller (verificato su `dev`)
- [x] provider allineati fra rotta e pagina, con una guardia
- [x] pre-controllo in sola lettura documentato in `sso-callback-evidenza.md`
- [ ] prova con un tenant Entra ID di prova registrata nella tabella (esterno)

#### Esito

PHPStan sui tre file nuovi: `[OK] No errors`. Pint: passed. Pest non lanciato.


<a id="0250-180-sso-mapping-per-dominio-e-resource-duplicata-fa05b747d9"></a>

## SSO: mapping dei ruoli per dominio provato in memoria e Resource duplicata ritirata

Fonte `stories/0250-180-sso-mapping-per-dominio-e-resource-duplicata.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "SSO: mapping dei ruoli per dominio provato in memoria e Resource duplicata ritirata"
status: review
date: 2026-12-10
module: User
epic: docs/progetto/planning-artifacts/epics/epic-module-quaeris-open-issues.md
related:
  - ../../../../Quaeris/docs/adr/0249-module-shared-surface-no-orphan-delete.md
  - ../../../../../docs/planning-artifacts/triage-issue-module-quaeris/verifica-auth.md
issues: [121]
qmd: "bmad story MADR sso role_mapping domain_whitelist SsoProviderResource ritirata laraxot module_quaeris_fila5 121"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#121](https://github.com/laraxot/module_quaeris_fila5/issues/121).

#### Context and Problem Statement

`sso_providers.domain_whitelist` e `role_mapping` sono letti dal codice (`GetDomainAllowListAction`,
`SetDefaultRolesBySocialiteUserAction`) dal 2026-12-02/03; i commenti del 4 dicembre lo dicono e il
codice lo conferma. Restano tre residui verificati su `dev` `2309c939e4`:

1. la `SsoProviderResource` in radice (`Filament/Resources/SsoProviderResource.php`) e' solo nascosta
   dalla navigazione: le sue quattro pagine rispondono ancora, quindi esistono due schermate per
   modificare lo stesso record;
2. la mappa per dominio confronta la chiave **cosi' com'e'** con il dominio in minuscolo, mentre la
   whitelist ignora le maiuscole: una chiave `Acqua-SPA.example` ammette l'utente ma non gli da' il
   suo ruolo, che cade in silenzio sul ruolo minimo;
3. nessun test provava "dominio fuori whitelist respinto" sulla tabella (la checklist dell'issue lo
   chiede), e il mapping stava dentro una Action che interroga il database, quindi non provabile in
   memoria.

Come si chiude l'issue senza cancellare superficie condivisa e senza cambiare chi riceve quali ruoli?

#### Decision Drivers

- ADR `Quaeris/docs/adr/0249-module-shared-surface-no-orphan-delete.md`: tutto cio' che sta sotto
  `app/Filament/` e' superficie pubblica del modulo; si cancella solo con prova multi-repo **e** un
  periodo di grazia.
- Il modulo User e' condiviso dagli host in `/mnt/nas07/var/www/_bases` (11 `base_*_fila5`, `jarvis`, `tataele`).
- Il mapping e' una decisione di sicurezza (chi diventa amministratore): va provato senza database e
  non deve allargarsi.
- Nessun test si lancia in questa sessione (suite ferma dal 2026-10-20): serve almeno una prova in
  memoria della logica.

#### Considered Options

- Cancellare subito la `SsoProviderResource` in radice (albero `Pages/`, `Schemas/`, `Tables/`,
  `RelationManagers/`).
- Ritirarla: `canAccess()` falso (403 sulle pagine, fuori da navigazione e ricerca globale), classi
  tenute e marcate `@deprecated`; cancellazione in una story a parte dopo la grazia.
- Lasciare tutto com'e' (solo nascosta).

#### Decision Outcome

Chosen option: "ritirare la Resource duplicata", because l'ADR vieta la cancellazione senza periodo
di grazia e la sola navigazione nascosta lascia una seconda schermata raggiungibile per URL.

Prova multi-repo fatta (lettura, 2026-12-10): `rg SsoProviderResource` su `Modules`, `Themes`, `app` e
`config` degli altri 12 host (10 `base_*_fila5`, `jarvis`, `tataele`), escluso `Modules/User/app/Filament/`: nessun
riferimento (le tre migrazioni `create_sso_providers_table` citano la classe solo in un commento).
Nel monorepo non ci sono riferimenti letterali ne' costruiti (`sso-providers`, `sso_provider`,
`getResource`): le uniche occorrenze sono le pagine della Resource stessa. I test non la nominano.

In piu', il mapping per dominio passa dal modello: `SsoProvider::roleNamesForEmail()` (dominio, `*`,
`default`, oppure elenco; chiavi senza distinzione di maiuscole; una mappa per dominio non si allarga).
`SetDefaultRolesBySocialiteUserAction` lo chiama e conserva il ruolo minimo `user.default_sso_role`.

Non si tocca `services.<provider>.email_domains`: e' letto da quattro classi
(`Utils/EmailDomainAnalyzer`, `Adapters/Socialite/EmailDomainAnalyzer`, `AnalyzeSocialiteEmailDomainAction`,
ramo legacy dell'Action dei ruoli) e da tre file di test; nessun host lo definisce, quindi e' un punto di
estensione facoltativo che oggi non fa nulla. Rimuoverlo vuol dire cancellare tre classi pubbliche
duplicate: e' una decisione del proprietario del modulo User, non un effetto collaterale di questa issue.

##### Consequences

- Good, because esiste una sola schermata per configurare l'SSO e il mapping e' provabile senza database.
- Good, because le maiuscole nella chiave di dominio non fanno piu' perdere il ruolo in silenzio.
- Bad, because la Resource ritirata resta nel codice fino alla story di cancellazione.
- Neutral, because `email_domains` resta un percorso morto documentato, non rimosso.

##### Confirmation

- `Modules/User/tests/Unit/Filament/Resources/SsoProviderResourceRetiredTest.php`: la Resource in
  radice non ha accesso ne' navigazione; quella del cluster e' ancora nel cluster Socialite.
- `Modules/User/tests/Feature/Socialite/SsoProviderDomainAndRolesTest.php`: casi su
  `roleNamesForEmail` (in memoria) e sulla whitelist da tabella (database).
- Eseguito in questa sessione: script in memoria `roleNamesForEmail` 10/10, `php -l`, Pint, PHPStan sui
  tre file di app toccati (0 errori). **Non eseguito**: Pest (i test sono scritti, non lanciati).

#### Acceptance Criteria

- [x] Una sola Resource apribile per `sso_providers` (la radice risponde 403): scritto, test non eseguito.
- [x] Utente con dominio fuori whitelist respinto da `IsUserAllowedAction` con la whitelist in tabella:
  test scritto, non eseguito.
- [x] Utente con dominio mappato riceve il ruolo atteso, anche con chiave scritta in maiuscolo:
  provato in memoria (script) e test scritto.
- [x] Utente con dominio non mappato riceve il ruolo minimo, mai i ruoli degli altri domini: provato in
  memoria e test scritto (gia' presente quello sul database).
- [ ] `services.<provider>.email_domains` riempito o rimosso: **non fatto**, decisione del proprietario
  del modulo (vedi sopra).
- [ ] Sprint key `User/180-sso-mapping-per-dominio-e-resource-duplicata`: lo aggiorna il coordinatore.

#### Esito

Pest: non eseguito (suite ferma, DB di test da confermare). Script in memoria: 10 casi OK.
PHPStan: `SsoProvider.php`, `SetDefaultRolesBySocialiteUserAction.php`, `SsoProviderResource.php` senza errori.

Fatti emersi, non risolti qui (utili a #84/#106): la lista dei domini ammessi e' l'unione di config e di
**tutti** i provider attivi, non per provider; il provider e' scelto con `first()` su `name` o `type`,
quindi due provider attivi dello stesso tipo (due gestori su Microsoft) non si distinguono.


<a id="0251-183-un-solo-impianto-2fa-filament-nativo-f1e8208b73"></a>

## Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato

Fonte `stories/0251-183-un-solo-impianto-2fa-filament-nativo.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
updated: 2026-12-16
title: "Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5; l'altro e' superato, non cancellato"
status: review
date: 2026-12-11
module: User
epic: docs/progetto/planning-artifacts/epics/epic-module-quaeris-open-issues.md
related:
  - ../../../Xot/docs/adr/0047-mfa-mode-per-domain.md
  - ../../../Xot/docs/adr/0080-mfa-challenge-on-every-panel-entry.md
  - ../../../../Quaeris/docs/gara/gestione-account.md
  - ../../../../../docs/planning-artifacts/triage-issue-module-quaeris/verifica-auth.md
issues: [117]
qmd: "bmad story MADR 2FA MFA Filament AppAuthentication TwoFactorAuthenticatableContract deprecated two_factor_secret colonne compatibilita impianto"
~~~

</details>

Issue: [laraxot/module_quaeris_fila5#117](https://github.com/laraxot/module_quaeris_fila5/issues/117) (REQ-02 del capitolato:
«L'accesso alla piattaforma dovra' essere protetto mediante autenticazione a piu' fattori (MFA)»).

Fase BMAD: Solutioning + Implementation (decisione gia' presa nel codice, qui scritta e resa sorvegliata).

#### Context and Problem Statement

Nel modulo User convivevano due impianti 2FA. L'impianto 1 (colonne `two_factor_secret|recovery_codes|confirmed_at`, le interfacce
`TwoFactorAuthenticatableContract` e `TwoFactorAuthenticationProvider`, gli eventi `TwoFactorAuthentication*`) non ha
implementazioni e non c'e' Fortify. L'impianto 2 e' l'MFA nativa di Filament 5, e su questo ramo e' **gia' attivo**:
`BaseUser` implementa `HasAppAuthentication` e `HasAppAuthenticationRecovery`; la modalita' si sceglie per dominio
(`XotData::$multi_factor_authentication`, ADR Xot 0047, default `Required`) e `ApplyMultiFactorAuthenticationToPanelAction`
la applica a ogni pannello con `AppAuthentication::make()->recoverable()`; il Quaeris la dichiara pure nel proprio
`AdminPanelProvider`; la migrazione additiva `2026_12_03_200000_add_app_authentication_columns_to_users_table.php` aggiunge
`app_authentication_secret` e `app_authentication_recovery_codes` con `hasColumn`; `EnsureMultiFactorChallengePassedMiddleware`
(ADR 0049) chiude le sessioni che non hanno passato il codice. Cosa resta del corpo dell'issue: l'impianto 1 e' ancora nel
codice e confonde chi cerca «dov'e' la 2FA», la scelta sulle colonne `two_factor_*` non e' scritta, e manca la prova che
«senza secondo fattore non si entra» e «con un codice di recupero si entra».

Domanda: come si lascia **un solo** impianto senza rompere i progetti che condividono il modulo User?

#### Decision Drivers

- Il modulo User e' condiviso con altri progetti (`base_restaurant_fila5` e altri): niente cancellazioni di classi o file, nessun
  cambio di comportamento di default (`MEMORY`: ADR no-orphan-delete; `TwoFactorServiceTest` scrive ancora le colonne `two_factor_*`).
- Un terzo impianto «per accendere la 2FA» e' il modo piu' rapido per averne tre morti: serve una guardia, non solo un commento.
- Mai rimuovere colonne di dati (regola migrazioni: solo aggiunte idempotenti).
- Verificare sul sorgente di Filament, non a memoria (`vendor/filament/filament/src/Auth/MultiFactor/App`).

#### Considered Options

- Cancellare le due interfacce, gli eventi e le colonne `two_factor_*` (corpo originale dell'issue).
- Marcare l'impianto 1 `@deprecated` + superseded, tenere colonne e interfacce, sorvegliare con un test che nessuno lo riattivi.
- Introdurre una chiave di config «spenta di default» per accendere l'MFA nativa.
- Non fare niente (l'MFA funziona).

#### Decision Outcome

Chosen option: "impianto 1 `@deprecated` e superseded, non cancellato; guardia contro la sua riattivazione", because
rispetta il vincolo del modulo condiviso e chiude la confusione senza toccare dati ne' comportamento.

La terza opzione (chiave spenta di default) e' **scartata perche' superata dai fatti**: l'MFA nativa e' gia' accesa e
obbligatoria per default, con la chiave per dominio che esiste (ADR 0047). Spegnerla di default sarebbe un arretramento
di sicurezza, non una cautela.

Fatto in questa story:

- `TwoFactorAuthenticatableContract` e `TwoFactorAuthenticationProvider`: `@deprecated` con rimando a `HasAppAuthentication` /
  `AppAuthentication`. Non cancellate.
- `multi_factor_authentication => 'required'` scritto **esplicitamente** in `config/local/quaeris/xra.php` e
  `config/it/quaeris/xra.php` (prima dipendeva dal solo default di Xot, rilievo del 2026-12-11 su #117). Comportamento invariato
  (`Required` era gia' il default).
- Guardia `CanonicalMfaSystemTest` (nessun database): nessuna classe di `Modules/*/app` implementa o estende le due interfacce
  superate; le interfacce portano `@deprecated`; i due `xra.php` di Quaeris dichiarano `required`.
- `EnsureMultiFactorChallengePassedMiddlewareTest` (Xot): sessione non verificata di un utente con MFA attiva = logout e
  `AuthenticationException` verso il login del pannello; sessione segnata = passa; utente senza MFA = segnato e passa.
- `MfaRecoveryCodeTest` (User, su database): un codice di recupero valido vale una volta sola, uno sbagliato non consuma quelli
  buoni, i codici sono salvati come hash.

##### Decisione provvisoria (ribaltabile)

- **Colonne `two_factor_*`**: restano come **colonne di compatibilita'**, non lette ne' scritte dal codice di produzione (solo
  `$hidden` e PHPDoc di `BaseUser`/`User`, e `TwoFactorServiceTest`); si documenta il perche' qui. Nessuna rimozione.
  Ribalta: il proprietario del modulo User, con una migrazione additiva che le elimini dopo aver migrato `TwoFactorServiceTest` e
  gli eventi `TwoFactorAuthentication*`.
- **Cancellazione delle due interfacce**: **non fatta**. E' la voce dell'issue che resta aperta, e dipende dal proprietario di User.
- **MFA e SSO**: il login SSO passa dal middleware `EnsureMultiFactorChallengePassedMiddleware`, quindi il secondo fattore
  locale vale anche per chi entra con SSO; un'esenzione per IdP (che il gestore ha gia' un suo MFA) e' scelta di #106 e si fa
  nel middleware, non nel callback. Vedi story User 185 (#84).

##### Consequences

- Good, because la domanda «dov'e' la 2FA?» ha una sola risposta scritta e verificata da un test.
- Good, because la scelta del dominio e' esplicita e un cambio di default di Xot non la sposta in silenzio.
- Bad, because il codice morto (due interfacce, eventi, enum `TwoFactorStatus` ancora usato da `GetTwoFactorStatusAction`) resta
  finche' il proprietario di User non decide.
- Neutral, because `EnableAppAuthenticationAction`, `ResetMultiFactorCommand` e la pagina profilo (#118) sono invariati.

##### Confirmation

- `php -l`, Pint `--test` e PHPStan (coda flock) puliti sui cinque file toccati; uno script in memoria
  (`storage/scratch-lane-j/mfa-guard.php`, non committato) ripete la scansione: 3576 file, 0 dichiaranti, controprova sintetica
  positiva, entrambi gli `xra.php` = `required`, entrambe le interfacce `@deprecated`. Exit 0.
- **Pest non eseguito** (nessun Pest senza via libera; il file d'ambiente dei test non c'e' su questa macchina). I tre file di test
  sono scritti e analizzati, non provati. `MfaRecoveryCodeTest` richiede il database (transazione e `lockForUpdate` nel
  `verifyRecoveryCode()` di Filament): non ha una versione in memoria.

#### Acceptance Criteria

- [x] Decidere l'impianto e scriverlo: MFA nativa di Filament 5 (questa story + ADR Xot 0047/0049).
- [x] `User` implementa `HasAppAuthentication` e `HasAppAuthenticationRecovery`; migrazione additiva e idempotente
      (`hasColumn`): gia' su questo ramo, verificato per lettura.
- [ ] Cancellare le due interfacce: **non fatto per decisione** (modulo condiviso); marcate `@deprecated` e sorvegliate.
- [x] Decidere sulle colonne `two_factor_*`: colonne di compatibilita', documentato sopra, nessuna rimozione.
- [x] `multiFactorAuthentication([...])` sul pannello Quaeris con secondo fattore obbligatorio: presente
      (`AdminPanelProvider`, `AdminPanelAuthTest`) e ora dichiarato anche nei due `xra.php`.
- [ ] Test Pest «accesso senza secondo fattore bloccato» e «accesso con codice di recupero»: **scritti, non eseguiti**.
- [ ] Collaudo runtime enrollment -> challenge -> recovery sul database di destinazione: non fatto (serve un ambiente).
- [ ] Migrazione applicata a tutti i database: non verificabile da qui.
- [ ] Sprint key `User/183-un-solo-impianto-2fa` in `docs/sprint-status.yaml`: lo aggiorna il coordinatore.

#### Esito

Fatto-parziale. Pest non eseguito; PHPStan e Pint verdi. L'issue **non e' chiudibile** finche' il proprietario di User non decide
sulla cancellazione delle interfacce e non c'e' un collaudo con database.


<a id="0252-docs-md-filename-date-debt-a91cd312c6"></a>

## Docs md filename date debt — User

Fonte `stories/0252-docs-md-filename-date-debt.story.md` · stato in_progress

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

Testo uguale o quasi a [Docs md filename date debt — User](#0245-docs-md-filename-date-debt-af99e09fb6). Originale: `git cat-file -p 5a75f2059a5713c06110eaf4814faf7073d5af04`.

Righe presenti solo qui:


**GateGuard facts (first touch)**

1. **Does not supersede an existing User doc**: nessun `docs-md-filename-date-debt*.md` sotto `User/docs` (Glob 0). Companion diary della story Xot canonica `Modules/Xot/docs/stories/0365-docs-md-filename-date-debt.story.md`, non duplicato di contenuto business.


<a id="0256-phpstan-l10-user-phase2-f80c8d3fcc"></a>

## PHPStan L10 User Module — Phase 2

Fonte `stories/0256-phpstan-l10-user-phase2.story.md` · stato in_progress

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

Testo uguale o quasi a [PHPStan L10 User Module — Phase 2](#0244-phpstan-l10-user-phase2-0ae2c2c11a), [PHPStan L10 User Module — Phase 2](#0257-phpstan-l10-user-phase2-d02dd2214f). Originale: `git cat-file -p 42f40f9cd50d0ce69dcb4e9232187b2964e4c373`.


<a id="0257-phpstan-l10-user-phase2-d02dd2214f"></a>

## PHPStan L10 User Module — Phase 2

Fonte `stories/0257-phpstan-l10-user-phase2.story.md` · stato in_progress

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

Testo uguale o quasi a [PHPStan L10 User Module — Phase 2](#0244-phpstan-l10-user-phase2-0ae2c2c11a). Originale: `git cat-file -p dc968f35a3821166dde124efbb9e1843ec79e6fa`.

Righe presenti solo qui:


**Files**

- Story: `laravel/Modules/User/docs/stories/0257-phpstan-l10-user-phase2.story.md`


<a id="0259-assert-isinstanceof-usercontract-audit-21-08762278cc"></a>

## STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide

Fonte `stories/0259-assert-isinstanceof-usercontract-audit-21.story.md` · stato review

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

Testo uguale o quasi a [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#0197-assert-isinstanceof-usercontract-audit-1db6557047). Originale: `git cat-file -p 1e1d8f6714cf6f6ac4e5ff1c13f2edf295de6458`.

Righe presenti solo qui:


**Contesto**

`user-profile-volt-instanceof-wrong-user-class.md` (2026-09-03/04):


<a id="0260-assert-isinstanceof-usercontract-audit-e80b219444"></a>

## STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide

Fonte `stories/0260-assert-isinstanceof-usercontract-audit.story.md` · stato review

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

Testo uguale o quasi a [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#0197-assert-isinstanceof-usercontract-audit-1db6557047), [STORY — Assert::isInstanceOf contro Model concreto invece di UserContract, audit repo-wide](#0259-assert-isinstanceof-usercontract-audit-21-08762278cc). Originale: `git cat-file -p 1e1d8f6714cf6f6ac4e5ff1c13f2edf295de6458`.


<a id="0261-auth-pages-i18n-en-de-es-f5c93306e4"></a>

## Login e registrazione in inglese, tedesco e spagnolo

Fonte `stories/0261-auth-pages-i18n-en-de-es.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Login e registrazione in inglese, tedesco e spagnolo](#0210-auth-pages-i18n-en-de-es-75d9bb48d1). Originale: `git cat-file -p 1e69b243d8b94ed921d9606145bd332833491804`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/User/docs/wiki/argomenti/storie-aperte-0001-0275.md`.


<a id="0262-auth-password-widgets-view-not-found-5a8bd5fa59"></a>

## [STORY] ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste

Fonte `stories/0262-auth-password-widgets-view-not-found.story.md` · stato review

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

Testo uguale o quasi a [STORY ForgotPasswordWidget e ResetPasswordWidget dichiaravano una vista che non esiste](#0199-auth-password-widgets-view-not-found-b26831ebb7). Originale: `git cat-file -p e39e74a50f872c64b8fd38566ef464c469c34a4a`.


<a id="0268-issue-110-account-access-enforcement-c9b7d37040"></a>

## Issue #110 — enforcement accesso account

Fonte `stories/0268-issue-110-account-access-enforcement.story.md` · stato review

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

#### Scope

Nel modulo User, `BaseUser::canAccessPanel()` rifiuta l'accesso a un account
disattivato (`is_active = false`) prima della verifica del pannello. Una data
`password_expires_at` già scaduta continua a rifiutare l'accesso; la durata
della validità della password non viene decisa da questa issue e resta una
decisione di policy da formalizzare.

`BaseUserPolicy` mantiene come ruoli amministrativi del modello solo `admin` e
`user::admin`. Il riferimento stale `restaurant::admin` è stato rimosso dai
test User; non è una responsabilità del core User.

#### Verifica

- Test mirati in `tests/Unit/SecurityCriticalPathsTest.php` coprono account
  disattivato e password scaduta.
- I test di policy verificano che i ruoli non amministrativi non possano
  amministrare altri utenti.

#### Blocco residuo

Non è stata inventata una durata per la scadenza password. Serve una decisione
del titolare del requisito prima di cambiare `PasswordData` o i flussi che
valorizzano `password_expires_at`.


<a id="0269-oauth-access-token-permission-self-heal-acd270e2c2"></a>

## Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500

Fonte `stories/0269-oauth-access-token-permission-self-heal.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0201-oauth-access-token-permission-self-heal-permissiondoesnotexist-deve-piu-produrre-bd78802e3d), [Permission self-heal: PermissionDoesNotExist non deve piu' produrre 500](#0218-oauth-access-token-permission-self-heal-21-19127b161f). Originale: `git cat-file -p 5ff08ae363543800b1cea2617bb1ee5b7aef9a94`.

Righe presenti solo qui:


**Follow-up non risolti in questo task (fuori scope, flaggati)**

   `Modules/User/docs/stories/0264-cache-store-env-var-test-infra.story.md`.


<a id="0270-phpstan-merge-bootstrap-b251237e8e"></a>

## User: PHP merge-marker bootstrap

Fonte `stories/0270-phpstan-merge-bootstrap.story.md` · stato in_progress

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

Testo uguale o quasi a [User: PHP merge-marker bootstrap](#0235-phpstan-merge-bootstrap-80ee5a4ea1). Originale: `git cat-file -p 566a7539c20c7b7082cbf27cb54ad777606e8090`.

Righe presenti solo qui:


**GateGuard (first touch)**

   - `docs-merge-conflict-markers-cleanup.story.md` — solo `docs/`, già done
   - `user-nested-conflict-marker-cleanup.story.md` — cleanup nested docs/markers legacy
3. **Perché nuovo file:** nome canonico richiesto dal task multi-agente (`phpstan-merge-bootstrap.story.md`) con claim table su **tutti** i PHP User attuali (~150); le story precedenti coprono sottoinsiemi chiusi/storici e non fungono da lock di questa lane.
4. **Istruzione utente (verbatim):** «Story (no date in name): laravel/Modules/User/docs/stories/0270-phpstan-merge-bootstrap.story.md with claim table and progress.»


<a id="0271-phpstan-zero-errors-user-d3afb44dfa"></a>

## Story: PHPStan zero errori: modulo User

Fonte `stories/0271-phpstan-zero-errors-user.story.md` · stato in-progress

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

Testo uguale o quasi a [Story: PHPStan zero errori: modulo User](#0196-phpstan-zero-errors-user-bb91ddd0cf). Originale: `git cat-file -p 9a8bdfab83c1a256589d78ec3dd15f5e6bfb11b7`.


<a id="0272-user-hash-password-solo-nelle-actions-761e420b93"></a>

## Password hashate solo in un'Action

Fonte `stories/0272-user-hash-password-solo-nelle-actions.story.md` · stato ready-for-dev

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

Testo uguale o quasi a [Password hashate solo in un'Action](#0190-user-hash-password-solo-nelle-actions-638e0b48f0). Originale: `git cat-file -p 66b58c6371d7c3aa4bc0b6301d439b40659096d3`.


<a id="0273-user-quality-gate-dd42e6bdeb"></a>

## Story: Quality-gate closure — Modules/User (2026-09-04)

Fonte `stories/0273-user-quality-gate.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml

~~~

</details>

Testo uguale o quasi a [Story: Quality-gate closure — Modules/User (2026-09-04)](#0204-user-quality-gate-c950bc92e7). Originale: `git cat-file -p 0cda15a644fb74d006121e86b9fcfcd55a6932e0`.

Righe presenti solo qui:


**Coordinamento**

  canone in [docs-merge-conflict-markers-cleanup.story.md](storie-concluse-2.md#docs-merge-conflict-markers-cleanup-afb3d77fea)


<a id="0274-user-stringhe-ui-tradotte-a880ff05c6"></a>

## Stringhe UI del Filament User tradotte

Fonte `stories/0274-user-stringhe-ui-tradotte.story.md` · stato ready-for-dev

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

Testo uguale o quasi a [Stringhe UI del Filament User tradotte](#0192-user-stringhe-ui-tradotte-efd17cd8b5). Originale: `git cat-file -p 8e1f2755c76b558bfe9e72e4cfd37280d0ae1198`.


<a id="0275-user-tenant-fillable-cast-e-colonne-cd00f772ce"></a>

## Tenant User: fillable, cast e colonne allineati alla migration

Fonte `stories/0275-user-tenant-fillable-cast-e-colonne.story.md` · stato ready-for-dev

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

Testo uguale o quasi a [Tenant User: fillable, cast e colonne allineati alla migration](#0193-user-tenant-fillable-cast-e-colonne-e942837f27). Originale: `git cat-file -p 2a5a640fd53f898a4609a8eda347fd1389907449`.

Righe presenti solo qui:


**Lavoro**

4. `tests/Unit/Models/TenantTest.php:237-253`: passare array a `settings` (nessun `json_encode`), togliere il commento obsoleto alle righe 239-240 e l'import `Safe\json_encode` (riga 13). Rischio: aggiungere il cast senza questa modifica fa codificare due volte la stringa e `whereJsonContains('settings->theme', ...)` non trova nulla. Il file e' anche nella story `user-test-senza-refresh-database.story.md`: questa viene prima.
