<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Cwr21;

use PHPUnit\Framework\TestCase;
use Cwrphp\System\FileInterface;
use Cwrphp\Model\CWR21\Structure\Transmission;
use Cwrphp\Tests\Support\Fixtures;

/**
 * Every CWR 2.1 fixture parses into the 2.1 model, writes back with the same number of lines
 * and record prefixes, and the written text parses again to the same output.
 *
 * The fixtures hold real registration data and live in the private repository (fixtures/cwr21/);
 * the tests are skipped without it. The larger collection they were picked from (fixtures/2026-10-28cwr/2026-10-28 tests,
 * about 530 MB of 2013-2016 UMPG submissions and society acknowledgements) is swept as well when
 * CWRPHP_BIG_FIXTURES=1 is set; those files are not committed.
 */
final class FixtureRoundTripTest extends TestCase
{
	public function fixtures(): array
	{
		$out = [];
		$dir = Fixtures::dir('cwr21');
		if ($dir !== null) {
			foreach (array_merge(glob($dir . '*.V21*'), glob($dir . '*/*.V21*')) as $path) {
				$out[substr($path, strlen($dir))] = [$path];
			}
		}
		// an empty provider is a PHPUnit warning: keep one case that skips
		return $out ?: ['private fixtures not checked out' => [null]];
	}

	private static function normalised(string $line): string
	{
		return rtrim(preg_replace('/[^\x20-\x7E]/', '?', strtr($line, '0', ' ')));
	}

	private static function lines(string $text): array
	{
		return array_values(array_filter(array_map('rtrim', preg_split('/\r\n|\n|\r/', $text)), fn($l) => $l !== ''));
	}

	/**
	 * @dataProvider fixtures
	 */
	public function testRoundTrip(?string $path): void
	{
		if ($path === null) {
			$this->markTestSkipped('the CWR 2.1 fixtures are in the private repository (seabass/cwrphp-private), which is not checked out');
		}
		$fi = new FileInterface();
		$fi->parseFilename(basename($path));
		$this->assertSame(2.1, $fi->getVersion());
		$T = $fi->parseString(file_get_contents($path));
		$this->assertInstanceOf(Transmission::class, $T);
		$this->assertSame([], array_map(fn($e) => $e->getMessage(), $fi->getParseErrors()));

		$in = self::lines(file_get_contents($path));
		$out = self::lines($T->getFormattedText());
		$this->assertCount(count($in), $out, 'record count preserved');
		$this->assertSame(count($in), $T->countRecords(), 'control totals computed from the structure');

		$differing = 0;
		foreach ($in as $i => $line) {
			$type = substr($line, 0, 3);
			$this->assertSame($type, substr($out[$i], 0, 3), 'record type of line ' . ($i + 1));
			if (!in_array($type, ['HDR', 'GRH', 'GRT', 'TRL'], true)) {
				// control records are normalised (zero-filled counts, 16-character APDAYC trailers); the prefix of every other record is kept
				$this->assertSame(substr($line, 0, 19), substr($out[$i], 0, 19), 'record prefix of line ' . ($i + 1));
			}
			if ($line !== $out[$i]) {
				$differing++;
				// the only permitted differences: zero-filling of numeric fields the sender left blank, and the
				// replacement of non-ASCII characters (CWR 2.1 files must be ASCII; APDAYC's are not always)
				$this->assertSame(self::normalised($line), self::normalised($out[$i]), 'line ' . ($i + 1) . ' differs beyond zero-filling');
			}
		}
		$this->assertLessThan(count($in) / 2, $differing, 'most lines are reproduced verbatim');

		$fi2 = new FileInterface();
		$fi2->parseFilename(basename($path));
		$again = $fi2->parseString($T->getFormattedText())->getFormattedText();
		$this->assertSame($out, self::lines($again), 'second round trip is stable');
	}

	public function testTheWholeDropFolderParses(): void
	{
		$bigDir = Fixtures::dir('2026-10-28cwr/2026-10-28 tests');
		if (!getenv('CWRPHP_BIG_FIXTURES') || $bigDir === null) {
			$this->markTestSkipped('set CWRPHP_BIG_FIXTURES=1 with the 2026-10-28 drop folder in place');
		}
		$files = [];
		foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($bigDir)) as $file) {
			if ($file->isFile() && preg_match('/\.V21(\.\d+)?$/i', $file->getFilename()) && $file->getSize() < 8 * 1024 * 1024) {
				$files[] = $file->getPathname();
			}
		}
		$this->assertNotEmpty($files);
		foreach ($files as $path) {
			$fi = (new FileInterface())->setStrict(false);
			$fi->parseFilename(basename($path));
			$T = $fi->parseString(file_get_contents($path));
			$unexpected = array_filter($fi->getParseErrors(), fn($e) => !preg_match('/Unknown record type \[HD \]/', $e->getMessage()));
			$this->assertSame([], array_map(fn($e) => $e->getMessage(), $unexpected), basename($path));
			$this->assertSame(count(self::lines(file_get_contents($path))) - count($fi->getParseErrors()), count(self::lines($T->getFormattedText())), basename($path));
		}
	}
}
