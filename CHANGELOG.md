# Changelog

All notable changes to `cwrphp` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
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
- Package renamed from Cwrphp to cwrphp: namespace `Cwrphp\` is now `Cwrphp\`, the HDR software
  package name is `CWRPHP`, and `CWRPHP_BIG_FIXTURES` is now `CWRPHP_BIG_FIXTURES`
- CWR 2.2 Revision 2 record layouts corrected against the specification; parser rewritten with
  strict and lenient modes
- Unset society and IPI fields are written blank; zero-filled lookups read as empty
- Errors raise `Cwrphp\Exception\*` exceptions instead of calling `die()`

[Unreleased]: https://github.com/seabass/cwrphp/commits/main
