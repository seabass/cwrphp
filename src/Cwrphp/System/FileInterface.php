<?php

declare(strict_types=1);

namespace Cwrphp\System;

use Cwrphp\Trait\ConfigTrait;
use Cwrphp\LookupTable;
use Cwrphp\LookupProcessor;
use Cwrphp\TransmissionApp;

class FileInterface extends \Cwrphp\Root
{
	use ConfigTrait;

	private $Transmission;


	/**
	 * Filename
	 *
	 * CWyynnnnsss_rrr.Vxx

	 * CW – identifies a CWR file
	 * yy – identifies the year
	 * nnnn – is the sequence # assigned by the publisher
	 * sss – is the sender (2 or 3 char code for publisher, or the 3 digit code for society)
	 * rrr – is the receiver (2 or 3 char code for publisher, or the 3 digit code for society)
	 * Vxx – is the version
	 * */

	private string $FilenameBase;
	private string $FilenameExtension;


	private int $Year; // 2 digits
	private int $SequenceNumber; // int, no leading zeroes
	private string $SenderSocietyCode; // char 2-3
	private string $ReceiverSocietyCode; // char 2-3
	private float $Version; // CWR version from HDR, eg 2.1 or 2.2


	public function __construct()
	{
		parent::__construct();
		$this->initConfig();
	}


	/**
	 * =================================================================
	 * Transmission handling
	 * =================================================================
	 * Loads a Transmission into the model. Allows pulling information
	 *
	 * */

	public function setTransmission(\Cwrphp\Model\Transmission $Transmission)
	{
		$this->Transmission = $Transmission;
	}
	public function getTransmission()
	{
		return $this->Transmission;
	}
	public function createTransmission()
	{
		$TransmissionApp = $app = new TransmissionApp($this->Version);
		$this->Transmission = $TransmissionApp->Transmission;
		return $this->Transmission;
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


	/**
	 * ==============================================
	 * SETTERS, manual
	 * ==============================================
	 */
	public function setSequenceNumber(int $SequenceNumber)
	{
		$this->SequenceNumber = $SequenceNumber;
	}



	/**
	 * ==============================================
	 * SETTERS / FROM TRANSMISSION
	 * ==============================================
	 */

	public function setFilenameBaseFromTransmission()
	{
		if (!$this->Transmission) {
			return false;
		}

		$HDR_Record = $this->Transmission->__getRecord('HDR');

		$this->Year = (int) substr($HDR_Record->__getFieldFormattedValue('CreationDate'), 2, 2);
		$this->SenderSocietyCode = (string) $this->Transmission->getSenderSocietyCode();
		$this->ReceiverSocietyCode = (string) $this->Transmission->getReceiverSocietyCode();

		$this->FilenameBase = sprintf(
			"CW%s%04d%s_%03d",
			$this->Year,
			$this->SequenceNumber,
			$this->SenderSocietyCode,
			$this->ReceiverSocietyCode,
		);

		return $this->FilenameBase;
	}


	public function setFilenameExtensionFromTransmission()
	{
		if (!$this->Transmission) {
			return false;
		}

		$this->Version = (float) $this->getConfig('CWR_VERSION');
		$this->FilenameExtension = sprintf(
			"V%02d",
			str_replace(".", "", (string) $this->Version),
		);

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
		if (!$Filename) {
			return false;
		}
		$Filename = trim(strtoupper($Filename));
		$FilenameChunks = explode('.', $Filename);

		// Handle base
		$this->FilenameBase = $FilenameChunks[0];

		// chunking out _ as delimiter as some publishers add junk data to the end of the base name
		$FilenameBase_chunks = explode('_', $FilenameChunks[0]);

		// Test for CW prefix
		$CW = substr($FilenameBase_chunks[0], 0, 2);
		if ($CW === 'CW')
		{
			$this->Year = (int) substr($FilenameBase_chunks[0], 2, 2);
			$this->SequenceNumber = (int) substr($FilenameBase_chunks[0], 4, 4);
			$this->SenderSocietyCode = trim(substr($FilenameBase_chunks[0], 8));
			$this->ReceiverSocietyCode = trim($FilenameBase_chunks[1]);
		}


		// Handle extension
		$this->FilenameExtension = $FilenameChunks[1];
		$this->Version = (float) (intval(str_replace('V', '', $this->FilenameExtension)) / 10);

		return $this->getFilename();
	}


	public function parseFileStream($stream)
	{
		//$RecordLines = [];
		$ParsedRecordLines = [];
		$i = 0;
		while (($RecordLine = fgets($stream, 4096)) !== false) {
			//$RecordLines[$i] = $RecordLine;
			$ParsedRecordLines[$i] = $this->parseRawLine($RecordLine, $ParsedRecordLines);
			$i++;
		}
		fclose($stream);

	}




	/**
	 * Parsing is easy.
	 *
	 * We first detect the header and header type
	 * Control records get updated, as they are automatically created and attached to a transmission
	 *
	 * */
	private function parseRawLine(string $LineText, array $ParsedRecordLines = [])
	{
		if (!$LineText || strlen($LineText) < 3) {
			// Bad record, or no header
			return false;
		}

		// First, detect header
		$RecordType = substr($LineText, 0, 3);

		$LookupTable = new LookupProcessor('HeaderType');
		if ($LookupTable && $LookupTable instanceof \Cwrphp\LookupProcessor) {
			// Populated and returned, hopefully
			$Record = null;

			$HeaderType = $LookupTable->findValue($RecordType);

			$this->debug_printer($RecordType . ' : ' . $HeaderType . PHP_EOL);

			// ControlRecords are automatically during Transmission construction. They only need data populated

			$__versioned_BaseRecord_class_name = '\Cwrphp\\Model\\' . $this->getCwrVersionNamespace() . '\\Record\\BaseRecord';

			if ($HeaderType == constant($__versioned_BaseRecord_class_name . '::' . 'HEADER_TYPE_CONTROL_RECORD') && in_array($RecordType, ['HDR', 'TRL'])) {
				$Record = $this->Transmission->__getRecord($RecordType);
				$Record->parseData($LineText);

				if ($RecordType == 'HDR') {

					// Copy info to Transmission


					$this->Transmission->setConfig([
						'CreationDate' => $Record->__getFieldFormattedValue('CreationDate'),
						'TransmissionDate' => $Record->__getFieldFormattedValue('TransmissionDate'),
					]);


					$this->Transmission
						->setSenderType($Record->__getFieldFormattedValue('SenderType'))
						->setSenderID($Record->__getFieldFormattedValue('SenderID'))
						->setSenderName($Record->__getFieldFormattedValue('SenderName'))
						->setSenderSocietyCode($Record->__getFieldFormattedValue('SenderSocietyCode'))
						//->SenderSocietyCode($Record->__getFieldFormattedValue('SenderSocietyCode')) // ?

						->setReceiverType($Record->__getFieldFormattedValue('ReceiverType'))
						->setReceiverID($Record->__getFieldFormattedValue('ReceiverID'))
						->setReceiverName($Record->__getFieldFormattedValue('ReceiverName'))
						->setReceiverSocietyCode($Record->__getFieldFormattedValue('ReceiverSocietyCode'))
						//->ReceiverSocietyCode($Record->__getFieldFormattedValue('ReceiverSocietyCode')) // ?

					;
				}


			} elseif ($HeaderType == constant($__versioned_BaseRecord_class_name . '::' . 'HEADER_TYPE_CONTROL_RECORD') && in_array($RecordType, ['GRH', 'GRT'])) {
				if ($RecordType == 'GRH') {

					// Fuck this is messy TODO
					// Transmission->createGroup() requires knowing the TransactionType
					$TransactionType = (substr($LineText, 3, 3));
					$Group = $this->Transmission->createGroup($TransactionType);
					$TransactionGroup = $Group->createTransactionGroup();

					$Record = $Group->__getRecord('GRH');
					$Record->parseData($LineText);

					//echo $Record->__getFieldFormattedValue('GroupID');exit;

					/*
					$Record = $TransactionGroup->getTransaction();
					$Record->parseData($LineText);
					*/
				}
				if ($RecordType == 'GRT') {
					for ($i = sizeof($ParsedRecordLines) - 1; $i >= 0; $i--) {
						$GRHRecord = $ParsedRecordLines[$i];

						if ($GRHRecord && $GRHRecord->getRecordType() == 'GRH') {
							// Great, we found the current header

							$Group = $GRHRecord->getGroup();
							$Record = $Group->__getRecord('GRT');
							$Record->parseData($LineText);
						}

					}
				}


			} elseif ($HeaderType == constant($__versioned_BaseRecord_class_name . '::' . 'HEADER_TYPE_TRANSACTION_HEADER_RECORD')) {
				/**
				 * Transaction headers are tricky
				 * We need to find the previous GRH
				 * get the transaction, and apply the data parses to that
				 * TODO: use pointers; current Group?
				 * */

				for ($i = sizeof($ParsedRecordLines) - 1; $i >= 0; $i--) {
					$GRHRecord = $ParsedRecordLines[$i];

					if ($GRHRecord && $GRHRecord->getRecordType() == 'GRH') {
						// Great, we found the current header

						$TransactionGroup = $GRHRecord->getGroup()->getLatestTransactionGroup();
						$Record = $TransactionGroup->getTransaction();
						$Record->parseData($LineText);
					}

				}

			} else {
				// We traverse up previous Record Lines until we find a Model that has a supported function
				$method_name = 'create' . $RecordType . 'Record';
				for ($i = sizeof($ParsedRecordLines) - 1; $i >= 0; $i--) {
					$parent_Record = $ParsedRecordLines[$i];

					if ($parent_Record && method_exists($parent_Record, $method_name)) {
						// Create the record
						$Record = call_user_func([$ParsedRecordLines[$i], $method_name]);

						// Populate it
						$Record->parseData($LineText);

						// And return it
						return $Record;
						// break;
					}


				}
			}

			return $Record;


		} else {
			// parse error?
			return null;
		}

	}
}
