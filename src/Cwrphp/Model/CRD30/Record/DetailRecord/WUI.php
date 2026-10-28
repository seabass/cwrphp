<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\MWN;

/**
 * WUI: Work Exploitation, Unidentified Performance Information Detail Record (CRD 3.0 Rev5, 5.14). Belongs to an MWN transaction.
 */
final class WUI extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('WUI', $TransactionGroup, $Header);

		$this->_addField('UPIReferenceNumber', [
			"Name"			=> "UPI reference number",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The reference number from the UPI (Unidentified Performance Information) record to which the preceding WEx relates.",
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
	public function setUPIReferenceNumber($value = null)
	{
		$this->field('UPIReferenceNumber')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getUPIReferenceNumber()
	{
		return $this->field('UPIReferenceNumber')->getRawValue();
	}
}
