<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\TransactionHeaderRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\CrdPrefixHeader;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;

/**
 * ACK: Acknowledgement Transaction Header (CRD 2.2 Rev0, 9.1)
 */
final class ACK extends BaseTransactionHeaderRecord
{
	use CrdPrefixHeader;

	/**
	 * Detail record types this transaction may contain, in no particular order.
	 */
	public const DETAIL_RECORD_TYPES = ['SPW', 'UPA'];

	public function __construct(TransactionGroup $TransactionGroup)
	{
		parent::__construct('ACK');

		$this->TransactionGroup = $TransactionGroup;

		$this->addPrefixData();

		$this->_addField('RemittingSocietyDistributionIdentifier', [
			"Name"			=> "Remitting society distribution identifier",
			"Start"			=> 20,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The unique identifier for this distribution, allocated by the remitting society (SDN-4 of the acknowledged file).",
		]);
		$this->_addField('AccountingPeriodStart', [
			"Name"			=> "Accounting period start",
			"Start"			=> 30,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Date of the start of the period being accounted by this distribution (SDN-6).",
		]);
		$this->_addField('AccountingPeriodEnd', [
			"Name"			=> "Accounting period end",
			"Start"			=> 38,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Date of the end of the period being accounted by this distribution (SDN-7).",
		]);
		$this->_addField('FileName', [
			"Name"			=> "File name",
			"Start"			=> 46,
			"Size"			=> 64,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The name of the original distribution file as allocated by the submitter and sent to the recipient.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * DETAIL RECORDS
	 * ==============================================
	 */

	public function createSPWRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\SPW
	{
		return $this->createDetail('SPW');
	}

	public function createUPARecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\UPA
	{
		return $this->createDetail('UPA');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\SPW[]
	 */
	public function getSPWRecords(): array
	{
		return $this->getDetailRecordsOfType('SPW');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\UPA[]
	 */
	public function getUPARecords(): array
	{
		return $this->getDetailRecordsOfType('UPA');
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
	public function setFileName($value = null)
	{
		$this->field('FileName')->setValue($value);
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
	public function getAccountingPeriodStart()
	{
		return $this->field('AccountingPeriodStart')->getRawValue();
	}
	public function getAccountingPeriodEnd()
	{
		return $this->field('AccountingPeriodEnd')->getRawValue();
	}
	public function getFileName()
	{
		return $this->field('FileName')->getRawValue();
	}
}
