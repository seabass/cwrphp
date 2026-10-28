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

final class NAT extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		parent::__construct('NAT');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;

		// Create DataElements
		$this->addPrefixData();

		$this->_addField('Title', [
			"Name"			=> "Title",
			"Start"			=> 20,
			"Size"			=> 640,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The work title in non-Roman alphabet",
		]);
		$this->_addField('TitleType', [
			"Name"			=> "Title Type",
			"Start"			=> 660,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of title presented on this record (original, alternate etc.). These values reside in the Title Type Table.",
			"LookupTable"	=> "TitleType",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 662,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the title – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}



	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setTitle($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Title']->setValue($value);
		return $this;
	}
	public function setTitleType($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TitleType']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->setValue($value);
		return $this;
	}




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function geTitle()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Title']->getRawValue();
	}
	public function getTitleType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TitleType']->getRawValue();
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


		// TODO: Validation suppression

		/**
		 * 1. Alternate Title must be entered. (RR)
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "Title",
			"ErrorLevel"	=> "RR",
			"Description"	=> "Alternate Title must be entered. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);


		/**
		 * 2. Title Type must be entered and must match an entry in the Title Type table other than “OT” (Original Title). (FR - default to Alternative Title)
		 */
		$LookupProcessor_TitleType = new LookupProcessor('TitleType');
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "TitleType",
			"ErrorLevel"	=> "FR",
			"Description"	=> "Title Type must be entered and must match an entry in the Title Type table other than “OT” (Original Title). (FR - default to Alternative Title)",
			"Rules"			=> new Rules\When(
				new Rules\In($LookupProcessor_TitleType->getDataKeys()),
				true,
				new Rules\Optional(),
			),
		]);


		/**
		 * 3. If Language Code is entered, it must match an entry in the Language Code Table. (RR)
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

		/**
		 * 4. The Alternate Title must contain only valid ASCII characters from within the “Titles” section of the allowed CIS character set unless the Title Type is equal to “OL” or “AL”. (RR)
		 */


		/**
		 * 5. If the Title Type is equal to “OL” or “AL”, the Alternate Title must contain only valid ASCII characters from within the “CWR National Titles” section of the allowed CIS character set. (RR).
		 */
		if(in_array($this->getTitleType(), ['OL', 'AL']))
		{
		}


		/**
		 * 6. If the Title Type is equal to “OL” or “AL”, Language Code must be entered. (RR)
		 */
		if(in_array($this->getTitleType(), ['OL', 'AL']))
		{
			$this->addFieldLevelValidationRule(6, [
				"FieldName"		=> "LanguageCode",
				"ErrorLevel"	=> "RR",
				"Description"	=> "If the Title Type is equal to “OL” or “AL”, Language Code must be entered. (RR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);
		}



	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
