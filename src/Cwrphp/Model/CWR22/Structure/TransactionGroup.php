<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Structure;

use ReflectionClass;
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
		$params = func_get_args();
		$params[0] = $this; // override $DetailRecordType with this

		$rc = new ReflectionClass('\Cwrphp\Model\CWR22\Record\DetailRecord\\' . $DetailRecordType);
		$DetailRecord = $rc->newInstanceArgs($params);

		// Iterate RecordSequenceNumber
		$DetailRecord->setRecordSequenceNumber($this->iterateRecordSequenceNumber());

		$this->_data[Model::MODEL_TYPE_RECORD]['DetailRecords'][] = $DetailRecord;

		return $DetailRecord;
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
