<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\ControlRecord;

abstract class BaseControlRecord extends \Cwrphp\Model\CRD22\Record\BaseRecord
{
	public function __construct($RecordType)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_CONTROL_RECORD;

		return $this;
	}
}
