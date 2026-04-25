# Security Policy

## Supported Versions

Security fixes are accepted for the latest tagged release of this Composer
wrapper and for the current development branch.

The native Morfx binary is released from
[oxhq/morfx](https://github.com/oxhq/morfx). This package downloads those
release assets and verifies them against `SHA256SUMS`.

## Reporting a Vulnerability

Please report security issues privately through GitHub Security Advisories on
this repository.

Do not open a public issue for vulnerabilities involving binary download,
checksum verification, archive extraction, command execution, or path handling.

Include:

- affected version or commit
- operating system and architecture
- reproduction steps
- impact assessment
- whether the issue is in this wrapper, the native Morfx binary, or both

We will acknowledge valid reports as quickly as possible and coordinate fixes
before public disclosure.

