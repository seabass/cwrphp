<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\TransactionHeaderRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\LookupProcessor;

final class ACK extends \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord
{
	use PrefixHeader;

	public function __construct(\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup)
	{
		parent::__construct('ACK');

		$this->TransactionGroup = $TransactionGroup;


		// Create Records and Structures (in order of export)

		$this->_addRecord('MSGRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// The transaction this ACK refers to may follow (AGR, NWR, REV or EXC)
		$this->_addRecord('AGRRecord', null);
		$this->_addRecord('NWRRecord', null);
		$this->_addRecord('REVRecord', null);
		$this->_addRecord('EXCRecord', null);

		// Create DataElements
		$this->addPrefixData();



		$this->_addField('CreationDate', [
			"Name"			=> "Creation Date",
			"Start"			=> 20,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Creation Date of the original file that contained the transaction to which this ACK applies.",
		]);
		$this->_addField('CreationTime', [
			"Name"			=> "Creation Time",
			"Start"			=> 28,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Creation Time of the original file that contained the transaction to which this ACK applies.",
		]);
		$this->_addField('OriginalGroupID', [
			"Name"			=> "Original Group ID",
			"Start"			=> 34,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Group ID within which the original transaction to which this ACK applies. Note that if the ACK is a result of a HDR or TRL record problem, set this field to zeroes.",
		]);
		$this->_addField('OriginalTransactionSequenceNumber', [
			"Name"			=> "Original Transaction Sequence #",
			"Start"			=> 39,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Transaction Sequence # of the original transaction to which this ACK applies. Note that if the ACK is a result of a HDR or TRL record problem, set this field to zeroes.",
		]);
		$this->_addField('OriginalTransactionType', [
			"Name"			=> "Original Transaction Type",
			"Start"			=> 47,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Transaction Type of the original transaction to which this ACK applies. Note that if the ACK is a result of a HDR or TRL record problem, set this field to HDR or TRL (whichever is applicable).",
		]);
		$this->_addField('CreationTitle', [
			"Name"			=> "Creation Title",
			"Start"			=> 50,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The creation title as delivered by the submitter (i.e. the title of the musical work or audio visual production…). This field is required if the ACK is in response to an NWR or REV transaction.",
		]);
		$this->_addField('SubmitterCreationNumber', [
			"Name"			=> "Submitter Creation #",
			"Start"			=> 110,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The unique identifier assigned by the original submitter to this work. This field is required if the ACK is in response to a transaction.",
		]);
		$this->_addField('RecipientCreationNumber', [
			"Name"			=> "Recipient Creation #",
			"Start"			=> 130,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The unique identifier assigned by the recipient to this work. This field is required if the ACK is in response to a transaction and if the transaction status indicates that the recipient has accepted the work.",
		]);
		$this->_addField('ProcessingDate', [
			"Name"			=> "Processing Date",
			"Start"			=> 150,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date this transaction or file was formally processed by the recipient.",
		]);
		$this->_addField('TransactionStatus', [
			"Name"			=> "Transaction Status",
			"Start"			=> 158,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The current status of this transaction. Values for this field reside in the Transaction Status Table.",
			"LookupTable"	=> "TransactionStatus",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function countMSGRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['MSGRecords']);
	}
	public function createMSGRecord()
	{
		$MSG = $this->TransactionGroup->createDetailRecord('MSG', $this);
		$MSG->setTransactionSequenceNumber($this->countMSGRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['MSGRecords'][] = $MSG;
		return $MSG;
	}

	private function attachEmbeddedTransaction(string $RecordType)
	{
		$Record = $this->TransactionGroup->attachEmbeddedTransactionHeader($RecordType);
		$this->_data[Model::MODEL_TYPE_RECORD][$RecordType . 'Record'] = $Record;
		return $Record;
	}
	public function createAGRRecord()
	{
		return $this->attachEmbeddedTransaction('AGR');
	}
	public function createNWRRecord()
	{
		return $this->attachEmbeddedTransaction('NWR');
	}
	public function createREVRecord()
	{
		return $this->attachEmbeddedTransaction('REV');
	}
	public function createEXCRecord()
	{
		return $this->attachEmbeddedTransaction('EXC');
	}
	public function getEmbeddedTransaction()
	{
		foreach (['AGR', 'NWR', 'REV', 'EXC'] as $t) {
			if ($this->_data[Model::MODEL_TYPE_RECORD][$t . 'Record']) {
				return $this->_data[Model::MODEL_TYPE_RECORD][$t . 'Record'];
			}
		}
		return null;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setCreationDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CreationDate']->setValue($value);
		return $this;
	}
	public function setCreationTime($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CreationTime']->setValue($value);
		return $this;
	}
	public function setOriginalTransactionSequenceNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OriginalTransactionSequenceNumber']->setValue($value);
		return $this;
	}
	public function setOriginalTransactionType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OriginalTransactionType']->setValue($value);
		return $this;
	}
	public function setCreationTitle($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CreationTitle']->setValue($value);
		return $this;
	}
	public function setSubmitterCreationNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterCreationNumber']->setValue($value);
		return $this;
	}
	public function setRecipientCreationNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecipientCreationNumber']->setValue($value);
		return $this;
	}
	public function setProcessingDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ProcessingDate']->setValue($value);
		return $this;
	}
	public function setTransactionStatus($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TransactionStatus']->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getCreationDate($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CreationDate']->getRawValue();
	}
	public function getCreationTime($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CreationTime']->getRawValue();
	}
	public function getOriginalTransactionSequenceNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OriginalTransactionSequenceNumber']->getRawValue();
	}
	public function getOriginalTransactionType($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OriginalTransactionType']->getRawValue();
	}
	public function getCreationTitle($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CreationTitle']->getRawValue();
	}
	public function getSubmitterCreationNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubmitterCreationNumber']->getRawValue();
	}
	public function getRecipientCreationNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecipientCreationNumber']->getRawValue();
	}
	public function getProcessingDate($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ProcessingDate']->getRawValue();
	}
	public function getTransactionStatus($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TransactionStatus']->getRawValue();
	}



	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 4.1 ACK)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::record(1)->tr()
				->describe('The combination of Creation Date and Creation Time must match the same fields found on the HDR record of a file generated by the submitter.')
				->external("the submitter's original file"),

			Edit::record(2)->tr()
				->describe('The combination of Original Group Number and Transaction Sequence # must be valid within the file referred to by Creation Date and Creation Time.')
				->external("the submitter's original file"),

			Edit::record(3)->tr()
				->describe('Original Transaction Type must match the transaction referred to by the combination of Creation Date, Creation Time, Original Group #, and Original Transaction Sequence #.')
				->external("the submitter's original file"),

			Edit::field(4, 'CreationTitle')->tr()
				->describe('Creation Title must match the corresponding title associated with the Submitter Creation #.')
				->when(fn(ACK $r) => !$r->field('CreationTitle')->isEmpty())
				->external("the submitter's work database"),

			Edit::field(5, 'SubmitterCreationNumber')->tr()
				->describe("Submitter Creation # must match an entry in the submitter's data base.")
				->when(fn(ACK $r) => !$r->field('SubmitterCreationNumber')->isEmpty())
				->external("the submitter's work database"),

			Edit::field(6, 'RecipientCreationNumber')->tr()
				->describe("If entered, Recipient Creation # must match an entry in the recipient's data base.")
				->when(fn(ACK $r) => !$r->field('RecipientCreationNumber')->isEmpty())
				->external("the recipient's work database"),

			Edit::field(7, 'ProcessingDate')->tr()
				->describe('Processing Date must be a valid date.')
				->mustBeEntered()->mustBeValidDate(),

			Edit::field(8, 'TransactionStatus')->tr()
				->describe('Transaction Status must match an entry in the Transaction Status table.')
				->mustBeEntered()->mustMatchLookup(),

			Edit::field(9, 'CreationTitle')->tr()
				->describe('Creation Title is required if the ACK is in response to an NWR or REV transaction.')
				->when(fn(ACK $r) => in_array($r->field('OriginalTransactionType')->getRawValue(), ['NWR', 'REV'], true))
				->mustBeEntered(),

			Edit::field('OTT', 'OriginalTransactionType')->tr()
				->describe('Original Transaction Type must be a transaction type, HDR or TRL.')
				->mustBeEntered()->mustBeIn(['AGR', 'NWR', 'REV', 'ISW', 'EXC', 'ACK', 'HDR', 'TRL']),
		];
	}

	public function transactionEdits(): array
	{
		return [
			Edit::transaction(2)->tr()
				->describe('The ACK transaction must be followed by one of NWR, REV, or AGR transactions.')
				->when(fn($tg) => !in_array($tg->getTransaction()->field('OriginalTransactionType')->getRawValue(), ['HDR', 'TRL'], true))
				->check(fn($tg) => count($tg->getDetailRecordsOfType('NWR', 'REV', 'AGR')) >= 1),

			Edit::transaction(3)->tr()
				->describe('The EXC transaction must follow an NWR or REV transaction within the ACK transaction.')
				->when(fn($tg) => count($tg->getDetailRecordsOfType('EXC')) > 0)
				->check(function ($tg) {
					$seen = false;
					foreach ($tg->getDetailRecords() as $record) {
						if (in_array($record->getRecordType(), ['NWR', 'REV'], true)) {
							$seen = true;
						} elseif ($record->getRecordType() === 'EXC' && !$seen) {
							return false;
						}
					}
					return true;
				}),
		];
	}
}
