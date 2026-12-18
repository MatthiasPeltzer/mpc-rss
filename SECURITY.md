# Security Policy for MPC RSS

## Supported versions

Only the latest stable release of `mpc/mpc-rss` receives security fixes.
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
