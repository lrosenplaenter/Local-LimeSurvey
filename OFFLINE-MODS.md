# Local-LimeSurvey – Offline Modifications

This document lists every deliberate modification made on top of upstream
[LimeSurvey 7.9.0](https://limesurvey.org/) (DB version 718) to create a
fully **offline-capable** distribution for the [SurveyStation](https://github.com/lrosenplaenter/SurveyStation)
desktop application.

The 35 modified PHP files use two complementary mechanisms:

- **Runtime config gate (`offlineLocalMode`, 13 files):** Backend mailer,
  controller, configuration, and update-plugin restrictions are gated behind
  `offlineLocalMode` (default `false` in `config-defaults.php`; set to `true`
  by `config-sample-mysql.php` and SurveyStation's generated `config.php`).
  Four of these files also carry `OFFLINE-APP-MOD` comments; the remaining
  nine reference `offlineLocalMode` directly.
- **Source-level UI/model comments (`OFFLINE-APP-MOD`, 22 files):** Affected
  admin/login/token/user-management UI views and the `FailedEmail` resend
  action are commented out directly in PHP with `OFFLINE-APP-MOD` markers, so
  those UI controls remain hidden even if `offlineLocalMode` is set to `false`.

## Feature Areas

### 1. Outbound E-mail is disabled
- **`application/core/LimeMailer.php`** – `sendMessage()`, `Send()` and `resend()`
  are short-circuited when `offlineLocalMode` is on. Any attempted send sets
  the error message *"Email was not sent because this feature is disabled in
  the local version."*
- **`application/controllers/FailedEmailController.php`** – failed-email
  resend blocked.
- **`application/models/FailedEmail.php`** – failed-email UI entry disabled.
- **`application/controllers/UserGroupController.php`** – e-mailing a user
  group blocked.
- **`application/views/admin/globalsettings/_email.php`** – SMTP test-mail UI removed.

### 2. User registration, invitations & token e-mails
- **`application/controllers/RegisterController.php`** – public self-registration (e-mail based) disabled.
- **`application/controllers/admin/Authentication.php`** – "forgot password" / reset e-mails disabled (local login only).
- **`application/controllers/admin/Tokens.php`** – token invitation/remind e-mails blocked.
- **`application/views/admin/token/invite.php`**, **`remind.php`**, **`massive_actions/_selector.php`**,
  **`application/views/surveyAdministration/partial/topbar_tokens/*`**,
  **`application/views/userManagement/massiveAction/_selector.php`** – related
  UI controls commented out.
- **`application/views/admin/authentication/*`** (5 files) – forgot-password
  links, forms and messages removed from the login screen.

### 3. User management
- **`application/controllers/UserManagementController.php`** – e-mail-based
  mass actions disabled.
- **`application/views/userGroup/mailUserGroup_view.php`** – user-group e-mail view disabled.
- **`application/views/userGroup/partial/topbarBtns_manageGroup/leftSideButtons.php`** – related toolbar buttons removed.

### 4. Automatic update checks disabled
- **`application/core/plugins/UpdateCheck/UpdateCheck.php`** – remote version check short-circuited.
- **`application/core/plugins/ComfortUpdateChecker/ComfortUpdateChecker.php`** – periodic remote check short-circuited.
- **`application/controllers/admin/Update.php`** – online update workflow blocked.
- **`application/views/admin/update/_update_notification.php`** – update banner removed.
- **`application/views/admin/super/_configuration_menu.php`** – Update/ComfortUpdate/Plugins menu entries removed.
- Both plugins are additionally listed in `corePluginBlacklist` of the offline `config.php`.

### 5. External links & remote plugin resources
- **`application/views/admin/super/_help_menu.php`**, **`help_button_dropup.php`**, **`footer.php`** –
  upstream help/footer links to limesurvey.org commented out (local documentation only).
- **`application/views/admin/pluginmanager/overview.php`**, **`partial/topbarBtns/leftSideButtons.php`** –
  remote plugin-scan and download buttons disabled; plugin whitelist enforced.

## Configuration Changes

### `application/config/config-defaults.php`
Adds the global feature gate:

```php
// OFFLINE-APP-MOD: Global feature gate for local offline app builds.
$config['offlineLocalMode'] = false;
```

### `application/config/config-sample-mysql.php`
Pre-configured for a local offline deployment (used as the base for the
`config.php` that SurveyStation generates at first run):

- `offlineLocalMode => true`
- `updatecheckperiod => 0`
- `usePluginWhitelist => true` + explicit `pluginWhitelist`
- `corePluginBlacklist => ['UpdateCheck', 'ComfortUpdateChecker']`
- DB connection fixed to `127.0.0.1`

## Repository Hygiene (no runtime behavior change)

- Removed upstream CI/workflows, test suites, docs and dev-only build files
  (PHPUnit/Selenium/ESLint/Storybook configurations, editor sources).
- Runtime dependencies are vendored directly in the repository
  (`vendor/`, curated `node_modules/` dist slices, `editor/build/`,
  `assets/packages/*/build*`), so the release is installable **without**
  `composer` or `npm`.
- `.github/workflows/release.yml` builds the out-of-the-box release archive
  from version tags (SemVer prereleases on the `dev` branch while the
  project is still under active development).

## Complete File List (35 modified files)

| File | Area | Mechanism |
|---|---|---|
| `application/config/config-defaults.php` | Feature gate | `offlineLocalMode` + `OFFLINE-APP-MOD` |
| `application/config/config-sample-mysql.php` | Offline config sample | `offlineLocalMode` + `OFFLINE-APP-MOD` |
| `application/core/LimeMailer.php` | E-mail | `offlineLocalMode` + `OFFLINE-APP-MOD` |
| `application/models/FailedEmail.php` | E-mail | `OFFLINE-APP-MOD` (commented out) |
| `application/controllers/FailedEmailController.php` | E-mail | `offlineLocalMode` + `OFFLINE-APP-MOD` |
| `application/controllers/RegisterController.php` | Registration | `offlineLocalMode` gate |
| `application/controllers/admin/Authentication.php` | Login / reset | `offlineLocalMode` gate |
| `application/controllers/admin/Tokens.php` | Token e-mails | `offlineLocalMode` gate |
| `application/controllers/admin/Update.php` | Updates | `offlineLocalMode` gate |
| `application/controllers/admin/globalsettings.php` | E-mail settings | `offlineLocalMode` gate |
| `application/controllers/UserGroupController.php` | User-group e-mails | `offlineLocalMode` gate |
| `application/controllers/UserManagementController.php` | User e-mail actions | `offlineLocalMode` gate |
| `application/core/plugins/UpdateCheck/UpdateCheck.php` | Update checks | `offlineLocalMode` gate |
| `application/core/plugins/ComfortUpdateChecker/ComfortUpdateChecker.php` | Update checks | `offlineLocalMode` gate |
| `application/views/admin/authentication/ajaxLogin.php` | Login UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/authentication/error.php` | Login UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/authentication/forgotpassword.php` | Login UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/authentication/login.php` | Login UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/authentication/message.php` | Login UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/globalsettings/_email.php` | Settings UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/pluginmanager/overview.php` | Plugin manager UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/pluginmanager/partial/topbarBtns/leftSideButtons.php` | Plugin manager UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/super/_configuration_menu.php` | Super-admin menu | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/super/_help_menu.php` | Help links | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/super/footer.php` | Footer links | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/super/help_button_dropup.php` | Help links | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/token/invite.php` | Token UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/token/massive_actions/_selector.php` | Token UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/token/remind.php` | Token UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/admin/update/_update_notification.php` | Update UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/surveyAdministration/partial/topbar_tokens/leftSideButtons.php` | Survey token UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/surveyAdministration/partial/topbar_tokens/tokensInvRemDropdownItems.php` | Survey token UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/userGroup/mailUserGroup_view.php` | User-group UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/userGroup/partial/topbarBtns_manageGroup/leftSideButtons.php` | User-group UI | `OFFLINE-APP-MOD` (commented out) |
| `application/views/userManagement/massiveAction/_selector.php` | User-management UI | `OFFLINE-APP-MOD` (commented out) |

> Note: This file is regenerated manually; the authoritative source of truth
> is the union of `git grep -l "OFFLINE-APP-MOD" -- "*.php"` (26 files) and
> `git grep -l "offlineLocalMode" -- "*.php"` (13 files, 4 overlapping = 35 files total).
