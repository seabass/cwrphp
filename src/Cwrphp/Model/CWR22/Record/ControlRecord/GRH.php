<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\ControlRecord;

use Cwrphp\Formatter\CwrFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Validation\Edit;

/**
 * GRH: Group Header (CWR 2.2 Rev2, 3.6)
 */
final class GRH extends \Cwrphp\Model\CWR22\Record\ControlRecord\BaseControlRecord
{
	private $Group;

	public function __construct(\Cwrphp\Model\CWR22\Structure\Group $Group)
	{
		parent::__construct('GRH');

		$this->Group = $Group;

		// Create DataElements
		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "GRH = Group Header",
			"Value"			=> "GRH",
			"LookupTable"	=> "RecordType",
		]);
		$this->_addField('TransactionType', [
			"Name"			=> "Transaction Type",
			"Start"			=> 4,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of transactions included in this group. Values for this field reside in the Transaction Type table.",
			"LookupTable"	=> 'TransactionType',
			"DynamicValue"	=> fn() => $this->Group->getTransactionType(),
		]);
		$this->_addField('GroupID', [
			"Name"			=> "Group ID",
			"Start"			=> 7,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A unique sequential number for this group within this file. Group ID should start at 00001.",
			"DynamicValue"	=> fn() => $this->Group->getGroupID(),
		]);

		// Version 2.10 fields
		$this->_addField('VersionNumber', [
			"Name"			=> "Version Number for this transaction type",
			"Start"			=> 12,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the version of the previously referred to transaction type that will follow within this group. For CWR version 2.2, set to 02.20",
			"DynamicValue"	=> fn() => CwrFormatter::formatCWRVersionForGRH($this->getConfig("CWR_VERSION")),
		]);
		$this->_addField('BatchRequest', [
			"Name"			=> "Batch request",
			"Start"			=> 17,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "A unique sequential number to identify the group. This number is managed by the submitter to identify the group among multiple submission files.",
		]);
		$this->_addField('SubmissionType', [
			"Name"			=> "Submission/Distribution type",
			"Start"			=> 27,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Set to blank - Not used for CWR",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS / GETTERS
	 * ==============================================
	 */

	public function setBatchRequest($value)
	{
		$this->field('BatchRequest')->setValue($value);
		return $this;
	}
	public function setSubmissionType($value)
	{
		$this->field('SubmissionType')->setValue($value);
		return $this;
	}

	public function getGroup()
	{
		return $this->Group;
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
	public function getSubmissionType()
	{
		return $this->field('SubmissionType')->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 3.6 GRH Field Level Validation)
	 * ==============================================
	 */

	/** 0-based position of this group within the transmission, or -1. */
	private function positionInFile($transmission): int
	{
		if (!$transmission) {
			return -1;
		}
		$i = 0;
		foreach ($transmission->__getStructure('Groups') as $group) {
			if ($group === $this->Group) {
				return $i;
			}
			$i++;
		}
		return -1;
	}

	public function edits(): array
	{
		return [
			Edit::field(1, 'TransactionType')->gr()
				->describe('Transaction Type must be entered and must match an entry in the Transaction Type table.')
				->mustBeEntered()->mustMatchLookup(),

			Edit::field(2, 'GroupID')->gr()
				->describe('Group ID must be entered, must start at 1, and must increment by 1 sequentially for each new group in the file.')
				->mustBeEntered()
				->check(function (GRH $r, $ctx) {
					$position = $r->positionInFile($ctx->getTransmission());
					return $position < 0 || $r->getGroupID() === $position + 1;
				}),

			// 3. GRH records must follow either a GRT record or an HDR record. (ER) - guaranteed by the structure/parser

			Edit::field(4, 'VersionNumber')->gr()
				->describe("For use of the CWR version 2 as described in this document, the Version Number must be '02.20' (or the version number of the CWR 2.x revision the file declares).")
				->mustEqual(function (GRH $r, $ctx) {
					$version = $ctx->getFileVersion();
					if ($version === null) {
						return '02.20';
					}
					return sprintf('%02d.%d0', (int) floor($version), (int) round(($version - floor($version)) * 10));
				}),

			Edit::field(5, 'TransactionType')->gr()
				->describe('Each Group Transaction type can only be used once per file.')
				->check(function (GRH $r, $ctx) {
					$transmission = $ctx->getTransmission();
					if (!$transmission) {
						return true;
					}
					foreach ($transmission->__getStructure('Groups') as $group) {
						if ($group !== $r->Group && $group->getTransactionType() === $r->Group->getTransactionType()) {
							return sprintf('Transaction type %s is used by more than one group', $r->Group->getTransactionType());
						}
					}
					return true;
				}),
		];
	}
}
