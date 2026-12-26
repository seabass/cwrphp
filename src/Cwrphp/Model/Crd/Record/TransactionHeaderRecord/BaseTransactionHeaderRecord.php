<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Record\TransactionHeaderRecord;

use Cwrphp\Exception\StructureException;

abstract class BaseTransactionHeaderRecord extends \Cwrphp\Model\Crd\Record\BaseRecord
{
	/**
	 * Detail record types this transaction may contain; concrete headers define it.
	 */
	public const DETAIL_RECORD_TYPES = [];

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
		return \Cwrphp\Validation\Crd\CrdEdits::transactionEditsFor($this);
	}

	/**
	 * Detail records of this transaction, in file order.
	 *
	 * @return \Cwrphp\Model\Crd\Record\DetailRecord\BaseDetailRecord[]
	 */
	public function getDetailRecords(): array
	{
		return $this->TransactionGroup ? $this->TransactionGroup->getDetailRecords() : [];
	}

	/**
	 * Detail records of one or more types, in file order.
	 */
	public function getDetailRecordsOfType(string ...$types): array
	{
		return array_values(array_filter($this->getDetailRecords(), fn($r) => in_array($r->getRecordType(), $types, true)));
	}

	/**
	 * Create a detail record of this transaction. The record types a transaction may
	 * contain are listed in DETAIL_RECORD_TYPES of the concrete header class.
	 */
	protected function createDetail(string $type)
	{
		if (!in_array($type, static::DETAIL_RECORD_TYPES, true)) {
			throw new StructureException("A {$this->RecordType} transaction cannot contain {$type} records");
		}
		return $this->TransactionGroup->createDetailRecord($type, $this);
	}
}
