<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class MessageLevel extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'E' => "Entire File",
			'F' => "Field",
			'G' => "Group",
			'R' => "Record",
			'T' => "Transaction",
		]);
	}
}
