<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class MessageType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'E' => "Entire File Rejected",
			'F' => "Field Rejected",
			'G' => "Group Rejected",
			'R' => "Record Rejected",
			'T' => "Transaction Rejected",
		]);
	}
}
