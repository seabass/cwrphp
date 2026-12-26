<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record;

use Cwrphp\Model;

abstract class BaseRecord extends Model
{
	protected $HeaderType; // [ControlRecord, TransactionHeaderRecord, DetailRecord]
	protected $RecordType; // [HDR, GRH, GRT, TRL, NWR, ...]

	/**
	 * The transaction this record belongs to (null for control records).
	 */
	protected $TransactionGroup = null;

	public const HEADER_TYPE_CONTROL_RECORD = "ControlRecord"; // one of [HDR, GRH, GRT, TRL]
	public const HEADER_TYPE_TRANSACTION_HEADER_RECORD = "TransactionHeaderRecord";
	public const HEADER_TYPE_DETAIL_RECORD = "DetailRecord";

	public function __construct($RecordType)
	{
		parent::__construct(Model::MODEL_TYPE_RECORD);

		$this->RecordType = $RecordType;

		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getRecordType()
	{
		return $this->RecordType;
	}

	public function getHeaderType()
	{
		return $this->HeaderType;
	}

	public function getTransactionGroup()
	{
		return $this->TransactionGroup;
	}

	/**
	 * The transaction header record (NWR, AGR, ACK...) this record belongs to, or itself.
	 */
	public function getTransactionHeader()
	{
		return $this->TransactionGroup ? $this->TransactionGroup->getTransaction() : null;
	}

	public function getTransactionSequenceNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TransactionSequenceNumber'];
	}

	public function getRecordSequenceNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordSequenceNumber'];
	}

	/**
	 * The detail record written immediately before this one in the transaction, or the
	 * transaction header when this is the first detail record. Null for headers/control records.
	 */
	public function getPreviousRecord()
	{
		if (!$this->TransactionGroup) {
			return null;
		}
		$previous = $this->TransactionGroup->getTransaction();
		foreach ($this->TransactionGroup->getDetailRecords() as $record) {
			if ($record === $this) {
				return $previous;
			}
			$previous = $record;
		}
		return null;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setTransactionSequenceNumber($value)
	{
		if ($value !== null && $value !== '') {
			$this->_data[Model::MODEL_TYPE_FIELD]['TransactionSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}

	public function setRecordSequenceNumber($value)
	{
		if ($value !== null && $value !== '') {
			$this->_data[Model::MODEL_TYPE_FIELD]['RecordSequenceNumber']->setValue((int) $value);
		}
		return $this;
	}
}
