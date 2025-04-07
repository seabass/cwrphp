<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model\CWR22\Record;

abstract class BaseDetailRecord extends \Cwrphp\Model\CWR22\Record\BaseRecord
{
	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_DETAIL_RECORD;

		return $this;
	}

}
