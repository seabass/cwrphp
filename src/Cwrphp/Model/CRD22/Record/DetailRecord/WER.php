<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;
use Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\MWN;

/**
 * WER: Work Exploitation, Recording Use/Sale Detail Record (CRD 2.2 Rev0, 5.12). Belongs to an MWN transaction.
 */
final class WER extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('WER', $TransactionGroup, $Header);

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
			"Description"	=> "Number of sales.",
		]);
		$this->_addField('RecordedProductNumber', [
			"Name"			=> "Recorded product number",
			"Start"			=> 65,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Unique identifier assigned to the recorded product by the remitting society (RPI-4). May be identical to either the EAN/UPC code or manufacturer's catalogue number.",
		]);
		$this->_addField('ISRC', [
			"Name"			=> "ISRC",
			"Start"			=> 85,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "International Standard Recording Code of the recording reproduced in this exploitation.",
		]);
		$this->_addField('CountryOfLicensingTerritoryCode', [
			"Name"			=> "Country of licensing territory code",
			"Start"			=> 97,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "TIS code of the country/territory in which the reproduction license was granted. This may or may not be the same as the ESI-7 exploitation territory code.",
			"LookupTable"	=> "CRD22\\Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('CountryOfLicensingTerritoryCodeValidFromDate', [
			"Name"			=> "Country of licensing territory code valid from date",
			"Start"			=> 101,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Valid from date of the country of licensing territory code.",
		]);
		$this->_addField('CountryOfLicensingTerritoryAbbreviatedName', [
			"Name"			=> "Country of licensing territory abbreviated name",
			"Start"			=> 109,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "TIS abbreviated name of the country of licensing territory code.",
		]);
		$this->_addField('CountryOfLicensingTerritoryAbbreviatedNameValidFromDate', [
			"Name"			=> "Country of licensing territory abbreviated name valid from date",
			"Start"			=> 129,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Valid from date of the country of licensing territory abbreviated name.",
		]);
		$this->_addField('BasePriceType', [
			"Name"			=> "Base price type",
			"Start"			=> 137,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Type of selling price paid to record manufacturer or reseller (Price Type table).",
			"LookupTable"	=> "CRD22\\PriceType",
		]);
		$this->_addField('SaleType', [
			"Name"			=> "Sale type",
			"Start"			=> 138,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Encoded type of sale (Sale Type table).",
			"LookupTable"	=> "CRD22\\SaleType",
		]);
		$this->_addField('SalesPeriodStart', [
			"Name"			=> "Sales period start",
			"Start"			=> 141,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Start date of the sales period.",
		]);
		$this->_addField('SalesPeriodEnd', [
			"Name"			=> "Sales period end",
			"Start"			=> 149,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "End date of the sales period.",
		]);
		$this->_addField('RoyaltyBasisPrice', [
			"Name"			=> "Royalty basis price",
			"Start"			=> 157,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The sale price/amount (in local currency) from which royalties are calculated.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('TrackCountryOfOriginTerritoryCode', [
			"Name"			=> "Track country of origin territory code",
			"Start"			=> 169,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "TIS code of the country in which this track was recorded.",
			"LookupTable"	=> "CRD22\\Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('TrackCountryOfOriginTerritoryCodeValidFromDate', [
			"Name"			=> "Track country of origin territory code valid from date",
			"Start"			=> 173,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Valid from date of the track country of origin territory code.",
		]);
		$this->_addField('TrackCountryOfOriginTerritoryAbbreviatedName', [
			"Name"			=> "Track country of origin territory abbreviated name",
			"Start"			=> 181,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "TIS abbreviated name of the track country of origin territory code.",
		]);
		$this->_addField('TrackCountryOfOriginTerritoryAbbreviatedNameValidFromDate', [
			"Name"			=> "Track country of origin territory abbreviated name valid from date",
			"Start"			=> 201,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Valid from date of the track country of origin territory abbreviated name.",
		]);
		$this->_addField('Duration', [
			"Name"			=> "Duration",
			"Start"			=> 209,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Duration of this work in the track, in hours, minutes and seconds.",
		]);
		$this->_addField('TrackSharePercentage', [
			"Name"			=> "Track share percentage",
			"Start"			=> 215,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Track prorate = \"S\" only: duration of work as a percentage of product music duration.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('CommissionRate', [
			"Name"			=> "Commission rate",
			"Start"			=> 223,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty retained as commission by the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('NationalGroupingIdentifier', [
			"Name"			=> "National grouping identifier",
			"Start"			=> 231,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Optional identifier to allow societies to group earnings (e.g. by publishing sub-catalogue agreement).",
		]);
		$this->_addField('Currency', [
			"Name"			=> "Currency",
			"Start"			=> 242,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code of the currency of royalty, tax and commission amounts and royalty basis price.",
			"LookupTable"	=> "CRD22\\Currency",
		]);
		$this->_addField('GrossRoyaltyAmount', [
			"Name"			=> "Gross royalty amount",
			"Start"			=> 245,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of available royalties before deduction of any commissions or taxes.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('TaxRate', [
			"Name"			=> "Tax rate",
			"Start"			=> 257,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty deducted for legislated taxation payments; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('TaxAmount', [
			"Name"			=> "Tax amount",
			"Start"			=> 265,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('CommissionAmount', [
			"Name"			=> "Commission amount",
			"Start"			=> 277,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of commission deducted by the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSociety', [
			"Name"			=> "Source society",
			"Start"			=> 289,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "CISAC code of the society that provided these royalties to the remitting society (for foreign income or central licensing); zero if not applicable.",
			"LookupTable"	=> "CRD22\\SocietyCode",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('SourceSocietyTaxAmount', [
			"Name"			=> "Source society tax amount",
			"Start"			=> 292,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the source society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSocietyCommissionAmount', [
			"Name"			=> "Source society commission amount",
			"Start"			=> 304,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Amount of commission deducted by the source collection society prior to sending these royalties to the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('RemittedRoyaltyAmount', [
			"Name"			=> "Remitted royalty amount",
			"Start"			=> 316,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The net amount of distributed royalties for all sharers from this exploitation in the currency described in SDN-14.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('AggregationPeriodType', [
			"Name"			=> "Aggregation period type",
			"Start"			=> 328,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Code describing the period covered by this record (Aggregation Period table).",
			"LookupTable"	=> "CRD22\\AggregationPeriod",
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
	public function setRecordedProductNumber($value = null)
	{
		$this->field('RecordedProductNumber')->setValue($value);
		return $this;
	}
	public function setISRC($value = null)
	{
		$this->field('ISRC')->setValue($value);
		return $this;
	}
	public function setCountryOfLicensingTerritoryCode($value = null)
	{
		$this->field('CountryOfLicensingTerritoryCode')->setValue($value);
		return $this;
	}
	public function setCountryOfLicensingTerritoryCodeValidFromDate($value = null)
	{
		$this->field('CountryOfLicensingTerritoryCodeValidFromDate')->setValue($value);
		return $this;
	}
	public function setCountryOfLicensingTerritoryAbbreviatedName($value = null)
	{
		$this->field('CountryOfLicensingTerritoryAbbreviatedName')->setValue($value);
		return $this;
	}
	public function setCountryOfLicensingTerritoryAbbreviatedNameValidFromDate($value = null)
	{
		$this->field('CountryOfLicensingTerritoryAbbreviatedNameValidFromDate')->setValue($value);
		return $this;
	}
	public function setBasePriceType($value = null)
	{
		$this->field('BasePriceType')->setValue($value);
		return $this;
	}
	public function setSaleType($value = null)
	{
		$this->field('SaleType')->setValue($value);
		return $this;
	}
	public function setSalesPeriodStart($value = null)
	{
		$this->field('SalesPeriodStart')->setValue($value);
		return $this;
	}
	public function setSalesPeriodEnd($value = null)
	{
		$this->field('SalesPeriodEnd')->setValue($value);
		return $this;
	}
	public function setRoyaltyBasisPrice($value = null)
	{
		$this->field('RoyaltyBasisPrice')->setValue($value);
		return $this;
	}
	public function setTrackCountryOfOriginTerritoryCode($value = null)
	{
		$this->field('TrackCountryOfOriginTerritoryCode')->setValue($value);
		return $this;
	}
	public function setTrackCountryOfOriginTerritoryCodeValidFromDate($value = null)
	{
		$this->field('TrackCountryOfOriginTerritoryCodeValidFromDate')->setValue($value);
		return $this;
	}
	public function setTrackCountryOfOriginTerritoryAbbreviatedName($value = null)
	{
		$this->field('TrackCountryOfOriginTerritoryAbbreviatedName')->setValue($value);
		return $this;
	}
	public function setTrackCountryOfOriginTerritoryAbbreviatedNameValidFromDate($value = null)
	{
		$this->field('TrackCountryOfOriginTerritoryAbbreviatedNameValidFromDate')->setValue($value);
		return $this;
	}
	public function setDuration($value = null)
	{
		$this->field('Duration')->setValue($value);
		return $this;
	}
	public function setTrackSharePercentage($value = null)
	{
		$this->field('TrackSharePercentage')->setValue($value);
		return $this;
	}
	public function setCommissionRate($value = null)
	{
		$this->field('CommissionRate')->setValue($value);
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
	public function setAggregationPeriodType($value = null)
	{
		$this->field('AggregationPeriodType')->setValue($value);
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
	public function getRecordedProductNumber()
	{
		return $this->field('RecordedProductNumber')->getRawValue();
	}
	public function getISRC()
	{
		return $this->field('ISRC')->getRawValue();
	}
	public function getCountryOfLicensingTerritoryCode()
	{
		return $this->field('CountryOfLicensingTerritoryCode')->getRawValue();
	}
	public function getCountryOfLicensingTerritoryCodeValidFromDate()
	{
		return $this->field('CountryOfLicensingTerritoryCodeValidFromDate')->getRawValue();
	}
	public function getCountryOfLicensingTerritoryAbbreviatedName()
	{
		return $this->field('CountryOfLicensingTerritoryAbbreviatedName')->getRawValue();
	}
	public function getCountryOfLicensingTerritoryAbbreviatedNameValidFromDate()
	{
		return $this->field('CountryOfLicensingTerritoryAbbreviatedNameValidFromDate')->getRawValue();
	}
	public function getBasePriceType()
	{
		return $this->field('BasePriceType')->getRawValue();
	}
	public function getSaleType()
	{
		return $this->field('SaleType')->getRawValue();
	}
	public function getSalesPeriodStart()
	{
		return $this->field('SalesPeriodStart')->getRawValue();
	}
	public function getSalesPeriodEnd()
	{
		return $this->field('SalesPeriodEnd')->getRawValue();
	}
	public function getRoyaltyBasisPrice()
	{
		return $this->field('RoyaltyBasisPrice')->getRawValue();
	}
	public function getTrackCountryOfOriginTerritoryCode()
	{
		return $this->field('TrackCountryOfOriginTerritoryCode')->getRawValue();
	}
	public function getTrackCountryOfOriginTerritoryCodeValidFromDate()
	{
		return $this->field('TrackCountryOfOriginTerritoryCodeValidFromDate')->getRawValue();
	}
	public function getTrackCountryOfOriginTerritoryAbbreviatedName()
	{
		return $this->field('TrackCountryOfOriginTerritoryAbbreviatedName')->getRawValue();
	}
	public function getTrackCountryOfOriginTerritoryAbbreviatedNameValidFromDate()
	{
		return $this->field('TrackCountryOfOriginTerritoryAbbreviatedNameValidFromDate')->getRawValue();
	}
	public function getDuration()
	{
		return $this->field('Duration')->getRawValue();
	}
	public function getTrackSharePercentage()
	{
		return $this->field('TrackSharePercentage')->getRawValue();
	}
	public function getCommissionRate()
	{
		return $this->field('CommissionRate')->getRawValue();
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
	public function getAggregationPeriodType()
	{
		return $this->field('AggregationPeriodType')->getRawValue();
	}
}
