<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class IdentifierValidity extends \Cwrphp\Model\BaseLookupTable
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
