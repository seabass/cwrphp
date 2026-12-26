<?php

declare(strict_types=1);

namespace Cwrphp\Storage;

use Cwrphp\Converter\ConversionResult;
use Cwrphp\Converter\CwrVersionConverter;
use Cwrphp\Exception\InvalidArgumentException;
use Cwrphp\Exception\ParseException;
use Cwrphp\Model\Crd\Structure\Transmission as CrdTransmission;
use Cwrphp\Model\Transmission;
use Cwrphp\System\CrdFileInterface;
use Cwrphp\System\FileInterface;
use League\Flysystem\FilesystemOperator;
use League\Flysystem\StorageAttributes;

/**
 * Reads and writes CWR and CRD files on any league/flysystem filesystem (local disk, SFTP, S3,
 * ZIP, in-memory, ...). Use league/flysystem 3.35.3 or later (PHP 8.0.2+): earlier releases, including
 * every release that runs on PHP 7.4, are affected by CVE-2026-102601.
 *
 *   $storage = new FlysystemStorage(new Filesystem(new LocalFilesystemAdapter('/data/cwr')));
 *   $transmission = $storage->read('incoming/CW250001MTC_000.V22');
 *   $path = $storage->write($transmission, 'outgoing');
 *
 * Files are read as streams. Flysystem exceptions (missing file, permission denied) are not
 * caught; parse errors raise Cwrphp\Exception\ParseException unless lenient parsing is enabled.
 */
final class FlysystemStorage
{
	public const FORMAT_CWR = 'CWR';
	public const FORMAT_CRD = 'CRD';

	private FilesystemOperator $filesystem;

	private bool $strict = true;

	/**
	 * @var ParseException[]
	 */
	private array $parseErrors = [];

	public function __construct(FilesystemOperator $filesystem)
	{
		$this->filesystem = $filesystem;
	}

	public function getFilesystem(): FilesystemOperator
	{
		return $this->filesystem;
	}

	/**
	 * Strict (default): a line that cannot be placed throws a ParseException. Lenient: the line is
	 * skipped and the error is kept for getParseErrors().
	 */
	public function setStrict(bool $strict): self
	{
		$this->strict = $strict;
		return $this;
	}

	/**
	 * @return ParseException[] errors of the last read in lenient mode
	 */
	public function getParseErrors(): array
	{
		return $this->parseErrors;
	}

	/**
	 * ==============================================
	 * READING
	 * ==============================================
	 */

	/**
	 * Read a CWR or CRD file. The format comes from the file name (".V21"/".V22": CWR, "CRD..."
	 * or a three-digit extension: CRD) or, for other names, from the content.
	 */
	public function read(string $path): Transmission
	{
		$format = self::detectFormat($path);
		if ($format === null) {
			$format = self::detectFormat($path, $this->filesystem->read($path));
		}
		return $format === self::FORMAT_CRD ? $this->readCrd($path) : $this->readCwr($path);
	}

	/**
	 * Read a CWR file; the version (2.1, 2.2) comes from the file name extension.
	 */
	public function readCwr(string $path): Transmission
	{
		$file = new FileInterface();
		$file->setStrict($this->strict);
		$file->parseFilename(basename($path));
		$transmission = $file->parseFileStream($this->filesystem->readStream($path));
		$this->parseErrors = $file->getParseErrors();
		return $transmission;
	}

	/**
	 * Read a CRD file; the version comes from the file name or the SDN record.
	 */
	public function readCrd(string $path): CrdTransmission
	{
		$file = new CrdFileInterface();
		$file->setStrict($this->strict);
		$file->parseFilename(basename($path));
		$transmission = $file->parseFileStream($this->filesystem->readStream($path));
		$this->parseErrors = $file->getParseErrors();
		return $transmission;
	}

	/**
	 * CWR and CRD files in a directory, by file name, sorted by path.
	 *
	 * @param string|null $format FORMAT_CWR or FORMAT_CRD to list one format only
	 * @return string[]
	 */
	public function listFiles(string $directory = '', bool $deep = false, ?string $format = null): array
	{
		$paths = [];
		foreach ($this->filesystem->listContents($directory, $deep) as $item) {
			/** @var StorageAttributes $item */
			if (!$item->isFile()) {
				continue;
			}
			$detected = self::detectFormat($item->path());
			if ($detected !== null && ($format === null || $format === $detected)) {
				$paths[] = $item->path();
			}
		}
		sort($paths);
		return $paths;
	}

	/**
	 * Read every CWR and CRD file in a directory, one at a time.
	 *
	 * @return \Generator<string, Transmission> path => transmission
	 */
	public function readAll(string $directory = '', bool $deep = false, ?string $format = null): \Generator
	{
		foreach ($this->listFiles($directory, $deep, $format) as $path) {
			yield $path => $this->read($path);
		}
	}

	/**
	 * ==============================================
	 * WRITING
	 * ==============================================
	 */

	/**
	 * Write a CWR or CRD transmission and return the path written. Without a file name the
	 * standard name is derived from the transmission (CWR: CWyynnnnSSS_RRR.V22, CRD: CRD...).
	 */
	public function write(Transmission $transmission, string $directory = '', ?string $filename = null): string
	{
		if ($filename === null) {
			$filename = self::filenameFor($transmission);
		}
		if ($filename === '' || basename($filename) !== $filename) {
			throw new InvalidArgumentException("Invalid file name [{$filename}]; pass the directory separately");
		}
		$path = self::join($directory, $filename);
		$this->filesystem->write($path, $transmission->getFormattedText());
		return $path;
	}

	/**
	 * The standard file name for a transmission.
	 */
	public static function filenameFor(Transmission $transmission): string
	{
		$file = $transmission instanceof CrdTransmission ? new CrdFileInterface() : new FileInterface();
		$file->setTransmission($transmission);
		return (string) $file->setFilenameFromTransmission();
	}

	/**
	 * Convert a CWR file to another CWR version and write the result next to it (or into
	 * $directory) under the converted name, e.g. CW250001MTC_000.V22 -> CW250001MTC_000.V21.
	 * The result's notes list everything that could not be carried over.
	 */
	public function convert(string $path, float $targetVersion, ?string $directory = null): ConversionResult
	{
		$result = (new CwrVersionConverter())->convert($this->readCwr($path), $targetVersion);
		$filename = CwrVersionConverter::targetFilename(basename($path), $targetVersion);
		$result->setSuggestedFilename($filename);

		$this->write($result->getTransmission(), $directory ?? self::dirname($path), $filename);
		return $result;
	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

	/**
	 * FORMAT_CWR, FORMAT_CRD, or null when neither the name nor the content (if given) tells.
	 */
	public static function detectFormat(string $path, ?string $contents = null): ?string
	{
		$name = strtoupper(basename($path));
		// CWR: NAME.V22, or with a numeric suffix as some societies name ACK files (NAME.V21.002).
		// Marker files such as NAME.V22.delivery.complete are not transmissions.
		if (preg_match('/^[^.]+\.V\d{2}(?:\.\d+)?$/', $name)) {
			return self::FORMAT_CWR;
		}
		// CRD: NAME.022 (2.2) or NAME.30r (3.0 revision r)
		if (preg_match('/^[^.]+\.\d{3}$/', $name)) {
			return self::FORMAT_CRD;
		}
		if ($contents !== null) {
			if (CrdFileInterface::detectVersion($contents) !== null) {
				return self::FORMAT_CRD;
			}
			if (strpos(ltrim($contents), 'HDR') === 0) {
				return self::FORMAT_CWR;
			}
		}
		return null;
	}

	private static function join(string $directory, string $filename): string
	{
		$directory = trim(str_replace('\\', '/', $directory), '/');
		return $directory === '' ? $filename : $directory . '/' . $filename;
	}

	private static function dirname(string $path): string
	{
		$dir = dirname(str_replace('\\', '/', $path));
		return $dir === '.' ? '' : $dir;
	}
}
