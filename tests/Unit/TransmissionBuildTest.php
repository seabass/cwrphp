<?php

declare(strict_types=1);

namespace Cwrphp\Tests;

use PHPUnit\Framework\TestCase;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;
use Cwrphp\Exception\ConfigurationException;
use Cwrphp\TransmissionApp;

/**
 * Builds the example transmission and checks the emitted file text field by field.
 */
final class TransmissionBuildTest extends TestCase
{
	private static array $lines;

	public static function setUpBeforeClass(): void
	{
		$built = ExampleTransmissionBuilder::build();
		self::$lines = preg_split('/\r\n|\n/', rtrim($built['transmission']->getFormattedText(), "\r\n"));
	}

	private static function field(string $line, int $start, int $size): string
	{
		return substr($line, $start - 1, $size);
	}

	public function testRecordSequence(): void
	{
		$types = array_map(fn($l) => substr($l, 0, 3), self::$lines);
		$this->assertSame(['HDR', 'GRH', 'NWR', 'SPU', 'SPT', 'SWR', 'SWT', 'PWR', 'GRT', 'TRL'], $types);
	}

	public function testHeader(): void
	{
		$hdr = self::$lines[0];
		$this->assertSame(167, strlen($hdr));
		$this->assertSame('PB', self::field($hdr, 4, 2));
		$this->assertSame('817344242', self::field($hdr, 6, 9));
		$this->assertSame('MATERIA COLLECTIONS', rtrim(self::field($hdr, 15, 45)));
		$this->assertSame('01.10', self::field($hdr, 60, 5));
		$this->assertSame('20250930', self::field($hdr, 65, 8));
		$this->assertSame('151410', self::field($hdr, 73, 6));
		$this->assertSame('20250930', self::field($hdr, 79, 8));
		$this->assertSame('2.2', self::field($hdr, 102, 3));
		$this->assertSame('001', self::field($hdr, 105, 3), 'revision');
	}

	public function testGroupHeaderAndTrailers(): void
	{
		$this->assertSame('GRHNWR0000102.200000000000', rtrim(self::$lines[1]));
		// GRH + NWR + 5 detail records + GRT = 8; file adds HDR and TRL = 10
		$this->assertSame('GRT000010000000100000008', rtrim(self::field(self::$lines[8], 1, 24)));
		$this->assertSame('TRL000010000000100000010', rtrim(self::$lines[9]));
	}

	public function testWorkRegistration(): void
	{
		$nwr = self::$lines[2];
		$this->assertSame(260, strlen($nwr));
		$this->assertSame('00000000', self::field($nwr, 4, 8), 'first transaction in group');
		$this->assertSame('00000000', self::field($nwr, 12, 8), 'transaction header record #');
		$this->assertSame('MEGALOVANIA', rtrim(self::field($nwr, 20, 60)));
		$this->assertSame('EN', self::field($nwr, 80, 2));
		$this->assertSame('MCMP-001-100', rtrim(self::field($nwr, 82, 14)));
		$this->assertSame('T9240313002', self::field($nwr, 96, 11));
		$this->assertSame('20170427', self::field($nwr, 107, 8));
		$this->assertSame('POP', self::field($nwr, 127, 3));
		$this->assertSame('001000', self::field($nwr, 130, 6), '600 seconds as HHMMSS');
		$this->assertSame('Y', self::field($nwr, 136, 1));
		$this->assertSame('MUS', self::field($nwr, 137, 3));
		$this->assertSame('ORI', self::field($nwr, 143, 3));
		$this->assertSame('SEBASTIAN WOLFF', rtrim(self::field($nwr, 155, 30)), 'default contact name from config');
		$this->assertSame('PP', self::field($nwr, 195, 2));
		$this->assertSame('N', self::field($nwr, 197, 1));
		$this->assertSame('Y', self::field($nwr, 260, 1), 'priority flag');
	}

	public function testPublisherChain(): void
	{
		$spu = self::$lines[3];
		$this->assertSame('00000001', self::field($spu, 12, 8));
		$this->assertSame('01', self::field($spu, 20, 2));
		$this->assertSame('817344242', self::field($spu, 22, 9));
		$this->assertSame('E ', self::field($spu, 77, 2), 'publisher type');
		$this->assertSame('00817344242', self::field($spu, 88, 11), 'IPI name number zero-filled to 11');
		$this->assertSame('010', self::field($spu, 113, 3), 'ASCAP');
		$this->assertSame('05000', self::field($spu, 116, 5));
		$this->assertSame('034', self::field($spu, 121, 3), 'HFA');
		$this->assertSame('10000', self::field($spu, 124, 5));

		$spt = self::$lines[4];
		$this->assertSame('00000002', self::field($spt, 12, 8));
		$this->assertSame('817344242', self::field($spt, 20, 9), 'IP # copied from SPU');
		$this->assertSame('05000', self::field($spt, 35, 5));
		$this->assertSame('I', self::field($spt, 50, 1));
		$this->assertSame('2136', self::field($spt, 51, 4), 'TIS code for the world');
		$this->assertSame('001', self::field($spt, 56, 3), 'territory sequence');
	}

	public function testWriter(): void
	{
		$swr = self::$lines[5];
		$this->assertSame(180, strlen($swr));
		$this->assertSame('FOX', rtrim(self::field($swr, 29, 45)));
		$this->assertSame('TOBY', rtrim(self::field($swr, 74, 30)));
		$this->assertSame('C ', self::field($swr, 105, 2));
		$this->assertSame('00858132718', self::field($swr, 116, 11), 'IPI name number zero-filled to 11');
		$this->assertSame('010', self::field($swr, 127, 3));
		$this->assertSame('05000', self::field($swr, 130, 5));

		$swt = self::$lines[6];
		$this->assertSame('858132718', self::field($swt, 20, 9), 'IP # copied from SWR');
		$this->assertSame('05000', self::field($swt, 29, 5));
		$this->assertSame('I2136', self::field($swt, 44, 5));
		$this->assertSame('001', self::field($swt, 50, 3), 'territory sequence at position 50');

		$pwr = self::$lines[7];
		$this->assertSame(112, strlen($pwr));
		$this->assertSame('817344242', self::field($pwr, 20, 9), 'publisher IP #');
		$this->assertSame('MATERIA COLLECTIONS', rtrim(self::field($pwr, 29, 45)));
		$this->assertSame('858132718', self::field($pwr, 102, 9), 'writer IP #');
		$this->assertSame('01', self::field($pwr, 111, 2), 'publisher sequence #');
	}

	public function testUnsupportedVersionThrows(): void
	{
		$this->expectException(ConfigurationException::class);
		new TransmissionApp(3.0);
	}
}
