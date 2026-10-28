<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\ControlRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\Group;

/**
 * GRH: Group Header (CIS guidelines for EDI 2.1, SR09-0081 3.6).
 */
final class GRH extends BaseControlRecord
{
	private $Group;

	public function __construct(Group $Group)
	{
		parent::__construct('GRH');

		$this->Group = $Group;

		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "GRH = Group Header",
			"Value"			=> "GRH",
			"LookupTable"	=> "CRD22\\RecordType",
		]);
		$this->_addField('TransactionType', [
			"Name"			=> "Transaction Type",
			"Start"			=> 4,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of transactions included in this group. Values for this field reside in the Transaction Type table.",
			"LookupTable"	=> "CRD22\\TransactionType",
			"DynamicValue"	=> fn() => $this->Group->getTransactionType(),
		]);
		$this->_addField('GroupID', [
			"Name"			=> "Group ID",
			"Start"			=> 7,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A unique sequential number for this group within this file. Group ID shall start at 00001.",
			"DynamicValue"	=> fn() => $this->Group->getGroupID(),
		]);
		$this->_addField('VersionNumber', [
			"Name"			=> "Version Number",
			"Start"			=> 12,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the version of the previously referred to transaction type that will follow within this group. For CRD 2.2 set to 02.20 (CRD 3.0 replaced this field by a filler).",
			"DefaultValue"	=> "02.20",
		]);
		$this->_addField('BatchRequest', [
			"Name"			=> "Batch request",
			"Start"			=> 17,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "A unique sequential number to identify the group. This number is managed by the submitting society to identify the group among multiple submission files.",
		]);
		$this->_addField('SubmissionDistributionType', [
			"Name"			=> "Submission / Distribution type",
			"Start"			=> 27,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Indicates the type of contribution or distribution being made. Values can be found in the Submission / Distribution Type table (SF, SI, SO, DF, DI, DR).",
			"LookupTable"	=> "CRD22\\SubmissionDistributionType",
		]);

		return $this;
	}

	public function getGroup()
	{
		return $this->Group;
	}

	/**
	 * ==============================================
	 * SETTERS / GETTERS
	 * ==============================================
	 */
	public function setVersionNumber($value)
	{
		$this->field('VersionNumber')->setValue($value);
		return $this;
	}
	public function setBatchRequest($value)
	{
		$this->field('BatchRequest')->setValue($value);
		return $this;
	}
	public function setSubmissionDistributionType($value)
	{
		$this->field('SubmissionDistributionType')->setValue($value);
		return $this;
	}

	public function getTransactionType()
	{
		return $this->field('TransactionType')->getRawValue();
	}
	public function getGroupID()
	{
		return $this->field('GroupID')->getRawValue();
	}
	public function getVersionNumber()
	{
		return $this->field('VersionNumber')->getRawValue();
	}
	public function getBatchRequest()
	{
		return $this->field('BatchRequest')->getRawValue();
	}
	public function getSubmissionDistributionType()
	{
		return $this->field('SubmissionDistributionType')->getRawValue();
	}
}
