<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class LyricAdaptation extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'ADL',
			'MOD',
			'NEW',
			'NON',
			'ORI',
			'REP',
			'TRA',
			'UNS',
		]);
	}
}