# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0-alpha.2] - 2027-01-01

No functional changes since 2.0.0-alpha.1.

### Changed

- Update the copyright notice in the license file to © 2027.

## [2.0.0-alpha.1] - 2026-12-31

First test version with a Bootstrap 6 feed template. To stay on the Bootstrap 5
template, require `mpc/mpc-rss:^1.3`.

### Changed

- Limit version 1.x (Bootstrap 5 template) to security fixes until 6 months after the stable 2.0.0 release. Serious bugs in 1.x are still fixed until 2.0.0 is released.
- Update the default feed template for Bootstrap 6. Feed cards keep a responsive one-, two-, or three-column layout; filters, metadata, and pagination use the new spacing and foreground utilities.
- Switch the empty-feed and no-feeds-configured notices to Bootstrap 6 `theme-info` and `theme-warning` alerts. Feed fetching, grouping, and pagination behavior are unchanged.

### Upgrade

- The default template expects Bootstrap 6 styles from the site's frontend. Sites using Bootstrap 5 or a different frontend framework should keep a matching [custom feed template](Documentation/CustomTemplates.md#frontend-styles).

## [1.3.1] - 2026-12-13

### Fixed

- Test - handle the light-DOM record wizard


## [1.3.0] - 2026-11-28

### Changed

- **PHP 8.3–8.6 only:** `composer.json` requires `>=8.3 <8.7`; PHP 8.2 is no longer supported. CI quality matrix and functional jobs use 8.3–8.6; README requirements updated.

### Fixed

- Acceptance CI: Docker acceptance job runs on PHP 8.3 (aligned with the supported floor).

## [1.2.10] - 2026-11-18

### Changed

- CI: GitHub Actions jobs use Ubuntu 24.04 runners.

### Fixed
- Frontend plugin: load inline feed records by the localized content element uid (`_LOCALIZED_UID`) so translated feed URLs render on non-default languages.

## [1.2.9] - 2026-09-12

### Fixed
- RSS feed fetching with Guzzle 8: skip `stream` when `CURLOPT_RESOLVE` IP pinning is active so Guzzle uses the cURL handler instead of StreamHandler (which rejects `curl` options).

## [1.2.8] - 2026-09-12

### Changed
- Extension title set to **MPC RSS Feeds** in `composer.json` and `ext_emconf.php`.

## [1.2.7] - 2026-07-18

### Tests
- Align CI with mpc-vidply: Docker `runTests.sh` runner, Codeception backend acceptance smoke test, PHP/YAML/TypoScript linters, quality matrix (PHP × TYPO3 13/14), functional DB matrix, and acceptance Docker job.
- Acceptance: add extension test that the MPC RSS Feed plugin appears in the new content element wizard.

### Fixed
- Codeception acceptance: set `support_namespace: Support`, add Docker `--network-alias chrome`, and pass `TYPO3_PATH_*` to the acceptance PHP stack only (not the Codeception bootstrap container).
- Functional CI: require `typo3/testing-framework` ^9.3 for TYPO3 14; PostgreSQL CI uses `postgres` superuser; acceptance CI prefers Docker on GHA.
- Backend feed preview: read the content element record as a `Record` (TYPO3 14) or array (TYPO3 13.4), fixing a fatal on 13.4 and the PHPStan `toArray()` error.
- PHPStan: handle TYPO3 13/14 `GridColumnItem::getRecord()` return type.

## [1.2.6] - 2026-07-15

### Tests
- Functional TCA bootstrap and showitem integrity tests for the feed plugin and `tx_mpcrss_domain_model_feed`.

## [1.2.5] - 2026-07-06

### Fixed
- `warmCache()` no longer rejects cached feeds when the URL fails SSRF DNS validation; validation applies only on cache misses.
- Functional test database configuration and PHP 8.5 PHPUnit deprecation noise in CI.

### Changed
- Declare `extra.typo3/cms.Package.providesPackages` in `composer.json` for TYPO3 v14.3 metadata.
- Switch PHP-CS-Fixer ruleset from `@PER-CS1.0` to `@PER-CS1x0` and exclude `node_modules` / vendor paths from CS scans.
- PHPStan raised to level 8; baseline removed.
- Adopt TYPO3 coding standards via `typo3/coding-standards`.

## [1.2.4] - 2026-06-22

- Add Changelog

## [1.2.3] - 2026-06-21

### Fixed
- Extract images and links from namespaced feed elements.

### Tests
- Functional suite for the repository and update command.
- Coverage for bounded body reading, IP resolution and fetch orchestration.
- Coverage for `FeedController::listAction` with a frontend request.
- Coverage for pagination, grouping modes and the scheduler task.
- Coverage for the SSRF fetch loop and remaining controller branches.

## [1.2.2] - 2026-06-21

### Security
- Hardened RSS fetching: SSRF IP-pinning, CSP and an XML parse fix.

## [1.2.1] - 2026-06-13

### Changed
- Added `.editorconfig`.
- Normalized line endings to LF and added `.gitattributes`.

## [1.2.0] - 2026-06-11

### Security
- Hardened security, schema and accessibility.

## [1.1.11] - 2026-06-11

### Changed
- Removed deprecations.

## [1.0.10] - 2026-03-14

### Changed
- Modernized the codebase and added a backend preview.

### Security
- Security hardening.

## [1.0.9] - 2025-12-21

### Fixed
- TYPO3 14 TCA migrations and deprecation fixes.

### Removed
- Deprecated `ext_tables_static+adt.sql`.
- "Spiegel" from the description.

## [1.0.8] - 2025-12-21

### Fixed
- TYPO3 14 icon registry.

## [1.0.7] - 2025-12-13

### Changed
- Maintenance release (version bump only).

## [1.0.6] - 2025-12-07

### Fixed
- Removed TCA warnings.

## [1.0.5] - 2025-11-12

### Fixed
- composer: corrected the `typo3-ter/mpc-rss` `self.version`.

## [1.0.4] - 2025-11-12

### Added
- Packagist and TYPO3 TER distribution.

### Fixed
- Log feed-fetch failures and cache empty results.

## [1.0.3] - 2025-11-08

### Added
- Complete German translations.

## [1.0.2] - 2025-11-04

### Changed
- Maintenance release (version bump only).

## [1.0.1] - 2025-11-04

### Fixed
- `use` statements.

## [1.0.0] - 2025-11-03

### Added
- Initial release: RSS feed content element with automatic feed updates via a scheduler task, documentation, license and extension icon.

[1.3.1]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.3.0...v1.3.1
[1.3.0]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.10...v1.3.0
[1.2.10]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.9...v1.2.10
[1.2.9]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.8...v1.2.9
[1.2.8]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.7...v1.2.8
[1.2.7]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.6...v1.2.7
[1.2.6]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.5...v1.2.6
[1.2.5]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.4...v1.2.5
[1.2.4]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.3...v1.2.4
[1.2.3]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.2...v1.2.3
[1.2.2]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.1...v1.2.2
[1.2.1]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.2.0...v1.2.1
[1.2.0]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.1.11...v1.2.0
[1.1.11]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.10...v1.1.11
[1.0.10]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.9...v1.0.10
[1.0.9]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.8...v1.0.9
[1.0.8]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.7...v1.0.8
[1.0.7]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.6...v1.0.7
[1.0.6]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.5...v1.0.6
[1.0.5]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.4...v1.0.5
[1.0.4]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.3...v1.0.4
[1.0.3]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.2...v1.0.3
[1.0.2]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/MatthiasPeltzer/mpc-rss/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/MatthiasPeltzer/mpc-rss/releases/tag/v1.0.0
