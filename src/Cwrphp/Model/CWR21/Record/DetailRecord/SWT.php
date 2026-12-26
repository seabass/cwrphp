<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\Territories;

/**
 * SWT: Writer Territory of Control (CWR 2.1 Rev8, 5.11)
 */
final class SWT extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	/**
	 * The SWR this territory record belongs to
	 */
	protected $Writer;

	public function __construct(
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR21\Record\DetailRecord\SWR_or_OWR &$Writer
	) {
		parent::__construct('SWT');

		$this->TransactionGroup = $TransactionGroup;
		$this->Writer = $Writer;

		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this writer. Must match the Interested Party # of the preceding SWR.",
			"DynamicValue"	=> fn() => $this->Writer->getInterestedPartyNumber(),
		]);
		$this->_addField('PRCollectionShare', [
			"Name"			=> "PR Collection Share",
			"Start"			=> 29,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for performance of the work which will be collected by (paid to) the writer within the above Territory. Within an SWT record, can be a range from 0 to 100.00.",
		]);
		$this->_addField('MRCollectionShare', [
			"Name"			=> "MR Collection Share",
			"Start"			=> 34,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for sales of CDs, Cassette Tapes, etc. in which the work is included which will be collected by (paid to) the writer. Within an SWT record, can be a range from 0 to 100.00.",
		]);
		$this->_addField('SRCollectionShare', [
			"Name"			=> "SR Collection Share",
			"Start"			=> 39,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for Synchronization rights to the work which will be collected by (paid to) the writer. Within an SWT record, can be a range from 0 to 100.00.",
		]);
		$this->_addField('InclusionExclusionIndicator', [
			"Name"			=> "Inclusion/Exclusion Indicator",
			"Start"			=> 44,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "This is a marker which shows whether the territory specified in this record is part of the territorial scope of the agreement or not. Possible entries are I (= territory included) and E (= territory excluded).",
			"LookupTable"	=> "InclusionExclusionIndicator",
		]);
		$this->_addField('TISNumericCode', [
			"Name"			=> "TIS Numeric Code",
			"Start"			=> 45,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A territory within which this writer has the right to collect payment for performance of this work. These values reside in the TIS Code Table.",
			"LookupTable"	=> "Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('SharesChange', [
			"Name"			=> "Shares change",
			"Start"			=> 49,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If the shares for the writer interest change as a result of sub-publication in this territory, set this field to “Y”.",
		]);
		$this->_addField('SequenceNumber', [
			"Name"			=> "Sequence #",
			"Start"			=> 50,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A sequential number assigned to each territory following an SWR.",
		]);

		return $this;
	}

	public function getWriter(): SWR_or_OWR
	{
		return $this->Writer;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setInterestedPartyNumber($value = null)
	{
		$this->field('InterestedPartyNumber')->setValue($value);
		return $this;
	}
	public function setPRCollectionShare($value = null)
	{
		$this->field('PRCollectionShare')->setValue($value);
		return $this;
	}
	public function setMRCollectionShare($value = null)
	{
		$this->field('MRCollectionShare')->setValue($value);
		return $this;
	}
	public function setSRCollectionShare($value = null)
	{
		$this->field('SRCollectionShare')->setValue($value);
		return $this;
	}
	public function setInclusionExclusionIndicator($value = null)
	{
		$this->field('InclusionExclusionIndicator')->setValue($value);
		return $this;
	}
	public function setTISNumericCode($value = null)
	{
		$this->field('TISNumericCode')->setValue($value);
		return $this;
	}
	public function setSharesChange($value = null)
	{
		$this->field('SharesChange')->setValue($value);
		return $this;
	}
	public function setSequenceNumber($value = null)
	{
		$this->field('SequenceNumber')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getInterestedPartyNumber()
	{
		return $this->field('InterestedPartyNumber')->getRawValue();
	}
	public function getPRCollectionShare()
	{
		return $this->field('PRCollectionShare')->getRawValue();
	}
	public function getMRCollectionShare()
	{
		return $this->field('MRCollectionShare')->getRawValue();
	}
	public function getSRCollectionShare()
	{
		return $this->field('SRCollectionShare')->getRawValue();
	}
	public function getInclusionExclusionIndicator()
	{
		return $this->field('InclusionExclusionIndicator')->getRawValue();
	}
	public function getTISNumericCode()
	{
		return $this->field('TISNumericCode')->getRawValue();
	}
	public function getSharesChange()
	{
		return $this->field('SharesChange')->getRawValue();
	}
	public function getSequenceNumber()
	{
		return $this->field('SequenceNumber')->getRawValue();
	}

	public function hasCollectionShares(): bool
	{
		return (int) $this->getPRCollectionShare() > 0 || (int) $this->getMRCollectionShare() > 0 || (int) $this->getSRCollectionShare() > 0;
	}

	/**
	 * Position (1-based) of this record among the territory records of its writer.
	 */
	public function positionUnderWriter(): int
	{
		$i = 0;
		foreach ($this->Writer->getTerritoryRecords() as $record) {
			$i++;
			if ($record === $this) {
				return $i;
			}
		}
		return 0;
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.1 Rev8, 5.11 SWT)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			// ---------------- Record level
			Edit::record(1)->tr()
				->describe('If the Inclusion/Exclusion Indicator is "I", at least one of PR Collection Share, MR Collection Share, or SR Collection Share must be greater than zero.')
				->when(fn(SWT $r) => $r->getInclusionExclusionIndicator() === 'I')
				->check(fn(SWT $r) => $r->hasCollectionShares()),

			Edit::record(2)->tr()
				->describe('Each Territory (TIS code) included on an SWT record can only be linked to one SWR for a given right (a territory may not be included twice for the same writer).')
				->when(fn(SWT $r) => $r->getInclusionExclusionIndicator() === 'I')
				->check(function (SWT $r) {
					foreach ($r->Writer->getTerritoryRecords() as $other) {
						if ($other === $r) {
							break;
						}
						if ($other->getInclusionExclusionIndicator() === 'I' && $other->getTISNumericCode() === $r->getTISNumericCode()) {
							return sprintf('Territory %s is included more than once for this writer', $r->getTISNumericCode());
						}
					}
					return true;
				}),

			Edit::record(3)->fr()
				->describe('If the Inclusion/Exclusion Indicator is "E", all Collection Shares must be set to zero.')
				->when(fn(SWT $r) => $r->getInclusionExclusionIndicator() === 'E')
				->check(fn(SWT $r) => !$r->hasCollectionShares()),

			Edit::record(4)->tr()->societies(Society::ASCAP)
				->describe('The first SWT record immediately following an SWR must have the "Inclusion/Exclusion Indicator" set to "I".')
				->when(fn(SWT $r) => $r->positionUnderWriter() === 1)
				->check(fn(SWT $r) => $r->getInclusionExclusionIndicator() === 'I'),

			// ---------------- Field level
			Edit::record(1)->tr()
				->describe('An SWT record must follow an SWR, NWN or SWT record.')
				->check(function (SWT $r) {
					$previous = $r->getPreviousRecord();
					return $previous && in_array($previous->getRecordType(), ['SWR', 'NWN', 'SWT'], true);
				}),

			Edit::field(2, 'InterestedPartyNumber')->tr()
				->describe('The Interested Party # must be entered and must be equal to the Interested Party # on the previous SWR record.')
				->mustBeEntered()
				->mustEqual(fn(SWT $r) => $r->Writer->getInterestedPartyNumber()),

			Edit::field(3, 'PRCollectionShare')->tr()
				->describe('PR Collection Share must be between 00000 (0%) and 10000 (100%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(4, 'MRCollectionShare')->tr()
				->describe('MR Collection Share must be between 00000 (0%) and 10000 (100%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(5, 'SRCollectionShare')->tr()
				->describe('SR Collection Share must be between 00000 (0%) and 10000 (100%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(6, 'TISNumericCode')->tr()
				->describe('TIS Numeric Code must be entered and must match an entry in the TIS database.')
				->mustBeEntered()
				->check(fn(SWT $r) => Territories::isKnown($r->getTISNumericCode())),

			Edit::field(7, 'InclusionExclusionIndicator')->tr()
				->describe('Inclusion/Exclusion Indicator must be entered and must be either "E" for excluded or "I" for included.')
				->mustBeEntered()->mustBeIn(['E', 'I']),

			Edit::field(8, 'SharesChange')->fr()->default('N')
				->describe('If Shares change is entered, it must be set to "Y" or "N".')
				->mustBeIn(['Y', 'N']),

			Edit::field(9, 'SequenceNumber')->rr()
				->describe('Sequence # must be present.')
				->mustBeEntered(),

			Edit::field(10, 'SequenceNumber')->rr()
				->describe('Sequence # must be 1 for the first SWT after an SWR and increment by 1 for each subsequent SWT.')
				->when(fn(SWT $r) => !$r->field('SequenceNumber')->isEmpty())
				->mustEqual(fn(SWT $r) => $r->positionUnderWriter()),
		];
	}
}
