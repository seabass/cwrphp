<?php

declare(strict_types=1);

namespace Cwrphp\System;

use Cwrphp\Traits\ConfigTrait;
use Cwrphp\LookupProcessor;
use Cwrphp\TransmissionApp;
use Cwrphp\Exception\ParseException;
use Cwrphp\Exception\StructureException;

/**
 * File naming and parsing of CWR files.
 *
 * Filename: CWyynnnnsss_rrr.Vxx
 *   CW   identifies a CWR file
 *   yy   year
 *   nnnn sequence # assigned by the publisher
 *   sss  sender (2 or 3 char code for publisher, or the 3 digit code for society)
 *   rrr  receiver (2 or 3 char code for publisher, or the 3 digit code for society)
 *   Vxx  version
 */
class FileInterface extends \Cwrphp\Root
{
	private $Transmission;

	private string $FilenameBase = '';
	private string $FilenameExtension = '';

	private int $Year = 0; // 2 digits
	private int $SequenceNumber = 0; // int, no leading zeroes
	private string $SenderSocietyCode = '';
	private string $ReceiverSocietyCode = '';
	private ?float $Version = null; // CWR version from the extension, eg 2.1 or 2.2

	// --- parser state
	private ?object $currentGroup = null;
	private ?object $currentTransactionGroup = null;
	private ?object $currentTransaction = null;
	/**
	 * Records parsed within the current transaction, in file order (used to find a parent for detail records).
	 */
	private array $currentTransactionRecords = [];
	private int $lineNumber = 0;
	/**
	 * @var ParseException[] non-fatal problems collected while parsing (when not in strict mode)
	 */
	private array $parseErrors = [];
	private bool $strict = true;
	/**
	 * Set when an older file version is parsed with a newer model
	 */
	private ?float $modelVersionFallback = null;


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
	public function setTransmission(\Cwrphp\Model\Transmission $Transmission)
	{
		$this->Transmission = $Transmission;
		return $this;
	}
	public function getTransmission()
	{
		return $this->Transmission;
	}
	/**
	 * Create a Transmission for the file version detected from the filename (2.1 and 2.2 have
	 * their own models). An older version (2.0) is parsed with the oldest implemented model
	 * that is newer than it, since CWR 2.x revisions only append fields; the HDR/GRH version
	 * fields keep the file's values.
	 */
	public function createTransmission()
	{
		$version = $this->Version;
		if ($version !== null && !TransmissionApp::isCwrVersionImplemented($version)) {
			if ($version > TransmissionApp::getLatestImplementedCwrVersion()) {
				throw new \Cwrphp\Exception\ConfigurationException("CWR version {$version} is newer than the implemented versions");
			}
			$newer = array_filter(TransmissionApp::getImplementedCwrVersions(), fn($v) => $v > $version);
			$this->modelVersionFallback = (float) min($newer);
			$version = $this->modelVersionFallback;
		}
		$TransmissionApp = new TransmissionApp($version);
		$this->Transmission = $TransmissionApp->Transmission;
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
	public function getModelVersionFallback(): ?float
	{
		return $this->modelVersionFallback;
	}


	/**
	 * ==============================================
	 * GETTERS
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
		return $this->getFilenameBase() . '.' . $this->getFilenameExtension();
	}
	public function getYear()
	{
		return $this->Year;
	}
	public function getSequenceNumber()
	{
		return $this->SequenceNumber;
	}
	public function getSenderSocietyCode()
	{
		return $this->SenderSocietyCode;
	}
	public function getReceiverSocietyCode()
	{
		return $this->ReceiverSocietyCode;
	}
	public function getVersion()
	{
		return $this->Version;
	}


	/**
	 * ==============================================
	 * SETTERS, manual
	 * ==============================================
	 */
	public function setSequenceNumber(int $SequenceNumber)
	{
		$this->SequenceNumber = $SequenceNumber;
		return $this;
	}
	public function setReceiverSocietyCode(string $code)
	{
		$this->ReceiverSocietyCode = $code;
		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS / FROM TRANSMISSION
	 * ==============================================
	 */
	public function setFilenameBaseFromTransmission()
	{
		if (!$this->Transmission) {
			throw new StructureException('No Transmission set on FileInterface');
		}

		$HDR_Record = $this->Transmission->__getRecord('HDR');

		$this->Year = (int) substr($HDR_Record->__getFieldFormattedValue('CreationDate'), 2, 2);
		$this->SenderSocietyCode = (string) $this->Transmission->getSenderSocietyCode();
		$receiver = (string) $this->Transmission->getReceiverSocietyCode();
		if ($receiver !== '') {
			$this->ReceiverSocietyCode = $receiver;
		}
		if ($this->ReceiverSocietyCode === '') {
			$this->ReceiverSocietyCode = '000'; // "if the same file is being sent to several societies, use 000"
		}

		$this->FilenameBase = sprintf(
			"CW%02d%04d%s_%s",
			$this->Year,
			$this->SequenceNumber,
			$this->SenderSocietyCode,
			ctype_digit($this->ReceiverSocietyCode) ? sprintf('%03d', (int) $this->ReceiverSocietyCode) : $this->ReceiverSocietyCode,
		);

		return $this->FilenameBase;
	}

	public function setFilenameExtensionFromTransmission()
	{
		if (!$this->Transmission) {
			throw new StructureException('No Transmission set on FileInterface');
		}

		$this->Version = method_exists($this->Transmission, 'getCwrVersion') ? $this->Transmission->getCwrVersion() : (float) $this->getConfig('CWR_VERSION');
		$this->FilenameExtension = sprintf("V%02d", (int) str_replace(".", "", (string) $this->Version));

		return $this->FilenameExtension;
	}

	public function setFilenameFromTransmission()
	{
		$this->setFilenameBaseFromTransmission();
		$this->setFilenameExtensionFromTransmission();
		return $this->getFilename();
	}


	/**
	 * ==============================================
	 * SETTERS / FROM Filename
	 * ==============================================
	 */
	public function parseFilename(string $Filename)
	{
		$Filename = trim(strtoupper(basename($Filename)));
		if ($Filename === '') {
			throw new ParseException('Empty filename');
		}
		$FilenameChunks = explode('.', $Filename);

		$this->FilenameBase = $FilenameChunks[0];

		// Some publishers add junk after the receiver code; split on "_"
		$FilenameBase_chunks = explode('_', $FilenameChunks[0]);

		if (substr($FilenameBase_chunks[0], 0, 2) === 'CW') {
			$this->Year = (int) substr($FilenameBase_chunks[0], 2, 2);
			$this->SequenceNumber = (int) substr($FilenameBase_chunks[0], 4, 4);
			$this->SenderSocietyCode = trim(substr($FilenameBase_chunks[0], 8));
			$this->ReceiverSocietyCode = trim($FilenameBase_chunks[1] ?? '');
		}

		$this->FilenameExtension = $FilenameChunks[1] ?? '';
		if (preg_match('/^V(\d)(\d)$/', $this->FilenameExtension, $m)) {
			$this->Version = (float) ($m[1] . '.' . $m[2]);
		}

		return $this->getFilename();
	}


	/**
	 * ==============================================
	 * PARSING
	 * ==============================================
	 */

	/**
	 * Parse a CWR file from a stream resource. The stream is closed afterwards.
	 */
	public function parseFileStream($stream)
	{
		if (!$this->Transmission) {
			$this->createTransmission();
		}
		$this->resetParserState();

		while (($RecordLine = fgets($stream)) !== false) {
			$this->lineNumber++;
			$this->parseLine($RecordLine);
		}
		fclose($stream);

		return $this->Transmission;
	}

	/**
	 * Parse a CWR file from a string.
	 */
	public function parseString(string $contents)
	{
		if (!$this->Transmission) {
			$this->createTransmission();
		}
		$this->resetParserState();

		foreach (preg_split('/\r\n|\n|\r/', $contents) as $RecordLine) {
			$this->lineNumber++;
			$this->parseLine($RecordLine);
		}

		return $this->Transmission;
	}

	private function resetParserState()
	{
		$this->currentGroup = null;
		$this->currentTransactionGroup = null;
		$this->currentTransaction = null;
		$this->currentTransactionRecords = [];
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

	/**
	 * Place one line of the file into the Transmission structure.
	 * Returns the Record the line was parsed into, or null if the line was skipped.
	 */
	public function parseLine(string $LineText)
	{
		$LineText = rtrim($LineText, "\r\n");
		if (trim($LineText) === '') {
			return null; // blank lines are tolerated
		}
		if (strlen($LineText) < 3) {
			return $this->fail("Line too short to contain a record type");
		}

		$RecordType = substr($LineText, 0, 3);
		$HeaderType = (new LookupProcessor('HeaderType'))->findValue($RecordType);
		if (!$HeaderType) {
			return $this->fail("Unknown record type [{$RecordType}]");
		}

		$BaseRecord = '\Cwrphp\Model\\' . $this->getCwrVersionNamespace() . '\Record\BaseRecord';

		switch ($HeaderType) {
			case constant($BaseRecord . '::HEADER_TYPE_CONTROL_RECORD'):
				return $this->parseControlRecord($RecordType, $LineText);

			case constant($BaseRecord . '::HEADER_TYPE_TRANSACTION_HEADER_RECORD'):
				return $this->parseTransactionHeaderRecord($RecordType, $LineText);

			case constant($BaseRecord . '::HEADER_TYPE_DETAIL_RECORD'):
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
				$this->currentTransactionRecords = [];
				return $Record;

			case 'GRH':
				$TransactionType = substr($LineText, 3, 3);
				if (!(new LookupProcessor('TransactionType'))->findValue($TransactionType)) {
					return $this->fail("GRH has unknown transaction type [{$TransactionType}]");
				}
				$this->currentGroup = $this->Transmission->createGroup($TransactionType);
				$this->currentTransactionGroup = null;
				$this->currentTransaction = null;
				$this->currentTransactionRecords = [];

				$Record = $this->currentGroup->__getRecord('GRH');
				$Record->parseData($LineText);
				return $Record;

			case 'GRT':
				if (!$this->currentGroup) {
					return $this->fail("GRT without a preceding GRH");
				}
				$Record = $this->currentGroup->__getRecord('GRT');
				$Record->parseData($LineText);
				$this->currentTransactionGroup = null;
				$this->currentTransaction = null;
				$this->currentTransactionRecords = [];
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

		if ($RecordType === $GroupType) {
			// A new transaction within the current group
			$this->currentTransactionGroup = $this->currentGroup->createTransactionGroup();
			$this->currentTransaction = $this->currentTransactionGroup->getTransaction();
			$this->currentTransaction->parseData($LineText);
			$this->currentTransactionRecords = [$this->currentTransaction];
			return $this->currentTransaction;
		}

		if ($GroupType === 'ACK' && $this->currentTransaction && in_array($RecordType, ['AGR', 'NWR', 'REV', 'EXC'], true)) {
			// AGR/NWR/REV/EXC embedded in an ACK transaction: same transaction, record sequence continues
			$method = 'create' . $RecordType . 'Record';
			$ACK = $this->currentTransactionGroup->getTransaction();
			if (!method_exists($ACK, $method)) {
				return $this->fail("ACK cannot embed [{$RecordType}]");
			}
			$Record = $ACK->$method();
			$Record->parseData($LineText);
			$this->currentTransactionRecords[] = $Record;
			return $Record;
		}

		return $this->fail("Transaction header [{$RecordType}] does not match group type [{$GroupType}]");
	}

	private function parseDetailRecord(string $RecordType, string $LineText)
	{
		if (!$this->currentTransaction) {
			return $this->fail("Detail record [{$RecordType}] outside of a transaction");
		}

		$method = 'create' . $RecordType . 'Record';

		// Walk back through the records of this transaction to find the closest parent that can hold this record
		for ($i = count($this->currentTransactionRecords) - 1; $i >= 0; $i--) {
			$parent = $this->currentTransactionRecords[$i];
			if (method_exists($parent, $method)) {
				$Record = $parent->$method();
				$Record->parseData($LineText);
				$this->currentTransactionRecords[] = $Record;
				return $Record;
			}
		}

		return $this->fail("No parent record found for detail record [{$RecordType}]");
	}

	/**
	 * Mirror the parsed HDR into the Transmission's sender entity / config.
	 */
	private function copyHeaderToTransmission($HDR)
	{
		$creation = $HDR->__getFieldRawValue('CreationDate');
		$transmission = $HDR->__getFieldRawValue('TransmissionDate');
		$config = [];
		if ($creation instanceof \DateTimeInterface) {
			$time = $HDR->__getFieldRawValue('CreationTime');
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

		// The HDR accessors read a CWR 2.2 Rev3 SenderIdentifier as its implied type and ID
		$senderType = $HDR->getSenderType();
		if ($senderType) {
			$this->Transmission->setSenderType($senderType);
		}
		$senderID = $HDR->getSenderID();
		if ($senderID) {
			$this->Transmission->setSenderID($senderID);
		}
		$senderName = $HDR->__getFieldRawValue('SenderName');
		if ($senderName) {
			$this->Transmission->setSenderName($senderName);
		}
		if ($this->SenderSocietyCode !== '') {
			$this->Transmission->setSenderSocietyCode($this->SenderSocietyCode);
		}
		if ($this->ReceiverSocietyCode !== '') {
			$this->Transmission->setReceiverSocietyCode($this->ReceiverSocietyCode);
		}
	}
}
