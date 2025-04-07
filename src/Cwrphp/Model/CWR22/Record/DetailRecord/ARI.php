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

final class ARI extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR $NWR,
	) {
		parent::__construct('ARI');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create DataElements
		$this->addPrefixData();


		$this->_addField('SocietyNumber', [
			"Name"			=> "Society #",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number assigned to the Society to which the Note is addressed. These values reside Society Code Table. If the note is addressed to all societies that use the ARI record, use “000”.",
			"LookupTable"	=> "SocietyCode",
			"DefaultValue"	=> 0,
		]);
		$this->_addField('WorkNumber', [
			"Name"			=> "Work #",
			"Start"			=> 23,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The Society work # that relates to this registration. It may have been found on an unidentified list, or a website etc.",
		]);

		$this->_addField('TypeOfRight', [
			"Name"			=> "Type of Right",
			"Start"			=> 37,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates that this information relates to performing rights, mechanical rights, sync. rights or all rights (ALL)",
			"LookupTable"	=> "RightType",
		]);
		$this->_addField('SubjectCode', [
			"Name"			=> "Subject Code",
			"Start"			=> 40,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Subject of the ARI.",
			"LookupTable"	=> "SubjectCode",
		]);

		$this->_addField('Note', [
			"Name"			=> "Note",
			"Start"			=> 42,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Free text field pertaining to the type of right and subject specified above.",
		]);


		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setSocietyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SocietyNumber']->setValue($value);
		return $this;
	}
	public function setWorkNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WorkNumber']->setValue($value);
		return $this;
	}
	public function setTypeOfRight($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TypeOfRight']->setValue($value);
		return $this;
	}
	public function setSubjectCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubjectCode']->setValue($value);
		return $this;
	}
	public function setNote($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Note']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getSocietyNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SocietyNumber']->getRawValue();
		;
	}
	public function getWorkNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WorkNumber']->getRawValue();
		;
	}
	public function getTypeOfRight($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TypeOfRight']->getRawValue();
		;
	}
	public function getSubjectCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubjectCode']->getRawValue();
		;
	}
	public function getNote($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Note']->getRawValue();
		;
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	public function getFieldLevelValidationRules()
	{
		return $this->_data['FieldLevelValidationRules'];
	}

	public function setFieldLevelValidationRules()
	{


		// TODO: Validation suppression

		//Record Level Validation
		/**
		 * 1. Either Work # or Note must be entered. (RR)
		 */

		//Field Level Validation
		/**
		 * 1. Society # must be entered and must match an entry in the Society Code table or “000”. (RR)
		 */


		/**
		 * 2. Type of right must be entered and must be a valid right or “ALL” for all. (RR)
		 */


		/**
		 * 3. Subject Code must be entered if Note is not blank, and must match an entry in the Subject Code table. (RR)
		 */





	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
