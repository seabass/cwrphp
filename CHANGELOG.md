# Changelog

All notable changes to `cwrphp` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.3] - 2026-12-26

### Fixed
- `getFormattedTextHtml()` failed on every call (it used a function that does not exist); attribute values are
  now escaped with `htmlspecialchars()`

### Removed
- `AGR::setCopyrightNumber()` / `getCopyrightNumber()` (CWR 2.1 and 2.2): AGR has no Copyright Number field, and
  both methods always failed. The field belongs to NWR, which keeps them

### Security
- Flysystem: use league/flysystem 3.35.3 or later (CVE-2026-102601 affects every earlier release). The
  suggested and tested version is now ^3.35.3, which needs PHP 8.0.2+; on PHP 7.4 no Flysystem release is
  free of known advisories, so use `FlysystemStorage` on PHP 8

### Changed
- Continuous integration on PHP 7.4 to 8.5 with lowest and highest dependencies, ECS and PHPStan (level 2)
- Coding standard applied across the code base (docblock layout and spacing only)
- The legacy `tests/example.php` is now `tests/example-11-agreement.php`

## [0.1.2] - 2026-12-25

### Removed
- CISAC documents and CWR files with real registration data are no longer in the repository;
  `docs/README.md` indexes the documents. Tests that need real files are skipped without the
  maintainers' private fixtures (`tests/Unit/Support/Fixtures.php`)

## [0.1.1] - 2026-12-25

### Changed
- The Composer package contains only `src/`, `composer.json`, the README, changelog, contributing guide
  and license: docs, tests, generators and tool configs are excluded (download 23 MB -> 0.6 MB)

## [0.1.0] - 2026-12-25

### Added
- `Cwrphp\Storage\FlysystemStorage`: read, write, list and convert CWR and CRD files on any
  league/flysystem filesystem (^2.5 or ^3.0), with format detection by file name or content
- PHP 7.4 support (7.4 to 8.5)
- CWR 2.2 Revision 3 (CWR19-1070R3 draft) for files that declare revision 3:
  - HDR SenderIdentifier (`getSenderIdentifier()`, `setSenderIdentifier()`), with the sender type
    implied by the identifier
  - NWR/REV/ISW/EXC Revocation Indicator and Reason, Anomalous Work Indicator and Reason, AI Indicator
  - PWR Relinquishment Indicator
  - Mixed-case titles
  - Rev3 edits (NWR 29-33, PWR 20), removed edits skipped, NWR transaction edits 49-53 renumbered
    to 50-54
  - Lookup tables Revocation Reason, Anomalous Work Reason and AI Indicator; Transaction Status `DI`;
    Subject Codes `GW` and `EW`
- `Transmission::setFileRevision()` / `getFileRevision()`; `Edit::sinceRevision()` /
  `untilRevision()`; `SinceRevision` and `MixedCaseSinceRevision` field options
- CWR 2.1 Revision 8 model (`Cwrphp\Model\CWR21`), with the version chosen from the file extension
- CWR version converter between 2.1 and 2.2 for transmissions and files, with a report of dropped
  records and fields
- CRD 2.2 Revision 0 and CRD 3.0 Revisions 0–5: record models, fixed-length writer, version-aware
  parser, lookups and validation
- Declarative validation engine covering every CWR 2.2 Revision 2 edit (ER/GR/TR/RR/FR)
- Society profiles for receiver-specific rules (GEMA, The MLC)
- PHPUnit suite with fixtures and golden files
- Generators for the SenderID and SocietyCode lookup tables and the CRD record classes
- README, changelog, contributing guide and license file

### Changed
- Namespace `Cwrphp\Trait` renamed to `Cwrphp\Traits` (`trait` is a reserved word before PHP 8.0)
- Dependencies: brick/math, respect/validation and league/climate accept versions that run on
  PHP 7.4; symfony/polyfill-php80 added; unused brick/date-time and league/iso3166 removed
- CWR 2.2 Revision 2 record layouts corrected against the specification; parser rewritten with
  strict and lenient modes
- Unset society and IPI fields are written blank; zero-filled lookups read as empty
- Errors raise `Cwrphp\Exception\*` exceptions instead of calling `die()`

### Fixed
- Written files end every record with CR/LF on all platforms (Linux and macOS wrote LF only)
- Lookup table resolution is cached: parsing under `Bootstrap::init()` no longer stats the disk
  for every lookup field
- PHP 8.4+ deprecations: undeclared IPA property, implicitly nullable parameter

### Removed
- `lib/tis` (TIS generator script and source spreadsheets; the compiled `Tis.php` table stays)

[Unreleased]: https://github.com/seabass/cwrphp/compare/v0.1.3...HEAD
[0.1.3]: https://github.com/seabass/cwrphp/compare/v0.1.2...v0.1.3
[0.1.2]: https://github.com/seabass/cwrphp/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/seabass/cwrphp/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/seabass/cwrphp/releases/tag/v0.1.0
