<?php
declare(strict_types=1);

namespace Cwr\Model;

use \Cwr\Model;
use \Cwr\Model\Record;

use \Cwr\Model\GenericDataStructure\Collection;
use \Cwr\Data\DataElement;

use \Cwr\Formatter\TextFormatter;
use \Cwr\Formatter\IswcFormatter;
use \Cwr\Data\FormatData;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;

final class TransactionGroup extends Model
{
	private $Group; //TransmissionGroup

	public $TransactionSequenceNumber;
	public $RecordSequenceNumber;

	public function __construct(\Cwr\Model\Group $Group)
	{
		parent::__construct();

		$this->TransactionSequenceNumber = 0;
		$this->RecordSequenceNumber = 0;

		$this->Group = $Group;


		$fqcn = '\Cwr\Model\Record\\' . $this->Group->TransactionType;
		$this->_data['Content']['Transaction'] = new $fqcn($this);
		$this->_data['Content']['DetailRecords'] = new \Cwr\Collection();

		$this->Exportables = [
			'Transaction',
			'DetailRecords',
		];

		return $this;
	}

	public function createDetailRecord($DetailRecordType)
	{
		$fqcn = '\Cwr\Model\Record\\' . $DetailRecordType;
		$Record = new $fqcn($this);

		// Iterate RecordSequenceNumber
		$Record->setRecordSequenceNumber($this->iterateRecordSequenceNumber());

		$this->_data['Content']['Records'][] = $Record;

		return $Record;

	}

	protected function iterateRecordSequenceNumber() {
		return $this->RecordSequenceNumber++;
	}

	public function getTransaction()
	{
		return $this->_data['Content']['Transaction'];
	}
	

	public function setTransactionSequenceNumber($value)
	{
		if($value)
		{
			$this->_data['Content']['TransactionSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}

	// Deep count: we return the total number of Records in all TransactionRecords in all Records
	public function countRecords() {
		return sizeof($this->_data['Content']['Records']);
		/*
		$total_Records = 0;
		foreach($this->_data['Content']['Records'] as $Record) {
			$total_Records += $Record->countRecords();
		}
		return $total_Records;
		*/
	}
}