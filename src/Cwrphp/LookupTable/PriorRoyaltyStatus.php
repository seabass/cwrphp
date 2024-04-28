<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use \Cwrphp\Root;
use \Cwrphp\LookupTable;

class PriorRoyaltyStatus extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'A' => "All",
			'D' => "Date",
			'N' => "None",
		]);
	}
}