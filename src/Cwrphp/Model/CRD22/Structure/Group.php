<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Structure;

use Cwrphp\Model;
use Cwrphp\Model\Collection;
use Cwrphp\Model\CRD22\Record;

/**
 * A GRH/GRT pair holding transactions of one type (SDN, MWN, AHP, SIN, RGT or ACK).
 */
class Group extends BaseStructure
{
	private $Transmission;
	private $GroupID;
	private $TransactionType;
	public $TransactionSequenceNumber; // relative to the group (validation rule A)

	public function __construct(Transmission $Transmission, string $TransactionType)
	{
		parent::__construct();
		$this->Transmission = $Transmission;
		$this->TransactionType = $TransactionType;
		$this->TransactionSequenceNumber = 0;

		$this->_addRecord('GRH', new Record\ControlRecord\GRH($this));
		$this->_addStructure('TransactionGroups', new Collection());
		$this->_addRecord('GRT', new Record\ControlRecord\GRT($this));

		return $this;
	}

	public function getTransmission()
	{
		return $this->Transmission;
	}

	public function getTransactionType()
	{
		return $this->TransactionType;
	}

	public function setGroupID(int $GroupID)
	{
		$this->GroupID = $GroupID;
		return $this;
	}

	public function getGroupID()
	{
		return $this->GroupID;
	}

	public function createTransactionGroup()
	{
		$TransactionGroup = new TransactionGroup($this);
		$TransactionGroup->setTransactionSequenceNumber($this->TransactionSequenceNumber++);

		$this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups'][] = $TransactionGroup;

		return $TransactionGroup;
	}

	/**
	 * Create a transaction and return its header record (SDN, MWN, AHP, SIN, RGT, ACK).
	 */
	public function createTransaction()
	{
		return $this->createTransactionGroup()->getTransaction();
	}

	/** @return TransactionGroup[] */
	public function getTransactionGroups(): array
	{
		return $this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups']->getArrayCopy();
	}

	/** Transaction header records of this group, in file order. */
	public function getTransactions(): array
	{
		return array_map(fn(TransactionGroup $tg) => $tg->getTransaction(), $this->getTransactionGroups());
	}

	public function countTransactions()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups']);
	}

	public function getLatestTransactionGroup()
	{
		$groups = $this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups'];
		return $groups->count() ? $groups->last() : false;
	}

	/** Physical records in this group: GRH + GRT + every transaction's header and detail records. */
	public function countRecords()
	{
		$total = 2;
		foreach ($this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups'] as $TransactionGroup) {
			$total += $TransactionGroup->countRecords();
		}
		return $total;
	}
}
