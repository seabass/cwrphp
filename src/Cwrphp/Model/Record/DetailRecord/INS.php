<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\Record;
use Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;

class INS extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $NWR;
	private $INDRecords;	// Instrumentation_Information[]

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\TransactionHeaderRecord\NWR $NWR)
	{
		parent::__construct('INS');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;

		$this->INDRecords = new \Cwrphp\Model\GenericDataStructure\Collection();	// Instrumentation_Information[]
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = INS (Instrumentation Summary)",
			"Value"			=> "INS",
		]);
		
		$this->_addPrefixDataElement('TransactionSequenceNumber', [
			"Name"			=> "Transaction Sequence #",
			"Start"			=> 4,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "If this is the first transaction within a group, the Transaction Sequence # must be equal to 00000000. Otherwise, for transaction headers, the Transaction Sequence # must be equal to the previous transaction header’s Transaction Sequence # incremented by 1. For detail records, the Transaction Sequence # must be equal to the Transaction Sequence # of the previous transaction header.",
			"DynamicValue"	=> function()
			{
				return $this->TransactionGroup->TransactionSequenceNumber;
			},
		]);
		$this->_addPrefixDataElement('RecordSequenceNumber', [
			"Name"			=> "Record Sequence #",
			"Start"			=> 12,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "For transaction headers, always set to 00000000. For detail records, set this field to the Record Sequence # of the previous record written to the file incremented by 1.",
			//"Value"			=> "0",
		]);


		$this->_addContentDataElement('RecordPrefix', [
			"Name"			=> "Record Prefix",
			"Start"			=> 1,
			"Size"			=> 19,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = INS (Instrumentation Summary)",
		]);
		$this->_addContentDataElement('NumberOfVoices', [
			"Name"			=> "Number of Voices",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the number of independent parts included in this work.",
		]);
		$this->_addContentDataElement('StandardInstrumentationType', [
			"Name"			=> "Standard Instrumentation Type",
			"Start"			=> 23,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Describes instrumentation if standard instrumentation is used on this work. Note that this field is required if IND records are not entered and if Instrumentation Description is blank. These values reside in the Standard Instrumentation Table.",
			"LookupTable"	=> "InstrumentCode",
		]);
		$this->_addContentDataElement('InstrumentationDescription', [
			"Name"			=> "Instrumentation Description",
			"Start"			=> 26,
			"Size"			=> 50,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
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
		return sizeof($this->INDRecords);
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
		$this->_data['Content']['NumberOfVoices']->setValue($value);
		return $this;
	}
	public function setStandardInstrumentationType($value = null)
	{
		$this->_data['Content']['StandardInstrumentationType']->setValue($value);
		return $this;
	}
	public function setInstrumentationDescription($value = null)
	{
		$this->_data['Content']['InstrumentationDescription']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getNumberOfVoices()
	{
		return $this->_data['Content']['NumberOfVoices']->getRawValue();
	}
	public function getStandardInstrumentationType()
	{
		return $this->_data['Content']['StandardInstrumentationType']->getRawValue();
	}
	public function getInstrumentationDescription()
	{
		return $this->_data['Content']['InstrumentationDescription']->getRawValue();
	}
	

	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	protected function getValidationRules() {
		$ValidationRules_list = [];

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


		return $ValidationRules_list;

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}