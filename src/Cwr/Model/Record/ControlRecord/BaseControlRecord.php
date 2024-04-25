<?php

declare(strict_types=1);

namespace Cwr\Model\Record\ControlRecord;

use Cwr\Model\Record;


abstract class BaseControlRecord extends \Cwr\Model\Record\BaseRecord
{

	public function __construct($RecordName)
	{
		parent::__construct($RecordName);

		$this->type = self::RECORD_TYPE_CONTROL_RECORD;

		return $this;
	}

}