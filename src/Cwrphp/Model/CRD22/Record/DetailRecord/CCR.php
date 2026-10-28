<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;
use Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\SDN;

/**
 * CCR: Currency Conversion Rate Detail Record (CRD 2.2 Rev0, 4.4). Belongs to an SDN transaction.
 */
final class CCR extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, SDN $Header)
	{
		parent::__construct('CCR', $TransactionGroup, $Header);

		$this->_addField('CurrencyCode', [
			"Name"			=> "Currency code",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Currency code (ISO 4217) of royalty amounts that differ from the currency of remittance (SDN-14).",
			"LookupTable"	=> "CRD22\\Currency",
		]);
		$this->_addField('Rate', [
			"Name"			=> "Rate",
			"Start"			=> 23,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The conversion rate, expressed as a factor with 6 decimal places, that was used to convert royalties in the (CCR-4) currency to the currency of remittance (SDN-14).",
			"Decimals"		=> 6,
		]);

		return $this;
	}

	public function getSDN(): SDN
	{
		return $this->Header;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setCurrencyCode($value = null)
	{
		$this->field('CurrencyCode')->setValue($value);
		return $this;
	}
	public function setRate($value = null)
	{
		$this->field('Rate')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getCurrencyCode()
	{
		return $this->field('CurrencyCode')->getRawValue();
	}
	public function getRate()
	{
		return $this->field('Rate')->getRawValue();
	}
}
