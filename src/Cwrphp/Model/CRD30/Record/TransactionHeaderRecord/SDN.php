<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\TransactionHeaderRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\CrdPrefixHeader;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;

/**
 * SDN: Society Distribution Notification Transaction Header (CRD 3.0 Rev5, 4.3)
 */
final class SDN extends BaseTransactionHeaderRecord
{
	use CrdPrefixHeader;

	/**
	 * Detail record types this transaction may contain, in no particular order.
	 */
	public const DETAIL_RECORD_TYPES = ['CCR', 'TDI', 'ESI', 'IPI', 'API', 'RPI'];

	public function __construct(TransactionGroup $TransactionGroup)
	{
		parent::__construct('SDN');

		$this->TransactionGroup = $TransactionGroup;

		$this->addPrefixData();

		$this->_addField('RemittingSocietyDistributionIdentifier', [
			"Name"			=> "Remitting society distribution identifier",
			"Start"			=> 20,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier for this distribution, allocated by the remitting society.",
		]);
		$this->_addField('TypeOfRightCategory', [
			"Name"			=> "Type of right category",
			"Start"			=> 30,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A code representing the right category for which royalties are being reported in this file: PER (performing), MEC (mechanical), BOT (both), SYN (synchronisation).",
			"LookupTable"	=> "CRD30\\TypeOfRightCategory",
		]);
		$this->_addField('AccountingPeriodStart', [
			"Name"			=> "Accounting period start",
			"Start"			=> 33,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Start date of the period being accounted by this distribution.",
		]);
		$this->_addField('AccountingPeriodEnd', [
			"Name"			=> "Accounting period end",
			"Start"			=> 41,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "End date of the period being accounted by this distribution.",
		]);
		$this->_addField('RecipientCode', [
			"Name"			=> "Recipient Society / Publisher code",
			"Start"			=> 49,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Society number, or publisher IP Name Number.",
		]);
		$this->_addField('NameOfRecipient', [
			"Name"			=> "Name of recipient",
			"Start"			=> 60,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Name of receiving society, or name of receiving publisher.",
		]);
		$this->_addField('BankPaymentDate', [
			"Name"			=> "Bank payment date",
			"Start"			=> 105,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Date upon which transfer of payment remittance to the recipient was started. (Zero if not applicable.)",
		]);
		$this->_addField('AmountDecimalPlaces', [
			"Name"			=> "Amount decimal places",
			"Start"			=> 113,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number of decimal places used in amount fields in the file. Must be 0, 2, 4 or 6.",
			"DefaultValue"	=> 2,
		]);
		$this->_addField('PercentageDecimalPlaces', [
			"Name"			=> "Percentage decimal places",
			"Start"			=> 114,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number of decimal places used in percentages, such as ownership, royalty rates, and other calculation fields. Must be 2 or 4.",
			"DefaultValue"	=> 2,
		]);
		$this->_addField('VersionNumber', [
			"Name"			=> "Version number",
			"Start"			=> 115,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "CIS version number of the submitted file's data records: \"0300\" (Rev0), \"0301\" (Rev1), \"03.02\" to \"03.05\" (Rev2 to Rev5).",
			"DynamicValue"	=> fn() => $this->getTransmission() ? $this->getTransmission()->getVersionNumber() : null,
		]);
		$this->_addField('RemittanceCurrency', [
			"Name"			=> "Remittance currency",
			"Start"			=> 120,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code identifying the currency of the remittance made to the recipient for this distribution (ISO 4217).",
			"LookupTable"	=> "CRD30\\Currency",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * DETAIL RECORDS
	 * ==============================================
	 */

	public function createCCRRecord(): \Cwrphp\Model\CRD30\Record\DetailRecord\CCR
	{
		return $this->createDetail('CCR');
	}

	public function createTDIRecord(): \Cwrphp\Model\CRD30\Record\DetailRecord\TDI
	{
		return $this->createDetail('TDI');
	}

	public function createESIRecord(): \Cwrphp\Model\CRD30\Record\DetailRecord\ESI
	{
		return $this->createDetail('ESI');
	}

	public function createIPIRecord(): \Cwrphp\Model\CRD30\Record\DetailRecord\IPI
	{
		return $this->createDetail('IPI');
	}

	public function createAPIRecord(): \Cwrphp\Model\CRD30\Record\DetailRecord\API
	{
		return $this->createDetail('API');
	}

	public function createRPIRecord(): \Cwrphp\Model\CRD30\Record\DetailRecord\RPI
	{
		return $this->createDetail('RPI');
	}

	/**
	 * @return \Cwrphp\Model\CRD30\Record\DetailRecord\CCR[]
	 */
	public function getCCRRecords(): array
	{
		return $this->getDetailRecordsOfType('CCR');
	}

	/**
	 * @return \Cwrphp\Model\CRD30\Record\DetailRecord\TDI[]
	 */
	public function getTDIRecords(): array
	{
		return $this->getDetailRecordsOfType('TDI');
	}

	/**
	 * @return \Cwrphp\Model\CRD30\Record\DetailRecord\ESI[]
	 */
	public function getESIRecords(): array
	{
		return $this->getDetailRecordsOfType('ESI');
	}

	/**
	 * @return \Cwrphp\Model\CRD30\Record\DetailRecord\IPI[]
	 */
	public function getIPIRecords(): array
	{
		return $this->getDetailRecordsOfType('IPI');
	}

	/**
	 * @return \Cwrphp\Model\CRD30\Record\DetailRecord\API[]
	 */
	public function getAPIRecords(): array
	{
		return $this->getDetailRecordsOfType('API');
	}

	/**
	 * @return \Cwrphp\Model\CRD30\Record\DetailRecord\RPI[]
	 */
	public function getRPIRecords(): array
	{
		return $this->getDetailRecordsOfType('RPI');
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setRemittingSocietyDistributionIdentifier($value = null)
	{
		$this->field('RemittingSocietyDistributionIdentifier')->setValue($value);
		return $this;
	}
	public function setTypeOfRightCategory($value = null)
	{
		$this->field('TypeOfRightCategory')->setValue($value);
		return $this;
	}
	public function setAccountingPeriodStart($value = null)
	{
		$this->field('AccountingPeriodStart')->setValue($value);
		return $this;
	}
	public function setAccountingPeriodEnd($value = null)
	{
		$this->field('AccountingPeriodEnd')->setValue($value);
		return $this;
	}
	public function setRecipientCode($value = null)
	{
		$this->field('RecipientCode')->setValue($value);
		return $this;
	}
	public function setNameOfRecipient($value = null)
	{
		$this->field('NameOfRecipient')->setValue($value);
		return $this;
	}
	public function setBankPaymentDate($value = null)
	{
		$this->field('BankPaymentDate')->setValue($value);
		return $this;
	}
	public function setAmountDecimalPlaces($value = null)
	{
		$this->field('AmountDecimalPlaces')->setValue($value);
		return $this;
	}
	public function setPercentageDecimalPlaces($value = null)
	{
		$this->field('PercentageDecimalPlaces')->setValue($value);
		return $this;
	}
	public function setVersionNumber($value = null)
	{
		$this->field('VersionNumber')->disableDynamicValue();
		$this->field('VersionNumber')->setValue($value);
		return $this;
	}
	public function setRemittanceCurrency($value = null)
	{
		$this->field('RemittanceCurrency')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getRemittingSocietyDistributionIdentifier()
	{
		return $this->field('RemittingSocietyDistributionIdentifier')->getRawValue();
	}
	public function getTypeOfRightCategory()
	{
		return $this->field('TypeOfRightCategory')->getRawValue();
	}
	public function getAccountingPeriodStart()
	{
		return $this->field('AccountingPeriodStart')->getRawValue();
	}
	public function getAccountingPeriodEnd()
	{
		return $this->field('AccountingPeriodEnd')->getRawValue();
	}
	public function getRecipientCode()
	{
		return $this->field('RecipientCode')->getRawValue();
	}
	public function getNameOfRecipient()
	{
		return $this->field('NameOfRecipient')->getRawValue();
	}
	public function getBankPaymentDate()
	{
		return $this->field('BankPaymentDate')->getRawValue();
	}
	public function getAmountDecimalPlaces()
	{
		return $this->field('AmountDecimalPlaces')->getRawValue();
	}
	public function getPercentageDecimalPlaces()
	{
		return $this->field('PercentageDecimalPlaces')->getRawValue();
	}
	public function getVersionNumber()
	{
		return $this->field('VersionNumber')->getRawValue();
	}
	public function getRemittanceCurrency()
	{
		return $this->field('RemittanceCurrency')->getRawValue();
	}
}
