<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR21\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Trait\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\LookupProcessor;

final class MSG extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $ACK;

	public function __construct(
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR21\Record\TransactionHeaderRecord\ACK &$ACK,
	) {
		parent::__construct('MSG');

		$this->TransactionGroup = $TransactionGroup;
		$this->ACK = $ACK;




		// Create DataElements
		$this->addPrefixData();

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

		$this->_addField('OriginalRecordType', [
			"Name"			=> "Original Record Type",
			"Start"			=> 29,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The record type within the original transaction that caused generation of this message.",
		]);

		$this->_addField('MessageLevel', [
			"Name"			=> "Message Level",
			"Start"			=> 32,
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
	 * SETTERS
	 * ==============================================
	 */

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
	public function setOriginalRecordType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OriginalRecordType']->setValue($value);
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

	public function getMessageType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MessageType']->getRawValue();
	}
	public function getOriginalRecordSequenceNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OriginalRecordSequenceNumber']->getRawValue();
	}
	public function getOriginalRecordType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OriginalRecordType']->getRawValue();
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
	 * VALIDATION (CWR 2.1 Rev8, 5.24 MSG)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::field(1, 'MessageType')->tr()
				->describe('Message Type must be entered and must be equal to "F", "R", "T", "G" or "E".')
				->mustBeEntered()->mustBeIn(['F', 'R', 'T', 'G', 'E']),

			Edit::field(2, 'OriginalRecordSequenceNumber')->tr()
				->describe('Original Record Sequence # must correspond to a value contained within the transaction that caused the generation of this message.')
				->mustBeEntered()->mustBeNumeric(),

			Edit::field(3, 'MessageLevel')->tr()
				->describe('Message Level must be equal to "F", "R", "T", "G" or "E".')
				->mustBeEntered()->mustBeIn(['F', 'R', 'T', 'G', 'E']),

			Edit::field(4, 'MessageText')->tr()
				->describe('Message Text must be entered and must correspond to the validation referenced by Record Type, Message Level, and Validation Number within this document.')
				->mustBeEntered(),

			Edit::field(5, 'OriginalRecordType')->tr()
				->describe('Record Type must be entered, and must correspond to the record being validated.')
				->mustBeEntered()
				->check(fn(MSG $r) => (new \Cwrphp\LookupProcessor('CWR21\\RecordType'))->findValue($r->field('OriginalRecordType')->getRawValue()) !== false),

			Edit::field(6, 'ValidationNumber')->tr()
				->describe('Validation Number must be entered and must refer to a validation in this document.')
				->mustBeEntered()
				->check(fn(MSG $r) => preg_match('/^\d{1,3}$/', trim((string) $r->field('ValidationNumber')->getRawValue())) === 1),
		];
	}
}
