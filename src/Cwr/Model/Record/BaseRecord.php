<?php

declare(strict_types=1);

namespace Cwr\Model\Record;

use Cwr\Model;
use Cwr\Model\Record;
use Cwr\Data\DataElement as DataElement;

abstract class BaseRecord extends Model
{
	private $data;

	public $name;
	public $type;

	public const RECORD_TYPE_HEADER = "Header"; //HDR, GRH, GRT, TRL
	public const RECORD_TYPE_TRANSACTION_HEADER = "TransactionHeader";
	public const RECORD_TYPE_DETAIL_RECORD = "DetailRecord";

	public function __construct($RecordType_value)
	{
		parent::__construct();

		$this->_data = [];

		$this->_data['TransactionSequenceNumber'] = 0;
		$this->_data['RecordSequenceNumber'] = 0;

		// Create DataElements
		$this->_data['RecordType'] = new DataElement([
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> "A",
			"Required"		=> "M",
			"Description"	=> "Dynamic Header",
		]);

		$this->name = $RecordType_value;
		$this->setRecordType($RecordType_value);


		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */ 


	public function getRecordType()
	{
		$this->_data['RecordType'];
	}

	public function getTransactionSequenceNumber()
	{
		return $this->_data['TransactionSequenceNumber'];
	}
	
	public function getRecordSequenceNumber()
	{
		return $this->_data['RecordSequenceNumber'];
	}

	/**
	 * ==============================================
	 * SETTERS
	 * 
	 * These access and set Model data
	 * ==============================================
	 */ 

	public function setRecordType($value)
	{
		if($value) {
		//if($value && in_array($value, $this->getSupportedRecordTypes())) {
			$value = strtoupper(trim((string) $value));

			$this->_data['RecordType']->setValue($value);
		}
		return $this;
	}

	public function setTransactionSequenceNumber($value)
	{
		if($value)
		{
			$this->_data['TransactionSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}
	
	public function setRecordSequenceNumber($value)
	{
		if($value)
		{
			$this->_data['RecordSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */ 


	/**
	 * Valid Transaction Types:
	 * 
	 * AGR: Agreement supporting Work Registration
	 * NWR: New Works Registration
	 * REV: Revised Registration
	 * ISW: Notification of ISWC assigned to a work
	 * EXC: Existing work which is in conflict with a work registration
	 * ACK: Acknowledgment of Transaction
	 */


	/**
	 * Detail Record Types:
	 * 
	 * AGR: Agreement supporting Work Registration
	 * NWR: New Works Registration
	 * REV: Revised Registration
	 * ISW: Notification of ISWC assigned to a work
	 * EXC: Existing work which is in conflict with a work registration
	 * ACK: Acknowledgment of Transaction
	 */

	protected function getSupportedRecordTypes() {
		return [
			"AGR",
			"NWR",
			"REV",
			"ISW",
			"EXC",
			"ACK",
		];
	}


	/**
	 * ==============================================
	 * DATA EXPORTERS
	 * ==============================================
	 */ 

	public function getLineText()
	{
		
	}
}