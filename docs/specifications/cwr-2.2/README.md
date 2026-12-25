# CWR 2.2 in Cwrphp

`Model/CWR22` implements CWR 2.2 Revision 2 (CWR19-1070R1, 2022) and Revision 3
(CWR19-1070R3, 31/03/2026). One set of record classes serves every 2.2 revision: Rev3 only appends
fields and reinterprets the HDR sender fields, so the revision a file declares in HDR (positions
105-107) decides what is written and which edits apply.

Rev3 is published with **Status: Draft** by the Society-Publisher Forum Work Data Exchange WG. It is
the revision that CWR-JSON 1.0.x maps. Check that a recipient accepts revision 3 before sending it.

## Choosing the revision

``` php
$transmission->setFileRevision(3);  // this transmission only
$app->setConfig(['CWR_REVISION' => 3]); // default for transmissions built afterwards
```

A parsed file keeps the revision it declares. Files that declare revision 2 or lower, or leave the
field blank, are written exactly as before Rev3 support was added.

## Rev3 changes and where they live

| Change | Implementation |
|---|---|
| HDR Sender Type + Sender ID merged into an 11-character **SenderIdentifier** (positions 4-14): the IPI Name Number for publishers and writers, `SO000000` + society code for societies, the publisher's IPI or `AA000000` + society code for agencies | `HDR::getSenderIdentifier()`, `setSenderIdentifier()`; `getSenderType()`/`getSenderID()` return the implied type (SO, AA, or PB for an IPI) and ID; built transmissions derive the identifier from the sending entity |
| NWR/REV/ISW/EXC **Revocation Indicator** (261, B) and **Revocation Reason** (262, L) | `setRevocation()`, lookup `RevocationReason` (NE, NM, NC, AN) |
| NWR/REV/ISW/EXC **Anomalous Work Indicator** (265, B) and **Anomalous Work Reason** (266, L) | `setAnomalousWork()`, lookup `AnomalousWorkReason` (IPS, UNA) |
| NWR/REV/ISW/EXC **AI Indicator** (269, L) | `setAIIndicator()`, lookup `AIIndicator` (M, T, A) |
| PWR **Relinquishment Indicator** (113, B) | `PWR::setRelinquishmentIndicator()` |
| Upper and lower case allowed in titles | Work Title, ALT, EWT, VER, COM, REC (album, recording, version) and ORN (production, episode) titles keep the case entered in Rev3 files; older revisions are written in upper case |
| Multiple REC records per work | Already supported; no edit limited REC to one |
| Data type `S` (International Standard) | Same on-file format as the lookup fields it replaces; no change |
| Transaction Status `DI` (In Dispute), Subject Codes `GW`, `EW` | Lookup tables (CWR08-3615R2, 2026-06-17) |

The appended fields carry `SinceRevision => 3`: they are written only when the file declares
revision 3 or later, and read as empty from shorter lines. Converting a Rev3 transmission to CWR 2.1
reports every one of them that held a value as dropped.

## Edits

| Edit | Rev2 | Rev3 |
|---|---|---|
| HDR 2 (Sender Type values), HDR 12 (approved CWR participant) | applies | removed |
| HDR 4 / 7 / 8 | Sender ID in the Society Code / Sender ID tables | also checks the `SO000000nnn` / `AA000000nnn` forms and the Society Code Table for agencies |
| HDR 16 (revision number) | 0-2 | 0-3 |
| NWR 24, ALT 4, EWT 9, VER 9, COM 11, REC 15-17, ORN 11-12 (title character set) | applies | removed |
| NWR 29 | SACEM ISWC block (external) | Revocation Reason entered and valid |
| NWR 30 / 32 | — | Revocation / Anomalous work: submitter controls a publisher or writer (SPU or SWR) |
| NWR 31 / 33 | — | Anomalous Work Reason / AI Indicator valid |
| NWR transaction 49-53 (SGAE, ASCAP, SER) | 49-53 | renumbered 50-54 (MusicMark edit 48 moved to PWR rule 22) |
| OWT 12 (OWT must not follow an SWR) | applies | removed |
| PWR 20 (Relinquishment Indicator Y or N) | — | applies |

Edits marked with `sinceRevision(3)` apply only to files that declare revision 3 or later; edits
marked `untilRevision(2)` are skipped for those files and still apply when the revision is blank.

## Not implemented

- The SACEM-specific Rev3 relaxations (SPU 48: OPU name/type optional with the "unknown publisher"
  IPI; OWR 31: writer name/role optional with the "unknown writer" IPI) and the informational ARI 5
  note on subject code `EW`.
- Non-ASCII title characters from the ISO-8859 sets of the new CharacterSet table: titles keep their
  case in Rev3 files but are still transliterated to ASCII.
- EXC transactions in Rev3 may carry anonymised data and shares over 100%; the existing EXC
  bypass of mandatory-field edits is unchanged and share-total edits still apply.
