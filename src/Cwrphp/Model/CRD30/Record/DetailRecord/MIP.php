<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\MWN;

/**
 * MIP: Musical Work Interested Party Detail Record (CRD 3.0 Rev5, 5.6). Belongs to an MWN transaction.
 */
final class MIP extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('MIP', $TransactionGroup, $Header);

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party number",
			"Start"			=> 20,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the interested party by the remitting society (IPI-4); this may or may not be the interested party's IP-NAME-NUMBER.",
		]);
		$this->_addField('IPSociety', [
			"Name"			=> "IP Society",
			"Start"			=> 31,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "CISAC code of the society that the remitting society believes this interested party is affiliated with; 099 when no valid agreement exists in IPI, 000 for public domain.",
			"LookupTable"	=> "CRD30\\SocietyCode",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('IPRole', [
			"Name"			=> "IP role",
			"Start"			=> 34,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Interested party's role in the musical work (Works IP Role table of ISAVI-0059R4).",
		]);
		$this->_addField('ShareNumerator', [
			"Name"			=> "Share numerator",
			"Start"			=> 36,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Share numerator.",
		]);
		$this->_addField('ShareDenominator', [
			"Name"			=> "Share denominator",
			"Start"			=> 41,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Share denominator.",
		]);
		$this->_addField('SharePercentage', [
			"Name"			=> "Share percentage",
			"Start"			=> 46,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Share as a percentage.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('NationalAgreementNumber', [
			"Name"			=> "National agreement number",
			"Start"			=> 54,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Unique identifier assigned to the agreement by the remitting society under which this interested party (sharer) has acquired rights to this work.",
		]);
		$this->_addField('NationalAdministratorNumber', [
			"Name"			=> "National administrator number",
			"Start"			=> 68,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Unique identifier assigned to the administrator by the remitting society (an interested party number, IPI-4).",
		]);
		$this->_addField('ContractIndicator', [
			"Name"			=> "Contract indicator",
			"Start"			=> 79,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indication of a contractual arrangement. Where an interested party (right owner) is represented by another interested party in the same work, the parties will have the same contract indicator value.",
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
	public function setInterestedPartyNumber($value = null)
	{
		$this->field('InterestedPartyNumber')->setValue($value);
		return $this;
	}
	public function setIPSociety($value = null)
	{
		$this->field('IPSociety')->setValue($value);
		return $this;
	}
	public function setIPRole($value = null)
	{
		$this->field('IPRole')->setValue($value);
		return $this;
	}
	public function setShareNumerator($value = null)
	{
		$this->field('ShareNumerator')->setValue($value);
		return $this;
	}
	public function setShareDenominator($value = null)
	{
		$this->field('ShareDenominator')->setValue($value);
		return $this;
	}
	public function setSharePercentage($value = null)
	{
		$this->field('SharePercentage')->setValue($value);
		return $this;
	}
	public function setNationalAgreementNumber($value = null)
	{
		$this->field('NationalAgreementNumber')->setValue($value);
		return $this;
	}
	public function setNationalAdministratorNumber($value = null)
	{
		$this->field('NationalAdministratorNumber')->setValue($value);
		return $this;
	}
	public function setContractIndicator($value = null)
	{
		$this->field('ContractIndicator')->setValue($value);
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
	public function getIPSociety()
	{
		return $this->field('IPSociety')->getRawValue();
	}
	public function getIPRole()
	{
		return $this->field('IPRole')->getRawValue();
	}
	public function getShareNumerator()
	{
		return $this->field('ShareNumerator')->getRawValue();
	}
	public function getShareDenominator()
	{
		return $this->field('ShareDenominator')->getRawValue();
	}
	public function getSharePercentage()
	{
		return $this->field('SharePercentage')->getRawValue();
	}
	public function getNationalAgreementNumber()
	{
		return $this->field('NationalAgreementNumber')->getRawValue();
	}
	public function getNationalAdministratorNumber()
	{
		return $this->field('NationalAdministratorNumber')->getRawValue();
	}
	public function getContractIndicator()
	{
		return $this->field('ContractIndicator')->getRawValue();
	}
}
