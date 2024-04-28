<?php
declare(strict_types=1);

namespace Cwrphp\Model\Structure;

use \Cwrphp\Model;
use \Cwrphp\Model\Record;

use \Cwrphp\Model\GenericDataStructure\Collection;
use \Cwrphp\Data\DataElement;

use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;
use \Cwrphp\Data\RequiredData;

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
		$this->RecordSequenceNumber = 0;

		$this->Group = $Group;


		$fqcn = '\Cwrphp\Model\Record\\' . $this->Group->TransactionType;
		$this->_data['Content']['Transaction'] = new $fqcn($this);
		$this->_data['Content']['DetailRecords'] = new \Cwrphp\Collection();

		$this->Exportables = [
			'Transaction',
			'DetailRecords',
		];

		return $this;
	}

	public function createDetailRecord($DetailRecordType)
	{
		$fqcn = '\Cwrphp\Model\Record\\' . $DetailRecordType;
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