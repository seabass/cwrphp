<?php

declare(strict_types=1);

namespace Cwr\Model\Record;

use Cwr\Model;
use Cwr\Model\Record;
use Cwr\Data\DataElement as DataElement;

use \Cwr\System\Textadapter;


abstract class BaseRecord extends Model
{
	private $data;

	public $name;
	public $type;

	public const RECORD_TYPE_CONTROL_RECORD = "ControlRecord"; //HDR, GRH, GRT, TRL
	public const RECORD_TYPE_TRANSACTION_HEADER = "TransactionHeader";
	public const RECORD_TYPE_DETAIL_RECORD = "DetailRecord";

	public function __construct($RecordType_value)
	{
		parent::__construct();

		$this->_data = [
			'Content' => [],
		];

		$this->name = $RecordType_value;


		return $this;
	}

	protected function _addContentDataElement(string $name, array $data = [])
	{
		$this->_data['Content'][$name] = new DataElement($data);
	}

	protected function _addPrefixDataElement(string $name, array $data = [])
	{
		$this->_data['Prefix'][$name] = new DataElement($data);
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
			$this->type == self::RECORD_TYPE_TRANSACTION_HEADER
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

	public function toString()
	{

		$Textadapter = new Textadapter;
		return $Textadapter->collectDataFomRecord($this);
		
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