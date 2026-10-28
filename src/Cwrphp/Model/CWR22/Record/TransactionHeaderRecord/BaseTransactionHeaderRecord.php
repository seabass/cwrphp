<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\TransactionHeaderRecord;

abstract class BaseTransactionHeaderRecord extends \Cwrphp\Model\CWR22\Record\BaseRecord
{
	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_TRANSACTION_HEADER_RECORD;

		return $this;
	}

	/**
	 * Transaction level edits of this transaction type. The subject passed to each
	 * edit is the TransactionGroup (header + detail records in file order).
	 *
	 * @return \Cwrphp\Validation\Edit[]
	 */
	public function transactionEdits(): array
	{
		return [];
	}

	/**
	 * Detail records of this transaction, in file order.
	 *
	 * @return \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord[]
	 */
	public function getDetailRecords(): array
	{
		return $this->TransactionGroup ? $this->TransactionGroup->getDetailRecords() : [];
	}

	/**
	 * Detail records of one type, in file order.
	 *
	 * @return array
	 */
	public function getDetailRecordsOfType(string ...$types): array
	{
		return array_values(array_filter($this->getDetailRecords(), fn($r) => in_array($r->getRecordType(), $types, true)));
	}
}
