<?php
declare(strict_types=1);

namespace Cwr\Model;

use \Cwr\Model;
use \Cwr\Collection;
use \Cwr\Model\Group;

final class Transmission extends Model
{

	protected $HDR_TransmissionHeader;
	protected $TRL_TransmissionTrailer;


	/*
	Data Hierarchy:

	Transmission
		HDR_TransmissionHeader
		Groups[]
			GroupHeader
			TransactionGroups[]
				Transaction
					Record[]
						RecordType
						TransactionSequence
						RecordSequenceNumber
						inline ...DataElements[]
				Transaction
					Record[]
						...DataElement
			GroupTrailer
		TRL_TransmissionTrailer

	*/


	public function __construct($application)
	{
		parent::__construct($application);

		$this->HDR_TransmissionHeader = new Record\HDR($this);
		$this->TRL_TransmissionTrailer = new Record\TRL($this);

		$this->_data['Groups'] = new \Cwr\Collection();
	}
	
	public function setSenderType($value)
	{
		$this->HDR_TransmissionHeader->setSenderType($value);
		return $this;
	}

	public function setSenderID($value)
	{
		$this->HDR_TransmissionHeader->setSenderID($value);
		return $this;
	}

	public function setSenderName($value)
	{
		$this->HDR_TransmissionHeader->setSenderName($value);
		return $this;
	}

	public function addGroup(Group $value)
	{
		$this->_data['Groups'][] = $value;

		return $this;
	}

	public function createGroup($TransactionType)
	{
		// TODO: verify $TransactionType, should be AGR | NWR | REV | | ISW | ACK

		$Group = new Group($this, $TransactionType);
		$this->_data['Groups'][] = $Group;

		return $Group;
	}


	public function countGroups() {
		return sizeof($this->_data['Groups']);
	}


	// Deep count: we return the total number of TransactionGroups in all Groups
	public function countTransactions() {
		$total_Transactions = 0;
		foreach($this->_data['Groups'] as $Group) {
			//$total_Transactions += 2; // Count GRH and GRT for each Group? unclear, TODO
			$total_Transactions += $Group->countTransactions();
		}
		return $total_Transactions;
	}

	// Deep count: we return the total number of Records in all TransactionGroups in all Groups
	public function countRecords() {
		$total_Records = 0;
		foreach($this->_data['Groups'] as $Group) {
			$total_Records += 2; // Count GRH and GRT for each Group
			$total_Records += $Group->countRecords();
		}

		// Count HDR and TRL for each Transmission
		$total_Records += 2;

		return $total_Records;
	}


	protected function iterateRecordSequenceNumber() {
		return $this->RecordSequenceNumber++;
	}


	public function finalizeTransmission() {

		// calculate Groups, TransactionGroups, and Records
		$this->TRL_TransmissionTrailer->setGroupCount($this->countGroups());
		$this->TRL_TransmissionTrailer->setTransactionCount($this->countTransactions());
		$this->TRL_TransmissionTrailer->setRecordCount($this->countRecords());

		/*
		$this->HDR_TransmissionHeader->validate();
		foreach($this->_data['Groups'] as $Group) {
			$Group->validate();
		}
		$this->TRL_TransmissionTrailer->validate();
		*/

	}


	public function toString() {
		$response = "test";

		return $response;

	}
}