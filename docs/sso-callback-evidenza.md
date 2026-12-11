---
id: user-sso-callback-evidenza
title: "SSO — evidenza del ritorno e decisione SAML (REQ-03)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/122"
status: "evidence-draft"
date: 2026-12-11
---

# Ritorno da SSO — evidenza statica e prova end-to-end da registrare

## Evidenza nel codice (verificata 2026-12-11)

- **Partenza**: `GET /{lang}/auth/login/{provider}` (`Modules/User/routes/socialite.php`),
  provider vincolati a `google|microsoft|github|auth0`, nome `oauth.redirect`;
  `RedirectToProviderController` salva la lingua d'ingresso in sessione e chiama
  `Socialite::driver($provider)->redirect()`.
- **Ritorno**: pagina Folio+Volt nel tema attivo `Zero`,
  `Themes/Zero/resources/views/pages/auth/login/[provider]/callback.blade.php`:
  `name('oauth.callback')`, whitelist `google|microsoft|github|auth0`,
  `mount()` chiama `ProcessCallbackAction->execute($lang, $provider)` e reindirizza.
  Nessun `ProcessCallbackController` (la directory Socialite contiene solo
  `RedirectToProviderController.php`); la logica (`ProcessCallbackAction`) ha così la sua
  porta d'ingresso senza duplicare logiche nel tema.
- **Provider allineati** su tre punti: rotta (`google|microsoft|github|auth0`), config
  (`Modules/User/config/socialite.php:31`, `auth0` elencato) e whitelist della pagina.
- **Prove automatizzate scritte** (da lanciare in centrale):
  `OauthCallbackFolioPageTest` (Folio non controller; `route('oauth.callback')` risolve
  nelle lingue supportate; redirect 302 reale, mai 200 vuoto; lingua consumata
  dall'Action), `OauthLocalizedLoginFlowTest`, `OauthProviderNotConfiguredTest`.

## Prova end-to-end da eseguire e registrare (residuo esterno)

Con un tenant Microsoft Entra ID di prova (e, se possibile, Google):

1. Configurare il provider (client id/secret/redirect nel `services` del tenant di prova).
2. Da `GET /it/auth/login/microsoft` completare login/consenso e verificare l'atterraggio
   sul pannello con lingua d'ingresso preservata.
3. Registrare qui sotto: data, provider, tenant, esito, eventuali issue aperte.

| Data | Provider | Ambiente | Esito | Note |
|---|---|---|---|---|
| _da compilare_ | Microsoft Entra ID (tenant di prova) | _staging/locale_ | _da compilare_ | _primo giro end-to-end_ |

Finché questa riga non è compilata, REQ-03 resta «parziale, adeguabilità»: capacità
dimostrata nel codice, non ancora su un IdP reale.

## Decisione SAML

Nessun pacchetto SAML nel lock (`grep -i saml composer.json`: vuoto; i driver presenti
sono OAuth/OIDC via Socialite). Decisione: **SAML non implementato**; resta adeguabilità
su richiesta del gestore, da scrivere così in offerta. Se richiesta, è lavoro nuovo
(pacchetto + mapping attributi), non una configurazione.
