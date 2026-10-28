<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\MWN;

/**
 * WBI: Work Exploitation, Performance Bonus Indications Detail Record (CRD 3.0 Rev5, 5.13). Belongs to an MWN transaction.
 */
final class WBI extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('WBI', $TransactionGroup, $Header);

		$this->_addField('WorkExploitationReferenceIdentifier', [
			"Name"			=> "Work exploitation reference identifier",
			"Start"			=> 20,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The reference identifier of the WEA, WEP, or WER to which this bonus payment relates.",
		]);
		$this->_addField('ReferenceIdentifier', [
			"Name"			=> "Reference identifier",
			"Start"			=> 35,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier of this record (validation rule C).",
		]);
		$this->_addField('BonusLevelPerformanceIndicator', [
			"Name"			=> "Bonus Level Performance Indicator",
			"Start"			=> 50,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A code used to identify the type of bonus payment; to be defined by each society.",
		]);
		$this->_addField('NationalGroupingIdentifier', [
			"Name"			=> "National grouping identifier",
			"Start"			=> 55,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Optional identifier to allow societies to group earnings (e.g. by publishing sub-catalogue agreement).",
		]);
		$this->_addField('Currency', [
			"Name"			=> "Currency",
			"Start"			=> 66,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code of the currency of royalty, tax and commission amounts.",
			"LookupTable"	=> "CRD30\\Currency",
		]);
		$this->_addField('GrossRoyaltyAmount', [
			"Name"			=> "Gross royalty amount",
			"Start"			=> 69,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of available royalties before deduction of any commissions and/or taxes.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('TaxRate', [
			"Name"			=> "Tax rate",
			"Start"			=> 87,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty deducted for legislated taxation payments; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('TaxAmount', [
			"Name"			=> "Tax amount",
			"Start"			=> 95,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the remitting society; may be zero.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('CommissionAmount', [
			"Name"			=> "Commission amount",
			"Start"			=> 113,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of commission deducted by the remitting society; may be zero.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSociety', [
			"Name"			=> "Source society",
			"Start"			=> 131,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "CISAC code of the society that provided these royalties to the remitting society (for foreign income or central licensing).",
			"LookupTable"	=> "CRD30\\SocietyCode",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('SourceSocietyTaxAmount', [
			"Name"			=> "Source society tax amount",
			"Start"			=> 134,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the source society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSocietyCommissionAmount', [
			"Name"			=> "Source society commission amount",
			"Start"			=> 152,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of commission deducted by the source collection society prior to sending these royalties to the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('RemittedRoyaltyAmount', [
			"Name"			=> "Remitted royalty amount",
			"Start"			=> 170,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The net amount of distributed royalties for all sharers from this exploitation in the currency described in SDN-14.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('CommissionRate', [
			"Name"			=> "Commission rate",
			"Start"			=> 188,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty retained as commission by the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 196,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Filler from Rev2 (Rev1 printed a duplicated Tax rate here).",
			"DefaultValue"	=> 0,
		]);
		$this->_addField('MDRSequenceNumber', [
			"Name"			=> "MDR Sequence number",
			"Start"			=> 204,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The preceding MDR sequence number within the same transaction (MWN) to which this payment relates.",
		]);
		$this->_addField('MDTSequenceNumber', [
			"Name"			=> "MDT Sequence number",
			"Start"			=> 212,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The preceding MDT sequence number within the same transaction (MWN) to which this payment relates.",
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
	public function setWorkExploitationReferenceIdentifier($value = null)
	{
		$this->field('WorkExploitationReferenceIdentifier')->setValue($value);
		return $this;
	}
	public function setReferenceIdentifier($value = null)
	{
		$this->field('ReferenceIdentifier')->setValue($value);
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
	public function setCommissionRate($value = null)
	{
		$this->field('CommissionRate')->setValue($value);
		return $this;
	}
	public function setFiller($value = null)
	{
		$this->field('Filler')->setValue($value);
		return $this;
	}
	public function setMDRSequenceNumber($value = null)
	{
		$this->field('MDRSequenceNumber')->setValue($value);
		return $this;
	}
	public function setMDTSequenceNumber($value = null)
	{
		$this->field('MDTSequenceNumber')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getWorkExploitationReferenceIdentifier()
	{
		return $this->field('WorkExploitationReferenceIdentifier')->getRawValue();
	}
	public function getReferenceIdentifier()
	{
		return $this->field('ReferenceIdentifier')->getRawValue();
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
	public function getCommissionRate()
	{
		return $this->field('CommissionRate')->getRawValue();
	}
	public function getFiller()
	{
		return $this->field('Filler')->getRawValue();
	}
	public function getMDRSequenceNumber()
	{
		return $this->field('MDRSequenceNumber')->getRawValue();
	}
	public function getMDTSequenceNumber()
	{
		return $this->field('MDTSequenceNumber')->getRawValue();
	}
}
