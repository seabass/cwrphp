<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\TransactionHeaderRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\CrdPrefixHeader;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;

/**
 * RGT: Royalty Grand Totals Transaction (CRD 2.2 Rev0, 8.1)
 */
final class RGT extends BaseTransactionHeaderRecord
{
	use CrdPrefixHeader;

	/**
	 * Detail record types this transaction may contain, in no particular order.
	 */
	public const DETAIL_RECORD_TYPES = [];

	public function __construct(TransactionGroup $TransactionGroup)
	{
		parent::__construct('RGT');

		$this->TransactionGroup = $TransactionGroup;

		$this->addPrefixData();

		$this->_addField('WExRemittedRoyaltyAmount', [
			"Name"			=> "WEx remitted royalty amount",
			"Start"			=> 20,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Remitted royalty amount values in all WEx records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ICCSourceSocietyContingencyAmount', [
			"Name"			=> "ICC source society contingency amount",
			"Start"			=> 34,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Source society contingency amount values in ICC records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ICCSourceSocietyContingencyAmountSign', [
			"Name"			=> "ICC source society contingency amount sign",
			"Start"			=> 48,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('ICCRemittingSocietyContingencyAmount', [
			"Name"			=> "ICC remitting society contingency amount",
			"Start"			=> 49,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Remitting society contingency amount values in ICC records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ICCRemittingSocietyContingencyAmountSign', [
			"Name"			=> "ICC remitting society contingency amount sign",
			"Start"			=> 63,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('ADJAdjustmentAmount', [
			"Name"			=> "ADJ adjustment amount",
			"Start"			=> 64,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Adjustment amount values in ADJ records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ADJAdjustmentAmountSign', [
			"Name"			=> "ADJ adjustment amount sign",
			"Start"			=> 78,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('FEOReturnAmount', [
			"Name"			=> "FEO return amount",
			"Start"			=> 79,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Return amount values in FEO records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('FEOReturnAmountSign', [
			"Name"			=> "FEO return amount sign",
			"Start"			=> 93,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('WEPGrossRoyaltyAmount', [
			"Name"			=> "WEP Gross royalty amount",
			"Start"			=> 94,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross royalty amount values in WEP records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('WEAGrossRoyaltyAmount', [
			"Name"			=> "WEA Gross royalty amount",
			"Start"			=> 108,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross royalty amount values in WEA records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('WERGrossRoyaltyAmount', [
			"Name"			=> "WER Gross royalty amount",
			"Start"			=> 122,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross royalty amount values in WER records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('AHPGrossAmount', [
			"Name"			=> "AHP Gross amount",
			"Start"			=> 136,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Remitted royalty amount values in AHP records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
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
	public function setWExRemittedRoyaltyAmount($value = null)
	{
		$this->field('WExRemittedRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setICCSourceSocietyContingencyAmount($value = null)
	{
		$this->field('ICCSourceSocietyContingencyAmount')->setValue($value);
		return $this;
	}
	public function setICCSourceSocietyContingencyAmountSign($value = null)
	{
		$this->field('ICCSourceSocietyContingencyAmountSign')->setValue($value);
		return $this;
	}
	public function setICCRemittingSocietyContingencyAmount($value = null)
	{
		$this->field('ICCRemittingSocietyContingencyAmount')->setValue($value);
		return $this;
	}
	public function setICCRemittingSocietyContingencyAmountSign($value = null)
	{
		$this->field('ICCRemittingSocietyContingencyAmountSign')->setValue($value);
		return $this;
	}
	public function setADJAdjustmentAmount($value = null)
	{
		$this->field('ADJAdjustmentAmount')->setValue($value);
		return $this;
	}
	public function setADJAdjustmentAmountSign($value = null)
	{
		$this->field('ADJAdjustmentAmountSign')->setValue($value);
		return $this;
	}
	public function setFEOReturnAmount($value = null)
	{
		$this->field('FEOReturnAmount')->setValue($value);
		return $this;
	}
	public function setFEOReturnAmountSign($value = null)
	{
		$this->field('FEOReturnAmountSign')->setValue($value);
		return $this;
	}
	public function setWEPGrossRoyaltyAmount($value = null)
	{
		$this->field('WEPGrossRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setWEAGrossRoyaltyAmount($value = null)
	{
		$this->field('WEAGrossRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setWERGrossRoyaltyAmount($value = null)
	{
		$this->field('WERGrossRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setAHPGrossAmount($value = null)
	{
		$this->field('AHPGrossAmount')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getWExRemittedRoyaltyAmount()
	{
		return $this->field('WExRemittedRoyaltyAmount')->getRawValue();
	}
	public function getICCSourceSocietyContingencyAmount()
	{
		return $this->field('ICCSourceSocietyContingencyAmount')->getRawValue();
	}
	public function getICCSourceSocietyContingencyAmountSign()
	{
		return $this->field('ICCSourceSocietyContingencyAmountSign')->getRawValue();
	}
	public function getICCRemittingSocietyContingencyAmount()
	{
		return $this->field('ICCRemittingSocietyContingencyAmount')->getRawValue();
	}
	public function getICCRemittingSocietyContingencyAmountSign()
	{
		return $this->field('ICCRemittingSocietyContingencyAmountSign')->getRawValue();
	}
	public function getADJAdjustmentAmount()
	{
		return $this->field('ADJAdjustmentAmount')->getRawValue();
	}
	public function getADJAdjustmentAmountSign()
	{
		return $this->field('ADJAdjustmentAmountSign')->getRawValue();
	}
	public function getFEOReturnAmount()
	{
		return $this->field('FEOReturnAmount')->getRawValue();
	}
	public function getFEOReturnAmountSign()
	{
		return $this->field('FEOReturnAmountSign')->getRawValue();
	}
	public function getWEPGrossRoyaltyAmount()
	{
		return $this->field('WEPGrossRoyaltyAmount')->getRawValue();
	}
	public function getWEAGrossRoyaltyAmount()
	{
		return $this->field('WEAGrossRoyaltyAmount')->getRawValue();
	}
	public function getWERGrossRoyaltyAmount()
	{
		return $this->field('WERGrossRoyaltyAmount')->getRawValue();
	}
	public function getAHPGrossAmount()
	{
		return $this->field('AHPGrossAmount')->getRawValue();
	}
}
