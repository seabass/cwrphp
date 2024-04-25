<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\TransactionHeaderRecord;

use Cwrphp\Model\Record;

abstract class BaseTransactionHeaderRecord extends \Cwrphp\Model\Record\BaseRecord
{
	public function __construct($RecordName)
	{
		parent::__construct($RecordName);

		$this->type = self::RECORD_TYPE_TRANSACTION_HEADER_RECORD;

		return $this;
	}

}