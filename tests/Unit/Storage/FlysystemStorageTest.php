<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Storage;

use PHPUnit\Framework\TestCase;
use Cwrphp\Converter\CwrVersionConverter;
use Cwrphp\Exception\InvalidArgumentException;
use Cwrphp\Exception\ParseException;
use Cwrphp\Model\CRD22\Structure\Transmission as Crd22Transmission;
use Cwrphp\Model\CWR21\Structure\Transmission as Cwr21Transmission;
use Cwrphp\Model\CWR22\Structure\Transmission as Cwr22Transmission;
use Cwrphp\Storage\FlysystemStorage;
use Cwrphp\System\FileInterface;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;
use League\Flysystem\Filesystem;
use League\Flysystem\FilesystemException;
use League\Flysystem\InMemory\InMemoryFilesystemAdapter;
use League\Flysystem\Local\LocalFilesystemAdapter;

/**
 * Reading, writing, listing and converting CWR/CRD files through league/flysystem.
 */
final class FlysystemStorageTest extends TestCase
{
	private const FIXTURES = __DIR__ . '/../../fixtures/';

	private Filesystem $filesystem;
	private FlysystemStorage $storage;

	protected function setUp(): void
	{
		// league/flysystem is optional; on PHP 7.4 no release is free of known security advisories
		if (!class_exists(InMemoryFilesystemAdapter::class)) {
			$this->markTestSkipped('league/flysystem and league/flysystem-memory are not installed');
		}
		$this->filesystem = new Filesystem(new InMemoryFilesystemAdapter());
		$this->storage = new FlysystemStorage($this->filesystem);
	}

	/**
	 * Copy a fixture into the in-memory filesystem and return its contents.
	 */
	private function put(string $fixture, string $path): string
	{
		$contents = (string) file_get_contents(self::FIXTURES . $fixture);
		$this->filesystem->write($path, $contents);
		return $contents;
	}

	/**
	 * Write a CWR 2.1 file, converted from the public 2.2 fixture (no real data needed).
	 */
	private function putCwr21(string $path): void
	{
		$result = (new CwrVersionConverter())->convert(self::parseLocally('CW00000000_001.V22'), 2.1);
		$this->filesystem->write($path, $result->getTransmission()->getFormattedText());
	}

	private static function parseLocally(string $fixture)
	{
		$file = new FileInterface();
		$file->parseFilename(basename($fixture));
		return $file->parseString((string) file_get_contents(self::FIXTURES . $fixture));
	}

	public function testReadsCwr22FileAsTheLocalParserDoes(): void
	{
		$this->put('CW00000000_001.V22', 'incoming/CW00000000_001.V22');

		$transmission = $this->storage->read('incoming/CW00000000_001.V22');

		$this->assertInstanceOf(Cwr22Transmission::class, $transmission);
		$this->assertSame(self::parseLocally('CW00000000_001.V22')->getFormattedText(), $transmission->getFormattedText());
	}

	public function testReadsCwr21FileByExtension(): void
	{
		$this->putCwr21('CW00000000_001.V21');
		$this->assertInstanceOf(Cwr21Transmission::class, $this->storage->read('CW00000000_001.V21'));
	}

	public function testReadsCrdFile(): void
	{
		$this->put('crd/CRD20250930151410052008.022', 'crd/CRD20250930151410052008.022');

		$transmission = $this->storage->read('crd/CRD20250930151410052008.022');

		$this->assertInstanceOf(Crd22Transmission::class, $transmission);
		$this->assertSame(2.2, $transmission->getVersion());
	}

	public function testDetectsFormatFromContentWhenTheNameDoesNotTell(): void
	{
		$this->put('crd/CRD20250930151410052008.022', 'export/distribution.txt');
		$this->assertInstanceOf(Crd22Transmission::class, $this->storage->read('export/distribution.txt'));

		$this->assertSame(FlysystemStorage::FORMAT_CWR, FlysystemStorage::detectFormat('works.txt', "HDRPB123\r\n"));
		$this->assertNull(FlysystemStorage::detectFormat('notes.txt', 'hello'));
	}

	public function testWritesWithStandardNameAndCrLfLines(): void
	{
		$built = ExampleTransmissionBuilder::build();

		$path = $this->storage->write($built['transmission'], '/outgoing/');

		$this->assertMatchesRegularExpression('#^outgoing/CW\d{6}[A-Z0-9]+_\d{3}\.V22$#', $path);
		$contents = $this->filesystem->read($path);
		$this->assertSame($built['transmission']->getFormattedText(), $contents);
		$this->assertStringEndsWith("\r\n", $contents);
		$this->assertStringNotContainsString("\n", str_replace("\r\n", '', $contents), 'every record ends with CR/LF');
	}

	public function testWriteThenReadRoundTrips(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$path = $this->storage->write($built['transmission'], '', 'CW250001MTC_000.V22');

		$this->assertSame('CW250001MTC_000.V22', $path);
		$this->assertSame($built['transmission']->getFormattedText(), $this->storage->read($path)->getFormattedText());
	}

	public function testWriteRefusesAPathAsFileName(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->storage->write(ExampleTransmissionBuilder::build()['transmission'], '', 'sub/CW250001MTC_000.V22');
	}

	public function testListsTransmissionFilesOnly(): void
	{
		$this->put('CW00000000_000.V22', 'in/CW00000000_000.V22');
		$this->putCwr21('in/archive/CW00000000_001.V21');
		$this->put('crd/CRD20250930151410052008.022', 'in/CRD20250930151410052008.022');
		$this->filesystem->write('in/readme.txt', 'not a transmission');
		$this->filesystem->write('in/CW00000000_000.V22.delivery.complete', '');

		$this->assertSame(
			['in/CRD20250930151410052008.022', 'in/CW00000000_000.V22'],
			$this->storage->listFiles('in'),
		);
		$this->assertSame(
			['in/CRD20250930151410052008.022', 'in/CW00000000_000.V22', 'in/archive/CW00000000_001.V21'],
			$this->storage->listFiles('in', true),
		);
		$this->assertSame(['in/CW00000000_000.V22'], $this->storage->listFiles('in', false, FlysystemStorage::FORMAT_CWR));
	}

	public function testReadAllYieldsPathAndTransmission(): void
	{
		$this->put('CW00000000_000.V22', 'batch/CW00000000_000.V22');
		$this->put('CW00000000_001.V22', 'batch/CW00000000_001.V22');

		$read = [];
		foreach ($this->storage->readAll('batch') as $path => $transmission) {
			$read[$path] = $transmission->countRecords();
		}
		$this->assertSame(['batch/CW00000000_000.V22', 'batch/CW00000000_001.V22'], array_keys($read));
		$this->assertGreaterThan(0, $read['batch/CW00000000_001.V22']);
	}

	public function testConvertWritesTheConvertedFileNextToTheSource(): void
	{
		$this->put('CW00000000_001.V22', 'in/CW00000000_001.V22');

		$result = $this->storage->convert('in/CW00000000_001.V22', 2.1);

		$this->assertSame('CW00000000_001.V21', $result->getSuggestedFilename());
		$this->assertTrue($this->filesystem->fileExists('in/CW00000000_001.V21'));
		$this->assertFalse($result->isLossless(), 'OPT and XRF records do not exist in 2.1');
		$this->assertInstanceOf(Cwr21Transmission::class, $this->storage->read('in/CW00000000_001.V21'));
	}

	public function testConvertIntoAnotherDirectory(): void
	{
		$this->put('CW00000000_001.V22', 'in/CW00000000_001.V22');
		$this->storage->convert('in/CW00000000_001.V22', 2.1, 'converted');
		$this->assertTrue($this->filesystem->fileExists('converted/CW00000000_001.V21'));
	}

	public function testStrictReadThrowsAndLenientReadCollectsErrors(): void
	{
		$contents = $this->put('CW00000000_000.V22', 'CW00000000_000.V22');
		$lines = preg_split('/\r\n|\n|\r/', rtrim($contents));
		array_splice($lines, 3, 0, ['XYZ0000000100000001 not a record type']);
		$this->filesystem->write('broken/CW00000000_000.V22', implode("\r\n", $lines) . "\r\n");

		$this->storage->setStrict(false);
		$this->storage->read('broken/CW00000000_000.V22');
		$this->assertNotEmpty($this->storage->getParseErrors());

		$this->expectException(ParseException::class);
		$this->storage->setStrict(true)->read('broken/CW00000000_000.V22');
	}

	public function testMissingFileRaisesFlysystemException(): void
	{
		$this->expectException(FilesystemException::class);
		$this->storage->read('nowhere/CW00000000_000.V22');
	}

	public function testLocalFilesystemAdapter(): void
	{
		$dir = sys_get_temp_dir() . '/cwrphp-flysystem-' . bin2hex(random_bytes(4));
		$storage = new FlysystemStorage(new Filesystem(new LocalFilesystemAdapter($dir)));
		try {
			$built = ExampleTransmissionBuilder::build();
			$path = $storage->write($built['transmission'], 'out');
			$this->assertFileExists($dir . '/' . $path);
			$this->assertSame($built['transmission']->getFormattedText(), (string) file_get_contents($dir . '/' . $path));
			$this->assertSame([$path], $storage->listFiles('out'));
		} finally {
			array_map('unlink', glob($dir . '/out/*') ?: []);
			@rmdir($dir . '/out');
			@rmdir($dir);
		}
	}
}
