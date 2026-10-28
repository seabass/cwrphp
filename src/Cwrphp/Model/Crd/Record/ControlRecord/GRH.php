<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Record\ControlRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\Crd\Structure\Group;
use Cwrphp\Validation\Edit;

/**
 * GRH: Group Header (CIS guidelines for EDI 2.1, SR09-0081 3.6; embedded in CRD 3.0 2.2.2).
 *
 * The version field at position 12 is "02.20" in CRD 2.2; CRD 3.0 Rev2 replaced it by a
 * filler (see Transmission::getGroupVersionNumber()).
 */
abstract class GRH extends BaseControlRecord
{
	protected $Group;

	public function __construct(Group $Group)
	{
		parent::__construct('GRH');

		$this->Group = $Group;
		$ns = $Group->getTransmission()::NAMESPACE;

		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "GRH = Group Header",
			"Value"			=> "GRH",
			"LookupTable"	=> $ns . "\\RecordType",
		]);
		$this->_addField('TransactionType', [
			"Name"			=> "Transaction Type",
			"Start"			=> 4,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of transactions included in this group. Values for this field reside in the Transaction Type table.",
			"LookupTable"	=> $ns . "\\TransactionType",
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
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the version of the previously referred to transaction type that will follow within this group (02.20 for CRD 2.2). CRD 3.0 Rev2 replaced this field by a filler, which should be left blank.",
			"DynamicValue"	=> fn() => $this->Group->getTransmission()->getGroupVersionNumber(),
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
			"LookupTable"	=> $ns . "\\SubmissionDistributionType",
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
		$this->field('VersionNumber')->disableDynamicValue();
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

	/**
	 * ==============================================
	 * VALIDATION (CIS guidelines for EDI 2.1, SR09-0081 3.6.3)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::field(1, 'TransactionType')->gr()
				->describe('Transaction Type must be entered and must match an entry in the Transaction Type table.')
				->mustBeEntered()->mustMatchLookup(),
			Edit::field(2, 'GroupID')->gr()
				->describe('Group ID must be entered, must start at 1, and must increment by 1 sequentially for each new group in the file.')
				->mustBeEntered()
				->check(function (GRH $r) {
					$i = 0;
					foreach ($r->Group->getTransmission()->getGroups() as $group) {
						$i++;
						if ($group === $r->Group) {
							return $r->getGroupID() === $i ? true : sprintf('Group ID %s found where %d was expected', $r->getGroupID(), $i);
						}
					}
					return true;
				}),
			Edit::field(4, 'VersionNumber')->gr()
				->describe('Version Number must match the CRD version of the file (02.20 for CRD 2.2; blank filler from CRD 3.0 Rev2, 03.00 before).')
				->check(function (GRH $r) {
					$expected = $r->Group->getTransmission()->getGroupVersionNumber();
					$actual = trim((string) $r->getVersionNumber());
					return $actual === ($expected ?? '') ? true : sprintf('Version Number "%s" does not match the expected "%s"', $actual, (string) $expected);
				}),
		];
	}
}
