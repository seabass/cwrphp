# CWR reference documents

Reference material for the Common Works Registration (CWR) standard and its companion
standards, as published by CISAC and others. **Cwrphp implements CWR 2.2 Revisions 2 and 3**
(`specifications/cwr-2.2/CWR19-1070R1_..._Rev2_2022-02-03_EN.pdf` and the Rev3 draft `CWR19-1070R3_..._Rev3_2026-06-17_EN.pdf`, `Model/CWR22`, see `specifications/cwr-2.2/README.md`) **and CWR 2.1 Revision 8**
(`specifications/cwr-2.1/CWR11-1991R4_..._Rev8_2019-10-18_EN.pdf`, `Model/CWR21`); the file name extension (`.V21`, `.V22`) selects the model, and `Converter\CwrVersionConverter` converts transmissions between the two versions.

**The documents themselves are not part of this repository.** They are CISAC's (and other
organisations') publications, most of them members-only. This index records which documents the
implementation follows and where to obtain them; the maintainers keep copies in a private
repository with the folder layout below. Only the implementation notes in `specifications/cwr-2.1/`
and `specifications/cwr-2.2/` (`README.md`) are published here.

CISAC document codes (e.g. `CWR19-1070R1`) identify each document on the CISAC members portal:
<https://members.cisac.org/CisacPortal/documentPack20.do?method=detail&id=16> (CWR Document Pack).

## Layout

| Folder | Contents |
|---|---|
| `specifications/cwr-2.1/` | CWR 2.1 functional specifications: Rev7 (2013, CWR11-1991R1) and Rev8 (2019, CWR11-1991R4, **implemented in `Model/CWR21`**); `README.md` lists the layout and edit differences to 2.2 and the deviations seen in the 2015/2016 acknowledgement files in `tests/fixtures/cwr21/` |
| `specifications/cwr-2.2/` | CWR 2.2 functional specifications: Rev2 2019 (CWR19-1070), Rev2 2022 (CWR19-1070R1, **implemented in `Model/CWR22`**), Rev3 2026 draft (CWR19-1070R3, **implemented in `Model/CWR22`** for files that declare revision 3); `README.md` lists the Rev3 changes, the edits per revision and what is not implemented |
| `specifications/cwr-3.0/` | CWR 3.0: functional specifications rev0 (CWR19-0478), draft 51 (CWR19-0739), 3.0 lookup tables (CWR19-0738). Not implemented |
| `specifications/cwr-light/` | CWR Light (CWR08-3540, 2008): reduced CWR profile for small publishers |
| `specifications/crd/` | Common Royalty Distribution EDI format specifications: 2.0 Rev4 (CRD09-1005R4), **2.2 Rev0 (CRD17-0138, implemented in `Model/CRD22`)**, **3.0 Rev0 to Rev5 (CRD19-1127 to CRD19-1127R5, implemented in `Model/CRD30`; all revisions share one layout, revision markers are handled per revision)**; CIS guidelines for EDI 2.1 (SR09-0081: HDR/GRH/GRT/TRL layouts and file naming used by CRD); Society Guide to CRD Distribution Categories (BTC23-0155R1, source of the IPI right mapping in `DistributionCategory.php`). Layout tables used by the generator: `lib/generators/crd-layouts/`; validation edits in `src/Cwrphp/Validation/Crd/` |
| `user-manual/` | CWR User Manual (CWR11-1494, 2011): business-level guide to CWR 2.1, still the reference for process and examples |
| `lookup-tables/` | CWR 2.x Lookup Tables: CWR08-3615R1 (2021, PDF) and CWR08-3615R2 (2026, XLSX, source for `SocietyCode.php`); legacy CRF020 / IS-CRFCRF-0020R7 validation and lookup tables (2005) |
| `sender-id-and-codes/` | CWR Sender ID and Codes (CWR06-1972): overview specification plus dated lists. The newest XLSX is the source for `SenderID.php` (see `lib/generators/generate-lookups.php`) |
| `character-set/` | CIS Character Set (SR06-1311 working group paper, SR06-1311aR10 specification spreadsheet) |
| `error-messages/` | CWR Error Messages specification (CWR08-2493, 2014): message codes used in ACK/MSG records |
| `tis/` | Territory Information System: TIS09-1546R1 (2012), TIS09-1540a/c territory and hierarchy lists (2009), IS-TIS-006R2 description of the standard, ISTIS-0009R5 change log, GEMA's current territory and hierarchy analyses. The territory hierarchy the library uses is compiled into `Model/CWR22/LookupTable/Tis.php` |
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

- CWR 3.1 specifications are not public (societies list 3.1 as "pending"); only the 3.0 drafts are held.
- `ISIM-0047` (CIS guidelines for EDI, version referenced by CWR) and `CWR26-0173` (updated CWR User Manual, referenced by the Rev3 draft) are members-only and not held here; the later `SR09-0081` (CIS guidelines for EDI 2.1) in `specifications/crd/` covers the same control records.
- No sample CRD files from a society are held; `tests/fixtures/crd/` contains files generated by the library itself.
- The CISAC Society Codes XLS download could not be retrieved without a portal login; the society list in `lookup-tables/CWR08-3615R2_...xlsx` is used instead.
