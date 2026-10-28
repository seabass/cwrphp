<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\SDN;

/**
 * IPI: Interested Party Information Detail Record (CRD 3.0 Rev5, 4.7). Belongs to an SDN transaction.
 */
final class IPI extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, SDN $Header)
	{
		parent::__construct('IPI', $TransactionGroup, $Header);

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party number",
			"Start"			=> 20,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the interested party by the remitting society; this may or may not be the interested party's IP-NAME-NUMBER.",
		]);
		$this->_addField('GenericTypeOfIP', [
			"Name"			=> "Generic type of IP",
			"Start"			=> 31,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Type of interested party: C = creator, P = publisher.",
		]);
		$this->_addField('IPNameNumber', [
			"Name"			=> "IP-NAME-NUMBER",
			"Start"			=> 32,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number of the interested party's \"name\" record in the IPI database; zeroes permitted.",
		]);
		$this->_addField('IPName', [
			"Name"			=> "IP name",
			"Start"			=> 43,
			"Size"			=> 90,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Name of the interested party (company name, or surname for a person).",
		]);
		$this->_addField('IPFirstName', [
			"Name"			=> "IP first name",
			"Start"			=> 133,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the interested party (natural persons only).",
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
	public function setInterestedPartyNumber($value = null)
	{
		$this->field('InterestedPartyNumber')->setValue($value);
		return $this;
	}
	public function setGenericTypeOfIP($value = null)
	{
		$this->field('GenericTypeOfIP')->setValue($value);
		return $this;
	}
	public function setIPNameNumber($value = null)
	{
		$this->field('IPNameNumber')->setValue($value);
		return $this;
	}
	public function setIPName($value = null)
	{
		$this->field('IPName')->setValue($value);
		return $this;
	}
	public function setIPFirstName($value = null)
	{
		$this->field('IPFirstName')->setValue($value);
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
	public function getGenericTypeOfIP()
	{
		return $this->field('GenericTypeOfIP')->getRawValue();
	}
	public function getIPNameNumber()
	{
		return $this->field('IPNameNumber')->getRawValue();
	}
	public function getIPName()
	{
		return $this->field('IPName')->getRawValue();
	}
	public function getIPFirstName()
	{
		return $this->field('IPFirstName')->getRawValue();
	}
}
