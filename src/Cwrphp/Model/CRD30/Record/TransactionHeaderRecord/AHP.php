<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\TransactionHeaderRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\CrdPrefixHeader;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;

/**
 * AHP: Ad Hoc Payment Transaction (CRD 3.0 Rev5, 6.1)
 */
final class AHP extends BaseTransactionHeaderRecord
{
	use CrdPrefixHeader;

	/**
	 * Detail record types this transaction may contain, in no particular order.
	 */
	public const DETAIL_RECORD_TYPES = [];

	public function __construct(TransactionGroup $TransactionGroup)
	{
		parent::__construct('AHP');

		$this->TransactionGroup = $TransactionGroup;

		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party number",
			"Start"			=> 20,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the interested party by the remitting society (IPI-4); this may or may not be the interested party's IP-NAME-NUMBER.",
		]);
		$this->_addField('IPSociety', [
			"Name"			=> "IP Society",
			"Start"			=> 31,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "CISAC code of the society that the remitting society believes this interested party is affiliated with.",
			"LookupTable"	=> "CRD30\\SocietyCode",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('Currency', [
			"Name"			=> "Currency",
			"Start"			=> 34,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code of the currency of royalty, tax and commission amounts.",
			"LookupTable"	=> "CRD30\\Currency",
		]);
		$this->_addField('PaymentAmount', [
			"Name"			=> "Payment amount",
			"Start"			=> 37,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of available royalties before deduction of any commissions and/or taxes.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('PaymentSign', [
			"Name"			=> "Payment sign",
			"Start"			=> 55,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the payment: \"+\" (positive) for a credit, or \"-\" (negative) for a debit.",
		]);
		$this->_addField('TaxRate', [
			"Name"			=> "Tax rate",
			"Start"			=> 56,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty deducted for legislated taxation payments; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('TaxAmount', [
			"Name"			=> "Tax amount",
			"Start"			=> 64,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of tax withheld by the remitting society; may be zero.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('CommissionAmount', [
			"Name"			=> "Commission amount",
			"Start"			=> 82,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of commission deducted by the remitting society; may be zero.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('RemittedRoyaltyAmount', [
			"Name"			=> "Remitted royalty amount",
			"Start"			=> 100,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The amount of payment net of any commission and tax, in the currency described in SDN-14.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('Comments', [
			"Name"			=> "Comments",
			"Start"			=> 118,
			"Size"			=> 128,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Free-form comments, used to communicate any information specific to the payment.",
		]);
		$this->_addField('RemittedRoyaltyAmountSign', [
			"Name"			=> "Remitted royalty amount sign",
			"Start"			=> 246,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the Remitted royalty amount: \"+\" (positive) for a credit, or \"-\" (negative) for a debit.",
		]);
		$this->_addField('DistributionCategory', [
			"Name"			=> "Distribution category (type)",
			"Start"			=> 247,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Source of use generating royalties (e.g. radio, TV, cinema, sound carriers).",
			"LookupTable"	=> "CRD30\\DistributionCategory",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('CommissionRate', [
			"Name"			=> "Commission rate",
			"Start"			=> 249,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Percentage of royalty retained as commission by the remitting society; zero if not applicable.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 257,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Filler from Rev2 (Rev1 printed a duplicated Tax rate here).",
			"DefaultValue"	=> 0,
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * DETAIL RECORDS
	 * ==============================================
	 */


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
	public function setIPSociety($value = null)
	{
		$this->field('IPSociety')->setValue($value);
		return $this;
	}
	public function setCurrency($value = null)
	{
		$this->field('Currency')->setValue($value);
		return $this;
	}
	public function setPaymentAmount($value = null)
	{
		$this->field('PaymentAmount')->setValue($value);
		return $this;
	}
	public function setPaymentSign($value = null)
	{
		$this->field('PaymentSign')->setValue($value);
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
	public function setRemittedRoyaltyAmount($value = null)
	{
		$this->field('RemittedRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setComments($value = null)
	{
		$this->field('Comments')->setValue($value);
		return $this;
	}
	public function setRemittedRoyaltyAmountSign($value = null)
	{
		$this->field('RemittedRoyaltyAmountSign')->setValue($value);
		return $this;
	}
	public function setDistributionCategory($value = null)
	{
		$this->field('DistributionCategory')->setValue($value);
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


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getInterestedPartyNumber()
	{
		return $this->field('InterestedPartyNumber')->getRawValue();
	}
	public function getIPSociety()
	{
		return $this->field('IPSociety')->getRawValue();
	}
	public function getCurrency()
	{
		return $this->field('Currency')->getRawValue();
	}
	public function getPaymentAmount()
	{
		return $this->field('PaymentAmount')->getRawValue();
	}
	public function getPaymentSign()
	{
		return $this->field('PaymentSign')->getRawValue();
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
	public function getRemittedRoyaltyAmount()
	{
		return $this->field('RemittedRoyaltyAmount')->getRawValue();
	}
	public function getComments()
	{
		return $this->field('Comments')->getRawValue();
	}
	public function getRemittedRoyaltyAmountSign()
	{
		return $this->field('RemittedRoyaltyAmountSign')->getRawValue();
	}
	public function getDistributionCategory()
	{
		return $this->field('DistributionCategory')->getRawValue();
	}
	public function getCommissionRate()
	{
		return $this->field('CommissionRate')->getRawValue();
	}
	public function getFiller()
	{
		return $this->field('Filler')->getRawValue();
	}
}
