<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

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
