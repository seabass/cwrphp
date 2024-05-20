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


class GRT extends \Cwrphp\Model\Record\ControlRecord\BaseControlRecord
{
	private $Group;

	public function __construct(\Cwrphp\Model\Structure\Group $Group)
	{
		parent::__construct('GRT');

		$this->Group = $Group;

		// Create DataElements
		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "GRT = Group Trailer",
			"Value"			=> "GRT",
			"LookupTable"	=> "RecordType",
		]);
		$this->_addField('GroupID', [
			"Name"			=> "Group ID",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The same group id that was present on the preceding GRH record.",
			"DynamicValue"	=> function() {
				return $this->Group->getGroupID();
			},
			
		]);
		$this->_addField('TransactionCount', [
			"Name"			=> "Transaction Count",
			"Start"			=> 9,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of transactions included within this file.",
			"DynamicValue"	=> function()
			{
				return $this->Group->countTransactions();
			},
		]);
		$this->_addField('RecordCount', [
			"Name"			=> "Record Count",
			"Start"			=> 17,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of physical records included in this file including HDR and TRL records.",
			"DynamicValue"	=> function()
			{
				return $this->Group->countRecords();
			},
		]);
		$this->_addField('CurrencyIndicator', [
			"Name"			=> "Currency indicator",
			"Start"			=> 25,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "ISO Code of the currency used for the total monetary value. ISO codes can be found in ISO 4217 table (actually ISO 3166 country codes 2A plus the first letter of the currency of the country: for example, USD for Dollar in US).",
			"LookupTable"	=> "Currency",
		]);
		$this->_addField('TotalMonetaryValue', [
			"Name"			=> "Total monetary value",
			"Start"			=> 25,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Total monetary value represented by the group.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setCurrencyIndicator($value) {
		$this->_data[Model::MODEL_TYPE_FIELD]['CurrencyIndicator']->setValue($value);
	}

	public function setTotalMonetaryValue($value) {
		$this->_data[Model::MODEL_TYPE_FIELD]['TotalMonetaryValue']->setValue($value);
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	
	public function getTransactionCount() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['TransactionCount']->getRawValue();
	}
	
	public function getRecordCount() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordCount']->getRawValue();
	}
	
	public function getCurrencyIndicator() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['CurrencyIndicator']->getRawValue();
	}
	
	public function getTotalMonetaryValue() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['TotalMonetaryValue']->getRawValue();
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
		 * 1. Group ID must be equal to the Group ID presented on the previous GRH record. (GR)
		 */
		// Escalate to Group

		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "GroupID",
			"ErrorLevel"	=> "GR",
			"Description"	=> "Group ID must be equal to the Group ID presented on the previous GRH record. (GR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals($this->Group->getGroupID()),
			),
		]);


		/**
		 * 2. Transaction count must be equal to the total number of transactions within this group. (GR)
		 */
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "TransactionCount",
			"ErrorLevel"	=> "GR",
			"Description"	=> "Transaction count must be equal to the total number of transactions within this group. (GR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals($this->Group->countTransactions()),
			),
		]);



		/**
		 * 3. Record count must be equal to the total number of physical records inclusive of the GRH and GRT records. (GR)
		 */
		$this->addFieldLevelValidationRule(3, [
			"FieldName"		=> "RecordCount",
			"ErrorLevel"	=> "GR",
			"Description"	=> "Record count must be equal to the total number of physical records inclusive of the GRH and GRT records. (GR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals($this->Group->countRecords()),
			),
		]);


		/**
		 * 4. Currency Indicator is mandatory if Total Monetary Value is provided (GR).
		 * 
		 * Note: Currency Indicator and Total Monetary Value will be ignored for CWR.
		 */
		if($this->__getFieldFormattedValue('TotalMonetaryValue'))
		{
			$this->addFieldLevelValidationRule(4, [
				"FieldName"		=> "TotalMonetaryValue",
				"ErrorLevel"	=> "GR",
				"Description"	=> "Currency Indicator is mandatory if Total Monetary Value is provided (GR).",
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
	public function finalizeTransmission() {
	}

}