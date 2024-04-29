<?php

declare(strict_types=1);

namespace Cwrphp\Model\Structure;

use \Cwrphp\Model\Record as Record;
use \Cwrphp\Model\GenericDataStructure\Collection;

class Group extends BaseStructure
{
	private $Transmission;

	private $GroupID;
	private $TransactionType;
	public $TransactionSequenceNumber; // This is unique per GROUP

	public function __construct(\Cwrphp\Model\Structure\Transmission $Transmission, $TransactionType)
	{
		parent::__construct();

		$this->Transmission = $Transmission;
		$this->TransactionType = $TransactionType;
		$this->TransactionSequenceNumber = 0;

		$this->_data['Content']['GRH_GroupHeader'] = new Record\ControlRecord\GRH($this);
		$this->_data['Content']['GRT_GroupTrailer'] = new Record\ControlRecord\GRT($this);

		$this->_data['Content']['TransactionGroups'] = new \Cwrphp\Model\GenericDataStructure\Collection();

		$this->Exportables = [
			[Model::MODEL_TYPE_RECORD, 		'GRH_GroupHeader'],
			[Model::MODEL_TYPE_COLLECTION, 	'TransactionGroups'],
			[Model::MODEL_TYPE_RECORD, 		'GRT_GroupTrailer'],
		];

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

		$this->_data['Content']['TransactionGroups'][] = $TransactionGroup;

		return $TransactionGroup;
	}


	private function iterateTransactionSequenceNumber() {
		return $this->TransactionSequenceNumber++;
	}


	public function countTransactions() {
		return sizeof($this->_data['Content']['TransactionGroups']);
	}


	// Deep count: we return the total number of Records in all TransactionGroupsf
	public function countRecords() {
		$total_Records = 0;
		foreach($this->_data['Content']['TransactionGroups'] as $TransactionGroup) {
			$total_Records += $TransactionGroup->countRecords();
		}
		return $total_Records;
	}

}