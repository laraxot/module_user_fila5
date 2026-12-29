---
title: "User · Story concluse, parte 2"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, storie-concluse-2]
qmd: "User Story concluse, parte 2"
---

# User · Story concluse, parte 2

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [10.3: Ritiro auth Livewire HTTP (gemelli)](#10.3.retire-auth-livewire-twins-0c53c0a243) · `stories/10.3.retire-auth-livewire-twins.story.md` · stato done
- [3.11: Admin — verifica manuale email account (nessuna mail inviata)](#3.11.admin-manual-email-verification-ab4b7c0781) · `stories/3.11.admin-manual-email-verification.story.md` · stato done
- [9.4: Test Pest SuperAdmin widget](#9.4.super-admin-widget-tests-b91c3e3157) · `stories/9.4.super-admin-widget-tests.story.md` · stato done
- [phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE](#cache-store-env-var-test-infra-21-d6b3440489) · `stories/cache-store-env-var-test-infra-21.story.md` · stato done
- [phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE](#cache-store-env-var-test-infra-2ae2347eab) · `stories/cache-store-env-var-test-infra.story.md` · stato done
- [STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a](#dashboard-lang-collateral-damage-21-78325feb8a) · `stories/dashboard-lang-collateral-damage-21.story.md` · stato done
- [Story: audit indice documentazione (Modules/User/docs)](#docs-index-audit-ed8aa85399) · `stories/docs-index-audit.story.md` · stato done
- [User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice](#docs-merge-conflict-markers-cleanup-afb3d77fea) · `stories/docs-merge-conflict-markers-cleanup.story.md` · stato done
- [User: studio del modulo, ingressi docs e cause dei link rotti](#docs-user-studio-e-ingressi-c66f11688b) · `stories/docs-user-studio-e-ingressi.story.md` · stato done
- [Story: parita' Forms/Components ↔ Tables/Columns (User)](#form-column-parity-e54f42e82d) · `stories/form-column-parity.story.md` · stato done
- [Story — Disattivazione account (REQ-01)](#issue-110-disattivazione-account-af3b4b003d) · `stories/issue-110-disattivazione-account.story.md` · stato done
- [SuperAdminWidget: icone corona + fix bug reale @svg()](#superadmin-widget-crown-icons-21-35f1732c48) · `stories/superadmin-widget-crown-icons-21.story.md` · stato done
- [SuperAdminWidget: icone piu' adeguate](#superadmin-widget-icons-21-bfe372dd3c) · `stories/superadmin-widget-icons-21.story.md` · stato done
- [User: cartelle maiuscole in root modulo — Database/ e Application/ duplicati orfani](#uppercase-root-dirs-database-application-0f963d08cc) · `stories/uppercase-root-dirs-database-application.story.md` · stato done
- [User: chiusura modulo 2026-09-11](#user-module-closure-11-0d80821abd) · `stories/user-module-closure-11.story.md` · stato done
- [User: marker di conflitto annidati residui + disposizione .wip/.corrected](#user-nested-conflict-marker-cleanup-34df34e58d) · `stories/user-nested-conflict-marker-cleanup-.story.md` · stato done
- [User: marker di conflitto annidati residui + disposizione .wip/.corrected](#user-nested-conflict-marker-cleanup-22-f308026acf) · `stories/user-nested-conflict-marker-cleanup-22.story.md` · stato done
- [User: marker di conflitto annidati residui + disposizione .wip/.corrected](#user-nested-conflict-marker-cleanup-a3431d703b) · `stories/user-nested-conflict-marker-cleanup.story.md` · stato done
- [Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)](#xotbaseresourcetable-model-audit-batch-user-oauth-101216029d) · `stories/xotbaseresourcetable-model-audit-batch-user-oauth.story.md` · stato done
- [XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)](#xotbaseresourcetable-model-audit-passport-socialite-clusters-batch-58325c2937) · `stories/xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md` · stato done
- [XotBaseResourceTable: audit $model + verifica colonne (batch modulo User)](#xotbaseresourcetable-model-audit-user-module-batch-8fc0306f5c) · `stories/xotbaseresourcetable-model-audit-user-module-batch.story.md` · stato done

<a id="10.3.retire-auth-livewire-twins-0c53c0a243"></a>

## 10.3: Ritiro auth Livewire HTTP (gemelli)

Fonte `stories/10.3.retire-auth-livewire-twins.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: "10.3"
epic: 10
story: "3"
title: "Ritiro gemelli auth Http/Livewire"
slug: retire-auth-livewire-twins
status: done
scope: module:User
epic_title: 10 — Http/Livewire restante → widget

epic_title: 10: Http/Livewire restante → widget
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues/100
  discussions: https://github.com/laraxot/module_user_fila5/discussions/101
  issue_status: "aperto #100 — 2026-09-21"

  issue_status: "aperto #100: 2026-09-21"
related:
  - ../bmad/livewire-widget-prd.md
  - ../bmad/livewire-widget-tech-spec.md
  - ../bmad/livewire-inventory.md
~~~

</details>

Testo uguale o quasi a [10.3: Ritiro auth Livewire HTTP (gemelli)](storie-concluse-0173-0331.md#0184-retire-auth-livewire-twins-6dcc4e0849). Originale: `git cat-file -p f977e64fcfe47c63908d41ce29d16f887781a26e`.


<a id="3.11.admin-manual-email-verification-ab4b7c0781"></a>

## 3.11: Admin — verifica manuale email account (nessuna mail inviata)

Fonte `stories/3.11.admin-manual-email-verification.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: '3.11'
epic: 3
story: '11'
title: 'Admin: verifica manuale email account (nessuna mail inviata)'
slug: admin-manual-email-verification
status: done
scope: module:User
epic_title: 3 — Access Control & Security
created: 2026-09-17
updated: 2026-09-17
repository: "git@github.com:laraxot/module_user_fila5.git"
~~~

</details>

Testo uguale o quasi a [3.11: Admin — verifica manuale email account (nessuna mail inviata)](storie-concluse-0173-0331.md#0183-admin-manual-email-verification-11fcfe3745). Originale: `git cat-file -p f7a7f164e97208c0f662473cbd85da6f96b32aa5`.


<a id="9.4.super-admin-widget-tests-b91c3e3157"></a>

## 9.4: Test Pest SuperAdmin widget

Fonte `stories/9.4.super-admin-widget-tests.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: "9.4"
epic: 9
story: "4"
title: "Test Pest SuperAdmin widget"
slug: super-admin-widget-tests
status: done
scope: module:User
epic_title: 9 — SuperAdmin user-menu widget

epic_title: 9: SuperAdmin user-menu widget
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
  discussions: https://github.com/laraxot/module_user_fila5/discussions
  issue_status: "da aprire — gh non autenticato il 2026-09-21"

  issue_status: "da aprire: gh non autenticato il 2026-09-21"
related:
  - ../bmad/prd.md
  - ../bmad/ux-design.md
  - ./9.2.admin-panel-provider-hook.story.md
~~~

</details>

Testo uguale o quasi a [9.4: Test Pest SuperAdmin widget](storie-concluse-0173-0331.md#0185-super-admin-widget-tests-f5e8851b59). Originale: `git cat-file -p 4e607a1184525b49840263064960e67b3f72c833`.

Righe presenti solo qui:


**GitHub (tracciamento)**

```text
gh -R laraxot/module_user_fila5 issue create --title "9.4 Pest SuperAdminWidget" --body "Canon: laravel/Modules/User/docs/stories/9.4.super-admin-widget-tests.story.md"
```


<a id="cache-store-env-var-test-infra-21-d6b3440489"></a>

## phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE

Fonte `stories/cache-store-env-var-test-infra-21.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: cache-store-env-var-test-infra-2026-09-21
slug: cache-store-env-var-test-infra-2026-09-21
title: "phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE"
description: "Bug infrastruttura test: config/cache.php legge solo CACHE_STORE, non la var deprecata CACHE_DRIVER impostata in phpunit.xml/.env.testing. Ogni test che tocca la cache falliva su tabella `cache` assente."
document_type: story
category: bugfix
scope: test-infrastructure
status: done
version: "1.0"
language: it
ecosystem: laravel
priority: medium
created_at: 2026-09-21
updated_at: 2026-09-21
tags: [testing, cache, phpunit, spatie-permission, env]
related:
  - Modules/User/docs/stories/10.3.retire-auth-livewire-twins.story.md
  - Modules/User/docs/stories/dashboard-lang-collateral-damage-2026-09-21.story.md
github:
  repository: null
  issues: []
~~~

</details>

Testo uguale o quasi a [phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE](storie-concluse-0173-0331.md#0200-cache-store-env-var-test-infra-f934638abb). Originale: `git cat-file -p 5327e88f803281f3546ec304003116a7efe3e690`.


<a id="cache-store-env-var-test-infra-2ae2347eab"></a>

## phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE

Fonte `stories/cache-store-env-var-test-infra.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: cache-store-env-var-test-infra-2026-09-21
slug: cache-store-env-var-test-infra-2026-09-21
title: "phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE"
description: "Bug infrastruttura test: config/cache.php legge solo CACHE_STORE, non la var deprecata CACHE_DRIVER impostata in phpunit.xml/.env.testing. Ogni test che tocca la cache falliva su tabella `cache` assente."
document_type: story
category: bugfix
scope: test-infrastructure
status: done
version: "1.0"
language: it
ecosystem: laravel
priority: medium
created_at: 2026-09-21
updated_at: 2026-09-21
tags: [testing, cache, phpunit, spatie-permission, env]
related:
  - Modules/User/docs/stories/10.3.retire-auth-livewire-twins.story.md
  - Modules/User/docs/stories/dashboard-lang-collateral-damage-2026-09-21.story.md
github:
  repository: null
  issues: []
~~~

</details>

Testo uguale o quasi a [phpunit.xml: CACHE_DRIVER non ha effetto, serve CACHE_STORE](storie-concluse-0173-0331.md#0200-cache-store-env-var-test-infra-f934638abb). Originale: `git cat-file -p 5327e88f803281f3546ec304003116a7efe3e690`.


<a id="dashboard-lang-collateral-damage-21-78325feb8a"></a>

## STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a

Fonte `stories/dashboard-lang-collateral-damage-21.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-dashboard-lang-collateral-damage-2026-09-21
slug: dashboard-lang-collateral-damage-2026-09-21
title: "STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a"
description: "Modules/User/lang/it/.php (gruppo traduzione vuoto) senza return, troncato dal commit 0701a777a. require() ritorna int(1), array_replace_recursive() fatale in FileLoader::loadNamespaceOverrides(). Stesso commit ha troncato 323 file in 12+ moduli, 158 ancora rotti oggi."
document_type: story
category: bmad
scope: module:User
status: done
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: critical
created_at: '2026-09-21'
updated_at: '2026-09-21'
tags: [bmad, story, user, lang, filament, production-bug, collateral-damage, git-archaeology]
related:
  - ../../../laravel/Modules/User/lang/it/.php
  - ../../../laravel/Modules/User/lang/it/client.php
  - ../../../laravel/Modules/User/lang/it/login.php
  - ../../../laravel/Modules/User/lang/it/role.php
  - ../../../laravel/Modules/User/lang/it/view_user.php
  - ../../../laravel/Modules/User/resources/views/filament/widgets/auth/login.blade.php
  - ../../../laravel/Modules/User/resources/views/filament/pages/my-profile.blade.php
  - ../../../laravel/Modules/Xot/app/Actions/GetTransKeyAction.php
  - ../../../laravel/Modules/Lang/app/Actions/Filament/AutoLabelAction.php
  - 10.3.retire-auth-livewire-twins.story.md
github:
  repository: https://github.com/laraxot/module_user_fila5
  issues: https://github.com/laraxot/module_user_fila5/issues
~~~

</details>

Testo uguale o quasi a [STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a](storie-concluse-0173-0331.md#0214-dashboard-lang-collateral-damage-21-4f6088cbdc), [STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a](storie-concluse-0173-0331.md#0265-dashboard-lang-collateral-damage-21-e8cb5f7f9b). Originale: `git cat-file -p e6e60cc553560ac4530829b286a28eec8ee2967e`.


<a id="docs-index-audit-ed8aa85399"></a>

## Story: audit indice documentazione (Modules/User/docs)

Fonte `stories/docs-index-audit.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
status: done
scope: module:User
type: docs
updated: 2026-09-03
qmd: "user docs index audit duplicati storico"
~~~

</details>

Testo uguale o quasi a [Story: audit indice documentazione (Modules/User/docs)](storie-concluse-0173-0331.md#0176-docs-index-audit-1e87ac3761). Originale: `git cat-file -p 63536ecc5c3b7dd0a76e8f1de3ac359075e521e3`.


<a id="docs-merge-conflict-markers-cleanup-afb3d77fea"></a>

## User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice

Fonte `stories/docs-merge-conflict-markers-cleanup.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice"
type: story
module: User
epic: null
story_id: null
slug: docs-merge-conflict-markers-cleanup
status: done
cold_gate: null
created: '2026-09-22'
updated: '2026-11-23'
repository: "git@github.com:provtv/module_user_fila5.git"
github_issue: "https://github.com/provtv/module_user_fila5/issues/36"
github_discussion: "https://github.com/provtv/module_user_fila5/discussions/37"
estimated_effort: "2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/docs/"
~~~

</details>

<a id="docs-merge-conflict-markers-cleanup-afb3d77fea-coordinamento"></a>

Testo uguale o quasi a [User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice](storie-concluse-0173-0331.md#0186-docs-merge-conflict-markers-cleanup-0ce954fb44), [User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice](storie-concluse-0173-0331.md#0266-docs-merge-conflict-markers-cleanup-2f17f66b69). Originale: `git cat-file -p 3e97af4a6a689b02372ff3fae1f0e6cc94f1ac6a`.

Righe presenti solo qui:


**Classificazione e risoluzione**

- `docs/stories/user-passport-create-client-credentials-button.md`: lato

**Esclusioni deliberate**

- Un file (`docs/stories/uppercase-root-dirs-database-application.story.md`)


<a id="docs-user-studio-e-ingressi-c66f11688b"></a>

## User: studio del modulo, ingressi docs e cause dei link rotti

Fonte `stories/docs-user-studio-e-ingressi.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "User: studio del modulo, ingressi docs e cause dei link rotti"
type: story
status: done
created: 2026-10-14
updated: 2026-10-14
module: User
tags: [docs, organizzazione, user, link, bmad]
related: [bmad-output/stories/docs-organization/README.md, bmad-output/docs-architecture/module-theme-docs-contract.md, laravel/Modules/Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md]
qmd: "user docs studio ingressi 00-INDEX README link rotti cause campione duplicati archive generated index phpstan"
~~~

</details>

Testo uguale o quasi a [User: studio del modulo, ingressi docs e cause dei link rotti](storie-concluse-0173-0331.md#0189-docs-user-studio-e-ingressi-f0802eb2c8), [User: studio del modulo, ingressi docs e cause dei link rotti](storie-concluse-0173-0331.md#0267-docs-user-studio-e-ingressi-6f06b0bd76). Originale: `git cat-file -p 7bb3ed0868799fba4af3cb2b91ae2054453356c0`.


<a id="form-column-parity-e54f42e82d"></a>

## Story: parita' Forms/Components ↔ Tables/Columns (User)

Fonte `stories/form-column-parity.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
status: done
scope: module:User
type: architecture
updated: 2026-09-01
qmd: "user form column parity UserColumn SingleRoleSelectColumn"
~~~

</details>

Testo uguale o quasi a [Story: parita' Forms/Components ↔ Tables/Columns (User)](storie-concluse-0173-0331.md#0175-form-column-parity-93acf6266a). Originale: `git cat-file -p 7bce45a37c56c542c7ee4d84dc80006a2672a709`.


<a id="issue-110-disattivazione-account-af3b4b003d"></a>

## Story — Disattivazione account (REQ-01)

Fonte `stories/issue-110-disattivazione-account.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Issue #110 — Disattivazione account da parte del gestore"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/110"
status: "done"
date: 2026-12-11
~~~

</details>

Testo uguale o quasi a [Story — Disattivazione account (REQ-01)](storie-concluse-0173-0331.md#0230-issue-110-disattivazione-account-1c0b7e00b7). Originale: `git cat-file -p de437a4970bfaf1728d1832684e2d8bc619ca95a`.


<a id="superadmin-widget-crown-icons-21-35f1732c48"></a>

## SuperAdminWidget: icone corona + fix bug reale @svg()

Fonte `stories/superadmin-widget-crown-icons-21.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: superadmin-widget-crown-icons-2026-09-21
slug: superadmin-widget-crown-icons-2026-09-21
title: "SuperAdminWidget: icone corona custom + fix bug @svg() nome icona invalido"
description: "Icone stile hero (corona outline, animazione hover) al posto degli heroicon generici; trovato e corretto bug reale: @svg('modulo::svg.file') non e' sintassi valida blade-icons, causava SvgNotFound."
document_type: story
category: bugfix
scope: filament-widget
status: done
version: "1.0"
language: it
ecosystem: laravel
priority: medium
created_at: 2026-09-21
updated_at: 2026-09-21
tags: [filament, widget, icons, ux, super-admin, blade-icons]
related:
  - Modules/User/docs/stories/superadmin-widget-icons-2026-09-21.story.md
github:
  repository: null
  issues: []
~~~

</details>

Testo uguale o quasi a [SuperAdminWidget: icone corona + fix bug reale @svg()](storie-concluse-0173-0331.md#0221-superadmin-widget-crown-icons-21-6fe812320e). Originale: `git cat-file -p 805fc592fcfcb68420d214c2d10cb76cd9dc875a`.


<a id="superadmin-widget-icons-21-bfe372dd3c"></a>

## SuperAdminWidget: icone piu' adeguate

Fonte `stories/superadmin-widget-icons-21.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: superadmin-widget-icons-2026-09-21
slug: superadmin-widget-icons-2026-09-21
title: "SuperAdminWidget: icone piu' adeguate al posto di fas-chess-king ruotata"
description: "Richiesta utente: migliorare le 2 icone del widget toggle super-admin. Sessione concorrente sullo stesso file, 5 versioni intermedie, una rotta (heroicon-o-crown inesistente) corretta al volo."
document_type: story
category: enhancement
scope: filament-widget
status: done
version: "1.0"
language: it
ecosystem: laravel
priority: low
created_at: 2026-09-21
updated_at: 2026-09-21
tags: [filament, widget, icons, ux, super-admin]
related:
  - Modules/User/docs/stories/oauth-access-token-permission-self-heal-2026-09-21.story.md
  - Modules/User/docs/bmad/tech-spec-superadmin-widget.md
github:
  repository: null
  issues: []
~~~

</details>

Testo uguale o quasi a [SuperAdminWidget: icone piu' adeguate](storie-concluse-0173-0331.md#0222-superadmin-widget-icons-21-32eb811706). Originale: `git cat-file -p c3eb80ab0eca0dd7d71408bd50e9ae2ff1870b7b`.


<a id="uppercase-root-dirs-database-application-0f963d08cc"></a>

## User: cartelle maiuscole in root modulo — Database/ e Application/ duplicati orfani

Fonte `stories/uppercase-root-dirs-database-application.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "User: cartelle maiuscole in root modulo — Database/ e Application/ duplicati orfani"

title: "User: cartelle maiuscole in root modulo: Database/ e Application/ duplicati orfani"
type: story
module: User
epic: null
story_id: null
slug: uppercase-root-dirs-database-application
status: done
cold_gate: null
created: '2026-09-22'
updated: '2026-09-22'
repository: "git@github.com:provtv/module_user_fila5.git"
github_issue: null
github_discussion: null
estimated_effort: "30m"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/Database/"
  - "laravel/Modules/User/Application/"
~~~

</details>

Testo uguale o quasi a [User: cartelle maiuscole in root modulo — Database/ e Application/ duplicati orfani](storie-concluse-0173-0331.md#0187-uppercase-root-dirs-database-application-ba9bcc9ccf). Originale: `git cat-file -p 34b56ab48b7dc595a4e349dbca057fe7eda28566`.


<a id="user-module-closure-11-0d80821abd"></a>

## User: chiusura modulo 2026-09-11

Fonte `stories/user-module-closure-11.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "User: chiusura modulo 2026-09-11 — quality gate + sync git dopo saga XotBaseManageRelatedRecords"
type: story
module: User
epic: null
story_id: null
slug: user-module-closure-2026-09-11
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: null
github_discussion: null
estimated_effort: "1-2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/app/Filament/Resources/RoleResource/Pages/ManageRolePermissions.php"
  - "laravel/Modules/User/app/Filament/Resources/BaseProfileResource/Tables/BaseProfilesTable.php"
related:
  - "Modules/Xot/docs/stories/xotbasemanagerelatedrecords-convention-over-configuration.story.md"
~~~

</details>

Testo uguale o quasi a [User: chiusura modulo 2026-09-11](storie-concluse-0173-0331.md#0224-user-module-closure-11-35830cf1c5). Originale: `git cat-file -p afc54db5fa1b672091b9a302474d4908aa79ad9f`.


<a id="user-nested-conflict-marker-cleanup-34df34e58d"></a>

## User: marker di conflitto annidati residui + disposizione .wip/.corrected

Fonte `stories/user-nested-conflict-marker-cleanup-.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: user-nested-conflict-marker-cleanup-2026-09-22
slug: user-nested-conflict-marker-cleanup-2026-09-22
title: "User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected"
document_type: story
category: bugfix
scope: module:User
status: done
version: "1.0"
language: it
ecosystem: laravel
priority: high
created_at: 2026-09-22
updated_at: 2026-09-22
tags: [git, conflict-markers, daemon-corruption, filament, cleanup]
related:
  - Modules/User/docs/stories/12.5.filament-artifacts-cleanup.story.md
  - Modules/User/docs/stories/user-gap-analysis.story.md
github:
  repository: null
  issues: []
~~~

</details>

Testo uguale o quasi a [User: marker di conflitto annidati residui + disposizione .wip/.corrected](storie-concluse-0173-0331.md#0225-user-nested-conflict-marker-cleanup-3f2ffb1be8). Originale: `git cat-file -p b456dfd114c2412dc9fd72e193475115802e706a`.


<a id="user-nested-conflict-marker-cleanup-22-f308026acf"></a>

## User: marker di conflitto annidati residui + disposizione .wip/.corrected

Fonte `stories/user-nested-conflict-marker-cleanup-22.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: user-nested-conflict-marker-cleanup-2026-09-22
slug: user-nested-conflict-marker-cleanup-2026-09-22
title: "User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected"
document_type: story
category: bugfix
scope: module:User
status: done
version: "1.0"
language: it
ecosystem: laravel
priority: high
created_at: 2026-09-22
updated_at: 2026-09-22
tags: [git, conflict-markers, daemon-corruption, filament, cleanup]
related:
  - Modules/User/docs/stories/12.5.filament-artifacts-cleanup.story.md
  - Modules/User/docs/stories/user-gap-analysis-2026.story.md
github:
  repository: null
  issues: []
~~~

</details>

Testo uguale o quasi a [User: marker di conflitto annidati residui + disposizione .wip/.corrected](storie-concluse-0173-0331.md#0225-user-nested-conflict-marker-cleanup-3f2ffb1be8). Originale: `git cat-file -p d67bf6527c764746ad0f2577befaa2507321075c`.


<a id="user-nested-conflict-marker-cleanup-a3431d703b"></a>

## User: marker di conflitto annidati residui + disposizione .wip/.corrected

Fonte `stories/user-nested-conflict-marker-cleanup.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
id: user-nested-conflict-marker-cleanup-2026-09-22
slug: user-nested-conflict-marker-cleanup-2026-09-22
title: "User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected"
document_type: story
category: bugfix
scope: module:User
status: done
version: "1.0"
language: it
ecosystem: laravel
priority: high
created_at: 2026-09-22
updated_at: 2026-09-22
tags: [git, conflict-markers, daemon-corruption, filament, cleanup]
related:
  - Modules/User/docs/stories/12.5.filament-artifacts-cleanup.story.md
  - Modules/User/docs/stories/user-gap-analysis-2026.story.md
github:
  repository: null
  issues: []
~~~

</details>

Testo uguale o quasi a [User: marker di conflitto annidati residui + disposizione .wip/.corrected](storie-concluse-0173-0331.md#0225-user-nested-conflict-marker-cleanup-3f2ffb1be8), [User: marker di conflitto annidati residui + disposizione .wip/.corrected](storie-concluse-0173-0331.md#0203-user-nested-conflict-marker-cleanup-cf5f05ef19). Originale: `git cat-file -p 46169bae287170c6edeb88b02254b4260c8b58af`.


<a id="xotbaseresourcetable-model-audit-batch-user-oauth-101216029d"></a>

## Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)

Fonte `stories/xotbaseresourcetable-model-audit-batch-user-oauth.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)"
type: story
module: User
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-batch-user-oauth
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: "https://github.com/laraxot/module_user_fila5/issues/90"
github_discussion: null
estimated_effort: "2-3h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "app/Filament/Resources/ClientResource/Tables/OauthClientsTable.php"
  - "app/Filament/Resources/DeviceResource/Tables/DevicesTable.php"
  - "app/Filament/Resources/FeatureResource/Tables/FeaturesTable.php"
  - "app/Filament/Resources/OauthAccessTokenResource/Tables/OauthAccessTokensTable.php"
  - "app/Filament/Resources/OauthAuthCodeResource/Tables/OauthAuthCodesTable.php"
  - "app/Filament/Resources/OauthClientResource/Tables/ClientsTable.php"
  - "app/Filament/Resources/OauthClientResource/Tables/OauthClientsTable.php"
  - "app/Filament/Resources/OauthPersonalAccessClientResource/Tables/OauthPersonalAccessClientsTable.php"
  - "app/Filament/Resources/OauthRefreshTokenResource/Tables/OauthRefreshTokensTable.php"
  - "app/Filament/Resources/PasswordResetResource/Tables/PasswordResetsTable.php"
  - "app/Filament/Resources/PermissionResource/Tables/PermissionsTable.php"
  - "app/Filament/Resources/PersonalAccessTokenResource/Tables/OauthAccessTokensTable.php"
  - "app/Filament/Resources/PersonalAccessTokenResource/Tables/PersonalAccessTokensTable.php"
related:
  - "app/Filament/Resources/OauthClientResource.php"
  - "app/Filament/Resources/ClientResource.php"
  - "app/Models/Permission.php"
  - "app/Models/Device.php"
  - "database/migrations/2026_09_01_150112_create_permissions_table.php"
~~~

</details>

Testo uguale o quasi a [Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)](storie-concluse-0173-0331.md#0180-xotbaseresourcetable-model-audit-batch-user-oauth-712e6e1874). Originale: `git cat-file -p 167f2d47ebf695f2724c26086d2d25c19d43b67c`.


<a id="xotbaseresourcetable-model-audit-passport-socialite-clusters-batch-58325c2937"></a>

## XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)

Fonte `stories/xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)"
type: story
module: User
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-passport-socialite-clusters-batch
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: 92
github_discussion: null
estimated_effort: "2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Tables/OauthAccessTokensTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthAuthCodeResource/Tables/OauthAuthCodesTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthClientResource/Tables/OauthClientsTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthDeviceCodeResource/Tables/OauthDeviceCodesTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthPersonalAccessClientResource/Tables/OauthPersonalAccessClientsTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Passport/Resources/OauthRefreshTokenResource/Tables/OauthRefreshTokensTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Socialite/Resources/SocialiteUserResource/Tables/SocialiteUsersTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Socialite/Resources/SocialProviderResource/Tables/SocialProvidersTable.php"
  - "laravel/Modules/User/app/Filament/Clusters/Socialite/Resources/SsoProviderResource/Tables/SsoProvidersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/AuthenticationLogResource/Tables/AuthenticationLogsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/BaseProfileResource/Tables/BaseProfilesTable.php"
  - "laravel/Modules/User/app/Filament/Resources/BaseUserResource/Tables/BaseUsersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/ClientResource/Tables/ClientsTable.php"
related:
  - "docs/stories/xotbaseresourcetable-model-audit-batch-user-oauth.story.md"
  - "docs/stories/xotbaseresourcetable-model-audit-user-module-batch.story.md"
~~~

</details>

Testo uguale o quasi a [XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)](storie-concluse-0173-0331.md#0181-xotbaseresourcetable-model-audit-passport-socialite-clusters-batch-41f64f3225). Originale: `git cat-file -p 166c3c0bf20f74dbd006eaeeb1a4231fa0368a17`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/User/docs/wiki/argomenti/storie-concluse-2.md`.


<a id="xotbaseresourcetable-model-audit-user-module-batch-8fc0306f5c"></a>

## XotBaseResourceTable: audit $model + verifica colonne (batch modulo User)

Fonte `stories/xotbaseresourcetable-model-audit-user-module-batch.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "XotBaseResourceTable: audit \$model + verifica colonne (batch modulo User)"
type: story
module: User
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-user-module-batch
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: 91
github_discussion: null
estimated_effort: "2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "laravel/Modules/User/app/Filament/Resources/ProfileResource/Tables/ProfilesTable.php"
  - "laravel/Modules/User/app/Filament/Resources/RoleResource/Tables/RolesTable.php"
  - "laravel/Modules/User/app/Filament/Resources/SocialiteUserResource/Tables/SocialiteUsersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/SocialProviderResource/Tables/SocialProvidersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/SsoProviderResource/Tables/SsoProvidersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TeamInvitationResource/Tables/TeamInvitationsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TeamPermissionResource/Tables/TeamPermissionsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TeamResource/Tables/TeamsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TeamUserResource/Tables/TeamUsersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TenantResource/Tables/CustomersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TenantResource/Tables/TenantsTable.php"
  - "laravel/Modules/User/app/Filament/Resources/TenantUserResource/Tables/TenantUsersTable.php"
  - "laravel/Modules/User/app/Filament/Resources/UserResource/Tables/UsersTable.php"
related: []
~~~

</details>

Testo uguale o quasi a [XotBaseResourceTable: audit $model + verifica colonne (batch modulo User)](storie-concluse-0173-0331.md#0182-xotbaseresourcetable-model-audit-user-module-batch-30c54502e2). Originale: `git cat-file -p d8559974d8c45dbbdc16e219a8356b48b5eecaa7`.
