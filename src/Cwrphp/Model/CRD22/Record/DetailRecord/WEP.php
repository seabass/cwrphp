<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;
use Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\MWN;

/**
 * WEP: Work Exploitation, Work Performance Detail Record (CRD 2.2 Rev0, 5.10). Belongs to an MWN transaction.
 */
final class WEP extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('WEP', $TransactionGroup, $Header);

		$this->_addField('ReferenceIdentifier', [
			"Name"			=> "Reference identifier",
			"Start"			=> 20,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier of this record (validation rule C).",
		]);
		$this->_addField('DistributionCategory', [
			"Name"			=> "Distribution category (type)",
			"Start"			=> 35,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Source of use generating royalties (e.g. radio, TV, cinema, sound carriers).",
			"LookupTable"	=> "CRD22\\DistributionCategory",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('ExploitationSourceIdentifier', [
			"Name"			=> "Exploitation source identifier",
			"Start"			=> 37,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the source by the remitting society (ESI-4).",
		]);
		$this->_addField('Quantity', [
			"Name"			=> "Quantity",
			"Start"			=> 57,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number of performances/usages.",
		]);
		$this->_addField('AggregationPeriodType', [
			"Name"			=> "Aggregation period type",
			"Start"			=> 65,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code describing the period covered by this record (Aggregation Period table).",
			"LookupTable"	=> "CRD22\\AggregationPeriod",
		]);
		$this->_addField('ExploitationDate', [
			"Name"			=> "Exploitation date",
			"Start"			=> 66,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Date of performance for itemised list reporting, or the start date of an aggregation period.",
		]);
		$this->_addField('ExploitationTime', [
			"Name"			=> "Exploitation time",
			"Start"			=> 74,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Time of performance (HHMM) for itemised list reporting.",
		]);
		$this->_addField('ISRC', [
			"Name"			=> "ISRC",
			"Start"			=> 78,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "International Standard Recording Code of the recording (broadcast only).",
		]);
		$this->_addField('PerformingArtistLastName', [
			"Name"			=> "Performing Artist last name",
			"Start"			=> 90,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Last name of a person or full name of a group that has performed the work on a recording or in public.",
		]);
		$this->_addField('PerformingArtistFirstName', [
			"Name"			=> "Performing Artist first name",
			"Start"			=> 135,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name associated with the performing artist identified in the previous field.",
		]);
		$this->_addField('SurveyType', [
			"Name"			=> "Survey type",
			"Start"			=> 165,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Type of performance reporting: C = Census, S = Sampled, A = Analogy, U = Unknown/Not applicable.",
		]);
		$this->_addField('DayOfWeekCode', [
			"Name"			=> "Day-of-week code",
			"Start"			=> 166,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Day of week grouping: 1 = weekday, 2 = weekend day, 0 = not applicable or unknown.",
		]);
		$this->_addField('BasisOfRateCalculation', [
			"Name"			=> "Basis of rate calculation",
			"Start"			=> 167,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code representing the basis upon which the performance credit is calculated (Basis of Rate Calculation table).",
			"LookupTable"	=> "CRD22\\BasisOfRateCalculation",
		]);
		$this->_addField('MinuteSecondPointValue', [
			"Name"			=> "Minute/Second/Point Value",
			"Start"			=> 168,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Value of one minute of broadcast.",
		]);
		$this->_addField('BonusLevelPerformanceIndicator', [
			"Name"			=> "Bonus Level Performance Indicator",
			"Start"			=> 178,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "To be defined by each Society.",
		]);
		$this->_addField('NationalGroupingIdentifier', [
			"Name"			=> "National grouping identifier",
			"Start"			=> 180,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Optional identifier to allow societies to group earnings (e.g. by publishing sub-catalogue agreement).",
		]);
		$this->_addField('Currency', [
			"Name"			=> "Currency",
			"Start"			=> 191,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code of the currency of royalty, tax and commission amounts.",
			"LookupTable"	=> "CRD22\\Currency",
		]);
		$this->_addField('GrossRoyaltyAmount', [
			"Name"			=> "Gross royalty amount",
			"Start"			=> 194,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of available royalty for the current sharer before deduction of any commissions and/or taxes.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('TaxRate', [
			"Name"			=> "Tax rate",
			"Start"			=> 206,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty deducted for legislated taxation payments; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('TaxAmount', [
			"Name"			=> "Tax amount",
			"Start"			=> 214,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('CommissionAmount', [
			"Name"			=> "Commission amount",
			"Start"			=> 226,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of commission deducted by the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSociety', [
			"Name"			=> "Source society",
			"Start"			=> 238,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "CISAC code of the society that provided these royalties to the remitting society (for foreign income or central licensing); zero if not applicable.",
			"LookupTable"	=> "CRD22\\SocietyCode",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('SourceSocietyTaxAmount', [
			"Name"			=> "Source society tax amount",
			"Start"			=> 241,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the source society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSocietyCommissionAmount', [
			"Name"			=> "Source society commission amount",
			"Start"			=> 253,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of commission deducted by the source collection society prior to sending these royalties to the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('RemittedRoyaltyAmount', [
			"Name"			=> "Remitted royalty amount",
			"Start"			=> 265,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The net amount of distributed royalties for the sharer from this exploitation in the currency described in SDN-14.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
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
	public function setReferenceIdentifier($value = null)
	{
		$this->field('ReferenceIdentifier')->setValue($value);
		return $this;
	}
	public function setDistributionCategory($value = null)
	{
		$this->field('DistributionCategory')->setValue($value);
		return $this;
	}
	public function setExploitationSourceIdentifier($value = null)
	{
		$this->field('ExploitationSourceIdentifier')->setValue($value);
		return $this;
	}
	public function setQuantity($value = null)
	{
		$this->field('Quantity')->setValue($value);
		return $this;
	}
	public function setAggregationPeriodType($value = null)
	{
		$this->field('AggregationPeriodType')->setValue($value);
		return $this;
	}
	public function setExploitationDate($value = null)
	{
		$this->field('ExploitationDate')->setValue($value);
		return $this;
	}
	public function setExploitationTime($value = null)
	{
		$this->field('ExploitationTime')->setValue($value);
		return $this;
	}
	public function setISRC($value = null)
	{
		$this->field('ISRC')->setValue($value);
		return $this;
	}
	public function setPerformingArtistLastName($value = null)
	{
		$this->field('PerformingArtistLastName')->setValue($value);
		return $this;
	}
	public function setPerformingArtistFirstName($value = null)
	{
		$this->field('PerformingArtistFirstName')->setValue($value);
		return $this;
	}
	public function setSurveyType($value = null)
	{
		$this->field('SurveyType')->setValue($value);
		return $this;
	}
	public function setDayOfWeekCode($value = null)
	{
		$this->field('DayOfWeekCode')->setValue($value);
		return $this;
	}
	public function setBasisOfRateCalculation($value = null)
	{
		$this->field('BasisOfRateCalculation')->setValue($value);
		return $this;
	}
	public function setMinuteSecondPointValue($value = null)
	{
		$this->field('MinuteSecondPointValue')->setValue($value);
		return $this;
	}
	public function setBonusLevelPerformanceIndicator($value = null)
	{
		$this->field('BonusLevelPerformanceIndicator')->setValue($value);
		return $this;
	}
	public function setNationalGroupingIdentifier($value = null)
	{
		$this->field('NationalGroupingIdentifier')->setValue($value);
		return $this;
	}
	public function setCurrency($value = null)
	{
		$this->field('Currency')->setValue($value);
		return $this;
	}
	public function setGrossRoyaltyAmount($value = null)
	{
		$this->field('GrossRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setTaxRate($value = null)
	{
		$this->field('TaxRate')->setValue($value);
		return $this;
	}
	public function setTaxAmount($value = null)
	{
		$this->field('TaxAmount')->setValue($value);
		return $this;
	}
	public function setCommissionAmount($value = null)
	{
		$this->field('CommissionAmount')->setValue($value);
		return $this;
	}
	public function setSourceSociety($value = null)
	{
		$this->field('SourceSociety')->setValue($value);
		return $this;
	}
	public function setSourceSocietyTaxAmount($value = null)
	{
		$this->field('SourceSocietyTaxAmount')->setValue($value);
		return $this;
	}
	public function setSourceSocietyCommissionAmount($value = null)
	{
		$this->field('SourceSocietyCommissionAmount')->setValue($value);
		return $this;
	}
	public function setRemittedRoyaltyAmount($value = null)
	{
		$this->field('RemittedRoyaltyAmount')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getReferenceIdentifier()
	{
		return $this->field('ReferenceIdentifier')->getRawValue();
	}
	public function getDistributionCategory()
	{
		return $this->field('DistributionCategory')->getRawValue();
	}
	public function getExploitationSourceIdentifier()
	{
		return $this->field('ExploitationSourceIdentifier')->getRawValue();
	}
	public function getQuantity()
	{
		return $this->field('Quantity')->getRawValue();
	}
	public function getAggregationPeriodType()
	{
		return $this->field('AggregationPeriodType')->getRawValue();
	}
	public function getExploitationDate()
	{
		return $this->field('ExploitationDate')->getRawValue();
	}
	public function getExploitationTime()
	{
		return $this->field('ExploitationTime')->getRawValue();
	}
	public function getISRC()
	{
		return $this->field('ISRC')->getRawValue();
	}
	public function getPerformingArtistLastName()
	{
		return $this->field('PerformingArtistLastName')->getRawValue();
	}
	public function getPerformingArtistFirstName()
	{
		return $this->field('PerformingArtistFirstName')->getRawValue();
	}
	public function getSurveyType()
	{
		return $this->field('SurveyType')->getRawValue();
	}
	public function getDayOfWeekCode()
	{
		return $this->field('DayOfWeekCode')->getRawValue();
	}
	public function getBasisOfRateCalculation()
	{
		return $this->field('BasisOfRateCalculation')->getRawValue();
	}
	public function getMinuteSecondPointValue()
	{
		return $this->field('MinuteSecondPointValue')->getRawValue();
	}
	public function getBonusLevelPerformanceIndicator()
	{
		return $this->field('BonusLevelPerformanceIndicator')->getRawValue();
	}
	public function getNationalGroupingIdentifier()
	{
		return $this->field('NationalGroupingIdentifier')->getRawValue();
	}
	public function getCurrency()
	{
		return $this->field('Currency')->getRawValue();
	}
	public function getGrossRoyaltyAmount()
	{
		return $this->field('GrossRoyaltyAmount')->getRawValue();
	}
	public function getTaxRate()
	{
		return $this->field('TaxRate')->getRawValue();
	}
	public function getTaxAmount()
	{
		return $this->field('TaxAmount')->getRawValue();
	}
	public function getCommissionAmount()
	{
		return $this->field('CommissionAmount')->getRawValue();
	}
	public function getSourceSociety()
	{
		return $this->field('SourceSociety')->getRawValue();
	}
	public function getSourceSocietyTaxAmount()
	{
		return $this->field('SourceSocietyTaxAmount')->getRawValue();
	}
	public function getSourceSocietyCommissionAmount()
	{
		return $this->field('SourceSocietyCommissionAmount')->getRawValue();
	}
	public function getRemittedRoyaltyAmount()
	{
		return $this->field('RemittedRoyaltyAmount')->getRawValue();
	}
}
