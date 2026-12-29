---
title: "User · Story aperte, parte 3"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, user, storie-aperte-3]
qmd: "User Story aperte, parte 3"
---

# User · Story aperte, parte 3

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Test User senza RefreshDatabase](#user-test-senza-refresh-database-d87b3c3b02) · `stories/user-test-senza-refresh-database.story.md` · stato ready-for-dev

<a id="user-test-senza-refresh-database-d87b3c3b02"></a>

## Test User senza RefreshDatabase

Fonte `stories/user-test-senza-refresh-database.story.md` · stato ready-for-dev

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

Testo uguale o quasi a [Test User senza RefreshDatabase](storie-aperte-0001-0275.md#0195-user-test-senza-refresh-database-19c359c0d4), [Test User senza RefreshDatabase](storie-aperte-2.md#0277-user-test-senza-refresh-database-b577a05d60). Originale: `git cat-file -p e9cd245881079a4c5e55b19d6892642c9427a7a8`.
