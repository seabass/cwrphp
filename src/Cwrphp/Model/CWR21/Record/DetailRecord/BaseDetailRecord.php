<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\DetailRecord;

use Cwrphp\Model\CWR21\Record;

abstract class BaseDetailRecord extends \Cwrphp\Model\CWR21\Record\BaseRecord
{
	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_DETAIL_RECORD;

		return $this;
	}

}
