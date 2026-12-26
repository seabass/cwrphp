<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\TransactionHeaderRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\CrdPrefixHeader;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;

/**
 * RGT: Royalty Grand Totals Transaction (CRD 3.0 Rev5, 8.1)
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
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Remitted royalty amount values in all WEx records. Default to 0 if no WEx amounts reported.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ICCSourceSocietyContingencyAmount', [
			"Name"			=> "ICC source society contingency amount",
			"Start"			=> 38,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Source society contingency amount values in ICC records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ICCSourceSocietyContingencyAmountSign', [
			"Name"			=> "ICC source society contingency amount sign",
			"Start"			=> 56,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('ICCRemittingSocietyContingencyAmount', [
			"Name"			=> "ICC remitting society contingency amount",
			"Start"			=> 57,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Remitting society contingency amount values in ICC records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ICCRemittingSocietyContingencyAmountSign', [
			"Name"			=> "ICC remitting society contingency amount sign",
			"Start"			=> 75,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('ADJAdjustmentAmount', [
			"Name"			=> "ADJ adjustment amount",
			"Start"			=> 76,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Adjustment amount values in ADJ records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ADJAdjustmentAmountSign', [
			"Name"			=> "ADJ adjustment amount sign",
			"Start"			=> 94,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('FEOReturnAmount', [
			"Name"			=> "FEO return amount",
			"Start"			=> 95,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Return amount values in FEO records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('FEOReturnAmountSign', [
			"Name"			=> "FEO return amount sign",
			"Start"			=> 113,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('WEPGrossRoyaltyAmount', [
			"Name"			=> "WEP Gross royalty amount",
			"Start"			=> 114,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross royalty amount values in WEP records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('WEAGrossRoyaltyAmount', [
			"Name"			=> "WEA Gross royalty amount",
			"Start"			=> 132,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross royalty amount values in WEA records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('WERGrossRoyaltyAmount', [
			"Name"			=> "WER Gross royalty amount",
			"Start"			=> 150,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross royalty amount values in WER records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('AHPGrossAmount', [
			"Name"			=> "AHP Gross amount",
			"Start"			=> 168,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross royalty amount values in AHP records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('AHPGrossAmountSign', [
			"Name"			=> "AHP Gross amount sign",
			"Start"			=> 186,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('WBIGrossRoyaltyAmount', [
			"Name"			=> "WBI Gross royalty amount",
			"Start"			=> 187,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross royalty amount values in WBI records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('ICCGrossContingencyAmount', [
			"Name"			=> "ICC Gross contingency amount",
			"Start"			=> 205,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Accumulation of Gross society contingency amount values in ICC records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('WEPRemittedRoyaltyAmount', [
			"Name"			=> "WEP Remitted royalty amount",
			"Start"			=> 223,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Remitted royalty amount values in WEP records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('WEARemittedRoyaltyAmount', [
			"Name"			=> "WEA Remitted royalty amount",
			"Start"			=> 241,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Remitted royalty amount values in WEA records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('WERRemittedRoyaltyAmount', [
			"Name"			=> "WER Remitted royalty amount",
			"Start"			=> 259,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Remitted royalty amount values in WER records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('WBIRemittedRoyaltyAmount', [
			"Name"			=> "WBI Remitted royalty amount",
			"Start"			=> 277,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Remitted royalty amount values in WBI records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('AHPRemittedRoyaltyAmount', [
			"Name"			=> "AHP Remitted royalty amount",
			"Start"			=> 295,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Net accumulation of Remitted royalty amount values in AHP records.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('AHPRemittedRoyaltyAmountSign', [
			"Name"			=> "AHP Remitted royalty amount sign",
			"Start"			=> 313,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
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
	public function setAHPGrossAmountSign($value = null)
	{
		$this->field('AHPGrossAmountSign')->setValue($value);
		return $this;
	}
	public function setWBIGrossRoyaltyAmount($value = null)
	{
		$this->field('WBIGrossRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setICCGrossContingencyAmount($value = null)
	{
		$this->field('ICCGrossContingencyAmount')->setValue($value);
		return $this;
	}
	public function setWEPRemittedRoyaltyAmount($value = null)
	{
		$this->field('WEPRemittedRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setWEARemittedRoyaltyAmount($value = null)
	{
		$this->field('WEARemittedRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setWERRemittedRoyaltyAmount($value = null)
	{
		$this->field('WERRemittedRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setWBIRemittedRoyaltyAmount($value = null)
	{
		$this->field('WBIRemittedRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setAHPRemittedRoyaltyAmount($value = null)
	{
		$this->field('AHPRemittedRoyaltyAmount')->setValue($value);
		return $this;
	}
	public function setAHPRemittedRoyaltyAmountSign($value = null)
	{
		$this->field('AHPRemittedRoyaltyAmountSign')->setValue($value);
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
	public function getAHPGrossAmountSign()
	{
		return $this->field('AHPGrossAmountSign')->getRawValue();
	}
	public function getWBIGrossRoyaltyAmount()
	{
		return $this->field('WBIGrossRoyaltyAmount')->getRawValue();
	}
	public function getICCGrossContingencyAmount()
	{
		return $this->field('ICCGrossContingencyAmount')->getRawValue();
	}
	public function getWEPRemittedRoyaltyAmount()
	{
		return $this->field('WEPRemittedRoyaltyAmount')->getRawValue();
	}
	public function getWEARemittedRoyaltyAmount()
	{
		return $this->field('WEARemittedRoyaltyAmount')->getRawValue();
	}
	public function getWERRemittedRoyaltyAmount()
	{
		return $this->field('WERRemittedRoyaltyAmount')->getRawValue();
	}
	public function getWBIRemittedRoyaltyAmount()
	{
		return $this->field('WBIRemittedRoyaltyAmount')->getRawValue();
	}
	public function getAHPRemittedRoyaltyAmount()
	{
		return $this->field('AHPRemittedRoyaltyAmount')->getRawValue();
	}
	public function getAHPRemittedRoyaltyAmountSign()
	{
		return $this->field('AHPRemittedRoyaltyAmountSign')->getRawValue();
	}
}
