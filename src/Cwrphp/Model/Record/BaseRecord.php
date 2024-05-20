<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record;

use \Cwrphp\Model;
use \Cwrphp\Model\Record;

use \Cwrphp\System\Textadapter;

use \Cwrphp\Trait\PrefixHeader;

use \Cwrphp\Validation\FieldLevelValidationRule;

use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;



abstract class BaseRecord extends Model
{
	private $data;

	protected $HeaderType; // [ControlRecord,TransactionHeaderRecord,DetailRecord]
	protected $RecordType; // HDR, GRH, GRT, TRL, NWR...

	/*
	Header Types are 
	Record Types are Record Names
	*/

	public const HEADER_TYPE_CONTROL_RECORD = "ControlRecord"; //HDR, GRH, GRT, TRL
	public const HEADER_TYPE_TRANSACTION_HEADER_RECORD = "TransactionHeaderRecord";
	public const HEADER_TYPE_DETAIL_RECORD = "DetailRecord";

	public function __construct($RecordType)
	{
		parent::__construct(Model::MODEL_TYPE_RECORD);

		$this->RecordType = $RecordType;

		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */ 


	public function getRecordType()
	{
		return $this->RecordType;
		/*
		
		// RecordType is stored in Fields for Detail Records and Transaction Headers, and in Fields for Control Records...
		if($this->type == self::HEADER_TYPE_CONTROL_RECORD)
		{
			return $this->_data[Model::MODEL_TYPE_FIELD]['RecordType'];
		} elseif(
			$this->type == self::HEADER_TYPE_TRANSACTION_HEADER_RECORD
			||
			$this->type == self::HEADER_TYPE_DETAIL_RECORD
		) {
			return $this->_data[Model::MODEL_TYPE_FIELD]['RecordType'];
		}
		*/

	}

	public function getTransactionSequenceNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TransactionSequenceNumber'];
	}
	
	public function getRecordSequenceNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordSequenceNumber'];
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
			$this->_data[Model::MODEL_TYPE_FIELD]['TransactionSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}
	
	public function setRecordSequenceNumber($value)
	{
		if($value)
		{
			$this->_data[Model::MODEL_TYPE_FIELD]['RecordSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */ 



}