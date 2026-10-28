<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;
use Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\SDN;

/**
 * ESI: Exploitation Source Information Detail Record (CRD 2.2 Rev0, 4.6). Belongs to an SDN transaction.
 */
final class ESI extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, SDN $Header)
	{
		parent::__construct('ESI', $TransactionGroup, $Header);

		$this->_addField('ExploitationSourceIdentifier', [
			"Name"			=> "Exploitation source identifier",
			"Start"			=> 20,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the source by the remitting society (internal number).",
		]);
		$this->_addField('ExploitationSourceName', [
			"Name"			=> "Exploitation source name",
			"Start"			=> 40,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Name of the source (client), which may be a broadcaster, a broadcast channel, a record label, concert, venue, etc.",
		]);
		$this->_addField('ExploitationSourceType', [
			"Name"			=> "Exploitation source type",
			"Start"			=> 70,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Type of source; refer to Exploitation Source Type table.",
			"LookupTable"	=> "CRD22\\ExploitationSourceType",
		]);
		$this->_addField('ExploitationTerritoryCode', [
			"Name"			=> "Exploitation territory code",
			"Start"			=> 72,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "TIS code of the territory of performance, sale or use.",
			"LookupTable"	=> "CRD22\\Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('ExploitationTerritoryCodeValidFromDate', [
			"Name"			=> "Exploitation territory code valid from date",
			"Start"			=> 76,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Valid from date of the exploitation territory code.",
		]);
		$this->_addField('ExploitationTerritoryAbbreviatedName', [
			"Name"			=> "Exploitation territory abbreviated name",
			"Start"			=> 84,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "TIS abbreviated name of the exploitation territory code.",
		]);
		$this->_addField('ExploitationTerritoryAbbreviatedNameValidFromDate', [
			"Name"			=> "Exploitation territory abbreviated name valid from date",
			"Start"			=> 104,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Valid from date of the exploitation territory abbreviated name.",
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
	public function setExploitationSourceIdentifier($value = null)
	{
		$this->field('ExploitationSourceIdentifier')->setValue($value);
		return $this;
	}
	public function setExploitationSourceName($value = null)
	{
		$this->field('ExploitationSourceName')->setValue($value);
		return $this;
	}
	public function setExploitationSourceType($value = null)
	{
		$this->field('ExploitationSourceType')->setValue($value);
		return $this;
	}
	public function setExploitationTerritoryCode($value = null)
	{
		$this->field('ExploitationTerritoryCode')->setValue($value);
		return $this;
	}
	public function setExploitationTerritoryCodeValidFromDate($value = null)
	{
		$this->field('ExploitationTerritoryCodeValidFromDate')->setValue($value);
		return $this;
	}
	public function setExploitationTerritoryAbbreviatedName($value = null)
	{
		$this->field('ExploitationTerritoryAbbreviatedName')->setValue($value);
		return $this;
	}
	public function setExploitationTerritoryAbbreviatedNameValidFromDate($value = null)
	{
		$this->field('ExploitationTerritoryAbbreviatedNameValidFromDate')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getExploitationSourceIdentifier()
	{
		return $this->field('ExploitationSourceIdentifier')->getRawValue();
	}
	public function getExploitationSourceName()
	{
		return $this->field('ExploitationSourceName')->getRawValue();
	}
	public function getExploitationSourceType()
	{
		return $this->field('ExploitationSourceType')->getRawValue();
	}
	public function getExploitationTerritoryCode()
	{
		return $this->field('ExploitationTerritoryCode')->getRawValue();
	}
	public function getExploitationTerritoryCodeValidFromDate()
	{
		return $this->field('ExploitationTerritoryCodeValidFromDate')->getRawValue();
	}
	public function getExploitationTerritoryAbbreviatedName()
	{
		return $this->field('ExploitationTerritoryAbbreviatedName')->getRawValue();
	}
	public function getExploitationTerritoryAbbreviatedNameValidFromDate()
	{
		return $this->field('ExploitationTerritoryAbbreviatedNameValidFromDate')->getRawValue();
	}
}
