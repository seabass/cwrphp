<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Structure;

use Cwrphp\Model;
use Cwrphp\Model\Collection;
use Cwrphp\Exception\StructureException;

/**
 * One CRD transaction: a transaction header record followed by its detail records in file order.
 */
abstract class TransactionGroup extends BaseStructure
{
	protected $Group;

	public $TransactionSequenceNumber;
	public $RecordSequenceNumber;

	public function __construct(Group $Group)
	{
		parent::__construct();

		$this->TransactionSequenceNumber = 0;
		$this->RecordSequenceNumber = 1; // the first detail record has record sequence 1 (rule B)

		$this->Group = $Group;

		$fqcn = $this->recordNamespace() . '\\TransactionHeaderRecord\\' . $Group->getTransactionType();
		if (!class_exists($fqcn)) {
			throw new StructureException("Unknown CRD transaction type [" . $Group->getTransactionType() . "]");
		}

		$this->_addRecord('Transaction', new $fqcn($this));
		$this->_addRecord('DetailRecords', new Collection());

		return $this;
	}

	private function recordNamespace(): string
	{
		return '\\Cwrphp\\Model\\' . $this->Group->getTransmission()::NAMESPACE . '\\Record';
	}

	/**
	 * Create a detail record of the given type for the given header and append it in file order.
	 */
	public function createDetailRecord(string $DetailRecordType, $Header)
	{
		$fqcn = $this->recordNamespace() . '\\DetailRecord\\' . $DetailRecordType;
		if (!class_exists($fqcn)) {
			throw new StructureException("Unknown CRD detail record type [{$DetailRecordType}]");
		}
		if (!in_array($DetailRecordType, $Header::DETAIL_RECORD_TYPES, true)) {
			throw new StructureException(sprintf("A %s transaction cannot contain %s records", $Header->getRecordType(), $DetailRecordType));
		}

		$DetailRecord = new $fqcn($this, $Header);
		$DetailRecord->setRecordSequenceNumber($this->RecordSequenceNumber++);

		$this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords'][] = $DetailRecord;

		return $DetailRecord;
	}

	public function getGroup()
	{
		return $this->Group;
	}

	public function getTransaction()
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['Transaction'];
	}

	/**
	 * @return array detail records in file order
	 */
	public function getDetailRecords(): array
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords']->getArrayCopy();
	}

	public function getDetailRecordsOfType(string ...$types): array
	{
		return array_values(array_filter($this->getDetailRecords(), fn($r) => in_array($r->getRecordType(), $types, true)));
	}

	public function setTransactionSequenceNumber(int $value)
	{
		$this->TransactionSequenceNumber = $value;
		return $this;
	}

	public function getTransactionSequenceNumber()
	{
		return $this->TransactionSequenceNumber;
	}

	/**
	 * Number of records in this transaction (header + detail records).
	 */
	public function countRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords']) + 1;
	}
}
