<?php

declare(strict_types=1);

namespace Cwr\Model;

use \Cwr\Model;
use \Cwr\Collection;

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

		$this->_data['GRH_GroupHeader'] = new Record\GRH($this);
		$this->_data['GRT_GroupTrailer'] = new Record\GRT($this);

		$this->_data['TransactionGroups'] = new \Cwr\Collection();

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

		$this->_data['TransactionGroups'][] = $TransactionGroup;

		return $TransactionGroup;
	}


	private function iterateTransactionSequenceNumber() {
		return $this->TransactionSequenceNumber++;
	}


	public function countTransactions() {
		return sizeof($this->_data['TransactionGroups']);
		$total_Transactions = 0;
		foreach($this->_data['TransactionGroups'] as $TransactionGroup) {
			//$total_Transactions += 2; // Count GRH and GRT for each TransactionGroup? unclear, TODO
			$total_Transactions += $TransactionGroup->countTransactions();
		}
		return $total_Transactions;
	}


	// Deep count: we return the total number of Records in all TransactionGroupsf
	public function countRecords() {
		$total_Records = 0;
		foreach($this->_data['TransactionGroups'] as $TransactionGroup) {
			$total_Records += $TransactionGroup->countRecords();
		}
		return $total_Records;
	}

}