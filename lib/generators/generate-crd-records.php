<?php

/**
 * Generates the CRD transaction header and detail record classes of one CRD version
 * (src/Cwrphp/Model/<NS>/Record/{TransactionHeaderRecord,DetailRecord}) from the record
 * format tables kept in lib/generators/crd-layouts/<version>.php.
 *
 *   php lib/generators/generate-crd-records.php 2.2            # writes missing classes only
 *   php lib/generators/generate-crd-records.php 3.0 --force    # overwrites existing classes
 *   php lib/generators/generate-crd-records.php 2.2 --dry-run
 *
 * Layout sources:
 *   2.2  CRD17-0138  Common Royalty Distribution: EDI format specifications Version 2.2 Revision 0
 *   3.0  CRD19-1127R5 (Version 3.0 Revision 5; Rev0 to Rev5 share the layout)
 *
 * The generated classes are the starting point; validation edits and helpers are added by
 * hand afterwards, so re-running without --force never overwrites an existing class.
 *
 * Deliberate deviations from the printed types (all keep the printed position and size):
 *   MIP-11 National administrator number  N -> A  (an interested party number, alphanumeric everywhere else)
 *   FEO ISWC (2.2)                        N -> A  (ISWCs start with "T"; CRD 3.0 corrected the type)
 *   SPW-5  ISWC (2.2)                     N -> A  (same)
 *   UPA-7  Original reference identifier  N -> A  (reference identifiers are alphanumeric in every layout)
 */

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$force = in_array('--force', $argv, true);
$dryRun = in_array('--dry-run', $argv, true);
$versionArg = null;
foreach (array_slice($argv, 1) as $arg) {
	if ($arg[0] !== '-') {
		$versionArg = $arg;
	}
}
$layoutFiles = ['2.2' => 'crd22.php', '3.0' => 'crd30.php'];
if ($versionArg === null || !isset($layoutFiles[$versionArg])) {
	fwrite(STDERR, "usage: php generate-crd-records.php <" . implode('|', array_keys($layoutFiles)) . "> [--force] [--dry-run]\n");
	exit(1);
}

// Field types and requirements as printed in the spec tables
const A = 'A';
const N = 'N';
const D = 'D';
const T = 'T';
const B = 'B';
const L = 'L';
const M = 'M';
const O = 'O';
const C = 'C';
// Decimals tags (see Crd\Record\BaseRecord)
const AMOUNT = 'amount';
const PERCENTAGE = 'percentage';

$definition = require __DIR__ . '/crd-layouts/' . $layoutFiles[$versionArg];
$ns = $definition['namespace'];
$spec = $definition['spec'];
$layouts = $definition['layouts'];
$out = "{$root}/src/Cwrphp/Model/{$ns}/Record";

// ---------------------------------------------------------------------------
// Rendering
// ---------------------------------------------------------------------------

$formatConst = [
	A => 'FormatData::FORMAT_TYPE_ALPHANUMERIC',
	N => 'FormatData::FORMAT_TYPE_NUMERIC',
	D => 'FormatData::FORMAT_TYPE_DATE',
	T => 'FormatData::FORMAT_TYPE_TIME',
	B => 'FormatData::FORMAT_TYPE_BOOLEAN',
	L => 'FormatData::FORMAT_TYPE_LOOKUP',
];
$requiredConst = [
	M => 'RequiredData::REQUIRED_TYPE_MANDATORY',
	O => 'RequiredData::REQUIRED_TYPE_OPTIONAL',
	C => 'RequiredData::REQUIRED_TYPE_CONDITIONAL',
];

function phpString(string $s): string
{
	return '"' . addcslashes($s, "\\\"\$") . '"';
}

function renderField(array $f, string $ns, array $formatConst, array $requiredConst): string
{
	[$key, $name, $start, $size, $type, $req, $description] = $f;
	$extras = $f[7] ?? [];
	$lines = [];
	$lines[] = "\t\t\$this->_addField('{$key}', [";
	$lines[] = "\t\t\t\"Name\"\t\t\t=> " . phpString($name) . ",";
	$lines[] = "\t\t\t\"Start\"\t\t\t=> {$start},";
	$lines[] = "\t\t\t\"Size\"\t\t\t=> {$size},";
	$lines[] = "\t\t\t\"Format\"\t\t=> {$formatConst[$type]},";
	$lines[] = "\t\t\t\"Required\"\t\t=> {$requiredConst[$req]},";
	$lines[] = "\t\t\t\"Description\"\t=> " . phpString($description) . ",";
	if (isset($extras['LookupTable'])) {
		$lines[] = "\t\t\t\"LookupTable\"\t=> \"{$ns}\\\\{$extras['LookupTable']}\",";
	}
	if (!empty($extras['LookupNumeric'])) {
		$lines[] = "\t\t\t\"LookupNumeric\"\t=> true,";
	}
	if (isset($extras['Decimals'])) {
		$d = $extras['Decimals'];
		if ($d === AMOUNT) {
			$lines[] = "\t\t\t\"Decimals\"\t\t=> self::DECIMALS_AMOUNT,";
		} elseif ($d === PERCENTAGE) {
			$lines[] = "\t\t\t\"Decimals\"\t\t=> self::DECIMALS_PERCENTAGE,";
		} else {
			$lines[] = "\t\t\t\"Decimals\"\t\t=> {$d},";
		}
	}
	if (array_key_exists('DefaultValue', $extras)) {
		$lines[] = "\t\t\t\"DefaultValue\"\t=> " . var_export($extras['DefaultValue'], true) . ",";
	}
	if (isset($extras['DynamicValue'])) {
		$lines[] = "\t\t\t\"DynamicValue\"\t=> {$extras['DynamicValue']},";
	}
	$lines[] = "\t\t]);";
	return implode("\n", $lines);
}

function renderAccessors(array $fields): string
{
	$set = [];
	$get = [];
	foreach ($fields as $f) {
		$key = $f[0];
		$extras = $f[7] ?? [];
		$disable = isset($extras['DynamicValue']) ? "\t\t\$this->field('{$key}')->disableDynamicValue();\n" : '';
		$set[] = "\tpublic function set{$key}(\$value = null)\n\t{\n{$disable}\t\t\$this->field('{$key}')->setValue(\$value);\n\t\treturn \$this;\n\t}";
		$get[] = "\tpublic function get{$key}()\n\t{\n\t\treturn \$this->field('{$key}')->getRawValue();\n\t}";
	}
	return "\n\n\t/**\n\t * ==============================================\n\t * SETTERS\n\t * ==============================================\n\t */\n"
		. implode("\n", $set)
		. "\n\n\n\t/**\n\t * ==============================================\n\t * GETTERS\n\t * ==============================================\n\t */\n"
		. implode("\n", $get) . "\n";
}

function renderHeader(string $type, array $def, string $ns, string $spec, array $formatConst, array $requiredConst): string
{
	$fields = implode("\n", array_map(fn($f) => renderField($f, $ns, $formatConst, $requiredConst), $def['fields']));
	$details = $def['details'];
	$detailConst = $details ? "['" . implode("', '", $details) . "']" : '[]';
	$creators = '';
	foreach ($details as $d) {
		$creators .= "\n\tpublic function create{$d}Record(): \\Cwrphp\\Model\\{$ns}\\Record\\DetailRecord\\{$d}\n\t{\n\t\treturn \$this->createDetail('{$d}');\n\t}\n";
	}
	$getters = '';
	foreach ($details as $d) {
		$getters .= "\n\t/** @return \\Cwrphp\\Model\\{$ns}\\Record\\DetailRecord\\{$d}[] */\n\tpublic function get{$d}Records(): array\n\t{\n\t\treturn \$this->getDetailRecordsOfType('{$d}');\n\t}\n";
	}
	$accessors = renderAccessors($def['fields']);

	return <<<PHP
<?php

declare(strict_types=1);

namespace Cwrphp\\Model\\{$ns}\\Record\\TransactionHeaderRecord;

use Cwrphp\\Data\\FormatData;
use Cwrphp\\Data\\RequiredData;
use Cwrphp\\Traits\\CrdPrefixHeader;
use Cwrphp\\Model\\{$ns}\\Structure\\TransactionGroup;

/**
 * {$type}: {$def['title']} ({$spec}, {$def['section']})
 */
final class {$type} extends BaseTransactionHeaderRecord
{
	use CrdPrefixHeader;

	/** Detail record types this transaction may contain, in no particular order. */
	public const DETAIL_RECORD_TYPES = {$detailConst};

	public function __construct(TransactionGroup \$TransactionGroup)
	{
		parent::__construct('{$type}');

		\$this->TransactionGroup = \$TransactionGroup;

		\$this->addPrefixData();

{$fields}

		return \$this;
	}


	/**
	 * ==============================================
	 * DETAIL RECORDS
	 * ==============================================
	 */
{$creators}{$getters}{$accessors}}

PHP;
}

function renderDetail(string $type, array $def, string $ns, string $spec, array $formatConst, array $requiredConst): string
{
	$fields = implode("\n", array_map(fn($f) => renderField($f, $ns, $formatConst, $requiredConst), $def['fields']));
	$header = $def['header'];
	$accessors = renderAccessors($def['fields']);

	return <<<PHP
<?php

declare(strict_types=1);

namespace Cwrphp\\Model\\{$ns}\\Record\\DetailRecord;

use Cwrphp\\Data\\FormatData;
use Cwrphp\\Data\\RequiredData;
use Cwrphp\\Model\\{$ns}\\Structure\\TransactionGroup;
use Cwrphp\\Model\\{$ns}\\Record\\TransactionHeaderRecord\\{$header};

/**
 * {$type}: {$def['title']} ({$spec}, {$def['section']}). Belongs to an {$header} transaction.
 */
final class {$type} extends BaseDetailRecord
{
	public function __construct(TransactionGroup \$TransactionGroup, {$header} \$Header)
	{
		parent::__construct('{$type}', \$TransactionGroup, \$Header);

{$fields}

		return \$this;
	}

	public function get{$header}(): {$header}
	{
		return \$this->Header;
	}
{$accessors}}

PHP;
}

// ---------------------------------------------------------------------------
// Layout sanity: contiguous fields starting right after the 19-character prefix
// ---------------------------------------------------------------------------
$longest = 0;
foreach ($layouts as $type => $def) {
	$next = 20;
	foreach ($def['fields'] as $f) {
		if ($f[2] !== $next) {
			fwrite(STDERR, "{$type}: field {$f[0]} starts at {$f[2]}, expected {$next}\n");
			exit(1);
		}
		$next += $f[3];
	}
	$longest = max($longest, $next - 1);
}
echo "{$spec}: " . count($layouts) . " layouts, longest record {$longest} characters\n";

$written = 0;
foreach ($layouts as $type => $def) {
	$dir = $def['kind'] === 'header' ? 'TransactionHeaderRecord' : 'DetailRecord';
	$path = "{$out}/{$dir}/{$type}.php";
	$code = $def['kind'] === 'header'
		? renderHeader($type, $def, $ns, $spec, $formatConst, $requiredConst)
		: renderDetail($type, $def, $ns, $spec, $formatConst, $requiredConst);

	if (file_exists($path) && !$force) {
		echo "skip  {$path} (exists)\n";
		continue;
	}
	if ($dryRun) {
		echo "would write {$path} (" . strlen($code) . " bytes)\n";
		continue;
	}
	if (!is_dir(dirname($path))) {
		mkdir(dirname($path), 0777, true);
	}
	file_put_contents($path, $code);
	echo "wrote {$path}\n";
	$written++;
}
echo "{$written} classes written\n";
