<?php

declare(strict_types=1);

namespace Cwrphp\Tests;

use PHPUnit\Framework\TestCase;
use Cwrphp\Model;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;

/**
 * Structural checks of every record layout against CWR 2.2 Rev2.
 */
final class RecordLayoutTest extends TestCase
{
	/**
	 * Record length per CWR 2.2 Rev2 record format tables (last field start + size - 1).
	 */
	private const RECORD_LENGTHS = [
		'HDR' => 167, 'GRH' => 28, 'GRT' => 37, 'TRL' => 24,
		'AGR' => 121, 'NWR' => 260, 'REV' => 260, 'ISW' => 260, 'EXC' => 260, 'ACK' => 159,
		'TER' => 24, 'IPA' => 153, 'NPA' => 350,
		'SPU' => 183, 'OPU' => 183, 'NPN' => 512, 'SPT' => 58, 'OPT' => 58,
		'SWR' => 180, 'OWR' => 180, 'NWN' => 350, 'SWT' => 52, 'OWT' => 52, 'PWR' => 112,
		'ALT' => 83, 'NAT' => 663, 'EWT' => 364, 'NET' => 661, 'VER' => 364, 'NVT' => 661,
		'PER' => 118, 'NPR' => 370, 'REC' => 540, 'ORN' => 348,
		'INS' => 75, 'IND' => 25, 'COM' => 308, 'NCT' => 661, 'NOW' => 342, 'MSG' => 185,
		'ARI' => 201, 'XRF' => 38,
	];

	/**
	 * Record lengths that CWR 2.2 Rev3 (CWR19-1070R3) extends with appended fields.
	 */
	private const RECORD_LENGTHS_REV3 = [
		'NWR' => 269, 'REV' => 269, 'ISW' => 269, 'EXC' => 269, 'PWR' => 113,
	];

	/**
	 * Spot checks of field positions that were wrong before (record => field => [start, size]).
	 */
	private const FIELD_POSITIONS = [
		'SWT' => ['SequenceNumber' => [50, 3]],
		'GRH' => ['BatchRequest' => [17, 10], 'SubmissionType' => [27, 2]],
		'GRT' => ['CurrencyIndicator' => [25, 3], 'TotalMonetaryValue' => [28, 10]],
		'COM' => ['ISWCofComponent' => [80, 11], 'SubmitterWorkNumber' => [91, 14]],
		'EWT' => ['Writer2IPIBaseNumber' => [338, 13], 'SubmitterWorkNumber' => [351, 14]],
		'VER' => ['Writer2IPIBaseNumber' => [338, 13]],
		'MSG' => ['OriginalRecordType' => [29, 3], 'MessageLevel' => [32, 1], 'ValidationNumber' => [33, 3]],
		'ACK' => ['OriginalGroupID' => [34, 5], 'OriginalTransactionSequenceNumber' => [39, 8]],
		'SWR' => ['WriterIPIBaseNumber' => [155, 13], 'PersonalNumber' => [168, 12], 'USALicenseIndicator' => [180, 1]],
		'NPR' => ['PerformingArtistIPINameNumber' => [340, 11], 'PerformanceDialect' => [368, 3]],
		'PWR' => ['WriterIPNumber' => [102, 9], 'PublisherSequenceNumber' => [111, 2]],
		'REC' => ['Constant1' => [28, 60], 'Constant2' => [94, 5]],
		'AGR' => ['SalesAndManufactureClause' => [105, 1], 'SocietyAssignedAgreementNumber' => [108, 14]],
		'SPU' => ['AgreementType' => [181, 2], 'USALicenseIndicator' => [183, 1]],
	];

	private static array $records;

	public static function setUpBeforeClass(): void
	{
		self::$records = ExampleTransmissionBuilder::buildEveryRecordType();
	}

	public function recordTypes(): array
	{
		return array_map(fn($t) => [$t], array_keys(self::RECORD_LENGTHS));
	}

	public function testEveryRecordTypeCanBeInstantiated(): void
	{
		foreach (array_keys(self::RECORD_LENGTHS) as $type) {
			$this->assertArrayHasKey($type, self::$records, "Record type {$type} was not created");
			$this->assertSame($type, self::$records[$type]->getRecordType());
		}
	}

	/**
	 * @dataProvider recordTypes
	 */
	public function testFieldsDoNotOverlapAndCoverTheRecord(string $type): void
	{
		$fields = array_values(self::$records[$type]->_data[Model::MODEL_TYPE_FIELD]);
		usort($fields, fn($a, $b) => $a->getStart() <=> $b->getStart());

		$this->assertSame(1, $fields[0]->getStart(), "{$type}: first field must start at 1");
		$expectedNext = 1;
		foreach ($fields as $field) {
			$this->assertSame(
				$expectedNext,
				$field->getStart(),
				sprintf("%s: field %s starts at %d, expected %d (gap or overlap)", $type, $field->key, $field->getStart(), $expectedNext),
			);
			$expectedNext = $field->getEnd() + 1;
		}
		$this->assertSame(self::RECORD_LENGTHS_REV3[$type] ?? self::RECORD_LENGTHS[$type], $expectedNext - 1, "{$type}: record length (Rev3)");

		// The fields of earlier revisions end at the Rev2 record length
		$rev2 = array_filter($fields, fn($f) => $f->existsInRevision(2));
		$this->assertSame(self::RECORD_LENGTHS[$type], max(array_map(fn($f) => $f->getEnd(), $rev2)), "{$type}: record length (Rev2)");
	}

	/**
	 * @dataProvider recordTypes
	 */
	public function testFormattedLineHasRecordLength(string $type): void
	{
		$line = rtrim(self::$records[$type]->getFormattedText(), "\r\n");
		$this->assertSame(self::RECORD_LENGTHS[$type], strlen($line), "{$type}: emitted line length");
		$this->assertSame($type, substr($line, 0, 3), "{$type}: record type prefix");
	}

	public function testKnownFieldPositions(): void
	{
		foreach (self::FIELD_POSITIONS as $type => $fields) {
			foreach ($fields as $key => [$start, $size]) {
				$this->assertArrayHasKey($key, self::$records[$type]->_data[Model::MODEL_TYPE_FIELD], "{$type}.{$key} missing");
				$field = self::$records[$type]->_data[Model::MODEL_TYPE_FIELD][$key];
				$this->assertSame($start, $field->getStart(), "{$type}.{$key} start");
				$this->assertSame($size, $field->getSize(), "{$type}.{$key} size");
			}
		}
	}

	public function testDetailRecordsCarryTransactionAndRecordSequence(): void
	{
		$spu = self::$records['SPU'];
		$this->assertSame(0, $spu->getTransactionSequenceNumber()->getRawValue());
		$this->assertSame(1, $spu->getRecordSequenceNumber()->getRawValue(), 'first detail record is record #1');
		$this->assertSame(0, self::$records['NWR']->getRecordSequenceNumber()->getRawValue(), 'transaction header is record #0');
	}

	public function testGroupIdsStartAtOne(): void
	{
		$this->assertSame('00001', substr(rtrim(self::$records['GRH']->getFormattedText()), 6, 5));
	}
}
