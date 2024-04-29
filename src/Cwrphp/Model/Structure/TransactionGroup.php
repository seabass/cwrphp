<?php
declare(strict_types=1);

namespace Cwrphp\Model\Structure;

use \Cwrphp\Model;
use \Cwrphp\Model\Record;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

final class TransactionGroup extends BaseStructure
{
	private $Group; //TransmissionGroup

	public $TransactionSequenceNumber;
	public $RecordSequenceNumber;

	public function __construct(\Cwrphp\Model\Structure\Group $Group)
	{
		parent::__construct();

		$this->TransactionSequenceNumber = 0;
		$this->RecordSequenceNumber = 1; // Starts at 1 to account for TransactionHeader count

		$this->Group = $Group;


		$fqcn = '\Cwrphp\Model\Record\TransactionHeaderRecord\\' . $this->Group->TransactionType;
		$this->_data['Content']['Transaction'] = new $fqcn($this);
		$this->_data['Content']['DetailRecords'] = new \Cwrphp\Model\GenericDataStructure\Collection();

		$this->Exportables = [
			[Model::MODEL_TYPE_RECORD, 		'Transaction'],
			[Model::MODEL_TYPE_COLLECTION, 	'DetailRecords'],
		];

		return $this;
	}

	public function createDetailRecord($DetailRecordType, $param1 = null)
	{
		$fqcn = '\Cwrphp\Model\Record\DetailRecord\\' . $DetailRecordType;
		$DetailRecord = new $fqcn($this, $param1);

		// Iterate RecordSequenceNumber
		$DetailRecord->setRecordSequenceNumber($this->iterateRecordSequenceNumber());

		$this->_data['Content']['DetailRecords'][] = $DetailRecord;

		return $DetailRecord;

	}

	protected function iterateRecordSequenceNumber() {
		return $this->RecordSequenceNumber++;
	}

	public function getTransaction()
	{
		return $this->_data['Content']['Transaction'];
	}
	

	public function setTransactionSequenceNumber(int $value)
	{
		if($value)
		{
			$this->TransactionSequenceNumber = $value;
			//$this->_data['Content']['TransactionSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}

	// Deep count: we return the total number of Records in all TransactionRecords in all Records
	public function countRecords() {
		return sizeof($this->_data['Content']['DetailRecords']);
		/*
		$total_Records = 0;
		foreach($this->_data['Content']['Records'] as $Record) {
			$total_Records += $Record->countRecords();
		}
		return $total_Records;
		*/
	}
}