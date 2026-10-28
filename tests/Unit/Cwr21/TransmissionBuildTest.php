<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Cwr21;

use PHPUnit\Framework\TestCase;
use Cwrphp\System\FileInterface;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Tests\Support\ExampleCwr21TransmissionBuilder;

/**
 * Builds the example registration as a CWR 2.1 file and checks the emitted text field by field.
 */
final class TransmissionBuildTest extends TestCase
{
	private static array $built;
	private static array $lines;

	public static function setUpBeforeClass(): void
	{
		self::$built = ExampleCwr21TransmissionBuilder::build();
		self::$lines = preg_split('/\r\n|\n/', rtrim(self::$built['transmission']->getFormattedText(), "\r\n"));
	}

	private static function field(string $line, int $start, int $size): string
	{
		return substr($line, $start - 1, $size);
	}

	public function testRecordSequence(): void
	{
		$types = array_map(fn($l) => substr($l, 0, 3), self::$lines);
		$this->assertSame(['HDR', 'GRH', 'NWR', 'SPU', 'SPT', 'SWR', 'SWT', 'PWR', 'GRT', 'TRL'], $types);
		$this->assertInstanceOf(\Cwrphp\Model\CWR21\Structure\Transmission::class, self::$built['transmission']);
		$this->assertSame(2.1, self::$built['transmission']->getCwrVersion());
	}

	public function testHeaderEndsWithTheCharacterSet(): void
	{
		$hdr = self::$lines[0];
		$this->assertSame(101, strlen($hdr), 'a 2.1 HDR has no version, revision or software package fields');
		$this->assertSame('PB', self::field($hdr, 4, 2));
		$this->assertSame('817344242', self::field($hdr, 6, 9));
		$this->assertSame('MATERIA COLLECTIONS', rtrim(self::field($hdr, 15, 45)));
		$this->assertSame('01.10', self::field($hdr, 60, 5));
		$this->assertSame('20250930', self::field($hdr, 65, 8));
		$this->assertSame('151410', self::field($hdr, 73, 6));
		$this->assertSame('20250930', self::field($hdr, 79, 8));
		$this->assertSame('', trim(self::field($hdr, 87, 15)), 'character set left blank');
	}

	public function testGroupHeaderAndTrailers(): void
	{
		$this->assertSame('GRHNWR0000102.100000000000', rtrim(self::$lines[1]), 'version number 02.10');
		$this->assertSame('GRT000010000000100000008', rtrim(self::field(self::$lines[8], 1, 24)));
		$this->assertSame('TRL000010000000100000010', rtrim(self::$lines[9]));
	}

	public function testWorkRegistration(): void
	{
		$nwr = self::$lines[2];
		$this->assertSame(260, strlen($nwr));
		$this->assertSame('MEGALOVANIA', rtrim(self::field($nwr, 20, 60)));
		$this->assertSame('T9240313002', self::field($nwr, 96, 11));
		$this->assertSame('POP', self::field($nwr, 127, 3));
		$this->assertSame('001000', self::field($nwr, 130, 6));
		$this->assertSame('ORI', self::field($nwr, 143, 3));
		$this->assertSame('Y', self::field($nwr, 260, 1), 'priority flag (2.1 field)');
	}

	public function testPublisherChain(): void
	{
		$spu = self::$lines[3];
		$this->assertSame(183, strlen($spu));
		$this->assertSame('01', self::field($spu, 20, 2));
		$this->assertSame('817344242', self::field($spu, 22, 9));
		$this->assertSame('E ', self::field($spu, 77, 2));
		$this->assertSame('00817344242', self::field($spu, 88, 11));
		$this->assertSame('010', self::field($spu, 113, 3));
		$this->assertSame('05000', self::field($spu, 116, 5));

		$spt = self::$lines[4];
		$this->assertSame(58, strlen($spt));
		$this->assertSame('817344242', self::field($spt, 20, 9));
		$this->assertSame('I', self::field($spt, 50, 1));
		$this->assertSame('2136', self::field($spt, 51, 4));
		$this->assertSame('001', self::field($spt, 56, 3));
	}

	public function testWriterAndPublisherLink(): void
	{
		$swr = self::$lines[5];
		$this->assertSame(180, strlen($swr));
		$this->assertSame('FOX', rtrim(self::field($swr, 29, 45)));
		$this->assertSame('C ', self::field($swr, 105, 2));
		$this->assertSame('00858132718', self::field($swr, 116, 11));

		$swt = self::$lines[6];
		$this->assertSame(52, strlen($swt));
		$this->assertSame('I2136', self::field($swt, 44, 5));
		$this->assertSame('001', self::field($swt, 50, 3));

		$pwr = self::$lines[7];
		$this->assertSame(110, strlen($pwr), 'a 2.1 PWR ends with the Writer IP #');
		$this->assertSame('817344242', self::field($pwr, 20, 9), 'publisher IP #');
		$this->assertSame('MATERIA COLLECTIONS', rtrim(self::field($pwr, 29, 45)));
		$this->assertSame('858132718', self::field($pwr, 102, 9), 'writer IP #');
		$this->assertSame(self::$built['records']['SPU'], self::$built['records']['PWR']->getReferencedPublisher(), 'PWR resolves its publisher by IP #');
	}

	public function testFilenameUsesTheModelVersion(): void
	{
		$fi = new FileInterface();
		$fi->setTransmission(self::$built['transmission']);
		$fi->setSequenceNumber(1);
		$this->assertSame('CW250001MTC_000.V21', $fi->setFilenameFromTransmission());
	}

	public function testBuiltFileParsesBackIdentically(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW250001MTC_000.V21');
		$again = $fi->parseString(self::$built['transmission']->getFormattedText());
		$this->assertInstanceOf(\Cwrphp\Model\CWR21\Structure\Transmission::class, $again);
		$this->assertSame(self::$lines, preg_split('/\r\n|\n/', rtrim($again->getFormattedText(), "\r\n")));
	}

	public function testValidRegistrationPassesTheCwr21Edits(): void
	{
		$report = (new TransmissionValidator())->validate(self::$built['transmission']);
		$this->assertTrue($report->isValid(), (string) $report);
		$this->assertTrue($report->isClean(), (string) $report);
		$this->assertGreaterThan(100, $report->getEditsEvaluated());
		$ids = array_map(fn($v) => $v->getEdit()->getId(), $report->getUnverifiable());
		$this->assertContains('SWR-F9', $ids, 'IPI checks are reported as unverifiable');
	}

	public function testPublisherSequenceAndXrfEditsOfCwr22AreNotEvaluated(): void
	{
		$report = (new TransmissionValidator())->validate(self::$built['transmission']);
		$ids = [];
		foreach ((new TransmissionValidator())->editsFor(self::$built['records']['PWR']) as $edit) {
			$ids[] = $edit->getId();
		}
		$this->assertContains('PWR-F1', $ids);
		$this->assertContains('PWR-F5', $ids);
		$this->assertNotContains('PWR-F7', $ids, 'Publisher Sequence # edit belongs to 2.2');
		$this->assertNotContains('PWR-R6', $ids, 'MusicMark edit belongs to 2.2');
		$this->assertTrue($report->isValid());
	}

	public function testMissingPublisherForWriterIsReportedWithThe21Edits(): void
	{
		$built = ExampleCwr21TransmissionBuilder::build();
		$built['records']['PWR']->setPublisherIPNumber('NOBODY');
		$report = (new TransmissionValidator())->validate($built['transmission']);
		$ids = array_map(fn($v) => $v->getEdit()->getId(), $report->getViolations());
		$this->assertContains('PWR-F1', $ids, 'publisher IP # must point at a preceding original publisher');
		$this->assertNotContains('PWR-F2', $ids, 'name check needs a resolved publisher');
	}
}
