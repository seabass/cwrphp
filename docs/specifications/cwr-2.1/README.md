# CWR 2.1 in Cwrphp

The `Model\CWR21` namespace implements **CWR 2.1 Revision 8** (`CWR11-1991R4_Functional_specifications_CWR_version_2-1_Rev8_2019-10-18_EN.pdf`,
adopted by the CISAC Information Services Committee on 2019-11-05). Rev8 is the last revision of 2.1; it
differs from Rev7 (2013) only in the HDR note on IPI name numbers longer than nine digits and the ORN note
on ISAN. The model mirrors `Model\CWR22` class for class (`Record/ControlRecord`, `Record/TransactionHeaderRecord`,
`Record/DetailRecord`, `Structure`, `LookupTable`), so code written against one version reads the same
against the other.

`TransmissionApp(2.1)` builds a 2.1 transmission; `FileInterface` picks the model from the file name
extension (`.V21` → `Model\CWR21`, `.V22` → `Model\CWR22`; a `.V20` file is read with the 2.1 model and
`getModelVersionFallback()` says so). A transmission reports its version through `getCwrVersion()`.

## Differences to CWR 2.2 Rev2 that the model encodes

| Record | CWR 2.1 Rev8 | CWR 2.2 Rev2 |
|---|---|---|
| HDR | ends at 101 (Character Set 87-101) | adds Version 102-104, Revision 105-107, Software Package 108-137, Software Package Version 138-167 |
| GRH | Version Number constant `02.10` | `02.20` |
| PWR | ends at 110 (Writer IP # 102-110); the publisher is referenced by Publisher IP # only | adds Publisher Sequence # 111-112 |
| REC | ends at 266 (Media Type 264-266); fields are the "First Release ..." of the 2.1 table | adds Recording Title, Version Title, Display Artist, Record Label, ISRC Validity, Submitter Recording Identifier (267-540) |
| ORN | V-ISAN as four numeric segments: Version 163-170, ISAN 171-182, Episode 183-186, Check digit 187; ends at 301 | 163-187 is a filler; adds V-ISAN root/episode/check/version 302-327 and EIDR 328-348 |
| OPT, OWT, XRF | do not exist | publisher/writer non-controlled collection and work id cross reference |
| all others | identical layouts (NWR 260, SPU 183, SPT 58, SWR 180, SWT 52, ACK 159, MSG 185, ...) | |

Lookup tables: `Model\CWR21\LookupTable` holds only `RecordType` and `HeaderType` (without OPT/OWT/XRF);
every other table is shared with 2.2 through `LookupProcessor`'s namespace fallback (`CWR21` → `CWR22`).

### Edits

The record and transaction edits follow the 2.1 Rev8 numbering, which 2.2 kept; the differences are:

- 2.2-only edits are absent: HDR 15-16, PWR 6-19, SPU 40-46, REC 16-19, ORN 15, NWR transaction edits 43-53.
- 2.1 edits that 2.2 removed or replaced are present: NWR T3 (SER requires an INS record), T18 (record
  order, without OPT/OWT/XRF), T21 (MCPS-PRS), T28/T29 (ASCAP), T33/T34 (NORD-IC); NWR field edits 25
  (MCPS-PRS Grand Rights), 26/27 (GEMA printed edition); SPU record edits 6, 7 (OPU chains), 10 (NORD-IC)
  and field edits 35, 36, 39; SWR field edits 25, 26 and record edit 3; AGR field edit 24; INS record edit 6;
  PWR field edits 1, 2, 5 and record edits 1, 2 in their 2.1 form.
- Society code checks on IPA 5/7/9, SPU 12/15/17 and SWR 10/12/14 reject the transaction (TR) in 2.1 where
  2.2 only rejects the field (FR).
- SPU record edits 13/14 are ASCAP-only in 2.1 (MusicMark in 2.2).
- NORD-IC edits use `Society::NORDIC` (STIM, KODA, TEOSTO, TONO, STEF).

## Converting between 2.1 and 2.2

`Cwrphp\Converter\CwrVersionConverter` converts a transmission (or a file, `convertFile()`) to the other
version and returns a `ConversionResult` with the new transmission, the suggested file name and a list of
notes. The target is rebuilt record by record with the target model, through the same parent methods the
parser uses, so sequence numbers and control totals are recomputed (APDAYC's 16-character TRL comes out
correct) while every field both versions share is copied as it stands on file.

- 2.1 → 2.2 is lossless: the HDR gains the version, revision and software package of the writing library,
  the PWR Publisher Sequence # is derived from the publisher its Publisher IP # points at, the ORN V-ISAN
  segments move to 302-327, the new REC fields stay blank.
- 2.2 → 2.1 drops OPT, OWT and XRF records, the REC recording fields, the ORN EIDR and second check digit,
  and non-numeric V-ISAN segments; the PWR Publisher Sequence # is dropped silently (the IP # carries the
  link) and, when the IP # is blank, IP # and name are taken from the chain the sequence number references.
  Every dropped record and every dropped non-empty value is listed in the notes; `isLossless()` says whether
  anything was lost.

## Sample files

The tests use five society acknowledgement files from 2015/2016 (APDAYC and MESAM answering
Universal Music submissions), picked from a 2026-10-28 drop folder of about 530 MB. They contain real
registration data, so they are kept in the maintainers' private repository (`fixtures/cwr21/`) and the
tests that need them are skipped without it (see `tests/Unit/Support/Fixtures.php`). `ACK1` files are the first acknowledgement (transaction status RA/RJ, with MSG
records for rejections), `ACK2` files the second one after processing (status AS, with the society's work
number as Recipient Creation #; file extension `.V21.001`/`.V21.002` numbers the acknowledgement round).
The files are over ten years old and are **not treated as authoritative**. Deviations recorded by the tests:

- APDAYC writes a 16-character TRL: the record count is in the transaction count field and the record
  count is missing (TRL edits 2 and 3 fire). It also uses two ACK groups per file (one for NWR, one for REV
  acknowledgements), against GRH edit 5.
- APDAYC rejected works whose shares total 99.99% under NWR transaction edit 11, without the 0.06% tolerance
  the specification grants; the MSG records point at `NWR T 011`, the same number as our edit `NWR-T11`.
- Second acknowledgements carry no GRH batch request; MESAM fills the GRT currency fields (`CHF`) that the
  CWR ignores.
- Lines are written without trailing blanks; non-ASCII characters (Latin-1) occur in titles.
- A society acknowledgement does not return SPT records for publishers whose territory it does not
  control, so NWR edit 7 fires on acknowledged works.
- Some UMPG submission files in the drop folder contain a shifted `HD` header line (not `HDR`), which the
  lenient parser reports.

`FixtureRoundTripTest::testTheWholeDropFolderParses` sweeps the drop folder when `CWRPHP_BIG_FIXTURES=1`
is set.
