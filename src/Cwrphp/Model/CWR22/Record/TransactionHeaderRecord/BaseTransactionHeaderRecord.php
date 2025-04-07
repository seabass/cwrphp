<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\TransactionHeaderRecord;

use Cwrphp\Model\CWR22\Record;

abstract class BaseTransactionHeaderRecord extends \Cwrphp\Model\CWR22\Record\BaseRecord
{
	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_TRANSACTION_HEADER_RECORD;

		return $this;
	}

}
