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

final class INS extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;
	private $INDRecords;	// Instrumentation_Information[]

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR $NWR,
	) {
		parent::__construct('INS');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;

		// Create Records and Structures (in order of export)
		$this->_addRecord('INDRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('NumberOfVoices', [
			"Name"			=> "Number of Voices",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the number of independent parts included in this work.",
		]);
		$this->_addField('StandardInstrumentationType', [
			"Name"			=> "Standard Instrumentation Type",
			"Start"			=> 23,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Describes instrumentation if standard instrumentation is used on this work. Note that this field is required if IND records are not entered and if Instrumentation Description is blank. These values reside in the Standard Instrumentation Table.",
			"LookupTable"	=> "InstrumentCode",
		]);
		$this->_addField('InstrumentationDescription', [
			"Name"			=> "Instrumentation Description",
			"Start"			=> 26,
			"Size"			=> 50,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Describes instrumentation if non-standard instrumentation is used on this work. Note that this field is required if IND records are not entered and if Standard Instrumentation Type is blank.",
		]);


		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */


	public function countINDRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['INDRecords']);
	}
	public function createINDRecord()
	{
		$IND = $this->TransactionGroup->createDetailRecord('IND', $this);
		$IND->setTransactionSequenceNumber($this->countINDRecords() + 1);

		$this->INDRecords[] = $IND;
		return $IND;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setNumberOfVoices($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['NumberOfVoices']->setValue($value);
		return $this;
	}
	public function setStandardInstrumentationType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['StandardInstrumentationType']->setValue($value);
		return $this;
	}
	public function setInstrumentationDescription($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InstrumentationDescription']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getNumberOfVoices()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['NumberOfVoices']->getRawValue();
	}
	public function getStandardInstrumentationType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['StandardInstrumentationType']->getRawValue();
	}
	public function getInstrumentationDescription()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InstrumentationDescription']->getRawValue();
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


		/*
		 * 1. Edit has been removed.
		 */

		/*
		 * 2. Edit has been removed.
		 */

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
		 * 6. Edit has been removed.
		 */

		/*
		 * 7. If Standard Instrumentation Type and/or IND records exist, the Instrumentation Description will be ignored. (FR)
		 */



	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
