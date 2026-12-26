<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Cwr21;

use PHPUnit\Framework\TestCase;
use Cwrphp\Model;
use Cwrphp\LookupProcessor;
use Cwrphp\TransmissionApp;
use Cwrphp\Tests\Support\ExampleCwr21TransmissionBuilder;

/**
 * Structural checks of every CWR 2.1 Rev8 record layout (CWR11-1991R4).
 */
final class RecordLayoutTest extends TestCase
{
	/**
	 * Record length per CWR 2.1 Rev8 record format tables (last field start + size - 1).
	 */
	public const RECORD_LENGTHS = [
		'HDR' => 101, 'GRH' => 28, 'GRT' => 37, 'TRL' => 24,
		'AGR' => 121, 'NWR' => 260, 'REV' => 260, 'ISW' => 260, 'EXC' => 260, 'ACK' => 159,
		'TER' => 24, 'IPA' => 153, 'NPA' => 350,
		'SPU' => 183, 'OPU' => 183, 'NPN' => 512, 'SPT' => 58,
		'SWR' => 180, 'OWR' => 180, 'NWN' => 350, 'SWT' => 52, 'PWR' => 110,
		'ALT' => 83, 'NAT' => 663, 'EWT' => 364, 'NET' => 661, 'VER' => 364, 'NVT' => 661,
		'PER' => 118, 'NPR' => 370, 'REC' => 266, 'ORN' => 301,
		'INS' => 75, 'IND' => 25, 'COM' => 308, 'NCT' => 661, 'NOW' => 342, 'MSG' => 185,
		'ARI' => 201,
	];

	/**
	 * Record types that CWR 2.2 added and a 2.1 file must not contain.
	 */
	private const NOT_IN_21 = ['OPT', 'OWT', 'XRF'];

	/**
	 * Positions that differ from CWR 2.2 or are easy to get wrong (record => field => [start, size]).
	 */
	private const FIELD_POSITIONS = [
		'HDR' => ['TransmissionDate' => [79, 8], 'CharacterSet' => [87, 15]],
		'GRH' => ['VersionNumber' => [12, 5], 'BatchRequest' => [17, 10], 'SubmissionType' => [27, 2]],
		'NWR' => ['CatalogueNumber' => [235, 25], 'PriorityFlag' => [260, 1]],
		'ACK' => ['OriginalTransactionType' => [47, 3], 'RecipientCreationNumber' => [130, 20], 'TransactionStatus' => [158, 2]],
		'SPU' => ['PublisherIPIBaseNumber' => [140, 13], 'AgreementType' => [181, 2], 'USALicenseIndicator' => [183, 1]],
		'SPT' => ['InclusionExclusionIndicator' => [50, 1], 'TISNumericCode' => [51, 4], 'SequenceNumber' => [56, 3]],
		'SWR' => ['WriterIPIBaseNumber' => [155, 13], 'PersonalNumber' => [168, 12], 'USALicenseIndicator' => [180, 1]],
		'SWT' => ['TISNumericCode' => [45, 4], 'SequenceNumber' => [50, 3]],
		'PWR' => ['SubmitterAgreementNumber' => [74, 14], 'SocietyAssignedAgreementNumber' => [88, 14], 'WriterIPNumber' => [102, 9]],
		'REC' => ['ISRC' => [250, 12], 'RecordingTechnique' => [263, 1], 'MediaType' => [264, 3]],
		'ORN' => ['BLTVR' => [162, 1], 'VISANVersion' => [163, 8], 'ISAN' => [171, 12], 'VISANEpisode' => [183, 4], 'VISANCheckDigit' => [187, 1], 'ProductionNumber' => [188, 12], 'AudioVisualNumber' => [287, 15]],
		'NPR' => ['PerformanceLanguage' => [366, 2], 'PerformanceDialect' => [368, 3]],
		'MSG' => ['OriginalRecordSequenceNumber' => [21, 8], 'OriginalRecordType' => [29, 3], 'MessageLevel' => [32, 1], 'ValidationNumber' => [33, 3], 'MessageText' => [36, 150]],
		'AGR' => ['AdvanceGiven' => [107, 1], 'SocietyAssignedAgreementNumber' => [108, 14]],
		'COM' => ['Writer1IPIBaseNumber' => [283, 13], 'Writer2IPIBaseNumber' => [296, 13]],
	];

	private static array $records;

	public static function setUpBeforeClass(): void
	{
		self::$records = ExampleCwr21TransmissionBuilder::buildEveryRecordType();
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
			$this->assertStringStartsWith('Cwrphp\\Model\\CWR21\\', get_class(self::$records[$type]));
		}
		$expected = array_keys(self::RECORD_LENGTHS);
		$actual = array_keys(self::$records);
		sort($expected);
		sort($actual);
		$this->assertSame($expected, $actual, 'exactly the 2.1 record types');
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
		$this->assertSame(self::RECORD_LENGTHS[$type], $expectedNext - 1, "{$type}: record length");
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

	public function testFieldsAddedInCwr22AreAbsent(): void
	{
		foreach (['Version', 'Revision', 'SoftwarePackage', 'SoftwarePackageVersion'] as $key) {
			$this->assertFalse(self::$records['HDR']->hasField($key), "HDR.{$key} is a 2.2 field");
		}
		$this->assertFalse(self::$records['PWR']->hasField('PublisherSequenceNumber'), 'PWR Publisher Sequence # is a 2.2 field');
		foreach (['RecordingTitle', 'VersionTitle', 'DisplayArtist', 'RecordLabel', 'ISRCValidity', 'SubmitterRecordingIdentifier'] as $key) {
			$this->assertFalse(self::$records['REC']->hasField($key), "REC.{$key} is a 2.2 field");
		}
		foreach (['EIDR', 'EIDRCheckDigit', 'VISANCheckDigit1', 'VISANCheckDigit2', 'Filler'] as $key) {
			$this->assertFalse(self::$records['ORN']->hasField($key), "ORN.{$key} is a 2.2 field");
		}
	}

	public function testRecordTypesAddedInCwr22DoNotExist(): void
	{
		foreach (self::NOT_IN_21 as $type) {
			$this->assertFalse(class_exists('Cwrphp\\Model\\CWR21\\Record\\DetailRecord\\' . $type), "{$type} must not exist in the 2.1 model");
			$this->assertFalse((new LookupProcessor('CWR21\\RecordType'))->findValue($type), "{$type} must not be a 2.1 record type");
			$this->assertFalse((new LookupProcessor('CWR21\\HeaderType'))->findValue($type), "{$type} must not be a 2.1 header type");
		}
		$this->assertFalse(method_exists(self::$records['SPU'], 'createOPTRecord'));
		$this->assertFalse(method_exists(self::$records['SWR'], 'createOWTRecord'));
		$this->assertFalse(method_exists(self::$records['NWR'], 'createXRFRecord'));
	}

	public function testSharedLookupTablesResolveThroughTheCwr22Namespace(): void
	{
		new TransmissionApp(2.1); // sets the configured version to 2.1
		$this->assertInstanceOf(\Cwrphp\Model\CWR22\LookupTable\SocietyCode::class, (new LookupProcessor('SocietyCode'))->getLookupTable());
		$this->assertInstanceOf(\Cwrphp\Model\CWR21\LookupTable\RecordType::class, (new LookupProcessor('RecordType'))->getLookupTable());
		$this->assertInstanceOf(\Cwrphp\Model\CWR22\LookupTable\Tis::class, (new LookupProcessor('CWR21\\Tis'))->getLookupTable());
	}

	public function testGroupHeaderDeclaresVersion210(): void
	{
		$this->assertSame('GRHNWR0000102.10', substr(rtrim(self::$records['GRH']->getFormattedText()), 0, 16));
	}
}
