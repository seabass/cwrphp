<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Crd22;

use PHPUnit\Framework\TestCase;
use Cwrphp\Model;
use Cwrphp\Tests\Support\ExampleCrdTransmissionBuilder;

/**
 * Structural checks of every CRD 2.2 Rev0 record layout (CRD17-0138).
 */
final class RecordLayoutTest extends TestCase
{
	/**
	 * Record length per record format table (last field start + size - 1).
	 */
	private const RECORD_LENGTHS = [
		'HDR' => 139, 'GRH' => 28, 'GRT' => 37, 'TRL' => 24,
		'SDN' => 122, 'CCR' => 34, 'TDI' => 511, 'ESI' => 111, 'IPI' => 177, 'API' => 567, 'RPI' => 252,
		'MWN' => 290, 'OIP' => 199, 'MDS' => 40, 'MDR' => 24, 'MDT' => 60, 'MIP' => 79, 'ICC' => 104,
		'ADJ' => 391, 'FEO' => 605, 'WEP' => 276, 'WEA' => 220, 'WER' => 328, 'WBI' => 151, 'WUI' => 28,
		'AHP' => 221, 'SIN' => 25, 'SID' => 605, 'RGT' => 149, 'ACK' => 109, 'SPW' => 44, 'UPA' => 368,
	];

	/**
	 * Spot checks of positions that are easy to get wrong (record => field => [start, size]).
	 */
	private const FIELD_POSITIONS = [
		'HDR' => ['OriginalFile' => [102, 27], 'SenderIPNameNumber' => [129, 11]],
		'SDN' => ['AmountDecimalPlaces' => [113, 1], 'PercentageDecimalPlaces' => [114, 1], 'VersionNumber' => [115, 5], 'RemittanceCurrency' => [120, 3]],
		'API' => ['AVWorkCategory' => [69, 1], 'TotalDuration' => [480, 6], 'ISANIdentifier' => [542, 26]],
		'RPI' => ['SoundCarrierTitle' => [74, 60], 'Filler' => [174, 40], 'TrackProrateBasis' => [232, 1], 'ReleaseDate' => [245, 8]],
		'MIP' => ['SharePercentage' => [46, 8], 'NationalAdministratorNumber' => [68, 11], 'ContractIndicator' => [79, 1]],
		'ADJ' => ['AdjustmentReasonCode' => [242, 2], 'AdjustmentAmount' => [354, 12], 'AdjustmentCurrency' => [389, 3]],
		'FEO' => ['ResolvedIPSociety' => [436, 3], 'ReturnedSharePercentage' => [595, 8], 'Currency' => [603, 3]],
		'WEP' => ['ExploitationTime' => [74, 4], 'BasisOfRateCalculation' => [167, 1], 'RemittedRoyaltyAmount' => [265, 12]],
		'WEA' => ['SocietyAVWorkIdentifier' => [78, 15], 'Duration' => [98, 6], 'RemittedRoyaltyAmount' => [209, 12]],
		'WER' => ['BasePriceType' => [137, 1], 'SaleType' => [138, 3], 'CommissionRate' => [223, 8], 'AggregationPeriodType' => [328, 1]],
		'RGT' => ['FEOReturnAmount' => [79, 14], 'AHPGrossAmount' => [136, 14]],
		'UPA' => ['ColumnNumber' => [68, 2], 'ErrorCode' => [110, 3], 'ErrorDescription' => [113, 256]],
	];

	private static array $records;

	public static function setUpBeforeClass(): void
	{
		self::$records = ExampleCrdTransmissionBuilder::buildEveryRecordType();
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
		$this->assertCount(count(self::RECORD_LENGTHS), self::$records);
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
			$this->assertSame($expectedNext, $field->getStart(), sprintf("%s: field %s starts at %d, expected %d (gap or overlap)", $type, $field->key, $field->getStart(), $expectedNext));
			$expectedNext = $field->getStart() + $field->getSize();
		}
		$this->assertSame(self::RECORD_LENGTHS[$type], $expectedNext - 1, "{$type}: record length");
	}

	/**
	 * @dataProvider recordTypes
	 */
	public function testFormattedLineHasTheRecordLength(string $type): void
	{
		$line = self::$records[$type]->getFormattedText();
		$this->assertSame(self::RECORD_LENGTHS[$type], strlen(rtrim($line, "\r\n")), "{$type}: formatted line length");
		$this->assertStringStartsWith($type, $line);
	}

	public function testFieldPositions(): void
	{
		foreach (self::FIELD_POSITIONS as $type => $fields) {
			foreach ($fields as $key => [$start, $size]) {
				$field = self::$records[$type]->field($key);
				$this->assertNotNull($field, "{$type}.{$key} exists");
				$this->assertSame([$start, $size], [$field->getStart(), $field->getSize()], "{$type}.{$key} position");
			}
		}
	}

	public function testEveryLookupTableResolves(): void
	{
		foreach (self::$records as $type => $record) {
			foreach ($record->getFields() as $field) {
				if ($field->getLookupTable()) {
					$this->assertNotEmpty($field->getLookupTable()->getDataKeys(), "{$type}.{$field->key} lookup table is empty");
				}
			}
		}
	}

	public function testDetailRecordsKnowTheirHeader(): void
	{
		$this->assertSame(self::$records['SDN'], self::$records['ESI']->getSDN());
		$this->assertSame(self::$records['MWN'], self::$records['WEP']->getMWN());
		$this->assertSame(self::$records['SIN'], self::$records['SID']->getSIN());
		$this->assertSame(self::$records['ACK'], self::$records['UPA']->getACK());
		$this->assertSame(['SDN'], array_map(fn($r) => $r->getRecordType(), [self::$records['CCR']->getHeader()]));
	}

	public function testTransactionCannotContainForeignDetailRecords(): void
	{
		$this->expectException(\Cwrphp\Exception\StructureException::class);
		self::$records['SDN']->getTransactionGroup()->createDetailRecord('WEP', self::$records['SDN']);
	}

	public function testHeaderGuardsDetailTypes(): void
	{
		$this->assertSame(['CCR', 'TDI', 'ESI', 'IPI', 'API', 'RPI'], \Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\SDN::DETAIL_RECORD_TYPES);
		$this->assertSame([], \Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\RGT::DETAIL_RECORD_TYPES);
		$this->assertFalse(method_exists(self::$records['RGT'], 'createWEPRecord'));
	}
}
