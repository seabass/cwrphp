<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\ControlRecord;

use \Cwrphp\Model;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Data\FormatData;
use \Cwrphp\Data\RequiredData;

use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;


class TRL extends \Cwrphp\Model\Record\ControlRecord\BaseControlRecord
{
	private $Transmission;

	public function __construct(\Cwrphp\Model\Structure\Transmission $Transmission)
	{
		parent::__construct('TRL');

		$this->Transmission = $Transmission;

		// Create DataElements
		$this->_addContentDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "TRL = Transmission Trailer",
			"Value"			=> "TRL",
			"LookupTable"	=> "RecordType",
		]);
		$this->_addContentDataElement('GroupCount', [
			"Name"			=> "Group Count",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of groups included within this file.",
			"DynamicValue"	=> function()
			{
				return $this->Transmission->countGroups();
			},
		]);
		$this->_addContentDataElement('TransactionCount', [
			"Name"			=> "Transaction Count",
			"Start"			=> 9,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of transactions included within this file.",
			"DynamicValue"	=> function()
			{
				return $this->Transmission->countTransactions();
			},
		]);
		$this->_addContentDataElement('RecordCount', [
			"Name"			=> "Record Count",
			"Start"			=> 17,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of physical records included in this file including HDR and TRL records.",
			"DynamicValue"	=> function()
			{
				return $this->Transmission->countRecords();
			},
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getGroupCount() {
		return $this->_data['Content']['GroupCount']->getRawValue();
	}
	public function getTransactionCount() {
		return $this->_data['Content']['TransactionCount']->getRawValue();
	}
	public function getRecordCount() {
		return $this->_data['Content']['RecordCount']->getRawValue();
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


		/**
		  * 1. Group Count must be equal to the number of groups within the entire file. (ER)
		  */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "GroupCount",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Group Count must be equal to the number of groups within the entire file. (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals($this->Transmission->countGroups()),
			),
		]);



		/**
		  * 2. Transaction count must be equal to the number of transactions within the entire file. (ER)
		  */
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "TransactionCount",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Transaction count must be equal to the number of transactions within the entire file. (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals($this->Transmission->countTransactions()),
			),
		]);


		/**
		  * 3. Record count must be equal to the number of physical records inclusive of the HDR and TRL records. (ER)
		  */
		$this->addFieldLevelValidationRule(3, [
			"FieldName"		=> "RecordCount",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Record count must be equal to the number of physical records inclusive of the HDR and TRL records. (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals($this->Transmission->countRecords()),
			),
		]);


	}	

}