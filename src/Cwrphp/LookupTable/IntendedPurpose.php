<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class IntendedPurpose extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'COM',
			'FIL',
			'GEN',
			'LIB',
			'MUL',
			'RAD',
			'TEL',
			'THR',
			'VID',
		]);
	}
}