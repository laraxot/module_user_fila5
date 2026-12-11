---
title: "Issue #122 — Ritorno da SSO: pagina Folio nel tema attivo"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/122"
status: "in-progress"
date: 2026-12-11
---

# Story — Ritorno da SSO nel tema attivo (REQ-03)

## Contesto

REQ-03 chiede la capacità SSO concordata col gestore, dimostrabile almeno su un tenant di
prova. Misurato il 2026-12-02: partenza presente (`oauth.redirect`), ritorno assente —
nessuna pagina callback nel tema attivo (`Zero`), `ProcessCallbackAction` senza porta
d'ingresso, controller sostituito rientrato nel repo, provider `auth0` offerto in config
ma non ammesso dalla rotta.

## Decisione

- Il ritorno è una **pagina Folio+Volt** del tema attivo
  (`pages/auth/login/[provider]/callback.blade.php`), non una rotta a controller: la
  policy e la logica restano nel modulo User (`ProcessCallbackAction`), il tema fornisce
  solo l'ingresso HTTP (DCP-360; nessun `ProcessCallbackController`).
- Provider ammessi: `google|microsoft|github|auth0`, allineati in rotta, config
  socialite e whitelist della pagina (auth0 lasciato in offerta perché il driver
  `socialiteproviders/auth0` è nel `composer.json` del modulo).
- **SAML: nessuna integrazione** (nessun pacchetto nel lock). Resta adeguabilità su
  richiesta del gestore, dichiarato così in offerta — non raccontato come presente.

## Implementazione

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

## Verifica

- `php -l` sulla pagina callback (OK, eseguito).
- Integrazione centrale: lanciare i test Socialite del modulo User e registrare la prova
  end-to-end con un tenant Entra ID di prova secondo il runbook nel deliverable.
  Fino a quella prova l'issue non è chiudibile: REQ-03 resta «parziale, adeguabilità»,
  con base solida (partenza + ritorno + logica) ma senza dimostrazione su IdP reale.
