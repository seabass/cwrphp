<?php
declare(strict_types=1);

namespace Cwrphp\Model\Structure;

use \Cwrphp\Model;
use \Cwrphp\Model\Record as Record;
use \Cwrphp\Model\GenericDataStructure\Collection;

use \Cwrphp\Model\Structure\Group;
use \Cwrphp\Model\Entity;
use \Cwrphp\System\Composer;

final class Transmission extends BaseStructure
{

	private $currentGroupID;

	public $SendingEntity;
	public $ReceivingEntity;


	/*
	Data Hierarchy:

	TransactionGroup is a wrapper for a single Transaction

	Transmission (Model\GenericStructure)
		HDR (Model\Record\ControlRecord\HDR)
		Groups[] (Model\GenericDataStructure\Collection)

			Group (Model\GenericStructure)
				GroupHeader (Model\Record\ControlRecord\GRT)
				TransactionGroups[] (Model\GenericDataStructure\Collection)
					Transaction (Model\Record\TransactionHeader\???)
						DetailRecords[] (Model\GenericDataStructure\Collection)
							DetailRecord (Model\Record\DetailRecord\???)

					Transaction (Model\Record\TransactionHeader\???)
						DetailRecords[] (Model\GenericDataStructure\Collection)
							DetailRecord (Model\Record\DetailRecord\???)

					...Transaction
				GroupTrailer (Model\Record\ControlRecord\GRT)

			...Group
		TRL (Model\Record\ControlRecord\TRL)

	*/


	public function __construct()
	{
		parent::__construct();

		$this->currentGroupID = 0;

		$this->SendingEntity = new \Cwrphp\Model\Entity\SendingEntity($this);
		$this->ReceivingEntity = new \Cwrphp\Model\Entity\ReceivingEntity($this);


		// Create Records and Structures (in order of export)
		$this->_addRecord('HDR', new Record\ControlRecord\HDR($this));
		$this->_addStructure('Groups', new Collection());
		$this->_addRecord('TRL', new Record\ControlRecord\TRL($this));
	}
	

	// Set up Sender
	public function setSenderName($value)
	{
		$this->SendingEntity->setEntityName($value);
		//$this->_data[Model::MODEL_TYPE_RECORD]['HDR']->setSenderName($this->SendingEntity->getEntityName());
		return $this;
	}
	public function setSenderType($value)
	{
		$this->SendingEntity->setEntityType($value);
		//$this->_data[Model::MODEL_TYPE_RECORD]['HDR']->setSenderType($this->SendingEntity->getEntityType());
		return $this;
	}

	public function setSenderID($value)
	{
		$this->SendingEntity->setEntityID($value);
		//$this->_data[Model::MODEL_TYPE_RECORD]['HDR']->setSenderID($this->SendingEntity->getEntityID());
		return $this;
	}

	public function setSenderSocietyCode($value)
	{
		$this->SendingEntity->setEntitySocietyCode($value);
		return $this;
	}


	// Set up Receiver
	public function setReceiverName($value)
	{
		$this->ReceivingEntity->setEntityName($value);
		////$this->_data[Model::MODEL_TYPE_RECORD]['HDR']->setReceiverName($this->ReceivingEntity->getEntityName());
		return $this;
	}
	public function setReceiverType($value)
	{
		$this->ReceivingEntity->setEntityType($value);
		////$this->_data[Model::MODEL_TYPE_RECORD]['HDR']->setReceiverType($this->ReceivingEntity->getEntityType());
		return $this;
	}

	public function setReceiverID($value)
	{
		$this->ReceivingEntity->setEntityID($value);
		////$this->_data[Model::MODEL_TYPE_RECORD]['HDR']->setReceiverID($this->ReceivingEntity->getEntityID());
		return $this;
	}

	public function setReceiverSocietyCode($value)
	{
		$this->ReceivingEntity->setEntitySocietyCode($value);
		return $this;
	}




	// Getters


	// Sender
	public function getSenderName()
	{
		return $this->SendingEntity->getEntityName();
	}
	public function getSenderType()
	{
		return $this->SendingEntity->getEntityType();
	}

	public function getSenderID()
	{
		return $this->SendingEntity->getEntityID();
	}

	public function getSenderSocietyCode()
	{
		return $this->SendingEntity->getEntitySocietyCode();
	}


	// Receiver
	public function getReceiverName()
	{
		return $this->ReceivingEntity->getEntityName();
	}
	public function getReceiverType()
	{
		return $this->ReceivingEntity->getEntityType();
	}

	public function getReceiverID()
	{
		return $this->ReceivingEntity->getEntityID();
	}

	public function getReceiverSocietyCode()
	{
		return $this->ReceivingEntity->getEntitySocietyCode();
	}






	public function createGroup($TransactionType)
	{
		// TODO: verify $TransactionType, should be AGR | NWR | REV | | ISW | ACK

		$Group = new Group($this, $TransactionType);
		$this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups'][] = $Group;

		$GroupID = $this->iterateGroupID();
		$Group->setGroupID($GroupID);

		return $Group;
	}


	private function iterateGroupID() {
		return $this->currentGroupID++;
	}


	public function countGroups() {
		return sizeof($this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups']);
	}




	// Deep count: we return the total number of TransactionGroups in all Groups
	public function countTransactions() {
		$total_Transactions = 0;
		foreach($this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups'] as $Group) {
			//$total_Transactions += 2; // Count GRH and GRT for each Group? unclear, TODO
			$total_Transactions += $Group->countTransactions();
		}
		return $total_Transactions;
	}

	// Deep count: we return the total number of Records in all TransactionGroups in all Groups
	public function countRecords() {
		$total_Records = 0;
		foreach($this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups'] as $Group) {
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

	}
}