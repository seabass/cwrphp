<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Structure;

use Cwrphp\Model;
use Cwrphp\Model\Collection;

/**
 * A GRH/GRT pair holding transactions of one type (SDN, MWN, AHP, SIN, RGT or ACK).
 */
abstract class Group extends BaseStructure
{
	protected $Transmission;
	private $GroupID;
	private $TransactionType;
	public $TransactionSequenceNumber; // relative to the group (validation rule A)

	public function __construct(Transmission $Transmission, string $TransactionType)
	{
		parent::__construct();
		$this->Transmission = $Transmission;
		$this->TransactionType = $TransactionType;
		$this->TransactionSequenceNumber = 0;

		$ns = '\\Cwrphp\\Model\\' . $Transmission::NAMESPACE;
		$grh = $ns . '\\Record\\ControlRecord\\GRH';
		$grt = $ns . '\\Record\\ControlRecord\\GRT';

		$this->_addRecord('GRH', new $grh($this));
		$this->_addStructure('TransactionGroups', new Collection());
		$this->_addRecord('GRT', new $grt($this));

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
		$class = '\\Cwrphp\\Model\\' . $this->Transmission::NAMESPACE . '\\Structure\\TransactionGroup';
		$TransactionGroup = new $class($this);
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

	/**
	 * @return TransactionGroup[]
	 */
	public function getTransactionGroups(): array
	{
		return $this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups']->getArrayCopy();
	}

	/**
	 * Transaction header records of this group, in file order.
	 */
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

	/**
	 * Physical records in this group: GRH + GRT + every transaction's header and detail records.
	 */
	public function countRecords()
	{
		$total = 2;
		foreach ($this->_data[Model::MODEL_TYPE_STRUCTURE]['TransactionGroups'] as $TransactionGroup) {
			$total += $TransactionGroup->countRecords();
		}
		return $total;
	}
}
