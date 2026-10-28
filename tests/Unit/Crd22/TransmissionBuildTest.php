<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Crd22;

use PHPUnit\Framework\TestCase;
use Cwrphp\Model\CRD22\Structure\Transmission;
use Cwrphp\System\CrdFileInterface;
use Cwrphp\Tests\Support\ExampleCrdTransmissionBuilder;

/**
 * Builds the example CRD distribution and checks the emitted file text, then parses it back.
 */
final class TransmissionBuildTest extends TestCase
{
	private static Transmission $T;
	private static array $records;
	private static array $lines;

	public static function setUpBeforeClass(): void
	{
		$built = ExampleCrdTransmissionBuilder::build();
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

	public function testRecordSequence(): void
	{
		$types = array_map(fn($l) => substr($l, 0, 3), self::$lines);
		$this->assertSame([
			'HDR',
			'GRH', 'SDN', 'CCR', 'ESI', 'ESI', 'ESI', 'IPI', 'IPI', 'IPI', 'API', 'RPI', 'GRT',
			'GRH', 'MWN', 'OIP', 'MDS', 'MDR', 'MDR', 'MDT', 'MIP', 'MIP', 'WEP', 'WEA', 'WER', 'WBI', 'WUI',
			'MWN', 'MDS', 'MDR', 'MDT', 'MIP', 'MIP', 'ADJ', 'GRT',
			'GRH', 'AHP', 'GRT',
			'GRH', 'RGT', 'GRT',
			'TRL',
		], $types);
	}

	public function testEveryLineHasTheFixedRecordLength(): void
	{
		foreach (self::$lines as $i => $line) {
			$this->assertSame(Transmission::RECORD_LENGTH, strlen($line), 'line ' . ($i + 1) . ' (' . substr($line, 0, 3) . ')');
		}
	}

	public function testHeader(): void
	{
		$hdr = self::$lines[0];
		$this->assertSame('SO', self::field($hdr, 4, 2));
		$this->assertSame('000000008', self::field($hdr, 6, 9));
		$this->assertSame('APRA', rtrim(self::field($hdr, 15, 45)));
		$this->assertSame('02.10', self::field($hdr, 60, 5));
		$this->assertSame('20250930', self::field($hdr, 65, 8));
		$this->assertSame('151410', self::field($hdr, 73, 6));
		$this->assertSame('20250930', self::field($hdr, 79, 8));
		$this->assertSame('', trim(self::field($hdr, 87, 42)), 'character set and original file blank');
		$this->assertSame('00000000000', self::field($hdr, 129, 11), 'sender IPNN zero-filled');
	}

	public function testControlRecords(): void
	{
		$this->assertSame('GRHSDN0000102.200000000000', rtrim(self::line('GRH')));
		$this->assertSame('GRT000010000000100000012', substr(self::line('GRT'), 0, 24), 'SDN group: GRH + SDN + 9 details + GRT');
		$this->assertSame('GRHMWN0000202.200000000000', rtrim(self::line('GRH', 1)));
		$this->assertSame('GRT000020000000200000022', substr(self::line('GRT', 1), 0, 24), 'MWN group: 2 transactions, 20 records + GRH/GRT');
		$this->assertSame('TRL000040000000500000042', rtrim(self::line('TRL')));
	}

	public function testSequenceNumbers(): void
	{
		$this->assertSame('SDN0000000000000000', substr(self::line('SDN'), 0, 19));
		$this->assertSame('CCR0000000000000001', substr(self::line('CCR'), 0, 19));
		$this->assertSame('RPI0000000000000009', substr(self::line('RPI'), 0, 19));
		$this->assertSame('MWN0000000000000000', substr(self::line('MWN'), 0, 19), 'first MWN in its group restarts at 0');
		$this->assertSame('WUI0000000000000012', substr(self::line('WUI'), 0, 19));
		$this->assertSame('MWN0000000100000000', substr(self::line('MWN', 1), 0, 19));
		$this->assertSame('ADJ0000000100000006', substr(self::line('ADJ'), 0, 19));
		$this->assertSame('AHP0000000000000000', substr(self::line('AHP'), 0, 19));
	}

	public function testSocietyDistributionNotification(): void
	{
		$sdn = self::line('SDN');
		$this->assertSame('2025H2    ', self::field($sdn, 20, 10));
		$this->assertSame('BOT', self::field($sdn, 30, 3));
		$this->assertSame('2025010120250630', self::field($sdn, 33, 16));
		$this->assertSame('00000000052', self::field($sdn, 49, 11));
		$this->assertSame('PRS', rtrim(self::field($sdn, 60, 45)));
		$this->assertSame('20250925', self::field($sdn, 105, 8));
		$this->assertSame('22', self::field($sdn, 113, 2), 'amount and percentage decimal places');
		$this->assertSame('0220 ', self::field($sdn, 115, 5));
		$this->assertSame('GBP', self::field($sdn, 120, 3));
	}

	public function testImpliedDecimals(): void
	{
		$this->assertSame('000000512345', self::field(self::line('CCR'), 23, 12), 'CCR rate has 6 fixed decimals');
		$this->assertSame('00005000', self::field(self::line('MIP'), 46, 8), '50.00% with 2 percentage decimals');
		$wep = self::line('WEP');
		$this->assertSame('000000012000', self::field($wep, 194, 12), '120.00 gross with 2 amount decimals');
		$this->assertSame('000000005533', self::field($wep, 265, 12));
		$this->assertSame('2030', self::field(self::line('WEA'), 74, 4), 'exploitation time as HHMM');
		$this->assertSame('000135', self::field(self::line('WEA'), 98, 6), 'duration as HHMMSS');
		$this->assertSame('000000001550+', self::field(self::line('ADJ'), 354, 13), 'signed amount');

		$this->assertSame('120.00', (string) self::$records['WEP']->getDecimal('GrossRoyaltyAmount'));
		$this->assertSame('15.50', (string) self::$records['ADJ']->getSignedDecimal('AdjustmentAmount', 'AdjustmentAmountSign'));

		// 4 decimal places in the SDN change the scaling of every amount in the file
		self::$records['SDN']->setAmountDecimalPlaces(4);
		$this->assertSame('1.2000', (string) self::$records['WEP']->getDecimal('GrossRoyaltyAmount'), 'raw value re-read with 4 places');
		self::$records['WEP']->setDecimal('GrossRoyaltyAmount', '120.00');
		$this->assertSame(1200000, self::$records['WEP']->getGrossRoyaltyAmount());
		self::$records['SDN']->setAmountDecimalPlaces(2);
		self::$records['WEP']->setDecimal('GrossRoyaltyAmount', '120.00');
	}

	public function testNegativeAmountsGoInTheSignField(): void
	{
		$ADJ = self::$records['ADJ'];
		$ADJ->setSignedDecimal('AdjustmentAmount', 'AdjustmentAmountSign', '-3.25');
		$this->assertSame(325, $ADJ->getAdjustmentAmount());
		$this->assertSame('-', $ADJ->getAdjustmentAmountSign());
		$this->assertSame('-3.25', (string) $ADJ->getSignedDecimal('AdjustmentAmount', 'AdjustmentAmountSign'));
		$ADJ->setSignedDecimal('AdjustmentAmount', 'AdjustmentAmountSign', '15.50');

		$this->expectException(\Cwrphp\Exception\InvalidArgumentException::class);
		$ADJ->setDecimal('AdjustmentAmount', '-1');
	}

	public function testForwardReferences(): void
	{
		$T = self::$T;
		$this->assertSame('Triple J', self::$T->findESI('RADIO-2JJJ')->getExploitationSourceName(), 'raw values keep their case; the file is upper-cased');
		$this->assertSame('FOX', $T->findIPI('858132718')->getIPName());
		$this->assertSame('INCONNU EDITEUR', $T->findIPI('216156786')->getIPName(), 'leading zeros ignored on numeric identifiers');
		$this->assertSame('Good Game', $T->findAPI('AV-0001')->getAVWorkTitle());
		$this->assertSame('MC-UT-001', $T->findRPI('undertale-ost')->getProductCatalogueNumber());
		$this->assertSame(512345, $T->findCCR('AUD')->getRate());
		$this->assertNull($T->findIPI('nobody'));
		$this->assertCount(2, $T->getTransactions('MWN'));
	}

	public function testFilename(): void
	{
		$fi = (new CrdFileInterface())->setTransmission(self::$T);
		$this->assertSame('CRD20250930151410052008.022', $fi->setFilenameFromTransmission());

		$fi2 = new CrdFileInterface();
		$fi2->parseFilename('CRD20250930151410052008.022');
		$this->assertSame('052', $fi2->getReceiverCode());
		$this->assertSame('008', $fi2->getSenderCode());
		$this->assertSame(2.2, $fi2->getVersion());
		$this->assertSame('2025-09-30 15:14:10', $fi2->getCreatedAt()->format('Y-m-d H:i:s'));

		$fi3 = new CrdFileInterface();
		$fi3->parseFilename('CRD2025093015141000817344242008.022');
		$this->assertSame('00817344242', $fi3->getReceiverCode(), 'publisher recipient: 11-digit IPNN');
		$this->assertSame('008', $fi3->getSenderCode());

		$fi4 = (new CrdFileInterface())->setTransmission(self::$T)->setReceiverCode('817344242');
		$this->assertSame('CRD2025093015141000817344242008.022', $fi4->setFilenameFromTransmission());
	}

	public function testRoundTrip(): void
	{
		$text = self::$T->getFormattedText();
		$fi = new CrdFileInterface();
		$fi->parseFilename('CRD20250930151410052008.022');
		$parsed = $fi->parseString($text);

		$this->assertSame($text, $parsed->getFormattedText(), 'parse + write is the identity');
		$this->assertSame('008', $parsed->getSenderSocietyCode());
		$this->assertSame('052', $parsed->getReceiverSocietyCode());
		$this->assertSame('SO', $parsed->getSenderType());

		$sdn = $parsed->getSDN();
		$this->assertSame('BOT', $sdn->getTypeOfRightCategory());
		$this->assertSame('2025-01-01', $sdn->getAccountingPeriodStart()->format('Y-m-d'));
		$this->assertSame(2, $sdn->getAmountDecimalPlaces());

		$mwn = $parsed->getTransactions('MWN')[0];
		$this->assertSame('MEGALOVANIA', $mwn->getOriginalWorkTitle());
		$this->assertCount(2, $mwn->getMIPRecords());
		$this->assertSame('120.00', (string) $mwn->getWEPRecords()[0]->getDecimal('GrossRoyaltyAmount'));
		$this->assertSame(20 * 3600 + 30 * 60, $mwn->getWEARecords()[0]->getExploitationTime(), 'HHMM parsed back to seconds');
		$this->assertSame(1, $mwn->getMDSRecords()[0]->getMDSIdentifier());
		$this->assertSame($mwn, $mwn->getWEPRecords()[0]->getMWN());

		$this->assertSame(42, $parsed->countRecords());
		$this->assertSame('TRIPLE J', $parsed->findESI('RADIO-2JJJ')->getExploitationSourceName());
		$this->assertSame(5, $parsed->countTransactions());
	}

	public function testParserRejectsMisplacedRecords(): void
	{
		$fi = (new CrdFileInterface())->setStrict(false);
		$fi->parseString(implode("\n", [
			str_pad('HDRSO000000008APRA', 139),
			'GRHSDN0000102.20',
			'SDN0000000000000000',
			'WEP0000000000000001',
			'GRT000010000000100000004',
			'XYZ',
			'TRL000010000000100000006',
		]));
		$messages = array_map(fn($e) => $e->getMessage(), $fi->getParseErrors());
		$this->assertCount(2, $messages, implode('; ', $messages));
		$this->assertStringContainsString('SDN transaction cannot contain [WEP]', $messages[0]);
		$this->assertStringContainsString('Unknown record type [XYZ]', $messages[1]);

		$this->expectException(\Cwrphp\Exception\ParseException::class);
		(new CrdFileInterface())->parseString("HDRSO000000008APRA\nMWN0000000000000000");
	}

	public function testRecordLengthCanFollowTheLongestRecord(): void
	{
		$T = new Transmission();
		$T->createGroup('RGT')->createTransaction();
		$T->setRecordLength(null);
		$lines = preg_split('/\r\n|\n/', rtrim($T->getFormattedText(), "\r\n"));
		foreach ($lines as $line) {
			$this->assertSame(149, strlen($line), 'padded to the RGT (longest record present)');
		}
	}
}
