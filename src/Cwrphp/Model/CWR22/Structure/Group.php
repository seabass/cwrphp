<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Structure;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record as Record;
use Cwrphp\Model\CWR22\GenericDataStructure\Collection;

class Group extends \Cwrphp\Model\CWR22\Structure\BaseStructure
{
	private $GroupID;
	private $TransactionType;
	public $TransactionSequenceNumber; // This is unique per GROUP

	public function __construct(\Cwrphp\Model\CWR22\Structure\Transmission $Transmission, $TransactionType)
	{
		parent::__construct();
		$this->TransactionType = $TransactionType;
		$this->TransactionSequenceNumber = 0;


		$this->_addRecord('GRH', new Record\ControlRecord\GRH($this));
		$this->_addStructure('TransactionGroups', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());
		$this->_addRecord('GRT', new Record\ControlRecord\GRT($this));

		return $this;
	}

	public function setTransactionType(int $TransactionType)
	{
		$this->TransactionType = $TransactionType;
	}
	public function getTransactionType()
	{
		return $this->TransactionType;
	}

	public function setGroupID(int $GroupID)
	{
		$this->GroupID = $GroupID;
	}
	public function getGroupID()
	{
		return $this->GroupID;
	}


	public function createTransactionGroup()
	{
		$TransactionGroup = new TransactionGroup($this);

		// Iterate TransactionSequenceNumber
		$TransactionGroup->setTransactionSequenceNumber($this->iterateTransactionSequenceNumber());

		$this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups'][] = $TransactionGroup;

		return $TransactionGroup;
	}


	private function iterateTransactionSequenceNumber()
	{
		return $this->TransactionSequenceNumber++;
	}


	public function countTransactions()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups']);
	}

	/*
	public function getTransactionBySequenceNumber(int $TransactionSequenceNumber)
	{
		if(!$this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups']) {
			return false;
		}
		foreach($this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups'] as $TransactionGroup)
		{
			echo $TransactionGroup->getTransactionSequenceNumber() . ' ||| ' . $TransactionSequenceNumber;
			if($TransactionGroup->getTransactionSequenceNumber() === $TransactionSequenceNumber) {
				return $TransactionGroup;
			}
		}
		return false;
	}
	*/


	public function getLatestTransactionGroup()
	{
		if (!$this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups']) {
			return false;
		}
		return $this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups'][$this->countTransactions() - 1];
	}



	// Physical records in this group: GRH + GRT + every transaction's header and detail records
	public function countRecords()
	{
		$total_Records = 2;
		foreach ($this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups'] as $TransactionGroup) {
			$total_Records += $TransactionGroup->countRecords();
		}
		return $total_Records;
	}

}
