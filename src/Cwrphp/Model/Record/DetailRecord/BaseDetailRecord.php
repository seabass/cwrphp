<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model\Record;

abstract class BaseDetailRecord extends  \Cwrphp\Model\Record\BaseRecord
{

	public function __construct($RecordName)
	{
		parent::__construct($RecordName);

		$this->type = self::RECORD_TYPE_DETAIL_RECORD;

		return $this;
	}

}