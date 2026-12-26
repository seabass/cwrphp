<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\Territories;

/**
 * SPT: Publisher Territory of Control / OPT: Publisher Non-Controlled Collection (CWR 2.2 Rev2, 5.7/5.8)
 *
 * One record per territory in which the publisher collects. Territories are TIS codes with
 * an inclusion/exclusion indicator, applied in file order.
 */
abstract class SPT_or_OPT extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	/**
	 * The SPU/OPU this territory record belongs to
	 */
	protected $Publisher;

	public function __construct(
		string $SPT_or_OPT,
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\SPU_or_OPU &$Publisher
	) {
		parent::__construct($SPT_or_OPT);

		$this->TransactionGroup = $TransactionGroup;
		$this->Publisher = $Publisher;

		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. Must match the Interested Party # of the preceding SPU/OPU.",
			"DynamicValue"	=> fn() => $this->Publisher->getInterestedPartyNumber(),
		]);
		$this->_addField('Constant', [
			"Name"			=> "Constant",
			"Start"			=> 29,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Set this field equal to spaces.",
		]);
		$this->_addField('PRCollectionShare', [
			"Name"			=> "PR Collection Share",
			"Start"			=> 35,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for performance of the work which will be collected by (paid to) the publisher within the above Territory. It can be a range from 0 to 50.00.",
		]);
		$this->_addField('MRCollectionShare', [
			"Name"			=> "MR Collection Share",
			"Start"			=> 40,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for sales of CDs, Cassette Tapes, etc. in which the work is included which will be collected by (paid to) the publisher. It can be a range from 0 to 100.00.",
		]);
		$this->_addField('SRCollectionShare', [
			"Name"			=> "SR Collection Share",
			"Start"			=> 45,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for Synchronization rights to the work which will be collected by (paid to) the publisher. It can be a range from 0 to 100.00.",
		]);
		$this->_addField('InclusionExclusionIndicator', [
			"Name"			=> "Inclusion/Exclusion Indicator",
			"Start"			=> 50,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "This is a marker which shows whether the territory specified in this record is part of the territorial scope of the agreement or not. Possible entries are I (= territory included) and E (= territory excluded).",
			"LookupTable"	=> "InclusionExclusionIndicator",
		]);
		$this->_addField('TISNumericCode', [
			"Name"			=> "TIS Numeric Code",
			"Start"			=> 51,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A territory within which this publisher claims the right to collect payment for performance or use of this work. These values reside in the TIS Code Table.",
			"LookupTable"	=> "Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('SharesChange', [
			"Name"			=> "Shares change",
			"Start"			=> 55,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If the shares for the writer interest change as a result of sub-publication in this territory or for a similar reason, set this field to “Y”.",
		]);
		$this->_addField('SequenceNumber', [
			"Name"			=> "Sequence #",
			"Start"			=> 56,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A sequential number assigned to each territory following an SPU/OPU.",
		]);

		return $this;
	}

	public function getPublisher(): SPU_or_OPU
	{
		return $this->Publisher;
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
	 * Position (1-based) of this record among the territory records of its publisher.
	 */
	public function positionUnderPublisher(): int
	{
		$i = 0;
		foreach ($this->Publisher->getTerritoryRecords() as $record) {
			$i++;
			if ($record === $this) {
				return $i;
			}
		}
		return 0;
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.7/5.8 SPT/OPT)
	 * ==============================================
	 */
	public function edits(): array
	{
		$isSPT = fn(SPT_or_OPT $r) => $r->getRecordType() === 'SPT';
		$isOPT = fn(SPT_or_OPT $r) => $r->getRecordType() === 'OPT';

		return [
			// ---------------- Record level
			Edit::record(1)->tr()
				->describe('If the Inclusion/Exclusion Indicator is "I", at least one of PR Collection Share, MR Collection Share, or SR Collection Share must be greater than zero.')
				->when(fn(SPT_or_OPT $r) => $r->getInclusionExclusionIndicator() === 'I')
				->check(fn(SPT_or_OPT $r) => $r->hasCollectionShares()),

			Edit::record(5)->tr()
				->describe('Each Territory (TIS code) included on an SPT/OPT record can only be linked to one SPU/OPU for a given right (a territory may not be included twice for the same publisher).')
				->when(fn(SPT_or_OPT $r) => $r->getInclusionExclusionIndicator() === 'I')
				->check(function (SPT_or_OPT $r) {
					foreach ($r->Publisher->getTerritoryRecords() as $other) {
						if ($other === $r) {
							break;
						}
						if ($other->getInclusionExclusionIndicator() === 'I' && $other->getTISNumericCode() === $r->getTISNumericCode()) {
							return sprintf('Territory %s is included more than once for this publisher', $r->getTISNumericCode());
						}
					}
					return true;
				}),

			Edit::record(6)->tr()->societies(Society::ASCAP)
				->describe('The first SPT record immediately following an SPU must have the "Inclusion/Exclusion Indicator" set to "I".')
				->when(fn(SPT_or_OPT $r) => $isSPT($r) && $r->positionUnderPublisher() === 1)
				->check(fn(SPT_or_OPT $r) => $r->getInclusionExclusionIndicator() === 'I'),

			// ---------------- Field level
			Edit::record(1)->tr()
				->describe('When entered, SPT records must follow an SPU, NPN or SPT record.')
				->when($isSPT)
				->check(function (SPT_or_OPT $r) {
					$previous = $r->getPreviousRecord();
					return $previous && in_array($previous->getRecordType(), ['SPU', 'NPN', 'SPT'], true);
				}),

			Edit::field(2, 'InterestedPartyNumber')->tr()
				->describe('The Interested Party # must be entered and must be equal to the Interested Party # on the previous SPU record.')
				->when($isSPT)
				->mustBeEntered()
				->mustEqual(fn(SPT_or_OPT $r) => $r->Publisher->getInterestedPartyNumber()),

			Edit::field(6, 'PRCollectionShare')->tr()
				->describe('PR Collection Share must be between 00000 (0%) and 5000 (50%).')
				->mustBeNumeric()->mustBeBetween(0, 5000),

			Edit::field(7, 'MRCollectionShare')->tr()
				->describe('MR Collection Share must be between 00000 (0%) and 10000 (100%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(8, 'SRCollectionShare')->tr()
				->describe('SR Collection Share must be between 00000 (0%) and 10000 (100%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(9, 'TISNumericCode')->tr()
				->describe('TIS Numeric Code must be entered and must match an entry in the TIS database.')
				->mustBeEntered()
				->check(fn(SPT_or_OPT $r) => Territories::isKnown($r->getTISNumericCode())),

			Edit::field(10, 'InclusionExclusionIndicator')->tr()
				->describe('Inclusion/Exclusion Indicator must be entered and must be either "E" for excluded or "I" for included.')
				->mustBeEntered()->mustBeIn(['E', 'I']),

			Edit::field(11, 'SharesChange')->fr()->default('N')
				->describe('If Shares change is entered, it must be set to "Y" or "N".')
				->mustBeIn(['Y', 'N']),

			Edit::field(12, 'SequenceNumber')->rr()
				->describe('Sequence # must be present.')
				->mustBeEntered(),

			Edit::field(13, 'SequenceNumber')->rr()
				->describe('Sequence # must be 1 for the first SPT/OPT after an SPU/OPU, and increment by 1 for each subsequent SPT.')
				->when(fn(SPT_or_OPT $r) => !$r->field('SequenceNumber')->isEmpty())
				->mustEqual(fn(SPT_or_OPT $r) => $r->positionUnderPublisher()),

			Edit::record(14)->tr()
				->describe('When entered, OPT records must follow an SPU, NPN, SPT, OPU or OPT record.')
				->when($isOPT)
				->check(function (SPT_or_OPT $r) {
					$previous = $r->getPreviousRecord();
					return $previous && in_array($previous->getRecordType(), ['SPU', 'NPN', 'SPT', 'OPU', 'OPT'], true);
				}),
		];
	}
}
