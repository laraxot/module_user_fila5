---
created: 2026-11-30
title: "Indice operativo dei contratti — User"
type: index
module: User
status: active
updated: 2026-12-24
---

# Indice operativo dei contratti — User

Registro dei 78 contratti `type: contract` presenti in questa cartella (ADR 0012 di Xot). Ogni file ha le sei sezioni
canoniche (`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`) e il marker `action:`; la classe
implementatrice rimanda al file con `@contract docs/contracts/<file>.md`. Copertura = invarianti il cui group Pest
esiste davvero in `tests/` del modulo (conteggio del 2026-11-27). Comandi da `laravel/`; un gruppo = una promessa:
`vendor/bin/pest Modules/User/tests --group=<ID>`.

## Accesso social e provider OAuth

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| AnalyzeSocialiteEmailDomainAction | [analyze-socialite-email-domain-action.md](socialite.md#analyze-socialite-email-domain-action-0a04c33373) | `Modules\User\Actions\Socialite\AnalyzeSocialiteEmailDomainAction` | `SOCIALITE-DOMAIN-INV-1..3` | 0/3 | — |
| CreateSocialiteUserAction | [create-socialite-user-action.md](socialite.md#create-socialite-user-action-f857c606ea) | `Modules\User\Actions\Socialite\CreateSocialiteUserAction` | `SOCIALITE-CREATE-SU-INV-1..2` | 0/2 | — |
| GetDomainAllowListAction | [get-domain-allow-list-action.md](socialite.md#get-domain-allow-list-action-a8c8ce2c58) | `Modules\User\Actions\Socialite\GetDomainAllowListAction` | `SOCIALITE-ALLOW-INV-1..2` | 0/2 | — |
| GetGuardAction | [get-guard-action.md](socialite.md#get-guard-action-b1fccc12a8) | `Modules\User\Actions\Socialite\GetGuardAction` | `SOCIALITE-GUARD-INV-1` | 0/1 | — |
| GetLoginRedirectRouteAction | [get-login-redirect-route-action.md](socialite.md#get-login-redirect-route-action-ddea27bc96) | `Modules\User\Actions\Socialite\GetLoginRedirectRouteAction` | `SOCIALITE-LOGIN-ROUTE-INV-1` | 0/1 | — |
| GetMissingProviderSettingsAction | [get-missing-provider-settings-action.md](socialite-provider.md#get-missing-provider-settings-action-f15da1cbcb) | `Modules\User\Actions\Socialite\GetMissingProviderSettingsAction` | `SOCIALITE-MISSING-ENV-INV-1..2` | 0/2 | — |
| GetProviderButtonsAction | [get-provider-buttons-action.md](socialite-provider.md#get-provider-buttons-action-4b9018bbad) | `Modules\User\Actions\Socialite\GetProviderButtonsAction` | `SOCIALITE-BUTTONS-INV-1` | 0/1 | — |
| GetProviderRedirectUriAction | [get-provider-redirect-uri-action.md](socialite-provider.md#get-provider-redirect-uri-action-8a6b90cd26) | `Modules\User\Actions\Socialite\GetProviderRedirectUriAction` | `SOCIALITE-REDIRECT-URI-INV-1..2` | 0/2 | — |
| GetProviderScopesAction | [get-provider-scopes-action.md](socialite-provider.md#get-provider-scopes-action-0b135dc367) | `Modules\User\Actions\Socialite\GetProviderScopesAction` | `SOCIALITE-SCOPES-INV-1..2` | 0/2 | — |
| GetProviderSetupGuideAction | [get-provider-setup-guide-action.md](socialite-provider.md#get-provider-setup-guide-action-1bcc5b2e6c) | `Modules\User\Actions\Socialite\GetProviderSetupGuideAction` | `SOCIALITE-SETUP-GUIDE-INV-1..3` | 0/3 | — |
| GetUserModelAttributesFromSocialiteAction | [get-user-model-attributes-from-socialite-action.md](socialite-provider.md#get-user-model-attributes-from-socialite-action-a6b7cac5a1) | `Modules\User\Actions\Socialite\GetUserModelAttributesFromSocialiteAction` | `SOCIALITE-USER-ATTR-INV-1..4` | 0/4 | — |
| IsProviderConfiguredAction | [is-provider-configured-action.md](socialite-provider.md#is-provider-configured-action-c4ff050074) | `Modules\User\Actions\Socialite\IsProviderConfiguredAction` | `SOCIALITE-IS-CONFIGURED-INV-1` | 0/1 | — |
| IsRegistrationEnabledAction | [is-registration-enabled-action.md](socialite.md#is-registration-enabled-action-b5da1aaf18) | `Modules\User\Actions\Socialite\IsRegistrationEnabledAction` | `SOCIALITE-REG-ENABLED-INV-1` | 0/1 | — |
| IsUserAllowedAction | [is-user-allowed-action.md](socialite.md#is-user-allowed-action-60c6a610c4) | `Modules\User\Actions\Socialite\IsUserAllowedAction` | `SOCIALITE-ALLOWED-INV-1..3` | 1/3 | vendor/bin/pest Modules/User/tests --group=SOCIALITE-ALLOWED-INV-1 |
| LoginUserAction | [login-user-action.md](socialite.md#login-user-action-24f0546781) | `Modules\User\Actions\Socialite\LoginUserAction` | `SOCIALITE-LOGIN-INV-1..4` | 3/4 | vendor/bin/pest Modules/User/tests --group=SOCIALITE-LOGIN-INV-1 |
| LogoutUserAction | [logout-user-action.md](socialite.md#logout-user-action-2a9d575884) | `Modules\User\Actions\Socialite\LogoutUserAction` | `SOCIALITE-LOGOUT-INV-1..3` | 0/3 | — |
| ProcessCallbackAction | [process-callback-action.md](socialite.md#process-callback-action-81aabd65af) | `Modules\User\Actions\Socialite\ProcessCallbackAction` | `USER-SOCIAL-CALLBACK-INV-1..7` | 2/7 | vendor/bin/pest Modules/User/tests --group=USER-SOCIAL-CALLBACK-INV-1 |
| RedirectToLoginAction | [redirect-to-login-action.md](socialite.md#redirect-to-login-action-dfe11b4757) | `Modules\User\Actions\Socialite\RedirectToLoginAction` | `SOCIALITE-REDIRECT-LOGIN-INV-1..3` | 0/3 | — |
| RegisterOauthUserAction | [register-oauth-user-action.md](socialite.md#register-oauth-user-action-48d7926240) | `Modules\User\Actions\Socialite\RegisterOauthUserAction` | `SOCIALITE-REGISTER-OAUTH-INV-1..3` | 2/3 | vendor/bin/pest Modules/User/tests --group=SOCIALITE-REGISTER-OAUTH-INV-1 |
| RegisterSocialiteUserAction | [register-socialite-user-action.md](socialite.md#register-socialite-user-action-e23824f3dc) | `Modules\User\Actions\Socialite\RegisterSocialiteUserAction` | `SOCIALITE-REGISTER-SU-INV-1..3` | 0/3 | — |
| GetUserNameFieldsFromSocialiteAction | [get-user-name-fields-from-socialite-action.md](socialite-provider.md#get-user-name-fields-from-socialite-action-1a7bb81d09) | `Modules\User\Actions\Socialite\GetUserNameFieldsFromSocialiteAction` | `SOCIALITE-NAME-FIELDS-INV-1..3` | 0/3 | — |
| RetrieveOauthUserAction | [retrieve-oauth-user-action.md](socialite.md#retrieve-oauth-user-action-58d3c18b4b) | `Modules\User\Actions\Socialite\RetrieveOauthUserAction` | `SOCIALITE-RETRIEVE-OAUTH-INV-1..2` | 0/2 | — |
| RetrieveSocialiteUserAction | [retrieve-socialite-user-action.md](socialite.md#retrieve-socialite-user-action-fc32c33b19) | `Modules\User\Actions\Socialite\RetrieveSocialiteUserAction` | `SOCIALITE-RETRIEVE-SU-INV-1..3` | 0/3 | — |
| SetDefaultRolesBySocialiteUserAction | [set-default-roles-by-socialite-user-action.md](socialite.md#set-default-roles-by-socialite-user-action-c6b5420e48) | `Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction` | `SOCIALITE-DEFAULT-ROLES-INV-1..3` | 2/3 | vendor/bin/pest Modules/User/tests --group=SOCIALITE-DEFAULT-ROLES-INV-1 |
| CreateUserAction | [socialite-create-user-action.md](socialite.md#socialite-create-user-action-d045b51a38) | `Modules\User\Actions\Socialite\CreateUserAction` | `SOCIALITE-CREATE-USER-INV-1..3` | 0/3 | — |
| ValidateProviderAction | [validate-provider-action.md](socialite.md#validate-provider-action-1814114c8b) | `Modules\User\Actions\Socialite\ValidateProviderAction` | `SOCIALITE-VALIDATE-PROVIDER-INV-1..2` | 0/2 | — |

## Registro attività

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| AuthenticationLogQueryAction | [authentication-log-query-action.md](registro-accessi.md#authentication-log-query-action-23fb9b7331) | `Modules\User\Actions\Activity\AuthenticationLogQueryAction` | `AUTH-LOG-QUERY-INV-1..2` | 0/2 | — |
| LogRegistrationAction | [log-registration-action.md](operazioni-generali.md#log-registration-action-4b88910a36) | `Modules\User\Actions\Activity\LogRegistrationAction` | `LOG-REG-INV-1..2` | 0/2 | — |

## Autenticazione e identità

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| BuildActiveUserProviderAction | [build-active-user-provider-action.md](auth.md#build-active-user-provider-action-9352f3d836) | `Modules\User\Actions\Auth\BuildActiveUserProviderAction` | `USER-PROVIDER-INV-1..4` | 4/4 | vendor/bin/pest Modules/User/tests --group=USER-PROVIDER-INV-1 |
| BuildApiLoginLimitAction | [build-api-login-limit-action.md](auth.md#build-api-login-limit-action-b75ac45209) | `Modules\User\Actions\Auth\BuildApiLoginLimitAction` | `API-LOGIN-LIMIT-INV-1..3` | 0/3 | — |
| BuildPasswordResetUrlAction | [build-password-reset-url-action.md](auth.md#build-password-reset-url-action-d24d03fc0b) | `Modules\User\Actions\Auth\BuildPasswordResetUrlAction` | `PWD-URL-INV-1..4` | 0/4 | — |
| ConsumeAuthSubmissionSlotAction | [consume-auth-submission-slot-action.md](auth.md#consume-auth-submission-slot-action-25612812a0) | `Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction` | `USER-AUTH-THROTTLE-INV-1..4` | 4/4 | vendor/bin/pest Modules/User/tests --group=USER-AUTH-THROTTLE-INV-1 |
| EnsureResetPasswordMailTemplateAction | [ensure-reset-password-mail-template-action.md](auth.md#ensure-reset-password-mail-template-action-2d7fd8b23c) | `Modules\User\Actions\Auth\EnsureResetPasswordMailTemplateAction` | `MAIL-TPL-INV-1..4` | 0/4 | — |
| GetPostLoginUrlAction | [get-post-login-url-action.md](auth.md#get-post-login-url-action-62b1f30bc8) | `Modules\User\Actions\Auth\GetPostLoginUrlAction` | `POST-LOGIN-INV-1..2` | 0/2 | — |
| HasVerifiedIdentityAction | [has-verified-identity-action.md](auth.md#has-verified-identity-action-4877bc985f) | `Modules\User\Actions\Auth\HasVerifiedIdentityAction` | `USER-VERIFIED-INV-1..5` | 3/5 | vendor/bin/pest Modules/User/tests --group=USER-VERIFIED-INV-1 |
| RecordAuthenticationLogAction | [record-authentication-log-action.md](registro-accessi.md#record-authentication-log-action-9a73526bcf) | `Modules\User\Actions\Auth\RecordAuthenticationLogAction` | `USER-AUTHLOG-INV-1..4` | 2/4 | vendor/bin/pest Modules/User/tests --group=USER-AUTHLOG-INV-1 |
| RememberLoginReturnUrlAction | [remember-login-return-url-action.md](auth.md#remember-login-return-url-action-fd10e731a0) | `Modules\User\Actions\Auth\RememberLoginReturnUrlAction` | `REMEMBER-RET-INV-1..4` | 0/4 | — |
| ResendEmailVerificationAction | [resend-email-verification-action.md](auth.md#resend-email-verification-action-2792566df9) | `Modules\User\Actions\Auth\ResendEmailVerificationAction` | `RESEND-VERIFY-INV-1..2` | 0/2 | — |
| GetNotifiableEmailAction | [get-notifiable-email-action.md](auth.md#get-notifiable-email-action-eb511f5f71) | `Modules\User\Actions\Auth\GetNotifiableEmailAction` | `RESOLVE-EMAIL-INV-1..3` | 0/3 | — |
| RevokeUserAccessAction | [revoke-user-access-action.md](operazioni-generali.md#revoke-user-access-action-9757a5effe) | `Modules\User\Actions\Auth\RevokeUserAccessAction` | `USER-REVOKE-INV-1..4` | 3/4 | vendor/bin/pest Modules/User/tests --group=USER-REVOKE-INV-1 |
| StoreIntendedUrlAction | [store-intended-url-action.md](auth.md#store-intended-url-action-648e24cfa6) | `Modules\User\Actions\Auth\StoreIntendedUrlAction` | `STORE-INTENDED-INV-1..3` | 0/3 | — |
| UpsertUserFromDigitalIdentityAction | [upsert-user-from-digital-identity-action.md](auth.md#upsert-user-from-digital-identity-action-05057fb608) | `Modules\User\Actions\Auth\UpsertUserFromDigitalIdentityAction` | `USER-SPID-UPSERT-INV-1..6` | 5/6 | vendor/bin/pest Modules/User/tests --group=USER-SPID-UPSERT-INV-1 |

## Token e client Passport

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| CreateClientAction | [create-client-action.md](oauth-client-e-token.md#create-client-action-2a05e5a4e1) | `Modules\User\Actions\Passport\CreateClientAction` | `PASSPORT-CREATE-CLIENT-INV-1..3` | 0/3 | — |
| CreateGenericClientAction | [create-generic-client-action.md](oauth-client-e-token.md#create-generic-client-action-652f98dbf0) | `Modules\User\Actions\Passport\CreateGenericClientAction` | `PASSPORT-GENERIC-CLIENT-INV-1..2` | 0/2 | — |
| CreatePasswordClientAction | [create-password-client-action.md](oauth-client-e-token.md#create-password-client-action-99d91e655d) | `Modules\User\Actions\Passport\CreatePasswordClientAction` | `PASSPORT-PWD-CLIENT-INV-1..2` | 0/2 | — |
| CreatePersonalAccessClientAction | [create-personal-access-client-action.md](oauth-client-e-token.md#create-personal-access-client-action-b3b10e7b04) | `Modules\User\Actions\Passport\CreatePersonalAccessClientAction` | `PASSPORT-PAT-CLIENT-INV-1` | 0/1 | — |
| RegenerateClientSecretAction | [regenerate-client-secret-action.md](oauth-client-e-token.md#regenerate-client-secret-action-74945f076d) | `Modules\User\Actions\Passport\RegenerateClientSecretAction` | `PASSPORT-REGEN-SECRET-INV-1..2` | 0/2 | — |
| RevokeAllUserTokensAction | [revoke-all-user-tokens-action.md](oauth-client-e-token.md#revoke-all-user-tokens-action-a72b3d5bd5) | `Modules\User\Actions\Passport\RevokeAllUserTokensAction` | `PASSPORT-REVOKE-ALL-INV-1..2` | 2/2 | vendor/bin/pest Modules/User/tests --group=PASSPORT-REVOKE-ALL-INV-1 |
| RevokeClientAction | [revoke-client-action.md](oauth-client-e-token.md#revoke-client-action-4da1a3c705) | `Modules\User\Actions\Passport\RevokeClientAction` | `PASSPORT-REVOKE-CLIENT-INV-1..3` | 0/3 | — |
| RevokeRefreshTokenAction | [revoke-refresh-token-action.md](oauth-client-e-token.md#revoke-refresh-token-action-c7278c03a9) | `Modules\User\Actions\Passport\RevokeRefreshTokenAction` | `PASSPORT-REVOKE-REFRESH-INV-1..2` | 0/2 | — |
| RevokeTokenAction | [revoke-token-action.md](oauth-client-e-token.md#revoke-token-action-05430e0edc) | `Modules\User\Actions\Passport\RevokeTokenAction` | `PASSPORT-REVOKE-TOKEN-INV-1..3` | 0/3 | — |

## Azioni generali

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| CreateUserAction | [create-user-action.md](operazioni-generali.md#create-user-action-c7beb149dd) | `Modules\User\Actions\CreateUserAction` | `CREATE-USER-INV-1..3` | 0/3 | — |
| GetCurrentDeviceAction | [get-current-device-action.md](registro-accessi.md#get-current-device-action-bab42262ca) | `Modules\User\Actions\GetCurrentDeviceAction` | `DEVICE-INV-1..3` | 0/3 | — |
| GetPermissionModelAction | [get-permission-model-action.md](shield-configurazione.md#get-permission-model-action-7d0759f30d) | `Modules\User\Actions\GetPermissionModelAction` | `PERM-MODEL-INV-1..2` | 0/2 | — |

## Utenti

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| DeleteUserAction | [delete-user-action.md](user.md#delete-user-action-9cbc29bbf7) | `Modules\User\Actions\User\DeleteUserAction` | `DELETE-USER-INV-1..4` | 1/4 | vendor/bin/pest Modules/User/tests --group=DELETE-USER-INV-1 |
| GetNewPasswordAction | [get-new-password-action.md](user.md#get-new-password-action-5b4b5768be) | `Modules\User\Actions\User\GetNewPasswordAction` | `NEW-PWD-INV-1..3` | 0/3 | — |
| UpdateUserAction | [update-user-action.md](user.md#update-user-action-0ed07fee41) | `Modules\User\Actions\User\UpdateUserAction` | `UPDATE-USER-INV-1..4` | 0/4 | — |
| CreateUserAction | [user-create-user-action.md](user.md#user-create-user-action-8a0f95a4e7) | `Modules\User\Actions\User\CreateUserAction` | `USER-CREATE-INV-1..3` | 0/3 | — |

## Registro accessi

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|

## Login e statistiche

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| GetLoginHistoryAction | [get-login-history-action.md](registro-accessi.md#get-login-history-action-73eec656cf) | `Modules\User\Actions\Login\GetLoginHistoryAction` | `LOGIN-HIST-INV-1..4` | 0/4 | — |
| GetLoginStatsAction | [get-login-stats-action.md](registro-accessi.md#get-login-stats-action-c6cfe70845) | `Modules\User\Actions\Login\GetLoginStatsAction` | `LOGIN-STATS-INV-1..4` | 0/4 | — |
| RecordLoginPulseAction | [record-login-pulse-action.md](registro-accessi.md#record-login-pulse-action-6f7bf7f5f4) | `Modules\User\Actions\Login\RecordLoginPulseAction` | `PULSE-LOGIN-INV-1..2` | 0/2 | — |

## Team

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| GetUserTeamsOptionAction | [get-user-teams-option-action.md](operazioni-generali.md#get-user-teams-option-action-5fc432d563) | `Modules\User\Actions\Team\GetUserTeamsOptionAction` | `TEAMS-OPT-INV-1..3` | 0/3 | — |

## OTP

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| HashOtpValueAction | [hash-otp-value-action.md](otp.md#hash-otp-value-action-3d3df2e5d8) | `Modules\User\Actions\Otp\HashOtpValueAction` | `HASH-OTP-INV-1` | 0/1 | — |
| OtpHashNeedsRehashAction | [otp-hash-needs-rehash-action.md](otp.md#otp-hash-needs-rehash-action-9c410468b7) | `Modules\User\Actions\Otp\OtpHashNeedsRehashAction` | `OTP-REHASH-INV-1` | 0/1 | — |
| SendOtpByUserAction | [send-otp-by-user-action.md](otp.md#send-otp-by-user-action-1b7ca20d9e) | `Modules\User\Actions\Otp\SendOtpByUserAction` | `USER-OTP-SEND-INV-1..3` | 2/3 | vendor/bin/pest Modules/User/tests --group=USER-OTP-SEND-INV-1 |
| VerifyOtpHashAction | [verify-otp-hash-action.md](otp.md#verify-otp-hash-action-8adbffed7c) | `Modules\User\Actions\Otp\VerifyOtpHashAction` | `VERIFY-OTP-INV-1` | 0/1 | — |

## Notifiche

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| IsNotificationSchemaReadableAction | [is-notification-schema-readable-action.md](operazioni-generali.md#is-notification-schema-readable-action-dfc4dca4e6) | `Modules\User\Actions\Notification\IsNotificationSchemaReadableAction` | `NOTIF-SCHEMA-INV-1..2` | 0/2 | — |

## Database

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| IsUserDatabaseConfiguredAction | [is-user-database-configured-action.md](operazioni-generali.md#is-user-database-configured-action-60dcc201ac) | `Modules\User\Actions\Database\IsUserDatabaseConfiguredAction` | `USER-DB-CONFIGURED-INV-1..2` | 0/2 | — |

## Shield e permessi

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| GetExclusionsConfigurationAction | [get-exclusions-configuration-action.md](shield-configurazione.md#get-exclusions-configuration-action-2072d56eb2) | `Modules\User\Actions\Shield\GetExclusionsConfigurationAction` | `SHIELD-EXCL-INV-1..2` | 0/2 | — |
| GetFilamentUserConfigurationAction | [get-filament-user-configuration-action.md](shield-configurazione.md#get-filament-user-configuration-action-13b4aa7714) | `Modules\User\Actions\Shield\GetFilamentUserConfigurationAction` | `SHIELD-FILAMENT-USER-INV-1..2` | 0/2 | — |
| GetPermissionsConfigurationAction | [get-permissions-configuration-action.md](shield-configurazione.md#get-permissions-configuration-action-31d1d03443) | `Modules\User\Actions\Shield\GetPermissionsConfigurationAction` | `SHIELD-PERM-CFG-INV-1..2` | 0/2 | — |
| GetShieldAuthenticationConfigurationAction | [get-shield-authentication-configuration-action.md](shield-configurazione.md#get-shield-authentication-configuration-action-77f71e3070) | `Modules\User\Actions\Shield\GetShieldAuthenticationConfigurationAction` | `SHIELD-AUTH-CFG-INV-1..3` | 0/3 | — |
| GetShieldResourceConfigurationAction | [get-shield-resource-configuration-action.md](shield-configurazione.md#get-shield-resource-configuration-action-6d798e31bc) | `Modules\User\Actions\Shield\GetShieldResourceConfigurationAction` | `SHIELD-RES-CFG-INV-1..3` | 0/3 | — |
| GetSuperAdminConfigurationAction | [get-super-admin-configuration-action.md](shield-configurazione.md#get-super-admin-configuration-action-372d2f001a) | `Modules\User\Actions\Shield\GetSuperAdminConfigurationAction` | `SHIELD-SUPER-ADMIN-INV-1` | 0/1 | — |
| GetPermissionModelAction | [shield-get-permission-model-action.md](shield-configurazione.md#shield-get-permission-model-action-58dfbb2030) | `Modules\User\Actions\Shield\GetPermissionModelAction` | `SHIELD-PERM-MODEL-INV-1..2` | 0/2 | — |
| ShieldUtilsAction | [shield-utils-action.md](shield-configurazione.md#shield-utils-action-88eccac248) | `Modules\User\Actions\Shield\ShieldUtilsAction` | `SHIELD-UTILS-INV-1..3` | 0/3 | — |

## Note

- L'inventario machine-readable e' questa pagina; il formato e' descritto in [README.md](README.md) e il template in [_template.md](_template.md).
- `hasteamsandusercontract.md` e `teamcontract.md` sono `type: concept` (note sulle interfacce), non contratti di Action: non sono elencati qui.
- Le decisioni dietro i contratti stanno in [../adr/](../adr/index.md).
