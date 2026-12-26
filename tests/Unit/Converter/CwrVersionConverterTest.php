<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Converter;

use PHPUnit\Framework\TestCase;
use Cwrphp\Converter\CwrVersionConverter;
use Cwrphp\Converter\ConversionResult;
use Cwrphp\System\FileInterface;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;
use Cwrphp\Tests\Support\ExampleCwr21TransmissionBuilder;
use Cwrphp\Tests\Support\Fixtures;

/**
 * CWR 2.1 <-> 2.2 conversion.
 */
final class CwrVersionConverterTest extends TestCase
{
	private const FIXTURES = __DIR__ . '/../../fixtures/';

	private static function lines(string $text): array
	{
		return array_values(array_filter(array_map('rtrim', preg_split('/\r\n|\n|\r/', $text)), fn($l) => $l !== ''));
	}

	private static function parse(string $path)
	{
		$fi = new FileInterface();
		$fi->parseFilename(basename($path));
		return $fi->parseString(file_get_contents($path));
	}

	private static function violationIds($transmission): array
	{
		$report = (new TransmissionValidator())->validate($transmission, ValidationContext::forTransmission($transmission)->setReportUnverifiable(false));
		$ids = array_values(array_unique(array_map(fn($v) => $v->getEdit()->getId(), $report->getViolations())));
		sort($ids);
		return $ids;
	}

	public function testTheExampleRegistrationConvertsTo21Exactly(): void
	{
		$source = ExampleTransmissionBuilder::build()['transmission'];
		$expected = self::lines(ExampleCwr21TransmissionBuilder::build()['transmission']->getFormattedText());

		$result = (new CwrVersionConverter())->convert($source, 2.1);

		$this->assertInstanceOf(\Cwrphp\Model\CWR21\Structure\Transmission::class, $result->getTransmission());
		$this->assertSame(2.2, $result->getSourceVersion());
		$this->assertSame(2.1, $result->getTargetVersion());
		$this->assertSame($expected, self::lines($result->getFormattedText()));
		$this->assertTrue($result->isLossless(), (string) $result);
		$this->assertSame([], $result->getNotes());
	}

	public function testTheExampleRegistrationConvertsTo22Exactly(): void
	{
		$source = ExampleCwr21TransmissionBuilder::build()['transmission'];
		$expected = self::lines(ExampleTransmissionBuilder::build()['transmission']->getFormattedText());

		$result = (new CwrVersionConverter())->convert($source, 2.2);

		$this->assertInstanceOf(\Cwrphp\Model\CWR22\Structure\Transmission::class, $result->getTransmission());
		$this->assertSame($expected, self::lines($result->getFormattedText()), 'HDR gains version 2.2 rev 1 and the software package, PWR the publisher sequence');
		$this->assertTrue($result->isLossless(), (string) $result);
		$this->assertSame(['PWR.PublisherSequenceNumber' => 1], $result->getDerivedFields());
		$this->assertStringContainsString('(lossless)', $result->getSummary());
	}

	public function testSameVersionConversionIsADeepCopy(): void
	{
		$source = ExampleTransmissionBuilder::build()['transmission'];
		$copy = (new CwrVersionConverter())->convert($source, 2.2)->getTransmission();
		$this->assertNotSame($source, $copy);
		$this->assertSame(self::lines($source->getFormattedText()), self::lines($copy->getFormattedText()));
	}

	public function testAcknowledgementFileSurvivesTheRoundTripThrough22(): void
	{
		$path = Fixtures::require('cwr21/ACK1/CW160013007_UN.V21');
		$source = self::parse($path);
		$direct = self::lines($source->getFormattedText());

		$up = (new CwrVersionConverter())->convert($source, 2.2);
		$T22 = $up->getTransmission();
		$this->assertTrue($up->isLossless(), (string) $up);
		$this->assertSame($source->countRecords(), $T22->countRecords());
		$this->assertSame($source->countTransactions(), $T22->countTransactions());
		$this->assertSame(2.2, $T22->getCwrVersion());

		$lines22 = self::lines($T22->getFormattedText());
		$this->assertSame('2.2', substr($lines22[0], 101, 3), 'HDR version');
		$this->assertSame('GRHACK0000102.20', substr($lines22[1], 0, 16));
		$pwr = array_values(array_filter($lines22, fn($l) => str_starts_with($l, 'PWR')));
		$this->assertNotEmpty($pwr);
		foreach ($pwr as $line) {
			$this->assertSame(112, strlen($line), 'PWR gains the publisher sequence number');
			$this->assertMatchesRegularExpression('/^\d{2}$/', substr($line, 110, 2));
		}
		// the embedded works keep their structure: every PWR points at an original publisher of its chain
		foreach ($T22->__getStructure('Groups') as $group) {
			foreach ($group->__getStructure('TransactionGroups') as $tg) {
				foreach ($tg->getDetailRecordsOfType('PWR') as $record) {
					$publisher = $record->getReferencedPublisher();
					$this->assertNotNull($publisher);
					$this->assertSame(trim((string) $record->getPublisherIPNumber()), trim((string) $publisher->getInterestedPartyNumber()));
				}
			}
		}
		$ids22 = self::violationIds($T22);
		$this->assertSame([], array_values(array_filter($ids22, fn($id) => str_starts_with($id, 'PFX-') || str_starts_with($id, 'FILE-') || str_starts_with($id, 'HDR-'))), implode(', ', $ids22));

		$down = (new CwrVersionConverter())->convert($T22, 2.1);
		$back = self::lines($down->getFormattedText());
		// APDAYC's 16-character TRL is kept when the parsed file is written back; the converted file carries the recomputed trailer
		$this->assertSame('TRL000010000148900000000', end($direct));
		$this->assertSame('TRL000010000009800001489', end($back), 'the converter recomputes the control totals');
		array_pop($direct);
		array_pop($back);
		$this->assertSame($direct, $back, 'back in 2.1 the file reads exactly as the direct 2.1 output');
		$this->assertSame(['PWR.PublisherSequenceNumber' => count($pwr)], $up->getDerivedFields());
		$this->assertSame([], $down->getDroppedFields(), 'a derived sequence number is not reported as a loss when dropped again');
	}

	public function testRecordsAndFieldsAddedIn22AreDroppedWithNotes(): void
	{
		$path = self::FIXTURES . 'CW00000000_001.V22';
		$source = self::parse($path);
		$sourceTypes = array_count_values(array_map(fn($l) => substr($l, 0, 3), self::lines(file_get_contents($path))));
		$this->assertSame(1, $sourceTypes['XRF']);
		$this->assertSame(1, $sourceTypes['OPT']);

		$result = (new CwrVersionConverter())->convert($source, 2.1);
		$T21 = $result->getTransmission();

		$this->assertFalse($result->isLossless());
		$this->assertSame(['OPT' => 1, 'XRF' => 1], $result->getDroppedRecords());
		$this->assertSame($source->countRecords() - 2, $T21->countRecords(), 'control totals follow the dropped records');
		$types = array_count_values(array_map(fn($l) => substr($l, 0, 3), self::lines($T21->getFormattedText())));
		$this->assertArrayNotHasKey('XRF', $types);
		$this->assertArrayNotHasKey('OPT', $types);
		$this->assertSame($sourceTypes['REC'], $types['REC']);
		$this->assertSame(101, strlen(rtrim(preg_split('/\r\n|\n|\r/', $T21->getFormattedText())[0], "\r\n")), '2.1 header');

		$notes = implode("\n", $result->getNotes());
		$this->assertStringContainsString('XRF record', $notes);
		$this->assertStringContainsString('OPT record', $notes);
		$this->assertStringContainsString('CWR 2.1 has no such record', $notes);
		// 2.2-only field values that were filled are listed one by one
		foreach ($result->getDroppedFields() as $key => $n) {
			$this->assertMatchesRegularExpression('/^(REC|ORN|HDR|PWR)\./', $key, $key);
		}

		// the result is a well-formed 2.1 file
		$fi = new FileInterface();
		$fi->parseFilename('CW00000000_001.V21');
		$again = $fi->parseString($T21->getFormattedText());
		$this->assertInstanceOf(\Cwrphp\Model\CWR21\Structure\Transmission::class, $again);
		$this->assertSame(self::lines($T21->getFormattedText()), self::lines($again->getFormattedText()));
		$ids = self::violationIds($T21);
		$this->assertSame([], array_values(array_filter($ids, fn($id) => str_starts_with($id, 'PFX-') || str_starts_with($id, 'GRT-') || str_starts_with($id, 'TRL-'))), implode(', ', $ids));
	}

	public function testVisanSegmentsMoveBetweenTheOrnLayouts(): void
	{
		$built = ExampleCwr21TransmissionBuilder::build();
		$orn = $built['records']['NWR']->createORNRecord();
		$orn->setIntendedPurpose('FIL')->setProductionTitle('Some Film')->setVISANVersion(12345678)->setISAN(123456789012)->setVISANEpisode(42)->setVISANCheckDigit(7);

		$up = (new CwrVersionConverter())->convert($built['transmission'], 2.2);
		$orn22 = $up->getTransmission()->__getStructure('Groups')[0]->__getStructure('TransactionGroups')[0]->getDetailRecordsOfType('ORN')[0];
		$this->assertSame('123456789012', $orn22->getISAN());
		$this->assertSame('0042', $orn22->getVISANEpisode());
		$this->assertSame('7', $orn22->getVISANCheckDigit1());
		$this->assertSame('12345678', $orn22->getVISANVersion());
		$this->assertTrue($orn22->field('VISANCheckDigit2')->isEmpty());
		$this->assertTrue($up->isLossless(), (string) $up);

		$orn22->setEIDR('10.5240/ABCD-EFGH')->setVISANCheckDigit2('X');
		$down = (new CwrVersionConverter())->convert($up->getTransmission(), 2.1);
		$orn21 = $down->getTransmission()->__getStructure('Groups')[0]->__getStructure('TransactionGroups')[0]->getDetailRecordsOfType('ORN')[0];
		$this->assertSame(123456789012, $orn21->getISAN());
		$this->assertSame(42, $orn21->getVISANEpisode());
		$this->assertSame(7, $orn21->getVISANCheckDigit());
		$dropped = $down->getDroppedFields();
		ksort($dropped);
		$this->assertSame(['ORN.EIDR' => 1, 'ORN.VISANCheckDigit2' => 1], $dropped);

		$orn22->setISAN('ABCDEF123456');
		$down = (new CwrVersionConverter())->convert($up->getTransmission(), 2.1);
		$this->assertArrayHasKey('ORN.ISAN', $down->getDroppedFields(), 'a hexadecimal ISAN does not fit the numeric 2.1 field');
		$this->assertStringContainsString('numeric', implode(' ', $down->getNotes()));
	}

	public function testEmptyVisanSegmentsStayBlankAndTheFillerIsNotALoss(): void
	{
		$built = ExampleCwr21TransmissionBuilder::build();
		$built['records']['NWR']->createORNRecord()->setIntendedPurpose('LIB')->setCDIdentifier('INTERNET')->setLibrary('SOME LIBRARY');
		$this->assertStringContainsString('0000000000000000000000000', $built['transmission']->getFormattedText(), '2.1 writes the unused V-ISAN segments as zeros');

		$up = (new CwrVersionConverter())->convert($built['transmission'], 2.2);
		$orn22 = $up->getTransmission()->__getStructure('Groups')[0]->__getStructure('TransactionGroups')[0]->getDetailRecordsOfType('ORN')[0];
		foreach (['ISAN', 'VISANEpisode', 'VISANCheckDigit1', 'VISANVersion'] as $key) {
			$this->assertTrue($orn22->field($key)->isEmpty(), $key . ' must stay blank in 2.2');
		}
		$this->assertTrue($up->isLossless());

		$down = (new CwrVersionConverter())->convert($up->getTransmission(), 2.1);
		$this->assertTrue($down->isLossless(), 'the 2.2 filler is not a loss: ' . (string) $down);
		$this->assertSame(self::lines($built['transmission']->getFormattedText()), self::lines($down->getFormattedText()));
	}

	public function testPublisherLinkIsDerivedFromTheSequenceNumberWhenTheIpNumberIsMissing(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['records']['PWR']->setPublisherIPNumber(null)->setPublisherName(null);

		$result = (new CwrVersionConverter())->convert($built['transmission'], 2.1);
		$pwr = $result->getTransmission()->__getStructure('Groups')[0]->__getStructure('TransactionGroups')[0]->getDetailRecordsOfType('PWR')[0];
		$this->assertSame('817344242', (string) $pwr->getPublisherIPNumber());
		$this->assertSame('MATERIA COLLECTIONS', $pwr->getPublisherName());
		$this->assertSame(['PWR.PublisherIPNumber' => 1], $result->getDerivedFields());
		$this->assertStringContainsString('publisher chain 1', implode(' ', $result->getNotes()));
	}

	public function testConvertFileSuggestsTheTargetFilename(): void
	{
		$result = (new CwrVersionConverter())->convertFile(Fixtures::require('cwr21/ACK2/CW150024007_UN.V21.002'), 2.2);
		$this->assertSame('CW150024007_UN.V22.002', $result->getSuggestedFilename());
		$this->assertSame(2.2, $result->getTransmission()->getCwrVersion());

		$this->assertSame('CW00000000_003.v21', CwrVersionConverter::targetFilename('CW00000000_003.v22', 2.1));
		$this->assertSame('CW060001EMI_044.V22', CwrVersionConverter::targetFilename('CW060001EMI_044.V21', 2.2));
		$this->assertSame('works.txt.V21', CwrVersionConverter::targetFilename('works.txt', 2.1));
	}

	public function testUnknownTargetVersionIsRefused(): void
	{
		$this->expectException(\Cwrphp\Exception\ConfigurationException::class);
		(new CwrVersionConverter())->convert(ExampleTransmissionBuilder::build()['transmission'], 3.0);
	}

	public function testResultSummaryReadsWell(): void
	{
		$result = (new CwrVersionConverter())->convert(self::parse(self::FIXTURES . 'CW00000000_001.V22'), 2.1);
		$this->assertInstanceOf(ConversionResult::class, $result);
		$this->assertStringStartsWith('CWR 2.2 -> 2.1, 1 OPT record dropped, 1 XRF record dropped', $result->getSummary());
	}
}
