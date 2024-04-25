<?php

declare(strict_types=1);

namespace Cwr\Model\Record\TransactionHeaderRecord;

use Cwr\Model\Record;

abstract class BaseTransactionHeaderRecord extends \Cwr\Model\Record\BaseRecord
{
	public function __construct($RecordName)
	{
		parent::__construct($RecordName);

		$this->type = self::RECORD_TYPE_TRANSACTION_HEADER_RECORD;

		return $this;
	}

}