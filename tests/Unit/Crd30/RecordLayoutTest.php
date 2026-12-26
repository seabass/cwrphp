<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Crd30;

use PHPUnit\Framework\TestCase;
use Cwrphp\Model;
use Cwrphp\Tests\Support\ExampleCrd30TransmissionBuilder;

/**
 * Structural checks of every CRD 3.0 record layout (CRD19-1127R5; Rev0 to Rev5 share the layout).
 */
final class RecordLayoutTest extends TestCase
{
	/**
	 * Record length per record format table (last field start + size - 1).
	 */
	private const RECORD_LENGTHS = [
		'HDR' => 139, 'GRH' => 28, 'GRT' => 37, 'TRL' => 24,
		'SDN' => 122, 'CCR' => 34, 'TDI' => 511, 'ESI' => 111, 'IPI' => 177, 'API' => 567, 'RPI' => 332,
		'MWN' => 290, 'OIP' => 199, 'MDS' => 40, 'MDR' => 24, 'MDT' => 60, 'MIP' => 79, 'ICC' => 254,
		'ADJ' => 417, 'FEO' => 617, 'WEP' => 340, 'WEA' => 304, 'WER' => 479, 'WBI' => 219, 'WUI' => 28,
		'AHP' => 264, 'SIN' => 25, 'SID' => 617, 'RGT' => 313, 'ACK' => 109, 'SPW' => 44, 'UPA' => 368,
	];

	/**
	 * Positions checked against the 3.0 Rev5 tables (record => field => [start, size]).
	 */
	private const FIELD_POSITIONS = [
		'RPI' => ['ReleaseDate' => [245, 8], 'SoundCarrierArtist' => [253, 80]],
		'ICC' => ['InterestedPartyNumber' => [106, 11], 'GrossSocietyContingencyAmount' => [200, 18], 'ExploitationTime' => [235, 4], 'MDTSequenceNumber' => [247, 8]],
		'ADJ' => ['AdjustmentAmount' => [354, 18], 'AdjustmentAmountSign' => [372, 1], 'OriginalExploitationSourceIdentifier' => [398, 20]],
		'FEO' => ['ISWC' => [182, 11], 'Filler' => [193, 2], 'ResolvedIPSociety' => [448, 3], 'Currency' => [615, 3]],
		'WEP' => ['Quantity' => [57, 12], 'GrossRoyaltyAmount' => [198, 18], 'CommissionRate' => [317, 8], 'MDRSequenceNumber' => [325, 8], 'MDTSequenceNumber' => [333, 8]],
		'WEA' => ['SocietyAVWorkIdentifier' => [82, 15], 'RemittedRoyaltyAmount' => [243, 18], 'RecordedProductNumber' => [261, 20], 'MDTSequenceNumber' => [297, 8]],
		'WER' => ['RemittedRoyaltyAmount' => [350, 18], 'SocietyAVWorkIdentifier' => [369, 15], 'MDRSequenceNumber' => [384, 8], 'TrackArtist' => [400, 80]],
		'WBI' => ['CommissionRate' => [188, 8], 'Filler' => [196, 8], 'MDTSequenceNumber' => [212, 8]],
		'AHP' => ['Comments' => [118, 128], 'RemittedRoyaltyAmountSign' => [246, 1], 'DistributionCategory' => [247, 2], 'CommissionRate' => [249, 8], 'Filler' => [257, 8]],
		'RGT' => ['AHPGrossAmountSign' => [186, 1], 'WBIGrossRoyaltyAmount' => [187, 18], 'AHPRemittedRoyaltyAmountSign' => [313, 1]],
	];

	private static array $records;

	public static function setUpBeforeClass(): void
	{
		self::$records = ExampleCrd30TransmissionBuilder::buildEveryRecordType();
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
			$this->assertStringStartsWith('Cwrphp\\Model\\CRD30\\', get_class(self::$records[$type]));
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

	public function testThreePointZeroWidensAmounts(): void
	{
		$this->assertSame(18, self::$records['WEP']->field('GrossRoyaltyAmount')->getSize());
		$this->assertSame(12, self::$records['CCR']->field('Rate')->getSize(), 'rate keeps 12 digits');
		$this->assertSame(12, self::$records['WER']->field('RoyaltyBasisPrice')->getSize(), 'basis price keeps 12 digits');
		$this->assertSame('amount', self::$records['WEP']->field('MinuteSecondPointValue')->getDecimals(), 'point value scaled by SDN-11 in 3.0');
	}
}
