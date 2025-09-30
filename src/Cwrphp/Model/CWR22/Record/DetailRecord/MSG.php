<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

final class MSG extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $ACK;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\ACK &$ACK,
	) {
		parent::__construct('MSG');

		$this->TransactionGroup = $TransactionGroup;
		$this->ACK = $ACK;



		// Controlled_Publisher_Info[]
		$this->_addRecord('AGRRecord', null);
		$this->_addRecord('NWRRecord', null);
		$this->_addRecord('REVRecord', null);
		$this->_addRecord('EXCRecord', null);


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('RecordPrefix', [
			"Name"			=> "Record Prefix",
			"Start"			=> 1,
			"Size"			=> 19,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = MSG (Message)",
		]);

		$this->_addField('MessageType', [
			"Name"			=> "Message Type",
			"Start"			=> 20,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates whether this information is a warning, error, or for information only. Values are F = Field Rejected, R = Record Rejected, T = Transaction Rejected, G = Group Rejected, E = Entire File Rejected",
			"LookupTable"	=> "MessageType",
		]);

		$this->_addField('OriginalRecordSequenceNumber', [
			"Name"			=> "Original Record Sequence #",
			"Start"			=> 21,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Record Sequence Number within the transaction associated with this acknowledgment that caused the generation of this message.",
			"DynamicValue"	=> fn() => $this->ACK->getOriginalTransactionSequenceNumber(),
		]);

		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 29,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The record type within the original transaction that caused generation of this message.",
		]);

		$this->_addField('MessageLevel', [
			"Name"			=> "Message Level",
			"Start"			=> 31,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The level of editing that was responsible for generation of this message. Values are E = Entire File, G = Group, T = Transaction, R = Record, F = Field.",
			"LookupTable"	=> "MessageLevel",
		]);

		$this->_addField('ValidationNumber', [
			"Name"			=> "Validation Number",
			"Start"			=> 33,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Identifies the specific edit condition that generated this message. Note that the combination of Record Type, Message Level, and Validation Number points back to a condition within this document.",
		]);

		$this->_addField('MessageText', [
			"Name"			=> "Message Text",
			"Start"			=> 36,
			"Size"			=> 150,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The text associated with this message.",
		]);



		return $this;
	}



	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function createAGRRecord()
	{
		$AGR = $this->TransactionGroup->createDetailRecord('AGR', $this);
		//$AGR->setTransactionSequenceNumber($this->countAGRRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['AGRRecord'] = $AGR;
		return $AGR;
	}
	public function createNWRRecord()
	{
		$NWR = $this->TransactionGroup->createDetailRecord('NWR', $this);
		//$NWR->setTransactionSequenceNumber($this->countNWRRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['NWRRecord'] = $NWR;
		return $NWR;
	}
	public function createREVRecord()
	{
		$REV = $this->TransactionGroup->createDetailRecord('REV', $this);
		//$REV->setTransactionSequenceNumber($this->countREVRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['REVRecord'] = $REV;
		return $REV;
	}
	public function createEXCRecord()
	{
		$EXC = $this->TransactionGroup->createDetailRecord('EXC', $this);
		//$EXC->setTransactionSequenceNumber($this->countEXCRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['EXCRecord'] = $EXC;
		return $EXC;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setRecordPrefix($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordPrefix']->setValue($value);
		return $this;
	}
	public function setMessageType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MessageType']->setValue($value);
		return $this;
	}
	public function setOriginalRecordSequenceNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OriginalRecordSequenceNumber']->setValue($value);
		return $this;
	}
	public function setRecordType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordType']->setValue($value);
		return $this;
	}
	public function setMessageLevel($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MessageLevel']->setValue($value);
		return $this;
	}
	public function setValidationNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ValidationNumber']->setValue($value);
		return $this;
	}
	public function setMessageText($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MessageText']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getRecordPrefix()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordPrefix']->getRawValue();
	}
	public function getMessageType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MessageType']->getRawValue();
	}
	public function getOriginalRecordSequenceNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OriginalRecordSequenceNumber']->getRawValue();
	}
	public function getRecordType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordType']->getRawValue();
	}
	public function getMessageLevel()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MessageLevel']->getRawValue();
	}
	public function getValidationNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ValidationNumber']->getRawValue();
	}
	public function getMessageText()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MessageText']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{

		/**
		 * 1. Message Type must be entered and must be equal to “F”, “R”, “T”, “G” or “E”. (TR)
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "MessageType",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Message Type must be entered and must be equal to “F”, “R”, “T”, “G” or “E”. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In(["F", "R", "T", "G", "E"]),
			),
		]);


		/**
		 * 2. Original Record Sequence # must correspond to a value contained within the transaction that caused the generation of this message. (TR)
		 */
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "MessageType",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Original Record Sequence # must correspond to a value contained within the transaction that caused the generation of this message. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals($this->ACK->getOriginalTransactionSequenceNumber()),
			),
		]);


		/**
		 * 3. Message Level must be equal to “F”, “R”, “T”, “G” or “E”. (TR)
		 */
		$this->addFieldLevelValidationRule(3, [
			"FieldName"		=> "MessageLevel",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Message Level must be equal to “F”, “R”, “T”, “G” or “E”. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In(["F", "R", "T", "G", "E"]),
			),
		]);


		/**
		 * 4. Message Text must be entered and must correspond to the validation referenced by Record Type, Message Level, and Validation Number within this document. (TR)
		 */
		$this->addFieldLevelValidationRule(4, [
			"FieldName"		=> "MessageText",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Message Text must be entered and must correspond to the validation referenced by Record Type, Message Level, and Validation Number within this document. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);


		/**
		 * 5. Record Type must be entered, and must correspond to the record being validated. (TR)
		 */
		$this->addFieldLevelValidationRule(5, [
			"FieldName"		=> "RecordType",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Record Type must be entered, and must correspond to the record being validated. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);


		/**
		 * 6. Validation Number must be entered and must refer to a validation in this document. (TR)
		 */
		$this->addFieldLevelValidationRule(6, [
			"FieldName"		=> "ValidationNumber",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Validation Number must be entered and must refer to a validation in this document. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);



	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
