<?php

declare(strict_types=1);

namespace Cwrphp\Tests;

use PHPUnit\Framework\TestCase;
use Cwrphp\System\FileInterface;

/**
 * Parses every fixture file, writes it back out, and checks the result.
 *
 *  - the number of records is preserved
 *  - every record keeps its 19-character prefix (record type, transaction #, record #)
 *  - writing the parsed result and parsing it again is idempotent
 *  - when tests/fixtures/expected/<name> exists, the output must match it exactly (trailing blanks ignored)
 */
final class RoundTripTest extends TestCase
{
	public function fixtures(): array
	{
		$files = glob(dirname(__DIR__) . '/fixtures/*.[Vv]2*');
		$out = [];
		foreach ($files as $f) {
			$out[basename($f)] = [$f];
		}
		return $out;
	}

	private function parseFile(string $path)
	{
		$fi = new FileInterface();
		$fi->parseFilename(basename($path));
		return $fi->parseString(file_get_contents($path));
	}

	private static function lines(string $text): array
	{
		$lines = preg_split('/\r\n|\n|\r/', $text);
		$lines = array_map(fn($l) => rtrim($l), $lines);
		return array_values(array_filter($lines, fn($l) => $l !== ''));
	}

	/** @dataProvider fixtures */
	public function testRoundTrip(string $path): void
	{
		$Transmission = $this->parseFile($path);
		$output = $Transmission->getFormattedText();

		$in = self::lines(file_get_contents($path));
		$out = self::lines($output);

		$this->assertCount(count($in), $out, 'record count preserved');
		foreach ($in as $i => $line) {
			$this->assertSame(substr($line, 0, 19), substr($out[$i], 0, 19), "record prefix of line " . ($i + 1));
		}

		// Idempotence: parse what we wrote and write it again
		$fi2 = new FileInterface();
		$fi2->parseFilename(basename($path));
		$again = $fi2->parseString($output)->getFormattedText();
		$this->assertSame(self::lines($output), self::lines($again), 'second round-trip is stable');

		$expectedPath = dirname($path) . '/expected/' . basename($path);
		if (is_file($expectedPath)) {
			$expected = self::lines(file_get_contents($expectedPath));
			foreach ($expected as $i => $line) {
				$this->assertSame($line, $out[$i], "line " . ($i + 1) . " of " . basename($path));
			}
			$this->assertCount(count($expected), $out);
		}
	}

	public function testControlRecordCountsAreReadFromFile(): void
	{
		$Transmission = $this->parseFile(dirname(__DIR__) . '/fixtures/CW00000000_000.V22');
		$lines = self::lines($Transmission->getFormattedText());
		$this->assertStringStartsWith('GRT0000000000001000000880000000000', $lines[count($lines) - 2]);
		$this->assertStringStartsWith('TRL000010000000100000092', end($lines));
	}
}
