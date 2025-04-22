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

final class NPA extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $IPA;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\IPA $IPA,
	) {
		parent::__construct('NPA');

		$this->TransactionGroup = $TransactionGroup;
		$this->IPA = $IPA;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this Writer.",
		]);

		$this->_addField('InterestedPartyName', [
			"Name"			=> "Interested Party Name",
			"Start"			=> 29,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The last of a writer or the publisher name.",
		]);

		$this->_addField('InterestedPartyWriterFirstName', [
			"Name"			=> "Interested Party Writer First Name",
			"Start"			=> 189,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The first name of a writer.",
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
	public function setInterestedPartyName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyName']->setValue($value);
		return $this;
	}
	public function setInterestedPartyWriterFirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyWriterFirstName']->setValue($value);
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

	public function getInterestedPartyNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getInterestedPartyName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyName']->getRawValue();
	}
	public function getInterestedPartyWriterFirstName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyWriterFirstName']->getRawValue();
	}
	public function getLanguageCode()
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
		Record Level Validation
		1. This record must immediately follow an IPA that refers to the interested party named here. (RR)
		Field Level Validation
		1. Interested Party # must be entered and must match the Interested Party # of the corresponding IPA record. (RR)
		2. Interested Party Name must be entered. (RR)
		3. Language code, if entered, must be a valid code from the Language Code Table. (FR)
		*/

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
