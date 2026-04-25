# Contributing

Thanks for helping improve Morfx PHP.

This repository is a Composer distribution wrapper for the native Morfx binary.
It should stay small: do not port Morfx to PHP here, and do not add
Laravel-specific commands to this package.

## Development Setup

```bash
composer install
composer ci
```

The main binary entrypoint is `bin/morfx`. Wrapper code lives in `src/`, and
tests live in `tests/`.

## Change Guidelines

- Keep native Morfx behavior in `oxhq/morfx`.
- Keep this package focused on Composer install, binary resolution, verification,
  and argument forwarding.
- Verify release downloads against `SHA256SUMS`.
- Preserve `MORFX_BINARY` and `MORFX_SKIP_DOWNLOAD` behavior for offline and
  corporate CI environments.
- Keep native stdout clean; wrapper status messages during implicit installation
  must go to stderr.

## Verification

Run these before opening a pull request:

```bash
composer ci
php -l bin/morfx
```

For a consumer smoke test, install the package into a blank Composer project
through a path repository and run:

```bash
vendor/bin/morfx --version
```

## Pull Requests

Use focused pull requests with a clear explanation of the user-facing behavior,
verification commands, and any release or compatibility risks.

