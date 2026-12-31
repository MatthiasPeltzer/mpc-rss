# Security Policy for MPC RSS

## Supported versions

| Version | Default template | Support |
|---------|------------------|---------|
| 2.x | Bootstrap 6 | Features, bug fixes, and security fixes |
| 1.x | Bootstrap 5 | Security fixes only, until 6 months after the stable 2.0.0 release |

Until stable 2.0.0 is released, 1.x also receives fixes for serious bugs, but no
new features. Alpha and beta versions of 2.0.0 are for testing and are not
recommended for production.

Fixes are published for the latest release of each supported version line only.
Support for further TYPO3 or PHP versions is added to 2.x only.

See the [extension releases](https://github.com/MatthiasPeltzer/mpc-rss/releases)
for available versions. TYPO3 compatibility is listed in the extension's
[requirements](README.md#requirements) and is separate from security support.

## Reporting a vulnerability

Use [GitHub private vulnerability reporting](https://github.com/MatthiasPeltzer/mpc-rss/security/advisories/new).
Do not post the report in a public issue or pull request.

Include the extension, TYPO3, and PHP versions, the affected feed configuration,
and steps to reproduce the issue in a test installation. If relevant, say
whether it occurs on page render or during a background update. Describe the
security impact and use a sample feed without credentials or private URLs.

## Scope

This policy covers how MPC RSS fetches, parses, caches, refreshes, and renders
RSS and Atom feeds. Report defects confined to a feed publisher's service to
that publisher. If the extension mishandles a feed URL or its content, report
it here.

## Coordinated disclosure

Keep the details private while the maintainers investigate and coordinate
disclosure with you.
