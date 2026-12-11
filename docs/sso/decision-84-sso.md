# SSO — decisione #84 (REQ-03): cosa c'e', cosa manca, cosa va deciso col gestore

Issue: module_quaeris_fila5#84. Owner: modulo User. Stato: **decision-needed**.

## Verificato in codice (2026-12-11)

Presente e funzionante staticamente:

- Socialite con provider Microsoft/Auth0, rotte `socialite.oauth.redirect`, provider
  `active => false` di default (`Modules/User/config/social-providers.php`).
- Tabella `sso_providers` con `type`, `entity_id`, `metadata_url`, `domain_whitelist`,
  `role_mapping`; segreto cifrato a riposo (cast `encrypted`).
- `domain_whitelist` **consumata**: `SsoProvider::isAllowedDomain()` (lista di domini o
  forma KeyValue dominio=>valore, confronto esatto case-insensitive) chiamata da
  `SetDefaultRolesBySocialiteUserAction` nel callback.
- `role_mapping` **consumata**: `SsoProvider::mapRoles()` + lettura in
  `SetDefaultRolesBySocialiteUserAction` per chiave dominio/`*`/`default` o come elenco
  di ruoli; confronto esatto, mai pattern simili. Se dominio ammesso ma non mappato,
  l'utente riceve il ruolo minimo configurato (`user.default_sso_role`), mai i ruoli di
  altri domini (#121).
- Test esistenti: `tests/Feature/Socialite/SsoProviderDomainAndRolesTest.php`,
  `tests/Feature/Actions/Socialite/SetDefaultRolesBySocialiteUserActionTest.php`;
  nuovi unit puri in `tests/Unit/Models/Issue84SsoProviderTest.php`.

## Mancante / da decidere (discussione #106)

1. **Claim di gruppo IdP**: oggi la mappa ruoli si applica per dominio email. Se il
   gestore usa Microsoft Entra ID con gruppi, serve leggere il claim (`groups`/`roles`)
   dall'utente Socialite — nome claim e formato da concordare, non da indovinare.
2. **Protocollo per gestore**: OIDC c'e' in teoria (Socialite Microsoft); va provato con
   un tenant di prova prima di dichiararlo. SAML: nessun pacchetto in composer — si
   aggiunge solo se un gestore lo richiede (clausola REQ-03 condizionata).
3. **Issuer/audience**: validazione dei claim standard OIDC (iss/aud/exp) da fissare col
   provider scelto; Socialite delega parte di questo, ma va dichiarato nel contratto.
4. **Binding a un solo gestore**: un utente SSO deve appartenere a un solo Customer
   (segregazione REQ-17) — regola da confermare e testare end-to-end.
5. **Composizione SSO + MFA**: se l'IdP del gestore impone già MFA, quella locale va
   saltata o cumulate? Decisione di policy, non di codice.

## Condizione di completamento

Per ciascun gestore pilota: protocollo concordato (#106), tenant di prova configurato,
login reale + assegnazione ruolo da `role_mapping` dimostrati, binding singolo gestore
verificato. In assenza, #84 resta decision-needed: la capacita' c'e', l'attivazione e'
per-gestore.
