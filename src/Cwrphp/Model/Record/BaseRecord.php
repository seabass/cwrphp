<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record;

use Cwrphp\Model;
use Cwrphp\Model\Record;
use Cwrphp\Data\DataElement as DataElement;

use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;

use \Cwrphp\System\Textadapter;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;



abstract class BaseRecord extends Model
{
	private $data;

	public $name;
	public $type;


	public const RECORD_TYPE_CONTROL_RECORD = "ControlRecord"; //HDR, GRH, GRT, TRL
	public const RECORD_TYPE_TRANSACTION_HEADER_RECORD = "TransactionHeaderRecord";
	public const RECORD_TYPE_DETAIL_RECORD = "DetailRecord";

	public function __construct($RecordName)
	{
		parent::__construct();

		$this->_data = [
			'Content' => [],
		];

		$this->name = $RecordName;


		return $this;
	}

	protected function _addContentDataElement(string $DataElement_key, array $data = [])
	{
		$data['key'] = $DataElement_key;
		$this->_data['Content'][$DataElement_key] = new DataElement($data);
		$this->Exportables['Content'] = $DataElement_key;
	}

	protected function _addPrefixDataElement(string $DataElement_key, array $data = [])
	{
		$data['key'] = $DataElement_key;
		$this->_data['Prefix'][$DataElement_key] = new DataElement($data);
		$this->Exportables['Prefix'] = $DataElement_key;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */ 


	public function getRecordType()
	{
		// RecordType is stored in Content for Detail Records and Transaction Headers, and in Content for Control Records...
		if($this->type == self::RECORD_TYPE_CONTROL_RECORD)
		{
			return $this->_data['Content']['RecordType'];
		} elseif(
			$this->type == self::RECORD_TYPE_TRANSACTION_HEADER_RECORD
			||
			$this->type == self::RECORD_TYPE_DETAIL_RECORD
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


}