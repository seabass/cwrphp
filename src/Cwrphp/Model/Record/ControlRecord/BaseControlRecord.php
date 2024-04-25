<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\ControlRecord;

use Cwrphp\Model\Record;


abstract class BaseControlRecord extends \Cwrphp\Model\Record\BaseRecord
{

	public function __construct($RecordName)
	{
		parent::__construct($RecordName);

		$this->type = self::RECORD_TYPE_CONTROL_RECORD;

		return $this;
	}

}