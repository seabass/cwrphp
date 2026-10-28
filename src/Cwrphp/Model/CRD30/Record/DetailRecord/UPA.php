<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\ACK;

/**
 * UPA: Unsuccessful Process Advice Detail Record (CRD 3.0 Rev5, 9.3). Belongs to an ACK transaction.
 */
final class UPA extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, ACK $Header)
	{
		parent::__construct('UPA', $TransactionGroup, $Header);

		$this->_addField('OriginalRecordType', [
			"Name"			=> "Original record type",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "CRD record code of the record in which the problem was encountered.",
			"LookupTable"	=> "CRD30\\RecordType",
		]);
		$this->_addField('OriginalTransactionSequence', [
			"Name"			=> "Original transaction sequence",
			"Start"			=> 23,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Transaction sequence number of the record at fault.",
		]);
		$this->_addField('OriginalRecordSequence', [
			"Name"			=> "Original record sequence",
			"Start"			=> 31,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Record sequence number of the record at fault.",
		]);
		$this->_addField('OriginalReferenceIdentifier', [
			"Name"			=> "Original reference identifier",
			"Start"			=> 39,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Value of the original transaction's reference identifier, if one was present.",
		]);
		$this->_addField('SocietyWorkIdentifier', [
			"Name"			=> "Society work identifier",
			"Start"			=> 54,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Unique identifier assigned to the work by the remitting society. Must be present if the UPA refers to an MWN transaction detail record.",
		]);
		$this->_addField('ColumnNumber', [
			"Name"			=> "Column number",
			"Start"			=> 68,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "At-fault column number (\"No\") in the CRD layout for the original record type.",
		]);
		$this->_addField('NameOfColumn', [
			"Name"			=> "Name of column",
			"Start"			=> 70,
			"Size"			=> 40,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "At-fault column name (\"Column Name\") in the CRD layout for the original record type.",
		]);
		$this->_addField('ErrorCode', [
			"Name"			=> "Error code",
			"Start"			=> 110,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Encoded error type, as per \"Error Types\" table.",
			"LookupTable"	=> "CRD30\\ErrorType",
		]);
		$this->_addField('ErrorDescription', [
			"Name"			=> "Error description",
			"Start"			=> 113,
			"Size"			=> 256,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "A narrative description of the error when the condition is not described by an \"error code\" value.",
		]);

		return $this;
	}

	public function getACK(): ACK
	{
		return $this->Header;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setOriginalRecordType($value = null)
	{
		$this->field('OriginalRecordType')->setValue($value);
		return $this;
	}
	public function setOriginalTransactionSequence($value = null)
	{
		$this->field('OriginalTransactionSequence')->setValue($value);
		return $this;
	}
	public function setOriginalRecordSequence($value = null)
	{
		$this->field('OriginalRecordSequence')->setValue($value);
		return $this;
	}
	public function setOriginalReferenceIdentifier($value = null)
	{
		$this->field('OriginalReferenceIdentifier')->setValue($value);
		return $this;
	}
	public function setSocietyWorkIdentifier($value = null)
	{
		$this->field('SocietyWorkIdentifier')->setValue($value);
		return $this;
	}
	public function setColumnNumber($value = null)
	{
		$this->field('ColumnNumber')->setValue($value);
		return $this;
	}
	public function setNameOfColumn($value = null)
	{
		$this->field('NameOfColumn')->setValue($value);
		return $this;
	}
	public function setErrorCode($value = null)
	{
		$this->field('ErrorCode')->setValue($value);
		return $this;
	}
	public function setErrorDescription($value = null)
	{
		$this->field('ErrorDescription')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getOriginalRecordType()
	{
		return $this->field('OriginalRecordType')->getRawValue();
	}
	public function getOriginalTransactionSequence()
	{
		return $this->field('OriginalTransactionSequence')->getRawValue();
	}
	public function getOriginalRecordSequence()
	{
		return $this->field('OriginalRecordSequence')->getRawValue();
	}
	public function getOriginalReferenceIdentifier()
	{
		return $this->field('OriginalReferenceIdentifier')->getRawValue();
	}
	public function getSocietyWorkIdentifier()
	{
		return $this->field('SocietyWorkIdentifier')->getRawValue();
	}
	public function getColumnNumber()
	{
		return $this->field('ColumnNumber')->getRawValue();
	}
	public function getNameOfColumn()
	{
		return $this->field('NameOfColumn')->getRawValue();
	}
	public function getErrorCode()
	{
		return $this->field('ErrorCode')->getRawValue();
	}
	public function getErrorDescription()
	{
		return $this->field('ErrorDescription')->getRawValue();
	}
}
