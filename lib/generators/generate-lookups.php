<?php

/**
 * Regenerates lookup table classes from the CISAC spreadsheets in the private repository
 * (seabass/cwrphp-private, checked out as private/ or located through CWRPHP_PRIVATE_DIR).
 *
 *   php lib/generators/generate-lookups.php            # uses the newest matching files in private/docs/
 *   php lib/generators/generate-lookups.php --dry-run  # print what would be written
 *
 * Sources:
 *   SenderID     docs/sender-id-and-codes/CWR06-1972_CWR_sender_ID_and_codes_*.xlsx   sheet "CWR Sender ID Codes"
 *   SocietyCode  docs/lookup-tables/CWR08-3615*_CWR_2x_Lookup_Table_*.xlsx      sheet "CISAC Society Code"
 *
 * No dependencies beyond ext-zip and ext-simplexml.
 */

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$private = rtrim(str_replace('\\', '/', getenv('CWRPHP_PRIVATE_DIR') ?: $root . '/private'), '/');
$docs = $private . '/docs';
if (!is_dir($docs)) {
	fwrite(STDERR, "CISAC spreadsheets not found in {$docs}: check out seabass/cwrphp-private as private/ or set CWRPHP_PRIVATE_DIR\n");
	exit(1);
}
$out = $root . '/src/Cwrphp/Model/CWR22/LookupTable';

/** Repo-relative, forward-slash path, so generated headers do not record the local checkout. */
function relative_path(string $root, string $path): string
{
	return ltrim(substr(str_replace('\\', '/', $path), strlen(str_replace('\\', '/', $root))), '/');
}
$dryRun = in_array('--dry-run', $argv, true);

// ---------------------------------------------------------------------------
// Minimal xlsx reader
// ---------------------------------------------------------------------------
function xlsx_read_sheet(string $path, string $sheetName): array
{
	$zip = new ZipArchive();
	if ($zip->open($path) !== true) {
		throw new RuntimeException("Cannot open {$path}");
	}
	$ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
	$rns = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

	$wb = new SimpleXMLElement($zip->getFromName('xl/workbook.xml'));
	$rels = new SimpleXMLElement($zip->getFromName('xl/_rels/workbook.xml.rels'));
	$rid2target = [];
	foreach ($rels->Relationship as $r) {
		$rid2target[(string) $r['Id']] = (string) $r['Target'];
	}
	$target = null;
	foreach ($wb->sheets->sheet as $s) {
		if ((string) $s['name'] === $sheetName) {
			$rid = (string) $s->attributes($rns)['id'];
			$target = $rid2target[$rid];
		}
	}
	if ($target === null) {
		throw new RuntimeException("Sheet [{$sheetName}] not found in {$path}");
	}
	$target = str_starts_with($target, '/') ? substr($target, 1) : 'xl/' . $target;

	$shared = [];
	if (($ssXml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
		$ss = new SimpleXMLElement($ssXml);
		foreach ($ss->si as $si) {
			$si->registerXPathNamespace('m', $ns);
			$text = '';
			foreach ($si->xpath('.//m:t') ?: [] as $t) {
				$text .= (string) $t;
			}
			$shared[] = $text;
		}
	}

	$sheet = new SimpleXMLElement($zip->getFromName($target));
	$rows = [];
	foreach ($sheet->sheetData->row as $row) {
		$cells = [];
		foreach ($row->c as $c) {
			$ref = (string) $c['r'];
			$col = preg_replace('/\d+/', '', $ref);
			$type = (string) $c['t'];
			$value = '';
			if ($type === 's') {
				$value = $shared[(int) $c->v] ?? '';
			} elseif ($type === 'inlineStr') {
				$value = (string) $c->is->t;
			} else {
				$value = (string) $c->v;
			}
			$cells[$col] = trim($value);
		}
		$rows[] = $cells;
	}
	$zip->close();
	return $rows;
}

function excel_serial_to_date(string $v): ?string
{
	if ($v === '' || !is_numeric($v)) {
		return null;
	}
	$days = (int) $v;
	if ($days <= 0) {
		return null;
	}
	return (new DateTimeImmutable('1899-12-30'))->modify("+{$days} days")->format('Y-m-d');
}

function newest(string $glob): string
{
	$files = glob($glob);
	if (!$files) {
		throw new RuntimeException("No file matches {$glob}");
	}
	// Filenames carry an ISO date (YYYY-MM-DD); the lexically greatest date wins
	usort($files, function ($a, $b) {
		preg_match('/(\d{4}-\d{2}-\d{2})/', basename($a), $ma);
		preg_match('/(\d{4}-\d{2}-\d{2})/', basename($b), $mb);
		return strcmp($ma[1] ?? '', $mb[1] ?? '');
	});
	return end($files);
}

function php_export(array $data, int $indent = 2): string
{
	$pad = str_repeat("\t", $indent);
	$lines = ["["];
	foreach ($data as $k => $v) {
		$key = var_export((string) $k, true);
		if (is_array($v)) {
			$inner = [];
			foreach ($v as $ik => $iv) {
				$inner[] = $pad . "\t" . var_export((string) $ik, true) . ' => ' . var_export($iv, true) . ',';
			}
			$lines[] = $pad . $key . ' => [';
			$lines = array_merge($lines, $inner);
			$lines[] = $pad . '],';
		} else {
			$lines[] = $pad . $key . ' => ' . var_export($v, true) . ',';
		}
	}
	$lines[] = str_repeat("\t", $indent - 1) . "]";
	return implode("\n", $lines);
}

function write_class(string $path, string $contents, bool $dryRun): void
{
	if ($dryRun) {
		echo "--- would write {$path} (" . strlen($contents) . " bytes)\n";
		return;
	}
	file_put_contents($path, $contents);
	echo "wrote {$path}\n";
}

// ---------------------------------------------------------------------------
// SenderID
// ---------------------------------------------------------------------------
$senderFile = newest($docs . "/sender-id-and-codes/CWR06-1972_CWR_sender_ID_and_codes_*.xlsx");
echo "SenderID source: " . basename($senderFile) . "\n";
$rows = xlsx_read_sheet($senderFile, 'CWR Sender ID Codes');
$senderRel = 'cwrphp-private/' . relative_path($private, $senderFile);
$senders = [];
foreach ($rows as $i => $r) {
	$name = $r['A'] ?? '';
	$code = $r['B'] ?? '';
	$number = preg_replace('/\D/', '', $r['C'] ?? '');
	if ($i === 0 || $number === '' || $name === '') {
		continue;
	}
	$number = ltrim($number, '0');
	if ($number === '') {
		continue;
	}
	$senders[$number] = [
		'SenderName' => $name,
		'SenderID' => $number,
		'Code' => $code,
		'StartDate' => excel_serial_to_date($r['D'] ?? ''),
		'EndDate' => excel_serial_to_date($r['E'] ?? ''),
	];
}
ksort($senders, SORT_STRING);
echo "  " . count($senders) . " sender entries\n";

$senderClass = <<<PHP
<?php

/**
 * DO NOT EDIT THIS FILE.
 *
 * Generated by lib/generators/generate-lookups.php from
 * {$senderRel}
 */

declare(strict_types=1);

namespace Cwrphp\\Model\\CWR22\\LookupTable;

/**
 * CWR Sender ID and Codes Table (CWR06-1972).
 * Keyed by the sender's IPI Name Number without leading zeros.
 */
class SenderID extends \\Cwrphp\\Model\\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		\$this->setData(
PHP;
$senderClass .= php_export($senders, 3) . "\n\t\t);\n\t}\n\n";
$senderClass .= <<<'PHP'
	/**
	 * Find a sender by its 2-3 character submitter code (e.g. "MTC").
	 */
	public function findByCode(string $code)
	{
		$code = strtoupper(trim($code));
		foreach ($this->getData() as $key => $item) {
			if ($item['Code'] === $code) {
				return $item;
			}
		}
		return false;
	}

	/**
	 * Find a sender by IPI Name Number; accepts zero-padded input.
	 */
	public function findValue($key = null)
	{
		if ($key === null || $key === '') {
			return false;
		}
		$key = ltrim(preg_replace('/\D/', '', (string) $key), '0');
		return parent::findValue($key);
	}
}

PHP;
write_class($out . '/SenderID.php', $senderClass, $dryRun);

// ---------------------------------------------------------------------------
// SocietyCode
// ---------------------------------------------------------------------------
$lookupFile = newest($docs . "/lookup-tables/CWR08-3615*_CWR_2x_Lookup_Table_*.xlsx");
echo "SocietyCode source: " . basename($lookupFile) . "\n";
$rows = xlsx_read_sheet($lookupFile, 'CISAC Society Code');
$lookupRel = 'cwrphp-private/' . relative_path($private, $lookupFile);
$societies = [];
foreach ($rows as $i => $r) {
	$code = $r['A'] ?? '';
	$name = $r['B'] ?? '';
	$country = $r['C'] ?? '';
	if ($i === 0 || $code === '' || !is_numeric($code) || $name === '') {
		continue;
	}
	$societies[(string) (int) $code] = [
		'code' => $name,
		'description' => $country,
	];
}
if (!isset($societies['0'])) {
	$societies = ['0' => ['code' => 'DP', 'description' => 'Public Domain']] + $societies;
}
if (!isset($societies['99'])) {
	// CWR convention for "no society" (used by publishers and societies alike), absent from the CISAC list
	$societies['99'] = ['code' => 'NS', 'description' => 'No Society (CWR convention, not in the CISAC society list)'];
}
ksort($societies, SORT_NUMERIC);
echo "  " . count($societies) . " society entries\n";

$societyClass = <<<PHP
<?php

/**
 * DO NOT EDIT THIS FILE.
 *
 * Generated by lib/generators/generate-lookups.php from
 * {$lookupRel}
 */

declare(strict_types=1);

namespace Cwrphp\\Model\\CWR22\\LookupTable;

/**
 * CISAC Society Code Table (CWR08-3615).
 * Keyed by the numeric society code without leading zeros; "code" holds the society name.
 */
class SocietyCode extends \\Cwrphp\\Model\\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		\$this->setData(
PHP;
$societyClass .= php_export($societies, 3) . "\n\t\t);\n\t}\n\n";
$societyClass .= <<<'PHP'
	/**
	 * Find the numeric society code for a society name (e.g. "ASCAP" -> "10").
	 */
	public function findByCode($code)
	{
		$code = strtoupper(trim((string) $code));
		foreach ($this->getData() as $key => $item) {
			if (strtoupper($item['code']) === $code) {
				return $key;
			}
		}
		return false;
	}

	/**
	 * Find a society by numeric code; accepts zero-padded input ("010").
	 */
	public function findValue($key = null)
	{
		if ($key === null || $key === '') {
			return false;
		}
		if (is_int($key) || ctype_digit((string) $key)) {
			$key = (string) (int) $key;
		}
		return parent::findValue($key);
	}
}

PHP;
write_class($out . '/SocietyCode.php', $societyClass, $dryRun);
