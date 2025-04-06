<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model\Record;

abstract class BaseDetailRecord extends \Cwrphp\Model\Record\BaseRecord
{
	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_DETAIL_RECORD;

		return $this;
	}

}
