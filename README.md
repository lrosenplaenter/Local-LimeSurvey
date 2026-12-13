# Local-LimeSurvey

**Local-LimeSurvey** is a modified, offline-capable fork of
[LimeSurvey](https://limesurvey.org/) (upstream **version 7.9.0**, DB version 718,
by the [LimeSurvey Project Team](https://community.limesurvey.org/)) prepared for
embedding into the [SurveyStation](https://github.com/lrosenplaenter/SurveyStation)
desktop application.

> **License:** This project is licensed under **GPL-2.0-or-later**, the same license
> as upstream LimeSurvey. It is a *modified version* of LimeSurvey and therefore keeps
> the upstream copyright notices and license obligations. See [`LICENSE`](LICENSE) and
> the per-file copyright headers. A summary of the modifications is in
> [`OFFLINE-MODS.md`](OFFLINE-MODS.md).

## Purpose

SurveyStation ships a fully **local, private and offline** survey platform in a single
desktop app: portable PHP, portable MariaDB and this LimeSurvey build run on
`127.0.0.1` only. To make that work, everything that needs an internet connection or
outbound e-mail has been disabled (see `OFFLINE-MODS.md`):

- ✉️ **Outbound e-mail** (SMTP) – blocked at the mailer level
- 🔔 **User registration / token / password-reset e-mails** – disabled
- ⬆️ **Automatic update checks** – disabled
- 🌐 **Remote links & plugin downloads** – disabled (plugin whitelist enforced)

All other LimeSurvey features (surveys, analysis, export, themes, editors) work
unchanged. Backend, controller, config, and plugin restrictions (13 PHP files) are
gated by the `offlineLocalMode` config flag, while the affected admin/login/token
UI views and the `FailedEmail` resend action (22 PHP files) are commented out
directly in the source with `OFFLINE-APP-MOD` comments.

## Repository layout (what ships, what doesn't)

This repository is **not** a development checkout of LimeSurvey. It is a
**runtime-ready distribution**:

- Runtime dependencies are **vendored in the repo** so no `composer install` /
  `npm install` is needed:
  - `vendor/` (PHP, runtime packages only)
  - `node_modules/` (curated frontend dist slices LimeSurvey serves directly)
  - `editor/build/` (pre-built React question editor)
  - `assets/packages/*/build*` (pre-built admin/sidepanel assets)
- Upstream CI, test suites, documentation and dev-only build tooling have been
  removed.
- `.github/workflows/release.yml` is the only workflow: on a version tag it assembles
  the clean out-of-the-box archive and publishes it as a GitHub release.

> There is intentionally **no** `composer.json`, root `package.json` or `phpunit.xml`
> in this fork.

## Releases & versioning

- While the project is under active development, work happens on the **`dev`**
  branch and releases are published as **SemVer prereleases** from tags, e.g.
  `v1.0.0-dev.4-ls7.9.0` (the `-ls…` suffix records the upstream LimeSurvey base).
- Tagging a `v*` tag triggers the release workflow, which publishes
  `local-limesurvey-<tag>.zip`.
- SurveyStation downloads a pinned release tag (see
  `SurveyStation/scripts/setup.js → LIMESURVEY_RELEASE_TAG`).
- A promotion to `main` / stable tags will happen once the app is considered done.

## Installation (manual, for testing)

```
1. Extract the release zip (or use this checkout) as your PHP document root.
2. Provide a MySQL/MariaDB on 127.0.0.1 and a writable tmp/ & upload/ directory.
3. Either run the web installer, or copy
   application/config/config-sample-mysql.php to application/config/config.php
   and run:
       php application/commands/console.php install <user> <pass> <fullname> <email>
4. Point a web server (or `php -S 127.0.0.1:8080`) at the document root.
```

In SurveyStation these steps are automated during the first-run setup wizard.

## Upstream

- Website: <https://www.limesurvey.org>
- Community / forum: <https://community.limesurvey.org>
- Upstream source: <https://github.com/LimeSurvey/LimeSurvey>
- Credits: see the per-file copyright headers throughout this code base
  (preserved from upstream LimeSurvey).

## Local modifications

Full, per-file list of the offline adaptations: see
[`OFFLINE-MODS.md`](OFFLINE-MODS.md). All 35 modified PHP files can be located in
the source via the `OFFLINE-APP-MOD` comment marker (26 files) and/or the
`offlineLocalMode` configuration gate (13 files, 9 of which do not carry an
`OFFLINE-APP-MOD` comment).
