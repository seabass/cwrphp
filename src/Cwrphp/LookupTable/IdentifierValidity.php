<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use \Cwrphp\Root;
use \Cwrphp\LookupTable;

class IdentifierValidity extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([

			"Y",	// Valid Identifier
			"U",	// Invalid link
			"N",	// Invalid Identifier

		]);
	}
}