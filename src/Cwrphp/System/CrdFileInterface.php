<?php

declare(strict_types=1);

namespace Cwrphp\System;

use Cwrphp\LookupProcessor;
use Cwrphp\Model\Crd\Structure\Transmission;
use Cwrphp\Model\Crd\Record\BaseRecord;
use Cwrphp\Exception\ParseException;
use Cwrphp\Exception\StructureException;
use Cwrphp\Exception\ConfigurationException;

/**
 * File naming and parsing of CRD files (all implemented versions).
 *
 * Filename (CIS guidelines for EDI 2.1, SR09-0081 3.1; CRD 2.2 Rev0 1.3; CRD 3.0 Rev5 1.3):
 *   CRD yyyymmdd hhmmss RRR SSS [free text] . vvv
 *   CRD   sub-system
 *   yyyymmddhhmmss  creation date and time
 *   RRR   receiving society code ("ALL" for all societies), or the 11-digit IPI name
 *         number of a receiving publisher
 *   SSS   sending society code
 *   text  optional free form text, up to 25 characters (CRD 3.0 Rev5)
 *   vvv   CRD version: "022" for 2.2; "30r" for 3.0 revision r (the 3.0 Rev5 examples use
 *         ".304"); "030" is also read as 3.0
 *
 * Parsing follows the forward-reference model: control records open/close groups, a
 * transaction header starts a transaction, and detail records attach to the current
 * transaction header, which knows which detail record types it may contain.
 */
class CrdFileInterface extends \Cwrphp\Root
{
	/**
	 * Transmission classes per CRD version.
	 */
	public const TRANSMISSION_CLASSES = [
		'2.2' => \Cwrphp\Model\CRD22\Structure\Transmission::class,
		'3.0' => \Cwrphp\Model\CRD30\Structure\Transmission::class,
	];

	private ?Transmission $Transmission = null;

	private string $FilenameBase = '';
	private string $FilenameExtension = '';

	private ?\DateTimeImmutable $CreatedAt = null;
	private string $ReceiverCode = '';
	private string $SenderCode = '';
	private ?float $Version = null;
	private ?int $Revision = null;
	/**
	 * Free form text after the sender code (CRD 3.0 Rev5), kept when parsing, written when set
	 */
	private string $FilenameSuffix = '';

	// --- parser state
	private ?object $currentGroup = null;
	private ?object $currentTransactionGroup = null;
	private ?object $currentTransaction = null;
	private int $lineNumber = 0;
	/**
	 * @var ParseException[] non-fatal problems collected while parsing (when not in strict mode)
	 */
	private array $parseErrors = [];
	private bool $strict = true;

	public function __construct()
	{
		parent::__construct();
		$this->initConfig();
	}


	/**
	 * =================================================================
	 * Transmission handling
	 * =================================================================
	 */
	public function setTransmission(Transmission $Transmission)
	{
		$this->Transmission = $Transmission;
		return $this;
	}

	public function getTransmission(): ?Transmission
	{
		return $this->Transmission;
	}

	/**
	 * Versions this parser can create transmissions for.
	 */
	public static function getImplementedVersions(): array
	{
		return array_map('floatval', array_keys(self::TRANSMISSION_CLASSES));
	}

	/**
	 * Create a Transmission for the version detected from the file name (default: the
	 * latest implemented version). An explicit version overrides the file name.
	 */
	public function createTransmission(?float $version = null): Transmission
	{
		$version = $version ?? $this->Version ?? max(self::getImplementedVersions());
		$key = sprintf('%.1f', $version);
		if (!isset(self::TRANSMISSION_CLASSES[$key])) {
			throw new ConfigurationException(sprintf('CRD version %s is not implemented (available: %s)', $key, implode(', ', array_keys(self::TRANSMISSION_CLASSES))));
		}
		$class = self::TRANSMISSION_CLASSES[$key];
		$this->Transmission = new $class();
		if ($this->Revision !== null && in_array($this->Revision, $class::REVISIONS, true)) {
			$this->Transmission->setRevision($this->Revision);
		}
		return $this->Transmission;
	}

	/**
	 * In strict mode (default) any line that cannot be placed throws a ParseException.
	 * Otherwise the problem is recorded (see getParseErrors()) and parsing continues.
	 */
	public function setStrict(bool $strict)
	{
		$this->strict = $strict;
		return $this;
	}

	public function getParseErrors(): array
	{
		return $this->parseErrors;
	}


	/**
	 * ==============================================
	 * GETTERS / SETTERS
	 * ==============================================
	 */
	public function getFilenameBase()
	{
		return $this->FilenameBase;
	}
	public function getFilenameExtension()
	{
		return $this->FilenameExtension;
	}
	public function getFilename()
	{
		return $this->FilenameBase . ($this->FilenameExtension !== '' ? '.' . $this->FilenameExtension : '');
	}
	public function getCreatedAt(): ?\DateTimeImmutable
	{
		return $this->CreatedAt;
	}
	public function getReceiverCode(): string
	{
		return $this->ReceiverCode;
	}
	public function getSenderCode(): string
	{
		return $this->SenderCode;
	}
	public function getVersion(): ?float
	{
		return $this->Version;
	}
	public function getRevision(): ?int
	{
		return $this->Revision;
	}
	public function getFilenameSuffix(): string
	{
		return $this->FilenameSuffix;
	}

	public function setReceiverCode(string $code)
	{
		$this->ReceiverCode = $code;
		return $this;
	}
	public function setSenderCode(string $code)
	{
		$this->SenderCode = $code;
		return $this;
	}
	/**
	 * Free form text appended to the file name (CRD 3.0 Rev5; at most 25 characters).
	 */
	public function setFilenameSuffix(string $text)
	{
		$this->FilenameSuffix = substr(preg_replace('/[^A-Za-z0-9 _-]/', '', $text), 0, 25);
		return $this;
	}


	/**
	 * ==============================================
	 * FILE NAME FROM TRANSMISSION
	 * ==============================================
	 */
	public function setFilenameFromTransmission()
	{
		if (!$this->Transmission) {
			throw new StructureException('No Transmission set on CrdFileInterface');
		}
		$HDR = $this->Transmission->__getRecord('HDR');

		$creation = $HDR->getCreationDate();
		$time = $HDR->getCreationTime();
		$date = $creation instanceof \DateTimeInterface ? $creation->format('Ymd') : '00000000';
		$hms = is_int($time) ? sprintf('%02d%02d%02d', intdiv($time, 3600), intdiv($time % 3600, 60), $time % 60) : '000000';
		$this->CreatedAt = \DateTimeImmutable::createFromFormat('YmdHis', $date . $hms) ?: null;

		if ($this->SenderCode === '') {
			$sender = (string) $this->Transmission->getSenderSocietyCode();
			if ($sender === '' && is_int($HDR->getSenderID())) {
				$sender = (string) $HDR->getSenderID();
			}
			$this->SenderCode = $sender;
		}
		if ($this->ReceiverCode === '') {
			$receiver = (string) $this->Transmission->getReceiverSocietyCode();
			if ($receiver === '' && $this->Transmission->getSDN() && is_int($this->Transmission->getSDN()->getRecipientCode())) {
				$receiver = (string) $this->Transmission->getSDN()->getRecipientCode();
			}
			$this->ReceiverCode = $receiver === '' ? 'ALL' : $receiver;
		}

		$this->FilenameBase = 'CRD' . $date . $hms . self::formatCode($this->ReceiverCode) . self::formatCode($this->SenderCode) . $this->FilenameSuffix;
		$this->Version = $this->Transmission->getVersion();
		$this->Revision = $this->Transmission->getRevision();
		$this->FilenameExtension = self::extensionFor($this->Version, $this->Revision);

		return $this->getFilename();
	}

	/**
	 * File extension for a CRD version: "022" for 2.2 (the only revision), "30r" for 3.0 revision r.
	 */
	public static function extensionFor(float $version, int $revision = 0): string
	{
		if ($version < 3.0) {
			return sprintf('%03d', (int) round($version * 10));
		}
		return sprintf('%02d%d', (int) round($version * 10), $revision);
	}

	/**
	 * Society codes are 3 digits; publisher IPI name numbers 11 digits; "ALL" stays.
	 */
	private static function formatCode(string $code): string
	{
		$code = strtoupper(trim($code));
		if ($code === 'ALL' || $code === '') {
			return 'ALL';
		}
		if (ctype_digit($code)) {
			return strlen($code) > 3 ? str_pad($code, 11, '0', STR_PAD_LEFT) : str_pad($code, 3, '0', STR_PAD_LEFT);
		}
		return $code;
	}


	/**
	 * ==============================================
	 * FILE NAME PARSING
	 * ==============================================
	 */
	public function parseFilename(string $Filename)
	{
		$Filename = trim(basename($Filename));
		if ($Filename === '') {
			throw new ParseException('Empty filename');
		}
		$dot = strrpos($Filename, '.');
		$this->FilenameBase = $dot === false ? $Filename : substr($Filename, 0, $dot);
		$this->FilenameExtension = $dot === false ? '' : substr($Filename, $dot + 1);

		$base = str_replace(' ', '', $this->FilenameBase);
		if (preg_match('/^CRD(\d{8})(\d{6})(.*)$/i', $base, $m)) {
			$this->CreatedAt = \DateTimeImmutable::createFromFormat('YmdHis', $m[1] . $m[2]) ?: null;
			$rest = $m[3];
			// an 11-digit receiver (publisher IPNN) is preferred over a 3-digit one followed by digits of free text
			if (preg_match('/^(ALL|\d{11}|\d{3})(\d{3})(.*)$/i', $rest, $r)) {
				$this->ReceiverCode = strtoupper($r[1]);
				$this->SenderCode = $r[2];
				$this->FilenameSuffix = $r[3];
			}
		}
		if (preg_match('/^(\d)(\d)(\d)$/', $this->FilenameExtension, $m)) {
			if ($m[1] === '0') {
				$this->Version = (float) ($m[2] . '.' . $m[3]); // "022" = 2.2
				$this->Revision = null;
			} else {
				$this->Version = (float) ($m[1] . '.' . $m[2]); // "305" = 3.0 revision 5, "030" = 3.0
				$this->Revision = (int) $m[3];
			}
		}

		return $this->getFilename();
	}


	/**
	 * ==============================================
	 * PARSING
	 * ==============================================
	 */

	/**
	 * Parse a CRD file from a stream resource. The stream is closed afterwards.
	 */
	public function parseFileStream($stream): Transmission
	{
		$contents = stream_get_contents($stream);
		fclose($stream);
		return $this->parseString($contents === false ? '' : $contents);
	}

	/**
	 * The CRD version and revision a file declares in its SDN version number (positions
	 * 115-119 of the SDN record): "0220" = 2.2 Rev0, "0300"/"0301" = 3.0 Rev0/Rev1,
	 * "03.05" = 3.0 Rev5. Returns [version, revision] or null when the file has no SDN.
	 */
	public static function detectVersion(string $contents): ?array
	{
		if (!preg_match('/^SDN.{111}(.{1,5})/m', $contents, $m)) {
			return null;
		}
		$value = trim(str_replace("\r", '', $m[1]));
		if (preg_match('/^(\d{2})\.(\d{2})$/', $value, $v)) {
			return [(float) ((int) $v[1] . '.0'), (int) $v[2]];
		}
		if (preg_match('/^(\d)(\d)(\d)(\d)$/', $value, $v)) {
			return [(float) ($v[2] . '.' . $v[3]), (int) $v[4]];
		}
		return null;
	}

	/**
	 * Parse a CRD file from a string.
	 */
	public function parseString(string $contents): Transmission
	{
		if (!$this->Transmission) {
			$detected = self::detectVersion($contents);
			if ($detected !== null) {
				[$this->Version, $this->Revision] = $detected;
			}
			$this->createTransmission();
		}
		$this->resetParserState();

		foreach (preg_split('/\r\n|\n|\r/', $contents) as $RecordLine) {
			$this->lineNumber++;
			$this->parseLine($RecordLine);
		}

		return $this->Transmission;
	}

	private function resetParserState(): void
	{
		$this->currentGroup = null;
		$this->currentTransactionGroup = null;
		$this->currentTransaction = null;
		$this->lineNumber = 0;
		$this->parseErrors = [];
	}

	private function fail(string $message)
	{
		$e = (new ParseException("Line {$this->lineNumber}: {$message}"))->setLineNumber($this->lineNumber);
		if ($this->strict) {
			throw $e;
		}
		$this->parseErrors[] = $e;
		return null;
	}

	private function lookup(string $table): LookupProcessor
	{
		return new LookupProcessor($this->Transmission::NAMESPACE . '\\' . $table);
	}

	/**
	 * Place one line of the file into the Transmission structure.
	 * Returns the record the line was parsed into, or null if the line was skipped.
	 */
	public function parseLine(string $LineText)
	{
		if (!$this->Transmission) {
			$this->createTransmission();
		}
		$LineText = rtrim($LineText, "\r\n\0");
		if (trim($LineText) === '') {
			return null; // blank lines are tolerated
		}
		if (strlen($LineText) < 3) {
			return $this->fail("Line too short to contain a record type");
		}

		$RecordType = strtoupper(substr($LineText, 0, 3));
		$HeaderType = $this->lookup('HeaderType')->findValue($RecordType);
		if (!$HeaderType) {
			return $this->fail("Unknown record type [{$RecordType}]");
		}

		switch ($HeaderType) {
			case BaseRecord::HEADER_TYPE_CONTROL_RECORD:
				return $this->parseControlRecord($RecordType, $LineText);
			case BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD:
				return $this->parseTransactionHeaderRecord($RecordType, $LineText);
			case BaseRecord::HEADER_TYPE_DETAIL_RECORD:
				return $this->parseDetailRecord($RecordType, $LineText);
		}

		return $this->fail("Unhandled header type for [{$RecordType}]");
	}

	private function parseControlRecord(string $RecordType, string $LineText)
	{
		switch ($RecordType) {
			case 'HDR':
				$Record = $this->Transmission->__getRecord('HDR');
				$Record->parseData($LineText);
				$this->copyHeaderToTransmission($Record);
				return $Record;

			case 'TRL':
				$Record = $this->Transmission->__getRecord('TRL');
				$Record->parseData($LineText);
				$this->currentGroup = null;
				$this->currentTransactionGroup = null;
				$this->currentTransaction = null;
				return $Record;

			case 'GRH':
				$TransactionType = strtoupper(substr($LineText, 3, 3));
				if (!$this->lookup('TransactionType')->findValue($TransactionType)) {
					return $this->fail("GRH has unknown transaction type [{$TransactionType}]");
				}
				$this->currentGroup = $this->Transmission->createGroup($TransactionType);
				$this->currentTransactionGroup = null;
				$this->currentTransaction = null;

				$Record = $this->currentGroup->__getRecord('GRH');
				$Record->parseData($LineText);
				return $Record;

			case 'GRT':
				if (!$this->currentGroup) {
					return $this->fail("GRT without a preceding GRH");
				}
				$Record = $this->currentGroup->__getRecord('GRT');
				$Record->parseData($LineText);
				$this->currentGroup = null;
				$this->currentTransactionGroup = null;
				$this->currentTransaction = null;
				return $Record;
		}

		return $this->fail("Unknown control record [{$RecordType}]");
	}

	private function parseTransactionHeaderRecord(string $RecordType, string $LineText)
	{
		if (!$this->currentGroup) {
			return $this->fail("Transaction header [{$RecordType}] outside of a group");
		}

		$GroupType = $this->currentGroup->getTransactionType();
		if ($RecordType !== $GroupType) {
			return $this->fail("Transaction header [{$RecordType}] does not match group type [{$GroupType}]");
		}

		$this->currentTransactionGroup = $this->currentGroup->createTransactionGroup();
		$this->currentTransaction = $this->currentTransactionGroup->getTransaction();
		$this->currentTransaction->parseData($LineText);

		if ($RecordType === 'SDN') {
			$this->adoptRevision($this->currentTransaction->getVersionNumber());
		}
		return $this->currentTransaction;
	}

	/**
	 * Align the transmission's revision with the SDN version number when the version knows it.
	 */
	private function adoptRevision($versionNumber): void
	{
		$class = get_class($this->Transmission);
		if (method_exists($class, 'revisionForVersionNumber')) {
			$revision = $class::revisionForVersionNumber(is_string($versionNumber) ? $versionNumber : null);
			if ($revision !== null) {
				$this->Transmission->setRevision($revision);
			}
		}
	}

	private function parseDetailRecord(string $RecordType, string $LineText)
	{
		if (!$this->currentTransaction) {
			return $this->fail("Detail record [{$RecordType}] outside of a transaction");
		}

		$method = 'create' . $RecordType . 'Record';
		if (!method_exists($this->currentTransaction, $method)) {
			return $this->fail(sprintf("A %s transaction cannot contain [%s] records", $this->currentTransaction->getRecordType(), $RecordType));
		}

		$Record = $this->currentTransaction->$method();
		$Record->parseData($LineText);
		return $Record;
	}

	/**
	 * Mirror the parsed HDR into the Transmission's sender entity / config.
	 */
	private function copyHeaderToTransmission($HDR): void
	{
		$creation = $HDR->getCreationDate();
		$transmission = $HDR->getTransmissionDate();
		$config = [];
		if ($creation instanceof \DateTimeInterface) {
			$time = $HDR->getCreationTime();
			$config['CreationDate'] = \DateTime::createFromFormat(
				'Ymd His',
				$creation->format('Ymd') . ' ' . (is_int($time) ? sprintf('%02d%02d%02d', intdiv($time, 3600), intdiv($time % 3600, 60), $time % 60) : '000000'),
			) ?: null;
		}
		if ($transmission instanceof \DateTimeInterface) {
			$config['TransmissionDate'] = \DateTime::createFromFormat('Ymd', $transmission->format('Ymd')) ?: null;
		}
		if ($config) {
			$this->Transmission->setConfig($config);
		}

		if ($HDR->getSenderType()) {
			$this->Transmission->setSenderType($HDR->getSenderType());
		}
		if ($HDR->getSenderID() !== null) {
			$this->Transmission->setSenderID($HDR->getSenderID());
		}
		if ($HDR->getSenderName()) {
			$this->Transmission->setSenderName($HDR->getSenderName());
		}
		if ($this->SenderCode !== '') {
			$this->Transmission->setSenderSocietyCode($this->SenderCode);
		}
		if ($this->ReceiverCode !== '') {
			$this->Transmission->setReceiverSocietyCode($this->ReceiverCode);
		}
	}
}
