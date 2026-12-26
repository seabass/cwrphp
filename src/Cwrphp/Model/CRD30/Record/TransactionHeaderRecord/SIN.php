<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\TransactionHeaderRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\CrdPrefixHeader;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;

/**
 * SIN: Society-specific Information Notification Transaction Header (CRD 3.0 Rev5, 7.1)
 */
final class SIN extends BaseTransactionHeaderRecord
{
	use CrdPrefixHeader;

	/**
	 * Detail record types this transaction may contain, in no particular order.
	 */
	public const DETAIL_RECORD_TYPES = ['SID'];

	public function __construct(TransactionGroup $TransactionGroup)
	{
		parent::__construct('SIN');

		$this->TransactionGroup = $TransactionGroup;

		$this->addPrefixData();

		$this->_addField('SIDType', [
			"Name"			=> "SID type",
			"Start"			=> 20,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A unique detail type code as agreed between parties to the exchange. The first three positions must be the CISAC code of the recipient society, or zeroes if the recipient is not a society.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * DETAIL RECORDS
	 * ==============================================
	 */

	public function createSIDRecord(): \Cwrphp\Model\CRD30\Record\DetailRecord\SID
	{
		return $this->createDetail('SID');
	}

	/**
	 * @return \Cwrphp\Model\CRD30\Record\DetailRecord\SID[]
	 */
	public function getSIDRecords(): array
	{
		return $this->getDetailRecordsOfType('SID');
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setSIDType($value = null)
	{
		$this->field('SIDType')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getSIDType()
	{
		return $this->field('SIDType')->getRawValue();
	}
}
