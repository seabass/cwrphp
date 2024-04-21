<?php

declare(strict_types=1);

namespace CWR;

use CWR\Model;
use CWR\Model\Record;
use CWR\Model\Collection;

class TransmissionGroup extends CWR\Model
{
	protected $GroupHeader;
	protected $GroupTrailer;

	public function __construct($TransactionType)
	{
		$this->GroupHeader = new CWR\Record('GRH');
		$this->GroupTrailer = new CWR\Record('GRT');
	}

	public function addTransmissionGroup(TransmissionGroup $value)
	{

		if (!isset($this->_data['GroupTransactions'])) {
			$this->_data['GroupTransactions'] = new CWR\Collection();
		}
		$this->_data['GroupTransactions'][] = $value;

		return $this;
	}
	

	public function addRecord(Record $value)
	{

		if (!isset($this->_data['Records'])) {
			$this->_data['Records'] = new CWR\Collection();
		}
		$this->_data['Records'][] = $value;

		return $this;
	}


	protected function countTransactions() {
		return sizeof($this->_data['GroupTransactions']);
	}


	// Deep count: we return the total number of Records in all Transactionsf
	protected function countRecords() {
		$total_Records = 0;
		foreach($this->_data['GroupTransactions'] as $GroupTransaction) {
			$total_Records += $GroupTransaction->countRecords();
		}
		return $total_Records;
	}

}