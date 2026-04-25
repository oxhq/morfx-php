# Changelog

All notable changes to this package will be documented in this file.

## 0.1.0 - 2026-04-25

- Added the initial Composer wrapper for Morfx native `v0.4.0`.
- Added `vendor/bin/morfx` forwarding to the native binary.
- Added first-run platform asset download with `SHA256SUMS` verification.
- Added `MORFX_BINARY` and `MORFX_SKIP_DOWNLOAD` for locked-down environments.
- Added wrapper diagnostics through `wrapper:doctor`, `wrapper:install`,
  `wrapper:version`, and `wrapper:help`.

