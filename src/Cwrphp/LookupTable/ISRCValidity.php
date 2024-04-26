<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class ISRCValidity extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([

			"Y",	// ISRC is valid
			"U",	// invalid link
			"N",	// invalid ISRC

		]);
	}
}