<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;
use Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\MWN;

/**
 * MDT: Musical Work Distribution Status Territory Detail Record (CRD 2.2 Rev0, 5.5). Belongs to an MWN transaction.
 */
final class MDT extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('MDT', $TransactionGroup, $Header);

		$this->_addField('InterestTerritoryTISN', [
			"Name"			=> "Interest territory TISN",
			"Start"			=> 20,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "TIS code of the territory of interest of the related Work Distribution Status.",
			"LookupTable"	=> "CRD22\\Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('InterestTerritoryTISNValidFromDate', [
			"Name"			=> "Interest territory TISN valid from date",
			"Start"			=> 24,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Valid from date of the interest territory code.",
		]);
		$this->_addField('InterestTerritoryTISAN', [
			"Name"			=> "Interest territory TISAN",
			"Start"			=> 32,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "TIS abbreviated name of the interest territory code.",
		]);
		$this->_addField('InterestTerritoryTISANValidFromDate', [
			"Name"			=> "Interest territory TISAN valid from date",
			"Start"			=> 52,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Valid from date of the interest territory abbreviated name.",
		]);
		$this->_addField('IncludeExclude', [
			"Name"			=> "Include/exclude",
			"Start"			=> 60,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indication to include (\"+\") the reported territory, or exclude (\"-\") it from an included territory group; if omitted, a plus is assumed.",
		]);

		return $this;
	}

	public function getMWN(): MWN
	{
		return $this->Header;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setInterestTerritoryTISN($value = null)
	{
		$this->field('InterestTerritoryTISN')->setValue($value);
		return $this;
	}
	public function setInterestTerritoryTISNValidFromDate($value = null)
	{
		$this->field('InterestTerritoryTISNValidFromDate')->setValue($value);
		return $this;
	}
	public function setInterestTerritoryTISAN($value = null)
	{
		$this->field('InterestTerritoryTISAN')->setValue($value);
		return $this;
	}
	public function setInterestTerritoryTISANValidFromDate($value = null)
	{
		$this->field('InterestTerritoryTISANValidFromDate')->setValue($value);
		return $this;
	}
	public function setIncludeExclude($value = null)
	{
		$this->field('IncludeExclude')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getInterestTerritoryTISN()
	{
		return $this->field('InterestTerritoryTISN')->getRawValue();
	}
	public function getInterestTerritoryTISNValidFromDate()
	{
		return $this->field('InterestTerritoryTISNValidFromDate')->getRawValue();
	}
	public function getInterestTerritoryTISAN()
	{
		return $this->field('InterestTerritoryTISAN')->getRawValue();
	}
	public function getInterestTerritoryTISANValidFromDate()
	{
		return $this->field('InterestTerritoryTISANValidFromDate')->getRawValue();
	}
	public function getIncludeExclude()
	{
		return $this->field('IncludeExclude')->getRawValue();
	}
}
