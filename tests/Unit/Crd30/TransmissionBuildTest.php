<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Crd30;

use PHPUnit\Framework\TestCase;
use Cwrphp\Model\CRD30\Structure\Transmission;
use Cwrphp\System\CrdFileInterface;
use Cwrphp\Tests\Support\ExampleCrd30TransmissionBuilder;

/**
 * Builds the example CRD 3.0 distribution, checks the emitted text and the revision
 * markers, and parses it back.
 */
final class TransmissionBuildTest extends TestCase
{
	private static Transmission $T;
	private static array $records;
	private static array $lines;

	public static function setUpBeforeClass(): void
	{
		$built = ExampleCrd30TransmissionBuilder::build();
		self::$T = $built['transmission'];
		self::$records = $built['records'];
		self::$lines = preg_split('/\r\n|\n/', rtrim(self::$T->getFormattedText(), "\r\n"));
	}

	private static function field(string $line, int $start, int $size): string
	{
		return substr($line, $start - 1, $size);
	}

	private static function line(string $type, int $nth = 0): string
	{
		$i = 0;
		foreach (self::$lines as $line) {
			if (str_starts_with($line, $type) && $i++ === $nth) {
				return $line;
			}
		}
		throw new \RuntimeException("no {$type} line");
	}

	public function testRecordSequenceAndLength(): void
	{
		$types = array_map(fn($l) => substr($l, 0, 3), self::$lines);
		$this->assertSame([
			'HDR',
			'GRH', 'SDN', 'CCR', 'ESI', 'ESI', 'ESI', 'IPI', 'IPI', 'IPI', 'API', 'RPI', 'GRT',
			'GRH', 'MWN', 'MDS', 'MDR', 'MDR', 'MDT', 'MIP', 'MIP', 'WEP', 'WEA', 'WER', 'WBI', 'ICC',
			'MWN', 'MDS', 'MDR', 'MDT', 'MIP', 'MIP', 'ADJ', 'GRT',
			'GRH', 'AHP', 'GRT',
			'GRH', 'RGT', 'GRT',
			'TRL',
		], $types);
		foreach (self::$lines as $i => $line) {
			$this->assertSame(617, strlen($line), 'line ' . ($i + 1));
		}
	}

	public function testRevisionMarkersDefaultToRev5(): void
	{
		$this->assertSame(5, self::$T->getRevision());
		$this->assertSame('02.10', self::field(self::$lines[0], 60, 5), 'HDR standard version');
		$this->assertSame('     ', self::field(self::line('GRH'), 12, 5), 'GRH version is a filler from Rev2');
		$this->assertSame('03.05', self::field(self::line('SDN'), 115, 5), 'SDN-13 for Rev5');
		$this->assertSame('42', self::field(self::line('SDN'), 113, 2), '4 amount decimals, 2 percentage decimals');
	}

	public function testEarlyRevisionsWriteTheOldMarkers(): void
	{
		foreach ([0 => ['02.00', '03.00', '0300 '], 1 => ['02.00', '03.00', '0301 '], 2 => ['02.10', '     ', '03.02'], 4 => ['02.10', '     ', '03.04']] as $revision => [$hdr, $grh, $sdn]) {
			$T = ExampleCrd30TransmissionBuilder::build($revision)['transmission'];
			$lines = preg_split('/\r\n|\n/', rtrim($T->getFormattedText(), "\r\n"));
			$this->assertSame($hdr, self::field($lines[0], 60, 5), "HDR Rev{$revision}");
			$this->assertSame($grh, self::field($lines[1], 12, 5), "GRH Rev{$revision}");
			$this->assertSame($sdn, self::field($lines[2], 115, 5), "SDN Rev{$revision}");
		}

		$this->expectException(\Cwrphp\Exception\InvalidArgumentException::class);
		new Transmission(6);
	}

	public function testFourAmountDecimals(): void
	{
		$wep = self::line('WEP');
		$this->assertSame('000000000001200000', self::field($wep, 198, 18), '120.00 with 4 amount decimals in 18 digits');
		$this->assertSame('000000000000553333', self::field($wep, 299, 18));
		$this->assertSame('0000014530', self::field($wep, 172, 10), 'point value 1.4530 scaled by SDN-11 (spec example)');
		$this->assertSame('00001000', self::field($wep, 317, 8), '10.00% commission rate');
		$this->assertSame('0000000200000004', self::field($wep, 325, 16), 'MDR/MDT sequence links');
		$this->assertSame('00005000', self::field(self::line('MIP'), 46, 8), 'percentages keep 2 decimals');

		$this->assertSame('120.0000', (string) self::$records['WEP']->getDecimal('GrossRoyaltyAmount'));
		$this->assertSame('46.1111', (string) self::$records['AHP']->getSignedDecimal('RemittedRoyaltyAmount', 'RemittedRoyaltyAmountSign'));
		$this->assertSame('+', self::field(self::line('AHP'), 246, 1));
		$this->assertSame('90', self::field(self::line('AHP'), 247, 2));
		$this->assertSame('00000000', self::field(self::line('AHP'), 257, 8), 'filler zero-filled');
	}

	public function testGrandTotals(): void
	{
		$rgt = self::line('RGT');
		$this->assertSame('000000000001098433', self::field($rgt, 20, 18));
		$this->assertSame('000000000000090000+', self::field($rgt, 57, 19), 'ICC remitting contingency with sign');
		$this->assertSame('000000000001000000+', self::field($rgt, 168, 19), 'AHP gross with sign (3.0)');
		$this->assertSame('000000000000461111+', self::field($rgt, 295, 19), 'AHP remitted with sign (3.0)');
	}

	public function testFilename(): void
	{
		$fi = (new CrdFileInterface())->setTransmission(self::$T);
		$this->assertSame('CRD20250930151410052008.305', $fi->setFilenameFromTransmission());

		$fi2 = new CrdFileInterface();
		$fi2->parseFilename('CRD20180519101000008052Q2 2020 DISTRIBUTION UK.304');
		$this->assertSame(3.0, $fi2->getVersion());
		$this->assertSame(4, $fi2->getRevision());
		$this->assertSame('008', $fi2->getReceiverCode());
		$this->assertSame('052', $fi2->getSenderCode());
		$this->assertSame('Q22020DISTRIBUTIONUK', $fi2->getFilenameSuffix());

		$fi3 = (new CrdFileInterface())->setTransmission(self::$T)->setFilenameSuffix('2025 H2 DISTRIBUTION');
		$this->assertSame('CRD202509301514100520082025 H2 DISTRIBUTION.305', $fi3->setFilenameFromTransmission());

		$this->assertSame('022', CrdFileInterface::extensionFor(2.2));
		$this->assertSame('300', CrdFileInterface::extensionFor(3.0, 0));
	}

	public function testVersionDetectionFromContent(): void
	{
		$this->assertSame([3.0, 5], CrdFileInterface::detectVersion(self::$T->getFormattedText()));
		$this->assertSame([2.2, 0], CrdFileInterface::detectVersion(\Cwrphp\Tests\Support\ExampleCrdTransmissionBuilder::build()['transmission']->getFormattedText()));
		$this->assertSame([3.0, 1], CrdFileInterface::detectVersion(ExampleCrd30TransmissionBuilder::build(1)['transmission']->getFormattedText()));
		$this->assertNull(CrdFileInterface::detectVersion("HDRSO000000008APRA\nGRHACK0000100000\n"));
	}

	public function testRoundTrip(): void
	{
		$text = self::$T->getFormattedText();
		$parsed = (new CrdFileInterface())->parseString($text);

		$this->assertInstanceOf(Transmission::class, $parsed);
		$this->assertSame(5, $parsed->getRevision(), 'revision adopted from SDN-13');
		$this->assertSame($text, $parsed->getFormattedText(), 'parse + write is the identity');

		$mwn = $parsed->getTransactions('MWN')[0];
		$this->assertSame('120.0000', (string) $mwn->getWEPRecords()[0]->getDecimal('GrossRoyaltyAmount'), 'decimals follow the parsed SDN-11 = 4');
		$this->assertSame(2, $mwn->getWEPRecords()[0]->getMDRSequenceNumber());
		$this->assertSame('TOBY FOX', $mwn->getWERRecords()[0]->getTrackArtist());
		$this->assertSame('10.0000', (string) $mwn->getICCRecords()[0]->getDecimal('GrossSocietyContingencyAmount'));
		$this->assertSame('RADIO-2JJJ', $parsed->getTransactions('MWN')[1]->getADJRecords()[0]->getOriginalExploitationSourceIdentifier());

		// a Rev1 file parses into a Rev1 transmission and writes the Rev1 markers back
		$rev1 = ExampleCrd30TransmissionBuilder::build(1)['transmission']->getFormattedText();
		$parsedRev1 = (new CrdFileInterface())->parseString($rev1);
		$this->assertSame(1, $parsedRev1->getRevision());
		$this->assertSame($rev1, $parsedRev1->getFormattedText());
	}

	public function testTwoPointTwoAndThreePointZeroDoNotMix(): void
	{
		$fi = new CrdFileInterface();
		$fi->parseFilename('CRD20250930151410052008.022');
		$parsed = $fi->parseString(\Cwrphp\Tests\Support\ExampleCrdTransmissionBuilder::build()['transmission']->getFormattedText());
		$this->assertInstanceOf(\Cwrphp\Model\CRD22\Structure\Transmission::class, $parsed);

		$this->expectException(\Cwrphp\Exception\ConfigurationException::class);
		(new CrdFileInterface())->createTransmission(2.1);
	}
}
