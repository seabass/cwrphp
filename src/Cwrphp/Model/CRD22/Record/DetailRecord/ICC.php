<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;
use Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\MWN;

/**
 * ICC: Interested Party Categorized Contingency Payments Detail Record (CRD 2.2 Rev0, 5.7). Belongs to an MWN transaction.
 */
final class ICC extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('ICC', $TransactionGroup, $Header);

		$this->_addField('ReferenceIdentifier', [
			"Name"			=> "Reference identifier",
			"Start"			=> 20,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier of this record (validation rule C).",
		]);
		$this->_addField('ExploitationSourceIdentifier', [
			"Name"			=> "Exploitation source identifier",
			"Start"			=> 35,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Identifier assigned to the source by the remitting society (ESI-4).",
		]);
		$this->_addField('Currency', [
			"Name"			=> "Currency",
			"Start"			=> 55,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code identifying the currency of the reported contingency payment amounts.",
			"LookupTable"	=> "CRD22\\Currency",
		]);
		$this->_addField('SourceSocietyContingencyAmount', [
			"Name"			=> "Source society contingency amount",
			"Start"			=> 58,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Amount paid by source collection society for extraordinary situations.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('SourceSocietyContingencyAmountSign', [
			"Name"			=> "Source society contingency amount sign",
			"Start"			=> 70,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('RemittingSocietyContingencyAmount', [
			"Name"			=> "Remitting society contingency amount",
			"Start"			=> 71,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Amount paid by remitting collection society for extraordinary situations.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('RemittingSocietyContingencyAmountSign', [
			"Name"			=> "Remitting society contingency amount sign",
			"Start"			=> 83,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('ContingencyRate', [
			"Name"			=> "Contingency rate",
			"Start"			=> 84,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Percentage rate used to calculate the contingency.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('DistributionCategory', [
			"Name"			=> "Distribution category (type)",
			"Start"			=> 92,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Source of use generating royalties (e.g. radio, TV, cinema, sound carriers).",
			"LookupTable"	=> "CRD22\\DistributionCategory",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party number",
			"Start"			=> 94,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the interested party by the remitting society (IPI-4).",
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
	public function setReferenceIdentifier($value = null)
	{
		$this->field('ReferenceIdentifier')->setValue($value);
		return $this;
	}
	public function setExploitationSourceIdentifier($value = null)
	{
		$this->field('ExploitationSourceIdentifier')->setValue($value);
		return $this;
	}
	public function setCurrency($value = null)
	{
		$this->field('Currency')->setValue($value);
		return $this;
	}
	public function setSourceSocietyContingencyAmount($value = null)
	{
		$this->field('SourceSocietyContingencyAmount')->setValue($value);
		return $this;
	}
	public function setSourceSocietyContingencyAmountSign($value = null)
	{
		$this->field('SourceSocietyContingencyAmountSign')->setValue($value);
		return $this;
	}
	public function setRemittingSocietyContingencyAmount($value = null)
	{
		$this->field('RemittingSocietyContingencyAmount')->setValue($value);
		return $this;
	}
	public function setRemittingSocietyContingencyAmountSign($value = null)
	{
		$this->field('RemittingSocietyContingencyAmountSign')->setValue($value);
		return $this;
	}
	public function setContingencyRate($value = null)
	{
		$this->field('ContingencyRate')->setValue($value);
		return $this;
	}
	public function setDistributionCategory($value = null)
	{
		$this->field('DistributionCategory')->setValue($value);
		return $this;
	}
	public function setInterestedPartyNumber($value = null)
	{
		$this->field('InterestedPartyNumber')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getReferenceIdentifier()
	{
		return $this->field('ReferenceIdentifier')->getRawValue();
	}
	public function getExploitationSourceIdentifier()
	{
		return $this->field('ExploitationSourceIdentifier')->getRawValue();
	}
	public function getCurrency()
	{
		return $this->field('Currency')->getRawValue();
	}
	public function getSourceSocietyContingencyAmount()
	{
		return $this->field('SourceSocietyContingencyAmount')->getRawValue();
	}
	public function getSourceSocietyContingencyAmountSign()
	{
		return $this->field('SourceSocietyContingencyAmountSign')->getRawValue();
	}
	public function getRemittingSocietyContingencyAmount()
	{
		return $this->field('RemittingSocietyContingencyAmount')->getRawValue();
	}
	public function getRemittingSocietyContingencyAmountSign()
	{
		return $this->field('RemittingSocietyContingencyAmountSign')->getRawValue();
	}
	public function getContingencyRate()
	{
		return $this->field('ContingencyRate')->getRawValue();
	}
	public function getDistributionCategory()
	{
		return $this->field('DistributionCategory')->getRawValue();
	}
	public function getInterestedPartyNumber()
	{
		return $this->field('InterestedPartyNumber')->getRawValue();
	}
}
