<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class USALicenseIndicator extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			
			// When this work is performed in the USA, ASCAP has the right to collect.
			"A" => "ASCAP",
			
			// When this work is performed in the USA, BMI has the right to collect.
			"B" => "BMI",
			
			// When this work is performed in the USA, SESAC has the right to collect.
			"S" => "SESAC",

			// When this work is performed in the USA, AMRA has the right to collect.
			//"?" => "AMRA",

		]);
	}
}