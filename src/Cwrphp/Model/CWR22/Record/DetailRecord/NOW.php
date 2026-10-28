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

final class NOW extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $SOURCE_RECORD;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
			\Cwrphp\Model\CWR22\Record\DetailRecord\EWT|
			\Cwrphp\Model\CWR22\Record\DetailRecord\VER|
			\Cwrphp\Model\CWR22\Record\DetailRecord\COM|
			\Cwrphp\Model\CWR22\Record\DetailRecord\NET|
			\Cwrphp\Model\CWR22\Record\DetailRecord\NCT|
			\Cwrphp\Model\CWR22\Record\DetailRecord\NVT
			&$SOURCE_RECORD
		//mixed $SOURCE_RECORD, // EWT, VER, COM, NET, NCT, NVT
	) {
		parent::__construct('NOW');

		$this->TransactionGroup = $TransactionGroup;
		$this->SOURCE_RECORD = $SOURCE_RECORD;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('WriterLastName', [
			"Name"			=> "Writer Last Name",
			"Start"			=> 20,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The last or single name of this writer.",
		]);
		$this->_addField('WriterFirstName', [
			"Name"			=> "Writer First Name",
			"Start"			=> 180,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The first name of this writer.",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 340,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the name – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);
		$this->_addField('WriterPosition', [
			"Name"			=> "Writer Position",
			"Start"			=> 342,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The position of the writer in the corresponding EWT, VER, or COM record",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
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
	public function setWriterPosition($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterPosition']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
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
	public function getWriterPosition($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterPosition']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{
		/**
		 * 1. Writer Name must be entered. (RR)
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "WriterLastName",
			"ErrorLevel"	=> "RR",
			"Description"	=> "Writer Name must be entered. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);



		/**
		 * 2. Language code, if entered, must be a valid code from the Language Code Table. (FR)
		 */
		$LookupProcessor_LanguageCode = new LookupProcessor('LanguageCode');
		$this->addFieldLevelValidationRule(2, [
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
		 * 3. Writer Position, if entered, must be either “1” or “2”. (FR – default to “1”)
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "WriterPosition",
			"ErrorLevel"	=> "FR",
			"Description"	=> "Writer Position, if entered, must be either “1” or “2”. (FR – default to “1”)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In([1,2]),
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
