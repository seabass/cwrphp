<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record;

use \Cwrphp\Model;
use \Cwrphp\Model\Record;
use \Cwrphp\Data\DataElement as DataElement;

use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;
use \Cwrphp\Data\RequiredData;

use \Cwrphp\System\Textadapter;

use \Cwrphp\Trait\PrefixHeader;

use \Cwrphp\Validation\FieldLevelValidationRule;

use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;



abstract class BaseRecord extends Model
{
	private $data;

	public $HeaderType; // [ControlRecord,TransactionHeaderRecord,DetailRecord]
	public $RecordType; // HDR, GRH, GRT, TRL, NWR...

	/*
	Header Types are 
	Record Types are Record Names
	*/

	public const HEADER_TYPE_CONTROL_RECORD = "ControlRecord"; //HDR, GRH, GRT, TRL
	public const HEADER_TYPE_TRANSACTION_HEADER_RECORD = "TransactionHeaderRecord";
	public const HEADER_TYPE_DETAIL_RECORD = "DetailRecord";

	public function __construct($RecordType)
	{
		parent::__construct();

		$this->_data = [
			'Content' => [],
			'FieldLevelValidationRules' => [],
		];

		$this->RecordType = $RecordType;

		return $this;
	}

	protected function _addContentDataElement(string $DataElement_key, array $data = [])
	{
		$data['key'] = $DataElement_key;
		$this->_data['Content'][$DataElement_key] = new DataElement($data);
		$this->Exportables['Content'] = $DataElement_key;
	}

	protected function addFieldLevelValidationRule(int $RuleNumber, array $data = [])
	{
		if(array_key_exists($RuleNumber, $this->_data['FieldLevelValidationRules'])) {
			die('duplicate rule ' . $RuleNumber);
		}

		$data['RuleNumber'] = $RuleNumber;
		$this->_data['FieldLevelValidationRules'][$RuleNumber] = new FieldLevelValidationRule($this, $data);
		return $this->_data['FieldLevelValidationRules'][$RuleNumber];
	}
	protected function getFieldLevelValidationRule(int $RuleNumber)
	{
		return array_key_exists($RuleNumber, $this->_data['FieldLevelValidationRules'])
			? $this->_data['FieldLevelValidationRules'][$RuleNumber]
			: null;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */ 


	public function getRecordType()
	{
		// RecordType is stored in Content for Detail Records and Transaction Headers, and in Content for Control Records...
		if($this->type == self::HEADER_TYPE_CONTROL_RECORD)
		{
			return $this->_data['Content']['RecordType'];
		} elseif(
			$this->type == self::HEADER_TYPE_TRANSACTION_HEADER_RECORD
			||
			$this->type == self::HEADER_TYPE_DETAIL_RECORD
		) {
			return $this->_data['Prefix']['RecordType'];
		}

	}

	public function getTransactionSequenceNumber()
	{
		return $this->_data['Prefix']['TransactionSequenceNumber'];
	}
	
	public function getRecordSequenceNumber()
	{
		return $this->_data['Prefix']['RecordSequenceNumber'];
	}

	/**
	 * ==============================================
	 * SETTERS
	 * 
	 * These access and set Model data
	 * ==============================================
	 */ 

	public function setTransactionSequenceNumber($value)
	{
		if($value)
		{
			$this->_data['Prefix']['TransactionSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}
	
	public function setRecordSequenceNumber($value)
	{
		if($value)
		{
			$this->_data['Prefix']['RecordSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */ 


	/**
	 * ==============================================
	 * VALUE ACCESSORS
	 * ==============================================
	 */ 


	// cli
	public function toColorString()
	{
		$Textadapter = new Textadapter;
		$Textadapter->collectDataFomRecord($this);
		return $Textadapter->toColorString();

	}

	// OutputConstructor, ValuePrinter?
	public function toString()
	{

		$Textadapter = new Textadapter;
		$Textadapter->collectDataFomRecord($this);
		return $Textadapter->toText();
	}

	public function getValues()
	{
		$flattened_data = [];
		foreach($this->_data['Prefix'] as $Key => $DataElement) {
			$flattened_data['Prefix'][$Key] = $DataElement->getFormattedValue();
		}
		foreach($this->_data['Content'] as $Key => $DataElement) {
			$flattened_data['Content'][$Key] = $DataElement->getFormattedValue();
		}
		return $flattened_data;
		
	}

	public function __getContentFormattedValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data['Content']) ? $this->_data['Content'][$FieldName]->getFormattedValue() : null;
	}
	public function __getContentRawValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data['Content']) ? $this->_data['Content'][$FieldName]->getRawValue() : null;
	}
	public function __getContentRequiredValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data['Content']) ? $this->_data['Content'][$FieldName]->getRequired() : null;
	}


}