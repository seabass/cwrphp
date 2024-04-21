<?php

declare(strict_types=1);

namespace CWR\Model;

use CWR\Model;
use CWR\Model\Record;
use CWR\Model\Collection;
use CWR\Model\TransmissionGroup;

class Transmission extends CWR\Model
{

	protected $TransmissionHeader = new CWR\Record('HDR');
	protected $TransmissionTrailer = new CWR\Record('TRL');

	/*
	Data Hierarchy:

	TransmissionGroups: []
		(TransmissionGroup)
			GroupHeader
			GroupTransaction
			GroupTrailer

	*/


	public function __construct()
	{

	}

	public function addTransmissionGroup(TransmissionGroup $value)
	{

		if (!isset($this->_data['TransmissionGroups'])) {
			$this->_data['TransmissionGroups'] = new CWR\Collection();
		}
		$this->_data['TransmissionGroups'][] = $value;

		return $this;
	}


	protected function countGroups() {
		return sizeof($this->_data['TransmissionGroups']);
	}

	


	// Deep count: we return the total number of Transactions in all TransmissionGroups
	protected function countTransactions() {
		$total_Transactions = 0;
		foreach($this->_data['TransmissionGroups'] as $TransmissionGroup) {
			$total_Transactions += $TransmissionGroup->countTransactions();
		}
		return $total_Transactions;
	}

	// Deep count: we return the total number of Records in all Transactions in all TransmissionGroups
	protected function countRecords() {
		$total_Records = 0;
		foreach($this->_data['TransmissionGroups'] as $TransmissionGroup) {
			$total_Records += $TransmissionGroup->countRecords();
		}
		return $total_Records;
	}

	public function finalizeTransmission() {

		// calculate Groups, Transactions, and Records
		$this->TransmissionTrailer->setGroupCount($this->countGroups());
		$this->TransmissionTrailer->setTransactionCount($this->countTransactions());
		$this->TransmissionTrailer->setRecordCount($this->countRecords());

		/*
		$this->TransmissionHeader->validate();
		foreach($this->_data['TransmissionGroups'] as $TransmissionGroup) {
			$TransmissionGroup->validate();
		}
		$this->TransmissionTrailer->validate();
		*/

	}

	public function toString() {
		$response = "";

		return $response;

	}
}