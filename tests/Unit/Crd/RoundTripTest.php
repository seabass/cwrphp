<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Crd;

use PHPUnit\Framework\TestCase;
use Cwrphp\System\CrdFileInterface;

/**
 * Parses every CRD fixture (tests/fixtures/crd, any version), writes it back out and checks:
 *  - the version is detected from the file name and from the content alike
 *  - the number of records and every 19-character record prefix are preserved
 *  - the output is fixed-length
 *  - parsing the output again (without a file name) is idempotent
 */
final class RoundTripTest extends TestCase
{
	public function fixtures(): array
	{
		$out = [];
		foreach (glob(dirname(__DIR__, 2) . '/fixtures/crd/CRD*.*') as $f) {
			$out[basename($f)] = [$f];
		}
		return $out;
	}

	private static function lines(string $text): array
	{
		$lines = preg_split('/\r\n|\n|\r/', $text);
		return array_values(array_filter($lines, fn($l) => trim($l) !== ''));
	}

	/**
	 * @dataProvider fixtures
	 */
	public function testRoundTrip(string $path): void
	{
		$contents = file_get_contents($path);

		$fi = new CrdFileInterface();
		$fi->parseFilename(basename($path));
		$T = $fi->parseString($contents);
		$output = $T->getFormattedText();

		$detected = CrdFileInterface::detectVersion($contents);
		$this->assertNotNull($detected, 'version detectable from the SDN');
		$this->assertSame($fi->getVersion(), $detected[0], 'file name and SDN agree on the version');
		$this->assertSame($T->getVersion(), $detected[0]);

		$in = self::lines($contents);
		$out = self::lines($output);

		$this->assertCount(count($in), $out, 'record count preserved');
		$lengths = array_unique(array_map('strlen', $out));
		$this->assertCount(1, $lengths, 'fixed record length');
		$this->assertSame($T::RECORD_LENGTH, strlen($out[0]));
		foreach ($in as $i => $line) {
			$this->assertSame(substr($line, 0, 19), substr($out[$i], 0, 19), 'record prefix of line ' . ($i + 1));
			$this->assertSame(rtrim($line), rtrim($out[$i]), 'line ' . ($i + 1));
		}

		// no file name: the version comes from the content
		$again = (new CrdFileInterface())->parseString($output);
		$this->assertSame(get_class($T), get_class($again));
		$this->assertSame(self::lines($output), self::lines($again->getFormattedText()), 'second round-trip is stable');

		$this->assertSame($fi->getSenderCode(), $T->getSenderSocietyCode());
		$this->assertSame($fi->getReceiverCode(), $T->getReceiverSocietyCode());
	}
}
