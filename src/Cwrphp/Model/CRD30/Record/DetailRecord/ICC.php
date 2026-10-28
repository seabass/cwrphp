<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\MWN;

/**
 * ICC: Interested Party Categorized Contingency Payments Detail Record (CRD 3.0 Rev5, 5.7). Belongs to an MWN transaction.
 */
final class ICC extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('ICC', $TransactionGroup, $Header);

		$this->_addField('ReferenceIdentifier', [
			"Name"			=> "Reference identifier",
			"Start"			=> 20,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier of this record (validation rule C).",
		]);
		$this->_addField('ExploitationSourceIdentifier', [
			"Name"			=> "Exploitation source identifier",
			"Start"			=> 35,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Identifier assigned to the source by the remitting society (ESI-4). May be omitted when no exploitation data is available for this payment.",
		]);
		$this->_addField('Currency', [
			"Name"			=> "Currency",
			"Start"			=> 55,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code identifying the currency of the reported contingency payment amounts.",
			"LookupTable"	=> "CRD30\\Currency",
		]);
		$this->_addField('SourceSocietyContingencyAmount', [
			"Name"			=> "Source society contingency amount",
			"Start"			=> 58,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The net amount paid by the source collection society for extraordinary situations to the remitting society.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSocietyContingencyAmountSign', [
			"Name"			=> "Source society contingency amount sign",
			"Start"			=> 76,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('RemittingSocietyContingencyAmount', [
			"Name"			=> "Remitting society contingency amount",
			"Start"			=> 77,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The net amount paid by the remitting collection society for extraordinary situations.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('RemittingSocietyContingencyAmountSign', [
			"Name"			=> "Remitting society contingency amount sign",
			"Start"			=> 95,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('ContingencyRate', [
			"Name"			=> "Contingency rate",
			"Start"			=> 96,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Percentage rate used to calculate the contingency.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('DistributionCategory', [
			"Name"			=> "Distribution category (type)",
			"Start"			=> 104,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Source of use generating royalties (e.g. radio, TV, cinema, sound carriers).",
			"LookupTable"	=> "CRD30\\DistributionCategory",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party number",
			"Start"			=> 106,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the interested party by the remitting society (IPI-4); must equal the interested party number of a preceding MIP.",
		]);
		$this->_addField('TaxAmount', [
			"Name"			=> "Tax amount",
			"Start"			=> 117,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the remitting society; may be zero.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('CommissionAmount', [
			"Name"			=> "Commission amount",
			"Start"			=> 135,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of commission deducted by the remitting society; may be zero.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSociety', [
			"Name"			=> "Source society",
			"Start"			=> 153,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "CISAC code of the society that provided the contingency amount to the remitting society (for foreign income or central licensing).",
			"LookupTable"	=> "CRD30\\SocietyCode",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('SourceSocietyTaxAmount', [
			"Name"			=> "Source society tax amount",
			"Start"			=> 156,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the source society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSocietyCommissionAmount', [
			"Name"			=> "Source society commission amount",
			"Start"			=> 174,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of commission deducted by the source collection society prior to sending these royalties to the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('CommissionRate', [
			"Name"			=> "Commission rate",
			"Start"			=> 192,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty retained as commission by the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('GrossSocietyContingencyAmount', [
			"Name"			=> "Gross society contingency amount",
			"Start"			=> 200,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount available to the remitting collection society for extraordinary situations before deduction of any commissions and/or taxes.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('TaxRate', [
			"Name"			=> "Tax rate",
			"Start"			=> 218,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty deducted for legislated taxation payments; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('AggregationPeriodType', [
			"Name"			=> "Aggregation period type",
			"Start"			=> 226,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Code describing the period covered by this record (Aggregation Period table).",
			"LookupTable"	=> "CRD30\\AggregationPeriod",
		]);
		$this->_addField('ExploitationDate', [
			"Name"			=> "Exploitation date",
			"Start"			=> 227,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Date of performance for itemised list reporting, or the start date of an aggregation period.",
		]);
		$this->_addField('ExploitationTime', [
			"Name"			=> "Exploitation time",
			"Start"			=> 235,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Time of performance (HHMM) for itemised list reporting.",
		]);
		$this->_addField('MDRSequenceNumber', [
			"Name"			=> "MDR Sequence number",
			"Start"			=> 239,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The preceding MDR sequence number within the same transaction (MWN) to which this payment relates.",
		]);
		$this->_addField('MDTSequenceNumber', [
			"Name"			=> "MDT Sequence number",
			"Start"			=> 247,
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
	public function setReferenceIdentifier($value = null)
	{
		$this->field('ReferenceIdentifier')->setValue($value);
		return $this;
	}
	public function setExploitationSourceIdentifier($value = null)
	{
		$this->field('ExploitationSourceIdentifier')->setValue($value);
		return $this;
	}
	public function setCurrency($value = null)
	{
		$this->field('Currency')->setValue($value);
		return $this;
	}
	public function setSourceSocietyContingencyAmount($value = null)
	{
		$this->field('SourceSocietyContingencyAmount')->setValue($value);
		return $this;
	}
	public function setSourceSocietyContingencyAmountSign($value = null)
	{
		$this->field('SourceSocietyContingencyAmountSign')->setValue($value);
		return $this;
	}
	public function setRemittingSocietyContingencyAmount($value = null)
	{
		$this->field('RemittingSocietyContingencyAmount')->setValue($value);
		return $this;
	}
	public function setRemittingSocietyContingencyAmountSign($value = null)
	{
		$this->field('RemittingSocietyContingencyAmountSign')->setValue($value);
		return $this;
	}
	public function setContingencyRate($value = null)
	{
		$this->field('ContingencyRate')->setValue($value);
		return $this;
	}
	public function setDistributionCategory($value = null)
	{
		$this->field('DistributionCategory')->setValue($value);
		return $this;
	}
	public function setInterestedPartyNumber($value = null)
	{
		$this->field('InterestedPartyNumber')->setValue($value);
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
	public function setCommissionRate($value = null)
	{
		$this->field('CommissionRate')->setValue($value);
		return $this;
	}
	public function setGrossSocietyContingencyAmount($value = null)
	{
		$this->field('GrossSocietyContingencyAmount')->setValue($value);
		return $this;
	}
	public function setTaxRate($value = null)
	{
		$this->field('TaxRate')->setValue($value);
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
	public function getReferenceIdentifier()
	{
		return $this->field('ReferenceIdentifier')->getRawValue();
	}
	public function getExploitationSourceIdentifier()
	{
		return $this->field('ExploitationSourceIdentifier')->getRawValue();
	}
	public function getCurrency()
	{
		return $this->field('Currency')->getRawValue();
	}
	public function getSourceSocietyContingencyAmount()
	{
		return $this->field('SourceSocietyContingencyAmount')->getRawValue();
	}
	public function getSourceSocietyContingencyAmountSign()
	{
		return $this->field('SourceSocietyContingencyAmountSign')->getRawValue();
	}
	public function getRemittingSocietyContingencyAmount()
	{
		return $this->field('RemittingSocietyContingencyAmount')->getRawValue();
	}
	public function getRemittingSocietyContingencyAmountSign()
	{
		return $this->field('RemittingSocietyContingencyAmountSign')->getRawValue();
	}
	public function getContingencyRate()
	{
		return $this->field('ContingencyRate')->getRawValue();
	}
	public function getDistributionCategory()
	{
		return $this->field('DistributionCategory')->getRawValue();
	}
	public function getInterestedPartyNumber()
	{
		return $this->field('InterestedPartyNumber')->getRawValue();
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
	public function getCommissionRate()
	{
		return $this->field('CommissionRate')->getRawValue();
	}
	public function getGrossSocietyContingencyAmount()
	{
		return $this->field('GrossSocietyContingencyAmount')->getRawValue();
	}
	public function getTaxRate()
	{
		return $this->field('TaxRate')->getRawValue();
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
	public function getMDRSequenceNumber()
	{
		return $this->field('MDRSequenceNumber')->getRawValue();
	}
	public function getMDTSequenceNumber()
	{
		return $this->field('MDTSequenceNumber')->getRawValue();
	}
}
