<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;
use Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\MWN;

/**
 * OIP: Other Interested Party Detail Record (CRD 2.2 Rev0, 5.2). Belongs to an MWN transaction.
 */
final class OIP extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('OIP', $TransactionGroup, $Header);

		$this->_addField('OtherIPName', [
			"Name"			=> "Other IP name",
			"Start"			=> 20,
			"Size"			=> 90,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Name of the interested party.",
		]);
		$this->_addField('OtherIPFirstName', [
			"Name"			=> "Other IP first name",
			"Start"			=> 110,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the interested party.",
		]);
		$this->_addField('OtherIPDescription', [
			"Name"			=> "Other IP description",
			"Start"			=> 155,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Textual description of the OIP interest in the work; for example \"Conductor\", \"Solo Pianist\", \"Record Label\".",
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
	public function setOtherIPName($value = null)
	{
		$this->field('OtherIPName')->setValue($value);
		return $this;
	}
	public function setOtherIPFirstName($value = null)
	{
		$this->field('OtherIPFirstName')->setValue($value);
		return $this;
	}
	public function setOtherIPDescription($value = null)
	{
		$this->field('OtherIPDescription')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getOtherIPName()
	{
		return $this->field('OtherIPName')->getRawValue();
	}
	public function getOtherIPFirstName()
	{
		return $this->field('OtherIPFirstName')->getRawValue();
	}
	public function getOtherIPDescription()
	{
		return $this->field('OtherIPDescription')->getRawValue();
	}
}
