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

final class NWN extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $SWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\SWR &$SWR,
	) {
		parent::__construct('NWN');

		$this->TransactionGroup = $TransactionGroup;
		$this->SWR = $SWR;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher.",
			"DynamicValue"	=> fn() => $this->SWR->getInterestedPartyNumber(),
		]);

		$this->_addField('WriterLastName', [
			"Name"			=> "Writer Last Name",
			"Start"			=> 29,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The last name of this writer. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name. This field is required for record type SWR and optional for record type OWR.",
		]);
		$this->_addField('WriterFirstName', [
			"Name"			=> "Writer First Name",
			"Start"			=> 189,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The first name of this writer.",
		]);

		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 349,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the name – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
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
	public function setWriterLastName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterLastName']->setValue($value);
		return $this;
	}
	public function setWriterFirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterFirstName']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getInterestedPartyNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getWriterLastName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterLastName']->getRawValue();
	}
	public function getWriterFirstName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterFirstName']->getRawValue();
	}
	public function getLanguageCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{
		/*
		 * 1. Interested Party # must be entered and must match the Interested Party # of the corresponding SWR record. (RR)
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "InterestedPartyNumber",
			"ErrorLevel"	=> "RR",
			"Description"	=> "Interested Party # must be entered and must match the Interested Party # of the corresponding SWR record. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
				new Rules\Equals($this->SWR->getInterestedPartyNumber()),
			),
		]);



		/*
		 * 2. Writer Name must be entered. (RR)
		 */
		$this->addFieldLevelValidationRule(3, [
			"FieldName"		=> "WriterLastName",
			"ErrorLevel"	=> "RR",
			"Description"	=> "Writer Name must be entered. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);



		/*
		 * 3. Language code, if entered, must be a valid code from the Language Code Table. (FR)
		 */
		$LookupProcessor_LanguageCode = new LookupProcessor('LanguageCode');
		$this->addFieldLevelValidationRule(3, [
			"FieldName"		=> "LanguageCode",
			"ErrorLevel"	=> "FR",
			"Description"	=> "Language code, if entered, must be a valid code from the Language Code Table. (FR)",
			"Rules"			=> new Rules\When(
				new Rules\In($LookupProcessor_LanguageCode->getDataKeys()),
				true,
				new Rules\Optional(),
			),
		]);



	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
