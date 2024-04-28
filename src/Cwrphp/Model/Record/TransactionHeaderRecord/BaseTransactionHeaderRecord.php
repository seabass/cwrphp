<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\TransactionHeaderRecord;

use \Cwrphp\Model\Record;

abstract class BaseTransactionHeaderRecord extends \Cwrphp\Model\Record\BaseRecord
{
	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_TRANSACTION_HEADER_RECORD;

		return $this;
	}

}