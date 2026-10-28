<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\MWN;

/**
 * MDR: Musical Work Distribution Status Right Detail Record (CRD 3.0 Rev5, 5.4). Belongs to an MWN transaction.
 */
final class MDR extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('MDR', $TransactionGroup, $Header);

		$this->_addField('RightCode', [
			"Name"			=> "Right Code",
			"Start"			=> 20,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Right code of the single right as defined in the IPI System (cross reference table, appendix 10.12).",
			"LookupTable"	=> "CRD30\\IpiRightCode",
		]);
		$this->_addField('TypeOfRightCategory', [
			"Name"			=> "Type of right category",
			"Start"			=> 22,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "A code representing the right category to which the right code MDR-4 refers. Must be present if SDN-5 is \"BOT\".",
			"LookupTable"	=> "CRD30\\TypeOfRightCategory",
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
	public function setRightCode($value = null)
	{
		$this->field('RightCode')->setValue($value);
		return $this;
	}
	public function setTypeOfRightCategory($value = null)
	{
		$this->field('TypeOfRightCategory')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getRightCode()
	{
		return $this->field('RightCode')->getRawValue();
	}
	public function getTypeOfRightCategory()
	{
		return $this->field('TypeOfRightCategory')->getRawValue();
	}
}
