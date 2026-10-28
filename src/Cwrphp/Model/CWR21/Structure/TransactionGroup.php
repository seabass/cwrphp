<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Structure;

use ReflectionClass;
use ReflectionMethod;
use Cwrphp\Model;
use Cwrphp\Exception\StructureException;

/**
 * One transaction: a transaction header record followed by its detail records in file order.
 */
final class TransactionGroup extends \Cwrphp\Model\CWR21\Structure\BaseStructure
{
	private $Group;

	public $TransactionSequenceNumber;
	public $RecordSequenceNumber;

	public function __construct(\Cwrphp\Model\CWR21\Structure\Group $Group)
	{
		parent::__construct();

		$this->TransactionSequenceNumber = 0;
		$this->RecordSequenceNumber = 1; // Starts at 1 to account for TransactionHeader count

		$this->Group = $Group;

		$fqcn = '\Cwrphp\Model\CWR21\Record\TransactionHeaderRecord\\' . $this->Group->getTransactionType();
		if (!class_exists($fqcn)) {
			throw new StructureException("Unknown transaction type [" . $this->Group->getTransactionType() . "]");
		}

		// Create Records and Structures (in order of export)
		$this->_addRecord('Transaction', new $fqcn($this));
		$this->_addRecord('DetailRecords', new \Cwrphp\Model\CWR21\GenericDataStructure\Collection());

		return $this;
	}

	/**
	 * Create a detail record. Extra arguments are passed to the record's constructor after
	 * the TransactionGroup (typically the parent record).
	 */
	public function createDetailRecord($DetailRecordType)
	{
		$args = func_get_args();
		$args[0] = $this; // override $DetailRecordType with this

		$class_name = '\Cwrphp\Model\CWR21\Record\DetailRecord\\' . $DetailRecordType;
		if (!class_exists($class_name)) {
			throw new StructureException("Unknown detail record type [{$DetailRecordType}]");
		}
		$ReflectionMethod = new ReflectionMethod($class_name, '__construct');

		$newInstanceArgs = [];
		foreach ($ReflectionMethod->getParameters() as $key => $param) {
			if (!array_key_exists($key, $args)) {
				if ($param->isOptional()) {
					break;
				}
				throw new StructureException("Missing constructor argument [{$param->getName()}] for {$DetailRecordType}");
			}
			if ($param->isPassedByReference()) {
				$newInstanceArgs[$key] = &$args[$key];
			} else {
				$newInstanceArgs[$key] = $args[$key];
			}
		}

		$DetailRecord = (new ReflectionClass($class_name))->newInstanceArgs($newInstanceArgs);
		$DetailRecord->setRecordSequenceNumber($this->iterateRecordSequenceNumber());

		$this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords'][] = $DetailRecord;

		return $DetailRecord;
	}

	/**
	 * Attach a transaction header record (AGR/NWR/REV/EXC) that is embedded in this
	 * transaction, as happens after an ACK. It shares the transaction sequence number
	 * and continues the record sequence numbering.
	 */
	public function attachEmbeddedTransactionHeader(string $RecordType)
	{
		$fqcn = '\Cwrphp\Model\CWR21\Record\TransactionHeaderRecord\\' . $RecordType;
		if (!class_exists($fqcn)) {
			throw new StructureException("Unknown transaction header record type [{$RecordType}]");
		}
		$Record = new $fqcn($this);
		$Record->setRecordSequenceNumber($this->iterateRecordSequenceNumber());

		$this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords'][] = $Record;

		return $Record;
	}

	protected function iterateRecordSequenceNumber()
	{
		return $this->RecordSequenceNumber++;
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
	 * Detail records in file order (includes transaction headers embedded after an ACK).
	 *
	 * @return array
	 */
	public function getDetailRecords(): array
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords']->getArrayCopy();
	}

	/**
	 * Detail records of the given type(s), in file order.
	 */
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

	/** Number of records in this transaction (header + detail records). */
	public function countRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords']) + 1;
	}
}
