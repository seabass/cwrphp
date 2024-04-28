<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\ControlRecord;

use \Cwrphp\Model\Record;

abstract class BaseControlRecord extends \Cwrphp\Model\Record\BaseRecord
{

	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_CONTROL_RECORD;

		return $this;
	}

}