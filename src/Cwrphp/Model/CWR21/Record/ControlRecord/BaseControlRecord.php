<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\ControlRecord;

use Cwrphp\Model\CWR21\Record;

abstract class BaseControlRecord extends \Cwrphp\Model\CWR21\Record\BaseRecord
{
	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_CONTROL_RECORD;

		return $this;
	}

}
