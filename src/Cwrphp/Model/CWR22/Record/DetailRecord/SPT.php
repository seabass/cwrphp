<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

// TODO: abstract as SPT or OPT
final class SPT extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $SPU;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\SPU &$SPU,
	) {
		parent::__construct('SPT');

		$this->TransactionGroup = $TransactionGroup;
		$this->SPU = $SPU;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. This field is required for record type SPU and optional for record type OPU.",
			"DynamicValue"	=> fn() => $this->SPU->getInterestedPartyNumber(),
		]);
		$this->_addField('Constant', [
			"Name"			=> "Constant",
			"Start"			=> 29,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. This field is required for record type SPU and optional for record type OPU.",
		]);

		$this->_addField('PRCollectionShare', [
			"Name"			=> "PR Collection Share",
			"Start"			=> 35,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for performance of the work which will be collected by (paid to) the publisher within the above Territory. It can be a range from 0 to 50.00.",
		]);


		$this->_addField('MRCollectionShare', [
			"Name"			=> "MR Collection Share",
			"Start"			=> 40,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for sales of CDs, Cassette Tapes, etc. in which the work is included which will be collected by (paid to) the publisher. It can be a range from 0 to 100.00.",
		]);


		$this->_addField('SRCollectionShare', [
			"Name"			=> "SR Collection Share",
			"Start"			=> 45,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for Synchronization rights to the work which will be collected by (paid to) the publisher. It can be a range from 0 to 100.00.",
		]);
		$this->_addField('InclusionExclusionIndicator', [
			"Name"			=> "Inclusion/Exclusion Indicator",
			"Start"			=> 50,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "This is a marker which shows whether the territory specified in this record is part of the territorial scope of the agreement or not. Possible entries are I (= territory included) and E (= territory excluded). TIS Numeric",
			"LookupTable"	=> "InclusionExclusionIndicator",
		]);

		$this->_addField('TISNumericCode', [
			"Name"			=> "TIS Numeric Code",
			"Start"			=> 51,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Numeric identifier of a territory according to the new CISAC Territory Standard.",
			//"DefaultValue"	=> "NWR",
			"LookupTable"	=> "Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('SharesChange', [
			"Name"			=> "Shares change",
			"Start"			=> 55,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If the shares for the writer interest change as a result of sub-publication in this territory or for a similar reason, set this field to “Y”.",
		]);
		$this->_addField('SequenceNumber', [
			"Name"			=> "Sequence #",
			"Start"			=> 56,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A sequential number assigned to each territory following an SPU.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setInterestedPartyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setPRCollectionShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PRCollectionShare']->setValue($value);
		return $this;
	}
	public function setMRCollectionShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MRCollectionShare']->setValue($value);
		return $this;
	}
	public function setSRCollectionShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SRCollectionShare']->setValue($value);
		return $this;
	}
	public function setInclusionExclusionIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InclusionExclusionIndicator']->setValue($value);
		return $this;
	}
	public function setTISNumericCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TISNumericCode']->setValue($value);
		return $this;
	}
	public function setSharesChange($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SharesChange']->setValue($value);
		return $this;
	}
	public function setSequenceNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SequenceNumber']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getInterestedPartyNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getPRCollectionShare()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PRCollectionShare']->getRawValue();
	}
	public function getMRCollectionShare()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MRCollectionShare']->getRawValue();
	}
	public function getSRCollectionShare()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SRCollectionShare']->getRawValue();
	}
	public function getInclusionExclusionIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InclusionExclusionIndicator']->getRawValue();
	}
	public function getTISNumericCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TISNumericCode']->getRawValue();
	}
	public function getSharesChange()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SharesChange']->getRawValue();
	}
	public function getSequenceNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SequenceNumber']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{
		/*
		 * 1. When entered, SPT records must follow an SPU, NPN or SPT record. (TR)
		 */



		/*
		 * 2. The Interested Party # must be entered and must be equal to the Interested Party # on the previous SPU record. (TR)
		 */
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "InterestedPartyNumber",
			"ErrorLevel"	=> "TR",
			"Description"	=> "The Interested Party # must be entered and must be equal to the Interested Party # on the previous SPU record. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
				new Rules\Equals($this->SPU->getInterestedPartyNumber()),
			),
		]);




		/*
		 * 3. Edit has been removed.
		 */



		/*
		 * 4. Edit has been removed.
		 */



		/*
		 * 5. Edit has been removed.
		 */



		/*
		 * 6. PR Collection Share must be between 00000 (0%) and 5000 (50%). (TR)
		 */
		$this->addFieldLevelValidationRule(6, [
			"FieldName"		=> "PRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "PR Collection Share must be between 00000 (0%) and 5000 (50%). (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,5000),
			),
		]);



		/*
		 * 7. MR Collection Share must be between 00000 (0%) and 10000 (100%). (TR)
		 */
		$this->addFieldLevelValidationRule(7, [
			"FieldName"		=> "MRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "MR Collection Share must be between 00000 (0%) and 10000 (100%). (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,10000),
			),
		]);



		/*
		 * 8. SR Collection Share must be between 00000 (0%) and 10000 (100%). (TR)
		 */
		$this->addFieldLevelValidationRule(8, [
			"FieldName"		=> "SRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "SR Collection Share must be between 00000 (0%) and 10000 (100%). (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,10000),
			),
		]);



		/*
		 * 9. TIS Numeric Code must be entered and must match an entry in the TIS database. (TR)
		 */
		$LookupProcessor_TISNumericCode = new LookupProcessor('TISNumericCode');
		$this->addFieldLevelValidationRule(9, [
			"FieldName"		=> "TISNumericCode",
			"ErrorLevel"	=> "TR",
			"Description"	=> "TIS Numeric Code must be entered and must match an entry in the TIS database. (TR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_TISNumericCode->getDataKeys()),
			),
		]);



		/*
		 * 10. Inclusion/Exclusion Indicator must be entered and must be either “E” for excluded or “I” for included. (TR)
		 */
		$LookupProcessor_InclusionExclusionIndicator = new LookupProcessor('InclusionExclusionIndicator');
		$this->addFieldLevelValidationRule(10, [
			"FieldName"		=> "InclusionExclusionIndicator",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Inclusion/Exclusion Indicator must be entered and must be either “E” for excluded or “I” for included. (TR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_InclusionExclusionIndicator->getDataKeys()),
			),
		]);



		/*
		 * 11. If Shares change is entered, it must be set to “Y” or “N”. (FR - default – “N”)
		 */
		$this->addFieldLevelValidationRule(3, [
			"FieldName"		=> "LanguageCode",
			"ErrorLevel"	=> "FR",
			"Description"	=> "If Shares change is entered, it must be set to “Y” or “N”. (FR - default – “N”)",
			"Rules"			=> new Rules\When(
				new Rules\In(['Y','N']),
				true,
				new Rules\Optional(),
			),
		]);



		/*
		 * 12. Sequence # must be present. (RR)
		 */
		$this->addFieldLevelValidationRule(12, [
			"FieldName"		=> "SequenceNumber",
			"ErrorLevel"	=> "RR",
			"Description"	=> "Sequence # must be present. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);



		/*
		 * 13. Sequence # must be 1 for the first SPT/OPT after an SPU/OPU, and increment by 1 for each subsequent SPT. (RR)
		 */



		/*
		 * 14. When entered, OPT records must follow an SPU, NPN, SPT, OPU or OPT record. (TR)
		 */



	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
