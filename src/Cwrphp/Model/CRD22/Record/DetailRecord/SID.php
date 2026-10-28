<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;
use Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\SIN;

/**
 * SID: Society-specific Information Detail Record (CRD 2.2 Rev0, 7.2). Belongs to an SIN transaction.
 */
final class SID extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, SIN $Header)
	{
		parent::__construct('SID', $TransactionGroup, $Header);

		$this->_addField('SIDType', [
			"Name"			=> "SID type",
			"Start"			=> 20,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code agreed between the exchange parties to identify the type of SID detail record.",
		]);
		$this->_addField('ReferenceTransactionSequence', [
			"Name"			=> "Reference Transaction sequence",
			"Start"			=> 26,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Transaction sequence number of the transaction in this file to which the SID data relates; zero if not applicable.",
		]);
		$this->_addField('ReferenceRecordSequence', [
			"Name"			=> "Reference Record sequence",
			"Start"			=> 34,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Record sequence number of the detail record within the reference transaction in this file to which the SID data relates; zero if not applicable.",
		]);
		$this->_addField('ReferenceIdentifier', [
			"Name"			=> "Reference identifier",
			"Start"			=> 42,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier of this record.",
		]);
		$this->_addField('Payload', [
			"Name"			=> "Society-specific data",
			"Start"			=> 57,
			"Size"			=> 549,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fields, their contents, and validation rules from this point on are defined by agreement between the exchange partners.",
		]);

		return $this;
	}

	public function getSIN(): SIN
	{
		return $this->Header;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setSIDType($value = null)
	{
		$this->field('SIDType')->setValue($value);
		return $this;
	}
	public function setReferenceTransactionSequence($value = null)
	{
		$this->field('ReferenceTransactionSequence')->setValue($value);
		return $this;
	}
	public function setReferenceRecordSequence($value = null)
	{
		$this->field('ReferenceRecordSequence')->setValue($value);
		return $this;
	}
	public function setReferenceIdentifier($value = null)
	{
		$this->field('ReferenceIdentifier')->setValue($value);
		return $this;
	}
	public function setPayload($value = null)
	{
		$this->field('Payload')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getSIDType()
	{
		return $this->field('SIDType')->getRawValue();
	}
	public function getReferenceTransactionSequence()
	{
		return $this->field('ReferenceTransactionSequence')->getRawValue();
	}
	public function getReferenceRecordSequence()
	{
		return $this->field('ReferenceRecordSequence')->getRawValue();
	}
	public function getReferenceIdentifier()
	{
		return $this->field('ReferenceIdentifier')->getRawValue();
	}
	public function getPayload()
	{
		return $this->field('Payload')->getRawValue();
	}
}
