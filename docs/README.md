# CWR reference documents

Reference material for the Common Works Registration (CWR) standard and its companion
standards, as published by CISAC and others. **Cwrphp targets CWR 2.2 Revision 2**
(`specifications/cwr-2.2/CWR19-1070R1_..._Rev2_2022-02-03_EN.pdf`).

CISAC document codes (e.g. `CWR19-1070R1`) are kept in file names so documents can be
matched against the CISAC members portal. Most CISAC originals live behind a login at
<https://members.cisac.org/CisacPortal/documentPack20.do?method=detail&id=16> (CWR Document Pack);
the copies here were obtained from CISAC directly or from public mirrors noted below.

## Layout

| Folder | Contents |
|---|---|
| `specifications/cwr-2.1/` | CWR 2.1 functional specifications: Rev7 (2013, CWR11-1991R1) and Rev8 (2019, CWR11-1991R4) |
| `specifications/cwr-2.2/` | CWR 2.2 functional specifications: Rev2 2019 (CWR19-1070), Rev2 2022 (CWR19-1070R1, **target**), Rev3 2026 draft (CWR19-1070R3, not implemented) |
| `specifications/cwr-3.0/` | CWR 3.0: functional specifications rev0 (CWR19-0478), draft 51 (CWR19-0739), 3.0 lookup tables (CWR19-0738). Not implemented |
| `specifications/cwr-light/` | CWR Light (CWR08-3540, 2008): reduced CWR profile for small publishers |
| `specifications/crd/` | Common Royalty Distribution EDI format (CRD09-1005R4), used by `tests/example-07-CRD.php` |
| `user-manual/` | CWR User Manual (CWR11-1494, 2011): business-level guide to CWR 2.1, still the reference for process and examples |
| `lookup-tables/` | CWR 2.x Lookup Tables: CWR08-3615R1 (2021, PDF) and CWR08-3615R2 (2026, XLSX, source for `SocietyCode.php`); legacy CRF020 / IS-CRFCRF-0020R7 validation and lookup tables (2005) |
| `sender-id-and-codes/` | CWR Sender ID and Codes (CWR06-1972): overview specification plus dated lists. The newest XLSX is the source for `SenderID.php` (see `lib/generators/generate-lookups.php`) |
| `character-set/` | CIS Character Set (SR06-1311 working group paper, SR06-1311aR10 specification spreadsheet) |
| `error-messages/` | CWR Error Messages specification (CWR08-2493, 2014): message codes used in ACK/MSG records |
| `tis/` | Territory Information System: TIS09-1546R1 (2012), TIS09-1540a/c territory and hierarchy lists (2009), IS-TIS-006R2 description of the standard, ISTIS-0009R5 change log, GEMA's current territory and hierarchy analyses. TIS data used by the library is in `lib/tis/` |
| `implementation/` | CWR Implementation spreadsheet (CWR06-1950) and the CISAC publisher/society questionnaires (CWR08-1983, CWR07-1411) |
| `society-guides/` | Society-specific CWR guidance: `mlc/` The MLC CWR User Guide (May 2024) and CWR Best Practices (2021) |

## Sources

- CISAC members portal, CWR Document Pack (login): <https://members.cisac.org/CisacPortal/documentPack20.do?method=detail&id=16>
  - CWR Sender ID and Codes: <https://members.cisac.org/CisacPortal/consulterDocument.do?id=8558>
  - CWR Error Messages: <https://members.cisac.org/CisacPortal/consulterDocument.do?id=13245>
  - CISAC Society Codes (XLS): <https://members.cisac.org/CisacPortal/initConsultDoc.do?idDoc=42787>
  - TIS document pack: <https://members.cisac.org/CisacPortal/documentPack20.do?method=detail&id=21>
- CISAC public formats page: <https://www.cisac.org/formats>
- CWR-API project mirror of the 2.1-era CISAC pack: <https://cwr-dataapi.readthedocs.io/en/latest/cwr_standard/documents.html>
- MusicMark copy of the CWR User Manual: <https://musicmark.com/documents/cwr11-1494_cwr_user_manual_2011-09-23_e_2011-09-23_en.pdf>
- GEMA TIS downloads: <https://www.gema.de/en/help/creators/works-repertoire/submit-a-notification-for-your-works/tis-codes-information-territory-standard-tis>
- The MLC CWR guides: <https://www.themlc.com/hubfs/CWR%20User%20Guide_May%202024_FINAL.pdf>
- Other references: CWR file structure overview <https://cwreasy.com/struttura_CWR.asp>; CWR-API grammar rules <https://cwr-dataapi.readthedocs.io/en/latest/grammar/rules.html>

## Known gaps

- CWR 3.1 specifications are not public (societies list 3.1 as "pending"); only the 3.0 drafts are here.
- `ISIM-0047` (CIS guidelines for EDI) and `CWR26-0173` (updated CWR User Manual, referenced by the Rev3 draft) are members-only and not held here.
- The CISAC Society Codes XLS download could not be retrieved without a portal login; the society list in `lookup-tables/CWR08-3615R2_...xlsx` is used instead.
