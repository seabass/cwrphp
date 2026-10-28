<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Structure;

use ReflectionClass;
use ReflectionMethod;
use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

final class TransactionGroup extends \Cwrphp\Model\CWR22\Structure\BaseStructure
{
	private $Group; //TransmissionGroup

	public $TransactionSequenceNumber;
	public $RecordSequenceNumber;

	public function __construct(\Cwrphp\Model\CWR22\Structure\Group $Group)
	{
		parent::__construct();

		$this->TransactionSequenceNumber = 0;
		$this->RecordSequenceNumber = 1; // Starts at 1 to account for TransactionHeader count

		$this->Group = $Group;


		$fqcn = '\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\\' . $this->Group->getTransactionType();

		// Create Records and Structures (in order of export)
		$this->_addRecord('Transaction', new $fqcn($this));
		$this->_addRecord('DetailRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		return $this;
	}

	// Takes optional args that are passed to the new DetailRecord
	public function createDetailRecord($DetailRecordType)
	{
		$args = func_get_args();
		$args[0] = $this; // override $DetailRecordType with this

		// Get the class and constructor params
		$class_name = '\Cwrphp\Model\CWR22\Record\DetailRecord\\' . $DetailRecordType;
		if (!class_exists($class_name)) {
			throw new \Cwrphp\Exception\StructureException("Unknown detail record type [{$DetailRecordType}]");
		}
		$ReflectionMethod = new ReflectionMethod($class_name,  '__construct');

		$params = $ReflectionMethod->getParameters();
		
		$newInstanceArgs = [];

		foreach($params as $key => $param)
		{
			if ($param->isPassedByReference())
			{
				$newInstanceArgs[$key] = &$args[$key];
			}
			else
			{
				$newInstanceArgs[$key] = $args[$key];
			}
		}

		// Create a new ReflectionClass, create a new DetailRecord with proper args
		$ReflectionClass = new ReflectionClass($class_name);
		$DetailRecord = $ReflectionClass->newInstanceArgs($newInstanceArgs);

		// Iterate RecordSequenceNumber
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
		$fqcn = '\\Cwrphp\\Model\\CWR22\\Record\\TransactionHeaderRecord\\' . $RecordType;
		if (!class_exists($fqcn)) {
			throw new \Cwrphp\Exception\StructureException("Unknown transaction header record type [{$RecordType}]");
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

	public function getTransaction()
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['Transaction'];
	}

	public function setTransactionSequenceNumber(int $value)
	{
		if ($value) {
			$this->TransactionSequenceNumber = $value;
			//$this->_data[Model::MODEL_TYPE_RECORD]['TransactionSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}

	public function getTransactionSequenceNumber()
	{
		return $this->TransactionSequenceNumber;
	}

	// Deep count: we return the total number of Records in all TransactionRecords in all Records
	public function countRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords']);
		/*
		$total_Records = 0;
		foreach($this->_data[Model::MODEL_TYPE_RECORD]['Records'] as $Record) {
			$total_Records += $Record->countRecords();
		}
		return $total_Records;
		*/
	}
}
