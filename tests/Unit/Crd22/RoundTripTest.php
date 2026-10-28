<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Crd22;

use PHPUnit\Framework\TestCase;
use Cwrphp\System\CrdFileInterface;

/**
 * Parses every CRD fixture (tests/fixtures/crd), writes it back out and checks the result:
 *  - the number of records and every 19-character record prefix are preserved
 *  - the output is fixed-length
 *  - parsing the output again is idempotent
 */
final class RoundTripTest extends TestCase
{
	public function fixtures(): array
	{
		$out = [];
		foreach (glob(dirname(__DIR__, 2) . '/fixtures/crd/CRD*.0*') as $f) {
			$out[basename($f)] = [$f];
		}
		return $out;
	}

	private static function lines(string $text): array
	{
		$lines = preg_split('/\r\n|\n|\r/', $text);
		return array_values(array_filter($lines, fn($l) => trim($l) !== ''));
	}

	/** @dataProvider fixtures */
	public function testRoundTrip(string $path): void
	{
		$fi = new CrdFileInterface();
		$fi->parseFilename(basename($path));
		$T = $fi->parseString(file_get_contents($path));
		$output = $T->getFormattedText();

		$in = self::lines(file_get_contents($path));
		$out = self::lines($output);

		$this->assertCount(count($in), $out, 'record count preserved');
		$lengths = array_unique(array_map('strlen', $out));
		$this->assertCount(1, $lengths, 'fixed record length');
		foreach ($in as $i => $line) {
			$this->assertSame(substr($line, 0, 19), substr($out[$i], 0, 19), 'record prefix of line ' . ($i + 1));
			$this->assertSame(rtrim($line), rtrim($out[$i]), 'line ' . ($i + 1));
		}

		$again = (new CrdFileInterface())->parseString($output)->getFormattedText();
		$this->assertSame(self::lines($output), self::lines($again), 'second round-trip is stable');

		$this->assertSame($fi->getSenderCode(), $T->getSenderSocietyCode());
		$this->assertSame($fi->getReceiverCode(), $T->getReceiverSocietyCode());
	}
}
