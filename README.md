# cwrphp

[![Latest Version on Packagist][ico-version]][link-packagist]
[![CI][ico-ci]][link-ci]
[![Software License][ico-license]](LICENSE.md)
[![PHP Version][ico-php]](composer.json)
[![Total Downloads][ico-downloads]][link-packagist]

Read, write, validate and convert CISAC **Common Works Registration (CWR)** and **Common Royalty
Distribution (CRD)** EDI files in PHP.

cwrphp models every record of the fixed-width formats as a PHP object. It parses files into a
transmission tree (HDR → groups → transactions → detail records), writes that tree back
byte-for-byte, runs the published CISAC edits (ER/GR/TR/RR/FR) plus receiver-specific society rules,
and converts between CWR 2.1 and 2.2 with a report of everything that could not be carried over.
Code follows PSR-4 autoloading under the `Cwrphp\` namespace.

| Format | Version | Read | Write | Validate |
|---|---|:-:|:-:|:-:|
| CWR | 2.1 Revision 8 (`.V21`) | ✓ | ✓ | ✓ |
| CWR | 2.2 Revision 2 (`.V22`) | ✓ | ✓ | ✓ |
| CWR | 2.2 Revision 3 (`.V22`, draft) | ✓ | ✓ | ✓ |
| CRD | 2.2 Revision 0 | ✓ | ✓ | ✓ |
| CRD | 3.0 Revisions 0–5 | ✓ | ✓ | ✓ |
| CWR | 3.0 / 3.1 | planned | planned | planned |

## Structure

```
docs/           Index of the CISAC documents implemented, and implementation notes
lib/generators/ Scripts that regenerate lookup tables and CRD record classes from the CISAC sources
src/            Library code (namespace Cwrphp\)
tests/          PHPUnit suite (tests/Unit), fixtures and runnable examples
```

## Install

Via Composer

``` bash
$ composer require seabass/cwrphp
```

Requires PHP 7.4 or later with the `mbstring` and `iconv` extensions. `intl` is optional and
improves transliteration of non-Latin names to the CWR character set. To read and write files on
other storage (SFTP, S3, ZIP, ...), also install [Flysystem](https://flysystem.thephpleague.com/)
3.35.3 or later, which needs PHP 8.0.2+ (every Flysystem release that runs on PHP 7.4 has a known
security vulnerability):

``` bash
$ composer require league/flysystem
```

## Usage

### Parse a file

The version is taken from the file name (`.V21`, `.V22`), so pass the name before the contents.

``` php
use Cwrphp\System\FileInterface;

$file = new FileInterface();
$file->parseFilename(basename($path));
$transmission = $file->parseString(file_get_contents($path));

echo $transmission->countRecords();
```

`$file->setStrict(false)` keeps parsing past malformed lines and collects them in
`$file->getParseErrors()`.

### Build and write a transmission

``` php
use Cwrphp\LookupProcessor;
use Cwrphp\System\FileInterface;
use Cwrphp\TransmissionApp;

$app = new TransmissionApp(2.2);
$app->init();

$sender = (new LookupProcessor('SenderID'))->findValue('817344242');

$transmission = $app->Transmission
    ->setSenderType('PB')
    ->setSenderName($sender['SenderName'])
    ->setSenderID($sender['SenderID'])
    ->setSenderSocietyCode($sender['Code']);

$nwr = $transmission->createGroup('NWR')->createTransactionGroup()->getTransaction();
$nwr->setWorkTitle('My Song')
    ->setLanguageCode('en')
    ->setSubmitterWorkNumber('WRK-0001')
    ->setMusicalWorkDistribution('POP')
    ->setVersionType('ORI')
    ->setRecordedIndicator('Y');

// Publishers, writers and territories hang off the transaction:
// $nwr->createSPURecord(), $spu->createSPTRecord(), $nwr->createSWRRecord(), ...

$file = new FileInterface();
$file->setTransmission($transmission);
$file->setFilenameFromTransmission();

file_put_contents($file->getFilename(), $transmission->getFormattedText()); // CW260000MTC_000.V22
```

Control totals, sequence numbers and group/transmission trailers are maintained for you.

### CWR 2.2 Revision 3

Revision 3 (a 2026 draft) adds revocation, anomalous-work and AI fields to works, a relinquishment
flag to PWR, mixed-case titles, and a single SenderIdentifier in HDR. Opt in per transmission; files
of earlier revisions are written exactly as before.

``` php
$transmission->setFileRevision(3);

$nwr->setRevocation(true, 'NC')        // Revocation Reason table: NE, NM, NC, AN
    ->setAnomalousWork(true, 'UNA')    // Anomalous Work Reason table: IPS, UNA
    ->setAIIndicator('M');             // M = music, T = text, A = all

$pwr->setRelinquishmentIndicator(true);
```

See [`docs/specifications/cwr-2.2/README.md`](docs/specifications/cwr-2.2/README.md) for every
Rev3 change and the edits that apply per revision.

### Validate

``` php
use Cwrphp\Validation\Society;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;

$validator = new TransmissionValidator();
$report = $validator->validate($transmission);

echo $report->getSummary();
// INVALID (312 edits evaluated, 1 ER, 4 GR, 33 TR, 6 RR, 2 FR, 12 unverifiable)

foreach ($report->getRejections() as $violation) {
    echo $violation, PHP_EOL;
    // [GR] GRH-F2 GRH GroupID ["00000"]: Group ID must be entered, must start at 1, ...
}

// Apply a receiving society's own rules on top of the CISAC edits
$context = ValidationContext::forTransmission($transmission)
    ->setReceivingSocieties(Society::GEMA);

$report = $validator->validate($transmission, $context);
```

The report is iterable, countable and `JsonSerializable`. Edits that depend on data the library
cannot see (for example a society's work database) are listed by `getUnverifiable()` rather than
silently passed.

### Convert between CWR 2.1 and 2.2

``` php
use Cwrphp\Converter\CwrVersionConverter;

$result = (new CwrVersionConverter())->convertFile('CW00000000_001.V22', 2.1);

echo $result->getSummary();
// CWR 2.2 -> 2.1, 1 OPT record dropped, 1 XRF record dropped, 2 REC.RecordingTitle values dropped, ...

$result->isLossless();          // false
$result->getSuggestedFilename(); // CW00000000_001.V21
$result->getTransmission()->getFormattedText();
```

### CRD

``` php
use Cwrphp\System\CrdFileInterface;

$contents = file_get_contents($path);
[$version, $revision] = CrdFileInterface::detectVersion($contents); // [2.2, 0], [3.0, 5], ...

$crd = (new CrdFileInterface())->parseString($contents);
```

### Files on any storage (Flysystem)

`FlysystemStorage` reads and writes CWR and CRD files through any
[Flysystem](https://flysystem.thephpleague.com/) filesystem: local disk, SFTP, S3, ZIP or memory.
It picks the format and version from the file name (or the content), streams files when reading,
and writes standard file names with CR/LF record endings.

``` php
use Cwrphp\Storage\FlysystemStorage;
use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;

$storage = new FlysystemStorage(new Filesystem(new LocalFilesystemAdapter('/data/cwr')));

// Read: CWR 2.1/2.2 or CRD, by name or content
$transmission = $storage->read('incoming/CW250001SOC_MTC.V22');

// Write: the standard name is derived from the transmission
$path = $storage->write($transmission, 'outgoing');     // outgoing/CW250001MTC_000.V22

// Every CWR file in a folder (marker files such as *.delivery.complete are skipped)
foreach ($storage->readAll('incoming', false, FlysystemStorage::FORMAT_CWR) as $path => $transmission) {
    // ...
}

// Convert next to the source: incoming/CW250001SOC_MTC.V21
$result = $storage->convert('incoming/CW250001SOC_MTC.V22', 2.1);
```

The same code works against an SFTP server, for example a society's drop folder:

``` php
use League\Flysystem\PhpseclibV3\SftpAdapter;
use League\Flysystem\PhpseclibV3\SftpConnectionProvider;

$sftp = new FlysystemStorage(new Filesystem(new SftpAdapter(
    new SftpConnectionProvider('sftp.example.org', 'username', 'password'),
    '/incoming',
)));
$sftp->write($transmission);
```

`setStrict(false)` skips lines that cannot be parsed and collects them in `getParseErrors()`.
Flysystem's own exceptions (missing file, no permission) are passed through.

More complete scripts live in [`tests/example-*.php`](tests), and format notes in [`docs/`](docs/README.md).

## Change log

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Testing

``` bash
$ composer test
```

Static analysis and coding standard:

``` bash
$ composer phpstan
$ composer ecs
```

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security

If you discover any security related issues, please report them privately through
[GitHub security advisories](https://github.com/seabass/cwrphp/security/advisories/new) instead of
using the issue tracker.

## Credits

- [Sebastian Wolff][link-author]
- [All Contributors][link-contributors]

CWR and CRD are standards of CISAC. The specifications in `docs/` are published by CISAC and remain
their property.

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

[ico-version]: https://img.shields.io/packagist/v/seabass/cwrphp.svg?style=flat-square
[ico-ci]: https://img.shields.io/github/actions/workflow/status/seabass/cwrphp/ci.yml?branch=main&label=CI&style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-php]: https://img.shields.io/packagist/dependency-v/seabass/cwrphp/php.svg?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/seabass/cwrphp.svg?style=flat-square

[link-packagist]: https://packagist.org/packages/seabass/cwrphp
[link-ci]: https://github.com/seabass/cwrphp/actions/workflows/ci.yml
[link-author]: https://github.com/seabass
[link-contributors]: ../../contributors
