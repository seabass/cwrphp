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

class IND extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $INS;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\DetailRecord\INS $INS)
	{
		parent::__construct('IND');

		$this->TransactionGroup = $TransactionGroup;
		$this->INS = $INS;
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = IND (Instrumentation Detail)",
			"Value"			=> "IND",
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
			"Description"	=> "Set Record Type = IND (Instrumentation Detail)",
		]);
		$this->_addContentDataElement('InstrumentCode', [
			"Name"			=> "Instrument Code",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Describes instrumentation if InstrumentCode instrumentation is used on this work. Note that this field is required if IND records are not entered and if Instrumentation Description is blank. These values reside in the InstrumentCode Instrumentation Table.",
			"LookupTable"	=> "InstrumentCode",
		]);
		$this->_addContentDataElement('NumberOfPlayers', [
			"Name"			=> "Number of Players",
			"Start"			=> 23,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the number of players for the above instrument",
		]);


		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setInstrumentCode($value = null)
	{
		$this->_data['Content']['InstrumentCode']->setValue($value);
		return $this;
	}
	public function setNumberOfPlayers($value = null)
	{
		$this->_data['Content']['NumberOfPlayers']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getInstrumentCode($value = null)
	{
		return $this->_data['Content']['InstrumentCode']->getRawValue();
	}
	public function getNumberOfPlayers($value = null)
	{
		return $this->_data['Content']['NumberOfPlayers']->getRawValue();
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
		 * 7. If InstrumentCode Instrumentation Type and/or IND records exist, the Instrumentation Description will be ignored. (FR)
		 */


		return $ValidationRules_list;

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}