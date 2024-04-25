<?php

declare(strict_types=1);

namespace Cwr\Model;

use \Cwr\Model;
use \Cwr\Model\GenericDataStructure\Collection;

class Group extends Model
{
	private $Transmission;

	public $TransactionType;
	public $TransactionSequenceNumber; // This is unique per GROUP

	public function __construct(\Cwr\Model\Transmission $Transmission, $TransactionType)
	{
		parent::__construct();
		$this->Transmission = $Transmission;
		$this->TransactionType = $TransactionType;

		$this->_data['Content']['GRH_GroupHeader'] = new Record\ControlRecord\GRH($this);
		$this->_data['Content']['GRT_GroupTrailer'] = new Record\ControlRecord\GRT($this);

		$this->_data['Content']['TransactionGroups'] = new \Cwr\Model\GenericDataStructure\Collection();

		$this->Exportables = [
			'GRH_GroupHeader',
			'TransactionGroups',
			'GRT_GroupTrailer',
		];

		return $this;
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
		$total_Transactions = 0;
		foreach($this->_data['Content']['TransactionGroups'] as $TransactionGroup) {
			//$total_Transactions += 2; // Count GRH and GRT for each TransactionGroup? unclear, TODO
			$total_Transactions += $TransactionGroup->countTransactions();
		}
		return $total_Transactions;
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